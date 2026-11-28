<h1>Halaman Kehadiran</h1>

<p>Nama: {{ $karyawan->akuns->nama_lengkap }}</p>

<h3>Riwayat Kehadiran</h3>

@forelse ($kehadirans as $kehadiran)
    <p>
        {{ $kehadiran->tanggal_kehadiran->format('d-m-Y') }}
        - {{ $kehadiran->status_kehadiran->value }}
    </p>
@empty
    <p>Belum ada riwayat kehadiran.</p>
@endforelse
