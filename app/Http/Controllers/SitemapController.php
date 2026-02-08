<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): Response
    {
        $posts = Post::query()
            ->published()
            ->latest('updated_at')
            ->get(['slug', 'updated_at', 'published_at']);

        $categories = Category::query()
            ->orderBy('slug')
            ->get(['slug', 'updated_at']);

        $urls = collect();

        $urls->push([
            'loc' => route('home'),
            'lastmod' => optional($posts->first()?->updated_at)->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0',
        ]);

        foreach ($categories as $category) {
            $urls->push([
                'loc' => route('home', ['category' => $category->slug]),
                'lastmod' => optional($category->updated_at)->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ]);
        }

        foreach ($posts as $post) {
            $urls->push([
                'loc' => route('posts.show', $post),
                'lastmod' => optional($post->updated_at ?? $post->published_at)->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ]);
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
