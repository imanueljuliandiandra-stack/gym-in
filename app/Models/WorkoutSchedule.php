<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutSchedule extends Model
{
    protected $fillable = [
        'user_id',
        'day_of_week',
        'workout_type',
        'workout_location',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
