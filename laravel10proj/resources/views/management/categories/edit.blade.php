@extends('layouts.management')

@section('title', 'Edit Category | MotoHub Management')

@section('content')

    <h1 class="fw-bold mb-4">Edit Category</h1>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route('management.categories.update', $category) }}">

                @csrf
                @method('PUT')

                @include('management.categories.partials.form')

                <button type="submit" class="btn btn-danger">
                    Update Category
                </button>

                <a href="{{ route('management.categories.index') }}"
                   class="btn btn-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

@endsection