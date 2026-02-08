<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Carbon;

test('sitemap lists homepage categories and posts', function (): void {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $post = Post::factory()->create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'published_at' => Carbon::now()->subDay(),
    ]);

    $response = $this->get(route('sitemap'));

    $response->assertSuccessful();
    $response->assertHeader('Content-Type', 'application/xml');
    $response->assertSee(route('home'), false);
    $response->assertSee(route('home', ['category' => $category->slug]), false);
    $response->assertSee(route('posts.show', $post), false);
});
