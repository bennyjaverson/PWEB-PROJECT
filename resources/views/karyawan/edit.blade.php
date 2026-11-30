
@extends('layouts.dashboard')

@section('title', 'Ubah Data Akun')
@section('menu', 'Ubah Data Akun')

@section('content')

<div class="container-fluid p-4">

    <div class="card shadow-sm border-0 mx-auto" style="max-width: 750px;">

        <div class="card-header bg-white py-3">
            <h4 class="fw-bold mb-0">Ubah Data Akun</h4>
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

            <form action="{{ route('karyawan.update', $akun->id_akun) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text"
                           name="nama_lengkap"
                           class="form-control"
                           value="{{ old('nama_lengkap', $akun->nama_lengkap) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $akun->email) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text"
                           name="noHP"
                           class="form-control"
                           value="{{ old('noHP', $akun->noHP) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $akun->is_atasan ? 'Atasan' : 'Karyawan' }}"
                           disabled>
                </div>

                @if(!$akun->is_atasan)

                    <hr>

                    <h6 class="fw-bold mb-3">Informasi Karyawan</h6>

                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text"
                               name="NIK"
                               class="form-control"
                               value="{{ old('NIK', $akun->karyawans->NIK) }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Divisi</label>
                        <select name="id_divisi"
                                class="form-select"
                                required>

                            @foreach($divisis as $divisi)
                                <option value="{{ $divisi->id_divisi }}"
                                    {{ old('id_divisi', $akun->karyawans->id_divisi) == $divisi->id_divisi ? 'selected' : '' }}>
                                    {{ $divisi->nama_divisi }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                @endif

                <hr>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password"
                           name="password"
                           class="form-control">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengubah password.
                    </small>
                </div>

                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control">
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('karyawan.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
