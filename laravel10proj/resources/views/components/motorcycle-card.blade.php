@props(['motorcycle'])

@php
    $mainImage = $motorcycle->images->first();
@endphp

<div class="card h-100 shadow-sm border-0">

    @if($mainImage)

        <img src="{{ asset($mainImage->path) }}"
             class="card-img-top motorcycle-image"
             alt="{{ $mainImage->alt_text ?? $motorcycle->name }}">

    @else

        <div class="motorcycle-placeholder bg-light d-flex
                    align-items-center justify-content-center">

            <span class="text-secondary">
                Image unavailable
            </span>

        </div>

    @endif

    <div class="card-body d-flex flex-column p-4">

        <div class="mb-3">

            <span class="badge bg-dark">
                {{ $motorcycle->category->name }}
            </span>

        </div>

        <h4 class="fw-bold">
            {{ $motorcycle->manufacturer->name }}
            {{ $motorcycle->name }}
        </h4>

        <p class="text-secondary">
            {{ $motorcycle->engine_cc }} cc
        </p>

        <h5 class="text-danger fw-bold">
            €{{ number_format($motorcycle->price, 2) }}
        </h5>

        <div class="mb-4">

            @if($motorcycle->stock_quantity > 0)

                <span class="badge bg-success">
                    In Stock
                </span>

            @else

                <span class="badge bg-secondary">
                    Out of Stock
                </span>

            @endif

        </div>

        <a href="{{ route('motorcycles.show', $motorcycle->slug) }}"
           class="btn btn-outline-dark mt-auto">

            View Details

        </a>

        <div class="mt-2">

            @include('motorcycles.partials.compare-button')

        </div>

    </div>

</div>