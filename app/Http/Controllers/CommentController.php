<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post): RedirectResponse
    {
        $data = $request->safe()->only(['body']);

        $post->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
            'is_approved' => true,
        ]);

        return redirect()
            ->route('posts.show', $post)
            ->withFragment('comments')
            ->with('status', 'Comment added.');
    }
}
