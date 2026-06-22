<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Usage in routes:  ->middleware('role:admin')
     *                   ->middleware('role:teacher')
     */
    public function handle(Request $request, Closure $next, string $role): mixed
    {
        // Not logged in → send to the right login page
        if (!Auth::check()) {
            return redirect("/{$role}/login");
        }

        // Logged in but wrong role → logout and redirect
        if (Auth::user()->role !== $role) {
            Auth::logout();
            return redirect("/{$role}/login")->withErrors([
                'email' => "You do not have {$role} access.",
            ]);
        }

        return $next($request);
    }
}
