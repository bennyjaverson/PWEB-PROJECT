<?php

use App\Http\Controllers\KehadiranController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::get('/dashboard/atasan', function () {
    return 'Dashboard Atasan';
});

Route::get('/dashboard/karyawan', function () {
    return 'Dashboard Karyawan';
});

Route::get('/kehadiran', [KehadiranController::class, 'index'])
    ->name('kehadiran.index');
