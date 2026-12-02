@auth
<nav class="navbar shadow-sm px-4 py-3">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold">
            @yield('menu', 'POKER')
        </span>

        <div class="d-flex align-items-center gap-3">
            @if(!auth()->user()->is_atasan)
                <form action="{{ route('kehadiran.store') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn tombol-presensi">
                        Presensi
                    </button>
                </form>
            @endif


            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    {{ auth()->user()->nama_lengkap }}
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item"
                           href="{{ route('profile.index') }}">
                            Profile
                        </a>
                    </li>

                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                    class="dropdown-item text-danger">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
@endauth
