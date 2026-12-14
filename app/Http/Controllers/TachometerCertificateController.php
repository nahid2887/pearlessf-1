<?php

namespace App\Http\Controllers;

use App\Models\TachometerStandard;
use App\Models\TachometerTestData;
use App\Models\StandardCertificate;
use App\Models\Company;
use App\Models\Order;
use App\Models\ReferenceStandard;
use App\Services\TachometerCalculationService;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

class TachometerCertificateController extends Controller
{
    protected TachometerCalculationService $calcService;

    public function __construct(TachometerCalculationService $calcService)
    {
        $this->calcService = $calcService;
    }

    /**
     * Display the Tachometer Certificate Creation Form.
     */
    public function index(Request $request)
    {
        $companies = Company::orderBy('name')->get();
        $standards = TachometerStandard::where('is_active', true)->orderBy('name')->get();
        $tasks = \App\Models\Task::withoutCertificate()->with(['company', 'order'])->orderBy('id', 'desc')->get();
        $orders = Order::has('tasks')->withoutCertificate()->with('company')->orderBy('id', 'desc')->get();
        $referenceStandards = ReferenceStandard::active()->get();

        // Default test rows from Excel Report tab (N23:U28)
        $defaultTestPoints = [
            ['point_number' => 1, 'nominal_setting' => 10.0, 'mode' => 'Non Contact', 'std_r1' => 10.0, 'std_r2' => 10.0, 'std_r3' => 10.0, 'uuc_r1' => 10.0, 'uuc_r2' => 10.0, 'uuc_r3' => 10.0],
            ['point_number' => 2, 'nominal_setting' => 100.0, 'mode' => 'Non Contact', 'std_r1' => 100.0, 'std_r2' => 100.0, 'std_r3' => 100.0, 'uuc_r1' => 100.1, 'uuc_r2' => 100.0, 'uuc_r3' => 100.0],
            ['point_number' => 3, 'nominal_setting' => 500.0, 'mode' => 'Non Contact', 'std_r1' => 500.0, 'std_r2' => 500.0, 'std_r3' => 500.0, 'uuc_r1' => 500.1, 'uuc_r2' => 500.0, 'uuc_r3' => 500.0],
            ['point_number' => 4, 'nominal_setting' => 1000.0, 'mode' => 'Non Contact', 'std_r1' => 1005.0, 'std_r2' => 1005.0, 'std_r3' => 1005.0, 'uuc_r1' => 1004.0, 'uuc_r2' => 1005.0, 'uuc_r3' => 1005.0],
            ['point_number' => 5, 'nominal_setting' => 5000.0, 'mode' => 'Non Contact', 'std_r1' => 5001.0, 'std_r2' => 5001.0, 'std_r3' => 5001.0, 'uuc_r1' => 5008.0, 'uuc_r2' => 5007.0, 'uuc_r3' => 5007.0],
            ['point_number' => 6, 'nominal_setting' => 10000.0, 'mode' => 'Non Contact', 'std_r1' => 10001.0, 'std_r2' => 10001.0, 'std_r3' => 10001.0, 'uuc_r1' => 10002.0, 'uuc_r2' => 10001.0, 'uuc_r3' => 10001.0],
        ];

        $processed = $this->calcService->processPoints($defaultTestPoints);
        $calculatedPoints = $processed['points'];

        $defaultRemarks = [
            '1) Calibration results are given the average of 3 readings.',
            '2) The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.',
            '3) Certificate Valid date is given based on Customer Request.',
            '4) Calibration points are taken as per customer request.',
            '5) The results relate only to the items calibrated.',
            '6) The Certificate Is Issued Subject To Conditions Stated Overleaf.',
        ];

        $defaultNotes = [
            '1. Traceability established through secondary/working standards to National/International standards.',
            '2. Calibration performed under laboratory ambient conditions.',
        ];

        return view('certificates.tachometer.index', compact(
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
        $nom = (float)$request->input('nominal_setting', 10.0);
        $stdR1 = $request->input('std_r1', $nom);
        $stdR2 = $request->input('std_r2', $nom);
        $stdR3 = $request->input('std_r3', $nom);
        $uucR1 = $request->input('uuc_r1', $nom);
        $uucR2 = $request->input('uuc_r2', $nom);
        $uucR3 = $request->input('uuc_r3', $nom);
        $masterUnc = $request->input('master_unc') !== null ? (float)$request->input('master_unc') : null;
        $masterAcc = $request->input('master_acc') !== null ? (float)$request->input('master_acc') : null;
        $masterResolution = (float)$request->input('master_res', 0.1);
        $uucResolution = $request->input('uuc_res') !== null ? (float)$request->input('uuc_res') : null;

        $calc = $this->calcService->calculatePointUncertainty(
            $nom,
            [$stdR1, $stdR2, $stdR3],
            [$uucR1, $uucR2, $uucR3],
            $masterUnc,
            $masterAcc,
            $masterResolution,
            $uucResolution
        );

        return response()->json([
            'success' => true,
            'data' => $calc
        ]);
    }

    /**
     * Generate / Preview PDF
     */
    public function previewPdf(Request $request)
    {
        return $this->processCertificate($request, false);
    }

    /**
     * Save Certificate directly to Database
     */
    public function store(Request $request)
    {
        return $this->processCertificate($request, true);
    }

    /**
     * Internal processor for generating and/or saving PDF
     */
    private function processCertificate(Request $request, bool $isSavingToDb)
    {
        try {
            if (!$request->filled('order_id') && !$request->filled('task_id')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please search and select a Pending Task before generating the certificate.'
                ], 422);
            }

            $companyId = $request->input('company_id');
            $companyName = $request->input('company_name');
            $companyAddress = $request->input('company_address', '--');

            if ($companyId && (!$companyName || !$companyAddress)) {
                $comp = Company::find($companyId);
                if ($comp) {
                    $companyName = $companyName ?: $comp->name;
                    $companyAddress = $companyAddress ?: $comp->address;
                }
            }

            $orderId = $request->input('order_id');
            $certInfo = \App\Services\CertificateNumberService::generateNextCertificateNumber($companyId, $request->input('calibration_date'), $orderId);
            $certNumber = $request->input('certificate_number') ?: $certInfo['certificate_number'];
            $receiptNo = $request->input('receipt_no') ?: $certInfo['receipt_no'];
            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $receiptNo, $orderId, $request->input('task_id'));
            $calibDate = $request->input('calibration_date') ? Carbon::parse($request->input('calibration_date')) : Carbon::now();
            $issueDate = $request->input('issue_date') ? Carbon::parse($request->input('issue_date')) : $calibDate->copy()->addDays(2);
            $dueDate   = $request->input('next_calibration_date') ? Carbon::parse($request->input('next_calibration_date')) : $calibDate->copy()->addYear();
            $receiptDate = $request->input('receipt_date') ? Carbon::parse($request->input('receipt_date')) : $calibDate->copy();
            $challanDate = $request->input('challan_date') ? Carbon::parse($request->input('challan_date')) : $receiptDate->copy()->subDays(2);

            // Standards Used
            $rawStds = $request->input('standard_instruments', []);
            $standardInstruments = [];
            if (!empty($rawStds)) {
                foreach ($rawStds as $stdItem) {
                    $stdName = $stdItem['name'] ?? null;
                    $stdId = $stdItem['standard_id'] ?? null;
                    if ($stdId && empty($stdName)) {
                        $sModel = TachometerStandard::find($stdId);
                        if ($sModel) {
                            $stdName = $sModel->name;
                            if (empty($stdItem['sr_id'])) $stdItem['sr_id'] = $sModel->sr_id_no;
                            if (empty($stdItem['valid_upto'])) $stdItem['valid_upto'] = $sModel->valid_upto ? $sModel->valid_upto->format('Y-m-d') : '';
                            if (empty($stdItem['traceability'])) $stdItem['traceability'] = $sModel->traceability;
                        }
                    }
                    if (!empty($stdName) || !empty($stdItem['sr_id'])) {
                        $standardInstruments[] = [
                            'name' => $stdName ?: 'Digital Tachometer',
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
                        'name' => 'Digital Tachometer',
                        'sr_id' => '21118263 / PCSL_ET_35',
                        'valid_upto' => '2026-10-24',
                        'traceability' => 'Transcal Technologies LLP',
                    ]
                ];
            }

            // Remarks & Notes
            $remarks = $this->parseArray($request->input('remarks', []));
            $remarks = array_values((array)$remarks);

            $notes = $this->parseArray($request->input('notes', []));
            $notes = array_values((array)$notes);

            // Test Points Data
            $testPoints = $this->parseArray($request->input('test_points', []));
            if (empty($testPoints)) {
                $testPoints = [
                    ['point_number' => 1, 'nominal_setting' => 10.0, 'mode' => 'Non Contact', 'standard_reading' => 10.0, 'uuc_r1' => 10.0, 'uuc_r2' => 10.0, 'uuc_r3' => 10.0],
                    ['point_number' => 2, 'nominal_setting' => 100.0, 'mode' => 'Non Contact', 'standard_reading' => 100.0, 'uuc_r1' => 100.1, 'uuc_r2' => 100.0, 'uuc_r3' => 100.0],
                    ['point_number' => 3, 'nominal_setting' => 500.0, 'mode' => 'Non Contact', 'standard_reading' => 500.0, 'uuc_r1' => 500.1, 'uuc_r2' => 500.0, 'uuc_r3' => 500.0],
                    ['point_number' => 4, 'nominal_setting' => 1000.0, 'mode' => 'Non Contact', 'standard_reading' => 1005.0, 'uuc_r1' => 1005.0, 'uuc_r2' => 1004.0, 'uuc_r3' => 1005.0],
                    ['point_number' => 5, 'nominal_setting' => 5000.0, 'mode' => 'Non Contact', 'standard_reading' => 5001.0, 'uuc_r1' => 5008.0, 'uuc_r2' => 5007.0, 'uuc_r3' => 5007.0],
                    ['point_number' => 6, 'nominal_setting' => 10000.0, 'mode' => 'Non Contact', 'standard_reading' => 10001.0, 'uuc_r1' => 10002.0, 'uuc_r2' => 10002.0, 'uuc_r3' => 10002.0],
                ];
            }

            $processed = $this->calcService->processPoints($testPoints);
            $processedPoints = $processed['points'];
            $maxUncRpm = $processed['max_uncertainty'];

            // QR Code
            $cDateStr = $calibDate->format('d-M-Y');
            $dDateStr = $dueDate->format('d-M-Y');
            $qrData = "Certificate No: {$certNumber}\nCompany: {$companyName}\nEquipment: Digital Tachometer\nCal Date: {$cDateStr}\nValid Upto: {$dDateStr}";
            $qrCodeBase64 = base64_encode(QrCode::format('svg')->size(70)->generate($qrData));

            $showLeftLogo = $request->input('include_left_logo', '1') !== '0';
            $showRightLogo = $request->input('include_right_logo', '1') !== '0';
            $showHeaderTitle = $request->input('include_header_title', '1') !== '0';
            $showWatermark = $request->has('include_watermark') ? filter_var($request->input('include_watermark'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_watermark') ? filter_var($request->input('show_watermark'), FILTER_VALIDATE_BOOLEAN) : false);
            $showCompanyAddress = $request->has('include_company_address') ? filter_var($request->input('include_company_address'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_company_address') ? filter_var($request->input('show_company_address'), FILTER_VALIDATE_BOOLEAN) : true);

            $pdfData = [
                'certificate_number'    => $certNumber,
                'receipt_no'            => $request->input('receipt_no', 'PCSL-' . date('ymd') . '-01'),
                'challan_no'            => $request->input('challan_no', 'PCSL/CH/001'),
                'challan_date'          => $challanDate,
                'calibration_date'      => $calibDate,
                'issue_date'            => $issueDate,
                'next_calibration_date' => $dueDate,
                'receipt_date'          => $receiptDate,
                'calibrated_at'         => $request->input('calibrated_at', 'Inhouse'),
                'condition_on_receipt'  => $request->input('condition_on_receipt', 'Satisfactory'),
                'location'              => $request->input('location', 'Electro-Technical & Speed Lab'),
                'company_name'          => $companyName,
                'company_address'       => $companyAddress,
                'equipment_name'        => $request->input('equipment_name', 'Digital Tachometer'),
                'equipment_description' => $request->input('equipment_description', 'Digital Tachometer'),
                'range'                 => $request->input('range', '5 to 99999 rpm'),
                'range_min'             => $request->input('range_min', '5'),
                'range_max'             => $request->input('range_max', '99999'),
                'least_count'           => $request->input('least_count', '0.1 rpm upto 999.9 rpm then 1 rpm'),
                'least_count_unit'      => 'rpm',
                'make'                  => $request->input('make', 'CEM'),
                'model_no'              => $request->input('model_no', 'DT-8850'),
                'serial_no'             => $request->input('serial_no', '150500527'),
                'accuracy'              => $request->input('accuracy', '± 0.05%'),
                'identification_no'     => $request->input('identification_no', 'TAC-01'),
                'work_instruction_no'   => $request->input('work_instruction_no', 'SP-01'),
                'reference_standard'    => $request->input('reference_standard', 'IS:12508 :1988'),
                'ambient_temperature'   => $request->input('ambient_temperature', '20.3°C'),
                'ambient_humidity'      => $request->input('ambient_humidity', '55.0% RH'),
                'authorized_signatory'  => $request->input('authorized_signatory', 'Afzal Hussain'),
                'authorized_designation'=> $request->input('authorized_designation', 'QM'),
                'calibrated_by'         => $request->input('calibrated_by', 'Md. Tufajjal Miah'),
                'calibrated_designation'=> $request->input('calibrated_designation', 'Sr. Calibration Engineer'),
                'standard_instruments'  => $standardInstruments,
                'remarks'               => $remarks,
                'notes'                 => $notes,
                'test_points'           => $processedPoints,
                'max_uncertainty_rpm'   => $maxUncRpm,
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
            $pdf = Pdf::loadView('certificates.tachometer.pdf_template', $pdfData)
                ->setPaper('a4', 'portrait')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true);

            $filename = 'tachometer_cert_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $certNumber) . '.pdf';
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
                    'challan_date'           => $pdfData['challan_date'],
                    'calibrated_at'          => $pdfData['calibrated_at'],
                    'environment'            => "{$pdfData['ambient_temperature']}, {$pdfData['ambient_humidity']}",
                    'location'               => $pdfData['location'],
                    'equipment_description'  => 'Digital Tachometer',
                    'range_min'              => 5,
                    'range_max'              => 99999,
                    'least_count'            => 0.1,
                    'least_count_unit'       => 'rpm',
                    'make'                   => $pdfData['make'],
                    'model_no'               => $pdfData['model_no'],
                    'serial_no'              => $pdfData['serial_no'],
                    'identification_no'      => $pdfData['identification_no'],
                    'accuracy'               => $pdfData['accuracy'],
                    'work_instruction_no'    => $pdfData['work_instruction_no'],
                    'ref_standard_no'        => $pdfData['reference_standard'],
                    'ambient_temperature'    => 20.3,
                    'ambient_humidity'       => 55.0,
                    'authorized_signatory'   => $pdfData['authorized_signatory'],
                    'authorized_designation' => $pdfData['authorized_designation'],
                    'calibrated_by'          => $pdfData['calibrated_by'],
                    'calibrated_designation' => $pdfData['calibrated_designation'],
                    'expanded_uncertainty'   => $maxUncRpm,
                    'status'                 => 'issued',
                    'pdf_path'               => 'certificates/' . $filename,
                    'original_filename'      => $filename,
                ]
            );

            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $pdfData['receipt_no'], $orderId, $request->input('task_id'));

            AuditLogger::log(
                'Created',
                'Certificates',
                "Generated Tachometer Certificate #{$certNumber} for " . ($companyName ?: 'Client'),
                [
                    'certificate_id'     => $certRecord->id,
                    'certificate_number' => $certNumber,
                    'company_name'       => $companyName,
                    'module_type'        => 'Digital Tachometer',
                    'status'             => 'issued',
                ]
            );

            $previewUrl  = route('tachometer.download-preview', ['filename' => $filename]) . '?inline=1';
            $downloadUrl = route('tachometer.download-preview', ['filename' => $filename]);

            return response()->json([
                'success'     => true,
                'cert_number' => $certNumber,
                'preview_url' => $previewUrl,
                'download_url'=> $downloadUrl,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'PDF generation failed: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine()
            ], 500);
        }
    }

    /**
     * Download or stream preview
     */
    public function downloadPreview(Request $request, $filename)
    {
        $filename = basename($filename);
        $filePath = storage_path('app/public/certificates/' . $filename);

        if (!file_exists($filePath)) {
            abort(404, 'PDF file not found.');
        }

        if ($request->boolean('inline')) {
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"'
            ]);
        }

        return response()->download($filePath, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    private function parseArray($data)
    {
        if (is_string($data)) {
            $decoded = json_decode($data, true);
            return is_array($decoded) ? $decoded : ($data !== '' ? [$data] : []);
        }
        return is_array($data) ? $data : [];
    }
}
