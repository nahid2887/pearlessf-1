{{-- resources/views/certificates/show.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Certificate Details - ' . ($certificate->certificate_number ?? 'N/A'))

@section('admin')
    <style>
        /* ============================================================
           PRINT STYLES
           ============================================================ */
        @media print {
            .no-print, .main-header, .main-sidebar, .main-footer, .content-header, .nav-tabs, .overview-cards, .action-toolbar {
                display: none !important;
            }
            .content-wrapper {
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            .certificate-wrapper {
                background: white !important;
                padding: 0 !important;
            }
            .certificate-sheet {
                box-shadow: none !important;
                margin-bottom: 0 !important;
                page-break-after: always;
                break-after: page;
            }
            .certificate-sheet:last-child {
                page-break-after: auto;
                break-after: auto;
            }
        }

        /* ============================================================
           PREMIUM SHOW PAGE STYLES
           ============================================================ */
        .cert-header-banner {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-radius: 12px;
            padding: 20px 24px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .metric-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px 18px;
            height: 100%;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .metric-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-color: #cbd5e1;
        }
        .metric-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        /* Tab Navigation */
        .custom-cert-tabs {
            border-bottom: 2px solid #e2e8f0;
            margin-bottom: 20px;
        }
        .custom-cert-tabs .nav-link {
            color: #64748b;
            font-weight: 600;
            font-size: 14px;
            padding: 10px 20px;
            border: none;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
            background: transparent;
            transition: all 0.2s;
        }
        .custom-cert-tabs .nav-link:hover {
            color: #2563eb;
        }
        .custom-cert-tabs .nav-link.active {
            color: #2563eb;
            border-bottom-color: #2563eb;
            background: transparent;
        }

        /* ============================================================
           AUTHENTIC A4 CERTIFICATE SHEET RENDERING
           ============================================================ */
        .certificate-wrapper {
            background: #cbd5e1;
            padding: 30px 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 28px;
            border-radius: 12px;
        }

        .certificate-sheet {
            width: 100%;
            max-width: 850px;
            background: #ffffff;
            padding: 36px 42px 30px 42px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            border-radius: 3px;
            position: relative;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
            color: #000000;
        }

        .sheet-header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .sheet-header-table td {
            vertical-align: middle;
        }
        .sheet-logo-left {
            width: 22%;
            text-align: left;
        }
        .sheet-title-center {
            width: 56%;
            text-align: center;
        }
        .sheet-logo-right {
            width: 22%;
            text-align: right;
        }
        .sheet-title {
            font-size: 24px;
            font-weight: 800;
            color: #1e3a5f;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
            line-height: 1.2;
        }
        .sheet-logo-img {
            max-height: 75px;
            max-width: 140px;
            object-fit: contain;
        }

        /* Certificate Grid & Tables */
        .cert-grid {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000000;
            margin-top: 6px;
        }
        .cert-grid td {
            border: 1px solid #000000;
            padding: 5px 8px;
            vertical-align: top;
            font-size: 11.5px;
            line-height: 1.35;
        }
        .cert-grid .no-border-cell {
            border: none;
            padding: 0;
        }
        .cert-grid .border-bottom-only {
            border-left: none;
            border-right: none;
            border-top: none;
        }
        .cert-grid .section-divider {
            border-top: 1.5px solid #000000;
            padding: 0 !important;
            height: 1px;
        }

        .inner-meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .inner-meta-table td {
            border: none !important;
            padding: 2px 4px;
            font-size: 11.5px;
            vertical-align: top;
        }
        .inner-meta-table .label {
            font-weight: bold;
            white-space: nowrap;
            width: 1%;
            color: #000000;
            padding-right: 6px;
        }
        .inner-meta-table .colon {
            width: 10px;
            text-align: center;
            font-weight: bold;
            padding: 2px 0;
        }
        .inner-meta-table .val {
            color: #000000;
            word-break: break-word;
        }

        .section-heading-text {
            font-weight: bold;
            font-size: 12px;
            color: #000000;
            margin-bottom: 2px;
            display: inline-block;
        }

        .test-title-bar {
            font-weight: bold;
            font-size: 12px;
            background: #f1f5f9;
            padding: 4px 8px;
            margin: 6px 0 6px 0;
            border-left: 3px solid #1e3a5f;
        }

        .sheet-subtable {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0;
            font-size: 11px;
        }
        .sheet-subtable th,
        .sheet-subtable td {
            border: 1px solid #000000;
            padding: 4px 6px;
            text-align: center;
            vertical-align: middle;
        }
        .sheet-subtable th {
            background-color: #f8fafc;
            font-weight: bold;
            font-size: 11px;
        }
        .sheet-subtable td.text-left {
            text-align: left;
        }

        .sheet-footer {
            margin-top: 15px;
            border-top: 1px dashed #94a3b8;
            padding-top: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9.5px;
            color: #475569;
        }

        .signature-block {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            margin-bottom: 4px;
        }
        .signature-item {
            width: 46%;
        }
        .signature-rule {
            border-top: 1px solid #000000;
            margin-top: 25px;
            margin-bottom: 4px;
            width: 85%;
        }
        .signature-meta {
            font-size: 11px;
            line-height: 1.35;
        }

        .page-badge-top {
            position: absolute;
            top: 12px;
            right: 18px;
            font-size: 11px;
            font-weight: bold;
            color: #475569;
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
        }
    </style>

@php
    $rawLc = (string)($certificate->least_count ?? '0.01');
    $trimmedLc = rtrim(rtrim($rawLc, '0'), '.');
    if ($trimmedLc === '' || $trimmedLc === '0') $trimmedLc = '0.01';
    $dotPos = strpos($trimmedLc, '.');
    $decimalPlaces = ($dotPos !== false) ? max(2, strlen($trimmedLc) - $dotPos - 1) : 2;
    $unit = $certificate->least_count_unit ?? ($certificate->range_max_unit ?? 'g');

    $formattedRangeMin = is_numeric($certificate->range_min) ? number_format((float)$certificate->range_min, $decimalPlaces) : ($certificate->range_min ?? '0');
    $formattedRangeMax = is_numeric($certificate->range_max) ? number_format((float)$certificate->range_max, $decimalPlaces) : ($certificate->range_max ?? '1200');
    $formattedLeastCount = is_numeric($certificate->least_count) ? number_format((float)$certificate->least_count, $decimalPlaces) : ($certificate->least_count ?? '0.01');

    $cDate = $certificate->certificate_date ? \Carbon\Carbon::parse($certificate->certificate_date)->format('d-M-Y') : '--';
    $dDate = $certificate->next_calibration_date ? \Carbon\Carbon::parse($certificate->next_calibration_date)->format('d-M-Y') : '--';
    $qrText = "Certificate No: " . ($certificate->certificate_number ?? '--') . "\nDate of Calibration: " . $cDate . "\nRecom. Due Date: " . $dDate;
    $qrSvgBase64 = base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(70)->generate($qrText));
    $hasPdf = $certificate->pdf_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($certificate->pdf_path);
@endphp

    <!-- ==================== HEADER & QUICK ACTIONS ==================== -->
    <div class="content-header no-print pt-3 pb-2">
        <div class="container-fluid">
            <!-- Breadcrumbs -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-2 small font-weight-bold">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('certificates.index') }}">Certificates</a></li>
                    <li class="breadcrumb-item active text-muted" aria-current="page">{{ $certificate->certificate_number }}</li>
                </ol>
            </nav>

            <!-- Top Banner Card -->
            <div class="cert-header-banner d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <h1 class="h3 font-weight-bold text-white mb-0 mr-2" style="font-size: 22px;">
                            <i class="fas fa-certificate text-warning mr-2"></i> {{ $certificate->certificate_number ?? 'Certificate Details' }}
                        </h1>
                        @php
                            $status = strtolower($certificate->status ?? 'issued');
                            $badgeClass = match($status) {
                                'approved' => 'badge-success',
                                'draft' => 'badge-warning',
                                default => 'badge-info',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} px-2 py-1 text-uppercase font-weight-bold" style="font-size: 11px; letter-spacing: 0.5px;">
                            {{ $status }}
                        </span>
                        @if($hasPdf)
                            <span class="badge badge-light text-success px-2 py-1 font-weight-bold" style="font-size: 11px;">
                                <i class="fas fa-check-circle mr-1"></i> PDF Ready
                            </span>
                        @else
                            <span class="badge badge-secondary px-2 py-1" style="font-size: 11px;">
                                <i class="fas fa-clock mr-1"></i> PDF Pending
                            </span>
                        @endif
                    </div>
                    <div class="text-white-50 small">
                        <span><i class="fas fa-building mr-1"></i> {{ $certificate->company->name ?? ($certificate->customer_name ?? 'Client') }}</span>
                        <span class="mx-2">&bull;</span>
                        <span><i class="fas fa-tools mr-1"></i> {{ $certificate->equipment_description ?? 'Equipment' }}</span>
                        <span class="mx-2">&bull;</span>
                        <span><i class="far fa-calendar-alt mr-1"></i> Calibrated: {{ $cDate }}</span>
                        <span class="mx-2">&bull;</span>
                        <span><i class="far fa-calendar-check mr-1"></i> Next Due: {{ $dDate }}</span>
                    </div>
                </div>

                <!-- Action Buttons Toolbar -->
                <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                    <!-- Generate PDF Button -->
                    <button type="button" class="btn btn-danger font-weight-bold shadow-sm mr-2" onclick="triggerRegeneratePdf()" id="btnGenPdf">
                        <i class="fas fa-file-pdf mr-1"></i> Generate PDF
                    </button>

                    <!-- Download PDF Button -->
                    <a href="{{ route('certificates.download', $certificate->id) }}" class="btn btn-success font-weight-bold shadow-sm mr-2" id="btnDownloadPdf">
                        <i class="fas fa-download mr-1"></i> Download PDF
                    </a>

                    <!-- Print View Button -->
                    <a href="{{ route('certificates.print', $certificate->id) }}" target="_blank" class="btn btn-info font-weight-bold shadow-sm mr-2">
                        <i class="fas fa-print mr-1"></i> Print
                    </a>

                    <!-- Edit Certificate Button -->
                    <a href="{{ route('certificates.edit', $certificate->id) }}" class="btn btn-warning text-dark font-weight-bold shadow-sm mr-2">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>

                    <!-- Send Email Button -->
                    <form action="{{ route('certificates.send-email', $certificate->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Send certificate notification email to client?');">
                        @csrf
                        <button type="submit" class="btn btn-outline-light font-weight-bold shadow-sm mr-2" title="Email certificate to customer">
                            <i class="fas fa-envelope mr-1"></i> Email
                        </button>
                    </form>

                    <!-- Back to List Button -->
                    <a href="{{ route('certificates.index') }}" class="btn btn-secondary font-weight-bold shadow-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>
            </div>

            <!-- Overview Metrics Grid -->
            <div class="row overview-cards mb-4">
                <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
                    <div class="metric-card d-flex align-items-center">
                        <div class="metric-icon-box bg-primary-soft text-primary mr-3" style="background:#e0f2fe; color:#0284c7;">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-muted small font-weight-bold">CUSTOMER / COMPANY</div>
                            <div class="font-weight-bold text-dark text-truncate" title="{{ $certificate->company->name ?? ($certificate->customer_name ?? 'N/A') }}">
                                {{ $certificate->company->name ?? ($certificate->customer_name ?? 'N/A') }}
                            </div>
                            <small class="text-muted text-truncate d-block">{{ $certificate->company_address ?? 'Address on file' }}</small>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
                    <div class="metric-card d-flex align-items-center">
                        <div class="metric-icon-box mr-3" style="background:#fef3c7; color:#d97706;">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-muted small font-weight-bold">EQUIPMENT & MAKE</div>
                            <div class="font-weight-bold text-dark text-truncate" title="{{ $certificate->equipment_description }}">
                                {{ $certificate->equipment_description ?? 'Weighing Balance' }}
                            </div>
                            <small class="text-muted text-truncate d-block">Make: {{ $certificate->make ?? 'N/A' }} | Model: {{ $certificate->model_no ?? 'N/A' }}</small>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
                    <div class="metric-card d-flex align-items-center">
                        <div class="metric-icon-box mr-3" style="background:#dcfce7; color:#16a34a;">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-muted small font-weight-bold">RANGE & ACCURACY</div>
                            <div class="font-weight-bold text-dark text-truncate">
                                {{ $formattedRangeMin }} to {{ $formattedRangeMax }} {{ $unit }}
                            </div>
                            <small class="text-muted text-truncate d-block">Least Count: {{ $formattedLeastCount }} {{ $unit }} (Class {{ $certificate->equipment_class ?? 'II' }})</small>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
                    <div class="metric-card d-flex align-items-center">
                        <div class="metric-icon-box mr-3" style="background:#f1f5f9; color:#475569;">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-muted small font-weight-bold">CALIBRATION STANDARD</div>
                            <div class="font-weight-bold text-dark text-truncate" title="{{ $certificate->weightSet->name ?? ($certificate->weight_set_names ?? 'Standard Weights') }}">
                                {{ $certificate->weightSet->name ?? ($certificate->weight_set_names ?? 'Standard Weights') }}
                            </div>
                            <small class="text-muted text-truncate d-block">Valid Upto: {{ $certificate->standard_valid_upto ? \Carbon\Carbon::parse($certificate->standard_valid_upto)->format('d-M-Y') : '--' }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View Switcher Tabs -->
            <ul class="nav nav-tabs custom-cert-tabs no-print" id="certViewTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="sheet-tab" data-toggle="tab" href="#sheetViewTab" role="tab">
                        <i class="fas fa-file-invoice mr-2"></i> Certificate Sheet View (3 Pages)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pdf-tab" data-toggle="tab" href="#pdfViewTab" role="tab">
                        <i class="fas fa-file-pdf mr-2 text-danger"></i> Live PDF Document Viewer
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="data-tab" data-toggle="tab" href="#dataViewTab" role="tab">
                        <i class="fas fa-table mr-2 text-primary"></i> Test Data & Calculations
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="audit-tab" data-toggle="tab" href="#auditViewTab" role="tab">
                        <i class="fas fa-history mr-2 text-dark"></i> Audit Trail & History ({{ count($auditLogs ?? []) }})
                    </a>
                </li>
            </ul>

        </div>
    </div>

    <!-- ==================== MAIN CONTENT ==================== -->
    <section class="content pb-5">
        <div class="container-fluid">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show no-print shadow-sm mb-3" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show no-print shadow-sm mb-3" role="alert">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <div class="tab-content" id="certTabContent">

                <!-- ==================== TAB 1: 3-PAGE SHEET VIEW ==================== -->
                <div class="tab-pane fade show active" id="sheetViewTab" role="tabpanel">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
                        <span class="text-muted small">
                            <i class="fas fa-info-circle text-primary mr-1"></i> Showing exact 3-page certificate layout formatted according to calibration lab standards.
                        </span>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                                <i class="fas fa-print mr-1"></i> Print Current Sheet
                            </button>
                            <a href="{{ route('certificates.download', $certificate->id) }}?inline=1" target="_blank" class="btn btn-outline-primary">
                                <i class="fas fa-external-link-alt mr-1"></i> Full Window
                            </a>
                        </div>
                    </div>

                    <div class="certificate-wrapper">

                        <!-- ==================== PAGE 1 ==================== -->
                        <div class="certificate-sheet" id="sheetPage1">
                            <div class="page-badge-top no-print">Page 1 of 3</div>

                            <!-- Header with logos -->
                            <table class="sheet-header-table">
                                <tr>
                                    <td class="sheet-logo-left">
                                        <img src="{{ asset('favicon.png') }}" alt="PCSL Logo" class="sheet-logo-img" onerror="this.style.display='none'">
                                    </td>
                                    <td class="sheet-title-center">
                                        <h2 class="sheet-title">Calibration Certificate</h2>
                                    </td>
                                    <td class="sheet-logo-right">
                                        <img src="{{ asset('OIP.png') }}" alt="Accreditation Logo" class="sheet-logo-img" onerror="this.style.display='none'">
                                    </td>
                                </tr>
                            </table>

                            <!-- Main Grid Table -->
                            <table class="cert-grid">
                                <tr>
                                    <td colspan="2" style="text-align: right; font-size: 10px; font-weight: bold; background: #fafafa; border-bottom: 1.5px solid #000;">
                                        Page 1 of 3
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 50%;">
                                        <table class="inner-meta-table">
                                            <tr>
                                                <td class="label">Certificate No</td>
                                                <td class="colon">:</td>
                                                <td class="val font-weight-bold">{{ $certificate->certificate_number ?? '--' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="label">Date of calibration</td>
                                                <td class="colon">:</td>
                                                <td class="val">{{ $certificate->certificate_date ? \Carbon\Carbon::parse($certificate->certificate_date)->format('d F Y') : '--' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td style="width: 50%;">
                                        <table class="inner-meta-table">
                                            <tr>
                                                <td class="label">Date of Issue</td>
                                                <td class="colon">:</td>
                                                <td class="val">{{ $certificate->issue_date ? \Carbon\Carbon::parse($certificate->issue_date)->format('d-M-y') : '--' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="label">Recom. Due Date</td>
                                                <td class="colon">:</td>
                                                <td class="val">{{ $certificate->next_calibration_date ? \Carbon\Carbon::parse($certificate->next_calibration_date)->format('d-M-y') : '--' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 50%; vertical-align: top;">
                                        <div class="section-heading-text">Customer Details</div>
                                        <div style="font-size: 11.5px; line-height: 1.4; margin-top: 2px;">
                                            <strong>{{ $certificate->company->name ?? ($certificate->customer_name ?? '--') }}</strong><br>
                                            {{ $certificate->company_address ?? '--' }}
                                        </div>
                                    </td>
                                    <td style="width: 50%; vertical-align: top;">
                                        <table class="inner-meta-table">
                                            <tr><td class="label">Receipt No</td><td class="colon">:</td><td class="val">{{ $certificate->receipt_no ?? '--' }}</td></tr>
                                            <tr><td class="label">Date of Receipt</td><td class="colon">:</td><td class="val">{{ $certificate->receipt_date ? \Carbon\Carbon::parse($certificate->receipt_date)->format('d-M-y') : '--' }}</td></tr>
                                            <tr><td class="label">Calibrated at</td><td class="colon">:</td><td class="val">{{ ucfirst($certificate->calibrated_at ?? 'Onsite') }}</td></tr>
                                            <tr><td class="label">Condition On Receipt</td><td class="colon">:</td><td class="val">{{ $certificate->condition_on_receipt ?? 'Good' }}</td></tr>
                                            <tr><td class="label">Location</td><td class="colon">:</td><td class="val">{{ $certificate->location ?? '--' }}</td></tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" style="background: #fafafa;">
                                        <span class="section-heading-text">Details of Unit Under Calibration :</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <table style="width: 100%; border-collapse: collapse;">
                                            <tr>
                                                <td style="width: 18%; font-weight: bold; border: none; padding: 3px 0; font-size: 11px;">Description</td>
                                                <td style="width: 2%; border: none; padding: 3px 0; font-size: 11px;">:</td>
                                                <td style="width: 30%; border: none; padding: 3px 4px; font-size: 11px;">{{ $certificate->equipment_description ?? '--' }}</td>
                                                <td style="width: 18%; font-weight: bold; border: none; padding: 3px 0; font-size: 11px;">Make</td>
                                                <td style="width: 2%; border: none; padding: 3px 0; font-size: 11px;">:</td>
                                                <td style="width: 30%; border: none; padding: 3px 4px; font-size: 11px;">{{ $certificate->make ?? '--' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; border: none; padding: 3px 0; font-size: 11px;">Range</td>
                                                <td style="border: none; padding: 3px 0; font-size: 11px;">:</td>
                                                <td style="border: none; padding: 3px 4px; font-size: 11px;">{{ $formattedRangeMin }} to {{ $formattedRangeMax }} {{ $unit }}</td>
                                                <td style="font-weight: bold; border: none; padding: 3px 0; font-size: 11px;">Model No.</td>
                                                <td style="border: none; padding: 3px 0; font-size: 11px;">:</td>
                                                <td style="border: none; padding: 3px 4px; font-size: 11px;">{{ $certificate->model_no ?? '--' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; border: none; padding: 3px 0; font-size: 11px;">Least Count</td>
                                                <td style="border: none; padding: 3px 0; font-size: 11px;">:</td>
                                                <td style="border: none; padding: 3px 4px; font-size: 11px;">{{ $formattedLeastCount }} {{ $unit }}</td>
                                                <td style="font-weight: bold; border: none; padding: 3px 0; font-size: 11px;">Serial No.</td>
                                                <td style="border: none; padding: 3px 0; font-size: 11px;">:</td>
                                                <td style="border: none; padding: 3px 4px; font-size: 11px;">{{ $certificate->serial_no ?? '--' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; border: none; padding: 3px 0; font-size: 11px;">Class</td>
                                                <td style="border: none; padding: 3px 0; font-size: 11px;">:</td>
                                                <td style="border: none; padding: 3px 4px; font-size: 11px;">{{ $certificate->equipment_class ?? '--' }}</td>
                                                <td style="font-weight: bold; border: none; padding: 3px 0; font-size: 11px;">Identification No.</td>
                                                <td style="border: none; padding: 3px 0; font-size: 11px;">:</td>
                                                <td style="border: none; padding: 3px 4px; font-size: 11px;">{{ $certificate->identification_no ?? '--' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" style="background: #fafafa;">
                                        <span class="section-heading-text">Details of Standard Used :</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <table class="sheet-subtable" style="margin-top: 2px;">
                                            <thead>
                                                <tr>
                                                    <th style="width: 25%;">Name</th>
                                                    <th style="width: 25%;">Sr. No./Id. No.</th>
                                                    <th style="width: 25%;">Valid Upto</th>
                                                    <th style="width: 25%;">Traceable To</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-left">{{ $certificate->weightSet->name ?? ($certificate->weight_set_names ?? '--') }}</td>
                                                    <td>{{ $certificate->sr_id_no ?? '--' }}</td>
                                                    <td>{{ $certificate->standard_valid_upto ? \Carbon\Carbon::parse($certificate->standard_valid_upto)->format('d-M-y') : '--' }}</td>
                                                    <td>{{ $certificate->traceability ?? 'NPL / National Standards' }}</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <div style="margin-top: 6px; display: flex; flex-wrap: wrap; gap: 20px; font-size: 11px;">
                                            <div><strong>Work Instruction No.:</strong> {{ $certificate->work_instruction_no ?? 'WI-CAL-01' }}</div>
                                            <div><strong>Ref. Standard No.:</strong> {{ $certificate->ref_standard_no ?? 'OIML R 111-1' }}</div>
                                        </div>

                                        <div style="margin-top: 6px; padding-top: 4px; border-top: 1px dashed #cbd5e1; font-size: 11px;">
                                            <strong>Environmental Details:</strong>
                                            Temperature : {{ $certificate->ambient_temperature ?? '23.0' }}°C &nbsp;|&nbsp;
                                            Relative Humidity : {{ $certificate->ambient_humidity ?? '50.0' }}% RH
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" style="background: #fafafa;">
                                        <span class="section-heading-text">Remarks :</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <ul style="margin: 0; padding-left: 18px; font-size: 11px; line-height: 1.4;">
                                            @php $remarksLines = explode("\n", $certificate->remarks ?? ''); @endphp
                                            @forelse($remarksLines as $rLine)
                                                @if(trim($rLine))
                                                    <li>{{ trim($rLine) }}</li>
                                                @endif
                                            @empty
                                                <li>Calibration was performed in accordance with international standards.</li>
                                                <li>The expanded uncertainty corresponds to a coverage probability of approx. 95% (k=2).</li>
                                            @endforelse
                                        </ul>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" style="background: #fafafa;">
                                        <span class="section-heading-text">Certification Approval :</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <div class="signature-block">
                                            <div class="signature-item">
                                                <div class="signature-rule"></div>
                                                <div class="signature-meta">
                                                    <strong>Authorized Signatory:</strong> {{ $certificate->authorized_signatory ?? 'Afzal Hussain' }}<br>
                                                    <strong>Designation:</strong> {{ $certificate->authorized_designation ?? 'QM' }}
                                                </div>
                                            </div>
                                            <div class="signature-item">
                                                <div class="signature-rule"></div>
                                                <div class="signature-meta">
                                                    <strong>Calibrated By:</strong> {{ $certificate->calibrated_by ?? 'Md. Tufajjal Miah' }}<br>
                                                    <strong>Designation:</strong> {{ $certificate->calibrated_designation ?? 'Sr. Calibration Engineer' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- Page Footer -->
                            <div class="sheet-footer">
                                <div>
                                    This certificate shall not be reproduced except in full, without written approval of the laboratory.
                                </div>
                                <div style="text-align: right; display: flex; align-items: center; gap: 8px;">
                                    <img src="data:image/svg+xml;base64,{{ $qrSvgBase64 }}" width="50" height="50" alt="QR Code">
                                    <div style="font-size: 8px; color: #64748b; text-align: left;">Scan to verify<br>certificate</div>
                                </div>
                            </div>
                        </div>

                        <!-- ==================== PAGE 2 ==================== -->
                        <div class="certificate-sheet" id="sheetPage2">
                            <div class="page-badge-top no-print">Page 2 of 3</div>

                            <!-- Header with logos -->
                            <table class="sheet-header-table">
                                <tr>
                                    <td class="sheet-logo-left">
                                        <img src="{{ asset('favicon.png') }}" alt="PCSL Logo" class="sheet-logo-img" onerror="this.style.display='none'">
                                    </td>
                                    <td class="sheet-title-center">
                                        <h2 class="sheet-title">Calibration Certificate</h2>
                                    </td>
                                    <td class="sheet-logo-right">
                                        <img src="{{ asset('OIP.png') }}" alt="Accreditation Logo" class="sheet-logo-img" onerror="this.style.display='none'">
                                    </td>
                                </tr>
                            </table>

                            <!-- Main Grid Table -->
                            <table class="cert-grid">
                                <tr>
                                    <td colspan="2" style="text-align: right; font-size: 10px; font-weight: bold; background: #fafafa; border-bottom: 1.5px solid #000;">
                                        Page 2 of 3
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 50%;">
                                        <table class="inner-meta-table">
                                            <tr>
                                                <td class="label">Certificate No</td>
                                                <td class="colon">:</td>
                                                <td class="val font-weight-bold">{{ $certificate->certificate_number ?? '--' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="label">Date of Calibration</td>
                                                <td class="colon">:</td>
                                                <td class="val">{{ $certificate->certificate_date ? \Carbon\Carbon::parse($certificate->certificate_date)->format('d-M-y') : '--' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td style="width: 50%;">
                                        <table class="inner-meta-table">
                                            <tr>
                                                <td class="label">Date of Issue</td>
                                                <td class="colon">:</td>
                                                <td class="val">{{ $certificate->issue_date ? \Carbon\Carbon::parse($certificate->issue_date)->format('d-M-y') : '--' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="label">Recom. Due Date</td>
                                                <td class="colon">:</td>
                                                <td class="val">{{ $certificate->next_calibration_date ? \Carbon\Carbon::parse($certificate->next_calibration_date)->format('d-M-y') : '--' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" style="background: #fafafa;">
                                        <span class="section-heading-text">Calibration Results :</span>
                                    </td>
                                </tr>

                                <!-- 1. Repeatability Test -->
                                <tr>
                                    <td colspan="2">
                                        <div class="test-title-bar">1. Repeatability Test</div>
                                        <div style="font-size: 11px; margin-bottom: 6px;">
                                            <span><strong>50% of Range :</strong> {{ number_format($repeatabilityData->first()->fifty_percent_reading ?? 0, $decimalPlaces) }} {{ $unit }}</span>
                                            <span style="margin-left: 24px;"><strong>100% of Range :</strong> {{ number_format($repeatabilityData->first()->hundred_percent_reading ?? 0, $decimalPlaces) }} {{ $unit }}</span>
                                        </div>

                                        <table class="sheet-subtable" style="width: 75%; margin: 0 auto;">
                                            <thead>
                                                <tr>
                                                    <th style="width: 20%;">Sl. No.</th>
                                                    <th style="width: 40%;">50% of Range ({{ $unit }})</th>
                                                    <th style="width: 40%;">100% of Range ({{ $unit }})</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($repeatabilityData as $data)
                                                    <tr>
                                                        <td>{{ $data->reading_number }}</td>
                                                        <td>{{ number_format($data->fifty_percent_reading ?? 0, $decimalPlaces) }}</td>
                                                        <td>{{ number_format($data->hundred_percent_reading ?? 0, $decimalPlaces) }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="3" class="text-muted">No repeatability data recorded</td></tr>
                                                @endforelse
                                                <tr style="background: #f8fafc; font-weight: bold; border-top: 1.5px solid #000;">
                                                    <td>Mean</td>
                                                    <td>{{ number_format($repeatabilityData->avg('fifty_percent_reading') ?? 0, $decimalPlaces) }}</td>
                                                    <td>{{ number_format($repeatabilityData->avg('hundred_percent_reading') ?? 0, $decimalPlaces) }}</td>
                                                </tr>
                                                <tr style="background: #f8fafc; font-weight: bold;">
                                                    <td>Standard Deviation</td>
                                                    <td>{{ number_format($repeatabilityData->avg('standard_deviation') ?? 0, $decimalPlaces) }}</td>
                                                    <td>{{ number_format($repeatabilityData->avg('standard_deviation') ?? 0, $decimalPlaces) }}</td>
                                                </tr>
                                                <tr style="background: #f8fafc; font-weight: bold;">
                                                    <td>Drift</td>
                                                    <td>{{ number_format(0.01, $decimalPlaces) }}</td>
                                                    <td>{{ number_format(0.01, $decimalPlaces) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <!-- 2. Linearity Test -->
                                <tr>
                                    <td colspan="2">
                                        <div class="test-title-bar">2. Linearity Test</div>
                                        <table class="sheet-subtable" style="width: 95%; margin: 0 auto;">
                                            <thead>
                                                <tr>
                                                    <th style="width: 10%;">S.No.</th>
                                                    <th style="width: 25%;">Applied Mass ({{ $unit }})</th>
                                                    <th style="width: 25%;">Test Reading ({{ $unit }})</th>
                                                    <th style="width: 20%;">Error ({{ $unit }})</th>
                                                    <th style="width: 20%;">Uncertainty ± ({{ $unit }})</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($linearityData as $lData)
                                                    <tr>
                                                        <td>{{ $lData->serial_no }}</td>
                                                        <td>{{ number_format($lData->applied_mass, $decimalPlaces) }}</td>
                                                        <td>{{ number_format($lData->test_reading, $decimalPlaces) }}</td>
                                                        <td class="{{ $lData->error != 0 ? 'font-weight-bold' : '' }}">{{ number_format($lData->error, $decimalPlaces) }}</td>
                                                        <td>{{ number_format($lData->uncertainty, $decimalPlaces) }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="5" class="text-muted">No linearity data recorded</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                        <div style="margin-top: 8px; font-size: 11px; text-align: center; background: #f8fafc; padding: 5px; border-radius: 4px;">
                                            <strong>Linearity Error (Max):</strong> {{ number_format($linearityData->max('error') ?? 0, $decimalPlaces) }} {{ $unit }} &nbsp;|&nbsp;
                                            <strong>Linearity (% of Full Scale):</strong> {{ number_format((($certificate->range_max ?? 100) > 0 ? (($linearityData->max('error') ?? 0) / ($certificate->range_max ?? 100) * 100) : 0), $decimalPlaces) }}%
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" style="background: #fafafa;">
                                        <span class="section-heading-text">Certification Approval :</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <div class="signature-block">
                                            <div class="signature-item">
                                                <div class="signature-rule"></div>
                                                <div class="signature-meta">
                                                    <strong>Authorized Signatory:</strong> {{ $certificate->authorized_signatory ?? 'Afzal Hussain' }}<br>
                                                    <strong>Designation:</strong> {{ $certificate->authorized_designation ?? 'QM' }}
                                                </div>
                                            </div>
                                            <div class="signature-item">
                                                <div class="signature-rule"></div>
                                                <div class="signature-meta">
                                                    <strong>Calibrated By:</strong> {{ $certificate->calibrated_by ?? 'Md. Tufajjal Miah' }}<br>
                                                    <strong>Designation:</strong> {{ $certificate->calibrated_designation ?? 'Sr. Calibration Engineer' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- Page Footer -->
                            <div class="sheet-footer">
                                <div>
                                    This certificate shall not be reproduced except in full, without written approval of the laboratory.
                                </div>
                                <div style="text-align: right; display: flex; align-items: center; gap: 8px;">
                                    <img src="data:image/svg+xml;base64,{{ $qrSvgBase64 }}" width="50" height="50" alt="QR Code">
                                    <div style="font-size: 8px; color: #64748b; text-align: left;">Scan to verify<br>certificate</div>
                                </div>
                            </div>
                        </div>

                        <!-- ==================== PAGE 3 ==================== -->
                        <div class="certificate-sheet" id="sheetPage3">
                            <div class="page-badge-top no-print">Page 3 of 3</div>

                            <!-- Header with logos -->
                            <table class="sheet-header-table">
                                <tr>
                                    <td class="sheet-logo-left">
                                        <img src="{{ asset('favicon.png') }}" alt="PCSL Logo" class="sheet-logo-img" onerror="this.style.display='none'">
                                    </td>
                                    <td class="sheet-title-center">
                                        <h2 class="sheet-title">Calibration Certificate</h2>
                                    </td>
                                    <td class="sheet-logo-right">
                                        <img src="{{ asset('OIP.png') }}" alt="Accreditation Logo" class="sheet-logo-img" onerror="this.style.display='none'">
                                    </td>
                                </tr>
                            </table>

                            <!-- Main Grid Table -->
                            <table class="cert-grid">
                                <tr>
                                    <td colspan="2" style="text-align: right; font-size: 10px; font-weight: bold; background: #fafafa; border-bottom: 1.5px solid #000;">
                                        Page 3 of 3
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 50%;">
                                        <table class="inner-meta-table">
                                            <tr>
                                                <td class="label">Certificate No</td>
                                                <td class="colon">:</td>
                                                <td class="val font-weight-bold">{{ $certificate->certificate_number ?? '--' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="label">Date of Calibration</td>
                                                <td class="colon">:</td>
                                                <td class="val">{{ $certificate->certificate_date ? \Carbon\Carbon::parse($certificate->certificate_date)->format('d-M-y') : '--' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td style="width: 50%;">
                                        <table class="inner-meta-table">
                                            <tr>
                                                <td class="label">Date of Issue</td>
                                                <td class="colon">:</td>
                                                <td class="val">{{ $certificate->issue_date ? \Carbon\Carbon::parse($certificate->issue_date)->format('d-M-y') : '--' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="label">Recom. Due Date</td>
                                                <td class="colon">:</td>
                                                <td class="val">{{ $certificate->next_calibration_date ? \Carbon\Carbon::parse($certificate->next_calibration_date)->format('d-M-y') : '--' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" style="background: #fafafa;">
                                        <span class="section-heading-text">Calibration Results :</span>
                                    </td>
                                </tr>

                                <!-- 3. Eccentricity Test -->
                                <tr>
                                    <td colspan="2">
                                        <div class="test-title-bar">3. Eccentricity Test</div>
                                        <table class="sheet-subtable" style="width: 80%; margin: 0 auto;">
                                            <thead>
                                                <tr>
                                                    <th style="width: 12%;">S.No.</th>
                                                    <th style="width: 28%;">Position</th>
                                                    <th style="width: 30%;">Test Reading ({{ $unit }})</th>
                                                    <th style="width: 30%;">Error / Deviation ({{ $unit }})</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($eccentricityData as $index => $eData)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td><strong>{{ $eData->position ?? '--' }}</strong></td>
                                                        <td>{{ number_format($eData->test_reading ?? 0, $decimalPlaces) }}</td>
                                                        <td>{{ number_format($eData->deviation_from_centre ?? 0, $decimalPlaces) }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="4" class="text-muted">No eccentricity data recorded</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>

                                        <div style="margin: 10px auto 4px auto; width: 80%; border: 1.5px solid #000; padding: 6px; text-align: center; font-size: 11px; background: #fafafa;">
                                            <strong>Maximum Error between centre and other points :</strong>
                                            <span style="color: #b91c1c; font-size: 12px; font-weight: bold;">
                                                {{ number_format($eccentricityData->max('deviation_from_centre') ?? 0, $decimalPlaces) }} {{ $unit }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>

                                @if(!empty($certificate->notes))
                                    <tr>
                                        <td colspan="2" style="background: #fafafa;">
                                            <span class="section-heading-text">Notes :</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">
                                            <ul style="margin: 0; padding-left: 18px; font-size: 11px; line-height: 1.4;">
                                                @php $notesLines = explode("\n", $certificate->notes ?? ''); @endphp
                                                @foreach($notesLines as $nLine)
                                                    @if(trim($nLine))
                                                        <li>{{ trim($nLine) }}</li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td colspan="2" style="background: #fafafa;">
                                        <span class="section-heading-text">Certification Approval :</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <div class="signature-block">
                                            <div class="signature-item">
                                                <div class="signature-rule"></div>
                                                <div class="signature-meta">
                                                    <strong>Authorized Signatory:</strong> {{ $certificate->authorized_signatory ?? 'Afzal Hussain' }}<br>
                                                    <strong>Designation:</strong> {{ $certificate->authorized_designation ?? 'QM' }}
                                                </div>
                                            </div>
                                            <div class="signature-item">
                                                <div class="signature-rule"></div>
                                                <div class="signature-meta">
                                                    <strong>Calibrated By:</strong> {{ $certificate->calibrated_by ?? 'Md. Tufajjal Miah' }}<br>
                                                    <strong>Designation:</strong> {{ $certificate->calibrated_designation ?? 'Sr. Calibration Engineer' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- Page Footer -->
                            <div class="sheet-footer">
                                <div>
                                    <div style="font-weight: bold;">--- End of Certificate ---</div>
                                </div>
                                <div style="text-align: right; display: flex; align-items: center; gap: 8px;">
                                    <img src="data:image/svg+xml;base64,{{ $qrSvgBase64 }}" width="50" height="50" alt="QR Code">
                                    <div style="font-size: 8px; color: #64748b; text-align: left;">Scan to verify<br>certificate</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ==================== TAB 2: LIVE PDF VIEWER ==================== -->
                <div class="tab-pane fade" id="pdfViewTab" role="tabpanel">
                    <div class="card shadow-sm border-0" style="border-radius: 10px; overflow: hidden; border: 1px solid #cbd5e1;">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2 px-3">
                            <span class="font-weight-bold" style="font-size: 13.5px;">
                                <i class="fas fa-file-pdf text-danger mr-2"></i> PDF Document: {{ $certificate->certificate_number }}
                            </span>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-light" onclick="refreshPdfFrame()" title="Refresh PDF preview">
                                    <i class="fas fa-sync-alt mr-1"></i> Refresh
                                </button>
                                <a href="{{ route('certificates.download', $certificate->id) }}?inline=1" target="_blank" class="btn btn-outline-light">
                                    <i class="fas fa-expand mr-1"></i> Full Screen
                                </a>
                                <a href="{{ route('certificates.download', $certificate->id) }}" class="btn btn-success font-weight-bold">
                                    <i class="fas fa-download mr-1"></i> Save PDF
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0" style="background: #334155; min-height: 850px;">
                            <iframe id="certPdfIframe" 
                                    src="{{ route('certificates.download', $certificate->id) }}?inline=1#view=FitH&toolbar=1" 
                                    style="width: 100%; height: 88vh; min-height: 850px; border: none; display: block;" 
                                    title="Certificate PDF Viewer">
                            </iframe>
                        </div>
                    </div>
                </div>

                <!-- ==================== TAB 3: TEST DATA & CALCULATION SUMMARY ==================== -->
                <div class="tab-pane fade" id="dataViewTab" role="tabpanel">
                    <div class="row">
                        <!-- Repeatability Table Card -->
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow-sm border-0 h-100" style="border-radius: 10px; border: 1px solid #e2e8f0;">
                                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                                    <h6 class="font-weight-bold text-dark mb-0">
                                        <i class="fas fa-redo-alt text-primary mr-1"></i> Repeatability Test Data
                                    </h6>
                                    <span class="badge badge-light border">{{ count($repeatabilityData) }} Readings</span>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped table-hover mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>50% Load ({{ $unit }})</th>
                                                    <th>100% Load ({{ $unit }})</th>
                                                    <th>Std Deviation</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($repeatabilityData as $d)
                                                    <tr>
                                                        <td>{{ $d->reading_number }}</td>
                                                        <td>{{ number_format($d->fifty_percent_reading ?? 0, $decimalPlaces) }}</td>
                                                        <td>{{ number_format($d->hundred_percent_reading ?? 0, $decimalPlaces) }}</td>
                                                        <td>{{ number_format($d->standard_deviation ?? 0, 6) }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="4" class="text-center text-muted py-3">No data recorded</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Linearity Table Card -->
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow-sm border-0 h-100" style="border-radius: 10px; border: 1px solid #e2e8f0;">
                                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                                    <h6 class="font-weight-bold text-dark mb-0">
                                        <i class="fas fa-chart-line text-success mr-1"></i> Linearity Test Points
                                    </h6>
                                    <span class="badge badge-light border">{{ count($linearityData) }} Points</span>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped table-hover mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>Point</th>
                                                    <th>Applied Mass ({{ $unit }})</th>
                                                    <th>Reading ({{ $unit }})</th>
                                                    <th>Error</th>
                                                    <th>Uncertainty</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($linearityData as $ld)
                                                    <tr>
                                                        <td>{{ $ld->serial_no }}</td>
                                                        <td>{{ number_format($ld->applied_mass, $decimalPlaces) }}</td>
                                                        <td>{{ number_format($ld->test_reading, $decimalPlaces) }}</td>
                                                        <td class="font-weight-bold {{ $ld->error > 0 ? 'text-danger' : 'text-success' }}">{{ number_format($ld->error, $decimalPlaces) }}</td>
                                                        <td>± {{ number_format($ld->uncertainty, $decimalPlaces) }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="5" class="text-center text-muted py-3">No data recorded</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Eccentricity Table Card -->
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow-sm border-0 h-100" style="border-radius: 10px; border: 1px solid #e2e8f0;">
                                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                                    <h6 class="font-weight-bold text-dark mb-0">
                                        <i class="fas fa-bullseye text-warning mr-1"></i> Eccentricity Corner Test
                                    </h6>
                                    <span class="badge badge-light border">{{ count($eccentricityData) }} Positions</span>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped table-hover mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Position</th>
                                                    <th>Reading ({{ $unit }})</th>
                                                    <th>Deviation from Center</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($eccentricityData as $idx => $ed)
                                                    <tr>
                                                        <td>{{ $idx + 1 }}</td>
                                                        <td><strong>{{ $ed->position }}</strong></td>
                                                        <td>{{ number_format($ed->test_reading, $decimalPlaces) }}</td>
                                                        <td>{{ number_format($ed->deviation_from_centre, $decimalPlaces) }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="4" class="text-center text-muted py-3">No data recorded</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Uncertainty Budget Card -->
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow-sm border-0 h-100" style="border-radius: 10px; border: 1px solid #e2e8f0;">
                                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                                    <h6 class="font-weight-bold text-dark mb-0">
                                        <i class="fas fa-calculator text-info mr-1"></i> Uncertainty Budget Summary
                                    </h6>
                                    <span class="badge badge-success">k = 2 (95%)</span>
                                </div>
                                <div class="card-body">
                                    @php $ub = $uncertaintyBudgets->first(); @endphp
                                    @if($ub)
                                        <ul class="list-group list-group-flush small">
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span>Type A Uncertainty (Repeatability):</span>
                                                <strong>{{ number_format($ub->type_a_uncertainty ?? 0, 8) }}</strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span>u1 (Standard Weight Uncertainty):</span>
                                                <strong>{{ number_format($ub->u1_standard_uncertainty ?? 0, 8) }}</strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span>u2 (Standard Drift Uncertainty):</span>
                                                <strong>{{ number_format($ub->u2_drift_uncertainty ?? 0, 8) }}</strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span>u3 (Temperature / Thermal Uncertainty):</span>
                                                <strong>{{ number_format($ub->u3_temperature_uncertainty ?? 0, 8) }}</strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span>u4 (Device Least Count Resolution):</span>
                                                <strong>{{ number_format($ub->u4_resolution_uncertainty ?? 0, 8) }}</strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span>u5 (Eccentricity Uncertainty):</span>
                                                <strong>{{ number_format($ub->u5_eccentricity_uncertainty ?? 0, 8) }}</strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between px-0 bg-light p-2 font-weight-bold">
                                                <span class="text-primary">Combined Uncertainty (uc):</span>
                                                <span class="text-primary">{{ number_format($ub->combined_uncertainty ?? 0, 8) }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between px-0 bg-primary-soft p-2 font-weight-bold">
                                                <span class="text-success">Expanded Uncertainty (U, k=2):</span>
                                                <span class="text-success">{{ number_format($ub->expanded_uncertainty ?? 0, 8) }} {{ $unit }}</span>
                                            </li>
                                        </ul>
                                    @else
                                        <p class="text-muted text-center py-4 mb-0">Uncertainty budget auto-calculated on generation.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==================== TAB 4: AUDIT TRAIL ==================== -->
                <div class="tab-pane fade" id="auditViewTab" role="tabpanel">
                    <div class="card shadow-sm border-0" style="border-radius: 10px; border: 1px solid #e2e8f0; overflow: hidden;">
                        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                            <div>
                                <h5 class="card-title font-weight-bold text-dark mb-0" style="font-size: 15px;">
                                    <i class="fas fa-history text-danger mr-2"></i> Activity & Audit Timeline: <span class="text-primary">{{ $certificate->certificate_number }}</span>
                                </h5>
                                <small class="text-muted">Recorded logs of views, edits, prints, downloads, and changes for this certificate</small>
                            </div>
                            <a href="{{ route('audit-logs.index', ['search' => $certificate->certificate_number]) }}" class="btn btn-sm btn-outline-primary font-weight-bold" target="_blank">
                                <i class="fas fa-external-link-alt mr-1"></i> Full Audit System
                            </a>
                        </div>
                        <div class="card-body p-4 bg-light">
                            <div class="timeline timeline-inverse mb-0">
                                @forelse($auditLogs ?? [] as $log)
                                    @php
                                        $actionColors = [
                                            'Created' => ['bg' => 'bg-success', 'icon' => 'fa-plus-circle'],
                                            'Updated' => ['bg' => 'bg-primary', 'icon' => 'fa-edit'],
                                            'Downloaded' => ['bg' => 'bg-info', 'icon' => 'fa-file-download'],
                                            'Printed' => ['bg' => 'bg-secondary', 'icon' => 'fa-print'],
                                            'Viewed' => ['bg' => 'bg-dark', 'icon' => 'fa-eye'],
                                            'Deleted' => ['bg' => 'bg-danger', 'icon' => 'fa-trash'],
                                        ];
                                        $act = $actionColors[$log->action] ?? ['bg' => 'bg-info', 'icon' => 'fa-info-circle'];
                                    @endphp
                                    <div>
                                        <i class="fas {{ $act['icon'] }} {{ $act['bg'] }}"></i>
                                        <div class="timeline-item shadow-none border bg-white" style="border-radius: 8px;">
                                            <span class="time font-weight-bold text-muted" style="font-size: 11.5px;">
                                                <i class="far fa-clock mr-1"></i> {{ $log->created_at ? $log->created_at->format('d-M-Y h:i A') : '--' }} ({{ $log->created_at ? $log->created_at->diffForHumans() : '' }})
                                            </span>
                                            <h3 class="timeline-header" style="font-size: 13.5px; border-bottom: 1px dashed #e2e8f0; padding-bottom: 6px;">
                                                <span class="badge {{ $act['bg'] }} mr-1">{{ $log->action }}</span>
                                                <strong>{{ $log->user_name ?: ($log->user->name ?? 'System') }}</strong>
                                            </h3>
                                            <div class="timeline-body py-2" style="font-size: 13px; color: #334155;">
                                                {{ $log->description }}
                                                @if(!empty($log->properties))
                                                    <div class="mt-2 p-2 bg-light rounded text-monospace border" style="font-size: 11px; max-height: 120px; overflow-y: auto;">
                                                        <small class="text-muted d-block font-weight-bold mb-1">Details:</small>
                                                        @foreach((array)$log->properties as $k => $v)
                                                            <span class="badge badge-light border mr-1 mb-1"><strong>{{ $k }}:</strong> {{ is_array($v) ? json_encode($v) : $v }}</span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="timeline-footer py-1 px-3 bg-light border-top d-flex justify-content-between align-items-center" style="font-size: 11px;">
                                                <span class="text-muted"><i class="fas fa-network-wired mr-1"></i> IP: {{ $log->ip_address ?? '127.0.0.1' }}</span>
                                                <span class="text-muted"><i class="fas fa-tag mr-1"></i> Module: {{ $log->module }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div>
                                        <i class="fas fa-info bg-secondary"></i>
                                        <div class="timeline-item bg-white">
                                            <div class="timeline-body text-center text-muted py-4">
                                                No activity logs recorded for this certificate yet.
                                            </div>
                                        </div>
                                    </div>
                                @endforelse
                                <div>
                                    <i class="far fa-clock bg-gray"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==================== PDF GENERATION MODAL & SCRIPTS ==================== -->
    <script>
        function triggerRegeneratePdf() {
            Swal.fire({
                title: '<i class="fas fa-file-pdf text-danger"></i> Generate Certificate PDF',
                html: `
                    <p class="text-muted" style="font-size:14px; margin-bottom:16px;">
                        Choose which header options to include in the generated Certificate PDF:
                    </p>
                    <div style="text-align:left; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px;">
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="swal_left_logo" checked>
                            <label class="custom-control-label font-weight-bold text-dark" for="swal_left_logo" style="cursor:pointer; font-size:14px;">
                                <i class="fas fa-shield-alt text-primary mr-1"></i> Show Left Logo (PCSL Company Logo)
                            </label>
                            <div class="text-muted ml-4" style="font-size:12px;">Top-left laboratory logo across all 3 pages</div>
                        </div>
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="swal_header_title" checked>
                            <label class="custom-control-label font-weight-bold text-dark" for="swal_header_title" style="cursor:pointer; font-size:14px;">
                                <i class="fas fa-heading text-info mr-1"></i> Show Header Title (CALIBRATION CERTIFICATE)
                            </label>
                            <div class="text-muted ml-4" style="font-size:12px;">Center title & company subtitle on header</div>
                        </div>
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="swal_right_logo" checked>
                            <label class="custom-control-label font-weight-bold text-dark" for="swal_right_logo" style="cursor:pointer; font-size:14px;">
                                <i class="fas fa-award text-success mr-1"></i> Show Right Logo (Accreditation Logo)
                            </label>
                            <div class="text-muted ml-4" style="font-size:12px;">Top-right accreditation stamp across all 3 pages</div>
                        </div>
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="swal_watermark" checked>
                            <label class="custom-control-label font-weight-bold text-dark" for="swal_watermark" style="cursor:pointer; font-size:14px;">
                                <i class="fas fa-tint text-secondary mr-1"></i> Show Center Watermark (Peerless Logo)
                            </label>
                            <div class="text-muted ml-4" style="font-size:12px;">Center watermark on the middle of all certificate pages</div>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="swal_company_address" checked>
                            <label class="custom-control-label font-weight-bold text-dark" for="swal_company_address" style="cursor:pointer; font-size:14px;">
                                <i class="fas fa-map-marker-alt text-danger mr-1"></i> Show Customer / Company Address
                            </label>
                            <div class="text-muted ml-4" style="font-size:12px;">Show customer task address under Customer Details on certificate</div>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-check-circle mr-1"></i> Generate Now',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#64748b',
                focusConfirm: false,
                preConfirm: () => {
                    return {
                        leftLogo: document.getElementById('swal_left_logo').checked ? '1' : '0',
                        headerTitle: document.getElementById('swal_header_title').checked ? '1' : '0',
                        rightLogo: document.getElementById('swal_right_logo').checked ? '1' : '0',
                        watermark: document.getElementById('swal_watermark').checked ? '1' : '0',
                        companyAddress: document.getElementById('swal_company_address').checked ? '1' : '0'
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    processRegeneratePdf(result.value.leftLogo, result.value.rightLogo, result.value.headerTitle, result.value.watermark, result.value.companyAddress);
                }
            });
        }

        function processRegeneratePdf(leftLogo, rightLogo, headerTitle, watermark, companyAddress) {
            Swal.fire({
                title: '<i class="fas fa-file-pdf text-danger"></i> Generating PDF...',
                html: '<p>Rendering high-resolution PDF certificate with selected branding.</p><br><div class="spinner-border text-danger"></div>',
                allowOutsideClick: false,
                showConfirmButton: false,
            });

            $.ajax({
                url: '{{ route("certificates.regenerate-pdf", $certificate->id) }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    include_left_logo: leftLogo,
                    include_right_logo: rightLogo,
                    include_header_title: headerTitle !== undefined ? headerTitle : '1',
                    include_watermark: watermark !== undefined ? watermark : '0',
                    include_company_address: companyAddress !== undefined ? companyAddress : '1',
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'PDF Generated Successfully!',
                            text: 'Your certificate PDF is now ready.',
                            showCancelButton: true,
                            confirmButtonText: '<i class="fas fa-download mr-1"></i> Download PDF',
                            cancelButtonText: '<i class="fas fa-eye mr-1"></i> View in Tab',
                            confirmButtonColor: '#16a34a',
                            cancelButtonColor: '#2563eb',
                        }).then((choice) => {
                            // Update iframe if PDF tab is used
                            refreshPdfFrame();
                            if (choice.isConfirmed) {
                                window.location.href = response.download_url;
                            } else if (choice.dismiss === Swal.DismissReason.cancel) {
                                $('#pdf-tab').tab('show');
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Generation Failed',
                            text: response.message || 'Unknown error occurred.',
                        });
                    }
                },
                error: function(xhr) {
                    var msg = 'Server error during PDF generation.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire({ icon: 'error', title: 'Error', text: msg });
                }
            });
        }

        function refreshPdfFrame() {
            var iframe = document.getElementById('certPdfIframe');
            if (iframe) {
                var currentSrc = iframe.src.split('#')[0].split('?')[0];
                iframe.src = currentSrc + '?inline=1&t=' + new Date().getTime() + '#view=FitH&toolbar=1';
            }
        }
    </script>
@endsection
