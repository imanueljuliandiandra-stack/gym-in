<?php

namespace App\Http\Controllers;

use App\Models\WeightLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WeightTrackingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | WEIGHT TRACKING DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = $request->user();

        $profile = $user->fitnessProfile;

        if (!$profile) {
            return redirect()->route('onboarding');
        }

        $today = Carbon::now('Asia/Jakarta');

        $weightLogs = $user->weightLogs()
            ->latestRecorded()
            ->get();

        $latestLog = $weightLogs->first();

        $previousLog = $weightLogs->skip(1)->first();

        $latestWeight = $latestLog
            ? (float) $latestLog->weight_kg
            : (float) $profile->weight_kg;

        $startingWeight = $weightLogs->isNotEmpty()
            ? (float) $weightLogs->last()->weight_kg
            : (float) $profile->weight_kg;

        $targetWeight = $profile->target_weight_kg !== null
            ? (float) $profile->target_weight_kg
            : null;

        $weightChange = $latestLog && $previousLog
            ? round(
                (float) $latestLog->weight_kg -
                (float) $previousLog->weight_kg,
                2
            )
            : null;

        $distanceToTarget = $targetWeight !== null
            ? round($targetWeight - $latestWeight, 2)
            : null;

        /*
        |--------------------------------------------------------------------------
        | PENGINGAT TIMBANG MINGGUAN
        |--------------------------------------------------------------------------
        */

        $lastRecordedDate = $latestLog
            ? $latestLog->recorded_date->copy()->startOfDay()
            : null;

        $daysSinceLastWeighIn = $lastRecordedDate
            ? (int) $lastRecordedDate->diffInDays($today->copy()->startOfDay())
            : null;

        $needsWeighIn = $lastRecordedDate === null
            || $lastRecordedDate->lessThanOrEqualTo(
                $today->copy()->subDays(7)->startOfDay()
            );

        /*
        |--------------------------------------------------------------------------
        | DATA GRAFIK
        |--------------------------------------------------------------------------
        */

        $chartLogs = $weightLogs
            ->sortBy('recorded_date')
            ->values();

        $chartData = $chartLogs->map(function ($log) {
            return [
                'date' => $log->recorded_date->format('Y-m-d'),
                'label' => $log->recorded_date->format('d/m/Y'),
                'weight' => (float) $log->weight_kg,
            ];
        })->values();

        return view('weight-tracking.index', compact(
            'profile',
            'today',
            'weightLogs',
            'latestLog',
            'latestWeight',
            'startingWeight',
            'targetWeight',
            'weightChange',
            'distanceToTarget',
            'daysSinceLastWeighIn',
            'needsWeighIn',
            'chartData'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN ATAU PERBARUI BERAT BADAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $data = $request->validate([
            'weight_kg' => [
                'required',
                'numeric',
                'between:20,500',
            ],

            'recorded_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:' . $today,
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $user = $request->user();

        if (!$user->fitnessProfile) {
            return redirect()->route('onboarding');
        }

        $existingLog = $user->weightLogs()
            ->whereDate('recorded_date', $data['recorded_date'])
            ->first();

        if ($existingLog) {
            $existingLog->update([
                'weight_kg' => $data['weight_kg'],
                'notes' => $data['notes'] ?? null,
            ]);

            $message = 'Catatan berat badan berhasil diperbarui!';
        } else {
            $user->weightLogs()->create([
                'weight_kg' => $data['weight_kg'],
                'recorded_date' => $data['recorded_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            $message = 'Berat badan berhasil dicatat!';
        }

        return redirect()
            ->route('weight-tracking.index')
            ->with('success', $message);
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS CATATAN BERAT BADAN
    |--------------------------------------------------------------------------
    */

    public function destroy(Request $request, WeightLog $weightLog)
    {
        abort_unless(
            (int) $weightLog->user_id === (int) $request->user()->id,
            403
        );

        $weightLog->delete();

        return redirect()
            ->route('weight-tracking.index')
            ->with(
                'success',
                'Catatan berat badan berhasil dihapus!'
            );
    }
}
