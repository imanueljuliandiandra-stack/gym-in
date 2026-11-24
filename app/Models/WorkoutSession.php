<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkoutSession extends Model
{
    protected $fillable = [
        'user_id',
        'workout_program_day_id',

        // Jenis latihan: program, free, manual
        'session_type',

        'name',
        'workout_location',
        'status',
        'started_at',
        'ended_at',
        'duration_seconds',

        // Pause & Resume
        'is_paused',
        'paused_at',
        'total_paused_seconds',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration_seconds' => 'integer',

        // Pause & Resume
        'is_paused' => 'boolean',
        'paused_at' => 'datetime',
        'total_paused_seconds' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function programDay(): BelongsTo
    {
        return $this->belongsTo(
            WorkoutProgramDay::class,
            'workout_program_day_id'
        );
    }

    public function exercises(): HasMany
    {
        return $this->hasMany(
            WorkoutSessionExercise::class
        )->orderBy('sort_order');
    }
}
