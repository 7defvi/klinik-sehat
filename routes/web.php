<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\AsuransiController;

// Redirect halaman awal langsung ke login
Route::get('/', function () {
    return redirect('/login');
});

// 1. Rute Autentikasi Kustom (Login & Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// 2. Rute Dashboard Utama Terpusat (Berdasarkan Role)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        if ($role == 'admin') {
            $totalPasien = DB::table('pasiens')->count();
            $totalDokter = DB::table('dokters')->count();
            return view('admin.index', compact('totalPasien', 'totalDokter'));
        }

        return view('dashboard');
    })->name('dashboard');
});

// 3. Rute Khusus Petugas Administrasi (Admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Pendaftaran Pasien
    Route::get('/admin/pendaftaran', [AdminController::class, 'pendaftaran']);
    Route::post('/admin/pendaftaran', [AdminController::class, 'storePendaftaran']);
    
    // CRUD Kelola Data Dokter (Lengkap dengan Edit & Update)
    Route::get('/admin/dokter', [AdminController::class, 'indexDokter']);
    Route::post('/admin/dokter', [AdminController::class, 'storeDokter']);
    Route::get('/admin/dokter/{id}/edit', [AdminController::class, 'editDokter']);
    Route::put('/admin/dokter/{id}', [AdminController::class, 'updateDokter']);
    Route::delete('/admin/dokter/{id}', [AdminController::class, 'destroyDokter']);

    // Kehadiran Dokter
    Route::get('/admin/kehadiran', [AdminController::class, 'kehadiran']);
    Route::patch('/admin/kehadiran/{id}', [AdminController::class, 'updateKehadiran']);
});

// 4. Rute Khusus Dokter
Route::middleware(['auth', 'role:dokter'])->group(function () {
    Route::get('/dokter/pemeriksaan', [DokterController::class, 'pemeriksaan']);
    Route::post('/dokter/pemeriksaan', [DokterController::class, 'storePemeriksaan']);
    Route::get('/dokter/resep', [DokterController::class, 'resep']);
    Route::post('/dokter/resep', [DokterController::class, 'storeResep']);
});

// 5. Rute Khusus Kasir
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir/pembayaran', [KasirController::class, 'pembayaran']);
    Route::post('/kasir/pembayaran', [KasirController::class, 'storePembayaran']);
    Route::get('/kasir/tebus-resep', [KasirController::class, 'tebusResep']);
    Route::post('/kasir/tebus-resep', [KasirController::class, 'storeTebusResep']);
});

// 6. Rute Khusus Perusahaan Asuransi
Route::middleware(['auth', 'role:asuransi'])->group(function () {
    Route::get('/asuransi/klaim', [AsuransiController::class, 'verifikasiKlaim']);
    Route::post('/asuransi/klaim/{id}', [AsuransiController::class, 'updateKlaim']);
});