@extends('layouts.layout')

@section('title', 'Data Divisi')
@section('menu', 'Data Divisi')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        {{-- <h4 class="mb-0 fw-bold">Data Divisi</h4> --}}
        <a href="{{ route('divisi.create') }}" class="btn btn-primary">+ Tambah Divisi</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Divisi</th>
                        <th width="170">Jumlah Karyawan</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($divisis as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama_divisi }}</td>
                            <td>{{ $item->karyawans_count }} orang</td>
                            <td>
                                <a href="{{ route('divisi.show', $item->id_divisi) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                <a href="{{ route('divisi.edit', $item->id_divisi) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('divisi.destroy', $item->id_divisi) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus divisi {{ $item->nama_divisi }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada data divisi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection