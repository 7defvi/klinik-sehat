<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tebus Resep Obat - Klinik Sehat Bersama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-teal-50 to-gray-100 min-h-screen flex flex-col">

    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200/80 sticky top-0 z-50 px-6 py-4 flex justify-between items-center shadow-sm">
        <div class="flex items-center space-x-3">
            <a href="/dashboard" class="w-10 h-10 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl flex items-center justify-center transition shadow-sm">←</a>
            <div>
                <h1 class="text-base font-bold text-gray-800 leading-tight">Penebusan Resep Obat Pasien</h1>
                <p class="text-xs text-gray-500">Validasi resep dokter dan pemotongan stok apotek</p>
            </div>
        </div>
        <a href="/dashboard" class="text-xs font-semibold text-teal-600 hover:bg-teal-50 px-3 py-2 rounded-xl transition border border-teal-100">Kembali ke Dashboard</a>
    </nav>

    <main class="container mx-auto px-6 py-8 flex-grow max-w-3xl">
        <div class="bg-white/90 backdrop-blur-md p-8 rounded-2xl shadow-sm border border-gray-200/80">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-xl shadow-sm flex items-center space-x-2">
                    <span>💊</span>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <form action="/kasir/tebus-resep" method="POST" class="space-y-6">
                @csrf
                
                <div class="flex items-center space-x-2 border-b pb-3 mb-4">
                    <span class="w-7 h-7 bg-teal-600 text-white rounded-lg flex items-center justify-center text-xs font-bold shadow-sm">💊</span>
                    <h2 class="text-base font-bold text-gray-800">Form Validasi & Tebus Obat</h2>
                </div>

                <div>
                    <label class="block text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1.5">Nama Pasien</label>
                    <select name="nama_pasien" required
                        class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500/50 focus:bg-white outline-none transition">
                        <option value="">-- Pilih Pasien --</option>
                        @foreach($pasiens as $pasien)
                            <option value="{{ $pasien->nama }}">👤 {{ $pasien->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1.5">Pilih Obat dari Resep Dokter</label>
                    <select name="nama_obat" required
                        class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500/50 focus:bg-white outline-none transition">
                        <option value="">-- Pilih Jenis Obat --</option>
                        @foreach($obats as $obat)
                            <option value="{{ $obat->nama_obat }}">💊 {{ $obat->nama_obat }} (Stok Tersedia: {{ $obat->stok }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1.5">Jumlah Obat yang Ditebus</label>
                    <input type="number" name="jumlah" min="1" required placeholder="Masukkan jumlah satuan obat"
                        class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500/50 focus:bg-white outline-none transition">
                </div>

                <div class="pt-4">
                    <button type="submit" 
                        class="w-full bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white font-semibold py-3 rounded-xl text-sm shadow-lg shadow-teal-500/25 transition duration-200 flex items-center justify-center space-x-2">
                        <span>🚀</span>
                        <span>Validasi Resep & Potong Stok Obat</span>
                    </button>
                </div>
            </form>
        </div>
    </main>

    <footer class="text-center py-6 text-xs text-gray-400">&copy; 2026 Sistem Informasi Klinik Sehat Bersama</footer>
</body>
</html>