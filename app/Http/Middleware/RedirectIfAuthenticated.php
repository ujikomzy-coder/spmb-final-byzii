<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();
                
                // Redirect berdasarkan role
                if (in_array($user->role, ['admin', 'verifikator', 'keuangan', 'kepsek'])) {
                    return redirect()->route('admin.dashboard');
                } else {
                    return redirect()->route('pendaftar.dashboard');
                }
            }
        }

        return $next($request);
    }
}