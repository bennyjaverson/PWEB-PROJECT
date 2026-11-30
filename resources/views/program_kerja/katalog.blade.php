@extends('layouts.dashboard')

@section('title', 'Program Kerja')
@section('menu', 'Program Kerja')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
@endpush

@section('content')
<div class="container-fluid p-0 p-lg-4 modul-program">
    <h1 class="h3 fw-bold mb-3">Program Kerja</h1>
    <p class="mb-4">{{ auth()->user()->is_atasan ? 'Daftar seluruh program kerja.' : 'Program kerja yang menjadi tanggung jawab atau tugas Anda.' }}</p>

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
                            <th scope="col">Penanggung Jawab</th>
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
                                <td class="kolom-program">
                                    <div class="fw-bold">{{ $programKerja->nama_program_kerja }}</div>
                                    <p class="small mb-0 mt-1">{{ $programKerja->deskripsi }}</p>
                                    @if($karyawan && !auth()->user()->is_atasan)
                                        <span class="small">{{ $programKerja->id_penanggungjawab === $karyawan->id_karyawan ? 'Penanggung Jawab' : 'Anggota' }}</span>
                                    @endif
                                </td>
                                <td>{{ $programKerja->penanggungjawab?->akuns?->nama_lengkap ?? '-' }}</td>
                                <td>{{ $programKerja->kontributors->count() }} orang</td>
                                <td class="text-nowrap">{{ $programKerja->tanggal_tenggat }}</td>
                                <td>{{ $programKerja->progres }}%</td>
                                <td><span class="badge text-bg-light border text-dark">{{ $programKerja->status_progres->value }}</span></td>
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
                                <td colspan="7" class="text-center py-4">Belum ada program kerja{{ auth()->user()->is_atasan ? '.' : ' yang ditugaskan kepada Anda.' }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if(auth()->user()->is_atasan)
        <div class="mt-4">
            <a href="{{ route('program_kerja.tambah') }}" class="btn btn-primary">+ Tambah Program Kerja</a>
        </div>
    @endif
</div>
@endsection
