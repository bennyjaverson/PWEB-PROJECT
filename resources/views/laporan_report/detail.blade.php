@extends('layouts.dashboard')

@section('title', 'Detail Laporan')
@section('menu', 'Detail Laporan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
@endpush

@section('content')
<div class="container-fluid p-0 p-lg-4 modul-program">
    @if(session('sukses'))
        <div class="alert alert-success" role="status">{{ session('sukses') }}</div>
    @endif

    <div class="card shadow-sm border-0 mx-auto form-program">
        <div class="card-header bg-white py-3">
            <h1 class="h4 fw-bold mb-0">Detail Laporan</h1>
        </div>
        <div class="card-body p-3 p-md-4">
            <h2 class="h5 fw-bold mb-4">{{ $laporan->program_kerjas->nama_program_kerja }}</h2>
            <dl class="row">
                <dt class="col-sm-5">Tanggal Progres</dt>
                <dd class="col-sm-7">{{ $laporan->tanggal_progres->format('d M Y') }}</dd>
                <dt class="col-sm-5">Dilaporkan Oleh</dt>
                <dd class="col-sm-7">{{ $laporan->pelapor?->karyawans?->akuns?->nama_lengkap ?? 'Pelapor tidak tersedia' }}</dd>
                <dt class="col-sm-5">Progres Program Saat Ini</dt>
                <dd class="col-sm-7">{{ $laporan->program_kerjas->progres }}%</dd>
            </dl>
            <p>Laporan ini mencatat tanggal dan pelapor. Persentase di atas adalah nilai program saat ini, bukan riwayat nilai pada tanggal laporan.</p>
            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali ke Daftar Laporan</a>
            </div>
        </div>
    </div>
</div>
@endsection
