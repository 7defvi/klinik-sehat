@extends('layouts.app')

@section('title', 'Master Data Klinik')
@section('page_title', 'Master Data Klinik')
@section('page_subtitle', 'Kelola data referensi Obat & Stok Apotek, Tindakan Medis, Diagnosis ICD-10, dan Perusahaan Asuransi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 min-w-0">

    <!-- 1. MASTER OBAT & STOK -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4 min-w-0">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-900">Data Obat & Stok Apotek ({{ $obats->count() }})</h3>
        </div>

        <form action="/admin/master/obat" method="POST" class="grid grid-cols-1 sm:grid-cols-6 gap-2">
            @csrf
            <input type="text" name="nama_obat" required placeholder="Nama Obat"
                class="sm:col-span-3 min-w-0 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
            <input type="text" name="satuan" value="Strip" required placeholder="Satuan"
                class="sm:col-span-1 min-w-0 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
            <input type="number" name="stok" required min="0" placeholder="Stok"
                class="sm:col-span-2 min-w-0 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
            <input type="number" name="harga" required min="0" placeholder="Harga (Rp)"
                class="sm:col-span-3 min-w-0 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
            <button type="submit"
                class="sm:col-span-3 py-2 px-3 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl transition whitespace-nowrap cursor-pointer">
                + Tambah Obat
            </button>
        </form>

        <div class="max-h-80 overflow-y-auto custom-scrollbar divide-y divide-slate-100 border border-slate-100 rounded-xl">
            @forelse($obats as $ob)
                <div class="p-3 text-xs hover:bg-slate-50/70 space-y-2" x-data="{ editing: false }">
                    <!-- Mode Tampil -->
                    <div x-show="!editing" class="flex flex-wrap items-center justify-between gap-2">
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-slate-800 break-words">{{ $ob->nama_obat }}</p>
                            <p class="text-[11px] font-mono text-slate-400">
                                {{ $ob->id_obat }} • {{ $ob->satuan }} •
                                <span class="{{ $ob->stok == 0 ? 'text-rose-600 font-bold' : 'text-slate-600 font-semibold' }}">
                                    Stok: {{ $ob->stok }}
                                </span>
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="font-mono font-bold text-slate-700 whitespace-nowrap">
                                Rp {{ number_format($ob->harga, 0, ',', '.') }}
                            </span>
                            <button type="button" @click="editing = true"
                                class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg font-bold whitespace-nowrap cursor-pointer">
                                Edit
                            </button>
                            <form action="/admin/master/obat/{{ $ob->id }}" method="POST" onsubmit="return confirm('Hapus obat {{ $ob->nama_obat }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-lg font-bold whitespace-nowrap cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Mode Edit -->
                    <form x-show="editing" x-cloak action="/admin/master/obat/{{ $ob->id }}" method="POST" class="grid grid-cols-1 sm:grid-cols-6 gap-1.5 pt-1">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="nama_obat" value="{{ $ob->nama_obat }}" required
                            class="sm:col-span-2 min-w-0 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-teal-500/40">
                        <input type="text" name="satuan" value="{{ $ob->satuan }}" required
                            class="sm:col-span-1 min-w-0 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-teal-500/40">
                        <input type="number" name="stok" value="{{ $ob->stok }}" min="0" required title="Stok"
                            class="sm:col-span-1 min-w-0 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono text-xs outline-none focus:ring-2 focus:ring-teal-500/40">
                        <input type="number" name="harga" value="{{ (int) $ob->harga }}" min="0" required title="Harga"
                            class="sm:col-span-2 min-w-0 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono text-xs outline-none focus:ring-2 focus:ring-teal-500/40">
                        <div class="sm:col-span-6 flex justify-end gap-1.5 pt-1">
                            <button type="button" @click="editing = false"
                                class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg font-bold cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-3 py-1 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-bold cursor-pointer">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            @empty
                <p class="p-6 text-center text-xs text-slate-400">Belum ada data obat.</p>
            @endforelse
        </div>
    </div>

    <!-- 2. MASTER TINDAKAN MEDIS -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4 min-w-0">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-900">Master Tindakan & Tarif ({{ $tindakans->count() }})</h3>
        </div>

        <form action="/admin/master/tindakan" method="POST" class="grid grid-cols-1 sm:grid-cols-6 gap-2">
            @csrf
            <input type="text" name="nama_tindakan" required placeholder="Nama Tindakan Medis"
                class="sm:col-span-3 min-w-0 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/40">
            <input type="number" name="tarif" required min="0" placeholder="Tarif (Rp)"
                class="sm:col-span-2 min-w-0 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/40">
            <button type="submit"
                class="sm:col-span-1 py-2 px-3 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl transition whitespace-nowrap cursor-pointer">
                + Tambah
            </button>
        </form>

        <div class="max-h-80 overflow-y-auto custom-scrollbar divide-y divide-slate-100 border border-slate-100 rounded-xl">
            @forelse($tindakans as $td)
                <div class="p-3 text-xs hover:bg-slate-50/70 space-y-2" x-data="{ editing: false }">
                    <!-- Mode Tampil -->
                    <div x-show="!editing" class="flex flex-wrap items-center justify-between gap-2">
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-slate-800 break-words">{{ $td->nama_tindakan }}</p>
                            <p class="text-[11px] font-mono text-slate-400">{{ $td->id_tindakan }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="font-mono font-bold text-slate-700 whitespace-nowrap">
                                Rp {{ number_format($td->tarif, 0, ',', '.') }}
                            </span>
                            <button type="button" @click="editing = true"
                                class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg font-bold whitespace-nowrap cursor-pointer">
                                Edit
                            </button>
                            <form action="/admin/master/tindakan/{{ $td->id }}" method="POST" onsubmit="return confirm('Hapus tindakan {{ $td->nama_tindakan }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-lg font-bold whitespace-nowrap cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Mode Edit -->
                    <form x-show="editing" x-cloak action="/admin/master/tindakan/{{ $td->id }}" method="POST" class="flex flex-wrap items-center gap-1.5 pt-1">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="nama_tindakan" value="{{ $td->nama_tindakan }}" required
                            class="flex-1 min-w-[160px] px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-sky-500/40">
                        <input type="number" name="tarif" value="{{ (int) $td->tarif }}" min="0" required
                            class="w-28 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono text-xs outline-none focus:ring-2 focus:ring-sky-500/40">
                        <button type="button" @click="editing = false"
                            class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg font-bold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white rounded-lg font-bold cursor-pointer">
                            Simpan
                        </button>
                    </form>
                </div>
            @empty
                <p class="p-6 text-center text-xs text-slate-400">Belum ada data tindakan medis.</p>
            @endforelse
        </div>
    </div>

    <!-- 3. MASTER DIAGNOSIS ICD-10 -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4 min-w-0">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-900">Master Diagnosis ICD-10 ({{ $diagnoses->count() }})</h3>
        </div>

        <form action="/admin/master/diagnosis" method="POST" class="grid grid-cols-1 sm:grid-cols-6 gap-2">
            @csrf
            <input type="text" name="kode_icd" required placeholder="Kode ICD (J00)"
                class="sm:col-span-2 min-w-0 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono uppercase outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
            <input type="text" name="nama_diagnosis" required placeholder="Nama Diagnosis Penyakit"
                class="sm:col-span-3 min-w-0 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/40">
            <button type="submit"
                class="sm:col-span-1 py-2 px-3 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl transition whitespace-nowrap cursor-pointer">
                + Tambah
            </button>
        </form>

        <div class="max-h-72 overflow-y-auto custom-scrollbar divide-y divide-slate-100 border border-slate-100 rounded-xl">
            @forelse($diagnoses as $dg)
                <div class="p-3 text-xs hover:bg-slate-50/70 space-y-2" x-data="{ editing: false }">
                    <!-- Mode Tampil -->
                    <div x-show="!editing" class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-start sm:items-center gap-2 min-w-0 flex-1">
                            <span class="px-2 py-0.5 rounded bg-sky-50 text-sky-700 font-mono font-bold border border-sky-200 shrink-0">
                                {{ $dg->kode_icd }}
                            </span>
                            <span class="font-semibold text-slate-800 break-words">{{ $dg->nama_diagnosis }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" @click="editing = true"
                                class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg font-bold whitespace-nowrap cursor-pointer">
                                Edit
                            </button>
                            <form action="/admin/master/diagnosis/{{ $dg->id }}" method="POST" onsubmit="return confirm('Hapus diagnosis {{ $dg->kode_icd }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-lg font-bold whitespace-nowrap cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Mode Edit -->
                    <form x-show="editing" x-cloak action="/admin/master/diagnosis/{{ $dg->id }}" method="POST" class="flex flex-wrap items-center gap-1.5 pt-1">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="kode_icd" value="{{ $dg->kode_icd }}" required
                            class="w-24 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono text-xs uppercase outline-none focus:ring-2 focus:ring-teal-500/40">
                        <input type="text" name="nama_diagnosis" value="{{ $dg->nama_diagnosis }}" required
                            class="flex-1 min-w-[160px] px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-teal-500/40">
                        <button type="button" @click="editing = false"
                            class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg font-bold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-3 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-bold cursor-pointer">
                            Simpan
                        </button>
                    </form>
                </div>
            @empty
                <p class="p-6 text-center text-xs text-slate-400">Belum ada data diagnosis ICD-10.</p>
            @endforelse
        </div>
    </div>

    <!-- 4. MASTER PERUSAHAAN ASURANSI -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4 min-w-0">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-900">Perusahaan Asuransi Mitra ({{ $asuransis->count() }})</h3>
        </div>

        <form action="/admin/master/asuransi" method="POST" class="grid grid-cols-1 sm:grid-cols-6 gap-2">
            @csrf
            <input type="text" name="kode_perusahaan" placeholder="Kode (BPJS)"
                class="sm:col-span-2 min-w-0 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono uppercase outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500/40">
            <input type="text" name="nama_perusahaan" required placeholder="Nama Perusahaan Asuransi"
                class="sm:col-span-3 min-w-0 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500/40">
            <button type="submit"
                class="sm:col-span-1 py-2 px-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition whitespace-nowrap cursor-pointer">
                + Tambah
            </button>
        </form>

        <div class="max-h-72 overflow-y-auto custom-scrollbar divide-y divide-slate-100 border border-slate-100 rounded-xl">
            @forelse($asuransis as $asr)
                <div class="p-3 text-xs hover:bg-slate-50/70 space-y-2" x-data="{ editing: false }">
                    <!-- Mode Tampil -->
                    <div x-show="!editing" class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0 flex-1">
                            <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-mono font-bold border border-indigo-200 shrink-0">
                                {{ $asr->kode_perusahaan ?: '-' }}
                            </span>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-800 break-words">{{ $asr->nama_perusahaan }}</p>
                                <p class="text-[11px] font-mono text-slate-400">{{ $asr->id_asuransi }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" @click="editing = true"
                                class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg font-bold whitespace-nowrap cursor-pointer">
                                Edit
                            </button>
                            <form action="/admin/master/asuransi/{{ $asr->id }}" method="POST" onsubmit="return confirm('Hapus asuransi {{ $asr->nama_perusahaan }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-lg font-bold whitespace-nowrap cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Mode Edit -->
                    <form x-show="editing" x-cloak action="/admin/master/asuransi/{{ $asr->id }}" method="POST" class="flex flex-wrap items-center gap-1.5 pt-1">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="kode_perusahaan" value="{{ $asr->kode_perusahaan }}" placeholder="Kode"
                            class="w-24 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono text-xs uppercase outline-none focus:ring-2 focus:ring-indigo-500/40">
                        <input type="text" name="nama_perusahaan" value="{{ $asr->nama_perusahaan }}" required
                            class="flex-1 min-w-[160px] px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs outline-none focus:ring-2 focus:ring-indigo-500/40">
                        <button type="button" @click="editing = false"
                            class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg font-bold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-bold cursor-pointer">
                            Simpan
                        </button>
                    </form>
                </div>
            @empty
                <p class="p-6 text-center text-xs text-slate-400">Belum ada perusahaan asuransi mitra.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection