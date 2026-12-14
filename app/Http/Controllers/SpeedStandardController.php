<?php

namespace App\Http\Controllers;

use App\Models\SpeedStandard;
use App\Models\SpeedTestData;
use App\Models\Company;
use App\Services\SpeedCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SpeedStandardController extends Controller
{
    public function index(Request $request)
    {
        $query = SpeedStandard::with('company', 'creator');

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

        return view('standards.speed.index', compact('standards', 'companies'));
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
        $validated['resolution'] = $validated['resolution'] ?? 0.1;
        $validated['accuracy'] = $validated['accuracy'] ?? 0.1;

        $standard = SpeedStandard::create($validated);

        // Pre-create 8 default test points matching Excel Speed tab
        $defaultPoints = [
            1 => ['label' => 'Calibration Point 1', 'std_unc' => 0.38, 'corr' => -0.1, 'obs' => [40.1, 40.0, 40.1], 'spec' => [40.0, 40.0, 40.0]],
            2 => ['label' => 'Calibration Point 2', 'std_unc' => 0.38, 'corr' => -0.1, 'obs' => [50.3, 50.2, 50.3], 'spec' => [50.3, 50.4, 50.3]],
            3 => ['label' => 'Calibration Point 3', 'std_unc' => 0.38, 'corr' => -0.1, 'obs' => [100.6, 100.7, 100.6], 'spec' => [100.8, 100.7, 100.6]],
            4 => ['label' => 'Calibration Point 4', 'std_unc' => 0.24, 'corr' => -0.1, 'obs' => [500.4, 500.5, 500.4], 'spec' => [500.4, 500.3, 500.4]],
            5 => ['label' => 'Calibration Point 5', 'std_unc' => 0.24, 'corr' => 0.0, 'obs' => [1000.0, 1001.0, 1000.0], 'spec' => [1002.0, 1001.0, 1003.0]],
            6 => ['label' => 'Calibration Point 6', 'std_unc' => 0.06, 'corr' => 0.0, 'obs' => [10000.0, 10002.0, 10003.0], 'spec' => [10004.0, 10005.0, 10004.0]],
            7 => ['label' => 'Calibration Point 7', 'std_unc' => 0.05, 'corr' => 0.0, 'obs' => [50001.0, 50003.0, 50002.0], 'spec' => [50003.0, 50006.0, 50005.0]],
            8 => ['label' => 'Calibration Point 8', 'std_unc' => 0.05, 'corr' => 0.0, 'obs' => [90001.0, 90003.0, 90002.0], 'spec' => [90004.0, 90006.0, 90005.0]],
        ];

        foreach ($defaultPoints as $pNum => $pData) {
            $calc = SpeedCalculationService::calculatePointUncertainty(
                $pData['obs'],
                $pData['spec'],
                $pData['std_unc'],
                $pData['corr'],
                $standard->resolution,
                $standard->accuracy
            );

            SpeedTestData::create([
                'speed_standard_id' => $standard->id,
                'point_number' => $pNum,
                'point_label' => $pData['label'],
                'observed_r1' => $pData['obs'][0] ?? null,
                'observed_r2' => $pData['obs'][1] ?? null,
                'observed_r3' => $pData['obs'][2] ?? null,
                'specified_r1' => $pData['spec'][0] ?? null,
                'specified_r2' => $pData['spec'][1] ?? null,
                'specified_r3' => $pData['spec'][2] ?? null,
                'std_in_unc_percent' => $pData['std_unc'],
                'observed_mean' => $calc['observed_mean'],
                'uncertainty_delta' => $calc['uncertainty_delta'],
                'correction' => $calc['correction'],
                'true_value' => $calc['true_value'],
                'specified_mean' => $calc['specified_mean'],
                'type_a_std' => $calc['type_a_std'],
                'type_a_uuc' => $calc['type_a_uuc'],
                'std_certificate' => $calc['std_certificate'],
                'std_drift' => $calc['std_drift'],
                'uuc_resolution_unc' => $calc['uuc_resolution_unc'],
                'std_accuracy_unc' => $calc['std_accuracy_unc'],
                'combined_uncertainty' => $calc['combined_uncertainty'],
                'veff' => $calc['veff'],
                'coverage_factor_k' => $calc['coverage_factor_k'],
                'expanded_uncertainty' => $calc['expanded_uncertainty'],
                'error_of_uuc' => $calc['error_of_uuc'],
            ]);
        }

        return redirect()->route('standards.speed.test-data', $standard->id)
            ->with('success', 'Speed Standard created successfully with default uncertainty calibration points.');
    }

    public function show($id)
    {
        $standard = SpeedStandard::with(['testData', 'company', 'creator'])->findOrFail($id);
        return view('standards.speed.show', compact('standard'));
    }

    public function update(Request $request, $id)
    {
        $standard = SpeedStandard::findOrFail($id);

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

        return redirect()->back()->with('success', 'Speed Standard updated successfully.');
    }

    public function destroy($id)
    {
        $standard = SpeedStandard::findOrFail($id);
        $standard->delete();

        return redirect()->route('standards.speed.index')->with('success', 'Speed Standard deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $standard = SpeedStandard::findOrFail($id);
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
        $standard = SpeedStandard::with('testData', 'company')->findOrFail($id);
        
        // Ensure all 8 test data rows exist
        $existingPoints = $standard->testData->keyBy('point_number');
        for ($i = 1; $i <= 8; $i++) {
            if (!isset($existingPoints[$i])) {
                SpeedTestData::create([
                    'speed_standard_id' => $standard->id,
                    'point_number' => $i,
                    'point_label' => "Calibration Point {$i}",
                    'std_in_unc_percent' => $i <= 3 ? 0.38 : ($i <= 5 ? 0.24 : ($i === 6 ? 0.06 : 0.05)),
                    'correction' => $i <= 4 ? -0.1 : 0.0,
                ]);
            }
        }

        $standard->load('testData');
        return view('standards.speed.test-data', compact('standard'));
    }

    public function saveTestData(Request $request, $id)
    {
        $standard = SpeedStandard::findOrFail($id);
        $points = $request->input('points', []);

        foreach ($points as $pNum => $data) {
            $obs = [
                $data['obs_1'] ?? null,
                $data['obs_2'] ?? null,
                $data['obs_3'] ?? null,
                $data['obs_4'] ?? null,
                $data['obs_5'] ?? null,
            ];
            $spec = [
                $data['spec_1'] ?? null,
                $data['spec_2'] ?? null,
                $data['spec_3'] ?? null,
                $data['spec_4'] ?? null,
                $data['spec_5'] ?? null,
            ];

            $stdInUnc = isset($data['std_in_unc_percent']) && is_numeric($data['std_in_unc_percent']) ? (float)$data['std_in_unc_percent'] : 0.38;
            $corr = isset($data['correction']) && is_numeric($data['correction']) ? (float)$data['correction'] : -0.1;

            $calc = SpeedCalculationService::calculatePointUncertainty(
                $obs,
                $spec,
                $stdInUnc,
                $corr,
                $standard->resolution,
                $standard->accuracy
            );

            SpeedTestData::updateOrCreate(
                ['speed_standard_id' => $standard->id, 'point_number' => $pNum],
                [
                    'point_label' => $data['label'] ?? "Calibration Point {$pNum}",
                    'observed_r1' => $data['obs_1'] ?? null,
                    'observed_r2' => $data['obs_2'] ?? null,
                    'observed_r3' => $data['obs_3'] ?? null,
                    'observed_r4' => $data['obs_4'] ?? null,
                    'observed_r5' => $data['obs_5'] ?? null,
                    'specified_r1' => $data['spec_1'] ?? null,
                    'specified_r2' => $data['spec_2'] ?? null,
                    'specified_r3' => $data['spec_3'] ?? null,
                    'specified_r4' => $data['spec_4'] ?? null,
                    'specified_r5' => $data['spec_5'] ?? null,
                    'std_in_unc_percent' => $stdInUnc,
                    'observed_mean' => $calc['observed_mean'],
                    'uncertainty_delta' => $calc['uncertainty_delta'],
                    'correction' => $calc['correction'],
                    'true_value' => $calc['true_value'],
                    'specified_mean' => $calc['specified_mean'],
                    'type_a_std' => $calc['type_a_std'],
                    'type_a_uuc' => $calc['type_a_uuc'],
                    'std_certificate' => $calc['std_certificate'],
                    'std_drift' => $calc['std_drift'],
                    'uuc_resolution_unc' => $calc['uuc_resolution_unc'],
                    'std_accuracy_unc' => $calc['std_accuracy_unc'],
                    'combined_uncertainty' => $calc['combined_uncertainty'],
                    'veff' => $calc['veff'],
                    'coverage_factor_k' => $calc['coverage_factor_k'],
                    'expanded_uncertainty' => $calc['expanded_uncertainty'],
                    'error_of_uuc' => $calc['error_of_uuc'],
                ]
            );
        }

        return redirect()->back()->with('success', 'Speed test data and uncertainty calculations updated successfully.');
    }

    public function calculateAjax(Request $request)
    {
        $obs = $request->input('observed', []);
        $spec = $request->input('specified', []);
        $stdInUnc = (float)$request->input('std_in_unc_percent', 0.38);
        $corr = (float)$request->input('correction', -0.1);
        $res = (float)$request->input('resolution', 0.1);
        $acc = (float)$request->input('accuracy', 0.1);

        $result = SpeedCalculationService::calculatePointUncertainty($obs, $spec, $stdInUnc, $corr, $res, $acc);
        return response()->json($result);
    }
}
