@extends('layouts.management')

@section('title', 'Edit Motorcycle | MotoHub Management')

@section('content')

    <h1 class="fw-bold mb-4">Edit Motorcycle</h1>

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
                  action="{{ route('management.motorcycles.update', $motorcycle) }}">

                @csrf
                @method('PUT')

                @include('management.motorcycles.partials.form')

                <hr class="my-4">

                <button type="submit" class="btn btn-danger">
                    Update Motorcycle
                </button>

                <a href="{{ route('management.motorcycles.index') }}"
                   class="btn btn-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

@endsection