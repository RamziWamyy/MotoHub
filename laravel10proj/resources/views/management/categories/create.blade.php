@extends('layouts.management')

@section('title', 'Add Category | MotoHub Management')

@section('content')

    <h1 class="fw-bold mb-4">Add Manufacturer</h1>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route('management.categories.store') }}">

                @csrf

                @include('management.categories.partials.form')

                <button type="submit" class="btn btn-danger">
                    Save Manufacturer
                </button>

                <a href="{{ route('management.categories.index') }}"
                   class="btn btn-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

@endsection