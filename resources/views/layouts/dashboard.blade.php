<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - PWEB PROJECT</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

    @include('components.sidebar')

    <div class="main-content">

        @include('components.navbar')

        <main>
            @yield('content')
        </main>

    </div>

</body>
</html>