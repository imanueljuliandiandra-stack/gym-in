<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodLog extends Model
{
    // Nama tabel database
    protected $table = 'food_logs';

    // Kolom yang boleh diisi melalui mass assignment
    protected $fillable = [
        'user_id',
        'food_id',
        'food_name',
        'meal_type',
        'consumed_date',
        'grams',
        'calories',
        'protein_g',
        'carbs_g',
        'fat_g',
        'fiber_g',
        'source',
    ];

    // Konversi tipe data otomatis
    protected function casts(): array
    {
        return [
            'consumed_date' => 'date:Y-m-d',
            'grams' => 'decimal:2',
            'calories' => 'decimal:2',
            'protein_g' => 'decimal:2',
            'carbs_g' => 'decimal:2',
            'fat_g' => 'decimal:2',
            'fiber_g' => 'decimal:2',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI PEMILIK CATATAN MAKANAN
    |--------------------------------------------------------------------------
    */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KATALOG MAKANAN
    |--------------------------------------------------------------------------
    |
    | Nullable karena makanan manual tidak harus
    | berasal dari katalog Admin.
    |
    */
    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER CATATAN BERDASARKAN USER
    |--------------------------------------------------------------------------
    |
    | Digunakan agar User hanya mengakses
    | catatan makanan miliknya sendiri.
    |
    */
    public function scopeForUser(
        Builder $query,
        int $userId
    ): Builder {
        return $query->where('user_id', $userId);
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER CATATAN BERDASARKAN TANGGAL
    |--------------------------------------------------------------------------
    */
    public function scopeOnDate(
        Builder $query,
        string $date
    ): Builder {
        return $query->whereDate('consumed_date', $date);
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER BERDASARKAN WAKTU MAKAN
    |--------------------------------------------------------------------------
    */
    public function scopeForMeal(
        Builder $query,
        string $mealType
    ): Builder {
        return $query->where('meal_type', $mealType);
    }

    /*
    |--------------------------------------------------------------------------
    | LABEL WAKTU MAKAN
    |--------------------------------------------------------------------------
    */
    public function getMealLabelAttribute(): string
    {
        return match ($this->meal_type) {
            'breakfast' => 'Sarapan',
            'lunch' => 'Makan Siang',
            'dinner' => 'Makan Malam',
            'snack' => 'Camilan',
            default => 'Lainnya',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG TOTAL NUTRISI HARIAN
    |--------------------------------------------------------------------------
    |
    | Mengambil total catatan makanan milik User
    | pada tanggal tertentu.
    |
    */
    public static function dailyTotals(
        int $userId,
        string $date
    ): array {
        $totals = self::query()
            ->forUser($userId)
            ->onDate($date)
            ->selectRaw('
                COALESCE(SUM(calories), 0) AS calories,
                COALESCE(SUM(protein_g), 0) AS protein_g,
                COALESCE(SUM(carbs_g), 0) AS carbs_g,
                COALESCE(SUM(fat_g), 0) AS fat_g,
                COALESCE(SUM(fiber_g), 0) AS fiber_g
            ')
            ->first();

        return [
            'calories' => round((float) $totals->calories, 2),
            'protein_g' => round((float) $totals->protein_g, 2),
            'carbs_g' => round((float) $totals->carbs_g, 2),
            'fat_g' => round((float) $totals->fat_g, 2),
            'fiber_g' => round((float) $totals->fiber_g, 2),
        ];
    }
}
