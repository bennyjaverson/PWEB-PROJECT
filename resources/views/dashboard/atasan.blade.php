
@extends('layouts.layout')

@section('title', 'Dashboard Atasan')
@section('menu', 'Dashboard')
@section('modul', 'modul-dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
<div class="page-section">

    <div class="page-header">
        <div>
            <h1 class="page-heading">
                Selamat datang, {{ Auth::user()->nama_lengkap }}
            </h1>
            <p class="page-description">
                Pantau program kerja, kehadiran, dan laporan karyawan.
            </p>
        </div>
    </div>

    <div class="row g-4 mb-4">

        {{-- Card Program Kerja --}}
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 fw-bold mb-3">
                        Program Kerja Belum Selesai
                    </h2>

                    <h1 class="display-4 fw-bold">
                        {{ $jumlahBelum + $jumlahSedang }}
                    </h1>

                    <p class="text-body-secondary mb-3">
                        {{ $jumlahBelum }} belum dimulai dan
                        {{ $jumlahSedang }} sedang berlangsung.
                    </p>

                    <a href="{{ route('program_kerja.katalog') }}"
                       class="btn btn-primary">
                        Lihat Program Kerja
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 fw-bold mb-3">
                        Karyawan Hadir Hari Ini
                    </h2>

                    <h1 class="display-4 fw-bold">
                        {{ $jumlahHadir }}
                    </h1>

                    <p class="text-body-secondary mb-3">
                        Jumlah karyawan dengan status kehadiran Hadir hari ini.
                    </p>

                    <a href="{{ route('kehadiran.kelola') }}"
                       class="btn btn-primary">
                        Lihat Kehadiran
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">
                        Karyawan dengan Laporan Terbanyak
                    </h2>
                    <p class="text-body-secondary mb-0">
                        Periode {{ now()->translatedFormat('F Y') }}
                    </p>
                </div>

                <a href="{{ route('laporan.index') }}"
                   class="btn btn-secondary">
                    Lihat Semua Laporan
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Karyawan</th>
                            <th>NIK</th>
                            <th>Jumlah Laporan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($karyawanTeratas as $index => $karyawan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $karyawan->nama_lengkap }}</td>
                                <td>{{ $karyawan->NIK }}</td>
                                <td>
                                    {{ $karyawan->jumlah_laporan }} laporan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    Belum ada laporan pada bulan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection
