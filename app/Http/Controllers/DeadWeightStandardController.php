<?php

namespace App\Http\Controllers;

use App\Models\DeadWeightStandard;
use App\Models\DeadWeightDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class DeadWeightStandardController extends Controller
{
    /**
     * Display a listing of Dead Weight standards.
     */
    public function index(Request $request)
    {
        $query = DeadWeightStandard::with('creator')->withCount('weightDetails');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sr_id_no', 'like', "%{$search}%")
                    ->orWhere('class', 'like', "%{$search}%")
                    ->orWhere('use_range', 'like', "%{$search}%")
                    ->orWhere('traceability', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active' ? 1 : 0);
        }

        if ($request->filled('class_filter')) {
            $query->where('class', $request->class_filter);
        }

        $deadWeightStandards = $query->orderBy('created_at', 'desc')->paginate(20);

        // Statistics
        $totalStandards = DeadWeightStandard::count();
        $activeStandards = DeadWeightStandard::where('is_active', true)->count();
        $expiredStandards = DeadWeightStandard::where('valid_upto', '<', now())->count();
        $totalWeightDetails = DeadWeightDetail::count();

        return view('standards.dead_weight_200g.index', compact(
            'deadWeightStandards',
            'totalStandards',
            'activeStandards',
            'expiredStandards',
            'totalWeightDetails'
        ));
    }

    /**
     * Store a newly created dead weight standard.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'use_range' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'sr_id_no' => 'required|string|max:255|unique:dead_weight_standards,sr_id_no',
            'class' => 'nullable|string|max:50',
            'valid_upto' => 'required|date',
            'traceability' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $deadWeightStandard = DeadWeightStandard::create([
                'use_range' => $request->use_range,
                'name' => $request->name,
                'sr_id_no' => $request->sr_id_no,
                'class' => $request->class,
                'valid_upto' => $request->valid_upto,
                'traceability' => $request->traceability,
                'description' => $request->description,
                'is_active' => $request->has('is_active') ? (bool)$request->is_active : true,
                'created_by' => Auth::id() ?? 1
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Dead Weight standard "' . $deadWeightStandard->sr_id_no . '" created successfully!',
                    'data' => $deadWeightStandard
                ]);
            }

            return redirect()->route('standards.dead-weight-200g.index')
                ->with('success', 'Dead Weight standard "' . $deadWeightStandard->sr_id_no . '" created successfully!');

        } catch (\Exception $e) {
            Log::error('DeadWeightStandard create error: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to create dead weight standard.');
        }
    }

    /**
     * Display the specified standard.
     */
    public function show($id)
    {
        try {
            $deadWeightStandard = DeadWeightStandard::with('creator')->findOrFail($id);

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'data' => $deadWeightStandard
                ]);
            }

            return response()->json(['success' => true, 'data' => $deadWeightStandard]);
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
     * Update the specified standard in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $deadWeightStandard = DeadWeightStandard::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'use_range' => 'required|string|max:255',
                'name' => 'required|string|max:255',
                'sr_id_no' => 'required|string|max:255|unique:dead_weight_standards,sr_id_no,' . $id,
                'class' => 'nullable|string|max:50',
                'valid_upto' => 'required|date',
                'traceability' => 'required|string|max:255',
                'description' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                if ($request->ajax()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $deadWeightStandard->update([
                'use_range' => $request->use_range,
                'name' => $request->name,
                'sr_id_no' => $request->sr_id_no,
                'class' => $request->class,
                'valid_upto' => $request->valid_upto,
                'traceability' => $request->traceability,
                'description' => $request->description,
                'is_active' => $request->has('is_active') ? (bool)$request->is_active : $deadWeightStandard->is_active,
            ]);

            // Check if valid_upto has passed and update weight details accordingly
            $this->updateWeightDetailsOnExpiry($deadWeightStandard);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Dead Weight standard "' . $deadWeightStandard->sr_id_no . '" updated successfully!',
                    'data' => $deadWeightStandard
                ]);
            }

            return redirect()->route('standards.dead-weight-200g.index')
                ->with('success', 'Dead Weight standard "' . $deadWeightStandard->sr_id_no . '" updated successfully!');

        } catch (\Exception $e) {
            Log::error('DeadWeightStandard update error: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Update failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to update dead weight standard.');
        }
    }

    /**
     * Remove the specified standard.
     */
    public function destroy($id)
    {
        try {
            $deadWeightStandard = DeadWeightStandard::findOrFail($id);
            $srIdNo = $deadWeightStandard->sr_id_no;

            // Delete related weight details first
            $deadWeightStandard->weightDetails()->delete();
            $deadWeightStandard->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Dead Weight standard "' . $srIdNo . '" deleted successfully!'
                ]);
            }

            return redirect()->route('standards.dead-weight-200g.index')
                ->with('success', 'Dead Weight standard "' . $srIdNo . '" deleted successfully!');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Delete failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to delete dead weight standard.');
        }
    }

    /**
     * Toggle standard status.
     */
    public function toggleStatus($id)
    {
        try {
            $deadWeightStandard = DeadWeightStandard::findOrFail($id);
            $deadWeightStandard->is_active = !$deadWeightStandard->is_active;
            $deadWeightStandard->save();

            $status = $deadWeightStandard->is_active ? 'activated' : 'deactivated';

            return response()->json([
                'success' => true,
                'message' => 'Dead Weight standard "' . $deadWeightStandard->sr_id_no . '" has been ' . $status,
                'is_active' => $deadWeightStandard->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Status update failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the SR/ID No details page (weight details table).
     */
    public function srDetails($id)
    {
        $deadWeightStandard = DeadWeightStandard::with(['weightDetails' => function ($q) {
            $q->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
        }])->findOrFail($id);

        return view('standards.dead_weight_200g.sr-details', compact('deadWeightStandard'));
    }

    /**
     * Get weight details for a specific standard (AJAX).
     */
    public function getWeightDetails($id)
    {
        try {
            $deadWeightStandard = DeadWeightStandard::with(['weightDetails' => function ($q) {
                $q->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
            }])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $deadWeightStandard->weightDetails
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
            $weightDetail = DeadWeightDetail::findOrFail($detailId);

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
     * Store weight detail for a specific standard.
     */
    public function storeWeightDetail(Request $request, $id)
    {
        $deadWeightStandard = DeadWeightStandard::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'identifier' => 'required|string|max:255',
            'denomination' => 'nullable|numeric',
            'weight' => 'required|numeric',
            'weight_unit' => 'required|string|max:20',
            'lc_std_balance' => 'nullable|string|max:100',
            'std_value_current' => 'nullable|numeric',
            'std_unc_current' => 'nullable|numeric',
            'std_value_previous' => 'nullable|numeric',
            'class' => 'nullable|string|max:50',
            'sr_id' => 'nullable|string|max:100',
            'cmc' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $stdValueCurrent = $request->std_value_current !== null && $request->std_value_current !== '' ? (float)$request->std_value_current : null;
            $stdValuePrevious = $request->std_value_previous !== null && $request->std_value_previous !== '' ? (float)$request->std_value_previous : null;

            // If standard is expired, previous is preserved and current can be entered
            if ($deadWeightStandard->valid_upto < now()) {
                // Expired handling if needed
            }

            // Calculate drift
            $drift = null;
            if ($stdValueCurrent !== null && $stdValuePrevious !== null) {
                $drift = $stdValueCurrent - $stdValuePrevious;
            }

            $denomination = $request->denomination !== null && $request->denomination !== '' ? (float)$request->denomination : (float)$request->weight;

            $weightDetail = DeadWeightDetail::create([
                'dead_weight_standard_id' => $deadWeightStandard->id,
                'identifier' => $request->identifier,
                'denomination' => $denomination,
                'weight' => $request->weight,
                'weight_unit' => $request->weight_unit,
                'lc_std_balance' => $request->lc_std_balance,
                'std_value_current' => $stdValueCurrent,
                'std_unc_current' => $request->std_unc_current !== null && $request->std_unc_current !== '' ? (float)$request->std_unc_current : null,
                'std_value_previous' => $stdValuePrevious,
                'drift' => $drift,
                'class' => $request->class,
                'sr_id' => $request->sr_id ?? $deadWeightStandard->sr_id_no,
                'cmc' => $request->cmc,
                'sort_order' => $deadWeightStandard->weightDetails()->count() + 1,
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
            Log::error('DeadWeightDetail store error: ' . $e->getMessage());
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
        $weightDetail = DeadWeightDetail::findOrFail($detailId);
        $deadWeightStandard = $weightDetail->deadWeightStandard;

        $validator = Validator::make($request->all(), [
            'identifier' => 'required|string|max:255',
            'denomination' => 'nullable|numeric',
            'weight' => 'required|numeric',
            'weight_unit' => 'required|string|max:20',
            'lc_std_balance' => 'nullable|string|max:100',
            'std_value_current' => 'nullable|numeric',
            'std_unc_current' => 'nullable|numeric',
            'std_value_previous' => 'nullable|numeric',
            'class' => 'nullable|string|max:50',
            'sr_id' => 'nullable|string|max:100',
            'cmc' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $stdValueCurrent = $request->std_value_current !== null && $request->std_value_current !== '' ? (float)$request->std_value_current : null;
            $stdValuePrevious = $request->std_value_previous !== null && $request->std_value_previous !== '' ? (float)$request->std_value_previous : null;

            // If standard is expired, don't allow changing previous data
            if ($deadWeightStandard && $deadWeightStandard->valid_upto < now()) {
                $stdValuePrevious = $weightDetail->std_value_previous;
            }

            // Calculate drift
            $drift = null;
            if ($stdValueCurrent !== null && $stdValuePrevious !== null) {
                $drift = $stdValueCurrent - $stdValuePrevious;
            }

            $denomination = $request->denomination !== null && $request->denomination !== '' ? (float)$request->denomination : (float)$request->weight;

            $weightDetail->update([
                'identifier' => $request->identifier,
                'denomination' => $denomination,
                'weight' => $request->weight,
                'weight_unit' => $request->weight_unit,
                'lc_std_balance' => $request->lc_std_balance,
                'std_value_current' => $stdValueCurrent,
                'std_unc_current' => $request->std_unc_current !== null && $request->std_unc_current !== '' ? (float)$request->std_unc_current : null,
                'std_value_previous' => $stdValuePrevious,
                'drift' => $drift,
                'class' => $request->class,
                'sr_id' => $request->sr_id ?? $weightDetail->sr_id,
                'cmc' => $request->cmc,
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Weight detail updated successfully!',
                    'data' => $weightDetail
                ]);
            }

            return redirect()->back()->with('success', 'Weight detail updated successfully!');

        } catch (\Exception $e) {
            Log::error('DeadWeightDetail update error: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Update failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to update weight detail.');
        }
    }

    /**
     * Remove weight detail.
     */
    public function destroyWeightDetail($detailId)
    {
        try {
            $weightDetail = DeadWeightDetail::findOrFail($detailId);
            $identifier = $weightDetail->identifier;
            $weightDetail->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Weight detail "' . $identifier . '" deleted successfully!'
                ]);
            }

            return redirect()->back()->with('success', 'Weight detail "' . $identifier . '" deleted successfully!');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Delete failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to delete weight detail.');
        }
    }

    /**
     * Download sample CSV format for Dead Weight details.
     */
    public function downloadWeightSampleCsv($id)
    {
        $deadWeightStandard = DeadWeightStandard::findOrFail($id);
        $fileName = 'sample_dead_weight_details_' . str_replace('/', '_', $deadWeightStandard->sr_id_no) . '.csv';

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = [
            'No.',
            'UUC Denomination',
            'L.C. of Std. Weighing Balance',
            'Std. Value from Current certificate(g)',
            'Std. Unc in Current Report(g)',
            'Std. Value from previous report(g)',
            'Class',
            'SR/ID',
            'CMC'
        ];

        $callback = function () use ($deadWeightStandard, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $sampleData = [
                ['1', '0.001', '0.00001', '0.001001', '0.000001', '0.001002', $deadWeightStandard->class ?? 'E1', $deadWeightStandard->sr_id_no, '0.000006'],
                ['2', '0.002', '0.00001', '0.001999', '0.000001', '0.002000', $deadWeightStandard->class ?? 'E1', $deadWeightStandard->sr_id_no, '0.000006'],
                ['3', '0.005', '0.00001', '0.004999', '0.000001', '0.005000', $deadWeightStandard->class ?? 'E1', $deadWeightStandard->sr_id_no, '0.000006'],
                ['4', '0.010', '0.00001', '0.010002', '0.000001', '0.010010', $deadWeightStandard->class ?? 'E1', $deadWeightStandard->sr_id_no, '0.000008'],
                ['5', '200.0', '0.0001', '200.00007', '0.00003', '200.00007', $deadWeightStandard->class ?? 'E1', $deadWeightStandard->sr_id_no, '0.0003'],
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
        $deadWeightStandard = DeadWeightStandard::findOrFail($id);

        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120'
        ]);

        $file = $request->file('csv_file');
        $skipFirstRow = $request->has('skip_first_row');
        $imported = 0;
        $skipped = 0;
        $errors = [];
        $currentCount = $deadWeightStandard->weightDetails()->count();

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

                // Header check
                if ($rowNumber == 1 && (strtolower(trim($data[0])) == 'no.' || strtolower(trim($data[0])) == 'no' || strtolower(trim($data[1])) == 'uuc denomination')) {
                    continue;
                }

                // Support both formats:
                // Format A (9 cols): No., UUC Denomination, L.C., Std Curr, Unc, Std Prev, Class, SR/ID, CMC
                // Format B (7 cols): Identifier, Weight, Unit, Std Curr, Unc, Std Prev, Class
                if (count($data) >= 7) {
                    $denom = is_numeric($data[1]) ? (float)$data[1] : 0;
                    $lc = $data[2] ?? null;
                    $curr = isset($data[3]) && $data[3] !== '' && is_numeric($data[3]) ? (float)$data[3] : null;
                    $unc = isset($data[4]) && $data[4] !== '' && is_numeric($data[4]) ? (float)$data[4] : null;
                    $prev = isset($data[5]) && $data[5] !== '' && is_numeric($data[5]) ? (float)$data[5] : null;
                    $class = $data[6] ?? ($deadWeightStandard->class ?? null);
                    $srId = $data[7] ?? $deadWeightStandard->sr_id_no;
                    $cmc = $data[8] ?? null;

                    $drift = null;
                    if ($curr !== null && $prev !== null) {
                        $drift = $curr - $prev;
                    }

                    $unit = 'g';
                    $identifier = ($srId ? $srId . ' ' : '') . ($denom < 1 && $denom > 0 ? ($denom * 1000) . 'mg' : $denom . 'g');

                    try {
                        DeadWeightDetail::create([
                            'dead_weight_standard_id' => $deadWeightStandard->id,
                            'identifier' => $identifier,
                            'denomination' => $denom,
                            'weight' => $denom,
                            'weight_unit' => $unit,
                            'lc_std_balance' => $lc,
                            'std_value_current' => $curr,
                            'std_unc_current' => $unc,
                            'std_value_previous' => $prev,
                            'drift' => $drift,
                            'class' => $class,
                            'sr_id' => $srId,
                            'cmc' => $cmc,
                            'sort_order' => ++$currentCount,
                        ]);
                        $imported++;
                    } catch (\Exception $e) {
                        $skipped++;
                        $errors[] = "Row {$rowNumber}: " . $e->getMessage();
                    }
                } else {
                    $skipped++;
                    $errors[] = "Row {$rowNumber}: Not enough columns.";
                }
            }

            fclose($handle);

            return response()->json([
                'success' => true,
                'imported' => $imported,
                'skipped' => $skipped,
                'errors' => $errors,
                'message' => "Imported: {$imported} weight details, Skipped: {$skipped} records"
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to read CSV file.'
        ], 400);
    }

    /**
     * Get standards by weight set / name.
     */
    public function getByWeightSet($weightSetName)
    {
        $standards = DeadWeightStandard::where('name', $weightSetName)
            ->where('is_active', true)
            ->select('id', 'name', 'sr_id_no', 'class', 'use_range', 'valid_upto', 'traceability')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $standards
        ]);
    }

    /**
     * Update weight details on standard expiry.
     */
    private function updateWeightDetailsOnExpiry(DeadWeightStandard $standard)
    {
        if ($standard->valid_upto < now()) {
            foreach ($standard->weightDetails as $detail) {
                if ($detail->std_value_current !== null) {
                    $detail->std_value_previous = $detail->std_value_current;
                    $detail->std_value_current = null;
                    $detail->std_unc_current = null;
                    $detail->drift = null;
                    $detail->save();
                }
            }
        }
    }
}
