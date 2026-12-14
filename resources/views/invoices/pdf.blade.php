<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 11.5px;
            color: #1e293b;
            margin: 0;
            padding: 0;
            line-height: 1.5;
            background: #ffffff;
        }
        .top-banner {
            background-color: #0f294a;
            color: #ffffff;
            padding: 26px 34px 22px 34px;
            border-bottom: 5px solid #2563eb;
        }
        .banner-table {
            width: 100%;
            border-collapse: collapse;
        }
        .banner-table td {
            vertical-align: middle;
        }
        .logo-wrap {
            width: 56px;
            padding-right: 12px;
        }
        .logo-img {
            width: 48px;
            height: 48px;
            border-radius: 6px;
            background: #ffffff;
            padding: 4px;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #ffffff;
            margin: 0 0 2px 0;
            letter-spacing: 0.3px;
        }
        .company-tagline {
            font-size: 10px;
            color: #cbd5e1;
            margin: 0;
        }
        .invoice-heading {
            text-align: right;
        }
        .invoice-word {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #ffffff;
            margin: 0 0 4px 0;
        }
        .invoice-num {
            font-size: 12px;
            color: #93c5fd;
            font-weight: bold;
            margin: 0 0 6px 0;
        }
        .status-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .status-paid { background-color: #16a34a; color: #ffffff; }
        .status-due { background-color: #f59e0b; color: #ffffff; }
        .status-partial_paid { background-color: #0284c7; color: #ffffff; }
        .status-unpaid { background-color: #dc2626; color: #ffffff; }

        .content-wrap {
            padding: 26px 34px 20px 34px;
        }

        .info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .info-grid > tbody > tr > td {
            vertical-align: top;
            width: 50%;
        }
        .card-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #1e3a5f;
            border-radius: 5px;
            padding: 13px 15px;
        }
        .card-label {
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: #64748b;
            margin-bottom: 6px;
        }
        .client-name {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 4px;
        }
        .client-line {
            font-size: 11px;
            color: #334155;
            margin-bottom: 2px;
        }
        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }
        .detail-table td {
            padding: 3px 0;
            font-size: 11px;
        }
        .detail-table td.k {
            color: #64748b;
            font-weight: bold;
            width: 45%;
        }
        .detail-table td.v {
            color: #0f172a;
            text-align: right;
            font-weight: bold;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
            border: 1px solid #cbd5e1;
        }
        .items-table thead th {
            background-color: #1e3a5f;
            color: #ffffff;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 11px 12px;
            text-align: left;
        }
        .items-table thead th.right,
        .items-table tbody td.right {
            text-align: right;
        }
        .items-table tbody td {
            padding: 13px 12px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
            background: #ffffff;
        }
        .item-title {
            font-size: 12.5px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 3px;
        }
        .item-desc {
            font-size: 10.5px;
            color: #64748b;
        }

        .summary-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .summary-grid td {
            vertical-align: top;
        }
        .stamp-cell {
            width: 52%;
            padding-right: 18px;
        }
        .totals-cell {
            width: 48%;
        }
        .stamp-box {
            display: inline-block;
            border: 3px solid #16a34a;
            color: #16a34a;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .stamp-box-due {
            display: inline-block;
            border: 3px solid #d97706;
            color: #b45309;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .notice-box {
            background: #f1f5f9;
            border-left: 4px solid #2563eb;
            padding: 10px 12px;
            border-radius: 3px;
            font-size: 10.5px;
            color: #334155;
        }

        .totals-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
        }
        .totals-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11.5px;
        }
        .totals-table td.lbl {
            color: #475569;
            font-weight: bold;
            background: #f8fafc;
        }
        .totals-table td.amt {
            text-align: right;
            font-weight: bold;
            color: #0f172a;
        }
        .totals-table tr.grand-due td {
            background-color: #fef3c7;
            color: #92400e;
            font-size: 13.5px;
            border-top: 2px solid #f59e0b;
            border-bottom: none;
        }
        .totals-table tr.grand-paid td {
            background-color: #dcfce7;
            color: #166534;
            font-size: 13.5px;
            border-top: 2px solid #16a34a;
            border-bottom: none;
        }

        .sig-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 34px;
            margin-bottom: 14px;
        }
        .sig-table td {
            width: 50%;
            vertical-align: bottom;
        }
        .sig-line {
            width: 180px;
            border-top: 1px solid #64748b;
            padding-top: 5px;
            font-size: 10.5px;
            color: #475569;
            font-weight: bold;
        }

        .footer-bar {
            background: #f8fafc;
            border-top: 1px solid #cbd5e1;
            padding: 12px 34px;
            text-align: center;
            font-size: 10px;
            color: #64748b;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
        }
    </style>
</head>
<body>
    @php
        $isPaid = ($invoice->payment_status === 'paid' || (float) $invoice->due_amount <= 0);
        $logoPath = public_path('assets/dist/img/favicon.png');
        $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;
    @endphp

    <!-- Top Brand Banner -->
    <div class="top-banner">
        <table class="banner-table">
            <tr>
                @if($logoBase64)
                    <td class="logo-wrap">
                        <img src="{{ $logoBase64 }}" alt="Peerless Logo" class="logo-img">
                    </td>
                @endif
                <td>
                    <div class="company-name">Peerless Calibration Services Ltd.</div>
                    <p class="company-tagline">ISO/IEC 17025 Calibration &amp; Testing Laboratory Services</p>
                    <p class="company-tagline">Email: {{ config('mail.from.address', 'noreply@peerless.com') }}</p>
                </td>
                <td class="invoice-heading">
                    <div class="invoice-word">INVOICE</div>
                    <div class="invoice-num">#{{ $invoice->invoice_number }}</div>
                    <span class="status-pill status-{{ $invoice->payment_status }}">
                        {{ $isPaid ? 'PAID IN FULL' : strtoupper(str_replace('_', ' ', $invoice->payment_status)) }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <div class="content-wrap">
        <!-- Billing & Invoice Details -->
        <table class="info-grid">
            <tr>
                <td style="padding-right: 10px;">
                    <div class="card-box">
                        <div class="card-label">Billed To</div>
                        <div class="client-name">{{ $company->name ?? 'Valued Customer' }}</div>
                        @if($company && $company->full_address && $company->full_address !== 'N/A')
                            <div class="client-line">{{ $company->full_address }}</div>
                        @endif
                        @if($company && ($company->email_primary || $company->email_alternative))
                            <div class="client-line"><strong>Email:</strong> {{ $company->email_primary ?: $company->email_alternative }}</div>
                        @endif
                        @if($company && ($company->contact_primary || $company->contact_alternative))
                            <div class="client-line"><strong>Phone:</strong> {{ $company->contact_primary ?: $company->contact_alternative }}</div>
                        @endif
                    </div>
                </td>
                <td style="padding-left: 10px;">
                    <div class="card-box">
                        <div class="card-label">Invoice Information</div>
                        <table class="detail-table">
                            <tr>
                                <td class="k">Invoice Number</td>
                                <td class="v">{{ $invoice->invoice_number }}</td>
                            </tr>
                            <tr>
                                <td class="k">Invoice Date</td>
                                <td class="v">{{ $invoice->invoice_date ? $invoice->invoice_date->format('d M, Y') : now()->format('d M, Y') }}</td>
                            </tr>
                            <tr>
                                <td class="k">Due Date</td>
                                <td class="v">{{ $isPaid ? 'Paid' : ($invoice->due_date ? $invoice->due_date->format('d M, Y') : 'On Receipt') }}</td>
                            </tr>
                            @if($invoice->order_number)
                            <tr>
                                <td class="k">Order Reference</td>
                                <td class="v">#{{ $invoice->order_number }}</td>
                            </tr>
                            @endif
                            @if($invoice->receipt_no)
                            <tr>
                                <td class="k">Receipt No</td>
                                <td class="v">{{ $invoice->receipt_no }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Line Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 7%;">#</th>
                    <th style="width: 45%;">Calibration Service / Task Description</th>
                    <th style="width: 16%;">Order #</th>
                    <th class="right" style="width: 16%;">Total (BDT)</th>
                    <th class="right" style="width: 16%;">Due (BDT)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>01</strong></td>
                    <td>
                        <div class="item-title">{{ $invoice->task_name }}</div>
                        @if($invoice->notes)
                            <div class="item-desc">{{ $invoice->notes }}</div>
                        @else
                            <div class="item-desc">Calibration service &amp; documentation as per order specification.</div>
                        @endif
                    </td>
                    <td>{{ $invoice->order_number ? '#' . $invoice->order_number : 'N/A' }}</td>
                    <td class="right"><strong>{{ number_format((float) $invoice->total_amount, 2) }}</strong></td>
                    <td class="right" style="color: {{ $isPaid ? '#166534' : '#b45309' }};">
                        <strong>{{ number_format((float) $invoice->due_amount, 2) }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Stamp + Totals -->
        <table class="summary-grid">
            <tr>
                <td class="stamp-cell">
                    @if($isPaid)
                        <div class="stamp-box">PAID &bull; COMPLETED</div>
                    @else
                        <div class="stamp-box-due">PAYMENT DUE</div>
                    @endif

                    <div class="notice-box">
                        @if($isPaid)
                            <strong>Payment Received:</strong> Thank you for your payment. Your calibration work and payment are complete, and your official Calibration Certificate has been issued.
                        @else
                            <strong>Work Completed — Payment Due:</strong> Your calibration work has been completed. Please settle the balance due of <strong>BDT {{ number_format((float) $invoice->due_amount, 2) }}</strong> to receive your official Calibration Certificate PDF.
                        @endif
                    </div>
                </td>
                <td class="totals-cell">
                    <table class="totals-table">
                        <tr>
                            <td class="lbl">Subtotal / Total</td>
                            <td class="amt">BDT {{ number_format((float) $invoice->total_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="lbl">Amount Paid</td>
                            <td class="amt" style="color: #166534;">BDT {{ number_format((float) $invoice->paid_amount, 2) }}</td>
                        </tr>
                        <tr class="{{ $isPaid ? 'grand-paid' : 'grand-due' }}">
                            <td class="lbl" style="background: transparent; color: inherit;">
                                {{ $isPaid ? 'Balance Due (Paid)' : 'Total Balance Due' }}
                            </td>
                            <td class="amt" style="color: inherit;">
                                BDT {{ number_format((float) $invoice->due_amount, 2) }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Signature Area -->
        <table class="sig-table">
            <tr>
                <td>
                    <div class="sig-line">Authorized Signature<br><span style="font-weight: normal; font-size: 9.5px;">Peerless Calibration Services Ltd.</span></div>
                </td>
                <td style="text-align: right;">
                    <div class="sig-line" style="margin-left: auto; text-align: center;">Customer Acknowledgment</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer-bar">
        <strong>Peerless Calibration Services Ltd.</strong> &bull; Computer-generated official invoice &bull; Generated on {{ now()->format('d M, Y h:i A') }}
    </div>
</body>
</html>
