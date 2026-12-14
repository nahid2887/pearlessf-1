<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use App\Models\UserGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionController extends Controller
{
    /**
     * Show overview: all non-admin users with their current grants.
     */
    public function index(Request $request)
    {
        $query = User::where('role', '!=', 'admin')
            ->with(['grantedPermissions', 'groups.permissions']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('role')
            ->orderBy('name')
            ->paginate(10);

        $users->appends($request->only(['search']));

        $permissions = Permission::orderBy('label')->get();

        return view('admin.permissions.index', compact('users', 'permissions'));
    }

    /**
     * Show permission management panel for a single user.
     */
    public function userPermissions(User $user)
    {
        $permissions        = Permission::orderBy('label')->get();
        $grantedIds         = $user->grantedPermissions()->pluck('permissions.id')->toArray();
        $groups             = UserGroup::with('permissions')->get();
        $userGroups         = $user->groups()->pluck('user_groups.id')->toArray();

        // Collect permission IDs inherited via groups
        $groupGrantedIds = collect();
        foreach ($groups->whereIn('id', $userGroups) as $group) {
            $groupGrantedIds = $groupGrantedIds->merge($group->permissions->pluck('id'));
        }
        $groupGrantedIds = $groupGrantedIds->unique()->toArray();

        return view('admin.permissions.user_permissions', compact(
            'user', 'permissions', 'grantedIds', 'groups', 'userGroups', 'groupGrantedIds'
        ));
    }

    /**
     * Grant a permission to a user.
     */
    public function grantToUser(Request $request, User $user)
    {
        $request->validate(['permission_id' => 'required|exists:permissions,id']);

        $user->grantedPermissions()->syncWithoutDetaching([
            $request->permission_id => ['granted_by' => Auth::id()],
        ]);

        return back()->with('success', 'Permission granted successfully.');
    }

    /**
     * Revoke a permission from a user.
     */
    public function revokeFromUser(Request $request, User $user)
    {
        $request->validate(['permission_id' => 'required|exists:permissions,id']);

        $user->grantedPermissions()->detach($request->permission_id);

        return back()->with('success', 'Permission revoked successfully.');
    }

    /**
     * Sync all permissions for a user at once (from checkbox form).
     */
    public function syncUserPermissions(Request $request, User $user)
    {
        $permissionIds = $request->input('permissions', []);

        // Build pivot data with granted_by
        $syncData = [];
        foreach ($permissionIds as $permId) {
            $syncData[$permId] = ['granted_by' => Auth::id()];
        }

        $user->grantedPermissions()->sync($syncData);

        return back()->with('success', "Permissions updated for {$user->name}.");
    }

    /**
     * Grant a permission to a user group.
     */
    public function grantToGroup(Request $request, UserGroup $group)
    {
        $request->validate(['permission_id' => 'required|exists:permissions,id']);

        $group->permissions()->syncWithoutDetaching([
            $request->permission_id => ['granted_by' => Auth::id()],
        ]);

        return back()->with('success', 'Permission granted to group successfully.');
    }

    /**
     * Revoke a permission from a user group.
     */
    public function revokeFromGroup(Request $request, UserGroup $group)
    {
        $request->validate(['permission_id' => 'required|exists:permissions,id']);

        $group->permissions()->detach($request->permission_id);

        return back()->with('success', 'Permission revoked from group successfully.');
    }

    /**
     * Sync all permissions for a group at once (from checkbox form).
     */
    public function syncGroupPermissions(Request $request, UserGroup $group)
    {
        $permissionIds = $request->input('permissions', []);

        $syncData = [];
        foreach ($permissionIds as $permId) {
            $syncData[$permId] = ['granted_by' => Auth::id()];
        }

        $group->permissions()->sync($syncData);

        return back()->with('success', "Permissions updated for group \"{$group->name}\".");
    }
}
