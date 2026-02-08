<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = min(max($request->integer('per_page', 15), 1), 50);

        $posts = Post::with(['category', 'author'])
            ->latest('created_at')
            ->paginate($perPage)
            ->withQueryString();

        $stats = [
            'published' => Post::published()->count(),
            'drafts' => Post::whereNull('published_at')->count(),
            'views' => Post::sum('views_count'),
            'likes' => Post::sum('likes_count'),
            'comments' => Post::sum('comments_count'),
        ];

        return view('admin.posts.index', compact('posts', 'stats'));
    }

    public function create(): View
    {
        return view('admin.posts.create', [
            'post' => new Post(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()?->id ?? User::query()->value('id');

        if ($data['published_at'] ?? null) {
            $data['published_at'] = Carbon::parse($data['published_at']);
        }

        $post = Post::create($data);

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('status', 'Post created.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()?->id ?? $post->user_id;

        if ($data['published_at'] ?? null) {
            $data['published_at'] = Carbon::parse($data['published_at']);
        }

        $post->update($data);

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('status', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Post deleted.');
    }

}
