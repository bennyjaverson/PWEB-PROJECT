@extends('layouts.layout')

@section('title', 'Profil Saya')
@section('menu', 'Profil Saya')
@section('modul', 'modul-profil')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
@endpush

@section('content')
<div class="form-page">
    <div class="page-header">
        <div>
            <h1 class="page-heading">Profil saya</h1>
            <p class="page-description">Informasi akun yang sedang digunakan.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <dl class="row mb-0 profile-list">
                <dt class="col-sm-4">Nama lengkap</dt>
                <dd class="col-sm-8">{{ $akun->nama_lengkap }}</dd>
                <dt class="col-sm-4">Email</dt>
                <dd class="col-sm-8">{{ $akun->email }}</dd>
                <dt class="col-sm-4">Nomor HP</dt>
                <dd class="col-sm-8">{{ $akun->noHP }}</dd>
                <dt class="col-sm-4">Role</dt>
                <dd class="col-sm-8">{{ $akun->is_atasan ? 'Atasan' : 'Karyawan' }}</dd>
                @if(!$akun->is_atasan)
                    <dt class="col-sm-4">NIK</dt>
                    <dd class="col-sm-8">{{ $akun->karyawans?->NIK ?? '-' }}</dd>
                    <dt class="col-sm-4">Divisi</dt>
                    <dd class="col-sm-8">{{ $akun->karyawans?->divisis?->nama_divisi ?? '-' }}</dd>
                @endif
            </dl>
        </div>
    </div>
</div>
@endsection
