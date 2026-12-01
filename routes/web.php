<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\KontributorController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Semua halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Dashboard Atasan
    Route::get('/dashboard/atasan', [DashboardController::class, 'atasan'])
        ->name('dashboard.atasan');

    // Dashboard Karyawan (sementara)
    Route::get('/dashboard/karyawan', function () {
        return 'Dashboard Karyawan';
    })->name('dashboard.karyawan');

    // Kehadiran Karyawan
    Route::get('/kehadiran', [KehadiranController::class, 'index'])
        ->name('kehadiran.index');

    Route::post('/kehadiran', [KehadiranController::class, 'store'])
        ->name('kehadiran.store');

    // Kehadiran Atasan
    Route::get('/kelola-kehadiran', [KehadiranController::class, 'kelola'])
        ->name('kehadiran.kelola');

    Route::patch('/kelola-kehadiran/{id}', [KehadiranController::class, 'update'])
        ->name('kehadiran.update');

});

    // Kontributor untuk Pimpinan
    Route::get('/kontributor', [KontributorController::class, 'index'])
        ->name('kontributor.index');

    Route::post('/kontributor', [KontributorController::class, 'store'])
        ->name('kontributor.store');

    Route::delete('/kontributor/{id}', [KontributorController::class, 'destroy'])
        ->name('kontributor.destroy');

    // Program Kerja untuk Anggota
    Route::get('/program-kerja', [KontributorController::class, 'anggota'])
        ->name('kontributor.anggota');

    Route::patch('/program-kerja/{id}/progres', [KontributorController::class, 'updateProgres'])
        ->name('kontributor.updateProgres');
