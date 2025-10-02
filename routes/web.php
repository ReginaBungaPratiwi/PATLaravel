<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HelpController;

// Halaman Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route yang memerlukan autentikasi
Route::middleware(['auth'])->group(function () {
    // Dashboard sesuai role
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    Route::middleware('auth')->group(function () {
        Route::get('/guru/dashboard', [DashboardController::class, 'guru'])->name('guru.dashboard');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/murid/dashboard', [DashboardController::class, 'murid'])->name('murid.dashboard');
        Route::get('/murid/profil/edit', [DashboardController::class, 'editProfil'])->name('murid.profil.edit');
        Route::post('/murid/profil/update', [DashboardController::class, 'updateProfil'])->name('murid.profil.update');
    });

    // CRUD Dashboard Guru
    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard/guru', [DashboardController::class, 'guru'])->name('guru.dashboard');
        Route::get('/dashboard/guru/edit', [DashboardController::class, 'edit'])->name('guru.dashboard.edit');
        Route::post('/dashboard/guru/update', [DashboardController::class, 'update'])->name('guru.dashboard.update');
    });

    Route::get('/bantuan', [HelpController::class, 'index'])->name('bantuan');

    // User (hanya admin)
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{username}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{username}', [UserController::class, 'update'])->name('update');
        Route::delete('/{username}', [UserController::class, 'destroy'])->name('destroy');
        Route::get('/export/pdf', [UserController::class, 'exportPdf'])->name('export.pdf');
    });

    Route::get('/dashboard/murid', [DashboardController::class, 'murid'])->name('murid.dashboard');

    // Mata Pelajaran (hanya admin)
    Route::prefix('matapelajaran')->name('matapelajaran.')->group(function () {
        Route::get('/', [MataPelajaranController::class, 'index'])->name('index');
        Route::get('/create', [MataPelajaranController::class, 'create'])->name('create');
        Route::post('/', [MataPelajaranController::class, 'store'])->name('store');
        Route::get('/{kode}/edit', [MataPelajaranController::class, 'edit'])->name('edit');
        Route::put('/{kode}', [MataPelajaranController::class, 'update'])->name('update');
        Route::delete('/{kode}', [MataPelajaranController::class, 'destroy'])->name('destroy');
        Route::get('/export/pdf', [MataPelajaranController::class, 'exportPdf'])->name('export');
    });

    // Guru (hanya admin)
    Route::prefix('guru')->name('guru.')->group(function () {
        Route::get('/', [GuruController::class, 'index'])->name('index');
        Route::get('/create', [GuruController::class, 'create'])->name('create');
        Route::post('/', [GuruController::class, 'store'])->name('store');
        Route::get('/{nip}/edit', [GuruController::class, 'edit'])->name('edit');
        Route::put('/{nip}', [GuruController::class, 'update'])->name('update');
        Route::delete('/{nip}', [GuruController::class, 'destroy'])->name('destroy');
        Route::get('/export/pdf', [GuruController::class, 'index'])->name('export.pdf');
    });

    // Murid (hanya admin)
    Route::prefix('murid')->name('murid.')->group(function () {
        Route::get('/', [MuridController::class, 'index'])->name('index');
        Route::get('/create', [MuridController::class, 'create'])->name('create');
        Route::post('/', [MuridController::class, 'store'])->name('store');
        Route::get('/{nis}/edit', [MuridController::class, 'edit'])->name('edit');
        Route::put('/{nis}', [MuridController::class, 'update'])->name('update');
        Route::delete('/{nis}', [MuridController::class, 'destroy'])->name('destroy');
        Route::get('/export/pdf', [MuridController::class, 'exportPdf'])->name('export.pdf');
    });

    // Nilai (admin dan guru)
    Route::prefix('nilai')->name('nilai.')->group(function () {
        Route::get('/', [NilaiController::class, 'index'])->name('index');
        Route::get('/create', [NilaiController::class, 'create'])->name('create');
        Route::post('/', [NilaiController::class, 'store'])->name('store');
        Route::get('/{kode_nilai}/edit', [NilaiController::class, 'edit'])->name('edit');
        Route::put('/{kode_nilai}', [NilaiController::class, 'update'])->name('update');
        Route::delete('/{kode_nilai}', [NilaiController::class, 'destroy'])->name('destroy');
        Route::get('/export/pdf', [NilaiController::class, 'exportPdf'])->name('exportPdf');
        Route::get('/export/word', [NilaiController::class, 'exportWord'])->name('exportWord');
        Route::get('/export/excel', [NilaiController::class, 'exportExcel'])->name('exportExcel');
    });
});