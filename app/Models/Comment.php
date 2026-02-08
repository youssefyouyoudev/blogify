<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Post;

class Comment extends Model
{
    /** @use HasFactory<\Database\Factories\CommentFactory> */
    use HasFactory;

    protected $fillable = [
        'post_id',
        'user_id',
        'body',
        'is_approved',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    protected static function booted(): void
    {
        static::created(function (Comment $comment): void {
            Post::where('id', $comment->post_id)->increment('comments_count');
        });

        static::deleted(function (Comment $comment): void {
            Post::where('id', $comment->post_id)->where('comments_count', '>', 0)->decrement('comments_count');
        });
    }
}
