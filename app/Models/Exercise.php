<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = [
        'name',
        'muscle_group',
        'workout_location',
        'equipment',
        'description',
        'instructions',
        'image_path',
        'video_path',
        'rest_seconds',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'rest_seconds' => 'integer',
        ];
    }
}
