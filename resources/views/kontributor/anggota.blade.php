
@extends('layouts.dashboard')

@section('title', 'Program Saya')

@section('content')

<div class="container-fluid py-4">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h3 class="fw-bold">Program Kerja Saya</h3>
        <p class="text-muted">
            Lihat program kerja yang kamu ikuti dan perbarui progres pengerjaannya.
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
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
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

    {{-- Daftar program kerja --}}
    <div class="row g-4">

        @forelse($kontributors as $data)

            @php
                $program = $data->program_kerjas;
                $status = $program->status_progres->value;

                $badge = match($status) {
                    'Selesai' => 'success',
                    'Sedang' => 'primary',
                    'Belum' => 'secondary',
                    default => 'secondary',
                };
            @endphp

            <div class="col-12">

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        {{-- Informasi program --}}
                        <div class="d-flex justify-content-between
                            align-items-start flex-wrap gap-3 mb-3">

                            <div>
                                <h5 class="fw-bold mb-2">
                                    {{ $program->nama_program_kerja }}
                                </h5>

                                <span class="badge bg-{{ $badge }}">
                                    {{ $status }}
                                </span>
                            </div>

                        </div>

                        <p class="text-muted">
                            {{ $program->deskripsi ?? 'Tidak ada deskripsi program.' }}
                        </p>

                        <hr>

                        {{-- Detail program --}}
                        <div class="row g-3 mb-3">

                            <div class="col-md-4">
                                <small class="text-muted">
                                    Penanggung Jawab
                                </small>

                                <div class="fw-semibold">
                                    {{ $program->penanggungjawab?->akuns?->nama_lengkap ?? '-' }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <small class="text-muted">
                                    Tanggal Dimulai
                                </small>

                                <div class="fw-semibold">
                                    {{ $program->tanggal_dimulai?->format('d F Y') ?? '-' }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <small class="text-muted">
                                    Tenggat Waktu
                                </small>

                                <div class="fw-semibold">
                                    {{ $program->tanggal_tenggat?->format('d F Y') ?? '-' }}
                                </div>
                            </div>

                        </div>

                        <hr>

                        {{-- Form update progres --}}
                        <h6 class="fw-bold mb-3">
                            Perbarui Progres
                        </h6>

                        <form
                            action="{{ route('kontributor.updateProgres', $data->id_kontributor) }}"
                            method="POST"
                            class="row g-2 align-items-end"
                        >

                            @csrf
                            @method('PATCH')

                            <div class="col-md-9">

                                <label class="form-label">
                                    Status Progres
                                </label>

                                <select
                                    name="status_progres"
                                    class="form-select"
                                    required
                                >

                                    <option value="Belum"
                                        {{ $status == 'Belum' ? 'selected' : '' }}>
                                        Belum
                                    </option>

                                    <option value="Sedang"
                                        {{ $status == 'Sedang' ? 'selected' : '' }}>
                                        Sedang
                                    </option>

                                    <option value="Selesai"
                                        {{ $status == 'Selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>

                                </select>

                            </div>

                            <div class="col-md-3">

                                <button
                                    type="submit"
                                    class="btn btn-primary w-100"
                                >
                                    Simpan Progres
                                </button>

                            </div>

                        </form>

                        {{-- Riwayat progres --}}
                        <hr>

                        <h6 class="fw-bold mb-3">
                            Riwayat Pembaruan Progres
                        </h6>

                        @if($data->laporans->count() > 0)

                            <ul class="list-group list-group-flush">

                                @foreach($data->laporans->sortByDesc('tanggal_progres') as $laporan)

                                    <li class="list-group-item px-0">
                                        <div class="d-flex justify-content-between
                                            align-items-center">

                                            <span>
                                                <i class="text-success">
                                                    ●
                                                </i>
                                                Progres diperbarui
                                            </span>

                                            <small class="text-muted">
                                                {{ $laporan->tanggal_progres->format('d F Y') }}
                                            </small>

                                        </div>
                                    </li>

                                @endforeach

                            </ul>

                        @else

                            <p class="text-muted mb-0">
                                Belum ada riwayat pembaruan progres.
                            </p>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">

                        <h5 class="fw-bold">
                            Belum Ada Program Kerja
                        </h5>

                        <p class="text-muted mb-0">
                            Saat ini kamu belum ditambahkan sebagai kontributor
                            pada program kerja mana pun.
                        </p>

                    </div>
                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection
