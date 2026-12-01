@extends('layouts.layout')

@section('title', 'Tambah Data Akun')
@section('menu', 'Tambah Data Akun')
@section('modul', 'modul-karyawan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/karyawan.css') }}">
@endpush

@section('content')
<div class="form-page">
    <div class="page-header">
        <div>
            <h1 class="page-heading">Tambah data akun</h1>
            <p class="page-description">Buat akun atasan atau karyawan baru.</p>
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

            <form action="{{ route('karyawan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" autocomplete="name" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" autocomplete="email" required>
                </div>

                <div class="mb-3">
                    <label for="noHP" class="form-label">Nomor HP</label>
                    <input type="tel" id="noHP" name="noHP" class="form-control" value="{{ old('noHP') }}" autocomplete="tel" required>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="karyawan" @selected(old('role', 'karyawan') == 'karyawan')>Karyawan</option>
                        <option value="atasan" @selected(old('role') === 'atasan')>Atasan</option>
                    </select>
                </div>

                <fieldset id="employeeFields" class="border-top pt-4 mt-4">
                    <legend class="h6 fw-bold mb-3">Informasi karyawan</legend>
                    <div class="mb-3">
                        <label for="NIK" class="form-label">NIK</label>
                        <input type="text" id="NIK" name="NIK" class="form-control" value="{{ old('NIK') }}">
                    </div>
                    <div class="mb-3">
                        <label for="id_divisi" class="form-label">Divisi</label>
                        <select id="id_divisi" name="id_divisi" class="form-select">
                            <option value="">Pilih divisi</option>
                            @foreach($divisis as $divisi)
                                <option value="{{ $divisi->id_divisi }}" @selected(old('id_divisi') == $divisi->id_divisi)>{{ $divisi->nama_divisi }}</option>
                            @endforeach
                        </select>
                    </div>
                </fieldset>

                <fieldset class="border-top pt-4 mt-4">
                    <legend class="h6 fw-bold mb-3">Keamanan akun</legend>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" required>
                    </div>
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Konfirmasi password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required>
                    </div>
                </fieldset>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary fw-bold">Simpan akun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const roleSelect = document.getElementById('role');
    const employeeFields = document.getElementById('employeeFields');
    const nikInput = document.getElementById('NIK');
    const divisionSelect = document.getElementById('id_divisi');

    function toggleEmployeeFields() {
        const isEmployee = roleSelect.value === 'karyawan';
        employeeFields.hidden = !isEmployee;
        employeeFields.disabled = !isEmployee;
        nikInput.required = isEmployee;
        divisionSelect.required = isEmployee;
    }

    roleSelect.addEventListener('change', toggleEmployeeFields);
    toggleEmployeeFields();
</script>
@endpush
