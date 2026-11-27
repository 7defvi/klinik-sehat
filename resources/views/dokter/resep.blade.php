@extends('layouts.app')

@section('title', 'Resep Obat')
@section('page_title', 'Pembuatan Resep & Pengecekan Stok Obat')
@section('page_subtitle', 'Terbitkan resep obat untuk pasien selesai diperiksa; sistem memeriksa ketersediaan stok secara otomatis')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- FORM BUAT RESEP (KIRI) -->
    <div class="xl:col-span-7">
        <form action="/dokter/resep" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-5">
            @csrf
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-900">Terbitkan Resep Baru</h3>
                <p class="text-xs text-slate-500">Resep terhubung ke hasil pemeriksaan dan akan berstatus "Belum Ditebus"</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Pilih Pemeriksaan Pasien *</label>
                <select name="pemeriksaan_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/40">
                    <option value="">-- Pilih Pasien yang Sudah Diperiksa --</option>
                    @foreach($pemeriksaans as $pmr)
                        <option value="{{ $pmr->id }}" {{ (string) $selectedPemeriksaanId === (string) $pmr->id ? 'selected' : '' }}>
                            {{ $pmr->id_pemeriksaan }} — {{ $pmr->kunjungan->pasien->nama ?? '-' }} ({{ $pmr->kunjungan->dokter->nama_dokter ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="text-xs font-bold text-slate-600 uppercase">Daftar Obat & Aturan Pakai *</label>
                    <button type="button" onclick="tambahBarisObat()" class="px-3 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-bold rounded-xl border border-sky-200">
                        + Tambah Obat
                    </button>
                </div>

                <div id="stok-warning-box" class="hidden mb-3 p-3.5 rounded-xl bg-amber-50 border border-amber-300 text-xs text-amber-900 font-semibold"></div>

                <div id="obat-container" class="space-y-2.5">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 obat-row p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                        <div class="sm:col-span-5">
                            <select name="obat_ids[]" required onchange="cekStokSemua()" class="obat-select w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold outline-none">
                                <option value="">-- Pilih Obat --</option>
                                @foreach($obats as $ob)
                                    <option value="{{ $ob->id }}" data-stok="{{ $ob->stok }}" data-nama="{{ $ob->nama_obat }}">
                                        {{ $ob->nama_obat }} (Stok: {{ $ob->stok }} {{ $ob->satuan }}) — Rp {{ number_format($ob->harga, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <input type="number" name="jumlah[]" value="1" min="1" required oninput="cekStokSemua()" placeholder="Jml"
                                class="obat-qty w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-mono outline-none">
                        </div>
                        <div class="sm:col-span-4">
                            <input type="text" name="aturan_pakai[]" required placeholder="3x1 sesudah makan"
                                class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs outline-none">
                        </div>
                        <div class="sm:col-span-1 flex items-center justify-end">
                            <button type="button" onclick="hapusBarisObat(this)" class="w-full py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl text-xs font-bold border border-rose-200">&times;</button>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-3 bg-gradient-to-r from-sky-600 to-teal-600 hover:from-sky-700 hover:to-teal-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-sky-500/20 transition">
                Simpan & Terbitkan Resep ke Kasir
            </button>
        </form>
    </div>

    <!-- DAFTAR RESEP & STOK OBAT (KANAN) -->
    <div class="xl:col-span-5 space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900 mb-3">Resep Diterbitkan ({{ $reseps->count() }})</h3>
            <div class="space-y-3 max-h-[420px] overflow-y-auto custom-scrollbar pr-1">
                @forelse($reseps as $r)
                    <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/50 space-y-2">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-mono text-xs font-bold text-slate-800">{{ $r->id_resep }}</span>
                                <p class="text-sm font-bold text-slate-900">{{ $r->pemeriksaan->kunjungan->pasien->nama ?? '-' }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $r->status_tebus === 'Sudah Ditebus' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                {{ $r->status_tebus }}
                            </span>
                        </div>
                        <ul class="text-xs text-slate-600 space-y-1 pt-2 border-t border-slate-200/60">
                            @foreach($r->detailReseps as $dr)
                                <li class="flex justify-between">
                                    <span>{{ $dr->obat->nama_obat ?? '-' }} (x{{ $dr->jumlah }}) — <span class="italic">{{ $dr->aturan_pakai }}</span></span>
                                    <span class="font-mono font-semibold">Rp {{ number_format($dr->subtotal, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-6">Belum ada resep diterbitkan.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900 mb-3">Monitor Stok Apotek</h3>
            <div class="space-y-2 max-h-60 overflow-y-auto custom-scrollbar">
                @foreach($obats as $ob)
                    <div class="flex items-center justify-between text-xs p-2.5 rounded-xl {{ $ob->stok == 0 ? 'bg-rose-50 border border-rose-200' : 'bg-slate-50' }}">
                        <span class="font-semibold text-slate-800">{{ $ob->nama_obat }}</span>
                        <span class="font-mono font-bold {{ $ob->stok == 0 ? 'text-rose-600' : ($ob->stok <= 10 ? 'text-amber-600' : 'text-emerald-700') }}">
                            {{ $ob->stok == 0 ? 'STOK HABIS (0)' : $ob->stok . ' ' . $ob->satuan }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function tambahBarisObat() {
        const container = document.getElementById('obat-container');
        const firstRow = container.querySelector('.obat-row');
        const clone = firstRow.cloneNode(true);
        clone.querySelector('select').selectedIndex = 0;
        clone.querySelector('input[type="number"]').value = 1;
        clone.querySelector('input[type="text"]').value = '';
        container.appendChild(clone);
        cekStokSemua();
    }

    function hapusBarisObat(btn) {
        const container = document.getElementById('obat-container');
        if (container.children.length > 1) {
            btn.closest('.obat-row').remove();
            cekStokSemua();
        }
    }

    function cekStokSemua() {
        const warnings = [];
        document.querySelectorAll('.obat-row').forEach(row => {
            const select = row.querySelector('.obat-select');
            const qtyInput = row.querySelector('.obat-qty');
            const opt = select.options[select.selectedIndex];
            if (opt && opt.value) {
                const stok = parseInt(opt.dataset.stok || '0', 10);
                const nama = opt.dataset.nama || 'Obat';
                const qty = parseInt(qtyInput.value || '1', 10);
                if (stok === 0) {
                    warnings.push(`${nama}: STOK HABIS (0)`);
                } else if (qty > stok) {
                    warnings.push(`${nama}: diminta ${qty}, tersedia hanya ${stok}`);
                }
            }
        });

        const box = document.getElementById('stok-warning-box');
        if (warnings.length > 0) {
            box.classList.remove('hidden');
            box.innerHTML = 'Peringatan Stok Obat: ' + warnings.join(' | ') + '. Anda tetap dapat menyimpan resep (status: Belum Ditebus).';
        } else {
            box.classList.add('hidden');
        }
    }
</script>
@endpush
