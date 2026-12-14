<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Role middleware.
 *
 * Usage:  ->middleware('role:admin')  or  ->middleware('role:agent')
 *
 * - Admins always pass (they have all access).
 * - Other roles must match exactly.
 * - If the user has a `hasPermission` grant that covers this role's route-group,
 *   they are also allowed through (handled by CheckPermission middleware on the routes).
 */
class Role
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admin always has access to everything
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Exact role match
        if ($user->role === $role) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return redirect('dashboard');
    }
}
