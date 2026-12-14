<?php

namespace App\Http\Controllers;

use App\Models\UserGroup;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserGroupController extends Controller
{
    /**
     * List all user groups.
     */
    public function index()
    {
        $groups = UserGroup::withCount('users')
            ->with('permissions')
            ->orderBy('name')
            ->get();

        return view('admin.groups.index', compact('groups'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $users       = User::where('role', '!=', 'admin')->orderBy('name')->get();
        $permissions = Permission::orderBy('label')->get();

        return view('admin.groups.create', compact('users', 'permissions'));
    }

    /**
     * Store a new group.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:user_groups,name',
            'description' => 'nullable|string',
        ]);

        $group = UserGroup::create([
            'name'        => $request->name,
            'description' => $request->description,
            'created_by'  => Auth::id(),
        ]);

        return redirect()->route('admin.groups.edit', $group)
            ->with('success', "Group \"{$group->name}\" created. Now add members and permissions.");
    }

    /**
     * Show edit form — members and permissions.
     */
    public function edit(UserGroup $group)
    {
        $allUsers        = User::where('role', '!=', 'admin')->orderBy('name')->get();
        $memberIds       = $group->users()->pluck('users.id')->toArray();
        $permissions     = Permission::orderBy('label')->get();
        $grantedIds      = $group->permissions()->pluck('permissions.id')->toArray();

        return view('admin.groups.edit', compact('group', 'allUsers', 'memberIds', 'permissions', 'grantedIds'));
    }

    /**
     * Update group metadata.
     */
    public function update(Request $request, UserGroup $group)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:user_groups,name,' . $group->id,
            'description' => 'nullable|string',
        ]);

        $group->update([
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Group updated.');
    }

    /**
     * Sync group members.
     */
    public function syncMembers(Request $request, UserGroup $group)
    {
        $userIds = $request->input('members', []);
        $group->users()->sync($userIds);

        return back()->with('success', 'Group members updated.');
    }

    /**
     * Delete a group.
     */
    public function destroy(UserGroup $group)
    {
        $group->delete();

        return redirect()->route('admin.groups.index')
            ->with('success', 'Group deleted.');
    }
}
