
@extends('layouts.layout')

@section('title', 'Kehadiran')
@section('menu','Riwayat Kehadiran')
@section('content')

<div class="container-fluid py-4">

    {{-- Judul halaman
    <div class="mb-4">
        <h3 class="fw-bold">Riwayat Kehadiran</h3>
        <p class="text-muted">
            Lihat riwayat dan status kehadiranmu.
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

    @if(session('error'))
        <div class="alert alert-warning alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Riwayat Kehadiran --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Riwayat Kehadiran</h5>
        </div>

        <div class="card-body">

            <p class="text-muted">
                <strong>{{ $riwayat->count() }} Data</strong>
            </p>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Kehadiran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($riwayat as $index => $data)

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
                                    {{ $data->tanggal_kehadiran->format('d-m-Y') }}
                                </td>

                                <td>
                                    <span class="badge bg-{{ $badge }}">
                                        {{ $status }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3"
                                    class="text-center text-muted py-4">
                                    Belum ada riwayat kehadiran.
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
