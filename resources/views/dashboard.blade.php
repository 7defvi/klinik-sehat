@extends('layouts.app')

@php $role = auth()->user()->role ?? ''; @endphp
@section('title', 'Dashboard ' . ucfirst($role))
@section('page_title', 'Beranda Operasional ' . ucfirst($role))
@section('page_subtitle', 'Pantau ringkasan tugas dan antrean pelayanan klinik hari ini')

@section('content')
    @if($role === 'dokter')
        <div class="bg-gradient-to-r from-sky-600 via-teal-600 to-teal-700 rounded-3xl p-6 sm:p-8 text-white shadow-lg">
            <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-semibold">Ruang Pemeriksaan Dokter</span>
            <h2 class="text-2xl font-extrabold mt-2">Selamat Bertugas, {{ auth()->user()->name }}</h2>
            <p class="text-sky-100 text-sm mt-1">Panggil pasien sesuai nomor antrean, catat keluhan, multi-diagnosis, tindakan medis, dan terbitkan resep dengan pengecekan stok obat.</p>
            <div class="flex flex-wrap gap-2 mt-5">
                <a href="/dokter/pemeriksaan" class="px-4 py-2.5 bg-white text-sky-700 hover:bg-sky-50 font-bold text-xs rounded-xl shadow-sm transition">Buka Antrean Pemeriksaan</a>
                <a href="/rekam-medis" class="px-4 py-2.5 bg-white/15 hover:bg-white/25 border border-white/25 text-white font-bold text-xs rounded-xl transition">Rekam Medis Pasien</a>
                <a href="/dokter/resep" class="px-4 py-2.5 bg-white/15 hover:bg-white/25 border border-white/25 text-white font-bold text-xs rounded-xl transition">Kelola Resep Obat</a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Menunggu Diperiksa</p>
                <p class="text-2xl font-extrabold text-sky-600 mt-1">{{ $antreanMenunggu ?? 0 }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Sedang Diperiksa</p>
                <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $sedangDiperiksa ?? 0 }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Selesai Hari Ini</p>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $selesaiDiperiksa ?? 0 }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Resep / Stok Kritis</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $resepHariIni ?? 0 }} <span class="text-xs font-bold text-rose-500">({{ $obatHabisCount ?? 0 }} obat menipis)</span></p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Antrean Kunjungan Pasien Hari Ini</h3>
                <a href="/dokter/pemeriksaan" class="text-xs font-bold text-sky-600 hover:underline">Buka Halaman Pemeriksaan →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3">Antrean</th>
                            <th class="px-5 py-3">Pasien</th>
                            <th class="px-5 py-3">Dokter</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($daftarAntrean ?? [] as $k)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 font-mono text-xs font-bold">#{{ $k->no_antrian }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $k->pasien->nama ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">{{ $k->dokter->nama_dokter ?? '-' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $k->status_kunjungan === 'Selesai Diperiksa' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($k->status_kunjungan === 'Sedang Diperiksa' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-sky-50 text-sky-700 border-sky-200') }}">
                                        {{ $k->status_kunjungan }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="/dokter/pemeriksaan?kunjungan_id={{ $k->id }}" class="px-3 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 rounded-xl text-xs font-bold border border-sky-200 transition">Buka</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Tidak ada antrean pasien hari ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($role === 'kasir')
        <div class="bg-gradient-to-r from-emerald-600 via-teal-600 to-teal-700 rounded-3xl p-6 sm:p-8 text-white shadow-lg">
            <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-semibold">Loket Kasir & Farmasi</span>
            <h2 class="text-2xl font-extrabold mt-2">Selamat Bekerja, {{ auth()->user()->name }}</h2>
            <p class="text-emerald-100 text-sm mt-1">Proses penebusan resep obat dengan pemotongan stok otomatis, hitung rincian tagihan, ajukan klaim multi-polis asuransi, dan tutup transaksi lunas.</p>
            <div class="flex flex-wrap gap-2 mt-5">
                <a href="/kasir/tebus-resep" class="px-4 py-2.5 bg-white text-emerald-700 hover:bg-emerald-50 font-bold text-xs rounded-xl shadow-sm transition">Tebus Resep Obat</a>
                <a href="/kasir/pembayaran" class="px-4 py-2.5 bg-white/15 hover:bg-white/25 border border-white/25 text-white font-bold text-xs rounded-xl transition">Pembayaran & Klaim</a>
            </div>
        </div>

        @if(($perluDitinjau ?? 0) > 0)
            <div class="p-4 bg-amber-50 border border-amber-300 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-sm font-bold text-amber-900">{{ $perluDitinjau }} Transaksi Perlu Ditinjau</p>
                    <p class="text-xs text-amber-700">Terdapat perubahan diagnosis oleh dokter atau penebusan resep baru setelah transaksi dibuat.</p>
                </div>
                <a href="/kasir/pembayaran" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition">Tinjau Transaksi →</a>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Siap Dibayar</p>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $siapBayar ?? 0 }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Resep Belum Ditebus</p>
                <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $resepBelumDitebus ?? 0 }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Menunggu Klaim</p>
                <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $menungguKlaim ?? 0 }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Lunas Hari Ini</p>
                <p class="text-xl font-extrabold text-slate-900 mt-1 font-mono">Rp {{ number_format($pendapatanHariIni ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Transaksi Pembayaran Terbaru</h3>
                <a href="/kasir/pembayaran" class="text-xs font-bold text-emerald-600 hover:underline">Kelola Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3">ID Pembayaran</th>
                            <th class="px-5 py-3">Pasien</th>
                            <th class="px-5 py-3">Total Biaya</th>
                            <th class="px-5 py-3">Status Bayar</th>
                            <th class="px-5 py-3">Status Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($transaksiTerbaru ?? [] as $t)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 font-mono text-xs font-bold">{{ $t->id_pembayaran }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $t->kunjungan->pasien->nama ?? '-' }}</td>
                                <td class="px-5 py-3.5 font-mono text-xs font-bold">Rp {{ number_format($t->total_biaya, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $t->status_pembayaran === 'Lunas' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">{{ $t->status_pembayaran }}</span></td>
                                <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $t->status_transaksi === 'Ditutup' ? 'bg-slate-100 text-slate-700 border-slate-300' : ($t->status_transaksi === 'Perlu Ditinjau' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-sky-50 text-sky-700 border-sky-200') }}">{{ $t->status_transaksi }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada transaksi pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($role === 'asuransi')
        <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-sky-700 rounded-3xl p-6 sm:p-8 text-white shadow-lg">
            <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-semibold">Portal Perusahaan Asuransi</span>
            <h2 class="text-2xl font-extrabold mt-2">Selamat Datang, {{ auth()->user()->name }}</h2>
            <p class="text-indigo-100 text-sm mt-1">Verifikasi pengajuan klaim per polis pasien, periksa rincian biaya Pendaftaran, Pemeriksaan, Tindakan, dan Obat, lalu tetapkan nominal pertanggungan.</p>
            <div class="mt-5">
                <a href="/asuransi/klaim" class="inline-block px-4 py-2.5 bg-white text-indigo-700 hover:bg-indigo-50 font-bold text-xs rounded-xl shadow-sm transition">Buka Verifikasi Klaim →</a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Menunggu Verifikasi</p>
                <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $klaimDiajukan ?? 0 }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Klaim Disetujui</p>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $klaimDisetujui ?? 0 }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Klaim Ditolak</p>
                <p class="text-2xl font-extrabold text-rose-600 mt-1">{{ $klaimDitolak ?? 0 }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <p class="text-xs font-bold text-slate-400 uppercase">Nilai Klaim Diajukan</p>
                <p class="text-xl font-extrabold text-indigo-700 mt-1 font-mono">Rp {{ number_format($totalNominalDiajukan ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Pengajuan Klaim Terbaru</h3>
                <a href="/asuransi/klaim" class="text-xs font-bold text-indigo-600 hover:underline">Proses Semua Klaim →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3">ID Klaim</th>
                            <th class="px-5 py-3">Pasien</th>
                            <th class="px-5 py-3">Perusahaan & No. Polis</th>
                            <th class="px-5 py-3">Diajukan</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($klaimTerbaru ?? [] as $kl)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 font-mono text-xs font-bold">{{ $kl->id_klaim }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $kl->pembayaran->kunjungan->pasien->nama ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">{{ $kl->polisAsuransi->asuransi->nama_perusahaan ?? '-' }} <span class="font-mono text-slate-400">({{ $kl->polisAsuransi->no_polis ?? '-' }})</span></td>
                                <td class="px-5 py-3.5 font-mono text-xs font-bold">Rp {{ number_format($kl->total_diajukan, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $kl->status_klaim === 'Diajukan' ? 'bg-amber-50 text-amber-700 border-amber-200' : ($kl->status_klaim === 'Ditolak' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200') }}">{{ $kl->status_klaim }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada pengajuan klaim asuransi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
