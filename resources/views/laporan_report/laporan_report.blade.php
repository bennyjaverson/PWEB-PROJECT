@extends('layouts.dashboard')

@section('title', 'Laporan dan Rekapitulasi')
@section('menu', 'Laporan dan Rekapitulasi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
@endpush

@section('content')
<div class="container-fluid p-0 p-lg-4 modul-program">
    <h1 class="h3 fw-bold mb-3">Laporan dan Rekapitulasi</h1>
    <p class="mb-4">Riwayat pelaporan program kerja. Persentase yang ditampilkan adalah progres program saat ini.</p>

    @if(session('sukses'))
        <div class="alert alert-success" role="status">{{ session('sukses') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Program Kerja</th>
                            <th scope="col">Tanggal Progres</th>
                            <th scope="col">Pelapor</th>
                            <th scope="col">Progres Saat Ini</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporans as $laporan)
                            <tr>
                                <td>{{ $laporan->program_kerjas->nama_program_kerja }}</td>
                                <td class="text-nowrap">{{ $laporan->tanggal_progres->format('d M Y') }}</td>
                                <td>{{ $laporan->pelapor?->karyawans?->akuns?->nama_lengkap ?? 'Pelapor tidak tersedia' }}</td>
                                <td>{{ $laporan->program_kerjas->progres }}%</td>
                                <td><a href="{{ route('laporan.show', $laporan) }}" class="btn btn-sm btn-primary text-nowrap">Lihat laporan</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Belum ada laporan. Anggota yang ditugaskan dapat menambahkan progres dari katalog program kerja.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $laporans->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>

    @if(auth()->user()->karyawans)
        <div class="mt-4">
            <a href="{{ route('laporan.tambah') }}" class="btn btn-primary">+ Tambah Progres</a>
        </div>
    @endif
</div>
@endsection
