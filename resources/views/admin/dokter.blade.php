<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Dokter - Klinik Sehat Bersama</title>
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
                
                <a href="/dashboard" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    <span>🏠</span>
                    <span>Beranda Dashboard</span>
                </a>
                <a href="/admin/pendaftaran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    <span>👤</span>
                    <span>Pendaftaran Pasien</span>
                </a>
                <!-- Menu Kelola Data Dokter (Aktif) -->
                <a href="/admin/dokter" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold bg-teal-50 text-teal-700 transition">
                    <span>👨‍⚕️</span>
                    <span>Kelola Data Dokter</span>
                </a>
                <a href="/admin/kehadiran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    <span>📅</span>
                    <span>Kehadiran Dokter</span>
                </a>
            </div>
        </div>

        <!-- Info User & Logout di Bagian Bawah Sidebar -->
        <div class="p-4 border-t border-gray-100">
            <div class="bg-gray-50 p-3 rounded-xl mb-3 border border-gray-100">
                <p class="text-xs font-bold text-gray-800 truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-[11px] text-teal-600 font-semibold capitalize">Role: admin</p>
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
            <h2 class="text-sm font-bold text-gray-800">Manajemen Data Dokter Spesialis</h2>
            <span class="px-3 py-1 bg-teal-50 text-teal-700 text-xs font-semibold rounded-full border border-teal-200 uppercase">
                Admin
            </span>
        </header>

        <!-- Area Konten Utama -->
        <main class="container mx-auto px-6 py-8 flex-grow max-w-5xl space-y-6">
            
            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-xl shadow-sm flex items-center space-x-2">
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Form Tambah / Edit Dokter -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200/80">
                <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center space-x-2">
                    <span>{{ isset($dokter) ? '✏️' : '➕' }}</span>
                    <span>{{ isset($dokter) ? 'Edit Data Dokter' : 'Tambah Dokter Baru' }}</span>
                </h3>

                <form action="{{ isset($dokter) ? url('/admin/dokter/' . $dokter->id) : url('/admin/dokter') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @csrf
                    @if(isset($dokter))
                        @method('PUT')
                    @endif

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Nama Dokter & Gelar</label>
                        <input type="text" name="nama_dokter" value="{{ $dokter->nama_dokter ?? old('nama_dokter') }}" required placeholder="Contoh: dr. Andi, Sp.PD" 
                            class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/50 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Spesialisasi Poli</label>
                        <input type="text" name="spesialis" value="{{ $dokter->spesialis ?? old('spesialis') }}" required placeholder="Contoh: Spesialis Penyakit Dalam" 
                            class="w-full px-4 py-2.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-teal-500/50 transition">
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2.5 rounded-xl text-sm shadow-md transition duration-200">
                            {{ isset($dokter) ? 'Perbarui Data' : 'Simpan Data Dokter' }}
                        </button>
                        @if(isset($dokter))
                            <a href="/admin/dokter" class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-semibold px-4 py-2.5 rounded-xl text-sm transition text-center">
                                Batal
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Tabel Daftar Dokter -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200/80">
                <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center space-x-2">
                    <span>🩺 </span>
                    <span>Daftar Dokter Terdaftar</span>
                </h3>
                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider border-b">
                                <th class="p-4">No</th>
                                <th class="p-4">Nama Dokter & Gelar</th>
                                <th class="p-4">Spesialisasi</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($dokters ?? [] as $index => $d)
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="p-4 text-gray-500">{{ $index + 1 }}</td>
                                    <td class="p-4 font-semibold text-gray-800">{{ $d->nama_dokter }}</td>
                                    <td class="p-4">
                                        <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-medium border border-blue-100">
                                            {{ $d->spesialis }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-center flex justify-center space-x-2">
                                        <!-- Tombol Edit -->
                                        <a href="/admin/dokter/{{ $d->id }}/edit" class="bg-amber-50 hover:bg-amber-100 text-amber-600 text-xs font-semibold px-3 py-1.5 rounded-xl border border-amber-200 transition">
                                            Edit
                                        </a>
                                        <!-- Tombol Hapus -->
                                        <form action="/admin/dokter/{{ $d->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data dokter ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold px-3 py-1.5 rounded-xl border border-red-200 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-gray-400">Belum ada data dokter yang tersimpan. Silakan tambah melalui form di atas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>

        <!-- Footer -->
        <footer class="text-center py-6 text-xs text-gray-400 bg-white border-t">&copy; 2026 Klinik Sehat Bersama</footer>
    </div>
</body>
</html>