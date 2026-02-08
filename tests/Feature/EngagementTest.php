<?php

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('allows authenticated users to add comments and updates counters', function (): void {
    $user = User::factory()->create();
    $post = Post::factory()->published()->create();

    $response = $this->actingAs($user)->post(route('posts.comments.store', $post), [
        'body' => 'This was a helpful read.',
    ]);

    $response->assertRedirect(route('posts.show', $post).'#comments');
    $this->assertDatabaseHas('comments', [
        'post_id' => $post->id,
        'user_id' => $user->id,
        'body' => 'This was a helpful read.',
    ]);

    expect($post->fresh()->comments_count)->toBe(1);
});

it('toggles likes and syncs the like counter', function (): void {
    $user = User::factory()->create();
    $post = Post::factory()->published()->create();

    $this->actingAs($user)->post(route('posts.likes.toggle', $post))->assertRedirect();
    expect($post->fresh()->likes_count)->toBe(1);
    $this->assertDatabaseHas('likes', [
        'post_id' => $post->id,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)->post(route('posts.likes.toggle', $post))->assertRedirect();
    expect($post->fresh()->likes_count)->toBe(0);
    $this->assertDatabaseMissing('likes', [
        'post_id' => $post->id,
        'user_id' => $user->id,
    ]);
});

it('increments view count when a post is read', function (): void {
    $post = Post::factory()->published()->create();

    $this->get(route('posts.show', $post))->assertSuccessful();

    expect($post->fresh()->views_count)->toBe(1);
});

it('updates the user profile with website and bio', function (): void {
    $user = User::factory()->create([
        'name' => 'Taylor',
        'website' => null,
        'bio' => null,
    ]);

    $response = $this->actingAs($user)->put(route('profile.update'), [
        'name' => 'Taylor Otwell',
        'website' => 'https://laravel.com',
        'bio' => 'Building with Laravel.',
    ]);

    $response->assertRedirect(route('profile.edit'));
    $user->refresh();

    expect($user->name)->toBe('Taylor Otwell');
    expect($user->website)->toBe('https://laravel.com');
    expect($user->bio)->toBe('Building with Laravel.');
});
