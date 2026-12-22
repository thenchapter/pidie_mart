<?php

namespace App\Http\Middleware;

use App\Support\Auth;
use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->guest(route('login'))->with('error', 'Silakan masuk terlebih dahulu.');
        }
        if (! $user['is_active']) {
            Auth::logout();

            return redirect()->route('login')->with('error', 'Akun Anda dinonaktifkan.');
        }
        if ($roles && ! in_array($user['role'], $roles, true)) {
            abort(403, 'Anda tidak punya akses ke halaman ini.');
        }

        return $next($request);
    }
}
