<?php

namespace App\Http\Controllers;

use App\Models\BalanceStandard;
use App\Models\Company;
use App\Models\LengthStandard;
use App\Models\PressureStandard;
use App\Models\ReferenceStandard;
use App\Models\SpeedStandard;
use App\Models\SpeedTestData;
use App\Models\StandardCertificate;
use App\Models\TemperatureStandard;
use App\Models\TemperatureTestData;
use App\Models\TimeStandard;
use App\Models\TimeTestData;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Services\AuditLogger;

class PressureTimeLenght extends Controller
{
    public function index()
    {
        $companies = Company::orderBy('name')->get();

        // Get reference standards
        $references = ReferenceStandard::where('status', 'active')
            ->orderBy('reference_standard')
            ->get();

        // Standards by parameter
        $timeStandards = TimeStandard::where('is_active', true)->orderBy('name')->get();
        $speedStandards = SpeedStandard::where('is_active', true)->orderBy('name')->get();
        $temperatureStandards = TemperatureStandard::where('is_active', true)->orderBy('name')->get();
        $lengthStandards = LengthStandard::where('is_active', true)->orderBy('name')->get();
        $pressureStandards = PressureStandard::where('is_active', true)
            ->with(['testData' => function($q) {
                $q->whereNotNull('expanded_uncertainty')->orderBy('point_number');
            }])
            ->orderBy('name')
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

        $tasks = \App\Models\Task::withoutCertificate()->with(['company', 'order'])->orderBy('id', 'desc')->get();
        $orders = \App\Models\Order::has('tasks')->withoutCertificate()->with('company')->orderBy('id', 'desc')->get();

        return view('certificates.pressuretemplength.index', compact(
            'companies',
            'weightSets',
            'srIdNos',
            'references',
            'orders',
            'tasks',
            'timeStandards',
            'speedStandards',
            'temperatureStandards',
            'lengthStandards',
            'pressureStandards'
        ));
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

            // Extract selected parameters
            $selectedParameters = $request->input('selected_parameters', []);
            if (is_string($selectedParameters)) {
                $selectedParameters = json_decode($selectedParameters, true) ?: [];
            }
            if (empty($selectedParameters)) {
                foreach (['speed', 'time', 'temperature', 'volume', 'pressure'] as $p) {
                    if ($request->has("param_selected_$p") || $request->input("param_$p") == '1') {
                        $selectedParameters[] = $p;
                    }
                }
            }
            if (empty($selectedParameters)) {
                $selectedParameters = ['speed', 'time', 'temperature', 'volume', 'pressure'];
            }

            $includeSpeed = in_array('speed', $selectedParameters);
            $includeTime = in_array('time', $selectedParameters);
            $includeTemp = in_array('temperature', $selectedParameters);
            $includeVol = in_array('volume', $selectedParameters);
            $includePressure = in_array('pressure', $selectedParameters);

            // Certificate Number & Receipt Number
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

            // Reference Standards & Work Instructions
            $refStd = $request->input('reference_standard');
            if (!$refStd) {
                $refList = [];
                for ($i = 1; $i <= 3; $i++) {
                    $rId = $request->input("reference_standard_$i");
                    if ($rId) {
                        $refObj = ReferenceStandard::find($rId);
                        if ($refObj) $refList[] = $refObj->reference_standard;
                    }
                }
                $refStd = !empty($refList) ? implode(' / ', $refList) : ($request->input('reference_standard_1') ?: '-');
            }

            $wiNo = $request->input('work_instruction_no');
            if (!$wiNo) {
                $wiList = [];
                for ($i = 1; $i <= 3; $i++) {
                    $wVal = $request->input("work_instruction_no_$i");
                    if ($wVal && trim($wVal)) $wiList[] = trim($wVal);
                }
                $wiNo = !empty($wiList) ? implode(' / ', array_unique($wiList)) : ($request->input('work_instruction_no_1') ?: 'WI-PS-03 DM-10 ET-03');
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
                'location' => $request->input('location', 'Physical Lab'),
                'equipment_description' => $request->input('equipment_description', 'Bursting Strength Tester'),
                'make' => $request->input('make', 'James Heal / Custom'),
                'range' => $request->input('range', 'As per Report'),
                'range_min' => $request->input('range_min', 0),
                'range_min_unit' => $request->input('range_min_unit', 'kPa'),
                'range_max' => $request->input('range_max', 1000),
                'range_max_unit' => $request->input('range_max_unit', 'kPa'),
                'model_no' => $request->input('model_no', '142TRUBURST 3 DC'),
                'least_count' => $request->input('least_count', 'As per Report'),
                'least_count_unit' => $request->input('least_count_unit', ''),
                'serial_no' => $request->input('serial_no', '--'),
                'equipment_class' => $request->input('equipment_class', 'As Below'),
                'identification_no' => $request->input('identification_no', '--'),
                'work_instruction_no' => $wiNo,
                'reference_standard' => $refStd,
                'ambient_temperature' => $request->input('ambient_temperature', '25.0'),
                'ambient_humidity' => $request->input('ambient_humidity', '50.0'),
                'authorized_signatory' => $request->input('authorized_signatory', 'Afzal Hussain'),
                'authorized_designation' => $request->input('authorized_designation', 'QM'),
                'calibrated_by' => $request->input('calibrated_by', 'Md. Tufajjal Miah'),
                'calibrated_designation' => $request->input('calibrated_designation', 'Sr. Calibration Engineer'),
                'laboratory_incharge' => $request->input('laboratory_incharge', ''),
            ];

            // Parse arrays passed as JSON strings or arrays
            $standardInstruments = $request->input('standard_instruments', []);
            if (is_string($standardInstruments)) {
                $standardInstruments = json_decode($standardInstruments, true) ?: [];
            }

            $remarks = $request->input('remarks', []);
            if (is_string($remarks)) {
                $remarks = json_decode($remarks, true) ?: [];
            }

            $notes = $request->input('notes', []);
            if (is_string($notes)) {
                $notes = json_decode($notes, true) ?: [];
            }
            if (empty($notes)) {
                for ($i = 1; $i <= 50; $i++) {
                    $nVal = $request->input("note_$i");
                    if ($nVal && trim($nVal)) $notes[] = trim($nVal);
                }
            }

            // Extract parameter data
            $speedData = $includeSpeed ? $this->parseArray($request->input('speed_data', [])) : [];
            $timeData = $includeTime ? $this->parseArray($request->input('time_data', [])) : [];
            $temperatureData = $includeTemp ? $this->parseArray($request->input('temperature_data', [])) : [];
            $volumeData = $includeVol ? $this->parseArray($request->input('volume_data', [])) : [];
            $pressureData = $includePressure ? $this->parseArray($request->input('pressure_data', [])) : [];
            $pressureUnit = $request->input('pressure_unit', 'bar');

            // Generate QR code data
            $cDate = !empty($certificate['calibration_date']) ? Carbon::parse($certificate['calibration_date'])->format('d-M-Y') : '--';
            $dDate = !empty($certificate['next_calibration_date']) ? Carbon::parse($certificate['next_calibration_date'])->format('d-M-Y') : '--';
            $qrText = "Certificate No: " . $certNumber . "\nDate of Calibration: " . $cDate . "\nRecom. Due Date: " . $dDate;
            $qrCodeBase64 = base64_encode(QrCode::format('svg')->size(70)->generate($qrText));

            // Logo permissions
            $showLeftLogo = $request->has('include_left_logo') ? filter_var($request->input('include_left_logo'), FILTER_VALIDATE_BOOLEAN) : true;
            $showRightLogo = $request->has('include_right_logo') ? filter_var($request->input('include_right_logo'), FILTER_VALIDATE_BOOLEAN) : true;
            $showHeaderTitle = $request->has('include_header_title') ? filter_var($request->input('include_header_title'), FILTER_VALIDATE_BOOLEAN) : true;
            $showWatermark = $request->has('include_watermark') ? filter_var($request->input('include_watermark'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_watermark') ? filter_var($request->input('show_watermark'), FILTER_VALIDATE_BOOLEAN) : false);
            $showCompanyAddress = $request->has('include_company_address') ? filter_var($request->input('include_company_address'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_company_address') ? filter_var($request->input('show_company_address'), FILTER_VALIDATE_BOOLEAN) : true);

            $pdfData = [
                'certificate' => $certificate,
                'standard_instruments' => $standardInstruments,
                'remarks' => $remarks,
                'notes' => $notes,
                'selected_parameters' => $selectedParameters,
                'speed_data' => $speedData,
                'time_data' => $timeData,
                'temperature_data' => $temperatureData,
                'volume_data' => $volumeData,
                'pressure_data' => $pressureData,
                'pressure_unit' => $pressureUnit,
                'has_speed' => !empty($speedData),
                'has_time' => !empty($timeData),
                'has_temp' => !empty($temperatureData),
                'has_vol' => !empty($volumeData),
                'has_pressure' => !empty($pressureData),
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

            // Render PDF via DomPDF
            $pdf = Pdf::loadView('certificates.pressuretemplength.pdf_template', $pdfData)
                ->setPaper('a4', 'portrait')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true);

            // Save PDF to storage
            $directory = storage_path('app/public/certificates');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $safeCertNumber = preg_replace('/[^A-Za-z0-9_\-]/', '_', $certNumber);
            $filename = 'speedtimetempvolpress_' . $safeCertNumber . '_' . time() . '.pdf';
            $fullPath = $directory . '/' . $filename;
            $pdf->save($fullPath);

            $companyId = $request->input('company_id');
            if (!$companyId && $companyName) {
                $comp = Company::where('name', $companyName)->first();
                if ($comp) $companyId = $comp->id;
            }
            if (!$companyId) {
                $firstComp = Company::first();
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
                    'company_address' => $companyAddress,
                    'receipt_no' => $certificate['receipt_no'],
                    'receipt_date' => $recDate,
                    'calibrated_at' => $certificate['calibrated_at'],
                    'condition_on_receipt' => $certificate['condition_on_receipt'],
                    'location' => $certificate['location'],
                    'equipment_description' => $certificate['equipment_description'],
                    'range_min' => $rMin,
                    'range_max' => $rMax,
                    'least_count' => $lcVal,
                    'least_count_unit' => $certificate['least_count_unit'] ?: 'kPa',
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

            AuditLogger::log(
                'Created',
                'Certificates',
                "Generated Speed-Time-Temp-Vol-Pressure Certificate #{$certNumber} for " . ($companyName ?: 'Client'),
                [
                    'certificate_id' => $certRecord->id,
                    'certificate_number' => $certNumber,
                    'company_name' => $companyName,
                    'module_type' => 'Speed-Time-Temp-Vol-Pressure',
                    'status' => 'issued',
                ]
            );

            $previewUrl = route('pressuretimelength.download-preview', ['filename' => $filename]) . '?inline=1';
            $downloadUrl = route('pressuretimelength.download-preview', ['filename' => $filename]);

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
