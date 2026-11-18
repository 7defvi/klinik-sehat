<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kehadiran Dokter - Klinik Sehat Bersama</title>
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
                <a href="/admin/pendaftaran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    <span>👤</span><span>Pendaftaran Pasien</span>
                </a>
                <a href="/admin/dokter" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    <span>👨‍⚕️</span><span>Kelola Data Dokter</span>
                </a>
                <a href="/admin/kehadiran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold bg-teal-50 text-teal-700 transition">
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
            <h2 class="text-sm font-bold text-gray-800">Kelola Kehadiran & Jadwal Dokter</h2>
            <span class="px-3 py-1 bg-teal-50 text-teal-700 text-xs font-semibold rounded-full border border-teal-200 uppercase">Admin</span>
        </header>

        <main class="container mx-auto px-6 py-8 flex-grow max-w-5xl space-y-6">
            
            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded-r-xl shadow-sm">
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Tabel Data Utama -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200/80">
                <h2 class="text-lg font-bold text-gray-800 mb-6">Daftar Status Kehadiran Dokter</h2>
                
                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider border-b">
                                <th class="p-4">Nama Dokter</th>
                                <th class="p-4">Spesialis</th>
                                <th class="p-4">Status Hari Ini</th>
                                <th class="p-4 text-center">Ubah Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($dokters ?? [] as $dokter)
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="p-4 font-semibold text-gray-800">{{ $dokter->nama_dokter }}</td>
                                    <td class="p-4 text-gray-600">{{ $dokter->spesialis }}</td>
                                    <td class="p-4">
                                        @php
                                            $status = $dokter->status_kehadiran ?? 'Hadir / Praktek';
                                            $badgeColor = match($status) {
                                                'Hadir / Praktek' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'Cuti' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                default => 'bg-red-50 text-red-700 border-red-200'
                                            };
                                        @endphp
                                        <span class="px-3 py-1 font-semibold text-xs rounded-full border {{ $badgeColor }}">
                                            {{ $status }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-center">
                                        <form action="/admin/kehadiran/{{ $dokter->id }}" method="POST" class="flex justify-center items-center space-x-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status_kehadiran" class="px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-medium outline-none focus:ring-2 focus:ring-teal-500">
                                                <option value="Hadir / Praktek" {{ $status == 'Hadir / Praktek' ? 'selected' : '' }}>Hadir / Praktek</option>
                                                <option value="Cuti" {{ $status == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                                <option value="Berhalangan / Izin" {{ $status == 'Berhalangan / Izin' ? 'selected' : '' }}>Berhalangan / Izin</option>
                                            </select>
                                            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold px-3.5 py-1.5 rounded-xl transition shadow-sm">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-gray-400">Belum ada data dokter. Silakan tambah data melalui menu Kelola Data Dokter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <footer class="text-center py-6 text-xs text-gray-400 bg-white border-t">&copy; 2026 Klinik Sehat Bersama</footer>
    </div>
</body>
</html>