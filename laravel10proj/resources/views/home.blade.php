@extends('layouts.app')

@section('title', 'Home | MotoHub Malta')

@section('content')

    {{-- Hero Section --}}
    <section class="bg-dark text-white py-5">

        <div class="container py-5">

            <h1 class="display-3 fw-bold">
                Find Your Next Ride.
            </h1>

            <p class="lead">
                Discover performance, freedom and adventure.
            </p>

            <a href="#featured" class="btn btn-danger btn-lg">
                Explore Motorcycles
            </a>

        </div>

    </section>

    {{-- Categories Section --}}
    <section id="categories" class="container py-5">

        <h2 class="fw-bold mb-4">
            Explore by Category
        </h2>

        <div class="row g-3">

            @foreach($categories as $category)

                <div class="col-6 col-lg-3">

                    <a href="{{ route('motorcycles.index', ['category' => $category->slug]) }}"
                    class="card text-center shadow-sm text-decoration-none text-dark h-100">

                        <div class="card-body py-4">

                            <h5 class="mb-0">
                                {{ $category->name }}
                            </h5>

                        </div>

                    </a>

                </div>

            @endforeach

        </div>

    </section>

    {{-- Featured Motorcycles Section --}}
    <section id="featured" class="bg-light py-5">

        <div class="container">

            <h2 class="fw-bold mb-4">
                Featured Motorcycles
            </h2>

            <div class="row g-4">

                @forelse($featuredMotorcycles as $motorcycle)

                    <div class="col-md-6 col-lg-4">

                        <x-motorcycle-card
                            :motorcycle="$motorcycle"
                        />

                    </div>

                @empty

                    <p>No featured motorcycles available.</p>

                @endforelse

            </div>

        </div>

    </section>

@endsection