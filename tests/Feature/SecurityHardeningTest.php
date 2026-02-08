<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

uses(RefreshDatabase::class);

it('applies security headers to web responses', function (): void {
    $response = get('/');

    $expectedCsp = "default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' https: data:; font-src 'self' https:; connect-src 'self'; frame-ancestors 'none'; upgrade-insecure-requests";

    $response->assertHeader('Content-Security-Policy', $expectedCsp);
    $response->assertHeader('X-Frame-Options', 'DENY');
    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $response->assertHeader('Permissions-Policy', 'accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()');
});

it('throttles comment submissions after ten requests per minute', function (): void {
    $user = User::factory()->create();
    $post = Post::factory()->published()->create();

    actingAs($user);

    for ($i = 0; $i < 10; $i++) {
        $response = post(route('posts.comments.store', $post), [
            'body' => 'Valid comment '.$i,
        ]);

        $response->assertRedirect(route('posts.show', $post).'#comments');
    }

    $response = post(route('posts.comments.store', $post), [
        'body' => 'Another comment',
    ]);

    $response->assertStatus(429);
});

it('sanitizes comment bodies before storing', function (): void {
    $user = User::factory()->create();
    $post = Post::factory()->published()->create();

    actingAs($user);

    post(route('posts.comments.store', $post), [
        'body' => '<b>Hello</b> <script>alert(1)</script>',
    ])->assertRedirect(route('posts.show', $post).'#comments');

    $this->assertDatabaseHas('comments', [
        'post_id' => $post->id,
        'user_id' => $user->id,
        'body' => 'Hello alert(1)',
    ]);
});
