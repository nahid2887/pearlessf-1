<?php

namespace App\Http\Controllers;

use App\Models\LuxStandard;
use App\Models\LuxTestData;
use App\Models\Company;
use App\Services\LuxCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LuxStandardController extends Controller
{
    public function index(Request $request)
    {
        $query = LuxStandard::with('company', 'creator');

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

        return view('standards.lux.index', compact('standards', 'companies'));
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
        $validated['unit'] = $validated['unit'] ?? 'lux';
        $validated['expanded_uncertainty'] = $validated['expanded_uncertainty'] ?? 6.0;

        $standard = LuxStandard::create($validated);

        // Pre-create default test points
        $defaultRanges = LuxCalculationService::getDefaultTestRanges();
        foreach ($defaultRanges as $pNum => $pData) {
            $calc = LuxCalculationService::calculatePointUncertainty(
                [$pData['uuc_r1'], $pData['uuc_r2'], $pData['uuc_r3']],
                [$pData['std_r1'], $pData['std_r2'], $pData['std_r3']],
                $standard->expanded_uncertainty ?? 6.0,
                $pData['resolution'] ?? 0.1
            );

            LuxTestData::create([
                'lux_standard_id' => $standard->id,
                'point_number' => $pNum + 1,
                'range_label' => $pData['range_label'],
                'uuc_r1' => $pData['uuc_r1'],
                'uuc_r2' => $pData['uuc_r2'],
                'uuc_r3' => $pData['uuc_r3'],
                'uuc_avg' => $calc['uuc_avg'],
                'std_r1' => $pData['std_r1'],
                'std_r2' => $pData['std_r2'],
                'std_r3' => $pData['std_r3'],
                'std_avg' => $calc['std_avg'],
                'error' => $calc['error'],
                'uncertainty' => $calc['expanded_percent'],
            ]);
        }

        return redirect()->route('standards.lux.index')->with('success', 'LUX Meter Standard created successfully.');
    }

    public function show($id)
    {
        $standard = LuxStandard::with('testData', 'company', 'creator')->findOrFail($id);
        return view('standards.lux.show', compact('standard'));
    }

    public function update(Request $request, $id)
    {
        $standard = LuxStandard::findOrFail($id);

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

        return redirect()->route('standards.lux.index')->with('success', 'LUX Meter Standard updated successfully.');
    }

    public function destroy($id)
    {
        $standard = LuxStandard::findOrFail($id);
        $standard->delete();

        return redirect()->route('standards.lux.index')->with('success', 'LUX Meter Standard deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $standard = LuxStandard::findOrFail($id);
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
        $standards = LuxStandard::where('is_active', true)->orderBy('name')->get();
        return response()->json($standards);
    }
}
