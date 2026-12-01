<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POKER') | POKER</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @stack('styles')
</head>
<body class="app-body">
    <a class="skip-link" href="#main-content">Langsung ke konten</a>

    @auth
        @include('components.sidebar')

        <div class="app-main-shell">
            @include('components.navbar')

            <main class="app-content container-fluid" id="main-content" tabindex="-1">
                @yield('content')
            </main>

            <footer class="app-footer">POKER</footer>
        </div>
    @else
        <main class="container py-5" id="main-content" tabindex="-1">
            @yield('content')
        </main>
    @endauth

    <div class="app-status d-none" id="appStatus" role="status" aria-live="polite"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/ui.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
