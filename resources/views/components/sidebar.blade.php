@auth
<aside class="sidebar_container" aria-label="Sidebar sistem monitoring">
    <div class="sidebar_top">
        <header class="brand_header">
            <p class="brand_title">Sistem Monitoring</p>
            <p class="brand_subtitle">Monitoring &amp; Presensi</p>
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

                @if (auth()->user()->is_atasan)
                    <li><span class="nav_link" aria-disabled="true">Kelola Program Kerja</span></li>
                @endif

                <li><a class="nav_link" href="{{ route('program_kerja.katalog') }}" aria-current="page">Katalog Program Kerja</a></li>

                @if (!auth()->user()->is_atasan)
                    <li><span class="nav_link" aria-disabled="true">Progres Tugas</span></li>
                @endif

                <li><span class="nav_link" aria-disabled="true">Presensi</span></li>

                @if (auth()->user()->is_atasan)
                    <li><span class="nav_link" aria-disabled="true">Akun dan Anggota</span></li>
                    <li><span class="nav_link" aria-disabled="true">Divisi</span></li>
                    <li><span class="nav_link" aria-disabled="true">Laporan dan Rekapitulasi</span></li>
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
