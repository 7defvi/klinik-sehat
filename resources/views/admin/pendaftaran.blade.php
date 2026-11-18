<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pasien - Klinik Sehat Bersama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex">

    <!-- SIDEBAR KIRI -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between hidden md:flex sticky top-0 h-screen shadow-sm">
        <div>
            <div class="p-6 border-b border-gray-100 flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-tr from-teal-600 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold shadow-md">🏥</div>
                <div>
                    <h1 class="text-sm font-bold text-gray-800 leading-tight">Klinik Sehat</h1>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Sistem Terpadu</p>
                </div>
            </div>

            <div class="p-4 space-y-1">
                <p class="px-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Menu Utama</p>
                
                <a href="/dashboard" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    <span>🏠</span><span>Beranda Dashboard</span>
                </a>
                <a href="/admin/pendaftaran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold bg-teal-50 text-teal-700 transition">
                    <span>👤</span><span>Pendaftaran Pasien</span>
                </a>
                <!-- Menu Kelola Data Dokter (Ditambahkan agar lengkap) -->
                <a href="/admin/dokter" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    <span>👨‍⚕️</span><span>Kelola Data Dokter</span>
                </a>
                <a href="/admin/kehadiran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    <span>📅</span><span>Kehadiran Dokter</span>
                </a>
            </div>
        </div>

        <div class="p-4 border-t border-gray-100">
            <div class="bg-gray-50 p-3 rounded-xl mb-3 border border-gray-100">
                <p class="text-xs font-bold text-gray-800 truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-[11px] text-teal-600 font-semibold capitalize">Role: admin</p>
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold py-2.5 rounded-xl transition border border-red-200">
                    Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <div class="flex-grow flex flex-col min-h-screen">
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center shadow-sm">
            <h2 class="text-sm font-bold text-gray-800">Form Pendaftaran Pasien & Kunjungan</h2>
            <span class="px-3 py-1 bg-teal-50 text-teal-700 text-xs font-semibold rounded-full border border-teal-200 uppercase">Admin</span>
        </header>

        <main class="container mx-auto px-6 py-8 flex-grow max-w-3xl">
            <div class="bg-white/90 backdrop-blur-md p-8 rounded-2xl shadow-sm border border-gray-200/80">
                
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-xl shadow-sm flex items-center space-x-2">
                        <span>✨</span>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                <form action="/admin/pendaftaran" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <div class="flex items-center space-x-2 border-b pb-3 mb-4">
                            <span class="w-7 h-7 bg-blue-600 text-white rounded-lg flex items-center justify-center text-xs font-bold">1</span>
                            <h2 class="text-base font-bold text-gray-800">Data Identitas Pasien</h2>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1.5">No. Identitas (NIK / KTP)</label>
                                    <input type="text" name="no_identitas" required placeholder="Contoh: 357101xxxxxxxxxx"
                                        class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500/50 focus:bg-white outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1.5">Nama Lengkap Pasien</label>
                                    <input type="text" name="nama" required placeholder="Nama lengkap sesuai KTP"
                                        class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500/50 focus:bg-white outline-none transition">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1.5">Tanggal Lahir</label>
                                    <input type="date" name="tgl_lahir" required
                                        class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500/50 focus:bg-white outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1.5">No. Telepon / WhatsApp</label>
                                    <input type="text" name="no_telp" required placeholder="08xxxxxxxxxx"
                                        class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500/50 focus:bg-white outline-none transition">
                                </div>
                            </div>

                            <div>
                                <label class="block text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1.5">Alamat Lengkap Domisili</label>
                                <textarea name="alamat" rows="2" required placeholder="Jalan, RT/RW, Kelurahan, Kecamatan"
                                    class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500/50 focus:bg-white outline-none transition"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <div class="flex items-center space-x-2 border-b pb-3 mb-4">
                            <span class="w-7 h-7 bg-teal-600 text-white rounded-lg flex items-center justify-center text-xs font-bold">2</span>
                            <h2 class="text-base font-bold text-gray-800">Tujuan Kunjungan Dokter</h2>
                        </div>
                        
                        <div>
                            <label class="block text-gray-600 text-xs font-semibold uppercase tracking-wider mb-1.5">Pilih Dokter Spesialis / Poli</label>
                            <select name="id_dokter" required
                                class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500/50 focus:bg-white outline-none transition">
                                <option value="">-- Pilih Dokter & Spesialisasi --</option>
                                @foreach($dokters ?? [] as $dokter)
                                    <option value="{{ $dokter->id ?? $dokter->id_dokter }}">
                                        🩺 {{ $dokter->nama_dokter }} — (Spesialis: {{ $dokter->spesialis }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                            class="w-full bg-gradient-to-r from-blue-600 to-teal-600 hover:from-blue-700 hover:to-teal-700 text-white font-semibold py-3 rounded-xl text-sm shadow-lg shadow-blue-500/25 transition duration-200">
                            💾 Simpan & Daftarkan Kunjungan Pasien
                        </button>
                    </div>
                </form>
            </div>
        </main>
        <footer class="text-center py-6 text-xs text-gray-400 bg-white border-t">&copy; 2026 Klinik Sehat Bersama</footer>
    </div>
</body>
</html>