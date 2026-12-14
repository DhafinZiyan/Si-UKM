<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PengurusController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// Halaman Guest & Publik
Route::get('/', [GuestController::class, 'index'])->name('guest.index');
Route::get('/ukm/{id}', [GuestController::class, 'detailUkm'])->name('ukm.detail');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.users'))->name('index');

    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users');
    Route::post('/users', [AdminController::class, 'usersStore'])->name('users.store');
    Route::delete('/users/{id}', [AdminController::class, 'usersDestroy'])->name('users.destroy');

    Route::get('/ukm', [AdminController::class, 'ukmIndex'])->name('ukm');
    Route::post('/ukm', [AdminController::class, 'ukmStore'])->name('ukm.store');
    Route::put('/ukm/{id}', [AdminController::class, 'ukmUpdate'])->name('ukm.update');
    Route::delete('/ukm/{id}', [AdminController::class, 'ukmDestroy'])->name('ukm.destroy');

    Route::get('/lomba', [AdminController::class, 'lombaIndex'])->name('lomba');
    Route::post('/lomba', [AdminController::class, 'lombaStore'])->name('lomba.store');
    Route::put('/lomba/{id}', [AdminController::class, 'lombaUpdate'])->name('lomba.update');
    Route::delete('/lomba/{id}', [AdminController::class, 'lombaDestroy'])->name('lomba.destroy');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

// Panel Mahasiswa & Pengurus UKM
Route::prefix('mahasiswa')->name('mahasiswa.')->middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/', [MahasiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/ukm', [MahasiswaController::class, 'ukmIndex'])->name('ukm');
    Route::post('/keanggotaan', [MahasiswaController::class, 'daftarUkm'])->name('keanggotaan.store');

    Route::get('/partisipasi', [MahasiswaController::class, 'partisipasiIndex'])->name('partisipasi');
    Route::post('/partisipasi', [MahasiswaController::class, 'partisipasiStore'])->name('partisipasi.store');
    Route::put('/partisipasi/{id}', [MahasiswaController::class, 'partisipasiUpdate'])->name('partisipasi.update');
    Route::delete('/partisipasi/{id}', [MahasiswaController::class, 'partisipasiDestroy'])->name('partisipasi.destroy');

    Route::prefix('pengurus')->name('pengurus.')->middleware('pengurus')->group(function () {
        Route::get('/keanggotaan', [PengurusController::class, 'keanggotaanIndex'])->name('keanggotaan');
        Route::put('/keanggotaan/{id}', [PengurusController::class, 'keanggotaanUpdate'])->name('keanggotaan.update');

        Route::get('/kegiatan', [PengurusController::class, 'kegiatanIndex'])->name('kegiatan');
        Route::post('/kegiatan', [PengurusController::class, 'kegiatanStore'])->name('kegiatan.store');
        Route::put('/kegiatan/{id}', [PengurusController::class, 'kegiatanUpdate'])->name('kegiatan.update');
        Route::delete('/kegiatan/{id}', [PengurusController::class, 'kegiatanDestroy'])->name('kegiatan.destroy');

        Route::get('/verifikasi', [PengurusController::class, 'verifikasiIndex'])->name('verifikasi');
        Route::put('/verifikasi/{id}', [PengurusController::class, 'verifikasiApprove'])->name('verifikasi.approve');
    });

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

// Panel Dosen Pembimbing
Route::prefix('dosen')->name('dosen.')->middleware(['auth', 'role:dosen'])->group(function () {
    Route::get('/', fn () => redirect()->route('dosen.ukm'))->name('index');
    Route::get('/ukm', [DosenController::class, 'ukmIndex'])->name('ukm');
    Route::get('/validasi', [DosenController::class, 'validasiIndex'])->name('validasi');
    Route::put('/validasi/{id}', [DosenController::class, 'validasiApprove'])->name('validasi.approve');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

// Unduh / Pratinjau Sertifikat Partisipasi
Route::get('/partisipasi/{id}/sertifikat', [MahasiswaController::class, 'lihatSertifikat'])
    ->middleware('auth')
    ->name('partisipasi.sertifikat');
