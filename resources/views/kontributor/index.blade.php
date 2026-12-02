
@extends('layouts.layout')

@section('title', 'Kelola Kontributor')
@section('menu','Kontributor')
@section('content')

<div class="container-fluid py-4">

    {{-- Judul halaman --}}
    {{-- <div class="mb-4">
        <h3 class="fw-bold">Kelola Kontributor</h3>
        <p class="text-muted">
            Kelola anggota yang terlibat dalam setiap program kerja.
        </p>
    </div> --}}

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Notifikasi error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Form tambah kontributor --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Tambah Kontributor</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('kontributor.store') }}"
                  method="POST">

                @csrf

                <div class="row g-3">

                    {{-- Pilih karyawan --}}
                    <div class="col-md-5">

                        <label class="form-label fw-semibold">
                            Nama Anggota
                        </label>

                        <select name="id_karyawan"
                                class="form-select"
                                required>

                            <option value="">
                                Pilih anggota
                            </option>

                            @foreach($karyawans as $karyawan)

                                <option
                                    value="{{ $karyawan->id_karyawan }}"
                                    {{ old('id_karyawan') == $karyawan->id_karyawan ? 'selected' : '' }}
                                >
                                    {{ $karyawan->akuns?->nama_lengkap ?? 'Nama tidak diketahui' }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Pilih program kerja --}}
                    <div class="col-md-5">

                        <label class="form-label fw-semibold">
                            Program Kerja
                        </label>

                        <select name="id_program_kerja"
                                class="form-select"
                                required>

                            <option value="">
                                Pilih program kerja
                            </option>

                            @foreach($programKerjas as $program)

                                <option
                                    value="{{ $program->id_program_kerja }}"
                                    {{ old('id_program_kerja') == $program->id_program_kerja ? 'selected' : '' }}
                                >
                                    {{ $program->nama_program_kerja }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Tombol tambah --}}
                    <div class="col-md-2 d-flex align-items-end">

                        <button type="submit"
                                class="btn btn-primary w-100">

                            Tambah

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Daftar kontributor --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                Daftar Kontributor
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>No.</th>
                            <th>Nama Anggota</th>
                            <th>Divisi</th>
                            <th>Program Kerja</th>
                            <th>Status Progres</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($kontributors as $index => $data)

                            @php
                                $status = $data->program_kerjas?->status_progres?->value ?? 'Belum';

                                $badge = match($status) {
                                    'Selesai' => 'success',
                                    'Sedang' => 'primary',
                                    'Belum' => 'secondary',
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
                                    {{ $data->program_kerjas?->nama_program_kerja ?? 'Tidak diketahui' }}
                                </td>

                                <td>
                                    <span class="badge bg-{{ $badge }}">
                                        {{ $status }}
                                    </span>
                                </td>

                                <td>

                                    <form
                                        action="{{ route('kontributor.destroy', $data->id_kontributor) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kontributor ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">

                                            Hapus

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">

                                    Belum ada data kontributor.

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
