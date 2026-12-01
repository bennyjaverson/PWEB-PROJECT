<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuDataKaryawan;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DivisiController;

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

        Route::get('/karyawan', [MenuDataKaryawan::class, 'index'])
            ->name('karyawan.index');

        Route::get('/karyawan/create', [MenuDataKaryawan::class, 'create'])
            ->name('karyawan.create');

        Route::post('/karyawan', [MenuDataKaryawan::class, 'store'])
            ->name('karyawan.store');

        Route::get('/karyawan/{id}/edit', [MenuDataKaryawan::class, 'edit'])
            ->name('karyawan.edit');

        Route::put('/karyawan/{id}', [MenuDataKaryawan::class, 'update'])
            ->name('karyawan.update');

        Route::resource('divisi', DivisiController::class);
    });
});