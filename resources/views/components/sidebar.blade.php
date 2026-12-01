@auth
<aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="appSidebar" aria-labelledby="appSidebarLabel">
    <div class="offcanvas-header d-lg-none">
        <a href="{{ auth()->user()->is_atasan ? route('dashboard.atasan') : route('dashboard.karyawan') }}" class="app-brand" id="appSidebarLabel">POKER</a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Tutup menu"></button>
    </div>

    <div class="app-sidebar__inner">
        <a href="{{ auth()->user()->is_atasan ? route('dashboard.atasan') : route('dashboard.karyawan') }}" class="app-brand d-none d-lg-inline-block">POKER</a>
        <nav class="nav flex-column app-nav" aria-label="Menu utama">
            <a href="{{ auth()->user()->is_atasan ? route('dashboard.atasan') : route('dashboard.karyawan') }}" class="nav-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}" @if(request()->routeIs('dashboard.*')) aria-current="page" @endif>Dashboard</a>

            @if(auth()->user()->is_atasan)
                <a href="{{ route('karyawan.index') }}" class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">Data karyawan</a>
            @endif

            <a href="{{ route('program_kerja.katalog') }}" class="nav-link {{ request()->routeIs('program_kerja.*') ? 'active' : '' }}">Program kerja</a>
            <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">Laporan</a>
        </nav>

        <div class="app-sidebar__footer">
            <a href="{{ route('profile.index') }}" class="app-profile-link flex-column align-items-start {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <p class="mb-0 fw-bold">{{ auth()->user()->nama_lengkap }}</p>
                <p class="mb-0 small">{{ auth()->user()->is_atasan ? 'Pimpinan' : 'Anggota' }}</p>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-link app-profile-link w-100 text-start" type="submit">Logout</button>
            </form>
        </div>
    </div>
</aside>
@endauth
