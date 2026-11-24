<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForumComment extends Model
{
    protected $fillable = [
        'forum_post_id',
        'user_id',
        'parent_id',
        'content',
        'status',
    ];

    // Postingan tempat komentar berada
    public function post(): BelongsTo
    {
        return $this->belongsTo(
            ForumPost::class,
            'forum_post_id'
        );
    }

    // Pemilik komentar
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Komentar induk
    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            self::class,
            'parent_id'
        );
    }

    // Semua balasan komentar
    public function replies(): HasMany
    {
        return $this->hasMany(
            self::class,
            'parent_id'
        )->orderBy('created_at');
    }

    // Laporan komentar dan balasan
    public function reports(): HasMany
    {
        return $this->hasMany(
            ForumCommentReport::class,
            'forum_comment_id'
        );
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isReply(): bool
    {
        return $this->parent_id !== null;
    }
}
