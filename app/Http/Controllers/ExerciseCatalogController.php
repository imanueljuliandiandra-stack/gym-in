<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExerciseCatalogController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'muscle' => [
                'nullable',
                Rule::in([
                    'chest', 'back', 'shoulder',
                    'tricep', 'bicep', 'legs',
                    'forearm', 'abs', 'glutes',
                ]),
            ],
            'location' => [
                'nullable',
                Rule::in(['gym', 'home']),
            ],
        ]);

        $search = trim($filters['search'] ?? '');
        $muscle = $filters['muscle'] ?? '';
        $location = $filters['location'] ?? '';

        $exercises = Exercise::query()
            ->where('status', 'published')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->when($muscle !== '', function ($query) use ($muscle) {
                $query->where('muscle_group', $muscle);
            })
            ->when($location !== '', function ($query) use ($location) {
                $query->whereIn('workout_location', [
                    $location,
                    'both',
                ]);
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $muscleOptions = [
            'chest' => 'Chest',
            'back' => 'Back',
            'shoulder' => 'Shoulder',
            'tricep' => 'Tricep',
            'bicep' => 'Bicep',
            'legs' => 'Legs',
            'forearm' => 'Forearm',
            'abs' => 'Abs',
            'glutes' => 'Glutes',
        ];

        return view('exercises.index', compact(
            'exercises',
            'search',
            'muscle',
            'location',
            'muscleOptions'
        ));
    }
}
