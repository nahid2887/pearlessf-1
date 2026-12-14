<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Permission;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckPermission middleware.
 *
 * Usage in routes:  ->middleware('permission:orders')
 *
 * Access is granted if ANY of the following is true:
 *   1. User role is 'admin'  (always passes everything)
 *   2. The permission's default_roles includes the user's role
 *      e.g. tasks/certificates/mailbox/standards are default for 'agent'
 *   3. User has a direct individual grant in user_permission_grants
 *   4. User belongs to a group that has a grant in group_permission_grants
 */
class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admin always passes
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Check default_roles on the permission record
        $perm = Permission::where('name', $permission)->first();
        if ($perm) {
            $defaultRoles = array_map('trim', explode(',', $perm->default_roles ?? ''));
            if (in_array($user->role, $defaultRoles)) {
                return $next($request);
            }
        }

        // Check individual grants
        if ($user->grantedPermissions()->where('name', $permission)->exists()) {
            return $next($request);
        }

        // Check group grants
        $groupIds = $user->groups()->pluck('user_groups.id');
        if ($groupIds->isNotEmpty()) {
            $hasViaGroup = Permission::where('name', $permission)
                ->whereHas('groups', fn($q) => $q->whereIn('user_groups.id', $groupIds))
                ->exists();
            if ($hasViaGroup) {
                return $next($request);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Forbidden. You do not have permission to access this resource.'], 403);
        }

        return redirect()->route('dashboard')
            ->with('error', 'You do not have permission to access that section.');
    }
}
