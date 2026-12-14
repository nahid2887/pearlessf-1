{{-- resources/views/certificates/angle/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Add Digital Angle Protractor / Bevel Protractor Certificate')

@section('admin')
    <style>
        .section-card {
            margin-bottom: 25px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .section-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 12px 20px;
            font-weight: 600;
            font-size: 16px;
        }
        .info-box-small {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
        }
        .info-box-small h4 {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
        }
        .info-box-small p {
            margin: 5px 0 0;
            color: #6c757d;
            font-size: 12px;
        }
        .bg-light-blue { background: linear-gradient(135deg, #17a2b8, #0f8a9c); color: white; }
        .bg-light-green { background: linear-gradient(135deg, #28a745, #1e7e34); color: white; }
        .bg-light-orange { background: linear-gradient(135deg, #ffc107, #e0a800); color: white; }
        .bg-light-red { background: linear-gradient(135deg, #dc3545, #b02a37); color: white; }
        .bg-light-purple { background: linear-gradient(135deg, #6f42c1, #59359a); color: white; }
        .calculation-box {
            background: #f0f8ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 15px 0;
            font-family: inherit;
            border-radius: 0 8px 8px 0;
        }
        .calculation-box h3 {
            margin: 5px 0;
            font-weight: bold;
        }
        .required:after {
            content: " *";
            color: red;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
        }
        .loading-spinner {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .calc-table th {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 12px;
            text-align: center;
            vertical-align: middle;
        }
        .calc-table td {
            vertical-align: middle;
            font-size: 13px;
        }
        .reading-input {
            text-align: center;
            font-weight: 600;
        }
    </style>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner">
            <i class="fas fa-spinner fa-pulse fa-3x text-primary"></i>
            <p class="mt-2 font-weight-bold">Processing calculations...</p>
        </div>
    </div>

    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header bg-transparent border-0 px-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title font-weight-bold" style="font-size: 22px;">
                        <i class="fas fa-certificate text-primary mr-1"></i> Add Digital Angle Protractor / Bevel Protractor Certificate
                    </h1>
                    <div class="btn-group mt-2 mt-md-0" role="group">
                        <button type="button" class="btn btn-danger" onclick="generatePDF()">
                            <i class="fas fa-file-pdf mr-1"></i> Generate PDF
                        </button>
                        <a href="{{ route('certificates.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Certificates
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <div class="row">
                <!-- Main Form Column (9 Cols) -->
                <div class="col-xl-9 col-lg-8">
                    <div id="certificateContent">
                        <form action="{{ route('angle.save') }}" method="POST" id="certificateForm">
                            @csrf
                            <input type="hidden" name="points" id="pointsJson">

                            <!-- Certificate Information -->
                            <div class="section-card">
                                <div class="section-header">
                                    <i class="fas fa-info-circle mr-1"></i> General Information
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="required">Certificate No</label>
                                                <input type="text" name="certificate_number" id="certificate_number" class="form-control font-weight-bold text-primary" style="background:#f8fafc;" readonly value="{{ $suggestedCertNo ?? 'PCSL-260904-1-5' }}" placeholder="PCSL-YYMMDD-XXXXX-YYYY">
                                                <div class="form-check mt-1">
                                                    <input type="checkbox" class="form-check-input" id="edit_cert_number">
                                                    <label class="form-check-label text-muted small" for="edit_cert_number" style="cursor:pointer;">
                                                        <i class="fas fa-edit"></i> Edit certificate number manually
                                                    </label>
                                                </div>
                                                <input type="hidden" name="certificate_number_prefix" id="certificate_number_prefix" value="">
                                                <input type="hidden" name="certificate_number_suffix" id="certificate_number_suffix" value="">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Receipt No</label>
                                                <input type="text" name="receipt_no" id="receipt_no" class="form-control font-weight-bold" style="background:#f8fafc;" readonly value="PCSL-260904-1" placeholder="PCSL-YYMMDD-XXXXX">
                                                <small class="text-muted">Auto format: PCSL-YYMMDD-XXXXX</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="required">Date of Calibration</label>
                                                <input type="date" name="calibration_date" id="calibration_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="required">Date of Issue</label>
                                                <input type="date" name="issue_date" id="issue_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="required">Recom. Due Date</label>
                                                <input type="date" name="next_calibration_date" id="next_calibration_date" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Customer Details -->
                            <div class="section-card">
                                <div class="section-header">
                                    <i class="fas fa-building mr-1"></i> Customer &amp; Order Details
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group" style="background:#f8fafc; padding:12px; border-radius:8px; border:1px solid #cbd5e1;">
                                                <label for="order_id" class="font-weight-bold text-primary">
                                                    <i class="fas fa-tasks mr-1"></i> Search &amp; Select Pending Task
                                                </label>
                                                <input type="hidden" name="task_id" id="task_id" value="{{ request('task_id') }}">
                                                <select name="order_id" id="order_id" class="form-control select2" data-placeholder="Type task name, order # or company to search...">
                                                    <option value=""></option>
                                                    @if(!empty($tasks) && count($tasks) > 0)
                                                        @foreach($tasks as $tsk)
                                                            <option value="{{ $tsk->order_id }}"
                                                                    data-task-id="{{ $tsk->id }}"
                                                                    data-company-id="{{ $tsk->company_id }}"
                                                                    data-company-name="{{ $tsk->company->name ?? '' }}"
                                                                    data-company-address="{{ $tsk->company->address ?? '' }}"
                                                                    data-order-date="{{ $tsk->order && $tsk->order->order_date ? $tsk->order->order_date->format('Y-m-d') : '' }}"
                                                                    data-receipt-no="{{ $tsk->receipt_no }}"
                                                                    data-cert-num="{{ $tsk->certificate_number }}"
                                                                    {{ request('order_id') == $tsk->order_id || request('task_id') == $tsk->id ? 'selected' : '' }}>
                                                                Task #{{ $tsk->id }} - {{ $tsk->task_name }} (Order #{{ $tsk->order_number }} - {{ $tsk->company->name ?? 'N/A' }})
                                                            </option>
                                                        @endforeach
                                                    @else
                                                        @foreach($orders ?? [] as $ord)
                                                            <option value="{{ $ord->id }}"
                                                                    data-company-id="{{ $ord->company_id }}"
                                                                    data-company-name="{{ $ord->company->name ?? '' }}"
                                                                    data-company-address="{{ $ord->company->address ?? '' }}"
                                                                    data-order-date="{{ $ord->order_date ? $ord->order_date->format('Y-m-d') : '' }}"
                                                                    data-receipt-no="{{ $ord->receipt_no }}"
                                                                    data-cert-num="{{ $ord->certificate_number }}"
                                                                    {{ request('order_id') == $ord->id ? 'selected' : '' }}>
                                                                Order #{{ $ord->order_number }} - {{ $ord->company->name ?? 'N/A' }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <small class="text-muted"><i class="fas fa-info-circle text-info"></i> Search by typing task name, order # or company.</small>
                                            </div>
                                            <div class="form-group">
                                                <label class="required">Company Name</label>
                                                <select name="company_id" id="company_id" class="form-control select2" data-placeholder="Search or select company..." required>
                                                    <option value=""></option>
                                                    @foreach($companies ?? [] as $company)
                                                        <option value="{{ $company->id }}"
                                                                data-name="{{ $company->name }}"
                                                                data-address="{{ $company->full_address ?? $company->address }}"
                                                                {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                                            {{ $company->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Customer Details (Name) *</label>
                                                <input type="text" name="customer_name" id="customer_name" class="form-control font-weight-bold" value="Pacific Jeans Ltd." required>
                                            </div>
                                            <div class="form-group">
                                                <label>Address</label>
                                                <input type="text" name="company_address" id="company_address" class="form-control" value="Plot # 14-19, Sector # 05, CEPZ, Chattogram." placeholder="Company Address">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Date of Receipt</label>
                                                        <input type="date" name="receipt_date" id="receipt_date" class="form-control" value="{{ date('Y-m-d') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Calibrated at</label>
                                                        <select name="calibrated_at" id="calibrated_at" class="form-control">
                                                            <option value="Inhouse" selected>Inhouse (Permanent Facility)</option>
                                                            <option value="Onsite">Onsite (Customer Site)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Challan No.</label>
                                                        <input type="text" name="challan_no" id="challan_no" class="form-control" value="PCSL/CH/001">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Challan Date</label>
                                                        <input type="text" name="challan_date" id="challan_date" class="form-control" value="{{ date('d-M-y', strtotime('-1 day')) }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Condition on Receipt</label>
                                                        <input type="text" name="condition_on_receipt" id="condition_on_receipt" class="form-control" value="Satisfactory">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Location</label>
                                                        <input type="text" name="location" id="location" class="form-control" value="Mechanical Lab-3">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Environmental Conditions -->
                            <div class="section-card">
                                <div class="section-header">
                                    <i class="fas fa-temperature-low mr-1"></i> Environmental &amp; Calibration Conditions
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Temperature (&deg;C) *</label>
                                                <input type="number" step="0.1" name="ambient_temperature" id="ambient_temperature" class="form-control" value="20.2" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Humidity (%RH) *</label>
                                                <input type="number" step="0.1" name="ambient_humidity" id="ambient_humidity" class="form-control" value="54.3" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Standards Used -->
                            <div class="section-card">
                                <div class="section-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-balance-scale mr-1"></i> Master Standards Used &amp; Traceability
                                    </div>
                                    <a href="{{ route('standards.angle.index') }}" target="_blank" class="btn btn-xs btn-outline-light font-weight-bold">
                                        <i class="fas fa-external-link-alt mr-1"></i> Manage Angle Standards
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="required">Master Angle Standard (From Angle Standards)</label>
                                                <select name="angle_standard_id" id="angle_standard_id" class="form-control select2" required>
                                                    @foreach($standards ?? [] as $std)
                                                        <option value="{{ $std->id }}"
                                                                data-name="{{ $std->name }}"
                                                                data-sr-id="{{ ($std->serial_no ? $std->serial_no . ' / ' : '') . $std->sr_id_no }}"
                                                                data-traceability="{{ $std->traceability }}"
                                                                data-valid-upto="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                                data-master-unc="1.6"
                                                                data-master-acc="1.0"
                                                                {{ str_contains($std->sr_id_no, 'DM_06') || str_contains($std->name, 'Bevel') ? 'selected' : '' }}>
                                                            {{ $std->name }} ({{ $std->sr_id_no }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <input type="hidden" name="standard_name" id="standard_name" value="Digital Bevel Protractor">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>SR No. / ID No.</label>
                                                <input type="text" name="sr_id_no" id="sr_id_no" class="form-control font-weight-bold" value="171965/PCSL_DM_06" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Traceability</label>
                                                <input type="text" name="traceability" id="traceability" class="form-control" value="Transcal Technologies LLP" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Valid Upto</label>
                                                <input type="date" name="standard_valid_upto" id="standard_valid_upto" class="form-control" value="2026-10-22" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Reference Standard</label>
                                                <select name="reference_standard_1" id="reference_standard_1" class="form-control select2">
                                                    <option value="">Select Reference Standard</option>
                                                    @foreach($references ?? [] as $ref)
                                                        <option value="{{ $ref->id }}"
                                                                data-work-instruction="{{ $ref->work_instruction_number }}"
                                                                data-ref-standard="{{ $ref->reference_standard }}"
                                                                {{ str_contains($ref->reference_standard, '4239') ? 'selected' : '' }}>
                                                            {{ $ref->reference_standard }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <input type="hidden" name="ref_standard_no" id="ref_standard_no" value="IS: 4239 :2023">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Work Instruction Number</label>
                                                <input type="text" name="work_instruction_no" id="work_instruction_no" class="form-control font-weight-bold" value="DM-11" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Equipment Under Calibration -->
                            <div class="section-card">
                                <div class="section-header">
                                    <i class="fas fa-drafting-compass mr-1"></i> Equipment Under Calibration (UUC) Details
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="required">Equipment Description</label>
                                                <input type="text" name="equipment_description" id="equipment_description" class="form-control font-weight-bold" value="Digital Angle Protractor" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Make</label>
                                                <input type="text" name="make" id="make" class="form-control" value="INSIZE">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Model No</label>
                                                <input type="text" name="model_no" id="model_no" class="form-control" value="DXL360S">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Serial No</label>
                                                <input type="text" name="serial_no" id="serial_no" class="form-control" value="36017AD6">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Identification No / UUC ID</label>
                                                <input type="text" name="identification_no" id="identification_no" class="form-control font-weight-bold text-primary" value="PCSL_DM_23">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Range</label>
                                                <input type="text" name="range_display" id="range_display" class="form-control" value="0 to 90°">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Least Count</label>
                                                <div class="input-group">
                                                    <input type="text" name="least_count" id="least_count" class="form-control" value="0.01">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">°</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Accuracy</label>
                                                <input type="text" name="accuracy" id="accuracy" class="form-control" value="± 0.05°">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hidden Inputs for Uncertainty Budget Formula Parameters (from Masters/UNC tab) -->
                                    <div class="row" style="display:none;">
                                        <div class="col-md-4">
                                            <input type="hidden" name="master_unc" id="master_unc" value="1.6">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="hidden" name="master_acc" id="master_acc" value="1.0">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="hidden" name="uuc_res" id="uuc_res" value="1.25">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Calibration Results & Measurement Uncertainty (REPORT & UNC Tabs) -->
                            <div class="section-card">
                                <div class="section-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-calculator mr-1"></i> Calibration Results &amp; Measurement Uncertainty Budget (IS: 4239 :2023)
                                    </div>
                                    <button type="button" class="btn btn-sm btn-light font-weight-bold" id="addTestPointRow">
                                        <i class="fas fa-plus mr-1 text-success"></i> Add Angle Point
                                    </button>
                                </div>
                                <div class="card-body">
                                    <!-- Uncertainty Quick Budget Info Cards (from UNC tab) -->
                                    <div class="row">
                                        <div class="col-md-2 col-6">
                                            <div class="info-box-small bg-light-blue shadow-sm">
                                                <h4 id="u1Val">0.800</h4>
                                                <p class="text-white mb-0">u1: Master Unc (min)</p>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-6">
                                            <div class="info-box-small bg-light-orange shadow-sm">
                                                <h4 id="u2Val">0.577</h4>
                                                <p class="text-white mb-0">u2: Master Acc (min)</p>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-6">
                                            <div class="info-box-small bg-light-purple shadow-sm">
                                                <h4 id="u3Val">0.722</h4>
                                                <p class="text-white mb-0">u3: UUC Res (min)</p>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-6">
                                            <div class="info-box-small bg-light-blue shadow-sm">
                                                <h4 id="uaVal">0.033</h4>
                                                <p class="text-white mb-0">uA: Repeatability</p>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-6">
                                            <div class="info-box-small bg-light-green shadow-sm">
                                                <h4 id="ucVal">1.223</h4>
                                                <p class="text-white mb-0">uc: Combined (min)</p>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-6">
                                            <div class="info-box-small bg-light-red shadow-sm">
                                                <h4 id="expUncVal">± 2.4 min</h4>
                                                <p class="text-white mb-0">U (k=2, 95.45%)</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Formula Explanation Banner -->
                                    <div class="calculation-box">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                                            <div>
                                                <strong class="text-primary"><i class="fas fa-info-circle mr-1"></i> ISO GUM Uncertainty Model (from UNC Tab):</strong>
                                                <div class="small text-muted mt-1">
                                                    $u_1 = \frac{1.6}{2} = 0.8000\text{ min}$, &nbsp;
                                                    $u_2 = \frac{1.0}{\sqrt{3}} = 0.5774\text{ min}$, &nbsp;
                                                    $u_3 = \frac{1.25}{\sqrt{3}} = 0.7217\text{ min}$, &nbsp;
                                                    $u_c = \sqrt{u_1^2 + u_2^2 + u_3^2 + u_A^2}$, &nbsp;
                                                    <strong>$U = u_c \times 2 = \pm 2.4\text{ min} \ (\pm 0.04^\circ)$</strong>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="badge badge-success px-2 py-1" style="font-size: 11px;">Coverage Factor k = 2.00</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Test Points Table -->
                                    <div class="table-responsive mt-3">
                                        <table class="table table-bordered table-striped table-hover calc-table mb-0" id="angleTable">
                                            <thead>
                                                <tr>
                                                    <th style="width: 5%;">#</th>
                                                    <th style="width: 14%;">Nominal Angle (&deg;)</th>
                                                    <th style="width: 13%;">Reading 1 (&deg;)</th>
                                                    <th style="width: 13%;">Reading 2 (&deg;)</th>
                                                    <th style="width: 13%;">Reading 3 (&deg;)</th>
                                                    <th style="width: 13%;">Average (&deg;)</th>
                                                    <th style="width: 13%;">Error (&deg;)</th>
                                                    <th style="width: 11%;">Expanded Unc (U)</th>
                                                    <th style="width: 5%;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="angleTableBody">
                                                @php
                                                    $initialRows = [
                                                        ['nominal' => 0.0, 'r1' => 0.00, 'r2' => 0.00, 'r3' => 0.00],
                                                        ['nominal' => 3.0, 'r1' => 3.01, 'r2' => 3.02, 'r3' => 3.01],
                                                        ['nominal' => 5.0, 'r1' => 5.02, 'r2' => 5.03, 'r3' => 5.02],
                                                        ['nominal' => 9.0, 'r1' => 9.04, 'r2' => 9.03, 'r3' => 9.04],
                                                        ['nominal' => 90.0, 'r1' => 90.04, 'r2' => 90.05, 'r3' => 90.04],
                                                    ];
                                                @endphp

                                                @foreach($initialRows as $idx => $r)
                                                    <tr class="angle-row" data-row="{{ $idx + 1 }}">
                                                        <td class="text-center font-weight-bold row-num">{{ $idx + 1 }}</td>
                                                        <td>
                                                            <input type="number" step="0.01" class="form-control reading-input nominal-input" value="{{ number_format($r['nominal'], 1) }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" class="form-control reading-input r1-input" value="{{ number_format($r['r1'], 2) }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" class="form-control reading-input r2-input" value="{{ number_format($r['r2'], 2) }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" class="form-control reading-input r3-input" value="{{ number_format($r['r3'], 2) }}">
                                                        </td>
                                                        <td class="text-center font-weight-bold avg-display bg-light">0.00</td>
                                                        <td class="text-center font-weight-bold error-display bg-light">0.00</td>
                                                        <td class="text-center font-weight-bold unc-display text-danger bg-light">&plusmn; 2.4 min</td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-danger btn-xs remove-row-btn" title="Remove point">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Remarks (Dynamic Table) -->
                            <div class="section-card">
                                <div class="section-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-comment-alt mr-1"></i> Remarks
                                    </div>
                                    <span class="badge badge-light border text-muted" style="font-size: 11px;">Printed on Page 1 of Certificate</span>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered mb-2" id="remarksTable">
                                            <thead class="bg-light text-secondary" style="font-size: 12px;">
                                                <tr>
                                                    <th style="width:5%;">#</th>
                                                    <th style="width:85%;">Remark Text</th>
                                                    <th style="width:10%;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="remarksTableBody">
                                                @php
                                                    $defaultRemarks = [
                                                        '1) Calibration results given are the average of 3 readings.',
                                                        '2) The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.',
                                                        '3) Certificate Valid date given based on Customer Request.',
                                                        '4) The results relate only to the items calibrated.',
                                                        '5) The Certificate Is Issued Subject To Conditions Stated Overleaf.'
                                                    ];
                                                @endphp
                                                @foreach($defaultRemarks as $idx => $rem)
                                                    <tr class="remark-row" data-row="{{ $idx + 1 }}">
                                                        <td class="text-center font-weight-bold">{{ $idx + 1 }}</td>
                                                        <td>
                                                            <input type="text" name="remark_{{ $idx + 1 }}" class="form-control remark-text" value="{{ $rem }}" style="width:100%;">
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove remark">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="text-center mt-3">
                                        <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addRemarkRow">
                                            <i class="fas fa-plus mr-1"></i> Add Remark
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Notes (Collapsible by Default) -->
                            <div class="section-card shadow-sm" style="border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; margin-bottom: 25px;">
                                <div class="section-header d-flex justify-content-between align-items-center" id="notesSectionHeader" onclick="toggleNotesSection()" style="cursor: pointer; background: #f8fafc; padding: 12px 18px; border-bottom: 1px solid #e2e8f0; user-select: none;">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-sticky-note text-warning mr-2" style="font-size: 16px;"></i>
                                        <span class="font-weight-bold text-dark" style="font-size: 15px;">Notes</span>
                                        <span class="badge badge-light border text-muted ml-2" style="font-size: 11px;">Optional &middot; Collapsed by Default</span>
                                    </div>
                                    <div>
                                        <span class="badge badge-secondary" id="notesBadgeToggle" style="font-size: 11px;">
                                            <i class="fas fa-chevron-down mr-1"></i> <span id="notesToggleText">Click to Expand</span>
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body p-3" id="notesSectionBody" style="display: none; background: #ffffff;">
                                    <div class="alert alert-light border text-muted py-2 px-3 mb-3" style="font-size: 12px; background: #f8fafc;">
                                        <i class="fas fa-info-circle text-info mr-1"></i> Add internal notes or customer annotations for this certificate (saved to database).
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered mb-2" id="notesTable">
                                            <thead class="bg-light text-secondary" style="font-size: 12px;">
                                                <tr>
                                                    <th style="width:5%;">#</th>
                                                    <th style="width:85%;">Note Content</th>
                                                    <th style="width:10%;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="notesTableBody">
                                                @for($n = 1; $n <= 3; $n++)
                                                    <tr class="note-row" data-row="{{ $n }}">
                                                        <td class="font-weight-bold text-center align-middle">{{ $n }}</td>
                                                        <td>
                                                            <input type="text" name="note_{{ $n }}" class="form-control note-text" value="Note {{ $n }}" placeholder="Enter note detail..." style="width:100%;">
                                                        </td>
                                                        <td class="text-center align-middle">
                                                            <button type="button" class="btn btn-danger btn-sm remove-note-row" onclick="removeNoteRow(this)" title="Remove this note">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endfor
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="text-center mt-3">
                                        <button type="button" class="btn btn-sm btn-outline-primary font-weight-600" id="addNoteRow" onclick="addNoteRow()">
                                            <i class="fas fa-plus mr-1"></i> Add Another Note
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Signatures -->
                            <div class="section-card">
                                <div class="section-header">
                                    <i class="fas fa-signature mr-1"></i> Signatures &amp; Approvals
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Calibrated By</label>
                                                <select name="calibrated_by" class="form-control">
                                                    <option value="Md. Tufajjal Miah" selected>Md. Tufajjal Miah</option>
                                                    <option value="Afzal Hussain">Afzal Hussain</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Designation</label>
                                                <input type="text" name="calibrated_designation" class="form-control" value="Sr. Calibration Engineer">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Authorized Signatory</label>
                                                <input type="text" name="authorized_signatory" class="form-control" value="Afzal Hussain">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Designation</label>
                                                <input type="text" name="authorized_designation" class="form-control" value="QM">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Laboratory In-charge</label>
                                                <input type="text" name="laboratory_incharge" class="form-control" placeholder="Optional In-charge Name">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Action Buttons -->
                            <div class="form-group text-center mt-4 mb-5">
                                <button type="submit" class="btn btn-primary btn-lg px-4 mr-2">
                                    <i class="fas fa-save mr-1"></i> Save to Database
                                </button>
                                <button type="button" class="btn btn-danger btn-lg px-4 mr-2" onclick="generatePDF()">
                                    <i class="fas fa-file-pdf mr-1"></i> Generate PDF
                                </button>
                                <a href="{{ route('certificates.index') }}" class="btn btn-secondary btn-lg px-4">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right Side: Mini Audit Log & Quick Info Panel (3 Cols) -->
                <div class="col-xl-3 col-lg-4">
                    <div class="sticky-top" style="top: 20px; z-index: 10;">
                        <!-- Dedicated Certificate Audit Log Card -->
                        <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2 px-3">
                                <div>
                                    <h5 class="card-title font-weight-bold mb-0" style="font-size: 13.5px;">
                                        <i class="fas fa-history text-danger mr-1"></i> Certificate Audit Log
                                    </h5>
                                    <span id="currentCertBadge" class="badge badge-warning text-dark font-weight-bold" style="font-size: 10px;">New Certificate</span>
                                </div>
                                <a href="{{ route('audit-logs.index') }}" target="_blank" class="btn btn-xs btn-outline-light font-weight-bold">
                                    View All <i class="fas fa-external-link-alt ml-1" style="font-size: 9px;"></i>
                                </a>
                            </div>
                            
                            <!-- Session Activity Header -->
                            <div class="bg-light p-2 border-bottom d-flex justify-content-between align-items-center" style="font-size: 11.5px;">
                                <span class="text-muted"><i class="fas fa-edit mr-1 text-primary"></i> <span id="certLogCount">1</span> Change(s) logged</span>
                                <span class="badge badge-success px-2 py-1" id="certLiveStatus"><i class="fas fa-circle mr-1" style="font-size: 7px;"></i> Active Session</span>
                            </div>

                            <div class="card-body p-0" style="max-height: 440px; overflow-y: auto;">
                                <ul class="list-group list-group-flush" id="currentCertAuditList">
                                    <!-- Populated dynamically with only this certificate's events -->
                                    <li class="list-group-item px-3 py-2 border-bottom" style="font-size: 12px; background: #fafbfc;">
                                        <div class="d-flex align-items-start">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center mr-2 mt-1 flex-shrink-0" style="width: 26px; height: 26px; background: #d4edda;">
                                                <i class="fas fa-play text-success" style="font-size: 11px;"></i>
                                            </div>
                                            <div class="flex-grow-1" style="min-width: 0;">
                                                <div class="font-weight-600 text-dark" style="line-height: 1.3;">
                                                    Started new Angle Certificate session
                                                </div>
                                                <div class="text-muted d-flex justify-content-between align-items-center mt-1" style="font-size: 10.5px;">
                                                    <span><i class="fas fa-user mr-1 text-secondary"></i>{{ Auth::user() ? Auth::user()->name : 'User' }}</span>
                                                    <span class="cert-log-time"><i class="far fa-clock mr-1 text-secondary"></i>Just now</span>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>

                            <div class="card-footer bg-white text-center py-2 border-top">
                                <a href="{{ route('audit-logs.index') }}" class="btn btn-sm btn-outline-primary btn-block font-weight-bold" style="font-size: 12px;" target="_blank">
                                    <i class="fas fa-list mr-1"></i> View Full Audit Log System <i class="fas fa-arrow-circle-right ml-1"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Numbering Quick Reference Card -->
                        <div class="card shadow-sm border-0" style="border-radius: 10px; background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="card-body p-3">
                                <h6 class="font-weight-bold text-dark mb-2" style="font-size: 12px;">
                                    <i class="fas fa-info-circle text-info mr-1"></i> Certificate Format
                                </h6>
                                <div class="p-2 bg-white border rounded mb-2 text-center">
                                    <code class="font-weight-bold text-primary" style="font-size: 12px;">PCSL-YYMMDD-XXXXX-YYYY</code>
                                </div>
                                <ul class="list-unstyled mb-0 text-muted" style="font-size: 11px; line-height: 1.5;">
                                    <li>&bull; <strong>XXXXX:</strong> Daily company sequence (00001, 00002...).</li>
                                    <li>&bull; <strong>YYYY:</strong> Daily cert increment (0001, 0002...).</li>
                                    <li>&bull; <strong>Master Standard:</strong> Digital Bevel Protractor.</li>
                                    <li>&bull; <strong>Method / Std:</strong> IS: 4239 :2023 / GUM.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SweetAlert2, jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

    <script>
        // ============================================
        // TARGETED LIVE CERTIFICATE AUDIT TRACKER
        // ============================================
        window.CertAuditTracker = {
            logCount: 1,
            loggedKeys: {},
            addEvent: function(title, subtitle, icon, color, bg, debounceKey) {
                if (debounceKey) {
                    let nowTs = Date.now();
                    if (this.loggedKeys[debounceKey] && (nowTs - this.loggedKeys[debounceKey] < 2500)) {
                        return; // prevent duplicate rapid firing
                    }
                    this.loggedKeys[debounceKey] = nowTs;
                }

                icon = icon || 'fa-info-circle';
                color = color || 'primary';
                bg = bg || '#cce5ff';

                const now = new Date();
                const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });

                this.logCount++;
                $('#certLogCount').text(this.logCount);

                const html = `
                    <li class="list-group-item px-3 py-2 border-bottom" style="font-size: 12px; background: #ffffff;">
                        <div class="d-flex align-items-start">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mr-2 mt-1 flex-shrink-0" style="width: 26px; height: 26px; background: ${bg};">
                                <i class="fas ${icon} text-${color}" style="font-size: 11px;"></i>
                            </div>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="font-weight-600 text-dark" style="line-height: 1.3;">
                                    ${title}
                                </div>
                                ${subtitle ? `<div class="text-muted small" style="font-size: 11px;">${subtitle}</div>` : ''}
                                <div class="text-muted d-flex justify-content-between align-items-center mt-1" style="font-size: 10px;">
                                    <span><i class="fas fa-user mr-1 text-secondary"></i>{{ Auth::user() ? Auth::user()->name : 'User' }}</span>
                                    <span><i class="far fa-clock mr-1 text-secondary"></i>${timeStr}</span>
                                </div>
                            </div>
                        </div>
                    </li>
                `;

                $('#currentCertAuditList').prepend(html);
            },
            updateCertBadge: function(certNum) {
                if (certNum && !certNum.includes('undefined')) {
                    $('#currentCertBadge').removeClass('badge-warning').addClass('badge-primary text-white').text(certNum);
                }
            }
        };

        // ============================================
        // COLLAPSIBLE NOTES TOGGLER
        // ============================================
        function toggleNotesSection() {
            var body = document.getElementById('notesSectionBody');
            var text = document.getElementById('notesToggleText');
            var icon = document.getElementById('notesBadgeToggle').querySelector('i');
            if (!body) return;
            if (body.style.display === 'none' || body.style.display === '') {
                body.style.display = 'block';
                if (text) text.textContent = 'Click to Collapse';
                if (icon) { icon.classList.remove('fa-chevron-down'); icon.classList.add('fa-chevron-up'); }
            } else {
                body.style.display = 'none';
                if (text) text.textContent = 'Click to Expand';
                if (icon) { icon.classList.remove('fa-chevron-up'); icon.classList.add('fa-chevron-down'); }
            }
        }

        // Add & Remove Note Rows
        function addNoteRow() {
            var tbody = document.getElementById('notesTableBody');
            if (!tbody) return;
            var currentCount = tbody.getElementsByTagName('tr').length;
            var newIndex = currentCount + 1;
            var tr = document.createElement('tr');
            tr.className = 'note-row';
            tr.setAttribute('data-row', newIndex);
            tr.innerHTML = `
                <td class="font-weight-bold text-center align-middle">${newIndex}</td>
                <td><input type="text" name="note_${newIndex}" class="form-control note-text" placeholder="Enter note detail..." style="width:100%;"></td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-danger btn-sm remove-note-row" onclick="removeNoteRow(this)" title="Remove this note">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            CertAuditTracker.addEvent('Note Added', `Added note row #${newIndex}`, 'fa-sticky-note', 'info', '#d1ecf1');
        }

        function removeNoteRow(btn) {
            var tr = btn.closest('tr');
            if (tr) {
                tr.remove();
                renumberNotes();
                CertAuditTracker.addEvent('Note Removed', 'Removed note item', 'fa-trash', 'danger', '#f8d7da');
            }
        }

        function renumberNotes() {
            var tbody = document.getElementById('notesTableBody');
            if (!tbody) return;
            var rows = tbody.getElementsByTagName('tr');
            for (var i = 0; i < rows.length; i++) {
                var num = i + 1;
                rows[i].setAttribute('data-row', num);
                var tdNum = rows[i].querySelector('td:first-child');
                if (tdNum) tdNum.textContent = num;
                var input = rows[i].querySelector('input.note-text');
                if (input) input.setAttribute('name', 'note_' + num);
            }
        }

        // Remarks Add / Remove Handlers
        $(document).on('click', '#addRemarkRow', function() {
            var tbody = $('#remarksTableBody');
            var currentCount = tbody.find('tr').length;
            var newIndex = currentCount + 1;
            var html = `
                <tr class="remark-row" data-row="${newIndex}">
                    <td class="text-center font-weight-bold">${newIndex}</td>
                    <td>
                        <input type="text" name="remark_${newIndex}" class="form-control remark-text" placeholder="Enter remark..." style="width:100%;">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove remark">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(html);
            CertAuditTracker.addEvent('Remark Added', `Added remark #${newIndex}`, 'fa-comment', 'success', '#d4edda');
        });

        $(document).on('click', '.remove-remark-row', function() {
            $(this).closest('tr').remove();
            renumberRemarks();
            CertAuditTracker.addEvent('Remark Removed', 'Removed remark item', 'fa-trash', 'warning', '#fff3cd');
        });

        function renumberRemarks() {
            $('#remarksTableBody tr').each(function(index) {
                var num = index + 1;
                $(this).attr('data-row', num);
                $(this).find('td:first').text(num);
                $(this).find('input.remark-text').attr('name', 'remark_' + num);
            });
        }

        // ============================================
        // CALIBRATION MATH & LIVE UNCERTAINTY BUDGET
        // ============================================
        function calculateRowAndBudget() {
            const masterUnc = parseFloat($('#master_unc').val()) || 1.6;
            const masterAcc = parseFloat($('#master_acc').val()) || 1.0;
            const uucRes = parseFloat($('#uuc_res').val()) || 1.25;

            // Standard uncertainty components (in minutes)
            const u1 = masterUnc / 2.0;           // 0.8000 min
            const u2 = masterAcc / Math.sqrt(3);  // 0.5774 min
            const u3 = uucRes / Math.sqrt(3);     // 0.7217 min

            let allStdDevs = [];
            let pointsData = [];

            $('#angleTableBody .angle-row').each(function(idx) {
                const nominal = parseFloat($(this).find('.nominal-input').val()) || 0.0;
                const r1 = parseFloat($(this).find('.r1-input').val()) || nominal;
                const r2 = parseFloat($(this).find('.r2-input').val()) || nominal;
                const r3 = parseFloat($(this).find('.r3-input').val()) || nominal;

                const readings = [r1, r2, r3];
                const avg = readings.reduce((a, b) => a + b, 0) / readings.length;
                const error = avg - nominal;

                // Sample standard deviation (degree)
                let variance = 0;
                if (readings.length > 1) {
                    variance = readings.reduce((sum, val) => sum + Math.pow(val - avg, 2), 0) / (readings.length - 1);
                }
                const sDeg = Math.sqrt(variance);
                const sMin = sDeg * 60.0; // convert standard deviation to minutes
                allStdDevs.push(sMin);

                // Row Repeatability standard uncertainty u_A = s / sqrt(n)
                const uA = sMin / Math.sqrt(readings.length);
                const uc = Math.sqrt(Math.pow(u1, 2) + Math.pow(u2, 2) + Math.pow(u3, 2) + Math.pow(uA, 2));
                const k = 2.0;
                const U_min = Math.round(uc * k * 10) / 10; // Round to 1 decimal place = 2.4 min
                const U_deg = (U_min / 60.0).toFixed(2);

                // Update row displays
                $(this).find('.avg-display').text(avg.toFixed(2));
                $(this).find('.error-display').text((error >= 0 ? '+' : '') + error.toFixed(2));
                $(this).find('.unc-display').text(`± ${U_min.toFixed(1)} min`);

                pointsData.push({
                    nominal: nominal,
                    uuc_r1: r1,
                    uuc_r2: r2,
                    uuc_r3: r3,
                    average: parseFloat(avg.toFixed(2)),
                    error: parseFloat(error.toFixed(2)),
                    expanded_uncertainty: `± ${U_min.toFixed(1)} min (± ${U_deg}°)`,
                    expanded_uncertainty_min: U_min,
                    expanded_uncertainty_deg: parseFloat(U_deg)
                });
            });

            // Update json hidden field for saving / preview
            $('#pointsJson').val(JSON.stringify(pointsData));

            // Compute global pooled Repeatability u_A
            const maxSMin = allStdDevs.length > 0 ? Math.max(...allStdDevs) : 0.0577;
            const globalUa = (maxSMin > 0 ? maxSMin : 0.0577) / Math.sqrt(3);
            const globalUc = Math.sqrt(Math.pow(u1, 2) + Math.pow(u2, 2) + Math.pow(u3, 2) + Math.pow(globalUa, 2));
            const globalU_min = Math.round(globalUc * 2.0 * 10) / 10;

            $('#u1Val').text(u1.toFixed(3));
            $('#u2Val').text(u2.toFixed(3));
            $('#u3Val').text(u3.toFixed(3));
            $('#uaVal').text(globalUa.toFixed(3));
            $('#ucVal').text(globalUc.toFixed(3));
            $('#expUncVal').text(`± ${globalU_min.toFixed(1)} min`);
        }

        // Add Angle Row
        $('#addTestPointRow').on('click', function() {
            const rowCount = $('#angleTableBody .angle-row').length + 1;
            const newRow = `
                <tr class="angle-row" data-row="${rowCount}">
                    <td class="text-center font-weight-bold row-num">${rowCount}</td>
                    <td><input type="number" step="0.01" class="form-control reading-input nominal-input" value="0.0"></td>
                    <td><input type="number" step="0.01" class="form-control reading-input r1-input" value="0.00"></td>
                    <td><input type="number" step="0.01" class="form-control reading-input r2-input" value="0.00"></td>
                    <td><input type="number" step="0.01" class="form-control reading-input r3-input" value="0.00"></td>
                    <td class="text-center font-weight-bold avg-display bg-light">0.00</td>
                    <td class="text-center font-weight-bold error-display bg-light">0.00</td>
                    <td class="text-center font-weight-bold unc-display text-danger bg-light">&plusmn; 2.4 min</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-xs remove-row-btn" title="Remove point">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            `;
            $('#angleTableBody').append(newRow);
            calculateRowAndBudget();
            CertAuditTracker.addEvent('Point Added', `Added calibration point row #${rowCount}`, 'fa-plus-circle', 'info', '#d1ecf1');
        });

        // Remove Angle Row
        $(document).on('click', '.remove-row-btn', function() {
            if ($('#angleTableBody .angle-row').length <= 1) {
                Swal.fire({ icon: 'warning', title: 'Action Denied', text: 'At least one calibration test point is required.' });
                return;
            }
            $(this).closest('tr').remove();
            $('#angleTableBody .angle-row').each(function(idx) {
                $(this).find('.row-num').text(idx + 1);
                $(this).attr('data-row', idx + 1);
            });
            calculateRowAndBudget();
            CertAuditTracker.addEvent('Point Removed', 'Removed calibration point row', 'fa-trash', 'warning', '#fff3cd');
        });

        // Trigger live calculation on reading change
        $(document).on('input change', '.reading-input', function() {
            calculateRowAndBudget();
            CertAuditTracker.addEvent('Readings Updated', 'Modified angle readings in table', 'fa-calculator', 'primary', '#cce5ff', 'reading_edit');
        });

        // ============================================
        // MASTER STANDARDS & REFERENCE AUTO-FILL
        // ============================================
        $('#angle_standard_id').on('change', function() {
            const opt = $(this).find(':selected');
            const stdName = opt.data('name') || opt.text();
            const srId = opt.data('sr-id') || '';
            const trace = opt.data('traceability') || '';
            const valid = opt.data('valid-upto') || '';

            $('#standard_name').val(stdName);
            $('#sr_id_no').val(srId);
            $('#traceability').val(trace);
            if (valid) $('#standard_valid_upto').val(valid);

            CertAuditTracker.addEvent('Master Standard Selected', stdName, 'fa-balance-scale', 'success', '#d4edda', 'std_select');
        });

        $('#reference_standard_1').on('change', function() {
            const opt = $(this).find(':selected');
            const refStd = opt.data('ref-standard') || opt.text();
            const wiNo = opt.data('work-instruction') || 'DM-11';

            $('#ref_standard_no').val(refStd);
            $('#work_instruction_no').val(wiNo);

            CertAuditTracker.addEvent('Reference Standard Updated', refStd, 'fa-book', 'info', '#d1ecf1', 'ref_select');
        });

        // Company change
        $('#company_id').on('change', function() {
            const opt = $(this).find(':selected');
            const name = opt.data('name') || opt.text();
            const addr = opt.data('address') || '';

            if (name) $('#customer_name').val(name);
            if (addr) $('#company_address').val(addr);

            CertAuditTracker.addEvent('Customer Selected', name, 'fa-building', 'primary', '#cce5ff', 'comp_select');
        });

        // Order / Task link change
        $('#order_id').on('change', function() {
            const opt = $(this).find(':selected');
            const orderText = opt.text().trim();
            const compId = opt.data('company-id');
            const compAddr = opt.data('company-address');
            const taskId = opt.data('task-id');
            const orderDate = opt.data('order-date');
            const receiptNo = opt.data('receipt-no');
            const certNum = opt.data('cert-num');

            $('#task_id').val(taskId || '');

            if ($(this).val()) {
                CertAuditTracker.addEvent('Linked Order Selected', orderText, 'fa-tasks', 'primary', '#cce5ff', 'order_' + $(this).val());
            }

            if (compId) {
                $('#company_id').val(compId).trigger('change');
            }
            if (compAddr) {
                $('#company_address').val(compAddr);
            }
            if (orderDate) {
                $('#calibration_date').val(orderDate);
                $('#receipt_date').val(orderDate);
            }
            if (receiptNo) {
                $('#receipt_no').val(receiptNo);
            }
            if (certNum && !$('#edit_cert_number').is(':checked')) {
                $('#certificate_number').val(certNum);
                CertAuditTracker.updateCertBadge(certNum);
            }
        });

        $('#edit_cert_number').on('change', function() {
            if ($(this).is(':checked')) {
                $('#certificate_number').prop('readonly', false).focus().css('background', '#ffffff');
                CertAuditTracker.addEvent('Manual Edit Enabled', 'Certificate number unlocked', 'fa-unlock', 'warning', '#fff3cd');
            } else {
                $('#certificate_number').prop('readonly', true).css('background', '#f8fafc');
            }
        });

        $('#certificate_number').on('change', function() {
            const val = $(this).val();
            if (val) {
                CertAuditTracker.updateCertBadge(val);
                CertAuditTracker.addEvent('Certificate Number Set', val, 'fa-certificate', 'success', '#d4edda', 'cert_num_change');
            }
        });

        // ============================================
        // PDF GENERATION - PREVIEW & DOWNLOAD MODAL
        // ============================================
        function generatePDF() {
            Swal.fire({
                title: '<i class="fas fa-file-pdf text-danger"></i> PDF Header Logo & Title Options',
                html: `
                    <p class="text-muted" style="font-size:14px; margin-bottom:16px;">
                        Select header options to include in the generated Angle Certificate PDF:
                    </p>
                    <div style="text-align:left; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px;">
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="swal_left_logo" checked>
                            <label class="custom-control-label font-weight-bold text-dark" for="swal_left_logo" style="cursor:pointer; font-size:14px;">
                                <i class="fas fa-shield-alt text-primary mr-1"></i> Show Left Logo (PCSL Company Logo)
                            </label>
                            <div class="text-muted ml-4" style="font-size:12px;">Top-left company logo on header</div>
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
                            <div class="text-muted ml-4" style="font-size:12px;">Top-right accreditation badge / QR Code</div>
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
                confirmButtonText: '<i class="fas fa-check-circle mr-1"></i> Generate PDF',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#2563eb',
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
                    processPDFGeneration(result.value.leftLogo, result.value.rightLogo, result.value.headerTitle, result.value.watermark, result.value.companyAddress);
                }
            });
        }

        function processPDFGeneration(leftLogo, rightLogo, headerTitle, watermark, companyAddress) {
            calculateRowAndBudget();

            const form = document.getElementById('certificateForm');
            const formData = new FormData(form);
            formData.set('include_left_logo', leftLogo);
            formData.set('include_right_logo', rightLogo);
            formData.set('include_header_title', headerTitle !== undefined ? headerTitle : '1');
            formData.set('include_watermark', watermark !== undefined ? watermark : '0');
            formData.set('include_company_address', companyAddress !== undefined ? companyAddress : '1');

            Swal.fire({
                title: '<i class="fas fa-file-pdf text-danger"></i> Generating PDF Preview...',
                html: '<p>Please wait while we calculate the uncertainty budget and render the PDF.</p><br><div class="spinner-border text-danger"></div>',
                allowOutsideClick: false,
                showConfirmButton: false
            });

            $.ajax({
                url: '{{ route("angle.preview") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        Swal.close();
                        showPDFPreviewModal(response.view_url || response.preview_url, response.download_url, response.cert_number || $('#certificate_number').val());
                        CertAuditTracker.addEvent('PDF Preview Generated', response.cert_number, 'fa-file-pdf', 'danger', '#f8d7da');
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'PDF Generation Failed',
                            text: response.message || 'An error occurred.'
                        });
                    }
                },
                error: function(xhr) {
                    let msg = 'Server error occurred during PDF generation.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire({ icon: 'error', title: 'Error', text: msg });
                }
            });
        }

        function showPDFPreviewModal(previewUrl, downloadUrl, certNumber) {
            if ($('#pdfPreviewModal').length === 0) {
                const modalHtml = `
                    <div class="modal fade" id="pdfPreviewModal" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-xl" role="document" style="max-width: 90vw; height: 90vh;">
                            <div class="modal-content" style="height: 100%;">
                                <div class="modal-header bg-primary text-white py-2">
                                    <h5 class="modal-title font-weight-bold">
                                        <i class="fas fa-file-pdf mr-2"></i> Angle Calibration Certificate Preview <small class="text-white-50 ml-2">(Cert No: <span id="modalCertNum"></span>)</small>
                                    </h5>
                                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body p-0" style="height: calc(100% - 110px);">
                                    <iframe id="pdfPreviewFrame" src="" style="width: 100%; height: 100%; border: none;"></iframe>
                                </div>
                                <div class="modal-footer py-2 d-flex justify-content-between align-items-center">
                                    <div class="text-muted small">
                                        <i class="fas fa-info-circle text-primary mr-1"></i> Review preview above. Click <strong>Download PDF</strong> to save it.
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-secondary btn-sm mr-2" data-dismiss="modal">Close</button>
                                        <a href="" id="pdfDownloadBtn" class="btn btn-primary btn-sm font-weight-bold" download>
                                            <i class="fas fa-download mr-1"></i> Download PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                $('body').append(modalHtml);
            }

            $('#modalCertNum').text(certNumber || '');
            $('#pdfPreviewFrame').attr('src', previewUrl);
            $('#pdfDownloadBtn').attr('href', downloadUrl);
            $('#pdfPreviewModal').modal('show');
        }

        // ============================================
        // INITIALIZATION ON PAGE LOAD
        // ============================================
        $(document).ready(function() {
            if ($.fn.select2) {
                $('.select2').select2({
                    theme: 'bootstrap4',
                    width: '100%'
                });
            }

            calculateRowAndBudget();
            CertAuditTracker.updateCertBadge($('#certificate_number').val());

            // Intercept form submit to ensure calculations are fresh
            $('#certificateForm').on('submit', function() {
                calculateRowAndBudget();
            });
        });
    </script>
@endsection
