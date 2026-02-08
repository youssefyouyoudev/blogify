@extends('layouts.public')

@section('title', 'Blogify — Posts')

@section('content')
    @php
        $collection = $posts->getCollection();
        $hero = $collection->first();
        $secondary = $collection->slice(1, 3);
        $worldNews = $collection->slice(4, 5);
        $reviews = $collection->slice(9, 6);
        $gadgets = $collection->slice(15, 4);
        $laptops = $collection->slice(19, 4);
        $latest = $collection->take(5);
        $popular = $collection->take(3);
    @endphp

    <style>
        .news-hero-card { min-height: 320px; border-radius: 18px; overflow: hidden; position: relative; background: linear-gradient(135deg, rgba(50, 68, 178, 0.7), rgba(92, 77, 250, 0.7)); box-shadow: 0 20px 60px rgba(18, 35, 65, 0.16); }
        .news-hero-card img { width: 100%; height: 100%; object-fit: cover; position: absolute; inset: 0; opacity: 0.35; }
        .news-hero-card .inner { position: relative; color: #fff; padding: 1.8rem; }
        .mini-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 10px 30px rgba(18, 35, 65, 0.08); }
        .mini-card img { border-radius: 12px 12px 0 0; height: 120px; object-fit: cover; width: 100%; }
        .mini-card .body { padding: 0.85rem; }
        .badge-pill { border-radius: 999px; background: rgba(50, 68, 178, 0.1); color: #3244b2; font-weight: 700; padding: 0.35rem 0.75rem; font-size: 0.85rem; }
        .news-section-title { font-weight: 800; color: #2b2f6c; margin-bottom: 0.75rem; letter-spacing: 0.01em; }
        .news-subtitle { color: #6c757d; font-weight: 600; }
        .news-list-card { border-radius: 14px; background: #fff; border: 1px solid #e5e7eb; box-shadow: 0 12px 40px rgba(18, 35, 65, 0.12); padding: 1rem; }
        .news-list-card .thumb { width: 110px; height: 80px; background: #dfe6f5; border-radius: 10px; overflow: hidden; }
        .news-list-card img { width: 100%; height: 100%; object-fit: cover; }
        .divider-title { font-size: 0.9rem; letter-spacing: 0.08em; text-transform: uppercase; color: #6c757d; margin: 0; }
        .follow-card .btn { width: 100%; justify-content: start; gap: 0.65rem; }
        .hot-strip { background: #f5f0ff; border: 1px solid #e0def5; border-radius: 12px; padding: 0.75rem 1rem; display: flex; gap: 0.75rem; align-items: center; }
        .dot { width: 10px; height: 10px; border-radius: 50%; background: #e63b7a; display: inline-block; }
    </style>

    <div class="row g-4 mb-3 align-items-stretch">
        <div class="col-xl-7">
            @if($hero)
                <div class="news-hero-card">
                    @if($hero->image_url)
                        <img src="{{ $hero->image_url }}" alt="{{ $hero->title }}">
                    @endif
                    <div class="inner">
                        <span class="badge-pill mb-3 d-inline-block">{{ $hero->category?->name ?? 'Featured' }}</span>
                        <h1 class="fw-bold h3 mb-2">{{ $hero->title }}</h1>
                        <div class="meta-text">{{ optional($hero->published_at)->format('M d, Y') ?? 'Draft' }} • {{ $hero->author?->name ?? 'Unknown' }}</div>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-xl-5">
            <div class="row g-3">
                @foreach ($secondary as $item)
                    <div class="col-sm-6">
                        <article class="mini-card h-100">
                            <div class="thumb">
                                <img src="{{ $item->image_url ?? asset('images/icon.png') }}" alt="{{ $item->title }}">
                            </div>
                            <div class="body">
                                <div class="news-subtitle mb-1">{{ $item->category?->name ?? 'News' }}</div>
                                <h6 class="fw-bold mb-1"><a href="{{ route('posts.show', $item) }}">{{ \Illuminate\Support\Str::limit($item->title, 60) }}</a></h6>
                                <div class="meta-text">{{ optional($item->published_at)->format('M d, Y') ?? 'Draft' }}</div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card mb-4" style="padding:1rem;">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="badge-pill muted">Browse by category</span>
            <a class="badge-pill {{ ! $activeCategory ? 'text-white' : '' }}" style="{{ ! $activeCategory ? 'background:#3244b2; color:#fff;' : '' }}" href="{{ route('home') }}">All</a>
            @foreach($categories as $category)
                <a class="badge-pill" style="{{ $activeCategory === $category->slug ? 'background:#3244b2; color:#fff;' : '' }}" href="{{ route('home', ['category' => $category->slug]) }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="hot-strip mb-4">
        <span class="dot"></span>
        <div class="fw-bold text-primary">Hot News</div>
        <div class="flex-grow-1 text-truncate">{{ $hero?->title ?? 'Latest updates from Blogify' }}</div>
        <a class="text-decoration-none fw-semibold text-primary" href="#">View all</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="divider-title">World News</div>
                    <h3 class="news-section-title mb-0">Latest Stories</h3>
                </div>
                <a class="text-decoration-none fw-semibold text-primary" href="#">View all</a>
            </div>
            <div class="row g-3 align-items-stretch">
                @foreach ($worldNews as $item)
                    <div class="col-md-6">
                        <div class="news-list-card h-100 d-flex gap-3">
                            <div class="thumb">
                                <img src="{{ $item->image_url ?? asset('images/icon.png') }}" alt="{{ $item->title }}">
                            </div>
                            <div class="flex-grow-1">
                                <div class="news-subtitle">{{ $item->category?->name ?? 'News' }}</div>
                                <h6 class="fw-bold mb-1"><a href="{{ route('posts.show', $item) }}">{{ \Illuminate\Support\Str::limit($item->title, 70) }}</a></h6>
                                <div class="meta-text">{{ optional($item->published_at)->format('M d, Y') ?? 'Draft' }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 mb-2 d-flex justify-content-between align-items-center">
                <div>
                    <div class="divider-title">Reviews</div>
                    <h3 class="news-section-title mb-0">Latest Reviews</h3>
                </div>
                <a class="text-decoration-none fw-semibold text-primary" href="#">View all</a>
            </div>
            <div class="row g-3">
                @forelse ($reviews as $item)
                    <div class="col-md-6 col-lg-4">
                        <article class="mini-card h-100">
                            <div class="thumb">
                                <img src="{{ $item->image_url ?? asset('images/icon.png') }}" alt="{{ $item->title }}">
                            </div>
                            <div class="body">
                                <div class="meta-text mb-1">{{ optional($item->published_at)->format('M d, Y') ?? 'Draft' }}</div>
                                <h6 class="fw-bold mb-1"><a href="{{ route('posts.show', $item) }}">{{ \Illuminate\Support\Str::limit($item->title, 60) }}</a></h6>
                                <div class="news-subtitle">{{ $item->category?->name ?? 'Review' }}</div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="news-list-card text-center">No reviews yet.</div>
                    </div>
                @endforelse
            </div>

            <div class="row g-3 mt-4">
                <div class="col-lg-6">
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="divider-title">Gadgets</div>
                            <h4 class="news-section-title mb-0">Top Gadgets</h4>
                        </div>
                    </div>
                    <div class="row g-3">
                        @foreach ($gadgets as $item)
                            <div class="col-12">
                                <div class="news-list-card d-flex gap-3 align-items-center">
                                    <div class="thumb" style="width: 90px; height: 70px;">
                                        <img src="{{ $item->image_url ?? asset('images/icon.png') }}" alt="{{ $item->title }}">
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="news-subtitle">{{ $item->category?->name ?? 'Gadget' }}</div>
                                        <h6 class="fw-bold mb-1"><a href="{{ route('posts.show', $item) }}">{{ \Illuminate\Support\Str::limit($item->title, 60) }}</a></h6>
                                        <div class="meta-text">{{ optional($item->published_at)->format('M d, Y') ?? 'Draft' }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="divider-title">Laptops</div>
                            <h4 class="news-section-title mb-0">Laptop Picks</h4>
                        </div>
                    </div>
                    <div class="row g-3">
                        @foreach ($laptops as $item)
                            <div class="col-12">
                                <div class="news-list-card d-flex gap-3 align-items-center">
                                    <div class="thumb" style="width: 90px; height: 70px;">
                                        <img src="{{ $item->image_url ?? asset('images/icon.png') }}" alt="{{ $item->title }}">
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="news-subtitle">{{ $item->category?->name ?? 'Laptop' }}</div>
                                        <h6 class="fw-bold mb-1"><a href="{{ route('posts.show', $item) }}">{{ \Illuminate\Support\Str::limit($item->title, 60) }}</a></h6>
                                        <div class="meta-text">{{ optional($item->published_at)->format('M d, Y') ?? 'Draft' }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-4">
                {{ $posts->links('pagination::bootstrap-5') }}
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card p-4 mb-3 follow-card">
                <h5 class="fw-bold mb-3">Follow Us</h5>
                <div class="d-grid gap-2">
                    <a class="btn btn-outline-primary" href="#"><i class="fa-brands fa-facebook-f"></i> 25.7k</a>
                    <a class="btn btn-outline-dark" href="#"><i class="fa-brands fa-twitter"></i> 33.9k</a>
                    <a class="btn btn-outline-danger" href="#"><i class="fa-brands fa-youtube"></i> 65.4k</a>
                    <a class="btn btn-outline-secondary" href="#"><i class="fa-brands fa-instagram"></i> 23.9k</a>
                </div>
            </div>

            <div class="sidebar-card p-4 mb-3">
                <h5 class="fw-bold mb-3">Popular Articles</h5>
                <div class="d-grid gap-3">
                    @foreach ($popular as $item)
                        <article class="mini-card">
                            <div class="thumb">
                                <img src="{{ $item->image_url ?? asset('images/icon.png') }}" alt="{{ $item->title }}">
                            </div>
                            <div class="body">
                                <div class="news-subtitle">{{ $item->category?->name ?? 'Popular' }}</div>
                                <h6 class="fw-bold mb-1"><a href="{{ route('posts.show', $item) }}">{{ \Illuminate\Support\Str::limit($item->title, 70) }}</a></h6>
                                <div class="meta-text">{{ optional($item->published_at)->format('M d, Y') ?? 'Draft' }}</div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="sidebar-card p-4 mb-3">
                <h5 class="fw-bold mb-2">Stay Informed</h5>
                <p class="meta-text">Subscribe to our mailing list for updates.</p>
                <form class="mt-3">
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Enter email">
                    </div>
                    <button class="btn btn-primary w-100" type="button">Subscribe</button>
                </form>
            </div>

            <div class="sidebar-card p-4">
                <h5 class="fw-bold mb-3">Latest Posts</h5>
                <div class="d-grid gap-3">
                    @foreach ($latest as $item)
                        <div class="news-list-card d-flex gap-3 align-items-center p-0 border-0 shadow-0" style="box-shadow:none;">
                            <div class="thumb" style="width: 70px; height: 60px;">
                                <img src="{{ $item->image_url ?? asset('images/icon.png') }}" alt="{{ $item->title }}">
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1"><a href="{{ route('posts.show', $item) }}">{{ \Illuminate\Support\Str::limit($item->title, 60) }}</a></h6>
                                <div class="meta-text">{{ optional($item->published_at)->format('M d, Y') ?? 'Draft' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-3">
        <div class="col-12">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="divider-title">Latest News</div>
                    <h3 class="news-section-title mb-0">More Stories</h3>
                </div>
                <a class="text-decoration-none fw-semibold text-primary" href="#">View all</a>
            </div>
        </div>
        @foreach ($collection as $item)
            <div class="col-lg-4 col-md-6">
                <article class="mini-card h-100">
                    <div class="thumb" style="height: 160px;">
                        <img src="{{ $item->image_url ?? asset('images/icon.png') }}" alt="{{ $item->title }}">
                    </div>
                    <div class="body">
                        <div class="news-subtitle">{{ $item->category?->name ?? 'News' }}</div>
                        <h6 class="fw-bold mb-1"><a href="{{ route('posts.show', $item) }}">{{ \Illuminate\Support\Str::limit($item->title, 80) }}</a></h6>
                        <div class="meta-text">{{ optional($item->published_at)->format('M d, Y') ?? 'Draft' }}</div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
@endsection
