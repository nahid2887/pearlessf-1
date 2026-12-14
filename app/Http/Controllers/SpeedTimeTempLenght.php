<?php

namespace App\Http\Controllers;

use App\Models\BalanceStandard;
use App\Models\Company;
use App\Models\ReferenceStandard;
use App\Models\TimeStandard;
use App\Models\TimeTestData;
use App\Models\SpeedStandard;
use App\Models\SpeedTestData;
use App\Models\LengthStandard;
use App\Models\LengthTestData;
use App\Models\TemperatureStandard;
use App\Models\TemperatureTestData;
use App\Models\PressureStandard;
use App\Models\StandardCertificate;
use App\Services\TimeCalculationService;
use App\Services\SpeedCalculationService;
use App\Services\LengthCalculationService;
use App\Services\TemperatureCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Services\AuditLogger;

class SpeedTimeTempLenght extends Controller
{
    public function index()
    {
        $companies = Company::orderBy('name')->get();

        // Get reference standards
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

        // Standards by parameter
        $timeStandards = TimeStandard::where('is_active', true)->orderBy('name')->get();
        $speedStandards = SpeedStandard::where('is_active', true)->orderBy('name')->get();
        $lengthStandards = LengthStandard::where('is_active', true)->orderBy('name')->get();
        $temperatureStandards = TemperatureStandard::where('is_active', true)->orderBy('name')->get();
        $pressureStandards = PressureStandard::where('is_active', true)->orderBy('name')->get();

        // Get distinct SR ID numbers for dropdown
        $srIdNos = BalanceStandard::where('is_active', true)
            ->whereNotNull('sr_id_no')
            ->select('sr_id_no')
            ->distinct()
            ->get();

        $tasks = \App\Models\Task::withoutCertificate()->with(['company', 'order'])->orderBy('id', 'desc')->get();
        $orders = \App\Models\Order::has('tasks')->withoutCertificate()->with('company')->orderBy('id', 'desc')->get();

        return view('certificates.speedtimetemplength.index', compact(
            'companies', 'weightSets', 'srIdNos', 'references', 'orders', 'tasks',
            'timeStandards', 'speedStandards', 'lengthStandards', 'temperatureStandards', 'pressureStandards'
        ));
    }

    /**
     * Parse and structure form data
     */
    private function parseFormData(Request $request)
    {
        $companyId = $request->input('company_id');
        $orderDate = $request->input('calibration_date') ?: ($request->input('order_date') ?: now());
        $certInfo = \App\Services\CertificateNumberService::generateNextCertificateNumber(
            $companyId,
            $orderDate,
            $request->input('order_id')
        );

        $certNumber = $request->input('certificate_number');
        if (!$certNumber) {
            $prefix = $request->input('certificate_number_prefix');
            $suffix = $request->input('certificate_number_suffix');
            if (!empty($prefix) && !empty($suffix)) {
                $certNumber = rtrim($prefix, '-') . '-' . ltrim($suffix, '-');
            } else {
                $certNumber = $certInfo['certificate_number'];
            }
        }

        $receiptNo = $request->input('receipt_no') ?: $certInfo['receipt_no'];

        \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $receiptNo, $request->input('order_id'), $request->input('task_id'));

        // Company info
        $companyName = $request->input('company_name');
        $companyAddress = $request->input('company_address');
        if (!$companyName && $request->filled('company_id')) {
            $company = Company::find($request->company_id);
            if ($company) {
                $companyName = $company->name;
                $companyAddress = $companyAddress ?: $company->address;
            }
        }

        $certificate = [
            'certificate_number' => $certNumber,
            'calibration_date' => $request->input('calibration_date', date('Y-m-d')),
            'issue_date' => $request->input('issue_date', date('Y-m-d')),
            'next_calibration_date' => $request->input('next_calibration_date', date('Y-m-d', strtotime('+1 year'))),
            'company_name' => $companyName ?: 'Company Name',
            'company_address' => $companyAddress ?: 'Company Address',
            'receipt_no' => $receiptNo,
            'receipt_date' => $request->input('receipt_date', date('Y-m-d')),
            'calibrated_at' => $request->input('calibrated_at', 'onsite'),
            'condition_on_receipt' => $request->input('condition_on_receipt', 'Good'),
            'location' => $request->input('location', '--'),
            'equipment_description' => $request->input('equipment_description', 'Speed Time Temperature Apparatus'),
            'make' => $request->input('make', '--'),
            'range' => $request->input('range', 'As per Report'),
            'range_min' => $request->input('range_min', 0),
            'range_min_unit' => $request->input('range_min_unit', ''),
            'range_max' => $request->input('range_max', 100000),
            'range_max_unit' => $request->input('range_max_unit', ''),
            'model_no' => $request->input('model_no', '--'),
            'least_count' => $request->input('least_count', 'As per Report'),
            'least_count_unit' => $request->input('least_count_unit', ''),
            'serial_no' => $request->input('serial_no', '--'),
            'equipment_class' => $request->input('equipment_class', '--'),
            'identification_no' => $request->input('identification_no', '--'),
            'work_instruction_no' => $request->input('work_instruction_no', $request->input('work_instruction_no_1', 'MS-01')),
            'reference_standard' => $request->input('reference_standard', 'OIML R-76 - 1 & 2'),
            'ambient_temperature' => $request->input('ambient_temperature', '25.0'),
            'ambient_humidity' => $request->input('ambient_humidity', '60.0'),
            'authorized_signatory' => $request->input('authorized_signatory', 'Afzal Hussain'),
            'authorized_designation' => $request->input('authorized_designation', 'QM'),
            'calibrated_by' => $request->input('calibrated_by', 'Md. Tufajjal Miah'),
            'calibrated_designation' => $request->input('calibrated_designation', 'Sr. Calibration Engineer'),
        ];

        // Parse arrays passed as JSON strings or arrays
        $standardInstruments = $request->input('standard_instruments', []);
        if (is_string($standardInstruments)) {
            $decoded = json_decode($standardInstruments, true);
            $standardInstruments = is_array($decoded) ? $decoded : [];
        }
        $standardInstruments = array_values((array)$standardInstruments);

        $remarks = $request->input('remarks', []);
        if (is_string($remarks)) {
            $decoded = json_decode($remarks, true);
            $remarks = is_array($decoded) ? $decoded : ($remarks !== '' ? [$remarks] : []);
        }
        $remarks = array_values((array)$remarks);

        $notes = $request->input('notes', []);
        if (is_string($notes)) {
            $decoded = json_decode($notes, true);
            $notes = is_array($decoded) ? $decoded : ($notes !== '' ? [$notes] : []);
        }
        if (empty($notes)) {
            for ($i = 1; $i <= 50; $i++) {
                $nVal = $request->input("note_$i");
                if ($nVal && trim($nVal)) $notes[] = trim($nVal);
            }
        }
        $notes = array_values((array)$notes);

        // Determine which parameters are selected
        $selectedParams = $request->input('selected_parameters', []);
        if (is_string($selectedParams)) {
            $selectedParams = json_decode($selectedParams, true) ?: [];
        }
        if (empty($selectedParams)) {
            for ($i = 1; $i <= 10; $i++) {
                if ($request->has("param_selected_$i")) {
                    $val = strtolower(trim($request->input("param_selected_$i")));
                    if ($val) $selectedParams[] = $val;
                }
            }
        }
        $selectedParams = array_map('strtolower', (array)$selectedParams);
        if (empty($selectedParams)) {
            $selectedParams = ['speed', 'time', 'dimension', 'temperature'];
        }

        $includeTime = in_array('time', $selectedParams);
        $includeSpeed = in_array('speed', $selectedParams);
        $includeTemp = in_array('temperature', $selectedParams) || in_array('temp', $selectedParams);
        $includeDim = in_array('dimension', $selectedParams) || in_array('length', $selectedParams);

        $timeData = [];
        if ($includeTime) {
            $rawTime = $request->input('time_data', []);
            if (is_string($rawTime)) {
                $timeData = json_decode($rawTime, true) ?: [];
            } else {
                $timeData = (array)$rawTime;
            }
            if (empty($timeData)) {
                for ($pt = 1; $pt <= 8; $pt++) {
                    $ptLabel = $request->input("time_point_label_$pt") ?: "Reading $pt";
                    $ptUnc = $request->input("time_unc_$pt") ?: '';
                    for ($sub = 1; $sub <= 3; $sub++) {
                        $spec = $request->input("time_specified_{$pt}_{$sub}");
                        $obs = $request->input("time_observed_{$pt}_{$sub}");
                        $err = $request->input("time_error_{$pt}_{$sub}");
                        if ($spec || $obs) {
                            $timeData[] = [
                                'point' => $pt,
                                'sub' => $sub,
                                'parameter' => $ptLabel,
                                'point_label' => $ptLabel,
                                'specified' => $spec,
                                'observed' => $obs,
                                'error' => $err,
                                'uncertainty' => $ptUnc
                            ];
                        }
                    }
                }
            }
        }

        $speedData = [];
        if ($includeSpeed) {
            $rawSpeed = $request->input('speed_data', []);
            if (is_string($rawSpeed)) {
                $speedData = json_decode($rawSpeed, true) ?: [];
            } else {
                $speedData = (array)$rawSpeed;
            }
            if (empty($speedData)) {
                for ($i = 1; $i <= 8; $i++) {
                    $spec = $request->input("speed_specified_$i");
                    $r1 = $request->input("speed_observed_{$i}_1") ?: $request->input("speed_observed_$i");
                    $r2 = $request->input("speed_observed_{$i}_2");
                    $r3 = $request->input("speed_observed_{$i}_3");
                    $trueVal = $request->input("speed_true_$i");
                    $err = $request->input("speed_error_$i");
                    $unc = $request->input("speed_unc_$i");
                    if ($spec !== null || $r1 !== null) {
                        $speedData[] = [
                            'point' => $i,
                            'specified' => $spec,
                            'r1' => $r1,
                            'r2' => $r2,
                            'r3' => $r3,
                            'observed' => $trueVal ?: $r1,
                            'true_value' => $trueVal,
                            'error' => $err,
                            'uncertainty' => $unc
                        ];
                    }
                }
            }
        }

        $temperatureData = [];
        if ($includeTemp) {
            $rawTemp = $request->input('temperature_data', []);
            if (is_string($rawTemp)) {
                $temperatureData = json_decode($rawTemp, true) ?: [];
            } else {
                $temperatureData = (array)$rawTemp;
            }
            if (empty($temperatureData)) {
                for ($i = 1; $i <= 8; $i++) {
                    $spec = $request->input("temp_specified_$i");
                    $r1 = $request->input("temp_observed_{$i}_1") ?: $request->input("temp_observed_$i");
                    $r2 = $request->input("temp_observed_{$i}_2");
                    $r3 = $request->input("temp_observed_{$i}_3");
                    $trueVal = $request->input("temp_true_$i");
                    $err = $request->input("temp_error_$i");
                    $unc = $request->input("temp_unc_$i");
                    if ($spec !== null || $r1 !== null) {
                        $temperatureData[] = [
                            'specified' => $spec,
                            'r1' => $r1,
                            'r2' => $r2,
                            'r3' => $r3,
                            'observed' => $trueVal ?: $r1,
                            'true_value' => $trueVal,
                            'error' => $err,
                            'uncertainty' => $unc
                        ];
                    }
                }
            }
        }

        $dimensionData = [];
        if ($includeDim) {
            $rawDim = $request->input('dimension_data', []);
            if (is_string($rawDim)) {
                $dimensionData = json_decode($rawDim, true) ?: [];
            } else {
                $dimensionData = (array)$rawDim;
            }
            if (empty($dimensionData)) {
                for ($i = 1; $i <= 8; $i++) {
                    $param = $request->input("dim_param_$i") ?: $request->input("dim_param_custom_$i");
                    $spec = $request->input("dim_specified_$i");
                    $tol = $request->input("dim_tolerance_$i");
                    $r1 = $request->input("dim_observed_{$i}_1") ?: $request->input("dim_observed_$i");
                    $r2 = $request->input("dim_observed_{$i}_2");
                    $r3 = $request->input("dim_observed_{$i}_3");
                    $trueVal = $request->input("dim_true_$i");
                    $err = $request->input("dim_error_$i");
                    $unc = $request->input("dim_unc_$i");
                    if ($param || $spec !== null || $r1 !== null) {
                        $dimensionData[] = [
                            'parameter' => $param,
                            'specified' => $spec,
                            'tolerance' => $tol,
                            'r1' => $r1,
                            'r2' => $r2,
                            'r3' => $r3,
                            'observed' => $trueVal ?: $r1,
                            'true_value' => $trueVal,
                            'error' => $err,
                            'uncertainty' => $unc
                        ];
                    }
                }
            }
        }

        $volumeData = $request->input('volume_data', []);
        if (is_string($volumeData)) {
            $volumeData = json_decode($volumeData, true) ?: [];
        }

        $pressureData = $request->input('pressure_data', []);
        if (is_string($pressureData)) {
            $pressureData = json_decode($pressureData, true) ?: [];
        }

        $cDate = !empty($certificate['calibration_date']) ? Carbon::parse($certificate['calibration_date'])->format('d-M-Y') : '--';
        $dDate = !empty($certificate['next_calibration_date']) ? Carbon::parse($certificate['next_calibration_date'])->format('d-M-Y') : '--';
        $qrText = "Certificate No: " . $certNumber . "\nDate of Calibration: " . $cDate . "\nRecom. Due Date: " . $dDate;
        $qrCodeBase64 = base64_encode(QrCode::format('svg')->size(70)->generate($qrText));

        $showLeftLogo = $request->has('include_left_logo') ? filter_var($request->input('include_left_logo'), FILTER_VALIDATE_BOOLEAN) : true;
        $showRightLogo = $request->has('include_right_logo') ? filter_var($request->input('include_right_logo'), FILTER_VALIDATE_BOOLEAN) : true;
        $showHeaderTitle = $request->has('include_header_title') ? filter_var($request->input('include_header_title'), FILTER_VALIDATE_BOOLEAN) : true;
        $showWatermark = $request->has('include_watermark') ? filter_var($request->input('include_watermark'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_watermark') ? filter_var($request->input('show_watermark'), FILTER_VALIDATE_BOOLEAN) : false);
        $showCompanyAddress = $request->has('include_company_address') ? filter_var($request->input('include_company_address'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_company_address') ? filter_var($request->input('show_company_address'), FILTER_VALIDATE_BOOLEAN) : true);

        return [
            'certificate' => $certificate,
            'standard_instruments' => $standardInstruments,
            'remarks' => $remarks,
            'notes' => $notes,
            'selected_parameters' => $selectedParams,
            'include_time' => $includeTime,
            'include_speed' => $includeSpeed,
            'include_temperature' => $includeTemp,
            'include_dimension' => $includeDim,
            'time_data' => $timeData,
            'speed_data' => $speedData,
            'temperature_data' => $temperatureData,
            'dimension_data' => $dimensionData,
            'volume_data' => $volumeData,
            'pressure_data' => $pressureData,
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
            'cert_number' => $certNumber,
            'company_name' => $companyName,
            'company_id' => $companyId,
        ];
    }

    /**
     * Generate PDF Preview from Form submission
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

            $data = $this->parseFormData($request);
            $certificate = $data['certificate'];
            $standardInstruments = $data['standard_instruments'];
            $remarks = $data['remarks'];
            $notes = $data['notes'];
            $certNumber = $data['cert_number'];
            $companyName = $data['company_name'];

            $pdf = Pdf::loadView('certificates.speedtimetemplength.pdf_template', $data)
                ->setPaper('a4', 'portrait')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true);

            $directory = storage_path('app/public/certificates');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $safeCertNumber = preg_replace('/[^A-Za-z0-9_\-]/', '_', $certNumber);
            $filename = 'speedtimetemp_' . $safeCertNumber . '_' . time() . '.pdf';
            $fullPath = $directory . '/' . $filename;
            $pdf->save($fullPath);

            $companyId = $request->input('company_id');
            if (!$companyId && $companyName) {
                $comp = \App\Models\Company::where('name', $companyName)->first();
                if ($comp) $companyId = $comp->id;
            }
            if (!$companyId) {
                $firstComp = \App\Models\Company::first();
                $companyId = $firstComp ? $firstComp->id : 1;
            }

            $lcVal = is_numeric($certificate['least_count']) ? (float)$certificate['least_count'] : null;
            $rMin = is_numeric($certificate['range_min']) ? (float)$certificate['range_min'] : null;
            $rMax = is_numeric($certificate['range_max']) ? (float)$certificate['range_max'] : null;
            $ambTemp = is_numeric($certificate['ambient_temperature']) ? (float)$certificate['ambient_temperature'] : null;
            $ambHum = is_numeric($certificate['ambient_humidity']) ? (float)$certificate['ambient_humidity'] : null;

            $calDate = !empty($certificate['calibration_date']) && strtotime($certificate['calibration_date']) ? date('Y-m-d', strtotime($certificate['calibration_date'])) : date('Y-m-d');
            $issDate = !empty($certificate['issue_date']) && strtotime($certificate['issue_date']) ? date('Y-m-d', strtotime($certificate['issue_date'])) : date('Y-m-d');
            $nextDate = !empty($certificate['next_calibration_date']) && strtotime($certificate['next_calibration_date']) ? date('Y-m-d', strtotime($certificate['next_calibration_date'])) : date('Y-m-d', strtotime('+1 year'));
            $recDate = !empty($certificate['receipt_date']) && strtotime($certificate['receipt_date']) ? date('Y-m-d', strtotime($certificate['receipt_date'])) : null;

            $certRecord = StandardCertificate::updateOrCreate(
                ['certificate_number' => $certNumber],
                [
                    'order_id' => $request->input('order_id'),
                    'company_id' => $companyId,
                    'certificate_date' => $calDate,
                    'issue_date' => $issDate,
                    'next_calibration_date' => $nextDate,
                    'customer_name' => $companyName,
                    'company_address' => $certificate['company_address'],
                    'receipt_no' => $certificate['receipt_no'],
                    'receipt_date' => $recDate,
                    'calibrated_at' => $certificate['calibrated_at'],
                    'condition_on_receipt' => $certificate['condition_on_receipt'],
                    'location' => $certificate['location'],
                    'equipment_description' => $certificate['equipment_description'],
                    'range_min' => $rMin,
                    'range_max' => $rMax,
                    'least_count' => $lcVal,
                    'least_count_unit' => $certificate['least_count_unit'] ?: 'g',
                    'make' => $certificate['make'],
                    'model_no' => $certificate['model_no'],
                    'serial_no' => $certificate['serial_no'],
                    'identification_no' => $certificate['identification_no'],
                    'equipment_class' => $certificate['equipment_class'],
                    'sr_id_no' => !empty($standardInstruments) ? implode(', ', array_filter(array_column($standardInstruments, 'sr_id'))) : null,
                    'traceability' => !empty($standardInstruments) ? implode(', ', array_filter(array_column($standardInstruments, 'traceability'))) : null,
                    'work_instruction_no' => $certificate['work_instruction_no'],
                    'ref_standard_no' => $certificate['reference_standard'],
                    'ambient_temperature' => $ambTemp,
                    'ambient_humidity' => $ambHum,
                    'authorized_signatory' => $certificate['authorized_signatory'],
                    'authorized_designation' => $certificate['authorized_designation'],
                    'calibrated_by' => $certificate['calibrated_by'],
                    'calibrated_designation' => $certificate['calibrated_designation'],
                    'remarks' => is_array($remarks) ? implode("\n", $remarks) : $remarks,
                    'notes' => is_array($notes) ? implode("\n", $notes) : $notes,
                    'status' => 'issued',
                    'pdf_path' => 'certificates/' . $filename,
                    'original_filename' => $filename,
                ]
            );

            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $certificate['receipt_no'], $request->input('order_id'), $request->input('task_id'));

            $previewUrl = route('speedtimetemplength.download-preview', ['filename' => $filename]) . '?inline=1';
            $downloadUrl = route('speedtimetemplength.download-preview', ['filename' => $filename]);

            return response()->json([
                'success' => true,
                'cert_number' => $certNumber,
                'filename' => $filename,
                'preview_url' => $previewUrl,
                'download_url' => $downloadUrl,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'PDF generation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a new certificate and render PDF (save to DB & sync to Standard modules)
     */
    public function store(Request $request)
    {
        try {
            $data = $this->parseFormData($request);
            $certificate = $data['certificate'];
            $standardInstruments = $data['standard_instruments'];
            $remarks = $data['remarks'];
            $notes = $data['notes'];
            $timeData = $data['time_data'];
            $speedData = $data['speed_data'];
            $temperatureData = $data['temperature_data'];
            $dimensionData = $data['dimension_data'];
            $volumeData = $data['volume_data'];
            $pressureData = $data['pressure_data'];
            $certNumber = $data['cert_number'];
            $companyName = $data['company_name'];

            $pdf = Pdf::loadView('certificates.speedtimetemplength.pdf_template', $data)
                ->setPaper('a4', 'portrait')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true);

            $directory = storage_path('app/public/certificates');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $safeCertNumber = preg_replace('/[^A-Za-z0-9_\-]/', '_', $certNumber);
            $filename = 'speedtimetemp_' . $safeCertNumber . '_' . time() . '.pdf';
            $fullPath = $directory . '/' . $filename;
            $pdf->save($fullPath);

            $companyId = $request->input('company_id');
            if (!$companyId && $companyName) {
                $comp = \App\Models\Company::where('name', $companyName)->first();
                if ($comp) $companyId = $comp->id;
            }
            if (!$companyId) {
                $firstComp = \App\Models\Company::first();
                $companyId = $firstComp ? $firstComp->id : 1;
            }

            $lcVal = is_numeric($certificate['least_count']) ? (float)$certificate['least_count'] : null;
            $rMin = is_numeric($certificate['range_min']) ? (float)$certificate['range_min'] : null;
            $rMax = is_numeric($certificate['range_max']) ? (float)$certificate['range_max'] : null;
            $ambTemp = is_numeric($certificate['ambient_temperature']) ? (float)$certificate['ambient_temperature'] : null;
            $ambHum = is_numeric($certificate['ambient_humidity']) ? (float)$certificate['ambient_humidity'] : null;

            $calDate = !empty($certificate['calibration_date']) && strtotime($certificate['calibration_date']) ? date('Y-m-d', strtotime($certificate['calibration_date'])) : date('Y-m-d');
            $issDate = !empty($certificate['issue_date']) && strtotime($certificate['issue_date']) ? date('Y-m-d', strtotime($certificate['issue_date'])) : date('Y-m-d');
            $nextDate = !empty($certificate['next_calibration_date']) && strtotime($certificate['next_calibration_date']) ? date('Y-m-d', strtotime($certificate['next_calibration_date'])) : date('Y-m-d', strtotime('+1 year'));
            $recDate = !empty($certificate['receipt_date']) && strtotime($certificate['receipt_date']) ? date('Y-m-d', strtotime($certificate['receipt_date'])) : null;

            $certRecord = StandardCertificate::updateOrCreate(
                ['certificate_number' => $certNumber],
                [
                    'order_id' => $request->input('order_id'),
                    'company_id' => $companyId,
                    'certificate_date' => $calDate,
                    'issue_date' => $issDate,
                    'next_calibration_date' => $nextDate,
                    'customer_name' => $companyName,
                    'company_address' => $certificate['company_address'],
                    'receipt_no' => $certificate['receipt_no'],
                    'receipt_date' => $recDate,
                    'calibrated_at' => $certificate['calibrated_at'],
                    'condition_on_receipt' => $certificate['condition_on_receipt'],
                    'location' => $certificate['location'],
                    'equipment_description' => $certificate['equipment_description'],
                    'range_min' => $rMin,
                    'range_max' => $rMax,
                    'least_count' => $lcVal,
                    'least_count_unit' => $certificate['least_count_unit'] ?: 'g',
                    'make' => $certificate['make'],
                    'model_no' => $certificate['model_no'],
                    'serial_no' => $certificate['serial_no'],
                    'identification_no' => $certificate['identification_no'],
                    'equipment_class' => $certificate['equipment_class'],
                    'sr_id_no' => !empty($standardInstruments) ? implode(', ', array_filter(array_column($standardInstruments, 'sr_id'))) : null,
                    'traceability' => !empty($standardInstruments) ? implode(', ', array_filter(array_column($standardInstruments, 'traceability'))) : null,
                    'work_instruction_no' => $certificate['work_instruction_no'],
                    'ref_standard_no' => $certificate['reference_standard'],
                    'ambient_temperature' => $ambTemp,
                    'ambient_humidity' => $ambHum,
                    'authorized_signatory' => $certificate['authorized_signatory'],
                    'authorized_designation' => $certificate['authorized_designation'],
                    'calibrated_by' => $certificate['calibrated_by'],
                    'calibrated_designation' => $certificate['calibrated_designation'],
                    'remarks' => is_array($remarks) ? implode("\n", $remarks) : $remarks,
                    'notes' => is_array($notes) ? implode("\n", $notes) : $notes,
                    'status' => 'issued',
                    'pdf_path' => 'certificates/' . $filename,
                    'original_filename' => $filename,
                ]
            );

            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $certificate['receipt_no'], $request->input('order_id'), $request->input('task_id'));

            // Sync Time Standard test data if time data is provided
            if (!empty($timeData)) {
                try {
                    $timeStd = TimeStandard::firstOrCreate(
                        ['certificate_id' => $certRecord->id],
                        [
                            'company_id' => $companyId,
                            'name' => 'Digital Stopwatch / Timer',
                            'equipment_name' => 'Timer',
                            'sr_id_no' => !empty($standardInstruments) ? ($standardInstruments[0]['sr_id'] ?? 'PCSL_ET_17') : 'PCSL_ET_17',
                            'calibration_date' => $calDate,
                            'valid_upto' => $nextDate,
                            'resolution' => 0.01,
                            'accuracy' => 0.01,
                            'traceability' => 'Transcal Technologies LLP, Bengaluru',
                            'work_order_no' => $certificate['work_instruction_no'] ?? null,
                            'created_by' => Auth::id(),
                        ]
                    );

                    // Group time data rows by calibration point
                    $groupedTimePoints = [];
                    foreach ($timeData as $tRow) {
                        $pt = $tRow['point'] ?? 1;
                        $groupedTimePoints[$pt][] = $tRow;
                    }

                    foreach ($groupedTimePoints as $ptNum => $subRows) {
                        $obsArr = [];
                        $specArr = [];
                        foreach ($subRows as $sRow) {
                            if (!empty($sRow['observed'])) $obsArr[] = $sRow['observed'];
                            if (!empty($sRow['specified'])) $specArr[] = $sRow['specified'];
                        }

                        $calc = TimeCalculationService::calculatePointUncertainty(
                            $obsArr,
                            $specArr,
                            0.01,
                            0.01
                        );

                        $r1Obs = isset($subRows[0]['observed']) ? TimeCalculationService::parseTimeToSeconds($subRows[0]['observed']) : null;
                        $r2Obs = isset($subRows[1]['observed']) ? TimeCalculationService::parseTimeToSeconds($subRows[1]['observed']) : null;
                        $r3Obs = isset($subRows[2]['observed']) ? TimeCalculationService::parseTimeToSeconds($subRows[2]['observed']) : null;

                        $r1Spec = isset($subRows[0]['specified']) ? TimeCalculationService::parseTimeToSeconds($subRows[0]['specified']) : null;
                        $r2Spec = isset($subRows[1]['specified']) ? TimeCalculationService::parseTimeToSeconds($subRows[1]['specified']) : null;
                        $r3Spec = isset($subRows[2]['specified']) ? TimeCalculationService::parseTimeToSeconds($subRows[2]['specified']) : null;

                        TimeTestData::updateOrCreate(
                            [
                                'time_standard_id' => $timeStd->id,
                                'point_number' => $ptNum,
                            ],
                            [
                                'certificate_id' => $certRecord->id,
                                'point_label' => $subRows[0]['parameter'] ?? $subRows[0]['point_label'] ?? "Reading $ptNum",
                                'specified_time_str' => $subRows[0]['specified'] ?? null,
                                'observed_time_str' => $subRows[0]['observed'] ?? null,
                                'observed_r1' => $r1Obs,
                                'observed_r2' => $r2Obs,
                                'observed_r3' => $r3Obs,
                                'specified_r1' => $r1Spec,
                                'specified_r2' => $r2Spec,
                                'specified_r3' => $r3Spec,
                                'observed_mean' => $calc['observed_mean'],
                                'uncertainty_delta' => $calc['uncertainty_delta'],
                                'correction' => $calc['correction'],
                                'true_value' => $calc['true_value'],
                                'specified_mean' => $calc['specified_mean'],
                                'type_a_std' => $calc['type_a_std'],
                                'type_a_uuc' => $calc['type_a_uuc'],
                                'std_certificate' => $calc['std_certificate'],
                                'std_drift' => $calc['std_drift'],
                                'uuc_resolution_unc' => $calc['uuc_resolution_unc'],
                                'human_reaction_unc' => $calc['human_reaction_unc'],
                                'std_accuracy_unc' => $calc['std_accuracy_unc'],
                                'combined_uncertainty' => $calc['combined_uncertainty'],
                                'veff' => $calc['veff'],
                                'coverage_factor_k' => $calc['coverage_factor_k'],
                                'expanded_uncertainty' => $calc['expanded_uncertainty'],
                                'error_of_uuc' => $calc['error_of_uuc'],
                            ]
                        );
                    }
                } catch (\Exception $e) {
                    \Log::warning('Time standard sync warning: ' . $e->getMessage());
                }
            }

            // Sync to SpeedStandard & SpeedTestData if Speed data is provided
            if (!empty($speedData) && is_array($speedData)) {
                try {
                    $speedStd = SpeedStandard::firstOrCreate(
                        [
                            'sr_id_no' => 'Q663409/PCSL_ET_10',
                        ],
                        [
                            'company_id' => $companyId,
                            'certificate_id' => $certRecord->id,
                            'name' => 'Digital Tachometer',
                            'equipment_name' => 'Speed',
                            'type' => 'Standard Reference',
                            'model_no' => 'DT-2234B',
                            'serial_no' => 'Q663409',
                            'manufacturer' => 'Lutron',
                            'calibration_date' => $certificate['calibration_date'] ?? now(),
                            'valid_upto' => isset($certificate['calibration_date']) ? Carbon::parse($certificate['calibration_date'])->addYear() : now()->addYear(),
                            'resolution' => 0.1,
                            'accuracy' => 0.1,
                            'traceability' => 'Transcal Technologies LLP, Bengaluru',
                            'work_order_no' => $certificate['work_instruction_no'] ?? null,
                            'created_by' => Auth::id(),
                        ]
                    );

                    $groupedSpeedPts = [];
                    foreach ($speedData as $sRow) {
                        $ptNum = $sRow['point'] ?? 1;
                        $groupedSpeedPts[$ptNum][] = $sRow;
                    }

                    foreach ($groupedSpeedPts as $ptNum => $sRows) {
                        $obsArr = [];
                        $specArr = [];
                        $label = "Calibration Point $ptNum";

                        foreach ($sRows as $subRow) {
                            $label = $subRow['parameter'] ?? $subRow['point_label'] ?? $label;
                            if (isset($subRow['observed']) && is_numeric($subRow['observed'])) {
                                $obsArr[] = (float)$subRow['observed'];
                            } elseif (isset($subRow['r1']) && is_numeric($subRow['r1'])) {
                                $obsArr[] = (float)$subRow['r1'];
                            }
                            if (isset($subRow['r2']) && is_numeric($subRow['r2'])) $obsArr[] = (float)$subRow['r2'];
                            if (isset($subRow['r3']) && is_numeric($subRow['r3'])) $obsArr[] = (float)$subRow['r3'];

                            if (isset($subRow['specified']) && is_numeric($subRow['specified'])) {
                                $specArr[] = (float)$subRow['specified'];
                            }
                        }

                        if (!empty($obsArr) || !empty($specArr)) {
                            $calc = SpeedCalculationService::calculatePointUncertainty(
                                $obsArr,
                                $specArr,
                                0.38,
                                ($obsArr[0] ?? 0) < 1000 ? -0.1 : 0.0,
                                0.1,
                                0.1
                            );

                            SpeedTestData::updateOrCreate(
                                [
                                    'speed_standard_id' => $speedStd->id,
                                    'point_number' => $ptNum,
                                ],
                                [
                                    'certificate_id' => $certRecord->id,
                                    'point_label' => $label,
                                    'observed_r1' => $obsArr[0] ?? null,
                                    'observed_r2' => $obsArr[1] ?? null,
                                    'observed_r3' => $obsArr[2] ?? null,
                                    'specified_r1' => $specArr[0] ?? null,
                                    'std_in_unc_percent' => 0.38,
                                    'observed_mean' => $calc['observed_mean'],
                                    'uncertainty_delta' => $calc['uncertainty_delta'],
                                    'correction' => $calc['correction'],
                                    'true_value' => $calc['true_value'],
                                    'specified_mean' => $calc['specified_mean'],
                                    'type_a_std' => $calc['type_a_std'],
                                    'type_a_uuc' => $calc['type_a_uuc'],
                                    'std_certificate' => $calc['std_certificate'],
                                    'std_drift' => $calc['std_drift'],
                                    'uuc_resolution_unc' => $calc['uuc_resolution_unc'],
                                    'std_accuracy_unc' => $calc['std_accuracy_unc'],
                                    'combined_uncertainty' => $calc['combined_uncertainty'],
                                    'veff' => $calc['veff'],
                                    'coverage_factor_k' => $calc['coverage_factor_k'],
                                    'expanded_uncertainty' => $calc['expanded_uncertainty'],
                                    'error_of_uuc' => $calc['error_of_uuc'],
                                ]
                            );
                        }
                    }
                } catch (\Exception $e) {
                    \Log::warning('Speed standard sync warning: ' . $e->getMessage());
                }
            }

            // Sync to LengthStandard & LengthTestData if Dimension data is provided
            if (!empty($dimensionData) && is_array($dimensionData)) {
                try {
                    $lengthStd = LengthStandard::firstOrCreate(
                        [
                            'sr_id_no' => '0010054/PCSL_DM_21',
                        ],
                        [
                            'company_id' => $companyId,
                            'certificate_id' => $certRecord->id,
                            'name' => 'Digimatic Caliper',
                            'equipment_name' => 'Dimension',
                            'type' => 'Standard Reference',
                            'model_no' => '500-196-30',
                            'serial_no' => '0010054',
                            'manufacturer' => 'Mitutoyo',
                            'calibration_date' => $certificate['calibration_date'] ?? now(),
                            'valid_upto' => isset($certificate['calibration_date']) ? Carbon::parse($certificate['calibration_date'])->addYear() : now()->addYear(),
                            'resolution' => 0.01,
                            'accuracy' => 0.01,
                            'traceability' => 'Transcal Technologies LLP, Bengaluru',
                            'work_order_no' => $certificate['work_instruction_no'] ?? null,
                            'created_by' => Auth::id(),
                        ]
                    );

                    foreach ($dimensionData as $dIdx => $dRow) {
                        $ptNum = $dIdx + 1;
                        $specVal = isset($dRow['specified']) && is_numeric($dRow['specified']) ? (float)$dRow['specified'] : null;
                        $r1 = isset($dRow['r1']) && is_numeric($dRow['r1']) ? (float)$dRow['r1'] : (isset($dRow['observed']) && is_numeric($dRow['observed']) ? (float)$dRow['observed'] : null);
                        $r2 = isset($dRow['r2']) && is_numeric($dRow['r2']) ? (float)$dRow['r2'] : null;
                        $r3 = isset($dRow['r3']) && is_numeric($dRow['r3']) ? (float)$dRow['r3'] : null;
                        $obsArr = array_values(array_filter([$r1, $r2, $r3], fn($v) => $v !== null));
                        $paramLabel = $dRow['parameter'] ?? "Calibration Point $ptNum";

                        if ($specVal !== null || !empty($obsArr)) {
                            $calc = LengthCalculationService::calculatePointUncertainty(
                                $obsArr,
                                [$specVal],
                                0.01,
                                0.03,
                                0.01
                            );

                            LengthTestData::updateOrCreate(
                                [
                                    'length_standard_id' => $lengthStd->id,
                                    'point_number' => $ptNum,
                                ],
                                [
                                    'certificate_id' => $certRecord->id,
                                    'point_label' => $paramLabel,
                                    'observed_r1' => $r1,
                                    'observed_r2' => $r2,
                                    'observed_r3' => $r3,
                                    'specified_r1' => $specVal,
                                    'observed_mean' => $calc['observed_mean'],
                                    'uncertainty_delta' => $calc['uncertainty_delta'],
                                    'correction' => $calc['correction'],
                                    'true_value' => $calc['true_value'],
                                    'specified_mean' => $calc['specified_mean'],
                                    'type_a_std' => $calc['type_a_std'],
                                    'type_a_uuc' => $calc['type_a_uuc'],
                                    'std_certificate' => $calc['std_certificate'],
                                    'std_drift' => $calc['std_drift'],
                                    'human_error' => $calc['human_error'],
                                    'std_resolution' => $calc['std_resolution'],
                                    'temp_drift' => $calc['temp_drift'],
                                    'temp_variation' => $calc['temp_variation'],
                                    'combined_uncertainty' => $calc['combined_uncertainty'],
                                    'veff' => $calc['veff'],
                                    'coverage_factor_k' => $calc['coverage_factor_k'],
                                    'expanded_uncertainty' => $calc['expanded_uncertainty'],
                                    'error_of_uuc' => $calc['error_of_uuc'],
                                ]
                            );
                        }
                    }
                } catch (\Exception $e) {
                    \Log::warning('Length standard sync warning: ' . $e->getMessage());
                }
            }

            // Sync to TemperatureStandard & TemperatureTestData if Temperature data is provided
            if (!empty($temperatureData) && is_array($temperatureData)) {
                try {
                    $tempStd = TemperatureStandard::firstOrCreate(
                        [
                            'sr_id_no' => 'C00817800/PCSL_TH_18',
                        ],
                        [
                            'company_id' => $companyId,
                            'certificate_id' => $certRecord->id,
                            'name' => 'Data Logger with RTD Sensor',
                            'equipment_name' => 'Temperature',
                            'type' => 'Standard Reference',
                            'model_no' => 'RTD-1000',
                            'serial_no' => 'C00817800',
                            'manufacturer' => 'Rotronic',
                            'calibration_date' => $certificate['calibration_date'] ?? now(),
                            'valid_upto' => isset($certificate['calibration_date']) ? Carbon::parse($certificate['calibration_date'])->addYear() : now()->addYear(),
                            'resolution' => 0.1,
                            'accuracy' => 0.1,
                            'traceability' => 'Transcal Technologies LLP, Bengaluru',
                            'work_order_no' => $certificate['work_instruction_no'] ?? null,
                            'created_by' => Auth::id(),
                        ]
                    );

                    foreach ($temperatureData as $tIdx => $tRow) {
                        $ptNum = $tIdx + 1;
                        $specVal = isset($tRow['specified']) && is_numeric($tRow['specified']) ? (float)$tRow['specified'] : null;
                        $r1 = isset($tRow['r1']) && is_numeric($tRow['r1']) ? (float)$tRow['r1'] : (isset($tRow['observed']) && is_numeric($tRow['observed']) ? (float)$tRow['observed'] : null);
                        $r2 = isset($tRow['r2']) && is_numeric($tRow['r2']) ? (float)$tRow['r2'] : null;
                        $r3 = isset($tRow['r3']) && is_numeric($tRow['r3']) ? (float)$tRow['r3'] : null;
                        $obsArr = array_values(array_filter([$r1, $r2, $r3], fn($v) => $v !== null));
                        
                        if ($specVal !== null || !empty($obsArr)) {
                            $calc = TemperatureCalculationService::calculatePointUncertainty(
                                $obsArr,
                                [$specVal],
                                0.07,
                                0.1,
                                0.1
                            );

                            TemperatureTestData::updateOrCreate(
                                [
                                    'temperature_standard_id' => $tempStd->id,
                                    'point_number' => $ptNum,
                                ],
                                [
                                    'certificate_id' => $certRecord->id,
                                    'point_label' => "Calibration Point $ptNum",
                                    'observed_r1' => $r1,
                                    'observed_r2' => $r2,
                                    'observed_r3' => $r3,
                                    'specified_r1' => $specVal,
                                    'observed_mean' => $calc['observed_mean'],
                                    'uncertainty_delta' => $calc['uncertainty_delta'],
                                    'correction' => $calc['correction'],
                                    'true_value' => $calc['true_value'],
                                    'specified_mean' => $calc['specified_mean'],
                                    'type_a_std' => $calc['type_a_std'],
                                    'type_a_uuc' => $calc['type_a_uuc'],
                                    'std_certificate' => $calc['std_certificate'],
                                    'std_drift' => $calc['std_drift'],
                                    'uuc_resolution_unc' => $calc['uuc_resolution'],
                                    'std_resolution_unc' => $calc['std_resolution'],
                                    'chamber_homogeneity' => $calc['chamber_homogeneity'],
                                    'chamber_stability' => $calc['chamber_stability'],
                                    'combined_uncertainty' => $calc['combined_uncertainty'],
                                    'veff' => $calc['veff'],
                                    'coverage_factor_k' => $calc['coverage_factor_k'],
                                    'expanded_uncertainty' => $calc['expanded_uncertainty'],
                                    'error_of_uuc' => $calc['error_of_uuc'],
                                ]
                            );
                        }
                    }
                } catch (\Exception $e) {
                    \Log::warning('Temperature standard sync warning: ' . $e->getMessage());
                }
            }

            AuditLogger::log(
                'Created',
                'Certificates',
                "Generated Speed/Time/Temp/Length Certificate #{$certNumber} for " . ($companyName ?: 'Client'),
                [
                    'certificate_id' => $certRecord->id,
                    'certificate_number' => $certNumber,
                    'company_name' => $companyName,
                    'module_type' => 'Speed/Time/Temp/Length',
                    'status' => 'issued',
                ]
            );

            $previewUrl = route('speedtimetemplength.download-preview', ['filename' => $filename]) . '?inline=1';
            $downloadUrl = route('speedtimetemplength.download-preview', ['filename' => $filename]);

            return response()->json([
                'success' => true,
                'cert_id' => $certRecord->id,
                'cert_number' => $certNumber,
                'preview_url' => $previewUrl,
                'download_url' => $downloadUrl,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'PDF generation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download or stream PDF preview
     */
    public function downloadPreview(Request $request, $filename)
    {
        // Sanitize filename to prevent directory traversal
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
