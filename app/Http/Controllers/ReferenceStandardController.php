<?php

namespace App\Http\Controllers;

use App\Models\ReferenceStandard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReferenceStandardController extends Controller
{
    // Remove the constructor entirely

    public function index(Request $request)
    {
        $query = ReferenceStandard::query();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_standard', 'like', "%{$search}%")
                    ->orWhere('work_instruction_number', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $referenceStandards = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('standards.reference.index', compact('referenceStandards'));
    }

    public function create()
    {
        return view('standards.reference.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reference_standard' => 'required|string|max:255|unique:reference_standards,reference_standard',
            'work_instruction_number' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        ReferenceStandard::create([
            'reference_standard' => $request->reference_standard,
            'work_instruction_number' => $request->work_instruction_number,
            'description' => $request->description,
            'status' => $request->status ?? 'active'
        ]);

        return redirect()->route('reference-standards.index')
            ->with('success', 'Reference Standard created successfully.');
    }

    public function show($id)
    {
        $referenceStandard = ReferenceStandard::findOrFail($id);
        return view('standards.reference.show', compact('referenceStandard'));
    }

    public function edit($id)
    {
        $referenceStandard = ReferenceStandard::findOrFail($id);
        return view('standards.reference.edit', compact('referenceStandard'));
    }

    public function update(Request $request, $id)
    {
        $referenceStandard = ReferenceStandard::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'reference_standard' => 'required|string|max:255|unique:reference_standards,reference_standard,' . $id,
            'work_instruction_number' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $referenceStandard->update([
            'reference_standard' => $request->reference_standard,
            'work_instruction_number' => $request->work_instruction_number,
            'description' => $request->description,
            'status' => $request->status
        ]);

        return redirect()->route('reference-standards.index')
            ->with('success', 'Reference Standard updated successfully.');
    }

    public function destroy($id)
    {
        $referenceStandard = ReferenceStandard::findOrFail($id);
        $referenceStandard->delete();

        return redirect()->route('reference-standards.index')
            ->with('success', 'Reference Standard deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $referenceStandard = ReferenceStandard::findOrFail($id);
        $referenceStandard->status = $referenceStandard->status === 'active' ? 'inactive' : 'active';
        $referenceStandard->save();

        return response()->json([
            'success' => true,
            'status' => $referenceStandard->status,
            'message' => 'Status updated successfully.'
        ]);
    }

    public function getList(Request $request)
    {
        $referenceStandards = ReferenceStandard::where('status', 'active')
            ->select('id', 'reference_standard', 'work_instruction_number')
            ->get();

        return response()->json($referenceStandards);
    }
}
