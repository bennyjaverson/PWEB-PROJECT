
@extends('layouts.layout')

@section('title', 'Dashboard Karyawan')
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
                Pantau program kerja dan laporan progres pekerjaan Anda.
            </p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">
                        Program Kerja Belum Selesai
                    </h2>
                    <p class="text-body-secondary mb-0">
                        Program kerja yang menjadi tanggung jawab atau tugas Anda.
                    </p>
                </div>

                <a href="{{ route('program_kerja.katalog') }}"
                   class="btn btn-secondary">
                    Lihat Semua
                </a>
            </div>

            <div class="list-group list-group-flush">

                @forelse($programBelumSelesai as $program)
                    <div class="list-group-item px-0 py-3">

                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h3 class="h6 fw-bold mb-1">
                                    {{ $program->nama_program_kerja }}
                                </h3>

                                <p class="small text-body-secondary mb-2">
                                    Tenggat:
                                    {{ \Carbon\Carbon::parse($program->tanggal_tenggat)->format('d M Y') }}
                                </p>
                            </div>

                            <span class="badge
                                {{ $program->status_progres->value === 'Sedang'
                                    ? 'text-bg-primary'
                                    : 'text-bg-secondary' }}">
                                {{ $program->status_progres->value }}
                            </span>
                        </div>

                        <div class="progress mb-2" style="height: 8px;">
                            <div class="progress-bar"
                                 role="progressbar"
                                 style="width: {{ $program->progres }}%">
                            </div>
                        </div>

                        <small class="text-body-secondary">
                            Progres: {{ $program->progres }}%
                        </small>

                    </div>
                @empty
                    <div class="text-center py-4 text-body-secondary">
                        Tidak ada program kerja yang belum selesai.
                    </div>
                @endforelse

            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <h2 class="h5 fw-bold mb-3">
                Laporan Terbaru Saya
            </h2>

            @if($laporanTerbaru)
                <div class="mb-3">
                    <h3 class="h6 fw-bold">
                        {{ $laporanTerbaru->program_kerjas->nama_program_kerja }}
                    </h3>

                    <p class="small text-body-secondary">
                        Tanggal laporan:
                        {{ $laporanTerbaru->tanggal_progres->format('d M Y') }}
                    </p>

                    <p class="mb-3">
                        {{ $laporanTerbaru->catatan }}
                    </p>

                    <a href="{{ route('laporan.show', $laporanTerbaru->id_laporan) }}"
                       class="btn btn-primary">
                        Lihat Detail Laporan
                    </a>
                </div>
            @else
                <p class="text-body-secondary mb-0">
                    Anda belum membuat laporan progres.
                </p>
            @endif

        </div>
    </div>

</div>
@endsection
