@extends('layouts.dashboard')

@section('title', 'Edit Divisi')
@section('menu', 'Edit Divisi')

@section('content')
<div class="container-fluid py-4" style="max-width: 600px;">
    <h4 class="mb-3 fw-bold">Edit Divisi</h4>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('divisi.update', $divisi->id_divisi) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_divisi" class="form-label">Nama Divisi</label>
                    <input type="text"
                           name="nama_divisi"
                           id="nama_divisi"
                           value="{{ old('nama_divisi', $divisi->nama_divisi) }}"
                           class="form-control @error('nama_divisi') is-invalid @enderror"
                           required>
                    @error('nama_divisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('divisi.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection