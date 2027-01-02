@extends('layouts.management')

@section('title', 'Enquiry Details')

@section('content')

    <h1 class="fw-bold mb-4">
        Enquiry #{{ $enquiry->id }}
    </h1>

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <p>
                <strong>Customer:</strong>
                {{ $enquiry->customer_name }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $enquiry->email }}
            </p>

            <p>
                <strong>Phone:</strong>
                {{ $enquiry->phone ?? 'Not provided' }}
            </p>

            <p>
                <strong>Motorcycle:</strong>
                {{ $enquiry->motorcycle->manufacturer->name }}
                {{ $enquiry->motorcycle->name }}
            </p>

            <p>
                <strong>Submitted:</strong>
                {{ $enquiry->created_at->format('d/m/Y H:i') }}
            </p>

            <hr>

            <h5>Customer Message</h5>

            <p class="text-break" style="white-space: pre-wrap;">{{ $enquiry->message }}</p>

        </div>

    </div>

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <h5 class="fw-bold">Update Status</h5>

            <form method="POST"
                  action="{{ route('management.enquiries.status.update', $enquiry) }}">

                @csrf
                @method('PATCH')

                <div class="mb-3">

                    <label for="status" class="form-label">
                        Status
                    </label>

                    <select name="status"
                            id="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required>

                        @foreach($statuses as $status)

                            <option value="{{ $status }}"
                                @selected(old('status', $enquiry->status) === $status)>

                                {{ $status }}

                            </option>

                        @endforeach

                    </select>

                    @error('status')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

                <button type="submit" class="btn btn-danger">
                    Update Status
                </button>

            </form>

        </div>

    </div>

    <a href="{{ route('management.enquiries.index') }}"
       class="btn btn-secondary">

        Back to Enquiries

    </a>

@endsection