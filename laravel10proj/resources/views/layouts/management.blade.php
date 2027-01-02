<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'MotoHub Management')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4 py-3">

        <a class="navbar-brand fw-bold"
           href="{{ route('management.dashboard') }}">

            MOTO<span class="text-danger">HUB</span>
            Management

        </a>

        <a href="{{ route('home') }}"
           class="btn btn-outline-light btn-sm">

            View Website

        </a>
    </nav>

    <div class="container-fluid">

        <div class="row">

            <aside class="col-md-3 col-lg-2 bg-dark text-white p-3">

                <div class="nav nav-pills flex-column gap-2">

                    <a href="{{ route('management.dashboard') }}"
                       class="nav-link text-white
                       {{ request()->routeIs('management.dashboard') ? 'active bg-danger' : '' }}">

                        Dashboard

                    </a>

                    <a href="{{ route('management.motorcycles.index') }}"
                       class="nav-link text-white
                       {{ request()->routeIs('management.motorcycles.*') ? 'active bg-danger' : '' }}">

                        Motorcycles

                    </a>

                    <a href="{{ route('management.manufacturers.index') }}"
                        class="nav-link text-white
                        {{ request()->routeIs('management.manufacturers.*') ? 'active bg-danger' : '' }}">

                            Manufacturers

                    </a>

                    <a href="{{ route('management.categories.index') }}"
                        class="nav-link text-white
                        {{ request()->routeIs('management.categories.*') ? 'active bg-danger' : '' }}">

                            Categories
                    </a>

                    <a href="{{ route('management.enquiries.index') }}"
                        class="nav-link text-white
                        {{ request()->routeIs('management.enquiries.*') ? 'active bg-danger' : '' }}">

                            Customer Enquiries

                    </a>

                    <a href="{{ route('management.test-ride-bookings.index') }}"
                            class="nav-link text-white
                            {{ request()->routeIs('management.test-ride-bookings.*') ? 'active bg-danger' : '' }}">

                                Test Ride Bookings
                    </a>

                </div>

            </aside>

            <main class="col-md-9 col-lg-10 p-4 min-vh-100">

                @if(session('success'))

                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>

                @endif

                @if(session('error'))

                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>

                @endif

                @yield('content')

            </main>

        </div>

    </div>

</body>

</html>