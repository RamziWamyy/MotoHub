@extends('layouts.management')

@section('title', 'Motorcycle Inventory | MotoHub Management')

@section('content')

   <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="fw-bold mb-0">Motorcycle Inventory</h1>

        <a href="{{ route('management.motorcycles.create') }}"
        class="btn btn-danger">

            + Add Motorcycle

        </a>

    </div>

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
                            <th>Actions</th>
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

                                <td>

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('management.motorcycles.show', $motorcycle) }}"
                                        class="btn btn-outline-dark btn-sm">

                                            Details

                                        </a>
                                        
                                        <a href="{{ route('management.motorcycles.edit', $motorcycle) }}"
                                        class="btn btn-outline-primary btn-sm">

                                            Edit

                                        </a>

                                        <form method="POST"
                                            action="{{ route('management.motorcycles.destroy', $motorcycle) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this motorcycle? This action cannot be undone.');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-sm">

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                            </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center">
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