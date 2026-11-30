@extends('layouts.dashboard')

@section('title', 'Tambah Progres')
@section('menu', 'Tambah Progres')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
@endpush

@section('content')
<div class="container-fluid p-0 p-lg-4 modul-program">
    <div class="card shadow-sm border-0 mx-auto form-program">
        <div class="card-header bg-white py-3">
            <h1 class="h4 fw-bold mb-0">Tambah Progres</h1>
        </div>
        <div class="card-body p-3 p-md-4">
            <p>Isi persentase total terbaru, bukan tambahan persentase. Laporan menyimpan tanggal dan pelapor, bukan riwayat nilai progres.</p>

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($programKerjas->isEmpty())
                <p>Belum ada program kerja yang dapat dilaporkan. Hubungi atasan untuk penugasan.</p>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali</a>
            @else
                <form action="{{ route('laporan.simpan') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="id_program_kerja" class="form-label">Program Kerja</label>
                        <select id="id_program_kerja" name="id_program_kerja" class="form-select" required>
                            <option value="">Pilih program kerja</option>
                            @foreach($programKerjas as $programKerja)
                                <option value="{{ $programKerja->id_program_kerja }}" @selected(old('id_program_kerja', request('id_program_kerja')) == $programKerja->id_program_kerja)>{{ $programKerja->nama_program_kerja }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_progres" class="form-label">Tanggal Progres</label>
                            <input type="date" id="tanggal_progres" name="tanggal_progres" class="form-control" value="{{ old('tanggal_progres', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="nilai_progres" class="form-label">Progres Total (%)</label>
                            <input type="number" id="nilai_progres" name="nilai_progres" class="form-control" min="0" max="100" step="0.01" value="{{ old('nilai_progres') }}" required>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-end gap-2">
                        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
