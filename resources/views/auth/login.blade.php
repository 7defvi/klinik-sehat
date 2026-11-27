<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem — Klinik Sehat Bersama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden">
    <!-- Ambient Background -->
    <div class="fixed inset-0 bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-teal-900/40 via-slate-950 to-sky-950/50 pointer-events-none"></div>
    <div class="fixed -top-32 -left-32 w-96 h-96 bg-teal-500/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed -bottom-32 -right-32 w-96 h-96 bg-sky-500/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl overflow-hidden">
        <!-- Left Showcase -->
        <div class="lg:col-span-6 p-8 sm:p-10 bg-gradient-to-br from-teal-600 via-teal-700 to-sky-800 text-white flex flex-col justify-between">
            <div>
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold tracking-tight">Klinik Sehat Bersama</h1>
                        <p class="text-xs text-teal-100 font-medium">Sistem Informasi Manajemen Klinik Terpadu</p>
                    </div>
                </div>

                <h2 class="text-2xl sm:text-3xl font-extrabold leading-snug mb-3">
                    Alur Pelayanan Klinik End-to-End dalam Satu Portal
                </h2>
                <p class="text-sm text-teal-100/90 leading-relaxed mb-8">
                    Terintegrasi penuh mulai dari pendaftaran & antrean pasien, manajemen jadwal dan pemindahan dokter, pemeriksaan multi-diagnosis, peresepan & stok apotek, hingga pembayaran serta verifikasi klaim asuransi.
                </p>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-3.5 rounded-2xl bg-white/10 border border-white/15">
                        <p class="font-bold text-white">Petugas Administrasi</p>
                        <p class="text-teal-100/80 mt-0.5">Pendaftaran, jadwal & pindah dokter</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white/10 border border-white/15">
                        <p class="font-bold text-white">Dokter Klinik</p>
                        <p class="text-teal-100/80 mt-0.5">Pemeriksaan, diagnosis & resep</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white/10 border border-white/15">
                        <p class="font-bold text-white">Petugas Kasir</p>
                        <p class="text-teal-100/80 mt-0.5">Tebus obat, tagihan & tutup transaksi</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white/10 border border-white/15">
                        <p class="font-bold text-white">Perusahaan Asuransi</p>
                        <p class="text-teal-100/80 mt-0.5">Verifikasi rincian klaim polis</p>
                    </div>
                </div>
            </div>

            <p class="text-[11px] text-teal-100/70 mt-8">&copy; {{ date('Y') }} Klinik Sehat Bersama</p>
        </div>

        <!-- Right Login Form -->
        <div class="lg:col-span-6 bg-white p-8 sm:p-10 flex flex-col justify-center">
            <div class="mb-6">
                <span class="px-3 py-1 rounded-full bg-teal-50 text-teal-700 text-xs font-bold border border-teal-200">Portal Login Petugas</span>
                <h3 class="text-2xl font-extrabold text-slate-900 mt-3">Selamat Datang Kembali</h3>
                <p class="text-sm text-slate-500 mt-1">Masuk dengan akun peran Anda untuk memulai operasional klinik.</p>
            </div>

            @if($errors->any())
                <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-sm rounded-xl">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="/login" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Email Akun</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@klinik.com"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required placeholder="••••••••"
                            class="w-full pl-4 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 focus:bg-white transition">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600">
                            <svg id="eye-slash" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.243 4.243L9.88 9.88"></path>
                            </svg>
                            <svg id="eye-open" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-teal-600 to-sky-600 hover:from-teal-700 hover:to-sky-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-teal-500/25 active:scale-[0.99] transition">
                    Masuk ke Sistem
                </button>
            </form>

            <!-- Quick Demo Account Selector -->
            <div class="mt-7 pt-6 border-t border-slate-100">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2.5">Akses Cepat Akun Demo (Password: 123456)</p>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="fillDemo('admin@klinik.com')" class="px-3 py-2 text-left rounded-xl border border-slate-200 hover:border-teal-400 hover:bg-teal-50/50 transition">
                        <p class="text-xs font-bold text-slate-800">Admin Klinik</p>
                        <p class="text-[11px] text-slate-500">admin@klinik.com</p>
                    </button>
                    <button type="button" onclick="fillDemo('dokter@klinik.com')" class="px-3 py-2 text-left rounded-xl border border-slate-200 hover:border-sky-400 hover:bg-sky-50/50 transition">
                        <p class="text-xs font-bold text-slate-800">Dokter</p>
                        <p class="text-[11px] text-slate-500">dokter@klinik.com</p>
                    </button>
                    <button type="button" onclick="fillDemo('kasir@klinik.com')" class="px-3 py-2 text-left rounded-xl border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/50 transition">
                        <p class="text-xs font-bold text-slate-800">Petugas Kasir</p>
                        <p class="text-[11px] text-slate-500">kasir@klinik.com</p>
                    </button>
                    <button type="button" onclick="fillDemo('asuransi@klinik.com')" class="px-3 py-2 text-left rounded-xl border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 transition">
                        <p class="text-xs font-bold text-slate-800">Asuransi</p>
                        <p class="text-[11px] text-slate-500">asuransi@klinik.com</p>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeSlash = document.getElementById('eye-slash');
            const eyeOpen = document.getElementById('eye-open');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeSlash.classList.add('hidden');
                eyeOpen.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeSlash.classList.remove('hidden');
                eyeOpen.classList.add('hidden');
            }
        }
        function fillDemo(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = '123456';
        }
    </script>
</body>
</html>
