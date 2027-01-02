@extends('layouts.management')

@section('title', 'Test Ride Bookings')

@section('content')

    <h1 class="fw-bold mb-4">Test Ride Bookings</h1>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Motorcycle</th>
                            <th>Appointment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($bookings as $booking)

                            <tr>

                                <td>{{ $booking->id }}</td>

                                <td>
                                    {{ $booking->customer_name }}
                                </td>

                                <td>
                                    {{ $booking->motorcycle->manufacturer->name }}
                                    {{ $booking->motorcycle->name }}
                                </td>

                                <td>
                                    {{ $booking->requested_at->copy()->timezone('Europe/Malta')->format('d/m/Y H:i') }}
                                </td>

                                <td>

                                    <span class="badge
                                        @if($booking->status === 'Pending')
                                            bg-warning text-dark
                                        @elseif($booking->status === 'Confirmed')
                                            bg-primary
                                        @elseif($booking->status === 'Completed')
                                            bg-success
                                        @else
                                            bg-secondary
                                        @endif">

                                        {{ $booking->status }}

                                    </span>

                                </td>

                                <td>

                                    <a href="{{ route('management.test-ride-bookings.show', $booking) }}"
                                       class="btn btn-outline-dark btn-sm">

                                        View

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    No test ride bookings found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $bookings->links() }}

        </div>

    </div>

@endsection