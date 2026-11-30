
@extends('layouts.dashboard')

@section('title', 'Profile')
@section('menu', 'Profile')

@section('content')

<div class="container-fluid p-4">

    <div class="card shadow-sm border-0 mx-auto" style="max-width: 700px;">

        <div class="card-header bg-white py-3">
            <h4 class="fw-bold mb-0">Profile Saya</h4>
        </div>

        <div class="card-body p-4">

            <div class="mb-3">
                <label class="form-label text-muted">Nama Lengkap</label>
                <input type="text"
                       class="form-control"
                       value="{{ $akun->nama_lengkap }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label text-muted">Email</label>
                <input type="email"
                       class="form-control"
                       value="{{ $akun->email }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label text-muted">Nomor HP</label>
                <input type="text"
                       class="form-control"
                       value="{{ $akun->noHP }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label text-muted">Role</label>
                <input type="text"
                       class="form-control"
                       value="{{ $akun->is_atasan ? 'Atasan' : 'Karyawan' }}"
                       readonly>
            </div>

            @if(!$akun->is_atasan)

                <div class="mb-3">
                    <label class="form-label text-muted">NIK</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $akun->karyawans?->NIK ?? '-' }}"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Divisi</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $akun->karyawans?->divisis?->nama_divisi ?? '-' }}"
                           readonly>
                </div>

            @endif

        </div>
    </div>

</div>

@endsection
