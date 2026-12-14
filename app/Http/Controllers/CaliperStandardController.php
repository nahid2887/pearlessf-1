<?php

namespace App\Http\Controllers;

use App\Models\CaliperStandard;
use App\Models\CaliperTestData;
use App\Models\Company;
use App\Services\CaliperCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaliperStandardController extends Controller
{
    public function index(Request $request)
    {
        $query = CaliperStandard::with('company', 'creator');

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

        return view('standards.caliper.index', compact('standards', 'companies'));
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
        $validated['unit'] = $validated['unit'] ?? 'mm';
        $validated['range_min'] = $validated['range_min'] ?? 0.0;
        $validated['range_max'] = $validated['range_max'] ?? 100.0;
        $validated['resolution'] = $validated['resolution'] ?? 0.01;
        $validated['accuracy'] = $validated['accuracy'] ?? 0.09;
        $validated['expanded_uncertainty'] = $validated['expanded_uncertainty'] ?? 0.57;

        $standard = CaliperStandard::create($validated);

        return redirect()->route('standards.caliper.show', $standard->id)
            ->with('success', 'Digital Caliper Standard created successfully.');
    }

    public function show($id)
    {
        $standard = CaliperStandard::with(['company', 'creator', 'testData'])->findOrFail($id);
        return view('standards.caliper.show', compact('standard'));
    }

    public function update(Request $request, $id)
    {
        $standard = CaliperStandard::findOrFail($id);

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

        $validated['is_active'] = $request->has('is_active') ? (bool)$request->is_active : $standard->is_active;

        $standard->update($validated);

        return redirect()->route('standards.caliper.show', $standard->id)
            ->with('success', 'Digital Caliper Standard updated successfully.');
    }

    public function destroy($id)
    {
        $standard = CaliperStandard::findOrFail($id);
        $standard->delete();

        return redirect()->route('standards.caliper.index')
            ->with('success', 'Digital Caliper Standard deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $standard = CaliperStandard::findOrFail($id);
        $standard->is_active = !$standard->is_active;
        $standard->save();

        return response()->json([
            'success' => true,
            'is_active' => $standard->is_active,
            'message' => 'Status updated successfully.',
        ]);
    }

    public function testData($id)
    {
        $standard = CaliperStandard::with('testData')->findOrFail($id);
        return view('standards.caliper.test-data', compact('standard'));
    }

    public function saveTestData(Request $request, $id)
    {
        $standard = CaliperStandard::findOrFail($id);

        $points = $request->input('points', []);
        foreach ($points as $idx => $pt) {
            $nom = isset($pt['nominal_size']) ? (float)$pt['nominal_size'] : 0.0;
            $devUm = isset($pt['deviation_um']) ? (float)$pt['deviation_um'] : 0.0;
            $devMm = $devUm / 1000.0;
            $stdVal = $nom + $devMm;

            if (isset($pt['id']) && $pt['id']) {
                $testPt = CaliperTestData::where('caliper_standard_id', $standard->id)->find($pt['id']);
                if ($testPt) {
                    $testPt->update([
                        'nominal_size' => $nom,
                        'deviation_um' => $devUm,
                        'deviation_mm' => $devMm,
                        'standard_value' => $stdVal,
                        'slip_size_label' => $pt['slip_size_label'] ?? strval($nom),
                    ]);
                }
            } else {
                CaliperTestData::create([
                    'caliper_standard_id' => $standard->id,
                    'point_number' => $idx + 1,
                    'nominal_size' => $nom,
                    'deviation_um' => $devUm,
                    'deviation_mm' => $devMm,
                    'standard_value' => $stdVal,
                    'slip_size_label' => $pt['slip_size_label'] ?? strval($nom),
                ]);
            }
        }

        return redirect()->route('standards.caliper.test-data', $standard->id)
            ->with('success', 'Master test points saved successfully.');
    }

    public function calculateAjax(Request $request)
    {
        $range = (float)$request->input('range_mm', 100.0);
        $lc = (float)$request->input('least_count_mm', 0.01);
        $readings = $request->input('readings', [100.0, 100.0, 100.0]);
        $masterUnc = (float)$request->input('master_unc', 0.57);
        $masterAcc = (float)$request->input('master_acc', 0.09);

        $result = CaliperCalculationService::calculateUncertainty(
            $range,
            $lc,
            $readings,
            $masterUnc,
            $masterAcc
        );

        return response()->json($result);
    }
}
