@extends('layouts.layout')

@section('title', 'Program Kerja')
@section('menu', 'Program Kerja')
@section('modul', 'modul-program')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
@endpush

@section('content')
<div class="page-section">
    <div class="page-header">
        {{-- <div>
            <h1 class="page-heading">Program kerja</h1>
            <p class="page-description">{{ auth()->user()->is_atasan ? 'Daftar program kerja yang dikelola tim.' : 'Program kerja yang menjadi tanggung jawab atau tugas Anda.' }}</p>
        </div> --}}
        @if(auth()->user()->is_atasan)
            <a href="{{ route('program_kerja.tambah') }}" class="btn btn-primary fw-bold">Tambah program kerja</a>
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
                            <th scope="col">Penanggung jawab</th>
                            <th scope="col">Anggota</th>
                            <th scope="col">Tenggat</th>
                            <th scope="col">Progres</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($programKerjas as $programKerja)
                            <tr>
                                <td class="program-name">
                                    <div class="fw-bold">{{ $programKerja->nama_program_kerja }}</div>
                                    <p class="program-description small text-body-secondary mb-0 mt-1">{{ $programKerja->deskripsi }}</p>
                                    @if($karyawan && !auth()->user()->is_atasan)
                                        <span class="small fw-semibold text-body-secondary">{{ $programKerja->id_penanggungjawab === $karyawan->id_karyawan ? 'Penanggung jawab' : 'Anggota' }}</span>
                                    @endif
                                </td>
                                <td>{{ $programKerja->penanggungjawab?->akuns?->nama_lengkap ?? '-' }}</td>
                                <td>{{ $programKerja->kontributors->count() }} orang</td>
                                <td class="text-nowrap">{{ $programKerja->tanggal_tenggat }}</td>
                                <td>{{ $programKerja->progres }}%</td>
                                <td><span class="badge status-label">{{ $programKerja->status_progres->value }}</span></td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        @if($karyawan && ($programKerja->id_penanggungjawab === $karyawan->id_karyawan || $programKerja->kontributors->contains('id_karyawan', $karyawan->id_karyawan)))
                                            <a href="{{ route('laporan.tambah', ['id_program_kerja' => $programKerja->id_program_kerja]) }}" class="btn btn-sm btn-primary text-nowrap">Tambah progres</a>
                                        @endif
                                        @if(auth()->user()->is_atasan)
                                            <a href="{{ route('program_kerja.ubah', $programKerja) }}" class="btn btn-sm btn-warning">Ubah</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-5 text-center text-body-secondary">
                                    {{ auth()->user()->is_atasan ? 'Belum ada program kerja. Tambahkan program kerja untuk memulai.' : 'Belum ada program kerja yang ditugaskan kepada Anda.' }}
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
