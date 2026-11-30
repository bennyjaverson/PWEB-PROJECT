
@extends('layouts.dashboard')

@section('title', 'Data Karyawan')
@section('menu', 'Data Karyawan')

@section('content')

<div class="container-fluid p-4">

    <h3 class="fw-bold mb-4">Data Karyawan</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Nama Lengkap</th>
                            <th>NIK</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Divisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($akuns as $akun)
                            <tr>
                                <td>{{ $akun->nama_lengkap }}</td>

                                <td>
                                    {{ $akun->karyawans?->NIK ?? '-' }}
                                </td>

                                <td>{{ $akun->email }}</td>

                                <td>{{ $akun->noHP }}</td>

                                <td>
                                    {{ $akun->karyawans?->divisis?->nama_divisi ?? '-' }}
                                </td>

                                <td>
                                    @if($akun->is_atasan)
                                        <span class="badge bg-primary">
                                            Atasan
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Karyawan
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('karyawan.edit', $akun->id_akun) }}"
                                       class="btn btn-sm btn-warning">
                                        Ubah
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada data akun.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $akuns->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('karyawan.create') }}"
           class="btn btn-primary">
            + Tambah Data Akun
        </a>
    </div>

</div>

@endsection
