
@extends('layouts.layout')

@section('title', 'Kelola Kehadiran')
@section('menu','Keleola Kehadiran')
@section('content')

<div class="container-fluid py-4">

    {{-- Judul halaman --}}
    {{-- <div class="mb-4">
        <h3 class="fw-bold">Kelola Kehadiran</h3>
        <p class="text-muted">
            Pantau dan kelola data kehadiran seluruh karyawan.
        </p>
    </div> --}}

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Ringkasan kehadiran --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4 col-lg">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Kehadiran</p>
                    <h3 class="fw-bold">{{ $total }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Hadir</p>
                    <h3 class="fw-bold text-success">{{ $hadir }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Sakit</p>
                    <h3 class="fw-bold text-warning">{{ $sakit }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Izin</p>
                    <h3 class="fw-bold text-info">{{ $izin }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Alpha</p>
                    <h3 class="fw-bold text-danger">{{ $alpha }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel kehadiran --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Rekapitulasi Kehadiran Karyawan</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Karyawan</th>
                            <th>Divisi</th>
                            <th>Tanggal Kehadiran</th>
                            <th>Status</th>
                            <th>Kelola Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kehadirans as $index => $data)

                            @php
                                $status = $data->status_kehadiran->value;

                                $badge = match($status) {
                                    'Hadir' => 'success',
                                    'Sakit' => 'warning',
                                    'Izin' => 'info',
                                    'Alpha' => 'danger',
                                    default => 'secondary',
                                };
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $data->karyawans?->akuns?->nama_lengkap ?? 'Tidak diketahui' }}
                                </td>

                                <td>
                                    {{ $data->karyawans?->divisis?->nama_divisi ?? '-' }}
                                </td>

                                <td>
                                    {{ $data->tanggal_kehadiran->format('d F Y') }}
                                </td>

                                <td>
                                    <span class="badge bg-{{ $badge }}">
                                        {{ $status }}
                                    </span>
                                </td>

                                <td>
                                    <form
                                        action="{{ route('kehadiran.update', $data->id_kehadiran) }}"
                                        method="POST"
                                        class="d-flex gap-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select
                                            name="status_kehadiran"
                                            class="form-select form-select-sm"
                                            required
                                        >
                                            <option value="Hadir"
                                                {{ $status == 'Hadir' ? 'selected' : '' }}>
                                                Hadir
                                            </option>

                                            <option value="Sakit"
                                                {{ $status == 'Sakit' ? 'selected' : '' }}>
                                                Sakit
                                            </option>

                                            <option value="Izin"
                                                {{ $status == 'Izin' ? 'selected' : '' }}>
                                                Izin
                                            </option>

                                            <option value="Alpha"
                                                {{ $status == 'Alpha' ? 'selected' : '' }}>
                                                Alpha
                                            </option>
                                        </select>

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-primary"
                                        >
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Belum ada data kehadiran.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection
