<?php

namespace App\Http\Controllers;

use App\Services\NutritionCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(
        Request $request,
        NutritionCalculator $nutritionCalculator
    ) {
        $user = $request->user();

        $profile = $user->fitnessProfile;

        if (!$profile) {
            return redirect()->route('onboarding');
        }

        /*
        |--------------------------------------------------------------------------
        | 1. TARGET NUTRISI
        |--------------------------------------------------------------------------
        |
        | Seluruh perhitungan menggunakan NutritionCalculator.
        | Dengan demikian, Dashboard dan halaman Nutrition
        | mempunyai sumber perhitungan yang sama.
        |
        */

        $nutritionTargets = $nutritionCalculator->calculate($profile);

        // Dipertahankan untuk kompatibilitas Dashboard.
        $calories = $nutritionTargets['calories'];
        $protein = $nutritionTargets['protein_g'];

        // Tambahan target nutrisi.
        $carbs = $nutritionTargets['carbs_g'];
        $fat = $nutritionTargets['fat_g'];
        $fiber = $nutritionTargets['fiber_g'];

        $goalLabels = [
            'bulking' => 'Bulking',
            'cutting' => 'Cutting',
            'maintenance' => 'Maintenance',
        ];

        $goalLabel = $goalLabels[$profile->goal] ?? '-';

        /*
        |--------------------------------------------------------------------------
        | 2. JADWAL LATIHAN
        |--------------------------------------------------------------------------
        */

        $schedules = $user->workoutSchedules()
            ->orderBy('day_of_week')
            ->get()
            ->keyBy('day_of_week');

        $today = Carbon::now('Asia/Jakarta');

        $todayNumber = $today->dayOfWeekIso;

        $todaySchedule = $schedules->get($todayNumber);

        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $workoutNames = [
            'full_body' => 'Full Body',
            'push' => 'Push',
            'pull' => 'Pull',
            'legs' => 'Legs',
            'upper' => 'Upper Body',
            'lower' => 'Lower Body',
        ];

        /*
        |--------------------------------------------------------------------------
        | 3. WEIGHT TRACKING
        |--------------------------------------------------------------------------
        */

        $recentWeightLogs = $user->weightLogs()
            ->latestRecorded()
            ->limit(2)
            ->get();

        $latestWeightLog = $recentWeightLogs->first();

        $previousWeightLog = $recentWeightLogs->skip(1)->first();

        // Gunakan data profil jika belum ada catatan timbang.
        $latestWeight = $latestWeightLog
            ? (float) $latestWeightLog->weight_kg
            : (float) $profile->weight_kg;

        // Target berat dari Profil Fitness.
        $targetWeight = $profile->target_weight_kg !== null
            ? (float) $profile->target_weight_kg
            : null;

        // Perubahan dibandingkan penimbangan sebelumnya.
        $weightChange = $latestWeightLog && $previousWeightLog
            ? round(
                (float) $latestWeightLog->weight_kg
                - (float) $previousWeightLog->weight_kg,
                2
            )
            : null;

        // Selisih berat terkini dengan target.
        $distanceToTarget = $targetWeight !== null
            ? round($targetWeight - $latestWeight, 2)
            : null;

        /*
        |--------------------------------------------------------------------------
        | 4. PENGINGAT TIMBANG MINGGUAN
        |--------------------------------------------------------------------------
        */

        $daysSinceLastWeighIn = $latestWeightLog
            ? (int) $latestWeightLog->recorded_date
                ->copy()
                ->startOfDay()
                ->diffInDays($today->copy()->startOfDay())
            : null;

        $needsWeighIn = !$latestWeightLog
            || $latestWeightLog->recorded_date
                ->copy()
                ->startOfDay()
                ->lessThanOrEqualTo(
                    $today->copy()->subDays(7)->startOfDay()
                );

        /*
        |--------------------------------------------------------------------------
        | 5. TAMPILKAN DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('dashboard', compact(
            'user',
            'profile',
            'nutritionTargets',
            'calories',
            'protein',
            'carbs',
            'fat',
            'fiber',
            'goalLabel',
            'schedules',
            'todayNumber',
            'todaySchedule',
            'dayNames',
            'workoutNames',
            'latestWeightLog',
            'latestWeight',
            'targetWeight',
            'weightChange',
            'distanceToTarget',
            'daysSinceLastWeighIn',
            'needsWeighIn'
        ));
    }
}
