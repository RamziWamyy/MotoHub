@extends('layouts.management')

@section('title', 'Categories | MotoHub Management')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="fw-bold mb-0">Categories</h1>

        <a href="{{ route('management.categories.create') }}"
           class="btn btn-danger">

            + Add Category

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

                        @forelse($categories as $category)

                            <tr>

                                <td>{{ $category->id }}</td>

                                <td class="fw-bold">
                                    {{ $category->name }}
                                </td>

                                <td>
                                    {{ Str::limit($category->description ?? 'No description', 100) }}
                                </td>

                                <td>

                                    <span class="badge bg-dark">
                                        {{ $category->motorcycles_count }}
                                    </span>

                                </td>

                                <td>

                                    <div class="d-flex gap-2">

                                        <a href="{{ route('management.categories.edit', $category) }}"
                                           class="btn btn-outline-primary btn-sm">

                                            Edit

                                        </a>

                                        <form method="POST"
                                              action="{{ route('management.categories.destroy', $category) }}"
                                              onsubmit="return confirm('Are you sure you want to delete this category?');">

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
                                    No categories found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $categories->links() }}

        </div>

    </div>

@endsection