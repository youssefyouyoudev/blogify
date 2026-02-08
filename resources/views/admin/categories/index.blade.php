@extends('layouts.app')

@section('title', 'Admin — Categories')

@section('content')
    <div class="card shadow-sm mb-3">
        <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary fw-semibold">Admin</span>
                <h1 class="h4 mb-1">Categories</h1>
                <p class="text-muted mb-0">Route model binding uses slug URLs here too.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('admin.categories.create') }}">New category</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Posts</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->slug }}</td>
                            <td>{{ $category->posts_count }}</td>
                            <td class="text-end">
                                <div class="table-actions justify-content-end">
                                    <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category? Posts will be removed as well.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body">
            {{ $categories->links() }}
        </div>
    </div>
@endsection
