<?php

namespace App\Http\Controllers;

use App\Models\WorkoutProgram;
use App\Models\WorkoutSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class WorkoutScheduleController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TEMPLATE PEMBAGIAN LATIHAN
    |--------------------------------------------------------------------------
    */
    private const TEMPLATES = [
        3 => ['full_body', 'full_body', 'full_body'],
        5 => ['push', 'pull', 'legs', 'upper', 'lower'],
        6 => ['push', 'pull', 'legs', 'push', 'pull', 'legs'],
    ];

    /*
    |--------------------------------------------------------------------------
    | HARI LATIHAN DEFAULT
    |--------------------------------------------------------------------------
    */
    private const DEFAULT_DAYS = [
        3 => [1, 3, 5],
        5 => [1, 2, 3, 4, 5],
        6 => [1, 2, 3, 4, 5, 6],
    ];

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN JADWAL USER
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $user = $request->user();
        $profile = $user->fitnessProfile;

        if (!$profile) {
            return redirect()->route('onboarding');
        }

        $daysPerWeek = (int) $profile->workout_days_per_week;

        /*
         * AMBIL JADWAL USER
         */
        $schedules = $user->workoutSchedules()
            ->orderBy('day_of_week')
            ->get();

        /*
         * BUAT JADWAL DEFAULT JIKA BELUM ADA
         */
        if ($schedules->isEmpty()) {
            $days = self::DEFAULT_DAYS[$daysPerWeek];

            $this->saveSchedule(
                $user,
                $profile,
                $days
            );

            $schedules = $user->workoutSchedules()
                ->orderBy('day_of_week')
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL PROGRAM WORKOUT AKTIF
        |--------------------------------------------------------------------------
        */
        $program = WorkoutProgram::query()
            ->where('is_active', true)
            ->where(
                'workout_location',
                $profile->workout_location
            )
            ->where(
                'days_per_week',
                $daysPerWeek
            )
            ->with([
                'days.exercises.exercise',
            ])
            ->first();

        /*
        |--------------------------------------------------------------------------
        | AMBIL STATUS LATIHAN USER
        |--------------------------------------------------------------------------
        |
        | completedSessionsByDay:
        | - Key = tanggal mulai sesi dalam WIB (Y-m-d)
        | - Value = sesi yang sudah selesai
        |
        | activeSession:
        | - Sesi User yang masih berjalan
        |
        | Status selesai mengikuti tanggal mulai sesi,
        | bukan tanggal berakhirnya.
        |
        */

        $todayWib = now('Asia/Jakarta');
        $todayDate = $todayWib->toDateString();

        $activeSession = WorkoutSession::query()
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->latest('id')
            ->first();

        /*
         * Ambil awal dan akhir minggu sesuai WIB.
         * Minggu dimulai hari Senin.
         */
        $weekStart = $todayWib->copy()->startOfWeek(
            Carbon::MONDAY
        );

        $weekEnd = $todayWib->copy()->endOfWeek(
            Carbon::SUNDAY
        );

        /*
         * Karena started_at disimpan sebagai timestamp,
         * konversi rentang WIB ke timezone penyimpanan
         * sesuai konfigurasi Laravel.
         */
        $storageTimezone = config('app.timezone', 'UTC');

        $weekStartStorage = $weekStart->copy()
            ->timezone($storageTimezone);

        $weekEndStorage = $weekEnd->copy()
            ->timezone($storageTimezone);

        /*
         * Ambil sesi selesai di minggu ini.
         */
        $completedSessions = WorkoutSession::query()
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereBetween('started_at', [
                $weekStartStorage,
                $weekEndStorage,
            ])
            ->orderByDesc('started_at')
            ->get();

        /*
         * Kelompokkan berdasarkan tanggal mulai sesi WIB.
         */
        $completedSessionsByDay = $completedSessions
            ->groupBy(function ($session) {
                return $session->started_at
                    ->copy()
                    ->timezone('Asia/Jakarta')
                    ->toDateString();
            });

        /*
         * Status hari ini.
         *
         * Catatan: hanya sesi dengan program hari ini
         * yang dianggap selesai pada tombol sesi tersebut.
         */
        $todayCompletedSession = null;

        if ($program) {
            $todayIndex = $schedules->search(
                fn ($schedule) =>
                    (int) $schedule->day_of_week
                    === $todayWib->dayOfWeekIso
            );

            if ($todayIndex !== false) {
                $expectedProgramDay = $program->days
                    ->sortBy('session_order')
                    ->values()
                    ->get($todayIndex);

                if ($expectedProgramDay) {
                    $todayCompletedSession = $completedSessionsByDay
                        ->get($todayDate, collect())
                        ->first(function ($session) use ($expectedProgramDay) {
                            return (int) $session->workout_program_day_id
                                === (int) $expectedProgramDay->id;
                        });
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | KIRIM KE BLADE
        |--------------------------------------------------------------------------
        */
        return view('workout.schedule', compact(
            'schedules',
            'profile',
            'program',
            'activeSession',
            'completedSessionsByDay',
            'todayCompletedSession',
            'todayDate'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | PERBARUI HARI LATIHAN
    |--------------------------------------------------------------------------
    */
    public function update(Request $request)
    {
        $user = $request->user();
        $profile = $user->fitnessProfile;

        if (!$profile) {
            return redirect()->route('onboarding');
        }

        $requiredDays = (int) $profile->workout_days_per_week;

        /*
         * VALIDASI JUMLAH HARI
         */
        $data = $request->validate([
            'days' => [
                'required',
                'array',
                'size:' . $requiredDays,
            ],

            'days.*' => [
                'required',
                'integer',
                'distinct',
                Rule::in([1, 2, 3, 4, 5, 6, 7]),
            ],
        ]);

        $days = array_map('intval', $data['days']);
        sort($days, SORT_NUMERIC);

        $this->saveSchedule(
            $user,
            $profile,
            $days
        );

        return redirect()
            ->route('workout.schedule')
            ->with(
                'success',
                'Hari latihan berhasil diperbarui!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN JADWAL LATIHAN
    |--------------------------------------------------------------------------
    */
    private function saveSchedule(
        $user,
        $profile,
        array $days
    ): void {
        $workouts = self::TEMPLATES[
            (int) $profile->workout_days_per_week
        ];

        sort($days, SORT_NUMERIC);

        DB::transaction(function () use (
            $user,
            $profile,
            $days,
            $workouts
        ) {
            $user->workoutSchedules()->delete();

            foreach ($days as $index => $day) {
                $user->workoutSchedules()->create([
                    'day_of_week' => $day,
                    'workout_type' => $workouts[$index],
                    'workout_location' => $profile->workout_location,
                ]);
            }
        });
    }
}
