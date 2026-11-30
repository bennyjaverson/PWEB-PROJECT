<?php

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

Route::middleware('auth')->group(function () {

    Route::get('/dashboard/atasan', [DashboardController::class, 'atasan'])
        ->name('dashboard.atasan');

    Route::get('/dashboard/karyawan', [DashboardController::class, 'karyawan'])
        ->name('dashboard.karyawan');

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::middleware('atasan')->group(function () {

        Route::get('/karyawan', [KaryawanController::class, 'index'])
            ->name('karyawan.index');

        Route::get('/karyawan/create', [KaryawanController::class, 'create'])
            ->name('karyawan.create');

        Route::post('/karyawan', [KaryawanController::class, 'store'])
            ->name('karyawan.store');

        Route::get('/karyawan/{id}/edit', [KaryawanController::class, 'edit'])
            ->name('karyawan.edit');

        Route::put('/karyawan/{id}', [KaryawanController::class, 'update'])
            ->name('karyawan.update');
    });
});