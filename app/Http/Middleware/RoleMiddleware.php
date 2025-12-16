<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        // allow passing multiple roles separated by |
        $allowed = explode('|', $role);
        if (! in_array($user->role, $allowed)) {
            abort(403);
        }

        return $next($request);
    }
}
