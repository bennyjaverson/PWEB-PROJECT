<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuDataKaryawan;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramKerjaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\KontributorController;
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

    Route::get('/program_kerja/katalog', [ProgramKerjaController::class, 'katalog'])
        ->name('program_kerja.katalog');

    Route::get('/laporan', [LaporanController::class, 'katalog'])
        ->name('laporan.index');

    Route::get('/laporan/tambah', [LaporanController::class, 'tambah'])
        ->name('laporan.tambah');

    Route::post('/laporan', [LaporanController::class, 'simpan'])
        ->name('laporan.simpan');

    Route::get('/laporan/{laporan}', [LaporanController::class, 'detail'])
        ->whereNumber('laporan')
        ->name('laporan.show');

    // Kehadiran Karyawan
    Route::get('/kehadiran', [KehadiranController::class, 'index'])
        ->name('kehadiran.index');

    Route::post('/kehadiran', [KehadiranController::class, 'store'])
        ->name('kehadiran.store');

    // Program Kerja untuk Anggota (Kontributor)
    Route::get('/program-kerja', [KontributorController::class, 'anggota'])
        ->name('kontributor.anggota');

    Route::patch('/program-kerja/{id}/progres', [KontributorController::class, 'updateProgres'])
        ->name('kontributor.updateProgres');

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

        Route::get('/program_kerja/tambah', [ProgramKerjaController::class, 'tambah'])
            ->name('program_kerja.tambah');

        Route::post('/program_kerja', [ProgramKerjaController::class, 'simpan'])
            ->name('program_kerja.simpan');

        Route::get('/program_kerja/{programKerja}/ubah', [ProgramKerjaController::class, 'ubah'])
            ->whereNumber('programKerja')
            ->name('program_kerja.ubah');

        Route::put('/program_kerja/{programKerja}', [ProgramKerjaController::class, 'perbarui'])
            ->whereNumber('programKerja')
            ->name('program_kerja.perbarui');

        // Kehadiran Atasan
        Route::get('/kelola-kehadiran', [KehadiranController::class, 'kelola'])
            ->name('kehadiran.kelola');

        Route::patch('/kelola-kehadiran/{id}', [KehadiranController::class, 'update'])
            ->name('kehadiran.update');

        // Kontributor untuk Pimpinan
        Route::get('/kontributor', [KontributorController::class, 'index'])
            ->name('kontributor.index');

        Route::post('/kontributor', [KontributorController::class, 'store'])
            ->name('kontributor.store');

        Route::delete('/kontributor/{id}', [KontributorController::class, 'destroy'])
            ->name('kontributor.destroy');

        // Divisi
        Route::resource('divisi', DivisiController::class);
    });
});
