<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Sehat Bersama') — Sistem Informasi Klinik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex antialiased">
@php
    $user = auth()->user();
    $role = $user->role ?? '';
    $roleLabel = match($role) {
        'admin' => 'Petugas Administrasi',
        'dokter' => 'Dokter Klinik',
        'kasir' => 'Petugas Kasir',
        'asuransi' => 'Perusahaan Asuransi',
        default => 'Pengguna',
    };
    $roleBadge = match($role) {
        'admin' => 'bg-teal-50 text-teal-700 border-teal-200',
        'dokter' => 'bg-sky-50 text-sky-700 border-sky-200',
        'kasir' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'asuransi' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp

<!-- Mobile Backdrop -->
<div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 hidden lg:hidden"></div>

<!-- SIDEBAR -->
<aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-50 w-72 h-screen bg-white border-r border-slate-200/80 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out shadow-xl lg:shadow-none">
    <div class="flex flex-col min-h-0 flex-1">
        <!-- Brand -->
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <a href="/dashboard" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-500 via-teal-600 to-sky-600 flex items-center justify-center text-white shadow-lg shadow-teal-500/25 group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-sm font-extrabold text-slate-900 tracking-tight leading-none">Klinik Sehat</h1>
                    <p class="text-[11px] font-semibold text-teal-600 mt-1 tracking-wide uppercase">Sistem Terpadu</p>
                </div>
            </a>
            <button type="button" onclick="toggleSidebar()" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Menu -->
        <nav class="p-4 space-y-1.5 overflow-y-auto custom-scrollbar flex-1">
            <p class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Navigasi Utama</p>

            <a href="/dashboard" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('dashboard') ? 'bg-gradient-to-r from-teal-50 to-sky-50 text-teal-700 border border-teal-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Beranda Dashboard</span>
            </a>

            @if($role === 'admin')
                <p class="px-3 pt-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Administrasi Klinik</p>
                <a href="/admin/pendaftaran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('admin/pendaftaran*') ? 'bg-gradient-to-r from-teal-50 to-sky-50 text-teal-700 border border-teal-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Pendaftaran & Kunjungan</span>
                </a>
                <a href="/admin/pasien" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('admin/pasien*') ? 'bg-gradient-to-r from-teal-50 to-sky-50 text-teal-700 border border-teal-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Pasien & Polis Asuransi</span>
                </a>
                <a href="/rekam-medis" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('rekam-medis*') ? 'bg-gradient-to-r from-teal-50 to-sky-50 text-teal-700 border border-teal-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Rekam Medis Pasien</span>
                </a>
                <a href="/admin/dokter" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('admin/dokter*') ? 'bg-gradient-to-r from-teal-50 to-sky-50 text-teal-700 border border-teal-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Dokter & Jadwal Praktik</span>
                </a>
                <a href="/admin/kehadiran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('admin/kehadiran*') ? 'bg-gradient-to-r from-teal-50 to-sky-50 text-teal-700 border border-teal-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Kehadiran & Pindah Dokter</span>
                </a>
                <a href="/admin/master" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('admin/master*') ? 'bg-gradient-to-r from-teal-50 to-sky-50 text-teal-700 border border-teal-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                    <span>Master Data Klinik</span>
                </a>
            @endif

            @if($role === 'dokter')
                <p class="px-3 pt-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Pelayanan Medis</p>
                <a href="/dokter/pemeriksaan" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('dokter/pemeriksaan*') ? 'bg-gradient-to-r from-sky-50 to-teal-50 text-sky-700 border border-sky-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    <span>Pemeriksaan & Diagnosis</span>
                </a>
                <a href="/rekam-medis" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('rekam-medis*') ? 'bg-gradient-to-r from-sky-50 to-teal-50 text-sky-700 border border-sky-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>Rekam Medis Pasien</span>
                </a>
                <a href="/dokter/resep" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('dokter/resep*') ? 'bg-gradient-to-r from-sky-50 to-teal-50 text-sky-700 border border-sky-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    <span>Resep & Cek Stok Obat</span>
                </a>
            @endif

            @if($role === 'kasir')
                <p class="px-3 pt-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Kasir & Farmasi</p>
                <a href="/kasir/tebus-resep" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('kasir/tebus-resep*') ? 'bg-gradient-to-r from-emerald-50 to-teal-50 text-emerald-700 border border-emerald-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    <span>Tebus Resep Obat</span>
                </a>
                <a href="/kasir/pembayaran" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('kasir/pembayaran*') ? 'bg-gradient-to-r from-emerald-50 to-teal-50 text-emerald-700 border border-emerald-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Pembayaran & Klaim</span>
                </a>
            @endif

            @if($role === 'asuransi')
                <p class="px-3 pt-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Portal Penjamin</p>
                <a href="/asuransi/klaim" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('asuransi/klaim*') ? 'bg-gradient-to-r from-indigo-50 to-sky-50 text-indigo-700 border border-indigo-200/60 shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>Verifikasi Klaim Asuransi</span>
                </a>
            @endif
        </nav>
    </div>

    <!-- User Card & Logout -->
    <div class="p-4 border-t border-slate-100 bg-slate-50/50">
        <div class="bg-white p-3.5 rounded-xl mb-3 border border-slate-200/80 shadow-xs flex items-center space-x-3">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-teal-600 to-sky-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                {{ strtoupper(substr($user->name ?? 'U', 0, 2)) }}
            </div>
            <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 truncate">{{ $user->name ?? 'Pengguna' }}</p>
                <p class="text-[11px] text-slate-500 truncate">{{ $roleLabel }}</p>
            </div>
        </div>
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="w-full bg-white hover:bg-rose-50 text-rose-600 text-xs font-semibold py-2.5 rounded-xl transition border border-slate-200 hover:border-rose-200 flex items-center justify-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span>Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="flex-1 flex flex-col min-w-0 min-h-screen">
    <!-- Top Bar -->
    <header class="sticky top-0 z-30 bg-white/85 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-8 py-3.5 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 border border-slate-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div>
                <h2 class="text-base font-bold text-slate-900 leading-tight">@yield('page_title', 'Dashboard Klinik')</h2>
                <p class="text-xs text-slate-500 hidden sm:block">@yield('page_subtitle', 'Sistem Informasi Pelayanan & Penjaminan Klinik Sehat Bersama')</p>
            </div>
        </div>

        <div class="flex items-center space-x-3">
            <div class="hidden md:flex items-center space-x-1.5 px-3 py-1.5 bg-slate-100/80 text-slate-600 rounded-xl text-xs font-medium">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</span>
            </div>
            <span class="px-3 py-1.5 text-xs font-bold rounded-xl border {{ $roleBadge }} uppercase tracking-wider">
                {{ $role }}
            </span>
        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-2xl shadow-xs flex items-start space-x-3">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('warning'))
            <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-2xl shadow-xs flex items-start space-x-3">
                <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span class="font-medium">{{ session('warning') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm rounded-2xl shadow-xs flex items-start space-x-3">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm rounded-2xl shadow-xs">
                <p class="font-bold mb-1">Periksa kembali input Anda:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center py-5 text-xs text-slate-400 border-t border-slate-200/70 bg-white/70">
        &copy; {{ date('Y') }} Sistem Informasi Klinik Sehat Bersama — Pelayanan Pasien, Rekam Medis & Penjaminan Asuransi
    </footer>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }
</script>
@stack('scripts')
</body>
</html>
