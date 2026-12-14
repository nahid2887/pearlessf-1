<?php

namespace App\Http\Controllers;

use App\Models\VolumetricFlaskStandard;
use App\Models\VolumetricFlaskTestData;
use App\Models\StandardCertificate;
use App\Models\Company;
use App\Models\Order;
use App\Models\ReferenceStandard;
use App\Services\VolumetricFlaskCalculationService;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

class VolumetricFlaskCertificateController extends Controller
{
    protected VolumetricFlaskCalculationService $calcService;

    public function __construct(VolumetricFlaskCalculationService $calcService)
    {
        $this->calcService = $calcService;
    }

    /**
     * Display the Volumetric Flask Certificate Creation Form.
     */
    public function index(Request $request)
    {
        $companies = Company::orderBy('name')->get();
        $standards = VolumetricFlaskStandard::where('is_active', true)->orderBy('name')->get();
        $tasks = \App\Models\Task::withoutCertificate()->with(['company', 'order'])->orderBy('id', 'desc')->get();
        $orders = Order::has('tasks')->withoutCertificate()->with('company')->orderBy('id', 'desc')->get();
        $referenceStandards = ReferenceStandard::active()->get();

        // Default test rows from Excel (50 ml, 100 ml, 500 ml, 1000 ml)
        $defaultTestPoints = [
            ['point_number' => 1, 'reading_label' => '50 ml Volumetric Flask', 'nominal_value' => 50.0, 'm1' => 49.85, 'm2' => 49.85, 'm3' => 49.85],
            ['point_number' => 2, 'reading_label' => '100 ml Volumetric Flask', 'nominal_value' => 100.0, 'm1' => 99.70, 'm2' => 99.70, 'm3' => 99.70],
            ['point_number' => 3, 'reading_label' => '500 ml Volumetric Flask', 'nominal_value' => 500.0, 'm1' => 498.47, 'm2' => 498.49, 'm3' => 498.49],
            ['point_number' => 4, 'reading_label' => '1000 ml Volumetric Flask', 'nominal_value' => 1000.0, 'm1' => 996.85, 'm2' => 996.99, 'm3' => 996.99],
        ];

        $processed = $this->calcService->processPoints($defaultTestPoints, 20.05, 55.5, 1010.0, 20.1, 27.0);
        $calculatedPoints = $processed['points'];

        $defaultRemarks = [
            '1) Volume calculate at Reference Temperature 20.1°C.',
            '2) Calibration results are given the average of 3 readings.',
            '3) The results relate only to the items Calibrated.',
            '4) Certificate Valid date is given based on Customer Request.',
            '5) The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2',
            '6) The Certificate Is Issued Subject To Conditions Stated Overleaf.',
        ];

        $defaultNotes = [
            '1. Traceability established through secondary/working standards to National/International standards.',
            '2. Calibration performed under laboratory ambient conditions.',
            '3. Volumetric Flask calibrated in accordance with ISO 4787:2010 (E).',
        ];

        return view('certificates.volumetric_flask.index', compact(
            'companies',
            'standards',
            'orders',
            'tasks',
            'referenceStandards',
            'calculatedPoints',
            'defaultRemarks',
            'defaultNotes'
        ));
    }

    /**
     * Calculate Point Data (AJAX endpoint)
     */
    public function calculateRow(Request $request)
    {
        $nom = (float)$request->input('nominal_value', 100.0);
        $m1 = (float)$request->input('m1', 0.0);
        $m2 = (float)$request->input('m2', 0.0);
        $m3 = (float)$request->input('m3', 0.0);

        $airTemp = (float)$request->input('ambient_temperature', 20.2);
        $humidity = (float)$request->input('ambient_humidity', 50.3);
        $pressure = (float)$request->input('air_pressure', 1010.0);
        $waterTemp = (float)$request->input('water_temperature', 20.1);
        $refTemp = (float)$request->input('reference_temperature', 20.0);

        $stdName = $request->input('standard_name');
        $srIdNo  = $request->input('standard_sr_id');

        $budget = $this->calcService->calculateBabUncertaintyBudget(
            $nom,
            [$m1, $m2, $m3],
            $waterTemp,
            $airTemp,
            $pressure,
            $humidity,
            $refTemp,
            $stdName,
            $srIdNo
        );

        return response()->json([
            'success'         => true,
            'avg_mass'        => $budget['avg_mass'],
            'measured_volume' => $budget['measured_volume'],
            'error'           => $budget['error'],
            'uncertainty'     => $budget['reported_u'],
            'z_factor'        => $budget['z_factor'],
            'combined_uc'     => $budget['combined_uc'],
            'veff'            => $budget['veff'],
            'k'               => $budget['k'],
            'budget'          => $budget,
        ]);
    }

    /**
     * Preview PDF Certificate (AJAX endpoint)
     */
    public function previewPdf(Request $request)
    {
        return $this->generatePdfOrSave($request, false);
    }

    /**
     * Store Certificate to Database and Generate PDF
     */
    public function store(Request $request)
    {
        return $this->generatePdfOrSave($request, true);
    }

    /**
     * Shared logic for Preview and Store
     */
    protected function generatePdfOrSave(Request $request, bool $isSavingToDb)
    {
        try {
            $certNumber = $request->input('certificate_number') ?: ('PCSL-' . date('ymd') . '-VF-' . rand(100, 999));
            $receiptNo = $request->input('receipt_no');
            $orderId = $request->input('order_id');
            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $receiptNo, $orderId);
            
            // Format dates
            $calibDate = $request->input('calibration_date') ? Carbon::parse($request->input('calibration_date')) : Carbon::now();
            $issueDate = $request->input('issue_date') ? Carbon::parse($request->input('issue_date')) : Carbon::now();
            $dueDate   = $request->input('next_calibration_date') ? Carbon::parse($request->input('next_calibration_date')) : Carbon::now()->addYear();
            $receiptDate = $request->input('receipt_date') ? Carbon::parse($request->input('receipt_date')) : Carbon::now();
            $challanDate = $request->input('challan_date') ? Carbon::parse($request->input('challan_date')) : Carbon::now();

            // Customer
            $companyId = $request->input('company_id');
            $company = Company::find($companyId);
            $companyName = $company ? $company->name : ($request->input('company_name') ?: 'Client Organization');
            $companyAddress = $company ? ($company->full_address ?: $company->address) : ($request->input('company_address') ?: 'Dhaka, Bangladesh');

            // Standards Used
            $standardInstruments = [];
            $rawStandards = $request->input('standard_instruments', []);
            if (is_array($rawStandards)) {
                foreach ($rawStandards as $stdItem) {
                    $stdName = $stdItem['name'] ?? null;
                    $stdId = $stdItem['standard_id'] ?? null;
                    if ($stdId && empty($stdName)) {
                        $sModel = VolumetricFlaskStandard::find($stdId);
                        if ($sModel) {
                            $stdName = $sModel->name;
                            if (empty($stdItem['sr_id'])) $stdItem['sr_id'] = $sModel->sr_id_no;
                            if (empty($stdItem['valid_upto'])) $stdItem['valid_upto'] = $sModel->valid_upto ? $sModel->valid_upto->format('Y-m-d') : '';
                            if (empty($stdItem['traceability'])) $stdItem['traceability'] = $sModel->traceability;
                        }
                    }
                    if (!empty($stdName) || !empty($stdItem['sr_id'])) {
                        $standardInstruments[] = [
                            'name' => $stdName ?: 'Digital Weighing Balance',
                            'sr_id' => $stdItem['sr_id'] ?? '',
                            'valid_upto' => $stdItem['valid_upto'] ?? '',
                            'traceability' => $stdItem['traceability'] ?? '',
                        ];
                    }
                }
            }
            if (empty($standardInstruments)) {
                $standardInstruments = [
                    [
                        'name' => 'Digital Weighing Balance',
                        'sr_id' => 'D482641044/PCSL_MS-02',
                        'valid_upto' => '2026-10-30',
                        'traceability' => 'Transcal Technologies LLP',
                    ],
                    [
                        'name' => 'Digital Weighing Balance',
                        'sr_id' => 'D446842331/PCSL_MS_03',
                        'valid_upto' => '2026-10-30',
                        'traceability' => 'Transcal Technologies LLP',
                    ],
                    [
                        'name' => '4 Wire RTD Sensor With Indicator',
                        'sr_id' => 'PCSL_TH_09',
                        'valid_upto' => '2026-10-25',
                        'traceability' => 'Transcal Technologies LLP',
                    ]
                ];
            }

            // Environmental and Calculation parameters
            $airTemp = (float)$request->input('ambient_temperature', 20.2);
            $humidity = (float)$request->input('ambient_humidity', 50.3);
            $pressure = (float)$request->input('air_pressure', 1010.0);
            $waterTemp = (float)$request->input('water_temperature', 20.1);
            $refTemp = (float)$request->input('reference_temperature', 20.0);

            // Remarks & Notes
            $remarks = $this->parseArray($request->input('remarks', []));
            $remarks = array_values((array)$remarks);

            $notes = $this->parseArray($request->input('notes', []));
            $notes = array_values((array)$notes);

            // Test Points Data
            $testPoints = $this->parseArray($request->input('test_points', []));
            if (empty($testPoints)) {
                $testPoints = [
                    ['point_number' => 1, 'reading_label' => '50 ml Volumetric Flask', 'nominal_value' => 50.0, 'm1' => 49.85, 'm2' => 49.85, 'm3' => 49.85],
                    ['point_number' => 2, 'reading_label' => '100 ml Volumetric Flask', 'nominal_value' => 100.0, 'm1' => 99.70, 'm2' => 99.70, 'm3' => 99.70],
                    ['point_number' => 3, 'reading_label' => '500 ml Volumetric Flask', 'nominal_value' => 500.0, 'm1' => 498.45, 'm2' => 498.48, 'm3' => 498.50],
                    ['point_number' => 4, 'reading_label' => '1000 ml Volumetric Flask', 'nominal_value' => 1000.0, 'm1' => 996.85, 'm2' => 996.99, 'm3' => 996.99],
                ];
            }

            $primaryStd = $standardInstruments[0] ?? [];
            $processed = $this->calcService->processPoints(
                $testPoints,
                $airTemp,
                $humidity,
                $pressure,
                $waterTemp,
                $refTemp,
                $primaryStd['name'] ?? null,
                $primaryStd['sr_id'] ?? null
            );
            $processedPoints = $processed['points'];
            $maxUncMl = $processed['max_uncertainty'];

            // QR Code
            $cDateStr = $calibDate->format('d-M-Y');
            $dDateStr = $dueDate->format('d-M-Y');
            $qrData = "Certificate No: {$certNumber}\nCompany: {$companyName}\nEquipment: Volumetric Flask\nCal Date: {$cDateStr}\nValid Upto: {$dDateStr}";
            $qrCodeBase64 = base64_encode(QrCode::format('svg')->size(70)->generate($qrData));
            $showLeftLogo = $request->input('include_left_logo', '1') !== '0';
            $showRightLogo = $request->input('include_right_logo', '1') !== '0';
            $showHeaderTitle = $request->input('include_header_title', '1') !== '0';
            $showWatermark = $request->has('include_watermark') ? filter_var($request->input('include_watermark'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_watermark') ? filter_var($request->input('show_watermark'), FILTER_VALIDATE_BOOLEAN) : false);
            $showCompanyAddress = $request->has('include_company_address') ? filter_var($request->input('include_company_address'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_company_address') ? filter_var($request->input('show_company_address'), FILTER_VALIDATE_BOOLEAN) : true);

            $pdfData = [
                'certificate_number'    => $certNumber,
                'receipt_no'            => $request->input('receipt_no', 'PCSL-' . date('ymd') . '-557'),
                'challan_no'            => $request->input('challan_no', 'PCSL/CH/001'),
                'challan_date'          => $challanDate,
                'calibration_date'      => $calibDate,
                'issue_date'            => $issueDate,
                'next_calibration_date' => $dueDate,
                'receipt_date'          => $receiptDate,
                'calibrated_at'         => $request->input('calibrated_at', 'Inhouse'),
                'condition_on_receipt'  => $request->input('condition_on_receipt', 'Satisfactory'),
                'location'              => $request->input('location', 'Chemical Lab-2'),
                'company_name'          => $companyName,
                'company_address'       => $companyAddress,
                'equipment_name'        => $request->input('equipment_name', 'Volumetric Flask'),
                'equipment_description' => $request->input('equipment_description', 'Volumetric Flask'),
                'range'                 => $request->input('range', '50 to 1000 ml'),
                'range_min'             => $request->input('range_min', '50'),
                'range_max'             => $request->input('range_max', '1000'),
                'least_count'           => $request->input('least_count', 'N/A'),
                'least_count_unit'      => 'ml',
                'make'                  => $request->input('make', 'Glassco'),
                'model_no'              => $request->input('model_no', '--'),
                'serial_no'             => $request->input('serial_no', '--'),
                'accuracy'              => $request->input('accuracy', '± 0.4 ml'),
                'identification_no'     => $request->input('identification_no', 'PCSL_VM_01'),
                'acceptance_criteria'   => $request->input('acceptance_criteria', '---'),
                'work_instruction_no'   => $request->input('work_instruction_no', 'VM-02'),
                'reference_standard'    => $request->input('reference_standard', 'ISO 4787:2010 ( E )'),
                'ambient_temperature'   => $request->input('ambient_temperature', '20.2°C'),
                'ambient_humidity'      => $request->input('ambient_humidity', '50.3% RH'),
                'air_pressure'          => $request->input('air_pressure', '1010 mbar'),
                'water_temperature'     => $request->input('water_temperature', '20.1°C'),
                'reference_temperature' => $request->input('reference_temperature', '20.0°C'),
                'authorized_signatory'  => $request->input('authorized_signatory', 'Afzal Hussain'),
                'authorized_designation'=> $request->input('authorized_designation', 'QM'),
                'calibrated_by'         => $request->input('calibrated_by', 'Md. Tufajjal Miah'),
                'calibrated_designation'=> $request->input('calibrated_designation', 'Sr. Calibration Engineer'),
                'standard_instruments'  => $standardInstruments,
                'remarks'               => $remarks,
                'notes'                 => $notes,
                'test_points'           => $processedPoints,
                'max_uncertainty_ml'    => $maxUncMl,
                'z_factor'              => $processed['z_factor'],
                'qrCodeBase64'          => $qrCodeBase64,
                'qr_code'               => $qrCodeBase64,
                'show_left_logo'        => $showLeftLogo,
                'show_right_logo'       => $showRightLogo,
                'show_header_title'     => $showHeaderTitle,
                'show_watermark'        => $showWatermark,
                'show_company_address'  => $showCompanyAddress,
                'include_left_logo'     => $showLeftLogo,
                'include_right_logo'    => $showRightLogo,
                'include_header_title'  => $showHeaderTitle,
                'include_watermark'     => $showWatermark,
                'include_company_address' => $showCompanyAddress,
            ];

            // Render PDF with standardized A4 portrait margins (8mm 10mm 8mm 10mm)
            $pdf = Pdf::loadView('certificates.volumetric_flask.pdf_template', $pdfData)
                ->setPaper('a4', 'portrait')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true);

            $filename = 'volumetric_flask_cert_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $certNumber) . '.pdf';
            $storageDir = storage_path('app/public/certificates');
            if (!file_exists($storageDir)) {
                mkdir($storageDir, 0755, true);
            }
            $pdf->save($storageDir . '/' . $filename);

            $certRecord = StandardCertificate::updateOrCreate(
                ['certificate_number' => $certNumber],
                [
                    'order_id'               => $orderId,
                    'company_id'             => $companyId,
                    'customer_name'          => $companyName,
                    'certificate_date'       => $calibDate,
                    'issue_date'             => $issueDate,
                    'next_calibration_date'  => $dueDate,
                    'receipt_date'           => $receiptDate,
                    'receipt_no'             => $pdfData['receipt_no'],
                    'challan_no'             => $pdfData['challan_no'],
                    'challan_date'           => $challanDate,
                    'calibrated_at'          => $pdfData['calibrated_at'],
                    'condition_on_receipt'   => $pdfData['condition_on_receipt'],
                    'location'               => $pdfData['location'],
                    'equipment_name'         => $pdfData['equipment_name'],
                    'serial_no'              => $pdfData['serial_no'],
                    'model_no'               => $pdfData['model_no'],
                    'brand'                  => $pdfData['make'],
                    'range'                  => $pdfData['range'],
                    'least_count'            => $pdfData['least_count'],
                    'resolution'             => $pdfData['least_count'],
                    'standard_used'          => json_encode($standardInstruments),
                    'temperature'            => $pdfData['ambient_temperature'],
                    'humidity'               => $pdfData['ambient_humidity'],
                    'calibration_procedure'  => $pdfData['work_instruction_no'],
                    'reference_standard'     => $pdfData['reference_standard'],
                    'calibrated_by'          => $pdfData['calibrated_by'],
                    'checked_by'             => $pdfData['authorized_signatory'],
                    'remarks'                => json_encode($remarks),
                    'notes'                  => json_encode($notes),
                    'pdf_path'               => 'certificates/' . $filename,
                ]
            );

            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $pdfData['receipt_no'], $orderId, $request->input('task_id'));

                // Save test data rows
                VolumetricFlaskTestData::where('standard_certificate_id', $certRecord->id)->delete();
                foreach ($processedPoints as $p) {
                    VolumetricFlaskTestData::create([
                        'standard_certificate_id' => $certRecord->id,
                        'point_number'            => $p['point_number'],
                        'reading_label'           => $p['reading_label'],
                        'nominal_value'           => $p['nominal_value'],
                        'm1'                      => $p['m1'],
                        'm2'                      => $p['m2'],
                        'm3'                      => $p['m3'],
                        'avg_mass'                => $p['avg_mass'],
                        'measured_volume'         => $p['measured_volume'],
                        'error'                   => $p['error'],
                        'uncertainty'             => $p['uncertainty'],
                    ]);
                }

                AuditLogger::log(
                    'volumetric_flask_certificate_created',
                    'StandardCertificate',
                    $certRecord->id,
                    "Saved Volumetric Flask Calibration Certificate #{$certNumber} for {$companyName}",
                    ['certificate_number' => $certNumber, 'company_id' => $companyId]
                );

            $previewUrl  = route('volumetric_flask.download-preview', ['filename' => $filename]) . '?inline=1';
            $downloadUrl = route('volumetric_flask.download-preview', ['filename' => $filename]);

            return response()->json([
                'success'      => true,
                'message'      => $isSavingToDb ? 'Certificate saved successfully.' : 'PDF Preview generated successfully.',
                'cert_number'  => $certNumber,
                'preview_url'  => $previewUrl,
                'download_url' => $downloadUrl,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Download or stream preview PDF inline
     */
    public function downloadPreview(Request $request, string $filename)
    {
        $filename = basename($filename);
        $filePath = storage_path('app/public/certificates/' . $filename);

        if (!file_exists($filePath)) {
            abort(404, 'Certificate file not found.');
        }

        if ($request->boolean('inline')) {
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
            ]);
        }

        return response()->download($filePath, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Helper to safely decode arrays
     */
    private function parseArray($input): array
    {
        if (is_array($input)) return $input;
        if (is_string($input)) {
            $decoded = json_decode($input, true);
            if (is_array($decoded)) return $decoded;
        }
        return [];
    }
}
