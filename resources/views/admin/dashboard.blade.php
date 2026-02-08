@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="card shadow-sm mb-3">
        <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary fw-semibold">Newsroom</span>
                <h1 class="h4 mb-1">Dashboard</h1>
                <p class="text-muted mb-0">Monitor posts, drafts, and categories in one glance.</p>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn-outline-secondary" type="submit">Logout</button>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Published</p>
                    <h2 class="h4 mb-0">{{ $publishedCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Drafts</p>
                    <h2 class="h4 mb-0">{{ $draftCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Categories</p>
                    <h2 class="h4 mb-0">{{ $categoryCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Views</p>
                    <h2 class="h4 mb-0">{{ number_format($totalViews) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Likes</p>
                    <h2 class="h4 mb-0">{{ number_format($totalLikes) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Comments</p>
                    <h2 class="h4 mb-0">{{ number_format($totalComments) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h3 class="h5">Traffic & publishing cadence</h3>
            <canvas id="postsChart" height="120"></canvas>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="h5">Latest posts</h3>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Published</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestPosts as $post)
                            <tr>
                                <td><a href="{{ route('admin.posts.edit', $post) }}">{{ $post->title }}</a></td>
                                <td>{{ $post->category?->name ?? '—' }}</td>
                                <td>{{ $post->published_at?->format('M d, Y') ?? 'Draft' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('postsChart');
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [
                    {
                        label: 'Published',
                        data: [12, 15, 9, 18, 21, 13, 17],
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.12)',
                        tension: 0.35,
                        fill: true,
                    },
                    {
                        label: 'Drafts',
                        data: [5, 7, 6, 8, 9, 5, 4],
                        borderColor: '#6c757d',
                        backgroundColor: 'rgba(108, 117, 125, 0.12)',
                        tension: 0.35,
                        fill: true,
                    }
                ]
            },
            options: {
                plugins: { legend: { display: true } },
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>
@endsection
