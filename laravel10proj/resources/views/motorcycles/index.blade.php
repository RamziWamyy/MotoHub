@extends('layouts.app')

@section('title', 'Motorcycles | MotoHub Malta')

@section('content')

    <section class="bg-dark text-white py-5">

        <div class="container">

            <h1 class="display-5 fw-bold">
                Our Motorcycles
            </h1>

            <p class="lead">
                Explore our collection of motorcycles.
            </p>

        </div>

    </section>

    <section class="container py-5">

        <p class="text-secondary">
            {{ count($motorcycles) }} motorcycles available in our catalogue
        </p>

        <div class="row g-4">

            @forelse($motorcycles as $motorcycle)

                <div class="col-md-6 col-lg-4">

                    <x-motorcycle-card :motorcycle="$motorcycle" />

                </div>

            @empty

                <p>No motorcycles found.</p>

            @endforelse

        </div>

    </section>

@endsection