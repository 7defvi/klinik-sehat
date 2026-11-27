@extends('layouts.app')

@section('title', 'Kehadiran & Pemindahan Dokter')
@section('page_title', 'Kehadiran Dokter & Pemindahan Kunjungan Pasien')
@section('page_subtitle', 'Kelola status kehadiran harian dokter dan pindahkan kunjungan terdampak ke dokter pengganti yang tersedia')

@section('content')
    <!-- Filter Tanggal -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h3 class="text-sm font-bold text-slate-900">Jadwal & Kehadiran Dokter — {{ $hari }}, {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d M Y') }}</h3>
            <p class="text-xs text-slate-500">Ubah status menjadi Tidak Hadir / Cuti / Izin apabila dokter berhalangan, lalu pindahkan antrean pasiennya.</p>
        </div>
        <form action="/admin/kehadiran" method="GET" class="flex items-center gap-2">
            <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold outline-none">
        </form>
    </div>

    <!-- KUNJUNGAN TERDAMPAK (Activity Diagram 2) -->
    @if($kunjunganTerdampak->isNotEmpty())
        <div class="bg-amber-50 border border-amber-300 rounded-2xl p-6 space-y-4">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-sm font-extrabold text-amber-900">Kunjungan Terdampak Dokter Tidak Hadir ({{ $kunjunganTerdampak->count() }} Pasien)</h3>
                    <p class="text-xs text-amber-800 mt-0.5">Pindahkan kunjungan di bawah ini ke dokter pengganti yang terjadwal & hadir pada hari {{ $hari }}, atau batalkan jika tidak ada pengganti.</p>
                </div>
            </div>

            <div class="space-y-3">
                @foreach($kunjunganTerdampak as $kt)
                    <div class="bg-white p-4 rounded-xl border border-amber-200 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 font-mono text-xs font-bold">#{{ $kt->no_antrian }}</span>
                                <span class="font-bold text-sm text-slate-900">{{ $kt->pasien->nama ?? '-' }}</span>
                                <span class="font-mono text-xs text-slate-400">({{ $kt->id_kunjungan }})</span>
                            </div>
                            <p class="text-xs text-rose-600 font-semibold mt-1">Dokter Asal: {{ $kt->dokter->nama_dokter ?? '-' }} (Sedang Tidak Hadir)</p>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                            @if($dokterPenggantis->where('id', '!=', $kt->dokter_id)->isNotEmpty())
                                <form action="/admin/pemindahan" method="POST" class="flex flex-col sm:flex-row gap-2">
                                    @csrf
                                    <input type="hidden" name="kunjungan_id" value="{{ $kt->id }}">
                                    <select name="dokter_tujuan_id" required class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold outline-none">
                                        <option value="">-- Pilih Dokter Pengganti --</option>
                                        @foreach($dokterPenggantis->where('id', '!=', $kt->dokter_id) as $dp)
                                            <option value="{{ $dp->id }}">{{ $dp->nama_dokter }} ({{ $dp->spesialis }})</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="alasan" value="Dokter asal berhalangan hadir" required placeholder="Alasan pemindahan"
                                        class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none">
                                    <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl transition shrink-0">
                                        Pindahkan Dokter
                                    </button>
                                </form>
                            @else
                                <span class="text-xs font-semibold text-rose-600 px-3">Tidak ada dokter pengganti yang tersedia hari ini</span>
                            @endif

                            <form action="/admin/kunjungan/{{ $kt->id }}/batal" method="POST" onsubmit="return confirm('Batalkan kunjungan ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold rounded-xl border border-rose-200 transition">
                                    Batalkan Kunjungan
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- TABEL KEHADIRAN DOKTER -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900">Daftar Status Kehadiran Dokter</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5">Dokter & Spesialis</th>
                        <th class="px-6 py-3.5">Jadwal Hari {{ $hari }}</th>
                        <th class="px-6 py-3.5">Antrean Terdaftar</th>
                        <th class="px-6 py-3.5">Status Kehadiran</th>
                        <th class="px-6 py-3.5">Perbarui Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($dokters as $dokter)
                        @php
                            $kehadiran = $dokter->kehadiranDokters->first();
                            $status = $kehadiran ? $kehadiran->status_kehadiran : $dokter->status_kehadiran;
                            $jadwal = $dokter->jadwalPraktiks->first();
                            $badgeColor = match($status) {
                                'Hadir / Praktek' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Cuti' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-rose-50 text-rose-700 border-rose-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $dokter->nama_dokter }}</p>
                                <p class="text-xs text-slate-500">{{ $dokter->spesialis }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs font-mono">
                                @if($jadwal)
                                    <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200 font-semibold">{{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}</span>
                                @else
                                    <span class="text-slate-400">Tidak ada jadwal</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold">{{ $dokter->kunjungans->count() }} Pasien</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $badgeColor }}">{{ $status }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <form action="/admin/kehadiran/{{ $dokter->id }}" method="POST" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                                    <select name="status_kehadiran" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold outline-none">
                                        <option value="Hadir / Praktek" {{ $status === 'Hadir / Praktek' ? 'selected' : '' }}>Hadir / Praktek</option>
                                        <option value="Tidak Hadir" {{ $status === 'Tidak Hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                                        <option value="Cuti" {{ $status === 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                        <option value="Berhalangan / Izin" {{ $status === 'Berhalangan / Izin' ? 'selected' : '' }}>Berhalangan / Izin</option>
                                    </select>
                                    <button type="submit" class="px-3.5 py-1.5 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl transition">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-xs text-slate-400">Belum ada data dokter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- RIWAYAT PEMINDAHAN DOKTER (Audit Log PemindahanDokter) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900">Riwayat Pencatatan Pemindahan Dokter</h3>
            <p class="text-xs text-slate-500">Log otomatis setiap kali kunjungan pasien dipindahkan ke dokter pengganti</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3">ID Pemindahan</th>
                        <th class="px-6 py-3">Pasien & Kunjungan</th>
                        <th class="px-6 py-3">Dokter Asal → Tujuan</th>
                        <th class="px-6 py-3">Tanggal Pindah</th>
                        <th class="px-6 py-3">Alasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($riwayatPemindahan as $rp)
                        <tr>
                            <td class="px-6 py-3.5 font-mono text-xs font-bold text-slate-700">{{ $rp->id_pemindahan }}</td>
                            <td class="px-6 py-3.5">
                                <p class="font-semibold text-slate-800 text-xs">{{ $rp->kunjungan->pasien->nama ?? '-' }}</p>
                                <p class="font-mono text-[11px] text-slate-400">{{ $rp->kunjungan->id_kunjungan ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-3.5 text-xs">
                                <span class="text-rose-600 font-semibold">{{ $rp->dokterAsal->nama_dokter ?? '-' }}</span>
                                <span class="mx-1 text-slate-400">→</span>
                                <span class="text-emerald-700 font-bold">{{ $rp->dokterTujuan->nama_dokter ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-xs font-mono text-slate-600">{{ optional($rp->tgl_pindah)->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-3.5 text-xs text-slate-600">{{ $rp->alasan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-xs text-slate-400">Belum ada riwayat pemindahan dokter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
