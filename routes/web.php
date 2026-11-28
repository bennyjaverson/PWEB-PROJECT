<?php

use App\Http\Controllers\KehadiranController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::get('/dashboard/atasan',[DashboardController::class,'atasan'])
    ->name('dashboard.atasan');

Route::get('/dashboard/karyawan', function () {
    return 'Dashboard Karyawan';
});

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

    Route::get('/dashboard/karyawan', function () {
        return 'Dashboard Karyawan';
});
