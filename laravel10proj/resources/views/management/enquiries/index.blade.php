@extends('layouts.management')

@section('title', 'Customer Enquiries')

@section('content')

    <h1 class="fw-bold mb-4">Customer Enquiries</h1>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Motorcycle</th>
                            <th>Email</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($enquiries as $enquiry)

                            <tr>

                                <td>{{ $enquiry->id }}</td>

                                <td>{{ $enquiry->customer_name }}</td>

                                <td>
                                    {{ $enquiry->motorcycle->manufacturer->name }}
                                    {{ $enquiry->motorcycle->name }}
                                </td>

                                <td>{{ $enquiry->email }}</td>

                                <td>
                                    {{ $enquiry->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <span class="badge
                                        @if($enquiry->status === 'Pending')
                                            bg-warning text-dark
                                        @elseif($enquiry->status === 'Contacted')
                                            bg-info text-dark
                                        @else
                                            bg-success
                                        @endif">

                                        {{ $enquiry->status }}

                                    </span>
                                </td>

                                <td>

                                    <a href="{{ route('management.enquiries.show', $enquiry) }}"
                                       class="btn btn-outline-dark btn-sm">

                                        View

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center">
                                    No customer enquiries found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $enquiries->links() }}

        </div>

    </div>

@endsection