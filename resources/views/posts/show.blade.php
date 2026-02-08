@extends('layouts.public')

@section('title', $post->title)

@push('meta')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post->title,
            'description' => $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags((string) $post->body), 160),
            'image' => $post->image_url ?? (config('app.meta_image') ?: asset('images/icon.png')),
            'datePublished' => optional($post->published_at)->toAtomString(),
            'dateModified' => optional($post->updated_at)->toAtomString(),
            'author' => [
                '@type' => 'Person',
                'name' => $post->author?->name ?? 'Unknown Author',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name', 'Blogify'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => config('app.meta_image') ?: asset('images/icon.png'),
                ],
            ],
            'mainEntityOfPage' => route('posts.show', $post),
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
@endpush

@section('content')
    <div class="hero-banner mb-4 p-4 p-lg-5" @if($post->image_url) style="background-image:linear-gradient(135deg, rgba(0,21,66,0.35), rgba(50,64,179,0.35)), url('{{ $post->image_url }}'); background-size:cover; background-position:center;" @endif>
        <div class="text-white">
            <p class="mb-2 fw-semibold">{{ $post->category?->name ?? 'Featured' }}</p>
            <h2 class="fw-bold display-6">{{ $post->title }}</h2>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="article-card p-4 p-lg-5">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                        <span class="fw-bold text-secondary">{{ strtoupper(substr($post->author?->name ?? 'A', 0, 1)) }}</span>
                    </div>
                    <div class="ms-3">
                        <div class="fw-semibold">{{ $post->author?->name ?? 'Unknown Author' }}</div>
                        <div class="meta-text">{{ optional($post->published_at)->format('F d, Y') ?? 'Draft' }}</div>
                    </div>
                    <span class="badge bg-primary-subtle text-primary ms-auto">{{ $post->category?->name ?? 'Uncategorized' }}</span>
                </div>

                <div id="engagement" class="d-flex flex-wrap align-items-center gap-3 mb-4">
                    <div class="d-flex align-items-center gap-2 meta-text">
                        <i class="fa-regular fa-eye text-primary"></i>
                        <span>{{ number_format($post->views_count) }} views</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 meta-text">
                        <i class="fa-regular fa-comment text-primary"></i>
                        <span>{{ $post->comments_count }} comments</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 meta-text">
                        <i class="fa-regular fa-heart text-danger"></i>
                        <span>{{ $post->likes_count }} likes</span>
                    </div>
                    <div class="ms-auto">
                        @auth
                            <form method="POST" action="{{ route('posts.likes.toggle', $post) }}" class="d-inline">
                                @csrf
                                <button class="btn {{ $likedByUser ? 'btn-danger' : 'btn-outline-primary' }} btn-sm" type="submit">
                                    <i class="fa{{ $likedByUser ? 's' : 'r' }} fa-heart me-1"></i>
                                    {{ $likedByUser ? 'Unlike' : 'Like' }}
                                </button>
                            </form>
                        @else
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}">Sign in to like</a>
                        @endauth
                    </div>
                </div>

                @if ($post->excerpt)
                    <p class="lead">{{ $post->excerpt }}</p>
                @endif

                <div class="mt-3">
                    {!! nl2br(e($post->body)) !!}
                </div>
            </div>

            <div id="comments" class="article-card p-4 p-lg-5 mt-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <p class="meta-text mb-1">Discussion</p>
                        <h4 class="fw-bold mb-0">Join the conversation</h4>
                    </div>
                    <span class="badge bg-light text-primary">{{ $post->comments_count }} comments</span>
                </div>

                @auth
                    <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="mb-4">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="body">Add a comment</label>
                            <textarea id="body" name="body" rows="3" class="form-control @error('body') is-invalid @enderror" placeholder="Share your thoughts..." required>{{ old('body') }}</textarea>
                            @error('body')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-primary" type="submit">Post comment</button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-light border d-flex align-items-center gap-2" role="alert">
                        <i class="fa-regular fa-user-circle text-primary"></i>
                        <div>
                            <div class="fw-semibold mb-1">Want to comment?</div>
                            <a class="text-primary fw-semibold" href="{{ route('login') }}">Sign in</a> or <a class="text-primary fw-semibold" href="{{ route('register') }}">create an account</a> to join the discussion.
                        </div>
                    </div>
                @endauth

                <div class="d-grid gap-3">
                    @forelse ($comments as $comment)
                        <div class="p-3 border rounded-3 bg-white shadow-sm">
                            <div class="d-flex align-items-start gap-3">
                                <div class="rounded-circle bg-light text-primary fw-bold d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                                    {{ strtoupper(substr($comment->author?->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-semibold">{{ $comment->author?->name ?? 'User' }}</span>
                                        <span class="meta-text">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="mb-0" style="white-space: pre-line;">{{ $comment->body }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-secondary" role="alert">Be the first to comment.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card p-4 mb-3">
                <h5 class="fw-bold mb-2">Subscribe</h5>
                <p class="meta-text">Sign up for updates.</p>
                <form class="mt-3">
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Enter email">
                    </div>
                    <button class="btn btn-primary w-100" type="button">Subscribe</button>
                </form>
            </div>

            <div class="sidebar-card p-4">
                <h5 class="fw-bold mb-3">Popular Posts</h5>
                <ul class="list-unstyled mb-0">
                    @forelse ($popularPosts as $popular)
                        <li class="mb-3">
                            <a class="fw-semibold" href="{{ route('posts.show', $popular) }}">{{ $popular->title }}</a>
                            <div class="meta-text">{{ optional($popular->published_at)->format('M d, Y') }}</div>
                        </li>
                    @empty
                        <li class="meta-text">No other posts yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
