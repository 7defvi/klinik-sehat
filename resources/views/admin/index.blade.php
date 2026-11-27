@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Petugas Administrasi')
@section('page_subtitle', 'Ringkasan operasional pendaftaran pasien, antrean, dan kehadiran dokter')

@section('content')
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-teal-600 via-teal-700 to-sky-700 rounded-3xl p-6 sm:p-8 text-white shadow-lg shadow-teal-600/15 relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-semibold backdrop-blur-xs">Panel Administrasi Klinik</span>
                <h2 class="text-2xl font-extrabold mt-2">Selamat Datang, {{ auth()->user()->name }}</h2>
                <p class="text-teal-100 text-sm mt-1 max-w-xl">Kelola pendaftaran kunjungan pasien, data polis asuransi, jadwal praktik dokter, dan pemindahan pasien jika dokter berhalangan hadir.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="/admin/pendaftaran" class="px-4 py-2.5 bg-white text-teal-700 hover:bg-teal-50 font-bold text-xs rounded-xl shadow-sm transition">
                    + Daftarkan Kunjungan
                </a>
                <a href="/admin/kehadiran" class="px-4 py-2.5 bg-teal-500/30 hover:bg-teal-500/40 border border-white/25 text-white font-bold text-xs rounded-xl transition">
                    Cek Kehadiran Dokter
                </a>
            </div>
        </div>
    </div>

    @if(($kunjunganTerdampakCount ?? 0) > 0)
        <div class="p-4 bg-amber-50 border border-amber-300 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-start space-x-3">
                <svg class="w-5 h-5 text-amber-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <p class="text-sm font-bold text-amber-900">Perhatian: {{ $kunjunganTerdampakCount }} Kunjungan Terdampak Dokter Tidak Hadir</p>
                    <p class="text-xs text-amber-700">Segera pindahkan kunjungan tersebut ke dokter pengganti yang tersedia atau batalkan kunjungan.</p>
                </div>
            </div>
            <a href="/admin/kehadiran" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shrink-0 text-center transition">
                Tangani Sekarang →
            </a>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pasien Terdaftar</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalPasien }} <span class="text-sm font-semibold text-slate-400">Orang</span></p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dokter Hadir Hari Ini</p>
            <p class="text-2xl font-extrabold text-teal-600 mt-1">{{ $dokterHadir }} <span class="text-sm font-semibold text-slate-400">/ {{ $totalDokter }}</span></p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kunjungan Hari Ini</p>
            <p class="text-2xl font-extrabold text-sky-600 mt-1">{{ $kunjunganHariIni }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Antrean Aktif</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $antreanAktif }}</p>
        </div>
    </div>

    <!-- Quick Links + Today's Visits -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-4">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Menu Operasional</h3>
            <a href="/admin/pendaftaran" class="block bg-white p-5 rounded-2xl border border-slate-200/80 hover:border-teal-300 hover:shadow-md transition">
                <h4 class="font-bold text-slate-800 text-sm">Pendaftaran & Kunjungan</h4>
                <p class="text-xs text-slate-500 mt-1">Cari data pasien by NIK, daftar pasien baru, cek jadwal dokter, dan terbitkan antrean.</p>
            </a>
            <a href="/admin/pasien" class="block bg-white p-5 rounded-2xl border border-slate-200/80 hover:border-teal-300 hover:shadow-md transition">
                <h4 class="font-bold text-slate-800 text-sm">Pasien & Polis Asuransi</h4>
                <p class="text-xs text-slate-500 mt-1">Kelola identitas pasien beserta kepemilikan multi-polis asuransi aktif.</p>
            </a>
            <a href="/admin/dokter" class="block bg-white p-5 rounded-2xl border border-slate-200/80 hover:border-teal-300 hover:shadow-md transition">
                <h4 class="font-bold text-slate-800 text-sm">Dokter & Jadwal Praktik</h4>
                <p class="text-xs text-slate-500 mt-1">CRUD dokter spesialis, tarif konsultasi, dan jadwal praktik mingguan.</p>
            </a>
            <a href="/admin/master" class="block bg-white p-5 rounded-2xl border border-slate-200/80 hover:border-teal-300 hover:shadow-md transition">
                <h4 class="font-bold text-slate-800 text-sm">Master Data Klinik</h4>
                <p class="text-xs text-slate-500 mt-1">Kelola daftar obat & stok, tarif tindakan medis, diagnosis ICD-10, dan mitra asuransi.</p>
            </a>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Kunjungan Hari Ini</h3>
                    <p class="text-xs text-slate-500">Status antrean pasien secara real-time</p>
                </div>
                <a href="/admin/pendaftaran" class="text-xs font-bold text-teal-600 hover:underline">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3">Antrean</th>
                            <th class="px-5 py-3">Pasien</th>
                            <th class="px-5 py-3">Dokter Tujuan</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($kunjunganTerbaru as $k)
                            @php
                                $badge = match($k->status_kunjungan) {
                                    'Terdaftar' => 'bg-sky-50 text-sky-700 border-sky-200',
                                    'Sedang Diperiksa' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'Selesai Diperiksa' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    default => 'bg-rose-50 text-rose-700 border-rose-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 font-mono text-xs font-bold text-slate-700">#{{ $k->no_antrian }} <span class="block text-[10px] text-slate-400 font-normal">{{ $k->id_kunjungan }}</span></td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-800">{{ $k->pasien->nama ?? '-' }}</p>
                                    <p class="text-xs text-slate-400 font-mono">{{ $k->pasien->no_identitas ?? '' }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-xs font-medium text-slate-700">{{ $k->dokter->nama_dokter ?? '-' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badge }}">{{ $k->status_kunjungan }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada kunjungan hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
