<?php

namespace App\Http\Controllers;

use App\Models\CaliperStandard;
use App\Models\CaliperTestData;
use App\Models\Company;
use App\Models\Order;
use App\Models\ReferenceStandard;
use App\Models\StandardCertificate;
use App\Services\AuditLogger;
use App\Services\CaliperCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CaliperCertificateController extends Controller
{
    /**
     * Display the Digital Caliper Certificate creation interface
     */
    public function index(Request $request)
    {
        $selectedMinRange = (float)$request->query('min_range', 0.0);
        $selectedRange = $request->query('range', '100');
        if ($request->has('max_range')) {
            $selectedRange = $request->query('max_range');
        }
        $selectedMaxRange = (float)$selectedRange;

        $companies = Company::orderBy('name')->get();

        // Get reference standards
        $references = ReferenceStandard::where('status', 'active')
            ->orderBy('reference_standard')
            ->get();

        // Get caliper standards with test points
        $caliperStandards = CaliperStandard::where('is_active', true)
            ->with(['testData' => function($q) {
                $q->orderBy('nominal_size');
            }])
            ->orderBy('name')
            ->get();

        $tasks = \App\Models\Task::withoutCertificate()->with(['company', 'order'])->orderBy('id', 'desc')->get();
        $orders = Order::has('tasks')->withoutCertificate()->with('company')->orderBy('id', 'desc')->get();

        // Get default nominal test points for the selected min/max range
        $defaultPoints = CaliperCalculationService::getPointsForRange($selectedMinRange, $selectedMaxRange);

        // If master standard exists with test data, match standard values
        $masterStandard = $caliperStandards->firstWhere('sr_id_no', '4317 / PCSL_DM_17');
        if ($masterStandard && $masterStandard->testData->count() > 0) {
            foreach ($defaultPoints as &$pt) {
                $match = $masterStandard->testData->firstWhere('nominal_size', $pt['nominal']);
                if ($match) {
                    $pt['std'] = (float)$match->standard_value;
                }
            }
        }

        $masterStandardNames = $caliperStandards->pluck('name')->unique()->values();

        return view('certificates.caliper.index', compact(
            'companies',
            'references',
            'orders',
            'caliperStandards',
            'masterStandardNames',
            'selectedRange',
            'selectedMinRange',
            'selectedMaxRange',
            'defaultPoints'
        ));
    }

    /**
     * Generate PDF from Form Data & return preview modal URLs
     */
    public function previewFromForm(Request $request)
    {
        try {
            if (!$request->filled('order_id') && !$request->filled('task_id')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please search and select a Pending Task before generating the certificate.'
                ], 422);
            }

            $data = $request->all();

            $orderId    = $request->input('order_id');
            $certNumber = $request->input('certificate_number') ?: 'PCSL-' . date('ymd') . '-001';
            $receiptNo  = $request->input('receipt_no');
            $taskId     = $request->input('task_id');
            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $receiptNo, $orderId, $taskId);
            $companyId  = $request->input('company_id');
            $company    = $companyId ? Company::find($companyId) : null;
            $companyName = $company ? $company->name : ($request->input('customer_name') ?: 'Pacific Jeans Ltd.');
            $companyAddress = $request->input('company_address') ?: ($company ? ($company->full_address ?? $company->address) : 'Plot # 14-19, Sector # 05, CEPZ, Chattogram.');

            $minRange = (float)$request->input('min_range', 0.0);
            $maxRange = (float)($request->input('max_range') ?: $request->input('range_max', 100.0));
            $rangeDisplay = $request->input('range') ?: ($minRange . ' to ' . $maxRange . ' mm');

            $rangeMm = (float)($request->input('range_max') ?: 100.0);
            $leastCount = (float)($request->input('least_count') ?: 0.01);
            $rangeText = $request->input('range') ?: "0 to {$rangeMm} mm";

            // Visual / Functional check readings
            $visualChecks = [
                'zero_error' => $request->input('visual_zero_error', '0.00'),
                'parallelism_ext' => $request->input('visual_parallelism_ext', '0.00'),
                'parallelism_int' => $request->input('visual_parallelism_int', '0.00'),
                'depth_zero_error' => $request->input('visual_depth_zero_error', '0.00'),
            ];

            // Calibration test data points
            $pointsRaw = $this->parseArray($request->input('points_data', []));
            if (empty($pointsRaw)) {
                $pointsRaw = CaliperCalculationService::DEFAULT_POINTS_BY_RANGE[(string)(int)$rangeMm] 
                    ?? CaliperCalculationService::DEFAULT_POINTS_BY_RANGE['100'];
            }

            $calcResult = CaliperCalculationService::calculatePoints($pointsRaw);
            $points = $calcResult['points'];
            $maxDevExt = $calcResult['max_deviation_ext'];
            $maxDevInt = $calcResult['max_deviation_int'];

            // Uncertainty Calculation
            $lastPt = end($points);
            $maxReadings = [
                $lastPt['r1_ext'] ?? $rangeMm,
                $lastPt['r2_ext'] ?? $rangeMm,
                $lastPt['r3_ext'] ?? $rangeMm,
            ];

            $uncResult = CaliperCalculationService::calculateUncertainty(
                $rangeMm,
                $leastCount,
                $maxReadings
            );
            $expandedUncUm = $uncResult['expanded_uncertainty'];

            // Standard Instruments
            $standardInstruments = $this->parseArray($request->input('standard_instruments', []));
            if (empty($standardInstruments)) {
                $standardInstruments = [
                    [
                        'name' => 'Slip gauge Set',
                        'sr_id' => '4317 / PCSL_DM_17',
                        'valid_upto' => '2026-10-17',
                        'traceability' => 'TransCal Technologies LLP,Bengaluru',
                    ],
                    [
                        'name' => 'Slip Gauge Accessories',
                        'sr_id' => '885 / PCSL_DM_02',
                        'valid_upto' => '2026-10-22',
                        'traceability' => 'TransCal Technologies LLP,Bengaluru',
                    ],
                    [
                        'name' => 'Optical Parallel Set',
                        'sr_id' => 'PCSL_DM_11',
                        'valid_upto' => '2026-10-17',
                        'traceability' => 'TransCal Technologies LLP,Bengaluru',
                    ],
                ];
            }

            // Remarks & Notes
            $remarks = $this->parseArray($request->input('remarks', []));
            if (empty($remarks)) {
                $remarks = [
                    '1) Reported readings are average of 3 readings.',
                    '2) The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.',
                    '3) Certificate Valid date given based on Customer Request.',
                    '4) The results relate only to the items calibrated. UUC = Unit Under Calibration.',
                    '5) The certificate is issued subject to conditions stated overleaf.',
                ];
            }

            $notes = $this->parseArray($request->input('notes', []));

            $calibDate = $request->input('calibration_date') ? Carbon::parse($request->input('calibration_date')) : Carbon::now();
            $issueDate = $request->input('issue_date') ? Carbon::parse($request->input('issue_date')) : $calibDate->copy()->addDays(2);
            $dueDate   = $request->input('next_calibration_date') ? Carbon::parse($request->input('next_calibration_date')) : $calibDate->copy()->addYear();
            $receiptDate = $request->input('receipt_date') ? Carbon::parse($request->input('receipt_date')) : $calibDate->copy()->subDays(2);

            $qrData = "Certificate No: {$certNumber}\nCompany: {$companyName}\nEquipment: Digimatic Caliper ({$rangeText})\nCal Date: {$calibDate->format('d-m-Y')}\nValid Upto: {$dueDate->format('d-m-Y')}\nUncertainty: ±{$expandedUncUm} µm";
            $qrCode = base64_encode(QrCode::format('svg')->size(90)->errorCorrection('M')->generate($qrData));

            $includeLeftLogo  = $request->input('include_left_logo', '1') !== '0';
            $includeRightLogo = $request->input('include_right_logo', '1') !== '0';
            $includeHeaderTitle = $request->input('include_header_title', '1') !== '0';
            $includeWatermark = $request->has('include_watermark') ? filter_var($request->input('include_watermark'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_watermark') ? filter_var($request->input('show_watermark'), FILTER_VALIDATE_BOOLEAN) : false);
            $includeCompanyAddress = $request->has('include_company_address') ? filter_var($request->input('include_company_address'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_company_address') ? filter_var($request->input('show_company_address'), FILTER_VALIDATE_BOOLEAN) : true);
            $minRange = (float)$request->input('min_range', 0.0);
            $rawTemp = preg_replace('/[^0-9.]/', '', (string)$request->input('ambient_temperature', '20.4'));
            $ambTemp = is_numeric($rawTemp) ? (float)$rawTemp : 20.4;

            $rawHum = preg_replace('/[^0-9.]/', '', (string)$request->input('ambient_humidity', '50.7'));
            $ambHum = is_numeric($rawHum) ? (float)$rawHum : 50.7;

            $viewData = [
                'certificate_number'    => $certNumber,
                'receipt_no'            => $request->input('receipt_no', 'PCSL-' . date('ymd')),
                'challan_no'            => $request->input('challan_no', 'PCSL/CH/607'),
                'challan_date'          => $request->input('challan_date') ? Carbon::parse($request->input('challan_date')) : $receiptDate->copy()->subDay(),
                'calibration_date'      => $calibDate,
                'issue_date'            => $issueDate,
                'next_calibration_date' => $dueDate,
                'receipt_date'          => $receiptDate,
                'calibrated_at'         => $request->input('calibrated_at', 'Inhouse'),
                'condition_on_receipt'  => $request->input('condition_on_receipt', 'Satisfactory'),
                'location'              => $request->input('location', 'Inhouse-Lab'),
                'company_name'          => $companyName,
                'company_address'       => $companyAddress,
                'equipment_name'        => $request->input('equipment_name', 'Digimatic Caliper'),
                'equipment_description' => $request->input('equipment_description', 'Digital Caliper'),
                'range'                 => $rangeText,
                'range_min'             => $minRange,
                'range_max'             => $rangeMm,
                'least_count'           => $leastCount,
                'least_count_unit'      => $request->input('least_count_unit', 'mm'),
                'make'                  => $request->input('make', 'TOYO'),
                'model_no'              => $request->input('model_no', '--'),
                'serial_no'             => $request->input('serial_no', '--'),
                'accuracy'              => $request->input('accuracy', '--'),
                'identification_no'     => $request->input('identification_no', 'PJL/QAD/DC-02'),
                'work_instruction_no'   => $request->input('work_instruction_no', 'DM-01'),
                'reference_standard'    => $request->input('reference_standard', 'IS:3651-P1 & P2'),
                'ambient_temperature'   => $request->input('ambient_temperature', '20.4°C'),
                'ambient_humidity'      => $request->input('ambient_humidity', '50.7 %RH'),
                'authorized_signatory'  => $request->input('authorized_signatory', 'Afzal Hussain'),
                'authorized_designation'=> $request->input('authorized_designation', 'QM'),
                'calibrated_by'         => $request->input('calibrated_by', 'Md. Tufajjal Miah'),
                'calibrated_designation'=> $request->input('calibrated_designation', 'Sr. Calibration Engineer'),
                'visual_checks'         => $visualChecks,
                'functional_checks'     => $visualChecks,
                'points'                => $points,
                'test_points'           => $points,
                'max_deviation_ext'     => $maxDevExt,
                'max_deviation_int'     => $maxDevInt,
                'expanded_uncertainty'  => $expandedUncUm,
                'uncertainty'           => ['expanded_um' => $expandedUncUm],
                'standard_instruments'  => $standardInstruments,
                'remarks'               => $remarks,
                'notes'                 => $notes,
                'qr_code'               => $qrCode,
                'qrCodeBase64'          => $qrCode,
                'include_left_logo'     => $includeLeftLogo,
                'include_right_logo'    => $includeRightLogo,
                'include_header_title'  => $includeHeaderTitle,
                'include_watermark'     => $includeWatermark,
                'include_company_address' => $includeCompanyAddress,
                'show_left_logo'        => $includeLeftLogo,
                'show_right_logo'       => $includeRightLogo,
                'show_header_title'     => $includeHeaderTitle,
                'show_watermark'        => $includeWatermark,
                'show_company_address'  => $includeCompanyAddress,
            ];

            // Render PDF using DomPDF
            $pdf = Pdf::loadView('certificates.caliper.pdf', $viewData)
                ->setPaper('a4', 'portrait')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true);

            $filename = 'caliper_cert_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $certNumber) . '.pdf';
            $storageDir = storage_path('app/public/certificates');
            if (!file_exists($storageDir)) {
                mkdir($storageDir, 0755, true);
            }
            $pdf->save($storageDir . '/' . $filename);

            // Store or update certificate record
            $certRecord = StandardCertificate::updateOrCreate(
                ['certificate_number' => $certNumber],
                [
                    'order_id'               => $orderId,
                    'company_id'             => $companyId,
                    'customer_name'          => $companyName,
                    'customer_address'       => $companyAddress,
                    'certificate_date'       => $calibDate,
                    'issue_date'             => $issueDate,
                    'next_calibration_date'  => $dueDate,
                    'receipt_date'           => $receiptDate,
                    'receipt_no'             => $viewData['receipt_no'],
                    'challan_no'             => $viewData['challan_no'],
                    'challan_date'           => $viewData['challan_date'],
                    'calibrated_at'          => $viewData['calibrated_at'],
                    'environment'            => "{$viewData['ambient_temperature']}, {$viewData['ambient_humidity']}",
                    'location'               => $viewData['location'],
                    'equipment_description'  => $viewData['equipment_name'],
                    'range_min'              => $minRange,
                    'range_max'              => $rangeMm,
                    'least_count'            => $leastCount,
                    'least_count_unit'       => 'mm',
                    'make'                   => $viewData['make'],
                    'model_no'               => $viewData['model_no'],
                    'serial_no'              => $viewData['serial_no'],
                    'identification_no'      => $viewData['identification_no'],
                    'accuracy'               => $viewData['accuracy'],
                    'work_instruction_no'    => $viewData['work_instruction_no'],
                    'ref_standard_no'        => $viewData['reference_standard'],
                    'ambient_temperature'    => $ambTemp,
                    'ambient_humidity'       => $ambHum,
                    'authorized_signatory'   => $viewData['authorized_signatory'],
                    'authorized_designation' => $viewData['authorized_designation'],
                    'calibrated_by'          => $viewData['calibrated_by'],
                    'calibrated_designation' => $viewData['calibrated_designation'],
                    'expanded_uncertainty'   => $expandedUncUm,
                    'status'                 => 'issued',
                    'pdf_path'               => 'certificates/' . $filename,
                    'original_filename'      => $filename,
                ]
            );

            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $viewData['receipt_no'], $orderId, $request->input('task_id'));

            AuditLogger::log(
                'Created',
                'Certificates',
                "Generated Digital Caliper ({$rangeText}) Certificate #{$certNumber} for " . ($companyName ?: 'Client'),
                [
                    'certificate_id'     => $certRecord->id,
                    'certificate_number' => $certNumber,
                    'company_name'       => $companyName,
                    'module_type'        => 'Digital Caliper',
                    'status'             => 'issued',
                ]
            );

            $previewUrl  = route('caliper.download-preview', ['filename' => $filename]) . '?inline=1';
            $downloadUrl = route('caliper.download-preview', ['filename' => $filename]);

            return response()->json([
                'success'     => true,
                'cert_id'     => $certRecord->id,
                'cert_number' => $certNumber,
                'preview_url' => $previewUrl,
                'download_url'=> $downloadUrl,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'PDF generation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save Certificate directly to Database
     */
    public function store(Request $request)
    {
        return $this->previewFromForm($request);
    }

    private function parseArray($data)
    {
        if (is_string($data)) {
            return json_decode($data, true) ?: [];
        }
        return is_array($data) ? $data : [];
    }

    /**
     * Download or stream PDF preview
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
}
