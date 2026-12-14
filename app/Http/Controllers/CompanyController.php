<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::with('orders');

        // Apply payment status filter
        if ($request->has('payment_status') && !empty($request->payment_status)) {
            $query->where('payment_status', $request->payment_status);
        }

        // Apply search if provided
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email_primary', 'like', "%{$search}%")
                    ->orWhere('email_alternative', 'like', "%{$search}%")
                    ->orWhere('contact_primary', 'like', "%{$search}%")
                    ->orWhere('contact_alternative', 'like', "%{$search}%")
                    ->orWhere('house', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('zip_code', 'like', "%{$search}%");
            });
        }

        $companies = $query->orderBy('created_at', 'desc')->paginate(12);
        $companies->appends($request->only(['search', 'payment_status']));

        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'house' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:20',
            'contact_primary' => 'required|string|max:20',
            'contact_alternative' => 'nullable|string|max:20',
            'email_primary' => 'required|email|max:255',
            'email_alternative' => 'nullable|email|max:255',
            'payment_status' => 'required|in:pending,paid,partial,not_paid',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $filename = time() . '_' . $logo->getClientOriginalName();
            $logoPath = $logo->storeAs('company_logos', $filename, 'public');
        }

        Company::create([
            'name' => $request->name,
            'house' => $request->house,
            'city' => $request->city,
            'zip_code' => $request->zip_code,
            'contact_primary' => $request->contact_primary,
            'contact_alternative' => $request->contact_alternative,
            'email_primary' => $request->email_primary,
            'email_alternative' => $request->email_alternative,
            'payment_status' => $request->payment_status,
            'logo' => $logoPath,
        ]);

        return redirect()->route('companies.index')->with('success', 'Company created successfully!');
    }

    public function show($id)
    {
        $company = Company::with('orders')->findOrFail($id);
        return view('companies.show', compact('company'));
    }

    /**
     * AJAX endpoint — returns only the orders table partial for a company.
     * Used by the paginated Orders List on the company show page.
     */
    public function companyOrders(Request $request, $id)
    {
        $company = Company::findOrFail($id);

        $orders = $company->orders()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('companies._orders_table', compact('company', 'orders'))->render(),
            ]);
        }

        return redirect()->route('companies.show', $id);
    }

    public function edit($id)
    {
        $company = Company::findOrFail($id);
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, $id)
    {
        $company = Company::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'house' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:20',
            'contact_primary' => 'nullable|string|max:20',
            'contact_alternative' => 'nullable|string|max:20',
            'email_primary' => 'nullable|email|max:255',
            'email_alternative' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($company->logo && Storage::disk('public')->exists($company->logo)) {
                Storage::disk('public')->delete($company->logo);
            }

            $logo = $request->file('logo');
            $filename = time() . '_' . $logo->getClientOriginalName();
            $logoPath = $logo->storeAs('company_logos', $filename, 'public');
            $company->logo = $logoPath;
        }

        $company->update([
            'name' => $request->name,
            'house' => $request->house,
            'city' => $request->city,
            'zip_code' => $request->zip_code,
            'contact_primary' => $request->contact_primary,
            'contact_alternative' => $request->contact_alternative,
            'email_primary' => $request->email_primary,
            'email_alternative' => $request->email_alternative,
        ]);

        return redirect()->route('companies.index')->with('success', 'Company updated successfully!');
    }

    public function destroy($id)
    {
        $company = Company::findOrFail($id);

        if ($company->logo && Storage::disk('public')->exists($company->logo)) {
            Storage::disk('public')->delete($company->logo);
        }

        $company->delete();

        return redirect()->route('companies.index')->with('success', 'Company deleted successfully!');
    }

    // Export CSV
    public function exportCsv()
    {
        $companies = Company::all();

        $filename = "companies_" . date('Y-m-d_His') . ".csv";
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Add headers
        fputcsv($handle, ['ID', 'Name', 'House', 'City', 'Zip Code', 'Contact Primary', 'Contact Alternative', 'Email Primary', 'Email Alternative', 'Payment Status', 'Created At']);

        // Add data
        foreach ($companies as $company) {
            fputcsv($handle, [
                $company->id,
                $company->name,
                $company->house,
                $company->city,
                $company->zip_code,
                $company->contact_primary,
                $company->contact_alternative,
                $company->email_primary,
                $company->email_alternative,
                $company->payment_status,
                $company->created_at,
            ]);
        }

        fclose($handle);
        exit;
    }

    // Export PDF
    public function exportPdf()
    {
        $companies = Company::all();
        $pdf = Pdf::loadView('companies.export_pdf', compact('companies'));
        return $pdf->download('companies_' . date('Y-m-d_His') . '.pdf');
    }

    // Import CSV
    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getPathname(), 'r');

        // Skip header row
        fgetcsv($handle);

        $imported = 0;
        $errors = [];

        while (($row = fgetcsv($handle)) !== false) {
            try {
                Company::create([
                    'name' => $row[1] ?? null,
                    'house' => $row[2] ?? null,
                    'city' => $row[3] ?? null,
                    'zip_code' => $row[4] ?? null,
                    'contact_primary' => $row[5] ?? null,
                    'contact_alternative' => $row[6] ?? null,
                    'email_primary' => $row[7] ?? null,
                    'email_alternative' => $row[8] ?? null,
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Row " . ($imported + 2) . ": " . $e->getMessage();
            }
        }

        fclose($handle);

        $message = "Successfully imported {$imported} companies.";
        if (!empty($errors)) {
            $message .= " Errors: " . implode(', ', $errors);
        }

        return redirect()->route('companies.index')->with('success', $message);
    }

    // Download sample CSV
    public function downloadSampleCsv()
    {
        $filename = "sample_companies_format.csv";
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Add headers
        fputcsv($handle, ['ID', 'Name', 'House', 'City', 'Zip Code', 'Contact Primary', 'Contact Alternative', 'Email Primary', 'Email Alternative']);

        // Add sample row
        fputcsv($handle, [
            '1',
            'Sample Company Ltd.',
            '123, Business Street',
            'Dhaka',
            '1200',
            '+880 1712345678',
            '+880 1812345678',
            'info@samplecompany.com',
            'support@samplecompany.com',
        ]);

        fclose($handle);
        exit;
    }

    // Update payment status
    public function updatePaymentStatus(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        $company->payment_status = $request->payment_status;
        $company->save();

        return redirect()->route('companies.index')->with('success', 'Payment status updated successfully!');
    }

}
