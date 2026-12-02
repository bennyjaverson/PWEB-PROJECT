@extends('layouts.layout')

@section('title', 'Data Karyawan')
@section('menu', 'Data Karyawan')
@section('modul', 'modul-karyawan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/karyawan.css') }}">
@endpush

@section('content')
<div class="page-section">
    <div class="page-header">
        {{-- <div>
            <h1 class="page-heading">Data karyawan</h1>
        </div> --}}
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary fw-bold">Tambah data akun</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Nama lengkap</th>
                            <th scope="col">NIK</th>
                            <th scope="col">Email</th>
                            <th scope="col">Nomor HP</th>
                            <th scope="col">Divisi</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($akuns as $akun)
                            <tr>
                                <td class="fw-semibold">{{ $akun->nama_lengkap }}</td>
                                <td>{{ $akun->karyawans?->NIK ?? '-' }}</td>
                                <td>{{ $akun->email }}</td>
                                <td>{{ $akun->noHP }}</td>
                                <td>{{ $akun->karyawans?->divisis?->nama_divisi ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $akun->is_atasan ? 'text-bg-primary' : 'status-label' }}">
                                        {{ $akun->is_atasan ? 'Atasan' : 'Karyawan' }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('karyawan.edit', $akun->id_akun) }}" class="btn btn-sm btn-warning">Ubah</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-5 text-center text-body-secondary">Belum ada data akun. Tambahkan akun untuk memulai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $akuns->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
