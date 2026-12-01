<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | POKER</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="login-body">
    <header class="login-header"><span class="login-brand">POKER</span></header>
    <main class="login-shell w-100">
        <section class="login-card p-4 p-sm-5" aria-labelledby="login-title">
            <h1 id="login-title" class="mb-4">Masuk</h1>

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" autocomplete="email" required autofocus>
                    @error('email')
                        <p class="text-danger fw-semibold small mt-2 mb-0" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
                    @error('password')
                        <p class="text-danger fw-semibold small mt-2 mb-0" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100 fw-bold">Masuk</button>
            </form>
        </section>
    </main>
    <footer class="login-footer">POKER, ruang kerja tim.</footer>
    <div class="app-status d-none" id="appStatus" role="status" aria-live="polite"></div>
    <script src="{{ asset('js/ui.js') }}" defer></script>
</body>
</html>
