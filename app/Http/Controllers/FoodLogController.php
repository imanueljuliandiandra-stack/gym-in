<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\FoodLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FoodLogController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FORM CATAT MAKANAN DARI KATALOG
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $foods = Food::published()
            ->orderBy('name')
            ->get();

        $date = Carbon::now('Asia/Jakarta')->toDateString();

        return view('nutrition.food-logs.create', compact(
            'foods',
            'date'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN MAKANAN DARI KATALOG
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $data = $request->validate([
            'food_id' => [
                'required',
                'integer',
                Rule::exists('foods', 'id')
                    ->where('status', 'published'),
            ],
            'meal_type' => [
                'required',
                Rule::in([
                    'breakfast',
                    'lunch',
                    'dinner',
                    'snack',
                ]),
            ],
            'grams' => [
                'required',
                'numeric',
                'gt:0',
                'max:10000',
            ],
            'consumed_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:' . $today,
            ],
        ]);

        DB::transaction(function () use ($request, $data) {
            $food = Food::published()
                ->whereKey($data['food_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $calculated = $food->nutritionForGrams(
                (float) $data['grams']
            );

            FoodLog::create([
                'user_id' => $request->user()->id,
                'food_id' => $food->id,
                'food_name' => $food->name,
                'meal_type' => $data['meal_type'],
                'consumed_date' => $data['consumed_date'],
                'grams' => (float) $data['grams'],
                'calories' => $calculated['calories'],
                'protein_g' => $calculated['protein_g'],
                'carbs_g' => $calculated['carbs_g'],
                'fat_g' => $calculated['fat_g'],
                'fiber_g' => $calculated['fiber_g'],
                'source' => 'catalog',
            ]);
        });

        return redirect()
            ->route('nutrition.index', [
                'date' => $data['consumed_date'],
            ])
            ->with('success', 'Makanan berhasil dicatat!');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM INPUT MAKANAN MANUAL
    |--------------------------------------------------------------------------
    */

    public function createManual(Request $request)
    {
        $date = Carbon::now('Asia/Jakarta')->toDateString();

        return view(
            'nutrition.food-logs.manual',
            compact('date')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN MAKANAN MANUAL PRIBADI
    |--------------------------------------------------------------------------
    */

    public function storeManual(Request $request)
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $data = $request->validate([
            'food_name' => [
                'required',
                'string',
                'max:255',
            ],

            'meal_type' => [
                'required',
                Rule::in([
                    'breakfast',
                    'lunch',
                    'dinner',
                    'snack',
                ]),
            ],

            'consumed_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:' . $today,
            ],

            'grams' => [
                'required',
                'numeric',
                'gt:0',
                'max:10000',
            ],

            'calories_per_100g' => [
                'required',
                'numeric',
                'min:0',
                'max:1000',
            ],

            'protein_per_100g' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'carbs_per_100g' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'fat_per_100g' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'fiber_per_100g' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
        ]);

        /*
         * Nilai nutrisi yang dimasukkan User
         * adalah nilai per 100 gram.
         *
         * Contoh:
         * 200 kkal per 100 gram
         * dikonsumsi 150 gram
         * hasilnya 300 kkal.
         */

        $multiplier = (float) $data['grams'] / 100;

        $calculated = [
            'calories' => round(
                (float) $data['calories_per_100g'] * $multiplier,
                2
            ),

            'protein_g' => round(
                (float) $data['protein_per_100g'] * $multiplier,
                2
            ),

            'carbs_g' => round(
                (float) $data['carbs_per_100g'] * $multiplier,
                2
            ),

            'fat_g' => round(
                (float) $data['fat_per_100g'] * $multiplier,
                2
            ),

            'fiber_g' => round(
                (float) $data['fiber_per_100g'] * $multiplier,
                2
            ),
        ];

        FoodLog::create([
            'user_id' => $request->user()->id,

            // Tidak terhubung ke katalog Admin.
            'food_id' => null,

            'food_name' => trim($data['food_name']),
            'meal_type' => $data['meal_type'],
            'consumed_date' => $data['consumed_date'],
            'grams' => (float) $data['grams'],

            'calories' => $calculated['calories'],
            'protein_g' => $calculated['protein_g'],
            'carbs_g' => $calculated['carbs_g'],
            'fat_g' => $calculated['fat_g'],
            'fiber_g' => $calculated['fiber_g'],

            'source' => 'manual',
        ]);

        return redirect()
            ->route('nutrition.index', [
                'date' => $data['consumed_date'],
            ])
            ->with(
                'success',
                'Makanan manual berhasil dicatat!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH DARI RIWAYAT
    |--------------------------------------------------------------------------
    */

    public function createFromHistory(
        Request $request,
        FoodLog $foodLog
    ) {
        abort_unless(
            (int) $foodLog->user_id === (int) $request->user()->id,
            403
        );

        $date = Carbon::now('Asia/Jakarta')->toDateString();

        return view(
            'nutrition.food-logs.from-history',
            compact('foodLog', 'date')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DARI RIWAYAT
    |--------------------------------------------------------------------------
    */

    public function storeFromHistory(
        Request $request,
        FoodLog $foodLog
    ) {
        abort_unless(
            (int) $foodLog->user_id === (int) $request->user()->id,
            403
        );

        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $data = $request->validate([
            'meal_type' => [
                'required',
                Rule::in([
                    'breakfast',
                    'lunch',
                    'dinner',
                    'snack',
                ]),
            ],

            'grams' => [
                'required',
                'numeric',
                'gt:0',
                'max:10000',
            ],

            'consumed_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:' . $today,
            ],
        ]);

        $oldGrams = (float) $foodLog->grams;
        $newGrams = (float) $data['grams'];

        if ($oldGrams <= 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'grams' => 'Berat pada riwayat tidak valid.',
                ]);
        }

        $multiplier = $newGrams / $oldGrams;

        $calculated = [];

        foreach (
            [
                'calories',
                'protein_g',
                'carbs_g',
                'fat_g',
                'fiber_g',
            ] as $key
        ) {
            $calculated[$key] = round(
                (float) $foodLog->$key * $multiplier,
                2
            );
        }

        FoodLog::create([
            'user_id' => $request->user()->id,
            'food_id' => $foodLog->food_id,
            'food_name' => $foodLog->food_name,
            'meal_type' => $data['meal_type'],
            'consumed_date' => $data['consumed_date'],
            'grams' => $newGrams,

            'calories' => $calculated['calories'],
            'protein_g' => $calculated['protein_g'],
            'carbs_g' => $calculated['carbs_g'],
            'fat_g' => $calculated['fat_g'],
            'fiber_g' => $calculated['fiber_g'],

            'source' => $foodLog->source,
        ]);

        return redirect()
            ->route('nutrition.index', [
                'date' => $data['consumed_date'],
            ])
            ->with(
                'success',
                'Makanan berhasil ditambahkan dari riwayat!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS CATATAN MAKANAN
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Request $request,
        FoodLog $foodLog
    ) {
        abort_unless(
            (int) $foodLog->user_id === (int) $request->user()->id,
            403
        );

        $date = $foodLog->consumed_date;

        $foodLog->delete();

        return redirect()
            ->route('nutrition.index', [
                'date' => Carbon::parse($date)->format('Y-m-d'),
            ])
            ->with(
                'success',
                'Catatan makanan berhasil dihapus!'
            );
    }
}
