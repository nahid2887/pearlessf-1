<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate QR Code - {{ $certificate->certificate_number }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 20px;
            font-size: 13px;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1e3a8a;
            font-size: 22px;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p {
            color: #64748b;
            margin: 0;
            font-size: 12px;
        }
        .doc-title {
            text-align: center;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 10px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            border: 1px solid #bfdbfe;
        }
        .warning-box {
            background-color: #fffbeeb0;
            border-left: 4px solid #f59e0b;
            color: #b45309;
            padding: 10px 14px;
            margin-bottom: 20px;
            font-size: 12px;
            border-radius: 4px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .details-table th, .details-table td {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        .details-table th {
            background-color: #f1f5f9;
            color: #334155;
            width: 35%;
            font-weight: 600;
        }
        .details-table td {
            color: #0f172a;
        }
        .qr-section {
            text-align: center;
            margin-top: 25px;
            margin-bottom: 25px;
            padding: 20px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
        }
        .qr-image {
            margin: 0 auto 10px auto;
            display: block;
        }
        .qr-instruction {
            font-size: 12px;
            color: #475569;
            font-weight: 500;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Peerless Calibration Services Ltd.</h1>
        <p>Industrial Calibration & Testing Laboratory</p>
    </div>

    <div class="doc-title">
        CALIBRATION CERTIFICATE QR CODE VERIFICATION
    </div>

    <div class="warning-box">
        <strong>Notice:</strong> This document contains the QR Code verification for Calibration Certificate <strong>{{ $certificate->certificate_number }}</strong>. Full certificate details are provided upon payment completion.
    </div>

    <table class="details-table">
        <tr>
            <th>Certificate Number</th>
            <td><strong>{{ $certificate->certificate_number }}</strong></td>
        </tr>
        <tr>
            <th>Customer / Client Name</th>
            <td>{{ $certificate->customer_name ?? ($certificate->company->name ?? 'N/A') }}</td>
        </tr>
        <tr>
            <th>Equipment Description</th>
            <td>{{ $certificate->equipment_description ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Make / Model No.</th>
            <td>{{ $certificate->make ?? 'N/A' }} / {{ $certificate->model_no ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Serial Number</th>
            <td>{{ $certificate->serial_no ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Calibration Date</th>
            <td>{{ $cDate }}</td>
        </tr>
        <tr>
            <th>Recommended Due Date</th>
            <td>{{ $dDate }}</td>
        </tr>
    </table>

    <div class="qr-section">
        @if(!empty($qrCodeBase64))
            <img class="qr-image" src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" width="180" height="180" alt="Certificate QR Code">
        @endif
        <div class="qr-instruction">
            Scan this QR code with any camera or QR scanner to verify calibration certificate details and authenticity.
        </div>
    </div>

    <div class="footer">
        Peerless Calibration Services Ltd. &bull; Official Calibration Verification Document
    </div>

</body>
</html>
