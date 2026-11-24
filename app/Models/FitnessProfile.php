<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FitnessProfile extends Model
{
    protected $fillable = [
        'user_id',
        'age',
        'gender',
        'height_cm',
        'weight_kg',
        'activity_level',
        'goal',
        'target_weight_kg',
        'workout_location',
        'workout_days_per_week',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
