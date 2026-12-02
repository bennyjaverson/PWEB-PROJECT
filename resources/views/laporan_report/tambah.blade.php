@extends('layouts.layout')

@section('title', 'Tambah Progres')
@section('menu', 'Tambah Progres')
@section('modul', 'modul-laporan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
@endpush
@section('content')
<div class="form-page">
    <div class="page-header">
        <div>
            <h1 class="page-heading">Tambah progres</h1>
            <p class="page-description">Catat persentase total terbaru, bukan tambahan persentase.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p class="fw-bold mb-2">Progres belum dapat disimpan.</p>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($programKerjas->isEmpty())
                <h2 class="h5 fw-bold">Belum ada program yang dapat dilaporkan</h2>
                <p class="text-body-secondary">Hubungi atasan untuk mendapatkan penugasan program kerja.</p>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali ke laporan</a>
            @else
                <form action="{{ route('laporan.simpan') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="id_program_kerja" class="form-label">Program kerja</label>
                        <select id="id_program_kerja" name="id_program_kerja" class="form-select" required>
                            <option value="">Pilih program kerja</option>
                            @foreach($programKerjas as $programKerja)
                                <option value="{{ $programKerja->id_program_kerja }}" @selected(old('id_program_kerja', request('id_program_kerja')) == $programKerja->id_program_kerja)>{{ $programKerja->nama_program_kerja }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_progres" class="form-label">Tanggal progres</label>
                            <input type="date" id="tanggal_progres" name="tanggal_progres" class="form-control" value="{{ old('tanggal_progres', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nilai_progres" class="form-label">Progres total (%)</label>
                            <input type="number" id="nilai_progres" name="nilai_progres" class="form-control" min="0" max="100" step="0.01" value="{{ old('nilai_progres') }}" aria-describedby="progres-help" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="catatan" class="form-label">Catatan progres</label>
                        <textarea id="catatan" name="catatan" class="form-control" rows="4" required>{{ old('catatan') }}</textarea>
                    </div>
                    <div class="d-flex flex-wrap justify-content-end gap-2">
                        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary fw-bold">Simpan progres</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
