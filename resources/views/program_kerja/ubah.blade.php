<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Program Kerja</title>
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
</head>
<body>
    @include('components.sidebar')

    <main class="main-content">
        <h1>Ubah Program Kerja</h1>
        <p>Sesuaikan data program kerja.</p>

        <form class="form-program-kerja" method="POST" action="{{ route('program_kerja.perbarui', $programKerja) }}">
            @csrf
            @method('PUT')

            <div class="form-grup">
                <label for="nama_program_kerja">Nama Program Kerja</label>
                <input type="text" id="nama_program_kerja" name="nama_program_kerja" value="{{ old('nama_program_kerja', $programKerja->nama_program_kerja) }}" maxlength="255" required>
                @error('nama_program_kerja')
                    <p class="pesan-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-grup">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $programKerja->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="pesan-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-dua-kolom">
                <div class="form-grup">
                    <label for="tanggal_dimulai">Tanggal Dimulai</label>
                    <input type="date" id="tanggal_dimulai" name="tanggal_dimulai" value="{{ old('tanggal_dimulai', $programKerja->tanggal_dimulai) }}" required>
                    @error('tanggal_dimulai')
                        <p class="pesan-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-grup">
                    <label for="tanggal_tenggat">Tanggal Tenggat</label>
                    <input type="date" id="tanggal_tenggat" name="tanggal_tenggat" value="{{ old('tanggal_tenggat', $programKerja->tanggal_tenggat) }}" required>
                    @error('tanggal_tenggat')
                        <p class="pesan-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-grup">
                <label for="id_penanggungjawab">Penanggung Jawab</label>
                <select id="id_penanggungjawab" name="id_penanggungjawab" required>
                    <option value="">Pilih penanggung jawab</option>
                    @forelse ($karyawans as $karyawan)
                        <option value="{{ $karyawan->id_karyawan }}" @selected(old('id_penanggungjawab', $programKerja->id_penanggungjawab) == $karyawan->id_karyawan)>
                            {{ $karyawan->akuns->nama_lengkap }}
                        </option>
                    @empty
                        <option value="" disabled>Belum ada data karyawan</option>
                    @endforelse
                </select>
                @error('id_penanggungjawab')
                    <p class="pesan-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-aksi">
                <a class="tombol-batal" href="{{ route('program_kerja.katalog') }}">Batal</a>
                <button type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </main>
</body>
</html>
