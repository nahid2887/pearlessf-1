<?php
// app/Http/Controllers/CertificateTestDataController.php

namespace App\Http\Controllers;

use App\Models\BalanceStandard;
use App\Models\RepeatabilityTestData;
use App\Models\EccentricityTestData;
use App\Models\LinearityTestData;
use App\Models\UncertaintyBudget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CertificateTestDataController extends Controller
{
    /**
     * Show the certificate test data form
     */
    public function index($balanceStandardId)
    {
        $balanceStandard = BalanceStandard::with([
            'repeatabilityTests',
            'eccentricityTests',
            'linearityTests',
            'uncertaintyBudgets'
        ])->findOrFail($balanceStandardId);

        return view('standards.balance.certificate-test-data', compact('balanceStandard'));
    }

    /**
     * Save all test data
     */
    public function saveTestData(Request $request, $balanceStandardId)
    {
        $balanceStandard = BalanceStandard::findOrFail($balanceStandardId);

        DB::beginTransaction();

        try {
            // 1. Save Repeatability Test Data
            $this->saveRepeatabilityData($request, $balanceStandard->id);

            // 2. Save Eccentricity Test Data
            $this->saveEccentricityData($request, $balanceStandard->id);

            // 3. Save Linearity Test Data
            $this->saveLinearityData($request, $balanceStandard->id);

            // 4. Calculate and Save Uncertainty Budget
            $this->calculateAndSaveUncertainty($balanceStandard->id);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Test data saved successfully!'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save repeatability test data
     */
    private function saveRepeatabilityData($request, $balanceStandardId)
    {
        // Delete existing data
        RepeatabilityTestData::where('balance_standard_id', $balanceStandardId)->delete();

        $testLoad = $request->test_load;

        for ($i = 1; $i <= 10; $i++) {
            $readingValue = $request->input("reading_{$i}");

            if ($readingValue !== null) {
                RepeatabilityTestData::create([
                    'balance_standard_id' => $balanceStandardId,
                    'test_load' => $testLoad,
                    'reading_number' => $i,
                    'reading_value' => $readingValue
                ]);
            }
        }
    }

    /**
     * Save eccentricity test data
     */
    private function saveEccentricityData($request, $balanceStandardId)
    {
        // Delete existing data
        EccentricityTestData::where('balance_standard_id', $balanceStandardId)->delete();

        $testLoad = $request->ecc_test_load;
        $d1 = $request->d1 ?? 150;
        $d2 = $request->d2 ?? 300;
        $eccentricityValue = $request->eccentricity ?? 0.001;

        $positions = ['center', 'front', 'back', 'left', 'right'];
        $centerReading = null;

        // First, get center reading to calculate deviations
        foreach ($positions as $position) {
            $readingValue = $request->input("position_{$position}");
            if ($position === 'center') {
                $centerReading = $readingValue;
            }
        }

        // Save all position readings
        foreach ($positions as $position) {
            $readingValue = $request->input("position_{$position}");

            if ($readingValue !== null) {
                $deviation = ($position !== 'center' && $centerReading)
                    ? $readingValue - $centerReading
                    : null;

                EccentricityTestData::create([
                    'balance_standard_id' => $balanceStandardId,
                    'test_load' => $testLoad,
                    'd1' => $d1,
                    'd2' => $d2,
                    'eccentricity_value' => $eccentricityValue,
                    'position' => $position,
                    'reading_value' => $readingValue,
                    'deviation' => $deviation
                ]);
            }
        }
    }

    /**
     * Save linearity test data
     */
    private function saveLinearityData($request, $balanceStandardId)
    {
        // Delete existing data
        LinearityTestData::where('balance_standard_id', $balanceStandardId)->delete();

        for ($point = 1; $point <= 3; $point++) {
            $nominal = $request->input("nominal_{$point}");
            $actual = $request->input("actual_{$point}");

            if ($nominal !== null && $actual !== null) {
                $error = $actual - $nominal;

                LinearityTestData::create([
                    'balance_standard_id' => $balanceStandardId,
                    'calibration_point' => "Cal Point {$point}",
                    'nominal_value' => $nominal,
                    'actual_value' => $actual,
                    'error' => $error
                ]);
            }
        }
    }

    /**
     * Calculate and save uncertainty budget
     */
    private function calculateAndSaveUncertainty($balanceStandardId)
    {
        // Delete existing uncertainty budgets
        UncertaintyBudget::where('balance_standard_id', $balanceStandardId)->delete();

        // Get repeatability readings
        $repeatabilityData = RepeatabilityTestData::where('balance_standard_id', $balanceStandardId)
            ->orderBy('reading_number')
            ->get();

        $readings = $repeatabilityData->pluck('reading_value')->toArray();

        // Calculate Type A uncertainty
        $stats = RepeatabilityTestData::calculateStatistics($readings);

        // Get eccentricity data for U5
        $eccentricityData = EccentricityTestData::where('balance_standard_id', $balanceStandardId)
            ->where('position', 'center')
            ->first();

        $d1 = $eccentricityData->d1 ?? 150;
        $d2 = $eccentricityData->d2 ?? 300;
        $eccentricityValue = $eccentricityData->eccentricity_value ?? 0.001;
        $u5 = EccentricityTestData::calculateU5($d1, $d2, $eccentricityValue);

        // Get linearity test data
        $linearityData = LinearityTestData::where('balance_standard_id', $balanceStandardId)->get();

        foreach ($linearityData as $linearity) {
            // For each calibration point, create uncertainty budget
            $uncertaintyBudget = new UncertaintyBudget();
            $uncertaintyBudget->balance_standard_id = $balanceStandardId;
            $uncertaintyBudget->calibration_point = $linearity->calibration_point;
            $uncertaintyBudget->nominal_value = $linearity->nominal_value;
            $uncertaintyBudget->mean_value = $stats['mean'];
            $uncertaintyBudget->standard_deviation = $stats['std_deviation'];
            $uncertaintyBudget->type_a_uncertainty = $stats['type_a_uncertainty'];
            $uncertaintyBudget->degrees_freedom_a = $stats['degrees_freedom'];
            $uncertaintyBudget->u5_eccentricity_uncertainty = $u5;

            // Calculate combined uncertainty
            $uncertainties = [
                $stats['type_a_uncertainty'],
                $u5
                // Add other U1-U4 as they come from the request
            ];

            $combinedUncertainty = UncertaintyBudget::calculateCombinedUncertainty($uncertainties);
            $expandedUncertainty = $combinedUncertainty * 2; // k=2 for 95%

            $uncertaintyBudget->combined_uncertainty = $combinedUncertainty;
            $uncertaintyBudget->coverage_factor = 2;
            $uncertaintyBudget->expanded_uncertainty = $expandedUncertainty;

            $uncertaintyBudget->save();
        }
    }

    /**
     * Get test data for AJAX
     */
    public function getTestData($balanceStandardId)
    {
        $repeatabilityData = RepeatabilityTestData::where('balance_standard_id', $balanceStandardId)
            ->orderBy('reading_number')
            ->get();

        $eccentricityData = EccentricityTestData::where('balance_standard_id', $balanceStandardId)->get();

        $linearityData = LinearityTestData::where('balance_standard_id', $balanceStandardId)->get();

        $uncertaintyBudgets = UncertaintyBudget::where('balance_standard_id', $balanceStandardId)->get();

        return response()->json([
            'success' => true,
            'repeatability' => $repeatabilityData,
            'eccentricity' => $eccentricityData,
            'linearity' => $linearityData,
            'uncertainty' => $uncertaintyBudgets
        ]);
    }
}
