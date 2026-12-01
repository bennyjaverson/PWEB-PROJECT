@extends('layouts.layout')

@section('title', 'Ubah Data Akun')
@section('menu', 'Ubah Data Akun')
@section('modul', 'modul-karyawan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/karyawan.css') }}">
@endpush
@section('content')
<div class="form-page">
    <div class="page-header">
        <div>
            <h1 class="page-heading">Ubah data akun</h1>
            <p class="page-description">Perbarui informasi dan keamanan akun {{ $akun->nama_lengkap }}.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p class="fw-bold mb-2">Data belum dapat disimpan.</p>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('karyawan.update', $akun->id_akun) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $akun->nama_lengkap) }}" autocomplete="name" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $akun->email) }}" autocomplete="email" required>
                </div>

                <div class="mb-3">
                    <label for="noHP" class="form-label">Nomor HP</label>
                    <input type="tel" id="noHP" name="noHP" class="form-control" value="{{ old('noHP', $akun->noHP) }}" autocomplete="tel" required>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <input type="text" id="role" class="form-control" value="{{ $akun->is_atasan ? 'Atasan' : 'Karyawan' }}" readonly>
                </div>

                @if(!$akun->is_atasan)
                    <fieldset class="border-top pt-4 mt-4">
                        <legend class="h6 fw-bold mb-3">Informasi karyawan</legend>
                        <div class="mb-3">
                            <label for="NIK" class="form-label">NIK</label>
                            <input type="text" id="NIK" name="NIK" class="form-control" value="{{ old('NIK', $akun->karyawans->NIK) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="id_divisi" class="form-label">Divisi</label>
                            <select id="id_divisi" name="id_divisi" class="form-select" required>
                                @foreach($divisis as $divisi)
                                    <option value="{{ $divisi->id_divisi }}" @selected(old('id_divisi', $akun->karyawans->id_divisi) == $divisi->id_divisi)>{{ $divisi->nama_divisi }}</option>
                                @endforeach
                            </select>
                        </div>
                    </fieldset>
                @endif

                <fieldset class="border-top pt-4 mt-4">
                    <legend class="h6 fw-bold mb-3">Ganti password</legend>
                    <p class="text-body-secondary small">Kosongkan kedua kolom jika password tidak perlu diubah.</p>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password baru</label>
                        <input type="password" id="password" name="password" class="form-control" autocomplete="new-password">
                    </div>
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Konfirmasi password baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password">
                    </div>
                </fieldset>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary fw-bold">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
