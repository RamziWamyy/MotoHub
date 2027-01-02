<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="{{ route('home') }}">
            MOTO<span class="text-danger">HUB</span>
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">

                    <a class="nav-link"
                    href="{{ route('motorcycles.index') }}">

                        Motorcycles

                    </a>

                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('home') }}#categories">
                        Categories
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('home') }}#featured">
                        Featured Motorcycles
                    </a>
                </li>

                <li class="nav-item">

                <a class="nav-link" href="{{ route('comparison.index') }}">

                    Compare

                    <span class="badge bg-danger">
                        {{ count(session('comparison_ids', [])) }}
                    </span>

                </a>

                

            </li>

            @if(Route::has('management.dashboard'))

                <li class="nav-item">

                    <a href="{{ route('management.dashboard') }}"
                    class="btn btn-outline-light btn-sm ms-lg-2">

                        Management

                    </a>

                </li>

            @endif

            </ul>

        </div>

    </div>

</nav>