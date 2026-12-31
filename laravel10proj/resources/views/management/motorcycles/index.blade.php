@extends('layouts.management')

@section('title', 'Motorcycle Inventory | MotoHub Management')

@section('content')

    <h1 class="fw-bold mb-4">Motorcycle Inventory</h1>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Motorcycle</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Featured</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($motorcycles as $motorcycle)

                            <tr>

                                <td>{{ $motorcycle->id }}</td>

                                <td>
                                    {{ $motorcycle->manufacturer->name }}
                                    {{ $motorcycle->name }}
                                </td>

                                <td>
                                    {{ $motorcycle->category->name }}
                                </td>

                                <td>
                                    €{{ number_format($motorcycle->price, 2) }}
                                </td>

                                <td>
                                    {{ $motorcycle->stock_quantity }}
                                </td>

                                <td>

                                    @if($motorcycle->is_featured)

                                        <span class="badge bg-warning text-dark">
                                            Yes
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            No
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if($motorcycle->is_active)

                                        <span class="badge bg-success">
                                            Active
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            Inactive
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center">
                                    No motorcycles found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $motorcycles->links() }}

        </div>

    </div>

@endsection