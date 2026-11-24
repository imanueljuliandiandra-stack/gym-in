<?php

namespace App\Http\Controllers;

use App\Models\WorkoutProgram;
use App\Models\WorkoutSession;
use App\Models\WorkoutSessionSet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WorkoutSessionController extends Controller
{
    private const REST_SECONDS = 120;

    /*
    |--------------------------------------------------------------------------
    | MEMBUAT SESI LATIHAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $user = $request->user();
        $profile = $user->fitnessProfile;

        if (!$profile) {
            return redirect()->route('onboarding');
        }

        $data = $request->validate([
            'program_day_id' => [
                'required',
                'integer',
                'exists:workout_program_days,id',
            ],
        ]);

        $program = WorkoutProgram::query()
            ->where('is_active', true)
            ->where('workout_location', $profile->workout_location)
            ->where(
                'days_per_week',
                (int) $profile->workout_days_per_week
            )
            ->with('days.exercises.exercise')
            ->first();

        if (!$program) {
            throw ValidationException::withMessages([
                'program' => 'Belum ada program aktif yang sesuai dengan profil kamu.',
            ]);
        }

        $programDay = $program->days->firstWhere(
            'id',
            (int) $data['program_day_id']
        );

        if (!$programDay) {
            throw ValidationException::withMessages([
                'program' => 'Sesi tidak ditemukan pada program aktif.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI JADWAL HARI INI (WIB)
        |--------------------------------------------------------------------------
        */

        $today = now('Asia/Jakarta')->dayOfWeekIso;

        $schedules = $user->workoutSchedules()
            ->orderBy('day_of_week')
            ->get();

        $todayIndex = $schedules->search(
            fn ($schedule) =>
                (int) $schedule->day_of_week === $today
        );

        if ($todayIndex === false) {
            throw ValidationException::withMessages([
                'program' => 'Hari ini REST DAY. Sesi baru belum bisa dimulai.',
            ]);
        }

        $expectedDay = $program->days
            ->sortBy('session_order')
            ->values()
            ->get($todayIndex);

        if (
            !$expectedDay ||
            (int) $expectedDay->id !== (int) $programDay->id
        ) {
            throw ValidationException::withMessages([
                'program' => 'Hanya sesi yang dijadwalkan hari ini yang bisa dimulai.',
            ]);
        }

        if ($programDay->exercises->isEmpty()) {
            throw ValidationException::withMessages([
                'program' => 'Sesi ini belum memiliki gerakan.',
            ]);
        }

        foreach ($programDay->exercises as $item) {
            $exercise = $item->exercise;

            if (
                !$exercise ||
                $exercise->status !== 'published' ||
                !in_array(
                    $exercise->workout_location,
                    [$profile->workout_location, 'both'],
                    true
                )
            ) {
                throw ValidationException::withMessages([
                    'program' => 'Ada gerakan yang tidak tersedia. Hubungi Admin.',
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | BUAT ATAU LANJUTKAN SESI
        |--------------------------------------------------------------------------
        */

        $session = DB::transaction(function () use (
            $user,
            $profile,
            $programDay
        ) {
            DB::table('users')
                ->where('id', $user->id)
                ->lockForUpdate()
                ->first();

            $existing = WorkoutSession::query()
                ->where('user_id', $user->id)
                ->whereIn('status', ['ready', 'in_progress'])
                ->orderBy('id')
                ->first();

            if ($existing) {
                return $existing;
            }

            /*
            |--------------------------------------------------------------------------
            | CEGAH SESI GANDA DALAM SATU HARI
            |--------------------------------------------------------------------------
            */

            $todayWib = now('Asia/Jakarta')->toDateString();

            $alreadyCompleted = WorkoutSession::query()
                ->where('user_id', $user->id)
                ->where(
                    'workout_program_day_id',
                    $programDay->id
                )
                ->where('status', 'completed')
                ->whereNotNull('started_at')
                ->get()
                ->contains(function ($finishedSession) use ($todayWib) {
                    return $finishedSession->started_at
                        ->copy()
                        ->timezone('Asia/Jakarta')
                        ->toDateString() === $todayWib;
                });

            if ($alreadyCompleted) {
                throw ValidationException::withMessages([
                    'program' => 'Latihan hari ini sudah selesai! Tunggu jadwal latihan berikutnya.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | BUAT SESI STATUS READY
            |--------------------------------------------------------------------------
            */

            $session = WorkoutSession::create([
                'user_id' => $user->id,
                'workout_program_day_id' => $programDay->id,
                'name' => $programDay->name
                    ?: ucfirst(
                        str_replace('_', ' ', $programDay->workout_type)
                    ),
                'workout_location' => $profile->workout_location,
                'status' => 'ready',
                'started_at' => null,
                'ended_at' => null,
                'duration_seconds' => 0,
                'is_paused' => false,
                'paused_at' => null,
                'total_paused_seconds' => 0,
            ]);

            /*
            |--------------------------------------------------------------------------
            | SALIN GERAKAN DAN SET DARI PROGRAM ADMIN
            |--------------------------------------------------------------------------
            */

            foreach ($programDay->exercises as $item) {
                $sessionExercise = $session->exercises()->create([
                    'exercise_id' => $item->exercise_id,
                    'exercise_name' => $item->exercise->name,
                    'sort_order' => $item->sort_order,
                ]);

                for ($number = 1; $number <= $item->sets; $number++) {
                    $sessionExercise->sets()->create([
                        'set_number' => $number,
                        'status' => 'pending',
                        'repetitions' => null,
                        'weight_kg' => null,
                        'is_completed' => false,
                    ]);
                }
            }

            return $session;
        });

        return redirect()->route(
            'workout.sessions.show',
            $session
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MULAI WORKOUT
    |--------------------------------------------------------------------------
    */

    public function startSession(
        Request $request,
        WorkoutSession $session
    ) {
        $this->authorizeSession($request, $session);

        DB::transaction(function () use ($session) {
            $lockedSession = WorkoutSession::query()
                ->whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSession->status === 'in_progress') {
                return;
            }

            if ($lockedSession->status !== 'ready') {
                throw ValidationException::withMessages([
                    'session' => 'Sesi ini tidak dapat dimulai.',
                ]);
            }

            $lockedSession->update([
                'status' => 'in_progress',
                'started_at' => now(),
                'ended_at' => null,
                'duration_seconds' => 0,
                'is_paused' => false,
                'paused_at' => null,
                'total_paused_seconds' => 0,
            ]);
        });

        return redirect()
            ->route('workout.sessions.show', $session)
            ->with('success', 'Workout dimulai! Selamat latihan.');
    }

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN SESI
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request,
        WorkoutSession $session
    ) {
        $this->authorizeSession($request, $session);

        $session->load([
            'exercises.exercise',
            'exercises.sets',
        ]);

        return view(
            'workout.sessions.show',
            compact('session')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UBAH URUTAN GERAKAN - PERBAIKAN ERROR 500
    |--------------------------------------------------------------------------
    */

    public function reorderExercises(
        Request $request,
        WorkoutSession $session
    ) {
        $this->authorizeSession($request, $session);

        $data = $request->validate([
            'exercise_ids' => [
                'required',
                'array',
                'min:1',
            ],
            'exercise_ids.*' => [
                'required',
                'integer',
                'distinct',
            ],
        ]);

        $requestedIds = array_map(
            'intval',
            array_values($data['exercise_ids'])
        );

        DB::transaction(function () use (
            $session,
            $requestedIds
        ) {
            /*
            |--------------------------------------------------------------------------
            | KUNCI SESI AGAR TIDAK BENTROK
            |--------------------------------------------------------------------------
            */

            $lockedSession = WorkoutSession::query()
                ->whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !in_array(
                    $lockedSession->status,
                    ['ready', 'in_progress'],
                    true
                )
            ) {
                throw ValidationException::withMessages([
                    'exercise_ids' =>
                        'Urutan tidak bisa diubah karena sesi sudah selesai.',
                ]);
            }

            if ($lockedSession->is_paused) {
                throw ValidationException::withMessages([
                    'exercise_ids' =>
                        'Tekan Resume sebelum mengubah urutan gerakan.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | AMBIL SEMUA GERAKAN MILIK SESI
            |--------------------------------------------------------------------------
            */

            $exercises = $lockedSession->exercises()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $existingIds = $exercises
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            /*
            |--------------------------------------------------------------------------
            | VALIDASI SEMUA ID
            |--------------------------------------------------------------------------
            */

            $requestedSorted = $requestedIds;
            $existingSorted = $existingIds;

            sort($requestedSorted, SORT_NUMERIC);
            sort($existingSorted, SORT_NUMERIC);

            if ($requestedSorted !== $existingSorted) {
                throw ValidationException::withMessages([
                    'exercise_ids' =>
                        'Daftar gerakan tidak valid. Muat ulang halaman.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | AMBIL STATUS SEMUA SET
            |--------------------------------------------------------------------------
            */

            $sets = WorkoutSessionSet::query()
                ->whereIn(
                    'workout_session_exercise_id',
                    $existingIds
                )
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            /*
            |--------------------------------------------------------------------------
            | GERAKAN YANG SUDAH DIMULAI TIDAK BOLEH DIPINDAH
            |--------------------------------------------------------------------------
            */

            foreach ($existingIds as $oldIndex => $exerciseId) {
                $newIndex = array_search(
                    $exerciseId,
                    $requestedIds,
                    true
                );

                $hasStartedSet = $sets->contains(
                    function ($set) use ($exerciseId) {
                        return
                            (int) $set->workout_session_exercise_id
                                === $exerciseId
                            &&
                            (
                                $set->status !== 'pending'
                                || (bool) $set->is_completed
                                || $set->started_at !== null
                            );
                    }
                );

                if (
                    $hasStartedSet &&
                    $newIndex !== $oldIndex
                ) {
                    throw ValidationException::withMessages([
                        'exercise_ids' =>
                            'Gerakan yang sudah dimulai tidak boleh dipindahkan.',
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | NOMOR URUT SEMENTARA
            |--------------------------------------------------------------------------
            */

            $temporaryOrder = max(
                (int) $exercises->max('sort_order'),
                count($existingIds)
            ) + count($existingIds) + 1;

            foreach ($exercises as $index => $exercise) {
                $exercise->update([
                    'sort_order' => $temporaryOrder + $index,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN URUTAN BARU
            |--------------------------------------------------------------------------
            */

            foreach ($requestedIds as $index => $exerciseId) {
                $exercise = $exercises->firstWhere(
                    'id',
                    $exerciseId
                );

                $exercise->update([
                    'sort_order' => $index + 1,
                ]);
            }
        });

        return redirect()
            ->route('workout.sessions.show', $session)
            ->with(
                'success',
                'Urutan gerakan berhasil diperbarui!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI KEPEMILIKAN SESI
    |--------------------------------------------------------------------------
    */

    private function authorizeSession(
        Request $request,
        WorkoutSession $session
    ): void {
        abort_unless(
            (int) $session->user_id ===
                (int) $request->user()->id,
            403
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI SET MILIK SESI
    |--------------------------------------------------------------------------
    */

    private function authorizeSet(
        WorkoutSession $session,
        WorkoutSessionSet $set
    ): void {
        $belongs = $set->sessionExercise()
            ->where('workout_session_id', $session->id)
            ->exists();

        abort_unless($belongs, 404);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI SESI SEBELUM AKTIVITAS SET
    |--------------------------------------------------------------------------
    */

    private function ensureSessionCanWorkout(
        WorkoutSession $session
    ): void {
        if ($session->status !== 'in_progress') {
            throw ValidationException::withMessages([
                'session' => 'Workout belum dimulai atau sudah selesai.',
            ]);
        }

        if ($session->is_paused) {
            throw ValidationException::withMessages([
                'session' => 'Sesi sedang dijeda. Tekan Resume terlebih dahulu.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL SET BERDASARKAN URUTAN GERAKAN
    |--------------------------------------------------------------------------
    */

    private function orderedSets(WorkoutSession $session)
    {
        return WorkoutSessionSet::query()
            ->join(
                'workout_session_exercises as wse',
                'workout_session_sets.workout_session_exercise_id',
                '=',
                'wse.id'
            )
            ->where('wse.workout_session_id', $session->id)
            ->orderBy('wse.sort_order')
            ->orderBy('wse.id')
            ->orderBy('workout_session_sets.set_number')
            ->select('workout_session_sets.*')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | PAUSE WORKOUT
    |--------------------------------------------------------------------------
    */

    public function pauseSession(
        Request $request,
        WorkoutSession $session
    ) {
        $this->authorizeSession($request, $session);

        DB::transaction(function () use ($session) {
            $lockedSession = WorkoutSession::query()
                ->whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSession->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'session' => 'Workout belum dimulai atau sudah selesai.',
                ]);
            }

            if ($lockedSession->is_paused) {
                throw ValidationException::withMessages([
                    'session' => 'Sesi latihan sudah dalam keadaan Pause.',
                ]);
            }

            $lockedSession->update([
                'is_paused' => true,
                'paused_at' => now(),
            ]);
        });

        return redirect()
            ->route('workout.sessions.show', $session)
            ->with('success', 'Sesi latihan berhasil dijeda.');
    }

    /*
    |--------------------------------------------------------------------------
    | RESUME WORKOUT
    |--------------------------------------------------------------------------
    */

    public function resumeSession(
        Request $request,
        WorkoutSession $session
    ) {
        $this->authorizeSession($request, $session);

        DB::transaction(function () use ($session) {
            $lockedSession = WorkoutSession::query()
                ->whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSession->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'session' => 'Workout belum dimulai atau sudah selesai.',
                ]);
            }

            if (
                !$lockedSession->is_paused ||
                !$lockedSession->paused_at
            ) {
                throw ValidationException::withMessages([
                    'session' => 'Sesi latihan tidak sedang dijeda.',
                ]);
            }

            $resumedAt = now();

            $pausedSeconds = max(
                0,
                (int) round(
                    $lockedSession->paused_at->diffInSeconds(
                        $resumedAt,
                        true
                    )
                )
            );

            /*
            |--------------------------------------------------------------------------
            | SESUAIKAN STOPWATCH SET YANG SEDANG BERJALAN
            |--------------------------------------------------------------------------
            */

            $runningSets = WorkoutSessionSet::query()
                ->whereHas(
                    'sessionExercise',
                    function ($query) use ($lockedSession) {
                        $query->where(
                            'workout_session_id',
                            $lockedSession->id
                        );
                    }
                )
                ->where('status', 'running')
                ->lockForUpdate()
                ->get();

            foreach ($runningSets as $runningSet) {
                if ($runningSet->started_at) {
                    $runningSet->update([
                        'started_at' => $runningSet->started_at
                            ->copy()
                            ->addSeconds($pausedSeconds),
                    ]);
                }
            }

            $lockedSession->update([
                'is_paused' => false,
                'paused_at' => null,
                'total_paused_seconds' =>
                    (int) $lockedSession->total_paused_seconds
                    + $pausedSeconds,
            ]);
        });

        return redirect()
            ->route('workout.sessions.show', $session)
            ->with('success', 'Sesi latihan dilanjutkan!');
    }

    /*
    |--------------------------------------------------------------------------
    | MULAI SET
    |--------------------------------------------------------------------------
    */

    public function startSet(
        Request $request,
        WorkoutSession $session,
        WorkoutSessionSet $set
    ) {
        $this->authorizeSession($request, $session);
        $this->authorizeSet($session, $set);

        DB::transaction(function () use ($session, $set) {
            $lockedSession = WorkoutSession::query()
                ->whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureSessionCanWorkout($lockedSession);

            $lockedSet = WorkoutSessionSet::query()
                ->whereKey($set->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedSet->is_completed ||
                $lockedSet->status !== 'pending'
            ) {
                throw ValidationException::withMessages([
                    'set' => 'Set ini tidak dapat dimulai.',
                ]);
            }

            $sets = $this->orderedSets($lockedSession);

            $index = $sets->search(
                fn ($item) =>
                    (int) $item->id === (int) $lockedSet->id
            );

            if ($index === false) {
                abort(404);
            }

            /*
            |--------------------------------------------------------------------------
            | WAJIB SELESAIKAN SEMUA SET SEBELUMNYA
            |--------------------------------------------------------------------------
            */

            foreach ($sets->take($index) as $previous) {
                if (!$previous->is_completed) {
                    throw ValidationException::withMessages([
                        'set' => 'Selesaikan semua set sebelumnya terlebih dahulu.',
                    ]);
                }
            }

            if ($sets->contains(function ($item) {
                return in_array(
                    $item->status,
                    ['running', 'logging'],
                    true
                );
            })) {
                throw ValidationException::withMessages([
                    'set' => 'Selesaikan set aktif terlebih dahulu.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | ISTIRAHAT WAJIB 120 DETIK
            |--------------------------------------------------------------------------
            */

            $previous = $sets->get($index - 1);

            if (
                $previous &&
                $previous->rest_ends_at &&
                now()->lt($previous->rest_ends_at)
            ) {
                throw ValidationException::withMessages([
                    'set' => 'Istirahat 2 menit belum selesai.',
                ]);
            }

            $lockedSet->update([
                'status' => 'running',
                'started_at' => now(),
                'ended_at' => null,
                'duration_seconds' => null,
            ]);
        });

        return redirect()->route(
            'workout.sessions.show',
            $session
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SELESAIKAN SET
    |--------------------------------------------------------------------------
    */

    public function finishSet(
        Request $request,
        WorkoutSession $session,
        WorkoutSessionSet $set
    ) {
        $this->authorizeSession($request, $session);
        $this->authorizeSet($session, $set);

        DB::transaction(function () use ($session, $set) {
            $lockedSession = WorkoutSession::query()
                ->whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureSessionCanWorkout($lockedSession);

            $lockedSet = WorkoutSessionSet::query()
                ->whereKey($set->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedSet->status !== 'running' ||
                !$lockedSet->started_at
            ) {
                throw ValidationException::withMessages([
                    'set' => 'Set belum dimulai atau sudah dihentikan.',
                ]);
            }

            $endedAt = now();

            $seconds = max(
                0,
                (int) round(
                    $lockedSet->started_at->diffInSeconds(
                        $endedAt,
                        true
                    )
                )
            );

            $lockedSet->update([
                'status' => 'logging',
                'ended_at' => $endedAt,
                'duration_seconds' => $seconds,
            ]);
        });

        return redirect()->route(
            'workout.sessions.show',
            $session
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN HASIL SET
    |--------------------------------------------------------------------------
    */

    public function saveSetResult(
        Request $request,
        WorkoutSession $session,
        WorkoutSessionSet $set
    ) {
        $this->authorizeSession($request, $session);
        $this->authorizeSet($session, $set);

        $data = $request->validate([
            'repetitions' => [
                'required',
                'integer',
                'min:1',
                'max:1000',
            ],
            'weight_kg' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999',
            ],
        ]);

        DB::transaction(function () use ($session, $set, $data) {
            $lockedSession = WorkoutSession::query()
                ->whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureSessionCanWorkout($lockedSession);

            $lockedSet = WorkoutSessionSet::query()
                ->whereKey($set->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedSet->is_completed ||
                $lockedSet->status !== 'logging'
            ) {
                throw ValidationException::withMessages([
                    'set' => 'Selesaikan latihan set sebelum menyimpan hasil.',
                ]);
            }

            $sets = $this->orderedSets($lockedSession);

            $index = $sets->search(
                fn ($item) =>
                    (int) $item->id === (int) $lockedSet->id
            );

            if ($index === false) {
                abort(404);
            }

            $hasNextSet = $sets->get($index + 1) !== null;

            $lockedSet->update([
                'repetitions' => $data['repetitions'],
                'weight_kg' => $data['weight_kg'] ?? null,
                'is_completed' => true,
                'completed_at' => now(),
                'status' => 'completed',
                'rest_ends_at' => $hasNextSet
                    ? now()->addSeconds(self::REST_SECONDS)
                    : null,
            ]);
        });

        return redirect()
            ->route('workout.sessions.show', $session)
            ->with('success', 'Set berhasil disimpan!');
    }

    /*
    |--------------------------------------------------------------------------
    | SELESAIKAN WORKOUT
    |--------------------------------------------------------------------------
    */

    public function finishSession(
        Request $request,
        WorkoutSession $session
    ) {
        $this->authorizeSession($request, $session);

        DB::transaction(function () use ($session) {
            $lockedSession = WorkoutSession::query()
                ->whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureSessionCanWorkout($lockedSession);

            /*
            |--------------------------------------------------------------------------
            | CEGAH SELESAI KETIKA MASIH ADA SET AKTIF
            |--------------------------------------------------------------------------
            */

            $unfinishedActiveSet = WorkoutSessionSet::query()
                ->whereHas(
                    'sessionExercise',
                    function ($query) use ($lockedSession) {
                        $query->where(
                            'workout_session_id',
                            $lockedSession->id
                        );
                    }
                )
                ->whereIn('status', [
                    'running',
                    'logging',
                ])
                ->exists();

            if ($unfinishedActiveSet) {
                throw ValidationException::withMessages([
                    'session' => 'Masih ada set aktif. Selesaikan set dan simpan hasilnya terlebih dahulu.',
                ]);
            }

            $endedAt = now();

            $elapsedSeconds = $lockedSession->started_at
                ? max(
                    0,
                    (int) round(
                        $lockedSession->started_at->diffInSeconds(
                            $endedAt,
                            true
                        )
                    )
                )
                : 0;

            $activeSeconds = max(
                0,
                $elapsedSeconds
                - (int) $lockedSession->total_paused_seconds
            );

            $lockedSession->update([
                'status' => 'completed',
                'ended_at' => $endedAt,
                'duration_seconds' => $activeSeconds,
                'is_paused' => false,
                'paused_at' => null,
            ]);
        });

        return redirect()
            ->route('workout.sessions.show', $session)
            ->with(
                'success',
                'Sesi latihan selesai! Semua hasil yang telah dicatat berhasil disimpan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | BLOKIR PENYIMPANAN SET CARA LAMA
    |--------------------------------------------------------------------------
    */

    public function updateSet(
        Request $request,
        WorkoutSession $session,
        WorkoutSessionSet $set
    ) {
        $this->authorizeSession($request, $session);
        $this->authorizeSet($session, $set);

        throw ValidationException::withMessages([
            'set' => 'Gunakan alur Mulai Set, Selesaikan Set, lalu Simpan Hasil.',
        ]);
    }
}
