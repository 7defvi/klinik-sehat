<?php

namespace App\Http\Controllers;

use App\Models\DetailKlaim;
use App\Models\KlaimAsuransi;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pembayaran;
use App\Models\PolisAsuransi;
use App\Models\Resep;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    // ==========================================
    // 1. TEBUS RESEP OBAT (Activity Diagram 4)
    // ==========================================

    public function tebusResep()
    {
        $reseps = Resep::with([
            'pemeriksaan.kunjungan.pasien',
            'pemeriksaan.kunjungan.dokter',
            'pemeriksaan.kunjungan.pembayaran',
            'detailReseps.obat',
        ])
            ->orderByRaw("CASE status_tebus WHEN 'Belum Ditebus' THEN 1 WHEN 'Sudah Ditebus' THEN 2 ELSE 3 END")
            ->latest()
            ->get();

        $obats = Obat::orderBy('nama_obat')->get();

        return view('kasir.tebus-resep', compact('reseps', 'obats'));
    }

    public function storeTebusResep(Request $request)
    {
        $request->validate([
            'resep_id' => 'required|exists:reseps,id',
            'aksi' => 'required|in:tebus,tidak_tebus',
        ]);

        $resep = Resep::with(['detailReseps.obat', 'pemeriksaan.kunjungan.pembayaran'])->findOrFail($request->resep_id);

        if ($resep->status_tebus === 'Sudah Ditebus') {
            return back()->with('error', "Resep {$resep->id_resep} sudah ditebus sebelumnya.");
        }

        if ($request->aksi === 'tidak_tebus') {
            return back()->with('warning', "Pasien memilih tidak menebus resep {$resep->id_resep}. Status tetap 'Belum Ditebus'.");
        }

        $kekurangan = [];

        DB::transaction(function () use ($resep, &$kekurangan) {
            foreach ($resep->detailReseps as $detail) {
                $obat = Obat::lockForUpdate()->find($detail->obat_id);
                if (!$obat || $obat->stok < $detail->jumlah) {
                    $stokAda = $obat ? $obat->stok : 0;
                    $kekurangan[] = ($obat->nama_obat ?? 'Obat') . " (butuh {$detail->jumlah}, tersedia {$stokAda})";
                }
            }

            if (!empty($kekurangan)) {
                return;
            }

            foreach ($resep->detailReseps as $detail) {
                $obat = Obat::lockForUpdate()->find($detail->obat_id);
                $obat->decrement('stok', $detail->jumlah);
            }

            $resep->update(['status_tebus' => 'Sudah Ditebus']);

            // Jika pembayaran sudah dibuat sebelumnya dan belum ditutup, tandai agar biaya obat ikut dihitung ulang
            $pembayaran = $resep->pemeriksaan->kunjungan->pembayaran ?? null;
            if ($pembayaran && $pembayaran->status_transaksi !== 'Ditutup') {
                $pembayaran->update([
                    'status_transaksi' => 'Perlu Ditinjau',
                    'catatan_tinjauan' => 'Resep ' . $resep->id_resep . ' baru ditebus; silakan hitung ulang total biaya.',
                ]);
            }
        });

        if (!empty($kekurangan)) {
            return back()->with('error', "Obat tidak tersedia / stok tidak cukup: " . implode(', ', $kekurangan) . ". Status resep tetap 'Belum Ditebus'.");
        }

        return back()->with('success', "Resep {$resep->id_resep} berhasil ditebus! Stok obat otomatis berkurang dan status menjadi 'Sudah Ditebus'.");
    }

    // ==========================================
    // 2. PEMBAYARAN, KLAIM ASURANSI & TUTUP TRANSAKSI (Activity Diagram 5 & 6)
    // ==========================================

    public function pembayaran(Request $request)
    {
        $kunjungans = Kunjungan::with([
            'pasien.polisAsuransis.asuransi',
            'dokter',
            'pemeriksaan.activeDiagnoses.diagnosis',
            'pemeriksaan.detailDiagnoses.diagnosis',
            'pemeriksaan.detailTindakans.tindakan',
            'pemeriksaan.reseps.detailReseps.obat',
            'pembayaran.klaimAsuransis.polisAsuransi.asuransi',
            'pembayaran.klaimAsuransis.detailKlaims',
        ])
            ->where('status_kunjungan', 'Selesai Diperiksa')
            ->latest()
            ->get();

        $selectedKunjungan = null;
        if ($request->filled('kunjungan_id')) {
            $selectedKunjungan = $kunjungans->firstWhere('id', (int) $request->kunjungan_id);
        } elseif ($kunjungans->isNotEmpty()) {
            $selectedKunjungan = $kunjungans->first(fn ($k) => !$k->pembayaran || $k->pembayaran->status_transaksi !== 'Ditutup')
                ?? $kunjungans->first();
        }

        return view('kasir.pembayaran', compact('kunjungans', 'selectedKunjungan'));
    }

    public function storePembayaran(Request $request)
    {
        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungans,id',
            'metode_bayar' => 'required|in:Tunai,Asuransi',
            'polis_ids' => 'nullable|array',
            'polis_ids.*' => 'exists:polis_asuransis,id',
        ]);

        $kunjungan = Kunjungan::with([
            'pasien.polisAsuransis',
            'pemeriksaan.detailTindakans',
            'pemeriksaan.reseps.detailReseps',
            'pembayaran',
        ])->findOrFail($request->kunjungan_id);

        if ($kunjungan->status_kunjungan !== 'Selesai Diperiksa') {
            return back()->with('error', 'Pembayaran hanya dapat diproses untuk kunjungan yang sudah Selesai Diperiksa.');
        }

        if ($kunjungan->pembayaran) {
            return back()->with('error', 'Transaksi pembayaran untuk kunjungan ini sudah dibuat. Silakan kelola pada panel rincian transaksi.');
        }

        $rincian = $kunjungan->hitungRincianBiaya();
        $totalBiaya = (float) $rincian['Total'];

        if ($request->metode_bayar === 'Asuransi') {
            $polisIds = $request->input('polis_ids', []);
            if (empty($polisIds)) {
                return back()->with('error', 'Pilih minimal satu polis asuransi milik pasien untuk metode pembayaran Asuransi.');
            }

            $validPolisCount = PolisAsuransi::where('pasien_id', $kunjungan->pasien_id)
                ->where('status_aktif', true)
                ->whereIn('id', $polisIds)
                ->count();

            if ($validPolisCount !== count($polisIds)) {
                return back()->with('error', 'Polis asuransi yang dipilih tidak valid atau tidak aktif.');
            }
        }

        DB::transaction(function () use ($request, $kunjungan, $rincian, $totalBiaya) {
            $seqByr = (Pembayaran::max('id') ?? 0) + 1;

            if ($request->metode_bayar === 'Tunai') {
                Pembayaran::create([
                    'id_pembayaran' => 'BYR-' . date('Ymd') . '-' . str_pad((string) $seqByr, 3, '0', STR_PAD_LEFT),
                    'kunjungan_id' => $kunjungan->id,
                    'total_biaya' => $totalBiaya,
                    'ditanggung_asuransi' => 0,
                    'ditanggung_pasien' => $totalBiaya,
                    'jumlah_dibayar_pasien' => $totalBiaya,
                    'status_pembayaran' => 'Lunas',
                    'status_transaksi' => 'Terbuka',
                    'metode_bayar' => 'Tunai',
                    'tgl_pembayaran' => now(),
                ]);
                return;
            }

            $pembayaran = Pembayaran::create([
                'id_pembayaran' => 'BYR-' . date('Ymd') . '-' . str_pad((string) $seqByr, 3, '0', STR_PAD_LEFT),
                'kunjungan_id' => $kunjungan->id,
                'total_biaya' => $totalBiaya,
                'ditanggung_asuransi' => 0,
                'ditanggung_pasien' => $totalBiaya,
                'jumlah_dibayar_pasien' => 0,
                'status_pembayaran' => 'Menunggu Klaim',
                'status_transaksi' => 'Terbuka',
                'metode_bayar' => 'Asuransi',
            ]);

            $polisIds = array_values($request->input('polis_ids', []));
            $jumlahPolis = count($polisIds);

            foreach ($polisIds as $pIdx => $polisId) {
                $seqKlaim = (KlaimAsuransi::max('id') ?? 0) + 1;
                // Jika > 1 polis, bagi proporsional pengajuan secara adil atau gunakan input khusus jika ada
                $porsiTotal = 0.0;
                $komponenPengajuan = [];

                foreach (['Pendaftaran', 'Pemeriksaan', 'Tindakan', 'Obat'] as $jenis) {
                    $nilaiKomponen = (float) $rincian[$jenis];
                    if ($jumlahPolis === 1) {
                        $nom = $nilaiKomponen;
                    } else {
                        $base = floor(($nilaiKomponen / $jumlahPolis) * 100) / 100;
                        $nom = ($pIdx === 0) ? ($nilaiKomponen - $base * ($jumlahPolis - 1)) : $base;
                    }
                    $komponenPengajuan[$jenis] = $nom;
                    $porsiTotal += $nom;
                }

                $klaim = KlaimAsuransi::create([
                    'id_klaim' => 'KLM-' . date('Ymd') . '-' . str_pad((string) $seqKlaim, 3, '0', STR_PAD_LEFT),
                    'pembayaran_id' => $pembayaran->id,
                    'polis_asuransi_id' => $polisId,
                    'tgl_pengajuan' => Carbon::today()->toDateString(),
                    'total_diajukan' => $porsiTotal,
                    'total_disetujui' => 0,
                    'status_klaim' => 'Diajukan',
                ]);

                foreach ($komponenPengajuan as $jenis => $nominal) {
                    $seqDetail = (DetailKlaim::max('id') ?? 0) + 1;
                    DetailKlaim::create([
                        'id_detail_klaim' => 'DKL-' . date('Ymd') . '-' . str_pad((string) $seqDetail, 4, '0', STR_PAD_LEFT),
                        'klaim_asuransi_id' => $klaim->id,
                        'jenis_biaya' => $jenis,
                        'nominal_diajukan' => $nominal,
                        'nominal_disetujui' => 0,
                    ]);
                }
            }
        });

        $msg = $request->metode_bayar === 'Tunai'
            ? 'Pembayaran tunai berhasil dicatat (Lunas)! Anda dapat langsung menutup transaksi atau mencetak nota.'
            : 'Pengajuan klaim asuransi berhasil dikirim ke Perusahaan Asuransi. Menunggu verifikasi klaim.';

        return redirect('/kasir/pembayaran?kunjungan_id=' . $kunjungan->id)->with('success', $msg);
    }

    public function terimaSisa(Request $request, $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $sisa = max(0.0, (float) $pembayaran->ditanggung_pasien - (float) $pembayaran->jumlah_dibayar_pasien);

        if ($sisa <= 0) {
            $pembayaran->sinkronisasiStatusPembayaran();
            return back()->with('success', 'Tidak ada sisa tagihan pasien; status pembayaran diperbarui.');
        }

        $request->validate([
            'nominal_bayar' => 'required|numeric|min:' . $sisa,
        ]);

        $pembayaran->update([
            'jumlah_dibayar_pasien' => (float) $pembayaran->ditanggung_pasien,
            'status_pembayaran' => 'Lunas',
            'tgl_pembayaran' => now(),
        ]);

        return redirect('/kasir/pembayaran?kunjungan_id=' . $pembayaran->kunjungan_id)
            ->with('success', 'Pembayaran sisa tanggungan pasien sebesar Rp ' . number_format($sisa, 0, ',', '.') . ' diterima. Status kini Lunas.');
    }

    /**
     * Activity Diagram 6: Kasir meninjau perubahan diagnosis & menghitung ulang total biaya.
     */
    public function tinjauUlang($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->sinkronisasiStatusPembayaran();
        $pembayaran->update([
            'status_transaksi' => 'Terbuka',
            'catatan_tinjauan' => trim(($pembayaran->catatan_tinjauan ? $pembayaran->catatan_tinjauan . ' | ' : '') . 'Ditinjau kasir pada ' . now()->format('d/m/Y H:i')),
        ]);

        return redirect('/kasir/pembayaran?kunjungan_id=' . $pembayaran->kunjungan_id)
            ->with('success', 'Perubahan diagnosis & rincian biaya telah dihitung ulang dan diperbarui.');
    }

    public function tutupTransaksi($id)
    {
        $pembayaran = Pembayaran::with('klaimAsuransis')->findOrFail($id);

        if ($pembayaran->status_transaksi === 'Perlu Ditinjau') {
            return back()->with('error', 'Transaksi ditandai Perlu Ditinjau akibat perubahan diagnosis. Klik "Hitung Ulang & Tinjau" terlebih dahulu.');
        }

        if ($pembayaran->klaimAsuransis->where('status_klaim', 'Diajukan')->isNotEmpty()) {
            return back()->with('error', 'Masih ada klaim asuransi berstatus Diajukan. Tunggu hasil verifikasi asuransi.');
        }

        if ($pembayaran->status_pembayaran !== 'Lunas') {
            return back()->with('error', 'Transaksi hanya bisa ditutup jika seluruh biaya berstatus Lunas.');
        }

        $pembayaran->update([
            'status_transaksi' => 'Ditutup',
            'tgl_tutup' => now(),
        ]);

        return redirect('/kasir/pembayaran?kunjungan_id=' . $pembayaran->kunjungan_id)
            ->with('success', "Transaksi {$pembayaran->id_pembayaran} resmi Ditutup!");
    }

    public function cetakNota($id)
    {
        $pembayaran = Pembayaran::with([
            'kunjungan.pasien',
            'kunjungan.dokter',
            'kunjungan.pemeriksaan.activeDiagnoses.diagnosis',
            'kunjungan.pemeriksaan.detailTindakans.tindakan',
            'kunjungan.pemeriksaan.reseps.detailReseps.obat',
            'klaimAsuransis.polisAsuransi.asuransi',
        ])->findOrFail($id);

        $rincian = $pembayaran->kunjungan->hitungRincianBiaya();

        return view('kasir.nota', compact('pembayaran', 'rincian'));
    }
}
