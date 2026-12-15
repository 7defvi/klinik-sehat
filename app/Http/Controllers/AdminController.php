<?php

namespace App\Http\Controllers;

use App\Models\Asuransi;
use App\Models\Diagnosis;
use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\KehadiranDokter;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\PemindahanDokter;
use App\Models\PolisAsuransi;
use App\Models\Tindakan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function namaHariIndonesia(string $tanggal): string
    {
        $map = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        return $map[Carbon::parse($tanggal)->dayOfWeek];
    }

    // ==========================================
    // 1. PENDAFTARAN PASIEN & KUNJUNGAN (Activity Diagram 1)
    // ==========================================

    public function pendaftaran(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());
        $hariIni = $this->namaHariIndonesia($tanggal);
        $cari = trim((string) $request->get('cari', ''));

        $pasiens = Pasien::with(['polisAsuransis.asuransi'])
            ->orderBy('nama')
            ->get();

        $foundPasien = null;
        if ($request->filled('pasien_id')) {
            $foundPasien = Pasien::with(['polisAsuransis.asuransi'])->find($request->pasien_id);
        } elseif ($cari !== '') {
            $foundPasien = Pasien::with(['polisAsuransis.asuransi'])
                ->where('no_identitas', $cari)
                ->orWhere('nama', 'like', "%{$cari}%")
                ->first();
        }

        $dokters = Dokter::with([
            'jadwalPraktiks',
            'kehadiranDokters' => fn ($q) => $q->whereDate('tanggal', $tanggal),
        ])->orderBy('nama_dokter')->get();

        $kunjungans = Kunjungan::with(['pasien', 'dokter', 'pemindahanDokters.dokterAsal'])
            ->whereDate('tgl_kunjungan', $tanggal)
            ->orderBy('no_antrian')
            ->get();

        $asuransis = Asuransi::orderBy('nama_perusahaan')->get();

        return view('admin.pendaftaran', compact(
            'pasiens',
            'foundPasien',
            'dokters',
            'kunjungans',
            'asuransis',
            'tanggal',
            'hariIni',
            'cari'
        ));
    }

    public function cariPasienJson(Request $request)
    {
        $keyword = trim((string) $request->get('q', ''));
        if ($keyword === '') {
            return response()->json(['found' => false, 'data' => null]);
        }

        $pasien = Pasien::with(['polisAsuransis.asuransi'])
            ->where('no_identitas', $keyword)
            ->orWhere('nama', 'like', "%{$keyword}%")
            ->first();

        if (!$pasien) {
            return response()->json(['found' => false, 'data' => null]);
        }

        return response()->json([
            'found' => true,
            'data' => [
                'id' => $pasien->id,
                'id_pasien' => $pasien->id_pasien,
                'no_identitas' => $pasien->no_identitas,
                'nama' => $pasien->nama,
                'jenis_kelamin' => $pasien->jenis_kelamin,
                'tgl_lahir' => optional($pasien->tgl_lahir)->format('Y-m-d'),
                'no_telp' => $pasien->no_telp,
                'alamat' => $pasien->alamat,
                'polis' => $pasien->polisAsuransis->where('status_aktif', true)->values()->map(fn ($p) => [
                    'asuransi' => $p->asuransi->nama_perusahaan ?? '-',
                    'no_polis' => $p->no_polis,
                ]),
            ],
        ]);
    }

    public function storePendaftaran(Request $request)
    {
        $request->validate([
            'no_identitas' => 'required|string|max:30',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'nullable|string|max:20',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:20',
            'tgl_lahir' => 'required|date',
            'dokter_id' => 'required|exists:dokters,id',
            'tgl_kunjungan' => 'required|date',
            'biaya_pendaftaran' => 'nullable|numeric|min:0',
            'keluhan_awal' => 'nullable|string',
            'asuransi_id' => 'nullable|exists:asuransis,id',
            'no_polis' => 'nullable|string|max:100',
        ]);

        $dokter = Dokter::with('jadwalPraktiks')->findOrFail($request->dokter_id);
        $tglKunjungan = Carbon::parse($request->tgl_kunjungan)->toDateString();
        $hari = $this->namaHariIndonesia($tglKunjungan);

        // Cek Jadwal Praktik dokter pada hari kunjungan
        $jadwal = $dokter->jadwalPraktiks->firstWhere('hari', $hari);
        if (!$jadwal) {
            $hariTersedia = $dokter->jadwalPraktiks->pluck('hari')->implode(', ') ?: 'Belum diatur';
            return back()->withInput()->with('error', "Dokter {$dokter->nama_dokter} tidak memiliki jadwal praktik di hari {$hari}. Jadwal tersedia: {$hariTersedia}.");
        }

        // Cek Kehadiran Dokter pada tanggal tersebut
        $kehadiran = KehadiranDokter::where('dokter_id', $dokter->id)
            ->whereDate('tanggal', $tglKunjungan)
            ->first();

        $statusKehadiran = $kehadiran ? $kehadiran->status_kehadiran : $dokter->status_kehadiran;
        if ($statusKehadiran !== 'Hadir / Praktek' && $tglKunjungan === Carbon::today()->toDateString()) {
            return back()->withInput()->with('error', "Dokter {$dokter->nama_dokter} berstatus '{$statusKehadiran}' pada {$tglKunjungan}. Silakan pilih dokter lain yang hadir.");
        }
        if ($kehadiran && $kehadiran->status_kehadiran !== 'Hadir / Praktek') {
            return back()->withInput()->with('error', "Dokter {$dokter->nama_dokter} berstatus '{$kehadiran->status_kehadiran}' pada {$tglKunjungan}. Silakan pilih dokter lain.");
        }

        $kunjungan = DB::transaction(function () use ($request, $dokter, $tglKunjungan) {
            $pasien = Pasien::where('no_identitas', $request->no_identitas)->first();
            if (!$pasien) {
                $nextNum = (Pasien::max('id') ?? 0) + 1;
                $pasien = Pasien::create([
                    'id_pasien' => 'PSN-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT),
                    'no_identitas' => $request->no_identitas,
                    'nama' => $request->nama,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'alamat' => $request->alamat,
                    'no_telp' => $request->no_telp,
                    'tgl_lahir' => $request->tgl_lahir,
                ]);
            } else {
                $pasien->update([
                    'nama' => $request->nama,
                    'jenis_kelamin' => $request->jenis_kelamin ?? $pasien->jenis_kelamin,
                    'alamat' => $request->alamat,
                    'no_telp' => $request->no_telp,
                    'tgl_lahir' => $request->tgl_lahir,
                ]);
            }

            if ($request->filled('asuransi_id') && $request->filled('no_polis')) {
                PolisAsuransi::firstOrCreate(
                    [
                        'pasien_id' => $pasien->id,
                        'asuransi_id' => $request->asuransi_id,
                        'no_polis' => trim($request->no_polis),
                    ],
                    [
                        'id_polis' => 'POL-' . str_pad((string) ((PolisAsuransi::max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT),
                        'status_aktif' => true,
                    ]
                );
            }

            $maxAntrian = Kunjungan::where('dokter_id', $dokter->id)
                ->whereDate('tgl_kunjungan', $tglKunjungan)
                ->max('no_antrian') ?? 0;

            $seqKunjungan = (Kunjungan::max('id') ?? 0) + 1;

            return Kunjungan::create([
                'id_kunjungan' => 'KNJ-' . date('Ymd', strtotime($tglKunjungan)) . '-' . str_pad((string) $seqKunjungan, 3, '0', STR_PAD_LEFT),
                'pasien_id' => $pasien->id,
                'dokter_id' => $dokter->id,
                'tgl_kunjungan' => $tglKunjungan,
                'status_kunjungan' => 'Terdaftar',
                'biaya_pendaftaran' => $request->filled('biaya_pendaftaran') ? $request->biaya_pendaftaran : 25000,
                'no_antrian' => $maxAntrian + 1,
                'keluhan_awal' => $request->keluhan_awal,
            ]);
        });

        return redirect('/admin/pendaftaran?tanggal=' . $tglKunjungan)
            ->with('success', "Kunjungan {$kunjungan->id_kunjungan} berhasil didaftarkan! No. Antrian: #{$kunjungan->no_antrian} ({$dokter->nama_dokter}).");
    }

    public function batalkanKunjungan($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);

        if ($kunjungan->status_kunjungan !== 'Terdaftar') {
            return back()->with('error', 'Hanya kunjungan berstatus Terdaftar yang dapat dibatalkan.');
        }

        $kunjungan->update(['status_kunjungan' => 'Dibatalkan']);

        return back()->with('success', "Kunjungan {$kunjungan->id_kunjungan} berhasil dibatalkan.");
    }

    // ==========================================
    // 2. DATA PASIEN & POLIS ASURANSI
    // ==========================================

    public function indexPasien(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $pasiens = Pasien::with(['polisAsuransis.asuransi', 'kunjungans'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('no_identitas', 'like', "%{$q}%")
                    ->orWhere('id_pasien', 'like', "%{$q}%");
            })
            ->latest()
            ->get();

        $asuransis = Asuransi::orderBy('nama_perusahaan')->get();

        return view('admin.pasien', compact('pasiens', 'asuransis', 'q'));
    }

    public function storePasien(Request $request)
    {
        $request->validate([
            'no_identitas' => 'required|string|max:30|unique:pasiens,no_identitas',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'nullable|string|max:20',
            'tgl_lahir' => 'required|date',
            'no_telp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $nextNum = (Pasien::max('id') ?? 0) + 1;
        Pasien::create([
            'id_pasien' => 'PSN-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT),
            'no_identitas' => $request->no_identitas,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tgl_lahir' => $request->tgl_lahir,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
        ]);

        return back()->with('success', 'Data pasien baru berhasil ditambahkan!');
    }

    public function updatePasien(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);
        $request->validate([
            'no_identitas' => 'required|string|max:30|unique:pasiens,no_identitas,' . $pasien->id,
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'nullable|string|max:20',
            'tgl_lahir' => 'required|date',
            'no_telp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $pasien->update($request->only(['no_identitas', 'nama', 'jenis_kelamin', 'tgl_lahir', 'no_telp', 'alamat']));

        return back()->with('success', 'Data pasien berhasil diperbarui!');
    }

    public function storePolis(Request $request, $pasienId)
    {
        $pasien = Pasien::findOrFail($pasienId);
        $request->validate([
            'asuransi_id' => 'required|exists:asuransis,id',
            'no_polis' => 'required|string|max:100',
        ]);

        $nextNum = (PolisAsuransi::max('id') ?? 0) + 1;
        PolisAsuransi::create([
            'id_polis' => 'POL-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT),
            'pasien_id' => $pasien->id,
            'asuransi_id' => $request->asuransi_id,
            'no_polis' => trim($request->no_polis),
            'status_aktif' => true,
        ]);

        return back()->with('success', "Polis asuransi berhasil ditambahkan untuk pasien {$pasien->nama}.");
    }

    public function togglePolis($id)
    {
        $polis = PolisAsuransi::findOrFail($id);
        $polis->update(['status_aktif' => !$polis->status_aktif]);

        return back()->with('success', 'Status keaktifan polis asuransi diperbarui.');
    }

    // ==========================================
    // 3. KELOLA DATA DOKTER & JADWAL PRAKTIK
    // ==========================================

    public function indexDokter()
    {
        $dokters = Dokter::with('jadwalPraktiks')->orderBy('nama_dokter')->get();

        return view('admin.dokter', compact('dokters'));
    }

    public function storeDokter(Request $request)
    {
        $request->validate([
            'nama_dokter' => 'required|string|max:100',
            'spesialis' => 'required|string|max:50',
            'tarif_konsultasi' => 'nullable|numeric|min:0',
        ]);

        $nextNum = (Dokter::max('id') ?? 0) + 1;
        Dokter::create([
            'id_dokter' => 'DOK-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT),
            'nama_dokter' => $request->nama_dokter,
            'spesialis' => $request->spesialis,
            'tarif_konsultasi' => $request->filled('tarif_konsultasi') ? $request->tarif_konsultasi : 50000,
            'status_kehadiran' => 'Hadir / Praktek',
        ]);

        return back()->with('success', 'Data dokter baru berhasil ditambahkan!');
    }

    public function editDokter($id)
    {
        $dokter = Dokter::with('jadwalPraktiks')->find($id);
        $dokters = Dokter::with('jadwalPraktiks')->orderBy('nama_dokter')->get();

        if (!$dokter) {
            return redirect('/admin/dokter')->with('error', 'Data dokter tidak ditemukan.');
        }

        return view('admin.dokter', compact('dokter', 'dokters'));
    }

    public function updateDokter(Request $request, $id)
    {
        $dokter = Dokter::findOrFail($id);
        $request->validate([
            'nama_dokter' => 'required|string|max:100',
            'spesialis' => 'required|string|max:50',
            'tarif_konsultasi' => 'nullable|numeric|min:0',
        ]);

        $dokter->update([
            'nama_dokter' => $request->nama_dokter,
            'spesialis' => $request->spesialis,
            'tarif_konsultasi' => $request->filled('tarif_konsultasi') ? $request->tarif_konsultasi : $dokter->tarif_konsultasi,
        ]);

        return redirect('/admin/dokter')->with('success', 'Data dokter berhasil diperbarui!');
    }

    public function destroyDokter($id)
    {
        Dokter::where('id', $id)->delete();

        return back()->with('success', 'Data dokter berhasil dihapus dari sistem.');
    }

    public function storeJadwal(Request $request, $dokterId)
    {
        $dokter = Dokter::findOrFail($dokterId);
        $request->validate([
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        $nextNum = (JadwalPraktik::max('id') ?? 0) + 1;
        JadwalPraktik::updateOrCreate(
            ['dokter_id' => $dokter->id, 'hari' => $request->hari],
            [
                'id_jadwal' => 'JDW-' . $dokter->id . '-' . $nextNum,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
            ]
        );

        return back()->with('success', "Jadwal praktik hari {$request->hari} untuk {$dokter->nama_dokter} disimpan.");
    }

    public function destroyJadwal($id)
    {
        JadwalPraktik::where('id', $id)->delete();

        return back()->with('success', 'Jadwal praktik berhasil dihapus.');
    }

    // ==========================================
    // 4. KEHADIRAN DOKTER & PEMINDAHAN PASIEN (Activity Diagram 2)
    // ==========================================

    public function kehadiran(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());
        $hari = $this->namaHariIndonesia($tanggal);

        $dokters = Dokter::with([
            'jadwalPraktiks' => fn ($q) => $q->where('hari', $hari),
            'kehadiranDokters' => fn ($q) => $q->whereDate('tanggal', $tanggal),
            'kunjungans' => fn ($q) => $q->whereDate('tgl_kunjungan', $tanggal)
                ->where('status_kunjungan', 'Terdaftar')
                ->with('pasien'),
        ])->orderBy('nama_dokter')->get();

        // Dokter pengganti yang terjadwal pada hari tersebut & hadir
        $dokterPenggantis = $dokters->filter(function ($d) {
            $hadirHariIni = $d->kehadiranDokters->first();
            $status = $hadirHariIni ? $hadirHariIni->status_kehadiran : $d->status_kehadiran;

            return $d->jadwalPraktiks->isNotEmpty() && $status === 'Hadir / Praktek';
        });

        // Kunjungan terdampak pada dokter yang tidak hadir pada tanggal terpilih
        $dokterTidakHadirIds = $dokters->filter(function ($d) {
            $hadirHariIni = $d->kehadiranDokters->first();
            $status = $hadirHariIni ? $hadirHariIni->status_kehadiran : $d->status_kehadiran;

            return $status !== 'Hadir / Praktek';
        })->pluck('id');

        $kunjunganTerdampak = Kunjungan::with(['pasien', 'dokter'])
            ->whereDate('tgl_kunjungan', $tanggal)
            ->where('status_kunjungan', 'Terdaftar')
            ->whereIn('dokter_id', $dokterTidakHadirIds)
            ->orderBy('no_antrian')
            ->get();

        $riwayatPemindahan = PemindahanDokter::with(['kunjungan.pasien', 'dokterAsal', 'dokterTujuan'])
            ->latest('tgl_pindah')
            ->limit(20)
            ->get();

        return view('admin.kehadiran', compact(
            'dokters',
            'dokterPenggantis',
            'kunjunganTerdampak',
            'riwayatPemindahan',
            'tanggal',
            'hari'
        ));
    }

    public function updateKehadiran(Request $request, $id)
    {
        $request->validate([
            'status_kehadiran' => 'required|string|max:30',
            'tanggal' => 'nullable|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $dokter = Dokter::findOrFail($id);
        $tanggal = Carbon::parse($request->get('tanggal', Carbon::today()->toDateString()))->toDateString();

        $kehadiran = KehadiranDokter::where('dokter_id', $dokter->id)
            ->whereDate('tanggal', $tanggal)
            ->first();

        if ($kehadiran) {
            $kehadiran->update([
                'status_kehadiran' => $request->status_kehadiran,
                'keterangan' => $request->keterangan,
            ]);
        } else {
            KehadiranDokter::create([
                'id_kehadiran' => 'KHD-' . $dokter->id . '-' . date('Ymd', strtotime($tanggal)),
                'dokter_id' => $dokter->id,
                'tanggal' => $tanggal,
                'status_kehadiran' => $request->status_kehadiran,
                'keterangan' => $request->keterangan,
            ]);
        }

        if ($tanggal === Carbon::today()->toDateString()) {
            $dokter->update(['status_kehadiran' => $request->status_kehadiran]);
        }

        $terdampak = Kunjungan::where('dokter_id', $dokter->id)
            ->whereDate('tgl_kunjungan', $tanggal)
            ->where('status_kunjungan', 'Terdaftar')
            ->count();

        if ($request->status_kehadiran !== 'Hadir / Praktek' && $terdampak > 0) {
            return redirect('/admin/kehadiran?tanggal=' . $tanggal)
                ->with('warning', "Status {$dokter->nama_dokter} diubah menjadi '{$request->status_kehadiran}'. Terdapat {$terdampak} kunjungan pasien terdampak yang perlu dipindahkan ke dokter pengganti atau dibatalkan.");
        }

        return redirect('/admin/kehadiran?tanggal=' . $tanggal)
            ->with('success', "Status kehadiran {$dokter->nama_dokter} pada {$tanggal} berhasil diperbarui!");
    }

    public function pindahkanKunjungan(Request $request)
    {
        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungans,id',
            'dokter_tujuan_id' => 'required|exists:dokters,id',
            'alasan' => 'required|string|max:255',
        ]);

        $kunjungan = Kunjungan::with('dokter')->findOrFail($request->kunjungan_id);
        $dokterTujuan = Dokter::findOrFail($request->dokter_tujuan_id);

        if ($kunjungan->dokter_id === $dokterTujuan->id) {
            return back()->with('error', 'Dokter tujuan harus berbeda dengan dokter asal.');
        }

        if ($kunjungan->status_kunjungan !== 'Terdaftar') {
            return back()->with('error', 'Hanya kunjungan berstatus Terdaftar yang dapat dipindahkan.');
        }

        DB::transaction(function () use ($kunjungan, $dokterTujuan, $request) {
            $dokterAsalId = $kunjungan->dokter_id;
            $nextSeq = (PemindahanDokter::max('id') ?? 0) + 1;

            PemindahanDokter::create([
                'id_pemindahan' => 'PMD-' . date('Ymd') . '-' . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT),
                'kunjungan_id' => $kunjungan->id,
                'dokter_asal_id' => $dokterAsalId,
                'dokter_tujuan_id' => $dokterTujuan->id,
                'tgl_pindah' => now(),
                'alasan' => $request->alasan,
            ]);

            $maxAntrianTujuan = Kunjungan::where('dokter_id', $dokterTujuan->id)
                ->whereDate('tgl_kunjungan', $kunjungan->tgl_kunjungan)
                ->max('no_antrian') ?? 0;

            $kunjungan->update([
                'dokter_id' => $dokterTujuan->id,
                'no_antrian' => $maxAntrianTujuan + 1,
            ]);
        });

        return back()->with('success', "Kunjungan {$kunjungan->id_kunjungan} berhasil dipindahkan ke {$dokterTujuan->nama_dokter} dan dicatat dalam riwayat pemindahan.");
    }

    // ==========================================
    // 5. MASTER DATA KLINIK (Obat, Tindakan, Diagnosis, Asuransi)
    // ==========================================

    public function masterData()
    {
        $obats = Obat::orderBy('nama_obat')->get();
        $tindakans = Tindakan::orderBy('nama_tindakan')->get();
        $diagnoses = Diagnosis::orderBy('kode_icd')->get();
        $asuransis = Asuransi::orderBy('nama_perusahaan')->get();

        return view('admin.master', compact('obats', 'tindakans', 'diagnoses', 'asuransis'));
    }

    // --- OBAT ---
    public function storeObat(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:150',
            'satuan' => 'required|string|max:30',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $next = (Obat::max('id') ?? 0) + 1;
        Obat::create([
            'id_obat' => 'OBT-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT),
            'nama_obat' => $request->nama_obat,
            'satuan' => $request->satuan,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return back()->with('success', 'Data obat berhasil ditambahkan!');
    }

    public function updateStokObat(Request $request, $id)
    {
        $obat = Obat::findOrFail($id);
        $request->validate([
            'nama_obat' => 'nullable|string|max:150',
            'satuan' => 'nullable|string|max:30',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        $obat->update([
            'nama_obat' => $request->filled('nama_obat') ? $request->nama_obat : $obat->nama_obat,
            'satuan' => $request->filled('satuan') ? $request->satuan : $obat->satuan,
            'stok' => $request->stok,
            'harga' => $request->harga,
        ]);

        return back()->with('success', "Data {$obat->nama_obat} berhasil diperbarui.");
    }

    public function destroyObat($id)
    {
        $obat = Obat::findOrFail($id);
        try {
            $obat->delete();
            return back()->with('success', "Data obat {$obat->nama_obat} berhasil dihapus.");
        } catch (\Throwable $e) {
            return back()->with('error', "Obat {$obat->nama_obat} tidak dapat dihapus karena sudah dipakai pada data resep/transaksi.");
        }
    }

    // --- TINDAKAN MEDIS ---
    public function storeTindakan(Request $request)
    {
        $request->validate([
            'nama_tindakan' => 'required|string|max:200',
            'tarif' => 'required|numeric|min:0',
        ]);
        $next = (Tindakan::max('id') ?? 0) + 1;
        Tindakan::create([
            'id_tindakan' => 'TDK-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT),
            'nama_tindakan' => $request->nama_tindakan,
            'tarif' => $request->tarif,
        ]);

        return back()->with('success', 'Master tindakan medis berhasil ditambahkan!');
    }

    public function updateTindakan(Request $request, $id)
    {
        $tindakan = Tindakan::findOrFail($id);
        $request->validate([
            'nama_tindakan' => 'required|string|max:200',
            'tarif' => 'required|numeric|min:0',
        ]);

        $tindakan->update($request->only(['nama_tindakan', 'tarif']));

        return back()->with('success', "Tindakan medis {$tindakan->nama_tindakan} berhasil diperbarui!");
    }

    public function destroyTindakan($id)
    {
        $tindakan = Tindakan::findOrFail($id);
        try {
            $tindakan->delete();
            return back()->with('success', "Tindakan medis {$tindakan->nama_tindakan} berhasil dihapus.");
        } catch (\Throwable $e) {
            return back()->with('error', "Tindakan {$tindakan->nama_tindakan} tidak dapat dihapus karena sudah tercatat pada pemeriksaan.");
        }
    }

    // --- DIAGNOSIS ICD-10 ---
    public function storeDiagnosis(Request $request)
    {
        $request->validate([
            'kode_icd' => 'required|string|max:20',
            'nama_diagnosis' => 'required|string|max:255',
        ]);
        $next = (Diagnosis::max('id') ?? 0) + 1;
        Diagnosis::create([
            'id_diagnosis' => 'DGN-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT),
            'kode_icd' => strtoupper(trim($request->kode_icd)),
            'nama_diagnosis' => $request->nama_diagnosis,
        ]);

        return back()->with('success', 'Master diagnosis ICD berhasil ditambahkan!');
    }

    public function updateDiagnosis(Request $request, $id)
    {
        $diagnosis = Diagnosis::findOrFail($id);
        $request->validate([
            'kode_icd' => 'required|string|max:20',
            'nama_diagnosis' => 'required|string|max:255',
        ]);

        $diagnosis->update([
            'kode_icd' => strtoupper(trim($request->kode_icd)),
            'nama_diagnosis' => $request->nama_diagnosis,
        ]);

        return back()->with('success', "Diagnosis {$diagnosis->kode_icd} berhasil diperbarui!");
    }

    public function destroyDiagnosis($id)
    {
        $diagnosis = Diagnosis::findOrFail($id);
        try {
            $diagnosis->delete();
            return back()->with('success', "Diagnosis {$diagnosis->kode_icd} berhasil dihapus.");
        } catch (\Throwable $e) {
            return back()->with('error', "Diagnosis {$diagnosis->kode_icd} tidak dapat dihapus karena sudah dipakai pada rekam medis.");
        }
    }

    // --- PERUSAHAAN ASURANSI ---
    public function storeAsuransi(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'kode_perusahaan' => 'nullable|string|max:30',
        ]);
        $next = (Asuransi::max('id') ?? 0) + 1;
        Asuransi::create([
            'id_asuransi' => 'ASR-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT),
            'nama_perusahaan' => $request->nama_perusahaan,
            'kode_perusahaan' => strtoupper(trim((string) $request->kode_perusahaan)),
        ]);

        return back()->with('success', 'Perusahaan asuransi mitra berhasil ditambahkan!');
    }

    public function updateAsuransi(Request $request, $id)
    {
        $asuransi = Asuransi::findOrFail($id);
        $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'kode_perusahaan' => 'nullable|string|max:30',
        ]);

        $asuransi->update([
            'nama_perusahaan' => $request->nama_perusahaan,
            'kode_perusahaan' => strtoupper(trim((string) $request->kode_perusahaan)),
        ]);

        return back()->with('success', "Perusahaan asuransi {$asuransi->nama_perusahaan} berhasil diperbarui!");
    }

    public function destroyAsuransi($id)
    {
        $asuransi = Asuransi::findOrFail($id);
        try {
            $asuransi->delete();
            return back()->with('success', "Perusahaan asuransi {$asuransi->nama_perusahaan} berhasil dihapus.");
        } catch (\Throwable $e) {
            return back()->with('error', "Asuransi {$asuransi->nama_perusahaan} tidak dapat dihapus karena sudah terhubung ke polis/klaim.");
        }
    }
}