@extends('layouts.app')

@section('title', 'Admin — Posts')

@section('content')
    <div class="card shadow-sm mb-3">
        <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary fw-semibold">Admin</span>
                <h1 class="h4 mb-1">Posts</h1>
                <p class="text-muted mb-0">Manage posts with slug-based URLs and category relations.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('admin.posts.create') }}">New post</a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Published</p>
                    <h2 class="h4 mb-0">{{ $stats['published'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Drafts</p>
                    <h2 class="h4 mb-0">{{ $stats['drafts'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Views</p>
                    <h2 class="h4 mb-0">{{ number_format($stats['views']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Likes</p>
                    <h2 class="h4 mb-0">{{ number_format($stats['likes']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Comments</p>
                    <h2 class="h4 mb-0">{{ number_format($stats['comments']) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Engagement</th>
                        <th>Published</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($posts as $post)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-3 overflow-hidden bg-light" style="width:48px; height:48px;">
                                        @if($post->image_url)
                                            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center text-muted h-100">—</div>
                                        @endif
                                    </div>
                                    <div>
                                        <a class="fw-semibold" href="{{ route('admin.posts.edit', $post) }}">{{ $post->title }}</a>
                                        <div class="text-muted small">{{ $post->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $post->category?->name ?? '—' }}</td>
                            <td>
                                @if($post->published_at)
                                    <span class="badge bg-success-subtle text-success">Published</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                @endif
                            </td>
                            <td class="text-muted">
                                <div class="d-flex gap-2 flex-wrap">
                                    <span>👁️ {{ $post->views_count }}</span>
                                    <span>❤️ {{ $post->likes_count }}</span>
                                    <span>💬 {{ $post->comments_count }}</span>
                                </div>
                            </td>
                            <td>{{ $post->published_at ? $post->published_at->format('M d, Y H:i') : 'Draft' }}</td>
                            <td class="text-end">
                                <div class="table-actions justify-content-end">
                                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('posts.show', $post) }}" target="_blank">View</a>
                                    <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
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
            {{ $posts->withQueryString()->links('components.pagination') }}
        </div>
    </div>
@endsection
