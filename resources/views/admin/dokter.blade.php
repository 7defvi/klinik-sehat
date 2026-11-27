@extends('layouts.app')

@section('title', 'Dokter & Jadwal Praktik')
@section('page_title', 'Manajemen Dokter & Jadwal Praktik')
@section('page_subtitle', 'Kelola profil dokter spesialis, tarif konsultasi, dan jadwal praktik mingguan klinik')

@section('content')
    <!-- Form Tambah / Edit Dokter -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <h3 class="text-sm font-bold text-slate-900 mb-4">
            {{ isset($dokter) ? 'Edit Data Dokter: ' . $dokter->nama_dokter : 'Tambah Dokter Baru' }}
        </h3>
        <form action="{{ isset($dokter) ? url('/admin/dokter/' . $dokter->id) : url('/admin/dokter') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf
            @if(isset($dokter)) @method('PUT') @endif

            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Nama Dokter & Gelar</label>
                <input type="text" name="nama_dokter" value="{{ $dokter->nama_dokter ?? old('nama_dokter') }}" required placeholder="dr. Andi Pratama, Sp.PD"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Spesialisasi Poli</label>
                <input type="text" name="spesialis" value="{{ $dokter->spesialis ?? old('spesialis') }}" required placeholder="Spesialis Penyakit Dalam"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Tarif Pemeriksaan (Rp)</label>
                <input type="number" name="tarif_konsultasi" value="{{ $dokter->tarif_konsultasi ?? old('tarif_konsultasi', 50000) }}" min="0"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    {{ isset($dokter) ? 'Simpan Perubahan' : '+ Tambah Dokter' }}
                </button>
                @if(isset($dokter))
                    <a href="/admin/dokter" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Batal</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Daftar Dokter & Jadwal Praktik -->
    <div class="space-y-4">
        @forelse($dokters as $d)
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 font-mono text-[11px] font-bold border border-sky-200">{{ $d->id_dokter ?? 'DOK-' . $d->id }}</span>
                            <h4 class="text-base font-bold text-slate-900">{{ $d->nama_dokter }}</h4>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">{{ $d->spesialis }} • Tarif Pemeriksaan: <span class="font-mono font-bold text-slate-700">Rp {{ number_format($d->tarif_konsultasi ?? 50000, 0, ',', '.') }}</span></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="/admin/dokter/{{ $d->id }}/edit" class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold rounded-xl border border-amber-200 transition">Edit Profil</a>
                        <form action="/admin/dokter/{{ $d->id }}" method="POST" onsubmit="return confirm('Hapus dokter ini beserta jadwalnya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold rounded-xl border border-rose-200 transition">Hapus</button>
                        </form>
                    </div>
                </div>

                <!-- Jadwal Praktik -->
                <div class="pt-4 border-t border-slate-100">
                    <p class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-2.5">Jadwal Praktik Mingguan</p>
                    <div class="flex flex-wrap gap-2 mb-3">
                        @forelse($d->jadwalPraktiks as $j)
                            <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                                <span class="font-bold text-slate-800">{{ $j->hari }}</span>
                                <span class="font-mono text-slate-500">{{ substr($j->jam_mulai, 0, 5) }}–{{ substr($j->jam_selesai, 0, 5) }}</span>
                                <form action="/admin/jadwal/{{ $j->id }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Jadwal" class="text-rose-500 hover:text-rose-700 font-bold ml-1">&times;</button>
                                </form>
                            </div>
                        @empty
                            <span class="text-xs text-slate-400 italic">Belum ada jadwal praktik diatur.</span>
                        @endforelse
                    </div>

                    <form action="/admin/dokter/{{ $d->id }}/jadwal" method="POST" class="flex flex-wrap items-center gap-2">
                        @csrf
                        <select name="hari" required class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold outline-none">
                            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h)
                                <option value="{{ $h }}">{{ $h }}</option>
                            @endforeach
                        </select>
                        <input type="time" name="jam_mulai" value="08:00" required class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono outline-none">
                        <span class="text-xs text-slate-400">s/d</span>
                        <input type="time" name="jam_selesai" value="16:00" required class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono outline-none">
                        <button type="submit" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl transition">+ Atur Jadwal</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white p-10 text-center text-sm text-slate-400 rounded-2xl border border-slate-200">Belum ada data dokter.</div>
        @endforelse
    </div>
@endsection
