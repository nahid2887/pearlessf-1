<?php
// app/Http/Controllers/BalanceStandardController.php

namespace App\Http\Controllers;

use App\Models\BalanceStandard;
use App\Models\StandardWeightDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BalanceStandardController extends Controller
{
    /**
     * Display a listing of balance standards.
     */
    public function index()
    {
        $balanceStandards = BalanceStandard::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('standards.balance.index', compact('balanceStandards'));
    }

    /**
     * Store a newly created balance standard in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'use_range' => 'required|string',
            'name' => 'required|string',
            'sr_id_no' => 'required|string|unique:balance_standards,sr_id_no',
            'valid_upto' => 'required|date',
            'traceability' => 'required|string',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $balanceStandard = BalanceStandard::create([
                'use_range' => $request->use_range,
                'name' => $request->name,
                'sr_id_no' => $request->sr_id_no,
                'valid_upto' => $request->valid_upto,
                'traceability' => $request->traceability,
                'description' => $request->description,
                'is_active' => $request->has('is_active'),
                'created_by' => Auth::id()
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Balance standard "' . $balanceStandard->sr_id_no . '" created successfully!'
                ]);
            }

            return redirect()->route('standards.balance.index')
                ->with('success', 'Balance standard "' . $balanceStandard->sr_id_no . '" created successfully!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to create balance standard.');
        }
    }

    /**
     * Display the specified balance standard.
     */
    public function show($id)
    {
        try {
            $balanceStandard = BalanceStandard::with('creator')->findOrFail($id);

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'data' => $balanceStandard
                ]);
            }

            return view('standards.balance.show', compact('balanceStandard'));
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Standard not found'
                ], 404);
            }
            abort(404);
        }
    }

    /**
     * Update the specified balance standard in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $balanceStandard = BalanceStandard::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'use_range' => 'required|string',
                'name' => 'required|string',
                'sr_id_no' => 'required|string|unique:balance_standards,sr_id_no,' . $id,
                'valid_upto' => 'required|date',
                'traceability' => 'required|string',
                'description' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                if ($request->ajax()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $balanceStandard->update([
                'use_range' => $request->use_range,
                'name' => $request->name,
                'sr_id_no' => $request->sr_id_no,
                'valid_upto' => $request->valid_upto,
                'traceability' => $request->traceability,
                'description' => $request->description,
                'is_active' => $request->has('is_active'),
            ]);

            // Check if valid_upto has passed and update weight details accordingly
            $this->updateWeightDetailsOnExpiry($balanceStandard);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Balance standard "' . $balanceStandard->sr_id_no . '" updated successfully!'
                ]);
            }

            return redirect()->route('standards.balance.index')
                ->with('success', 'Balance standard "' . $balanceStandard->sr_id_no . '" updated successfully!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Update failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to update balance standard.');
        }
    }

    /**
     * Update weight details when standard expires.
     * When expired: current data moves to previous, and current becomes blank.
     */
    private function updateWeightDetailsOnExpiry($balanceStandard)
    {
        if ($balanceStandard->valid_upto < now()) {
            foreach ($balanceStandard->weightDetails as $detail) {
                if ($detail->std_value_current !== null) {
                    // Move current data to previous data
                    $detail->std_value_previous = $detail->std_value_current;
                    // Clear current data for new calibration
                    $detail->std_value_current = null;
                    $detail->std_unc_current = null;
                    $detail->drift = null;
                    $detail->save();
                }
            }
        }
    }

    /**
     * Remove the specified balance standard from storage.
     */
    public function destroy($id)
    {
        try {
            $balanceStandard = BalanceStandard::findOrFail($id);
            $srIdNo = $balanceStandard->sr_id_no;

            // Delete related weight details first
            $balanceStandard->weightDetails()->delete();
            $balanceStandard->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Balance standard "' . $srIdNo . '" deleted successfully!'
                ]);
            }

            return redirect()->route('standards.balance.index')
                ->with('success', 'Balance standard "' . $srIdNo . '" deleted successfully!');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Delete failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to delete balance standard.');
        }
    }

    /**
     * Toggle balance standard status.
     */
    public function toggleStatus($id)
    {
        try {
            $balanceStandard = BalanceStandard::findOrFail($id);
            $balanceStandard->is_active = !$balanceStandard->is_active;
            $balanceStandard->save();

            $status = $balanceStandard->is_active ? 'activated' : 'deactivated';

            return response()->json([
                'success' => true,
                'message' => 'Balance standard "' . $balanceStandard->sr_id_no . '" has been ' . $status,
                'is_active' => $balanceStandard->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Status update failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the SR/ID No details page.
     */
    public function srDetails($id)
    {
        $balanceStandard = BalanceStandard::with('weightDetails')->findOrFail($id);
        return view('standards.balance.sr-details', compact('balanceStandard'));
    }

    /**
     * Get standards by weight set name.
     */
    public function getByWeightSet($weightSetName)
    {
        $standards = BalanceStandard::where('name', $weightSetName)
            ->where('is_active', true)
            ->select('id', 'sr_id_no', 'valid_upto', 'traceability')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $standards
        ]);
    }

    /**
     * Get weight details for a specific SR/ID No (AJAX).
     */
    public function getWeightDetails($id)
    {
        try {
            $balanceStandard = BalanceStandard::with('weightDetails')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $balanceStandard->weightDetails
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load weight details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a single weight detail (AJAX).
     */
    public function getWeightDetail($detailId)
    {
        try {
            $weightDetail = StandardWeightDetail::findOrFail($detailId);

            return response()->json([
                'success' => true,
                'data' => $weightDetail
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load weight detail: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store weight details for a specific SR/ID No.
     */
    public function storeWeightDetail(Request $request, $id)
    {
        $balanceStandard = BalanceStandard::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'identifier' => 'required|string',
            'weight' => 'required|numeric',
            'weight_unit' => 'required|string',
            'std_value_current' => 'nullable|numeric',
            'std_unc_current' => 'nullable|numeric',
            'std_value_previous' => 'nullable|numeric',
            'class' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $stdValueCurrent = $request->std_value_current;
            $stdValuePrevious = $request->std_value_previous;

            // If standard is expired, we should only enter current data
            if ($balanceStandard->valid_upto < now()) {
                $stdValuePrevious = null;
            }

            // Calculate drift
            $drift = null;
            if ($stdValueCurrent !== null && $stdValuePrevious !== null) {
                $drift = $stdValueCurrent - $stdValuePrevious;
            }

            $weightDetail = StandardWeightDetail::create([
                'balance_standard_id' => $balanceStandard->id,
                'identifier' => $request->identifier,
                'weight' => $request->weight,
                'weight_unit' => $request->weight_unit,
                'std_value_current' => $stdValueCurrent,
                'std_unc_current' => $request->std_unc_current,
                'std_value_previous' => $stdValuePrevious,
                'drift' => $drift,
                'class' => $request->class,
                'sort_order' => $balanceStandard->weightDetails()->count() + 1,
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Weight detail added successfully!',
                    'data' => $weightDetail
                ]);
            }

            return redirect()->back()->with('success', 'Weight detail added successfully!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to add weight detail: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to add weight detail.');
        }
    }

    /**
     * Update weight detail.
     */
    public function updateWeightDetail(Request $request, $detailId)
    {
        $weightDetail = StandardWeightDetail::findOrFail($detailId);
        $balanceStandard = $weightDetail->balanceStandard;

        $validator = Validator::make($request->all(), [
            'identifier' => 'required|string',
            'weight' => 'required|numeric',
            'weight_unit' => 'required|string',
            'std_value_current' => 'nullable|numeric',
            'std_unc_current' => 'nullable|numeric',
            'std_value_previous' => 'nullable|numeric',
            'class' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $stdValueCurrent = $request->std_value_current;
            $stdValuePrevious = $request->std_value_previous;

            // If standard is expired, don't allow changing previous data
            if ($balanceStandard && $balanceStandard->valid_upto < now()) {
                $stdValuePrevious = $weightDetail->std_value_previous;
            }

            // Calculate drift
            $drift = null;
            if ($stdValueCurrent !== null && $stdValuePrevious !== null) {
                $drift = $stdValueCurrent - $stdValuePrevious;
            }

            $weightDetail->update([
                'identifier' => $request->identifier,
                'weight' => $request->weight,
                'weight_unit' => $request->weight_unit,
                'std_value_current' => $stdValueCurrent,
                'std_unc_current' => $request->std_unc_current,
                'std_value_previous' => $stdValuePrevious,
                'drift' => $drift,
                'class' => $request->class,
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Weight detail updated successfully!'
                ]);
            }

            return redirect()->back()->with('success', 'Weight detail updated successfully!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update weight detail: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to update weight detail.');
        }
    }

    /**
     * Delete weight detail.
     */
    public function destroyWeightDetail($detailId)
    {
        try {
            $weightDetail = StandardWeightDetail::findOrFail($detailId);
            $identifier = $weightDetail->identifier;
            $weightDetail->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Weight detail "' . $identifier . '" deleted successfully!'
                ]);
            }

            return redirect()->back()->with('success', 'Weight detail deleted successfully!');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete weight detail: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to delete weight detail.');
        }
    }

    /**
     * Download sample CSV template for weight details.
     */
    public function downloadWeightSampleCsv($id)
    {
        $balanceStandard = BalanceStandard::findOrFail($id);

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="weight_details_sample_' . $balanceStandard->sr_id_no . '.csv"',
        ];

        $callback = function() use ($balanceStandard) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'identifier', 'weight', 'weight_unit', 'std_value_current',
                'std_unc_current', 'std_value_previous', 'class'
            ]);

            $sampleData = [
                [$balanceStandard->sr_id_no . ' 1mg', '1', 'mg', '0.001001', '0.000001', '0.001002', 'E1'],
                [$balanceStandard->sr_id_no . ' 2mg', '2', 'mg', '0.001999', '0.000001', '0.002000', 'E1'],
                [$balanceStandard->sr_id_no . ' 5mg', '5', 'mg', '0.004999', '0.000001', '0.005000', 'E1'],
                [$balanceStandard->sr_id_no . ' 10mg', '10', 'mg', '0.100002', '0.000001', '0.100010', 'E1'],
            ];

            foreach ($sampleData as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import weight details from CSV.
     */
    public function importWeightDetails(Request $request, $id)
    {
        $balanceStandard = BalanceStandard::findOrFail($id);

        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120'
        ]);

        $file = $request->file('csv_file');
        $skipFirstRow = $request->has('skip_first_row');
        $imported = 0;
        $skipped = 0;
        $errors = [];
        $currentCount = $balanceStandard->weightDetails()->count();
        $isExpired = $balanceStandard->valid_upto < now();

        if (($handle = fopen($file->getPathname(), 'r')) !== false) {
            $rowNumber = 0;

            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                $rowNumber++;

                if ($skipFirstRow && $rowNumber == 1) {
                    continue;
                }

                if (empty(array_filter($data))) {
                    continue;
                }

                $firstColumn = $data[0];
                if (strpos($firstColumn, "\xEF\xBB\xBF") === 0) {
                    $firstColumn = substr($firstColumn, 3);
                }

                $stdValueCurrent = $data[3] ?? null;
                $stdValuePrevious = $data[5] ?? null;

                if ($isExpired) {
                    $stdValuePrevious = null;
                }

                $detailData = [
                    'identifier' => $firstColumn,
                    'weight' => $data[1] ?? null,
                    'weight_unit' => $data[2] ?? null,
                    'std_value_current' => $stdValueCurrent,
                    'std_unc_current' => $data[4] ?? null,
                    'std_value_previous' => $stdValuePrevious,
                    'class' => $data[6] ?? null,
                ];

                $validator = Validator::make($detailData, [
                    'identifier' => 'required|string',
                    'weight' => 'required|numeric',
                    'weight_unit' => 'required|in:mg,g,kg',
                    'std_value_current' => 'nullable|numeric',
                    'std_unc_current' => 'nullable|numeric',
                    'std_value_previous' => 'nullable|numeric',
                    'class' => 'nullable|string',
                ]);

                if ($validator->fails()) {
                    $skipped++;
                    $errors[] = "Row {$rowNumber}: " . implode(', ', $validator->errors()->all());
                    continue;
                }

                try {
                    $drift = null;
                    if ($detailData['std_value_current'] !== null && $detailData['std_value_previous'] !== null) {
                        $drift = $detailData['std_value_current'] - $detailData['std_value_previous'];
                    }

                    $currentCount++;

                    StandardWeightDetail::create([
                        'balance_standard_id' => $balanceStandard->id,
                        'identifier' => $detailData['identifier'],
                        'weight' => $detailData['weight'],
                        'weight_unit' => $detailData['weight_unit'],
                        'std_value_current' => $detailData['std_value_current'],
                        'std_unc_current' => $detailData['std_unc_current'],
                        'std_value_previous' => $detailData['std_value_previous'],
                        'drift' => $drift,
                        'class' => $detailData['class'],
                        'sort_order' => $currentCount,
                    ]);

                    $imported++;
                } catch (\Exception $e) {
                    $skipped++;
                    $errors[] = "Row {$rowNumber}: " . $e->getMessage();
                }
            }

            fclose($handle);
        }

        if ($imported > 0) {
            return response()->json([
                'success' => true,
                'imported' => $imported,
                'skipped' => $skipped,
                'errors' => $errors,
                'message' => "Imported: {$imported} weight details, Skipped: {$skipped} records"
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No records were imported. Please check your CSV file format.'
            ], 400);
        }
    }

    /**
     * Check and update weight details when standard expires.
     */
    public function checkAndUpdateExpiredStandards()
    {
        $expiredStandards = BalanceStandard::where('valid_upto', '<', now())
            ->where('is_active', true)
            ->get();

        $updatedCount = 0;

        foreach ($expiredStandards as $standard) {
            foreach ($standard->weightDetails as $detail) {
                if ($detail->std_value_current !== null) {
                    $detail->std_value_previous = $detail->std_value_current;
                    $detail->std_value_current = null;
                    $detail->std_unc_current = null;
                    $detail->drift = null;
                    $detail->save();
                    $updatedCount++;
                }
            }
        }

        \Log::info('Expired standards processed', [
            'standards_processed' => $expiredStandards->count(),
            'weight_details_updated' => $updatedCount
        ]);

        return response()->json([
            'success' => true,
            'message' => count($expiredStandards) . ' expired standards processed, ' . $updatedCount . ' weight details updated.'
        ]);
    }
}
