<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - Klinik Sehat Bersama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-teal-50 to-gray-100 min-h-screen flex flex-col">

    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200 sticky top-0 z-50 px-6 py-4 flex justify-between items-center shadow-sm">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-tr from-emerald-600 to-teal-500 rounded-xl flex items-center justify-center shadow-md text-white font-bold">
                💳
            </div>
            <div>
                <h1 class="text-base font-bold text-gray-800 leading-tight">Klinik Sehat Bersama</h1>
                <p class="text-xs text-gray-500">Panel Kasir & Pembayaran</p>
            </div>
        </div>
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold px-4 py-2 rounded-xl transition duration-200 border border-red-200">
                Keluar
            </button>
        </form>
    </nav>

    <main class="container mx-auto px-6 py-8 flex-grow max-w-5xl">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-2xl p-6 text-white shadow-lg mb-8">
            <h2 class="text-xl font-bold mb-1">Selamat Datang, Kasir! 💸</h2>
            <p class="text-emerald-100 text-sm">Kelola transaksi pembayaran biaya berobat pasien serta proses penebusan resep obat dengan cepat.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-gray-800 text-lg mb-1">Pembayaran Layanan</h3>
                    <p class="text-sm text-gray-500 mb-6">Proses pembayaran biaya konsultasi dokter, tindakan, dan cetak nota.</p>
                </div>
                <a href="/kasir/pembayaran" class="inline-flex items-center justify-center w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2.5 rounded-xl text-sm transition">
                    Buka Pembayaran
                </a>
            </div>

            <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-gray-800 text-lg mb-1">Tebus Resep Obat</h3>
                    <p class="text-sm text-gray-500 mb-6">Validasi resep dari dokter dan lakukan pengurangan stok obat secara otomatis.</p>
                </div>
                <a href="/kasir/tebus-resep" class="inline-flex items-center justify-center w-full bg-teal-600 hover:bg-teal-700 text-white font-medium py-2.5 rounded-xl text-sm transition">
                    Proses Tebus Resep
                </a>
            </div>
        </div>
    </main>

    <footer class="text-center py-6 text-xs text-gray-400">&copy; 2026 Klinik Sehat Bersama</footer>
</body>
</html>