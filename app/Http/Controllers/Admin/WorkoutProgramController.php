<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\WorkoutProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WorkoutProgramController extends Controller
{
    private const TEMPLATES = [
        3 => ['full_body', 'full_body', 'full_body'],
        5 => ['push', 'pull', 'legs', 'upper', 'lower'],
        6 => ['push', 'pull', 'legs', 'push', 'pull', 'legs'],
    ];

    /*
    |--------------------------------------------------------------------------
    | DAFTAR PROGRAM
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        $programs = WorkoutProgram::query()
            ->withCount('days')
            ->latest()
            ->paginate(10);

        return view(
            'admin.workout-programs.index',
            compact('programs')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM BUAT PROGRAM
    |--------------------------------------------------------------------------
    */

    public function create(): View
    {
        $exercises = Exercise::query()
            ->where('status', 'published')
            ->orderBy('name')
            ->get();

        return view(
            'admin.workout-programs.create',
            compact('exercises')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PROGRAM BARU
    |--------------------------------------------------------------------------
    */

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProgramData($request);

        DB::transaction(function () use ($data) {
            $program = WorkoutProgram::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'workout_location' => $data['workout_location'],
                'days_per_week' => (int) $data['days_per_week'],
                'is_active' => false,
            ]);

            $this->saveProgramDays($program, $data['days']);
        });

        return redirect()
            ->route('admin.workout-programs.index')
            ->with(
                'success',
                'Program berhasil dibuat sebagai Draft.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PROGRAM
    |--------------------------------------------------------------------------
    |
    | Gerakan dipilih dari katalog yang Published.
    | Data program dan gerakannya dimuat untuk diedit.
    |
    */

    public function edit(WorkoutProgram $workoutProgram): View
    {
        $workoutProgram->load([
            'days.exercises.exercise',
        ]);

        $exercises = Exercise::query()
            ->where('status', 'published')
            ->orderBy('name')
            ->get();

        return view(
            'admin.workout-programs.edit',
            compact('workoutProgram', 'exercises')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PROGRAM
    |--------------------------------------------------------------------------
    |
    | Admin bisa mengubah:
    | - Nama dan deskripsi program
    | - Nama setiap sesi
    | - Gerakan pada setiap sesi
    | - Set, repetisi, waktu istirahat
    | - Urutan gerakan
    |
    | Lokasi dan frekuensi tetap mengikuti template awal.
    | Untuk lokasi atau frekuensi berbeda, buat program baru.
    |
    | Data sesi Workout milik User tidak ikut dihapus.
    |
    */

    public function update(
        Request $request,
        WorkoutProgram $workoutProgram
    ): RedirectResponse {
        $data = $this->validateProgramData($request);

        if (
            $data['workout_location'] !==
            $workoutProgram->workout_location
        ) {
            throw ValidationException::withMessages([
                'workout_location' =>
                    'Lokasi latihan tidak dapat diubah. Buat program baru untuk lokasi berbeda.',
            ]);
        }

        if (
            (int) $data['days_per_week'] !==
            (int) $workoutProgram->days_per_week
        ) {
            throw ValidationException::withMessages([
                'days_per_week' =>
                    'Frekuensi program tidak dapat diubah. Buat program baru untuk frekuensi berbeda.',
            ]);
        }

        DB::transaction(function () use (
            $workoutProgram,
            $data
        ) {
            $program = WorkoutProgram::query()
                ->whereKey($workoutProgram->id)
                ->lockForUpdate()
                ->firstOrFail();

            $program->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
            ]);

            $this->saveProgramDays(
                $program,
                $data['days']
            );
        });

        return redirect()
            ->route('admin.workout-programs.index')
            ->with(
                'success',
                'Program Workout berhasil diperbarui.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI DATA PROGRAM
    |--------------------------------------------------------------------------
    |
    | Digunakan oleh Create dan Edit.
    | Mempertahankan aturan template lama.
    |
    */

    private function validateProgramData(
        Request $request
    ): array {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'workout_location' => [
                'required',
                Rule::in(['gym', 'home']),
            ],

            'days_per_week' => [
                'required',
                'integer',
                Rule::in([3, 5, 6]),
            ],

            'days' => [
                'required',
                'array',
                'size:' . $request->input('days_per_week'),
            ],

            'days.*.workout_type' => [
                'required',
                Rule::in([
                    'full_body',
                    'push',
                    'pull',
                    'legs',
                    'upper',
                    'lower',
                ]),
            ],

            'days.*.name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'days.*.exercises' => [
                'required',
                'array',
                'min:1',
            ],

            'days.*.exercises.*.exercise_id' => [
                'required',
                'integer',
                Rule::exists('exercises', 'id')
                    ->where('status', 'published'),
            ],

            'days.*.exercises.*.sets' => [
                'required',
                'integer',
                'min:1',
                'max:10',
            ],

            'days.*.exercises.*.repetitions' => [
                'required',
                'string',
                'max:30',
            ],

            'days.*.exercises.*.rest_seconds' => [
                'required',
                'integer',
                'min:0',
                'max:600',
            ],
        ]);

        $daysPerWeek = (int) $data['days_per_week'];

        $expectedTypes = self::TEMPLATES[$daysPerWeek];

        /*
        |--------------------------------------------------------------------------
        | VALIDASI URUTAN SESI
        |--------------------------------------------------------------------------
        */

        if (
            array_keys($data['days']) !==
            range(0, $daysPerWeek - 1)
        ) {
            throw ValidationException::withMessages([
                'days' => 'Susunan sesi latihan tidak valid.',
            ]);
        }

        foreach ($data['days'] as $index => $dayData) {
            if (
                $dayData['workout_type'] !==
                $expectedTypes[$index]
            ) {
                throw ValidationException::withMessages([
                    'days' =>
                        'Urutan sesi tidak sesuai dengan template.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | CEGAH GERAKAN GANDA DALAM SATU SESI
            |--------------------------------------------------------------------------
            */

            $exerciseIds = array_map(
                'intval',
                array_column(
                    $dayData['exercises'],
                    'exercise_id'
                )
            );

            if (
                count($exerciseIds) !==
                count(array_unique($exerciseIds))
            ) {
                throw ValidationException::withMessages([
                    'days' =>
                        'Ada gerakan ganda pada sesi ' .
                        ($index + 1) . '.',
                ]);
            }

            /*
             * Pastikan indeks gerakan berurutan.
             * Urutan input menentukan sort_order.
             */

            if (
                array_keys($dayData['exercises']) !==
                range(0, count($dayData['exercises']) - 1)
            ) {
                throw ValidationException::withMessages([
                    'days' =>
                        'Urutan gerakan pada sesi ' .
                        ($index + 1) .
                        ' tidak valid.',
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KATALOG DAN LOKASI
        |--------------------------------------------------------------------------
        */

        $selectedIds = collect($data['days'])
            ->flatMap(
                fn ($day) => collect($day['exercises'])
                    ->pluck('exercise_id')
            )
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $validIds = Exercise::query()
            ->whereIn('id', $selectedIds)
            ->where('status', 'published')
            ->whereIn('workout_location', [
                $data['workout_location'],
                'both',
            ])
            ->pluck('id')
            ->map(fn ($id) => (int) $id);

        if ($validIds->count() !== $selectedIds->count()) {
            throw ValidationException::withMessages([
                'days' =>
                    'Ada gerakan yang tidak tersedia atau tidak sesuai lokasi latihan.',
            ]);
        }

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN SESI DAN GERAKAN PROGRAM
    |--------------------------------------------------------------------------
    |
    | Saat membuat program:
    | - Buat sesi baru beserta gerakannya.
    |
    | Saat mengedit program:
    | - Pertahankan ID sesi yang sudah ada.
    | - Perbarui informasi sesi.
    | - Ganti susunan gerakan di template program.
    |
    | WorkoutSession yang sudah dibuat User
    | tidak diubah oleh proses ini.
    |
    */

    private function saveProgramDays(
        WorkoutProgram $program,
        array $daysData
    ): void {
        $existingDays = $program->days()
            ->orderBy('session_order')
            ->get();

        foreach ($daysData as $dayIndex => $dayData) {
            $sessionOrder = $dayIndex + 1;

            $day = $existingDays->firstWhere(
                'session_order',
                $sessionOrder
            );

            if ($day) {
                $day->update([
                    'workout_type' =>
                        $dayData['workout_type'],
                    'name' =>
                        $dayData['name'] ?? null,
                ]);

                // Hanya hapus gerakan dari template.
                $day->exercises()->delete();
            } else {
                $day = $program->days()->create([
                    'session_order' => $sessionOrder,
                    'workout_type' =>
                        $dayData['workout_type'],
                    'name' =>
                        $dayData['name'] ?? null,
                ]);
            }

            foreach (
                $dayData['exercises']
                as $exerciseIndex => $exerciseData
            ) {
                $day->exercises()->create([
                    'exercise_id' =>
                        (int) $exerciseData['exercise_id'],
                    'sets' =>
                        (int) $exerciseData['sets'],
                    'repetitions' =>
                        $exerciseData['repetitions'],
                    'rest_seconds' =>
                        (int) $exerciseData['rest_seconds'],
                    'sort_order' =>
                        $exerciseIndex + 1,
                ]);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AKTIFKAN PROGRAM
    |--------------------------------------------------------------------------
    */

    public function activate(
        WorkoutProgram $workoutProgram
    ): RedirectResponse {
        $error = DB::transaction(function () use ($workoutProgram) {

            $programs = WorkoutProgram::query()
                ->where(
                    'workout_location',
                    $workoutProgram->workout_location
                )
                ->where(
                    'days_per_week',
                    $workoutProgram->days_per_week
                )
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $program = $programs->firstWhere(
                'id',
                $workoutProgram->id
            );

            if (!$program) {
                return 'Program tidak ditemukan.';
            }

            $program->load('days.exercises.exercise');

            $expected = self::TEMPLATES[
                (int) $program->days_per_week
            ] ?? null;

            if (!$expected) {
                return 'Frekuensi latihan tidak valid.';
            }

            $days = $program->days
                ->sortBy('session_order')
                ->values();

            if ($days->count() !== count($expected)) {
                return 'Jumlah sesi belum lengkap.';
            }

            foreach ($days as $index => $day) {
                if (
                    (int) $day->session_order !==
                        $index + 1 ||
                    $day->workout_type !== $expected[$index]
                ) {
                    return 'Susunan sesi tidak sesuai template.';
                }

                if ($day->exercises->isEmpty()) {
                    return 'Masih ada sesi tanpa gerakan.';
                }

                $usedIds = [];

                foreach ($day->exercises as $item) {
                    $exercise = $item->exercise;

                    if (
                        !$exercise ||
                        $exercise->status !== 'published' ||
                        !in_array(
                            $exercise->workout_location,
                            [
                                $program->workout_location,
                                'both',
                            ],
                            true
                        )
                    ) {
                        return 'Ada gerakan tidak aktif atau tidak sesuai lokasi.';
                    }

                    if (
                        in_array(
                            $item->exercise_id,
                            $usedIds
                        )
                    ) {
                        return 'Ada gerakan duplikat dalam satu sesi.';
                    }

                    $usedIds[] = $item->exercise_id;
                }
            }

            WorkoutProgram::query()
                ->where(
                    'workout_location',
                    $program->workout_location
                )
                ->where(
                    'days_per_week',
                    $program->days_per_week
                )
                ->where(
                    'id',
                    '!=',
                    $program->id
                )
                ->update([
                    'is_active' => false,
                ]);

            $program->update([
                'is_active' => true,
            ]);

            return null;
        });

        if ($error !== null) {
            return redirect()
                ->route('admin.workout-programs.index')
                ->with('error', $error);
        }

        return redirect()
            ->route('admin.workout-programs.index')
            ->with(
                'success',
                'Program Workout berhasil diaktifkan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | NONAKTIFKAN PROGRAM
    |--------------------------------------------------------------------------
    */

    public function deactivate(
        WorkoutProgram $workoutProgram
    ): RedirectResponse {
        $workoutProgram->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.workout-programs.index')
            ->with(
                'success',
                'Program Workout berhasil dinonaktifkan.'
            );
    }
}
