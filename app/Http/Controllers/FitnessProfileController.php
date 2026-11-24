<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class FitnessProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ONBOARDING
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        if ($request->user()->fitnessProfile()->exists()) {
            return redirect()->route('dashboard');
        }

        return view('onboarding');
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request, true);

        $request->user()
            ->fitnessProfile()
            ->firstOrCreate([], $data);

        return redirect()->route('dashboard');
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN EDIT PROFIL
    |--------------------------------------------------------------------------
    */

    public function edit(Request $request)
    {
        $user = $request->user();

        $profile = $user->fitnessProfile;

        if (!$profile) {
            return redirect()->route('onboarding');
        }

        $latestWeightLog = $user
            ->weightLogs()
            ->latestRecorded()
            ->first();

        $currentWeight = $latestWeightLog
            ? (float) $latestWeightLog->weight_kg
            : (float) $profile->weight_kg;

        return view('profile.edit', compact(
            'user',
            'profile',
            'latestWeightLog',
            'currentWeight'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | PERBARUI PROFIL AKUN DAN FITNESS
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $user = $request->user();

        $profile = $user->fitnessProfile;

        if (!$profile) {
            return redirect()->route('onboarding');
        }

        /*
         * Data fitness.
         * Berat badan tidak diedit dari halaman ini.
         */

        $fitnessData = $this->validatedData(
            $request,
            false
        );

        /*
         * Data akun.
         * Email tidak dapat diubah dari halaman profil.
         */

        $accountData = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'remove_avatar' => [
                'nullable',
                'boolean',
            ],
        ]);

        $newName = trim($accountData['name']);

        $oldAvatarPath = $user->avatar_path;
        $newAvatarPath = null;

        $removeAvatar = $request->boolean(
            'remove_avatar'
        );

        /*
         * Upload foto baru.
         */

        if ($request->hasFile('avatar')) {
            $newAvatarPath = $request
                ->file('avatar')
                ->store('avatars', 'public');

            if (!$newAvatarPath) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'avatar' => 'Foto profil gagal disimpan.',
                    ]);
            }
        }

        /*
         * Simpan data akun dan fitness dalam
         * satu transaksi database.
         */

        try {
            DB::transaction(function () use (
                $user,
                $profile,
                $fitnessData,
                $newName,
                $newAvatarPath,
                $removeAvatar
            ) {
                /*
                 * PERBARUI AKUN
                 */

                $user->name = $newName;

                if ($newAvatarPath !== null) {
                    $user->avatar_path = $newAvatarPath;
                } elseif ($removeAvatar) {
                    $user->avatar_path = null;
                }

                $user->save();

                /*
                 * PERBARUI DATA FITNESS
                 */

                $oldDays = (int) $profile
                    ->workout_days_per_week;

                $newDays = (int) $fitnessData[
                    'workout_days_per_week'
                ];

                $oldLocation = $profile
                    ->workout_location;

                $newLocation = $fitnessData[
                    'workout_location'
                ];

                $profile->update($fitnessData);

                /*
                 * FREKUENSI LATIHAN BERUBAH
                 */

                if ($oldDays !== $newDays) {
                    $templates = [
                        3 => [
                            1 => 'full_body',
                            3 => 'full_body',
                            5 => 'full_body',
                        ],

                        5 => [
                            1 => 'push',
                            2 => 'pull',
                            3 => 'legs',
                            4 => 'upper',
                            5 => 'lower',
                        ],

                        6 => [
                            1 => 'push',
                            2 => 'pull',
                            3 => 'legs',
                            4 => 'push',
                            5 => 'pull',
                            6 => 'legs',
                        ],
                    ];

                    /*
                     * Hanya jadwal mingguan yang
                     * dibuat ulang.
                     *
                     * Riwayat latihan tidak dihapus.
                     */

                    $user->workoutSchedules()->delete();

                    foreach (
                        $templates[$newDays] as $day => $type
                    ) {
                        $user->workoutSchedules()->create([
                            'day_of_week' => $day,
                            'workout_type' => $type,
                            'workout_location' => $newLocation,
                        ]);
                    }
                }

                /*
                 * HANYA TEMPAT LATIHAN BERUBAH
                 */

                elseif ($oldLocation !== $newLocation) {
                    $user->workoutSchedules()->update([
                        'workout_location' => $newLocation,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            /*
             * Jika database gagal, hapus
             * file baru yang sudah diunggah.
             */

            if ($newAvatarPath !== null) {
                Storage::disk('public')
                    ->delete($newAvatarPath);
            }

            throw $exception;
        }

        /*
         * Hapus foto lama setelah transaksi
         * database berhasil.
         */

        if (
            ($newAvatarPath !== null || $removeAvatar) &&
            $oldAvatarPath &&
            $oldAvatarPath !== $newAvatarPath
        ) {
            try {
                Storage::disk('public')
                    ->delete($oldAvatarPath);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->route('profile.edit')
            ->with(
                'success',
                'Profil akun dan fitness berhasil diperbarui!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI DATA FITNESS
    |--------------------------------------------------------------------------
    */

    private function validatedData(
        Request $request,
        bool $isOnboarding = true
    ): array {
        $rules = [
            'age' => [
                'required',
                'integer',
                'between:13,100',
            ],

            'gender' => [
                'required',
                Rule::in(['male', 'female']),
            ],

            'height_cm' => [
                'required',
                'numeric',
                'between:100,250',
            ],

            'activity_level' => [
                'required',
                Rule::in([
                    'sedentary',
                    'light',
                    'moderate',
                    'high',
                ]),
            ],

            'goal' => [
                'required',
                Rule::in([
                    'bulking',
                    'cutting',
                    'maintenance',
                ]),
            ],

            'target_weight_kg' => [
                'nullable',
                'numeric',
                'between:20,400',
            ],

            'workout_location' => [
                'required',
                Rule::in(['gym', 'home']),
            ],

            'workout_days_per_week' => [
                'required',
                'integer',
                Rule::in([3, 5, 6]),
            ],
        ];

        if ($isOnboarding) {
            $rules['weight_kg'] = [
                'required',
                'numeric',
                'between:20,400',
            ];
        }

        return $request->validate($rules);
    }
}