<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['email' => 'Akun kamu dinonaktifkan. Hubungi admin.']);
        }

        if (! in_array($user->role, $roles)) {
            return $user->isStaff() ? redirect()->route('admin.dashboard') : redirect()->route('home');
        }

        return $next($request);
    }
}
