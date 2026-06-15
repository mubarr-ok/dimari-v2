<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!auth()->check()) {
            abort(403);
        }

        $user = auth()->user();

        // Admin bypass semua role
        if ($user->role === 'admin') {
            return $next($request);
        }

        if ($user->role !== $role) {
            abort(403);
        }

        return $next($request);
    }
}