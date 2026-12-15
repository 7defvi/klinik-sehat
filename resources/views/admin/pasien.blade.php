@extends('layouts.app')

@section('title', 'Pasien & Polis Asuransi')
@section('page_title', 'Manajemen Pasien & Multi-Polis Asuransi')
@section('page_subtitle', 'Kelola identitas pasien dan kepemilikan polis asuransi (satu pasien dapat memiliki lebih dari satu polis)')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- Tambah Pasien Baru -->
    <div class="xl:col-span-4">
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs sticky top-24">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Tambah Pasien Baru</h3>
            <form action="/admin/pasien" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">No. Identitas (NIK)</label>
                    <input type="text" name="no_identitas" required placeholder="357101xxxxxxxxxx" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required placeholder="Nama Pasien" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" required class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">No. Telepon</label>
                    <input type="text" name="no_telp" required placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    Simpan Data Pasien
                </button>
            </form>
        </div>
    </div>

    <!-- Daftar Pasien & Polis -->
    <div class="xl:col-span-8 space-y-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Daftar Pasien Klinik ({{ $pasiens->count() }})</h3>
                <p class="text-xs text-slate-500">Klik tambah polis pada kartu pasien untuk mendaftarkan asuransi</p>
            </div>
            <form action="/admin/pasien" method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama / NIK / ID..." class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white">
                <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl">Cari</button>
            </form>
        </div>

        @forelse($pasiens as $p)
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-0.5 rounded-md bg-teal-50 text-teal-700 font-mono text-[11px] font-bold border border-teal-200">{{ $p->id_pasien ?? 'PSN-' . $p->id }}</span>
                            <h4 class="text-base font-bold text-slate-900">{{ $p->nama }}</h4>
                            @if($p->jenis_kelamin)
                                <span class="text-xs text-slate-400">({{ $p->jenis_kelamin }})</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 mt-1 font-mono">NIK: {{ $p->no_identitas }} • Lahir: {{ optional($p->tgl_lahir)->format('d/m/Y') }} • Telp: {{ $p->no_telp }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $p->alamat }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg text-xs font-semibold">{{ $p->kunjungans->count() }} Kunjungan</span>
                        <a href="/rekam-medis?pasien_id={{ $p->id }}" class="px-3 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 rounded-xl text-xs font-bold transition">
                            Rekam Medis
                        </a>
                        <a href="/admin/pendaftaran?pasien_id={{ $p->id }}" class="px-3 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition">
                            + Daftarkan Kunjungan
                        </a>
                    </div>
                </div>

                <!-- Polis Asuransi Pasien -->
                <div class="pt-4 border-t border-slate-100">
                    <p class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">Polis Asuransi Milik Pasien ({{ $p->polisAsuransis->count() }})</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 mb-3">
                        @forelse($p->polisAsuransis as $pol)
                            <div class="p-3 rounded-xl border {{ $pol->status_aktif ? 'bg-indigo-50/50 border-indigo-200' : 'bg-slate-50 border-slate-200 opacity-70' }} flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-xs font-bold text-slate-800">{{ $pol->asuransi->nama_perusahaan ?? '-' }}</p>
                                    <p class="text-[11px] font-mono text-slate-500">{{ $pol->id_polis }} • No. {{ $pol->no_polis }}</p>
                                </div>
                                <form action="/admin/polis/{{ $pol->id }}/toggle" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg text-[11px] font-bold border {{ $pol->status_aktif ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-200 text-slate-600 border-slate-300' }}">
                                        {{ $pol->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic col-span-2">Belum ada polis asuransi terdaftar untuk pasien ini.</p>
                        @endforelse
                    </div>

                    <form action="/admin/pasien/{{ $p->id }}/polis" method="POST" class="flex flex-col sm:flex-row gap-2">
                        @csrf
                        <select name="asuransi_id" required class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none">
                            <option value="">-- Pilih Perusahaan Asuransi --</option>
                            @foreach($asuransis as $asr)
                                <option value="{{ $asr->id }}">{{ $asr->nama_perusahaan }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="no_polis" required placeholder="Nomor Polis Asuransi..." class="flex-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono outline-none">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition shrink-0">
                            + Tambah Polis
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white p-10 text-center text-sm text-slate-400 rounded-2xl border border-slate-200">Data pasien tidak ditemukan.</div>
        @endforelse
    </div>
</div>
@endsection
