<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Glassware Calibration Certificate - {{ $certificate_number }}</title>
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

        .cert-container {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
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

        .logo-img {
            max-height: 60px;
            max-width: 140px;
            display: block;
        }

        .title-cell {
            text-align: center;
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

        .grid-table {
            width: 100%;
            border-collapse: collapse;
            border: 1.5px solid #000;
            margin-bottom: 4px;
        }

        .grid-table td {
            padding: 2px 4px;
            vertical-align: top;
            border: none;
        }

        .inner-table {
            width: 100%;
            border-collapse: collapse;
        }

        .inner-table td {
            padding: 1.2px 1px;
            vertical-align: top;
            font-size: 8.5px;
        }

        .inner-table td.label {
            width: 34%;
            font-weight: 700;
            color: #222;
        }

        .inner-table td.colon-cell {
            width: 3%;
            text-align: center;
            font-weight: 700;
        }

        .inner-table td.value-cell {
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

        /* Results & Standards Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2px;
            margin-bottom: 2px;
        }

        .data-table th {
            border: 1px solid #000;
            background-color: #f2f2f2;
            font-weight: 700;
            text-align: center;
            padding: 2px 3px;
            font-size: 8px;
            line-height: 1.15;
        }

        .data-table td {
            border: 1px solid #000;
            padding: 2px 3px;
            font-size: 8px;
            text-align: center;
            vertical-align: middle;
        }

        .data-table td.text-left {
            text-align: left;
        }

        .data-table td.text-right {
            text-align: right;
        }

        .data-table td.font-bold {
            font-weight: 700;
        }

        .remarks-list, .notes-list {
            margin: 0;
            padding-left: 14px;
            font-size: 7.8px;
            line-height: 1.2;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .signature-table td {
            border: none;
            padding: 0 4px;
            vertical-align: top;
            font-size: 8px;
        }

        .sig-space {
            height: 20px;
        }

        .sig-line {
            border-top: 1px solid #000;
            width: 140px;
            margin-bottom: 2px;
        }

        .footer-note {
            text-align: center;
            font-size: 7.5px;
            font-weight: 700;
            margin-top: 2px;
            color: #333;
            letter-spacing: 0.5px;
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
    $showLeft = isset($show_left_logo) ? $show_left_logo : (isset($include_left_logo) ? $include_left_logo : true);
    if (is_string($showLeft)) {
        $showLeft = ($showLeft === '1' || strtolower($showLeft) === 'true');
    }
    $showRight = isset($show_right_logo) ? $show_right_logo : (isset($include_right_logo) ? $include_right_logo : true);
    if (is_string($showRight)) {
        $showRight = ($showRight === '1' || strtolower($showRight) === 'true');
    }
    $showTitle = isset($show_header_title) ? $show_header_title : (isset($include_header_title) ? $include_header_title : true);
    if (is_string($showTitle)) {
        $showTitle = ($showTitle === '1' || strtolower($showTitle) === 'true');
    }
    $showCompanyAddress = isset($show_company_address) ? filter_var($show_company_address, FILTER_VALIDATE_BOOLEAN) : (isset($include_company_address) ? filter_var($include_company_address, FILTER_VALIDATE_BOOLEAN) : true);
@endphp

<div class="cert-container">

    <!-- Top Header -->
    <table class="header-table">
        <tr>
            <td style="width: 25%; text-align: left;">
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
            <td class="title-cell" style="width: 50%;">
                @if($showTitle)
                    <h1 class="main-title">Calibration Certificate</h1>
                    <div class="subtitle">PEERLESS CALIBRATION SERVICES LTD.</div>
                @endif
            </td>
            <td style="width: 25%; text-align: right;">
                @if($showRight)
                    @if(file_exists(public_path('backend/assets/images/accreditation.png')))
                        <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img" style="float: right;">
                    @elseif(file_exists(public_path('OIP.png')))
                        <img src="{{ public_path('OIP.png') }}" class="logo-img" style="float: right;">
                    @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                        <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" style="float: right;">
                    @endif
                @endif
            </td>
        </tr>
    </table>

    <!-- Main Outer Border Table -->
    <table class="grid-table">
        <tbody>
            <!-- Page Number Row -->
            <tr>
                <td colspan="2" style="text-align: right; font-size: 7.5px; font-weight: 700; border-bottom: 1px solid #000; padding: 1px 4px;">
                    Page 1 of 1
                </td>
            </tr>

            <!-- Top Metrology Meta Details -->
            <tr>
                <td style="width: 50%; padding-right: 6px;">
                    <table class="inner-table">
                        <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell font-bold">{{ $certificate_number }}</td></tr>
                        <tr><td class="label">Date of calibration</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($calibration_date) ? \Carbon\Carbon::parse($calibration_date)->format('d F Y') : '--' }}</td></tr>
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

            <!-- Customer Details -->
            <tr>
                <td style="width: 50%; padding-right: 6px;">
                    <span class="subheading">Customer Details:</span>
                    <div style="font-size: 8.5px; font-weight: 700; color: #000; margin-top: 1px;">{{ $company_name ?? 'Hohenstein Laboratories Bangladesh Limited' }}</div>
                    @if($showCompanyAddress && !empty($company_address))
                        <div class="address-text">{!! nl2br(e($company_address)) !!}</div>
                    @endif
                </td>
                <td style="width: 50%; padding-left: 6px;">
                    <table class="inner-table">
                        <tr><td class="label">Receipt No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $receipt_no ?? '--' }}</td></tr>
                        <tr><td class="label">Date of Receipt</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($receipt_date) ? \Carbon\Carbon::parse($receipt_date)->format('d-M-y') : '--' }}</td></tr>
                        @if(strtolower($calibrated_at ?? 'inhouse') === 'inhouse' || strtolower($calibrated_at ?? '') === 'location' || !empty($challan_no))
                        <tr><td class="label">Challan No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $challan_no ?? '--' }}</td></tr>
                        <tr><td class="label">Challan Date</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($challan_date) ? \Carbon\Carbon::parse($challan_date)->format('d-M-y') : '--' }}</td></tr>
                        @endif
                        <tr><td class="label">Calibrated at</td><td class="colon-cell">:</td><td class="value-cell">{{ $calibrated_at ?? 'Inhouse' }}</td></tr>
                        <tr><td class="label">Cond. On Receipt</td><td class="colon-cell">:</td><td class="value-cell">{{ $condition_on_receipt ?? 'Satisfactory' }}</td></tr>
                        <tr><td class="label">Location</td><td class="colon-cell">:</td><td class="value-cell">{{ $location ?? '3.12 Fiber Analysis Lab' }}</td></tr>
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
                        <tr><td class="label">Description</td><td class="colon-cell">:</td><td class="value-cell">{{ $equipment_name ?? 'Measuring Cylinder' }}</td></tr>
                        <tr><td class="label">Range</td><td class="colon-cell">:</td><td class="value-cell">{{ $range ?? '10 to 100 ml' }}</td></tr>
                        <tr><td class="label">Least Count</td><td class="colon-cell">:</td><td class="value-cell">{{ $least_count ?? '1 ml' }}</td></tr>
                        <tr><td class="label">Accuracy</td><td class="colon-cell">:</td><td class="value-cell">{{ $accuracy ?? '--' }}</td></tr>
                    </table>
                </td>
                <td style="width: 50%; padding-left: 6px; padding-top: 0;">
                    <table class="inner-table">
                        <tr><td class="label">Make</td><td class="colon-cell">:</td><td class="value-cell">{{ $make ?? 'PYREX' }}</td></tr>
                        <tr><td class="label">Model</td><td class="colon-cell">:</td><td class="value-cell">{{ $model_no ?? '--' }}</td></tr>
                        <tr><td class="label">Serial No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $serial_no ?? '--' }}</td></tr>
                        <tr><td class="label">Identification No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $identification_no ?? '13 10 72 18 BD' }}</td></tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Details of Standard Used -->
            <tr>
                <td colspan="2" style="padding-bottom: 1px; padding-top: 2px;">
                    <span class="subheading">Details of Standard Used :</span>
                    <table class="data-table" style="margin-top: 2px;">
                        <thead>
                            <tr>
                                <th style="width: 34%;">Name</th>
                                <th style="width: 24%;">Sr. No. / ID No.</th>
                                <th style="width: 16%;">Valid upto</th>
                                <th style="width: 26%;">Traceability</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($standard_instruments as $std)
                                <tr>
                                    <td class="text-left font-bold">{{ $std['name'] ?? 'Digital Weighing Balance' }}</td>
                                    <td>{{ $std['sr_id'] ?? 'D482641044/PCSL_MS_02' }}</td>
                                    <td>{{ !empty($std['valid_upto']) ? \Carbon\Carbon::parse($std['valid_upto'])->format('d-M-y') : '--' }}</td>
                                    <td class="text-left">{{ $std['traceability'] ?? 'TranscalTechnologies LLP,Bengaluru' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-left font-bold">Digital Weighing Balance</td>
                                    <td>D482641044/PCSL_MS_02</td>
                                    <td>30-Oct-26</td>
                                    <td class="text-left">TranscalTechnologies LLP,Bengaluru</td>
                                </tr>
                                <tr>
                                    <td class="text-left font-bold">4 Wire RTD Sensor with Indicator</td>
                                    <td>PCSL_TH_09</td>
                                    <td>25-Oct-26</td>
                                    <td class="text-left">TranscalTechnologies LLP,Bengaluru</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div style="font-size: 8px; margin-top: 2px;">
                        <strong>Work Instruction No :</strong> {{ $work_instruction_no ?? 'VM-02' }} &nbsp;|&nbsp;
                        <strong>Ref. Standard No.:</strong> {{ $reference_standard ?? 'ISO 4787:2021' }} &nbsp;|&nbsp;
                        <strong>Environmental Details :</strong> Temperature: {{ $ambient_temperature ?? '20.2°C' }}, Relative Humidity: {{ $ambient_humidity ?? '53.2% RH' }}
                    </div>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Calibration Results Table -->
            <tr>
                <td colspan="2" style="padding-bottom: 1px; padding-top: 2px;">
                    <span class="subheading">Calibration Results:</span>
                    <table class="data-table" style="margin-top: 2px;">
                        <thead>
                            <tr>
                                <th style="width: 25%;">Parameter</th>
                                <th style="width: 18%;">Nominal Value<br>(in ml)</th>
                                <th style="width: 19%;">Measured Value<br>(in ml)</th>
                                <th style="width: 18%;">Error<br>(in ml)</th>
                                <th style="width: 20%;">Uncertainty (±)<br>(in ml)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($test_points as $idx => $tp)
                                <tr>
                                    <td class="font-bold text-left">
                                        @if($idx === 0)
                                            Volume:
                                        @endif
                                    </td>
                                    <td class="font-bold">{{ number_format($tp['nominal_value'] ?? 0, 0) }}</td>
                                    <td class="font-bold">{{ number_format($tp['measured_volume'] ?? 0, 4) }}</td>
                                    <td class="font-bold">
                                        {{ ($tp['error'] ?? 0) > 0 ? '+' : '' }}{{ number_format($tp['error'] ?? 0, 4) }}
                                    </td>
                                    <td class="font-bold">{{ number_format($tp['uncertainty'] ?? 0.005, 3) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: 6px;">No test points recorded.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Remarks & Notes -->
            <tr>
                <td style="width: 58%; padding-right: 6px;">
                    <span class="subheading">Remarks :</span>
                    <ol class="remarks-list">
                        @if(!empty($remarks))
                            @foreach($remarks as $rem)
                                @if(trim($rem))
                                    <li>{{ preg_replace('/^\d+[\).\s]+/', '', trim($rem)) }}</li>
                                @endif
                            @endforeach
                        @else
                            <li>Volume calculate at Reference Temperature {{ $reference_temperature ?? '20.1°C' }}.</li>
                            <li>Calibration results are given the average of 3 readings.</li>
                            <li>The results relate only to the items Calibrated.</li>
                            <li>Certificate Valid date is given based on Customer Request.</li>
                            <li>The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2</li>
                            <li>The Certificate Is Issued Subject To Conditions Stated Overleaf.</li>
                        @endif
                    </ol>
                </td>
                <td style="width: 42%; padding-left: 6px; text-align: center;">
                    @if(!empty($qrCodeBase64))
                        <div style="margin-top: 2px; text-align: center;">
                            <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" style="width: 60px; height: 60px; display:inline-block;" alt="QR Code">
                            <div style="font-size: 7px; color: #555; margin-top: 1px;">Scan to Verify Certificate</div>
                        </div>
                    @endif
                </td>
            </tr>

            <!-- Signatures -->
            <tr>
                <td colspan="2" style="padding-top: 4px; padding-bottom: 2px;">
                    <table class="signature-table">
                        <tr>
                            <td style="text-align: left;">
                                <div class="sig-space"></div>
                                <div class="sig-line"></div>
                                <strong>Calibrated By :</strong> {{ $calibrated_by ?? 'Md. Tufajjal Miah' }}<br>
                                <span style="font-size: 7.5px; color: #444;">{{ $calibrated_designation ?? 'Sr. Calibration Engineer' }}</span>
                            </td>
                            <td style="text-align: right;">
                                <div class="sig-space"></div>
                                <div class="sig-line" style="float: right;"></div>
                                <div style="clear: both;"></div>
                                <strong>Authorized Signatory :</strong> {{ $authorized_signatory ?? 'Afzal Hussain' }}<br>
                                <span style="font-size: 7.5px; color: #444;">{{ $authorized_designation ?? 'QM' }}</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="footer-note">
        == End of Certificate ==
    </div>

</div>
</body>
</html>
