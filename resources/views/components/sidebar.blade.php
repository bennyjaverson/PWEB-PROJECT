{{-- <aside class="sidebar">
    <h2>POKER</h2>

    <nav>
        <a href="#">Dashboard</a>
        <a href="#">Data Karyawan</a>
        <a href="#">Divisi</a>
        <a href="#">Kehadiran</a>
        <a href="#">Program Kerja</a>
    </nav>
</aside> --}}

<aside class="sidebar-custom text-white position-fixed top-0 start-0 vh-100 p-3"
       style="width: 250px;">

    <h2 class="fw-bold mb-4">POKER</h2>

    <div class="nav flex-column">

        {{-- Menu yang dimiliki semua role --}}
        @if(auth()->user()->is_atasan)
            <a href="{{ route('dashboard.atasan') }}"
               class="nav-link text-white">
                Dashboard
            </a>
        @else
            <a href="{{ route('dashboard.karyawan') }}"
               class="nav-link text-white">
                Dashboard
            </a>
        @endif


        {{-- Menu khusus Atasan --}}
        @if(auth()->user()->is_atasan)

            <a href="{{ route('karyawan.index') }}"
               class="nav-link text-white">
                Data Karyawan
            </a>

            <a href="{{ route('divisi.index') }}"
               class="nav-link text-white {{ request()->routeIs('divisi.*') ? 'active fw-bold' : '' }}">
                Divisi
            </a>

            <a href="#"
               class="nav-link text-white">
                Kelola Kehadiran
            </a>

        @else

            <a href="#"
               class="nav-link text-white">
                Riwayat Kehadiran
            </a>

            <a href="#"
               class="nav-link text-white">
                Tugas Saya
            </a>

        @endif

        <a href="#"
           class="nav-link text-white">
            Program Kerja
        </a>

    </div>

</aside>