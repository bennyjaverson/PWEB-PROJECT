@auth
<aside class="sidebar-custom text-white position-fixed top-0 start-0 vh-100 p-3" style="width: 250px;">
    <h2 class="fw-bold mb-4">POKER</h2>

    <nav class="nav flex-column" aria-label="Menu utama">
        @if(auth()->user()->is_atasan)
            <a href="{{ route('dashboard.atasan') }}" class="nav-link text-white">Dashboard</a>
        @else
            <a href="{{ route('dashboard.karyawan') }}" class="nav-link text-white">Dashboard</a>
        @endif

        @if(auth()->user()->is_atasan)
            <a href="{{ route('karyawan.index') }}" class="nav-link text-white">Data Karyawan</a>
            <a href="#" class="nav-link text-white">Divisi</a>
            <a href="#" class="nav-link text-white">Kelola Kehadiran</a>
        @else
            <a href="#" class="nav-link text-white">Riwayat Kehadiran</a>
            <a href="#" class="nav-link text-white">Tugas Saya</a>
        @endif

        <a href="{{ route('program_kerja.katalog') }}" class="nav-link text-white">Program Kerja</a>
        <a href="{{ route('laporan.index') }}" class="nav-link text-white">Laporan dan Rekapitulasi</a>
    </nav>
</aside>
@endauth
