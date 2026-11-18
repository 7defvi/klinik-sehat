<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Klinik Sehat Bersama</title>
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

            <!-- Navigasi Menu Berdasarkan Role -->
            <div class="p-4 space-y-1">
                <p class="px-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Menu Utama</p>
                
                <!-- Menu Dashboard (Umum Semua Role) -->
                <a href="/dashboard" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold bg-teal-50 text-teal-700 transition">
                    <span>🏠</span>
                    <span>Beranda Dashboard</span>
                </a>

                @php $role = auth()->user()->role ?? ''; @endphp

                <!-- Menu Khusus ADMIN -->
                @if($role == 'admin')
                    <a href="/admin/pendaftaran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                        <span>👤</span>
                        <span>Pendaftaran Pasien</span>
                    </a>
                    <!-- Menu Kelola Data Dokter (CRUD Dokter) -->
                    <a href="/admin/dokter" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                        <span>👨‍⚕️</span>
                        <span>Kelola Data Dokter</span>
                    </a>
                    <a href="/admin/kehadiran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                        <span>📅</span>
                        <span>Kehadiran Dokter</span>
                    </a>
                @endif

                <!-- Menu Khusus DOKTER -->
                @if($role == 'dokter')
                    <a href="/dokter/pemeriksaan" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                        <span>🩺</span>
                        <span>Pemeriksaan Pasien</span>
                    </a>
                    <a href="/dokter/resep" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                        <span>💊</span>
                        <span>Kelola Resep Obat</span>
                    </a>
                @endif

                <!-- Menu Khusus KASIR -->
                @if($role == 'kasir')
                    <a href="/kasir/pembayaran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                        <span>💵</span>
                        <span>Pembayaran Layanan</span>
                    </a>
                    <a href="/kasir/tebus-resep" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                        <span>💊</span>
                        <span>Tebus Resep Obat</span>
                    </a>
                @endif

                <!-- Menu Khusus ASURANSI -->
                @if($role == 'asuransi')
                    <a href="/asuransi/klaim" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                        <span>📋</span>
                        <span>Verifikasi Klaim</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Info User & Logout di Bagian Bawah Sidebar -->
        <div class="p-4 border-t border-gray-100">
            <div class="bg-gray-50 p-3 rounded-xl mb-3 border border-gray-100">
                <p class="text-xs font-bold text-gray-800 truncate">{{ auth()->user()->name ?? 'Pengguna' }}</p>
                <p class="text-[11px] text-teal-600 font-semibold capitalize">Role: {{ $role }}</p>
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
        
        <!-- Top Navbar Mobile / Header -->
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center shadow-sm">
            <div class="flex items-center space-x-3">
                <div class="md:hidden w-8 h-8 bg-teal-600 text-white rounded-lg flex items-center justify-center font-bold">🏥</div>
                <div>
                    <h2 class="text-sm font-bold text-gray-800">Panel Utama Sistem Klinik</h2>
                    <p class="text-xs text-gray-500">Selamat bekerja, {{ auth()->user()->name ?? 'Petugas' }}!</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <span class="px-3 py-1 bg-teal-50 text-teal-700 text-xs font-semibold rounded-full border border-teal-200 uppercase">
                    {{ $role }}
                </span>
            </div>
        </header>

        <!-- Area Konten Dinamis -->
        <main class="p-8 flex-grow max-w-5xl w-full mx-auto">
            
            <!-- Banner Sambutan Dinamis Berdasarkan Role -->
            @if($role == 'admin')
                <div class="bg-gradient-to-r from-blue-600 to-teal-600 rounded-2xl p-6 text-white shadow-md mb-8">
                    <h2 class="text-xl font-bold mb-1">Selamat Datang, Petugas Admin! 👋</h2>
                    <p class="text-blue-100 text-sm">Kelola pendaftaran pasien secara cepat, data dokter, dan atur kehadiran jadwal praktek hari ini.</p>
                </div>

                <!-- Statistik Singkat -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
                    <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center font-bold text-lg">👥</div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Total Pasien</p>
                            <h3 class="text-xl font-bold text-gray-800">{{ \DB::table('pasiens')->count() }} Orang</h3>
                        </div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-4">
                        <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center font-bold text-lg">👨‍⚕️</div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Total Dokter</p>
                            <h3 class="text-xl font-bold text-gray-800">{{ \DB::table('dokters')->count() }} Orang</h3>
                        </div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-4">
                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-lg">📅</div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Tanggal Hari Ini</p>
                            <h3 class="text-xs font-bold text-gray-800 mt-1">{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Kartu Grid Menu Akses Cepat Admin (3 Kolom: Pendaftaran, Kelola Dokter, Kehadiran) -->
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">Akses Cepat Menu</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="/admin/pendaftaran" class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition block group">
                        <div class="text-2xl mb-2">👤</div>
                        <h3 class="font-bold text-gray-800 text-lg mb-1 group-hover:text-teal-600 transition">Pendaftaran Pasien</h3>
                        <p class="text-sm text-gray-500">Input data identitas pasien baru dan daftarkan ke poliklinik.</p>
                    </a>
                    <a href="/admin/dokter" class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition block group">
                        <div class="text-2xl mb-2">👨‍⚕️</div>
                        <h3 class="font-bold text-gray-800 text-lg mb-1 group-hover:text-teal-600 transition">Kelola Data Dokter</h3>
                        <p class="text-sm text-gray-500">Tambah, lihat, atau hapus data profil dan spesialisasi dokter.</p>
                    </a>
                    <a href="/admin/kehadiran" class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition block group">
                        <div class="text-2xl mb-2">📅</div>
                        <h3 class="font-bold text-gray-800 text-lg mb-1 group-hover:text-teal-600 transition">Kehadiran Dokter</h3>
                        <p class="text-sm text-gray-500">Perbarui status kehadiran dan jadwal praktek harian dokter.</p>
                    </a>
                </div>
            @endif

            @if($role == 'dokter')
                <div class="bg-gradient-to-r from-teal-600 to-blue-600 rounded-2xl p-6 text-white shadow-md mb-8">
                    <h2 class="text-xl font-bold mb-1">Selamat Datang, Dokter! 👨‍⚕️</h2>
                    <p class="text-teal-100 text-sm">Silakan periksa daftar antrean pasien hari ini, lakukan pemeriksaan rekam medis, dan berikan resep obat.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <a href="/dokter/pemeriksaan" class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition block">
                        <h3 class="font-bold text-gray-800 text-lg mb-1">Pemeriksaan Pasien</h3>
                        <p class="text-sm text-gray-500">Input diagnosa, catatan medis, dan tindakan pemeriksaan fisik.</p>
                    </a>
                    <a href="/dokter/resep" class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition block">
                        <h3 class="font-bold text-gray-800 text-lg mb-1">Resep Obat</h3>
                        <p class="text-sm text-gray-500">Tuliskan resep obat dan aturan minum bagi pasien yang telah diperiksa.</p>
                    </a>
                </div>
            @endif

            @if($role == 'kasir')
                <div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-2xl p-6 text-white shadow-md mb-8">
                    <h2 class="text-xl font-bold mb-1">Selamat Datang, Kasir! 💸</h2>
                    <p class="text-emerald-100 text-sm">Kelola transaksi pembayaran biaya berobat pasien serta proses penebusan resep obat dengan cepat.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <a href="/kasir/pembayaran" class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition block">
                        <h3 class="font-bold text-gray-800 text-lg mb-1">Pembayaran Layanan</h3>
                        <p class="text-sm text-gray-500">Proses pembayaran biaya konsultasi dokter, tindakan, dan cetak nota.</p>
                    </a>
                    <a href="/kasir/tebus-resep" class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition block">
                        <h3 class="font-bold text-gray-800 text-lg mb-1">Tebus Resep Obat</h3>
                        <p class="text-sm text-gray-500">Validasi resep dari dokter dan lakukan pengurangan stok obat secara otomatis.</p>
                    </a>
                </div>
            @endif

            @if($role == 'asuransi')
                <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-2xl p-6 text-white shadow-md mb-8">
                    <h2 class="text-xl font-bold mb-1">Selamat Datang, Mitra Asuransi! 📋</h2>
                    <p class="text-indigo-100 text-sm">Verifikasi keabsahan penjaminan biaya kesehatan dan klaim asuransi pasien klinik.</p>
                </div>
                <div class="grid grid-cols-1 gap-6">
                    <a href="/asuransi/klaim" class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition block">
                        <h3 class="font-bold text-gray-800 text-lg mb-1">Verifikasi Klaim Asuransi</h3>
                        <p class="text-sm text-gray-500">Periksa daftar pengajuan klaim penjaminan pasien dan setujui dokumen pertanggungan.</p>
                    </a>
                </div>
            @endif

        </main>

        <!-- Footer -->
        <footer class="text-center py-6 text-xs text-gray-400 border-t border-gray-100 bg-white">
            &copy; 2026 Sistem Informasi Klinik Sehat Bersama
        </footer>
    </div>

</body>
</html>