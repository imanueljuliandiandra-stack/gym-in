<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkoutProgram extends Model
{
    protected $fillable = [
        'name',
        'workout_location',
        'days_per_week',
        'description',
        'is_active',
    ];

    protected $casts = [
        'days_per_week' => 'integer',
        'is_active' => 'boolean',
    ];

    public function days(): HasMany
    {
        return $this->hasMany(WorkoutProgramDay::class)
            ->orderBy('session_order');
    }
}
