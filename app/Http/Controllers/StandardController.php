<?php
// app/Http/Controllers/StandardController.php

namespace App\Http\Controllers;

use App\Models\Standard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class StandardController extends Controller
{
    /**
     * Display a listing of standards.
     */
    public function index()
    {
        $standards = Standard::with('creator')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10);

        return view('standards.index', compact('standards'));
    }

    /**
     * Store a newly created standard in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:standards,name',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $standard = Standard::create([
            'name' => $request->name,
            'description' => $request->description,
            'icon' => $request->icon ?? 'fas fa-tachometer-alt',
            'is_active' => $request->has('is_active'),
            'sort_order' => $request->sort_order ?? 0,
            'created_by' => Auth::id()
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Standard "' . $standard->name . '" created successfully!'
            ]);
        }

        return redirect()->route('standards.index')
            ->with('success', 'Standard "' . $standard->name . '" created successfully!');
    }

    /**
     * Display the specified standard.
     */
    public function show(Standard $standard)
    {
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $standard->load('creator')
            ]);
        }

        return view('standards.show', compact('standard'));
    }

    /**
     * Update the specified standard in storage.
     */
    public function update(Request $request, Standard $standard)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:standards,name,' . $standard->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $standard->update([
            'name' => $request->name,
            'description' => $request->description,
            'icon' => $request->icon ?? $standard->icon,
            'is_active' => $request->has('is_active'),
            'sort_order' => $request->sort_order ?? 0,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Standard "' . $standard->name . '" updated successfully!'
            ]);
        }

        return redirect()->route('standards.index')
            ->with('success', 'Standard "' . $standard->name . '" updated successfully!');
    }

    /**
     * Remove the specified standard from storage.
     */
    public function destroy(Standard $standard)
    {
        $standardName = $standard->name;
        $standard->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Standard "' . $standardName . '" deleted successfully!'
            ]);
        }

        return redirect()->route('standards.index')
            ->with('success', 'Standard "' . $standardName . '" deleted successfully!');
    }

    /**
     * Toggle standard status (active/inactive).
     */
    public function toggleStatus(Standard $standard)
    {
        $standard->is_active = !$standard->is_active;
        $standard->save();

        $status = $standard->is_active ? 'activated' : 'deactivated';

        return response()->json([
            'success' => true,
            'message' => 'Standard "' . $standard->name . '" has been ' . $status,
            'is_active' => $standard->is_active
        ]);
    }
}
