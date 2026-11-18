<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Klinik Sehat Bersama</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex">

    <!-- SIDEBAR KIRI -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between hidden md:flex sticky top-0 h-screen shadow-sm">
        <div>
            <!-- Logo / Header Sidebar -->
            <div class="p-6 border-b border-gray-100 flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-tr from-teal-600 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold shadow-md shadow-teal-500/20">
                    🏥
                </div>
                <div>
                    <h1 class="text-sm font-bold text-gray-800 leading-tight">Klinik Sehat</h1>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Sistem Terpadu</p>
                </div>
            </div>

            <!-- Navigasi Menu Admin -->
            <div class="p-4 space-y-1">
                <p class="px-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Menu Utama</p>
                
                <a href="/dashboard" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold bg-teal-50 text-teal-700 transition">
                    <span>🏠</span>
                    <span>Beranda Dashboard</span>
                </a>
                <a href="/admin/pendaftaran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                    <span>👤</span>
                    <span>Pendaftaran Pasien</span>
                </a>
                <a href="/admin/dokter" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                    <span>👨‍⚕️</span>
                    <span>Kelola Data Dokter</span>
                </a>
                <a href="/admin/kehadiran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                    <span>📅</span>
                    <span>Kehadiran Dokter</span>
                </a>
            </div>
        </div>

        <!-- Info User & Logout di Bagian Bawah Sidebar -->
        <div class="p-4 border-t border-gray-100">
            <div class="bg-gray-50 p-3 rounded-xl mb-3 border border-gray-100">
                <p class="text-xs font-bold text-gray-800 truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-[11px] text-teal-600 font-semibold capitalize">Role: Admin</p>
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold py-2.5 rounded-xl transition duration-200 border border-red-200 flex items-center justify-center space-x-2">
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN UTAMA KANAN -->
    <div class="flex-grow flex flex-col min-h-screen">
        
        <!-- Top Navbar Header -->
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center shadow-sm">
            <div class="flex items-center space-x-3">
                <div>
                    <h2 class="text-sm font-bold text-gray-800">Panel Utama Sistem Klinik</h2>
                    <p class="text-xs text-gray-500">Selamat bekerja, {{ auth()->user()->name ?? 'Petugas' }}!</p>
                </div>
            </div>
            <span class="px-3 py-1 bg-teal-50 text-teal-700 text-xs font-semibold rounded-full border border-teal-200 uppercase">
                ADMIN
            </span>
        </header>

        <!-- Area Konten Utama -->
        <main class="container mx-auto px-6 py-8 flex-grow max-w-5xl space-y-6">
            
            <!-- Banner Sambutan -->
            <div class="bg-gradient-to-r from-blue-600 to-teal-600 rounded-2xl p-6 text-white shadow-md">
                <h2 class="text-xl font-bold mb-1">Selamat Datang, Petugas Admin! 👋</h2>
                <p class="text-blue-100 text-sm">Gunakan panel ini untuk memantau data pasien, mengelola dokter spesialis, dan mengatur jadwal kehadiran harian klinik.</p>
            </div>

            <!-- Kotak Statistik / Ringkasan Data (Real-time dari Database) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center font-bold text-xl">👥</div>
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Total Pasien</p>
                        <h3 class="text-xl font-bold text-gray-800">{{ DB::table('pasiens')->count() }} Orang</h3>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-4">
                    <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center font-bold text-xl">👨‍⚕️</div>
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Total Dokter</p>
                        <h3 class="text-xl font-bold text-gray-800">{{ DB::table('dokters')->count() }} Orang</h3>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-4">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-xl">📅</div>
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Tanggal Hari Ini</p>
                        <h3 class="text-xs font-bold text-gray-800 mt-1">{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</h3>
                    </div>
                </div>
            </div>

            <!-- Kartu Grid Akses Cepat Menu -->
            <div>
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">Akses Cepat Menu Operasional</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="/admin/pendaftaran" class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition block group">
                        <div class="text-2xl mb-2">👤</div>
                        <h3 class="font-bold text-gray-800 text-base mb-1 group-hover:text-teal-600 transition">Pendaftaran Pasien</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Input data identitas pasien baru dan daftarkan kunjungan ke poli.</p>
                    </a>
                    <a href="/admin/dokter" class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition block group">
                        <div class="text-2xl mb-2">👨‍⚕️</div>
                        <h3 class="font-bold text-gray-800 text-base mb-1 group-hover:text-teal-600 transition">Kelola Data Dokter</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Tambah, lihat, atau hapus profil dokter dan spesialisasi.</p>
                    </a>
                    <a href="/admin/kehadiran" class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition block group">
                        <div class="text-2xl mb-2">📅</div>
                        <h3 class="font-bold text-gray-800 text-base mb-1 group-hover:text-teal-600 transition">Kehadiran Dokter</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">Perbarui status kehadiran dan jadwal praktek harian dokter.</p>
                    </a>
                </div>
            </div>

        </main>

        <!-- Footer -->
        <footer class="text-center py-6 text-xs text-gray-400 bg-white border-t">&copy; 2026 Klinik Sehat Bersama</footer>
    </div>
</body>
</html>