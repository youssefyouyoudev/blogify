<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategory = $request->query('category');

        $posts = Post::query()
            ->with(['category', 'author'])
            ->published()
            ->when($request->query('category'), function ($query, string $slug) {
                $query->whereHas('category', fn ($relation) => $relation->where('slug', $slug));
            })
            ->latest('published_at')
            ->paginate(20)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $activeCategoryName = $categories->firstWhere('slug', $activeCategory)?->name;

        $canonicalParams = array_filter(['category' => $activeCategory]);
        $canonical = route('home', $canonicalParams);

        if ($posts->currentPage() > 1) {
            $canonical .= (str_contains($canonical, '?') ? '&' : '?').'page='.$posts->currentPage();
        }

        return view('posts.index', [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'seo' => [
                'title' => $activeCategoryName
                    ? $activeCategoryName.' Articles | '.config('app.name', 'Blogify')
                    : 'Latest Posts | '.config('app.name', 'Blogify'),
                'description' => $activeCategoryName
                    ? 'Recent stories in '.$activeCategoryName.' from '.config('app.name', 'Blogify').'.'
                    : config('app.description'),
                'canonical' => $canonical,
            ],
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->published_at && $post->published_at->isPast(), 404);

        $post->incrementViews();

        $likedByUser = auth()->check()
            ? $post->likes()->where('user_id', auth()->id())->exists()
            : false;

        $description = $post->excerpt ?: Str::limit(strip_tags((string) $post->body), 160);

        return view('posts.show', [
            'post' => $post->load(['category', 'author']),
            'popularPosts' => Post::query()
                ->with(['category'])
                ->published()
                ->where('id', '!=', $post->id)
                ->latest('published_at')
                ->take(4)
                ->get(),
            'likedByUser' => $likedByUser,
            'comments' => $post->comments()->with(['author'])->latest()->approved()->get(),
            'seo' => [
                'title' => $post->title.' | '.config('app.name', 'Blogify'),
                'description' => $description,
                'canonical' => route('posts.show', $post),
                'image' => $post->image_url ?? (config('app.meta_image') ?: asset('images/icon.png')),
                'type' => 'article',
            ],
        ]);
    }
}
