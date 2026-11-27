@extends('layouts.app')

@section('title', 'Verifikasi Klaim Asuransi')
@section('page_title', 'Verifikasi & Proses Klaim Asuransi')
@section('page_subtitle', 'Periksa rincian biaya pengajuan klaim per polis dan tetapkan nominal yang disetujui (penuh / sebagian) atau tolak klaim')

@section('content')
    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase">Total Klaim</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $ringkasan['total'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase">Menunggu Verifikasi</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $ringkasan['diajukan'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase">Disetujui</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $ringkasan['disetujui'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase">Ditolak</p>
            <p class="text-2xl font-extrabold text-rose-600 mt-1">{{ $ringkasan['ditolak'] }}</p>
        </div>
    </div>

    <!-- Filter & Search -->
    <form action="/asuransi/klaim" method="GET" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row gap-3 justify-between">
        <div class="flex flex-wrap gap-2">
            @foreach(['Semua', 'Diajukan', 'Disetujui', 'Disetujui Sebagian', 'Ditolak'] as $st)
                <button type="submit" name="status" value="{{ $st }}" class="px-3.5 py-2 rounded-xl text-xs font-bold border transition {{ $statusFilter === $st ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                    {{ $st }}
                </button>
            @endforeach
        </div>
        <div class="flex gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama pasien / NIK / ID klaim..." class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white">
            <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl">Cari</button>
        </div>
    </form>

    <!-- Daftar Klaim -->
    <div class="space-y-4">
        @forelse($klaims as $klaim)
            @php
                $kunjungan = $klaim->pembayaran->kunjungan;
                $pasien = $kunjungan->pasien;
                $pmr = $kunjungan->pemeriksaan;
                $badge = match($klaim->status_klaim) {
                    'Diajukan' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'Disetujui' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'Disetujui Sebagian' => 'bg-sky-50 text-sky-700 border-sky-200',
                    default => 'bg-rose-50 text-rose-700 border-rose-200',
                };
            @endphp
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-lg bg-indigo-50 text-indigo-700 font-mono text-xs font-bold border border-indigo-200">{{ $klaim->id_klaim }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badge }}">{{ $klaim->status_klaim }}</span>
                            <span class="text-xs font-mono text-slate-400">Diajukan: {{ optional($klaim->tgl_pengajuan)->format('d/m/Y') }}</span>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 mt-1.5">{{ $pasien->nama ?? '-' }} <span class="font-mono text-xs font-normal text-slate-400">(NIK: {{ $pasien->no_identitas ?? '-' }})</span></h3>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Polis: <strong>{{ $klaim->polisAsuransi->asuransi->nama_perusahaan ?? '-' }}</strong> • No. Polis: <span class="font-mono font-bold">{{ $klaim->polisAsuransi->no_polis ?? '-' }}</span> • Dokter: {{ $kunjungan->dokter->nama_dokter ?? '-' }}
                        </p>
                        @if($pmr && $pmr->activeDiagnoses->isNotEmpty())
                            <p class="text-xs text-slate-500 mt-1">
                                Diagnosis: {{ $pmr->activeDiagnoses->map(fn($d) => "[{$d->diagnosis->kode_icd}] {$d->diagnosis->nama_diagnosis}")->implode(', ') }}
                            </p>
                        @endif
                    </div>

                    <div class="flex gap-4 text-right shrink-0">
                        <div>
                            <p class="text-[11px] font-bold text-slate-400 uppercase">Total Diajukan</p>
                            <p class="text-base font-extrabold font-mono text-slate-900">Rp {{ number_format($klaim->total_diajukan, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-slate-400 uppercase">Total Disetujui</p>
                            <p class="text-base font-extrabold font-mono text-emerald-700">Rp {{ number_format($klaim->total_disetujui, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Rincian DetailKlaim & Form Verifikasi -->
                <form action="/asuransi/klaim/{{ $klaim->id }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="overflow-x-auto border border-slate-100 rounded-xl">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 uppercase border-b border-slate-100">
                                <tr>
                                    <th class="px-4 py-2.5">Jenis Biaya</th>
                                    <th class="px-4 py-2.5 text-right">Nominal Diajukan</th>
                                    <th class="px-4 py-2.5 text-right">Nominal Disetujui (Rp)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($klaim->detailKlaims as $dk)
                                    <tr>
                                        <td class="px-4 py-2.5 font-bold text-slate-800">{{ $dk->jenis_biaya }}</td>
                                        <td class="px-4 py-2.5 text-right font-mono font-semibold text-slate-600">Rp {{ number_format($dk->nominal_diajukan, 0, ',', '.') }}</td>
                                        <td class="px-4 py-2.5 text-right">
                                            @if($klaim->status_klaim === 'Diajukan')
                                                <input type="number" name="nominal_disetujui[{{ $dk->id }}]" value="{{ (int) $dk->nominal_diajukan }}" min="0" max="{{ (int) $dk->nominal_diajukan }}"
                                                    class="w-36 px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-right font-mono font-bold text-slate-900 outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500/40">
                                            @else
                                                <span class="font-mono font-bold text-emerald-700">Rp {{ number_format($dk->nominal_disetujui, 0, ',', '.') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($klaim->status_klaim === 'Diajukan')
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                            <input type="text" name="catatan_verifikasi" placeholder="Catatan verifikasi klaim (opsional)..."
                                class="flex-1 px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white">
                            <div class="flex gap-2">
                                <button type="submit" name="aksi" value="tolak" onclick="return confirm('Tolak klaim asuransi ini?')"
                                    class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold rounded-xl border border-rose-200 transition">
                                    Tolak Klaim
                                </button>
                                <button type="submit" name="aksi" value="setujui"
                                    class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                    Simpan & Setujui Nominal
                                </button>
                            </div>
                        </div>
                    @elseif($klaim->catatan_verifikasi)
                        <p class="text-xs text-slate-500"><strong>Catatan Verifikasi:</strong> {{ $klaim->catatan_verifikasi }}</p>
                    @endif
                </form>
            </div>
        @empty
            <div class="bg-white p-10 text-center text-sm text-slate-400 rounded-2xl border border-slate-200">
                Belum ada pengajuan klaim asuransi untuk filter ini.
            </div>
        @endforelse
    </div>
@endsection
