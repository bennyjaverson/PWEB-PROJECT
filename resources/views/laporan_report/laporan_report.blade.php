@extends('layouts.layout')

@section('title', 'Laporan dan Rekapitulasi')
@section('menu', 'Laporan')
@section('modul', 'modul-laporan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
@endpush
@section('content')
<div class="page-section">
    <div class="page-header">
        {{-- <div>
            <h1 class="page-heading">Laporan dan rekapitulasi</h1>
            <p class="page-description">Riwayat pelaporan program kerja. Persentase menunjukkan progres program saat ini.</p>
        </div> --}}
        @if(auth()->user()->karyawans)
            <a href="{{ route('laporan.tambah') }}" class="btn btn-primary fw-bold">Tambah progres</a>
        @endif
    </div>

    @if(session('sukses'))
        <div class="alert alert-success" role="status">{{ session('sukses') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Program kerja</th>
                            <th scope="col">Tanggal progres</th>
                            <th scope="col">Pelapor</th>
                            <th scope="col">Progres saat ini</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporans as $laporan)
                            <tr>
                                <td class="fw-semibold">{{ $laporan->program_kerjas->nama_program_kerja }}</td>
                                <td class="text-nowrap">{{ $laporan->tanggal_progres->format('d M Y') }}</td>
                                <td>{{ $laporan->pelapor?->karyawans?->akuns?->nama_lengkap ?? 'Pelapor tidak tersedia' }}</td>
                                <td>{{ $laporan->program_kerjas->progres }}%</td>
                                <td><a href="{{ route('laporan.show', $laporan) }}" class="btn btn-sm btn-warning text-nowrap">Lihat laporan</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-5 text-center text-body-secondary">Belum ada laporan. Anggota yang ditugaskan dapat menambahkan progres dari program kerja.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-4">{{ $laporans->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
