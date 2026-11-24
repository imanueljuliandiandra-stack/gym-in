<?php

namespace App\Http\Controllers;

use App\Models\WorkoutSession;
use App\Models\WorkoutSessionSet;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkoutProgressController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PROGRESS LATIHAN
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $user = $request->user();

        $timezone = 'Asia/Jakarta';

        /*
        |--------------------------------------------------------------------------
        | 1. STATISTIK SELURUH LATIHAN
        |--------------------------------------------------------------------------
        */

        $sessionsQuery = WorkoutSession::query()
            ->where('user_id', $user->id)
            ->where('status', 'completed');

        $totalWorkouts = (clone $sessionsQuery)->count();

        $totalDurationSeconds = (int) (clone $sessionsQuery)
            ->sum('duration_seconds');

        /*
         * Join langsung ke tabel supaya tidak perlu
         * menambahkan relasi baru di Model User.
         */
        $setsQuery = WorkoutSessionSet::query()
            ->join(
                'workout_session_exercises as wse',
                'wse.id',
                '=',
                'workout_session_sets.workout_session_exercise_id'
            )
            ->join(
                'workout_sessions as ws',
                'ws.id',
                '=',
                'wse.workout_session_id'
            )
            ->where('ws.user_id', $user->id)
            ->where('ws.status', 'completed')
            ->where('workout_session_sets.is_completed', true);

        $totalCompletedSets = (clone $setsQuery)->count();

        $totalRepetitions = (int) (clone $setsQuery)
            ->sum('workout_session_sets.repetitions');

        /*
         * Total volume menggunakan beban x repetisi.
         * Set tanpa beban dicatat sebagai volume 0.
         */
        $totalVolumeKg = (float) (clone $setsQuery)
            ->selectRaw(
                'COALESCE(SUM(
                    COALESCE(workout_session_sets.weight_kg, 0) *
                    COALESCE(workout_session_sets.repetitions, 0)
                ), 0) as volume'
            )
            ->value('volume');

        /*
        |--------------------------------------------------------------------------
        | 2. KONSISTENSI LATIHAN 8 MINGGU TERAKHIR
        |--------------------------------------------------------------------------
        */

        $today = Carbon::now($timezone);

        $firstWeek = $today->copy()
            ->startOfWeek(Carbon::MONDAY)
            ->subWeeks(7);

        $weeklyCounts = [];

        for ($i = 0; $i < 8; $i++) {
            $weekStart = $firstWeek->copy()->addWeeks($i);
            $weekEnd = $weekStart->copy()->endOfWeek(Carbon::SUNDAY);

            /*
             * Kelompokkan berdasarkan waktu mulai workout.
             */
            $count = (clone $sessionsQuery)
                ->whereBetween('started_at', [
                    $weekStart->copy()->timezone(config('app.timezone', 'UTC')),
                    $weekEnd->copy()->timezone(config('app.timezone', 'UTC')),
                ])
                ->count();

            $weeklyCounts[] = [
                'label' => $weekStart->format('d M'),
                'value' => $count,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 3. DAFTAR GERAKAN YANG SUDAH DILATIH
        |--------------------------------------------------------------------------
        */

        $exerciseOptions = DB::table('workout_session_exercises as wse')
            ->join(
                'workout_sessions as ws',
                'ws.id',
                '=',
                'wse.workout_session_id'
            )
            ->join(
                'workout_session_sets as wss',
                'wss.workout_session_exercise_id',
                '=',
                'wse.id'
            )
            ->where('ws.user_id', $user->id)
            ->where('ws.status', 'completed')
            ->where('wss.is_completed', true)
            ->whereNotNull('wse.exercise_id')
            ->select(
                'wse.exercise_id',
                'wse.exercise_name'
            )
            ->distinct()
            ->orderBy('wse.exercise_name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 4. GERAKAN YANG DIPILIH
        |--------------------------------------------------------------------------
        */

        $selectedExerciseId = $request->query('exercise');

        if (
            !$selectedExerciseId ||
            !$exerciseOptions->contains(
                'exercise_id',
                (int) $selectedExerciseId
            )
        ) {
            $selectedExerciseId = $exerciseOptions
                ->first()
                ?->exercise_id;
        }

        /*
        |--------------------------------------------------------------------------
        | 5. GRAFIK PERKEMBANGAN BEBAN
        |--------------------------------------------------------------------------
        */

        $strengthProgress = collect();

        $personalRecordKg = 0;

        if ($selectedExerciseId) {
            /*
             * Ambil set yang selesai pada gerakan terpilih.
             * Urutan berdasarkan sesi latihan.
             */
            $strengthSets = DB::table('workout_session_sets as wss')
                ->join(
                    'workout_session_exercises as wse',
                    'wse.id',
                    '=',
                    'wss.workout_session_exercise_id'
                )
                ->join(
                    'workout_sessions as ws',
                    'ws.id',
                    '=',
                    'wse.workout_session_id'
                )
                ->where('ws.user_id', $user->id)
                ->where('ws.status', 'completed')
                ->where('wse.exercise_id', $selectedExerciseId)
                ->where('wss.is_completed', true)
                ->select(
                    'ws.id as session_id',
                    'ws.started_at',
                    'wss.weight_kg'
                )
                ->orderBy('ws.started_at')
                ->get();

            /*
             * Catat beban tertinggi per sesi.
             */
            $strengthProgress = $strengthSets
                ->groupBy('session_id')
                ->map(function ($sets) use ($timezone) {
                    return [
                        'label' => Carbon::parse(
                            $sets->first()->started_at,
                            config('app.timezone', 'UTC')
                        )->timezone($timezone)->format('d M'),
                        'value' => (float) $sets->max('weight_kg'),
                    ];
                })
                ->values();

            $personalRecordKg = (float) $strengthSets
                ->max('weight_kg');
        }

        /*
        |--------------------------------------------------------------------------
        | 6. LATIHAN TERAKHIR
        |--------------------------------------------------------------------------
        */

        $latestSessions = (clone $sessionsQuery)
            ->orderByDesc('ended_at')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 7. KIRIM DATA KE HALAMAN
        |--------------------------------------------------------------------------
        */

        return view('workout.progress.index', [
            'totalWorkouts' => $totalWorkouts,
            'totalCompletedSets' => $totalCompletedSets,
            'totalRepetitions' => $totalRepetitions,
            'totalDurationSeconds' => $totalDurationSeconds,
            'totalVolumeKg' => $totalVolumeKg,
            'weeklyCounts' => $weeklyCounts,
            'exerciseOptions' => $exerciseOptions,
            'selectedExerciseId' => $selectedExerciseId,
            'strengthProgress' => $strengthProgress,
            'personalRecordKg' => $personalRecordKg,
            'latestSessions' => $latestSessions,
        ]);
    }
}
