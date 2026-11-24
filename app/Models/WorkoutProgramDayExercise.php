<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutProgramDayExercise extends Model
{
    protected $fillable = [
        'workout_program_day_id',
        'exercise_id',
        'sets',
        'repetitions',
        'rest_seconds',
        'sort_order',
    ];

    protected $casts = [
        'sets' => 'integer',
        'rest_seconds' => 'integer',
        'sort_order' => 'integer',
    ];

    public function day(): BelongsTo
    {
        return $this->belongsTo(
            WorkoutProgramDay::class,
            'workout_program_day_id'
        );
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class, 'exercise_id');
    }
}
