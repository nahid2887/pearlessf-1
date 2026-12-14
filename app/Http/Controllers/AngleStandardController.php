<?php

namespace App\Http\Controllers;

use App\Models\AngleStandard;
use App\Models\AngleStandardDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AngleStandardController extends Controller
{
    /**
     * Display a listing of angle standards.
     */
    public function index(Request $request)
    {
        $query = AngleStandard::with('creator');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sr_id_no', 'like', "%{$search}%")
                    ->orWhere('serial_no', 'like', "%{$search}%")
                    ->orWhere('certificate_no', 'like', "%{$search}%")
                    ->orWhere('use_range', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active' ? 1 : 0);
        }

        $angleStandards = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('standards.angle.index', compact('angleStandards'));
    }

    /**
     * Store a newly created angle standard in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ref_no' => 'nullable|string|max:50',
            'use_range' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'sr_id_no' => 'required|string|max:255|unique:angle_standards,sr_id_no',
            'serial_no' => 'nullable|string|max:255',
            'certificate_no' => 'nullable|string|max:255',
            'cal_date' => 'nullable|date',
            'valid_upto' => 'required|date',
            'unc' => 'nullable|string|max:100',
            'acc' => 'nullable|string|max:100',
            'traceability' => 'required|string|max:255',
            'material' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $angleStandard = AngleStandard::create([
                'ref_no' => $request->ref_no,
                'use_range' => $request->use_range,
                'name' => $request->name,
                'sr_id_no' => $request->sr_id_no,
                'serial_no' => $request->serial_no,
                'certificate_no' => $request->certificate_no,
                'cal_date' => $request->cal_date,
                'valid_upto' => $request->valid_upto,
                'unc' => $request->unc,
                'acc' => $request->acc,
                'traceability' => $request->traceability ?? 'Transcal Technologies LLP',
                'material' => $request->material ?? 'Steel',
                'description' => $request->description,
                'is_active' => $request->has('is_active') ? (bool)$request->is_active : true,
                'created_by' => Auth::id() ?? 1
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Angle standard "' . $angleStandard->sr_id_no . '" created successfully!'
                ]);
            }

            return redirect()->route('standards.angle.index')
                ->with('success', 'Angle standard "' . $angleStandard->sr_id_no . '" created successfully!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to create angle standard: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified angle standard.
     */
    public function show($id)
    {
        try {
            $angleStandard = AngleStandard::with('creator', 'angleDetails')->findOrFail($id);

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'data' => $angleStandard
                ]);
            }

            return view('standards.angle.show', compact('angleStandard'));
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
     * Update the specified angle standard in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $angleStandard = AngleStandard::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'ref_no' => 'nullable|string|max:50',
                'use_range' => 'required|string|max:255',
                'name' => 'required|string|max:255',
                'sr_id_no' => 'required|string|max:255|unique:angle_standards,sr_id_no,' . $id,
                'serial_no' => 'nullable|string|max:255',
                'certificate_no' => 'nullable|string|max:255',
                'cal_date' => 'nullable|date',
                'valid_upto' => 'required|date',
                'unc' => 'nullable|string|max:100',
                'acc' => 'nullable|string|max:100',
                'traceability' => 'required|string|max:255',
                'material' => 'nullable|string|max:100',
                'description' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                if ($request->ajax()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $angleStandard->update([
                'ref_no' => $request->ref_no,
                'use_range' => $request->use_range,
                'name' => $request->name,
                'sr_id_no' => $request->sr_id_no,
                'serial_no' => $request->serial_no,
                'certificate_no' => $request->certificate_no,
                'cal_date' => $request->cal_date,
                'valid_upto' => $request->valid_upto,
                'unc' => $request->unc,
                'acc' => $request->acc,
                'traceability' => $request->traceability,
                'material' => $request->material,
                'description' => $request->description,
                'is_active' => $request->has('is_active') ? (bool)$request->is_active : false,
            ]);

            // Check if valid_upto has passed and update details accordingly
            $this->updateDetailsOnExpiry($angleStandard);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Angle standard "' . $angleStandard->sr_id_no . '" updated successfully!'
                ]);
            }

            return redirect()->route('standards.angle.index')
                ->with('success', 'Angle standard "' . $angleStandard->sr_id_no . '" updated successfully!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Update failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to update angle standard.');
        }
    }

    /**
     * Update details when standard expires.
     */
    private function updateDetailsOnExpiry($angleStandard)
    {
        if ($angleStandard->valid_upto < now()) {
            foreach ($angleStandard->angleDetails as $detail) {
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

    /**
     * Remove the specified angle standard from storage.
     */
    public function destroy($id)
    {
        try {
            $angleStandard = AngleStandard::findOrFail($id);
            $srIdNo = $angleStandard->sr_id_no;

            // Delete related angle details first
            $angleStandard->angleDetails()->delete();
            $angleStandard->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Angle standard "' . $srIdNo . '" deleted successfully!'
                ]);
            }

            return redirect()->route('standards.angle.index')
                ->with('success', 'Angle standard "' . $srIdNo . '" deleted successfully!');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Delete failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to delete angle standard.');
        }
    }

    /**
     * Toggle angle standard status.
     */
    public function toggleStatus($id)
    {
        try {
            $angleStandard = AngleStandard::findOrFail($id);
            $angleStandard->is_active = !$angleStandard->is_active;
            $angleStandard->save();

            $status = $angleStandard->is_active ? 'activated' : 'deactivated';

            return response()->json([
                'success' => true,
                'message' => 'Angle standard "' . $angleStandard->sr_id_no . '" has been ' . $status,
                'is_active' => $angleStandard->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Status update failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the SR/ID No details page for Angle Standard.
     */
    public function srDetails($id)
    {
        $angleStandard = AngleStandard::with('angleDetails')->findOrFail($id);
        return view('standards.angle.sr-details', compact('angleStandard'));
    }

    /**
     * Get angle details for a specific SR/ID No (AJAX).
     */
    public function getAngleDetails($id)
    {
        try {
            $angleStandard = AngleStandard::with('angleDetails')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $angleStandard->angleDetails
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load angle details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a single angle detail (AJAX).
     */
    public function getAngleDetail($detailId)
    {
        try {
            $angleDetail = AngleStandardDetail::findOrFail($detailId);

            return response()->json([
                'success' => true,
                'data' => $angleDetail
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load angle detail: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store angle details for a specific SR/ID No.
     */
    public function storeAngleDetail(Request $request, $id)
    {
        $angleStandard = AngleStandard::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'identifier' => 'required|string',
            'nominal_angle' => 'nullable|numeric',
            'angle_unit' => 'required|string',
            'std_value_current' => 'nullable|numeric',
            'std_unc_current' => 'nullable|numeric',
            'std_value_previous' => 'nullable|numeric',
            'material_grade' => 'nullable|string',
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

            if ($angleStandard->valid_upto < now()) {
                $stdValuePrevious = null;
            }

            $drift = null;
            if ($stdValueCurrent !== null && $stdValuePrevious !== null) {
                $drift = $stdValueCurrent - $stdValuePrevious;
            }

            $angleDetail = AngleStandardDetail::create([
                'angle_standard_id' => $angleStandard->id,
                'identifier' => $request->identifier,
                'nominal_angle' => $request->nominal_angle,
                'angle_unit' => $request->angle_unit,
                'std_value_current' => $stdValueCurrent,
                'std_unc_current' => $request->std_unc_current,
                'std_value_previous' => $stdValuePrevious,
                'drift' => $drift,
                'material_grade' => $request->material_grade,
                'sort_order' => $angleStandard->angleDetails()->count() + 1,
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Angle detail added successfully!',
                    'data' => $angleDetail
                ]);
            }

            return redirect()->back()->with('success', 'Angle detail added successfully!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to add angle detail: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to add angle detail.');
        }
    }

    /**
     * Update angle detail.
     */
    public function updateAngleDetail(Request $request, $detailId)
    {
        $angleDetail = AngleStandardDetail::findOrFail($detailId);
        $angleStandard = $angleDetail->angleStandard;

        $validator = Validator::make($request->all(), [
            'identifier' => 'required|string',
            'nominal_angle' => 'nullable|numeric',
            'angle_unit' => 'required|string',
            'std_value_current' => 'nullable|numeric',
            'std_unc_current' => 'nullable|numeric',
            'std_value_previous' => 'nullable|numeric',
            'material_grade' => 'nullable|string',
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

            if ($angleStandard && $angleStandard->valid_upto < now()) {
                $stdValuePrevious = $angleDetail->std_value_previous;
            }

            $drift = null;
            if ($stdValueCurrent !== null && $stdValuePrevious !== null) {
                $drift = $stdValueCurrent - $stdValuePrevious;
            }

            $angleDetail->update([
                'identifier' => $request->identifier,
                'nominal_angle' => $request->nominal_angle,
                'angle_unit' => $request->angle_unit,
                'std_value_current' => $stdValueCurrent,
                'std_unc_current' => $request->std_unc_current,
                'std_value_previous' => $stdValuePrevious,
                'drift' => $drift,
                'material_grade' => $request->material_grade,
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Angle detail updated successfully!'
                ]);
            }

            return redirect()->back()->with('success', 'Angle detail updated successfully!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update angle detail: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to update angle detail.');
        }
    }

    /**
     * Delete angle detail.
     */
    public function destroyAngleDetail($detailId)
    {
        try {
            $angleDetail = AngleStandardDetail::findOrFail($detailId);
            $identifier = $angleDetail->identifier;
            $angleDetail->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Angle detail "' . $identifier . '" deleted successfully!'
                ]);
            }

            return redirect()->back()->with('success', 'Angle detail deleted successfully!');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete angle detail: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to delete angle detail.');
        }
    }

    /**
     * Download sample CSV template for angle details.
     */
    public function downloadSampleCsv($id)
    {
        $angleStandard = AngleStandard::findOrFail($id);

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="angle_details_sample_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $angleStandard->sr_id_no) . '.csv"',
        ];

        $callback = function () use ($angleStandard) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'identifier',
                'nominal_angle',
                'angle_unit',
                'std_value_current',
                'std_unc_current',
                'std_value_previous',
                'material_grade'
            ]);

            $sampleData = [
                [$angleStandard->sr_id_no . ' 3° Block', '3', '°', '3.00001', '0.00012', '3.00000', 'Grade 0 / Steel'],
                [$angleStandard->sr_id_no . ' 5° Block', '5', '°', '5.00002', '0.00012', '5.00001', 'Grade 0 / Steel'],
                [$angleStandard->sr_id_no . ' 90° Block A', '90', '°', '90.00005', '0.00012', '90.00003', 'Grade 0 / Steel'],
                [$angleStandard->sr_id_no . ' 90° Block B', '90', '°', '90.00004', '0.00012', '90.00002', 'Grade 0 / Steel'],
            ];

            foreach ($sampleData as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import angle details from CSV.
     */
    public function importAngleDetails(Request $request, $id)
    {
        $angleStandard = AngleStandard::findOrFail($id);

        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120'
        ]);

        $file = $request->file('csv_file');
        $skipFirstRow = $request->has('skip_first_row');
        $imported = 0;
        $skipped = 0;
        $errors = [];
        $currentCount = $angleStandard->angleDetails()->count();
        $isExpired = $angleStandard->valid_upto < now();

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

                $stdValueCurrent = isset($data[3]) && $data[3] !== '' ? $data[3] : null;
                $stdValuePrevious = isset($data[5]) && $data[5] !== '' ? $data[5] : null;

                if ($isExpired) {
                    $stdValuePrevious = null;
                }

                $detailData = [
                    'identifier' => $firstColumn,
                    'nominal_angle' => isset($data[1]) && $data[1] !== '' ? $data[1] : null,
                    'angle_unit' => $data[2] ?? '°',
                    'std_value_current' => $stdValueCurrent,
                    'std_unc_current' => isset($data[4]) && $data[4] !== '' ? $data[4] : null,
                    'std_value_previous' => $stdValuePrevious,
                    'material_grade' => $data[6] ?? null,
                ];

                $validator = Validator::make($detailData, [
                    'identifier' => 'required|string',
                    'nominal_angle' => 'nullable|numeric',
                    'angle_unit' => 'required|string',
                    'std_value_current' => 'nullable|numeric',
                    'std_unc_current' => 'nullable|numeric',
                    'std_value_previous' => 'nullable|numeric',
                    'material_grade' => 'nullable|string',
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

                    AngleStandardDetail::create([
                        'angle_standard_id' => $angleStandard->id,
                        'identifier' => $detailData['identifier'],
                        'nominal_angle' => $detailData['nominal_angle'],
                        'angle_unit' => $detailData['angle_unit'],
                        'std_value_current' => $detailData['std_value_current'],
                        'std_unc_current' => $detailData['std_unc_current'],
                        'std_value_previous' => $detailData['std_value_previous'],
                        'drift' => $drift,
                        'material_grade' => $detailData['material_grade'],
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
                'message' => "Imported: {$imported} angle details, Skipped: {$skipped} records"
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No records were imported. Please check your CSV file format.'
            ], 400);
        }
    }

    /**
     * Check and update angle details when standards expire.
     */
    public function checkAndUpdateExpiredStandards()
    {
        $expiredStandards = AngleStandard::where('valid_upto', '<', now())
            ->where('is_active', true)
            ->get();

        $updatedCount = 0;

        foreach ($expiredStandards as $standard) {
            foreach ($standard->angleDetails as $detail) {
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

        Log::info('Expired angle standards processed', [
            'standards_processed' => $expiredStandards->count(),
            'details_updated' => $updatedCount
        ]);

        return response()->json([
            'success' => true,
            'message' => count($expiredStandards) . ' expired angle standards processed, ' . $updatedCount . ' details updated.'
        ]);
    }
}
