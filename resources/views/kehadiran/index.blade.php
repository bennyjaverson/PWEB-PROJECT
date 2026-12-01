
@extends('layouts.dashboard')

@section('title', 'Kehadiran')

@section('content')

<div class="container-fluid py-4">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h3 class="fw-bold">Kehadiran</h3>
        <p class="text-muted">
            Lakukan presensi dan lihat riwayat kehadiranmu.
        </p>
    </div>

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

    {{-- Presensi Hari Ini --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Presensi Hari Ini</h5>

            <p class="text-muted mb-1">Tanggal</p>

            <h6 class="mb-4">
                {{ now()->format('d-m-Y') }}
            </h6>

            <p class="text-muted mb-2">Status Presensi</p>

            @if($presensiHariIni)

                @php
                    $status = $presensiHariIni->status_kehadiran->value;

                    $badge = match($status) {
                        'Hadir' => 'success',
                        'Sakit' => 'warning',
                        'Izin' => 'info',
                        'Alpha' => 'danger',
                        default => 'secondary',
                    };
                @endphp

                <h5>
                    <span class="badge bg-{{ $badge }}">
                        {{ $status }}
                    </span>
                </h5>

                <div class="alert alert-success mt-3 mb-0">
                    Kamu sudah melakukan presensi hari ini.
                </div>

            @else

                <span class="badge bg-secondary mb-3">
                    Belum Presensi
                </span>

                <p class="text-muted">
                    Kamu belum melakukan presensi hari ini.
                </p>

                <form action="{{ route('kehadiran.store') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-primary">
                        Presensi Sekarang
                    </button>
                </form>

            @endif

        </div>
    </div>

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
