@extends('layouts.layout')

@section('title', 'Ubah Program Kerja')
@section('menu', 'Ubah Program Kerja')
@section('modul', 'modul-program')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
@endpush

@section('content')
<div class="form-page">
    <div class="page-header">
        <div>
            <h1 class="page-heading">Ubah program kerja</h1>
            <p class="page-description">Perbarui detail dan penanggung jawab program kerja.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p class="fw-bold mb-2">Program kerja belum dapat disimpan.</p>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('program_kerja.perbarui', $programKerja) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama_program_kerja" class="form-label">Nama program kerja</label>
                    <input type="text" id="nama_program_kerja" name="nama_program_kerja" class="form-control" value="{{ old('nama_program_kerja', $programKerja->nama_program_kerja) }}" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi', $programKerja->deskripsi) }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_dimulai" class="form-label">Tanggal dimulai</label>
                        <input type="date" id="tanggal_dimulai" name="tanggal_dimulai" class="form-control" value="{{ old('tanggal_dimulai', $programKerja->tanggal_dimulai) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_tenggat" class="form-label">Tanggal tenggat</label>
                        <input type="date" id="tanggal_tenggat" name="tanggal_tenggat" class="form-control" value="{{ old('tanggal_tenggat', $programKerja->tanggal_tenggat) }}" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="id_penanggungjawab" class="form-label">Penanggung jawab</label>
                    <select id="id_penanggungjawab" name="id_penanggungjawab" class="form-select" required>
                        <option value="">Pilih penanggung jawab</option>
                        @forelse($karyawans as $karyawan)
                            <option value="{{ $karyawan->id_karyawan }}" @selected(old('id_penanggungjawab', $programKerja->id_penanggungjawab) == $karyawan->id_karyawan)>{{ $karyawan->akuns->nama_lengkap }}</option>
                        @empty
                            <option value="" disabled>Belum ada data karyawan</option>
                        @endforelse
                    </select>
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('program_kerja.katalog') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary fw-bold">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
