<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calibration Certificate - {{ $certificate->certificate_number ?? '--' }}</title>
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
        /* Force page breaks */
        .page {
            page-break-after: always;
            break-after: page;
            clear: both;
        }
        .page:last-child {
            page-break-after: avoid;
            break-after: avoid;
        }
        /* Ensure content doesn't break inside */
        .page-content {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3px;
        }
        .header-table td {
            vertical-align: middle;
            padding: 0;
        }
        .logo-cell {
            width: 25%;
            text-align: left;
        }
        .title-cell {
            width: 50%;
            text-align: center;
        }
        .right-logo-cell {
            width: 25%;
            text-align: right;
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
        .title {
            font-size: 16px;
            font-weight: 800;
            color: #000;
            text-transform: uppercase;
        }
        .logo-img {
            max-height: 60px;
            max-width: 140px;
            display: block;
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
        .label {
            font-weight: 700;
            width: 34%;
            white-space: nowrap;
            font-size: 8.5px;
            color: #222;
        }
        .colon-cell {
            width: 3%;
            text-align: center;
            font-weight: 700;
            font-size: 8.5px;
        }
        .value-cell {
            font-weight: normal;
            font-size: 8.5px;
            color: #000;
        }
        .subheading {
            font-weight: 800;
            font-size: 8.5px;
            color: #000;
            text-decoration: underline;
            display: inline-block;
            margin-bottom: 2px;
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
        .test-title {
            font-weight: 700;
            font-size: 8.5px;
            margin: 2px 0 2px 0;
            background: #e8e8e8;
            padding: 2px 4px;
        }
        .linearity-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
            margin-top: 2px;
            margin-bottom: 3px;
        }
        .linearity-table th,
        .linearity-table td {
            border: 1px solid #000;
            padding: 2px 3px;
            text-align: center;
            font-size: 8px;
        }
        .eccentricity-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
            margin-top: 2px;
            margin-bottom: 3px;
        }
        .eccentricity-table th,
        .eccentricity-table td {
            border: 1px solid #000;
            padding: 2px 3px;
            text-align: center;
            font-size: 8px;
        }
        .max-error-box {
            margin-top: 4px;
            padding: 4px;
            border: 1px solid #000;
            width: 70%;
            text-align: center;
            font-size: 8px;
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
        .qr-code-container {
            position: absolute;
            bottom: 2px;
            right: 5px;
            text-align: center;
        }
        .qr-code {
            width: 50px;
            height: 50px;
        }
        .qr-label {
            font-size: 7px;
            color: #666;
            margin-top: 1px;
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
        .env-row {
            display: flex;
            gap: 20px;
            margin: 5px 0;
        }
        /* Print-specific styles */
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .page {
                page-break-after: always;
                break-after: page;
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
    $showCompanyAddress = isset($show_company_address) ? filter_var($show_company_address, FILTER_VALIDATE_BOOLEAN) : (isset($include_company_address) ? filter_var($include_company_address, FILTER_VALIDATE_BOOLEAN) : true);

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
    $rawLc = (string)($certificate->least_count ?? '0.01');
    $trimmedLc = rtrim(rtrim($rawLc, '0'), '.');
    if ($trimmedLc === '' || $trimmedLc === '0') $trimmedLc = '0.01';
    $dotPos = strpos($trimmedLc, '.');
    $decimalPlaces = ($dotPos !== false) ? max(2, strlen($trimmedLc) - $dotPos - 1) : 2;
    $unit = $certificate->least_count_unit ?? ($certificate->range_max_unit ?? 'g');

    $formattedRangeMin = is_numeric($certificate->range_min) ? number_format((float)$certificate->range_min, $decimalPlaces) : ($certificate->range_min ?? '0');
    $formattedRangeMax = is_numeric($certificate->range_max) ? number_format((float)$certificate->range_max, $decimalPlaces) : ($certificate->range_max ?? '1200');
    $formattedLeastCount = is_numeric($certificate->least_count) ? number_format((float)$certificate->least_count, $decimalPlaces) : ($certificate->least_count ?? '0.01');
@endphp

<!-- PAGE 1 -->
<div class="page">
    <div class="page-content">
        <table class="header-table" width="100%">
            <tr>
                <td class="logo-cell" style="width:25%; text-align:left;">
                    @if(!isset($show_left_logo) || $show_left_logo)
                        @if(file_exists(public_path('backend/assets/images/logo.png')))
                            <img src="{{ public_path('backend/assets/images/logo.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('favicon.png')))
                            <img src="{{ public_path('favicon.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('assets/dist/img/logo.png')))
                            <img src="{{ public_path('assets/dist/img/logo.png') }}" class="logo-img">
                        @endif
                    @endif
                </td>
                <td class="title-cell" style="width:50%; text-align:center;">
                    @if(!isset($show_header_title) || $show_header_title)
                        <h1 class="main-title">Calibration Certificate</h1>
                        <div class="subtitle">PEERLESS CALIBRATION SERVICES LTD.</div>
                    @endif
                </td>
                <td class="right-logo-cell" style="width:25%; text-align:right;">
                    @if(!isset($show_right_logo) || $show_right_logo)
                        @if(file_exists(public_path('backend/assets/images/accreditation.png')))
                            <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('OIP.png')))
                            <img src="{{ public_path('OIP.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                            <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" style="float:right;">
                        @endif
                    @endif
                </td>
            </tr>
        </table>

        <table class="grid-table" width="100%">
            <tr><td colspan="2" style="text-align: right;">Page 1 of 3</td></tr>
            <tr>
                <td width="50%">
                    <strong>Certificate No:</strong> {{ $certificate->certificate_number ?? '--' }}<br>
                    <strong>Date of calibration:</strong> {{ $certificate->certificate_date ? \Carbon\Carbon::parse($certificate->certificate_date)->format('d F Y') : '--' }}
                </td>
                <td width="50%">
                    <strong>Date of Issue:</strong> {{ $certificate->issue_date ? \Carbon\Carbon::parse($certificate->issue_date)->format('d-M-y') : '--' }}<br>
                    <strong>Recom. Due Date:</strong> {{ $certificate->next_calibration_date ? \Carbon\Carbon::parse($certificate->next_calibration_date)->format('d-M-y') : '--' }}
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td width="50%" valign="top">
                    <strong>Customer Details</strong><br>
                    {{ $certificate->company->name ?? '--' }}
                    @if($showCompanyAddress && !empty($certificate->company_address))
                        <br>{{ $certificate->company_address }}
                    @endif
                </td>
                <td width="50%" valign="top">
                    <strong>Receipt No:</strong> {{ $certificate->receipt_no ?? '--' }}<br>
                    <strong>Date of Receipt:</strong> {{ $certificate->receipt_date ? \Carbon\Carbon::parse($certificate->receipt_date)->format('d-M-y') : '--' }}<br>
                    <strong>Calibrated at:</strong> {{ $certificate->calibrated_at ?? '--' }}<br>
                    <strong>Condition On Receipt:</strong> {{ $certificate->condition_on_receipt ?? '--' }}<br>
                    <strong>Location:</strong> {{ $certificate->location ?? '--' }}
                    @if(strtolower($certificate->calibrated_at ?? '') === 'inhouse' || strtolower($certificate->calibrated_at ?? '') === 'location' || !empty($certificate->challan_no))
                    <br><strong>Challan No &amp; Date:</strong> {{ $certificate->challan_no ?? '--' }}{{ $certificate->challan_date ? ' dt. ' . \Carbon\Carbon::parse($certificate->challan_date)->format('d-M-y') : '' }}
                    @endif
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2"><strong>Details of Unit Under Calibration :</strong></td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>Description:</strong> {{ $certificate->equipment_description ?? '--' }}<br>
                    <strong>Make:</strong> {{ $certificate->make ?? '--' }}<br>
                    <strong>Range:</strong> {{ $formattedRangeMin }} to {{ $formattedRangeMax }} {{ $unit }}<br>
                    <strong>Model No.:</strong> {{ $certificate->model_no ?? '--' }}<br>
                    <strong>Least Count:</strong> {{ $formattedLeastCount }} {{ $unit }}<br>
                    <strong>Serial No.:</strong> {{ $certificate->serial_no ?? '--' }}<br>
                    <strong>Class:</strong> {{ $certificate->equipment_class ?? '--' }}<br>
                    <strong>Identification No.:</strong> {{ $certificate->identification_no ?? '--' }}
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
                        <tr><th>Name</th><th>Sr. No./Id. No.</th><th>Valid Upto</th><th>Traceable To</th></tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>{{ isset($certificate->weightSet) && $certificate->weightSet ? $certificate->weightSet->name : ($certificate->weight_set_names ?? '--') }}</td>
                            <td>{{ $certificate->sr_id_no ?? '--' }}</td>
                            <td>{{ $certificate->standard_valid_upto ? \Carbon\Carbon::parse($certificate->standard_valid_upto)->format('d-M-y') : '--' }}</td>
                            <td>{{ $certificate->traceability ?? '--' }}</td>
                        </tr>
                        </tbody>
                    </table>
                    <div style="margin-top:8px;">
                        <strong>Work Instruction No.:</strong> {{ $certificate->work_instruction_no ?? '--' }}<br>
                        <strong>Ref. Standard No.:</strong> {{ $certificate->ref_standard_no ?? '--' }}
                    </div>
                    <div style="margin-top:8px; border-top:1px solid black;">
                        <strong>Environmental Details:</strong> Temperature : {{ $certificate->ambient_temperature ?? '--' }}°C | Relative Humidity : {{ $certificate->ambient_humidity ?? '--' }}% RH
                    </div>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2"><strong>Remarks :</strong></td>
            </tr>
            <tr>
                <td colspan="2">
                    <ul class="remarks-list">
                        @php $remarksLines = explode("\n", $certificate->remarks ?? ''); @endphp
                        @foreach($remarksLines as $line)
                            @if(trim($line))<li>{{ trim($line) }}</li>@endif
                        @endforeach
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
                            Authorized Signatory: {{ $certificate->authorized_signatory ?? '--' }}<br>
                            Designation: {{ $certificate->authorized_designation ?? '--' }}
                        </div>
                        <div class="signature-box">
                            <div class="signature-line"></div>
                            Calibrated By: {{ $certificate->calibrated_by ?? '--' }}<br>
                            Designation: {{ $certificate->calibrated_designation ?? '--' }}
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>
    <div class="page-footer">
        <table width="100%" style="border:none;">
            <tr>
                <td style="text-align:left; font-size:9px; color:#555; vertical-align:middle;">
                    This certificate shall not be reproduced except in full, without written approval of the laboratory.
                </td>
                <td style="text-align:right; vertical-align:middle; width:80px;">
                    @php
                        if (!isset($qrCodeBase64) || empty($qrCodeBase64)) {
                            $cDate1 = $certificate->certificate_date ? \Carbon\Carbon::parse($certificate->certificate_date)->format('d-M-Y') : '--';
                            $dDate1 = $certificate->next_calibration_date ? \Carbon\Carbon::parse($certificate->next_calibration_date)->format('d-M-Y') : '--';
                            $qrData1 = "Certificate No: " . ($certificate->certificate_number ?? '--') . "\nDate of Calibration: " . $cDate1 . "\nRecom. Due Date: " . $dDate1;
                            $qrCodeBase64 = base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(70)->generate($qrData1));
                        }
                    @endphp
                    <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="70" height="70" alt="QR Code" style="display:block;">
                    <div style="font-size:7px; color:#666; text-align:center; margin-top:2px;">Scan to verify</div>
                </td>
            </tr>
        </table>
    </div>
</div>

<!-- PAGE 2 -->
<div class="page">
    <div class="page-content">
        <table class="header-table" width="100%">
            <tr>
                <td class="logo-cell" style="width:25%; text-align:left;">
                    @if(!isset($show_left_logo) || $show_left_logo)
                        @if(file_exists(public_path('backend/assets/images/logo.png')))
                            <img src="{{ public_path('backend/assets/images/logo.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('favicon.png')))
                            <img src="{{ public_path('favicon.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('assets/dist/img/logo.png')))
                            <img src="{{ public_path('assets/dist/img/logo.png') }}" class="logo-img">
                        @endif
                    @endif
                </td>
                <td class="title-cell" style="width:50%; text-align:center;">
                    @if(!isset($show_header_title) || $show_header_title)
                        <h1 class="main-title">Calibration Certificate</h1>
                        <div class="subtitle">PEERLESS CALIBRATION SERVICES LTD.</div>
                    @endif
                </td>
                <td class="right-logo-cell" style="width:25%; text-align:right;">
                    @if(!isset($show_right_logo) || $show_right_logo)
                        @if(file_exists(public_path('backend/assets/images/accreditation.png')))
                            <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('OIP.png')))
                            <img src="{{ public_path('OIP.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                            <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" style="float:right;">
                        @endif
                    @endif
                </td>
            </tr>
        </table>

        <table class="grid-table" width="100%">
            <tr><td colspan="2" style="text-align: right;">Page 2 of 3</td></tr>
            <tr>
                <td width="50%"><strong>Certificate No:</strong> {{ $certificate->certificate_number ?? '--' }}<br><strong>Date of Calibration:</strong> {{ $certificate->certificate_date ? \Carbon\Carbon::parse($certificate->certificate_date)->format('d-M-y') : '--' }}</td>
                <td width="50%"><strong>Date of Issue:</strong> {{ $certificate->issue_date ? \Carbon\Carbon::parse($certificate->issue_date)->format('d-M-y') : '--' }}<br><strong>Recom. Due Date:</strong> {{ $certificate->next_calibration_date ? \Carbon\Carbon::parse($certificate->next_calibration_date)->format('d-M-y') : '--' }}</td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2"><strong>Calibration Results :</strong></td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="test-title">1. Repeatability Test :</div>
                    <div><strong>50% of Range :</strong> {{ number_format($repeatabilityData->first()->fifty_percent_reading ?? 0, $decimalPlaces) }} {{ $unit }} | <strong>100% of Range :</strong> {{ number_format($repeatabilityData->first()->hundred_percent_reading ?? 0, $decimalPlaces) }} {{ $unit }}</div>
                    <table class="results-table" width="65%">
                        <thead>
                        <tr><th>Sl. No.</th><th>50% of Range ({{ $unit }})</th><th>100% of Range ({{ $unit }})</th></tr>
                        </thead>
                        <tbody>
                        @foreach($repeatabilityData as $data)
                            <tr>
                                <td>{{ $data->reading_number }}</td>
                                <td>{{ number_format($data->fifty_percent_reading ?? 0, $decimalPlaces) }}</td>
                                <td>{{ number_format($data->hundred_percent_reading ?? 0, $decimalPlaces) }}</td>
                            </tr>
                        @endforeach
                        <tr style="border-top:1.5px solid #000;">
                            <td><strong>Mean</strong></td>
                            <td><strong>{{ number_format($repeatabilityData->avg('fifty_percent_reading') ?? 0, $decimalPlaces) }}</strong></td>
                            <td><strong>{{ number_format($repeatabilityData->avg('hundred_percent_reading') ?? 0, $decimalPlaces) }}</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Standard Deviation</strong></td>
                            <td><strong>{{ number_format($repeatabilityData->avg('standard_deviation') ?? 0, $decimalPlaces) }}</strong></td>
                            <td><strong>{{ number_format($repeatabilityData->avg('standard_deviation') ?? 0, $decimalPlaces) }}</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Drift</strong></td>
                            <td><strong>{{ number_format(0.01, $decimalPlaces) }}</strong></td>
                            <td><strong>{{ number_format(0.01, $decimalPlaces) }}</strong></td>
                        </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="test-title">2. Linearity Test :</div>
                    <table class="linearity-table" width="90%">
                        <thead>
                        <tr><th>S.No.</th><th>Applied Mass ({{ $unit }})</th><th>Test Reading ({{ $unit }})</th><th>Error ({{ $unit }})</th><th>Uncertainty ± ({{ $unit }})</th></tr>
                        </thead>
                        <tbody>
                        @foreach($linearityData as $data)
                            <tr>
                                <td>{{ $data->serial_no }}</td>
                                <td>{{ number_format($data->applied_mass, $decimalPlaces) }}</td>
                                <td>{{ number_format($data->test_reading, $decimalPlaces) }}</td>
                                <td>{{ number_format($data->error, $decimalPlaces) }}</td>
                                <td>{{ number_format($data->uncertainty, $decimalPlaces) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div style="margin-top:6px; text-align:center;">
                        <strong>Linearity Error (Max) :</strong> {{ number_format($linearityData->max('error') ?? 0, $decimalPlaces) }} {{ $unit }} |
                        <strong>Linearity (% of Full Scale) :</strong> {{ number_format((($certificate->range_max ?? 100) > 0 ? (($linearityData->max('error') ?? 0) / ($certificate->range_max ?? 100) * 100) : 0), $decimalPlaces) }}%
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="signature-section">
                        <div class="signature-box"><div class="signature-line"></div>Authorized Signatory: {{ $certificate->authorized_signatory ?? '--' }}<br>Designation: {{ $certificate->authorized_designation ?? '--' }}</div>
                        <div class="signature-box"><div class="signature-line"></div>Calibrated By: {{ $certificate->calibrated_by ?? '--' }}<br>Designation: {{ $certificate->calibrated_designation ?? '--' }}</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>
    <div class="page-footer">
        <table width="100%" style="border:none;">
            <tr>
                <td style="text-align:left; font-size:9px; color:#555; vertical-align:middle;">
                    This certificate shall not be reproduced except in full, without written approval of the laboratory.
                </td>
                <td style="text-align:right; vertical-align:middle; width:80px;">
                    <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="70" height="70" alt="QR Code" style="display:block;">
                    <div style="font-size:7px; color:#666; text-align:center; margin-top:2px;">Scan to verify</div>
                </td>
            </tr>
        </table>
    </div>
</div>

<!-- PAGE 3 -->
<div class="page">
    <div class="page-content">
        <table class="header-table" width="100%">
            <tr>
                <td class="logo-cell" style="width:25%; text-align:left;">
                    @if(!isset($show_left_logo) || $show_left_logo)
                        @if(file_exists(public_path('backend/assets/images/logo.png')))
                            <img src="{{ public_path('backend/assets/images/logo.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('favicon.png')))
                            <img src="{{ public_path('favicon.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('assets/dist/img/logo.png')))
                            <img src="{{ public_path('assets/dist/img/logo.png') }}" class="logo-img">
                        @endif
                    @endif
                </td>
                <td class="title-cell" style="width:50%; text-align:center;">
                    @if(!isset($show_header_title) || $show_header_title)
                        <h1 class="main-title">Calibration Certificate</h1>
                        <div class="subtitle">PEERLESS CALIBRATION SERVICES LTD.</div>
                    @endif
                </td>
                <td class="right-logo-cell" style="width:25%; text-align:right;">
                    @if(!isset($show_right_logo) || $show_right_logo)
                        @if(file_exists(public_path('backend/assets/images/accreditation.png')))
                            <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('OIP.png')))
                            <img src="{{ public_path('OIP.png') }}" class="logo-img">
                        @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                            <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" style="float:right;">
                        @endif
                    @endif
                </td>
            </tr>
        </table>

        <table class="grid-table" width="100%">
            <tr><td colspan="2" style="text-align: right;">Page 3 of 3</td></tr>
            <tr>
                <td width="50%"><strong>Certificate No:</strong> {{ $certificate->certificate_number ?? '--' }}<br><strong>Date of Calibration:</strong> {{ $certificate->certificate_date ? \Carbon\Carbon::parse($certificate->certificate_date)->format('d-M-y') : '--' }}</td>
                <td width="50%"><strong>Date of Issue:</strong> {{ $certificate->issue_date ? \Carbon\Carbon::parse($certificate->issue_date)->format('d-M-y') : '--' }}<br><strong>Recom. Due Date:</strong> {{ $certificate->next_calibration_date ? \Carbon\Carbon::parse($certificate->next_calibration_date)->format('d-M-y') : '--' }}</td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2"><strong>Calibration Results :</strong></td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="test-title">3. Eccentricity Test :</div>
                    <table class="eccentricity-table" width="75%">
                        <thead>
                        <tr><th>S.No.</th><th>Position</th><th>Test Reading ({{ $unit }})</th><th>Error ({{ $unit }})</th></tr>
                        </thead>
                        <tbody>
                        @foreach($eccentricityData as $index => $data)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $data->position ?? '--' }}</td>
                                <td>{{ number_format($data->test_reading ?? 0, $decimalPlaces) }}</td>
                                <td>{{ number_format($data->deviation_from_centre ?? 0, $decimalPlaces) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="max-error-box"><strong>Maximum Error : {{ number_format($eccentricityData->max('deviation_from_centre') ?? 0, $decimalPlaces) }} {{ $unit }}</strong></div>
                </td>
            </tr>
            @if(!empty($certificate->notes))
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2">
                    <div class="test-title" style="margin-top: 4px;">Notes :</div>
                    <ul class="remarks-list" style="margin-top: 3px; padding-left: 18px;">
                        @php $notesLines = explode("\n", $certificate->notes ?? ''); @endphp
                        @foreach($notesLines as $nLine)
                            @if(trim($nLine))<li>{{ trim($nLine) }}</li>@endif
                        @endforeach
                    </ul>
                </td>
            </tr>
            @endif
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2">
                    <div class="signature-section">
                        <div class="signature-box"><div class="signature-line"></div>Authorized Signatory: {{ $certificate->authorized_signatory ?? '--' }}<br>Designation: {{ $certificate->authorized_designation ?? '--' }}</div>
                        <div class="signature-box"><div class="signature-line"></div>Calibrated By: {{ $certificate->calibrated_by ?? '--' }}<br>Designation: {{ $certificate->calibrated_designation ?? '--' }}</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>
    <div class="page-footer">
        <table width="100%" style="border:none;">
            <tr>
                <td style="text-align:left; font-size:9px; color:#555; vertical-align:middle;">
                    --- End of Certificate ---
                </td>
                <td style="text-align:right; vertical-align:middle; width:80px;">
                    <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="70" height="70" alt="QR Code" style="display:block;">
                    <div style="font-size:7px; color:#666; text-align:center; margin-top:2px;">Scan to verify</div>
                </td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>
