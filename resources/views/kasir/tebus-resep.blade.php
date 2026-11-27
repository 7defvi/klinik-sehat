@extends('layouts.app')

@section('title', 'Tebus Resep Obat')
@section('page_title', 'Penebusan Resep Obat Pasien')
@section('page_subtitle', 'Validasi ketersediaan stok obat pada resep dokter dan lakukan pemotongan stok otomatis saat ditebus')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- DAFTAR RESEP PASIEN (KIRI) -->
    <div class="xl:col-span-8 space-y-4">
        @forelse($reseps as $resep)
            @php
                $semuaCukup = $resep->detailReseps->every(fn($d) => $d->obat && $d->obat->stok >= $d->jumlah);
                $totalResep = $resep->detailReseps->sum('subtotal');
            @endphp
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2.5 py-0.5 rounded-lg bg-slate-900 text-white font-mono text-xs font-bold">{{ $resep->id_resep }}</span>
                            <span class="text-xs font-mono text-slate-400">{{ optional($resep->tgl_resep)->format('d/m/Y') }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $resep->status_tebus === 'Sudah Ditebus' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                {{ $resep->status_tebus }}
                            </span>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 mt-1.5">{{ $resep->pemeriksaan->kunjungan->pasien->nama ?? '-' }}</h3>
                        <p class="text-xs text-slate-500">Dokter: {{ $resep->pemeriksaan->kunjungan->dokter->nama_dokter ?? '-' }} • Kunjungan: <span class="font-mono">{{ $resep->pemeriksaan->kunjungan->id_kunjungan ?? '-' }}</span></p>
                    </div>
                    <div class="text-right">
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Total Harga Obat</p>
                        <p class="text-lg font-extrabold font-mono text-slate-900">Rp {{ number_format($totalResep, 0, ',', '.') }}</p>
                    </div>
                </div>

                <!-- Detail Item Obat -->
                <div class="overflow-x-auto border border-slate-100 rounded-xl">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase border-b border-slate-100">
                            <tr>
                                <th class="px-4 py-2.5">Nama Obat</th>
                                <th class="px-4 py-2.5">Aturan Pakai</th>
                                <th class="px-4 py-2.5 text-center">Diminta</th>
                                <th class="px-4 py-2.5 text-center">Stok Apotek</th>
                                <th class="px-4 py-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($resep->detailReseps as $dr)
                                @php $cukup = $dr->obat && $dr->obat->stok >= $dr->jumlah; @endphp
                                <tr>
                                    <td class="px-4 py-2.5 font-bold text-slate-800">{{ $dr->obat->nama_obat ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-slate-600">{{ $dr->aturan_pakai }}</td>
                                    <td class="px-4 py-2.5 text-center font-mono font-bold">{{ $dr->jumlah }}</td>
                                    <td class="px-4 py-2.5 text-center font-mono">
                                        @if($resep->status_tebus === 'Sudah Ditebus')
                                            <span class="text-slate-400">{{ $dr->obat->stok ?? 0 }}</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-md font-bold {{ $cukup ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }}">
                                                {{ $dr->obat->stok ?? 0 }} {{ $cukup ? '✓' : '(Kurang)' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-mono font-bold">Rp {{ number_format($dr->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($resep->status_tebus === 'Belum Ditebus')
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        @if(!$semuaCukup)
                            <p class="text-xs font-bold text-rose-600">Stok sebagian obat pada resep ini tidak mencukupi — belum bisa ditebus.</p>
                        @else
                            <p class="text-xs font-semibold text-emerald-700">Seluruh stok obat tersedia untuk penebusan.</p>
                        @endif

                        <div class="flex items-center gap-2">
                            <form action="/kasir/tebus-resep" method="POST">
                                @csrf
                                <input type="hidden" name="resep_id" value="{{ $resep->id }}">
                                <input type="hidden" name="aksi" value="tidak_tebus">
                                <button type="submit" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                                    Pasien Tidak Menebus
                                </button>
                            </form>

                            <form action="/kasir/tebus-resep" method="POST">
                                @csrf
                                <input type="hidden" name="resep_id" value="{{ $resep->id }}">
                                <input type="hidden" name="aksi" value="tebus">
                                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                    Proses Tebus & Potong Stok
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white p-10 text-center text-sm text-slate-400 rounded-2xl border border-slate-200">
                Belum ada resep obat yang diterbitkan dokter.
            </div>
        @endforelse
    </div>

    <!-- STOK APOTEK (KANAN) -->
    <div class="xl:col-span-4">
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs sticky top-24">
            <h3 class="text-sm font-bold text-slate-900 mb-3">Stok Obat Apotek Saat Ini</h3>
            <div class="space-y-2 max-h-[550px] overflow-y-auto custom-scrollbar">
                @foreach($obats as $ob)
                    <div class="p-3 rounded-xl border {{ $ob->stok == 0 ? 'bg-rose-50/70 border-rose-200' : 'bg-slate-50 border-slate-200/60' }} flex items-center justify-between text-xs">
                        <div>
                            <p class="font-bold text-slate-800">{{ $ob->nama_obat }}</p>
                            <p class="font-mono text-[11px] text-slate-500">Rp {{ number_format($ob->harga, 0, ',', '.') }} / {{ $ob->satuan }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg font-mono font-bold {{ $ob->stok == 0 ? 'bg-rose-100 text-rose-700' : 'bg-white text-slate-800 border border-slate-200' }}">
                            {{ $ob->stok }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
