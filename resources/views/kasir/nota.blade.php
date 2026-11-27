<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pembayaran {{ $pembayaran->id_pembayaran }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none !important; } body { background: #fff !important; } }
    </style>
</head>
<body class="bg-slate-100 p-6 font-sans text-slate-800">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-200 space-y-6">
        <div class="flex items-start justify-between border-b border-slate-200 pb-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Klinik Sehat Bersama</h1>
                <p class="text-xs text-slate-500">Kwitansi Resmi Pelayanan & Pembayaran Pasien</p>
            </div>
            <div class="text-right text-xs">
                <p class="font-mono font-bold text-slate-900">{{ $pembayaran->id_pembayaran }}</p>
                <p class="text-slate-500">{{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 text-xs">
            <div>
                <p class="text-slate-400 uppercase font-bold">Pasien</p>
                <p class="font-bold text-sm text-slate-900">{{ $pembayaran->kunjungan->pasien->nama ?? '-' }}</p>
                <p class="font-mono text-slate-500">NIK: {{ $pembayaran->kunjungan->pasien->no_identitas ?? '-' }}</p>
            </div>
            <div>
                <p class="text-slate-400 uppercase font-bold">Kunjungan & Dokter</p>
                <p class="font-bold text-slate-900">{{ $pembayaran->kunjungan->dokter->nama_dokter ?? '-' }}</p>
                <p class="font-mono text-slate-500">{{ $pembayaran->kunjungan->id_kunjungan }} ({{ optional($pembayaran->kunjungan->tgl_kunjungan)->format('d/m/Y') }})</p>
            </div>
        </div>

        <table class="w-full text-left text-xs border border-slate-200">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="p-3">Jenis Biaya</th>
                    <th class="p-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr><td class="p-3">Biaya Pendaftaran</td><td class="p-3 text-right font-mono">Rp {{ number_format($rincian['Pendaftaran'], 0, ',', '.') }}</td></tr>
                <tr><td class="p-3">Biaya Pemeriksaan Dokter</td><td class="p-3 text-right font-mono">Rp {{ number_format($rincian['Pemeriksaan'], 0, ',', '.') }}</td></tr>
                <tr><td class="p-3">Biaya Tindakan Medis</td><td class="p-3 text-right font-mono">Rp {{ number_format($rincian['Tindakan'], 0, ',', '.') }}</td></tr>
                <tr><td class="p-3">Biaya Obat (Resep Ditebus)</td><td class="p-3 text-right font-mono">Rp {{ number_format($rincian['Obat'], 0, ',', '.') }}</td></tr>
            </tbody>
            <tfoot class="bg-slate-50 font-bold border-t border-slate-200">
                <tr><td class="p-3">Total Biaya</td><td class="p-3 text-right font-mono">Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}</td></tr>
                <tr><td class="p-3">Ditanggung Asuransi</td><td class="p-3 text-right font-mono text-indigo-700">- Rp {{ number_format($pembayaran->ditanggung_asuransi, 0, ',', '.') }}</td></tr>
                <tr><td class="p-3">Ditanggung Pasien</td><td class="p-3 text-right font-mono">Rp {{ number_format($pembayaran->ditanggung_pasien, 0, ',', '.') }}</td></tr>
                <tr><td class="p-3">Sudah Dibayar Pasien</td><td class="p-3 text-right font-mono text-emerald-700">Rp {{ number_format($pembayaran->jumlah_dibayar_pasien, 0, ',', '.') }}</td></tr>
            </tfoot>
        </table>

        <div class="flex items-center justify-between text-xs pt-2">
            <div>
                <p>Metode: <strong>{{ $pembayaran->metode_bayar }}</strong></p>
                <p>Status Bayar: <strong>{{ $pembayaran->status_pembayaran }}</strong> • Transaksi: <strong>{{ $pembayaran->status_transaksi }}</strong></p>
            </div>
            <div class="no-print flex gap-2">
                <a href="/kasir/pembayaran?kunjungan_id={{ $pembayaran->kunjungan_id }}" class="px-4 py-2 bg-slate-100 rounded-xl font-bold">Kembali</a>
                <button onclick="window.print()" class="px-4 py-2 bg-teal-600 text-white rounded-xl font-bold">Cetak Nota</button>
            </div>
        </div>
    </div>
</body>
</html>
