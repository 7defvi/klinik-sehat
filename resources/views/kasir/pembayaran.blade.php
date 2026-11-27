@extends('layouts.app')

@section('title', 'Pembayaran & Klaim')
@section('page_title', 'Pembayaran Layanan, Klaim Asuransi & Penutupan Transaksi')
@section('page_subtitle', 'Hitung rincian biaya kunjungan, proses pembayaran Tunai / Multi-Polis Asuransi, dan tutup transaksi lunas')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- DAFTAR KUNJUNGAN SIAP BAYAR (KIRI) -->
    <div class="xl:col-span-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs space-y-3">
            <h3 class="text-sm font-bold text-slate-900">Tagihan Kunjungan ({{ $kunjungans->count() }})</h3>
            <div class="space-y-2.5 max-h-[680px] overflow-y-auto custom-scrollbar pr-1">
                @forelse($kunjungans as $k)
                    @php
                        $p = $k->pembayaran;
                        $isSelected = $selectedKunjungan && $selectedKunjungan->id === $k->id;
                        $resepBelum = $k->pemeriksaan ? $k->pemeriksaan->reseps->where('status_tebus', 'Belum Ditebus')->count() : 0;
                    @endphp
                    <a href="/kasir/pembayaran?kunjungan_id={{ $k->id }}" class="block p-3.5 rounded-2xl border transition {{ $isSelected ? 'bg-emerald-50/70 border-emerald-400 shadow-xs' : 'bg-slate-50/60 border-slate-200/80 hover:bg-white' }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ $k->pasien->nama ?? '-' }}</p>
                                <p class="text-[11px] font-mono text-slate-400">{{ $k->id_kunjungan }} • {{ optional($k->tgl_kunjungan)->format('d/m/Y') }}</p>
                            </div>
                            @if(!$p)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200 shrink-0">Belum Ditagih</span>
                            @elseif($p->status_transaksi === 'Perlu Ditinjau')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 shrink-0">Perlu Ditinjau!</span>
                            @elseif($p->status_transaksi === 'Ditutup')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700 shrink-0">Ditutup</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $p->status_pembayaran === 'Lunas' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }} shrink-0">{{ $p->status_pembayaran }}</span>
                            @endif
                        </div>
                        @if($resepBelum > 0)
                            <p class="text-[11px] font-semibold text-amber-700 mt-1.5">Ada {{ $resepBelum }} resep belum ditebus</p>
                        @endif
                    </a>
                @empty
                    <p class="text-xs text-slate-400 text-center py-8">Belum ada kunjungan berstatus Selesai Diperiksa.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- DETAIL BILLING & TRANSAKSI (KANAN) -->
    <div class="xl:col-span-8 space-y-6">
        @if($selectedKunjungan)
            @php
                $rincian = $selectedKunjungan->hitungRincianBiaya();
                $pembayaran = $selectedKunjungan->pembayaran;
                $pmr = $selectedKunjungan->pemeriksaan;
                $resepBelum = $pmr ? $pmr->reseps->where('status_tebus', 'Belum Ditebus') : collect();
                $polisAktif = $selectedKunjungan->pasien->polisAsuransis->where('status_aktif', true);
            @endphp

            <!-- Alert Perlu Ditinjau (Activity Diagram 6) -->
            @if($pembayaran && $pembayaran->status_transaksi === 'Perlu Ditinjau')
                <div class="p-5 bg-rose-50 border border-rose-300 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-extrabold text-rose-900">Transaksi Ditandai Perlu Ditinjau</p>
                        <p class="text-xs text-rose-700 mt-0.5">{{ $pembayaran->catatan_tinjauan ?: 'Dokter mengubah diagnosis atau resep baru saja ditebus setelah transaksi dibuat.' }}</p>
                    </div>
                    <form action="/kasir/pembayaran/{{ $pembayaran->id }}/tinjau" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm transition shrink-0">
                            Hitung Ulang & Perbarui Pembayaran
                        </button>
                    </form>
                </div>
            @endif

            <!-- Warning Resep Belum Ditebus -->
            @if($resepBelum->isNotEmpty())
                <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-xs font-semibold text-amber-900">
                        Pasien memiliki {{ $resepBelum->count() }} resep berstatus <strong>Belum Ditebus</strong> (biaya obat hanya dihitung jika resep sudah ditebus di loket farmasi).
                    </p>
                    <a href="/kasir/tebus-resep" class="px-3.5 py-1.5 bg-amber-600 text-white text-xs font-bold rounded-xl shrink-0 text-center">Buka Tebus Resep →</a>
                </div>
            @endif

            <!-- Ringkasan Kunjungan & Rincian Biaya -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <span class="font-mono text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">{{ $selectedKunjungan->id_kunjungan }}</span>
                        <h3 class="text-xl font-extrabold text-slate-900 mt-2">{{ $selectedKunjungan->pasien->nama ?? '-' }}</h3>
                        <p class="text-xs text-slate-500">NIK: <span class="font-mono">{{ $selectedKunjungan->pasien->no_identitas ?? '-' }}</span> • Dokter: {{ $selectedKunjungan->dokter->nama_dokter ?? '-' }}</p>
                    </div>
                    @if($pembayaran)
                        <div class="flex items-center gap-2">
                            <a href="/kasir/pembayaran/{{ $pembayaran->id }}/nota" target="_blank" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition">
                                Cetak Kwitansi / Nota
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Diagnosis & Layanan -->
                @if($pmr)
                    <div class="text-xs space-y-2">
                        <p class="font-bold text-slate-600 uppercase">Diagnosis Aktif:</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($pmr->activeDiagnoses as $dd)
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 font-semibold">[{{ $dd->diagnosis->kode_icd ?? '-' }}] {{ $dd->diagnosis->nama_diagnosis ?? '-' }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Tabel Rincian Biaya -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3">Komponen Biaya</th>
                                <th class="px-4 py-3">Keterangan</th>
                                <th class="px-4 py-3 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="px-4 py-3 font-bold text-slate-800">Pendaftaran</td>
                                <td class="px-4 py-3 text-slate-500">Registrasi kunjungan poliklinik</td>
                                <td class="px-4 py-3 text-right font-mono font-bold">Rp {{ number_format($rincian['Pendaftaran'], 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 font-bold text-slate-800">Pemeriksaan</td>
                                <td class="px-4 py-3 text-slate-500">Jasa pemeriksaan {{ $selectedKunjungan->dokter->nama_dokter ?? 'Dokter' }}</td>
                                <td class="px-4 py-3 text-right font-mono font-bold">Rp {{ number_format($rincian['Pemeriksaan'], 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 font-bold text-slate-800">Tindakan Medis</td>
                                <td class="px-4 py-3 text-slate-500">
                                    @if($pmr && $pmr->detailTindakans->isNotEmpty())
                                        {{ $pmr->detailTindakans->map(fn($t) => ($t->tindakan->nama_tindakan ?? '-') . " (x{$t->jumlah})")->implode(', ') }}
                                    @else
                                        Tidak ada tindakan
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold">Rp {{ number_format($rincian['Tindakan'], 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3 font-bold text-slate-800">Obat (Resep Ditebus)</td>
                                <td class="px-4 py-3 text-slate-500">
                                    @php $resepDitebus = $pmr ? $pmr->reseps->where('status_tebus', 'Sudah Ditebus') : collect(); @endphp
                                    @if($resepDitebus->isNotEmpty())
                                        {{ $resepDitebus->flatMap->detailReseps->map(fn($d) => ($d->obat->nama_obat ?? '-') . " (x{$d->jumlah})")->implode(', ') }}
                                    @else
                                        Belum ada resep yang ditebus
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold">Rp {{ number_format($rincian['Obat'], 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-slate-900 text-white">
                            <tr>
                                <td colspan="2" class="px-4 py-3.5 font-extrabold uppercase tracking-wider">Total Biaya Kunjungan</td>
                                <td class="px-4 py-3.5 text-right font-mono text-base font-extrabold">Rp {{ number_format($rincian['Total'], 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if(!$pembayaran)
                    <!-- FORM PROSES PEMBAYARAN BARU -->
                    <form action="/kasir/pembayaran" method="POST" class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                        @csrf
                        <input type="hidden" name="kunjungan_id" value="{{ $selectedKunjungan->id }}">

                        <h4 class="text-sm font-bold text-slate-900">Pilih Metode Pembayaran</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="p-4 rounded-xl bg-white border-2 border-slate-200 hover:border-emerald-500 cursor-pointer flex items-start space-x-3">
                                <input type="radio" name="metode_bayar" value="Tunai" checked onchange="togglePolisBox(false)" class="mt-1">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Pembayaran Tunai</p>
                                    <p class="text-xs text-slate-500">Pasien membayar penuh langsung di kasir (langsung Lunas).</p>
                                </div>
                            </label>
                            <label class="p-4 rounded-xl bg-white border-2 border-slate-200 hover:border-indigo-500 cursor-pointer flex items-start space-x-3">
                                <input type="radio" name="metode_bayar" value="Asuransi" onchange="togglePolisBox(true)" class="mt-1">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Klaim Asuransi</p>
                                    <p class="text-xs text-slate-500">Pilih 1 atau lebih polis pasien untuk diajukan ke Perusahaan Asuransi.</p>
                                </div>
                            </label>
                        </div>

                        <!-- Pilih Multi-Polis Pasien -->
                        <div id="polis-box" class="hidden p-4 rounded-xl bg-indigo-50/70 border border-indigo-200 space-y-2.5">
                            <p class="text-xs font-bold text-indigo-900">Pilih Polis Asuransi Pasien (Boleh lebih dari satu):</p>
                            @forelse($polisAktif as $pol)
                                <label class="flex items-center space-x-2.5 p-2.5 bg-white rounded-xl border border-indigo-200 cursor-pointer">
                                    <input type="checkbox" name="polis_ids[]" value="{{ $pol->id }}">
                                    <div class="text-xs">
                                        <span class="font-bold text-slate-900">{{ $pol->asuransi->nama_perusahaan ?? '-' }}</span>
                                        <span class="font-mono text-slate-500 ml-1">({{ $pol->no_polis }})</span>
                                    </div>
                                </label>
                            @empty
                                <p class="text-xs text-rose-600 font-semibold">Pasien tidak memiliki polis asuransi aktif. Silakan gunakan Tunai atau tambahkan polis di menu Admin → Pasien.</p>
                            @endforelse
                        </div>

                        <button type="submit" class="w-full py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-sm rounded-xl shadow-md transition">
                            Proses Transaksi Pembayaran
                        </button>
                    </form>
                @else
                    <!-- RINGKASAN STATUS PEMBAYARAN & KLAIM BERJALAN -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-[11px] font-bold text-slate-400 uppercase">Ditanggung Asuransi</p>
                            <p class="text-base font-extrabold font-mono text-indigo-700 mt-1">Rp {{ number_format($pembayaran->ditanggung_asuransi, 0, ',', '.') }}</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-[11px] font-bold text-slate-400 uppercase">Ditanggung Pasien</p>
                            <p class="text-base font-extrabold font-mono text-slate-900 mt-1">Rp {{ number_format($pembayaran->ditanggung_pasien, 0, ',', '.') }}</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-[11px] font-bold text-slate-400 uppercase">Sudah Dibayar Pasien</p>
                            <p class="text-base font-extrabold font-mono text-emerald-700 mt-1">Rp {{ number_format($pembayaran->jumlah_dibayar_pasien, 0, ',', '.') }}</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-[11px] font-bold text-slate-400 uppercase">Status Pembayaran</p>
                            <p class="text-sm font-extrabold mt-1 {{ $pembayaran->status_pembayaran === 'Lunas' ? 'text-emerald-600' : 'text-amber-600' }}">{{ $pembayaran->status_pembayaran }}</p>
                            <p class="text-[11px] text-slate-500">Transaksi: {{ $pembayaran->status_transaksi }}</p>
                        </div>
                    </div>

                    <!-- Daftar Klaim Asuransi jika metode Asuransi -->
                    @if($pembayaran->klaimAsuransis->isNotEmpty())
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Status Pengajuan Klaim Asuransi</h4>
                            @foreach($pembayaran->klaimAsuransis as $kl)
                                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <span class="font-mono text-xs font-bold text-indigo-700">{{ $kl->id_klaim }}</span>
                                            <span class="text-xs font-bold text-slate-800 ml-2">{{ $kl->polisAsuransi->asuransi->nama_perusahaan ?? '-' }} ({{ $kl->polisAsuransi->no_polis ?? '-' }})</span>
                                        </div>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $kl->status_klaim === 'Diajukan' ? 'bg-amber-50 text-amber-700 border-amber-200' : ($kl->status_klaim === 'Ditolak' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200') }}">
                                            {{ $kl->status_klaim }}
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-[11px]">
                                        @foreach($kl->detailKlaims as $dk)
                                            <div class="p-2 rounded-lg bg-white border border-slate-200">
                                                <p class="font-bold text-slate-600">{{ $dk->jenis_biaya }}</p>
                                                <p class="font-mono text-slate-400">Ajuan: Rp {{ number_format($dk->nominal_diajukan, 0, ',', '.') }}</p>
                                                <p class="font-mono font-bold text-emerald-700">Setuju: Rp {{ number_format($dk->nominal_disetujui, 0, ',', '.') }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                    @if($kl->catatan_verifikasi)
                                        <p class="text-[11px] text-slate-500">Catatan Asuransi: {{ $kl->catatan_verifikasi }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Pembayaran Sisa Tanggungan Pasien -->
                    @php $sisaBayar = max(0, (float) $pembayaran->ditanggung_pasien - (float) $pembayaran->jumlah_dibayar_pasien); @endphp
                    @if($pembayaran->status_pembayaran === 'Belum Lunas' && $sisaBayar > 0)
                        <form action="/kasir/pembayaran/{{ $pembayaran->id }}/terima-sisa" method="POST" class="p-4 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            @csrf
                            <div>
                                <p class="text-xs font-bold text-amber-900">Sisa Tanggungan Pasien: <span class="font-mono text-sm">Rp {{ number_format($sisaBayar, 0, ',', '.') }}</span></p>
                                <p class="text-[11px] text-amber-700">Terima pelunasan sisa biaya dari pasien agar status pembayaran menjadi Lunas.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="number" name="nominal_bayar" value="{{ (int) $sisaBayar }}" min="{{ (int) $sisaBayar }}" required class="w-36 px-3 py-2 bg-white border border-amber-300 rounded-xl text-xs font-mono font-bold outline-none">
                                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition">Terima Pelunasan</button>
                            </div>
                        </form>
                    @endif

                    <!-- Tutup Transaksi -->
                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        @if($pembayaran->status_transaksi === 'Ditutup')
                            <div class="text-xs font-bold text-slate-600">
                                Transaksi telah <span class="text-emerald-700">DITUTUP</span> pada {{ optional($pembayaran->tgl_tutup)->format('d/m/Y H:i') }}.
                            </div>
                        @elseif($pembayaran->status_pembayaran === 'Lunas' && $pembayaran->status_transaksi === 'Terbuka')
                            <p class="text-xs font-semibold text-emerald-700">Seluruh biaya sudah lunas. Anda dapat menutup transaksi ini.</p>
                            <form action="/kasir/pembayaran/{{ $pembayaran->id }}/tutup" method="POST">
                                @csrf
                                <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                    Verifikasi & Tutup Transaksi
                                </button>
                            </form>
                        @else
                            <p class="text-xs text-slate-500">Penutupan transaksi aktif setelah seluruh klaim diverifikasi dan status pembayaran Lunas.</p>
                        @endif
                    </div>
                @endif
            </div>
        @else
            <div class="bg-white p-12 rounded-2xl border border-slate-200/80 text-center text-sm text-slate-400">
                Pilih kunjungan pasien pada daftar tagihan di sebelah kiri untuk memproses pembayaran.
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePolisBox(show) {
        const box = document.getElementById('polis-box');
        if (!box) return;
        if (show) box.classList.remove('hidden');
        else box.classList.add('hidden');
    }
</script>
@endpush
