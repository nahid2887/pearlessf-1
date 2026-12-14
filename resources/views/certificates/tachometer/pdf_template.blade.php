<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Tachometer Calibration Certificate - {{ $certificate_number }}</title>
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

        .remarks-list li, .notes-list li {
            margin-bottom: 1px;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .signature-table td {
            width: 50%;
            vertical-align: bottom;
            padding: 0 8px;
            font-size: 8px;
        }

        .sig-space {
            height: 25px;
        }

        .sig-line {
            border-top: 1px solid #000;
            width: 80%;
            margin-bottom: 2px;
        }

        .footer-note {
            text-align: center;
            font-size: 7.5px;
            font-weight: 700;
            margin-top: 3px;
            letter-spacing: 1px;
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

<div class="cert-container">

@php
    $showLeft = isset($show_left_logo) ? filter_var($show_left_logo, FILTER_VALIDATE_BOOLEAN) : (isset($include_left_logo) ? filter_var($include_left_logo, FILTER_VALIDATE_BOOLEAN) : true);
    $showRight = isset($show_right_logo) ? filter_var($show_right_logo, FILTER_VALIDATE_BOOLEAN) : (isset($include_right_logo) ? filter_var($include_right_logo, FILTER_VALIDATE_BOOLEAN) : true);
    $showTitle = isset($show_header_title) ? filter_var($show_header_title, FILTER_VALIDATE_BOOLEAN) : (isset($include_header_title) ? filter_var($include_header_title, FILTER_VALIDATE_BOOLEAN) : true);
    $showCompanyAddress = isset($show_company_address) ? filter_var($show_company_address, FILTER_VALIDATE_BOOLEAN) : (isset($include_company_address) ? filter_var($include_company_address, FILTER_VALIDATE_BOOLEAN) : true);
@endphp

    <!-- Header with Logos -->
    <table class="header-table">
        <tr>
            <td style="width: 25%; text-align: left;">
                @if($showLeft)
                    @if(file_exists(public_path('backend/assets/images/logo.png')))
                        <img src="{{ public_path('backend/assets/images/logo.png') }}" class="logo-img" alt="Logo">
                    @elseif(file_exists(public_path('favicon.png')))
                        <img src="{{ public_path('favicon.png') }}" class="logo-img" alt="Logo">
                    @elseif(file_exists(public_path('assets/dist/img/logo.png')))
                        <img src="{{ public_path('assets/dist/img/logo.png') }}" class="logo-img" alt="Logo">
                    @endif
                @endif
            </td>
            <td style="width: 50%;" class="title-cell">
                @if($showTitle)
                    <h1 class="main-title">Calibration Certificate</h1>
                    <div class="subtitle">PEERLESS CALIBRATION SERVICES LTD.</div>
                @endif
            </td>
            <td style="width: 25%; text-align: right;">
                @if($showRight)
                    @if(file_exists(public_path('backend/assets/images/accreditation.png')))
                        <img src="{{ public_path('backend/assets/images/accreditation.png') }}" class="logo-img" alt="Accreditation" style="float:right;">
                    @elseif(file_exists(public_path('OIP.png')))
                        <img src="{{ public_path('OIP.png') }}" class="logo-img" alt="Accreditation" style="float:right;">
                    @elseif(file_exists(public_path('assets/dist/img/bab_logo.png')))
                        <img src="{{ public_path('assets/dist/img/bab_logo.png') }}" class="logo-img" alt="Accreditation" style="float:right;">
                    @endif
                @endif
            </td>
        </tr>
    </table>

    <!-- Main Certificate Information Grid -->
    <table class="grid-table">
        <tbody>
            <!-- Certificate Metadata / Top Row -->
            <tr>
                <td style="width: 50%; padding-right: 6px;">
                    <table class="inner-table">
                        <tr>
                            <td class="label">Certificate No.</td>
                            <td class="colon-cell">:</td>
                            <td class="value-cell" style="font-weight: 800; font-size: 9px;">{{ $certificate_number }}</td>
                        </tr>
                        <tr>
                            <td class="label">Date of Calibration</td>
                            <td class="colon-cell">:</td>
                            <td class="value-cell">{{ !empty($calibration_date) ? \Carbon\Carbon::parse($calibration_date)->format('d-M-y') : '--' }}</td>
                        </tr>
                    </table>
                </td>
                <td style="width: 50%; padding-left: 6px;">
                    <table class="inner-table">
                        <tr>
                            <td class="label">Date of Issue</td>
                            <td class="colon-cell">:</td>
                            <td class="value-cell">{{ !empty($issue_date) ? \Carbon\Carbon::parse($issue_date)->format('d-M-y') : '--' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Recom. Due Date</td>
                            <td class="colon-cell">:</td>
                            <td class="value-cell">{{ !empty($next_calibration_date) ? \Carbon\Carbon::parse($next_calibration_date)->format('d-M-y') : '--' }}</td>
                        </tr>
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
                        @if(strtolower($calibrated_at ?? 'inhouse') === 'inhouse' || strtolower($calibrated_at ?? '') === 'location' || !empty($challan_no))
                        <tr><td class="label">Challan No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $challan_no ?? '--' }}</td></tr>
                        <tr><td class="label">Challan Date</td><td class="colon-cell">:</td><td class="value-cell">{{ !empty($challan_date) ? \Carbon\Carbon::parse($challan_date)->format('d-M-y') : '--' }}</td></tr>
                        @endif
                        <tr><td class="label">Calibrated at</td><td class="colon-cell">:</td><td class="value-cell">{{ $calibrated_at ?? 'Inhouse' }}</td></tr>
                        <tr><td class="label">Cond. On Receipt</td><td class="colon-cell">:</td><td class="value-cell">{{ $condition_on_receipt ?? 'Satisfactory' }}</td></tr>
                        <tr><td class="label">Location</td><td class="colon-cell">:</td><td class="value-cell">{{ $location ?? 'Electro-Technical & Speed Lab' }}</td></tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Details of Unit Under Calibration (UUC) -->
            <tr>
                <td colspan="2" style="padding-bottom: 1px; padding-top: 2px;">
                    <span class="subheading">Details of Unit Under Calibration (UUC):</span>
                </td>
            </tr>
            <tr>
                <td style="width: 50%; padding-right: 6px; padding-top: 0;">
                    <table class="inner-table">
                        <tr><td class="label">Description</td><td class="colon-cell">:</td><td class="value-cell">{{ $equipment_name ?? 'Digital Tachometer' }}</td></tr>
                        <tr><td class="label">Range</td><td class="colon-cell">:</td><td class="value-cell">{{ $range ?? '5 to 99999 rpm' }}</td></tr>
                        <tr><td class="label">Least Count</td><td class="colon-cell">:</td><td class="value-cell">{{ $least_count ?? '0.1 rpm upto 999.9 rpm then 1 rpm' }}</td></tr>
                        <tr><td class="label">Accuracy</td><td class="colon-cell">:</td><td class="value-cell">{{ $accuracy ?? '± 0.05%' }}</td></tr>
                    </table>
                </td>
                <td style="width: 50%; padding-left: 6px; padding-top: 0;">
                    <table class="inner-table">
                        <tr><td class="label">Make</td><td class="colon-cell">:</td><td class="value-cell">{{ $make ?? 'CEM' }}</td></tr>
                        <tr><td class="label">Model No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $model_no ?? 'DT-8850' }}</td></tr>
                        <tr><td class="label">Serial No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $serial_no ?? '--' }}</td></tr>
                        <tr><td class="label">Identification No.</td><td class="colon-cell">:</td><td class="value-cell">{{ $identification_no ?? '--' }}</td></tr>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Details of Standard Used -->
            <tr>
                <td colspan="2" style="padding-bottom: 1px; padding-top: 2px;">
                    <span class="subheading">Details of Standard Used:</span>
                    <table class="data-table" style="margin-top: 2px;">
                        <thead>
                            <tr>
                                <th style="width: 32%;">Name of Standard</th>
                                <th style="width: 24%;">Sr. No. / ID No.</th>
                                <th style="width: 18%;">Valid Upto</th>
                                <th style="width: 26%;">Traceability</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($standard_instruments as $std)
                                <tr>
                                    <td class="text-left font-bold">{{ $std['name'] ?? 'Digital Tachometer' }}</td>
                                    <td>{{ $std['sr_id'] ?? '21118263 / PCSL_ET_35' }}</td>
                                    <td>{{ !empty($std['valid_upto']) ? \Carbon\Carbon::parse($std['valid_upto'])->format('d-M-y') : '--' }}</td>
                                    <td class="text-left">{{ $std['traceability'] ?? 'Transcal Technologies LLP' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-left font-bold">Digital Tachometer</td>
                                    <td>21118263 / PCSL_ET_35</td>
                                    <td>24-Oct-26</td>
                                    <td class="text-left">Transcal Technologies LLP</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div style="font-size: 8px; margin-top: 2px;">
                        <strong>Work Instruction No.:</strong> {{ $work_instruction_no ?? 'SP-01' }} &nbsp;|&nbsp;
                        <strong>Ref. Standard No.:</strong> {{ $reference_standard ?? 'IS:12508 :1988' }} &nbsp;|&nbsp;
                        <strong>Environmental Details:</strong> Temperature: {{ $ambient_temperature ?? '20.3°C' }}, Relative Humidity: {{ $ambient_humidity ?? '55.0% RH' }}
                    </div>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Calibration Results Table -->
            <tr>
                <td colspan="2" style="padding-bottom: 1px; padding-top: 2px;">
                    <span class="subheading">Calibration Results (Speed / Tachometer Settings):</span>
                    <table class="data-table" style="margin-top: 2px;">
                        <thead>
                            <tr>
                                <th style="width: 6%;">Sl. No.</th>
                                <th style="width: 22%;">Nominal Setting<br>(Mode)</th>
                                <th style="width: 18%;">UUC Reading<br>(in rpm)</th>
                                <th style="width: 18%;">Standard Reading<br>(in rpm)</th>
                                <th style="width: 16%;">Error<br>(in rpm)</th>
                                <th style="width: 20%;">Uncertainty (±)<br>(in rpm)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($test_points as $idx => $tp)
                                <tr>
                                    <td class="font-bold">{{ $idx + 1 }}</td>
                                    <td class="font-bold text-left">{{ number_format($tp['nominal_setting'] ?? $tp['standard_reading'], 0) }} rpm @if(!empty($tp['mode'])) <span style="font-size:7px; color:#555;">({{ $tp['mode'] }})</span> @endif</td>
                                    <td class="font-bold">{{ (($tp['nominal_setting'] ?? 0) >= 1000) ? number_format($tp['uuc_avg'] ?? 0, 0) : number_format($tp['uuc_avg'] ?? 0, 1) }}</td>
                                    <td>{{ (($tp['nominal_setting'] ?? 0) >= 1000) ? number_format($tp['standard_reading'] ?? ($tp['std_avg'] ?? 0), 0) : number_format($tp['standard_reading'] ?? ($tp['std_avg'] ?? 0), 1) }}</td>
                                    <td class="font-bold">
                                        {{ ($tp['error'] ?? 0) > 0 ? '+' : '' }}{{ (($tp['nominal_setting'] ?? 0) >= 1000) ? number_format($tp['error'] ?? 0, 0) : number_format($tp['error'] ?? 0, 1) }}
                                    </td>
                                    <td class="font-bold">± {{ number_format($tp['uncertainty'] ?? 0.52, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding: 6px;">No test points recorded.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>

            <!-- Remarks & Notes -->
            <tr>
                <td style="width: 55%; padding-right: 6px;">
                    <span class="subheading">Remarks:</span>
                    <ol class="remarks-list">
                        @if(!empty($remarks))
                            @foreach($remarks as $rem)
                                @if(trim($rem))
                                    <li>{{ preg_replace('/^\d+[\).\s]+/', '', trim($rem)) }}</li>
                                @endif
                            @endforeach
                        @else
                            <li>Calibration results are given the average of 3 readings.</li>
                            <li>The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.</li>
                            <li>Certificate Valid date is given based on Customer Request.</li>
                            <li>Calibration points are taken as per customer request.</li>
                            <li>The results relate only to the items calibrated.</li>
                            <li>The Certificate Is Issued Subject To Conditions Stated Overleaf.</li>
                        @endif
                    </ol>
                </td>
                <td style="width: 45%; padding-left: 6px; text-align: center;">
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
                                <strong>Calibrated By:</strong> {{ $calibrated_by ?? 'Md. Tufajjal Miah' }}<br>
                                <span style="font-size: 7.5px; color: #444;">{{ $calibrated_designation ?? 'Sr. Calibration Engineer' }}</span>
                            </td>
                            <td style="text-align: right;">
                                <div class="sig-space"></div>
                                <div class="sig-line" style="float: right;"></div>
                                <div style="clear: both;"></div>
                                <strong>Authorized Signatory:</strong> {{ $authorized_signatory ?? 'Afzal Hussain' }}<br>
                                <span style="font-size: 7.5px; color: #444;">{{ $authorized_designation ?? 'QM' }}</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="footer-note">
        === End of Certificate ===
    </div>

</div>
</body>
</html>
