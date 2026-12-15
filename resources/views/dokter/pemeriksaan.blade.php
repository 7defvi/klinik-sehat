@extends('layouts.app')

@section('title', 'Pemeriksaan & Diagnosis')
@section('page_title', 'Pemeriksaan Medis, Multi-Diagnosis & Tindakan')
@section('page_subtitle', 'Panggil antrean pasien, catat rekam medis, multi-diagnosis ICD-10, tindakan, dan perubahan diagnosis')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- ANTREAN PASIEN (KIRI) -->
    <div class="xl:col-span-4 space-y-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Antrean Kunjungan</h3>
            <form action="/dokter/pemeriksaan" method="GET" class="grid grid-cols-2 gap-2">
                <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold outline-none">
                <select name="dokter_id" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold outline-none">
                    <option value="">Semua Dokter</option>
                    @foreach($dokters as $d)
                        <option value="{{ $d->id }}" {{ (string) $dokterId === (string) $d->id ? 'selected' : '' }}>{{ $d->nama_dokter }}</option>
                    @endforeach
                </select>
            </form>

            <div class="space-y-2.5 max-h-[650px] overflow-y-auto custom-scrollbar pr-1">
                @forelse($kunjungans as $k)
                    @php
                        $isSelected = $selectedKunjungan && $selectedKunjungan->id === $k->id;
                        $badge = match($k->status_kunjungan) {
                            'Terdaftar' => 'bg-sky-50 text-sky-700 border-sky-200',
                            'Sedang Diperiksa' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'Selesai Diperiksa' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                    @endphp
                    <div class="p-3.5 rounded-2xl border transition {{ $isSelected ? 'bg-sky-50/70 border-sky-400 shadow-xs' : 'bg-slate-50/50 border-slate-200/80 hover:bg-white' }}">
                        <div class="flex items-start justify-between gap-2">
                            <a href="/dokter/pemeriksaan?kunjungan_id={{ $k->id }}&tanggal={{ $tanggal }}&dokter_id={{ $dokterId }}" class="flex-1 min-w-0">
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-0.5 rounded-md bg-slate-900 text-white font-mono text-[11px] font-bold">#{{ $k->no_antrian }}</span>
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ $k->pasien->nama ?? '-' }}</p>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1 truncate">{{ $k->dokter->nama_dokter ?? '-' }}</p>
                            </a>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border shrink-0 {{ $badge }}">{{ $k->status_kunjungan }}</span>
                        </div>

                        <div class="mt-2.5 flex items-center justify-between gap-2">
                            <span class="text-[11px] font-mono text-slate-400">{{ $k->id_kunjungan }}</span>
                            @if($k->status_kunjungan === 'Terdaftar')
                                <form action="/dokter/kunjungan/{{ $k->id }}/panggil" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1 bg-sky-600 hover:bg-sky-700 text-white text-[11px] font-bold rounded-lg transition">
                                        Panggil Pasien
                                    </button>
                                </form>
                            @else
                                <a href="/dokter/pemeriksaan?kunjungan_id={{ $k->id }}&tanggal={{ $tanggal }}&dokter_id={{ $dokterId }}" class="text-[11px] font-bold text-sky-600 hover:underline">
                                    {{ $k->status_kunjungan === 'Sedang Diperiksa' ? 'Periksa Sekarang →' : 'Lihat Rekam Medis →' }}
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-2xl">
                        Belum ada antrean kunjungan pada tanggal ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- WORKSPACE PEMERIKSAAN (KANAN) -->
    <div class="xl:col-span-8 space-y-6">
        @if($selectedKunjungan)
            @php $pmr = $selectedKunjungan->pemeriksaan; @endphp

            <!-- Header Pasien Terpilih -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center flex-wrap gap-2">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-900 text-white font-mono text-xs font-bold">Antrean #{{ $selectedKunjungan->no_antrian }}</span>
                            <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 font-mono text-xs font-bold border border-sky-200">{{ $selectedKunjungan->id_kunjungan }}</span>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold border {{ $selectedKunjungan->status_kunjungan === 'Selesai Diperiksa' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">{{ $selectedKunjungan->status_kunjungan }}</span>
                        </div>
                        <h3 class="text-xl font-extrabold text-slate-900 mt-2">{{ $selectedKunjungan->pasien->nama ?? '-' }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            NIK: <span class="font-mono">{{ $selectedKunjungan->pasien->no_identitas ?? '-' }}</span> •
                            Dokter: <strong>{{ $selectedKunjungan->dokter->nama_dokter ?? '-' }}</strong>
                        </p>
                        @if($selectedKunjungan->keluhan_awal)
                            <p class="text-xs text-slate-600 mt-2 bg-slate-50 px-3 py-2 rounded-xl border border-slate-200/70">
                                <strong>Keluhan Awal Pendaftaran:</strong> {{ $selectedKunjungan->keluhan_awal }}
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-2 shrink-0">
                        <a href="/rekam-medis?pasien_id={{ $selectedKunjungan->pasien_id }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold rounded-xl transition">
                            Lihat Riwayat Rekam Medis
                        </a>
                        @if($selectedKunjungan->status_kunjungan === 'Terdaftar')
                            <form action="/dokter/kunjungan/{{ $selectedKunjungan->id }}/panggil" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                    Panggil Pasien
                                </button>
                            </form>
                        @endif
                        @if($pmr)
                            <a href="/dokter/resep?pemeriksaan_id={{ $pmr->id }}" class="px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                + Buat Resep Obat
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Form Pemeriksaan (jika belum selesai diperiksa) atau Ringkasan + Ubah Diagnosis (jika sudah diperiksa) -->
            @if(!$pmr)
                <form action="/dokter/pemeriksaan" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-6">
                    @csrf
                    <input type="hidden" name="kunjungan_id" value="{{ $selectedKunjungan->id }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Keluhan Pasien *</label>
                            <textarea name="keluhan" rows="2" required placeholder="Tuliskan keluhan utama dan anamnesis pasien..."
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/40">{{ old('keluhan', $selectedKunjungan->keluhan_awal) }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Hasil Pemeriksaan Fisik / Klinis *</label>
                            <textarea name="hasil_pemeriksaan" rows="2" required placeholder="TD, Suhu, Nadi, pemeriksaan fisik..."
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/40">{{ old('hasil_pemeriksaan') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Catatan Tambahan / Anjuran</label>
                            <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Istirahat cukup, kontrol ulang..."
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Biaya Pemeriksaan Dokter (Rp) *</label>
                            <input type="number" name="biaya_pemeriksaan" value="{{ old('biaya_pemeriksaan', (int) ($selectedKunjungan->dokter->tarif_konsultasi ?? 50000)) }}" min="0" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono outline-none focus:bg-white">
                        </div>
                    </div>

                    <!-- Multi Diagnosis -->
                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Diagnosis Penyakit (Bisa Lebih dari Satu)</h4>
                                <p class="text-xs text-slate-500">Pilih diagnosis utama dan sekunder sesuai ICD-10</p>
                            </div>
                            <button type="button" onclick="tambahBarisDiagnosis('diagnosis-container')" class="px-3 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-bold rounded-xl border border-sky-200">
                                + Tambah Diagnosis
                            </button>
                        </div>
                        <div id="diagnosis-container" class="space-y-2">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 diagnosis-row">
                                <select name="diagnosis_ids[]" required class="sm:col-span-8 px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold outline-none">
                                    <option value="">-- Pilih Diagnosis ICD-10 --</option>
                                    @foreach($diagnoses as $dg)
                                        <option value="{{ $dg->id }}">[{{ $dg->kode_icd }}] {{ $dg->nama_diagnosis }}</option>
                                    @endforeach
                                </select>
                                <select name="diagnosis_jenis[]" class="sm:col-span-3 px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold outline-none">
                                    <option value="Utama">Utama</option>
                                    <option value="Sekunder">Sekunder</option>
                                </select>
                                <button type="button" onclick="hapusBaris(this, 'diagnosis-container')" class="sm:col-span-1 px-2 py-2 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold border border-rose-200">&times;</button>
                            </div>
                        </div>
                    </div>

                    <!-- Multi Tindakan (Opsional) -->
                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Tindakan Medis (Opsional)</h4>
                                <p class="text-xs text-slate-500">Catat tindakan medis yang dilakukan beserta jumlahnya</p>
                            </div>
                            <button type="button" onclick="tambahBarisTindakan('tindakan-container')" class="px-3 py-1.5 bg-teal-50 hover:bg-teal-100 text-teal-700 text-xs font-bold rounded-xl border border-teal-200">
                                + Tambah Tindakan
                            </button>
                        </div>
                        <div id="tindakan-container" class="space-y-2">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 tindakan-row">
                                <select name="tindakan_ids[]" class="sm:col-span-9 px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold outline-none">
                                    <option value="">-- Tidak ada / Pilih Tindakan Medis --</option>
                                    @foreach($tindakans as $td)
                                        <option value="{{ $td->id }}">{{ $td->nama_tindakan }} — Rp {{ number_format($td->tarif, 0, ',', '.') }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="tindakan_jumlah[]" value="1" min="1" class="sm:col-span-2 px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono outline-none" placeholder="Qty">
                                <button type="button" onclick="hapusBaris(this, 'tindakan-container')" class="sm:col-span-1 px-2 py-2 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold border border-rose-200">&times;</button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-sky-600 to-teal-600 hover:from-sky-700 hover:to-teal-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-sky-500/20 transition">
                        Simpan Pemeriksaan, Diagnosis & Tindakan (Selesai Diperiksa)
                    </button>
                </form>
            @else
                <!-- Hasil Pemeriksaan Tersimpan + Fitur Ubah Diagnosis (Activity Diagram 6) -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h4 class="text-sm font-bold text-slate-900">Rekam Medis Tersimpan ({{ $pmr->id_pemeriksaan }})</h4>
                            <p class="text-xs text-slate-500">Biaya Pemeriksaan: <span class="font-mono font-bold text-slate-800">Rp {{ number_format($pmr->biaya_pemeriksaan, 0, ',', '.') }}</span></p>
                        </div>
                        @if($selectedKunjungan->pembayaran)
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $selectedKunjungan->pembayaran->status_transaksi === 'Perlu Ditinjau' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-indigo-50 text-indigo-700 border-indigo-200' }}">
                                Transaksi: {{ $selectedKunjungan->pembayaran->id_pembayaran }} ({{ $selectedKunjungan->pembayaran->status_transaksi }})
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                            <p class="font-bold text-slate-500 uppercase mb-1">Keluhan</p>
                            <p class="text-slate-800">{{ $pmr->keluhan }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
                            <p class="font-bold text-slate-500 uppercase mb-1">Hasil Pemeriksaan</p>
                            <p class="text-slate-800">{{ $pmr->hasil_pemeriksaan }}</p>
                        </div>
                    </div>

                    <!-- Diagnosis Aktif -->
                    <div>
                        <p class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Diagnosis Aktif Saat Ini</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($pmr->detailDiagnoses->where('status_aktif', true) as $dd)
                                <div class="px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-xs">
                                    <span class="font-mono font-bold text-emerald-700">[{{ $dd->diagnosis->kode_icd ?? '-' }}]</span>
                                    <span class="font-semibold text-slate-900">{{ $dd->diagnosis->nama_diagnosis ?? '-' }}</span>
                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-white text-[10px] font-bold text-emerald-700">{{ $dd->jenis }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Riwayat Perubahan Diagnosis (status_aktif = false) -->
                    @php $riwayatDiag = $pmr->detailDiagnoses->where('status_aktif', false); @endphp
                    @if($riwayatDiag->isNotEmpty())
                        <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200">
                            <p class="text-xs font-bold text-amber-900 mb-2">Riwayat Diagnosis Lama (Sebelumnya)</p>
                            <div class="space-y-1.5 text-xs">
                                @foreach($riwayatDiag as $rd)
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-amber-900">
                                        <span>[{{ $rd->diagnosis->kode_icd ?? '-' }}] {{ $rd->diagnosis->nama_diagnosis ?? '-' }} ({{ $rd->jenis }})</span>
                                        <span class="font-mono text-[11px] text-amber-700">Diubah: {{ optional($rd->tgl_diubah)->format('d/m/Y H:i') }} — {{ $rd->catatan_perubahan }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Tindakan Tercatat -->
                    <div>
                        <p class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tindakan Medis</p>
                        @if($pmr->detailTindakans->isNotEmpty())
                            <div class="divide-y divide-slate-100 border border-slate-100 rounded-xl">
                                @foreach($pmr->detailTindakans as $dt)
                                    <div class="p-3 flex items-center justify-between text-xs">
                                        <span class="font-semibold text-slate-800">{{ $dt->tindakan->nama_tindakan ?? '-' }} (x{{ $dt->jumlah }})</span>
                                        <span class="font-mono font-bold text-slate-700">Rp {{ number_format($dt->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-slate-400 italic">Tidak ada tindakan tambahan.</p>
                        @endif
                    </div>

                    <!-- Form Ubah Diagnosis (Activity Diagram 6) -->
                    <details class="border border-slate-200 rounded-2xl p-4 bg-slate-50/60">
                        <summary class="cursor-pointer text-xs font-bold text-sky-700 flex items-center justify-between">
                            <span>Ubah Diagnosis (Simpan Riwayat & Tandai Transaksi Perlu Ditinjau jika Sudah Dibuat)</span>
                            <span class="px-2.5 py-1 bg-sky-100 rounded-lg">Buka Form</span>
                        </summary>

                        <form action="/dokter/pemeriksaan/{{ $pmr->id }}/ubah-diagnosis" method="POST" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label class="text-xs font-bold text-slate-700">Pilih Diagnosis Baru</label>
                                    <button type="button" onclick="tambahBarisDiagnosis('ubah-diagnosis-container')" class="px-2.5 py-1 bg-sky-100 text-sky-700 text-[11px] font-bold rounded-lg">+ Baris Diagnosis</button>
                                </div>
                                <div id="ubah-diagnosis-container" class="space-y-2">
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 diagnosis-row">
                                        <select name="diagnosis_ids[]" required class="sm:col-span-8 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold">
                                            <option value="">-- Pilih Diagnosis Baru --</option>
                                            @foreach($diagnoses as $dg)
                                                <option value="{{ $dg->id }}">[{{ $dg->kode_icd }}] {{ $dg->nama_diagnosis }}</option>
                                            @endforeach
                                        </select>
                                        <select name="diagnosis_jenis[]" class="sm:col-span-3 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold">
                                            <option value="Utama">Utama</option>
                                            <option value="Sekunder">Sekunder</option>
                                        </select>
                                        <button type="button" onclick="hapusBaris(this, 'ubah-diagnosis-container')" class="sm:col-span-1 px-2 py-2 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold border border-rose-200">&times;</button>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label class="text-xs font-bold text-slate-700">Sesuaikan Tindakan Medis (Opsional)</label>
                                    <button type="button" onclick="tambahBarisTindakan('ubah-tindakan-container')" class="px-2.5 py-1 bg-teal-100 text-teal-700 text-[11px] font-bold rounded-lg">+ Baris Tindakan</button>
                                </div>
                                <div id="ubah-tindakan-container" class="space-y-2">
                                    @forelse($pmr->detailTindakans as $dt)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 tindakan-row">
                                            <select name="tindakan_ids[]" class="sm:col-span-9 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold">
                                                <option value="">-- Hapus / Pilih Tindakan --</option>
                                                @foreach($tindakans as $td)
                                                    <option value="{{ $td->id }}" {{ $dt->tindakan_id === $td->id ? 'selected' : '' }}>{{ $td->nama_tindakan }} — Rp {{ number_format($td->tarif, 0, ',', '.') }}</option>
                                                @endforeach
                                            </select>
                                            <input type="number" name="tindakan_jumlah[]" value="{{ $dt->jumlah }}" min="1" class="sm:col-span-2 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-mono">
                                            <button type="button" onclick="hapusBaris(this, 'ubah-tindakan-container')" class="sm:col-span-1 px-2 py-2 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold border border-rose-200">&times;</button>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 tindakan-row">
                                            <select name="tindakan_ids[]" class="sm:col-span-9 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold">
                                                <option value="">-- Tidak ada / Pilih Tindakan --</option>
                                                @foreach($tindakans as $td)
                                                    <option value="{{ $td->id }}">{{ $td->nama_tindakan }} — Rp {{ number_format($td->tarif, 0, ',', '.') }}</option>
                                                @endforeach
                                            </select>
                                            <input type="number" name="tindakan_jumlah[]" value="1" min="1" class="sm:col-span-2 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-mono">
                                            <button type="button" onclick="hapusBaris(this, 'ubah-tindakan-container')" class="sm:col-span-1 px-2 py-2 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold border border-rose-200">&times;</button>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Perubahan Diagnosis *</label>
                                <input type="text" name="catatan_perubahan" required placeholder="Contoh: Hasil evaluasi klinis lanjutan..."
                                    class="w-full px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs outline-none">
                            </div>

                            <button type="submit" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition">
                                Simpan Perubahan Diagnosis
                            </button>
                        </form>
                    </details>
                </div>
            @endif
        @else
            <div class="bg-white p-12 rounded-2xl border border-slate-200/80 text-center text-sm text-slate-400">
                Pilih pasien dari daftar antrean di sebelah kiri untuk memulai pemeriksaan.
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function tambahBarisDiagnosis(containerId) {
        const container = document.getElementById(containerId);
        const firstRow = container.querySelector('.diagnosis-row');
        const clone = firstRow.cloneNode(true);
        clone.querySelectorAll('select').forEach((s, idx) => {
            s.selectedIndex = idx === 1 ? 1 : 0;
        });
        container.appendChild(clone);
    }

    function tambahBarisTindakan(containerId) {
        const container = document.getElementById(containerId);
        const firstRow = container.querySelector('.tindakan-row');
        const clone = firstRow.cloneNode(true);
        clone.querySelector('select').selectedIndex = 0;
        clone.querySelector('input[type="number"]').value = 1;
        container.appendChild(clone);
    }

    function hapusBaris(btn, containerId) {
        const container = document.getElementById(containerId);
        if (container.children.length > 1) {
            btn.closest('div').remove();
        }
    }
</script>
@endpush
