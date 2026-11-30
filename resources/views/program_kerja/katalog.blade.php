<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Katalog Program Kerja</title>
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/program_kerja.css') }}">
</head>
<body>
    @include('components.sidebar')

    <main class="main-content">
        @if (session('sukses'))
            <p role="status">{{ session('sukses') }}</p>
        @endif

        <section class="program-kerja-header">
            <div>
                <h1>Katalog Program Kerja</h1>
                <p>
                    {{ auth()->user()->is_atasan
                        ? 'Daftar seluruh program kerja.'
                        : 'Daftar program kerja yang menjadi tanggung jawab atau tugas Anda.' }}
                </p>
            </div>
            <div class="program-kerja-aksi">
                <p class="program-kerja-jumlah">{{ $programKerjas->count() }} program kerja</p>

                @if (auth()->user()->is_atasan)
                    <a class="tombol-tambah-program-kerja" href="{{ route('program_kerja.tambah') }}">
                        + Tambah Program Kerja
                    </a>
                @endif
            </div>
        </section>

        <section class="program-kerja-list" aria-label="Daftar program kerja">
            @forelse ($programKerjas as $programKerja)
                <article class="program-kerja-card">
                    <div class="program-kerja-card-header">
                        <h2>{{ $programKerja->nama_program_kerja }}</h2>
                        <span class="status-progres">{{ $programKerja->status_progres->value }}</span>
                    </div>

                    <p class="program-kerja-deskripsi">{{ $programKerja->deskripsi }}</p>

                    <dl class="program-kerja-info">
                        <div>
                            <dt>Penanggung jawab</dt>
                            <dd>{{ $programKerja->penanggungjawab->akuns->nama_lengkap }}</dd>
                        </div>

                        @if (!auth()->user()->is_atasan)
                            <div>
                                <dt>Peran Anda</dt>
                                <dd>{{ $programKerja->id_penanggungjawab === $karyawan->id_karyawan ? 'Penanggung Jawab' : 'Anggota' }}</dd>
                            </div>
                        @endif

                        <div>
                            <dt>Anggota</dt>
                            <dd>{{ $programKerja->kontributors->count() }} orang</dd>
                        </div>

                        <div>
                            <dt>Tenggat</dt>
                            <dd>{{ $programKerja->tanggal_tenggat }}</dd>
                        </div>
                    </dl>

                    <div class="program-kerja-progres">
                        <div class="program-kerja-progres-teks">
                            <span>Progres</span>
                            <strong>{{ $programKerja->progres }}%</strong>
                        </div>
                        <div class="program-kerja-progress-bar" aria-label="Progres {{ $programKerja->progres }} persen">
                            <span style="width: {{ $programKerja->progres }}%"></span>
                        </div>
                    </div>
                    @if ($karyawan && ($programKerja->id_penanggungjawab === $karyawan->id_karyawan || $programKerja->kontributors->contains('id_karyawan', $karyawan->id_karyawan)))
                        <div class="form-aksi">
                            <a class="tombol-batal" href="{{ route('laporan.tambah', ['id_program_kerja' => $programKerja->id_program_kerja]) }}">Tambah progres</a>
                        </div>
                    @endif
                    @if (auth()->user()->is_atasan)
                        <div class="form-aksi">
                            <a class="tombol-batal" href="{{ route('program_kerja.ubah', $programKerja) }}">Ubah</a>
                        </div>
                    @endif
                </article>
            @empty
                <p class="program-kerja-kosong">
                    Belum ada program kerja{{ auth()->user()->is_atasan ? '.' : ' yang ditugaskan kepada Anda.' }}
                </p>
            @endforelse
        </section>
    </main>
</body>
</html>
