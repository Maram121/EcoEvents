<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    protected $fillable = [
        'content',
        'user_id',
        'article_id',
        'parent_id',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(CommentLike::class);
    }

    public function userLikes(): HasMany
    {
        return $this->hasMany(CommentLike::class)->where('type', 'like');
    }

    public function userDislikes(): HasMany
    {
        return $this->hasMany(CommentLike::class)->where('type', 'dislike');
    }

    public function getLikesCountAttribute()
    {
        return $this->userLikes()->count();
    }

    public function getDislikesCountAttribute()
    {
        return $this->userDislikes()->count();
    }

    public function getUserInteractionAttribute()
    {
        if (!auth()->check()) {
            return null;
        }

        $like = $this->likes()->where('user_id', auth()->id())->first();
        return $like ? $like->type : null;
    }
}
