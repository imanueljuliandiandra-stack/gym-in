<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForumLike extends Model
{
    protected $fillable = [
        'forum_post_id',
        'user_id',
    ];

    // Postingan yang disukai
    public function post(): BelongsTo
    {
        return $this->belongsTo(
            ForumPost::class,
            'forum_post_id'
        );
    }

    // User yang memberikan like
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
