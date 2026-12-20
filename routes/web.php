<?php

use App\Http\Controllers\AdminSekolah;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\FotoLaporanController;
use App\Http\Controllers\PetugasDapur;
use App\Http\Controllers\Super;
use App\Http\Controllers\WaliKelas;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? auth()->user()->dashboardRoute() : 'login'));

// Tidak ada registrasi publik: semua akun dibuat oleh Super Admin.
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'form'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'aktif'])->group(function () {
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');

    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    // Dibatasi per role lewat Laporan::untuk() di dalam controller.
    Route::get('/laporan/{laporan}/foto', FotoLaporanController::class)->whereNumber('laporan')->name('laporan.foto');

    // ---- Super Admin ----
    Route::middleware('role:'.User::SUPER_ADMIN)->prefix('super-admin')->name('super.')->group(function () {
        Route::get('/dashboard', Super\DashboardController::class)->name('dashboard');

        Route::resource('sppg', Super\SppgController::class)->except('show')->parameters(['sppg' => 'sppg']);
        Route::resource('sekolah', Super\SekolahController::class)->except('show')->parameters(['sekolah' => 'sekolah']);
        Route::resource('kategori', Super\KategoriMakananController::class)->except('show')->parameters(['kategori' => 'kategori']);
        Route::resource('jadwal', Super\JadwalMenuController::class)->except('show')->parameters(['jadwal' => 'jadwal']);

        Route::resource('user', Super\UserController::class)->except('show')->parameters(['user' => 'user']);
        Route::patch('/user/{user}/aktif', [Super\UserController::class, 'toggleAktif'])->name('user.aktif');
        Route::post('/user/{user}/reset-password', [Super\UserController::class, 'resetPassword'])->name('user.reset');

        Route::get('/laporan', [Super\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}', [Super\LaporanController::class, 'show'])->whereNumber('laporan')->name('laporan.show');
    });

    // ---- Admin Sekolah ----
    Route::middleware('role:'.User::ADMIN_SEKOLAH)->prefix('admin-sekolah')->name('adminsekolah.')->group(function () {
        Route::get('/dashboard', AdminSekolah\DashboardController::class)->name('dashboard');
        Route::get('/laporan', [AdminSekolah\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}', [AdminSekolah\LaporanController::class, 'show'])->whereNumber('laporan')->name('laporan.show');
        Route::post('/laporan/{laporan}/aksi', [AdminSekolah\LaporanController::class, 'aksi'])->whereNumber('laporan')->name('laporan.aksi');

        // Kelola akun Wali Kelas di sekolahnya sendiri.
        Route::resource('wali-kelas', AdminSekolah\WaliKelasController::class)->except('show')->names('wali')->parameters(['wali-kelas' => 'wali']);
        Route::patch('/wali-kelas/{wali}/aktif', [AdminSekolah\WaliKelasController::class, 'toggleAktif'])->name('wali.aktif');
        Route::post('/wali-kelas/{wali}/reset-password', [AdminSekolah\WaliKelasController::class, 'resetPassword'])->name('wali.reset');
    });

    // ---- Wali Kelas ----
    Route::middleware('role:'.User::WALI_KELAS)->prefix('wali-kelas')->name('wali.')->group(function () {
        Route::get('/dashboard', WaliKelas\DashboardController::class)->name('dashboard');
        Route::get('/laporan', [WaliKelas\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/buat', [WaliKelas\LaporanController::class, 'create'])->name('laporan.create');
        Route::post('/laporan', [WaliKelas\LaporanController::class, 'store'])->name('laporan.store');
        Route::get('/laporan/{laporan}', [WaliKelas\LaporanController::class, 'show'])->whereNumber('laporan')->name('laporan.show');
    });

    // ---- Petugas Dapur ----
    Route::middleware('role:'.User::PETUGAS_DAPUR)->prefix('petugas-dapur')->name('dapur.')->group(function () {
        Route::get('/dashboard', PetugasDapur\DashboardController::class)->name('dashboard');
        Route::get('/laporan', [PetugasDapur\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}', [PetugasDapur\LaporanController::class, 'show'])->whereNumber('laporan')->name('laporan.show');
        Route::post('/laporan/{laporan}/aksi', [PetugasDapur\LaporanController::class, 'aksi'])->whereNumber('laporan')->name('laporan.aksi');

        // Data master jadwal menu untuk SPPG-nya sendiri.
        Route::resource('jadwal-menu', PetugasDapur\JadwalMenuController::class)->except('show')->names('jadwal')->parameters(['jadwal-menu' => 'jadwal']);
    });
});
