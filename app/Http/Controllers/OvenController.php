<?php

namespace App\Http\Controllers;

use App\Models\BalanceStandard;
use App\Models\Company;
use App\Models\ReferenceStandard;
use App\Models\StandardCertificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Services\AuditLogger;

class OvenController extends Controller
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

        // Get distinct SR ID numbers for dropdown
        $srIdNos = BalanceStandard::where('is_active', true)
            ->whereNotNull('sr_id_no')
            ->select('sr_id_no')
            ->distinct()
            ->get();
        $tasks = \App\Models\Task::withoutCertificate()->with(['company', 'order'])->orderBy('id', 'desc')->get();
        $orders = \App\Models\Order::has('tasks')->withoutCertificate()->with('company')->orderBy('id', 'desc')->get();

        return view('certificates.oven.index', compact('companies', 'weightSets', 'srIdNos', 'references', 'orders', 'tasks'));
    }

    public function incubator()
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

        // Get distinct SR ID numbers for dropdown
        $srIdNos = BalanceStandard::where('is_active', true)
            ->whereNotNull('sr_id_no')
            ->select('sr_id_no')
            ->distinct()
            ->get();

        $tasks = \App\Models\Task::withoutCertificate()->with(['company', 'order'])->orderBy('id', 'desc')->get();
        $orders = \App\Models\Order::has('tasks')->withoutCertificate()->with('company')->orderBy('id', 'desc')->get();

        return view('certificates.incubator.index', compact('companies', 'weightSets', 'srIdNos', 'references', 'orders', 'tasks'));
    }

    /**
     * Generate PDF Preview from Form submission and save certificate to database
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
            $companyId = $request->input('company_id');

            if (!$companyName && $companyId) {
                $company = Company::find($companyId);
                if ($company) {
                    $companyName = $company->name;
                    $companyAddress = $companyAddress ?: $company->address;
                }
            } elseif (!$companyId && $companyName) {
                $company = Company::where('name', $companyName)->first();
                if ($company) {
                    $companyId = $company->id;
                }
            }

            if (!$companyId) {
                $firstCompany = Company::first();
                $companyId = $firstCompany ? $firstCompany->id : 1;
            }

            $eqDesc = $request->input('equipment_description', 'Oven');
            $isIncubator = str_contains(strtolower($eqDesc), 'incubator') || $request->input('certificate_type') === 'incubator' || $request->has('temp_data');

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
                'condition_on_receipt' => $request->input('condition_on_receipt', 'Satisfactory'),
                'location' => $request->input('location', 'Lab'),
                'equipment_description' => $eqDesc,
                'make' => $request->input('make', $isIncubator ? 'Memmert' : 'Binder'),
                'range_min' => $request->input('range_min', 0),
                'range_min_unit' => $request->input('range_min_unit', '°C'),
                'range_max' => $request->input('range_max', $isIncubator ? 100 : 300),
                'range_max_unit' => $request->input('range_max_unit', '°C'),
                'model_no' => $request->input('model_no', $isIncubator ? 'IN 55' : 'ED 56'),
                'least_count' => $request->input('least_count', '0.1'),
                'least_count_unit' => $request->input('least_count_unit', '°C'),
                'serial_no' => $request->input('serial_no', '--'),
                'equipment_class' => $request->input('equipment_class', '--'),
                'identification_no' => $request->input('identification_no', '--'),
                'work_instruction_no' => $request->input('work_instruction_no', $request->input('work_instruction_no_1', 'TP-08')),
                'reference_standard' => $request->input('reference_standard', 'DKD-R 5-7'),
                'ambient_temperature' => $request->input('ambient_temperature', '25.4'),
                'ambient_humidity' => $request->input('ambient_humidity', '65.3'),
                'authorized_signatory' => $request->input('authorized_signatory', 'Afzal Hussain'),
                'authorized_designation' => $request->input('authorized_designation', 'QM'),
                'calibrated_by' => $request->input('calibrated_by', 'Mujammil Hossen'),
                'calibrated_designation' => $request->input('calibrated_designation', 'Asst. Technical Manager'),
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

            if ($isIncubator) {
                $tempData = $request->input('temp_data', []);
                if (is_string($tempData)) {
                    $tempData = json_decode($tempData, true) ?: [];
                }
                $timeData = $request->input('time_data', []);
                if (is_string($timeData)) {
                    $timeData = json_decode($timeData, true) ?: [];
                }
                $pdfData['temp_data'] = $tempData;
                $pdfData['time_data'] = $timeData;
                $viewName = 'certificates.incubator.pdf_template';
            } else {
                $ovenData = $request->input('oven_data', []);
                if (is_string($ovenData)) {
                    $ovenData = json_decode($ovenData, true) ?: [];
                }
                $pdfData['oven_data'] = $ovenData;
                $viewName = 'certificates.oven.pdf_template';
            }

            // Render PDF via DomPDF
            $pdf = Pdf::loadView($viewName, $pdfData)
                ->setPaper('a4', 'portrait')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true);

            // Save PDF to storage
            $directory = storage_path('app/public/certificates');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $prefixName = $isIncubator ? 'incubator_' : 'oven_';
            $safeCertNumber = preg_replace('/[^A-Za-z0-9_\-]/', '_', $certNumber);
            $filename = $prefixName . $safeCertNumber . '_' . time() . '.pdf';
            $fullPath = $directory . '/' . $filename;
            $pdf->save($fullPath);

            $relativePdfPath = 'certificates/' . $filename;

            // Robust numeric conversion for decimal columns
            $lcVal = is_numeric($certificate['least_count']) ? (float)$certificate['least_count'] : null;
            $rMin = is_numeric($certificate['range_min']) ? (float)$certificate['range_min'] : null;
            $rMax = is_numeric($certificate['range_max']) ? (float)$certificate['range_max'] : null;
            $ambTemp = is_numeric($certificate['ambient_temperature']) ? (float)$certificate['ambient_temperature'] : null;
            $ambHum = is_numeric($certificate['ambient_humidity']) ? (float)$certificate['ambient_humidity'] : null;

            $calDate = !empty($certificate['calibration_date']) && strtotime($certificate['calibration_date']) ? date('Y-m-d', strtotime($certificate['calibration_date'])) : date('Y-m-d');
            $issDate = !empty($certificate['issue_date']) && strtotime($certificate['issue_date']) ? date('Y-m-d', strtotime($certificate['issue_date'])) : date('Y-m-d');
            $nextDate = !empty($certificate['next_calibration_date']) && strtotime($certificate['next_calibration_date']) ? date('Y-m-d', strtotime($certificate['next_calibration_date'])) : date('Y-m-d', strtotime('+1 year'));
            $recDate = !empty($certificate['receipt_date']) && strtotime($certificate['receipt_date']) ? date('Y-m-d', strtotime($certificate['receipt_date'])) : null;

            // Save or Update in standard_certificates table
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
                    'least_count_unit' => $certificate['least_count_unit'] ?: '°C',
                    'make' => $certificate['make'],
                    'model_no' => $certificate['model_no'],
                    'serial_no' => $certificate['serial_no'],
                    'identification_no' => $certificate['identification_no'],
                    'equipment_class' => $certificate['equipment_class'],
                    'sr_id_no' => !empty($standardInstruments) ? implode(', ', array_filter(array_column($standardInstruments, 'sr_id'))) : 'PCSL_TH_18',
                    'traceability' => !empty($standardInstruments) ? implode(', ', array_filter(array_column($standardInstruments, 'traceability'))) : 'Transcal Technologies LLP, Bengaluru',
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
                    'pdf_path' => $relativePdfPath,
                    'original_filename' => $filename,
                ]
            );

            \App\Services\CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $certificate['receipt_no'], $request->input('order_id'), $request->input('task_id'));

            $certType = (strpos(strtolower($certificate['equipment_description']), 'incubator') !== false) ? 'Incubator' : 'Oven';
            AuditLogger::log(
                'Created',
                'Certificates',
                "Generated {$certType} Calibration Certificate #{$certNumber} for " . ($companyName ?: 'Client'),
                [
                    'certificate_id' => $certRecord->id,
                    'certificate_number' => $certNumber,
                    'company_name' => $companyName,
                    'module_type' => $certType,
                    'status' => 'issued',
                ]
            );

            $previewUrl = route('certificates.download', ['id' => $certRecord->id]) . '?inline=1';
            $downloadUrl = route('certificates.download', ['id' => $certRecord->id]);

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
