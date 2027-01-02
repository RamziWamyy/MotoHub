@extends('layouts.app')

@section('title', 'Compare Motorcycles | MotoHub Malta')

@section('content')

<section class="container py-5">

    <div class="d-flex justify-content-between
                align-items-center mb-4 flex-wrap gap-3">

        <h1 class="fw-bold mb-0">
            Compare Motorcycles
        </h1>

        @if($motorcycles->isNotEmpty())

            <form method="POST"
                  action="{{ route('comparison.clear') }}">

                @csrf
                @method('DELETE')

                <button class="btn btn-outline-danger">
                    Clear Comparison
                </button>

            </form>

        @endif

    </div>

    @if($motorcycles->isEmpty())

        <div class="alert alert-info">

            You haven't selected any motorcycles to compare.

        </div>

    @else

        <div class="table-responsive">

            <table class="table table-bordered
                          align-middle text-center">

                <thead class="table-dark">

                    <tr>

                        <th>Specification</th>

                        @foreach($motorcycles as $motorcycle)

                            <th>
                                {{ $motorcycle->manufacturer->name }}
                                {{ $motorcycle->name }}
                            </th>

                        @endforeach

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <th>Image</th>

                        @foreach($motorcycles as $motorcycle)

                            <td>

                                @if($motorcycle->images->isNotEmpty())

                                    <img src="{{ asset($motorcycle->images->first()->path) }}"
                                         alt="{{ $motorcycle->name }}"
                                         class="img-fluid"
                                         style="height: 160px; object-fit: contain;">

                                @else

                                    Image unavailable

                                @endif

                            </td>

                        @endforeach

                    </tr>

                    <tr>

                        <th>Price</th>

                        @foreach($motorcycles as $motorcycle)

                            <td class="fw-bold">

                                €{{ number_format($motorcycle->price, 2) }}

                                @if($motorcycles->count() > 1 &&
                                    $motorcycle->price == $lowestPrice)

                                    <div class="mt-1">
                                        <span class="badge bg-success">
                                            Lowest Price
                                        </span>
                                    </div>

                                @endif

                            </td>

                        @endforeach

                    </tr>

                    <tr>

                        <th>Category</th>

                        @foreach($motorcycles as $motorcycle)

                            <td>{{ $motorcycle->category->name }}</td>

                        @endforeach

                    </tr>

                    @foreach([
                        'model_year' => 'Model Year',
                        'engine_cc' => 'Engine Capacity (cc)',
                        'power_kw' => 'Power (kW)',
                        'weight_kg' => 'Weight (kg)',
                        'stock_quantity' => 'Stock Quantity'
                    ] as $field => $label)

                        <tr>

                            <th>{{ $label }}</th>

                            @foreach($motorcycles as $motorcycle)

                                <td>{{ $motorcycle->{$field} }}</td>

                            @endforeach

                        </tr>

                    @endforeach

                    <tr>

                        <th>Power-to-Weight Ratio</th>

                        @foreach($motorcycles as $motorcycle)

                            <td>

                                @if($motorcycle->weight_kg > 0)

                                    {{ number_format(
                                        $motorcycle->power_kw /
                                        $motorcycle->weight_kg,
                                        3
                                    ) }} kW/kg

                                @else

                                    Not available

                                @endif

                            </td>

                        @endforeach

                    </tr>

                    <tr>

                        <th>Licence Categories</th>

                        @foreach($motorcycles as $motorcycle)

                            <td>

                                @forelse($motorcycle->licenceCategories as $licence)

                                    <span class="badge bg-dark">
                                        {{ $licence->code }}
                                    </span>

                                @empty

                                    Not specified

                                @endforelse

                            </td>

                        @endforeach

                    </tr>

                    <tr>

                        <th>Actions</th>

                        @foreach($motorcycles as $motorcycle)

                            <td>

                                <a href="{{ route('motorcycles.show', $motorcycle->slug) }}"
                                   class="btn btn-dark btn-sm mb-2">

                                    View Details

                                </a>

                                <form method="POST"
                                      action="{{ route('comparison.destroy', $motorcycle->id) }}">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-outline-danger btn-sm">

                                        Remove

                                    </button>

                                </form>

                            </td>

                        @endforeach

                    </tr>

                </tbody>

            </table>

        </div>

    @endif

    <a href="{{ route('motorcycles.index') }}"
       class="btn btn-secondary mt-3">

        Back to Motorcycles

    </a>

</section>

@endsection