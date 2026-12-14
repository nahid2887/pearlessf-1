<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Calibration Certificate Ready</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px;
            color: #334155;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        .email-header {
            background: linear-gradient(135deg, #1e3a5f, #2563eb);
            color: #ffffff;
            padding: 25px 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 22px;
            letter-spacing: 0.5px;
        }
        .email-body {
            padding: 30px;
        }
        .greeting {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #1e293b;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .info-table td {
            padding: 10px 14px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }
        .info-table td.label {
            font-weight: bold;
            width: 40%;
            color: #475569;
        }
        .info-table td.value {
            color: #0f172a;
        }
        .btn-download {
            display: inline-block;
            background: #16a34a;
            color: #ffffff !important;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            text-align: center;
        }
        .btn-view {
            display: inline-block;
            background: #2563eb;
            color: #ffffff !important;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0 20px 10px;
            text-align: center;
        }
        .button-group {
            text-align: center;
            margin: 25px 0;
        }
        .email-footer {
            background: #f8fafc;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }
        .badge-success {
            background: #dcfce7;
            color: #15803d;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>Peerless Calibration Services</h1>
            <p style="margin: 5px 0 0 0; opacity: 0.9; font-size: 13px;">ISO/IEC 17025 Accredited Calibration Laboratory</p>
        </div>

        <!-- Body -->
        <div class="email-body">
            <div class="greeting">Dear {{ $company->name ?? ($certificate->customer_name ?? 'Valued Client') }},</div>

            <p style="font-size: 14px; line-height: 1.5; color: #475569;">
                We are pleased to inform you that your calibration work has been successfully completed and your official Calibration Certificate is ready for download.
            </p>

            @if(!empty($customMessage))
                <div style="background: #eff6ff; border-left: 4px solid #3b82f6; padding: 12px 16px; margin: 15px 0; font-size: 13px; color: #1e40af;">
                    <strong>Note:</strong> {{ $customMessage }}
                </div>
            @endif

            <!-- Certificate Details Table -->
            <table class="info-table">
                <tr>
                    <td class="label">Certificate Number</td>
                    <td class="value"><strong style="color:#2563eb;">{{ $certificate->certificate_number }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Equipment Description</td>
                    <td class="value">{{ $certificate->equipment_description ?? 'Equipment Under Calibration' }}</td>
                </tr>
                <tr>
                    <td class="label">Date of Calibration</td>
                    <td class="value">{{ $certificate->certificate_date ? \Carbon\Carbon::parse($certificate->certificate_date)->format('d-F-Y') : date('d-F-Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Recommended Due Date</td>
                    <td class="value"><strong>{{ $certificate->next_calibration_date ? \Carbon\Carbon::parse($certificate->next_calibration_date)->format('d-F-Y') : '1 Year' }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Status</td>
                    <td class="value"><span class="badge-success">Issued & Verified</span></td>
                </tr>
            </table>

            <!-- Download Action Buttons -->
            <div class="button-group">
                <a href="{{ $downloadUrl }}" class="btn-download" target="_blank">
                    Download Certificate PDF
                </a>
                <a href="{{ $downloadUrl }}?inline=1" class="btn-view" target="_blank">
                    View in Browser
                </a>
            </div>

            <p style="font-size: 13px; color: #64748b; line-height: 1.5;">
                If you have any questions or require further assistance regarding this certificate, please do not hesitate to contact our calibration support team.
            </p>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p style="margin: 0 0 5px 0;"><strong>Peerless Calibration Services Ltd.</strong></p>
            <p style="margin: 0 0 5px 0;">Quality Management & Metrology Division</p>
            <p style="margin: 0;">This is an automated notification. Please do not reply directly to this email.</p>
        </div>
    </div>
</body>
</html>
