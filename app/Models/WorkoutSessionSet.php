<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutSessionSet extends Model
{
    protected $fillable = [
        'workout_session_exercise_id',
        'set_number',
        'repetitions',
        'weight_kg',
        'is_completed',
        'completed_at',

        // Sequential Workout System
        'status',
        'started_at',
        'ended_at',
        'duration_seconds',
        'rest_ends_at',
    ];

    protected $casts = [
        'set_number' => 'integer',
        'repetitions' => 'integer',
        'weight_kg' => 'decimal:2',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',

        // Pencatatan waktu dan status
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration_seconds' => 'integer',
        'rest_ends_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | HUBUNGAN KE GERAKAN DALAM SESI
    |--------------------------------------------------------------------------
    */
    public function sessionExercise(): BelongsTo
    {
        return $this->belongsTo(
            WorkoutSessionExercise::class,
            'workout_session_exercise_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS SET
    |--------------------------------------------------------------------------
    */

    public function isPending(): bool
    {
        return $this->status === 'pending'
            && !$this->is_completed;
    }

    public function isRunning(): bool
    {
        return $this->status === 'running';
    }

    public function isLogging(): bool
    {
        return $this->status === 'logging';
    }

    public function isResting(): bool
    {
        return $this->status === 'resting';
    }

    public function isCompleted(): bool
    {
        // Tetap kompatibel dengan set lama.
        return (bool) $this->is_completed;
    }
}
