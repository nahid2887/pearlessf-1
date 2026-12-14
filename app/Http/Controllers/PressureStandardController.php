<?php

namespace App\Http\Controllers;

use App\Models\PressureStandard;
use App\Models\PressureTestData;
use App\Models\Company;
use App\Services\PressureCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PressureStandardController extends Controller
{
    public function index(Request $request)
    {
        $query = PressureStandard::with('company', 'creator');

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

        return view('standards.pressure.index', compact('standards', 'companies'));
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
            'unit' => 'nullable|string|max:50',
            'resolution' => 'nullable|numeric',
            'accuracy' => 'nullable|numeric',
            'traceability' => 'nullable|string|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'work_order_no' => 'nullable|string|max:255',
            'calibrated_by' => 'nullable|string|max:255',
            'checked_by' => 'nullable|string|max:255',
            'environment' => 'nullable|string|max:255',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['is_active'] = true;
        $validated['unit'] = $validated['unit'] ?? 'bar';
        $validated['range_min'] = $validated['range_min'] ?? 0.0;
        $validated['range_max'] = $validated['range_max'] ?? 10.0;
        $validated['resolution'] = $validated['resolution'] ?? 0.001;
        $validated['accuracy'] = $validated['accuracy'] ?? 0.05;

        $standard = PressureStandard::create($validated);

        // Pre-create 5 default test points matching Excel Pressure tab
        $defaultPoints = [
            1 => ['label' => 'Point 1 (0 bar)', 'uuc' => 0.0, 'm1' => 0.0, 'm2' => 0.0, 'std_unc' => 0.0053],
            2 => ['label' => 'Point 2 (2 bar)', 'uuc' => 2.0, 'm1' => 1.997, 'm2' => 1.998, 'std_unc' => 0.0053],
            3 => ['label' => 'Point 3 (4 bar)', 'uuc' => 4.0, 'm1' => 3.999, 'm2' => 3.992, 'std_unc' => 0.0051],
            4 => ['label' => 'Point 4 (6 bar)', 'uuc' => 6.0, 'm1' => 5.995, 'm2' => 5.994, 'std_unc' => 0.0051],
            5 => ['label' => 'Point 5 (8 bar)', 'uuc' => 8.0, 'm1' => 7.993, 'm2' => 7.995, 'std_unc' => 0.0051],
        ];

        // Zero hysteresis
        $zeroHys = abs($defaultPoints[1]['m2'] - $defaultPoints[1]['m1']);

        foreach ($defaultPoints as $pNum => $pData) {
            $calc = PressureCalculationService::calculatePointUncertainty(
                $pData['uuc'],
                $pData['m1'],
                $pData['m2'],
                $standard->unit,
                $standard->resolution,
                $pData['std_unc'],
                $zeroHys
            );

            PressureTestData::create([
                'pressure_standard_id' => $standard->id,
                'point_number' => $pNum,
                'point_label' => $pData['label'],
                'uuc_reading' => $pData['uuc'],
                'std_m1_up' => $pData['m1'],
                'std_m2_down' => $pData['m2'],
                'mean_value' => $calc['mean_value'],
                'error_value' => $calc['error_value'],
                'hysteresis' => $calc['hysteresis'],
                'std_expanded_unc' => $pData['std_unc'],
                'u_standard' => $calc['u_standard'],
                'u_resolution' => $calc['u_resolution'],
                'u_zero_dev' => $calc['u_zero_dev'],
                'u_hysteresis' => $calc['u_hysteresis'],
                'u_repeatability' => $calc['u_repeatability'],
                'combined_uncertainty' => $calc['combined_uncertainty'],
                'coverage_factor_k' => $calc['coverage_factor_k'],
                'expanded_uncertainty' => $calc['expanded_uncertainty'],
            ]);
        }

        return redirect()->route('standards.pressure.test-data', $standard->id)
            ->with('success', 'Pressure Standard created successfully with default uncertainty calibration points.');
    }

    public function show($id)
    {
        $standard = PressureStandard::with(['testData', 'company', 'creator'])->findOrFail($id);
        return view('standards.pressure.show', compact('standard'));
    }

    public function update(Request $request, $id)
    {
        $standard = PressureStandard::findOrFail($id);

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
            'unit' => 'nullable|string|max:50',
            'resolution' => 'nullable|numeric',
            'accuracy' => 'nullable|numeric',
            'traceability' => 'nullable|string|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'work_order_no' => 'nullable|string|max:255',
            'calibrated_by' => 'nullable|string|max:255',
            'checked_by' => 'nullable|string|max:255',
            'environment' => 'nullable|string|max:255',
        ]);

        $standard->update($validated);

        return redirect()->back()->with('success', 'Pressure Standard updated successfully.');
    }

    public function destroy($id)
    {
        $standard = PressureStandard::findOrFail($id);
        $standard->delete();

        return redirect()->route('standards.pressure.index')->with('success', 'Pressure Standard deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $standard = PressureStandard::findOrFail($id);
        $standard->is_active = !$standard->is_active;
        $standard->save();

        return response()->json([
            'success' => true,
            'is_active' => $standard->is_active,
            'message' => 'Status updated successfully.'
        ]);
    }

    public function testData($id)
    {
        $standard = PressureStandard::with('testData', 'company')->findOrFail($id);
        
        // Ensure at least 5 test data rows exist
        $existingPoints = $standard->testData->keyBy('point_number');
        for ($i = 1; $i <= 5; $i++) {
            if (!isset($existingPoints[$i])) {
                $defUuc = ($i - 1) * 2.0;
                PressureTestData::create([
                    'pressure_standard_id' => $standard->id,
                    'point_number' => $i,
                    'point_label' => "Point {$i} ({$defUuc} {$standard->unit})",
                    'uuc_reading' => $defUuc,
                    'std_m1_up' => $defUuc > 0 ? $defUuc - 0.003 : 0.0,
                    'std_m2_down' => $defUuc > 0 ? $defUuc - 0.002 : 0.0,
                    'std_expanded_unc' => $defUuc <= 2.0 ? 0.0053 : 0.0051,
                ]);
            }
        }

        $standard->load('testData');
        return view('standards.pressure.test-data', compact('standard'));
    }

    public function saveTestData(Request $request, $id)
    {
        $standard = PressureStandard::findOrFail($id);
        $points = $request->input('points', []);

        // Find zero point hysteresis
        $zeroHys = 0.0;
        foreach ($points as $pNum => $data) {
            $uuc = isset($data['uuc']) && is_numeric($data['uuc']) ? (float)$data['uuc'] : 0.0;
            if ($uuc == 0.0) {
                $m1 = isset($data['m1']) && is_numeric($data['m1']) ? (float)$data['m1'] : 0.0;
                $m2 = isset($data['m2']) && is_numeric($data['m2']) ? (float)$data['m2'] : 0.0;
                $zeroHys = abs($m2 - $m1);
                break;
            }
        }

        foreach ($points as $pNum => $data) {
            $uuc = isset($data['uuc']) && is_numeric($data['uuc']) ? (float)$data['uuc'] : null;
            $m1 = isset($data['m1']) && is_numeric($data['m1']) ? (float)$data['m1'] : null;
            $m2 = isset($data['m2']) && is_numeric($data['m2']) ? (float)$data['m2'] : null;
            $stdUnc = isset($data['std_unc']) && is_numeric($data['std_unc']) ? (float)$data['std_unc'] : null;

            if ($uuc !== null || $m1 !== null || $m2 !== null) {
                $calc = PressureCalculationService::calculatePointUncertainty(
                    $uuc ?? 0.0,
                    $m1 ?? 0.0,
                    $m2 ?? 0.0,
                    $standard->unit,
                    $standard->resolution,
                    $stdUnc,
                    $zeroHys
                );

                PressureTestData::updateOrCreate(
                    ['pressure_standard_id' => $standard->id, 'point_number' => $pNum],
                    [
                        'point_label' => $data['label'] ?? "Point {$pNum}",
                        'uuc_reading' => $uuc,
                        'std_m1_up' => $m1,
                        'std_m2_down' => $m2,
                        'mean_value' => $calc['mean_value'],
                        'error_value' => $calc['error_value'],
                        'hysteresis' => $calc['hysteresis'],
                        'std_expanded_unc' => $calc['std_expanded_unc'],
                        'u_standard' => $calc['u_standard'],
                        'u_resolution' => $calc['u_resolution'],
                        'u_zero_dev' => $calc['u_zero_dev'],
                        'u_hysteresis' => $calc['u_hysteresis'],
                        'u_repeatability' => $calc['u_repeatability'],
                        'combined_uncertainty' => $calc['combined_uncertainty'],
                        'coverage_factor_k' => $calc['coverage_factor_k'],
                        'expanded_uncertainty' => $calc['expanded_uncertainty'],
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Pressure Standard calibration & uncertainty data saved successfully.');
    }

    public function calculateAjax(Request $request)
    {
        $uuc = (float)$request->input('uuc', 0.0);
        $m1 = (float)$request->input('m1', 0.0);
        $m2 = (float)$request->input('m2', 0.0);
        $unit = $request->input('unit', 'bar');
        $resolution = (float)$request->input('resolution', 0.001);
        $stdUnc = $request->filled('std_unc') ? (float)$request->input('std_unc') : null;
        $zeroHys = (float)$request->input('zero_hys', 0.0);

        $results = PressureCalculationService::calculatePointUncertainty(
            $uuc,
            $m1,
            $m2,
            $unit,
            $resolution,
            $stdUnc,
            $zeroHys
        );

        return response()->json([
            'success' => true,
            'data' => $results
        ]);
    }
}
