@extends('layouts.dashboard')

@section('title', 'Detail Divisi')
@section('menu', 'Detail Divisi')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold">Detail Divisi: {{ $divisi->nama_divisi }}</h4>
        <a href="{{ route('divisi.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-semibold">
            Daftar Karyawan ({{ $divisi->karyawans->count() }} orang)
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No HP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($divisi->karyawans as $index => $karyawan)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $karyawan->NIK }}</td>
                            <td>{{ $karyawan->akuns->nama_lengkap ?? '-' }}</td>
                            <td>{{ $karyawan->akuns->email ?? '-' }}</td>
                            <td>{{ $karyawan->akuns->noHP ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada karyawan di divisi ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection