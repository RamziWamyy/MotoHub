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

        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <div class="row g-4">

            {{-- Filter Sidebar --}}
            <aside class="col-lg-3">

                @include('motorcycles.partials.filters')

            </aside>

            {{-- Motorcycle Results --}}
            <div class="col-lg-9">

                <p class="text-secondary">

                    {{ $motorcycles->total() }} motorcycles found

                </p>

                <div class="row g-4">

                    @forelse($motorcycles as $motorcycle)

                        <div class="col-md-6 col-xl-4">

                            <x-motorcycle-card :motorcycle="$motorcycle" />

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="alert alert-info">

                                No motorcycles match your selected filters.

                            </div>

                            <a href="{{ route('motorcycles.index') }}"
                               class="btn btn-outline-dark">

                                Clear Filters

                            </a>

                        </div>

                    @endforelse

                </div>

                <div class="mt-4">

                    {{ $motorcycles->links() }}

                </div>

            </div>

        </div>

    </section>

@endsection