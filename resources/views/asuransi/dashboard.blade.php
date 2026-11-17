<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Asuransi - Klinik Sehat Bersama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-blue-50 to-gray-100 min-h-screen flex flex-col">

    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200 sticky top-0 z-50 px-6 py-4 flex justify-between items-center shadow-sm">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-tr from-indigo-600 to-blue-500 rounded-xl flex items-center justify-center shadow-md text-white font-bold">
                🛡️
            </div>
            <div>
                <h1 class="text-base font-bold text-gray-800 leading-tight">Klinik Sehat Bersama</h1>
                <p class="text-xs text-gray-500">Panel Verifikasi Asuransi</p>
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
        <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-2xl p-6 text-white shadow-lg mb-8">
            <h2 class="text-xl font-bold mb-1">Selamat Datang, Mitra Asuransi! 📋</h2>
            <p class="text-indigo-100 text-sm">Verifikasi keabsahan penjaminan biaya kesehatan dan klaim asuransi pasien klinik.</p>
        </div>

        <div class="grid grid-cols-1 gap-6">
            <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-gray-800 text-lg mb-1">Verifikasi Klaim Asuransi</h3>
                    <p class="text-sm text-gray-500 mb-6">Periksa daftar pengajuan klaim penjaminan pasien dan setujui dokumen pertanggungan.</p>
                </div>
                <a href="/asuransi/klaim" class="inline-flex items-center justify-center w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 rounded-xl text-sm transition">
                    Buka Menu Verifikasi Klaim
                </a>
            </div>
        </div>
    </main>

    <footer class="text-center py-6 text-xs text-gray-400">&copy; 2026 Klinik Sehat Bersama</footer>
</body>
</html>