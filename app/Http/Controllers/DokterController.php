<?php

namespace App\Http\Controllers;

use App\Models\DetailDiagnosis;
use App\Models\DetailResep;
use App\Models\DetailTindakan;
use App\Models\Diagnosis;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pemeriksaan;
use App\Models\Resep;
use App\Models\Tindakan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DokterController extends Controller
{
    // ==========================================
    // 1. PEMERIKSAAN PASIEN, DIAGNOSIS & TINDAKAN (Activity Diagram 3 & 6)
    // ==========================================

    public function pemeriksaan(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());
        $dokterId = $request->get('dokter_id');

        $dokters = Dokter::orderBy('nama_dokter')->get();

        $kunjungans = Kunjungan::with([
            'pasien',
            'dokter',
            'pemeriksaan.detailDiagnoses.diagnosis',
            'pemeriksaan.detailTindakans.tindakan',
            'pemeriksaan.reseps',
            'pembayaran',
        ])
            ->whereDate('tgl_kunjungan', $tanggal)
            ->where('status_kunjungan', '!=', 'Dibatalkan')
            ->when($dokterId, fn ($q) => $q->where('dokter_id', $dokterId))
            ->orderByRaw("CASE status_kunjungan WHEN 'Sedang Diperiksa' THEN 1 WHEN 'Terdaftar' THEN 2 WHEN 'Selesai Diperiksa' THEN 3 ELSE 4 END")
            ->orderBy('no_antrian')
            ->get();

        $selectedKunjungan = null;
        if ($request->filled('kunjungan_id')) {
            $selectedKunjungan = Kunjungan::with([
                'pasien.polisAsuransis.asuransi',
                'dokter',
                'pemeriksaan.detailDiagnoses.diagnosis',
                'pemeriksaan.detailTindakans.tindakan',
                'pemeriksaan.reseps.detailReseps.obat',
                'pembayaran',
            ])->find($request->kunjungan_id);
        } elseif ($kunjungans->isNotEmpty()) {
            $selectedKunjungan = $kunjungans->firstWhere('status_kunjungan', 'Sedang Diperiksa')
                ?? $kunjungans->firstWhere('status_kunjungan', 'Terdaftar')
                ?? $kunjungans->first();
        }

        $diagnoses = Diagnosis::orderBy('kode_icd')->get();
        $tindakans = Tindakan::orderBy('nama_tindakan')->get();

        return view('dokter.pemeriksaan', compact(
            'kunjungans',
            'selectedKunjungan',
            'dokters',
            'diagnoses',
            'tindakans',
            'tanggal',
            'dokterId'
        ));
    }

    public function panggilPasien($id)
    {
        $kunjungan = Kunjungan::with('pasien')->findOrFail($id);

        if ($kunjungan->status_kunjungan === 'Dibatalkan') {
            return back()->with('error', 'Kunjungan yang sudah dibatalkan tidak dapat dipanggil.');
        }

        if ($kunjungan->status_kunjungan === 'Terdaftar') {
            $kunjungan->update(['status_kunjungan' => 'Sedang Diperiksa']);
        }

        return redirect('/dokter/pemeriksaan?kunjungan_id=' . $kunjungan->id . '&tanggal=' . $kunjungan->tgl_kunjungan->toDateString())
            ->with('success', "Pasien {$kunjungan->pasien->nama} (Antrian #{$kunjungan->no_antrian}) dipanggil ke ruang pemeriksaan.");
    }

    public function storePemeriksaan(Request $request)
    {
        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungans,id',
            'keluhan' => 'required|string',
            'hasil_pemeriksaan' => 'required|string',
            'catatan' => 'nullable|string',
            'biaya_pemeriksaan' => 'required|numeric|min:0',
            'diagnosis_ids' => 'required|array|min:1',
            'diagnosis_ids.*' => 'required|exists:diagnoses,id',
            'diagnosis_jenis' => 'required|array',
            'tindakan_ids' => 'nullable|array',
            'tindakan_ids.*' => 'nullable|exists:tindakans,id',
            'tindakan_jumlah' => 'nullable|array',
        ]);

        $kunjungan = Kunjungan::with('pemeriksaan')->findOrFail($request->kunjungan_id);

        if ($kunjungan->status_kunjungan === 'Dibatalkan') {
            return back()->with('error', 'Kunjungan yang dibatalkan tidak dapat diperiksa.');
        }

        $pemeriksaan = DB::transaction(function () use ($request, $kunjungan) {
            $seq = (Pemeriksaan::max('id') ?? 0) + 1;
            $pemeriksaan = Pemeriksaan::updateOrCreate(
                ['kunjungan_id' => $kunjungan->id],
                [
                    'id_pemeriksaan' => $kunjungan->pemeriksaan->id_pemeriksaan ?? ('PMR-' . date('Ymd') . '-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT)),
                    'keluhan' => $request->keluhan,
                    'hasil_pemeriksaan' => $request->hasil_pemeriksaan,
                    'catatan' => $request->catatan,
                    'biaya_pemeriksaan' => $request->biaya_pemeriksaan,
                ]
            );

            // Reset initial diagnoses if belum ada transaksi, atau gunakan endpoint ubahDiagnosis jika sudah selesai
            if ($pemeriksaan->detailDiagnoses()->count() === 0) {
                $detailSeq = (DetailDiagnosis::max('id') ?? 0) + 1;
                foreach ($request->diagnosis_ids as $idx => $diagId) {
                    DetailDiagnosis::create([
                        'id_detail' => 'DDG-' . date('Ymd') . '-' . str_pad((string) ($detailSeq + $idx), 3, '0', STR_PAD_LEFT),
                        'pemeriksaan_id' => $pemeriksaan->id,
                        'diagnosis_id' => $diagId,
                        'jenis' => $request->diagnosis_jenis[$idx] ?? ($idx === 0 ? 'Utama' : 'Sekunder'),
                        'status_aktif' => true,
                    ]);
                }
            }

            // Tindakan medis
            $pemeriksaan->detailTindakans()->delete();
            if ($request->filled('tindakan_ids')) {
                foreach ($request->tindakan_ids as $idx => $tindakanId) {
                    if (!$tindakanId) {
                        continue;
                    }
                    $tindakan = Tindakan::find($tindakanId);
                    $qty = max(1, (int) ($request->tindakan_jumlah[$idx] ?? 1));
                    if ($tindakan) {
                        DetailTindakan::create([
                            'pemeriksaan_id' => $pemeriksaan->id,
                            'tindakan_id' => $tindakan->id,
                            'jumlah' => $qty,
                            'subtotal' => (float) $tindakan->tarif * $qty,
                        ]);
                    }
                }
            }

            $kunjungan->update(['status_kunjungan' => 'Selesai Diperiksa']);

            return $pemeriksaan;
        });

        return redirect('/dokter/pemeriksaan?kunjungan_id=' . $kunjungan->id . '&tanggal=' . $kunjungan->tgl_kunjungan->toDateString())
            ->with('success', "Pemeriksaan ({$pemeriksaan->id_pemeriksaan}), diagnosis, dan tindakan medis berhasil disimpan!");
    }

    /**
     * Activity Diagram 6: Perubahan Diagnosis Setelah Transaksi Dibuat.
     */
    public function ubahDiagnosis(Request $request, $pemeriksaanId)
    {
        $request->validate([
            'diagnosis_ids' => 'required|array|min:1',
            'diagnosis_ids.*' => 'required|exists:diagnoses,id',
            'diagnosis_jenis' => 'required|array',
            'catatan_perubahan' => 'required|string|max:255',
            'tindakan_ids' => 'nullable|array',
            'tindakan_ids.*' => 'nullable|exists:tindakans,id',
            'tindakan_jumlah' => 'nullable|array',
        ]);

        $pemeriksaan = Pemeriksaan::with(['kunjungan.pembayaran', 'detailDiagnoses'])->findOrFail($pemeriksaanId);

        $transaksiDitandai = false;

        DB::transaction(function () use ($request, $pemeriksaan, &$transaksiDitandai) {
            // 1. Simpan diagnosis lama sebagai riwayat (status_aktif = false, tgl_diubah = now)
            DetailDiagnosis::where('pemeriksaan_id', $pemeriksaan->id)
                ->where('status_aktif', true)
                ->update([
                    'status_aktif' => false,
                    'tgl_diubah' => now(),
                    'catatan_perubahan' => $request->catatan_perubahan,
                ]);

            // 2. Simpan diagnosis baru (status_aktif = true)
            $detailSeq = (DetailDiagnosis::max('id') ?? 0) + 1;
            foreach ($request->diagnosis_ids as $idx => $diagId) {
                DetailDiagnosis::create([
                    'id_detail' => 'DDG-' . date('Ymd') . '-' . str_pad((string) ($detailSeq + $idx), 3, '0', STR_PAD_LEFT) . '-' . rand(10, 99),
                    'pemeriksaan_id' => $pemeriksaan->id,
                    'diagnosis_id' => $diagId,
                    'jenis' => $request->diagnosis_jenis[$idx] ?? ($idx === 0 ? 'Utama' : 'Sekunder'),
                    'status_aktif' => true,
                    'catatan_perubahan' => $request->catatan_perubahan,
                ]);
            }

            // Opsional perbarui tindakan jika ikut disesuaikan
            if ($request->has('tindakan_ids')) {
                $pemeriksaan->detailTindakans()->delete();
                foreach ((array) $request->tindakan_ids as $idx => $tindakanId) {
                    if (!$tindakanId) {
                        continue;
                    }
                    $tindakan = Tindakan::find($tindakanId);
                    $qty = max(1, (int) ($request->tindakan_jumlah[$idx] ?? 1));
                    if ($tindakan) {
                        DetailTindakan::create([
                            'pemeriksaan_id' => $pemeriksaan->id,
                            'tindakan_id' => $tindakan->id,
                            'jumlah' => $qty,
                            'subtotal' => (float) $tindakan->tarif * $qty,
                        ]);
                    }
                }
            }

            // 3. Cek apakah transaksi pembayaran sudah dibuat -> tandai perlu ditinjau
            $pembayaran = $pemeriksaan->kunjungan->pembayaran;
            if ($pembayaran) {
                $pembayaran->update([
                    'status_transaksi' => 'Perlu Ditinjau',
                    'catatan_tinjauan' => 'Diagnosis diperbarui oleh dokter pada ' . now()->format('d/m/Y H:i') . ': ' . $request->catatan_perubahan,
                ]);
                $transaksiDitandai = true;
            }
        });

        $msg = 'Diagnosis berhasil diperbarui & riwayat diagnosis lama telah dicatat.';
        if ($transaksiDitandai) {
            $msg .= ' Karena transaksi pembayaran sudah dibuat, status transaksi ditandai "Perlu Ditinjau" untuk Petugas Kasir.';
        }

        return back()->with('success', $msg);
    }

    // ==========================================
    // 2. PENGELOLAAN RESEP OBAT (Activity Diagram 3)
    // ==========================================

    public function resep(Request $request)
    {
        $pemeriksaans = Pemeriksaan::with([
            'kunjungan.pasien',
            'kunjungan.dokter',
            'activeDiagnoses.diagnosis',
            'reseps.detailReseps.obat',
        ])
            ->latest()
            ->get();

        $selectedPemeriksaanId = $request->get('pemeriksaan_id');
        $obats = Obat::orderBy('nama_obat')->get();
        $reseps = Resep::with(['pemeriksaan.kunjungan.pasien', 'pemeriksaan.kunjungan.dokter', 'detailReseps.obat'])
            ->latest()
            ->get();

        return view('dokter.resep', compact('pemeriksaans', 'selectedPemeriksaanId', 'obats', 'reseps'));
    }

    public function storeResep(Request $request)
    {
        $request->validate([
            'pemeriksaan_id' => 'required|exists:pemeriksaans,id',
            'obat_ids' => 'required|array|min:1',
            'obat_ids.*' => 'required|exists:obat,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
            'aturan_pakai' => 'required|array',
            'aturan_pakai.*' => 'required|string|max:255',
        ]);

        $stokHabisList = [];

        $resep = DB::transaction(function () use ($request, &$stokHabisList) {
            $seq = (Resep::max('id') ?? 0) + 1;
            $resep = Resep::create([
                'id_resep' => 'RSP-' . date('Ymd') . '-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT),
                'pemeriksaan_id' => $request->pemeriksaan_id,
                'tgl_resep' => Carbon::today()->toDateString(),
                'status_tebus' => 'Belum Ditebus',
            ]);

            foreach ($request->obat_ids as $idx => $obatId) {
                $obat = Obat::findOrFail($obatId);
                $qty = (int) ($request->jumlah[$idx] ?? 1);
                $aturan = trim((string) ($request->aturan_pakai[$idx] ?? '3x1 sesudah makan'));

                if ($obat->stok < $qty) {
                    $stokHabisList[] = "{$obat->nama_obat} (stok: {$obat->stok}, diminta: {$qty})";
                }

                DetailResep::create([
                    'resep_id' => $resep->id,
                    'obat_id' => $obat->id,
                    'jumlah' => $qty,
                    'aturan_pakai' => $aturan,
                    'subtotal' => (float) $obat->harga * $qty,
                ]);
            }

            return $resep;
        });

        if (!empty($stokHabisList)) {
            return redirect('/dokter/resep?pemeriksaan_id=' . $request->pemeriksaan_id)
                ->with('warning', "Peringatan Stok Obat Habis/Kurang: " . implode(', ', $stokHabisList) . ". Resep {$resep->id_resep} tetap disimpan dengan status 'Belum Ditebus'.");
        }

        return redirect('/dokter/resep?pemeriksaan_id=' . $request->pemeriksaan_id)
            ->with('success', "Resep {$resep->id_resep} berhasil diterbitkan ke kasir dengan status 'Belum Ditebus'.");
    }
}
