<?php

namespace App\Http\Controllers;

use App\Models\VolumetricFlaskStandard;
use Illuminate\Http\Request;

class VolumetricFlaskStandardController extends Controller
{
    public function index()
    {
        $standards = VolumetricFlaskStandard::orderBy('name')->orderBy('sr_id_no')->get();
        return view('standards.volumetric_flask.index', compact('standards'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'sr_id_no'     => 'required|string|max:255',
            'valid_upto'   => 'nullable|date',
            'traceability' => 'nullable|string|max:255',
            'range'        => 'nullable|string|max:255',
            'resolution'   => 'nullable|string|max:255',
            'linearity'    => 'nullable|string|max:255',
            'uncertainty'  => 'nullable|string|max:255',
            'remarks'      => 'nullable|string',
            'is_active'    => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        VolumetricFlaskStandard::create($validated);

        return redirect()->route('standards.volumetric_flask.index')->with('success', 'Volumetric Flask Standard added successfully.');
    }

    public function show($id)
    {
        $standard = VolumetricFlaskStandard::findOrFail($id);
        return response()->json($standard);
    }

    public function update(Request $request, $id)
    {
        $standard = VolumetricFlaskStandard::findOrFail($id);

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'sr_id_no'     => 'required|string|max:255',
            'valid_upto'   => 'nullable|date',
            'traceability' => 'nullable|string|max:255',
            'range'        => 'nullable|string|max:255',
            'resolution'   => 'nullable|string|max:255',
            'linearity'    => 'nullable|string|max:255',
            'uncertainty'  => 'nullable|string|max:255',
            'remarks'      => 'nullable|string',
            'is_active'    => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $standard->update($validated);

        return redirect()->route('standards.volumetric_flask.index')->with('success', 'Volumetric Flask Standard updated successfully.');
    }

    public function destroy($id)
    {
        $standard = VolumetricFlaskStandard::findOrFail($id);
        $standard->delete();

        return redirect()->route('standards.volumetric_flask.index')->with('success', 'Volumetric Flask Standard deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $standard = VolumetricFlaskStandard::findOrFail($id);
        $standard->is_active = !$standard->is_active;
        $standard->save();

        return response()->json(['success' => true, 'is_active' => $standard->is_active]);
    }

    public function getActiveStandardsJson()
    {
        $standards = VolumetricFlaskStandard::where('is_active', true)->orderBy('name')->get();
        return response()->json($standards);
    }
}
