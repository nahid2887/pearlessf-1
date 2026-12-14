<?php
// app/Http/Controllers/CertificateController.php

namespace App\Http\Controllers;

use App\Models\BalanceStandard;
use App\Models\ReferenceStandard;
use App\Models\StandardCertificate;
use App\Models\RepeatabilityTestData;
use App\Models\EccentricityTestData;
use App\Models\LinearityTestData;
use App\Models\UncertaintyBudget;
use App\Models\Company;
use App\Models\WeightSet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;
use App\Services\AuditLogger;
use App\Models\AuditLog;

class CertificateController extends Controller
{
    /**
     * Display the Add Certificate Hub page (All Certificate Creation Options).
     */
    public function home()
    {
        $totalCertificates = StandardCertificate::count();
        $recentCertificates = StandardCertificate::with('company')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $companiesCount = Company::count();
        $activeOrdersCount = \App\Models\Order::where('work_status', '!=', 'completed')->count();

        // Count by type if available
        $balanceCount = StandardCertificate::where(function($q) {
            $q->whereNull('equipment_description')
              ->orWhere('equipment_description', 'like', '%balance%')
              ->orWhere('equipment_description', 'like', '%scale%');
        })->count();

        return view('certificates.home', compact(
            'totalCertificates',
            'recentCertificates',
            'companiesCount',
            'activeOrdersCount',
            'balanceCount'
        ));
    }

    /**
     * Display a listing of certificates with advanced search, company, status, and date filters.
     */
    public function index(Request $request)
    {
        $query = StandardCertificate::with(['weightSet', 'company']);

        // 1. Search Query
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('certificate_number', 'like', "%{$search}%")
                  ->orWhere('equipment_description', 'like', "%{$search}%")
                  ->orWhere('sr_id_no', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('receipt_no', 'like', "%{$search}%")
                  ->orWhereHas('company', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        // 2. Filter by Status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // 3. Filter by Company
        if ($request->filled('company_id') && $request->company_id !== 'all') {
            $query->where('company_id', $request->company_id);
        }

        // 4. Filter by Date (Date From and Date To)
        if ($request->filled('date_from')) {
            $query->whereDate('certificate_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('certificate_date', '<=', $request->date_to);
        }

        // 5. Pagination (Default 10, customizable to 10, 25, 50, 100)
        $perPage = (int) $request->get('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $certificates = $query->orderBy('created_at', 'desc')
            ->paginate($perPage);

        $certificates->appends($request->all());

        // Companies list for searchable filter dropdown
        $companies = Company::orderBy('name')->get();

        // Summary counts for filter badges
        $totalCount = StandardCertificate::count();
        $draftCount = StandardCertificate::where('status', 'draft')->count();
        $issuedCount = StandardCertificate::where('status', 'issued')->count();
        $approvedCount = StandardCertificate::where('status', 'approved')->count();

        return view('certificates.index', compact(
            'certificates',
            'companies',
            'perPage',
            'totalCount',
            'draftCount',
            'issuedCount',
            'approvedCount'
        ));
    }

    /**
     * Show the form for creating a new certificate.
     */
    public function create()
    {
        $companies = Company::orderBy('name')->get();

        // Get reference standards (the variable name should match what's used in the view)
        $references = ReferenceStandard::where('status', 'active')
            ->orderBy('reference_standard')
            ->get();

        // Get weight sets from balance_standards table
        $weightSets = BalanceStandard::where('is_active', true)
            ->select('id', 'name', 'valid_upto', 'traceability', 'sr_id_no')
            ->orderBy('name')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'name' => $item->name,
                    'valid_upto' => $item->valid_upto ? date('Y-m-d', strtotime($item->valid_upto)) : null,
                    'traceability' => $item->traceability,
                    'sr_id_no' => $item->sr_id_no,
                ];
            });

        // Get distinct SR ID numbers for dropdown
        $srIdNos = BalanceStandard::where('is_active', true)
            ->whereNotNull('sr_id_no')
            ->select('sr_id_no')
            ->distinct()
            ->get();

        $tasks = \App\Models\Task::withoutCertificate()
            ->with(['company', 'order'])
            ->orderBy('id', 'desc')
            ->get();

        $orders = \App\Models\Order::has('tasks')
            ->withoutCertificate()
            ->with('company')
            ->orderBy('id', 'desc')
            ->get();

        return view('certificates.create', compact('companies', 'weightSets', 'srIdNos', 'references', 'orders', 'tasks'));
    }

    /**
     * Store a newly created certificate in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required',
            'company_id' => 'required|exists:companies,id',
            'certificate_number' => 'nullable|string|unique:standard_certificates,certificate_number',
            'calibration_date' => 'required|date',
            'issue_date' => 'required|date',
            'next_calibration_date' => 'required|date|after:calibration_date',
        ], [
            'order_id.required' => 'Please search and select a Pending Task before generating the certificate.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Get company code
            $company = Company::find($request->company_id);
            $companyCode = $company ? substr($company->name, 0, 3) : 'XXX';

            // ============================================
            // HANDLE MULTIPLE WEIGHT SETS (Up to 3)
            // ============================================
            $weightSetNames = [];
            $srIdNos = [];
            $traceabilities = [];
            $validUptos = [];

            for ($i = 1; $i <= 3; $i++) {
                $weightSetId = $request->input("weight_set_name_$i");
                if ($weightSetId) {
                    $weightSet = BalanceStandard::find($weightSetId);
                    if ($weightSet) {
                        $weightSetNames[] = $weightSet->name;
                        $srIdNos[] = $weightSet->sr_id_no;
                        $traceabilities[] = $weightSet->traceability;
                        $validUptos[] = $weightSet->valid_upto;
                    }
                }
            }

            // Store as comma-separated values in the database
            $weightSetName = implode(', ', $weightSetNames);
            $srIdNo = implode(', ', $srIdNos);
            $traceability = implode(', ', $traceabilities);
            $standardValidUpto = !empty($validUptos) ? $validUptos[0] : null;

            // ============================================
            // HANDLE MULTIPLE REFERENCE STANDARDS (Up to 3)
            // ============================================
            $workInstructionNumbers = [];
            $refStandardNos = [];

            for ($i = 1; $i <= 3; $i++) {
                $refStandardId = $request->input("reference_standard_$i");
                if ($refStandardId) {
                    $refStandard = ReferenceStandard::find($refStandardId);
                    if ($refStandard) {
                        $refStandardNos[] = $refStandard->reference_standard;
                        $workInstructionNumbers[] = $refStandard->work_instruction_number;
                    }
                }
            }

            // Store as comma-separated values in the database
            $refStandardNo = implode(', ', $refStandardNos);
            $workInstructionNo = implode(', ', $workInstructionNumbers);

            // ============================================
            // GENERATE CERTIFICATE NUMBER & RECEIPT NUMBER
            // ============================================
            $orderDate = $request->calibration_date ?: ($request->order_date ?: now());
            $certInfo = \App\Services\CertificateNumberService::generateNextCertificateNumber(
                $request->company_id,
                $orderDate,
                $request->order_id
            );

            $certificateNumber = $request->certificate_number;
            if (empty($certificateNumber)) {
                $prefix = rtrim($request->certificate_number_prefix ?? '', '-');
                $suffix = ltrim($request->certificate_number_suffix ?? '', '-');
                if (!empty($prefix) && !empty($suffix)) {
                    $certificateNumber = $prefix . '-' . $suffix;
                } else {
                    $certificateNumber = $certInfo['certificate_number'];
                }
            }

            $receiptNo = $request->receipt_no;
            if (empty($receiptNo)) {
                $receiptNo = $certInfo['receipt_no'];
            }

            // Sync generated certificate number to Task & Order
            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certificateNumber, $receiptNo, $request->order_id, $request->task_id);

            // ============================================
            // PROCESS REMARKS & NOTES
            // ============================================
            $remarks = $request->remarks;
            if (empty($remarks)) {
                $remarksList = [];
                for ($i = 1; $i <= 50; $i++) {
                    $rText = $request->input("remark_{$i}");
                    if ($rText !== null && trim($rText) !== '') {
                        $remarksList[] = trim($rText);
                    }
                }
                if (!empty($remarksList)) {
                    $remarks = implode("\n", $remarksList);
                }
            }

            $notes = $request->notes;
            if (empty($notes)) {
                $notesList = [];
                for ($i = 1; $i <= 50; $i++) {
                    $nText = $request->input("note_{$i}");
                    if ($nText !== null && trim($nText) !== '') {
                        $notesList[] = trim($nText);
                    }
                }
                if (!empty($notesList)) {
                    $notes = implode("\n", $notesList);
                }
            }

            // ============================================
            // CREATE CERTIFICATE
            // ============================================
            $certificate = StandardCertificate::create([
                'order_id' => $request->order_id,
                'company_id' => $request->company_id,
                'certificate_number' => $certificateNumber,
                'certificate_date' => $request->calibration_date,
                'issue_date' => $request->issue_date,
                'next_calibration_date' => $request->next_calibration_date,
                'customer_name' => $request->customer_name,
                'company_address' => $request->company_address,
                'receipt_no' => $receiptNo,
                'receipt_date' => $request->receipt_date,
                'calibrated_at' => $request->input('calibrated_at'),
                'condition_on_receipt' => $request->condition_on_receipt,
                'location' => $request->location,
                'equipment_description' => $request->equipment_description,
                'range_min' => $request->range_min !== null && $request->range_min !== '' ? $request->range_min : 0,
                'range_max' => $request->range_max !== null && $request->range_max !== '' ? $request->range_max : 1200,
                'least_count' => $request->least_count !== null && $request->least_count !== '' ? $request->least_count : 0.01,
                'least_count_unit' => $request->least_count_unit ?: ($request->range_max_unit ?: ($request->range_min_unit ?: 'g')),
                'make' => $request->make,
                'model_no' => $request->model_no,
                'serial_no' => $request->serial_no,
                'identification_no' => $request->identification_no,
                'equipment_class' => $request->equipment_class,

                // Weight Set Fields (Multiple)
                'weight_set_id' => $request->weight_set_id, // Keep for backward compatibility
                'weight_set_names' => $weightSetName, // New field - add to migration
                'sr_id_no' => $srIdNo ?: $request->sr_id_no,
                'traceability' => $traceability ?: $request->traceability,
                'standard_valid_upto' => $standardValidUpto ?: $request->standard_valid_upto,

                // Reference Standard Fields (Multiple)
                'ref_standard_no' => $refStandardNo ?: $request->ref_standard_no,
                'work_instruction_no' => $workInstructionNo ?: $request->work_instruction_no,

                // Environmental Details
                'ambient_temperature' => $request->ambient_temperature,
                'ambient_humidity' => $request->ambient_humidity,

                // Signatures
                'authorized_signatory' => $request->authorized_signatory,
                'authorized_designation' => $request->authorized_designation,
                'calibrated_by' => $request->calibrated_by,
                'calibrated_designation' => $request->calibrated_designation,
                'laboratory_incharge' => $request->laboratory_incharge,
                'remarks' => $remarks,
                'notes' => $notes,
                'status' => 'issued',
            ]);

            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder(
                $certificateNumber,
                $receiptNo,
                $request->order_id,
                $request->task_id
            );

            // ============================================
            // SAVE TEST DATA
            // ============================================
            $this->saveRepeatabilityData($request, $certificate->id);
            $this->saveEccentricityData($request, $certificate->id);
            $this->saveLinearityData($request, $certificate->id);
            $this->saveUncertaintyBudget($request, $certificate->id);

            // ============================================
            // GENERATE AND SAVE PDF
            // ============================================
            $this->generateAndSavePDF($certificate, $request);

            AuditLogger::log('Created', 'Certificates', "Generated Balance Calibration Certificate #{$certificateNumber} for " . ($company ? $company->name : 'Client'));

            DB::commit();

            return redirect()->route('certificates.show', $certificate->id)
                ->with('success', 'Certificate created successfully! Certificate Number: ' . $certificateNumber);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to create certificate: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Generate and save PDF for the certificate
     */
    private function generateAndSavePDF($certificate, $request)
    {
        // Get all related data
        $repeatabilityData = RepeatabilityTestData::where('certificate_id', $certificate->id)->orderBy('reading_number')->get();
        $eccentricityData = EccentricityTestData::where('certificate_id', $certificate->id)->get();
        $linearityData = LinearityTestData::where('certificate_id', $certificate->id)->orderBy('serial_no')->get();
        $uncertaintyBudget = UncertaintyBudget::where('certificate_id', $certificate->id)->first();

        // Generate QR code data
        $cDate = $certificate->certificate_date ? Carbon::parse($certificate->certificate_date)->format('d-M-Y') : '--';
        $dDate = $certificate->next_calibration_date ? Carbon::parse($certificate->next_calibration_date)->format('d-M-Y') : '--';
        $qrText = "Certificate No: " . ($certificate->certificate_number ?? '--') . "\nDate of Calibration: " . $cDate . "\nRecom. Due Date: " . $dDate;
        $qrCodeBase64 = base64_encode(QrCode::format('svg')->size(70)->generate($qrText));

        // Logo & Title & Watermark permissions
        $showLeftLogo = $request->has('include_left_logo') ? filter_var($request->input('include_left_logo'), FILTER_VALIDATE_BOOLEAN) : true;
        $showRightLogo = $request->has('include_right_logo') ? filter_var($request->input('include_right_logo'), FILTER_VALIDATE_BOOLEAN) : true;
        $showHeaderTitle = $request->has('include_header_title') ? filter_var($request->input('include_header_title'), FILTER_VALIDATE_BOOLEAN) : true;
        $showWatermark = $request->has('include_watermark') ? filter_var($request->input('include_watermark'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_watermark') ? filter_var($request->input('show_watermark'), FILTER_VALIDATE_BOOLEAN) : false);
        $showCompanyAddress = $request->has('include_company_address') ? filter_var($request->input('include_company_address'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_company_address') ? filter_var($request->input('show_company_address'), FILTER_VALIDATE_BOOLEAN) : true);

        // Prepare data for PDF
        $data = [
            'certificate' => $certificate,
            'company' => $certificate->company,
            'repeatabilityData' => $repeatabilityData,
            'eccentricityData' => $eccentricityData,
            'linearityData' => $linearityData,
            'uncertaintyBudget' => $uncertaintyBudget,
            'calibration_date' => $request->calibration_date,
            'issue_date' => $request->issue_date,
            'next_calibration_date' => $request->next_calibration_date,
            'qrCodeBase64' => $qrCodeBase64,
            'show_left_logo' => $showLeftLogo,
            'show_right_logo' => $showRightLogo,
            'show_header_title' => $showHeaderTitle,
            'show_watermark' => $showWatermark,
            'show_company_address' => $showCompanyAddress,
            'include_left_logo' => $showLeftLogo,
            'include_right_logo' => $showRightLogo,
            'include_header_title' => $showHeaderTitle,
            'include_watermark' => $showWatermark,
            'include_company_address' => $showCompanyAddress,
        ];

        // Generate PDF using DomPDF
        $pdf = Pdf::loadView('certificates.pdf_template', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        // Create directory if not exists
        $directory = storage_path('app/public/certificates');
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        // Generate filename and save
        $filename = 'certificate_' . $certificate->certificate_number . '_' . time() . '.pdf';
        $filePath = 'certificates/' . $filename;

        // Save PDF to storage
        Storage::disk('public')->put($filePath, $pdf->output());

        // Update certificate with PDF path
        $certificate->update([
            'pdf_path' => $filePath,
            'original_filename' => $filename,
        ]);
    }

    /**
     * Save repeatability test data.
     */
    private function saveRepeatabilityData($request, $certificateId)
    {
        RepeatabilityTestData::where('certificate_id', $certificateId)->delete();

        // Save 50% range readings
        $fiftyReadings = [];
        for ($i = 1; $i <= 10; $i++) {
            $readingValue = $request->input("fifty_reading_{$i}");
            if ($readingValue !== null) {
                $fiftyReadings[] = (float) $readingValue;
            }
        }

        // Save 100% range readings (used for uncertainty)
        $hundredReadings = [];
        for ($i = 1; $i <= 10; $i++) {
            $readingValue = $request->input("reading_{$i}");
            if ($readingValue !== null) {
                $hundredReadings[] = (float) $readingValue;
            }
        }

        // Calculate statistics for 100% readings
        $n = count($hundredReadings);
        if ($n > 0) {
            $mean = array_sum($hundredReadings) / $n;
            $sumSqDiff = 0;
            foreach ($hundredReadings as $reading) {
                $sumSqDiff += pow($reading - $mean, 2);
            }
            $stdDev = $n > 1 ? sqrt($sumSqDiff / ($n - 1)) : 0;
            $typeAUncertainty = $stdDev / sqrt($n);
        } else {
            $mean = 0;
            $stdDev = 0;
            $typeAUncertainty = 0;
        }

        // Save each reading with metadata
        for ($i = 0; $i < count($hundredReadings); $i++) {
            RepeatabilityTestData::create([
                'certificate_id' => $certificateId,
                'reading_number' => $i + 1,
                'fifty_percent_reading' => $fiftyReadings[$i] ?? null,
                'hundred_percent_reading' => $hundredReadings[$i],
                'mean_value' => $mean,
                'standard_deviation' => $stdDev,
                'type_a_uncertainty' => $typeAUncertainty,
            ]);
        }
    }

    /**
     * Save eccentricity test data.
     */
    private function saveEccentricityData($request, $certificateId)
    {
        EccentricityTestData::where('certificate_id', $certificateId)->delete();

        $d1 = $request->radius_d1 ?? 150;
        $d2 = $request->radius_d2 ?? 300;

        $readings = [
            'Top Left' => (float) ($request->ecc_top_left ?? 200.00011),
            'Top Right' => (float) ($request->ecc_top_right ?? 200.00010),
            'Centre' => (float) ($request->ecc_centre ?? 200.00011),
            'Bottom Left' => (float) ($request->ecc_bottom_left ?? 200.00009),
            'Bottom Right' => (float) ($request->ecc_bottom_right ?? 200.00008),
        ];

        $centreReading = $readings['Centre'];
        $maxDeviation = 0;

        foreach ($readings as $position => $readingValue) {
            $deviation = ($position !== 'Centre') ? $readingValue - $centreReading : 0;
            $maxDeviation = max($maxDeviation, abs($deviation));

            EccentricityTestData::create([
                'certificate_id' => $certificateId,
                'position' => $position,
                'test_reading' => $readingValue,
                'deviation_from_centre' => $deviation,
                'd1' => $d1,
                'd2' => $d2,
            ]);
        }

        // Store max deviation separately for uncertainty calculation
        session(['max_eccentricity_deviation_' . $certificateId => $maxDeviation]);
    }

    /**
     * Save linearity test data with dynamic values based on range.
     */
    private function saveLinearityData($request, $certificateId)
    {
        LinearityTestData::where('certificate_id', $certificateId)->delete();

        // Get range values
        $rangeMin = (float) ($request->range_min ?? 0);
        $rangeMax = (float) ($request->range_max ?? 100);

        // Get available standard weights from weight_set balance standards
        $weightSetId = $request->weight_set_id;
        $availableWeights = [];

        if ($weightSetId) {
            $weightSet = WeightSet::with('balanceStandards')->find($weightSetId);
            if ($weightSet) {
                $availableWeights = $weightSet->balanceStandards
                    ->where('is_active', true)
                    ->pluck('nominal_value')
                    ->toArray();
            }
        }

        // Generate linearity test points
        if (!empty($availableWeights)) {
            $testPoints = $this->generatePointsFromWeights($rangeMin, $rangeMax, $availableWeights);
        } else {
            $testPoints = $this->generateEvenPointsArray($rangeMin, $rangeMax, 9);
        }

        // Save linearity test data
        foreach ($testPoints as $index => $appliedMass) {
            $testReading = $request->input("test_reading_" . ($index + 1), $appliedMass);
            $error = $testReading - $appliedMass;
            $uncertainty = $request->input("uncertainty_" . ($index + 1), 0);

            LinearityTestData::create([
                'certificate_id' => $certificateId,
                'serial_no' => $index + 1,
                'applied_mass' => $appliedMass,
                'test_reading' => $testReading,
                'error' => $error,
                'uncertainty' => $uncertainty,
            ]);
        }
    }

    /**
     * Generate points from available weights.
     */
    private function generatePointsFromWeights($min, $max, $availableWeights)
    {
        sort($availableWeights);

        // Find closest to min
        $minWeight = $this->findClosestWeight($min, $availableWeights);
        if ($minWeight === null) $minWeight = $min;

        // Find closest to max
        $maxWeight = $this->findClosestWeight($max, $availableWeights);
        if ($maxWeight === null) $maxWeight = $max;

        $points = [$minWeight];

        // Add intermediate points
        $intermediate = array_filter($availableWeights, function($w) use ($minWeight, $maxWeight) {
            return $w > $minWeight && $w < $maxWeight;
        });

        foreach ($intermediate as $val) {
            $points[] = $val;
        }

        $points[] = $maxWeight;
        $points = array_unique($points);
        sort($points);

        return array_slice($points, 0, 9);
    }

    /**
     * Generate evenly distributed points array.
     */
    private function generateEvenPointsArray($min, $max, $count)
    {
        $points = [];
        $step = ($max - $min) / ($count - 1);

        for ($i = 0; $i < $count; $i++) {
            $points[] = round($min + ($step * $i), 6);
        }

        return $points;
    }

    /**
     * Find closest weight from available weights.
     */
    private function findClosestWeight($target, $availableWeights)
    {
        if (empty($availableWeights)) {
            return $target;
        }

        $closest = null;
        $minDiff = INF;

        foreach ($availableWeights as $weight) {
            $diff = abs($weight - $target);
            if ($diff < $minDiff) {
                $minDiff = $diff;
                $closest = $weight;
            }
        }

        return $closest;
    }

    /**
     * Save uncertainty budget with proper calculation.
     */
    private function saveUncertaintyBudget($request, $certificateId)
    {
        UncertaintyBudget::where('certificate_id', $certificateId)->delete();

        // === TYPE A UNCERTAINTY (from repeatability) ===
        $readings = [];
        for ($i = 1; $i <= 10; $i++) {
            $reading = $request->input("reading_{$i}");
            if ($reading !== null) {
                $readings[] = (float) $reading;
            }
        }

        $n = count($readings);
        if ($n > 1) {
            $mean = array_sum($readings) / $n;
            $sumSqDiff = 0;
            foreach ($readings as $reading) {
                $sumSqDiff += pow($reading - $mean, 2);
            }
            $stdDev = sqrt($sumSqDiff / ($n - 1));
            $typeAUncertainty = $stdDev / sqrt($n);
            $degreesOfFreedom = $n - 1;
        } else {
            $mean = $readings[0] ?? 0;
            $stdDev = 0;
            $typeAUncertainty = 0;
            $degreesOfFreedom = 0;
        }

        // === TYPE B UNCERTAINTY COMPONENTS ===
        $u1Value = (float) ($request->u1_estimate ?? 0.000001);
        $u1 = $u1Value / 2;

        $u2Value = (float) ($request->u2_estimate ?? 0);
        $u2 = $u2Value / sqrt(3);

        $u3Value = (float) ($request->u3_estimate ?? 0.000240);
        $u3 = $u3Value / sqrt(3);

        $leastCount = (float) ($request->least_count ?? 0.01);
        $u4 = $leastCount / (2 * sqrt(3));

        $centre = (float) ($request->ecc_centre ?? 200.00011);
        $eccReadings = [
            $request->ecc_top_left ?? 200.00011,
            $request->ecc_top_right ?? 200.00010,
            $request->ecc_bottom_left ?? 200.00009,
            $request->ecc_bottom_right ?? 200.00008,
        ];

        $maxDeviation = 0;
        foreach ($eccReadings as $reading) {
            $deviation = abs((float) $reading - $centre);
            if ($deviation > $maxDeviation) {
                $maxDeviation = $deviation;
            }
        }

        $d1 = (float) ($request->radius_d1 ?? 150);
        $d2 = (float) ($request->radius_d2 ?? 300);
        $u5 = (($d1 / $d2) * $maxDeviation) / (2 * sqrt(3));

        // === COMBINED AND EXPANDED UNCERTAINTY ===
        $combinedUncertainty = sqrt(
            pow($typeAUncertainty, 2) + pow($u1, 2) + pow($u2, 2) +
            pow($u3, 2) + pow($u4, 2) + pow($u5, 2)
        );

        $coverageFactor = 2;
        $expandedUncertainty = $combinedUncertainty * $coverageFactor;

        $veffNumerator = pow($combinedUncertainty, 4);
        $veffDenominator = $degreesOfFreedom > 0 ? pow($typeAUncertainty, 4) / $degreesOfFreedom : 0;
        $veff = ($veffDenominator > 0) ? $veffNumerator / $veffDenominator : 100;
        $veff = round($veff, 2);

        // Save uncertainty budget
        UncertaintyBudget::create([
            'certificate_id' => $certificateId,
            'type_a_uncertainty' => $typeAUncertainty,
            'degrees_freedom_a' => $degreesOfFreedom,
            'u1_standard_uncertainty' => $u1,
            'u1_value' => $u1Value,
            'u2_drift_uncertainty' => $u2,
            'u2_value' => $u2Value,
            'u3_temperature_uncertainty' => $u3,
            'u3_value' => $u3Value,
            'u4_resolution_uncertainty' => $u4,
            'u4_value' => $leastCount,
            'u5_eccentricity_uncertainty' => $u5,
            'max_eccentricity_deviation' => $maxDeviation,
            'combined_uncertainty' => $combinedUncertainty,
            'coverage_factor' => $coverageFactor,
            'expanded_uncertainty' => $expandedUncertainty,
            'effective_degrees_freedom' => $veff,
            'mean_value' => $mean,
            'standard_deviation' => $stdDev,
        ]);

        // Update linearity test uncertainties
        $linearityData = LinearityTestData::where('certificate_id', $certificateId)->get();
        foreach ($linearityData as $data) {
            $data->uncertainty = $expandedUncertainty;
            $data->save();
        }
    }

    /**
     * Display the specified certificate.
     */
    public function show($id)
    {
        $certificate = StandardCertificate::with(['company', 'weightSet'])->findOrFail($id);
        $repeatabilityData = RepeatabilityTestData::where('certificate_id', $certificate->id)->orderBy('reading_number')->get();
        $eccentricityData = EccentricityTestData::where('certificate_id', $certificate->id)->get();
        $linearityData = LinearityTestData::where('certificate_id', $certificate->id)->orderBy('serial_no')->get();
        $uncertaintyBudgets = UncertaintyBudget::where('certificate_id', $certificate->id)->get();

        // Retrieve individual audit logs for this certificate
        $auditLogs = AuditLog::with('user')
            ->where(function ($q) use ($certificate) {
                $q->where('description', 'like', "%{$certificate->certificate_number}%")
                  ->orWhere('properties->certificate_id', $certificate->id)
                  ->orWhere('properties->certificate_number', $certificate->certificate_number);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Baseline creation log if missing
        if ($auditLogs->isEmpty()) {
            AuditLogger::log(
                'Created',
                'Certificates',
                "Generated Balance Calibration Certificate #{$certificate->certificate_number} for " . ($certificate->company->name ?? $certificate->customer_name ?? 'Client'),
                [
                    'certificate_id' => $certificate->id,
                    'certificate_number' => $certificate->certificate_number,
                    'company_name' => $certificate->company->name ?? $certificate->customer_name,
                    'status' => $certificate->status ?? 'issued',
                ],
                $certificate->user ?? Auth::user()
            );

            $auditLogs = AuditLog::with('user')
                ->where(function ($q) use ($certificate) {
                    $q->where('description', 'like', "%{$certificate->certificate_number}%")
                      ->orWhere('properties->certificate_id', $certificate->id);
                })
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Log this view event (avoid duplicate spam within 5 mins)
        $recentView = AuditLog::where('action', 'Viewed')
            ->where('description', 'like', "%{$certificate->certificate_number}%")
            ->where('created_at', '>=', Carbon::now()->subMinutes(5))
            ->first();

        if (!$recentView) {
            AuditLogger::log(
                'Viewed',
                'Certificates',
                "Viewed Certificate #{$certificate->certificate_number}",
                ['certificate_id' => $certificate->id, 'certificate_number' => $certificate->certificate_number]
            );

            $auditLogs = AuditLog::with('user')
                ->where(function ($q) use ($certificate) {
                    $q->where('description', 'like', "%{$certificate->certificate_number}%")
                      ->orWhere('properties->certificate_id', $certificate->id);
                })
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('certificates.show', compact('certificate', 'repeatabilityData', 'eccentricityData', 'linearityData', 'uncertaintyBudgets', 'auditLogs'));
    }

    /**
     * Get individual audit logs for a specific certificate (JSON/AJAX).
     */
    public function auditLogs($id)
    {
        $certificate = StandardCertificate::with('company')->findOrFail($id);

        $logs = AuditLog::with('user')
            ->where(function ($q) use ($certificate) {
                $q->where('description', 'like', "%{$certificate->certificate_number}%")
                  ->orWhere('properties->certificate_id', $certificate->id)
                  ->orWhere('properties->certificate_number', $certificate->certificate_number);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        if ($logs->isEmpty()) {
            AuditLogger::log(
                'Created',
                'Certificates',
                "Generated Balance Calibration Certificate #{$certificate->certificate_number} for " . ($certificate->company->name ?? $certificate->customer_name ?? 'Client'),
                [
                    'certificate_id' => $certificate->id,
                    'certificate_number' => $certificate->certificate_number,
                    'company_name' => $certificate->company->name ?? $certificate->customer_name,
                    'status' => $certificate->status ?? 'issued',
                ],
                $certificate->user ?? Auth::user()
            );

            $logs = AuditLog::with('user')
                ->where(function ($q) use ($certificate) {
                    $q->where('description', 'like', "%{$certificate->certificate_number}%")
                      ->orWhere('properties->certificate_id', $certificate->id);
                })
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return response()->json([
            'success' => true,
            'certificate' => [
                'id' => $certificate->id,
                'certificate_number' => $certificate->certificate_number,
                'company_name' => $certificate->company->name ?? $certificate->customer_name ?? 'N/A',
                'status' => $certificate->status ?? 'issued',
                'created_at' => $certificate->created_at ? $certificate->created_at->format('d-M-Y H:i A') : '--',
            ],
            'logs' => $logs->map(function ($log) {
                return [
                    'id' => $log->id,
                    'action' => $log->action,
                    'module' => $log->module,
                    'description' => $log->description,
                    'user_name' => $log->user_name ?: ($log->user->name ?? 'System'),
                    'ip_address' => $log->ip_address ?? '127.0.0.1',
                    'created_at' => $log->created_at ? $log->created_at->format('d-M-Y h:i A') : '--',
                    'time_ago' => $log->created_at ? $log->created_at->diffForHumans() : 'recent',
                    'properties' => $log->properties,
                ];
            }),
        ]);
    }

    /**
     * Show the form for editing the specified certificate.
     */
    public function edit($id)
    {
        $certificate = StandardCertificate::findOrFail($id);
        $companies = Company::orderBy('name')->get();

        $weightSets = BalanceStandard::where('is_active', true)
            ->select('id', 'name', 'valid_upto', 'traceability', 'sr_id_no')
            ->orderBy('name')
            ->get();

        $repeatabilityData = RepeatabilityTestData::where('certificate_id', $certificate->id)->orderBy('reading_number')->get();
        $eccentricityData = EccentricityTestData::where('certificate_id', $certificate->id)->get();
        $linearityData = LinearityTestData::where('certificate_id', $certificate->id)->orderBy('serial_no')->get();
        $uncertaintyBudgets = UncertaintyBudget::where('certificate_id', $certificate->id)->get();

        // Load all previous audit logs specifically for this certificate
        $auditLogs = \App\Models\AuditLog::with('user')
            ->where(function($q) use ($certificate) {
                $q->where('properties->certificate_id', $certificate->id)
                  ->orWhere('properties->certificate_number', $certificate->certificate_number)
                  ->orWhere('description', 'like', "%{$certificate->certificate_number}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        AuditLogger::log('Viewed', 'Certificates', "Opened Certificate #{$certificate->certificate_number} in Edit mode", [
            'certificate_id' => $certificate->id,
            'certificate_number' => $certificate->certificate_number,
            'company_name' => $certificate->company->name ?? $certificate->customer_name,
            'action' => 'edit_mode_opened',
        ]);

        return view('certificates.edit', compact('certificate', 'companies', 'weightSets',
            'repeatabilityData', 'eccentricityData', 'linearityData', 'uncertaintyBudgets', 'auditLogs'));
    }

    /**
     * Update the specified certificate in storage.
     */
    public function update(Request $request, $id)
    {
        $certificate = StandardCertificate::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'company_id' => 'required|exists:companies,id',
            'certificate_number' => 'required|string|unique:standard_certificates,certificate_number,' . $id,
            'calibration_date' => 'required|date',
            'issue_date' => 'required|date',
            'next_calibration_date' => 'required|date|after:calibration_date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Process remarks & notes
            $remarks = $request->remarks;
            if (empty($remarks)) {
                $remarksList = [];
                for ($i = 1; $i <= 50; $i++) {
                    $rText = $request->input("remark_{$i}");
                    if ($rText !== null && trim($rText) !== '') {
                        $remarksList[] = trim($rText);
                    }
                }
                if (!empty($remarksList)) {
                    $remarks = implode("\n", $remarksList);
                }
            }

            $notes = $request->notes;
            if (empty($notes)) {
                $notesList = [];
                for ($i = 1; $i <= 50; $i++) {
                    $nText = $request->input("note_{$i}");
                    if ($nText !== null && trim($nText) !== '') {
                        $notesList[] = trim($nText);
                    }
                }
                if (!empty($notesList)) {
                    $notes = implode("\n", $notesList);
                }
            }

            $certificate->update([
                'company_id' => $request->company_id,
                'certificate_number' => $request->certificate_number,
                'certificate_date' => $request->calibration_date,
                'issue_date' => $request->issue_date,
                'next_calibration_date' => $request->next_calibration_date,
                'customer_name' => $request->customer_name,
                'company_address' => $request->company_address,
                'receipt_no' => $request->receipt_no,
                'receipt_date' => $request->receipt_date,
                'calibrated_at' => $request->input('Calibrated_at') ?: $request->input('calibrated_at'),
                'condition_on_receipt' => $request->condition_on_receipt,
                'location' => $request->location,
                'equipment_description' => $request->equipment_description,
                'range_min' => $request->range_min,
                'range_max' => $request->range_max,
                'least_count' => $request->least_count,
                'least_count_unit' => $request->least_count_unit,
                'make' => $request->make,
                'model_no' => $request->model_no,
                'serial_no' => $request->serial_no,
                'identification_no' => $request->identification_no,
                'equipment_class' => $request->equipment_class,
                'weight_set_id' => $request->weight_set_id,
                'sr_id_no' => $request->sr_id_no,
                'traceability' => $request->traceability,
                'standard_valid_upto' => $request->standard_valid_upto,
                'work_instruction_no' => $request->work_instruction_no,
                'ref_standard_no' => $request->ref_standard_no,
                'ambient_temperature' => $request->ambient_temperature,
                'ambient_humidity' => $request->ambient_humidity,
                'authorized_signatory' => $request->authorized_signatory,
                'authorized_designation' => $request->authorized_designation,
                'calibrated_by' => $request->calibrated_by,
                'calibrated_designation' => $request->calibrated_designation,
                'laboratory_incharge' => $request->laboratory_incharge,
                'remarks' => $remarks,
                'notes' => $notes,
            ]);

            $this->saveRepeatabilityData($request, $certificate->id);
            $this->saveEccentricityData($request, $certificate->id);
            $this->saveLinearityData($request, $certificate->id);
            $this->saveUncertaintyBudget($request, $certificate->id);

            AuditLogger::log('Updated', 'Certificates', "Updated Certificate #{$certificate->certificate_number}", [
                'certificate_id' => $certificate->id,
                'certificate_number' => $certificate->certificate_number,
                'company_name' => $certificate->company->name ?? $certificate->customer_name ?? 'Client',
            ]);

            DB::commit();

            return redirect()->route('certificates.show', $certificate->id)
                ->with('success', 'Certificate updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to update certificate: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified certificate from storage.
     */
    public function destroy($id)
    {
        $certificate = StandardCertificate::findOrFail($id);
        $certificateNumber = $certificate->certificate_number;

        RepeatabilityTestData::where('certificate_id', $certificate->id)->delete();
        EccentricityTestData::where('certificate_id', $certificate->id)->delete();
        LinearityTestData::where('certificate_id', $certificate->id)->delete();
        UncertaintyBudget::where('certificate_id', $certificate->id)->delete();

        $certificate->delete();

        AuditLogger::log('Deleted', 'Certificates', "Deleted Certificate #{$certificateNumber}", [
            'certificate_id' => $id,
            'certificate_number' => $certificateNumber,
        ]);

        return redirect()->route('certificates.index')
            ->with('success', 'Certificate "' . $certificateNumber . '" deleted successfully!');
    }

    /**
     * Download certificate as PDF.
     */
    public function download(Request $request, $id)
    {
        $certificate = StandardCertificate::findOrFail($id);

        // Check if PDF exists, if not generate it
        if (!$certificate->pdf_path || !Storage::disk('public')->exists($certificate->pdf_path)) {
            $req = new \Illuminate\Http\Request();
            $req->replace([
                'calibration_date' => $certificate->certificate_date,
                'issue_date' => $certificate->issue_date,
                'next_calibration_date' => $certificate->next_calibration_date,
                'range_min' => $certificate->range_min,
                'range_max' => $certificate->range_max,
                'least_count' => $certificate->least_count,
                'least_count_unit' => $certificate->least_count_unit,
                'u1_estimate' => 0.000001,
                'u2_estimate' => 0,
                'u3_estimate' => 0.000240,
                'u4_estimate' => $certificate->least_count ?? 0.01,
            ]);

            $this->generateAndSavePDF($certificate, $req);
            $certificate->refresh();
        }

        // Check again after generation
        if ($certificate->pdf_path && Storage::disk('public')->exists($certificate->pdf_path)) {
            $filePath = Storage::disk('public')->path($certificate->pdf_path);
            $filename = $certificate->original_filename ?? ('certificate_' . $certificate->certificate_number . '.pdf');

            AuditLogger::log('Downloaded', 'Certificates', "Downloaded PDF for Certificate #{$certificate->certificate_number}", [
                'certificate_id' => $certificate->id,
                'certificate_number' => $certificate->certificate_number,
                'mode' => $request->boolean('inline') ? 'view_inline' : 'download_attachment',
            ]);

            if ($request->boolean('inline')) {
                return response()->file($filePath, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $filename . '"',
                ]);
            }

            return Storage::disk('public')->download($certificate->pdf_path, $filename);
        }

        return redirect()->back()->with('error', 'PDF file not found. Please try again.');
    }

    /**
     * Print view for certificate (print-friendly version without admin layout).
     */
    public function printView($id)
    {
        $certificate = StandardCertificate::with(['company', 'weightSet'])->findOrFail($id);

        AuditLogger::log('Printed', 'Certificates', "Printed Certificate #{$certificate->certificate_number}", [
            'certificate_id' => $certificate->id,
            'certificate_number' => $certificate->certificate_number,
        ]);
        $repeatabilityData = RepeatabilityTestData::where('certificate_id', $certificate->id)->orderBy('reading_number')->get();
        $eccentricityData = EccentricityTestData::where('certificate_id', $certificate->id)->get();
        $linearityData = LinearityTestData::where('certificate_id', $certificate->id)->orderBy('serial_no')->get();
        $uncertaintyBudgets = UncertaintyBudget::where('certificate_id', $certificate->id)->get();

        // Return a print-friendly view (not PDF download)
        return view('certificates.print', compact('certificate', 'repeatabilityData', 'eccentricityData', 'linearityData', 'uncertaintyBudgets'));
    }

    /**
     * Get the next certificate sequence number, receipt number, and order details.
     */
    public function getNextNumber(Request $request)
    {
        $companyId = $request->query('company_id');
        $orderId   = $request->query('order_id');
        $taskId    = $request->query('task_id');
        $orderDate = $request->query('order_date') ?: $request->query('calibration_date');

        if ($taskId && !$orderId) {
            $task = \App\Models\Task::find($taskId);
            if ($task) {
                if ($task->order_id) {
                    $orderId = $task->order_id;
                }
                if ($task->company_id && !$companyId) {
                    $companyId = $task->company_id;
                }
            }
        }

        if ($orderId && !$companyId) {
            $order = \App\Models\Order::find($orderId);
            if ($order) {
                $companyId = $order->company_id;
                if (!$orderDate) {
                    $orderDate = $order->order_date;
                }
            }
        }

        $info = \App\Services\CertificateNumberService::generateNextCertificateNumber($companyId, $orderDate, $orderId, $taskId);

        $company = null;
        $ordersList = [];
        if ($companyId) {
            $company = Company::find($companyId);
            $ordersList = \App\Models\Order::where('company_id', $companyId)
                ->orderBy('id', 'desc')
                ->get(['id', 'order_number', 'order_date', 'description', 'receipt_no', 'certificate_number']);
        }

        $orderData = null;
        if ($orderId) {
            $order = \App\Models\Order::with('company')->find($orderId);
            if ($order) {
                $orderData = [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'order_name' => $order->description ?: ('Order #' . $order->order_number),
                    'company_id' => $order->company_id,
                    'company_name' => $order->company->name ?? '',
                    'company_address' => $order->company->address ?? '',
                    'order_date' => $order->order_date ? $order->order_date->format('Y-m-d') : null,
                    'receipt_no' => $info['receipt_no'],
                    'certificate_number' => $info['certificate_number'],
                ];
            }
        }

        return response()->json([
            'success' => true,
            'receipt_no' => $info['receipt_no'],
            'certificate_number' => $info['certificate_number'],
            'prefix' => $info['prefix'],
            'suffix' => $info['suffix'],
            'company' => $company ? [
                'id' => $company->id,
                'name' => $company->name,
                'address' => $company->full_address ?: $company->address,
            ] : null,
            'orders' => $ordersList,
            'order' => $orderData,
            'order_number' => $orderData['order_number'] ?? ($ordersList[0]->order_number ?? null),
        ]);
    }

    /**
     * Send certificate via email.
     */
    public function sendEmail($id)
    {
        $certificate = StandardCertificate::with(['company'])->findOrFail($id);
        $company = $certificate->company;
        $clientEmail = $company ? ($company->email_primary ?: $company->email_alternative) : null;

        if (!$clientEmail) {
            return redirect()->route('mailbox.compose', ['certificate_id' => $certificate->id])
                ->with('info', 'Please specify client email to send this certificate.');
        }

        $subject = 'Calibration Certificate Ready - ' . $certificate->certificate_number;
        $body = "Dear " . ($company->name ?? $certificate->customer_name) . ",\n\nWe are pleased to inform you that your calibration certificate (" . $certificate->certificate_number . ") has been issued and is ready for download.\n\nCalibration Date: " . ($certificate->certificate_date ? $certificate->certificate_date->format('d-M-Y') : date('d-M-Y')) . "\nRecommended Due Date: " . ($certificate->next_calibration_date ? $certificate->next_calibration_date->format('d-M-Y') : '1 Year') . "\n\nDownload Link: " . route('certificates.download', $certificate->id) . "\n\nBest regards,\nPeerless Calibration Services Ltd.";

        \App\Models\Email::create([
            'user_id' => Auth::id(),
            'company_id' => $company ? $company->id : null,
            'certificate_id' => $certificate->id,
            'to_email' => $clientEmail,
            'to_name' => $company ? $company->name : $certificate->customer_name,
            'from_email' => Auth::user() ? Auth::user()->email : 'noreply@peerless.com',
            'from_name' => 'Peerless Calibration Services',
            'subject' => $subject,
            'body' => $body,
            'folder' => 'sent',
            'label' => 'Certificate',
            'is_read' => true,
        ]);

        try {
            \Illuminate\Support\Facades\Mail::to($clientEmail)->send(new \App\Mail\CertificateReadyMail($certificate, $company, null, $body));
        } catch (\Exception $e) {
            // Recorded in Mailbox
        }

        return redirect()->back()->with('success', 'Certificate notification email sent to ' . $clientEmail . ' successfully!');
    }

    /**
     * Print certificate.
     */
    public function print($id)
    {
        $certificate = StandardCertificate::with(['company', 'weightSet'])->findOrFail($id);

        if ($certificate->pdf_path && Storage::disk('public')->exists($certificate->pdf_path)) {
            $filePath = Storage::disk('public')->path($certificate->pdf_path);
            $filename = $certificate->original_filename ?? ('certificate_' . $certificate->certificate_number . '.pdf');
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
            ]);
        }

        $repeatabilityData = RepeatabilityTestData::where('certificate_id', $certificate->id)->orderBy('reading_number')->get();
        $eccentricityData = EccentricityTestData::where('certificate_id', $certificate->id)->get();
        $linearityData = LinearityTestData::where('certificate_id', $certificate->id)->orderBy('serial_no')->get();
        $uncertaintyBudgets = UncertaintyBudget::where('certificate_id', $certificate->id)->get();

        // Return a print-friendly view (not PDF download)
        return view('certificates.print', compact('certificate', 'repeatabilityData', 'eccentricityData', 'linearityData', 'uncertaintyBudgets'));
    }

    /**
     * Generate a PDF preview from create-form data — saves to DB and generates PDF.
     * Returns JSON with preview URL and download URL so the JS can show a preview modal.
     */
    /**
     * Generate a PDF preview from create/edit form data — saves/updates to DB and generates PDF.
     * Returns JSON with preview URL and download URL so the JS can show a preview modal.
     */
    public function previewFromForm(Request $request)
    {
        if (!$request->filled('order_id') && !$request->filled('task_id')) {
            return response()->json([
                'success' => false,
                'message' => 'Please search and select a Pending Task before generating the certificate.'
            ], 422);
        }

        DB::beginTransaction();
        try {
            // ─── Resolve company ──────────────────────────────────────────────
            $companyId = $request->input('company_id');
            $company = $companyId ? Company::find($companyId) : null;
            if (!$company && $request->filled('customer_name')) {
                $company = Company::where('name', $request->customer_name)->first();
                if ($company) {
                    $companyId = $company->id;
                }
            }
            if (!$companyId) {
                $firstCompany = Company::first();
                $companyId = $firstCompany ? $firstCompany->id : 1;
                $company = $firstCompany;
            }

            // ─── Multiple Weight Sets ─────────────────────────────────────────
            $weightSetNames = []; $srIdNos = []; $traceabilities = []; $validUptos = [];
            for ($i = 1; $i <= 3; $i++) {
                $wsId = $request->input("weight_set_name_$i");
                if ($wsId) {
                    $ws = BalanceStandard::find($wsId);
                    if ($ws) {
                        $weightSetNames[] = $ws->name;
                        $srIdNos[]        = $ws->sr_id_no;
                        $traceabilities[] = $ws->traceability;
                        $validUptos[]     = $ws->valid_upto;
                    }
                }
            }

            // ─── Multiple Reference Standards ────────────────────────────────
            $refStandardNos = []; $workInstrNos = [];
            for ($i = 1; $i <= 3; $i++) {
                $refId = $request->input("reference_standard_$i");
                if ($refId) {
                    $ref = ReferenceStandard::find($refId);
                    if ($ref) {
                        $refStandardNos[] = $ref->reference_standard;
                        $workInstrNos[]   = $ref->work_instruction_number;
                    }
                }
            }

            // ─── Certificate Number & Receipt Number ─────────────────────────
            $orderDate = $request->calibration_date ?: ($request->order_date ?: now());
            $certInfo = \App\Services\CertificateNumberService::generateNextCertificateNumber(
                $companyId,
                $orderDate,
                $request->order_id
            );

            $certNumber = $request->certificate_number;
            if (empty($certNumber)) {
                $prefix = rtrim($request->certificate_number_prefix ?? '', '-');
                $suffix = ltrim($request->certificate_number_suffix ?? '', '-');
                if (!empty($prefix) && !empty($suffix)) {
                    $certNumber = $prefix . '-' . $suffix;
                } else {
                    $certNumber = $certInfo['certificate_number'];
                }
            }

            $receiptNo = $request->receipt_no;
            if (empty($receiptNo)) {
                $receiptNo = $certInfo['receipt_no'];
            }

            // ─── Remarks ─────────────────────────────────────────────────────
            $remarksArr = [];
            for ($i = 1; $i <= 50; $i++) {
                $remark = $request->input("remark_$i");
                if ($remark && trim($remark)) $remarksArr[] = trim($remark);
            }
            $remarksText = implode("\n", $remarksArr) ?: $request->remarks;

            // ─── Notes ───────────────────────────────────────────────────────
            $notesArr = [];
            for ($i = 1; $i <= 50; $i++) {
                $note = $request->input("note_$i");
                if ($note && trim($note)) $notesArr[] = trim($note);
            }
            $notesText = implode("\n", $notesArr) ?: $request->notes;

            // ─── Check if certificate already exists (Update or Create) ───────
            $certId = $request->input('certificate_id') ?: $request->input('id');
            $certificate = null;
            if ($certId) {
                $certificate = StandardCertificate::find($certId);
            }
            if (!$certificate && !empty($certNumber)) {
                $certificate = StandardCertificate::where('certificate_number', $certNumber)->first();
            }

            $certData = [
                'order_id'               => $request->order_id,
                'company_id'             => $companyId,
                'certificate_number'     => $certNumber,
                'certificate_date'       => $request->calibration_date ?: now()->format('Y-m-d'),
                'issue_date'             => $request->issue_date ?: now()->format('Y-m-d'),
                'next_calibration_date'  => $request->next_calibration_date ?: now()->addYear()->format('Y-m-d'),
                'customer_name'          => $request->customer_name ?: ($company->name ?? 'Customer'),
                'company_address'        => $request->company_address ?: ($company->address ?? ''),
                'receipt_no'             => $receiptNo,
                'receipt_date'           => $request->receipt_date ?: now()->format('Y-m-d'),
                'calibrated_at'          => $request->input('calibrated_at') ?: ($request->input('Calibrated_at') ?: 'onsite'),
                'condition_on_receipt'   => $request->condition_on_receipt ?: 'Good',
                'location'               => $request->location ?: 'Site',
                'equipment_description'  => $request->equipment_description ?: 'Digital Weighing Balance',
                'range_min'              => $request->range_min !== null && $request->range_min !== '' ? $request->range_min : 0,
                'range_max'              => $request->range_max !== null && $request->range_max !== '' ? $request->range_max : 1200,
                'least_count'            => $request->least_count !== null && $request->least_count !== '' ? $request->least_count : 0.01,
                'least_count_unit'       => $request->least_count_unit ?: ($request->range_max_unit ?: ($request->range_min_unit ?: 'g')),
                'make'                   => $request->make,
                'model_no'               => $request->model_no,
                'serial_no'              => $request->serial_no,
                'identification_no'      => $request->identification_no,
                'equipment_class'        => $request->equipment_class,
                'weight_set_id'          => $request->weight_set_id,
                'weight_set_names'       => !empty($weightSetNames) ? implode(', ', $weightSetNames) : $request->weight_set_names,
                'sr_id_no'               => !empty($srIdNos) ? implode(', ', $srIdNos) : $request->sr_id_no,
                'traceability'           => !empty($traceabilities) ? implode(', ', $traceabilities) : $request->traceability,
                'standard_valid_upto'    => $validUptos[0] ?? $request->standard_valid_upto,
                'ref_standard_no'        => !empty($refStandardNos) ? implode(', ', $refStandardNos) : $request->ref_standard_no,
                'work_instruction_no'    => !empty($workInstrNos) ? implode(', ', $workInstrNos) : $request->work_instruction_no,
                'ambient_temperature'    => $request->ambient_temperature,
                'ambient_humidity'       => $request->ambient_humidity,
                'authorized_signatory'   => $request->authorized_signatory ?: 'Afzal Hussain',
                'authorized_designation' => $request->authorized_designation ?: 'QM',
                'calibrated_by'          => $request->calibrated_by ?: 'Md. Tufajjal Miah',
                'calibrated_designation' => $request->calibrated_designation ?: 'Sr. Calibration Engineer',
                'laboratory_incharge'    => $request->laboratory_incharge,
                'remarks'                => $remarksText,
                'notes'                  => $notesText,
                'status'                 => $certificate ? ($certificate->status ?? 'issued') : 'issued',
            ];

            if ($certificate) {
                $certificate->update($certData);
            } else {
                $certificate = StandardCertificate::create($certData);
            }

            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $receiptNo, $request->order_id, $request->task_id);

            // ─── Save test data ───────────────────────────────────────────────
            $this->saveRepeatabilityData($request, $certificate->id);
            $this->saveEccentricityData($request, $certificate->id);
            $this->saveLinearityData($request, $certificate->id);
            $this->saveUncertaintyBudget($request, $certificate->id);

            // ─── Generate & save PDF (real record) ───────────────────────────
            $this->generateAndSavePDF($certificate, $request);

            DB::commit();

            // ─── Return preview URL via download-preview route ────────────────
            $filename = basename($certificate->pdf_path ?? '');
            $previewUrl  = route('certificates.download-preview', [
                'filename' => $filename,
                'inline'   => 1,
            ]);
            $downloadUrl = route('certificates.download', $certificate->id);

            return response()->json([
                'success'      => true,
                'message'      => 'PDF generated successfully!',
                'preview_url'  => $previewUrl,
                'download_url' => $downloadUrl,
                'cert_id'      => $certificate->id,
                'cert_number'  => $certNumber,
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Regenerate PDF for an existing certificate with specified logo options.
     */
    public function regeneratePdf(Request $request, $id)
    {
        try {
            $certificate = StandardCertificate::with(['company', 'weightSet'])->findOrFail($id);

            $req = new Request();
            $req->replace([
                'calibration_date'    => $certificate->certificate_date,
                'issue_date'          => $certificate->issue_date,
                'next_calibration_date' => $certificate->next_calibration_date,
                'include_left_logo'   => $request->boolean('include_left_logo', true),
                'include_right_logo'  => $request->boolean('include_right_logo', true),
                'include_header_title' => $request->boolean('include_header_title', true),
                'include_watermark'   => $request->boolean('include_watermark', false),
                'include_company_address' => $request->boolean('include_company_address', true),
            ]);

            $this->generateAndSavePDF($certificate, $req);
            $certificate->refresh();

            AuditLogger::log('Updated', 'Certificates', "Regenerated PDF for Certificate #{$certificate->certificate_number}", [
                'certificate_id'     => $certificate->id,
                'certificate_number' => $certificate->certificate_number,
            ]);

            $filename = basename($certificate->pdf_path ?? '');
            $previewUrl  = route('certificates.download-preview', [
                'filename' => $filename,
                'inline'   => 1,
            ]);
            $downloadUrl = route('certificates.download', $certificate->id);

            return response()->json([
                'success'      => true,
                'message'      => 'PDF regenerated successfully!',
                'preview_url'  => $previewUrl,
                'download_url' => $downloadUrl,
                'cert_id'      => $certificate->id,
                'cert_number'  => $certificate->certificate_number,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to regenerate PDF: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Serve or download a preview PDF file.
     * Pass ?inline=1 to stream inline (for iframe preview), otherwise download as attachment.
     */
    public function downloadPreview(Request $request, $filename)
    {
        // Security: only allow safe filenames
        $filename = basename($filename);
        
        $filePath = null;
        if (Storage::disk('public')->exists('certificates/' . $filename)) {
            $filePath = 'certificates/' . $filename;
        } elseif (Storage::disk('public')->exists('previews/' . $filename)) {
            $filePath = 'previews/' . $filename;
        } else {
            abort(404, 'Preview file not found.');
        }

        $fullPath     = Storage::disk('public')->path($filePath);
        $disposition  = $request->query('inline') ? 'inline' : 'attachment';
        $downloadName = str_replace('preview_', 'certificate_', $filename);

        return response()->file($fullPath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $downloadName . '"',
        ]);
    }

    /**
     * Get linearity points based on min/max range and weight set (AJAX endpoint).
     */
    public function getLinearityPoints(Request $request)
    {
        try {
            $rangeMin = (float) $request->range_min;
            $rangeMax = (float) $request->range_max;
            $weightSetId = $request->weight_set_id;

            $points = [];

            if ($weightSetId) {
                $weightSet = WeightSet::with('balanceStandards')->find($weightSetId);
                if ($weightSet && $weightSet->balanceStandards->count() > 0) {
                    $availableWeights = $weightSet->balanceStandards
                        ->where('is_active', true)
                        ->pluck('nominal_value')
                        ->toArray();
                    $points = $this->generatePointsFromWeights($rangeMin, $rangeMax, $availableWeights);
                } else {
                    $points = $this->generateEvenPointsArray($rangeMin, $rangeMax, 9);
                }
            } else {
                $points = $this->generateEvenPointsArray($rangeMin, $rangeMax, 9);
            }

            return response()->json([
                'success' => true,
                'points' => $points
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
