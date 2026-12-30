@props(['motorcycle'])

<div class="card h-100 shadow-sm border-0">

    <div class="card-body p-4">

        <span class="badge bg-dark mb-3">
            {{ $motorcycle['category'] }}
        </span>

        <h4 class="card-title fw-bold">
            {{ $motorcycle['name'] }}
        </h4>

        <p class="text-secondary">
            {{ $motorcycle['engine_cc'] }} cc
        </p>

        <h5 class="text-danger fw-bold">
            €{{ number_format($motorcycle['price'], 2) }}
        </h5>

        @if($motorcycle['stock'] > 0)

            <span class="badge bg-success">
                In Stock
            </span>

        @else

            <span class="badge bg-secondary">
                Out of Stock
            </span>

        @endif

    </div>

</div>