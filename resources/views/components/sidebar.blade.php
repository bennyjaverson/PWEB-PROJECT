@auth
<aside class="sidebar-custom text-white p-3">
    <h2 class="fw-bold mb-4">POKER</h2>

    <div class="nav flex-column">
        @if(auth()->user()->is_atasan)
            <a href="{{ route('dashboard.atasan') }}"
               class="nav-link text-white">
                Dashboard
            </a>

            <a href="{{ route('karyawan.index') }}"
               class="nav-link text-white">
                Data Karyawan
            </a>

            <a href="{{ route('divisi.index') }}"
               class="nav-link text-white {{ request()->routeIs('divisi.*') ? 'active fw-bold' : '' }}">
                Divisi
            </a>

            <a href="{{ route('kehadiran.kelola') }}"
               class="nav-link text-white">
                Kelola Kehadiran
            </a>

            <a href="{{ route('kontributor.index') }}"
               class="nav-link text-white">
                Kontributor
            </a>
        @else
            <a href="{{ route('dashboard.karyawan') }}"
               class="nav-link text-white">
                Dashboard
            </a>

            <a href="{{ route('kehadiran.index') }}"
               class="nav-link text-white">
                Riwayat Kehadiran
            </a>
        @endif

        <a href="{{ route('program_kerja.katalog') }}"
           class="nav-link text-white">
            Program Kerja
        </a>

        <a href="{{ route('laporan.index') }}"
           class="nav-link text-white">
            Laporan
        </a>
    </div>
</aside>
@endauth
