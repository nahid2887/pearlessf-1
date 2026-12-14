<?php

namespace App\Http\Controllers;

use App\Models\GlasswareStandard;
use App\Models\Company;
use App\Services\GlasswareCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlasswareStandardController extends Controller
{
    protected GlasswareCalculationService $calcService;

    public function __construct(GlasswareCalculationService $calcService)
    {
        $this->calcService = $calcService;
    }

    public function index(Request $request)
    {
        $query = GlasswareStandard::with('company', 'creator');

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

        return view('standards.glassware.index', compact('standards', 'companies'));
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
            'unit' => 'nullable|string|max:20',
            'resolution' => 'nullable|string|max:50',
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
        $validated['unit'] = $validated['unit'] ?? 'g';
        $validated['expanded_uncertainty'] = $validated['expanded_uncertainty'] ?? 0.0003;

        $standard = GlasswareStandard::create($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Glassware standard created successfully.', 'data' => $standard]);
        }

        return redirect()->route('standards.glassware.index')->with('success', 'Glassware standard created successfully.');
    }

    public function show($id)
    {
        $standard = GlasswareStandard::with(['company', 'creator'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $standard]);
    }

    public function update(Request $request, $id)
    {
        $standard = GlasswareStandard::findOrFail($id);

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
            'unit' => 'nullable|string|max:20',
            'resolution' => 'nullable|string|max:50',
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

        $standard->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Glassware standard updated successfully.', 'data' => $standard]);
        }

        return redirect()->route('standards.glassware.index')->with('success', 'Glassware standard updated successfully.');
    }

    public function destroy($id)
    {
        $standard = GlasswareStandard::findOrFail($id);
        $standard->delete();

        return redirect()->route('standards.glassware.index')->with('success', 'Glassware standard deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $standard = GlasswareStandard::findOrFail($id);
        $standard->is_active = !$standard->is_active;
        $standard->save();

        return response()->json([
            'success' => true,
            'is_active' => $standard->is_active,
            'message' => 'Status updated successfully.'
        ]);
    }

    public function getActiveStandardsJson()
    {
        $standards = GlasswareStandard::where('is_active', true)->orderBy('name')->get();
        return response()->json(['success' => true, 'data' => $standards]);
    }
}
