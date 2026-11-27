<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\KehadiranDokter;
use App\Models\KlaimAsuransi;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Resep;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;
        $today = Carbon::today()->toDateString();

        if ($role === 'admin') {
            $totalPasien = Pasien::count();
            $totalDokter = Dokter::count();
            $dokterHadir = Dokter::where('status_kehadiran', 'Hadir / Praktek')->count();
            $kunjunganHariIni = Kunjungan::whereDate('tgl_kunjungan', $today)->count();
            $antreanAktif = Kunjungan::whereDate('tgl_kunjungan', $today)
                ->whereIn('status_kunjungan', ['Terdaftar', 'Sedang Diperiksa'])
                ->count();

            $kunjunganTerbaru = Kunjungan::with(['pasien', 'dokter'])
                ->whereDate('tgl_kunjungan', $today)
                ->orderBy('no_antrian')
                ->limit(8)
                ->get();

            $dokterTidakHadirIds = KehadiranDokter::whereDate('tanggal', $today)
                ->where('status_kehadiran', '!=', 'Hadir / Praktek')
                ->pluck('dokter_id');

            $kunjunganTerdampakCount = Kunjungan::whereDate('tgl_kunjungan', $today)
                ->where('status_kunjungan', 'Terdaftar')
                ->whereIn('dokter_id', $dokterTidakHadirIds)
                ->count();

            return view('admin.index', compact(
                'totalPasien',
                'totalDokter',
                'dokterHadir',
                'kunjunganHariIni',
                'antreanAktif',
                'kunjunganTerbaru',
                'kunjunganTerdampakCount'
            ));
        }

        if ($role === 'dokter') {
            $antreanMenunggu = Kunjungan::whereDate('tgl_kunjungan', $today)
                ->where('status_kunjungan', 'Terdaftar')
                ->count();
            $sedangDiperiksa = Kunjungan::whereDate('tgl_kunjungan', $today)
                ->where('status_kunjungan', 'Sedang Diperiksa')
                ->count();
            $selesaiDiperiksa = Kunjungan::whereDate('tgl_kunjungan', $today)
                ->where('status_kunjungan', 'Selesai Diperiksa')
                ->count();
            $resepHariIni = Resep::whereDate('tgl_resep', $today)->count();
            $obatHabisCount = Obat::where('stok', '<=', 5)->count();

            $daftarAntrean = Kunjungan::with(['pasien', 'dokter', 'pemeriksaan'])
                ->whereDate('tgl_kunjungan', $today)
                ->where('status_kunjungan', '!=', 'Dibatalkan')
                ->orderByRaw("CASE status_kunjungan WHEN 'Sedang Diperiksa' THEN 1 WHEN 'Terdaftar' THEN 2 WHEN 'Selesai Diperiksa' THEN 3 ELSE 4 END")
                ->orderBy('no_antrian')
                ->limit(8)
                ->get();

            return view('dashboard', compact(
                'antreanMenunggu',
                'sedangDiperiksa',
                'selesaiDiperiksa',
                'resepHariIni',
                'obatHabisCount',
                'daftarAntrean'
            ));
        }

        if ($role === 'kasir') {
            $siapBayar = Kunjungan::where('status_kunjungan', 'Selesai Diperiksa')
                ->whereDoesntHave('pembayaran')
                ->count();
            $resepBelumDitebus = Resep::where('status_tebus', 'Belum Ditebus')->count();
            $perluDitinjau = Pembayaran::where('status_transaksi', 'Perlu Ditinjau')->count();
            $menungguKlaim = Pembayaran::where('status_pembayaran', 'Menunggu Klaim')->count();
            $pendapatanHariIni = Pembayaran::whereDate('tgl_pembayaran', $today)
                ->where('status_pembayaran', 'Lunas')
                ->sum('total_biaya');

            $transaksiTerbaru = Pembayaran::with(['kunjungan.pasien', 'kunjungan.dokter'])
                ->latest()
                ->limit(8)
                ->get();

            return view('dashboard', compact(
                'siapBayar',
                'resepBelumDitebus',
                'perluDitinjau',
                'menungguKlaim',
                'pendapatanHariIni',
                'transaksiTerbaru'
            ));
        }

        if ($role === 'asuransi') {
            $klaimDiajukan = KlaimAsuransi::where('status_klaim', 'Diajukan')->count();
            $klaimDisetujui = KlaimAsuransi::whereIn('status_klaim', ['Disetujui', 'Disetujui Sebagian'])->count();
            $klaimDitolak = KlaimAsuransi::where('status_klaim', 'Ditolak')->count();
            $totalNominalDiajukan = KlaimAsuransi::where('status_klaim', 'Diajukan')->sum('total_diajukan');

            $klaimTerbaru = KlaimAsuransi::with(['pembayaran.kunjungan.pasien', 'polisAsuransi.asuransi'])
                ->latest()
                ->limit(8)
                ->get();

            return view('dashboard', compact(
                'klaimDiajukan',
                'klaimDisetujui',
                'klaimDitolak',
                'totalNominalDiajukan',
                'klaimTerbaru'
            ));
        }

        return view('dashboard');
    }
}
