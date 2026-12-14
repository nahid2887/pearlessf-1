<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::orderBy('created_at', 'desc');

        // Apply role filter if selected
        if ($request->has('role') && $request->role != 'all') {
            $query->where('role', $request->role);
        }

        // Apply search if provided
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(12);
        $users->appends($request->only(['role', 'search']));

        return view('users.manage', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
            'role' => 'required|in:admin,agent,user',
            'status' => 'required|in:active,inactive',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'education' => 'nullable|string',
            'skills' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $photoPath = $photo->storeAs('user_photos', $filename, 'public');
        }

        // Create the user
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
            'phone' => $request->phone,
            'address' => $request->address,
            'education' => $request->education,
            'skills' => $request->skills,
            'photo' => $photoPath,
        ]);

        // FIXED: Changed from users.manage to users.index
        return redirect()->route('users.index')
            ->with('success', 'User created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);

        // Check if it's an AJAX request for modal
        if (request()->ajax() || request()->has('ajax')) {
            return view('users.modal', compact('user'))->render();
        }

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,agent,user',
            'status' => 'required|in:active,inactive',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'education' => 'nullable|string',
            'skills' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $photo = $request->file('photo');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $photoPath = $photo->storeAs('user_photos', $filename, 'public');
            $user->photo = $photoPath;
        }

        // Update user data
        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->status = $request->status;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->education = $request->education;
        $user->skills = $request->skills;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // FIXED: Changed from users.manage to users.index
        return redirect()->route('users.index')
            ->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            // Prevent deleting yourself
            if ($user->id === Auth::user()->id) {
                return redirect()->route('users.index')
                    ->with('error', 'You cannot delete your own account!');
            }

            // Delete user photo if exists
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $user->delete();

            return redirect()->route('users.index')
                ->with('success', 'User deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('users.index')
                ->with('error', 'Error deleting user: ' . $e->getMessage());
        }
    }

    /**
     * Toggle user status (active/inactive)
     */
    public function toggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Prevent deactivating yourself
        if ($user->id === Auth::user()->id) {
            return redirect()->route('users.index')->with('error', 'You cannot change your own status!');
        }

        $user->status = $request->status;
        $user->save();

        $statusText = $user->status === 'active' ? 'activated' : 'deactivated';
        return redirect()->route('users.index')->with('success', "User {$user->name} has been {$statusText}!");
    }

    /**
     * Company account (user role) dashboard.
     * Shows own orders, task statuses and notifications.
     */
    public function userDashboard()
    {
        $authUser = Auth::user();

        // Grab orders belonging to the user's company (if linked)
        $orders = \App\Models\Order::where('user_id', $authUser->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $totalOrders  = \App\Models\Order::where('user_id', $authUser->id)->count();
        $totalAmount  = \App\Models\Order::where('user_id', $authUser->id)->sum('total_amount');

        // Tasks assigned to this user or their company
        $tasks = \App\Models\Task::where('assigned_to', $authUser->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('users.dashboard', compact('authUser', 'orders', 'totalOrders', 'totalAmount', 'tasks'));
    }


}

