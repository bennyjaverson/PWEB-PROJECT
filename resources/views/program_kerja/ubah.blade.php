@extends('layouts.dashboard')

@section('title', 'Ubah Program Kerja')
@section('menu', 'Ubah Program Kerja')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
@endpush

@section('content')
<div class="container-fluid p-0 p-lg-4 modul-program">
    <div class="card shadow-sm border-0 mx-auto form-program">
        <div class="card-header bg-white py-3">
            <h1 class="h4 fw-bold mb-0">Ubah Program Kerja</h1>
        </div>
        <div class="card-body p-3 p-md-4">
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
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
                    <label for="nama_program_kerja" class="form-label">Nama Program Kerja</label>
                    <input type="text" id="nama_program_kerja" name="nama_program_kerja" class="form-control" value="{{ old('nama_program_kerja', $programKerja->nama_program_kerja) }}" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi', $programKerja->deskripsi) }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_dimulai" class="form-label">Tanggal Dimulai</label>
                        <input type="date" id="tanggal_dimulai" name="tanggal_dimulai" class="form-control" value="{{ old('tanggal_dimulai', $programKerja->tanggal_dimulai) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_tenggat" class="form-label">Tanggal Tenggat</label>
                        <input type="date" id="tanggal_tenggat" name="tanggal_tenggat" class="form-control" value="{{ old('tanggal_tenggat', $programKerja->tanggal_tenggat) }}" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="id_penanggungjawab" class="form-label">Penanggung Jawab</label>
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
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
