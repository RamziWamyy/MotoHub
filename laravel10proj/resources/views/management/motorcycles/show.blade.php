@extends('layouts.management')

@section('title', 'Motorcycle Details | MotoHub Management')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="fw-bold">
            {{ $motorcycle->manufacturer->name }}
            {{ $motorcycle->name }}
        </h1>

        <a href="{{ route('management.motorcycles.index') }}"
           class="btn btn-secondary">

            Back to Inventory

        </a>

    </div>

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-4">
                    <strong>Manufacturer:</strong>
                    {{ $motorcycle->manufacturer->name }}
                </div>

                <div class="col-md-4">
                    <strong>Category:</strong>
                    {{ $motorcycle->category->name }}
                </div>

                <div class="col-md-4">
                    <strong>Model Year:</strong>
                    {{ $motorcycle->model_year }}
                </div>

                <div class="col-md-4">
                    <strong>Price:</strong>
                    €{{ number_format($motorcycle->price, 2) }}
                </div>

                <div class="col-md-4">
                    <strong>Engine:</strong>
                    {{ $motorcycle->engine_cc }} cc
                </div>

                <div class="col-md-4">
                    <strong>Power:</strong>
                    {{ $motorcycle->power_kw }} kW
                </div>

                <div class="col-md-4">
                    <strong>Weight:</strong>
                    {{ $motorcycle->weight_kg }} kg
                </div>

                <div class="col-md-4">
                    <strong>Stock:</strong>
                    {{ $motorcycle->stock_quantity }}
                </div>

                <div class="col-md-4">
                    <strong>Status:</strong>
                    {{ $motorcycle->is_active ? 'Active' : 'Inactive' }}
                </div>

                <div class="col-12">
                    <strong>Description:</strong>

                    <p class="mb-0 mt-2">
                        {{ $motorcycle->description }}
                    </p>
                </div>

            </div>

            <a href="{{ route('management.motorcycles.edit', $motorcycle) }}"
               class="btn btn-outline-primary mt-3">

                Edit Motorcycle

            </a>

        </div>

    </div>

    <div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <h4 class="fw-bold mb-3">Licence Categories</h4>

        <form method="POST"
              action="{{ route('management.motorcycles.licences.update', $motorcycle) }}">

            @csrf
            @method('PUT')

            @foreach($licenceCategories as $licence)

                <div class="form-check mb-2">

                    <input type="checkbox"
                           name="licence_category_ids[]"
                           id="licence_{{ $licence->id }}"
                           value="{{ $licence->id }}"
                           class="form-check-input"
                           @checked(in_array(
                               $licence->id,
                               (array) old(
                                   'licence_category_ids',
                                   $motorcycle->licenceCategories->modelKeys()
                               )
                           ))>

                    <label class="form-check-label"
                           for="licence_{{ $licence->id }}">

                        {{ $licence->code }} - {{ $licence->name }}

                    </label>

                </div>

            @endforeach

            <button type="submit"
                    class="btn btn-danger mt-3">

                Save Licence Categories

            </button>

        </form>

    </div>

</div>

    <h3 class="fw-bold mb-3">Motorcycle Images</h3>

    <div class="row g-3 mb-4">

        @forelse($motorcycle->images as $image)

            <div class="col-md-6 col-xl-4">

                <div class="card h-100 shadow-sm">

                    <img src="{{ asset($image->path) }}"
                         alt="{{ $image->alt_text }}"
                         class="card-img-top"
                         style="height: 220px; object-fit: contain;">

                    <div class="card-body">

                        <p>{{ $image->alt_text }}</p>

                        <form method="POST"
                              action="{{ route('management.motorcycles.images.destroy', [$motorcycle, $image->id]) }}"
                              onsubmit="return confirm('Remove this image?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm">

                                Remove Image

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-info">
                    No images have been uploaded for this motorcycle.
                </div>

            </div>

        @endforelse

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <h4 class="fw-bold mb-3">Upload Image</h4>

            @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form method="POST"
                  action="{{ route('management.motorcycles.images.store', $motorcycle) }}"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label for="image" class="form-label">
                        Motorcycle Photograph
                    </label>

                    <input type="file"
                           name="image"
                           id="image"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp"
                           required>

                    <div class="form-text">
                        JPG, PNG or WebP. Maximum 2 MB.
                    </div>

                </div>

                <div class="mb-3">

                    <label for="alt_text" class="form-label">
                        Alternative Text
                    </label>

                    <input type="text"
                           name="alt_text"
                           id="alt_text"
                           class="form-control"
                           value="{{ old('alt_text') }}"
                           maxlength="150"
                           required>

                </div>

                <button type="submit" class="btn btn-danger">
                    Upload Image
                </button>

            </form>

        </div>

    </div>

@endsection