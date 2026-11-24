<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminManagementController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR ADMIN DAN PENGGUNA
    |--------------------------------------------------------------------------
    */
    public function index(Request $request): View
    {
        abort_unless(
            $request->user()?->role === 'super_admin',
            403
        );

        // Maksimal 5 Admin per halaman.
        $admins = User::query()
            ->where('role', 'admin')
            ->orderBy('name')
            ->paginate(5, ['*'], 'admins_page')
            ->withQueryString();

        // Maksimal 5 User per halaman.
        $users = User::query()
            ->where('role', 'user')
            ->orderBy('name')
            ->paginate(5, ['*'], 'users_page')
            ->withQueryString();

        // Statistik tetap menghitung seluruh data.
        $totalAdmins = User::where('role', 'admin')->count();

        $totalUsers = User::where('role', 'user')->count();

        return view('admin.manage-admins', compact(
            'admins',
            'users',
            'totalAdmins',
            'totalUsers'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | ANGKAT USER MENJADI ADMIN
    |--------------------------------------------------------------------------
    */
    public function promote(Request $request, User $user): RedirectResponse
    {
        abort_unless(
            $request->user()?->role === 'super_admin',
            403
        );

        $promoted = DB::transaction(function () use ($user) {
            $account = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            if ($account->role !== 'user') {
                return false;
            }

            $account->role = 'admin';
            $account->save();

            return true;
        });

        if (! $promoted) {
            return redirect()
                ->route('admin.manage-admins')
                ->with(
                    'error',
                    'Akun tidak dapat diangkat menjadi Admin.'
                );
        }

        return redirect()
            ->route('admin.manage-admins')
            ->with(
                'success',
                'User berhasil diangkat menjadi Admin.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | CABUT AKSES ADMIN
    |--------------------------------------------------------------------------
    */
    public function demote(Request $request, User $user): RedirectResponse
    {
        abort_unless(
            $request->user()?->role === 'super_admin',
            403
        );

        if ($user->id === $request->user()->id) {
            abort(403, 'Tidak dapat mengubah role akun sendiri.');
        }

        $demoted = DB::transaction(function () use ($user) {
            $account = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            if ($account->role !== 'admin') {
                return false;
            }

            $account->role = 'user';
            $account->save();

            return true;
        });

        if (! $demoted) {
            return redirect()
                ->route('admin.manage-admins')
                ->with(
                    'error',
                    'Akun tidak dapat dicabut dari jabatan Admin.'
                );
        }

        return redirect()
            ->route('admin.manage-admins')
            ->with(
                'success',
                'Jabatan Admin berhasil dicabut.'
            );
    }
}
