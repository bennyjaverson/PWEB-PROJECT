@auth
<link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
<aside class="sidebar_container" aria-label="Sidebar sistem monitoring">
    <div class="sidebar_top">
        <header class="brand_header">
            <h1 class="brand_title">Poker</h1>
            <p class="brand_subtitle">Monitoring & Presensi</p>
        </header>
        <nav aria-label="Menu utama">
            <ul class="nav_list">
                <li>
                    @if (auth()->user()->is_atasan)
                        <a class="nav_link" href="{{ route('dashboard.atasan') }}" aria-current="page">Dashboard</a>
                    @else
                        <a class="nav_link" href="{{ route('dashboard.karyawan') }}" aria-current="page">Dashboard</a>
                    @endif
                </li>

                <li><a class="nav_link" href="{{ route('program_kerja.katalog') }}" aria-current="page">Katalog Program Kerja</a></li>

                @if (!auth()->user()->is_atasan)
                    <li><span class="nav_link" aria-disabled="true">Progres Tugas</span></li>
                @endif

                <li><span class="nav_link" aria-disabled="true">Presensi</span></li>

                @if (auth()->user()->is_atasan)
                    <li><span class="nav_link" aria-current="page">Akun dan Anggota</span></li>
                    <li><span class="nav_link" aria-current="page">Divisi</span></li>
                    <li><a class="nav_link" href="{{ route('laporan_report.laporan_report') }}">Laporan dan Rekapitulasi</a></li>
                @endif
            </ul>
        </nav>
    </div>
    <div class="sidebar_bottom">
        <div class="user_profile">
            <div class="user_info">
                <p class="user_name">{{ auth()->user()->nama_lengkap }}</p>
                <p class="user_role">
                    @if (auth()->user()->is_atasan)
                        Pimpinan
                    @else
                        Anggota
                    @endif
                </p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout_button">Keluar</button>
        </form>
    </div>
</aside>
@endauth
