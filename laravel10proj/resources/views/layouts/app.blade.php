<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'MotoHub Malta')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold"
               href="{{ route('home') }}">
                MOTO<span class="text-danger">HUB</span>
            </a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-4">
        <p class="mb-0">
            &copy; {{ date('Y') }} MotoHub Malta.
            All rights reserved.
        </p>
    </footer>

</body>
</html>