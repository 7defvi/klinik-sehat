<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AsuransiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\RekamMedisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

// 1. Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// 2. Dashboard Terpusat per Role
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// 2b. Rekam Medis Pasien (Dokter & Petugas Administrasi)
Route::middleware(['auth', 'role:dokter,admin'])->group(function () {
    Route::get('/rekam-medis', [RekamMedisController::class, 'index']);
    Route::get('/rekam-medis/{pasien}/cetak', [RekamMedisController::class, 'cetak']);
});

// 3. Petugas Administrasi (Admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Pendaftaran Pasien & Kunjungan
    Route::get('/admin/pendaftaran', [AdminController::class, 'pendaftaran']);
    Route::post('/admin/pendaftaran', [AdminController::class, 'storePendaftaran']);
    Route::get('/admin/pasien/cari', [AdminController::class, 'cariPasienJson']);
    Route::patch('/admin/kunjungan/{id}/batal', [AdminController::class, 'batalkanKunjungan']);

    // Data Pasien & Polis Asuransi
    Route::get('/admin/pasien', [AdminController::class, 'indexPasien']);
    Route::post('/admin/pasien', [AdminController::class, 'storePasien']);
    Route::put('/admin/pasien/{id}', [AdminController::class, 'updatePasien']);
    Route::post('/admin/pasien/{id}/polis', [AdminController::class, 'storePolis']);
    Route::patch('/admin/polis/{id}/toggle', [AdminController::class, 'togglePolis']);

    // Kelola Data Dokter & Jadwal Praktik
    Route::get('/admin/dokter', [AdminController::class, 'indexDokter']);
    Route::post('/admin/dokter', [AdminController::class, 'storeDokter']);
    Route::get('/admin/dokter/{id}/edit', [AdminController::class, 'editDokter']);
    Route::put('/admin/dokter/{id}', [AdminController::class, 'updateDokter']);
    Route::delete('/admin/dokter/{id}', [AdminController::class, 'destroyDokter']);
    Route::post('/admin/dokter/{id}/jadwal', [AdminController::class, 'storeJadwal']);
    Route::delete('/admin/jadwal/{id}', [AdminController::class, 'destroyJadwal']);

    // Kehadiran Dokter & Pemindahan Pasien
    Route::get('/admin/kehadiran', [AdminController::class, 'kehadiran']);
    Route::patch('/admin/kehadiran/{id}', [AdminController::class, 'updateKehadiran']);
    Route::post('/admin/pemindahan', [AdminController::class, 'pindahkanKunjungan']);

    // Master Data Klinik (CRUD Lengkap: Obat, Tindakan, Diagnosis, Asuransi)
    Route::get('/admin/master', [AdminController::class, 'masterData']);

    Route::post('/admin/master/obat', [AdminController::class, 'storeObat']);
    Route::patch('/admin/master/obat/{id}', [AdminController::class, 'updateStokObat']);
    Route::delete('/admin/master/obat/{id}', [AdminController::class, 'destroyObat']);

    Route::post('/admin/master/tindakan', [AdminController::class, 'storeTindakan']);
    Route::patch('/admin/master/tindakan/{id}', [AdminController::class, 'updateTindakan']);
    Route::delete('/admin/master/tindakan/{id}', [AdminController::class, 'destroyTindakan']);

    Route::post('/admin/master/diagnosis', [AdminController::class, 'storeDiagnosis']);
    Route::patch('/admin/master/diagnosis/{id}', [AdminController::class, 'updateDiagnosis']);
    Route::delete('/admin/master/diagnosis/{id}', [AdminController::class, 'destroyDiagnosis']);

    Route::post('/admin/master/asuransi', [AdminController::class, 'storeAsuransi']);
    Route::patch('/admin/master/asuransi/{id}', [AdminController::class, 'updateAsuransi']);
    Route::delete('/admin/master/asuransi/{id}', [AdminController::class, 'destroyAsuransi']);
});

// 4. Dokter
Route::middleware(['auth', 'role:dokter'])->group(function () {
    Route::get('/dokter/pemeriksaan', [DokterController::class, 'pemeriksaan']);
    Route::patch('/dokter/kunjungan/{id}/panggil', [DokterController::class, 'panggilPasien']);
    Route::post('/dokter/pemeriksaan', [DokterController::class, 'storePemeriksaan']);
    Route::post('/dokter/pemeriksaan/{id}/ubah-diagnosis', [DokterController::class, 'ubahDiagnosis']);
    Route::get('/dokter/resep', [DokterController::class, 'resep']);
    Route::post('/dokter/resep', [DokterController::class, 'storeResep']);
});

// 5. Petugas Kasir
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir/tebus-resep', [KasirController::class, 'tebusResep']);
    Route::post('/kasir/tebus-resep', [KasirController::class, 'storeTebusResep']);
    Route::get('/kasir/pembayaran', [KasirController::class, 'pembayaran']);
    Route::post('/kasir/pembayaran', [KasirController::class, 'storePembayaran']);
    Route::post('/kasir/pembayaran/{id}/terima-sisa', [KasirController::class, 'terimaSisa']);
    Route::post('/kasir/pembayaran/{id}/tinjau', [KasirController::class, 'tinjauUlang']);
    Route::post('/kasir/pembayaran/{id}/tutup', [KasirController::class, 'tutupTransaksi']);
    Route::get('/kasir/pembayaran/{id}/nota', [KasirController::class, 'cetakNota']);
});

// 6. Perusahaan Asuransi
Route::middleware(['auth', 'role:asuransi'])->group(function () {
    Route::get('/asuransi/klaim', [AsuransiController::class, 'verifikasiKlaim']);
    Route::post('/asuransi/klaim/{id}', [AsuransiController::class, 'updateKlaim']);
});