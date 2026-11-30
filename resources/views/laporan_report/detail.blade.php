@extends('layouts.dashboard')

@section('title', 'Detail Laporan')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <h1>Detail laporan</h1>
    @if (session('sukses'))
        <p class="alert alert-success" role="status">{{ session('sukses') }}</p>
    @endif
    <article class="program-kerja-card">
        <h2>{{ $laporan->program_kerjas->nama_program_kerja }}</h2>
        <dl class="program-kerja-info mt-3">
            <div>
                <dt>Tanggal progres</dt>
                <dd>{{ $laporan->tanggal_progres->format('d M Y') }}</dd>
            </div>
            <div>
                <dt>Dilaporkan oleh</dt>
                <dd>{{ $laporan->pelapor?->karyawans?->akuns?->nama_lengkap ?? 'Pelapor tidak tersedia' }}</dd>
            </div>
            <div>
                <dt>Progres program saat ini</dt>
                <dd>{{ $laporan->program_kerjas->progres }}%</dd>
            </div>
        </dl>
        <p class="mt-3">Laporan ini mencatat tanggal dan pelapor. Persentase di atas adalah nilai program saat ini, bukan riwayat nilai pada tanggal laporan.</p>
    </article>
    <div class="form-aksi">
        <a class="tombol-batal" href="{{ route('laporan_report.laporan_report') }}">Kembali ke daftar laporan</a>
    </div>
@endsection
