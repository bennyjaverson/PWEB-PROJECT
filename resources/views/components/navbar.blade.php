<header class="app-header">
    <div class="d-flex align-items-center gap-3 min-w-0">
        <button class="btn app-menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Buka menu utama">
            <span aria-hidden="true">Menu</span>
        </button>
        <p class="app-page-name mb-0">@yield('menu', 'Dashboard')</p>
    </div>

    @auth
        @if(!auth()->user()->is_atasan)
            <button class="btn btn-primary ms-auto" type="button" disabled>Presensi</button>
        @endif
    @endauth
</header>
