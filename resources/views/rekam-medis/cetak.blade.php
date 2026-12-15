<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekam Medis {{ $pasien->id_pasien ?? $pasien->nama }} — Klinik Sehat Bersama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none !important; } body { background: #fff !important; } }
    </style>
</head>
<body class="bg-slate-100 p-6 font-sans text-slate-800">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-200 space-y-6">
        <div class="flex items-start justify-between border-b border-slate-200 pb-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Klinik Sehat Bersama</h1>
                <p class="text-xs text-slate-500">Ringkasan Rekam Medis Pasien (Electronic Medical Record)</p>
            </div>
            <div class="text-right text-xs">
                <p class="font-mono font-bold text-slate-900">{{ $pasien->id_pasien ?? 'PSN-' . $pasien->id }}</p>
                <p class="text-slate-500">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
            <div>
                <p class="text-slate-400 uppercase font-bold">Nama Pasien</p>
                <p class="font-bold text-slate-900 text-sm">{{ $pasien->nama }}</p>
            </div>
            <div>
                <p class="text-slate-400 uppercase font-bold">NIK</p>
                <p class="font-mono font-semibold">{{ $pasien->no_identitas }}</p>
            </div>
            <div>
                <p class="text-slate-400 uppercase font-bold">Tgl Lahir / Gender</p>
                <p>{{ optional($pasien->tgl_lahir)->format('d/m/Y') ?? '-' }} ({{ $pasien->jenis_kelamin ?? '-' }})</p>
            </div>
            <div>
                <p class="text-slate-400 uppercase font-bold">No. Telp</p>
                <p class="font-mono">{{ $pasien->no_telp }}</p>
            </div>
            <div class="col-span-2 sm:col-span-4">
                <p class="text-slate-400 uppercase font-bold">Alamat</p>
                <p>{{ $pasien->alamat }}</p>
            </div>
        </div>

        <div class="space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700">Riwayat Pemeriksaan Medis</h2>

            @forelse($pasien->kunjungans->filter(fn($k) => $k->pemeriksaan !== null) as $k)
                @php $pmr = $k->pemeriksaan; @endphp
                <div class="border border-slate-200 rounded-xl p-4 space-y-2.5 text-xs break-inside-avoid">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                        <div>
                            <strong class="text-sm text-slate-900">{{ optional($k->tgl_kunjungan)->format('d/m/Y') }}</strong>
                            <span class="font-mono text-slate-500 ml-2">{{ $k->id_kunjungan }} / {{ $pmr->id_pemeriksaan }}</span>
                        </div>
                        <span class="font-semibold text-slate-700">{{ $k->dokter->nama_dokter ?? '-' }}</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div><strong>Keluhan:</strong> {{ $pmr->keluhan }}</div>
                        <div><strong>Hasil Pemeriksaan:</strong> {{ $pmr->hasil_pemeriksaan }}</div>
                    </div>

                    <div>
                        <strong>Diagnosis Aktif:</strong>
                        {{ $pmr->detailDiagnoses->where('status_aktif', true)->map(fn($d) => "[{$d->diagnosis->kode_icd}] {$d->diagnosis->nama_diagnosis} ({$d->jenis})")->implode('; ') ?: '-' }}
                    </div>

                    @if($pmr->detailTindakans->isNotEmpty())
                        <div>
                            <strong>Tindakan:</strong>
                            {{ $pmr->detailTindakans->map(fn($t) => ($t->tindakan->nama_tindakan ?? '-') . " (x{$t->jumlah})")->implode(', ') }}
                        </div>
                    @endif

                    @if($pmr->reseps->isNotEmpty())
                        <div>
                            <strong>Resep Obat:</strong>
                            {{ $pmr->reseps->flatMap->detailReseps->map(fn($r) => ($r->obat->nama_obat ?? '-') . " x{$r->jumlah} ({$r->aturan_pakai})")->implode('; ') }}
                        </div>
                    @endif

                    @if($pmr->catatan)
                        <div><strong>Catatan Dokter:</strong> {{ $pmr->catatan }}</div>
                    @endif
                </div>
            @empty
                <p class="text-xs text-slate-400 italic">Belum ada catatan pemeriksaan medis untuk pasien ini.</p>
            @endforelse
        </div>

        <div class="no-print flex justify-end gap-2 pt-4 border-t border-slate-200">
            <a href="/rekam-medis?pasien_id={{ $pasien->id }}" class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-bold">Kembali</a>
            <button onclick="window.print()" class="px-4 py-2 bg-teal-600 text-white rounded-xl text-xs font-bold">Cetak / Simpan PDF</button>
        </div>
    </div>
</body>
</html>
