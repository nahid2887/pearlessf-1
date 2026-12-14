<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Preview - {{ $certificate->certificate_number ?? 'Preview' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Spectral:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
        }
        @page {
            size: A4 portrait;
            margin: 8mm 10mm 8mm 10mm;
        }
        body {
            /*font-family: Arial, Helvetica, sans-serif;*/
            background: #e2e8f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .preview-container {
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
        }
        .preview-actions {
            background: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .preview-actions button, .preview-actions a {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin: 0 5px;
            text-decoration: none;
            display: inline-block;
        }
        .preview-actions button:hover, .preview-actions a:hover {
            background: #0056b3;
        }
        .preview-actions .btn-danger {
            background: #dc3545;
        }
        .preview-actions .btn-danger:hover {
            background: #b02a37;
        }
        .preview-actions .btn-secondary {
            background: #6c757d;
        }
        .preview-actions .btn-secondary:hover {
            background: #5a6268;
        }
        .certificate-container {
            width: 100%;
            background: white;
            box-shadow: 0 20px 35px -10px rgba(0,0,0,0.2);
            border-radius: 4px;
        }
        .page {
            page-break-after: always;
            break-after: page;
            position: relative;
            width: 100%;
            background: white;
        }
        .page:last-child {
            page-break-after: auto;
            break-after: auto;
        }
        .page-content {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .header-table {
            width: 100%;
            margin-bottom: 12px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo-cell {
            width: 20%;
            text-align: left;
        }
        .title-cell {
            width: 60%;
            text-align: center;
        }
        .right-logo-cell {
            width: 20%;
            text-align: right;
        }
        .title {
            font-size: 26px;
            font-weight: bold;
            color: #1e3a5f;
            text-transform: uppercase;
        }
        .logo-img {
            height: 80px;
        }
        .grid-table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
            margin-top: 8px;
        }
        .grid-table td {
            border: 1px solid #000;
            padding: 6px 10px;
            vertical-align: top;
        }
        .label {
            font-weight: 700;
            width: 1%;
            white-space: nowrap;
        }
        .value-cell {
            font-weight: normal;
        }
        .subheading {
            font-weight: 700;
            font-size: 13px;
            margin: 8px 0 4px 0;
            display: inline-block;
        }
        .separator-row td {
            border-top: 1.5px solid black;
        }
        .standard-details-table {
            width: 100%;
            border-collapse: collapse;
        }
        .standard-details-table th,
        .standard-details-table td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            text-align: left;
        }
        .results-table {
            width: 65%;
            border-collapse: collapse;
            margin: 8px 0;
        }
        .results-table th,
        .results-table td {
            border: 1px solid #000;
            padding: 5px 8px;
            text-align: center;
        }
        .test-title {
            font-weight: 700;
            font-size: 13px;
            margin: 8px 0 6px 0;
            background: #e8e8e8;
            padding: 3px 8px;
        }
        .linearity-table {
            width: 90%;
            border-collapse: collapse;
            margin: 8px 0;
        }
        .linearity-table th,
        .linearity-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            text-align: center;
        }
        .eccentricity-table {
            width: 75%;
            border-collapse: collapse;
            margin: 8px 0;
        }
        .eccentricity-table th,
        .eccentricity-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: center;
        }
        .max-error-box {
            margin-top: 10px;
            padding: 8px;
            border: 1px solid #000;
            width: 65%;
            text-align: center;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .signature-box {
            width: 45%;
        }
        .signature-line {
            margin-top: 30px;
            border-top: 1px solid #000;
            width: 80%;
        }
        .page-footer {
            margin-top: 12px;
            font-size: 9px;
            text-align: center;
            border-top: 1px dashed #ccc;
            padding-top: 8px;
            position: relative;
            min-height: 50px;
        }
        .qr-code-container {
            position: absolute;
            bottom: 5px;
            right: 10px;
            text-align: center;
        }
        .qr-code {
            width: 60px;
            height: 60px;
        }
        .qr-label {
            font-size: 8px;
            color: #666;
            margin-top: 2px;
        }
        .remarks-list {
            padding-left: 18px;
        }
        .remarks-list li {
            margin-bottom: 3px;
        }
        .env-row {
            display: flex;
            gap: 20px;
            margin: 5px 0;
        }
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .preview-container {
                max-width: 100%;
                padding: 0;
                margin: 0;
            }
            .certificate-container {
                box-shadow: none;
                padding: 0;
                margin: 0;
            }
            .preview-actions {
                display: none !important;
            }
            .page {
                page-break-after: always;
                break-after: page;
            }
            .logo-img {
                height: 70px;
            }
            .title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
<div class="preview-container">

    <!-- Preview Actions Bar -->
    <div class="preview-actions no-print">
        <button onclick="window.print()">
            <i class="fas fa-print"></i> Print / Save as PDF
        </button>
        <a href="{{ route('certificates.download', $certificate->id) }}" class="btn-danger">
            <i class="fas fa-file-pdf"></i> Download PDF
        </a>
        <a href="{{ route('certificates.show', $certificate->id) }}" class="btn-secondary">
            <i class="fas fa-eye"></i> View Details
        </a>
        <a href="{{ route('certificates.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="certificate-container">

        <!-- ==================== PAGE 1 ==================== -->
        <div class="page">
            <div class="page-content">
                <table class="header-table" width="100%">
                    <tr>
                        <td class="logo-cell"><img src="{{ asset('favicon.png') }}" class="logo-img" height="80" onerror="this.style.display='none'"></td>
                        <td class="title-cell"><div class="title">Calibration Certificate</div></td>
                        <td class="right-logo-cell"><img src="{{ asset('OIP.png') }}" class="logo-img" height="80" onerror="this.style.display='none'"></td>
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
                            {{ $certificate->company->name ?? '--' }}<br>
                            {{ $certificate->company_address ?? '--' }}
                        </td>
                        <td width="50%" valign="top">
                            <strong>Receipt No:</strong> {{ $certificate->receipt_no ?? '--' }}<br>
                            <strong>Date of Receipt:</strong> {{ $certificate->receipt_date ? \Carbon\Carbon::parse($certificate->receipt_date)->format('d-M-y') : '--' }}<br>
                            <strong>Calibrated at:</strong> {{ $certificate->calibrated_at ?? '--' }}<br>
                            <strong>Condition On Receipt:</strong> {{ $certificate->condition_on_receipt ?? '--' }}<br>
                            <strong>Location:</strong> {{ $certificate->location ?? '--' }}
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
                            <strong>Range:</strong> {{ $certificate->range_min ?? '--' }} to {{ $certificate->range_max ?? '--' }} {{ $certificate->least_count_unit ?? 'g' }}<br>
                            <strong>Model No.:</strong> {{ $certificate->model_no ?? '--' }}<br>
                            <strong>Least Count:</strong> {{ $certificate->least_count ?? '--' }} {{ $certificate->least_count_unit ?? 'g' }}<br>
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
                                    <td>{{ $certificate->weightSet->name ?? '--' }}</td>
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
                This certificate shall not be reproduced except in full, without written approval of the laboratory.
                <div class="qr-code-container">
                    <img src="https://chart.googleapis.com/chart?chs=60x60&cht=qr&chl={{ urlencode(route('certificates.download', $certificate->id)) }}" class="qr-code" alt="QR Code">
                    <div class="qr-label">Scan to Download PDF</div>
                </div>
            </div>
        </div>

        <!-- ==================== PAGE 2 ==================== -->
        <div class="page">
            <div class="page-content">
                <table class="header-table" width="100%">
                    <tr>
                        <td class="logo-cell"><img src="{{ asset('favicon.png') }}" class="logo-img" height="80" onerror="this.style.display='none'"></td>
                        <td class="title-cell"><div class="title">Calibration Certificate</div></td>
                        <td class="right-logo-cell"><img src="{{ asset('OIP.png') }}" class="logo-img" height="80" onerror="this.style.display='none'"></td>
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
                            <div><strong>50% of Range :</strong> {{ number_format($repeatabilityData->first()->fifty_percent_reading ?? 0, 2) }} kg | <strong>100% of Range :</strong> {{ number_format($repeatabilityData->first()->hundred_percent_reading ?? 0, 2) }} kg</div>
                            <table class="results-table" width="65%">
                                <thead><tr><th>Sl. No.</th><th>50% of Range (kg)</th><th>100% of Range (kg)</th></tr></thead>
                                <tbody>
                                @foreach($repeatabilityData as $data)
                                    <tr><td>{{ $data->reading_number }}</td><td>{{ number_format($data->fifty_percent_reading ?? 0, 2) }}</td><td>{{ number_format($data->hundred_percent_reading ?? 0, 2) }}</td></tr>
                                @endforeach
                                <tr style="border-top:1.5px solid #000;"><td><strong>Mean</strong></td><td><strong>{{ number_format($repeatabilityData->avg('fifty_percent_reading') ?? 0, 2) }}</strong></td><td><strong>{{ number_format($repeatabilityData->avg('hundred_percent_reading') ?? 0, 2) }}</strong></td></tr>
                                <tr><td><strong>Standard Deviation</strong></td><td><strong>{{ number_format($repeatabilityData->avg('standard_deviation') ?? 0, 2) }}</strong></td><td><strong>{{ number_format($repeatabilityData->avg('standard_deviation') ?? 0, 2) }}</strong></td></tr>
                                <tr><td><strong>Drift</strong></td><td><strong>0.01</strong></td><td><strong>0.01</strong></td></tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <div class="test-title">2. Linearity Test :</div>
                            <table class="linearity-table" width="90%">
                                <thead><tr><th>S.No.</th><th>Applied Mass (kg)</th><th>Test Reading (kg)</th><th>Error (kg)</th><th>Uncertainty ± (kg)</th></tr></thead>
                                <tbody>
                                @foreach($linearityData as $data)
                                    <tr><td>{{ $data->serial_no }}</td><td>{{ number_format($data->applied_mass, 5) }}</td><td>{{ number_format($data->test_reading, 3) }}</td><td>{{ number_format($data->error, 5) }}</td><td>{{ number_format($data->uncertainty, 5) }}</td></tr>
                                @endforeach
                                </tbody>
                            </table>
                            <div style="margin-top:6px; text-align:center;"><strong>Linearity Error (Max) :</strong> {{ number_format($linearityData->max('error') ?? 0, 5) }} kg | <strong>Linearity (% of Full Scale) :</strong> {{ number_format(($linearityData->max('error') ?? 0) / ($certificate->range_max ?? 100) * 100, 5) }}%</div>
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
                This certificate shall not be reproduced except in full, without written approval of the laboratory.
                <div class="qr-code-container">
                    <img src="https://chart.googleapis.com/chart?chs=60x60&cht=qr&chl={{ urlencode(route('certificates.download', $certificate->id)) }}" class="qr-code" alt="QR Code">
                    <div class="qr-label">Scan to Download PDF</div>
                </div>
            </div>
        </div>

        <!-- ==================== PAGE 3 ==================== -->
        <div class="page">
            <div class="page-content">
                <table class="header-table" width="100%">
                    <tr>
                        <td class="logo-cell"><img src="{{ asset('favicon.png') }}" class="logo-img" height="80" onerror="this.style.display='none'"></td>
                        <td class="title-cell"><div class="title">Calibration Certificate</div></td>
                        <td class="right-logo-cell"><img src="{{ asset('OIP.png') }}" class="logo-img" height="80" onerror="this.style.display='none'"></td>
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
                                <thead><tr><th>S.No.</th><th>Position</th><th>Test Reading (kg)</th><th>Error (kg)</th></tr></thead>
                                <tbody>
                                @foreach($eccentricityData as $index => $data)
                                    <tr><td>{{ $index + 1 }}</td><td>{{ $data->position ?? '--' }}</td><td>{{ number_format($data->test_reading ?? 0, 2) }}</td><td>{{ number_format($data->deviation_from_centre ?? 0, 2) }}</td></tr>
                                @endforeach
                                </tbody>
                            </table>
                            <div class="max-error-box"><strong>Maximum Error : {{ number_format($eccentricityData->max('deviation_from_centre') ?? 0, 2) }} kg</strong></div>
                        </td>
                    </tr>
                    @if(!empty($certificate->notes))
                    <tr class="separator-row"><td colspan="2"></td></tr>
                    <tr>
                        <td colspan="2">
                            <div class="test-title" style="margin-top: 6px;">Notes :</div>
                            <ul class="remarks-list" style="margin-top: 4px; padding-left: 18px;">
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
                --- End of Certificate ---
                <div class="qr-code-container">
                    <img src="https://chart.googleapis.com/chart?chs=60x60&cht=qr&chl={{ urlencode(route('certificates.download', $certificate->id)) }}" class="qr-code" alt="QR Code">
                    <div class="qr-label">Scan to Download PDF</div>
                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>
