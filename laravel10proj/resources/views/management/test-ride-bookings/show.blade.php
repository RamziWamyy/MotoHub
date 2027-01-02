@extends('layouts.management')

@section('title', 'Test Ride Booking Details')

@section('content')

    <h1 class="fw-bold mb-4">
        Test Ride Booking #{{ $booking->id }}
    </h1>

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <p>
                <strong>Customer:</strong>
                {{ $booking->customer_name }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $booking->email }}
            </p>

            <p>
                <strong>Phone:</strong>
                {{ $booking->phone }}
            </p>

            <p>
                <strong>Motorcycle:</strong>
                {{ $booking->motorcycle->manufacturer->name }}
                {{ $booking->motorcycle->name }}
            </p>

            <p>
                <strong>Appointment:</strong>
                {{ $booking->requested_at->copy()->timezone('Europe/Malta')->format('d/m/Y H:i') }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ $booking->status }}
            </p>

        </div>

    </div>

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <h5 class="fw-bold">Update Booking Status</h5>

            <form method="POST"
                  action="{{ route('management.test-ride-bookings.status.update', $booking) }}">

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
                                @selected(old('status', $booking->status) === $status)>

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

    <a href="{{ route('management.test-ride-bookings.index') }}"
       class="btn btn-secondary">

        Back to Test Ride Bookings

    </a>

@endsection