<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForumCommentReport extends Model
{
    protected $fillable = [
        'forum_comment_id',
        'user_id',
        'reason',
        'description',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    // Komentar yang dilaporkan
    public function comment(): BelongsTo
    {
        return $this->belongsTo(
            ForumComment::class,
            'forum_comment_id'
        );
    }

    // User yang membuat laporan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Admin yang memeriksa laporan
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    // Apakah laporan belum ditangani?
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
