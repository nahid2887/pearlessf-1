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

        /* Standard details table */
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
            background-color: #f2f2f2;
            font-weight: 700;
            font-size: 8px;
        }

        /* Results table */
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
            background-color: #f2f2f2;
            font-weight: 700;
            font-size: 8px;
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
    $selectedParams = $selected_parameters ?? ['speed', 'time', 'temperature', 'volume', 'pressure'];
    $hasSpeed = in_array('speed', $selectedParams) && !empty($speed_data);
    $hasTime = in_array('time', $selectedParams) && !empty($time_data);
    $hasTemp = in_array('temperature', $selectedParams) && !empty($temperature_data);
    $hasVol = in_array('volume', $selectedParams) && !empty($volume_data);
    $hasPressure = in_array('pressure', $selectedParams) && !empty($pressure_data);

    // Group time data by point
    $groupedTimeData = [];
    if (!empty($time_data)) {
        foreach ($time_data as $row) {
            $pt = $row['point'] ?? 1;
            $groupedTimeData[$pt][] = $row;
        }
    }

    $activeCount = ($hasSpeed ? 1 : 0) + ($hasTime ? 1 : 0) + ($hasTemp ? 1 : 0) + ($hasVol ? 1 : 0) + ($hasPressure ? 1 : 0);
    $totalPages = ($activeCount <= 2) ? 2 : 3;
    $extraOnPage2 = ($activeCount <= 2);
@endphp

    <!-- ==================== PAGE 1 : CERTIFICATE DETAILS ==================== -->
    <div class="page">
        <div class="page-content">
            <table class="header-table" width="100%">
                <tr>
                    <td class="logo-cell" style="width: 25%; text-align: left;">
                        @if(!isset($show_left_logo) || $show_left_logo)
                            @if(file_exists(public_path('backend/assets/images/logo.png')))
                                <img src="{{ public_path('backend/assets/images/logo.png') }}" class="logo-img" alt="PCSL Logo">
                            @elseif(file_exists(public_path('favicon.png')))
                                <img src="{{ public_path('favicon.png') }}" class="logo-img" alt="Logo">
                            @elseif(file_exists(public_path('assets/dist/img/logo.png')))
                                <img src="{{ public_path('assets/dist/img/logo.png') }}" class="logo-img" alt="Logo">
                            @endif
                        @endif
                    </td>
                    <td class="title-cell" style="width: 50%; text-align: center;">
                        @if(!isset($show_header_title) || $show_header_title)
                            <h1 class="main-title">Calibration Certificate</h1>
                            <div class="subtitle">PEERLESS CALIBRATION SERVICES LTD.</div>
                        @endif
                    </td>
                    <td class="right-logo-cell" style="width: 25%; text-align: right;">
                        @if(!isset($show_right_logo) || $show_right_logo)
                            @if(file_exists(public_path('backend/assets/images/accreditation.png')))
                                <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img" style="float:right;" alt="Accreditation Logo">
                            @elseif(file_exists(public_path('OIP.png')))
                                <img src="{{ public_path('OIP.png') }}" class="logo-img" style="float:right;" alt="Accreditation Logo">
                            @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                                <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" style="float:right;" alt="Accreditation Logo">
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
                    <td style="width: 50%; padding-right: 8px;">
                        <table class="inner-table">
                            <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell font-bold">{{ $certificate['certificate_number'] ?? 'PCSL-CAL-' . date('Ymd') }}</td></tr>
                            <tr><td class="label">Date of calibration</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['calibration_date']) ? \Carbon\Carbon::parse($certificate['calibration_date'])->format('d F Y') : date('d F Y') }}</td></tr>
                        </table>
                    </td>
                    <td style="width: 50%;">
                        <table class="inner-table">
                            <tr><td class="label">Date of Issue</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['issue_date']) ? \Carbon\Carbon::parse($certificate['issue_date'])->format('d-M-y') : date('d-M-y') }}</td></tr>
                            <tr><td class="label">Recom. Due Date</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['next_calibration_date']) ? \Carbon\Carbon::parse($certificate['next_calibration_date'])->format('d-M-y') : date('d-M-y', strtotime('+1 year')) }}</td></tr>
                        </table>
                    </td>
                </tr>
                <tr class="separator-row"><td colspan="2"></td></tr>

                <tr>
                    <td style="width: 50%; vertical-align: top;">
                        <table class="inner-table">
                            <tr><td colspan="3"><span class="subheading">Customer Details</span></td></tr>
                            <tr><td colspan="3" class="value-cell address-text">{{ $certificate['company_name'] ?? 'Customer Name' }}@if($showCompanyAddress && !empty($certificate['company_address']))<br>{{ $certificate['company_address'] }}@endif</td></tr>
                        </table>
                    </td>
                    <td style="width: 50%; vertical-align: top;">
                        <table class="inner-table">
                            <tr><td class="label">Receipt No</td><td class="colon-cell">:</td><td class="value-cell">{{ $certificate['receipt_no'] ?? '--' }}</td></tr>
                            <tr><td class="label">Date of Receipt</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['receipt_date']) ? \Carbon\Carbon::parse($certificate['receipt_date'])->format('d-M-y') : '--' }}</td></tr>
                            <tr><td class="label">Calibrated at</td><td class="colon-cell">:</td><td class="value-cell">{{ ucfirst($certificate['calibrated_at'] ?? 'onsite') }} ({{ $certificate['location'] ?? 'Physical Lab' }})</td></tr>
                            <tr><td class="label">Condition On Receipt</td><td class="colon-cell">:</td><td class="value-cell">{{ $certificate['condition_on_receipt'] ?? 'Satisfactory' }}</td></tr>
                            <tr><td class="label">Location</td><td class="colon-cell">:</td><td class="value-cell">{{ $certificate['location'] ?? 'In-House Lab' }}</td></tr>
                        </table>
                    </td>
                </tr>
                <tr class="separator-row"><td colspan="2"></td></tr>

                <tr>
                    <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Details of Unit Under Calibration :</span></td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 0;">
                        <table style="width:100%; border-collapse: collapse; font-size:9px;">
                            <tr>
                                <td style="width: 18%; padding: 2px 2px 2px 0; font-weight: 700;">Description</td>
                                <td style="width: 2%; padding: 2px 0;">:</td>
                                <td style="width: 30%; padding: 2px 2px;">{{ $certificate['equipment_description'] ?? 'Speed-Time-Temp-Vol-Pressure Apparatus' }}</td>
                                <td style="width: 15%; padding: 2px 2px; font-weight: 700;">Make</td>
                                <td style="width: 2%; padding: 2px 0;">:</td>
                                <td style="width: 33%; padding: 2px 2px;">{{ $certificate['make'] ?? '--' }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 2px 2px 0; font-weight: 700;">Range</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">
                                    @if(!empty($certificate['range']))
                                        {{ $certificate['range'] }}
                                    @elseif(isset($certificate['range_min']) && isset($certificate['range_max']))
                                        {{ $certificate['range_min'] }} {{ $certificate['range_min_unit'] ?? '' }} to {{ $certificate['range_max'] }} {{ $certificate['range_max_unit'] ?? '' }}
                                    @else
                                        As per Report
                                    @endif
                                </td>
                                <td style="padding: 2px 2px; font-weight: 700;">Model No.</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">{{ $certificate['model_no'] ?? '--' }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 2px 2px 0; font-weight: 700;">Least Count</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">{{ $certificate['least_count'] ?? 'As per Report' }}</td>
                                <td style="padding: 2px 2px; font-weight: 700;">Serial No.</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">{{ $certificate['serial_no'] ?? '--' }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 2px 2px 0; font-weight: 700;">Class / Type</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">{{ $certificate['equipment_class'] ?? 'Standard' }}</td>
                                <td style="padding: 2px 2px; font-weight: 700;">Identification No.</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">{{ $certificate['identification_no'] ?? '--' }}</td>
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
                                        <td>{{ $inst['name'] ?? '-' }}</td>
                                        <td>{{ $inst['sr_id'] ?? '-' }}</td>
                                        <td>{{ !empty($inst['valid_upto']) ? date('d-M-y', strtotime($inst['valid_upto'])) : '-' }}</td>
                                        <td>{{ $inst['traceability'] ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td>Digital Tachometer / Standard Timer / Pressure Gauge</td>
                                    <td>PCSL_ET_10 / PCSL_PS_02</td>
                                    <td>31-Dec-2026</td>
                                    <td>Transcal Technologies LLP / NABL</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                        <div style="margin-top: 4px; display: flex; flex-wrap: wrap; gap: 10px; align-items: baseline; padding-top: 3px; border-top: 1.5px solid black;">
                            <div><strong>Work Instruction No. :</strong> {{ $certificate['work_instruction_no'] ?? 'WI-STTVP-01' }} &nbsp;&nbsp;|&nbsp;&nbsp; <strong>Ref. Standard No. :</strong> {{ $certificate['reference_standard'] ?? 'ISO / ASTM / In-House' }}</div>
                        </div>
                        <div style="margin-top: 3px; border-top: 1.5px solid black; padding-top: 2px;">
                            <strong>Environmental Details:</strong> Temperature : {{ $certificate['ambient_temperature'] ?? '25.0' }} °C &nbsp;|&nbsp; Relative Humidity : {{ $certificate['ambient_humidity'] ?? '50.0' }} % RH
                        </div>
                    </td>
                </tr>
                <tr class="separator-row"><td colspan="2"></td></tr>

                <tr>
                    <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Remarks &amp; Notes :</span></td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 0;">
                        @if(!empty($remarks) && count($remarks) > 0)
                            <strong style="font-size: 8.5px;">Remarks:</strong>
                            <ul class="remarks-list" style="margin: 0; padding-left: 15px;">
                                @foreach($remarks as $rmk)
                                    <li>{{ $loop->iteration }}. {{ $rmk }}</li>
                                @endforeach
                            </ul>
                        @else
                            <ul class="remarks-list" style="margin: 0; padding-left: 15px;">
                                <li>1. The calibration results reported in this certificate apply only to the item tested.</li>
                                <li>2. The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.</li>
                            </ul>
                        @endif
                        @if(!empty($notes) && count($notes) > 0)
                            <strong style="font-size: 8.5px; margin-top: 3px; display: inline-block;">Notes:</strong>
                            <ul class="remarks-list" style="margin: 0; padding-left: 15px;">
                                @foreach($notes as $nt)
                                    <li>{{ $loop->iteration }}. {{ $nt }}</li>
                                @endforeach
                            </ul>
                        @endif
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
                                    Designation: {{ $certificate['authorized_designation'] ?? 'Quality Manager' }}
                                </td>
                                <td width="50%">
                                    <div class="signature-line"></div>
                                    Calibrated By: {{ $certificate['calibrated_by'] ?? 'Md. Maphi' }}<br>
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
                        <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="55" height="55" style="display:inline-block; vertical-align:middle;">
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- ==================== PAGE 2 : CALIBRATION RESULTS ==================== -->
    <div class="page">
        <div class="page-content">
            <table class="header-table" width="100%">
                <tr>
                    <td class="logo-cell" style="width: 25%; text-align: left;">
                        @if(!isset($show_left_logo) || $show_left_logo)
                            @if(file_exists(public_path('backend/assets/images/logo.png')))
                                <img src="{{ public_path('backend/assets/images/logo.png') }}" class="logo-img" alt="PCSL Logo">
                            @elseif(file_exists(public_path('favicon.png')))
                                <img src="{{ public_path('favicon.png') }}" class="logo-img" alt="Logo">
                            @elseif(file_exists(public_path('assets/dist/img/logo.png')))
                                <img src="{{ public_path('assets/dist/img/logo.png') }}" class="logo-img" alt="Logo">
                            @endif
                        @endif
                    </td>
                    <td class="title-cell" style="width: 50%; text-align: center;">
                        @if(!isset($show_header_title) || $show_header_title)
                            <h1 class="main-title">Calibration Certificate</h1>
                            <div class="subtitle">PEERLESS CALIBRATION SERVICES LTD.</div>
                        @endif
                    </td>
                    <td class="right-logo-cell" style="width: 25%; text-align: right;">
                        @if(!isset($show_right_logo) || $show_right_logo)
                            @if(file_exists(public_path('backend/assets/images/accreditation.png')))
                                <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img" style="float:right;" alt="Accreditation Logo">
                            @elseif(file_exists(public_path('OIP.png')))
                                <img src="{{ public_path('OIP.png') }}" class="logo-img" style="float:right;" alt="Accreditation Logo">
                            @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                                <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" style="float:right;" alt="Accreditation Logo">
                            @endif
                        @endif
                    </td>
                </tr>
            </table>

            <table class="grid-table" width="100%">
                <tr>
                    <td colspan="2" style="border-bottom: 1.5px solid black; text-align: right; font-size: 9px;">Page 2 of {{ $totalPages }}</td>
                </tr>
                <tr>
                    <td style="width: 50%; padding-right: 8px;">
                        <table class="inner-table">
                            <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell font-bold">{{ $certificate['certificate_number'] ?? '--' }}</td></tr>
                            <tr><td class="label">Date of Calibration</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['calibration_date']) ? \Carbon\Carbon::parse($certificate['calibration_date'])->format('d-M-y') : '--' }}</td></tr>
                        </table>
                    </td>
                    <td style="width: 50%;">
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

                <!-- A) Speed Check -->
                @if($hasSpeed)
                <tr>
                    <td colspan="2" style="padding-top: 0;">
                        <div class="test-title">A) Speed Check (r/min) :</div>
                        <table class="results-table" width="100%">
                            <thead>
                                <tr>
                                    <th style="width: 6%;">S.No.</th>
                                    <th style="width: 18%;">Specified (r/min)</th>
                                    <th style="width: 13%;">Observed R1</th>
                                    <th style="width: 13%;">Observed R2</th>
                                    <th style="width: 13%;">Observed R3</th>
                                    <th style="width: 13%;">True Value (r/min)</th>
                                    <th style="width: 12%;">Error (r/min)</th>
                                    <th style="width: 12%;">Uncertainty (±)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($speed_data as $sRow)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ is_numeric($sRow['specified'] ?? null) ? number_format((float)$sRow['specified'], 2) : ($sRow['specified'] ?? '--') }}</td>
                                        <td>{{ is_numeric($sRow['r1'] ?? null) ? number_format((float)$sRow['r1'], 2) : ($sRow['r1'] ?? '--') }}</td>
                                        <td>{{ is_numeric($sRow['r2'] ?? null) ? number_format((float)$sRow['r2'], 2) : ($sRow['r2'] ?? '--') }}</td>
                                        <td>{{ is_numeric($sRow['r3'] ?? null) ? number_format((float)$sRow['r3'], 2) : ($sRow['r3'] ?? '--') }}</td>
                                        <td>{{ is_numeric($sRow['true_value'] ?? null) ? number_format((float)$sRow['true_value'], 2) : ($sRow['true_value'] ?? '--') }}</td>
                                        <td>{{ is_numeric($sRow['error'] ?? null) ? number_format((float)$sRow['error'], 2) : ($sRow['error'] ?? '--') }}</td>
                                        <td>{{ $sRow['uncertainty'] ?? '--' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                @endif

                <!-- B) Time Check -->
                @if($hasTime)
                <tr>
                    <td colspan="2" style="padding-top: 2px;">
                        <div class="test-title">B) Time Check :</div>
                        <table class="results-table" width="100%">
                            <thead>
                                <tr>
                                    <th style="width: 12%;">Point</th>
                                    <th style="width: 15%;">Channel</th>
                                    <th style="width: 25%;">Specified (s)</th>
                                    <th style="width: 25%;">Measured (s)</th>
                                    <th style="width: 23%;">Error (s)</th>
                                    <th style="width: 20%;">Uncertainty (±)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($groupedTimeData as $pointNum => $rows)
                                    @foreach($rows as $tIdx => $tRow)
                                        <tr>
                                            @if($tIdx === 0)
                                                <td rowspan="{{ count($rows) }}" style="vertical-align: middle; font-weight: bold;">Point {{ $pointNum }}</td>
                                            @endif
                                            <td>{{ $tRow['channel'] ?? 'Ch ' . ($tIdx + 1) }}</td>
                                            <td>{{ $tRow['specified'] ?? '--' }}</td>
                                            <td>{{ $tRow['measured'] ?? ($tRow['observed'] ?? '--') }}</td>
                                            <td>{{ $tRow['error'] ?? '--' }}</td>
                                            <td>{{ $tRow['uncertainty'] ?? '--' }}</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                @endif

                <!-- C) Temperature Check -->
                @if($hasTemp)
                <tr>
                    <td colspan="2" style="padding-top: 2px;">
                        <div class="test-title">C) Temperature Check (°C) :</div>
                        <table class="results-table" width="100%">
                            <thead>
                                <tr>
                                    <th style="width: 8%;">S.No.</th>
                                    <th style="width: 25%;">Specified (°C)</th>
                                    <th style="width: 25%;">Observed (°C)</th>
                                    <th style="width: 22%;">Error (°C)</th>
                                    <th style="width: 20%;">Uncertainty (±)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($temperature_data as $tmpRow)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ is_numeric($tmpRow['specified'] ?? null) ? number_format((float)$tmpRow['specified'], 2) : ($tmpRow['specified'] ?? '--') }}</td>
                                        <td>{{ is_numeric($tmpRow['observed'] ?? null) ? number_format((float)$tmpRow['observed'], 2) : ($tmpRow['observed'] ?? '--') }}</td>
                                        <td>{{ is_numeric($tmpRow['error'] ?? null) ? number_format((float)$tmpRow['error'], 2) : ($tmpRow['error'] ?? '--') }}</td>
                                        <td>{{ $tmpRow['uncertainty'] ?? '--' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                @endif

                <!-- D/E) Volume & Pressure on Page 2 if 2-page mode -->
                @if($extraOnPage2 && $hasVol)
                <tr>
                    <td colspan="2" style="padding-top: 2px;">
                        <div class="test-title">D) Volume Check (ml) :</div>
                        <table class="results-table" width="100%">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">S.No.</th>
                                    <th style="width: 30%;">Parameter</th>
                                    <th style="width: 25%;">Specified Value (ml)</th>
                                    <th style="width: 20%;">Observed Value (ml)</th>
                                    <th style="width: 15%;">Error (ml)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($volume_data as $vRow)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $vRow['parameter'] ?? 'Volume' }}</td>
                                        <td>{{ $vRow['specified'] ?? '--' }}</td>
                                        <td>{{ $vRow['observed'] ?? '--' }}</td>
                                        <td>{{ $vRow['error'] ?? '--' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                @endif

                @if($extraOnPage2 && $hasPressure)
                <tr>
                    <td colspan="2" style="padding-top: 2px;">
                        <div class="test-title">{{ $hasVol ? 'E' : 'D' }}) Pressure Check ({{ $pressure_unit ?? 'bar' }}) :</div>
                        <table class="results-table" width="100%">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">S.No.</th>
                                    <th style="width: 25%;">Applied ({{ $pressure_unit ?? 'bar' }})</th>
                                    <th style="width: 25%;">Observed ({{ $pressure_unit ?? 'bar' }})</th>
                                    <th style="width: 20%;">Error ({{ $pressure_unit ?? 'bar' }})</th>
                                    <th style="width: 20%;">Uncertainty (±)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pressure_data as $pRow)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $pRow['applied'] ?? '--' }}</td>
                                        <td>{{ $pRow['observed'] ?? '--' }}</td>
                                        <td>{{ $pRow['error'] ?? '--' }}</td>
                                        <td>{{ $pRow['uncertainty'] ?? '--' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                @endif

                @if($totalPages == 2)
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
                                    Designation: {{ $certificate['authorized_designation'] ?? 'Quality Manager' }}
                                </td>
                                <td width="50%">
                                    <div class="signature-line"></div>
                                    Calibrated By: {{ $certificate['calibrated_by'] ?? 'Md. Maphi' }}<br>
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
                    {{ $totalPages == 2 ? '--- End of Certificate ---' : 'This certificate shall not be reproduced except in full, without written approval of the laboratory.' }}
                </td>
                <td style="width:25%; text-align:right;">
                    @if(!empty($qrCodeBase64))
                        <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="55" height="55" style="display:inline-block; vertical-align:middle;">
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- ==================== PAGE 3 : REMAINING TESTS (IF 3-PAGE MODE) ==================== -->
    @if($totalPages == 3)
    <div class="page">
        <div class="page-content">
            <table class="header-table" width="100%">
                <tr>
                    <td class="logo-cell" style="width: 25%; text-align: left;">
                        @if(!isset($show_left_logo) || $show_left_logo)
                            @if(file_exists(public_path('backend/assets/images/logo.png')))
                                <img src="{{ public_path('backend/assets/images/logo.png') }}" class="logo-img" alt="PCSL Logo">
                            @elseif(file_exists(public_path('favicon.png')))
                                <img src="{{ public_path('favicon.png') }}" class="logo-img" alt="Logo">
                            @elseif(file_exists(public_path('assets/dist/img/logo.png')))
                                <img src="{{ public_path('assets/dist/img/logo.png') }}" class="logo-img" alt="Logo">
                            @endif
                        @endif
                    </td>
                    <td class="title-cell" style="width: 50%; text-align: center;">
                        @if(!isset($show_header_title) || $show_header_title)
                            <h1 class="main-title">Calibration Certificate</h1>
                            <div class="subtitle">PEERLESS CALIBRATION SERVICES LTD.</div>
                        @endif
                    </td>
                    <td class="right-logo-cell" style="width: 25%; text-align: right;">
                        @if(!isset($show_right_logo) || $show_right_logo)
                            @if(file_exists(public_path('backend/assets/images/accreditation.png')))
                                <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img" style="float:right;" alt="Accreditation Logo">
                            @elseif(file_exists(public_path('OIP.png')))
                                <img src="{{ public_path('OIP.png') }}" class="logo-img" style="float:right;" alt="Accreditation Logo">
                            @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                                <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" style="float:right;" alt="Accreditation Logo">
                            @endif
                        @endif
                    </td>
                </tr>
            </table>

            <table class="grid-table" width="100%">
                <tr>
                    <td colspan="2" style="border-bottom: 1.5px solid black; text-align: right; font-size: 9px;">Page 3 of {{ $totalPages }}</td>
                </tr>
                <tr>
                    <td style="width: 50%; padding-right: 8px;">
                        <table class="inner-table">
                            <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell font-bold">{{ $certificate['certificate_number'] ?? '--' }}</td></tr>
                            <tr><td class="label">Date of Calibration</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($certificate['calibration_date']) ? \Carbon\Carbon::parse($certificate['calibration_date'])->format('d-M-y') : '--' }}</td></tr>
                        </table>
                    </td>
                    <td style="width: 50%;">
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

                <!-- D) Volume Check -->
                @if($hasVol)
                <tr>
                    <td colspan="2" style="padding-top: 0;">
                        <div class="test-title">D) Volume Check (ml) :</div>
                        <table class="results-table" width="100%">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">S.No.</th>
                                    <th style="width: 30%;">Parameter</th>
                                    <th style="width: 25%;">Specified Value (ml)</th>
                                    <th style="width: 20%;">Observed Value (ml)</th>
                                    <th style="width: 15%;">Error (ml)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($volume_data as $vRow)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $vRow['parameter'] ?? 'Volume' }}</td>
                                        <td>{{ $vRow['specified'] ?? '--' }}</td>
                                        <td>{{ $vRow['observed'] ?? '--' }}</td>
                                        <td>{{ $vRow['error'] ?? '--' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                @endif

                <!-- E) Pressure Check -->
                @if($hasPressure)
                <tr>
                    <td colspan="2" style="padding-top: 2px;">
                        <div class="test-title">{{ $hasVol ? 'E' : 'D' }}) Pressure Check ({{ $pressure_unit ?? 'bar' }}) :</div>
                        <table class="results-table" width="100%">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">S.No.</th>
                                    <th style="width: 25%;">Applied ({{ $pressure_unit ?? 'bar' }})</th>
                                    <th style="width: 25%;">Observed ({{ $pressure_unit ?? 'bar' }})</th>
                                    <th style="width: 20%;">Error ({{ $pressure_unit ?? 'bar' }})</th>
                                    <th style="width: 20%;">Uncertainty (±)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pressure_data as $pRow)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $pRow['applied'] ?? '--' }}</td>
                                        <td>{{ $pRow['observed'] ?? '--' }}</td>
                                        <td>{{ $pRow['error'] ?? '--' }}</td>
                                        <td>{{ $pRow['uncertainty'] ?? '--' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                @endif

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
                                    Designation: {{ $certificate['authorized_designation'] ?? 'Quality Manager' }}
                                </td>
                                <td width="50%">
                                    <div class="signature-line"></div>
                                    Calibrated By: {{ $certificate['calibrated_by'] ?? 'Md. Maphi' }}<br>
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
                        <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="55" height="55" style="display:inline-block; vertical-align:middle;">
                    @endif
                </td>
            </tr>
        </table>
    </div>
    @endif

</body>
</html>
