<?php

namespace App\Http\Controllers;

use App\Models\AngleStandard;
use App\Models\Company;
use App\Models\Order;
use App\Models\ReferenceStandard;
use App\Models\StandardCertificate;
use App\Models\Task;
use App\Services\AngleCalculationService;
use App\Services\AuditLogger;
use App\Services\CertificateNumberService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AngleCertificateController extends Controller
{
    /**
     * Display the Angle Calibration Certificate creation interface.
     */
    public function index(Request $request)
    {
        $companies = Company::orderBy('name')->get();

        // Fetch all active standards from Angle Standard module (/standards/angle)
        $standards = AngleStandard::where('is_active', true)
            ->with('angleDetails')
            ->orderBy('id')
            ->get();

        $tasks = Task::withoutCertificate()->with(['company', 'order'])->orderBy('id', 'desc')->get();
        $orders = Order::has('tasks')->withoutCertificate()->with('company')->orderBy('id', 'desc')->get();
        
        $references = ReferenceStandard::where('status', 'active')->orderBy('reference_standard')->get();
        $referenceStandards = $references;

        // Default test rows from Excel REPORT tab
        $defaultTestPoints = AngleCalculationService::getDefaultTestRanges();
        $processed = AngleCalculationService::processPoints($defaultTestPoints, 1.6, 1.0, 1.25);
        $calculatedPoints = $processed['points'];

        $defaultRemarks = [
            '1) Calibration results given are the average of 3 readings.',
            '2) The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.',
            '3) Certificate Valid date given based on Customer Request.',
            '4) The results relate only to the items calibrated.',
            '5) The Certificate Is Issued Subject To Conditions Stated Overleaf.',
        ];

        // Suggest next certificate number
        $suggestedCertNo = 'PCSL-' . date('ymd') . '-1-5';

        return view('certificates.angle.index', compact(
            'companies',
            'standards',
            'orders',
            'tasks',
            'references',
            'referenceStandards',
            'calculatedPoints',
            'defaultRemarks',
            'suggestedCertNo'
        ));
    }

    /**
     * Calculate Point Data (AJAX endpoint).
     */
    public function calculateRow(Request $request)
    {
        $nominal = (float)$request->input('nominal', 0.0);
        $r1 = (float)$request->input('uuc_r1', $nominal);
        $r2 = (float)$request->input('uuc_r2', $nominal);
        $r3 = (float)$request->input('uuc_r3', $nominal);
        $masterUnc = (float)$request->input('master_unc', 1.6000);
        $masterAcc = (float)$request->input('master_acc', 1.0000);
        $uucRes = (float)$request->input('uuc_res', 1.2500);

        $calc = AngleCalculationService::calculatePointUncertainty(
            $nominal,
            [$r1, $r2, $r3],
            $masterUnc,
            $masterAcc,
            $uucRes
        );

        return response()->json([
            'success' => true,
            'data' => $calc
        ]);
    }

    /**
     * Generate / Preview PDF.
     */
    public function previewPdf(Request $request)
    {
        return $this->processCertificate($request, false);
    }

    /**
     * Save Certificate directly to Database.
     */
    public function store(Request $request)
    {
        return $this->processCertificate($request, true);
    }

    /**
     * Internal processor for generating PDF and optionally saving certificate record.
     */
    private function processCertificate(Request $request, bool $isSavingToDb)
    {
        try {
            $data = $request->all();

            $certNumber = $request->input('certificate_number') ?: ('PCSL-' . date('ymd') . '-1-' . rand(1, 99));
            $companyId = $request->input('company_id');
            $company = $companyId ? Company::find($companyId) : null;
            $customerName = $company ? $company->name : ($request->input('customer_name') ?: 'Pacific Jeans Ltd.');
            $companyAddress = $request->input('company_address') ?: ($company ? ($company->full_address ?? $company->address) : 'Plot # 14-19, Sector # 05, CEPZ, Chattogram.');

            $orderId = $request->input('order_id');
            $taskId = $request->input('task_id');
            $receiptNo = $request->input('receipt_no') ?: 'PCSL-' . date('ymd') . '-1';

            // Sync with task / order if available
            if ($isSavingToDb && class_exists(CertificateNumberService::class)) {
                try {
                    CertificateNumberService::syncCertificateNumberToTaskAndOrder($certNumber, $receiptNo, $orderId, $taskId);
                } catch (\Exception $e) {
                    \Log::warning('Sync Certificate Number failed: ' . $e->getMessage());
                }
            }

            // Process calibration test points
            $pointsRaw = $request->input('points', []);
            if (is_string($pointsRaw)) {
                $pointsRaw = json_decode($pointsRaw, true) ?: [];
            }

            if (empty($pointsRaw)) {
                $pointsRaw = AngleCalculationService::getDefaultTestRanges();
            }

            $masterUnc = (float)$request->input('master_unc', 1.6);
            $masterAcc = (float)$request->input('master_acc', 1.0);
            $uucRes = (float)$request->input('uuc_res', 1.25);

            $processed = AngleCalculationService::processPoints($pointsRaw, $masterUnc, $masterAcc, $uucRes);
            $points = $processed['points'];

            // Master Standard Used info
            $angleStandardId = $request->input('angle_standard_id');
            $standardName = $request->input('standard_name', 'Digital Bevel Protractor');
            $srIdNo = $request->input('sr_id_no', '171965/PCSL_DM_06');
            $validUpto = $request->input('standard_valid_upto', '2026-10-22');
            $traceability = $request->input('traceability', 'Transcal Technologies LLP');

            if ($angleStandardId && $stdObj = AngleStandard::find($angleStandardId)) {
                $standardName = $stdObj->name;
                $srIdNo = ($stdObj->serial_no ? $stdObj->serial_no . ' / ' : '') . $stdObj->sr_id_no;
                $validUpto = $stdObj->valid_upto ? $stdObj->valid_upto->format('Y-m-d') : $validUpto;
                $traceability = $stdObj->traceability ?: $traceability;
            }

            // QR Code Generation
            $qrCodeBase64 = null;
            try {
                $calibDate = $request->input('certificate_date') ?: ($request->input('calibration_date') ?: date('Y-m-d'));
                $qrString = "Cert: {$certNumber}\nEq: " . ($request->input('equipment_description') ?: 'Digital Angle Protractor') . "\nDate: " . $calibDate . "\nCust: {$customerName}";
                $qrCodeSvg = QrCode::format('svg')->size(90)->margin(0)->generate($qrString);
                $qrCodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrCodeSvg);
            } catch (\Exception $e) {
                \Log::warning('QR code generation warning: ' . $e->getMessage());
            }

            // Logo Base64
            $logoBase64 = null;
            if (file_exists(public_path('favicon.png'))) {
                $logoData = file_get_contents(public_path('favicon.png'));
                $logoBase64 = 'data:image/png;base64,' . base64_encode($logoData);
            } elseif (file_exists(public_path('images/logo.png'))) {
                $logoData = file_get_contents(public_path('images/logo.png'));
                $logoBase64 = 'data:image/png;base64,' . base64_encode($logoData);
            }

            $rightLogoBase64 = null;
            if (file_exists(public_path('OIP.png'))) {
                $rLogoData = file_get_contents(public_path('OIP.png'));
                $rightLogoBase64 = 'data:image/png;base64,' . base64_encode($rLogoData);
            }

            // Process remarks
            $remarks = $request->input('remarks', []);
            if (empty($remarks) || !is_array($remarks)) {
                $remarksList = [];
                for ($i = 1; $i <= 50; $i++) {
                    $rText = $request->input("remark_{$i}");
                    if ($rText !== null && trim($rText) !== '') {
                        $remarksList[] = trim($rText);
                    }
                }
                if (!empty($remarksList)) {
                    $remarks = $remarksList;
                } elseif (is_string($remarks) && !empty($remarks)) {
                    $remarks = array_filter(array_map('trim', explode("\n", $remarks)));
                }
            }

            // Process notes
            $notes = $request->input('notes', '');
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

            $includeLeftLogo = $request->has('include_left_logo') ? filter_var($request->input('include_left_logo'), FILTER_VALIDATE_BOOLEAN) : true;
            $includeRightLogo = $request->has('include_right_logo') ? filter_var($request->input('include_right_logo'), FILTER_VALIDATE_BOOLEAN) : true;
            $includeHeaderTitle = $request->has('include_header_title') ? filter_var($request->input('include_header_title'), FILTER_VALIDATE_BOOLEAN) : true;
            $includeWatermark = $request->has('include_watermark') ? filter_var($request->input('include_watermark'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_watermark') ? filter_var($request->input('show_watermark'), FILTER_VALIDATE_BOOLEAN) : false);
            $includeCompanyAddress = $request->has('include_company_address') ? filter_var($request->input('include_company_address'), FILTER_VALIDATE_BOOLEAN) : ($request->has('show_company_address') ? filter_var($request->input('show_company_address'), FILTER_VALIDATE_BOOLEAN) : true);

            $calibDate = $request->input('certificate_date') ?: ($request->input('calibration_date') ?: date('Y-m-d'));
            $issueDate = $request->input('issue_date') ?: date('Y-m-d');
            $nextDueDate = $request->input('next_calibration_date') ?: Carbon::now()->addYear()->format('Y-m-d');

            $pdfPayload = [
                'certificate_number' => $certNumber,
                'certificate_date' => $calibDate,
                'calibration_date' => $calibDate,
                'issue_date' => $issueDate,
                'next_calibration_date' => $nextDueDate,
                'receipt_no' => $receiptNo,
                'receipt_date' => $request->input('receipt_date') ?: date('Y-m-d'),
                'challan_no' => $request->input('challan_no') ?: 'PCSL/CH/001',
                'challan_date' => $request->input('challan_date') ?: date('d-M-y', strtotime('-1 day')),
                'calibrated_at' => $request->input('calibrated_at') ?: 'Inhouse',
                'condition_on_receipt' => $request->input('condition_on_receipt') ?: 'Satisfactory',
                'location' => $request->input('location') ?: 'Mechanical Lab-3',
                'customer_name' => $customerName,
                'company_address' => $companyAddress,
                'equipment_description' => $request->input('equipment_description') ?: 'Digital Angle Protractor',
                'make' => $request->input('make') ?: 'INSIZE',
                'model_no' => $request->input('model_no') ?: 'DXL360S',
                'serial_no' => $request->input('serial_no') ?: '36017AD6',
                'identification_no' => $request->input('identification_no') ?: 'PCSL_DM_23',
                'range_display' => $request->input('range_display') ?: '0 to 90°',
                'least_count' => $request->input('least_count') ?: '0.01',
                'least_count_unit' => $request->input('least_count_unit') ?: '°',
                'accuracy' => $request->input('accuracy') ?: '± 0.05°',
                'standard_name' => $standardName,
                'sr_id_no' => $srIdNo,
                'standard_valid_upto' => $validUpto,
                'traceability' => $traceability,
                'work_instruction_no' => $request->input('work_instruction_no') ?: ($request->input('work_instruction_no_1') ?: 'DM-11'),
                'ref_standard_no' => $request->input('ref_standard_no') ?: ($request->input('reference_standard_1_text') ?: 'IS: 4239 :2023'),
                'ambient_temperature' => $request->input('ambient_temperature') ?: '20.2',
                'ambient_humidity' => $request->input('ambient_humidity') ?: '54.3',
                'points' => $points,
                'remarks' => $remarks,
                'calibrated_by' => $request->input('calibrated_by') ?: 'Md. Tufajjal Miah',
                'calibrated_designation' => $request->input('calibrated_designation') ?: 'Sr. Calibration Engineer',
                'authorized_signatory' => $request->input('authorized_signatory') ?: 'Afzal Hussain',
                'authorized_designation' => $request->input('authorized_designation') ?: 'QM',
                'laboratory_incharge' => $request->input('laboratory_incharge') ?: '',
                'include_left_logo' => $includeLeftLogo,
                'include_right_logo' => $includeRightLogo,
                'include_header_title' => $includeHeaderTitle,
                'include_watermark' => $includeWatermark,
                'include_company_address' => $includeCompanyAddress,
                'show_left_logo' => $includeLeftLogo,
                'show_right_logo' => $includeRightLogo,
                'show_header_title' => $includeHeaderTitle,
                'show_watermark' => $includeWatermark,
                'show_company_address' => $includeCompanyAddress,
                'logo_base64' => $includeLeftLogo ? $logoBase64 : null,
                'right_logo_base64' => $includeRightLogo ? $rightLogoBase64 : null,
                'qr_code_base64' => $qrCodeBase64,
            ];

            $pdf = Pdf::loadView('certificates.angle.pdf_template', $pdfPayload);
            $pdf->setPaper('A4', 'portrait');

            $cleanCertNo = preg_replace('/[^A-Za-z0-9_\-]/', '_', $certNumber);

            if (!$isSavingToDb) {
                // Ensure previews directory exists on public disk
                Storage::disk('public')->makeDirectory('previews');

                // Generate preview file
                $filename = 'preview_angle_' . $cleanCertNo . '_' . time() . '.pdf';
                $previewPath = 'previews/' . $filename;
                Storage::disk('public')->put($previewPath, $pdf->output());

                $previewUrl = route('angle.download-preview', [
                    'filename' => $filename,
                    'inline' => 1,
                ]);
                $downloadUrl = route('angle.download-preview', [
                    'filename' => $filename,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Angle Calibration Certificate preview generated successfully.',
                    'filename' => $filename,
                    'cert_number' => $certNumber,
                    'preview_url' => $previewUrl,
                    'download_url' => $downloadUrl,
                    'view_url' => $previewUrl,
                ]);
            }

            // Ensure certificates directory exists on public disk
            Storage::disk('public')->makeDirectory('certificates');

            // Save to DB
            $pdfFilename = 'angle_cert_' . $cleanCertNo . '_' . time() . '.pdf';
            $storagePath = 'certificates/' . $pdfFilename;
            Storage::disk('public')->put($storagePath, $pdf->output());

            $certificate = StandardCertificate::create([
                'order_id' => $orderId,
                'certificate_number' => $certNumber,
                'certificate_date' => $pdfPayload['certificate_date'],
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
                'least_count' => (float)$pdfPayload['least_count'],
                'least_count_unit' => $pdfPayload['least_count_unit'],
                'make' => $pdfPayload['make'],
                'model_no' => $pdfPayload['model_no'],
                'serial_no' => $pdfPayload['serial_no'],
                'identification_no' => $pdfPayload['identification_no'],
                'sr_id_no' => $srIdNo,
                'traceability' => $traceability,
                'standard_valid_upto' => $validUpto,
                'work_instruction_no' => $pdfPayload['work_instruction_no'],
                'ref_standard_no' => $pdfPayload['ref_standard_no'],
                'ambient_temperature' => (float)$pdfPayload['ambient_temperature'],
                'ambient_humidity' => (float)$pdfPayload['ambient_humidity'],
                'authorized_signatory' => $pdfPayload['authorized_signatory'],
                'authorized_designation' => $pdfPayload['authorized_designation'],
                'calibrated_by' => $pdfPayload['calibrated_by'],
                'calibrated_designation' => $pdfPayload['calibrated_designation'],
                'laboratory_incharge' => $pdfPayload['laboratory_incharge'],
                'remarks' => is_array($remarks) ? implode("\n", $remarks) : $remarks,
                'notes' => $notes,
                'status' => 'issued',
                'pdf_path' => 'certificates/' . $pdfFilename,
                'original_filename' => $pdfFilename,
            ]);

            if (class_exists(AuditLogger::class)) {
                AuditLogger::log(
                    'Created',
                    'Certificates',
                    "Generated Angle Calibration Certificate {$certNumber} for {$customerName}",
                    [
                        'certificate_id' => $certificate->id,
                        'certificate_number' => $certNumber,
                        'customer' => $customerName,
                        'module_type' => 'Angle Protractor'
                    ]
                );
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Angle Certificate {$certNumber} created and saved successfully!",
                    'certificate_id' => $certificate->id,
                    'cert_number' => $certNumber,
                    'redirect_url' => route('certificates.show', $certificate->id),
                    'download_url' => route('certificates.download', $certificate->id),
                ]);
            }

            return redirect()->route('certificates.show', $certificate->id)
                ->with('success', "Angle Certificate {$certNumber} generated successfully!");

        } catch (\Exception $e) {
            \Log::error('Angle Certificate generation failed: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to generate certificate: ' . $e->getMessage(),
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to generate certificate: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Download or stream inline preview PDF.
     */
    public function downloadPreview(Request $request, $filename)
    {
        $filename = basename($filename);
        $filePath = null;

        if (Storage::disk('public')->exists('previews/' . $filename)) {
            $filePath = 'previews/' . $filename;
        } elseif (Storage::disk('public')->exists('certificates/' . $filename)) {
            $filePath = 'certificates/' . $filename;
        } elseif (Storage::exists('public/previews/' . $filename)) {
            $filePath = 'previews/' . $filename;
        } else {
            abort(404, 'Preview file has expired or was not found.');
        }

        $fullPath = Storage::disk('public')->path($filePath);
        $disposition = $request->query('inline') ? 'inline' : 'attachment';
        $downloadName = str_replace('preview_', 'certificate_', $filename);

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $downloadName . '"',
        ]);
    }
}
