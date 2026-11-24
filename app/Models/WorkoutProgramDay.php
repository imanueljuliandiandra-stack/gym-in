<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkoutProgramDay extends Model
{
    protected $fillable = [
        'workout_program_id',
        'session_order',
        'workout_type',
        'name',
    ];

    protected $casts = [
        'session_order' => 'integer',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(WorkoutProgram::class, 'workout_program_id');
    }

    public function exercises(): HasMany
    {
        return $this->hasMany(WorkoutProgramDayExercise::class)
            ->orderBy('sort_order');
    }
}
