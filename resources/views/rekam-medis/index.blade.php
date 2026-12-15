@extends('layouts.app')

@section('title', 'Rekam Medis Pasien')
@section('page_title', 'Rekam Medis Pasien (EMR)')
@section('page_subtitle', 'Riwayat lengkap pemeriksaan, keluhan, diagnosis ICD-10, perubahan diagnosis, tindakan medis, dan resep obat pasien')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- DAFTAR PASIEN (KIRI) -->
    <div class="xl:col-span-4 space-y-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Pilih Pasien ({{ $pasiens->count() }})</h3>
            </div>

            <form action="/rekam-medis" method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, NIK, atau ID pasien..."
                    class="flex-1 px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition">Cari</button>
            </form>

            <div class="space-y-2 max-h-[680px] overflow-y-auto custom-scrollbar pr-1">
                @forelse($pasiens as $p)
                    @php $isSelected = $selectedPasien && $selectedPasien->id === $p->id; @endphp
                    <a href="/rekam-medis?pasien_id={{ $p->id }}{{ $q !== '' ? '&q=' . urlencode($q) : '' }}"
                        class="block p-3.5 rounded-2xl border transition {{ $isSelected ? 'bg-teal-50/70 border-teal-400 shadow-xs' : 'bg-slate-50/50 border-slate-200/80 hover:bg-white' }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-0.5 rounded bg-slate-900 text-white font-mono text-[10px] font-bold">{{ $p->id_pasien ?? 'PSN-' . $p->id }}</span>
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ $p->nama }}</p>
                                </div>
                                <p class="text-[11px] font-mono text-slate-400 mt-1">NIK: {{ $p->no_identitas }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200 shrink-0">
                                {{ $p->pemeriksaans_count }} Rekam Medis
                            </span>
                        </div>
                        <div class="mt-2 text-[11px] text-slate-500 flex items-center justify-between">
                            <span>Total Kunjungan: <strong>{{ $p->kunjungans_count }}</strong></span>
                            <span class="text-teal-700 font-semibold">Lihat Riwayat →</span>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-2xl">
                        Pasien tidak ditemukan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- KARTU REKAM MEDIS PASIEN (KANAN) -->
    <div class="xl:col-span-8 space-y-6">
        @if($selectedPasien)
            @php
                $totalPemeriksaan = $selectedPasien->kunjungans->filter(fn($k) => $k->pemeriksaan !== null)->count();
                $usia = $selectedPasien->tgl_lahir ? \Carbon\Carbon::parse($selectedPasien->tgl_lahir)->age : null;
            @endphp

            <!-- Header Identitas Pasien -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 rounded-lg bg-teal-600 text-white font-mono text-xs font-bold">{{ $selectedPasien->id_pasien ?? 'PSN-' . $selectedPasien->id }}</span>
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-mono text-xs font-semibold">NIK: {{ $selectedPasien->no_identitas }}</span>
                            @if($selectedPasien->jenis_kelamin)
                                <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 text-xs font-semibold border border-sky-200">{{ $selectedPasien->jenis_kelamin }}</span>
                            @endif
                        </div>
                        <h3 class="text-xl font-extrabold text-slate-900 mt-2">{{ $selectedPasien->nama }}</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Tgl Lahir: {{ optional($selectedPasien->tgl_lahir)->format('d/m/Y') ?? '-' }}
                            @if($usia !== null) ({{ $usia }} tahun) @endif
                            • Telp: {{ $selectedPasien->no_telp }}
                        </p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $selectedPasien->alamat }}</p>
                    </div>

                    <div class="flex flex-wrap gap-2 shrink-0">
                        <a href="/rekam-medis/{{ $selectedPasien->id }}/cetak" target="_blank"
                            class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl shadow-xs transition inline-flex items-center space-x-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            <span>Cetak Rekam Medis</span>
                        </a>
                    </div>
                </div>

                <!-- Ringkasan Statistik & Polis Asuransi -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-4 border-t border-slate-100 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Total Kunjungan</p>
                        <p class="text-lg font-extrabold text-slate-900 mt-0.5">{{ $selectedPasien->kunjungans->count() }} Kali</p>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Catatan Pemeriksaan</p>
                        <p class="text-lg font-extrabold text-teal-700 mt-0.5">{{ $totalPemeriksaan }} Rekam Medis</p>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Penjamin / Polis Aktif</p>
                        @php $polisAktif = $selectedPasien->polisAsuransis->where('status_aktif', true); @endphp
                        @if($polisAktif->isNotEmpty())
                            <p class="font-bold text-indigo-700 mt-1">{{ $polisAktif->map(fn($pol) => $pol->asuransi->nama_perusahaan ?? '-')->implode(', ') }}</p>
                        @else
                            <p class="font-semibold text-slate-500 mt-1">Pasien Umum (Non-Asuransi)</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- TIMELINE KRONOLOGIS REKAM MEDIS -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Riwayat Kunjungan & Rekam Medis</h4>
                    <span class="text-xs text-slate-500">Diurutkan dari kunjungan terbaru</span>
                </div>

                @forelse($selectedPasien->kunjungans as $kunjungan)
                    @php
                        $pmr = $kunjungan->pemeriksaan;
                        $statusBadge = match($kunjungan->status_kunjungan) {
                            'Terdaftar' => 'bg-sky-50 text-sky-700 border-sky-200',
                            'Sedang Diperiksa' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'Selesai Diperiksa' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            default => 'bg-rose-50 text-rose-700 border-rose-200',
                        };
                    @endphp
                    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
                        <!-- Header Kunjungan -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-lg bg-slate-900 text-white font-mono text-xs font-bold">{{ $kunjungan->id_kunjungan }}</span>
                                    <span class="text-xs font-bold text-slate-700">{{ optional($kunjungan->tgl_kunjungan)->translatedFormat('d M Y') }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $statusBadge }}">{{ $kunjungan->status_kunjungan }}</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-1">
                                    Dokter: <strong class="text-slate-800">{{ $kunjungan->dokter->nama_dokter ?? '-' }}</strong> ({{ $kunjungan->dokter->spesialis ?? '-' }}) • Antrean #{{ $kunjungan->no_antrian }}
                                </p>
                            </div>

                            @if(auth()->user()->role === 'dokter')
                                <a href="/dokter/pemeriksaan?kunjungan_id={{ $kunjungan->id }}&tanggal={{ optional($kunjungan->tgl_kunjungan)->toDateString() }}"
                                    class="px-3 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-bold rounded-xl border border-sky-200 transition shrink-0 text-center">
                                    {{ $pmr ? 'Detail / Ubah Diagnosis' : 'Periksa Pasien' }}
                                </a>
                            @endif
                        </div>

                        <!-- Riwayat Pemindahan Dokter jika ada -->
                        @if($kunjungan->pemindahanDokters->isNotEmpty())
                            <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200 text-xs text-amber-900">
                                <strong>Riwayat Pemindahan Dokter:</strong>
                                @foreach($kunjungan->pemindahanDokters as $pmd)
                                    <span>{{ $pmd->dokterAsal->nama_dokter ?? '-' }} → {{ $pmd->dokterTujuan->nama_dokter ?? '-' }} ({{ $pmd->alasan }})</span>
                                @endforeach
                            </div>
                        @endif

                        @if($pmr)
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-mono font-bold text-teal-700 bg-teal-50 px-2.5 py-1 rounded-lg border border-teal-200">No. Pemeriksaan: {{ $pmr->id_pemeriksaan }}</span>
                                @if($kunjungan->pembayaran)
                                    <span class="text-slate-500">Pembayaran: <strong>{{ $kunjungan->pembayaran->status_pembayaran }}</strong> ({{ $kunjungan->pembayaran->metode_bayar }})</span>
                                @endif
                            </div>

                            <!-- Keluhan, Hasil Pemeriksaan, Catatan -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                                    <p class="font-bold text-slate-500 uppercase mb-1">Keluhan Utama</p>
                                    <p class="text-slate-800">{{ $pmr->keluhan }}</p>
                                </div>
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                                    <p class="font-bold text-slate-500 uppercase mb-1">Hasil Pemeriksaan Klinis</p>
                                    <p class="text-slate-800">{{ $pmr->hasil_pemeriksaan }}</p>
                                </div>
                                @if($pmr->catatan)
                                    <div class="md:col-span-2 p-3 rounded-xl bg-sky-50/60 border border-sky-200/70">
                                        <p class="font-bold text-sky-800 uppercase mb-0.5">Catatan & Anjuran Dokter</p>
                                        <p class="text-slate-800">{{ $pmr->catatan }}</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Diagnosis Aktif -->
                            <div>
                                <p class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Diagnosis</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($pmr->detailDiagnoses->where('status_aktif', true) as $dd)
                                        <span class="px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs">
                                            <strong class="font-mono text-emerald-700">[{{ $dd->diagnosis->kode_icd ?? '-' }}]</strong>
                                            <span class="font-semibold text-slate-900">{{ $dd->diagnosis->nama_diagnosis ?? '-' }}</span>
                                            <span class="ml-1 px-1.5 py-0.5 rounded bg-white text-[10px] font-bold text-emerald-700">{{ $dd->jenis }}</span>
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Riwayat Perubahan Diagnosis -->
                            @php $riwayatDiag = $pmr->detailDiagnoses->where('status_aktif', false); @endphp
                            @if($riwayatDiag->isNotEmpty())
                                <div class="p-3 rounded-xl bg-amber-50/60 border border-amber-200 text-xs">
                                    <p class="font-bold text-amber-900 mb-1">Riwayat Diagnosis Sebelumnya (Diubah)</p>
                                    <ul class="space-y-1 text-amber-800">
                                        @foreach($riwayatDiag as $rd)
                                            <li>
                                                • [{{ $rd->diagnosis->kode_icd ?? '-' }}] {{ $rd->diagnosis->nama_diagnosis ?? '-' }} ({{ $rd->jenis }})
                                                — <span class="font-mono text-[11px]">{{ optional($rd->tgl_diubah)->format('d/m/Y H:i') }}</span>
                                                @if($rd->catatan_perubahan) ({{ $rd->catatan_perubahan }}) @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Tindakan & Resep Obat -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-slate-100 text-xs">
                                <div>
                                    <p class="font-bold text-slate-600 uppercase mb-1.5">Tindakan Medis</p>
                                    @if($pmr->detailTindakans->isNotEmpty())
                                        <ul class="space-y-1 text-slate-700">
                                            @foreach($pmr->detailTindakans as $dt)
                                                <li class="flex justify-between bg-slate-50 px-3 py-1.5 rounded-lg">
                                                    <span>{{ $dt->tindakan->nama_tindakan ?? '-' }} (x{{ $dt->jumlah }})</span>
                                                    <span class="font-mono font-semibold">Rp {{ number_format($dt->subtotal, 0, ',', '.') }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-slate-400 italic">Tidak ada tindakan medis.</p>
                                    @endif
                                </div>

                                <div>
                                    <p class="font-bold text-slate-600 uppercase mb-1.5">Resep Obat</p>
                                    @if($pmr->reseps->isNotEmpty())
                                        <div class="space-y-2">
                                            @foreach($pmr->reseps as $rsp)
                                                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <span class="font-mono font-bold text-slate-800">{{ $rsp->id_resep }}</span>
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $rsp->status_tebus === 'Sudah Ditebus' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">{{ $rsp->status_tebus }}</span>
                                                    </div>
                                                    <ul class="space-y-0.5 text-slate-600">
                                                        @foreach($rsp->detailReseps as $dr)
                                                            <li>• {{ $dr->obat->nama_obat ?? '-' }} (x{{ $dr->jumlah }}) — <span class="italic">{{ $dr->aturan_pakai }}</span></li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-slate-400 italic">Tidak ada resep obat.</p>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-200 text-xs text-slate-500">
                                Belum ada catatan pemeriksaan medis untuk kunjungan ini.
                                @if($kunjungan->keluhan_awal)
                                    <span class="block mt-1">Keluhan awal pendaftaran: <strong>{{ $kunjungan->keluhan_awal }}</strong></span>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white p-10 text-center text-sm text-slate-400 rounded-2xl border border-slate-200">
                        Pasien ini belum memiliki riwayat kunjungan maupun rekam medis.
                    </div>
                @endforelse
            </div>
        @else
            <div class="bg-white p-12 rounded-2xl border border-slate-200/80 text-center text-sm text-slate-400">
                Pilih pasien dari daftar di sebelah kiri untuk melihat rekam medis lengkapnya.
            </div>
        @endif
    </div>
</div>
@endsection
