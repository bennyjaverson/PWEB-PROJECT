
@extends('layouts.dashboard')

@section('title', 'Tambah Data Akun')
@section('menu', 'Tambah Data Akun')

@section('content')

<div class="container-fluid p-4">

    <div class="card shadow-sm border-0 mx-auto" style="max-width: 750px;">

        <div class="card-header bg-white py-3">
            <h4 class="fw-bold mb-0">Tambah Data Akun</h4>
        </div>

        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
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
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text"
                           name="nama_lengkap"
                           class="form-control"
                           value="{{ old('nama_lengkap') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text"
                           name="noHP"
                           class="form-control"
                           value="{{ old('noHP') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role"
                            id="role"
                            class="form-select"
                            required>
                        <option value="karyawan"
                            {{ old('role', 'karyawan') == 'karyawan' ? 'selected' : '' }}>
                            Karyawan
                        </option>

                        <option value="atasan"
                            {{ old('role') == 'atasan' ? 'selected' : '' }}>
                            Atasan
                        </option>
                    </select>
                </div>

                <div id="employeeFields">

                    <hr>

                    <h6 class="fw-bold mb-3">Informasi Karyawan</h6>

                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text"
                               name="NIK"
                               class="form-control"
                               value="{{ old('NIK') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Divisi</label>
                        <select name="id_divisi" class="form-select">
                            <option value="">Pilih Divisi</option>

                            @foreach($divisis as $divisi)
                                <option value="{{ $divisi->id_divisi }}"
                                    {{ old('id_divisi') == $divisi->id_divisi ? 'selected' : '' }}>
                                    {{ $divisi->nama_divisi }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           required>
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('karyawan.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<script>
    const roleSelect = document.getElementById('role');
    const employeeFields = document.getElementById('employeeFields');

    function toggleEmployeeFields() {
        employeeFields.style.display =
            roleSelect.value === 'karyawan' ? 'block' : 'none';
    }

    roleSelect.addEventListener('change', toggleEmployeeFields);

    toggleEmployeeFields();
</script>

@endsection