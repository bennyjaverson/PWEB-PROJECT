<header class="navbar">
    <h3>@yield('menu')</h3>
    
    <div class="user-info">
        <button type="button" class="btn btn-primary">Presensi</button>
        {{ Auth::user()->nama_lengkap }}
    </div>
</header>