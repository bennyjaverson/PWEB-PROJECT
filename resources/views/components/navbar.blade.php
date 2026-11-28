
<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4 py-3">
    <div class="container-fluid">

        <span class="navbar-brand fw-bold">
            @yield('menu')
        </span>

        <div class="d-flex align-items-center gap-3">

            @auth
                @if(!auth()->user()->is_atasan)
                    <a href="#"
                       class="btn btn-primary">
                        Presensi
                    </a>
                @endif
            @endauth

            <div class="dropdown">
                <button
                    class="btn btn-light dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown"
                >
                    {{ Auth::user()->nama_lengkap }}
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <button
                            class="dropdown-item text-danger"
                            type="submit"
                        >
                            Profile
                        </button>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            
                            <button
                            class="dropdown-item text-danger"
                            type="submit"
                            >
                            Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</nav>
