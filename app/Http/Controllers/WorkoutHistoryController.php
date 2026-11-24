<?php

namespace App\Http\Controllers;

use App\Models\WorkoutSession;
use App\Models\WorkoutSessionSet;
use Illuminate\Http\Request;

class WorkoutHistoryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR RIWAYAT LATIHAN USER
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $user = $request->user();

        /*
         * Ambil hanya sesi yang sudah selesai
         * milik User yang sedang login.
         */
        $baseQuery = WorkoutSession::query()
            ->where('user_id', $user->id)
            ->where('status', 'completed');

        /*
        |--------------------------------------------------------------------------
        | STATISTIK SEMUA LATIHAN
        |--------------------------------------------------------------------------
        */

        $totalWorkouts = (clone $baseQuery)->count();

        $totalDurationSeconds = (int) (
            (clone $baseQuery)->sum('duration_seconds')
        );

        /*
         * Hitung set selesai secara langsung.
         *
         * Tidak memakai relasi workoutSessions()
         * pada Model User.
         */
        $totalCompletedSets = WorkoutSessionSet::query()
            ->where('is_completed', true)
            ->whereHas('sessionExercise', function ($query) use ($user) {
                $query->whereHas('session', function ($sessionQuery) use ($user) {
                    $sessionQuery
                        ->where('user_id', $user->id)
                        ->where('status', 'completed');
                });
            })
            ->count();

        /*
        |--------------------------------------------------------------------------
        | AMBIL DAFTAR RIWAYAT
        |--------------------------------------------------------------------------
        */

        $histories = (clone $baseQuery)
            ->with([
                'exercises.sets',
            ])
            ->orderByDesc('ended_at')
            ->orderByDesc('id')
            ->paginate(10);

        $totalDurationMinutes = intdiv(
            $totalDurationSeconds,
            60
        );

        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN HALAMAN RIWAYAT
        |--------------------------------------------------------------------------
        */

        return view('workout.history.index', compact(
            'histories',
            'totalWorkouts',
            'totalCompletedSets',
            'totalDurationSeconds',
            'totalDurationMinutes'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL RIWAYAT LATIHAN
    |--------------------------------------------------------------------------
    */
    public function show(
        Request $request,
        WorkoutSession $session
    ) {
        /*
         * Hanya pemilik sesi yang boleh melihat.
         */
        abort_unless(
            (int) $session->user_id === (int) $request->user()->id,
            403
        );

        /*
         * Hanya sesi selesai yang masuk riwayat.
         */
        abort_unless(
            $session->status === 'completed',
            404
        );

        return redirect()->route(
            'workout.sessions.show',
            $session
        );
    }
}
