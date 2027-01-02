@extends('layouts.app')

@section('title', $motorcycle->manufacturer->name . ' ' . $motorcycle->name . ' | MotoHub Malta')

@section('content')

    @php
        $mainImage = $motorcycle->images->first();
    @endphp

    <section class="container py-5">

        <nav aria-label="breadcrumb">

            <ol class="breadcrumb">

                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('motorcycles.index') }}">
                        Motorcycles
                    </a>
                </li>

                <li class="breadcrumb-item active">
                    {{ $motorcycle->manufacturer->name }}
                    {{ $motorcycle->name }}
                </li>

            </ol>

        </nav>

        <div class="row g-5 mt-3">
            
            <div class="col-lg-7">

                @if($mainImage)

                    <img src="{{ asset($mainImage->path) }}"
                         class="img-fluid rounded w-100"
                         alt="{{ $mainImage->alt_text ?? $motorcycle->name }}">

                @else

                    <div class="bg-light rounded p-5 text-center">
                        Image unavailable
                    </div>

                @endif

                <div class="row g-3 mt-3">

                    @foreach($motorcycle->images->skip(1) as $image)

                        <div class="col-4">

                            <img src="{{ asset($image->path) }}"
                                 class="img-fluid rounded"
                                 alt="{{ $image->alt_text ?? $motorcycle->name }}">

                        </div>

                    @endforeach

                </div>

            </div>

            <div class="col-lg-5">

                <span class="badge bg-dark mb-3">
                    {{ $motorcycle->category->name }}
                </span>

                <h1 class="display-5 fw-bold">

                    {{ $motorcycle->manufacturer->name }}
                    {{ $motorcycle->name }}

                </h1>

                <h2 class="text-danger fw-bold my-4">

                    €{{ number_format($motorcycle->price, 2) }}

                </h2>

                @if($motorcycle->stock_quantity > 0)

                    <span class="badge bg-success">In Stock</span>

                @else

                    <span class="badge bg-secondary">Out of Stock</span>

                @endif

                <p class="mt-4">
                    {{ $motorcycle->description }}
                </p>

                <hr>

                <h4>Specifications</h4>

                <table class="table">

                    <tbody>

                        <tr>
                            <th>Manufacturer</th>
                            <td>{{ $motorcycle->manufacturer->name }}</td>
                        </tr>

                        <tr>
                            <th>Category</th>
                            <td>{{ $motorcycle->category->name }}</td>
                        </tr>

                        <tr>
                            <th>Model Year</th>
                            <td>{{ $motorcycle->model_year }}</td>
                        </tr>

                        <tr>
                            <th>Engine Capacity</th>
                            <td>{{ $motorcycle->engine_cc }} cc</td>
                        </tr>

                        <tr>
                            <th>Power</th>
                            <td>{{ $motorcycle->power_kw }} kW</td>
                        </tr>

                        <tr>
                            <th>Weight</th>
                            <td>{{ $motorcycle->weight_kg }} kg</td>
                        </tr>

                        <tr>
                            <th>Stock Quantity</th>
                            <td>{{ $motorcycle->stock_quantity }}</td>
                        </tr>

                        <tr>

                            <th>Licence Categories (Demo)</th>

                            <td>

                                @forelse($motorcycle->licenceCategories as $licence)

                                    <span class="badge bg-dark">
                                        {{ $licence->code }}
                                    </span>

                                @empty

                                    Not specified

                                @endforelse

                            </td>

                        </tr>

                    </tbody>

                </table>

                @include('motorcycles.partials.enquiry-form')
                
                @include('motorcycles.partials.booking-form')

                <a href="{{ route('motorcycles.index') }}"
                   class="btn btn-outline-dark">

                    Back to Motorcycles

                </a>

            </div>

        </div>

    </section>

@endsection