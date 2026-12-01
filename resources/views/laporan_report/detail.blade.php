@extends('layouts.layout')

@section('title', 'Detail Laporan')
@section('menu', 'Detail Laporan')
@section('modul', 'modul-laporan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
@endpush
@section('content')
<div class="form-page">
    <div class="page-header">
        <div>
            <h1 class="page-heading">Detail laporan</h1>
            <p class="page-description">Catatan pelaporan progres program kerja.</p>
        </div>
    </div>

    @if(session('sukses'))
        <div class="alert alert-success" role="status">{{ session('sukses') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <h2 class="h5 fw-bold mb-4">{{ $laporan->program_kerjas->nama_program_kerja }}</h2>
            <dl class="row profile-list">
                <dt class="col-sm-5">Tanggal progres</dt>
                <dd class="col-sm-7">{{ $laporan->tanggal_progres->format('d M Y') }}</dd>
                <dt class="col-sm-5">Dilaporkan oleh</dt>
                <dd class="col-sm-7">{{ $laporan->pelapor?->karyawans?->akuns?->nama_lengkap ?? 'Pelapor tidak tersedia' }}</dd>
                <dt class="col-sm-5">Progres program saat ini</dt>
                <dd class="col-sm-7">{{ $laporan->program_kerjas->progres }}%</dd>
            </dl>
            <p class="text-body-secondary small">Laporan ini mencatat tanggal dan pelapor. Persentase di atas merupakan nilai program saat ini, bukan riwayat nilai pada tanggal laporan.</p>
            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali ke daftar laporan</a>
            </div>
        </div>
    </div>
</div>
@endsection
