<?php

namespace App\Http\Controllers;

use App\Models\TemperatureStandard;
use App\Models\TemperatureTestData;
use App\Models\Company;
use App\Services\TemperatureCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TemperatureStandardController extends Controller
{
    public function index(Request $request)
    {
        $query = TemperatureStandard::with('company', 'creator');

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

        return view('standards.temperature.index', compact('standards', 'companies'));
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

        $standard = TemperatureStandard::create($validated);

        // Pre-create 8 default test points matching Excel Temperature tab
        $defaultPoints = [
            1 => ['label' => '40°C', 'unc' => 0.07, 'obs' => [40.1, 40.2, 40.3], 'spec' => [40.0, 40.0, 40.0]],
            2 => ['label' => '50°C', 'unc' => 0.07, 'obs' => [50.1, 50.0, 50.0], 'spec' => [50.0, 50.0, 50.0]],
            3 => ['label' => '75°C', 'unc' => 0.07, 'obs' => [74.8, 75.0, 75.0], 'spec' => [75.0, 75.0, 75.0]],
            4 => ['label' => '95°C', 'unc' => 0.07, 'obs' => [95.2, 95.0, 95.0], 'spec' => [95.0, 95.0, 95.0]],
            5 => ['label' => '100°C', 'unc' => 0.07, 'obs' => [100.0, 99.7, 100.0], 'spec' => [100.0, 100.0, 100.0]],
            6 => ['label' => 'Calibration Point 6', 'unc' => 0.07, 'obs' => [], 'spec' => []],
            7 => ['label' => 'Calibration Point 7', 'unc' => 0.07, 'obs' => [], 'spec' => []],
            8 => ['label' => 'Calibration Point 8', 'unc' => 0.07, 'obs' => [], 'spec' => []],
        ];

        foreach ($defaultPoints as $pNum => $pData) {
            $calc = TemperatureCalculationService::calculatePointUncertainty(
                $pData['obs'],
                $pData['spec'],
                $pData['unc'],
                $standard->resolution,
                $standard->accuracy
            );

            TemperatureTestData::create([
                'temperature_standard_id' => $standard->id,
                'point_number' => $pNum,
                'point_label' => $pData['label'],
                'observed_r1' => $pData['obs'][0] ?? null,
                'observed_r2' => $pData['obs'][1] ?? null,
                'observed_r3' => $pData['obs'][2] ?? null,
                'specified_r1' => $pData['spec'][0] ?? null,
                'specified_r2' => $pData['spec'][1] ?? null,
                'specified_r3' => $pData['spec'][2] ?? null,
                'observed_mean' => $calc['observed_mean'],
                'uncertainty_delta' => $calc['uncertainty_delta'],
                'correction' => $calc['correction'],
                'true_value' => $calc['true_value'],
                'specified_mean' => $calc['specified_mean'],
                'type_a_std' => $calc['type_a_std'],
                'type_a_uuc' => $calc['type_a_uuc'],
                'std_certificate' => $calc['std_certificate'],
                'std_drift' => $calc['std_drift'],
                'uuc_resolution_unc' => $calc['uuc_resolution'],
                'std_resolution_unc' => $calc['std_resolution'],
                'chamber_homogeneity' => $calc['chamber_homogeneity'],
                'chamber_stability' => $calc['chamber_stability'],
                'combined_uncertainty' => $calc['combined_uncertainty'],
                'veff' => $calc['veff'],
                'coverage_factor_k' => $calc['coverage_factor_k'],
                'expanded_uncertainty' => $calc['expanded_uncertainty'],
                'error_of_uuc' => $calc['error_of_uuc'],
            ]);
        }

        return redirect()->route('standards.temperature.test-data', $standard->id)
            ->with('success', 'Temperature Standard created successfully with default uncertainty calibration points.');
    }

    public function show($id)
    {
        $standard = TemperatureStandard::with(['testData', 'company', 'creator'])->findOrFail($id);
        return view('standards.temperature.show', compact('standard'));
    }

    public function update(Request $request, $id)
    {
        $standard = TemperatureStandard::findOrFail($id);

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

        return redirect()->back()->with('success', 'Temperature Standard updated successfully.');
    }

    public function destroy($id)
    {
        $standard = TemperatureStandard::findOrFail($id);
        $standard->delete();

        return redirect()->route('standards.temperature.index')->with('success', 'Temperature Standard deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $standard = TemperatureStandard::findOrFail($id);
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
        $standard = TemperatureStandard::with('testData', 'company')->findOrFail($id);
        
        $labels = [
            1 => '40°C',
            2 => '50°C',
            3 => '75°C',
            4 => '95°C',
            5 => '100°C',
            6 => 'Calibration Point 6',
            7 => 'Calibration Point 7',
            8 => 'Calibration Point 8',
        ];

        $existingPoints = $standard->testData->keyBy('point_number');
        for ($i = 1; $i <= 8; $i++) {
            if (!isset($existingPoints[$i])) {
                TemperatureTestData::create([
                    'temperature_standard_id' => $standard->id,
                    'point_number' => $i,
                    'point_label' => $labels[$i] ?? "Calibration Point {$i}",
                    'uncertainty_delta' => 0.07,
                ]);
            }
        }

        $standard->load('testData');
        return view('standards.temperature.test-data', compact('standard'));
    }

    public function saveTestData(Request $request, $id)
    {
        $standard = TemperatureStandard::findOrFail($id);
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

            $unc = isset($data['uncertainty_delta']) && is_numeric($data['uncertainty_delta']) ? (float)$data['uncertainty_delta'] : 0.07;

            $calc = TemperatureCalculationService::calculatePointUncertainty(
                $obs,
                $spec,
                $unc,
                $standard->resolution,
                $standard->accuracy
            );

            TemperatureTestData::updateOrCreate(
                ['temperature_standard_id' => $standard->id, 'point_number' => $pNum],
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
                    'observed_mean' => $calc['observed_mean'],
                    'uncertainty_delta' => $calc['uncertainty_delta'],
                    'correction' => $calc['correction'],
                    'true_value' => $calc['true_value'],
                    'specified_mean' => $calc['specified_mean'],
                    'type_a_std' => $calc['type_a_std'],
                    'type_a_uuc' => $calc['type_a_uuc'],
                    'std_certificate' => $calc['std_certificate'],
                    'std_drift' => $calc['std_drift'],
                    'uuc_resolution_unc' => $calc['uuc_resolution'],
                    'std_resolution_unc' => $calc['std_resolution'],
                    'chamber_homogeneity' => $calc['chamber_homogeneity'],
                    'chamber_stability' => $calc['chamber_stability'],
                    'combined_uncertainty' => $calc['combined_uncertainty'],
                    'veff' => $calc['veff'],
                    'coverage_factor_k' => $calc['coverage_factor_k'],
                    'expanded_uncertainty' => $calc['expanded_uncertainty'],
                    'error_of_uuc' => $calc['error_of_uuc'],
                ]
            );
        }

        return redirect()->back()->with('success', 'Temperature test data and uncertainty calculations updated successfully.');
    }

    public function calculateAjax(Request $request)
    {
        $obs = $request->input('observed', []);
        $spec = $request->input('specified', []);
        $unc = (float)$request->input('uncertainty_delta', 0.07);
        $res = (float)$request->input('resolution', 0.1);
        $acc = (float)$request->input('accuracy', 0.1);

        $result = TemperatureCalculationService::calculatePointUncertainty($obs, $spec, $unc, $res, $acc);
        return response()->json($result);
    }
}
