@extends('layouts.app')

@section('title', 'Master Data Klinik')
@section('page_title', 'Master Data Klinik')
@section('page_subtitle', 'Kelola data referensi Obat & Stok Apotek, Tindakan Medis, Diagnosis ICD-10, dan Perusahaan Asuransi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- 1. MASTER OBAT & STOK -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-900">Data Obat & Stok Apotek ({{ $obats->count() }})</h3>
        </div>

        <form action="/admin/master/obat" method="POST" class="grid grid-cols-2 sm:grid-cols-4 gap-2">
            @csrf
            <input type="text" name="nama_obat" required placeholder="Nama Obat" class="col-span-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none">
            <input type="text" name="satuan" value="Strip" required placeholder="Satuan" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none">
            <input type="number" name="stok" required min="0" placeholder="Stok" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none">
            <input type="number" name="harga" required min="0" placeholder="Harga (Rp)" class="col-span-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono outline-none">
            <button type="submit" class="col-span-2 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl transition">+ Tambah Obat</button>
        </form>

        <div class="max-h-72 overflow-y-auto custom-scrollbar divide-y divide-slate-100 border border-slate-100 rounded-xl">
            @foreach($obats as $ob)
                <form action="/admin/master/obat/{{ $ob->id }}" method="POST" class="p-3 flex flex-wrap items-center justify-between gap-2 text-xs hover:bg-slate-50/70">
                    @csrf
                    @method('PATCH')
                    <div>
                        <p class="font-bold text-slate-800">{{ $ob->nama_obat }}</p>
                        <p class="text-[11px] font-mono text-slate-400">{{ $ob->id_obat }} • {{ $ob->satuan }}</p>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <input type="number" name="harga" value="{{ (int) $ob->harga }}" min="0" class="w-24 px-2 py-1 bg-white border border-slate-200 rounded-lg font-mono text-xs" title="Harga">
                        <input type="number" name="stok" value="{{ $ob->stok }}" min="0" class="w-16 px-2 py-1 bg-white border {{ $ob->stok == 0 ? 'border-rose-400 text-rose-600 font-bold' : 'border-slate-200' }} rounded-lg font-mono text-xs" title="Stok">
                        <button type="submit" class="px-2.5 py-1 bg-slate-800 hover:bg-slate-900 text-white rounded-lg font-bold">Simpan</button>
                    </div>
                </form>
            @endforeach
        </div>
    </div>

    <!-- 2. MASTER TINDAKAN MEDIS -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-900">Master Tindakan & Tarif ({{ $tindakans->count() }})</h3>
        </div>

        <form action="/admin/master/tindakan" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
            @csrf
            <input type="text" name="nama_tindakan" required placeholder="Nama Tindakan Medis" class="sm:col-span-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none">
            <input type="number" name="tarif" required min="0" placeholder="Tarif (Rp)" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono outline-none">
            <button type="submit" class="py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl transition">+ Tambah</button>
        </form>

        <div class="max-h-72 overflow-y-auto custom-scrollbar divide-y divide-slate-100 border border-slate-100 rounded-xl">
            @foreach($tindakans as $td)
                <div class="p-3 flex items-center justify-between text-xs">
                    <div>
                        <p class="font-bold text-slate-800">{{ $td->nama_tindakan }}</p>
                        <p class="text-[11px] font-mono text-slate-400">{{ $td->id_tindakan }}</p>
                    </div>
                    <span class="font-mono font-bold text-slate-700">Rp {{ number_format($td->tarif, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 3. MASTER DIAGNOSIS ICD-10 -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-900">Master Diagnosis ICD-10 ({{ $diagnoses->count() }})</h3>
        </div>

        <form action="/admin/master/diagnosis" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
            @csrf
            <input type="text" name="kode_icd" required placeholder="Kode ICD (mis: J00)" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono uppercase outline-none">
            <input type="text" name="nama_diagnosis" required placeholder="Nama Diagnosis Penyakit" class="sm:col-span-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none">
            <button type="submit" class="py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl transition">+ Tambah</button>
        </form>

        <div class="max-h-64 overflow-y-auto custom-scrollbar divide-y divide-slate-100 border border-slate-100 rounded-xl">
            @foreach($diagnoses as $dg)
                <div class="p-3 flex items-center justify-between text-xs">
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-0.5 rounded bg-sky-50 text-sky-700 font-mono font-bold border border-sky-200">{{ $dg->kode_icd }}</span>
                        <span class="font-semibold text-slate-800">{{ $dg->nama_diagnosis }}</span>
                    </div>
                    <span class="text-[11px] font-mono text-slate-400">{{ $dg->id_diagnosis }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 4. MASTER PERUSAHAAN ASURANSI -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-900">Perusahaan Asuransi Mitra ({{ $asuransis->count() }})</h3>
        </div>

        <form action="/admin/master/asuransi" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
            @csrf
            <input type="text" name="kode_perusahaan" placeholder="Kode (BPJS)" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono uppercase outline-none">
            <input type="text" name="nama_perusahaan" required placeholder="Nama Perusahaan Asuransi" class="sm:col-span-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none">
            <button type="submit" class="py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition">+ Tambah</button>
        </form>

        <div class="max-h-64 overflow-y-auto custom-scrollbar divide-y divide-slate-100 border border-slate-100 rounded-xl">
            @foreach($asuransis as $asr)
                <div class="p-3 flex items-center justify-between text-xs">
                    <div>
                        <p class="font-bold text-slate-800">{{ $asr->nama_perusahaan }}</p>
                        <p class="text-[11px] font-mono text-slate-400">{{ $asr->id_asuransi }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-mono font-bold border border-indigo-200">{{ $asr->kode_perusahaan ?: '-' }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
