<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class FoodController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR MAKANAN
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', '');

        $foods = Food::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->when(
                in_array($status, [
                    'draft',
                    'published',
                    'archived',
                ], true),
                function ($query) use ($status) {
                    $query->where('status', $status);
                }
            )
            ->latest()
            ->paginate(4)
            ->withQueryString();

        $counts = [
            'all' => Food::count(),
            'draft' => Food::where('status', 'draft')->count(),
            'published' => Food::where('status', 'published')->count(),
            'archived' => Food::where('status', 'archived')->count(),
        ];

        return view('admin.foods.index', compact(
            'foods',
            'counts',
            'search',
            'status'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH MAKANAN
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('admin.foods.create');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN MAKANAN BARU
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $data = $this->validateFood($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request
                ->file('image')
                ->store('foods', 'public');
        }

        unset($data['image']);

        $data['created_by'] = $request->user()->id;

        Food::create($data);

        return redirect()
            ->route('admin.foods.index')
            ->with('success', 'Makanan berhasil ditambahkan!');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT MAKANAN
    |--------------------------------------------------------------------------
    */
    public function edit(Food $food)
    {
        return view('admin.foods.edit', compact('food'));
    }

    /*
    |--------------------------------------------------------------------------
    | PERBARUI MAKANAN
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Food $food)
    {
        $data = $this->validateFood($request);

        if ($request->hasFile('image')) {
            $newImagePath = $request
                ->file('image')
                ->store('foods', 'public');

            $oldImagePath = $food->image_path;

            $data['image_path'] = $newImagePath;
        }

        unset($data['image']);

        $food->update($data);

        if (
            isset($newImagePath) &&
            !empty($oldImagePath)
        ) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.foods.index')
            ->with('success', 'Data makanan berhasil diperbarui!');
    }

    /*
    |--------------------------------------------------------------------------
    | TERBITKAN MAKANAN
    |--------------------------------------------------------------------------
    */
    public function publish(Food $food)
    {
        if ($food->status === 'published') {
            return back()->with(
                'success',
                'Makanan sudah dipublikasikan.'
            );
        }

        $food->update([
            'status' => 'published',
        ]);

        return back()->with(
            'success',
            'Makanan berhasil dipublikasikan!'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ARSIPKAN MAKANAN
    |--------------------------------------------------------------------------
    */
    public function archive(Food $food)
    {
        if ($food->status === 'archived') {
            return back()->with(
                'success',
                'Makanan sudah berada di arsip.'
            );
        }

        $food->update([
            'status' => 'archived',
        ]);

        return back()->with(
            'success',
            'Makanan berhasil diarsipkan!'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PULIHKAN MAKANAN DARI ARSIP
    |--------------------------------------------------------------------------
    */
    public function restore(Food $food)
    {
        if ($food->status !== 'archived') {
            return back()->withErrors([
                'food' => 'Makanan ini tidak sedang diarsipkan.',
            ]);
        }

        $food->update([
            'status' => 'draft',
        ]);

        return back()->with(
            'success',
            'Makanan dipulihkan sebagai Draft.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS MAKANAN PERMANEN
    |--------------------------------------------------------------------------
    |
    | ATURAN:
    |
    | 1. Makanan wajib berstatus archived.
    | 2. Riwayat konsumsi pengguna tidak dihapus.
    | 3. Relasi food_id pada food_logs dibuat NULL.
    | 4. Nama makanan dan data nutrisi tetap tersimpan.
    | 5. Makanan dihapus dari katalog.
    | 6. Foto katalog dihapus setelah transaksi berhasil.
    |
    */
    public function destroy(Food $food)
    {
        if ($food->status !== 'archived') {
            return back()->withErrors([
                'food' => 'Arsipkan makanan terlebih dahulu sebelum menghapus permanen.',
            ]);
        }

        $foodName = $food->name;
        $imagePath = $food->image_path;

        try {
            DB::transaction(function () use ($food) {

                /*
                | Putuskan relasi riwayat konsumsi.
                | Data makanan dan nutrisi tetap tersimpan
                | di tabel food_logs.
                */
                DB::table('food_logs')
                    ->where('food_id', $food->id)
                    ->update([
                        'food_id' => null,
                    ]);

                /*
                | Hapus makanan dari katalog.
                | Jika database menolak penghapusan,
                | transaksi dibatalkan secara otomatis.
                */
                $food->delete();

            });
        } catch (QueryException $exception) {
            report($exception);

            return back()->withErrors([
                'food' => 'Penghapusan gagal. Periksa apakah kolom food_id di tabel food_logs mengizinkan NULL atau ada data lain yang masih terhubung.',
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'food' => 'Terjadi kesalahan saat menghapus makanan. Silakan coba lagi.',
            ]);
        }

        /*
        | Hapus foto setelah transaksi database berhasil.
        | Kegagalan menghapus foto tidak boleh
        | membatalkan keberhasilan penghapusan makanan.
        */
        if (!empty($imagePath)) {
            try {
                Storage::disk('public')->delete($imagePath);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->route('admin.foods.index')
            ->with(
                'success',
                'Makanan "' . $foodName . '" berhasil dihapus permanen. Riwayat konsumsi pengguna tetap tersimpan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI DATA MAKANAN
    |--------------------------------------------------------------------------
    */
    private function validateFood(Request $request): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'nullable',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'calories' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99',
            ],

            'protein_g' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99',
            ],

            'carbs_g' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99',
            ],

            'fat_g' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99',
            ],

            'fiber_g' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99',
            ],

            'status' => [
                'required',
                Rule::in(['draft', 'published']),
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);
    }
}
