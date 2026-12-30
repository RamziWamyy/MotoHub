<footer class="bg-dark text-white py-5">

    <div class="container">

        <div class="row g-4">

            <div class="col-md-6">

                <h4 class="fw-bold">
                    MOTO<span class="text-danger">HUB</span>
                </h4>

                <p class="text-white-50">
                    Discover your next motorcycle with MotoHub Malta.
                </p>

            </div>

            <div class="col-md-6">

                <h5>Quick Links</h5>

                <ul class="list-unstyled">

                    <li>
                        <a href="{{ route('home') }}"
                           class="text-white-50 text-decoration-none">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('home') }}#featured"
                           class="text-white-50 text-decoration-none">
                            Featured Motorcycles
                        </a>
                    </li>

                </ul>

            </div>

        </div>

        <hr class="border-secondary">

        <p class="text-center text-white-50 mb-0">
            &copy; {{ date('Y') }} MotoHub Malta.
            All rights reserved.
        </p>

    </div>

</footer>