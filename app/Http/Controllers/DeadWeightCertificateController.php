<?php

namespace App\Http\Controllers;

use App\Models\DeadWeightStandard;
use App\Models\DeadWeightDetail;
use App\Models\Company;
use App\Models\Order;
use App\Models\ReferenceStandard;
use App\Models\StandardCertificate;
use App\Models\Task;
use App\Services\DeadWeightCalculationService;
use App\Services\CertificateNumberService;
use App\Services\AuditLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DeadWeightCertificateController extends Controller
{
    /**
     * Display the Dead Weight 200g Calibration Certificate creation interface.
     */
    public function index(Request $request)
    {
        return $this->create($request);
    }

    /**
     * Show the form for creating a new Dead Weight Calibration Certificate.
     */
    public function create(Request $request)
    {
        $companies = Company::orderBy('name')->get();

        // Standards fetched strictly from Dead Weight Standard module (/standards/dead-weight-200g)
        $standards = DeadWeightStandard::where('is_active', true)
            ->with(['weightDetails' => function ($q) {
                $q->orderBy('sort_order', 'asc');
            }])
            ->orderBy('id', 'asc')
            ->get();

        $tasks = Task::withoutCertificate()->with(['company', 'order'])->orderBy('id', 'desc')->get();
        $orders = Order::has('tasks')->withoutCertificate()->with('company')->orderBy('id', 'desc')->get();
        $references = ReferenceStandard::where('status', 'active')->orderBy('reference_standard')->get();

        // Standard materials & densities from Excel Reading tab
        $materialDensities = DeadWeightCalculationService::getMaterialDensities();

        // Default Environmental measurements (Reading Tab Rows 11-12)
        $defaultEnv = [
            'temp_begin' => 20.4,
            'temp_end' => 20.5,
            'temp_mean' => 20.45,
            'humidity_begin' => 52.0,
            'humidity_end' => 51.0,
            'humidity_mean' => 51.5,
            'barometric_pressure' => 1010.0,
        ];

        // Calculate initial air density from default environmental values
        $airDensityData = DeadWeightCalculationService::calculateAirDensity(
            $defaultEnv['barometric_pressure'],
            $defaultEnv['temp_mean'],
            $defaultEnv['humidity_mean']
        );

        // Preload default test points (1mg to 200g, 23 points from Excel Reading tab)
        $rawPoints = DeadWeightCalculationService::getDefaultTestRanges();
        $initialCalculatedPoints = [];
        foreach ($rawPoints as $pt) {
            $initialCalculatedPoints[] = DeadWeightCalculationService::calculatePointUncertainty(
                $pt,
                $airDensityData,
                7950.0,
                140.0,
                7950.0,
                140.0
            );
        }

        // Suggested Certificate & Receipt Numbers
        $suggestedCertNo = 'PCSL-' . date('ymd') . '-538-103';
        $suggestedReceiptNo = 'PCSL-' . date('ymd') . '-538';

        // Default Remarks matching Excel Report tab
        $defaultRemarks = [
            '1) The reported Mass Values are the Conventional Mass values (Mc) related to the true Mass Values (Mt) by formula. Mc= Mt*{ 1-1.2*(1/ρ-1/8000)}',
            '2) Calibration reading given is the average of 3 Measurements.',
            '3) This calibration certificate will not be legal for the purpose of the Standard of "Weights & Measure (enforcement) act 1985".',
            '4) This calibration certificate is issued as per customer request.',
            '5) The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2',
            '6) This calibration certificate is valid for scientific & industrial purpose only.',
            '7) Certificate Valid date given based on Customer Request.',
            '8) * Marked Weights found double at the time of Calibration.',
            '9) The results relate only to the items calibrated.',
            '10) The Certificate Is Issued Subject To Conditions Stated Overleaf.',
        ];

        return view('certificates.dead_weight_200g.create', compact(
            'companies',
            'standards',
            'tasks',
            'orders',
            'references',
            'materialDensities',
            'defaultEnv',
            'airDensityData',
            'initialCalculatedPoints',
            'suggestedCertNo',
            'suggestedReceiptNo',
            'defaultRemarks'
        ));
    }

    /**
     * Live calculation for a single test point (AJAX).
     */
    public function calculatePoint(Request $request)
    {
        $denom = (float)$request->input('denomination', 0.0);
        $mark = $request->input('mark', '');
        $denomLabel = $request->input('denom_label', '');
        $stdVal = (float)$request->input('std_value', $denom);
        $stdUnc = (float)$request->input('std_unc', 0.000001);
        $drift = (float)$request->input('drift', 0.000001);
        $lcBalance = (float)$request->input('lc_balance', 0.00001);
        $cmc = (float)$request->input('cmc', 0.000006);

        $run1 = $request->input('run1', [$stdVal, $stdVal, $stdVal, $stdVal]);
        $run2 = $request->input('run2', [$stdVal, $stdVal, $stdVal, $stdVal]);
        $run3 = $request->input('run3', [$stdVal, $stdVal, $stdVal, $stdVal]);

        $pressure = (float)$request->input('barometric_pressure', 1010.0);
        $temp = (float)$request->input('temp_mean', 20.45);
        $rh = (float)$request->input('humidity_mean', 51.5);

        $airDensityData = DeadWeightCalculationService::calculateAirDensity($pressure, $temp, $rh);

        $uucDensity = (float)$request->input('uuc_density', 7950.0);
        $uucDensityUnc = (float)$request->input('uuc_density_unc', 140.0);
        $stdDensity = (float)$request->input('std_density', 7950.0);
        $stdDensityUnc = (float)$request->input('std_density_unc', 140.0);

        $pointData = [
            'denomination' => $denom,
            'mark' => $mark,
            'denom_label' => $denomLabel,
            'std_value' => $stdVal,
            'std_unc' => $stdUnc,
            'drift' => $drift,
            'lc_balance' => $lcBalance,
            'cmc' => $cmc,
            'run1' => $run1,
            'run2' => $run2,
            'run3' => $run3,
        ];

        $calc = DeadWeightCalculationService::calculatePointUncertainty(
            $pointData,
            $airDensityData,
            $uucDensity,
            $uucDensityUnc,
            $stdDensity,
            $stdDensityUnc
        );

        return response()->json([
            'success' => true,
            'data' => $calc,
            'air_density' => $airDensityData,
        ]);
    }

    /**
     * Live calculation for Air Density (AJAX).
     */
    public function calculateAirDensity(Request $request)
    {
        $pressure = (float)$request->input('barometric_pressure', 1010.0);
        $temp = (float)$request->input('temp_mean', 20.45);
        $rh = (float)$request->input('humidity_mean', 51.5);

        $airDensityData = DeadWeightCalculationService::calculateAirDensity($pressure, $temp, $rh);

        return response()->json([
            'success' => true,
            'data' => $airDensityData
        ]);
    }

    /**
     * Preview or Generate PDF from Certificate form.
     */
    public function previewPdf(Request $request)
    {
        return $this->handlePdfGeneration($request, false);
    }

    /**
     * Store new Dead Weight Certificate.
     */
    public function store(Request $request)
    {
        return $this->handlePdfGeneration($request, true);
    }

    /**
     * Internal handler for PDF preview and DB storage.
     */
    protected function handlePdfGeneration(Request $request, bool $isSavingToDb)
    {
        try {
            $companyId = $request->input('company_id');
            $company = Company::find($companyId);
            $customerName = $company ? $company->name : ($request->input('customer_name') ?: 'Valued Customer');
            $companyAddress = $company ? $company->address : ($request->input('company_address') ?: '');

            $orderId = $request->input('order_id');
            $taskId = $request->input('task_id');

            $certNumber = $request->input('certificate_number');
            if (empty($certNumber)) {
                $certNumber = 'PCSL-' . date('ymd') . '-538-103';
            }

            $receiptNo = $request->input('receipt_no');
            if (empty($receiptNo)) {
                $receiptNo = 'PCSL-' . date('ymd') . '-538';
            }

            // Standards used
            $standardsUsed = [];
            $stdIds = (array)$request->input('standard_ids', []);
            if (!empty($stdIds)) {
                $stds = DeadWeightStandard::whereIn('id', $stdIds)->get();
                foreach ($stds as $s) {
                    $standardsUsed[] = [
                        'name' => $s->name,
                        'sr_id_no' => $s->sr_id_no,
                        'class' => $s->class,
                        'valid_upto' => $s->valid_upto ? $s->valid_upto->format('d-M-Y') : '',
                        'traceability' => $s->traceability,
                    ];
                }
            } else {
                // Default standards from Excel Report tab
                $standardsUsed = [
                    ['name' => 'Standard Weight Set', 'sr_id_no' => '6732/PCSL_MS_06', 'class' => 'E2', 'valid_upto' => '30-Oct-2026', 'traceability' => 'TransCal Technologies LLP,Bengaluru'],
                    ['name' => 'Digital Weighing Balance', 'sr_id_no' => 'D316300433/PCSL_MS_01', 'class' => '', 'valid_upto' => '30-Oct-2026', 'traceability' => 'TransCal Technologies LLP,Bengaluru'],
                ];
            }

            // Air density calculation
            $p = (float)$request->input('barometric_pressure', 1010.0);
            $t = (float)$request->input('temp_mean', 20.45);
            $h = (float)$request->input('humidity_mean', 51.5);
            $airDensityData = DeadWeightCalculationService::calculateAirDensity($p, $t, $h);

            $uucMaterial = $request->input('uuc_material', 'Stainless steel');
            $uucDensity = (float)$request->input('uuc_density', 7950.0);
            $uucDensityUnc = (float)$request->input('uuc_density_unc', 140.0);

            // Process test points
            $pointsInput = $request->input('points', []);
            $processedPoints = [];

            if (!empty($pointsInput) && is_array($pointsInput)) {
                foreach ($pointsInput as $idx => $pt) {
                    $ptCalc = DeadWeightCalculationService::calculatePointUncertainty(
                        $pt,
                        $airDensityData,
                        $uucDensity,
                        $uucDensityUnc,
                        7950.0,
                        140.0
                    );
                    $ptCalc['sr_no'] = $idx + 1;
                    $processedPoints[] = $ptCalc;
                }
            } else {
                $defaultPoints = DeadWeightCalculationService::getDefaultTestRanges();
                foreach ($defaultPoints as $idx => $pt) {
                    $ptCalc = DeadWeightCalculationService::calculatePointUncertainty(
                        $pt,
                        $airDensityData,
                        $uucDensity,
                        $uucDensityUnc,
                        7950.0,
                        140.0
                    );
                    $ptCalc['sr_no'] = $idx + 1;
                    $processedPoints[] = $ptCalc;
                }
            }

            $remarks = $request->input('remarks', []);
            if (is_string($remarks)) {
                $remarks = explode("\n", str_replace("\r", "", $remarks));
            }

            // QR Code generation
            $qrData = "Cert No: {$certNumber}\nReceipt: {$receiptNo}\nCustomer: {$customerName}\nEquip: Dead Weight 200g\nCal Date: " . ($request->input('calibration_date') ?: date('Y-m-d'));
            $qrCodeBase64 = null;
            try {
                if (class_exists(QrCode::class)) {
                    $qrImage = QrCode::format('png')->size(120)->margin(1)->generate($qrData);
                    $qrCodeBase64 = 'data:image/png;base64,' . base64_encode($qrImage);
                }
            } catch (\Exception $qe) {
                Log::warning('QR Code generation failed: ' . $qe->getMessage());
            }

            // Logos
            $logoPath = public_path('assets/images/logo.png');
            $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;

            $rightLogoPath = public_path('assets/images/right_logo.png');
            $rightLogoBase64 = file_exists($rightLogoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($rightLogoPath)) : null;

            $pdfPayload = [
                'certificate_number' => $certNumber,
                'receipt_no' => $receiptNo,
                'certificate_date' => $request->input('calibration_date') ?: date('Y-m-d'),
                'calibration_date' => $request->input('calibration_date') ?: date('Y-m-d'),
                'issue_date' => $request->input('issue_date') ?: date('Y-m-d', strtotime('+2 days')),
                'next_calibration_date' => $request->input('next_calibration_date') ?: date('Y-m-d', strtotime('+1 year')),
                'receipt_date' => $request->input('receipt_date') ?: date('Y-m-d', strtotime('-1 day')),
                'challan_no' => $request->input('challan_no') ?: 'PCSL/CH/378',
                'challan_date' => $request->input('challan_date') ?: date('Y-m-d', strtotime('-2 days')),
                'calibrated_at' => $request->input('calibrated_at') ?: 'Inhouse',
                'condition_on_receipt' => $request->input('condition_on_receipt') ?: 'Satisfactory',
                'location' => $request->input('location') ?: 'Conditioning Lab',
                'customer_name' => $customerName,
                'company_address' => $companyAddress,
                'equipment_description' => $request->input('equipment_description') ?: 'Dead Weight',
                'range_display' => $request->input('range_display') ?: '200 g',
                'make' => $request->input('make') ?: '--',
                'model_no' => $request->input('model_no') ?: '--',
                'serial_no' => $request->input('serial_no') ?: '--',
                'identification_no' => $request->input('identification_no') ?: '9048542',
                'equipment_class' => $request->input('equipment_class') ?: 'F1',
                'work_instruction_no' => $request->input('work_instruction_no') ?: 'MS-02',
                'ref_standard_no' => $request->input('ref_standard_no') ?: "OIML R111-1&2, 2004'E'",
                'standards_used' => $standardsUsed,
                'uuc_material' => $uucMaterial,
                'uuc_density' => $uucDensity,
                'uuc_density_unc' => $uucDensityUnc,
                'ambient_temperature' => $t,
                'ambient_humidity' => $h,
                'barometric_pressure' => $p,
                'air_density' => $airDensityData['rho_a'],
                'points' => $processedPoints,
                'remarks' => array_filter($remarks),
                'calibrated_by' => $request->input('calibrated_by') ?: 'Md. Tufajjal Miah',
                'calibrated_designation' => $request->input('calibrated_designation') ?: 'Sr. Calibration Engineer',
                'authorized_signatory' => $request->input('authorized_signatory') ?: 'Afzal Hussain',
                'authorized_designation' => $request->input('authorized_designation') ?: 'QM',
                'logo_base64' => $logoBase64,
                'right_logo_base64' => $rightLogoBase64,
                'qr_code_base64' => $qrCodeBase64,
            ];

            $pdf = Pdf::loadView('certificates.dead_weight_200g.pdf_template', $pdfPayload);
            $pdf->setPaper('A4', 'portrait');

            $cleanCertNo = preg_replace('/[^A-Za-z0-9_\-]/', '_', $certNumber);

            if (!$isSavingToDb) {
                Storage::disk('public')->makeDirectory('previews');
                $filename = 'preview_dead_weight_' . $cleanCertNo . '_' . time() . '.pdf';
                $previewPath = 'previews/' . $filename;
                Storage::disk('public')->put($previewPath, $pdf->output());

                $previewUrl = route('certificates.dead_weight_200g.download-preview', [
                    'filename' => $filename,
                    'inline' => 1,
                ]);
                $downloadUrl = route('certificates.dead_weight_200g.download-preview', [
                    'filename' => $filename,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Dead Weight Certificate preview generated successfully.',
                    'filename' => $filename,
                    'cert_number' => $certNumber,
                    'preview_url' => $previewUrl,
                    'download_url' => $downloadUrl,
                    'view_url' => $previewUrl,
                ]);
            }

            // Save Certificate
            Storage::disk('public')->makeDirectory('certificates');
            $pdfFilename = 'dead_weight_cert_' . $cleanCertNo . '_' . time() . '.pdf';
            $storagePath = 'certificates/' . $pdfFilename;
            Storage::disk('public')->put($storagePath, $pdf->output());

            $firstStandard = !empty($standardsUsed) ? $standardsUsed[0] : null;

            $certificate = StandardCertificate::create([
                'order_id' => $orderId,
                'certificate_number' => $certNumber,
                'certificate_date' => $pdfPayload['calibration_date'],
                'issue_date' => $pdfPayload['issue_date'],
                'next_calibration_date' => $pdfPayload['next_calibration_date'],
                'company_id' => $companyId,
                'customer_name' => $customerName,
                'company_address' => $companyAddress,
                'receipt_no' => $receiptNo,
                'receipt_date' => $pdfPayload['receipt_date'],
                'calibrated_at' => $pdfPayload['calibrated_at'],
                'condition_on_receipt' => $pdfPayload['condition_on_receipt'],
                'location' => $pdfPayload['location'],
                'equipment_description' => $pdfPayload['equipment_description'],
                'make' => $pdfPayload['make'],
                'model_no' => $pdfPayload['model_no'],
                'serial_no' => $pdfPayload['serial_no'],
                'identification_no' => $pdfPayload['identification_no'],
                'equipment_class' => $pdfPayload['equipment_class'],
                'sr_id_no' => $firstStandard ? $firstStandard['sr_id_no'] : null,
                'traceability' => $firstStandard ? $firstStandard['traceability'] : 'TransCal Technologies LLP,Bengaluru',
                'standard_valid_upto' => $firstStandard && !empty($firstStandard['valid_upto']) ? Carbon::parse($firstStandard['valid_upto']) : null,
                'work_instruction_no' => $pdfPayload['work_instruction_no'],
                'ref_standard_no' => $pdfPayload['ref_standard_no'],
                'ambient_temperature' => $t,
                'ambient_humidity' => $h,
                'authorized_signatory' => $pdfPayload['authorized_signatory'],
                'authorized_designation' => $pdfPayload['authorized_designation'],
                'calibrated_by' => $pdfPayload['calibrated_by'],
                'calibrated_designation' => $pdfPayload['calibrated_designation'],
                'remarks' => is_array($remarks) ? implode("\n", $remarks) : $remarks,
                'notes' => json_encode([
                    'type' => 'dead_weight_200g',
                    'material' => $uucMaterial,
                    'density' => $uucDensity,
                    'density_unc' => $uucDensityUnc,
                    'barometric_pressure' => $p,
                    'air_density' => $airDensityData['rho_a'],
                    'standards_used' => $standardsUsed,
                    'points' => $processedPoints,
                ]),
                'status' => 'issued',
                'pdf_path' => 'certificates/' . $pdfFilename,
                'original_filename' => $pdfFilename,
            ]);

            // Update Task status if attached
            if ($taskId) {
                $task = Task::find($taskId);
                if ($task) {
                    $task->update([
                        'certificate_number' => $certNumber,
                        'status' => 'completed',
                        'end_date' => now(),
                    ]);
                }
            }

            if (class_exists(AuditLogger::class)) {
                AuditLogger::log(
                    'Created',
                    'Certificates',
                    "Generated Dead Weight 200g Calibration Certificate {$certNumber} for {$customerName}",
                    $certificate->id
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Dead Weight Calibration Certificate generated and saved successfully!',
                'certificate_id' => $certificate->id,
                'cert_number' => $certNumber,
                'pdf_url' => asset('storage/' . $storagePath),
                'redirect_url' => route('certificates.index'),
            ]);

        } catch (\Exception $e) {
            Log::error('DeadWeight Certificate Error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Error generating certificate: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download or stream generated preview PDF.
     */
    public function downloadPreview($filename)
    {
        $filePath = 'previews/' . $filename;

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'Preview file not found or expired.');
        }

        $fullPath = Storage::disk('public')->path($filePath);

        if (request()->query('inline') == 1) {
            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
            ]);
        }

        return response()->download($fullPath, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
