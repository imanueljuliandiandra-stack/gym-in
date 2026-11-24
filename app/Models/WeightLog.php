<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeightLog extends Model
{
    protected $table = 'weight_logs';

    protected $fillable = [
        'user_id',
        'weight_kg',
        'recorded_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'recorded_date' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE USER
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPE RIWAYAT BERAT BADAN USER
    |--------------------------------------------------------------------------
    */

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /*
    |--------------------------------------------------------------------------
    | URUTKAN BERAT BADAN DARI YANG TERBARU
    |--------------------------------------------------------------------------
    */

    public function scopeLatestRecorded($query)
    {
        return $query
            ->orderByDesc('recorded_date')
            ->orderByDesc('id');
    }
}