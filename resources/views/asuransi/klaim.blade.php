<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Klaim Asuransi - Klinik Sehat Bersama</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-blue-50 to-gray-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200/80 sticky top-0 z-50 px-6 py-4 flex justify-between items-center shadow-sm">
        <div class="flex items-center space-x-3">
            <a href="/dashboard" class="w-10 h-10 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl flex items-center justify-center transition shadow-sm">
                ←
            </a>
            <div>
                <h1 class="text-base font-bold text-gray-800 leading-tight">Verifikasi Klaim & Penjaminan Asuransi</h1>
                <p class="text-xs text-gray-500">Monitor dan setujui status pertanggungan biaya pasien</p>
            </div>
        </div>
        <a href="/dashboard" class="text-xs font-semibold text-indigo-600 hover:bg-indigo-50 px-3 py-2 rounded-xl transition border border-indigo-100">
            Kembali ke Dashboard
        </a>
    </nav>

    <!-- Konten Utama -->
    <main class="container mx-auto px-6 py-8 flex-grow max-w-5xl">
        
        <!-- Kartu Statistik Singkat -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white/80 backdrop-blur-md p-5 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-4">
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-lg">📋</div>
                <div>
                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Total Pengajuan</p>
                    <h3 class="text-xl font-bold text-gray-800">{{ count($pasiens) }} Klaim</h3>
                </div>
            </div>
            <div class="bg-white/80 backdrop-blur-md p-5 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-4">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center font-bold text-lg">⏳</div>
                <div>
                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Menunggu Verifikasi</p>
                    <h3 class="text-xl font-bold text-amber-600">Perlu Dicek</h3>
                </div>
            </div>
            <div class="bg-white/80 backdrop-blur-md p-5 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-lg">✅</div>
                <div>
                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Status Sistem</p>
                    <h3 class="text-sm font-bold text-emerald-600">Terhubung Aktif</h3>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Klaim -->
        <div class="bg-white/90 backdrop-blur-md p-6 rounded-2xl shadow-sm border border-gray-200/80">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-xl shadow-sm flex items-center space-x-2">
                    <span>✨</span>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <h2 class="text-lg font-bold text-gray-800">Daftar Pengajuan Klaim Pasien</h2>
                <div class="w-full md:w-72">
                    <input type="text" placeholder="Cari nama pasien / NIK..." 
                        class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/50 focus:bg-white outline-none transition">
                </div>
            </div>
            
            <div class="overflow-x-auto rounded-xl border border-gray-100">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-50/80 text-gray-600 uppercase text-xs tracking-wider border-b border-gray-200">
                            <th class="p-4">No. Identitas (NIK)</th>
                            <th class="p-4">Nama Pasien</th>
                            <th class="p-4">Jenis Penjaminan</th>
                            <th class="p-4">Status Klaim</th>
                            <th class="p-4 text-center">Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($pasiens as $pasien)
                            <tr class="hover:bg-indigo-50/30 transition">
                                <td class="p-4 font-mono text-xs text-gray-600">{{ $pasien->no_identitas }}</td>
                                <td class="p-4 font-semibold text-gray-800">{{ $pasien->nama }}</td>
                                <td class="p-4 text-gray-600">
                                    <span class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs border border-blue-100">
                                        Asuransi Kesehatan / BPJS
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="inline-flex items-center space-x-1.5 px-3 py-1 bg-amber-50 text-amber-700 font-semibold text-xs rounded-full border border-amber-200 shadow-sm">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                        <span>Menunggu Persetujuan</span>
                                    </span>
                                </td>
                                <td class="p-4 text-center space-x-2">
                                    <button onclick="alert('Klaim untuk pasien {{ $pasien->nama }} berhasil disetujui!')" 
                                        class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold px-3 py-2 rounded-xl border border-emerald-200 transition shadow-sm inline-flex items-center space-x-1">
                                        <span>✅ Setujui</span>
                                    </button>
                                    <button onclick="alert('Klaim untuk pasien {{ $pasien->nama }} ditolak.')" 
                                        class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold px-3 py-2 rounded-xl border border-red-200 transition shadow-sm inline-flex items-center space-x-1">
                                        <span>❌ Tolak</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-400">Belum ada data pengajuan klaim asuransi saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="text-center py-6 text-xs text-gray-400">&copy; 2026 Sistem Informasi Klinik Sehat Bersama</footer>
</body>
</html>