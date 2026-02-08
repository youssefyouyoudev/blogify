<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $publishedCount = Post::published()->count();
        $draftCount = Post::whereNull('published_at')->count();
        $categoryCount = Category::count();
        $totalViews = Post::sum('views_count');
        $totalLikes = Post::sum('likes_count');
        $totalComments = Post::sum('comments_count');
        $latestPosts = Post::with('category')->latest('published_at')->limit(5)->get();

        return view('admin.dashboard', [
            'publishedCount' => $publishedCount,
            'draftCount' => $draftCount,
            'categoryCount' => $categoryCount,
            'totalViews' => $totalViews,
            'totalLikes' => $totalLikes,
            'totalComments' => $totalComments,
            'latestPosts' => $latestPosts,
        ]);
    }
}
