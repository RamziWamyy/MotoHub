@extends('layouts.management')

@section('title', 'Dashboard | MotoHub Management')

@section('content')

    <h1 class="fw-bold mb-4">Dashboard</h1>

    <div class="row g-4">

        <div class="col-md-6 col-xl-4">

            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h6 class="text-muted">Total Motorcycles</h6>

                    <h2 class="fw-bold">
                        {{ $totalMotorcycles }}
                    </h2>

                </div>
            </div>

        </div>

        <div class="col-md-6 col-xl-4">

            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h6 class="text-muted">Active Motorcycles</h6>

                    <h2 class="fw-bold text-success">
                        {{ $activeMotorcycles }}
                    </h2>

                </div>
            </div>

        </div>

        <div class="col-md-6 col-xl-4">

            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h6 class="text-muted">Out of Stock</h6>

                    <h2 class="fw-bold text-danger">
                        {{ $outOfStockMotorcycles }}
                    </h2>

                </div>
            </div>

        </div>

        <div class="col-md-6 col-xl-4">

            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h6 class="text-muted">Manufacturers</h6>

                    <h2 class="fw-bold">
                        {{ $totalManufacturers }}
                    </h2>

                </div>
            </div>

        </div>

        <div class="col-md-6 col-xl-4">

            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h6 class="text-muted">Categories</h6>

                    <h2 class="fw-bold">
                        {{ $totalCategories }}
                    </h2>

                </div>
            </div>

        </div>

        <div class="col-md-6 col-xl-4">

            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h6 class="text-muted">Customer Enquiries</h6>

                    <h2 class="fw-bold">
                        {{ $totalEnquiries }}
                    </h2>

                </div>
            </div>

        </div>

        <div class="col-md-6 col-xl-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Test Ride Bookings
                    </h6>

                    <h2 class="fw-bold">
                        {{ $totalBookings }}
                    </h2>

                </div>

            </div>

        </div>

    <div class="col-md-6 col-xl-4">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <h6 class="text-muted">
                    Pending Test Ride Bookings
                </h6>

                <h2 class="fw-bold text-warning">
                    {{ $pendingBookings }}
                </h2>

            </div>

        </div>

    </div>

    </div>

@endsection