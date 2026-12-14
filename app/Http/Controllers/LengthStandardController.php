<?php

namespace App\Http\Controllers;

use App\Models\LengthStandard;
use App\Models\LengthTestData;
use App\Models\Company;
use App\Services\LengthCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LengthStandardController extends Controller
{
    public function index(Request $request)
    {
        $query = LengthStandard::with('company', 'creator');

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

        return view('standards.length.index', compact('standards', 'companies'));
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
        $validated['resolution'] = $validated['resolution'] ?? 0.01;
        $validated['accuracy'] = $validated['accuracy'] ?? 0.01;

        $standard = LengthStandard::create($validated);

        // Pre-create 8 default test points matching Excel Length tab
        $defaultPoints = [
            1 => ['label' => 'Canister Diameter(ISO)', 'unc' => 0.01, 'corr' => 0.03, 'obs' => [75.0, 75.01, 75.0], 'spec' => [75.0, 75.0, 75.0]],
            2 => ['label' => 'Canister Height(ISO)', 'unc' => 0.01, 'corr' => 0.03, 'obs' => [125.2, 125.1, 125.1], 'spec' => [125.0, 125.0, 125.0]],
            3 => ['label' => 'Canister Diameter(AATCC)', 'unc' => 0.01, 'corr' => 0.03, 'obs' => [90.1, 90.2, 90.1], 'spec' => [90.0, 90.0, 90.0]],
            4 => ['label' => 'Canister Height(AATCC)', 'unc' => 0.01, 'corr' => 0.03, 'obs' => [200.3, 200.3, 200.4], 'spec' => [200.0, 200.0, 200.0]],
            5 => ['label' => 'Steel Ball Dia', 'unc' => 0.01, 'corr' => 0.03, 'obs' => [6.06, 6.08, 6.05], 'spec' => [6.0, 6.0, 6.0]],
            6 => ['label' => 'Calibration Point 6', 'unc' => 0.01, 'corr' => 0.03, 'obs' => [], 'spec' => []],
            7 => ['label' => 'Calibration Point 7', 'unc' => 0.01, 'corr' => 0.03, 'obs' => [], 'spec' => []],
            8 => ['label' => 'Calibration Point 8', 'unc' => 0.01, 'corr' => 0.03, 'obs' => [], 'spec' => []],
        ];

        foreach ($defaultPoints as $pNum => $pData) {
            $calc = LengthCalculationService::calculatePointUncertainty(
                $pData['obs'],
                $pData['spec'],
                $pData['unc'],
                $pData['corr'],
                $standard->resolution
            );

            LengthTestData::create([
                'length_standard_id' => $standard->id,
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
                'human_error' => $calc['human_error'],
                'std_resolution' => $calc['std_resolution'],
                'temp_drift' => $calc['temp_drift'],
                'temp_variation' => $calc['temp_variation'],
                'combined_uncertainty' => $calc['combined_uncertainty'],
                'veff' => $calc['veff'],
                'coverage_factor_k' => $calc['coverage_factor_k'],
                'expanded_uncertainty' => $calc['expanded_uncertainty'],
                'error_of_uuc' => $calc['error_of_uuc'],
            ]);
        }

        return redirect()->route('standards.length.test-data', $standard->id)
            ->with('success', 'Length Standard created successfully with default uncertainty calibration points.');
    }

    public function show($id)
    {
        $standard = LengthStandard::with(['testData', 'company', 'creator'])->findOrFail($id);
        return view('standards.length.show', compact('standard'));
    }

    public function update(Request $request, $id)
    {
        $standard = LengthStandard::findOrFail($id);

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

        return redirect()->back()->with('success', 'Length Standard updated successfully.');
    }

    public function destroy($id)
    {
        $standard = LengthStandard::findOrFail($id);
        $standard->delete();

        return redirect()->route('standards.length.index')->with('success', 'Length Standard deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $standard = LengthStandard::findOrFail($id);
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
        $standard = LengthStandard::with('testData', 'company')->findOrFail($id);
        
        $labels = [
            1 => 'Canister Diameter(ISO)',
            2 => 'Canister Height(ISO)',
            3 => 'Canister Diameter(AATCC)',
            4 => 'Canister Height(AATCC)',
            5 => 'Steel Ball Dia',
            6 => 'Calibration Point 6',
            7 => 'Calibration Point 7',
            8 => 'Calibration Point 8',
        ];

        $existingPoints = $standard->testData->keyBy('point_number');
        for ($i = 1; $i <= 8; $i++) {
            if (!isset($existingPoints[$i])) {
                LengthTestData::create([
                    'length_standard_id' => $standard->id,
                    'point_number' => $i,
                    'point_label' => $labels[$i] ?? "Calibration Point {$i}",
                    'uncertainty_delta' => 0.01,
                    'correction' => 0.03,
                ]);
            }
        }

        $standard->load('testData');
        return view('standards.length.test-data', compact('standard'));
    }

    public function saveTestData(Request $request, $id)
    {
        $standard = LengthStandard::findOrFail($id);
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

            $unc = isset($data['uncertainty_delta']) && is_numeric($data['uncertainty_delta']) ? (float)$data['uncertainty_delta'] : 0.01;
            $corr = isset($data['correction']) && is_numeric($data['correction']) ? (float)$data['correction'] : 0.03;

            $calc = LengthCalculationService::calculatePointUncertainty(
                $obs,
                $spec,
                $unc,
                $corr,
                $standard->resolution
            );

            LengthTestData::updateOrCreate(
                ['length_standard_id' => $standard->id, 'point_number' => $pNum],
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
                    'human_error' => $calc['human_error'],
                    'std_resolution' => $calc['std_resolution'],
                    'temp_drift' => $calc['temp_drift'],
                    'temp_variation' => $calc['temp_variation'],
                    'combined_uncertainty' => $calc['combined_uncertainty'],
                    'veff' => $calc['veff'],
                    'coverage_factor_k' => $calc['coverage_factor_k'],
                    'expanded_uncertainty' => $calc['expanded_uncertainty'],
                    'error_of_uuc' => $calc['error_of_uuc'],
                ]
            );
        }

        return redirect()->back()->with('success', 'Length test data and uncertainty calculations updated successfully.');
    }

    public function calculateAjax(Request $request)
    {
        $obs = $request->input('observed', []);
        $spec = $request->input('specified', []);
        $unc = (float)$request->input('uncertainty_delta', 0.01);
        $corr = (float)$request->input('correction', 0.03);
        $res = (float)$request->input('resolution', 0.01);

        $result = LengthCalculationService::calculatePointUncertainty($obs, $spec, $unc, $corr, $res);
        return response()->json($result);
    }
}
