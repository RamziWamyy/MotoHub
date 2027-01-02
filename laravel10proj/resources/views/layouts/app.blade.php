<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'MotoHub Malta')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="d-flex flex-column min-vh-100">

    <x-navbar />

    <main class="flex-grow-1">
        @if(session('comparison_success'))

            <div class="container mt-3">

                <div class="alert alert-success">

                    {{ session('comparison_success') }}

                </div>

            </div>

        @endif

        @if(session('comparison_error'))

            <div class="container mt-3">

                <div class="alert alert-danger">

                    {{ session('comparison_error') }}

                </div>

            </div>

        @endif

        @yield('content')

    </main>

    <x-footer />

</body>

</html>