<?php

namespace App\Http\Controllers;

use App\Models\SoundStandard;
use App\Models\SoundTestData;
use App\Models\Company;
use App\Services\SoundCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SoundStandardController extends Controller
{
    public function index(Request $request)
    {
        $query = SoundStandard::with('company', 'creator');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sr_id_no', 'like', "%{$search}%")
                  ->orWhere('serial_no', 'like', "%{$search}%")
                  ->orWhere('model_no', 'like', "%{$search}%")
                  ->orWhere('manufacturer', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active' ? 1 : 0);
        }

        $standards = $query->orderBy('created_at', 'desc')->paginate(10);
        $companies = Company::orderBy('name')->get();

        return view('standards.sound.index', compact('standards', 'companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'equipment_name' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'sr_id_no' => 'nullable|string|max:255',
            'model_no' => 'nullable|string|max:255',
            'serial_no' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'calibration_date' => 'nullable|date',
            'valid_upto' => 'nullable|date',
            'range_min' => 'nullable|numeric',
            'range_max' => 'nullable|numeric',
            'unit' => 'nullable|string|max:20',
            'resolution' => 'nullable|string|max:50',
            'accuracy' => 'nullable|numeric',
            'expanded_uncertainty' => 'nullable|numeric',
            'traceability' => 'nullable|string|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'work_order_no' => 'nullable|string|max:255',
            'calibrated_by' => 'nullable|string|max:255',
            'checked_by' => 'nullable|string|max:255',
            'environment' => 'nullable|string|max:255',
            'cal_procedure' => 'nullable|string|max:255',
            'ref_standard' => 'nullable|string|max:255',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['is_active'] = true;
        $validated['unit'] = $validated['unit'] ?? 'dB';
        $validated['expanded_uncertainty'] = $validated['expanded_uncertainty'] ?? 0.26;

        $standard = SoundStandard::create($validated);

        // Pre-create default test points (94dB and 114dB)
        $defaultPoints = SoundCalculationService::getDefaultTestPoints();
        foreach ($defaultPoints as $pData) {
            $calc = SoundCalculationService::calculatePointUncertainty(
                (float)$pData['nominal_setting'],
                [$pData['uuc_r1'], $pData['uuc_r2'], $pData['uuc_r3']],
                (float)($standard->expanded_uncertainty ?? 0.26),
                (float)($standard->accuracy ?? 0.0),
                (float)($pData['resolution'] ?? 0.1)
            );

            SoundTestData::create([
                'sound_standard_id' => $standard->id,
                'point_number' => $pData['point_number'],
                'nominal_setting' => $pData['nominal_setting'],
                'frequency' => $pData['frequency'],
                'weighting' => $pData['weighting'],
                'uuc_r1' => $pData['uuc_r1'],
                'uuc_r2' => $pData['uuc_r2'],
                'uuc_r3' => $pData['uuc_r3'],
                'uuc_avg' => $calc['uuc_avg'],
                'error' => $calc['error'],
                'uncertainty' => $calc['expanded_uncertainty'],
                'remarks' => $calc['remarks'],
            ]);
        }

        return redirect()->route('standards.sound.index')->with('success', 'Sound Standard created successfully.');
    }

    public function show($id)
    {
        $standard = SoundStandard::with('testData', 'company', 'creator')->findOrFail($id);
        return view('standards.sound.show', compact('standard'));
    }

    public function update(Request $request, $id)
    {
        $standard = SoundStandard::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'equipment_name' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'sr_id_no' => 'nullable|string|max:255',
            'model_no' => 'nullable|string|max:255',
            'serial_no' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'calibration_date' => 'nullable|date',
            'valid_upto' => 'nullable|date',
            'range_min' => 'nullable|numeric',
            'range_max' => 'nullable|numeric',
            'unit' => 'nullable|string|max:20',
            'resolution' => 'nullable|string|max:50',
            'accuracy' => 'nullable|numeric',
            'expanded_uncertainty' => 'nullable|numeric',
            'traceability' => 'nullable|string|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'work_order_no' => 'nullable|string|max:255',
            'calibrated_by' => 'nullable|string|max:255',
            'checked_by' => 'nullable|string|max:255',
            'environment' => 'nullable|string|max:255',
            'cal_procedure' => 'nullable|string|max:255',
            'ref_standard' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $standard->update($validated);

        return redirect()->route('standards.sound.index')->with('success', 'Sound Standard updated successfully.');
    }

    public function destroy($id)
    {
        $standard = SoundStandard::findOrFail($id);
        $standard->delete();

        return redirect()->route('standards.sound.index')->with('success', 'Sound Standard deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $standard = SoundStandard::findOrFail($id);
        $standard->is_active = !$standard->is_active;
        $standard->save();

        return response()->json([
            'success' => true,
            'is_active' => $standard->is_active,
            'message' => 'Status updated successfully.'
        ]);
    }

    public function getActiveStandardsJson()
    {
        $standards = SoundStandard::where('is_active', true)->orderBy('name')->get();
        return response()->json($standards);
    }
}
