@extends('layouts.app')

@section('title', $motorcycle['name'] . ' | MotoHub Malta')

@section('content')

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

                    {{ $motorcycle['name'] }}

                </li>

            </ol>

        </nav>

        <div class="row g-5 mt-3">

            <div class="col-lg-7">

                @if($motorcycle['image'])

                    <img src="{{ asset($motorcycle['image']) }}"
                         class="img-fluid rounded"
                         alt="{{ $motorcycle['name'] }}">

                @else

                    <div class="bg-light rounded p-5 text-center">

                        <p class="text-secondary">
                            Image unavailable
                        </p>

                    </div>

                @endif

            </div>

            <div class="col-lg-5">

                <span class="badge bg-dark mb-3">
                    {{ $motorcycle['category'] }}
                </span>

                <h1 class="display-5 fw-bold">
                    {{ $motorcycle['name'] }}
                </h1>

                <h2 class="text-danger fw-bold my-4">
                    €{{ number_format($motorcycle['price'], 2) }}
                </h2>

                @if($motorcycle['stock'] > 0)

                    <span class="badge bg-success">In Stock</span>

                @else

                    <span class="badge bg-secondary">Out of Stock</span>

                @endif

                <p class="mt-4">
                    {{ $motorcycle['description'] }}
                </p>

                <hr>

                <h4>Specifications</h4>

                <table class="table">

                    <tbody>

                        <tr>
                            <th>Manufacturer</th>
                            <td>{{ $motorcycle['manufacturer'] }}</td>
                        </tr>

                        <tr>
                            <th>Category</th>
                            <td>{{ $motorcycle['category'] }}</td>
                        </tr>

                        <tr>
                            <th>Engine Capacity</th>
                            <td>{{ $motorcycle['engine_cc'] }} cc</td>
                        </tr>

                        <tr>
                            <th>Stock Quantity</th>
                            <td>{{ $motorcycle['stock'] }}</td>
                        </tr>

                    </tbody>

                </table>

                <a href="{{ route('motorcycles.index') }}"
                   class="btn btn-outline-dark">

                    Back to Motorcycles

                </a>

            </div>

        </div>

    </section>

@endsection