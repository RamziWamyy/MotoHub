@extends('layouts.management')

@section('title', 'Manufacturers | MotoHub Management')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="fw-bold mb-0">Manufacturers</h1>

        <a href="{{ route('management.manufacturers.create') }}"
           class="btn btn-danger">

            + Add Manufacturer

        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Motorcycles</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($manufacturers as $manufacturer)

                            <tr>

                                <td>{{ $manufacturer->id }}</td>

                                <td class="fw-bold">
                                    {{ $manufacturer->name }}
                                </td>

                                <td>
                                    {{ Str::limit($manufacturer->description ?? 'No description', 100) }}
                                </td>

                                <td>

                                    <span class="badge bg-dark">
                                        {{ $manufacturer->motorcycles_count }}
                                    </span>

                                </td>

                                <td>

                                    <div class="d-flex gap-2">

                                        <a href="{{ route('management.manufacturers.edit', $manufacturer) }}"
                                           class="btn btn-outline-primary btn-sm">

                                            Edit

                                        </a>

                                        <form method="POST"
                                              action="{{ route('management.manufacturers.destroy', $manufacturer) }}"
                                              onsubmit="return confirm('Are you sure you want to delete this manufacturer?');">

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

                                <td colspan="5" class="text-center">
                                    No manufacturers found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $manufacturers->links() }}

        </div>

    </div>

@endsection