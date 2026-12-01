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
            <h1 class="page-heading">Selamat datang, {{ Auth::user()->nama_lengkap }}</h1>
            <p class="page-description">Kelola program kerja, data karyawan, dan laporan tim dari satu tempat.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="h5 fw-bold mb-2">Mulai dari program kerja</h2>
            <p class="text-body-secondary mb-4">Buat program kerja baru, tentukan penanggung jawab, lalu pantau laporan progresnya.</p>
            <a href="{{ route('program_kerja.katalog') }}" class="btn btn-secondary">Buka program kerja</a>
        </div>
    </div>
</div>
@endsection
