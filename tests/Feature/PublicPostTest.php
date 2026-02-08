<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_only_published_posts(): void
    {
        $published = Post::factory()->published()->create([
            'title' => 'Visible Post',
        ]);

        $draft = Post::factory()->create([
            'title' => 'Hidden Draft',
            'published_at' => null,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);
    }

    public function test_it_shows_post_by_slug(): void
    {
        $post = Post::factory()->published()->create([
            'slug' => 'my-great-post',
            'title' => 'My Great Post',
        ]);

        $this->get('/posts/my-great-post')
            ->assertOk()
            ->assertSee('My Great Post');
    }

    public function test_it_filters_by_category_slug(): void
    {
        $tech = Post::factory()->published()->create();
        $other = Post::factory()->published()->create();

        $this->get('/?category='.$tech->category->slug)
            ->assertOk()
            ->assertSee($tech->title)
            ->assertDontSee($other->title);
    }
}
