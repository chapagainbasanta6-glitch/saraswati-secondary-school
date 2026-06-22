<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // ✅ Make sure it's checking for exactly 'admin' in lowercase
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // This is what is triggering your 403 error page
        abort(403, 'Unauthorized access.');
    }
}
