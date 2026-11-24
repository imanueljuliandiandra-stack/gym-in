<?php

namespace App\Http\Controllers;

use App\Models\FoodLog;
use App\Services\NutritionCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NutritionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | NUTRITION DASHBOARD USER
    |--------------------------------------------------------------------------
    */
    public function index(
        Request $request,
        NutritionCalculator $calculator
    ) {
        $user = $request->user();

        $profile = $user->fitnessProfile;

        if (!$profile) {
            return redirect()->route('onboarding');
        }

        /*
        |--------------------------------------------------------------------------
        | TARGET NUTRISI OTOMATIS
        |--------------------------------------------------------------------------
        */
        $nutrition = $calculator->calculate($profile);

        /*
        |--------------------------------------------------------------------------
        | TANGGAL WIB
        |--------------------------------------------------------------------------
        */
        $today = Carbon::now('Asia/Jakarta');

        // Validasi tanggal pilihan User
        $validated = $request->validate([
            'date' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:' . $today->toDateString(),
            ],
        ]);

        // Default tanggal hari ini
        $selectedDate = $validated['date']
            ?? $today->toDateString();

        $selectedDateFormatted = Carbon::createFromFormat(
            '!Y-m-d',
            $selectedDate,
            'Asia/Jakarta'
        )->locale('id')->translatedFormat('l, d F Y');

        /*
        |--------------------------------------------------------------------------
        | TOTAL NUTRISI BERDASARKAN TANGGAL
        |--------------------------------------------------------------------------
        */
        $consumed = FoodLog::dailyTotals(
            $user->id,
            $selectedDate
        );

        /*
        |--------------------------------------------------------------------------
        | SISA TARGET NUTRISI
        |--------------------------------------------------------------------------
        */
        $remaining = [];

        foreach ([
            'calories',
            'protein_g',
            'carbs_g',
            'fat_g',
            'fiber_g',
        ] as $key) {
            $remaining[$key] = max(
                0,
                $nutrition[$key] - $consumed[$key]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DAFTAR MAKANAN SESUAI TANGGAL
        |--------------------------------------------------------------------------
        */
        $foodLogs = FoodLog::query()
            ->forUser($user->id)
            ->onDate($selectedDate)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('nutrition.index', compact(
            'profile',
            'nutrition',
            'today',
            'selectedDate',
            'selectedDateFormatted',
            'consumed',
            'remaining',
            'foodLogs'
        ));
    }
}
