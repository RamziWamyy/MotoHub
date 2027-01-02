@extends('layouts.management')

@section('title', 'Add Motorcycle | MotoHub Management')

@section('content')

    <h1 class="fw-bold mb-4">Add Motorcycle</h1>

    @if($errors->any())

        <div class="alert alert-danger">

            <strong>Please correct the following errors:</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route('management.motorcycles.store') }}" 
                  enctype="multipart/form-data">

                @csrf

                @include('management.motorcycles.partials.form')

                <hr class="my-4">

                <h4 class="fw-bold mb-3">Motorcycle Image (Optional)</h4>

                <div class="mb-3">

                    <label for="image" class="form-label">
                        Motorcycle Photograph
                    </label>

                    <input type="file"
                        name="image"
                        id="image"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp">

                    <div class="form-text">
                        JPG, PNG or WebP. Maximum 2 MB.
                    </div>

                </div>

                <div class="mb-3">

                    <label for="alt_text" class="form-label">
                        Image Alternative Text
                    </label>

                    <input type="text"
                        name="alt_text"
                        id="alt_text"
                        class="form-control"
                        value="{{ old('alt_text') }}"
                        maxlength="150">

                </div>

                <button type="submit" class="btn btn-danger">
                    Save Motorcycle
                </button>

                <a href="{{ route('management.motorcycles.index') }}"
                   class="btn btn-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

@endsection