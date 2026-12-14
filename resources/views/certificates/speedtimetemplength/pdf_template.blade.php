<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Calibration Certificate - {{ $certificate['certificate_number'] ?? 'Certificate' }}</title>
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
            width: 100%;
            page-break-after: always;
            clear: both;
        }

        .page:last-child {
            page-break-after: avoid;
        }

        .page-content {
            width: 100%;
        }

        /* Header Table */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3px;
        }

        .header-table td {
            vertical-align: middle;
            padding: 0;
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
            letter-spacing: 0.5px;
            color: #000;
            text-transform: uppercase;
        }

        .logo-img {
            max-height: 60px;
            max-width: 140px;
            display: block;
        }

        /* Main Grid Table */
        .grid-table {
            width: 100%;
            border-collapse: collapse;
            border: 1.5px solid #000000;
            margin-bottom: 4px;
        }

        .grid-table td {
            border: none;
            padding: 2px 4px;
            vertical-align: top;
        }

        .inner-table {
            width: 100%;
            border-collapse: collapse;
        }

        .inner-table td {
            padding: 1.2px 1px;
            border: none;
            font-size: 8.5px;
            vertical-align: top;
        }

        .label {
            font-weight: 700;
            white-space: nowrap;
            width: 34%;
            padding-right: 4px;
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
            word-break: break-word;
            font-size: 8.5px;
            width: 63%;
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

        .address-text {
            font-size: 8px;
            line-height: 1.2;
            color: #000;
        }

        .separator-row td {
            border-top: 1px solid #000 !important;
            padding: 0 !important;
            height: 1px;
        }

        /* Tables for Data */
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
            vertical-align: top;
            font-size: 8px;
        }

        .standard-details-table th {
            font-weight: 700;
            background-color: #f2f2f2;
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
            vertical-align: middle;
            font-size: 8px;
        }

        .results-table th {
            font-weight: 700;
            background-color: #f2f2f2;
            font-size: 8px;
        }

        .results-table td:first-child {
            text-align: center;
        }

        .test-title {
            font-weight: 700;
            font-size: 8.5px;
            margin: 2px 0 2px 0;
            background: #e8e8e8;
            padding: 2px 4px;
        }

        .remarks-list {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }

        .remarks-list li {
            margin-bottom: 1px;
            line-height: 1.2;
            font-size: 7.8px;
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

        .page-footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3px;
            border-top: 1px dashed #999;
            padding-top: 2px;
        }

        .page-footer-table td {
            vertical-align: middle;
            padding: 2px;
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
    $rawLc = (string)($certificate['least_count'] ?? '0.01');
    $trimmedLc = rtrim(rtrim($rawLc, '0'), '.');
    if ($trimmedLc === '' || $trimmedLc === '0') $trimmedLc = '0.01';
    $dotPos = strpos($trimmedLc, '.');
    $decimalPlaces = ($dotPos !== false) ? max(2, strlen($trimmedLc) - $dotPos - 1) : 2;
    $unit = $certificate['least_count_unit'] ?? ($certificate['range_max_unit'] ?? 'g');

    $formattedRangeMin = is_numeric($certificate['range_min'] ?? null) ? number_format((float)$certificate['range_min'], $decimalPlaces) : ($certificate['range_min'] ?? '0');
    $formattedRangeMax = is_numeric($certificate['range_max'] ?? null) ? number_format((float)$certificate['range_max'], $decimalPlaces) : ($certificate['range_max'] ?? '100000');
    $formattedLeastCount = is_numeric($certificate['least_count'] ?? null) ? number_format((float)$certificate['least_count'], $decimalPlaces) : ($certificate['least_count'] ?? '0.01');

    $hasTime = (!isset($include_time) || $include_time) && !empty($time_data) && count($time_data) > 0;
    $hasSpeed = (!isset($include_speed) || $include_speed) && !empty($speed_data) && count($speed_data) > 0;
    $hasTemp = (!isset($include_temperature) || $include_temperature) && !empty($temperature_data) && count($temperature_data) > 0;
    $hasDim = (!isset($include_dimension) || $include_dimension) && !empty($dimension_data) && count($dimension_data) > 0;
    $hasVol = !empty($volume_data) && count($volume_data) > 0;
    $hasPress = !empty($pressure_data) && count($pressure_data) > 0;

    $p2Count = ($hasTime ? 1 : 0) + ($hasSpeed ? 1 : 0) + ($hasTemp ? 1 : 0);
    $p3Count = ($hasDim ? 1 : 0) + ($hasVol ? 1 : 0) + ($hasPress ? 1 : 0);

    // If p3 has items and p2 has 0 or 1 item, we can place Dimension on Page 2
    $dimOnPage2 = ($hasDim && $p2Count <= 1);

    $hasPage2 = ($p2Count > 0) || $dimOnPage2 || $hasVol || $hasPress;
    $hasPage3 = (!$dimOnPage2 && $p3Count > 0);
    $totalPages = 1 + ($hasPage2 ? 1 : 0) + ($hasPage3 ? 1 : 0);
    $page2Num = 2;
    $page3Num = $totalPages;
@endphp

<!-- ==================== PAGE 1 ==================== -->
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
                            <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img" style="float:right;">
                        @elseif(file_exists(public_path('OIP.png')))
                            <img src="{{ public_path('OIP.png') }}" class="logo-img" style="float:right;">
                        @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                            <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" style="float:right;">
                        @endif
                    @endif
                </td>
            </tr>
        </table>

        <table class="grid-table" width="100%">
            <tr>
                <td colspan="2" style="border-bottom: 1.5px solid black; text-align: right; font-size: 9px;">Page 1 of {{ $totalPages }}</td>
            </tr>
            <tr>
                <td style="width:50%; padding-right: 8px;">
                    <table class="inner-table">
                        <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell">{{ $certificate['certificate_number'] ?? '--' }}</td></tr>
                        <tr><td class="label">Date of calibration</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['calibration_date']) ? \Carbon\Carbon::parse($certificate['calibration_date'])->format('d F Y') : '--' }}</td></tr>
                    </table>
                </td>
                <td style="width:50%;">
                    <table class="inner-table">
                        <tr><td class="label">Date of Issue</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['issue_date']) ? \Carbon\Carbon::parse($certificate['issue_date'])->format('d-M-y') : '--' }}</td></tr>
                        <tr><td class="label">Recom. Due Date</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['next_calibration_date']) ? \Carbon\Carbon::parse($certificate['next_calibration_date'])->format('d-M-y') : '--' }}</td></tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <tr>
                <td style="width:50%; vertical-align: top;">
                    <table class="inner-table">
                        <tr><td colspan="3"><span class="subheading">Customer Details</span></td></tr>
                        <tr><td colspan="3" class="value-cell address-text">{{ $certificate['company_name'] ?? '--' }}@if($showCompanyAddress && !empty($certificate['company_address']))<br>{{ $certificate['company_address'] }}@endif</td></tr>
                    </table>
                </td>
                <td style="width:50%; vertical-align: top;">
                    <table class="inner-table">
                        <tr><td class="label">Receipt No</td><td class="colon-cell">:</td><td class="value-cell">{{ $certificate['receipt_no'] ?? '--' }}</td></tr>
                        <tr><td class="label">Date of Receipt</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['receipt_date']) ? \Carbon\Carbon::parse($certificate['receipt_date'])->format('d-M-y') : '--' }}</td></tr>
                        <tr><td class="label">Calibrated at</td><td class="colon-cell">:</td><td class="value-cell">{{ $certificate['calibrated_at'] ?? '--' }}</td></tr>
                        <tr><td class="label">Condition On Receipt</td><td class="colon-cell">:</td><td class="value-cell">{{ $certificate['condition_on_receipt'] ?? 'Satisfactory' }}</td></tr>
                        <tr><td class="label">Location</td><td class="colon-cell">:</td><td class="value-cell">{{ $certificate['location'] ?? '--' }}</td></tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <tr>
                <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Details of Unit Under Calibration :</span></td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 0;">
                    <table style="width:100%; border-collapse: collapse; font-size:10px;">
                        <tr>
                            <td style="width: 18%; padding: 3px 3px 3px 0; font-weight: 700;">Description</td>
                            <td style="width: 2%; padding: 3px 0;">:</td>
                            <td style="width: 30%; padding: 3px 3px;">{{ $certificate['equipment_description'] ?? '--' }}</td>
                            <td style="width: 15%; padding: 3px 3px; font-weight: 700;">Make</td>
                            <td style="width: 2%; padding: 3px 0;">:</td>
                            <td style="width: 33%; padding: 3px 3px;">{{ $certificate['make'] ?? '--' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 3px 3px 0; font-weight: 700;">Range</td>
                            <td style="padding: 3px 0;">:</td>
                            <td style="padding: 3px 3px;">
                                @if(!empty($certificate['range']))
                                    {{ $certificate['range'] }}
                                @elseif(isset($certificate['range_min']) && isset($certificate['range_max']))
                                    {{ $formattedRangeMin }} to {{ $formattedRangeMax }} {{ $unit }}
                                @else
                                    As per Report
                                @endif
                            </td>
                            <td style="padding: 3px 3px; font-weight: 700;">Model No.</td>
                            <td style="padding: 3px 0;">:</td>
                            <td style="padding: 3px 3px;">{{ $certificate['model_no'] ?? '--' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 3px 3px 0; font-weight: 700;">Least Count</td>
                            <td style="padding: 3px 0;">:</td>
                            <td style="padding: 3px 3px;">
                                @if(!empty($certificate['least_count']))
                                    {{ is_numeric($certificate['least_count']) ? ($formattedLeastCount . ' ' . $unit) : $certificate['least_count'] }}
                                @else
                                    As per Report
                                @endif
                            </td>
                            <td style="padding: 3px 3px; font-weight: 700;">Serial No.</td>
                            <td style="padding: 3px 0;">:</td>
                            <td style="padding: 3px 3px;">{{ $certificate['serial_no'] ?? '--' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 3px 3px 0; font-weight: 700;">Class</td>
                            <td style="padding: 3px 0;">:</td>
                            <td style="padding: 3px 3px;">{{ $certificate['equipment_class'] ?? '--' }}</td>
                            <td style="padding: 3px 3px; font-weight: 700;">Identification No.</td>
                            <td style="padding: 3px 0;">:</td>
                            <td style="padding: 3px 3px;">{{ $certificate['identification_no'] ?? '--' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <tr>
                <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Details of Standard Used :</span></td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 0;">
                    <table class="standard-details-table" width="100%">
                        <thead>
                        <tr><th>Name</th><th>Sr. No./Id. No.</th><th>Valid Upto</th><th>Traceable To</th></tr>
                        </thead>
                        <tbody>
                        @if(!empty($standard_instruments) && count($standard_instruments) > 0)
                            @foreach($standard_instruments as $inst)
                                <tr>
                                    <td>{{ $inst['name'] ?? '--' }}</td>
                                    <td>{{ $inst['sr_id'] ?? '--' }}</td>
                                    <td>{{ !empty($inst['valid_upto']) ? \Carbon\Carbon::parse($inst['valid_upto'])->format('d-M-y') : '--' }}</td>
                                    <td>{{ $inst['traceability'] ?? '--' }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr><td>Weight Set F1</td><td>17958/PCSL MS 17</td><td>31-Oct-26</td><td>TransCal Technologies LLP, Bengaluru</td></tr>
                            <tr><td>Standard Weight (M)</td><td>--/PCSL MS 12</td><td>30-Oct-26</td><td>TransCal Technologies LLP, Bengaluru</td></tr>
                        @endif
                        </tbody>
                    </table>
                    <div style="margin-top: 6px; display: flex; flex-wrap: wrap; gap: 10px; align-items: baseline; padding-top: 4px; border-top: 1.5px solid black;">
                        <div><strong>Work Instruction No. :</strong> {{ $certificate['work_instruction_no'] ?? '--' }} &nbsp;&nbsp;|&nbsp;&nbsp; <strong>Ref. Standard No. :</strong> {{ $certificate['reference_standard'] ?? '--' }}</div>
                    </div>
                    <div style="margin-top: 4px; border-top: 1.5px solid black; padding-top: 3px;">
                        <strong>Environmental Details:</strong> Temperature : {{ $certificate['ambient_temperature'] ?? '--' }}°C &nbsp;|&nbsp; Relative Humidity : {{ $certificate['ambient_humidity'] ?? '--' }}% RH
                    </div>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <tr>
                <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Remarks :</span></td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 0;">
                    <ul class="remarks-list" style="margin: 0; padding-left: 15px;">
                        @if(!empty($remarks) && count($remarks) > 0)
                            @foreach($remarks as $index => $remark)
                                <li>{{ $loop->iteration }}. {{ $remark }}</li>
                            @endforeach
                        @else
                            <li>1. Please refer calibration values.</li>
                            <li>2. The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.</li>
                            <li>3. Certificate Valid date given based on Customer Request.</li>
                            <li>4. The results relate only to the items calibrated.</li>
                        @endif
                    </ul>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <tr>
                <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Certification Approval :</span></td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 0;">
                    <table class="signature-section" width="100%">
                        <tr>
                            <td width="50%">
                                <div class="signature-line"></div>
                                Authorized Signatory: {{ $certificate['authorized_signatory'] ?? 'Afzal Hussain' }}<br>
                                Designation: {{ $certificate['authorized_designation'] ?? 'QM' }}
                            </td>
                            <td width="50%">
                                <div class="signature-line"></div>
                                Calibrated By: {{ $certificate['calibrated_by'] ?? 'Md. Tufajjal Miah' }}<br>
                                Designation: {{ $certificate['calibrated_designation'] ?? 'Sr. Calibration Engineer' }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <!-- Footer with local base64 SVG QR Code -->
    <table class="page-footer-table" width="100%">
        <tr>
            <td style="width:75%; font-size:8px; color:#555; text-align:left;">
                This certificate shall not be reproduced except in full, without written approval of the laboratory.
            </td>
            <td style="width:25%; text-align:right;">
                @if(!empty($qrCodeBase64))
                    <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="60" height="60" style="display:inline-block; vertical-align:middle;">
                @endif
            </td>
        </tr>
    </table>
</div>

@if($hasPage2)
<!-- ==================== PAGE 2 ==================== -->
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
                            <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img" style="float:right;">
                        @elseif(file_exists(public_path('OIP.png')))
                            <img src="{{ public_path('OIP.png') }}" class="logo-img" style="float:right;">
                        @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                            <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" style="float:right;">
                        @endif
                    @endif
                </td>
            </tr>
        </table>

        <table class="grid-table" width="100%">
            <tr>
                <td colspan="2" style="border-bottom: 1.5px solid black; text-align: right; font-size: 9px;">Page {{ $page2Num }} of {{ $totalPages }}</td>
            </tr>
            <tr>
                <td style="width:50%; padding-right: 8px;">
                    <table class="inner-table">
                        <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell">{{ $certificate['certificate_number'] ?? '--' }}</td></tr>
                        <tr><td class="label">Date of Calibration</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['calibration_date']) ? \Carbon\Carbon::parse($certificate['calibration_date'])->format('d-M-y') : '--' }}</td></tr>
                    </table>
                </td>
                <td style="width:50%;">
                    <table class="inner-table">
                        <tr><td class="label">Date of Issue</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['issue_date']) ? \Carbon\Carbon::parse($certificate['issue_date'])->format('d-M-y') : '--' }}</td></tr>
                        <tr><td class="label">Recom. Due Date</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['next_calibration_date']) ? \Carbon\Carbon::parse($certificate['next_calibration_date'])->format('d-M-y') : '--' }}</td></tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <tr>
                <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Calibration Results :</span></td>
            </tr>

            <!-- A) Time -->
            @if(!empty($time_data) && count($time_data) > 0)
            @php
                $groupedTime = [];
                foreach($time_data as $item) {
                    $pt = $item['point'] ?? ($item['parameter'] ?? '1');
                    $groupedTime[$pt][] = $item;
                }
            @endphp
            <tr>
                <td colspan="2" style="padding-top: 0;">
                    <div class="test-title">A) Time :</div>
                    <table class="results-table" width="100%">
                        <thead>
                        <tr>
                            <th style="width:20%;">Parameter</th>
                            <th style="width:20%;">Specified Reading (Hrs:min)</th>
                            <th style="width:24%;">Observed reading (in hr: min:sec:sec/1000)</th>
                            <th style="width:20%;">Error (in hr: min:sec:sec/1000)</th>
                            <th style="width:16%;">Uncertainty(±) (in sec)</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($groupedTime as $ptKey => $rows)
                            @foreach($rows as $rIdx => $row)
                                <tr>
                                    @if($rIdx === 0)
                                        <td rowspan="{{ count($rows) }}" style="vertical-align:middle; text-align:center; font-weight:bold;">{{ $row['parameter'] ?? $row['point_label'] ?? ('Reading ' . $ptKey) }}</td>
                                    @endif
                                    <td>{{ $row['specified'] ?? '' }}</td>
                                    <td>{{ $row['observed'] ?? '' }}</td>
                                    <td>{{ $row['error'] ?? '' }}</td>
                                    @if($rIdx === 0)
                                        <td rowspan="{{ count($rows) }}" style="vertical-align:middle; text-align:center;">{{ is_numeric($row['uncertainty'] ?? null) ? number_format((float)$row['uncertainty'], 2) : ($row['uncertainty'] ?? '') }}</td>
                                    @endif
                                </tr>
                            @endforeach
                        @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endif

            <!-- B) Speed -->
            @if(!empty($speed_data) && count($speed_data) > 0)
            <tr>
                <td colspan="2" style="padding-top: 2px;">
                    <div class="test-title">B) Speed :</div>
                    <table class="results-table" width="100%">
                        <thead>
                        <tr><th>S.No.</th><th>Specified Reading (r/min)</th><th>Observed Reading (r/min)</th><th>Error (r/min)</th><th>Uncertainty(±) (r/min)</th></tr>
                        </thead>
                        <tbody>
                        @foreach($speed_data as $index => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ is_numeric($item['specified'] ?? null) ? number_format((float)$item['specified'], 2) : ($item['specified'] ?? '') }}</td>
                                <td>{{ is_numeric($item['observed'] ?? ($item['true_value'] ?? null)) ? number_format((float)($item['observed'] ?? $item['true_value']), 2) : ($item['observed'] ?? '') }}</td>
                                <td>{{ is_numeric($item['error'] ?? null) ? number_format((float)$item['error'], 2) : ($item['error'] ?? '') }}</td>
                                <td>{{ is_numeric($item['uncertainty'] ?? null) ? number_format((float)$item['uncertainty'], 2) : ($item['uncertainty'] ?? '') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endif

            <!-- C) Temperature -->
            @if(!empty($temperature_data) && count($temperature_data) > 0)
            <tr>
                <td colspan="2" style="padding-top: 2px;">
                    <div class="test-title">C) Temperature :</div>
                    <table class="results-table" width="100%">
                        <thead>
                        <tr><th>S.No.</th><th>Specified Reading (°C)</th><th>Observed Reading (°C)</th><th>Error (°C)</th><th>Uncertainty(±) (°C)</th></tr>
                        </thead>
                        <tbody>
                        @foreach($temperature_data as $index => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ is_numeric($item['specified'] ?? null) ? number_format((float)$item['specified'], $decimalPlaces) : ($item['specified'] ?? '') }}</td>
                                <td>{{ is_numeric($item['observed'] ?? null) ? number_format((float)$item['observed'], $decimalPlaces) : ($item['observed'] ?? '') }}</td>
                                <td>{{ is_numeric($item['error'] ?? null) ? number_format((float)$item['error'], $decimalPlaces) : ($item['error'] ?? '') }}</td>
                                <td>{{ is_numeric($item['uncertainty'] ?? null) ? number_format((float)$item['uncertainty'], 2) : ($item['uncertainty'] ?? '') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endif

            <!-- D) Dimension (on Page 2 when space permits) -->
            @if($dimOnPage2 && !empty($dimension_data) && count($dimension_data) > 0)
            <tr>
                <td colspan="2" style="padding-top: 2px;">
                    <div class="test-title">D) Dimension / Length :</div>
                    <table class="results-table" width="100%">
                        <thead>
                        <tr><th>S.No.</th><th>Parameter</th><th>Specified Reading (mm)</th><th>Observed Reading (mm)</th><th>Error (mm)</th><th>Uncertainty(±) (mm)</th></tr>
                        </thead>
                        <tbody>
                        @foreach($dimension_data as $index => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item['parameter'] ?? '' }}</td>
                                <td>{{ $item['specified'] ?? '' }}{{ !empty($item['tolerance']) ? ' ± ' . $item['tolerance'] : '' }}</td>
                                <td>{{ is_numeric($item['observed'] ?? null) ? number_format((float)$item['observed'], $decimalPlaces) : ($item['observed'] ?? '') }}</td>
                                <td>{{ is_numeric($item['error'] ?? null) ? number_format((float)$item['error'], $decimalPlaces) : ($item['error'] ?? '') }}</td>
                                <td>{{ is_numeric($item['uncertainty'] ?? null) ? number_format((float)$item['uncertainty'], 2) : ($item['uncertainty'] ?? '') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endif

            @if(!$hasPage3)
                @if(!empty($notes) && count($notes) > 0)
                <tr class="separator-row"><td colspan="2"></td></tr>
                <tr>
                    <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Notes :</span></td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 0;">
                        <ul class="remarks-list" style="margin: 0; padding-left: 15px;">
                            @foreach($notes as $nIndex => $noteItem)
                                @if(trim($noteItem))
                                    <li>{{ $loop->iteration }}. {{ trim($noteItem) }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </td>
                </tr>
                @endif

                <tr class="separator-row"><td colspan="2"></td></tr>
                <tr>
                    <td colspan="2" style="padding-top: 10px;">
                        <table class="signature-section" width="100%">
                            <tr>
                                <td width="50%">
                                    <div class="signature-line"></div>
                                    Authorized Signatory: {{ $certificate['authorized_signatory'] ?? 'Afzal Hussain' }}<br>
                                    Designation: {{ $certificate['authorized_designation'] ?? 'QM' }}
                                </td>
                                <td width="50%">
                                    <div class="signature-line"></div>
                                    Calibrated By: {{ $certificate['calibrated_by'] ?? 'Md. Tufajjal Miah' }}<br>
                                    Designation: {{ $certificate['calibrated_designation'] ?? 'Sr. Calibration Engineer' }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            @endif
        </table>
    </div>

    <!-- Footer with local base64 SVG QR Code -->
    <table class="page-footer-table" width="100%">
        <tr>
            <td style="width:75%; font-size:8px; color:#555; text-align:left;">
                {{ $hasPage3 ? 'This certificate shall not be reproduced except in full, without written approval of the laboratory.' : '--- End of Certificate ---' }}
            </td>
            <td style="width:25%; text-align:right;">
                @if(!empty($qrCodeBase64))
                    <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="60" height="60" style="display:inline-block; vertical-align:middle;">
                @endif
            </td>
        </tr>
    </table>
</div>
@endif

@if($hasPage3)
<!-- ==================== PAGE 3 ==================== -->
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
                            <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img" style="float:right;">
                        @elseif(file_exists(public_path('OIP.png')))
                            <img src="{{ public_path('OIP.png') }}" class="logo-img" style="float:right;">
                        @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                            <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" style="float:right;">
                        @endif
                    @endif
                </td>
            </tr>
        </table>

        <table class="grid-table" width="100%">
            <tr>
                <td colspan="2" style="border-bottom: 1.5px solid black; text-align: right; font-size: 9px;">Page {{ $page3Num }} of {{ $totalPages }}</td>
            </tr>
            <tr>
                <td style="width:50%; padding-right: 8px;">
                    <table class="inner-table">
                        <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell">{{ $certificate['certificate_number'] ?? '--' }}</td></tr>
                        <tr><td class="label">Date of Calibration</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['calibration_date']) ? \Carbon\Carbon::parse($certificate['calibration_date'])->format('d-M-y') : '--' }}</td></tr>
                    </table>
                </td>
                <td style="width:50%;">
                    <table class="inner-table">
                        <tr><td class="label">Date of Issue</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['issue_date']) ? \Carbon\Carbon::parse($certificate['issue_date'])->format('d-M-y') : '--' }}</td></tr>
                        <tr><td class="label">Recom. Due Date</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['next_calibration_date']) ? \Carbon\Carbon::parse($certificate['next_calibration_date'])->format('d-M-y') : '--' }}</td></tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <tr>
                <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Calibration Results (Cont.) :</span></td>
            </tr>

            <!-- D) Dimension -->
            @if(!$dimOnPage2 && !empty($dimension_data) && count($dimension_data) > 0)
            <tr>
                <td colspan="2" style="padding-top: 0;">
                    <div class="test-title">D) Dimension* :</div>
                    <table class="results-table" width="100%">
                        <thead>
                        <tr><th>S.No.</th><th>Parameter</th><th>Specified Reading (mm)</th><th>Observed Reading (mm)</th><th>Error (mm)</th><th>Uncertainty(±) (mm)</th></tr>
                        </thead>
                        <tbody>
                        @foreach($dimension_data as $index => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item['parameter'] ?? '' }}</td>
                                <td>{{ $item['specified'] ?? '' }}{{ !empty($item['tolerance']) ? ' ± ' . $item['tolerance'] : '' }}</td>
                                <td>{{ is_numeric($item['observed'] ?? null) ? number_format((float)$item['observed'], $decimalPlaces) : ($item['observed'] ?? '') }}</td>
                                <td>{{ is_numeric($item['error'] ?? null) ? number_format((float)$item['error'], $decimalPlaces) : ($item['error'] ?? '') }}</td>
                                <td>{{ is_numeric($item['uncertainty'] ?? null) ? number_format((float)$item['uncertainty'], 2) : ($item['uncertainty'] ?? '') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endif

            <!-- E) Volume -->
            @if(!empty($volume_data) && count($volume_data) > 0)
            <tr>
                <td colspan="2" style="padding-top: 2px;">
                    <div class="test-title">E) Volume* :</div>
                    <table class="results-table" width="100%">
                        <thead>
                        <tr><th>S.No.</th><th>Parameter</th><th>Specified Reading (ml)</th><th>Observed Reading (ml)</th><th>Error (ml)</th></tr>
                        </thead>
                        <tbody>
                        @foreach($volume_data as $index => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item['parameter'] ?? '' }}</td>
                                <td>{{ $item['specified'] ?? '' }}{{ !empty($item['tolerance']) ? ' ± ' . $item['tolerance'] : '' }}</td>
                                <td>{{ is_numeric($item['observed'] ?? null) ? number_format((float)$item['observed'], $decimalPlaces) : ($item['observed'] ?? '') }}</td>
                                <td>{{ is_numeric($item['error'] ?? null) ? number_format((float)$item['error'], $decimalPlaces) : ($item['error'] ?? '') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endif

            <!-- F) Pressure -->
            @if(!empty($pressure_data) && count($pressure_data) > 0)
            <tr>
                <td colspan="2" style="padding-top: 2px;">
                    <div class="test-title">F) Pressure :</div>
                    <table class="results-table" width="100%">
                        <thead>
                        <tr><th>S.No.</th><th>Specified Reading</th><th>Observed Reading</th><th>Error</th><th>Uncertainty(±)</th></tr>
                        </thead>
                        <tbody>
                        @foreach($pressure_data as $index => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item['specified'] ?? '' }}</td>
                                <td>{{ $item['observed'] ?? '' }}</td>
                                <td>{{ $item['error'] ?? '' }}</td>
                                <td>{{ is_numeric($item['uncertainty'] ?? null) ? number_format((float)$item['uncertainty'], 2) : ($item['uncertainty'] ?? '') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endif

            @if(!empty($notes) && count($notes) > 0)
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Notes :</span></td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 0;">
                    <ul class="remarks-list" style="margin: 0; padding-left: 15px;">
                        @foreach($notes as $nIndex => $noteItem)
                            @if(trim($noteItem))
                                <li>{{ $loop->iteration }}. {{ trim($noteItem) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </td>
            </tr>
            @endif

            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
                <td colspan="2" style="padding-top: 10px;">
                    <table class="signature-section" width="100%">
                        <tr>
                            <td width="50%">
                                <div class="signature-line"></div>
                                Authorized Signatory: {{ $certificate['authorized_signatory'] ?? 'Afzal Hussain' }}<br>
                                Designation: {{ $certificate['authorized_designation'] ?? 'QM' }}
                            </td>
                            <td width="50%">
                                <div class="signature-line"></div>
                                Calibrated By: {{ $certificate['calibrated_by'] ?? 'Md. Tufajjal Miah' }}<br>
                                Designation: {{ $certificate['calibrated_designation'] ?? 'Sr. Calibration Engineer' }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <!-- Footer with local base64 SVG QR Code -->
    <table class="page-footer-table" width="100%">
        <tr>
            <td style="width:75%; font-size:8px; color:#555; text-align:left;">
                --- End of Certificate ---
            </td>
            <td style="width:25%; text-align:right;">
                @if(!empty($qrCodeBase64))
                    <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="60" height="60" style="display:inline-block; vertical-align:middle;">
                @endif
            </td>
        </tr>
    </table>
</div>
@endif

</body>
</html>
