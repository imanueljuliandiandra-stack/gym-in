<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Food extends Model
{
    // Nama tabel database
    protected $table = 'foods';

    protected $fillable = [
        'name',
        'category',
        'description',
        'image_path',
        'calories',
        'protein_g',
        'carbs_g',
        'fat_g',
        'fiber_g',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'calories' => 'decimal:2',
            'protein_g' => 'decimal:2',
            'carbs_g' => 'decimal:2',
            'fat_g' => 'decimal:2',
            'fiber_g' => 'decimal:2',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI ADMIN PEMBUAT MAKANAN
    |--------------------------------------------------------------------------
    */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER MAKANAN YANG DIPUBLIKASIKAN
    |--------------------------------------------------------------------------
    */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG NUTRISI BERDASARKAN BERAT MAKANAN
    |--------------------------------------------------------------------------
    */
    public function nutritionForGrams(float $grams): array
    {
        if (!is_finite($grams) || $grams <= 0) {
            throw new \InvalidArgumentException(
                'Berat makanan harus lebih dari 0 gram.'
            );
        }

        $multiplier = $grams / 100;

        return [
            'calories' => round(
                (float) $this->calories * $multiplier,
                2
            ),

            'protein_g' => round(
                (float) $this->protein_g * $multiplier,
                2
            ),

            'carbs_g' => round(
                (float) $this->carbs_g * $multiplier,
                2
            ),

            'fat_g' => round(
                (float) $this->fat_g * $multiplier,
                2
            ),

            'fiber_g' => round(
                (float) $this->fiber_g * $multiplier,
                2
            ),
        ];
    }
}
