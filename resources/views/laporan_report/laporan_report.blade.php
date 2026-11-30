@extends('layouts.dashboard')

@section('title', 'Laporan')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <header class="program-kerja-header">
        <div>
            <h1>Laporan dan Rekapitulasi</h1>
            <p>Riwayat progres program kerja yang dapat Anda akses.</p>
        </div>
        @if (auth()->user()->karyawans)
            <a class="btn btn-dark py-2" href="{{ route('laporan.tambah') }}">Tambah laporan</a>
        @endif
    </header>

    @if (session('sukses'))
        <p role="status" class="alert alert-success">{{ session('sukses') }}</p>
    @endif

    <section class="program-kerja-list" aria-label="Daftar laporan">
        @forelse ($laporans as $laporan)
            <article class="program-kerja-card">
                <h2>{{ $laporan->program_kerjas->nama_program_kerja }}</h2>
                <p>{{ $laporan->tanggal_progres->format('d M Y') }}, {{ $laporan->pelapor?->karyawans?->akuns?->nama_lengkap ?? 'Pelapor tidak tersedia' }}</p>
                <p>Progres program saat ini: {{ $laporan->program_kerjas->progres }}%</p>
                <a class="btn btn-outline-dark py-2" href="{{ route('laporan.show', $laporan) }}">Lihat laporan</a>
            </article>
        @empty
            <p class="program-kerja-kosong">Belum ada laporan. Anggota yang terhubung dengan program kerja dapat menambahkan laporan.</p>
        @endforelse
    </section>
    <nav class="mt-3 d-flex flex-wrap gap-3" aria-label="Halaman laporan">
        @if ($laporans->previousPageUrl())
            <a class="btn btn-outline-dark py-2" href="{{ $laporans->previousPageUrl() }}">Sebelumnya</a>
        @endif
        @if ($laporans->hasMorePages())
            <a class="btn btn-outline-dark py-2" href="{{ $laporans->nextPageUrl() }}">Berikutnya</a>
        @endif
    </nav>
@endsection
