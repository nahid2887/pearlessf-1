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

        .remarks-list {
            list-style-type: none;
            padding-left: 0;
            margin: 0;
            font-size: 7.8px;
            line-height: 1.2;
        }

        .remarks-list li {
            margin-bottom: 1px;
        }

        .signature-section {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            margin-bottom: 2px;
        }

        .signature-section td {
            border: none;
            padding: 0 4px;
            vertical-align: top;
            font-size: 8px;
        }

        .signature-line {
            border-top: 1px solid #000;
            width: 130px;
            margin-bottom: 2px;
            margin-top: 10px;
        }

        .page-footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3px;
            border-top: 1px dashed #999;
            padding-top: 2px;
        }

        .page-footer-table td {
            border: none;
            padding: 1px 2px;
            vertical-align: middle;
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
    $showLeft = isset($show_left_logo) ? $show_left_logo : (isset($include_left_logo) ? $include_left_logo : true);
    $showRight = isset($show_right_logo) ? $show_right_logo : (isset($include_right_logo) ? $include_right_logo : true);
    $showTitle = isset($show_header_title) ? $show_header_title : (isset($include_header_title) ? $include_header_title : true);
@endphp

<!-- PAGE 1 -->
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

        <!-- Main Bounded Grid Box -->
        <table class="grid-table">
            <tr>
                <td colspan="2" style="border-bottom: 1.5px solid black; text-align: right; font-size: 8.5px; font-weight: bold; padding: 2px 6px;">
                    Page 1 of 1
                </td>
            </tr>

            <!-- Top Metrology Dates -->
            <tr>
                <td style="width: 50%; padding-right: 6px;">
                    <table class="inner-table">
                        <tr><td class="label">Certificate No.</td><td class="colon-cell">:</td><td class="value-cell font-weight-bold">{{ $certificate_number ?? '--' }}</td></tr>
                        <tr><td class="label">Date of Calibration</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($calibration_date) ? \Carbon\Carbon::parse($calibration_date)->format('d-M-y') : '--' }}</td></tr>
                    </table>
                </td>
                <td style="width: 50%; padding-left: 6px;">
                    <table class="inner-table">
                        <tr><td class="label">Date of Issue</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($issue_date) ? \Carbon\Carbon::parse($issue_date)->format('d-M-y') : '--' }}</td></tr>
                        <tr><td class="label">Recom. Due Date</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($next_calibration_date) ? \Carbon\Carbon::parse($next_calibration_date)->format('d-M-y') : '--' }}</td></tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Customer & Receipt Details -->
            <tr>
                <td style="width: 50%; padding-right: 6px;">
                    <span class="subheading">Customer Details:</span>
                    <div class="address-text">
                        <strong>{{ $company_name ?? 'Client' }}</strong>
                        @if($showCompanyAddress && !empty($company_address))
                            <br>{!! nl2br(e($company_address)) !!}
                        @endif
                    </div>
                </td>
                <td style="width: 50%; padding-left: 6px;">
                    <table class="inner-table">
                        <tr><td class="label">Receipt No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $receipt_no ?? '--' }}</td></tr>
                        <tr><td class="label">Date of Receipt</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($receipt_date) ? \Carbon\Carbon::parse($receipt_date)->format('d-M-y') : '--' }}</td></tr>
                        <tr><td class="label">Challan No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $challan_no ?? '--' }}</td></tr>
                        <tr><td class="label">Challan Date</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($challan_date) ? \Carbon\Carbon::parse($challan_date)->format('d-M-y') : '--' }}</td></tr>
                        <tr><td class="label">Calibration at</td><td class="colon-cell">:</td><td class="value-cell">{{ $calibrated_at ?? 'Inhouse' }}</td></tr>
                        <tr><td class="label">Cond. On Receipt</td><td class="colon-cell">:</td><td class="value-cell">{{ $condition_on_receipt ?? 'Satisfactory' }}</td></tr>
                        <tr><td class="label">Location</td><td class="colon-cell">:</td><td class="value-cell">{{ $location ?? 'ENV & COM' }}</td></tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Details of Unit Under Calibration (UUC) -->
            <tr>
                <td colspan="2" style="padding-bottom: 1px; padding-top: 2px;">
                    <span class="subheading">Details of Unit Under Calibration :</span>
                </td>
            </tr>
            <tr>
                <td style="width: 50%; padding-right: 6px; padding-top: 0;">
                    <table class="inner-table">
                        <tr><td class="label">Description</td><td class="colon-cell">:</td><td class="value-cell">{{ $equipment_name ?? 'Sound Level Meter' }}</td></tr>
                        <tr><td class="label">Range</td><td class="colon-cell">:</td><td class="value-cell">{{ $range ?? '35 to 130 dB' }}</td></tr>
                        <tr><td class="label">Least Count</td><td class="colon-cell">:</td><td class="value-cell">{{ $least_count ?? '0.1 dB' }}</td></tr>
                        <tr><td class="label">Accuracy</td><td class="colon-cell">:</td><td class="value-cell">{{ $accuracy ?? '--' }}</td></tr>
                    </table>
                </td>
                <td style="width: 50%; padding-left: 6px; padding-top: 0;">
                    <table class="inner-table">
                        <tr><td class="label">Make</td><td class="colon-cell">:</td><td class="value-cell">{{ $make ?? 'CEM' }}</td></tr>
                        <tr><td class="label">Model</td><td class="colon-cell">:</td><td class="value-cell">{{ $model_no ?? 'DT-8850' }}</td></tr>
                        <tr><td class="label">Serial No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $serial_no ?? '150500527' }}</td></tr>
                        <tr><td class="label">Identification No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $identification_no ?? 'SLM-01' }}</td></tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Standards Used -->
            <tr>
                <td colspan="2" style="padding-bottom: 1px; padding-top: 2px;">
                    <span class="subheading">Details of Standard Used:</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 0;">
                    <table class="standard-details-table">
                        <thead>
                        <tr>
                            <th style="width: 28%;">Name</th>
                            <th style="width: 25%;">Sr.No./ID No.</th>
                            <th style="width: 17%;">Valid upto</th>
                            <th style="width: 30%;">Traceability</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(!empty($standard_instruments) && count($standard_instruments) > 0)
                            @foreach($standard_instruments as $inst)
                                <tr>
                                    <td>{{ $inst['name'] ?? 'Sound Level Calibrator' }}</td>
                                    <td>{{ $inst['sr_id'] ?? 'Q667864/PCSL_ENV_17' }}</td>
                                    <td>{{ !empty($inst['valid_upto']) ? \Carbon\Carbon::parse($inst['valid_upto'])->format('d-M-y') : '--' }}</td>
                                    <td>{{ $inst['traceability'] ?? 'Transcal Technologies LLP,Bengaluru' }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>Sound Level Calibrator</td>
                                <td>Q667864/PCSL_ENV_17</td>
                                <td>17-Oct-26</td>
                                <td>Transcal Technologies LLP,Bengaluru</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>

                    <div style="margin-top: 3px; font-size: 8.5px; border-top: 1px solid #000; padding-top: 2px;">
                        <strong>Work Instruction No:</strong> {{ $work_instruction_no ?? 'SD-01' }} &nbsp;&nbsp;|&nbsp;&nbsp;
                        <strong>Ref. Standard No:</strong> {{ $reference_standard ?? 'IS:9779:1981' }}
                    </div>
                    <div style="margin-top: 2px; font-size: 8.5px; border-top: 1px solid #000; padding-top: 2px;">
                        <strong>Environmental Details:</strong> Temperature : {{ $ambient_temperature ?? '20.2°C' }} &nbsp;|&nbsp; Relative Humidity : {{ $ambient_humidity ?? '65.3% RH' }}
                    </div>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Calibration Results -->
            <tr>
                <td colspan="2" style="padding-bottom: 1px; padding-top: 2px;">
                    <span class="subheading">Calibration Results</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 0;">
                    <table class="results-table">
                        <thead>
                        <tr>
                            <th rowspan="2" style="width: 32%;">Standard Calibrator Setting in dB @ 1 kHz</th>
                            <th colspan="4" style="width: 38%;">UUC Readings in dB</th>
                            <th rowspan="2" style="width: 10%;">Error (dB)</th>
                            <th rowspan="2" style="width: 20%;">Expanded Uncertainty (± dB)</th>
                        </tr>
                        <tr>
                            <th style="width: 9%;">R1</th>
                            <th style="width: 9%;">R2</th>
                            <th style="width: 9%;">R3</th>
                            <th style="width: 11%;">Average</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if(!empty($test_points) && count($test_points) > 0)
                            @foreach($test_points as $p)
                                <tr>
                                    <td><strong>{{ number_format((float)($p['nominal_setting'] ?? 94), 0) }}</strong> {{ $p['frequency'] ?? '@ 1 kHz' }} ({{ $p['weighting'] ?? "'A' Wtg." }})</td>
                                    <td>{{ isset($p['uuc_r1']) && is_numeric($p['uuc_r1']) ? number_format((float)$p['uuc_r1'], 1) : '--' }}</td>
                                    <td>{{ isset($p['uuc_r2']) && is_numeric($p['uuc_r2']) ? number_format((float)$p['uuc_r2'], 1) : '--' }}</td>
                                    <td>{{ isset($p['uuc_r3']) && is_numeric($p['uuc_r3']) ? number_format((float)$p['uuc_r3'], 1) : '--' }}</td>
                                    <td><strong>{{ isset($p['uuc_avg']) && is_numeric($p['uuc_avg']) ? number_format((float)$p['uuc_avg'], 1) : '--' }}</strong></td>
                                    <td>{{ isset($p['error']) && is_numeric($p['error']) ? (($p['error'] > 0 ? '+' : '') . number_format((float)$p['error'], 1)) : '--' }}</td>
                                    <td>± {{ isset($p['uncertainty']) && is_numeric($p['uncertainty']) ? number_format((float)$p['uncertainty'], 2) : ($max_uncertainty_db ?? '0.27') }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td><strong>94</strong> @ 1 kHz ('A' Wtg.)</td>
                                <td>94.2</td>
                                <td>94.1</td>
                                <td>94.2</td>
                                <td><strong>94.2</strong></td>
                                <td>+0.2</td>
                                <td>± 0.27</td>
                            </tr>
                            <tr>
                                <td><strong>114</strong> @ 1 kHz ('A' Wtg.)</td>
                                <td>113.7</td>
                                <td>113.8</td>
                                <td>113.8</td>
                                <td><strong>114.5</strong></td>
                                <td>+0.5</td>
                                <td>± 0.27</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Remarks -->
            <tr>
                <td colspan="2" style="padding-bottom: 1px; padding-top: 2px;">
                    <span class="subheading">Remarks:</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 0;">
                    <ul class="remarks-list">
                        @if(!empty($remarks) && count($remarks) > 0)
                            @foreach($remarks as $remark)
                                <li>{{ $remark }}</li>
                            @endforeach
                        @else
                            <li>1) UUC = Unit Under Calibration & Wtg = Weighted.</li>
                            <li>2) Expanded Uncertainty in above measurements is ± {{ $max_uncertainty_db ?? '0.27' }} dB</li>
                            <li>3) Calibration results are given the average of 3 readings.</li>
                            <li>4) The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.</li>
                            <li>5) Certificate Valid date given based on Customer Request.</li>
                            <li>6) The results relate only to the items calibrated.</li>
                            <li>7) The certificate is issued subject to conditions stated overleaf.</li>
                        @endif
                    </ul>
                    @if(!empty($notes) && count($notes) > 0)
                        <div style="margin-top: 2px; font-weight: bold;">Notes:</div>
                        <ul class="remarks-list">
                            @foreach($notes as $note)
                                <li>{{ $note }}</li>
                            @endforeach
                        </ul>
                    @endif
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Certification Approval & Signatures -->
            <tr>
                <td colspan="2" style="padding-top: 1px; padding-bottom: 2px;">
                    <table class="signature-section">
                        <tr>
                            <td style="width: 50%;">
                                <div class="signature-line"></div>
                                <strong>Authorized Signatory:</strong> {{ $authorized_signatory ?? 'Afzal Hussain' }}<br>
                                <strong>Designation:</strong> {{ $authorized_designation ?? 'QM' }}
                            </td>
                            <td style="width: 50%;">
                                <div class="signature-line"></div>
                                <strong>Calibrated By:</strong> {{ $calibrated_by ?? 'Md. Tufajjal Miah' }}<br>
                                <strong>Designation:</strong> {{ $calibrated_designation ?? 'Sr. Calibration Engineer' }}
                            </td>
                        </tr>
                    </table>
                    <div style="text-align: center; font-weight: bold; margin-top: 4px; font-size: 8px;">
                        = = End of Certificate = =
                    </div>
                </td>
            </tr>
        </table>

        <!-- Page Footer with Disclaimer and QR code -->
        <table class="page-footer-table">
            <tr>
                <td style="width: 75%; font-size: 7.5px; color: #555; text-align: left;">
                    This certificate shall not be reproduced except in full, without written approval of the laboratory.
                </td>
                <td style="width: 25%; text-align: right;">
                    @if(!empty($qrCodeBase64))
                        <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="45" height="45" style="display:inline-block; vertical-align:middle;">
                    @endif
                </td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>
