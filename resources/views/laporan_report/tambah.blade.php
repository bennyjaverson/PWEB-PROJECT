@extends('layouts.dashboard')

@section('title', 'Tambah Laporan')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <h1>Tambah laporan</h1>
    <p>Isi persentase total terbaru, bukan tambahan persentase. Laporan menyimpan tanggal dan pelapor, bukan riwayat nilai progres.</p>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <p>Periksa kembali isian laporan.</p>
            <ul class="mb-0">
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($programKerjas->isEmpty())
        <p>Belum ada program kerja yang dapat dilaporkan. Hubungi atasan untuk penugasan.</p>
    @else
        <form action="{{ route('laporan.simpan') }}" method="POST" class="form-program-kerja">
            @csrf
            <div class="form-grup">
                <label for="id_program_kerja">Program kerja</label>
                <select id="id_program_kerja" name="id_program_kerja" required>
                    <option value="">Pilih program kerja</option>
                    @foreach ($programKerjas as $programKerja)
                        <option value="{{ $programKerja->id_program_kerja }}" @selected(old('id_program_kerja', request('id_program_kerja')) == $programKerja->id_program_kerja)>{{ $programKerja->nama_program_kerja }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-dua-kolom">
                <div class="form-grup">
                    <label for="tanggal_progres">Tanggal progres</label>
                    <input id="tanggal_progres" name="tanggal_progres" type="date" value="{{ old('tanggal_progres', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div class="form-grup">
                    <label for="nilai_progres">Progres total (%)</label>
                    <input id="nilai_progres" name="nilai_progres" type="number" min="0" max="100" step="0.01" value="{{ old('nilai_progres') }}" required>
                </div>
            </div>
            <div class="form-aksi">
                <button type="submit">Simpan laporan</button>
                <a class="tombol-batal" href="{{ route('laporan_report.laporan_report') }}">Batal</a>
            </div>
        </form>
    @endif
@endsection
