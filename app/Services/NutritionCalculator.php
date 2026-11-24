<?php

namespace App\Services;

use App\Models\FitnessProfile;
use App\Models\WeightLog;

class NutritionCalculator
{
    public function calculate(FitnessProfile $profile): array
    {
        /*
        |--------------------------------------------------------------------------
        | 1. TENTUKAN BERAT BADAN ACUAN
        |--------------------------------------------------------------------------
        |
        | Prioritas:
        | 1. Catatan Weight Tracking paling baru berdasarkan tanggal.
        | 2. Berat awal pada Profil Fitness jika belum ada catatan.
        |
        | Data Profil Fitness tidak ditimpa sehingga riwayat
        | penimbangan tetap independen dan aman.
        |
        */

        $latestWeightLog = WeightLog::query()
            ->where('user_id', $profile->user_id)
            ->orderByDesc('recorded_date')
            ->orderByDesc('id')
            ->first();

        $weight = $latestWeightLog
            ? (float) $latestWeightLog->weight_kg
            : (float) $profile->weight_kg;

        $height = (float) $profile->height_cm;
        $age = (int) $profile->age;

        /*
        |--------------------------------------------------------------------------
        | 2. HITUNG BASAL METABOLIC RATE (BMR)
        |--------------------------------------------------------------------------
        | Rumus Mifflin-St Jeor
        */

        $gender = strtolower((string) $profile->gender);

        $genderAdjustment = match ($gender) {
            'male', 'pria', 'laki-laki' => 5,
            'female', 'wanita', 'perempuan' => -161,
            default => null,
        };

        if (
            $weight <= 0 ||
            $height <= 0 ||
            $age <= 0 ||
            $genderAdjustment === null
        ) {
            throw new \InvalidArgumentException(
                'Data profil fitness belum valid untuk menghitung nutrisi.'
            );
        }

        $bmr = (10 * $weight)
            + (6.25 * $height)
            - (5 * $age)
            + $genderAdjustment;

        /*
        |--------------------------------------------------------------------------
        | 3. FAKTOR AKTIVITAS
        |--------------------------------------------------------------------------
        */

        $activityFactors = [
            'sedentary' => 1.2,
            'light' => 1.375,
            'moderate' => 1.55,
            'high' => 1.725,
        ];

        $activityLevel = strtolower(
            (string) $profile->activity_level
        );

        if (!array_key_exists($activityLevel, $activityFactors)) {
            throw new \InvalidArgumentException(
                'Tingkat aktivitas pada profil tidak dikenali.'
            );
        }

        $activityFactor = $activityFactors[$activityLevel];

        $tdee = $bmr * $activityFactor;

        /*
        |--------------------------------------------------------------------------
        | 4. TARGET KALORI BERDASARKAN TUJUAN
        |--------------------------------------------------------------------------
        */

        $goal = strtolower((string) $profile->goal);

        $calorieMultiplier = match ($goal) {
            'bulking' => 1.10,
            'cutting' => 0.85,
            'maintenance' => 1.00,
            default => null,
        };

        if ($calorieMultiplier === null) {
            throw new \InvalidArgumentException(
                'Tujuan fitness pada profil tidak dikenali.'
            );
        }

        $targetCalories = (int) round(
            $tdee * $calorieMultiplier
        );

        /*
        |--------------------------------------------------------------------------
        | 5. TARGET PROTEIN
        |--------------------------------------------------------------------------
        */

        $proteinFactor = match ($goal) {
            'bulking' => 1.8,
            'cutting' => 2.0,
            'maintenance' => 1.6,
        };

        $proteinGrams = (int) round(
            $weight * $proteinFactor
        );

        /*
        |--------------------------------------------------------------------------
        | 6. TARGET LEMAK
        |--------------------------------------------------------------------------
        */

        $fatGrams = (int) round(
            ($targetCalories * 0.25) / 9
        );

        /*
        |--------------------------------------------------------------------------
        | 7. TARGET KARBOHIDRAT
        |--------------------------------------------------------------------------
        */

        $proteinCalories = $proteinGrams * 4;
        $fatCalories = $fatGrams * 9;

        $remainingCalories = max(
            0,
            $targetCalories - $proteinCalories - $fatCalories
        );

        $carbGrams = (int) round(
            $remainingCalories / 4
        );

        /*
        |--------------------------------------------------------------------------
        | 8. TARGET SERAT
        |--------------------------------------------------------------------------
        */

        $fiberGrams = (int) round(
            ($targetCalories / 1000) * 14
        );

        /*
        |--------------------------------------------------------------------------
        | 9. HASIL PERHITUNGAN
        |--------------------------------------------------------------------------
        |
        | Nama field lama tetap dipertahankan agar Dashboard
        | dan Nutrition tidak perlu mengubah struktur data.
        |
        */

        return [
            'bmr' => (int) round($bmr),
            'tdee' => (int) round($tdee),
            'activity_factor' => $activityFactor,
            'goal' => $goal,

            'calories' => $targetCalories,
            'protein_g' => $proteinGrams,
            'carbs_g' => $carbGrams,
            'fat_g' => $fatGrams,
            'fiber_g' => $fiberGrams,

            // Informasi sumber berat badan.
            'calculation_weight_kg' => $weight,
            'weight_source' => $latestWeightLog
                ? 'weight_tracking'
                : 'fitness_profile',
        ];
    }
}
