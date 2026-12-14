<?php

namespace App\Http\Controllers;

use App\Models\TimeStandard;
use App\Models\TimeTestData;
use App\Models\Company;
use App\Services\TimeCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TimeStandardController extends Controller
{
    /**
     * Display a listing of Time Standards.
     */
    public function index(Request $request)
    {
        $query = TimeStandard::with(['company', 'testData']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sr_id_no', 'like', "%{$search}%")
                  ->orWhere('model_no', 'like', "%{$search}%")
                  ->orWhere('traceability', 'like', "%{$search}%");
            });
        }

        $standards = $query->orderBy('created_at', 'desc')->paginate(10);
        $standards->appends($request->all());

        return view('standards.time.index', compact('standards'));
    }

    /**
     * Store a newly created Time Standard.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'sr_id_no' => 'required|string|max:100',
            'valid_upto' => 'required|date',
            'traceability' => 'nullable|string|max:500',
            'resolution' => 'nullable|numeric',
            'accuracy' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $standard = TimeStandard::create([
            'name' => $request->name,
            'equipment_name' => $request->input('equipment_name', 'Timer'),
            'type' => $request->type,
            'sr_id_no' => $request->sr_id_no,
            'model_no' => $request->model_no,
            'serial_no' => $request->serial_no,
            'manufacturer' => $request->manufacturer,
            'calibration_date' => $request->calibration_date,
            'valid_upto' => $request->valid_upto,
            'resolution' => $request->input('resolution', 0.01),
            'accuracy' => $request->input('accuracy', 0.01),
            'traceability' => $request->traceability,
            'work_order_no' => $request->work_order_no,
            'calibrated_by' => $request->calibrated_by,
            'checked_by' => $request->checked_by,
            'environment' => $request->environment,
            'is_active' => $request->has('is_active') ? true : false,
            'created_by' => Auth::id(),
        ]);

        // Initialize 8 default calibration points if not present
        for ($i = 1; $i <= 8; $i++) {
            TimeTestData::create([
                'time_standard_id' => $standard->id,
                'point_number' => $i,
                'point_label' => "Calibration Point $i",
            ]);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Time Standard created successfully!',
                'standard' => $standard
            ]);
        }

        return redirect()->route('standards.time.index')->with('success', 'Time Standard created successfully!');
    }

    /**
     * Display Time Standard and its Test Data sheet.
     */
    public function show($id)
    {
        $standard = TimeStandard::with(['testData', 'company'])->findOrFail($id);
        return view('standards.time.show', compact('standard'));
    }

    /**
     * Show the Test Data / Uncertainty Sheet for a Time Standard.
     */
    public function testData($id)
    {
        $standard = TimeStandard::with(['testData'])->findOrFail($id);

        // Ensure 8 points exist
        if ($standard->testData->count() < 8) {
            for ($i = $standard->testData->count() + 1; $i <= 8; $i++) {
                TimeTestData::create([
                    'time_standard_id' => $standard->id,
                    'point_number' => $i,
                    'point_label' => "Calibration Point $i",
                ]);
            }
            $standard->load('testData');
        }

        return view('standards.time.test-data', compact('standard'));
    }

    /**
     * Save all 8 Calibration Points and Recalculate Uncertainty Budget.
     */
    public function saveTestData(Request $request, $id)
    {
        $standard = TimeStandard::findOrFail($id);
        $points = $request->input('points', []);

        DB::beginTransaction();
        try {
            foreach ($points as $ptNum => $ptData) {
                $ptNum = (int) $ptNum;
                if ($ptNum < 1 || $ptNum > 8) continue;

                $obsR1 = $ptData['observed_r1'] ?? null;
                $obsR2 = $ptData['observed_r2'] ?? null;
                $obsR3 = $ptData['observed_r3'] ?? null;
                $obsR4 = $ptData['observed_r4'] ?? null;
                $obsR5 = $ptData['observed_r5'] ?? null;

                $specR1 = $ptData['specified_r1'] ?? null;
                $specR2 = $ptData['specified_r2'] ?? null;
                $specR3 = $ptData['specified_r3'] ?? null;
                $specR4 = $ptData['specified_r4'] ?? null;
                $specR5 = $ptData['specified_r5'] ?? null;

                $calc = TimeCalculationService::calculatePointUncertainty(
                    array_filter([$obsR1, $obsR2, $obsR3, $obsR4, $obsR5], function($v) { return $v !== null && $v !== ''; }),
                    array_filter([$specR1, $specR2, $specR3, $specR4, $specR5], function($v) { return $v !== null && $v !== ''; }),
                    (float) ($standard->resolution ?: 0.01),
                    (float) ($standard->accuracy ?: 0.01)
                );

                TimeTestData::updateOrCreate(
                    [
                        'time_standard_id' => $standard->id,
                        'point_number' => $ptNum
                    ],
                    [
                        'point_label' => "Calibration Point $ptNum",
                        'specified_time_str' => $ptData['specified_time_str'] ?? null,
                        'observed_time_str' => $ptData['observed_time_str'] ?? null,
                        'observed_r1' => TimeCalculationService::parseTimeToSeconds($obsR1),
                        'observed_r2' => TimeCalculationService::parseTimeToSeconds($obsR2),
                        'observed_r3' => TimeCalculationService::parseTimeToSeconds($obsR3),
                        'observed_r4' => TimeCalculationService::parseTimeToSeconds($obsR4),
                        'observed_r5' => TimeCalculationService::parseTimeToSeconds($obsR5),
                        'specified_r1' => TimeCalculationService::parseTimeToSeconds($specR1),
                        'specified_r2' => TimeCalculationService::parseTimeToSeconds($specR2),
                        'specified_r3' => TimeCalculationService::parseTimeToSeconds($specR3),
                        'specified_r4' => TimeCalculationService::parseTimeToSeconds($specR4),
                        'specified_r5' => TimeCalculationService::parseTimeToSeconds($specR5),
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
                        'human_reaction_unc' => $calc['human_reaction_unc'],
                        'std_accuracy_unc' => $calc['std_accuracy_unc'],
                        'combined_uncertainty' => $calc['combined_uncertainty'],
                        'veff' => $calc['veff'],
                        'coverage_factor_k' => $calc['coverage_factor_k'],
                        'expanded_uncertainty' => $calc['expanded_uncertainty'],
                        'error_of_uuc' => $calc['error_of_uuc'],
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Time Standard test data and uncertainty calculations updated successfully!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error saving test data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * AJAX Live Calculation Endpoint.
     */
    public function calculateAjax(Request $request)
    {
        $observed = $request->input('observed', []);
        $specified = $request->input('specified', []);
        $resolution = (float) $request->input('resolution', 0.01);
        $accuracy = (float) $request->input('accuracy', 0.01);

        $calc = TimeCalculationService::calculatePointUncertainty($observed, $specified, $resolution, $accuracy);

        return response()->json([
            'success' => true,
            'data' => $calc
        ]);
    }

    /**
     * Update Time Standard details.
     */
    public function update(Request $request, $id)
    {
        $standard = TimeStandard::findOrFail($id);
        $standard->update($request->only([
            'name',
            'equipment_name',
            'type',
            'sr_id_no',
            'model_no',
            'serial_no',
            'manufacturer',
            'calibration_date',
            'valid_upto',
            'resolution',
            'accuracy',
            'traceability',
            'work_order_no',
            'calibrated_by',
            'checked_by',
            'environment',
            'is_active',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Time Standard updated successfully!'
        ]);
    }

    /**
     * Delete Time Standard.
     */
    public function destroy($id)
    {
        $standard = TimeStandard::findOrFail($id);
        $standard->delete();

        return response()->json([
            'success' => true,
            'message' => 'Time Standard deleted successfully!'
        ]);
    }

    /**
     * Toggle Active Status.
     */
    public function toggleStatus($id)
    {
        $standard = TimeStandard::findOrFail($id);
        $standard->is_active = !$standard->is_active;
        $standard->save();

        return response()->json([
            'success' => true,
            'is_active' => $standard->is_active,
            'message' => 'Status updated successfully!'
        ]);
    }
}
