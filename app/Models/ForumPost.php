<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForumPost extends Model
{
    protected $fillable = [
        'user_id',
        'content',
        'image_path',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | PEMILIK POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | KOMENTAR POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function comments(): HasMany
    {
        return $this->hasMany(
            ForumComment::class,
            'forum_post_id'
        )->orderBy('created_at');
    }

    /*
    |--------------------------------------------------------------------------
    | LIKE POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function likes(): HasMany
    {
        return $this->hasMany(
            ForumLike::class,
            'forum_post_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function reports(): HasMany
    {
        return $this->hasMany(
            ForumPostReport::class,
            'forum_post_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }
}
