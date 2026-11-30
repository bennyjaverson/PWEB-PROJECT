<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProgramKerjaController;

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
    ->middleware('auth')
    ->name('dashboard.atasan');

Route::get('/dashboard/karyawan', [DashboardController::class, 'karyawan'])
    ->middleware('auth')
    ->name('dashboard.karyawan');

Route::get('/program_kerja/katalog', [ProgramKerjaController::class, 'katalog'])
    ->middleware('auth')
    ->name('program_kerja.katalog');

Route::get('/program_kerja/tambah', [ProgramKerjaController::class, 'tambah'])
    ->middleware('auth')
    ->name('program_kerja.tambah');

Route::post('/program_kerja', [ProgramKerjaController::class, 'simpan'])
    ->middleware('auth')
    ->name('program_kerja.simpan');

Route::get('/program_kerja/{programKerja}/ubah', [ProgramKerjaController::class, 'ubah'])
    ->middleware('auth')
    ->name('program_kerja.ubah');

Route::put('/program_kerja/{programKerja}', [ProgramKerjaController::class, 'perbarui'])
    ->middleware('auth')
    ->name('program_kerja.perbarui');
