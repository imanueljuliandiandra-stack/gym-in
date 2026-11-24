<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ExerciseController extends Controller
{
    public function index()
    {
        // Tampilkan maksimal 3 gerakan per halaman.
        $exercises = Exercise::orderBy('name')->paginate(3);

        return view('admin.exercises.index', compact('exercises'));
    }

    public function create()
    {
        return view('admin.exercises.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        $newFiles = [];

        try {
            // Upload foto jika Admin memilih foto.
            if ($request->hasFile('image')) {
                $data['image_path'] = $request->file('image')
                    ->store('exercises/images', 'public');

                $newFiles[] = $data['image_path'];
            }

            // Upload video jika Admin memilih video.
            if ($request->hasFile('video')) {
                $data['video_path'] = $request->file('video')
                    ->store('exercises/videos', 'public');

                $newFiles[] = $data['video_path'];
            }

            Exercise::create($data);
        } catch (\Throwable $error) {
            // Bersihkan file baru bila penyimpanan gagal.
            Storage::disk('public')->delete($newFiles);

            throw $error;
        }

        return redirect()
            ->route('admin.exercises.index')
            ->with('success', 'Gerakan berhasil ditambahkan!');
    }

    public function edit(Exercise $exercise)
    {
        return view('admin.exercises.edit', compact('exercise'));
    }

    public function update(Request $request, Exercise $exercise)
    {
        $data = $this->validatedData($request, $exercise);

        $newFiles = [];
        $oldImage = $exercise->image_path;
        $oldVideo = $exercise->video_path;

        try {
            // Ganti foto hanya jika ada foto baru.
            if ($request->hasFile('image')) {
                $data['image_path'] = $request->file('image')
                    ->store('exercises/images', 'public');

                $newFiles[] = $data['image_path'];
            }

            // Ganti video hanya jika ada video baru.
            if ($request->hasFile('video')) {
                $data['video_path'] = $request->file('video')
                    ->store('exercises/videos', 'public');

                $newFiles[] = $data['video_path'];
            }

            $exercise->update($data);
        } catch (\Throwable $error) {
            Storage::disk('public')->delete($newFiles);

            throw $error;
        }

        // Hapus file sebelumnya setelah update berhasil.
        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        if ($request->hasFile('video') && $oldVideo) {
            Storage::disk('public')->delete($oldVideo);
        }

        return redirect()
            ->route('admin.exercises.index')
            ->with('success', 'Gerakan berhasil diperbarui!');
    }

    public function archive(Exercise $exercise)
    {
        $exercise->update([
            'status' => 'archived',
        ]);

        return redirect()
            ->route('admin.exercises.index')
            ->with('success', 'Gerakan berhasil diarsipkan!');
    }

    public function restore(Exercise $exercise)
    {
        $exercise->update([
            'status' => 'draft',
        ]);

        return redirect()
            ->route('admin.exercises.index')
            ->with('success', 'Gerakan dikembalikan menjadi Draft.');
    }

    public function destroy(Exercise $exercise)
    {
        $filesToDelete = [];
        $failureMessage = null;

        DB::transaction(function () use ($exercise, &$filesToDelete, &$failureMessage) {
            // Lock row agar status tidak berubah selama proses penghapusan.
            $lockedExercise = Exercise::query()
                ->whereKey($exercise->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedExercise->status !== 'archived') {
                $failureMessage = 'Gerakan harus diarsipkan sebelum dapat dihapus permanen.';
                return;
            }

            // Blok jika digunakan program, baik program aktif maupun tidak aktif.
            $usedInProgram = DB::table('workout_program_day_exercises')
                ->where('exercise_id', $lockedExercise->id)
                ->exists();

            // Blok juga jika dipakai dalam sesi/riwayat latihan, agar data aman.
            $usedInSession = DB::table('workout_session_exercises')
                ->where('exercise_id', $lockedExercise->id)
                ->exists();

            if ($usedInProgram || $usedInSession) {
                $failureMessage = 'Gerakan tidak dapat dihapus karena masih digunakan dalam program atau riwayat workout. Lepaskan dari program jika memang aman, atau biarkan tetap diarsipkan.';
                return;
            }

            $filesToDelete = array_filter([
                $lockedExercise->image_path,
                $lockedExercise->video_path,
            ]);

            $lockedExercise->delete();
        });

        if ($failureMessage !== null) {
            return redirect()
                ->route('admin.exercises.index')
                ->with('error', $failureMessage);
        }

        // Hapus media hanya setelah record berhasil dihapus dari database.
        if ($filesToDelete !== []) {
            Storage::disk('public')->delete($filesToDelete);
        }

        return redirect()
            ->route('admin.exercises.index')
            ->with('success', 'Gerakan berhasil dihapus permanen!');
    }

    private function validatedData(
        Request $request,
        ?Exercise $exercise = null
    ): array {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('exercises', 'name')
                    ->ignore($exercise?->id),
            ],

            'muscle_group' => [
                'required',
                Rule::in([
                    'chest',
                    'back',
                    'shoulder',
                    'tricep',
                    'bicep',
                    'legs',
                    'forearm',
                    'abs',
                    'glutes',
                ]),
            ],

            'workout_location' => [
                'required',
                Rule::in(['gym', 'home', 'both']),
            ],

            'equipment' => [
                'nullable', 'string', 'max:255',
            ],

            'description' => [
                'nullable', 'string', 'max:5000',
            ],

            'instructions' => [
                'nullable', 'string', 'max:10000',
            ],

            'rest_seconds' => [
                'required', 'integer', 'between:0,600',
            ],

            'status' => [
                'required',
                Rule::in(['draft', 'published']),
            ],

            // FOTO: maksimal 5 MB
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            // VIDEO: maksimal 50 MB
            'video' => [
                'nullable',
                'file',
                'mimes:mp4',
                'max:51200',
            ],
        ]);
    }
}
