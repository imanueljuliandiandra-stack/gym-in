<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
$user = \App\Models\User::where('email', 'EMAIL_AKUN_LU')->first();
class EnsureRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user || !in_array($user->role, $roles, true)) {
            abort(403, 'Kamu tidak memiliki izin mengakses halaman ini.');
        }

        return $next($request);
    }
}
