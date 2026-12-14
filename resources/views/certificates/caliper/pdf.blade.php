<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Calibration Certificate - {{ $certificate_number ?? 'Certificate' }}</title>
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
    $finalQr = !empty($qrCodeBase64) ? $qrCodeBase64 : (!empty($qr_code) ? $qr_code : '');
    $fChecks = !empty($functional_checks) ? $functional_checks : (!empty($visual_checks) ? $visual_checks : []);
    $tPoints = !empty($test_points) ? $test_points : (!empty($points) ? $points : []);
    $stdInstruments = !empty($standard_instruments) ? $standard_instruments : [];
    $remarksList = !empty($remarks) ? $remarks : [];
    $notesList = !empty($notes) ? $notes : [];

    $showLeft = isset($show_left_logo) ? $show_left_logo : (isset($include_left_logo) ? $include_left_logo : true);
    $showRight = isset($show_right_logo) ? $show_right_logo : (isset($include_right_logo) ? $include_right_logo : true);
    $showTitle = isset($show_header_title) ? $show_header_title : (isset($include_header_title) ? $include_header_title : true);
    $showCompanyAddress = isset($show_company_address) ? filter_var($show_company_address, FILTER_VALIDATE_BOOLEAN) : (isset($include_company_address) ? filter_var($include_company_address, FILTER_VALIDATE_BOOLEAN) : true);
    $uncVal = isset($uncertainty['expanded_um']) ? $uncertainty['expanded_um'] : (isset($expanded_uncertainty) ? $expanded_uncertainty : 5.92);
    $lcUnit = $least_count_unit ?? 'mm';
    $lcVal = isset($least_count) && is_numeric($least_count) ? number_format((float)$least_count, 2) : ($least_count ?? '0.01');

    $certNo = $certificate_number ?? '--';
    $calDateStr = isset($calibration_date) ? ($calibration_date instanceof \DateTimeInterface ? $calibration_date->format('d F Y') : date('d F Y', strtotime($calibration_date))) : date('d F Y');
    $calDateShort = isset($calibration_date) ? ($calibration_date instanceof \DateTimeInterface ? $calibration_date->format('d-M-y') : date('d-M-y', strtotime($calibration_date))) : date('d-M-y');
    $issDateShort = isset($issue_date) ? ($issue_date instanceof \DateTimeInterface ? $issue_date->format('d-M-y') : date('d-M-y', strtotime($issue_date))) : date('d-M-y');
    $dueDateShort = isset($next_calibration_date) ? ($next_calibration_date instanceof \DateTimeInterface ? $next_calibration_date->format('d-M-y') : date('d-M-y', strtotime($next_calibration_date))) : date('d-M-y', strtotime('+1 year'));
    $recDateShort = isset($receipt_date) ? ($receipt_date instanceof \DateTimeInterface ? $receipt_date->format('d-M-y') : date('d-M-y', strtotime($receipt_date))) : '--';
    $chDateShort = isset($challan_date) && $challan_date ? ($challan_date instanceof \DateTimeInterface ? $challan_date->format('d-M-y') : date('d-M-y', strtotime($challan_date))) : '';
@endphp

    <!-- ==================== PAGE 1 ==================== -->
    <div class="page">
        <div class="page-content">
            <table class="header-table" width="100%">
                <tr>
                    <td class="logo-cell" style="width:25%; text-align:left;">
                        @if($showLeft)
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
                        @if($showTitle)
                            <h1 class="main-title">Calibration Certificate</h1>
                            <div class="subtitle">PEERLESS CALIBRATION SERVICES LTD.</div>
                        @endif
                    </td>
                    <td class="right-logo-cell" style="width:25%; text-align:right;">
                        @if($showRight)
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
                    <td colspan="2" style="border-bottom: 1.5px solid black; text-align: right; font-size: 9px;">Page 1 of 2</td>
                </tr>
                <tr>
                    <td style="width:50%; padding-right: 8px;">
                        <table class="inner-table">
                            <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell font-bold">{{ $certNo }}</td></tr>
                            <tr><td class="label">Date of calibration</td><td class="colon-cell">:</td><td class="value-cell">{{ $calDateStr }}</td></tr>
                        </table>
                    </td>
                    <td style="width:50%;">
                        <table class="inner-table">
                            <tr><td class="label">Date of Issue</td><td class="colon-cell">:</td><td class="value-cell">{{ $issDateShort }}</td></tr>
                            <tr><td class="label">Recom. Due Date</td><td class="colon-cell">:</td><td class="value-cell">{{ $dueDateShort }}</td></tr>
                        </table>
                    </td>
                </tr>
                <tr class="separator-row"><td colspan="2"></td></tr>

                <tr>
                    <td style="width:50%; vertical-align: top;">
                        <table class="inner-table">
                            <tr><td colspan="3"><span class="subheading">Customer Details</span></td></tr>
                            <tr><td colspan="3" class="value-cell address-text">{{ $company_name ?? '--' }}@if($showCompanyAddress && !empty($company_address))<br>{{ $company_address }}@endif</td></tr>
                        </table>
                    </td>
                    <td style="width:50%; vertical-align: top;">
                        <table class="inner-table">
                            <tr><td class="label">Receipt No</td><td class="colon-cell">:</td><td class="value-cell">{{ $receipt_no ?? '--' }}</td></tr>
                            <tr><td class="label">Date of Receipt</td><td class="colon-cell">:</td><td class="value-cell">{{ $recDateShort }}</td></tr>
                            <tr><td class="label">Calibrated at</td><td class="colon-cell">:</td><td class="value-cell">{{ $calibrated_at ?? 'Inhouse' }} ({{ $location ?? 'Inhouse-Lab' }})</td></tr>
                            <tr><td class="label">Condition On Receipt</td><td class="colon-cell">:</td><td class="value-cell">{{ $condition_on_receipt ?? 'Satisfactory' }}</td></tr>
                            <tr><td class="label">Challan No &amp; Date</td><td class="colon-cell">:</td><td class="value-cell">{{ $challan_no ?? '--' }}{{ $chDateShort ? ' dt. ' . $chDateShort : '' }}</td></tr>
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
                                <td style="width: 30%; padding: 2px 2px;">{{ $equipment_name ?? 'Digimatic Caliper' }}</td>
                                <td style="width: 15%; padding: 2px 2px; font-weight: 700;">Make</td>
                                <td style="width: 2%; padding: 2px 0;">:</td>
                                <td style="width: 33%; padding: 2px 2px;">{{ $make ?? '--' }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 2px 2px 0; font-weight: 700;">Range</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">{{ $range ?? '0 to 100 mm' }}</td>
                                <td style="padding: 2px 2px; font-weight: 700;">Model No.</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">{{ $model_no ?? '--' }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 2px 2px 0; font-weight: 700;">Least Count</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">{{ $lcVal }} {{ $lcUnit }}</td>
                                <td style="padding: 2px 2px; font-weight: 700;">Serial No.</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">{{ $serial_no ?? '--' }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 2px 2px 2px 0; font-weight: 700;">Accuracy</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">{{ $accuracy ?? '± 0.02 mm' }}</td>
                                <td style="padding: 2px 2px; font-weight: 700;">Identification No.</td>
                                <td style="padding: 2px 0;">:</td>
                                <td style="padding: 2px 2px;">{{ $identification_no ?? '--' }}</td>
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
                            @if(!empty($stdInstruments) && count($stdInstruments) > 0)
                                @foreach($stdInstruments as $inst)
                                    <tr>
                                        <td>{{ $inst['name'] ?? '--' }}</td>
                                        <td>{{ $inst['sr_id'] ?? '--' }}</td>
                                        <td>{{ !empty($inst['valid_upto']) ? date('d-M-y', strtotime($inst['valid_upto'])) : '--' }}</td>
                                        <td>{{ $inst['traceability'] ?? '--' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td>Caliper Checker / Gauge Block Set</td>
                                    <td>PCSL/CC/01</td>
                                    <td>31-Dec-2026</td>
                                    <td>NABL / TransCal</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                        <div style="margin-top: 4px; display: flex; flex-wrap: wrap; gap: 10px; align-items: baseline; padding-top: 3px; border-top: 1.5px solid black;">
                            <div><strong>Work Instruction No. :</strong> {{ $work_instruction_no ?? 'DM-01' }} &nbsp;&nbsp;|&nbsp;&nbsp; <strong>Ref. Standard No. :</strong> {{ $reference_standard ?? 'IS:3651-P1 & P2' }}</div>
                        </div>
                        <div style="margin-top: 3px; border-top: 1.5px solid black; padding-top: 2px;">
                            <strong>Environmental Details:</strong> Temperature : {{ $ambient_temperature ?? '20.4°C' }} &nbsp;|&nbsp; Relative Humidity : {{ $ambient_humidity ?? '50.7 %RH' }}
                        </div>
                    </td>
                </tr>
                <tr class="separator-row"><td colspan="2"></td></tr>

                <!-- Part 1: Visual / Functional Tests -->
                <tr>
                    <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Calibration Results (Part 1: Functional Checks) :</span></td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 0;">
                        <table class="standard-details-table" width="100%">
                            <thead>
                            <tr>
                                <th style="width: 10%; text-align: center;">Sr.No.</th>
                                <th style="width: 60%; text-align: left;">Parameter</th>
                                <th style="width: 30%; text-align: center;">Observed Value</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(!empty($fChecks) && count($fChecks) > 0)
                                @foreach($fChecks as $idx => $chk)
                                    <tr>
                                        <td style="text-align: center;">{{ $loop->iteration }}</td>
                                        <td>{{ $chk['parameter'] ?? '' }}</td>
                                        <td style="text-align: center;">{{ $chk['observed'] ?? ($chk['result'] ?? 'Satisfactory') }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr><td style="text-align: center;">1</td><td>Visual Inspection &amp; Zero Setting</td><td style="text-align: center;">Satisfactory</td></tr>
                                <tr><td style="text-align: center;">2</td><td>Main Scale &amp; Vernier / Digital Movement</td><td style="text-align: center;">Smooth</td></tr>
                                <tr><td style="text-align: center;">3</td><td>Locking Screw Functionality</td><td style="text-align: center;">Functional</td></tr>
                                <tr><td style="text-align: center;">4</td><td>Parallelism &amp; Flatness of Measuring Jaws</td><td style="text-align: center;">Within Tolerance</td></tr>
                            @endif
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr class="separator-row"><td colspan="2"></td></tr>

                <!-- Remarks & Notes -->
                <tr>
                    <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Remarks &amp; Notes :</span></td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 0;">
                        @if(!empty($remarksList) && count($remarksList) > 0)
                            <strong style="font-size: 8.5px;">Remarks:</strong>
                            <ul class="remarks-list" style="margin: 0; padding-left: 15px;">
                                @foreach($remarksList as $rem)
                                    <li>{{ $loop->iteration }}. {{ $rem }}</li>
                                @endforeach
                            </ul>
                        @else
                            <ul class="remarks-list" style="margin: 0; padding-left: 15px;">
                                <li>1. Reported readings are average of 3 consecutive readings.</li>
                                <li>2. The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.</li>
                            </ul>
                        @endif
                        @if(!empty($notesList) && count($notesList) > 0)
                            <strong style="font-size: 8.5px; margin-top: 3px; display: inline-block;">Notes:</strong>
                            <ul class="remarks-list" style="margin: 0; padding-left: 15px;">
                                @foreach($notesList as $nt)
                                    <li>{{ $loop->iteration }}. {{ $nt }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </td>
                </tr>
                <tr class="separator-row"><td colspan="2"></td></tr>

                <!-- Certification Approval -->
                <tr>
                    <td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Certification Approval :</span></td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 0;">
                        <table class="signature-section" width="100%">
                            <tr>
                                <td width="50%">
                                    <div class="signature-line"></div>
                                    Authorized Signatory: {{ $authorized_signatory ?? 'Afzal Hussain' }}<br>
                                    Designation: {{ $authorized_designation ?? 'QM' }}
                                </td>
                                <td width="50%">
                                    <div class="signature-line"></div>
                                    Calibrated By: {{ $calibrated_by ?? 'Md. Tufajjal Miah' }}<br>
                                    Designation: {{ $calibrated_designation ?? 'Sr. Calibration Engineer' }}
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
                    @if($showCompanyAddress)
                        <div style="font-size:7.5px; color:#444; margin-top:2px; line-height:1.2;">
                            <strong>Peerless Calibration Services Ltd.</strong> &bull; 2F, 8C &amp; 9C, Zoo Road, Section - 1, Mirpur, Dhaka - 1216, Bangladesh.
                        </div>
                    @endif
                </td>
                <td style="width:25%; text-align:right;">
                    @if(!empty($finalQr))
                        <img src="data:image/svg+xml;base64,{{ $finalQr }}" width="55" height="55" style="display:inline-block; vertical-align:middle;">
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- ==================== PAGE 2: PART 2 RESULTS ==================== -->
    <div class="page">
        <div class="page-content">
            <table class="header-table" width="100%">
                <tr>
                    <td class="logo-cell" style="width:25%; text-align:left;">
                        @if($showLeft)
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
                        @if($showTitle)
                            <h1 class="main-title">Calibration Results</h1>
                            <div class="subtitle">Certificate No.: {{ $certNo }}</div>
                        @endif
                    </td>
                    <td class="right-logo-cell" style="width:25%; text-align:right;">
                        @if($showRight)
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
                    <td colspan="2" style="border-bottom: 1.5px solid black; text-align: right; font-size: 9px;">Page 2 of 2</td>
                </tr>
                <tr>
                    <td style="width:50%; padding-right: 8px;">
                        <table class="inner-table">
                            <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell font-bold">{{ $certNo }}</td></tr>
                            <tr><td class="label">Date of Calibration</td><td class="colon-cell">:</td><td class="value-cell">{{ $calDateShort }}</td></tr>
                        </table>
                    </td>
                    <td style="width:50%;">
                        <table class="inner-table">
                            <tr><td class="label">Date of Issue</td><td class="colon-cell">:</td><td class="value-cell">{{ $issDateShort }}</td></tr>
                            <tr><td class="label">Recom. Due Date</td><td class="colon-cell">:</td><td class="value-cell">{{ $dueDateShort }}</td></tr>
                        </table>
                    </td>
                </tr>
                <tr class="separator-row"><td colspan="2"></td></tr>

                <tr>
                    <td colspan="2" style="padding-bottom: 0; padding-top: 3px;">
                        <span class="subheading">Calibration Results (Part 2: External &amp; Internal Jaws) :</span>
                        <span style="font-size: 8px; color: #555; margin-left: 6px;">All readings in mm</span>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 0;">
                        <table class="results-table" width="100%">
                            <thead>
                            <tr>
                                <th rowspan="2" style="width: 4%;">#</th>
                                <th rowspan="2" style="width: 12%;">Nominal (mm)</th>
                                <th rowspan="2" style="width: 14%;">Std. Reading (mm)</th>
                                <th colspan="4">Ext. Jaw Readings (mm)</th>
                                <th colspan="4">Int. Jaw Readings (mm)</th>
                            </tr>
                            <tr>
                                <th style="width: 8%;">R1</th>
                                <th style="width: 8%;">R2</th>
                                <th style="width: 8%;">R3</th>
                                <th style="width: 9%;">Dev</th>
                                <th style="width: 8%;">R1</th>
                                <th style="width: 8%;">R2</th>
                                <th style="width: 8%;">R3</th>
                                <th style="width: 9%;">Dev</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(!empty($tPoints) && count($tPoints) > 0)
                                @foreach($tPoints as $idx => $pt)
                                    @php
                                        $devExt = isset($pt['dev_ext']) ? (float)$pt['dev_ext'] : (isset($pt['error_ext']) ? (float)$pt['error_ext'] : 0.0);
                                        $devInt = isset($pt['dev_int']) ? (float)$pt['dev_int'] : (isset($pt['error_int']) ? (float)$pt['error_int'] : 0.0);
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="font-bold">{{ is_numeric($pt['nominal'] ?? null) ? number_format((float)$pt['nominal'], 2) : ($pt['nominal'] ?? '--') }}</td>
                                        <td>{{ is_numeric($pt['std'] ?? ($pt['specified'] ?? null)) ? number_format((float)($pt['std'] ?? $pt['specified']), 3) : ($pt['std'] ?? '--') }}</td>
                                        <td>{{ is_numeric($pt['r1_ext'] ?? null) ? number_format((float)$pt['r1_ext'], 2) : ($pt['r1_ext'] ?? '--') }}</td>
                                        <td>{{ is_numeric($pt['r2_ext'] ?? null) ? number_format((float)$pt['r2_ext'], 2) : ($pt['r2_ext'] ?? '--') }}</td>
                                        <td>{{ is_numeric($pt['r3_ext'] ?? null) ? number_format((float)$pt['r3_ext'], 2) : ($pt['r3_ext'] ?? '--') }}</td>
                                        <td class="font-bold">{{ sprintf("%+.3f", $devExt) }}</td>
                                        <td>{{ is_numeric($pt['r1_int'] ?? null) ? number_format((float)$pt['r1_int'], 2) : ($pt['r1_int'] ?? '--') }}</td>
                                        <td>{{ is_numeric($pt['r2_int'] ?? null) ? number_format((float)$pt['r2_int'], 2) : ($pt['r2_int'] ?? '--') }}</td>
                                        <td>{{ is_numeric($pt['r3_int'] ?? null) ? number_format((float)$pt['r3_int'], 2) : ($pt['r3_int'] ?? '--') }}</td>
                                        <td class="font-bold">{{ sprintf("%+.3f", $devInt) }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td>1</td><td class="font-bold">0.00</td><td>0.000</td><td>0.00</td><td>0.00</td><td>0.00</td>
                                    <td class="font-bold">+0.000</td><td>0.00</td><td>0.00</td><td>0.00</td><td class="font-bold">+0.000</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>

                        <!-- Uncertainty Summary Box -->
                        <div style="margin-top: 6px; padding: 4px 8px; border: 1px solid #000; background: #fafafa; font-size: 8.5px;">
                            <strong>Measurement Uncertainty:</strong><br>
                            The reported expanded uncertainty of measurement is <strong>± {{ number_format((float)$uncVal, 2) }} µm</strong> (± {{ number_format(((float)$uncVal) / 1000, 5) }} mm) at a coverage factor <strong>k = 2</strong> with a confidence level of approximately <strong>95.45%</strong> according to ISO/IEC Guide 98-3 (GUM).
                        </div>
                    </td>
                </tr>
                <tr class="separator-row"><td colspan="2"></td></tr>

                <!-- Certification Approval Page 2 -->
                <tr>
                    <td colspan="2" style="padding-bottom: 0; padding-top: 4px;"><span class="subheading">Certification Approval :</span></td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 0;">
                        <table class="signature-section" width="100%">
                            <tr>
                                <td width="50%">
                                    <div class="signature-line"></div>
                                    Authorized Signatory: {{ $authorized_signatory ?? 'Afzal Hussain' }}<br>
                                    Designation: {{ $authorized_designation ?? 'QM' }}
                                </td>
                                <td width="50%">
                                    <div class="signature-line"></div>
                                    Calibrated By: {{ $calibrated_by ?? 'Md. Tufajjal Miah' }}<br>
                                    Designation: {{ $calibrated_designation ?? 'Sr. Calibration Engineer' }}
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
                    @if(!empty($finalQr))
                        <img src="data:image/svg+xml;base64,{{ $finalQr }}" width="55" height="55" style="display:inline-block; vertical-align:middle;">
                    @endif
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
