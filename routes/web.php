<?php

use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TahunPelajaranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\RekapAbsensiController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;

// --- A. ROUTES PUBLIC (GUEST) ---
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
});

// --- B. SEMUA YANG SUDAH LOGIN (ADMIN & GURU) ---
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- GRUP KHUSUS ADMIN (Hanya level 'admin' yang bisa buka) ---
    Route::middleware([IsAdmin::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // --- Rute Cetak & Resource Siswa ---
        Route::get('/siswa/cetak', [SiswaController::class, 'cetak'])->name('siswa.cetak');
        Route::resource('siswa', SiswaController::class);

        // --- Rute Cetak & Resource Guru ---
        Route::get('/guru/cetak', [GuruController::class, 'cetak'])->name('guru.cetak');
        Route::resource('guru', GuruController::class);

        // --- Rute Cetak & Resource Kelas ---
        Route::get('/kelas/cetak', [KelasController::class, 'cetak'])->name('kelas.cetak');
        Route::resource('kelas', KelasController::class);

        // --- Rute Tahun Pelajaran ---
        Route::post('/tahun-pelajaran/{id}/set-active', [TahunPelajaranController::class, 'setActive'])->name('tahun-pelajaran.set-active');
        Route::resource('tahun-pelajaran', TahunPelajaranController::class);
    });

    // --- GRUP UMUM (GURU & ADMIN BISA AKSES) ---
    // Pastikan rute ini berada di dalam middleware 'auth'
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');

    // --- Rute Rekap & Cetak ---
    Route::get('/rekap-absensi', [RekapAbsensiController::class, 'index'])->name('rekap.index');
    Route::get('/rekap-absensi/cetak', [AbsensiController::class, 'cetakBulanan'])->name('rekap.cetak.bulanan');

    Route::get('/absensi/harian/{tanggal}', [AbsensiController::class, 'harian'])->name('absensi.harian');
    Route::get('/absensi/harian/{tanggal}/cetak', [AbsensiController::class, 'cetakHarian'])->name('absensi.cetak.harian');

    Route::put('/absensi/{id}', [AbsensiController::class, 'update'])->name('absensi.update');
});
