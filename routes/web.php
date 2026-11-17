<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\AsuransiController;

Route::get('/', function () {
    return redirect('/login');
});

// 1. Rute Autentikasi Kustom (Login & Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// 2. Rute Dashboard Utama Berdasarkan Role
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        
        if ($role == 'admin') return view('admin.dashboard');
        if ($role == 'dokter') return view('dokter.dashboard');
        if ($role == 'kasir') return view('kasir.dashboard');
        if ($role == 'asuransi') return view('asuransi.dashboard');
        
        abort(403, 'Unauthorized action.');
    })->name('dashboard');
});

// 3. Rute Khusus Petugas Administrasi
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/pendaftaran', [AdminController::class, 'pendaftaran']);
    Route::post('/admin/pendaftaran', [AdminController::class, 'storePendaftaran']);
    Route::get('/admin/kehadiran-dokter', [AdminController::class, 'kehadiran']);
});

// 4. Rute Khusus Dokter
Route::middleware(['auth', 'role:dokter'])->group(function () {
    Route::get('/dokter/pemeriksaan', [DokterController::class, 'pemeriksaan']);
    Route::get('/dokter/resep', [DokterController::class, 'resep']);
});

// 5. Rute Khusus Kasir
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir/pembayaran', [KasirController::class, 'pembayaran']);
    Route::get('/kasir/tebus-resep', [KasirController::class, 'tebusResep']);
});

// 6. Rute Khusus Perusahaan Asuransi
Route::middleware(['auth', 'role:asuransi'])->group(function () {
    Route::get('/asuransi/klaim', [AsuransiController::class, 'verifikasiKlaim']);
});