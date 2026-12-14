<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calibration Certificate - {{ $certificate_number ?? '--' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 8mm 10mm 8mm 10mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 8.5px;
            line-height: 1.25;
            color: #111;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        .page {
            page-break-after: avoid;
            break-after: avoid;
            clear: both;
        }

        .page-content {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .header-table td {
            vertical-align: middle;
            padding: 0;
        }

        .logo-cell {
            width: 25%;
            text-align: left;
            vertical-align: middle;
        }

        .title-cell {
            width: 50%;
            text-align: center;
            vertical-align: middle;
        }

        .right-logo-cell {
            width: 25%;
            text-align: right;
            vertical-align: middle;
        }

        .main-title {
            font-size: 17px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .subtitle {
            font-size: 9px;
            font-weight: 600;
            color: #444;
            margin-top: 1px;
        }

        .logo-img {
            max-height: 50px;
            max-width: 125px;
            display: inline-block;
            vertical-align: middle;
        }

        .grid-table {
            width: 100%;
            border-collapse: collapse;
            border: 1.5px solid #000;
            margin-bottom: 4px;
        }

        .grid-table td {
            border: none;
            padding: 2px 4px;
            vertical-align: top;
        }

        .separator-row td {
            border-top: 1px solid #000 !important;
            padding: 0 !important;
            height: 1px;
        }

        .standard-details-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
            margin-top: 2px;
            margin-bottom: 2px;
        }

        .standard-details-table th,
        .standard-details-table td {
            border: 1px solid #000;
            padding: 2px 3px;
            text-align: left;
            font-size: 8px;
        }

        .standard-details-table th {
            background-color: #f8fafc;
            font-weight: bold;
        }

        .results-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
            margin-top: 2px;
            margin-bottom: 3px;
        }

        .results-table th,
        .results-table td {
            border: 1px solid #000;
            padding: 2px 3px;
            text-align: center;
            font-size: 8px;
        }

        .results-table th {
            background-color: #f8fafc;
            font-weight: bold;
        }

        .signature-section {
            width: 100%;
            margin-top: 6px;
            margin-bottom: 2px;
        }

        .signature-box {
            width: 48%;
            display: inline-block;
            vertical-align: top;
            font-size: 8px;
        }

        .signature-line {
            margin-top: 10px;
            border-top: 1px solid #000;
            width: 75%;
            margin-bottom: 2px;
        }

        .page-footer {
            margin-top: 3px;
            font-size: 8px;
            text-align: center;
            border-top: 1px dashed #ccc;
            padding-top: 2px;
            position: relative;
        }

        .remarks-list {
            padding-left: 12px;
            margin: 0;
        }

        .remarks-list li {
            margin-bottom: 1px;
            line-height: 1.2;
            font-size: 7.8px;
        }

        .end-cert {
            text-align: center;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-top: 4px;
            color: #333;
        }

        .watermark {
            position: fixed;
            top: 28%;
            left: 5%;
            right: 5%;
            width: 90%;
            text-align: center;
            z-index: -1000;
        }
        .watermark-img {
            width: 380px;
            max-width: 80%;
            height: auto;
            margin: 0 auto;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .page {
                page-break-after: avoid;
                break-after: avoid;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

@php
    $showWatermark = isset($show_watermark) ? filter_var($show_watermark, FILTER_VALIDATE_BOOLEAN) : (isset($include_watermark) ? filter_var($include_watermark, FILTER_VALIDATE_BOOLEAN) : false);

    $watermarkDataUri = null;
    if ($showWatermark) {
        if (!empty($watermark_base64)) {
            $watermarkDataUri = $watermark_base64;
        } else {
            $logoCandidate = null;
            if (file_exists(public_path('favicon.png'))) {
                $logoCandidate = public_path('favicon.png');
            } elseif (file_exists(public_path('assets/favicon.png'))) {
                $logoCandidate = public_path('assets/favicon.png');
            } elseif (file_exists(public_path('backend/assets/images/logo.png'))) {
                $logoCandidate = public_path('backend/assets/images/logo.png');
            }

            if ($logoCandidate) {
                if (function_exists('imagecreatefromstring')) {
                    $srcImg = @imagecreatefromstring(file_get_contents($logoCandidate));
                    if ($srcImg) {
                        $w = imagesx($srcImg);
                        $h = imagesy($srcImg);
                        $dstImg = imagecreatetruecolor($w, $h);
                        imagealphablending($dstImg, false);
                        imagesavealpha($dstImg, true);
                        $trans = imagecolorallocatealpha($dstImg, 255, 255, 255, 127);
                        imagefilledrectangle($dstImg, 0, 0, $w, $h, $trans);
                        $opacityFactor = 0.15;
                        for ($x = 0; $x < $w; $x++) {
                            for ($y = 0; $y < $h; $y++) {
                                $c = imagecolorat($srcImg, $x, $y);
                                $r = ($c >> 16) & 0xFF;
                                $g = ($c >> 8) & 0xFF;
                                $b = $c & 0xFF;
                                $a = ($c >> 24) & 0x7F;
                                $newA = 127 - (int)((127 - $a) * $opacityFactor);
                                if ($newA > 127) $newA = 127;
                                if ($newA < 0) $newA = 0;
                                imagesetpixel($dstImg, $x, $y, imagecolorallocatealpha($dstImg, $r, $g, $b, $newA));
                            }
                        }
                        imagedestroy($srcImg);
                        ob_start();
                        imagepng($dstImg);
                        $watermarkDataUri = 'data:image/png;base64,' . base64_encode(ob_get_clean());
                        imagedestroy($dstImg);
                    }
                }
                if (!$watermarkDataUri) {
                    $watermarkDataUri = 'data:image/png;base64,' . base64_encode(file_get_contents($logoCandidate));
                }
            }
        }
    }
@endphp

@if($showWatermark && !empty($watermarkDataUri))
<div class="watermark">
    <img src="{{ $watermarkDataUri }}" class="watermark-img" alt="Watermark">
</div>
@endif

@php
    $showLeft = isset($show_left_logo) ? filter_var($show_left_logo, FILTER_VALIDATE_BOOLEAN) : (isset($include_left_logo) ? filter_var($include_left_logo, FILTER_VALIDATE_BOOLEAN) : true);
    $showRight = isset($show_right_logo) ? filter_var($show_right_logo, FILTER_VALIDATE_BOOLEAN) : (isset($include_right_logo) ? filter_var($include_right_logo, FILTER_VALIDATE_BOOLEAN) : true);
    $showTitle = isset($show_header_title) ? filter_var($show_header_title, FILTER_VALIDATE_BOOLEAN) : (isset($include_header_title) ? filter_var($include_header_title, FILTER_VALIDATE_BOOLEAN) : true);
    $showCompanyAddress = isset($show_company_address) ? filter_var($show_company_address, FILTER_VALIDATE_BOOLEAN) : (isset($include_company_address) ? filter_var($include_company_address, FILTER_VALIDATE_BOOLEAN) : true);

    $certDateStr = !empty($certificate_date) ? \Carbon\Carbon::parse($certificate_date)->format('d F Y') : (!empty($calibration_date) ? \Carbon\Carbon::parse($calibration_date)->format('d F Y') : '--');
    $issueDateStr = !empty($issue_date) ? \Carbon\Carbon::parse($issue_date)->format('d-M-y') : '--';
    $dueDateStr = !empty($next_calibration_date) ? \Carbon\Carbon::parse($next_calibration_date)->format('d-M-y') : '--';
    $receiptDateStr = !empty($receipt_date) ? \Carbon\Carbon::parse($receipt_date)->format('d-M-y') : '--';
    $validUptoStr = !empty($standard_valid_upto) ? \Carbon\Carbon::parse($standard_valid_upto)->format('d-M-y') : '22-Oct-26';

    $rangeStr = $range_display ?? '0 to 90°';
    $lcStr = ($least_count ?? '0.01') . ' ' . ($least_count_unit ?? '°');
    $accStr = $accuracy ?? '± 0.05°';
@endphp

<div class="page">
    <div class="page-content">
        <!-- Header with Logos (Exactly like Balance PDF) -->
        <table class="header-table" width="100%">
            <tr>
                <td class="logo-cell" style="width:25%; text-align:left;">
                    @if($showLeft)
                        @if(!empty($logo_base64))
                            <img src="{{ $logo_base64 }}" class="logo-img" alt="Logo">
                        @elseif(file_exists(public_path('backend/assets/images/logo.png')))
                            <img src="{{ public_path('backend/assets/images/logo.png') }}" class="logo-img" alt="Logo">
                        @elseif(file_exists(public_path('favicon.png')))
                            <img src="{{ public_path('favicon.png') }}" class="logo-img" alt="Logo">
                        @elseif(file_exists(public_path('assets/dist/img/logo.png')))
                            <img src="{{ public_path('assets/dist/img/logo.png') }}" class="logo-img" alt="Logo">
                        @endif
                    @endif
                </td>
                <td class="title-cell" style="width:50%; text-align:center;">
                    @if($showTitle)
                        <h1 class="main-title">Calibration Certificate</h1>
                        <div class="subtitle">PEERLESS CALIBRATION SERVICES LTD.</div>
                    @endif
                </td>
                <td class="right-logo-cell" style="width:25%; text-align:right; vertical-align:middle;">
                    @if($showRight)
                        @if(!empty($right_logo_base64))
                            <img src="{{ $right_logo_base64 }}" class="logo-img" alt="Accreditation">
                        @elseif(file_exists(public_path('backend/assets/images/accreditation.png')))
                            <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img" alt="Accreditation">
                        @elseif(file_exists(public_path('OIP.png')))
                            <img src="{{ public_path('OIP.png') }}" class="logo-img" alt="Accreditation">
                        @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                            <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" alt="Accreditation">
                        @endif
                    @endif
                </td>
            </tr>
        </table>

        <!-- Main Outer Box Grid (Identical structure to Balance PDF) -->
        <table class="grid-table" width="100%">
            <tr><td colspan="2" style="text-align: right; font-size: 8px;">Page 1 of 1</td></tr>
            <tr>
                <td width="50%">
                    <strong>Certificate No:</strong> {{ $certificate_number ?? '--' }}<br>
                    <strong>Date of calibration:</strong> {{ $certDateStr }}
                </td>
                <td width="50%">
                    <strong>Date of Issue:</strong> {{ $issueDateStr }}<br>
                    <strong>Recom. Due Date:</strong> {{ $dueDateStr }}
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td width="50%" valign="top">
                    <strong>Customer Details</strong><br>
                    {{ $customer_name ?? 'Pacific Jeans Ltd.' }}
                    @if($showCompanyAddress && !empty($company_address))
                        <br>{{ $company_address }}
                    @endif
                </td>
                <td width="50%" valign="top">
                    <strong>Receipt No:</strong> {{ $receipt_no ?? 'PCSL-260904-1' }}<br>
                    <strong>Date of Receipt:</strong> {{ $receiptDateStr }}<br>
                    <strong>Calibrated at:</strong> {{ $calibrated_at ?? 'Inhouse' }}<br>
                    <strong>Condition On Receipt:</strong> {{ $condition_on_receipt ?? 'Satisfactory' }}<br>
                    <strong>Location:</strong> {{ $location ?? 'Mechanical Lab-3' }}
                    @if(!empty($challan_no))
                        <br><strong>Challan No &amp; Date:</strong> {{ $challan_no }}{{ !empty($challan_date) ? ' dt. ' . $challan_date : '' }}
                    @endif
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2"><strong>Details of Unit Under Calibration :</strong></td>
            </tr>
            <tr>
                <td colspan="2">
                    <table width="100%" style="border-collapse:collapse;">
                        <tr>
                            <td width="50%" style="vertical-align:top; padding:0;">
                                <strong>Description:</strong> {{ $equipment_description ?? 'Digital Angle Protractor' }}<br>
                                <strong>Make:</strong> {{ $make ?? 'INSIZE' }}<br>
                                <strong>Model No.:</strong> {{ $model_no ?? 'DXL360S' }}<br>
                                <strong>Range:</strong> {{ $rangeStr }}
                            </td>
                            <td width="50%" style="vertical-align:top; padding:0;">
                                <strong>Serial No.:</strong> {{ $serial_no ?? '36017AD6' }}<br>
                                <strong>Identification No.:</strong> {{ $identification_no ?? 'PCSL_DM_23' }}<br>
                                <strong>Least Count:</strong> {{ $lcStr }}<br>
                                <strong>Accuracy:</strong> {{ $accStr }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2"><strong>Details of Standard Used :</strong></td>
            </tr>
            <tr>
                <td colspan="2">
                    <table class="standard-details-table" width="100%">
                        <thead>
                            <tr>
                                <th width="32%">Name</th>
                                <th width="24%">Sr. No./Id. No.</th>
                                <th width="20%">Valid Upto</th>
                                <th width="24%">Traceable To</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $standard_name ?? 'Digital Bevel Protractor' }}</td>
                                <td>{{ $sr_id_no ?? '171965/PCSL_DM_06' }}</td>
                                <td>{{ $validUptoStr }}</td>
                                <td>{{ $traceability ?? 'Transcal Technologies LLP' }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div style="margin-top:4px;">
                        <strong>Work Instruction No.:</strong> {{ $work_instruction_no ?? 'DM-11' }}<br>
                        <strong>Ref. Standard No.:</strong> {{ $ref_standard_no ?? 'IS: 4239 :2023' }}
                    </div>
                    <div style="margin-top:4px; border-top:1px solid #000; padding-top:2px;">
                        <strong>Environmental Details:</strong> Temperature : {{ $ambient_temperature ?? '20.2' }}°C | Relative Humidity : {{ $ambient_humidity ?? '54.3' }}% RH
                    </div>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2"><strong>Calibration Results :</strong></td>
            </tr>
            <tr>
                <td colspan="2">
                    <table class="results-table" width="100%">
                        <thead>
                            <tr>
                                <th rowspan="2" width="12%">Parameter</th>
                                <th rowspan="2" width="15%">Nominal / Setting<br>(in Degree °)</th>
                                <th colspan="4" width="43%">UUC Readings (in Degree °)</th>
                                <th rowspan="2" width="15%">Error<br>(in Degree °)</th>
                                <th rowspan="2" width="15%">Expanded Uncertainty (±)<br>(in min)</th>
                            </tr>
                            <tr>
                                <th width="10%">R1</th>
                                <th width="10%">R2</th>
                                <th width="10%">R3</th>
                                <th width="13%">Average</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($points as $p)
                                <tr>
                                    <td>Angle</td>
                                    <td><strong>{{ number_format((float)($p['nominal'] ?? 0), 1) }}°</strong></td>
                                    <td>{{ number_format((float)($p['uuc_r1'] ?? 0), 2) }}</td>
                                    <td>{{ number_format((float)($p['uuc_r2'] ?? 0), 2) }}</td>
                                    <td>{{ number_format((float)($p['uuc_r3'] ?? 0), 2) }}</td>
                                    <td><strong>{{ number_format((float)($p['average'] ?? ($p['uuc_avg'] ?? 0)), 2) }}</strong></td>
                                    <td>{{ ($p['error'] ?? 0) >= 0 ? '+' : '' }}{{ number_format((float)($p['error'] ?? 0), 2) }}</td>
                                    <td><strong>{{ $p['expanded_unc_min_display'] ?? ($p['expanded_uncertainty_min'] ?? '2.4') }} min</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2"><strong>Remarks :</strong></td>
            </tr>
            <tr>
                <td colspan="2">
                    <ul class="remarks-list">
                        @if(!empty($remarks) && is_array($remarks))
                            @foreach($remarks as $rem)
                                <li>{{ $rem }}</li>
                            @endforeach
                        @elseif(!empty($remarks) && is_string($remarks))
                            @foreach(explode("\n", $remarks) as $rem)
                                @if(trim($rem))<li>{{ trim($rem) }}</li>@endif
                            @endforeach
                        @else
                            <li>1) Calibration results given are the average of 3 readings.</li>
                            <li>2) The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.</li>
                            <li>3) Certificate Valid date given based on Customer Request.</li>
                            <li>4) The results relate only to the items calibrated.</li>
                            <li>5) The Certificate Is Issued Subject To Conditions Stated Overleaf.</li>
                        @endif
                    </ul>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2"><strong>Certification Approval :</strong></td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="signature-section">
                        <div class="signature-box">
                            <div class="signature-line"></div>
                            Authorized Signatory: {{ $authorized_signatory ?? 'Afzal Hussain' }}<br>
                            Designation: {{ $authorized_designation ?? 'QM' }}
                        </div>
                        <div class="signature-box" style="float:right; text-align:right;">
                            <div class="signature-line" style="margin-left:auto;"></div>
                            Calibrated By: {{ $calibrated_by ?? 'Md. Tufajjal Miah' }}<br>
                            Designation: {{ $calibrated_designation ?? 'Sr. Calibration Engineer' }}
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Page Footer with Verification QR Code (Exact match to Balance PDF) -->
    <div class="page-footer">
        <table width="100%" style="border:none;">
            <tr>
                <td style="text-align:left; font-size:9px; color:#555; vertical-align:middle;">
                    This certificate shall not be reproduced except in full, without written approval of the laboratory.
                </td>
                <td style="text-align:right; vertical-align:middle; width:80px;">
                    @php
                        if (!isset($qrCodeBase64) || empty($qrCodeBase64)) {
                            $cDate1 = !empty($certificate_date) ? \Carbon\Carbon::parse($certificate_date)->format('d-M-Y') : date('d-M-Y');
                            $dDate1 = !empty($next_calibration_date) ? \Carbon\Carbon::parse($next_calibration_date)->format('d-M-Y') : date('d-M-Y', strtotime('+1 year'));
                            $qrData1 = "Certificate No: " . ($certificate_number ?? '--') . "\nDate of Calibration: " . $cDate1 . "\nRecom. Due Date: " . $dDate1;
                            $qrCodeSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(70)->margin(0)->generate($qrData1);
                            $qrCodeBase64 = base64_encode($qrCodeSvg);
                        }
                    @endphp
                    <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="70" height="70" alt="QR Code" style="display:block; float:right;">
                    <div style="font-size:7px; color:#666; text-align:center; clear:both; margin-top:2px;">Scan to verify</div>
                </td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>
