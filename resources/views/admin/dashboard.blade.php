<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Klinik Sehat Bersama</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-teal-50 to-gray-100 min-h-screen flex flex-col">

    <!-- Navbar Modern Soft -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200 sticky top-0 z-50 px-6 py-4 flex justify-between items-center shadow-sm">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-tr from-blue-600 to-teal-500 rounded-xl flex items-center justify-center shadow-md shadow-blue-500/20">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-base font-bold text-gray-800 leading-tight">Klinik Sehat Bersama</h1>
                <p class="text-xs text-gray-500">Panel Petugas Administrasi</p>
            </div>
        </div>

        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="flex items-center space-x-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold px-4 py-2 rounded-xl transition duration-200 border border-red-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"></path></svg>
                <span>Keluar</span>
            </button>
        </form>
    </nav>

    <!-- Konten Utama -->
    <main class="container mx-auto px-6 py-8 flex-grow max-w-5xl">
        
        <!-- Banner Sambutan -->
        <div class="bg-gradient-to-r from-blue-600 to-teal-600 rounded-2xl p-6 text-white shadow-lg mb-8 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
            <h2 class="text-xl font-bold mb-1">Selamat Datang, Petugas Admin! 👋</h2>
            <p class="text-blue-100 text-sm max-w-xl">Kelola pendaftaran pasien secara cepat, cek rekam medis lama berdasarkan nomor identitas, dan atur kehadiran dokter hari ini dengan mudah.</p>
        </div>

        <!-- Grid Menu Layanan Admin -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Card Pendaftaran -->
            <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-sm border border-gray-200/80 hover:shadow-md transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4 font-semibold">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.765z"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg mb-1">Pendaftaran Pasien & Kunjungan</h3>
                    <p class="text-sm text-gray-500 leading-relaxed mb-6">Cek nomor identitas (NIK/KTP), input data pasien baru secara otomatis, dan daftarkan kunjungan ke dokter spesialis pilihan.</p>
                </div>
                <a href="/admin/pendaftaran" class="inline-flex items-center justify-center w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-xl text-sm shadow-md shadow-blue-500/20 transition duration-200">
                    Buka Menu Pendaftaran
                </a>
            </div>

            <!-- Card Kehadiran Dokter -->
            <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-sm border border-gray-200/80 hover:shadow-md transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center mb-4 font-semibold">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg mb-1">Kehadiran & Pemindahan Dokter</h3>
                    <p class="text-sm text-gray-500 leading-relaxed mb-6">Perbarui status kehadiran dokter hari ini dan pindahkan antrean pasien ke dokter pengganti apabila dokter berhalangan hadir[cite: 6].</p>
                </div>
                <a href="/admin/kehadiran-dokter" class="inline-flex items-center justify-center w-full bg-teal-600 hover:bg-teal-700 text-white font-medium py-2.5 rounded-xl text-sm shadow-md shadow-teal-500/20 transition duration-200">
                    Kelola Kehadiran Dokter
                </a>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center py-6 text-xs text-gray-400">
        &copy; 2026 Sistem Informasi Klinik Sehat Bersama
    </footer>

</body>
</html>