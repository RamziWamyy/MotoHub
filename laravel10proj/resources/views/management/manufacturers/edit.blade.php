@extends('layouts.management')

@section('title', 'Edit Manufacturer | MotoHub Management')

@section('content')

    <h1 class="fw-bold mb-4">Edit Manufacturer</h1>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route('management.manufacturers.update', $manufacturer) }}">

                @csrf
                @method('PUT')

                @include('management.manufacturers.partials.form')

                <button type="submit" class="btn btn-danger">
                    Update Manufacturer
                </button>

                <a href="{{ route('management.manufacturers.index') }}"
                   class="btn btn-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

@endsection