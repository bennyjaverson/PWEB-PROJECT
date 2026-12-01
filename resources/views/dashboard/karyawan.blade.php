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
            <h1 class="page-heading">Selamat datang, {{ Auth::user()->nama_lengkap }}</h1>
            <p class="page-description">Lihat tugas program kerja yang ditugaskan kepada Anda dan laporkan progres terbaru.</p>
        </div>
        <a href="{{ route('program_kerja.katalog') }}" class="btn btn-primary fw-bold">Lihat program kerja</a>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="h5 fw-bold mb-2">Catat progres pekerjaan</h2>
            <p class="text-body-secondary mb-4">Pilih program kerja yang ditugaskan, kemudian simpan total progres terbaru Anda.</p>
            @if(auth()->user()->karyawans)
                <a href="{{ route('laporan.tambah') }}" class="btn btn-secondary">Tambah progres</a>
            @else
                <p class="text-body-secondary mb-0">Akun belum terhubung dengan data karyawan. Hubungi atasan untuk melengkapi data akun.</p>
            @endif
        </div>
    </div>
</div>
@endsection
