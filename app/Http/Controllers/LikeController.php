<?php

namespace App\Http\Controllers;

use App\Http\Requests\ToggleLikeRequest;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;

class LikeController extends Controller
{
    public function toggle(ToggleLikeRequest $request, Post $post): RedirectResponse
    {
        $userId = $request->user()->id;

        $existing = Like::query()
            ->where('post_id', $post->id)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            $existing->delete();
            $message = 'Like removed.';
        } else {
            Like::query()->create([
                'post_id' => $post->id,
                'user_id' => $userId,
            ]);
            $message = 'Post liked.';
        }

        return redirect()
            ->route('posts.show', $post)
            ->with('status', $message)
            ->withFragment('engagement');
    }
}
