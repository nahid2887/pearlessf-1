<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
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
            font-size: 8px;
            line-height: 1.2;
            color: #111;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }

        .header-table td {
            vertical-align: middle;
            padding: 0;
        }

        .main-title {
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #000;
            margin: 0;
            text-align: center;
        }

        .subtitle {
            font-size: 8.5px;
            font-weight: 600;
            color: #333;
            text-align: center;
            margin-top: 1px;
        }

        .logo-img {
            max-height: 44px;
            max-width: 120px;
            display: inline-block;
        }

        .qr-code {
            max-height: 48px;
            max-width: 48px;
        }

        .border-box {
            width: 100%;
            border-collapse: collapse;
            border: 1.2px solid #000;
            margin-bottom: 3px;
        }

        .border-box td, .border-box th {
            padding: 2.2px 4px;
            vertical-align: top;
            font-size: 7.8px;
        }

        .section-bar {
            background-color: #f1f5f9;
            font-weight: bold;
            font-size: 8.5px;
            padding: 2.5px 4px;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            text-transform: uppercase;
        }

        .inner-table {
            width: 100%;
            border-collapse: collapse;
        }

        .inner-table td {
            padding: 1.5px 3px;
            vertical-align: top;
            font-size: 7.8px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            margin-top: 2px;
            margin-bottom: 3px;
        }

        .data-table th {
            background-color: #f8fafc;
            border: 1px solid #000;
            font-weight: bold;
            font-size: 7.8px;
            padding: 2.5px 3px;
            text-align: center;
        }

        .data-table td {
            border: 0.8px solid #cbd5e1;
            padding: 2px 3px;
            font-size: 7.5px;
            text-align: center;
        }

        .data-table tr:nth-child(even) {
            background-color: #fcfcfc;
        }

        .remarks-box {
            border: 1px solid #000;
            padding: 3px 5px;
            margin-top: 2px;
            margin-bottom: 4px;
            background-color: #fafafa;
        }

        .remarks-title {
            font-weight: bold;
            font-size: 7.8px;
            text-decoration: underline;
            margin-bottom: 2px;
        }

        .remarks-item {
            font-size: 7.2px;
            line-height: 1.25;
            color: #222;
        }

        .signatures-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .signatures-table td {
            width: 50%;
            vertical-align: bottom;
            font-size: 7.8px;
        }

        .sig-line {
            border-top: 1px solid #000;
            width: 80%;
            margin-top: 25px;
            margin-bottom: 3px;
        }

        .end-text {
            text-align: center;
            font-weight: bold;
            font-size: 7.5px;
            margin-top: 5px;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

    <!-- Header Table with Logos and Title -->
    <table class="header-table">
        <tr>
            <td style="width: 25%;">
                @if(!empty($logo_base64))
                    <img src="{{ $logo_base64 }}" class="logo-img" alt="Peerless Logo">
                @else
                    <strong style="font-size: 13px; color: #1e3a8a;">PEERLESS</strong>
                @endif
            </td>
            <td style="width: 50%; text-align: center;">
                <h1 class="main-title">Calibration Certificate</h1>
                <div class="subtitle">Dead Weight / Reference Standard Calibration</div>
                <div style="font-size: 7px; color: #555;">ISO/IEC 17025 Accredited Laboratory</div>
            </td>
            <td style="width: 25%; text-align: right;">
                @if(!empty($qr_code_base64))
                    <img src="{{ $qr_code_base64 }}" class="qr-code" alt="QR Verification">
                @elseif(!empty($right_logo_base64))
                    <img src="{{ $right_logo_base64 }}" class="logo-img" alt="Accreditation Logo">
                @endif
            </td>
        </tr>
    </table>

    <!-- Main Certificate Meta Box -->
    <table class="border-box">
        <tr>
            <td style="width: 50%; border-right: 1px solid #000; padding: 0;">
                <table class="inner-table">
                    <tr>
                        <td style="width: 38%; font-weight: bold;">Certificate No</td>
                        <td style="width: 4%;">:</td>
                        <td style="font-weight: bold; font-size: 8.5px;">{{ $certificate_number ?? $certificate_no ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Date of Calibration</td>
                        <td>:</td>
                        <td>{{ date('d-M-Y', strtotime($calibration_date ?? $certificate_date)) }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Date of Issue</td>
                        <td>:</td>
                        <td>{{ date('d-M-Y', strtotime($issue_date)) }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Recom. Due Date</td>
                        <td>:</td>
                        <td>{{ date('d-M-Y', strtotime($next_calibration_date)) }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Customer Details</td>
                        <td>:</td>
                        <td>
                            <strong>{{ $customer_name }}</strong><br>
                            <span style="font-size: 7.2px; color: #333;">{{ $company_address }}</span>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 50%; padding: 0;">
                <table class="inner-table">
                    <tr>
                        <td style="width: 38%; font-weight: bold;">Receipt No.</td>
                        <td style="width: 4%;">:</td>
                        <td><strong>{{ $receipt_no }}</strong></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Date of Receipt</td>
                        <td>:</td>
                        <td>{{ !empty($receipt_date) ? date('d-M-Y', strtotime($receipt_date)) : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Challan No. &amp; Date</td>
                        <td>:</td>
                        <td>{{ $challan_no ?? '-' }} &nbsp;|&nbsp; {{ !empty($challan_date) ? date('d-M-Y', strtotime($challan_date)) : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Calibrated At</td>
                        <td>:</td>
                        <td>{{ $calibrated_at ?? 'Inhouse' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Cond. On Receipt</td>
                        <td>:</td>
                        <td>{{ $condition_on_receipt ?? 'Satisfactory' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Location</td>
                        <td>:</td>
                        <td>{{ $location ?? 'Conditioning Lab' }}</td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Details of Unit Under Calibration -->
        <tr>
            <td colspan="2" class="section-bar">
                Details of Unit Under Calibration (UUC)
            </td>
        </tr>
        <tr>
            <td style="width: 50%; border-right: 1px solid #000; padding: 0;">
                <table class="inner-table">
                    <tr>
                        <td style="width: 38%; font-weight: bold;">Description</td>
                        <td style="width: 4%;">:</td>
                        <td>{{ $equipment_description ?? 'Dead Weight' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Range</td>
                        <td>:</td>
                        <td><strong>{{ $range_display ?? '200 g' }}</strong></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Class</td>
                        <td>:</td>
                        <td><strong style="color: #1e3a8a;">{{ $equipment_class ?? 'F1' }}</strong></td>
                    </tr>
                </table>
            </td>
            <td style="width: 50%; padding: 0;">
                <table class="inner-table">
                    <tr>
                        <td style="width: 38%; font-weight: bold;">Make / Model</td>
                        <td style="width: 4%;">:</td>
                        <td>{{ $make ?? '--' }} / {{ $model_no ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Serial No.</td>
                        <td>:</td>
                        <td>{{ $serial_no ?? '--' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Identification No.</td>
                        <td>:</td>
                        <td><strong>{{ $identification_no ?? '9048542' }}</strong></td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Standards Used -->
        <tr>
            <td colspan="2" class="section-bar">
                Details of Standards Used
            </td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 0;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr style="background-color: #f8fafc; font-weight: bold; border-bottom: 1px solid #cbd5e1;">
                        <td style="width: 25%; padding: 2px 4px; font-size: 7.2px;">Standard Name</td>
                        <td style="width: 25%; padding: 2px 4px; font-size: 7.2px;">Sr. No. / ID No.</td>
                        <td style="width: 15%; padding: 2px 4px; font-size: 7.2px;">Valid Upto</td>
                        <td style="width: 35%; padding: 2px 4px; font-size: 7.2px;">Traceable To</td>
                    </tr>
                    @foreach($standards_used as $std)
                        <tr style="border-bottom: 0.5px solid #e2e8f0;">
                            <td style="padding: 1.5px 4px; font-size: 7.2px;">{{ $std['name'] }} @if(!empty($std['class'])) (Class {{ $std['class'] }}) @endif</td>
                            <td style="padding: 1.5px 4px; font-size: 7.2px; font-weight: bold;">{{ $std['sr_id_no'] }}</td>
                            <td style="padding: 1.5px 4px; font-size: 7.2px;">{{ $std['valid_upto'] }}</td>
                            <td style="padding: 1.5px 4px; font-size: 7.2px;">{{ $std['traceability'] }}</td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>

        <!-- Environmental & Method Details -->
        <tr>
            <td colspan="2" style="border-top: 1px solid #000; padding: 0;">
                <table class="inner-table">
                    <tr>
                        <td style="width: 18%; font-weight: bold;">Work Instruction No:</td>
                        <td style="width: 15%;">{{ $work_instruction_no ?? 'MS-02' }}</td>
                        <td style="width: 18%; font-weight: bold;">Ref Standard No:</td>
                        <td style="width: 49%;">{{ $ref_standard_no ?? "OIML R111-1&2, 2004'E'" }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Environmental Details:</td>
                        <td colspan="3">
                            Temperature: <strong>{{ number_format((float)$ambient_temperature, 1) }} °C</strong> &nbsp;|&nbsp;
                            Relative Humidity: <strong>{{ number_format((float)$ambient_humidity, 1) }} %RH</strong> &nbsp;|&nbsp;
                            Barometric Pressure: <strong>{{ number_format((float)($barometric_pressure ?? 1010), 1) }} mbar</strong>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Calibration Results Table strictly from Excel Report Tab -->
    <div style="font-weight: bold; font-size: 8.5px; margin-top: 4px; margin-bottom: 2px; text-transform: uppercase;">
        Calibration Results
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 8%;">Sr. No.</th>
                <th style="width: 23%;">Denomination</th>
                <th style="width: 25%;">Mass Value in g (Mc)</th>
                <th style="width: 22%;">Error in g</th>
                <th style="width: 22%;">Uncertainty (±) in g</th>
            </tr>
        </thead>
        <tbody>
            @foreach($points as $idx => $pt)
                <tr>
                    <td>{{ $pt['sr_no'] ?? ($idx + 1) }}</td>
                    <td>
                        <strong>{{ $pt['denom_label'] ?? $pt['denomination'] }}</strong>
                        @if(!empty($pt['mark'])) <span style="font-weight: bold; color: #1e3a8a;">{{ $pt['mark'] }}</span> @endif
                    </td>
                    <td style="font-weight: bold;">{{ $pt['formatted_mass'] ?? number_format((float)$pt['mass_conventional'], 5, '.', '') }}</td>
                    <td style="{{ ($pt['error'] ?? 0) < 0 ? 'color: #b91c1c;' : '' }}">
                        {{ $pt['formatted_error'] ?? number_format((float)$pt['error'], 5, '.', '') }}
                    </td>
                    <td>{{ $pt['formatted_unc'] ?? number_format((float)$pt['reported_uncertainty'], 6, '.', '') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Material of Weight statement from Report tab Row 33 -->
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #cbd5e1; background-color: #f8fafc; margin-bottom: 3px;">
        <tr>
            <td style="padding: 2.5px 5px; font-size: 7.5px;">
                <strong>Material of Weight:</strong> {{ $uuc_material ?? 'Stainless steel' }}
            </td>
            <td style="padding: 2.5px 5px; font-size: 7.5px; text-align: right;">
                <strong>Density of Weight:</strong> {{ number_format((float)($uuc_density ?? 7950), 0) }} ± {{ number_format((float)($uuc_density_unc ?? 140), 0) }} kg/m³
            </td>
        </tr>
    </table>

    <!-- Remarks Box from Excel Report tab Rows 35 to 47 -->
    <div class="remarks-box">
        <div class="remarks-title">Remarks:</div>
        @foreach($remarks as $rmk)
            <div class="remarks-item">{{ $rmk }}</div>
        @endforeach
    </div>

    <!-- Signatures -->
    <table class="signatures-table">
        <tr>
            <td style="text-align: left; padding-left: 20px;">
                <div class="sig-line"></div>
                <strong>Calibrated By :</strong> {{ $calibrated_by ?? 'Md. Tufajjal Miah' }}<br>
                <strong>Designation :</strong> {{ $calibrated_designation ?? 'Sr. Calibration Engineer' }}
            </td>
            <td style="text-align: right; padding-right: 20px;">
                <div class="sig-line" style="margin-left: auto;"></div>
                <strong>Authorized Signatory :</strong> {{ $authorized_signatory ?? 'Afzal Hussain' }}<br>
                <strong>Designation :</strong> {{ $authorized_designation ?? 'QM' }}
            </td>
        </tr>
    </table>

    <div class="end-text">
        == End of Certificate ==
    </div>

</body>
</html>
