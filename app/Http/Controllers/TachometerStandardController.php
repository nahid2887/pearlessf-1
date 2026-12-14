<?php

namespace App\Http\Controllers;

use App\Models\TachometerStandard;
use App\Models\TachometerTestData;
use App\Models\Company;
use App\Services\TachometerCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TachometerStandardController extends Controller
{
    protected TachometerCalculationService $calcService;

    public function __construct(TachometerCalculationService $calcService)
    {
        $this->calcService = $calcService;
    }

    public function index(Request $request)
    {
        $query = TachometerStandard::with('company', 'creator');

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

        return view('standards.tachometer.index', compact('standards', 'companies'));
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
        $validated['unit'] = $validated['unit'] ?? 'rpm';
        $validated['expanded_uncertainty'] = $validated['expanded_uncertainty'] ?? 0.52;

        $standard = TachometerStandard::create($validated);

        // Pre-create default test points (10, 100, 500, 1000, 5000, 10000 rpm)
        $defaultPoints = [
            ['point_number' => 1, 'nominal_setting' => 10.0, 'standard_reading' => 10.0, 'mode' => 'Non Contact', 'uuc_r1' => 10.0, 'uuc_r2' => 10.0, 'uuc_r3' => 10.0],
            ['point_number' => 2, 'nominal_setting' => 100.0, 'standard_reading' => 100.0, 'mode' => 'Non Contact', 'uuc_r1' => 100.1, 'uuc_r2' => 100.0, 'uuc_r3' => 100.0],
            ['point_number' => 3, 'nominal_setting' => 500.0, 'standard_reading' => 500.0, 'mode' => 'Non Contact', 'uuc_r1' => 500.1, 'uuc_r2' => 500.0, 'uuc_r3' => 500.0],
            ['point_number' => 4, 'nominal_setting' => 1000.0, 'standard_reading' => 1005.0, 'mode' => 'Non Contact', 'uuc_r1' => 1005.0, 'uuc_r2' => 1004.0, 'uuc_r3' => 1005.0],
            ['point_number' => 5, 'nominal_setting' => 5000.0, 'standard_reading' => 5001.0, 'mode' => 'Non Contact', 'uuc_r1' => 5008.0, 'uuc_r2' => 5007.0, 'uuc_r3' => 5007.0],
            ['point_number' => 6, 'nominal_setting' => 10000.0, 'standard_reading' => 10001.0, 'mode' => 'Non Contact', 'uuc_r1' => 10002.0, 'uuc_r2' => 10002.0, 'uuc_r3' => 10002.0],
        ];

        foreach ($defaultPoints as $pData) {
            $uucLc = $pData['standard_reading'] >= 1000 ? 1.0 : 0.1;
            $calc = $this->calcService->calculatePointUncertainty(
                (float)$pData['standard_reading'],
                [$pData['uuc_r1'], $pData['uuc_r2'], $pData['uuc_r3']],
                (float)($standard->expanded_uncertainty ?? 0.52),
                (float)($standard->accuracy ?? 0.05),
                0.1,
                $uucLc
            );

            TachometerTestData::create([
                'tachometer_standard_id' => $standard->id,
                'point_number' => $pData['point_number'],
                'nominal_setting' => $pData['nominal_setting'],
                'mode' => $pData['mode'],
                'standard_reading' => $pData['standard_reading'],
                'uuc_r1' => $pData['uuc_r1'],
                'uuc_r2' => $pData['uuc_r2'],
                'uuc_r3' => $pData['uuc_r3'],
                'uuc_avg' => $calc['uuc_avg'],
                'error' => $calc['error'],
                'uncertainty' => $calc['expanded_uncertainty'],
                'remarks' => 'Pass',
            ]);
        }

        return redirect()->route('standards.tachometer.index')->with('success', 'Tachometer Standard created successfully.');
    }

    public function show($id)
    {
        $standard = TachometerStandard::with('testData', 'company', 'creator')->findOrFail($id);
        return view('standards.tachometer.show', compact('standard'));
    }

    public function update(Request $request, $id)
    {
        $standard = TachometerStandard::findOrFail($id);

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

        return redirect()->route('standards.tachometer.index')->with('success', 'Tachometer Standard updated successfully.');
    }

    public function destroy($id)
    {
        $standard = TachometerStandard::findOrFail($id);
        $standard->delete();

        return redirect()->route('standards.tachometer.index')->with('success', 'Tachometer Standard deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $standard = TachometerStandard::findOrFail($id);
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
        $standards = TachometerStandard::where('is_active', true)->orderBy('name')->get();
        return response()->json($standards);
    }
}
