{{-- resources/views/certificates/create.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Speed-Time-Length-Temperature Calibration')

@section('admin')
    <style>
        .section-card {
            margin-bottom: 25px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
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
        }
        .info-box-small h4 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .info-box-small p {
            margin: 5px 0 0;
            color: #6c757d;
        }
        .bg-light-blue { background: linear-gradient(135deg, #17a2b8, #0f8a9c); color: white; }
        .bg-light-green { background: linear-gradient(135deg, #28a745, #1e7e34); color: white; }
        .bg-light-orange { background: linear-gradient(135deg, #ffc107, #e0a800); color: white; }
        .bg-light-red { background: linear-gradient(135deg, #dc3545, #b02a37); color: white; }
        .calculation-box {
            background: #f0f8ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 15px 0;
            font-family: monospace;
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
        .result-table th {
            background: #f8f9fa;
            font-weight: 600;
            font-size: 13px;
            text-align: center;
        }
        .result-table td {
            text-align: center;
            vertical-align: middle;
        }
        .result-table .param-label {
            font-weight: 600;
            text-align: left;
        }
        .result-table .sub-param {
            padding-left: 20px !important;
            text-align: left;
        }
        .result-table input {
            text-align: center;
        }
        .input-group-inline {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            width: 100%;
        }
        .input-group-inline input {
            display: inline-block;
            text-align: center;
            padding: 4px 6px !important;
            height: 34px;
            font-size: 13px;
        }
        .input-group-inline .spec-input {
            flex: 1 1 52%;
            min-width: 48px;
            width: auto !important;
        }
        .input-group-inline .tolerance-input {
            flex: 0 0 54px;
            width: 54px !important;
            min-width: 50px;
        }
        .input-group-inline .plus-minus {
            flex: 0 0 auto;
            margin: 0 2px;
            font-weight: 700;
            color: #475569;
            user-select: none;
            font-size: 14px;
        }
        /* Remove browser spin arrows inside input-group-inline so tolerance box is 100% clickable & readable */
        .input-group-inline input[type="number"]::-webkit-outer-spin-button,
        .input-group-inline input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .input-group-inline input[type="number"] {
            -moz-appearance: textfield;
        }
        .time-row {
            border-bottom: 1px solid #e9ecef;
        }
        .time-row:last-child {
            border-bottom: none;
        }
        .time-row td {
            padding: 5px 3px;
        }
        .btn-add-time {
            margin-top: 10px;
        }
        .time-error {
            font-weight: 500;
        }
        .calibration-section {
            transition: all 0.3s ease;
        }
        .param-card {
            transition: all 0.2s ease-in-out;
            background-color: #f8fafc;
            border: 1.5px solid #e2e8f0 !important;
            user-select: none;
            margin-bottom: 0;
            cursor: pointer;
        }
        .param-card:hover {
            border-color: #94a3b8 !important;
            background-color: #f1f5f9;
            transform: translateY(-1px);
        }
        .param-card.active {
            background-color: #eff6ff !important;
            border-color: #2563eb !important;
            box-shadow: 0 3px 8px rgba(37, 99, 235, 0.15);
        }
        .param-card.active .param-title {
            color: #1e40af !important;
        }
        .cursor-pointer {
            cursor: pointer;
        }
    </style>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner">
            <i class="fas fa-spinner fa-pulse fa-3x"></i>
            <p>Generating data...</p>
        </div>
    </div>

    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="card-title font-weight-bold" style="color: #0f766e;">
                        <i class="fas fa-certificate"></i> Speed-Time-Length-Temperature Calibration
                    </h1>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-danger" onclick="generatePDF()">
                            <i class="fas fa-file-pdf"></i> Generate PDF
                        </button>
                        <a href="{{ route('certificates.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Certificates
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Main Form Column -->
                <div class="col-xl-9 col-lg-8">
                    <div id="certificateContent">
                        <form action="{{ route('certificates.store') }}" method="POST" id="certificateForm">
                        @csrf

                <!-- Certificate Information -->
                    <div class="section-card">
                        <div class="section-header">
                            <i class="fas fa-info-circle"></i> General Information
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="required">Certificate No</label>
                                        <input type="text" name="certificate_number" id="certificate_number" class="form-control font-weight-bold" style="background:#f8fafc;" readonly placeholder="PCSL-YYMMDD-XXXXX-YYYY">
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
                                        <input type="text" name="receipt_no" id="receipt_no" class="form-control font-weight-bold" style="background:#f8fafc;" readonly placeholder="PCSL-YYMMDD-XXXXX">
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
                            <i class="fas fa-building"></i> Customer & Order Details
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group" style="background:#f8fafc; padding:12px; border-radius:8px; border:1px solid #cbd5e1;">
                                        <label for="order_id" class="font-weight-bold text-primary">
                                            <i class="fas fa-tasks mr-1"></i> Search &amp; Select Pending Task <span class="text-danger">*</span>
                                        </label>
                                        <input type="hidden" name="task_id" id="task_id" value="{{ request('task_id') }}">
                                        <select name="order_id" id="order_id" class="form-control select2" data-placeholder="Type task name, order # or company to search..." required>
                                            <option value=""></option>
                                            @if(!empty($tasks) && count($tasks) > 0)
                                                @foreach($tasks as $tsk)
                                                    <option value="{{ $tsk->order_id }}"
                                                            data-task-id="{{ $tsk->id }}"
                                                            data-company-id="{{ $tsk->company_id }}"
                                                            data-company-name="{{ $tsk->company->name ?? '' }}"
                                                            data-company-address="{{ $tsk->company->full_address ?? ($tsk->company->address ?? '') }}"
                                                            data-order-date="{{ $tsk->order && $tsk->order->order_date ? (is_string($tsk->order->order_date) ? $tsk->order->order_date : $tsk->order->order_date->format('Y-m-d')) : '' }}"
                                                            data-receipt-no="{{ $tsk->receipt_no ?? '' }}"
                                                            data-challan-no="{{ $tsk->order->challan_no ?? '' }}"
                                                            data-challan-date="{{ $tsk->order && $tsk->order->challan_date ? (is_string($tsk->order->challan_date) ? $tsk->order->challan_date : $tsk->order->challan_date->format('Y-m-d')) : '' }}"
                                                            data-cert-num="{{ $tsk->certificate_number ?? '' }}"
                                                            {{ request('order_id') == $tsk->order_id || request('task_id') == $tsk->id ? 'selected' : '' }}>
                                                        Task #{{ $tsk->id }} - {{ $tsk->task_name }} (Order #{{ $tsk->order_number }} - {{ $tsk->company->name ?? 'N/A' }})
                                                    </option>
                                                @endforeach
                                            @else
                                                @foreach($orders ?? [] as $ord)
                                                    <option value="{{ $ord->id }}"
                                                            data-company-id="{{ $ord->company_id }}"
                                                            data-company-name="{{ $ord->company->name ?? '' }}"
                                                            data-company-address="{{ $ord->company->full_address ?? ($ord->company->address ?? '') }}"
                                                            data-order-date="{{ $ord->order_date ? (is_string($ord->order_date) ? $ord->order_date : $ord->order_date->format('Y-m-d')) : '' }}"
                                                            data-receipt-no="{{ $ord->receipt_no ?? '' }}"
                                                            data-challan-no="{{ $ord->challan_no ?? '' }}"
                                                            data-challan-date="{{ $ord->challan_date ? (is_string($ord->challan_date) ? $ord->challan_date : $ord->challan_date->format('Y-m-d')) : '' }}"
                                                            data-cert-num="{{ $ord->certificate_number ?? '' }}"
                                                            {{ request('order_id') == $ord->id ? 'selected' : '' }}>
                                                        Order #{{ $ord->order_number ?? $ord->id }} - {{ $ord->company->name ?? 'N/A' }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <small class="text-muted"><i class="fas fa-info-circle text-info"></i> Search by typing task name, order # or company. Only tasks without generated certificates are shown.</small>
                                    </div>
                                    <div class="form-group">
                                        <label class="required">Company Name</label>
                                        <select name="company_id" id="company_id" class="form-control select2" data-placeholder="Search or select company..." required>
                                            <option value=""></option>
                                            @foreach($companies ?? [] as $company)
                                                <option value="{{ $company->id }}"
                                                        data-address="{{ $company->full_address ?? ($company->address ?? '') }}"
                                                        {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                                    {{ $company->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Address</label>
                                        <input type="text" name="company_address" id="company_address" class="form-control" placeholder="Company Address">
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
                                                    <option value="onsite">Onsite</option>
                                                    <option value="location">Inhouse</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Cond. On Receipt</label>
                                                <select name="condition_on_receipt" class="form-control">
                                                    <option value="Good">Good</option>
                                                    <option value="Satisfactory">Satisfactory</option>
                                                    <option value="Damaged">Damaged</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Location</label>
                                                <input type="text" name="location" class="form-control" placeholder="Test Location">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" id="locationFields" style="display:none;">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Challan No</label>
                                                <input type="text" name="challan_no" id="challan_no" class="form-control" placeholder="Enter Challan Number">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Challan Date</label>
                                                <input type="date" name="challan_date" id="challan_date" class="form-control" value="{{ date('Y-m-d') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details of Unit Under Calibration -->
                    <div class="section-card">
                        <div class="section-header">
                            <i class="fas fa-microscope"></i> Details of Unit Under Calibration
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <input type="text" name="equipment_description" class="form-control" value="Rotawash">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Make</label>
                                        <input type="text" name="make" class="form-control" value="SDL ATLAS">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Range</label>
                                        <input type="text" name="range" id="range" class="form-control" value="As per Report">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Model No</label>
                                        <input type="text" name="model_no" class="form-control" value="M22813B">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Least Count</label>
                                        <input type="text" name="least_count" id="least_count" class="form-control" value="As per Report">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Serial No</label>
                                        <input type="text" name="serial_no" class="form-control" value="628D0047">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Accuracy</label>
                                        <input type="text" name="equipment_class" class="form-control" placeholder="Equipment class">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Identification No</label>
                                        <input type="text" name="identification_no" class="form-control" value="JM/LAB/E-15">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details of Standard Used -->
                    <div class="section-card">
                        <div class="section-header">
                            <i class="fas fa-weight-hanging"></i> Details of Standard Used
                        </div>
                        <div class="card-body">

                            <!-- Calibrating Instruments & Standards Section -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 font-weight-bold text-dark"><i class="fas fa-tools text-primary mr-1"></i> Calibrating Instruments / Standards Used</h6>
                                <a href="{{ route('standards.index') }}" target="_blank" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-external-link-alt mr-1"></i> Manage Standards Hub
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="weightSetsTable">
                                    <thead class="thead-light">
                                    <tr>
                                        <th style="width:5%;">#</th>
                                        <th style="width:15%;">Parameter / Type</th>
                                        <th style="width:28%;">Calibration Standard Name</th>
                                        <th style="width:18%;">SR No. / ID No.</th>
                                        <th style="width:18%;">Traceability</th>
                                        <th style="width:12%;">Valid Upto</th>
                                        <th style="width:4%;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="weightSetsBody">
                                    @for($r = 1; $r <= 4; $r++)
                                    <tr class="weight-set-row" data-row="{{ $r }}" style="{{ $r > 1 ? 'display:none;' : '' }}">
                                        <td class="text-center font-weight-bold">{{ $r }}</td>
                                        <td>
                                            <select class="form-control cert-type-select" style="width:100%;">
                                                <option value="Time" {{ $r == 1 ? 'selected' : '' }}>Time</option>
                                                <option value="Speed" {{ $r == 2 ? 'selected' : '' }}>Speed</option>
                                                <option value="Dimension" {{ $r == 3 ? 'selected' : '' }}>Length / Dimension</option>
                                                <option value="Temperature" {{ $r == 4 ? 'selected' : '' }}>Temperature</option>
                                                <option value="Pressure">Pressure</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="weight_set_name_{{ $r }}" id="weight_set_name_{{ $r }}" class="form-control weight-select" style="width:100%;">
                                                <option value="">Select Standard Instrument</option>
                                                @if(isset($timeStandards) && count($timeStandards))
                                                    <optgroup label="⏱ Time Standards">
                                                        @foreach($timeStandards as $std)
                                                            <option value="{{ $std->id }}"
                                                                    data-type="Time"
                                                                    data-valid-upto="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                                    data-traceability="{{ $std->traceability }}"
                                                                    data-sr-id="{{ $std->sr_id_no }}"
                                                                    {{ $r == 1 && $loop->first ? 'selected' : '' }}>
                                                                {{ $std->name }} ({{ $std->sr_id_no }})
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                                @if(isset($speedStandards) && count($speedStandards))
                                                    <optgroup label="⚡ Speed Standards">
                                                        @foreach($speedStandards as $std)
                                                            <option value="{{ $std->id }}"
                                                                    data-type="Speed"
                                                                    data-valid-upto="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                                    data-traceability="{{ $std->traceability }}"
                                                                    data-sr-id="{{ $std->sr_id_no }}"
                                                                    {{ $r == 2 && $loop->first ? 'selected' : '' }}>
                                                                {{ $std->name }} ({{ $std->sr_id_no }})
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                                @if(isset($lengthStandards) && count($lengthStandards))
                                                    <optgroup label="📏 Length / Dimension Standards">
                                                        @foreach($lengthStandards as $std)
                                                            <option value="{{ $std->id }}"
                                                                    data-type="Dimension"
                                                                    data-valid-upto="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                                    data-traceability="{{ $std->traceability }}"
                                                                    data-sr-id="{{ $std->sr_id_no }}"
                                                                    {{ $r == 3 && $loop->first ? 'selected' : '' }}>
                                                                {{ $std->name }} ({{ $std->sr_id_no }})
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                                @if(isset($temperatureStandards) && count($temperatureStandards))
                                                    <optgroup label="🌡 Temperature Standards">
                                                        @foreach($temperatureStandards as $std)
                                                            <option value="{{ $std->id }}"
                                                                    data-type="Temperature"
                                                                    data-valid-upto="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                                    data-traceability="{{ $std->traceability }}"
                                                                    data-sr-id="{{ $std->sr_id_no }}"
                                                                    {{ $r == 4 && $loop->first ? 'selected' : '' }}>
                                                                {{ $std->name }} ({{ $std->sr_id_no }})
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                                @if(isset($pressureStandards) && count($pressureStandards))
                                                    <optgroup label="⏲ Pressure Standards">
                                                        @foreach($pressureStandards as $std)
                                                            <option value="{{ $std->id }}"
                                                                    data-type="Pressure"
                                                                    data-valid-upto="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                                    data-traceability="{{ $std->traceability }}"
                                                                    data-sr-id="{{ $std->sr_id_no }}">
                                                                {{ $std->name }} ({{ $std->sr_id_no }})
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                                @if(isset($weightSets) && count($weightSets))
                                                    <optgroup label="⚖ Balance / Weight Sets">
                                                        @foreach($weightSets as $weightSet)
                                                            <option value="{{ $weightSet->id }}"
                                                                    data-type="Balance"
                                                                    data-valid-upto="{{ $weightSet->valid_upto }}"
                                                                    data-traceability="{{ $weightSet->traceability }}"
                                                                    data-sr-id="{{ $weightSet->sr_id_no }}">
                                                                {{ $weightSet->name }}
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="weight_sr_id_{{ $r }}" id="weight_sr_id_{{ $r }}" class="form-control weight-sr-input" readonly style="width:100%;">
                                        </td>
                                        <td>
                                            <input type="text" name="weight_traceability_{{ $r }}" id="weight_traceability_{{ $r }}" class="form-control weight-traceability-input" readonly style="width:100%;">
                                        </td>
                                        <td>
                                            <input type="date" name="weight_valid_upto_{{ $r }}" id="weight_valid_upto_{{ $r }}" class="form-control weight-valid-upto-input" readonly style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-weight-set-row" title="Remove this row" style="{{ $r == 1 ? 'display:none;' : '' }}">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endfor
                                    </tbody>
                                </table>
                            </div>

                            <!-- Add Standard Instrument Button -->
                            <div class="text-center mt-2">
                                <button type="button" class="btn btn-sm btn-primary font-weight-bold" id="addWeightSetRow">
                                    <i class="fas fa-plus mr-1"></i> Add Standard Instrument Row
                                </button>
                            </div>

                            <hr>

                            <!-- Parameter Selection Section -->
                            <div class="param-selector-container mb-4 mt-2 p-3 bg-white rounded shadow-sm border">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                                    <div>
                                        <h6 class="mb-1 font-weight-bold text-dark">
                                            <i class="fas fa-sliders-h text-primary mr-1"></i> Select Parameters Included in Certificate
                                        </h6>
                                        <small class="text-muted">Select which test parameter(s) you want in this certificate. Only checked parameters will be displayed below and printed in the generated PDF.</small>
                                    </div>
                                    <div class="btn-group btn-group-sm mt-2 mt-sm-0">
                                        <button type="button" class="btn btn-outline-primary" id="btnSelectAllParams">
                                            <i class="fas fa-check-double mr-1"></i> Select All
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary" id="btnClearAllParams">
                                            <i class="fas fa-times mr-1"></i> Clear All
                                        </button>
                                    </div>
                                </div>

                                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-2" id="paramSelectorCards">
                                    <!-- Speed Card -->
                                    <div class="col mb-2">
                                        <label class="param-card d-flex align-items-center p-3 rounded border h-100 cursor-pointer active" for="param_speed">
                                            <div class="custom-control custom-checkbox mr-3">
                                                <input type="checkbox" class="custom-control-input standard-param-checkbox" id="param_speed" name="selected_parameters[]" value="speed" data-param="speed" checked>
                                                <span class="custom-control-label"></span>
                                            </div>
                                            <div class="param-card-content flex-grow-1">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <span class="font-weight-bold text-dark param-title"><i class="fas fa-tachometer-alt text-warning mr-1"></i> Speed</span>
                                                    <span class="badge badge-warning">r/min</span>
                                                </div>
                                                <small class="text-muted d-block mt-1">RPM calibration tests</small>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Time Card -->
                                    <div class="col mb-2">
                                        <label class="param-card d-flex align-items-center p-3 rounded border h-100 cursor-pointer active" for="param_time">
                                            <div class="custom-control custom-checkbox mr-3">
                                                <input type="checkbox" class="custom-control-input standard-param-checkbox" id="param_time" name="selected_parameters[]" value="time" data-param="time" checked>
                                                <span class="custom-control-label"></span>
                                            </div>
                                            <div class="param-card-content flex-grow-1">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <span class="font-weight-bold text-dark param-title"><i class="fas fa-clock text-info mr-1"></i> Time</span>
                                                    <span class="badge badge-info">Duration</span>
                                                </div>
                                                <small class="text-muted d-block mt-1">Time duration tests</small>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Length / Dimension Card -->
                                    <div class="col mb-2">
                                        <label class="param-card d-flex align-items-center p-3 rounded border h-100 cursor-pointer active" for="param_dimension">
                                            <div class="custom-control custom-checkbox mr-3">
                                                <input type="checkbox" class="custom-control-input standard-param-checkbox" id="param_dimension" name="selected_parameters[]" value="dimension" data-param="dimension" checked>
                                                <span class="custom-control-label"></span>
                                            </div>
                                            <div class="param-card-content flex-grow-1">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <span class="font-weight-bold text-dark param-title"><i class="fas fa-ruler-combined text-primary mr-1"></i> Length</span>
                                                    <span class="badge badge-primary">mm</span>
                                                </div>
                                                <small class="text-muted d-block mt-1">Dimension & length tests</small>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Temperature Card -->
                                    <div class="col mb-2">
                                        <label class="param-card d-flex align-items-center p-3 rounded border h-100 cursor-pointer active" for="param_temperature">
                                            <div class="custom-control custom-checkbox mr-3">
                                                <input type="checkbox" class="custom-control-input standard-param-checkbox" id="param_temperature" name="selected_parameters[]" value="temperature" data-param="temperature" checked>
                                                <span class="custom-control-label"></span>
                                            </div>
                                            <div class="param-card-content flex-grow-1">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <span class="font-weight-bold text-dark param-title"><i class="fas fa-thermometer-half text-danger mr-1"></i> Temperature</span>
                                                    <span class="badge badge-danger">°C</span>
                                                </div>
                                                <small class="text-muted d-block mt-1">Thermal calibration tests</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                    <div class="text-muted small">
                                        <span id="selectedParamsSummary"><i class="fas fa-check-circle text-success mr-1"></i> <strong>4</strong> parameters selected (Speed, Time, Length, Temperature)</span>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- Reference Standard Section -->
                            <h6 class="mb-3"><i class="fas fa-book"></i> Reference Standards</h6>

                            <!-- Reference Standard 1 -->
                            <div class="row reference-row" data-row="1">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Reference Standard 1</label>
                                        <select name="reference_standard_1" id="reference_standard_1" class="form-control reference-select">
                                            <option value="">Select Reference Standard</option>
                                            @foreach($references ?? [] as $ref)
                                                <option value="{{ $ref->id }}"
                                                        data-work-instruction="{{ $ref->work_instruction_number }}"
                                                        data-ref-standard="{{ $ref->reference_standard }}">
                                                    {{ $ref->reference_standard }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Work Instruction Number 1</label>
                                        <input type="text" name="work_instruction_no_1" id="work_instruction_no_1" class="form-control work-instruction-input" readonly placeholder="Auto-populated">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-sm btn-success add-reference" title="Add another reference standard">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger remove-reference" title="Remove this reference standard" style="display:none;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="row reference-row" data-row="2" style="display:none;">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Reference Standard 2</label>
                                        <select name="reference_standard_2" id="reference_standard_2" class="form-control reference-select">
                                            <option value="">Select Reference Standard</option>
                                            @foreach($references ?? [] as $ref)
                                                <option value="{{ $ref->id }}"
                                                        data-work-instruction="{{ $ref->work_instruction_number }}"
                                                        data-ref-standard="{{ $ref->reference_standard }}">
                                                    {{ $ref->reference_standard }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Work Instruction Number 2</label>
                                        <input type="text" name="work_instruction_no_2" id="work_instruction_no_2" class="form-control work-instruction-input" readonly placeholder="Auto-populated">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-sm btn-success add-reference" title="Add another reference standard">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger remove-reference" title="Remove this reference standard">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="row reference-row" data-row="3" style="display:none;">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Reference Standard 3</label>
                                        <select name="reference_standard_3" id="reference_standard_3" class="form-control reference-select">
                                            <option value="">Select Reference Standard</option>
                                            @foreach($references ?? [] as $ref)
                                                <option value="{{ $ref->id }}"
                                                        data-work-instruction="{{ $ref->work_instruction_number }}"
                                                        data-ref-standard="{{ $ref->reference_standard }}">
                                                    {{ $ref->reference_standard }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Work Instruction Number 3</label>
                                        <input type="text" name="work_instruction_no_3" id="work_instruction_no_3" class="form-control work-instruction-input" readonly placeholder="Auto-populated">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-sm btn-success add-reference" title="Add another reference standard" style="display:none;">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger remove-reference" title="Remove this reference standard">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Environmental Details -->
                            <div class="row">
                                <div class="col-md-12">
                                    <h6 class="mt-3 mb-2"><i class="fas fa-thermometer-half"></i> Environmental Details</h6>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Temperature (°C)</label>
                                        <input type="number" step="0.1" name="ambient_temperature" id="ambient_temperature" class="form-control" value="27.8">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Relative Humidity (%)</label>
                                        <input type="number" step="0.1" name="ambient_humidity" id="ambient_humidity" class="form-control" value="63.4">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- CALIBRATION RESULTS - Based on Excel Data -->
                    <!-- ============================================ -->
                    <div class="section-card">
                        <div class="section-header">
                            <i class="fas fa-chart-bar"></i> Calibration Results
                        </div>
                        <div class="card-body">
                            <!-- A) Time -->
                            <div class="calibration-section" id="calibrationSection_Time" data-param-section="Time" style="display:none;">
                                <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                                    <h5 class="mb-0 font-weight-bold text-dark"><i class="fas fa-clock text-primary mr-1"></i> A) Time Calibration :</h5>
                                    <span class="text-muted small"><i class="fas fa-info-circle mr-1"></i> 3 readings per Calibration Point feed into Time Standard uncertainty budget</span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered result-table" id="timeTable">
                                        <thead class="thead-light">
                                        <tr>
                                            <th style="width:14%;">Parameter / Point</th>
                                            <th style="width:8%;">Reading</th>
                                            <th style="width:20%;">Specified Reading<br><small class="text-muted">Hrs:min (e.g. 00:30)</small></th>
                                            <th style="width:24%;">Observed Reading<br><small class="text-muted">hr:min:sec:sec/1000</small></th>
                                            <th style="width:18%;">Error<br><small class="text-muted">hr:min:sec:sec/1000</small></th>
                                            <th style="width:12%;">Uncertainty(±)<br><small class="text-muted">in sec</small></th>
                                            <th style="width:4%;">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody id="timeTableBody">
                                        <!-- Calibration Point 1 (Reading 1) -->
                                        <tr class="time-point-row time-point-1" data-point="1" data-sub="1">
                                            <td rowspan="3" class="align-middle font-weight-bold text-center bg-light point-header-cell">
                                                <input type="text" name="time_point_label_1" class="form-control form-control-sm text-center font-weight-bold time-point-label" value="Reading 1">
                                            </td>
                                            <td class="text-center font-weight-bold">1</td>
                                            <td><input type="text" name="time_specified_1_1" class="form-control time-specified" value="00:32" placeholder="00:32"></td>
                                            <td><input type="text" name="time_observed_1_1" class="form-control time-observed" value="00:30:00.475" placeholder="00:30:00.475"></td>
                                            <td><input type="text" name="time_error_1_1" class="form-control time-error" value="00:00:00.475" readonly></td>
                                            <td rowspan="3" class="align-middle text-center bg-light">
                                                <input type="number" step="0.01" name="time_unc_1" class="form-control font-weight-bold text-primary time-uncertainty" value="102.50" readonly>
                                            </td>
                                            <td rowspan="3" class="align-middle text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-time-point" title="Remove Point" style="display:none;">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr class="time-point-row time-point-1" data-point="1" data-sub="2">
                                            <td class="text-center font-weight-bold">2</td>
                                            <td><input type="text" name="time_specified_1_2" class="form-control time-specified" value="00:31" placeholder="00:31"></td>
                                            <td><input type="text" name="time_observed_1_2" class="form-control time-observed" value="00:31:00.475" placeholder="00:31:00.475"></td>
                                            <td><input type="text" name="time_error_1_2" class="form-control time-error" value="00:00:00.475" readonly></td>
                                        </tr>
                                        <tr class="time-point-row time-point-1" data-point="1" data-sub="3">
                                            <td class="text-center font-weight-bold">3</td>
                                            <td><input type="text" name="time_specified_1_3" class="form-control time-specified" value="00:32" placeholder="00:32"></td>
                                            <td><input type="text" name="time_observed_1_3" class="form-control time-observed" value="00:32:00.475" placeholder="00:32:00.475"></td>
                                            <td><input type="text" name="time_error_1_3" class="form-control time-error" value="00:00:00.475" readonly></td>
                                        </tr>

                                        <!-- Calibration Point 2 (Reading 2) -->
                                        <tr class="time-point-row time-point-2" data-point="2" data-sub="1">
                                            <td rowspan="3" class="align-middle font-weight-bold text-center bg-light point-header-cell">
                                                <input type="text" name="time_point_label_2" class="form-control form-control-sm text-center font-weight-bold time-point-label" value="Reading 2">
                                            </td>
                                            <td class="text-center font-weight-bold">1</td>
                                            <td><input type="text" name="time_specified_2_1" class="form-control time-specified" value="00:40"></td>
                                            <td><input type="text" name="time_observed_2_1" class="form-control time-observed" value="00:40:00.954"></td>
                                            <td><input type="text" name="time_error_2_1" class="form-control time-error" value="00:00:00.954" readonly></td>
                                            <td rowspan="3" class="align-middle text-center bg-light">
                                                <input type="number" step="0.01" name="time_unc_2" class="form-control font-weight-bold text-primary time-uncertainty" value="171.70" readonly>
                                            </td>
                                            <td rowspan="3" class="align-middle text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-time-point" title="Remove Point">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr class="time-point-row time-point-2" data-point="2" data-sub="2">
                                            <td class="text-center font-weight-bold">2</td>
                                            <td><input type="text" name="time_specified_2_2" class="form-control time-specified" value="00:41"></td>
                                            <td><input type="text" name="time_observed_2_2" class="form-control time-observed" value="00:40:01.954"></td>
                                            <td><input type="text" name="time_error_2_2" class="form-control time-error" value="00:00:00.954" readonly></td>
                                        </tr>
                                        <tr class="time-point-row time-point-2" data-point="2" data-sub="3">
                                            <td class="text-center font-weight-bold">3</td>
                                            <td><input type="text" name="time_specified_2_3" class="form-control time-specified" value="00:42"></td>
                                            <td><input type="text" name="time_observed_2_3" class="form-control time-observed" value="00:43:00.954"></td>
                                            <td><input type="text" name="time_error_2_3" class="form-control time-error" value="00:00:00.954" readonly></td>
                                        </tr>

                                        <!-- Calibration Point 3 (Reading 3) -->
                                        <tr class="time-point-row time-point-3" data-point="3" data-sub="1">
                                            <td rowspan="3" class="align-middle font-weight-bold text-center bg-light point-header-cell">
                                                <input type="text" name="time_point_label_3" class="form-control form-control-sm text-center font-weight-bold time-point-label" value="Reading 3">
                                            </td>
                                            <td class="text-center font-weight-bold">1</td>
                                            <td><input type="text" name="time_specified_3_1" class="form-control time-specified" value="00:45"></td>
                                            <td><input type="text" name="time_observed_3_1" class="form-control time-observed" value="00:45:0.074"></td>
                                            <td><input type="text" name="time_error_3_1" class="form-control time-error" value="00:00:00.074" readonly></td>
                                            <td rowspan="3" class="align-middle text-center bg-light">
                                                <input type="number" step="0.01" name="time_unc_3" class="form-control font-weight-bold text-primary time-uncertainty" value="290.40" readonly>
                                            </td>
                                            <td rowspan="3" class="align-middle text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-time-point" title="Remove Point">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr class="time-point-row time-point-3" data-point="3" data-sub="2">
                                            <td class="text-center font-weight-bold">2</td>
                                            <td><input type="text" name="time_specified_3_2" class="form-control time-specified" value="00:46"></td>
                                            <td><input type="text" name="time_observed_3_2" class="form-control time-observed" value="00:50:0.074"></td>
                                            <td><input type="text" name="time_error_3_2" class="form-control time-error" value="00:00:00.074" readonly></td>
                                        </tr>
                                        <tr class="time-point-row time-point-3" data-point="3" data-sub="3">
                                            <td class="text-center font-weight-bold">3</td>
                                            <td><input type="text" name="time_specified_3_3" class="form-control time-specified" value="00:48"></td>
                                            <td><input type="text" name="time_observed_3_3" class="form-control time-observed" value="00:45:0.074"></td>
                                            <td><input type="text" name="time_error_3_3" class="form-control time-error" value="00:00:00.074" readonly></td>
                                        </tr>

                                        <!-- Calibration Point 4 (Reading 4) -->
                                        <tr class="time-point-row time-point-4" data-point="4" data-sub="1">
                                            <td rowspan="3" class="align-middle font-weight-bold text-center bg-light point-header-cell">
                                                <input type="text" name="time_point_label_4" class="form-control form-control-sm text-center font-weight-bold time-point-label" value="Reading 4">
                                            </td>
                                            <td class="text-center font-weight-bold">1</td>
                                            <td><input type="text" name="time_specified_4_1" class="form-control time-specified" value="01:00"></td>
                                            <td><input type="text" name="time_observed_4_1" class="form-control time-observed" value="01:00:00.984"></td>
                                            <td><input type="text" name="time_error_4_1" class="form-control time-error" value="00:00:0.984" readonly></td>
                                            <td rowspan="3" class="align-middle text-center bg-light">
                                                <input type="number" step="0.01" name="time_unc_4" class="form-control font-weight-bold text-primary time-uncertainty" value="1.50" readonly>
                                            </td>
                                            <td rowspan="3" class="align-middle text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-time-point" title="Remove Point">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr class="time-point-row time-point-4" data-point="4" data-sub="2">
                                            <td class="text-center font-weight-bold">2</td>
                                            <td><input type="text" name="time_specified_4_2" class="form-control time-specified" value="01:10"></td>
                                            <td><input type="text" name="time_observed_4_2" class="form-control time-observed" value="01:00:00.900"></td>
                                            <td><input type="text" name="time_error_4_2" class="form-control time-error" value="00:00:0.984" readonly></td>
                                        </tr>
                                        <tr class="time-point-row time-point-4" data-point="4" data-sub="3">
                                            <td class="text-center font-weight-bold">3</td>
                                            <td><input type="text" name="time_specified_4_3" class="form-control time-specified" value="01:01"></td>
                                            <td><input type="text" name="time_observed_4_3" class="form-control time-observed" value="01:01:00.984"></td>
                                            <td><input type="text" name="time_error_4_3" class="form-control time-error" value="00:00:0.984" readonly></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center btn-add-time mt-2">
                                    <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addTimePoint">
                                        <i class="fas fa-plus mr-1"></i> Add Calibration Point (3 Readings - Max 8)
                                    </button>
                                </div>

                                <!-- Time Standard Uncertainty Budget Section (Excel Time Tab Rows 28-49) -->
                                <div class="mt-3 p-3 bg-white border rounded shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="font-weight-bold text-primary mb-0">
                                            <i class="fas fa-calculator mr-1"></i> Time Standard: Uncertainty Calculation & Calibration Results (Time Tab Rows 28–49)
                                        </h6>
                                        <span class="badge badge-primary">Excel Formula Engine Live</span>
                                    </div>

                                    <!-- Live Converted Readings Matrix (Time Tab Rows 28-35 in seconds) -->
                                    <div class="mb-3 p-2 bg-light border rounded">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong class="text-dark small">
                                                <i class="fas fa-table mr-1 text-primary"></i> Calibration Readings in Seconds (Time Tab Rows 28–35):
                                            </strong>
                                            <span class="text-muted" style="font-size: 11px;"><i class="fas fa-arrow-right mr-1 text-success"></i>Certificate rows convert to seconds & feed rows 31–33 for calculation</span>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm text-center small mb-0 bg-white" id="timeConvertedReadingsTable">
                                                <thead class="bg-light" style="font-size: 11px;">
                                                    <tr id="timeConvertedReadingsHeaderRow1">
                                                        <th rowspan="2" class="align-middle bg-light" style="width:120px;">Reading #</th>
                                                        <!-- Dynamic point header columns: Point 1, Point 2, ... -->
                                                    </tr>
                                                    <tr id="timeConvertedReadingsHeaderRow2">
                                                        <!-- Dynamic Sub-headers: Observed (sec), Specified (sec) per point -->
                                                    </tr>
                                                </thead>
                                                <tbody id="timeConvertedReadingsBody">
                                                    <!-- Reading No. 1 (Row 31) -->
                                                    <!-- Reading No. 2 (Row 32) -->
                                                    <!-- Reading No. 3 (Row 33) -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Live Uncertainty Calculation Table (Time Tab Rows 40-49) -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm text-center small mb-0" id="timeStandardBudgetTable">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th rowspan="2" class="align-middle bg-light">Point</th>
                                                    <th colspan="4" class="bg-info text-white">Standard / Observed / Measured (sec)</th>
                                                    <th class="bg-secondary text-white">UUC / Spec (sec)</th>
                                                    <th colspan="12" class="bg-dark text-white">Uncertainty Budget Breakdown</th>
                                                </tr>
                                                <tr class="bg-light font-weight-bold" style="font-size:11px;">
                                                    <th>Mean Obs (B)</th>
                                                    <th>Uncertainty (C)</th>
                                                    <th>Correction (D)</th>
                                                    <th>True Value (E)</th>
                                                    <th>Mean Spec (F)</th>
                                                    <th>Type A Std (G)</th>
                                                    <th>HRT B F (H)</th>
                                                    <th>Std Cert (I)</th>
                                                    <th>Std Drift (J)</th>
                                                    <th>UUC Res (K)</th>
                                                    <th>HRT Std (L)</th>
                                                    <th>Std Acc (M)</th>
                                                    <th>Comb Unc (N)</th>
                                                    <th>Veff (O)</th>
                                                    <th>k (P)</th>
                                                    <th class="text-primary font-weight-bold">Expanded Unc (Q)</th>
                                                    <th>Error UUC (R)</th>
                                                </tr>
                                            </thead>
                                            <tbody id="timeStandardBudgetTableBody">
                                                <!-- Live generated rows per point -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- B) Speed -->
                            <div class="calibration-section" id="calibrationSection_Speed" data-param-section="Speed" style="display:none;">
                                <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                                    <h5 class="mb-0 font-weight-bold text-dark"><i class="fas fa-tachometer-alt text-teal mr-1"></i> B) Speed Calibration (r/min) :</h5>
                                    <span class="text-muted small"><i class="fas fa-info-circle mr-1"></i> 3 observed readings calculate True Value, Error & ISO Uncertainty</span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered result-table" id="speedTable">
                                        <thead class="thead-light">
                                        <tr>
                                            <th style="width:5%;">#</th>
                                            <th style="width:15%;">Specified (r/min)</th>
                                            <th style="width:14%;">Observed R1</th>
                                            <th style="width:14%;">Observed R2</th>
                                            <th style="width:14%;">Observed R3</th>
                                            <th style="width:14%;">True Value (r/min)</th>
                                            <th style="width:12%;">Error (r/min)</th>
                                            <th style="width:12%;">Uncertainty(±)</th>
                                            <th style="width:4%;">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody id="speedTableBody">
                                        <!-- Speed Point 1 -->
                                        <tr class="speed-row" data-row="1">
                                            <td class="text-center font-weight-bold">1</td>
                                            <td><input type="number" step="0.01" name="speed_specified_1" class="form-control speed-specified" value="40" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="speed_observed_1_1" class="form-control speed-observed speed-r1" value="40.1" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="speed_observed_1_2" class="form-control speed-observed speed-r2" value="40.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="speed_observed_1_3" class="form-control speed-observed speed-r3" value="40.1" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="speed_true_1" class="form-control speed-true bg-light" value="39.97" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="speed_error_1" class="form-control speed-error bg-light" value="0.03" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="speed_unc_1" class="form-control speed-uncertainty bg-light text-teal font-weight-bold" value="0.27" readonly style="width:100%;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-speed-row" title="Remove this row" style="display:none;">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                     </table>
                                 </div>
                                 <div class="text-center btn-add-speed mt-2">
                                     <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addSpeedRow">
                                         <i class="fas fa-plus mr-1"></i> Add Speed Calibration Point (Max 8)
                                     </button>
                                 </div>

                                 <!-- Speed Standard Uncertainty Budget Table (Excel Speed Tab) -->
                                 <div class="mt-3 p-3 bg-white border rounded shadow-sm">
                                     <div class="d-flex justify-content-between align-items-center mb-2">
                                         <h6 class="font-weight-bold text-teal mb-0">
                                             <i class="fas fa-calculator mr-1"></i> Speed Standard: Uncertainty Calculation & Calibration Results (Speed Tab)
                                         </h6>
                                         <span class="badge badge-info">Speed ISO Budget Live</span>
                                     </div>
                                     <div class="table-responsive">
                                         <table class="table table-bordered table-sm text-center small mb-0" id="speedStandardBudgetTable">
                                             <thead class="thead-light">
                                                 <tr class="bg-light font-weight-bold" style="font-size:11px;">
                                                     <th>Point</th>
                                                     <th>Mean Obs (B)</th>
                                                     <th>Specified (F)</th>
                                                     <th>Uncertainty (C)</th>
                                                     <th>Correction (D)</th>
                                                     <th>True Value (E)</th>
                                                     <th>Type A (G)</th>
                                                     <th>Std Cert (I)</th>
                                                     <th>Std Drift (J)</th>
                                                     <th>Resolution (K)</th>
                                                     <th>Accuracy (L)</th>
                                                     <th>Comb. Unc (M)</th>
                                                     <th>Veff (N)</th>
                                                     <th>k (O)</th>
                                                     <th class="text-teal font-weight-bold">Expanded Unc (P)</th>
                                                     <th>Error UUC</th>
                                                 </tr>
                                             </thead>
                                             <tbody id="speedStandardBudgetTableBody">
                                                 <!-- Live generated rows per point -->
                                             </tbody>
                                         </table>
                                     </div>
                                 </div>
                             </div>

                            <!-- C) Temperature - Always visible -->
                            <div class="calibration-section" id="calibrationSection_Temperature" data-param-section="Temperature" style="display:block;">
                                <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
                                    <h5 class="mb-0 font-weight-bold text-dark"><i class="fas fa-temperature-high text-danger mr-1"></i> C) Temperature Calibration (°C) :</h5>
                                    <span class="text-muted small"><i class="fas fa-info-circle mr-1"></i> 3 observed readings feed into RTD Temperature Standard</span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered result-table" id="temperatureTable">
                                        <thead class="thead-light">
                                        <tr>
                                            <th style="width:5%;">#</th>
                                            <th style="width:15%;">Set Temp (°C)</th>
                                            <th style="width:14%;">Observed R1 (°C)</th>
                                            <th style="width:14%;">Observed R2 (°C)</th>
                                            <th style="width:14%;">Observed R3 (°C)</th>
                                            <th style="width:14%;">Standard Temp (°C)</th>
                                            <th style="width:12%;">Error (°C)</th>
                                            <th style="width:10%;">Uncertainty(±)</th>
                                            <th style="width:4%;">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody id="temperatureTableBody">
                                        <!-- Temp Point 1 (40°C) -->
                                        <tr class="temperature-row" data-row="1">
                                            <td class="text-center font-weight-bold">1</td>
                                            <td><input type="number" step="0.1" name="temp_specified_1" class="form-control temp-specified" value="40.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_1_1" class="form-control temp-observed temp-r1" value="40.1" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_1_2" class="form-control temp-observed temp-r2" value="40.2" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_1_3" class="form-control temp-observed temp-r3" value="40.3" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_true_1" class="form-control temp-true bg-light" value="39.81" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_error_1" class="form-control temp-error bg-light" value="0.19" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_unc_1" class="form-control temp-uncertainty bg-light text-primary font-weight-bold" value="0.23" readonly style="width:100%;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-temperature-row" title="Remove this row" style="display:none;">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Temp Point 2 (50°C) -->
                                        <tr class="temperature-row" data-row="2">
                                            <td class="text-center font-weight-bold">2</td>
                                            <td><input type="number" step="0.1" name="temp_specified_2" class="form-control temp-specified" value="50.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_2_1" class="form-control temp-observed temp-r1" value="50.1" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_2_2" class="form-control temp-observed temp-r2" value="50.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_2_3" class="form-control temp-observed temp-r3" value="50.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_true_2" class="form-control temp-true bg-light" value="49.65" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_error_2" class="form-control temp-error bg-light" value="0.35" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_unc_2" class="form-control temp-uncertainty bg-light text-primary font-weight-bold" value="0.21" readonly style="width:100%;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-temperature-row" title="Remove this row">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Temp Point 3 (75°C) -->
                                        <tr class="temperature-row" data-row="3">
                                            <td class="text-center font-weight-bold">3</td>
                                            <td><input type="number" step="0.1" name="temp_specified_3" class="form-control temp-specified" value="75.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_3_1" class="form-control temp-observed temp-r1" value="74.8" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_3_2" class="form-control temp-observed temp-r2" value="75.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_3_3" class="form-control temp-observed temp-r3" value="75.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_true_3" class="form-control temp-true bg-light" value="74.35" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_error_3" class="form-control temp-error bg-light" value="0.65" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_unc_3" class="form-control temp-uncertainty bg-light text-primary font-weight-bold" value="0.24" readonly style="width:100%;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-temperature-row" title="Remove this row">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Temp Point 4 (95°C) -->
                                        <tr class="temperature-row" data-row="4">
                                            <td class="text-center font-weight-bold">4</td>
                                            <td><input type="number" step="0.1" name="temp_specified_4" class="form-control temp-specified" value="95.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_4_1" class="form-control temp-observed temp-r1" value="95.2" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_4_2" class="form-control temp-observed temp-r2" value="95.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_4_3" class="form-control temp-observed temp-r3" value="95.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_true_4" class="form-control temp-true bg-light" value="94.34" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_error_4" class="form-control temp-error bg-light" value="-0.66" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_unc_4" class="form-control temp-uncertainty bg-light text-primary font-weight-bold" value="0.24" readonly style="width:100%;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-temperature-row" title="Remove this row">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Temp Point 5 (100°C) -->
                                        <tr class="temperature-row" data-row="5">
                                            <td class="text-center font-weight-bold">5</td>
                                            <td><input type="number" step="0.1" name="temp_specified_5" class="form-control temp-specified" value="100.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_5_1" class="form-control temp-observed temp-r1" value="100.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_5_2" class="form-control temp-observed temp-r2" value="99.7" style="width:100%;"></td>
                                            <td><input type="number" step="0.1" name="temp_observed_5_3" class="form-control temp-observed temp-r3" value="100.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_true_5" class="form-control temp-true bg-light" value="99.17" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_error_5" class="form-control temp-error bg-light" value="-0.83" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="temp_unc_5" class="form-control temp-uncertainty bg-light text-primary font-weight-bold" value="0.31" readonly style="width:100%;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-temperature-row" title="Remove this row">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center btn-add-temperature mt-2">
                                    <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addTemperatureRow">
                                        <i class="fas fa-plus mr-1"></i> Add Temperature Calibration Point (Max 8)
                                    </button>
                                </div>

                                <!-- Temperature Standard Uncertainty Budget Table (Excel Temp Tab) -->
                                <div class="mt-3 p-3 bg-white border rounded shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="font-weight-bold text-danger mb-0">
                                            <i class="fas fa-calculator mr-1"></i> Temperature Standard: Uncertainty Calculation & Calibration Results (Temp Tab)
                                        </h6>
                                        <span class="badge badge-danger">RTD Standard Budget</span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm text-center small mb-0" id="temperatureStandardBudgetTable">
                                            <thead class="thead-light">
                                                <tr class="bg-light font-weight-bold" style="font-size:11px;">
                                                    <th>Point</th>
                                                    <th>Mean Obs (B)</th>
                                                    <th>Specified (F)</th>
                                                    <th>Correction (D)</th>
                                                    <th>Std Temp (E)</th>
                                                    <th>Type A (G)</th>
                                                    <th>Std Cert (I)</th>
                                                    <th>Std Drift (J)</th>
                                                    <th>UUC Res (K)</th>
                                                    <th>Std Res (L)</th>
                                                    <th>Homogeneity (M)</th>
                                                    <th>Stability (N)</th>
                                                    <th>Comb. Unc (O)</th>
                                                    <th>Veff (P)</th>
                                                    <th>k (Q)</th>
                                                    <th class="text-primary font-weight-bold">Expanded Unc (R)</th>
                                                    <th>Error UUC</th>
                                                </tr>
                                            </thead>
                                            <tbody id="temperatureStandardBudgetTableBody">
                                                <!-- Live generated rows per point -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- D) Dimension -->
                            <div class="calibration-section" id="calibrationSection_Dimension" data-param-section="Dimension" style="display:none;">
                                <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
                                    <h5 class="mb-0 font-weight-bold text-dark"><i class="fas fa-ruler-combined text-primary mr-1"></i> D) Dimension / Length Calibration (mm) :</h5>
                                    <span class="text-muted small"><i class="fas fa-info-circle mr-1"></i> 3 observed caliper readings calculate True Value & Uncertainty</span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered result-table" id="dimensionTable">
                                        <thead class="thead-light">
                                        <tr>
                                            <th style="width:4%;">#</th>
                                            <th style="width:18%;">Parameter</th>
                                            <th style="width:18%;">Specified (mm)</th>
                                            <th style="width:10%;">Observed R1</th>
                                            <th style="width:10%;">Observed R2</th>
                                            <th style="width:10%;">Observed R3</th>
                                            <th style="width:10%;">True Value (mm)</th>
                                            <th style="width:8%;">Error (mm)</th>
                                            <th style="width:8%;">Uncertainty(±)</th>
                                            <th style="width:4%;">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody id="dimensionTableBody">
                                        <!-- Row 1 - Canister Diameter(ISO) -->
                                        <tr class="dimension-row" data-row="1">
                                            <td class="text-center font-weight-bold">1</td>
                                            <td class="param-label">
                                                <select name="dim_param_1" class="form-control dimension-param-select" style="width:100%;" onchange="toggleDimensionParamInput(this)">
                                                    <option value="Canister Diameter(ISO)" selected>Canister Diameter(ISO)</option>
                                                    <option value="Canister Height(ISO)">Canister Height(ISO)</option>
                                                    <option value="Canister Diameter(AATCC)">Canister Diameter(AATCC)</option>
                                                    <option value="Canister Height(AATCC)">Canister Height(AATCC)</option>
                                                    <option value="Steel Ball Dia">Steel Ball Dia</option>
                                                    <option value="__custom__">+ Add Custom...</option>
                                                </select>
                                                <input type="text" name="dim_param_custom_1" class="form-control dimension-param-custom" placeholder="Enter custom parameter" style="width:100%; display:none; margin-top:5px;" oninput="updateDimensionParamFromCustom(this)">
                                            </td>
                                            <td>
                                                <div class="input-group-inline">
                                                    <input type="number" step="0.01" name="dim_specified_1" class="form-control spec-input dimension-specified" value="75" placeholder="Spec">
                                                    <span class="plus-minus">±</span>
                                                    <input type="number" step="0.01" name="dim_tolerance_1" class="form-control tolerance-input dimension-tolerance" value="5" placeholder="Tol">
                                                </div>
                                            </td>
                                            <td><input type="number" step="0.01" name="dim_observed_1_1" class="form-control dimension-observed dim-r1" value="75.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_observed_1_2" class="form-control dimension-observed dim-r2" value="75.01" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_observed_1_3" class="form-control dimension-observed dim-r3" value="75.0" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_true_1" class="form-control dimension-true bg-light" value="74.97" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_error_1" class="form-control dimension-error bg-light" value="0.03" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_unc_1" class="form-control dimension-uncertainty bg-light text-primary font-weight-bold" value="0.02" readonly style="width:100%;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-dimension-row" title="Remove this row" style="display:none;">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Row 2 - Canister Height(ISO) -->
                                        <tr class="dimension-row" data-row="2">
                                            <td class="text-center font-weight-bold">2</td>
                                            <td class="param-label">
                                                <select name="dim_param_2" class="form-control dimension-param-select" style="width:100%;" onchange="toggleDimensionParamInput(this)">
                                                    <option value="Canister Diameter(ISO)">Canister Diameter(ISO)</option>
                                                    <option value="Canister Height(ISO)" selected>Canister Height(ISO)</option>
                                                    <option value="Canister Diameter(AATCC)">Canister Diameter(AATCC)</option>
                                                    <option value="Canister Height(AATCC)">Canister Height(AATCC)</option>
                                                    <option value="Steel Ball Dia">Steel Ball Dia</option>
                                                    <option value="__custom__">+ Add Custom...</option>
                                                </select>
                                                <input type="text" name="dim_param_custom_2" class="form-control dimension-param-custom" placeholder="Enter custom parameter" style="width:100%; display:none; margin-top:5px;" oninput="updateDimensionParamFromCustom(this)">
                                            </td>
                                            <td>
                                                <div class="input-group-inline">
                                                    <input type="number" step="0.01" name="dim_specified_2" class="form-control spec-input dimension-specified" value="125" placeholder="Spec">
                                                    <span class="plus-minus">±</span>
                                                    <input type="number" step="0.01" name="dim_tolerance_2" class="form-control tolerance-input dimension-tolerance" value="5" placeholder="Tol">
                                                </div>
                                            </td>
                                            <td><input type="number" step="0.01" name="dim_observed_2_1" class="form-control dimension-observed dim-r1" value="125.2" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_observed_2_2" class="form-control dimension-observed dim-r2" value="125.1" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_observed_2_3" class="form-control dimension-observed dim-r3" value="125.1" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_true_2" class="form-control dimension-true bg-light" value="125.10" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_error_2" class="form-control dimension-error bg-light" value="-0.10" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_unc_2" class="form-control dimension-uncertainty bg-light text-primary font-weight-bold" value="0.10" readonly style="width:100%;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-dimension-row" title="Remove this row">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Row 3 - Canister Diameter(AATCC) -->
                                        <tr class="dimension-row" data-row="3">
                                            <td class="text-center font-weight-bold">3</td>
                                            <td class="param-label">
                                                <select name="dim_param_3" class="form-control dimension-param-select" style="width:100%;" onchange="toggleDimensionParamInput(this)">
                                                    <option value="Canister Diameter(ISO)">Canister Diameter(ISO)</option>
                                                    <option value="Canister Height(ISO)">Canister Height(ISO)</option>
                                                    <option value="Canister Diameter(AATCC)" selected>Canister Diameter(AATCC)</option>
                                                    <option value="Canister Height(AATCC)">Canister Height(AATCC)</option>
                                                    <option value="Steel Ball Dia">Steel Ball Dia</option>
                                                    <option value="__custom__">+ Add Custom...</option>
                                                </select>
                                                <input type="text" name="dim_param_custom_3" class="form-control dimension-param-custom" placeholder="Enter custom parameter" style="width:100%; display:none; margin-top:5px;" oninput="updateDimensionParamFromCustom(this)">
                                            </td>
                                            <td>
                                                <div class="input-group-inline">
                                                    <input type="number" step="0.01" name="dim_specified_3" class="form-control spec-input dimension-specified" value="90" placeholder="Spec">
                                                    <span class="plus-minus">±</span>
                                                    <input type="number" step="0.01" name="dim_tolerance_3" class="form-control tolerance-input dimension-tolerance" value="10" placeholder="Tol">
                                                </div>
                                            </td>
                                            <td><input type="number" step="0.01" name="dim_observed_3_1" class="form-control dimension-observed dim-r1" value="90.1" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_observed_3_2" class="form-control dimension-observed dim-r2" value="90.1" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_observed_3_3" class="form-control dimension-observed dim-r3" value="90.1" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_true_3" class="form-control dimension-true bg-light" value="90.10" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_error_3" class="form-control dimension-error bg-light" value="-0.10" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_unc_3" class="form-control dimension-uncertainty bg-light text-primary font-weight-bold" value="0.10" readonly style="width:100%;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-dimension-row" title="Remove this row">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Row 4 - Canister Height(AATCC) -->
                                        <tr class="dimension-row" data-row="4">
                                            <td class="text-center font-weight-bold">4</td>
                                            <td class="param-label">
                                                <select name="dim_param_4" class="form-control dimension-param-select" style="width:100%;" onchange="toggleDimensionParamInput(this)">
                                                    <option value="Canister Diameter(ISO)">Canister Diameter(ISO)</option>
                                                    <option value="Canister Height(ISO)">Canister Height(ISO)</option>
                                                    <option value="Canister Diameter(AATCC)">Canister Diameter(AATCC)</option>
                                                    <option value="Canister Height(AATCC)" selected>Canister Height(AATCC)</option>
                                                    <option value="Steel Ball Dia">Steel Ball Dia</option>
                                                    <option value="__custom__">+ Add Custom...</option>
                                                </select>
                                                <input type="text" name="dim_param_custom_4" class="form-control dimension-param-custom" placeholder="Enter custom parameter" style="width:100%; display:none; margin-top:5px;" oninput="updateDimensionParamFromCustom(this)">
                                            </td>
                                            <td>
                                                <div class="input-group-inline">
                                                    <input type="number" step="0.01" name="dim_specified_4" class="form-control spec-input dimension-specified" value="200" placeholder="Spec">
                                                    <span class="plus-minus">±</span>
                                                    <input type="number" step="0.01" name="dim_tolerance_4" class="form-control tolerance-input dimension-tolerance" value="10" placeholder="Tol">
                                                </div>
                                            </td>
                                            <td><input type="number" step="0.01" name="dim_observed_4_1" class="form-control dimension-observed dim-r1" value="200.3" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_observed_4_2" class="form-control dimension-observed dim-r2" value="200.3" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_observed_4_3" class="form-control dimension-observed dim-r3" value="200.4" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_true_4" class="form-control dimension-true bg-light" value="200.30" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_error_4" class="form-control dimension-error bg-light" value="-0.30" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_unc_4" class="form-control dimension-uncertainty bg-light text-primary font-weight-bold" value="0.10" readonly style="width:100%;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-dimension-row" title="Remove this row">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Row 5 - Steel Ball Dia -->
                                        <tr class="dimension-row" data-row="5">
                                            <td class="text-center font-weight-bold">5</td>
                                            <td class="param-label">
                                                <select name="dim_param_5" class="form-control dimension-param-select" style="width:100%;" onchange="toggleDimensionParamInput(this)">
                                                    <option value="Canister Diameter(ISO)">Canister Diameter(ISO)</option>
                                                    <option value="Canister Height(ISO)">Canister Height(ISO)</option>
                                                    <option value="Canister Diameter(AATCC)">Canister Diameter(AATCC)</option>
                                                    <option value="Canister Height(AATCC)">Canister Height(AATCC)</option>
                                                    <option value="Steel Ball Dia" selected>Steel Ball Dia</option>
                                                    <option value="__custom__">+ Add Custom...</option>
                                                </select>
                                                <input type="text" name="dim_param_custom_5" class="form-control dimension-param-custom" placeholder="Enter custom parameter" style="width:100%; display:none; margin-top:5px;" oninput="updateDimensionParamFromCustom(this)">
                                            </td>
                                            <td>
                                                <div class="input-group-inline">
                                                    <input type="number" step="0.01" name="dim_specified_5" class="form-control spec-input dimension-specified" value="6" placeholder="Spec">
                                                    <span class="plus-minus">±</span>
                                                    <input type="number" step="0.01" name="dim_tolerance_5" class="form-control tolerance-input dimension-tolerance" value="0.1" placeholder="Tol">
                                                </div>
                                            </td>
                                            <td><input type="number" step="0.01" name="dim_observed_5_1" class="form-control dimension-observed dim-r1" value="6.06" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_observed_5_2" class="form-control dimension-observed dim-r2" value="6.08" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_observed_5_3" class="form-control dimension-observed dim-r3" value="6.05" style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_true_5" class="form-control dimension-true bg-light" value="6.03" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_error_5" class="form-control dimension-error bg-light" value="-0.03" readonly style="width:100%;"></td>
                                            <td><input type="number" step="0.01" name="dim_unc_5" class="form-control dimension-uncertainty bg-light text-primary font-weight-bold" value="0.03" readonly style="width:100%;"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-dimension-row" title="Remove this row">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center btn-add-dimension mt-2">
                                    <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addDimensionRow">
                                        <i class="fas fa-plus mr-1"></i> Add Dimension Calibration Point (Max 8)
                                    </button>
                                </div>

                                <!-- Length / Dimension Standard Uncertainty Budget Table (Excel Length Tab) -->
                                <div class="mt-3 p-3 bg-white border rounded shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="font-weight-bold text-primary mb-0">
                                            <i class="fas fa-calculator mr-1"></i> Length / Dimension Standard: Uncertainty Calculation & Calibration Results (Length Tab)
                                        </h6>
                                        <span class="badge badge-primary">Caliper Standard Budget</span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm text-center small mb-0" id="dimensionStandardBudgetTable">
                                            <thead class="thead-light">
                                                <tr class="bg-light font-weight-bold" style="font-size:11px;">
                                                    <th>Point</th>
                                                    <th>Parameter</th>
                                                    <th>Mean Obs (B)</th>
                                                    <th>Specified (F)</th>
                                                    <th>Correction (D)</th>
                                                    <th>True Value (E)</th>
                                                    <th>Type A (G)</th>
                                                    <th>Std Cert (I)</th>
                                                    <th>Std Drift (J)</th>
                                                    <th>Human Err (K)</th>
                                                    <th>Std Res (L)</th>
                                                    <th>Temp Drift (M)</th>
                                                    <th>Temp Var (N)</th>
                                                    <th>Comb. Unc (O)</th>
                                                    <th>Veff (P)</th>
                                                    <th>k (Q)</th>
                                                    <th class="text-primary font-weight-bold">Expanded Unc (R)</th>
                                                    <th>Error UUC</th>
                                                </tr>
                                            </thead>
                                            <tbody id="dimensionStandardBudgetTableBody">
                                                <!-- Live generated rows per point -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- E) Volume -->
                            <div class="calibration-section" id="calibrationSection_Volume" data-param-section="Volume" style="display:none;">
                                <h5 class="mt-4">E) Volume* :</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered result-table" id="volumeTable">
                                        <thead>
                                        <tr>
                                            <th style="width:10%;">S.No.</th>
                                            <th style="width:22%;">Parameter</th>
                                            <th style="width:25%;">Specified Reading (ml)</th>
                                            <th style="width:20%;">Observed Reading (ml)</th>
                                            <th style="width:15%;">Error (ml)</th>
                                            <th style="width:10%;">Uncertainty(±)</th>
                                            <th style="width:5%;">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody id="volumeTableBody">
                                        <!-- Row 1 - Canister(ISO) -->
                                        <tr class="volume-row" data-row="1">
                                            <td>1</td>
                                            <td class="param-label">
                                                <div class="volume-param-wrapper">
                                                    <select name="vol_param_1" class="form-control volume-param-select" style="width:100%;" onchange="toggleVolumeParamInput(this)">
                                                        <option value="Canister(ISO)" selected>Canister(ISO)</option>
                                                        <option value="Canister(AATCC)">Canister(AATCC)</option>
                                                        <option value="__custom__">+ Add Custom...</option>
                                                    </select>
                                                    <input type="text" name="vol_param_custom_1" class="form-control volume-param-custom" placeholder="Enter custom parameter" style="width:100%; display:none; margin-top:5px;" oninput="updateVolumeParamFromCustom(this)">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group-inline">
                                                    <input type="number" step="0.01" name="vol_specified_1" class="form-control spec-input volume-specified" value="550" placeholder="Spec">
                                                    <span class="plus-minus">±</span>
                                                    <input type="number" step="0.01" name="vol_tolerance_1" class="form-control tolerance-input volume-tolerance" value="50" placeholder="Tol">
                                                </div>
                                            </td>
                                            <td><input type="number" step="0.01" name="vol_observed_1" class="form-control volume-observed" value="554.06" style="width:100%;"></td>
                                            <td><input type="text" name="vol_error_1" class="form-control volume-error" value="4.06" style="width:100%;" readonly></td>
                                            <td><input type="text" name="vol_unc_1" class="form-control volume-uncertainty" value="--" style="width:100%;" readonly></td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm remove-volume-row" title="Remove this row" style="display:none;">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Row 2 - Canister(AATCC) -->
                                        <tr class="volume-row" data-row="2">
                                            <td>2</td>
                                            <td class="param-label">
                                                <div class="volume-param-wrapper">
                                                    <select name="vol_param_2" class="form-control volume-param-select" style="width:100%;" onchange="toggleVolumeParamInput(this)">
                                                        <option value="Canister(ISO)">Canister(ISO)</option>
                                                        <option value="Canister(AATCC)" selected>Canister(AATCC)</option>
                                                        <option value="__custom__">+ Add Custom...</option>
                                                    </select>
                                                    <input type="text" name="vol_param_custom_2" class="form-control volume-param-custom" placeholder="Enter custom parameter" style="width:100%; display:none; margin-top:5px;" oninput="updateVolumeParamFromCustom(this)">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group-inline">
                                                    <input type="number" step="0.01" name="vol_specified_2" class="form-control spec-input volume-specified" value="1200" placeholder="Spec">
                                                    <span class="plus-minus">±</span>
                                                    <input type="number" step="0.01" name="vol_tolerance_2" class="form-control tolerance-input volume-tolerance" value="50" placeholder="Tol">
                                                </div>
                                            </td>
                                            <td><input type="number" step="0.01" name="vol_observed_2" class="form-control volume-observed" value="1276.53" style="width:100%;"></td>
                                            <td><input type="text" name="vol_error_2" class="form-control volume-error" value="76.53" style="width:100%;" readonly></td>
                                            <td><input type="text" name="vol_unc_2" class="form-control volume-uncertainty" value="--" style="width:100%;" readonly></td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm remove-volume-row" title="Remove this row" style="display:none;">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Row 3 - Canister(AATCC) -->
                                        <tr class="volume-row" data-row="3">
                                            <td>3</td>
                                            <td class="param-label">
                                                <div class="volume-param-wrapper">
                                                    <select name="vol_param_3" class="form-control volume-param-select" style="width:100%;" onchange="toggleVolumeParamInput(this)">
                                                        <option value="Canister(ISO)">Canister(ISO)</option>
                                                        <option value="Canister(AATCC)" selected>Canister(AATCC)</option>
                                                        <option value="__custom__">+ Add Custom...</option>
                                                    </select>
                                                    <input type="text" name="vol_param_custom_3" class="form-control volume-param-custom" placeholder="Enter custom parameter" style="width:100%; display:none; margin-top:5px;" oninput="updateVolumeParamFromCustom(this)">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group-inline">
                                                    <input type="number" step="0.01" name="vol_specified_3" class="form-control spec-input volume-specified" value="1200" placeholder="Spec">
                                                    <span class="plus-minus">±</span>
                                                    <input type="number" step="0.01" name="vol_tolerance_3" class="form-control tolerance-input volume-tolerance" value="50" placeholder="Tol">
                                                </div>
                                            </td>
                                            <td><input type="number" step="0.01" name="vol_observed_3" class="form-control volume-observed" value="1181.40" style="width:100%;"></td>
                                            <td><input type="text" name="vol_error_3" class="form-control volume-error" value="-18.60" style="width:100%;" readonly></td>
                                            <td><input type="text" name="vol_unc_3" class="form-control volume-uncertainty" value="--" style="width:100%;" readonly></td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm remove-volume-row" title="Remove this row" style="display:none;">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <div class="text-center btn-add-volume">
                                        <button type="button" class="btn btn-sm btn-success" id="addVolumeRow">
                                            <i class="fas fa-plus"></i> Add Volume Row (Max 8)
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- F) Pressure Calibration -->
                            <div class="calibration-section" id="calibrationSection_Pressure" data-param-section="Pressure" style="display:none;">
                                <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
                                    <h5 class="mb-0 font-weight-bold text-dark"><i class="fas fa-compress-arrows-alt text-success mr-1"></i> F) Pressure Calibration :</h5>
                                    <div class="d-flex align-items-center">
                                        <label for="pressure_unit" class="mr-2 font-weight-bold mb-0 text-muted small"><i class="fas fa-tachometer-alt mr-1"></i>Pressure Unit:</label>
                                        <select name="pressure_unit" id="pressure_unit" class="form-control form-control-sm font-weight-bold" style="width: 150px; border: 1.5px solid #0284c7; background: #f0f9ff; color: #0369a1;">
                                            <option value="bar" selected>bar (Default)</option>
                                            <option value="kPa">kPa (Kilopascal)</option>
                                            <option value="Pa">Pa (Pascal)</option>
                                            <option value="MPa">MPa (Megapascal)</option>
                                            <option value="psi">psi (Pound/sq inch)</option>
                                            <option value="kg/cm²">kg/cm² (kg/sq cm)</option>
                                            <option value="mbar">mbar (Millibar)</option>
                                            <option value="mmHg">mmHg (mm Mercury)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="alert alert-info py-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>All readings are in <span class="pressure-unit-label font-weight-bold text-primary">bar</span></strong>
                                        <br><small class="text-muted">Calculations are performed strictly in bar and converted to the selected unit.</small>
                                    </div>
                                    <span class="badge badge-primary px-3 py-2" style="font-size:12px;">Unit: <span class="pressure-unit-label">bar</span></span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered result-table" id="pressureTable">
                                        <thead class="thead-light">
                                        <tr>
                                            <th style="width:5%;">#</th>
                                            <th style="width:14%;">UUC Reading (<span class="pressure-unit-label">bar</span>)</th>
                                            <th style="width:15%;">Std. Reading M1(Up) (<span class="pressure-unit-label">bar</span>)</th>
                                            <th style="width:15%;">Std. Reading M2(Down) (<span class="pressure-unit-label">bar</span>)</th>
                                            <th style="width:13%;">Mean Value (<span class="pressure-unit-label">bar</span>)</th>
                                            <th style="width:11%;">Error (<span class="pressure-unit-label">bar</span>)</th>
                                            <th style="width:12%;">Hysteresis (<span class="pressure-unit-label">bar</span>)</th>
                                            <th style="width:11%;">Uncertainty(±) (<span class="pressure-unit-label">bar</span>)</th>
                                            <th style="width:4%;">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody id="pressureTableBody">
                                        @php
                                            $defaultPressureRows = [
                                                ['uuc' => '0.000', 'm1' => '0.000', 'm2' => '0.000', 'mean' => '0.000', 'err' => '0.000', 'hys' => '0.000', 'unc' => '---'],
                                                ['uuc' => '2.000', 'm1' => '1.997', 'm2' => '1.998', 'mean' => '1.9975', 'err' => '0.0025', 'hys' => '0.0010', 'unc' => '0.0054'],
                                                ['uuc' => '4.000', 'm1' => '3.999', 'm2' => '3.992', 'mean' => '3.9955', 'err' => '0.0045', 'hys' => '0.0070', 'unc' => '0.0065'],
                                                ['uuc' => '6.000', 'm1' => '5.995', 'm2' => '5.994', 'mean' => '5.9945', 'err' => '0.0055', 'hys' => '0.0010', 'unc' => '0.0052'],
                                                ['uuc' => '8.000', 'm1' => '7.993', 'm2' => '7.995', 'mean' => '7.9940', 'err' => '0.0060', 'hys' => '0.0020', 'unc' => '0.0053'],
                                            ];
                                        @endphp
                                        @foreach($defaultPressureRows as $pIdx => $pRow)
                                        @php $p = $pIdx + 1; @endphp
                                        <tr class="pressure-row" data-row="{{ $p }}">
                                            <td class="font-weight-bold text-center align-middle">{{ $p }}</td>
                                            <td><input type="number" step="any" name="pressure_uuc_{{ $p }}" class="form-control pressure-uuc" value="{{ $pRow['uuc'] }}" style="width:100%;"></td>
                                            <td><input type="number" step="any" name="pressure_std_up_{{ $p }}" class="form-control pressure-std-up" value="{{ $pRow['m1'] }}" style="width:100%;"></td>
                                            <td><input type="number" step="any" name="pressure_std_down_{{ $p }}" class="form-control pressure-std-down" value="{{ $pRow['m2'] }}" style="width:100%;"></td>
                                            <td><input type="text" name="pressure_mean_{{ $p }}" class="form-control pressure-mean" value="{{ $pRow['mean'] }}" style="width:100%; background:#f8fafc;" readonly></td>
                                            <td><input type="text" name="pressure_error_{{ $p }}" class="form-control pressure-error" value="{{ $pRow['err'] }}" style="width:100%; background:#f8fafc;" readonly></td>
                                            <td><input type="text" name="pressure_hysteresis_{{ $p }}" class="form-control pressure-hysteresis" value="{{ $pRow['hys'] }}" style="width:100%; background:#f8fafc;" readonly></td>
                                            <td><input type="text" name="pressure_unc_{{ $p }}" class="form-control pressure-uncertainty" value="{{ $pRow['unc'] }}" style="width:100%; background:#f8fafc;" readonly></td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-danger btn-sm remove-pressure-row" title="Remove this row" style="{{ $p == 1 ? 'display:none;' : '' }}">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center btn-add-pressure mt-2">
                                    <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addPressureRow">
                                        <i class="fas fa-plus mr-1"></i> Add Pressure Calibration Point (Max 8)
                                    </button>
                                </div>
                            </div>

                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle"></i> <strong>Note:</strong>
                                <ul class="mb-0">
                                    <li>* Marked parameter not covered under BAB Scope.</li>
                                    <li>Volume is calculated by formula (πD²h)/4 where D is diameter &amp; h is height of the vessel</li>
                                    <li>All values are based on calibration data from Excel file.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Remarks -->
                    <div class="section-card">
                        <div class="section-header">
                            <i class="fas fa-file-alt"></i> Remarks
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="remarksTable">
                                    <thead>
                                    <tr>
                                        <th style="width:5%;">#</th>
                                        <th style="width:85%;">Remark</th>
                                        <th style="width:10%;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="remarksTableBody">
                                    <!-- Remark 1 -->
                                    <tr class="remark-row" data-row="1">
                                        <td>1</td>
                                        <td>
                                            <input type="text" name="remark_1" class="form-control remark-text" value="Please refer calibration values." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Remark 2 -->
                                    <tr class="remark-row" data-row="2">
                                        <td>2</td>
                                        <td>
                                            <input type="text" name="remark_2" class="form-control remark-text" value="The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Remark 3 -->
                                    <tr class="remark-row" data-row="3">
                                        <td>3</td>
                                        <td>
                                            <input type="text" name="remark_3" class="form-control remark-text" value="Certificate Valid date given based on Customer Request." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Remark 4 -->
                                    <tr class="remark-row" data-row="4">
                                        <td>4</td>
                                        <td>
                                            <input type="text" name="remark_4" class="form-control remark-text" value="The results relate only to the items calibrated." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Remark 5 -->
                                    <tr class="remark-row" data-row="5">
                                        <td>5</td>
                                        <td>
                                            <input type="text" name="remark_5" class="form-control remark-text" value="*Marked parameter not covered under BAB Scope." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Remark 6 -->
                                    <tr class="remark-row" data-row="6">
                                        <td>6</td>
                                        <td>
                                            <input type="text" name="remark_6" class="form-control remark-text" value="Lab Accreditation Recommended Date is 29-Sep-2020 & Lab Accredited date is 29-Oct-2020 Valid up to 28-Oct-2023." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Remark 7 -->
                                    <tr class="remark-row" data-row="7">
                                        <td>7</td>
                                        <td>
                                            <input type="text" name="remark_7" class="form-control remark-text" value="Volume is calculated by formula (πD²h)/4 where D is diameter & h is height of the vessel." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Remark 8 -->
                                    <tr class="remark-row" data-row="8">
                                        <td>8</td>
                                        <td>
                                            <input type="text" name="remark_8" class="form-control remark-text" value="The Certificate Is Issued Subject To Conditions Stated Overleaf." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Add Remark Button -->
                            <div class="text-center mt-3">
                                <button type="button" class="btn btn-sm btn-success" id="addRemarkRow">
                                    <i class="fas fa-plus"></i> Add Remark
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
                                    @for($n = 1; $n <= 5; $n++)
                                    <!-- Note {{ $n }} -->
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

                            <!-- Add Note Button -->
                            <div class="text-center mt-3">
                                <button type="button" class="btn btn-sm btn-outline-primary font-weight-600" id="addNoteRow" onclick="addNoteRow()">
                                    <i class="fas fa-plus mr-1"></i> Add Another Note
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Signatures -->
                    <div class="section-card">
                        <div class="section-header"><i class="fas fa-signature"></i> Signatures</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4"><label>Authorized Signatory</label><input type="text" name="authorized_signatory" class="form-control" value="Afzal Hussain"></div>
                                <div class="col-md-4"><label>Designation</label><input type="text" name="authorized_designation" class="form-control" value="QM"></div>
                                <div class="col-md-4"><label>Calibrated By</label><select name="calibrated_by" class="form-control"><option value="Md. Tufajjal Miah">Md. Tufajjal Miah</option></select></div>
                                <div class="col-md-6"><label>Designation</label><input type="text" name="calibrated_designation" class="form-control" value="Sr. Calibration Engineer"></div>
                                <div class="col-md-6"><label>Laboratory In-charge</label><input type="text" name="laboratory_incharge" class="form-control"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Save to Database</button>
                        <button type="button" class="btn btn-danger btn-lg" onclick="generatePDF()"><i class="fas fa-file-pdf"></i> Generate PDF</button>
                        <a href="{{ route('certificates.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Side: Mini Audit Log & Quick Info Panel -->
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
                                            Started new certificate creation session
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
                            <li>&bull; <strong>Link Order:</strong> Auto-fills company & dates.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script>
        // ============================================
        // PARAMETER SELECTION & CALIBRATION SECTIONS VISIBILITY
        // ============================================
        function updateCalibrationSectionsVisibility() {
            let selectedCount = 0;
            let selectedNames = [];

            $('.standard-param-checkbox').each(function() {
                let isChecked = $(this).is(':checked');
                let param = $(this).data('param') || $(this).val();
                let card = $(this).closest('.param-card');

                let sectionMap = {
                    'speed': 'calibrationSection_Speed',
                    'time': 'calibrationSection_Time',
                    'dimension': 'calibrationSection_Dimension',
                    'temperature': 'calibrationSection_Temperature'
                };

                let secId = sectionMap[param];

                if (isChecked) {
                    card.addClass('active');
                    selectedCount++;
                    if (param === 'speed') selectedNames.push('Speed');
                    else if (param === 'time') selectedNames.push('Time');
                    else if (param === 'dimension') selectedNames.push('Length');
                    else if (param === 'temperature') selectedNames.push('Temperature');

                    if (secId) {
                        $('#' + secId).stop(true, true).slideDown(200);
                    }
                } else {
                    card.removeClass('active');
                    if (secId) {
                        $('#' + secId).stop(true, true).slideUp(200);
                    }
                }
            });

            // Update summary indicator
            if (selectedCount === 0) {
                $('#selectedParamsSummary').html('<span class="text-danger font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i> No parameter selected (Check at least 1 box)</span>');
            } else {
                $('#selectedParamsSummary').html(`<i class="fas fa-check-circle text-success mr-1"></i> <strong>${selectedCount}</strong> parameter(s) selected: <strong>${selectedNames.join(', ')}</strong>`);
            }
        }

        $(document).on('change', '.standard-param-checkbox', function() {
            updateCalibrationSectionsVisibility();
            if (typeof window.syncParametersToStandardsTable === 'function') {
                window.syncParametersToStandardsTable();
            }
        });

        $(document).on('click', '#btnSelectAllParams', function(e) {
            e.preventDefault();
            $('.standard-param-checkbox').prop('checked', true);
            updateCalibrationSectionsVisibility();
            if (typeof window.syncParametersToStandardsTable === 'function') {
                window.syncParametersToStandardsTable();
            }
        });

        $(document).on('click', '#btnClearAllParams', function(e) {
            e.preventDefault();
            $('.standard-param-checkbox').prop('checked', false);
            updateCalibrationSectionsVisibility();
        });

        $(document).ready(function() {
            updateCalibrationSectionsVisibility();
        });

        // ============================================
        // CALIBRATING INSTRUMENTS (STANDARDS) & PARAMETER SYNC
        // ============================================
        (function() {
            let maxWeightRows = 4;

            // Map type name to parameter key
            function mapTypeToParamKey(type) {
                if (!type) return '';
                let t = type.toLowerCase();
                if (t === 'time') return 'time';
                if (t === 'speed') return 'speed';
                if (t.indexOf('dim') !== -1 || t.indexOf('length') !== -1) return 'dimension';
                if (t.indexOf('temp') !== -1) return 'temperature';
                return t;
            }

            const STANDARDS_DATA = {
                'Time': [
                    @foreach($timeStandards ?? [] as $std)
                    {
                        id: {{ $std->id }},
                        name: @json($std->name),
                        sr_id: @json($std->sr_id_no ?? ''),
                        traceability: @json($std->traceability ?? ''),
                        valid_upto: @json($std->valid_upto ? $std->valid_upto->format('Y-m-d') : '')
                    },
                    @endforeach
                ],
                'Speed': [
                    @foreach($speedStandards ?? [] as $std)
                    {
                        id: {{ $std->id }},
                        name: @json($std->name),
                        sr_id: @json($std->sr_id_no ?? ''),
                        traceability: @json($std->traceability ?? ''),
                        valid_upto: @json($std->valid_upto ? $std->valid_upto->format('Y-m-d') : '')
                    },
                    @endforeach
                ],
                'Dimension': [
                    @foreach($lengthStandards ?? [] as $std)
                    {
                        id: {{ $std->id }},
                        name: @json($std->name),
                        sr_id: @json($std->sr_id_no ?? ''),
                        traceability: @json($std->traceability ?? ''),
                        valid_upto: @json($std->valid_upto ? $std->valid_upto->format('Y-m-d') : '')
                    },
                    @endforeach
                ],
                'Temperature': [
                    @foreach($temperatureStandards ?? [] as $std)
                    {
                        id: {{ $std->id }},
                        name: @json($std->name),
                        sr_id: @json($std->sr_id_no ?? ''),
                        traceability: @json($std->traceability ?? ''),
                        valid_upto: @json($std->valid_upto ? $std->valid_upto->format('Y-m-d') : '')
                    },
                    @endforeach
                ],
                'Balance': [
                    @foreach($weightSets ?? [] as $std)
                    {
                        id: {{ $std->id }},
                        name: @json($std->name),
                        sr_id: @json($std->sr_id_no ?? ''),
                        traceability: @json($std->traceability ?? ''),
                        valid_upto: @json($std->valid_upto ? date('Y-m-d', strtotime($std->valid_upto)) : '')
                    },
                    @endforeach
                ]
            };

            // Filter standard instrument dropdown options based on selected Type
            function filterWeightOptionsByType(row) {
                let selectedType = row.find('.cert-type-select').val();
                let normType = selectedType;
                if (normType === 'Length / Dimension' || normType === 'Length') normType = 'Dimension';

                let standards = STANDARDS_DATA[normType] || [];
                let weightSelect = row.find('.weight-select');

                weightSelect.empty();
                weightSelect.append('<option value="">Select Standard Instrument</option>');

                standards.forEach(function(item) {
                    let label = item.sr_id ? `${item.name} (${item.sr_id})` : item.name;
                    let opt = $('<option></option>')
                        .attr('value', item.id)
                        .attr('data-sr-id', item.sr_id)
                        .attr('data-traceability', item.traceability)
                        .attr('data-valid-upto', item.valid_upto)
                        .text(label);
                    weightSelect.append(opt);
                });

                if (standards.length > 0) {
                    weightSelect.val(standards[0].id);
                } else {
                    weightSelect.val('');
                }

                updateRowFieldsFromSelectedWeight(row);
            }

            function updateRowFieldsFromSelectedWeight(row) {
                let selected = row.find('.weight-select').find(':selected');
                let srId = selected.attr('data-sr-id') || selected.data('sr-id') || '';
                let traceability = selected.attr('data-traceability') || selected.data('traceability') || '';
                let validUpto = selected.attr('data-valid-upto') || selected.data('valid-upto') || '';

                row.find('.weight-sr-input').val(srId);
                row.find('.weight-traceability-input').val(traceability);
                row.find('.weight-valid-upto-input').val(validUpto);
            }

            // Sync standards table rows to parameter checkboxes & calibration tables
            function syncStandardsToParameters() {
                let activeParamKeys = [];

                $('#weightSetsBody .weight-set-row:visible').each(function() {
                    let typeVal = $(this).find('.cert-type-select').val();
                    let key = mapTypeToParamKey(typeVal);
                    if (key && activeParamKeys.indexOf(key) === -1) {
                        activeParamKeys.push(key);
                    }
                });

                // Update checkboxes
                $('.standard-param-checkbox').each(function() {
                    let param = $(this).data('param') || $(this).val();
                    let shouldCheck = activeParamKeys.indexOf(param) !== -1;
                    $(this).prop('checked', shouldCheck);
                });

                updateCalibrationSectionsVisibility();
            }

            function updateWeightSetButtons() {
                let visibleRows = $('#weightSetsBody .weight-set-row:visible').length;

                if (visibleRows >= maxWeightRows) {
                    $('#addWeightSetRow').hide();
                } else {
                    $('#addWeightSetRow').show();
                }

                $('.remove-weight-set-row').hide();
                $('#weightSetsBody .weight-set-row:visible .remove-weight-set-row').show();
                $('#weightSetsBody .weight-set-row[data-row="1"] .remove-weight-set-row').hide();
            }

            // On cert-type-select change in a row
            $(document).on('change', '.cert-type-select', function() {
                let row = $(this).closest('.weight-set-row');
                filterWeightOptionsByType(row);
                syncStandardsToParameters();
            });

            // On weight-select standard choice change
            $(document).on('change', '.weight-select', function() {
                let row = $(this).closest('.weight-set-row');
                updateRowFieldsFromSelectedWeight(row);
            });

            // Add standard instrument row
            $('#addWeightSetRow').on('click', function() {
                let visibleRows = $('#weightSetsBody .weight-set-row:visible').length;

                if (visibleRows < maxWeightRows) {
                    let nextRowNum = visibleRows + 1;
                    let nextRow = $(`.weight-set-row[data-row="${nextRowNum}"]`);
                    if (nextRow.length) {
                        // Automatically assign the next logical parameter type
                        let usedTypes = [];
                        $('#weightSetsBody .weight-set-row:visible').each(function() {
                            usedTypes.push($(this).find('.cert-type-select').val());
                        });

                        const defaultOrder = ['Time', 'Speed', 'Dimension', 'Temperature'];
                        let availableType = defaultOrder.find(t => usedTypes.indexOf(t) === -1) || 'Speed';
                        nextRow.find('.cert-type-select').val(availableType);

                        nextRow.show('fast');
                        updateWeightSetButtons();
                        filterWeightOptionsByType(nextRow);
                        syncStandardsToParameters();
                    }
                }
            });

            // Remove standard instrument row
            $(document).on('click', '.remove-weight-set-row', function() {
                let row = $(this).closest('.weight-set-row');
                let rowNum = parseInt(row.data('row'));

                if (rowNum > 1) {
                    row.find('.weight-select').val('');
                    row.find('.weight-sr-input').val('');
                    row.find('.weight-traceability-input').val('');
                    row.find('.weight-valid-upto-input').val('');
                    row.hide('fast', function() {
                        $('#weightSetsBody .weight-set-row:visible').each(function(index) {
                            let newNum = index + 1;
                            let currentRow = $(this);
                            currentRow.find('td:first-child').text(newNum);
                            currentRow.attr('data-row', newNum);
                        });
                        updateWeightSetButtons();
                        syncStandardsToParameters();
                    });
                }
            });

            // Sync from parameter cards/checkboxes when toggled by user
            window.syncParametersToStandardsTable = function() {
                let checkedParams = [];
                $('.standard-param-checkbox:checked').each(function() {
                    checkedParams.push($(this).val());
                });

                if (checkedParams.length === 0) {
                    return;
                }

                const paramToTypeMap = {
                    'time': 'Time',
                    'speed': 'Speed',
                    'dimension': 'Dimension',
                    'temperature': 'Temperature'
                };

                // Adjust standards table visible rows to match checked parameters
                $('#weightSetsBody .weight-set-row').each(function(idx) {
                    if (idx < checkedParams.length) {
                        let param = checkedParams[idx];
                        let typeName = paramToTypeMap[param] || 'Time';
                        $(this).find('.cert-type-select').val(typeName);
                        $(this).show();
                        filterWeightOptionsByType($(this));
                    } else if (idx > 0) {
                        $(this).hide();
                    }
                });

                updateWeightSetButtons();
            };

            $(document).ready(function() {
                // Initialize first row
                let row1 = $('#weightSetsBody .weight-set-row[data-row="1"]');
                filterWeightOptionsByType(row1);
                updateWeightSetButtons();
                syncStandardsToParameters();
            });
        })();

        // ============================================
        // STANDARD PARAMETERS - ADD/REMOVE ROWS
        // ============================================
        (function() {
            let maxParamRows = 20;
            let currentParamRow = 5;

            function updateStandardParamButtons() {
                let visibleRows = $('#standardParametersBody .standard-param-row:visible').length;

                if (visibleRows >= maxParamRows) {
                    $('#addStandardParamRow').hide();
                } else {
                    $('#addStandardParamRow').show();
                }

                $('.remove-standard-param-row').hide();
                $('#standardParametersBody .standard-param-row:visible .remove-standard-param-row').show();
                for (let i = 1; i <= 5; i++) {
                    $(`#standardParametersBody .standard-param-row[data-row="${i}"] .remove-standard-param-row`).hide();
                }
            }

            $('#addStandardParamRow').on('click', function() {
                let visibleRows = $('#standardParametersBody .standard-param-row:visible').length;

                if (visibleRows < maxParamRows) {
                    currentParamRow++;
                    let newRowNum = currentParamRow;

                    let newRow = `
                        <tr class="standard-param-row" data-row="${newRowNum}" data-param="custom_${newRowNum}">
                            <td>${newRowNum}</td>
                            <td>
                                <input type="checkbox" name="param_selected_${newRowNum}" class="standard-param-checkbox" value="custom_${newRowNum}" checked data-param="custom_${newRowNum}">
                            </td>
                            <td>
                                <input type="text" name="param_name_${newRowNum}" class="form-control standard-param-name" placeholder="Enter parameter name" style="width:100%;">
                            </td>
                            <td>
                                <input type="text" name="param_sr_id_${newRowNum}" class="form-control standard-param-sr-id" placeholder="SR No. / ID No." style="width:100%;">
                            </td>
                            <td>
                                <input type="text" name="param_traceability_${newRowNum}" class="form-control standard-param-traceability" placeholder="Traceability" style="width:100%;">
                            </td>
                            <td>
                                <input type="date" name="param_valid_upto_${newRowNum}" class="form-control standard-param-valid-upto" style="width:100%;">
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-standard-param-row" title="Remove this row">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;

                    $('#standardParametersBody').append(newRow);
                    updateStandardParamButtons();

                    let newCheckbox = $(`#standardParametersBody .standard-param-row[data-row="${newRowNum}"] .standard-param-checkbox`);
                    newCheckbox.prop('checked', true);
                    updateCalibrationSectionsVisibility();
                }
            });

            $(document).on('click', '.remove-standard-param-row', function() {
                let row = $(this).closest('.standard-param-row');
                let rowNum = parseInt(row.data('row'));

                if (rowNum > 5) {
                    row.remove();

                    $('#standardParametersBody .standard-param-row').each(function(index) {
                        let newNum = index + 1;
                        $(this).find('td:first-child').text(newNum);
                        $(this).attr('data-row', newNum);
                        $(this).find('.standard-param-checkbox').attr('name', 'param_selected_' + newNum);
                        $(this).find('.standard-param-name').attr('name', 'param_name_' + newNum);
                        $(this).find('.standard-param-sr-id').attr('name', 'param_sr_id_' + newNum);
                        $(this).find('.standard-param-traceability').attr('name', 'param_traceability_' + newNum);
                        $(this).find('.standard-param-valid-upto').attr('name', 'param_valid_upto_' + newNum);
                    });

                    updateCalibrationSectionsVisibility();
                    updateStandardParamButtons();
                }
            });

            $(document).ready(function() {
                updateStandardParamButtons();
                updateCalibrationSectionsVisibility();
            });
        })();

        // ============================================
        // STANDARD PARAMETERS - HELPER
        // ============================================
        function toggleAllStandardParamCheckboxes(masterCheckbox) {
            $('.standard-param-checkbox').prop('checked', $(masterCheckbox).prop('checked'));
            updateCalibrationSectionsVisibility();
        }

        // ============================================
        // REFERENCE STANDARDS - ADD/REMOVE
        // ============================================
        (function() {
            let maxRefRows = 3;

            function updateRefButtons() {
                let visibleRows = $('.reference-row:visible').length;
                $('.add-reference').hide();
                $('.reference-row:visible .add-reference').show();
                if (visibleRows >= maxRefRows) {
                    $('.reference-row:visible .add-reference').hide();
                }
                $('.remove-reference').hide();
                $('.reference-row:visible .remove-reference').show();
                $('.reference-row[data-row="1"] .remove-reference').hide();
            }

            $(document).on('click', '.add-reference', function() {
                let currentRowElement = $(this).closest('.reference-row');
                let currentRowNum = parseInt(currentRowElement.data('row'));
                let nextRowNum = currentRowNum + 1;
                if (nextRowNum <= maxRefRows) {
                    let nextRow = $(`.reference-row[data-row="${nextRowNum}"]`);
                    nextRow.show('slow');
                    updateRefButtons();
                    let select = nextRow.find('.reference-select');
                    if (select.val()) {
                        select.trigger('change');
                    }
                }
            });

            $(document).on('click', '.remove-reference', function() {
                let row = $(this).closest('.reference-row');
                let rowNum = parseInt(row.data('row'));
                if (rowNum > 1) {
                    row.find('.reference-select').val('');
                    row.find('.work-instruction-input').val('');
                    row.hide('slow');
                    updateRefButtons();
                }
            });

            $(document).on('change', '.reference-select', function() {
                let selected = $(this).find(':selected');
                let workInstruction = selected.data('work-instruction');
                let row = $(this).closest('.reference-row');
                let rowNum = row.data('row');
                let inputField = $(`#work_instruction_no_${rowNum}`);
                inputField.val(workInstruction || '');
            });

            $(document).ready(function() {
                updateRefButtons();
                $('.reference-select').each(function() {
                    if ($(this).val()) {
                        $(this).trigger('change');
                    }
                });
            });
        })();

        // ============================================
        // CALIBRATED AT - SHOW/HIDE LOCATION FIELDS
        // ============================================
        (function() {
            function toggleLocationFields() {
                if ($('#calibrated_at').val() === 'location') {
                    $('#locationFields').show();
                    $('#challan_no').prop('required', true);
                    $('#challan_date').prop('required', true);
                } else {
                    $('#locationFields').hide();
                    $('#challan_no').prop('required', false);
                    $('#challan_date').prop('required', false);
                    $('#challan_no').val('');
                    $('#challan_date').val('');
                }
            }

            $(document).ready(function() {
                toggleLocationFields();
                $('#calibrated_at').on('change', function() {
                    if ($(this).val() === 'location') {
                        $('#locationFields').show('slow');
                        $('#challan_no').prop('required', true);
                        $('#challan_date').prop('required', true);
                    } else {
                        $('#locationFields').hide('slow');
                        $('#challan_no').prop('required', false);
                        $('#challan_date').prop('required', false);
                        $('#challan_no').val('');
                        $('#challan_date').val('');
                    }
                });
            });
        })();

        // ============================================
        // SAMPLE STDEV HELPER
        // ============================================
        function sampleStdev(arr) {
            if (!arr || arr.length < 2) return 0.0;
            let valid = arr.filter(v => typeof v === 'number' && !isNaN(v));
            if (valid.length < 2) return 0.0;
            let mean = valid.reduce((a, b) => a + b, 0) / valid.length;
            let sumSq = valid.reduce((a, b) => a + Math.pow(b - mean, 2), 0);
            return Math.sqrt(sumSq / (valid.length - 1));
        }

        // ============================================
        // TIME CALIBRATION POINTS - ADD/REMOVE & RIGOROUS UNCERTAINTY
        // ============================================
        (function() {
            let maxTimePoints = 8;

            function updateTimeButtons() {
                let totalPoints = getUniqueTimePoints().length;

                if (totalPoints >= maxTimePoints) {
                    $('#addTimePoint').hide();
                } else {
                    $('#addTimePoint').show();
                }

                $('.remove-time-point').hide();
                if (totalPoints > 1) {
                    $('.time-point-row[data-sub="1"] .remove-time-point').show();
                    $('.time-point-row.time-point-1[data-sub="1"] .remove-time-point').hide();
                }
            }

            function getUniqueTimePoints() {
                let points = [];
                $('#timeTableBody .time-point-row').each(function() {
                    let pt = parseInt($(this).data('point'));
                    if (pt && points.indexOf(pt) === -1) {
                        points.push(pt);
                    }
                });
                return points;
            }

            $('#addTimePoint').on('click', function() {
                let points = getUniqueTimePoints();
                if (points.length < maxTimePoints) {
                    let newPt = points.length + 1;

                    let newRows = `
                        <tr class="time-point-row time-point-${newPt}" data-point="${newPt}" data-sub="1">
                            <td rowspan="3" class="align-middle font-weight-bold text-center bg-light point-header-cell">
                                <input type="text" name="time_point_label_${newPt}" class="form-control form-control-sm text-center font-weight-bold time-point-label" value="Reading ${newPt}">
                            </td>
                            <td class="text-center font-weight-bold">1</td>
                            <td><input type="text" name="time_specified_${newPt}_1" class="form-control time-specified" value="" placeholder="00:00"></td>
                            <td><input type="text" name="time_observed_${newPt}_1" class="form-control time-observed" value="" placeholder="00:00:00.000"></td>
                            <td><input type="text" name="time_error_${newPt}_1" class="form-control time-error" value="" readonly></td>
                            <td rowspan="3" class="align-middle text-center bg-light">
                                <input type="number" step="0.0001" name="time_unc_${newPt}" class="form-control font-weight-bold text-primary time-uncertainty" value="" readonly>
                            </td>
                            <td rowspan="3" class="align-middle text-center">
                                <button type="button" class="btn btn-danger btn-sm remove-time-point" title="Remove Point">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <tr class="time-point-row time-point-${newPt}" data-point="${newPt}" data-sub="2">
                            <td class="text-center font-weight-bold">2</td>
                            <td><input type="text" name="time_specified_${newPt}_2" class="form-control time-specified" value="" placeholder="00:00"></td>
                            <td><input type="text" name="time_observed_${newPt}_2" class="form-control time-observed" value="" placeholder="00:00:00.000"></td>
                            <td><input type="text" name="time_error_${newPt}_2" class="form-control time-error" value="" readonly></td>
                        </tr>
                        <tr class="time-point-row time-point-${newPt}" data-point="${newPt}" data-sub="3">
                            <td class="text-center font-weight-bold">3</td>
                            <td><input type="text" name="time_specified_${newPt}_3" class="form-control time-specified" value="" placeholder="00:00"></td>
                            <td><input type="text" name="time_observed_${newPt}_3" class="form-control time-observed" value="" placeholder="00:00:00.000"></td>
                            <td><input type="text" name="time_error_${newPt}_3" class="form-control time-error" value="" readonly></td>
                        </tr>
                    `;

                    $('#timeTableBody').append(newRows);
                    updateTimeButtons();
                }
            });

            $(document).on('click', '.remove-time-point', function() {
                let row = $(this).closest('.time-point-row');
                let ptNum = parseInt(row.data('point'));

                if (ptNum > 1) {
                    $(`#timeTableBody .time-point-row.time-point-${ptNum}`).remove();

                    // Renumber remaining points
                    let uniquePts = getUniqueTimePoints();
                    uniquePts.forEach(function(oldPt, index) {
                        let newPt = index + 1;
                        let pointRows = $(`#timeTableBody .time-point-row.time-point-${oldPt}`);
                        pointRows.removeClass(`time-point-${oldPt}`).addClass(`time-point-${newPt}`).attr('data-point', newPt);
                        
                        pointRows.find('.time-point-label').attr('name', `time_point_label_${newPt}`);
                        pointRows.find('.time-uncertainty').attr('name', `time_unc_${newPt}`);
                        
                        pointRows.each(function() {
                            let sub = $(this).data('sub');
                            $(this).find('.time-specified').attr('name', `time_specified_${newPt}_${sub}`);
                            $(this).find('.time-observed').attr('name', `time_observed_${newPt}_${sub}`);
                            $(this).find('.time-error').attr('name', `time_error_${newPt}_${sub}`);
                        });
                    });

                    updateTimeButtons();
                }
            });

            $(document).ready(function() {
                updateTimeButtons();
                getUniqueTimePoints().forEach(function(ptNum) {
                    calculateTimePoint(ptNum);
                });
            });
        })();

        // ============================================
        // TIME RIGOROUS CALCULATIONS (EXCEL FORMULA ENGINE)
        // ============================================
        function getTimeCorrection(B) {
            if (B < 2.0) return -0.005;
            if (B < 61.0) return -0.339;
            if (B < 3601.0) return 0.289;
            if (B < 21601.0) return -1.195;
            if (B < 36001.0) return -2.699;
            return -20.198;
        }

        function getTimeCoverageFactor(veff) {
            veff = Math.round(veff);
            if (veff <= 1) return 13.97;
            var tTable = {
                1: 13.97, 2: 4.53, 3: 3.31, 4: 2.87, 5: 2.65, 6: 2.52,
                7: 2.43, 8: 2.37, 9: 2.32, 10: 2.28, 11: 2.25, 12: 2.23,
                13: 2.21, 14: 2.20, 15: 2.18, 16: 2.17, 17: 2.16, 18: 2.15,
                19: 2.14, 20: 2.13, 25: 2.11, 30: 2.09, 35: 2.07, 40: 2.06,
                45: 2.06, 50: 2.05, 100: 2.025, 101: 2.00
            };
            var lastK = 13.97;
            for (var v in tTable) {
                if (veff >= parseFloat(v)) lastK = tTable[v];
            }
            return lastK;
        }

        function calculateTimePoint(ptNum) {
            let pointRows = $(`#timeTableBody .time-point-row.time-point-${ptNum}`);
            if (pointRows.length === 0) return;

            let obsSecs = [];
            let specSecs = [];

            pointRows.each(function() {
                let specStr = $(this).find('.time-specified').val() || '';
                let obsStr = $(this).find('.time-observed').val() || '';

                if (specStr && obsStr) {
                    let specSec = parseTimeToSeconds(specStr);
                    let obsSec = parseTimeToSeconds(obsStr);

                    if (specSec !== null && obsSec !== null) {
                        specSecs.push(specSec);
                        obsSecs.push(obsSec);

                        // Row Error
                        let diff = obsSec - specSec;
                        let errorStr = formatTimeDifference(diff);
                        $(this).find('.time-error').val(errorStr);
                    }
                }
            });

            if (obsSecs.length > 0 && specSecs.length > 0) {
                let B = obsSecs.reduce((a, b) => a + b, 0) / obsSecs.length;
                let F = specSecs.reduce((a, b) => a + b, 0) / specSecs.length;
                let C = F - B;
                let D = getTimeCorrection(B);
                let E = B - D;

                let G = sampleStdev(obsSecs) / Math.sqrt(obsSecs.length);
                let H = 0.027 / Math.sqrt(3.0);
                let I = C / 2.0;
                let J = C / Math.sqrt(3.0);
                let K = 0.01 / (2.0 * Math.sqrt(3.0));
                let L = 0.01 / Math.sqrt(3.0);
                let M = 0.01 / Math.sqrt(3.0);

                let sumsq = Math.pow(G,2) + Math.pow(H,2) + Math.pow(I,2) + Math.pow(J,2) + Math.pow(K,2) + Math.pow(L,2) + Math.pow(M,2);
                let N = Math.sqrt(sumsq);
                let denom = (Math.pow(G,4) / 4.0) + (Math.pow(H,4) / 4.0);
                let O = denom > 0 ? (Math.pow(N,4) / denom) : 100.0;
                let P = getTimeCoverageFactor(O);
                let Q = N * P;

                let formattedQ = Q.toFixed(2);
                pointRows.first().find('.time-uncertainty').val(formattedQ);
            }

            renderTimeStandardBudgetTable();
        }

        function renderTimeStandardBudgetTable() {
            let uniquePts = getUniqueTimePoints();

            // 1. Render Time Converted Readings Matrix (Time Tab Rows 28-35 in seconds)
            let hRow1 = $('#timeConvertedReadingsHeaderRow1');
            let hRow2 = $('#timeConvertedReadingsHeaderRow2');
            let mBody = $('#timeConvertedReadingsBody');

            if (hRow1.length && hRow2.length && mBody.length) {
                hRow1.find('th:not(:first-child)').remove();
                hRow2.empty();
                mBody.empty();

                uniquePts.forEach(function(ptNum) {
                    let pointRows = $(`#timeTableBody .time-point-row.time-point-${ptNum}`);
                    let label = pointRows.first().find('.time-point-label').val() || `Point ${ptNum}`;
                    hRow1.append(`<th colspan="2" class="bg-light font-weight-bold text-dark text-center border-left">Calibration Point ${ptNum}<br><span class="text-muted small font-weight-normal">${label}</span></th>`);
                    hRow2.append(`<th class="bg-light small border-left">Observed (sec)</th><th class="bg-light small">Specified (sec)</th>`);
                });

                for (let sub = 1; sub <= 3; sub++) {
                    let rowHtml = `<tr><td class="font-weight-bold bg-light text-left">Reading No. ${sub} <span class="text-muted small">(Row ${30 + sub})</span></td>`;
                    uniquePts.forEach(function(ptNum) {
                        let subRow = $(`#timeTableBody .time-point-row.time-point-${ptNum}[data-sub="${sub}"]`);
                        let specStr = subRow.find('.time-specified').val() || '';
                        let obsStr = subRow.find('.time-observed').val() || '';
                        let specSec = parseTimeToSeconds(specStr);
                        let obsSec = parseTimeToSeconds(obsStr);

                        let obsDisplay = obsSec !== null ? obsSec.toFixed(3) : '-';
                        let specDisplay = specSec !== null ? specSec.toFixed(1) : '-';

                        rowHtml += `<td class="border-left font-weight-bold text-dark">${obsDisplay}</td><td class="text-secondary">${specDisplay}</td>`;
                    });
                    rowHtml += `</tr>`;
                    mBody.append(rowHtml);
                }
            }

            // 2. Render Time Standard Uncertainty Budget Breakdown (Time Tab Rows 40-49)
            let tbody = $('#timeStandardBudgetTableBody');
            if (tbody.length === 0) return;
            tbody.empty();

            uniquePts.forEach(function(ptNum) {
                let pointRows = $(`#timeTableBody .time-point-row.time-point-${ptNum}`);
                let label = pointRows.first().find('.time-point-label').val() || `Reading ${ptNum}`;

                let obsSecs = [];
                let specSecs = [];

                pointRows.each(function() {
                    let specStr = $(this).find('.time-specified').val() || '';
                    let obsStr = $(this).find('.time-observed').val() || '';
                    let specSec = parseTimeToSeconds(specStr);
                    let obsSec = parseTimeToSeconds(obsStr);
                    if (specSec !== null && obsSec !== null) {
                        specSecs.push(specSec);
                        obsSecs.push(obsSec);
                    }
                });

                if (obsSecs.length > 0 && specSecs.length > 0) {
                    let B = obsSecs.reduce((a, b) => a + b, 0) / obsSecs.length;
                    let F = specSecs.reduce((a, b) => a + b, 0) / specSecs.length;
                    let C = F - B;
                    let D = getTimeCorrection(B);
                    let E = B - D;

                    let G = sampleStdev(obsSecs) / Math.sqrt(obsSecs.length);
                    let H = 0.027 / Math.sqrt(3.0);
                    let I = C / 2.0;
                    let J = C / Math.sqrt(3.0);
                    let K = 0.01 / (2.0 * Math.sqrt(3.0));
                    let L = 0.01 / Math.sqrt(3.0);
                    let M = 0.01 / Math.sqrt(3.0);

                    let sumsq = Math.pow(G,2) + Math.pow(H,2) + Math.pow(I,2) + Math.pow(J,2) + Math.pow(K,2) + Math.pow(L,2) + Math.pow(M,2);
                    let N = Math.sqrt(sumsq);
                    let denom = (Math.pow(G,4) / 4.0) + (Math.pow(H,4) / 4.0);
                    let O = denom > 0 ? (Math.pow(N,4) / denom) : 100.0;
                    let P = getTimeCoverageFactor(O);
                    let Q = N * P;
                    let R = F - E;

                    let rowHtml = `
                        <tr>
                            <td class="font-weight-bold bg-light">Point ${ptNum}<br><small class="text-muted">${label}</small></td>
                            <td class="bg-light font-weight-bold">${B.toFixed(3)}</td>
                            <td>${C.toFixed(4)}</td>
                            <td>${D.toFixed(4)}</td>
                            <td class="font-weight-bold text-success">${E.toFixed(3)}</td>
                            <td class="bg-light font-weight-bold">${F.toFixed(1)}</td>
                            <td>${G.toFixed(5)}</td>
                            <td>${H.toFixed(5)}</td>
                            <td>${I.toFixed(5)}</td>
                            <td>${J.toFixed(5)}</td>
                            <td>${K.toFixed(5)}</td>
                            <td>${L.toFixed(5)}</td>
                            <td>${M.toFixed(5)}</td>
                            <td class="font-weight-bold text-info">${N.toFixed(5)}</td>
                            <td>${Math.round(O)}</td>
                            <td>${P.toFixed(2)}</td>
                            <td class="font-weight-bold text-primary bg-light" style="font-size:12px;">${Q.toFixed(2)}</td>
                            <td class="font-weight-bold text-danger">${R.toFixed(1)}</td>
                        </tr>
                    `;
                    tbody.append(rowHtml);
                } else {
                    tbody.append(`<tr><td class="font-weight-bold bg-light">Point ${ptNum} (${label})</td><td colspan="16" class="text-muted">Enter 3 specified and observed readings</td></tr>`);
                }
            });
        }

        function parseTimeToSeconds(timeStr) {
            if (!timeStr) return null;
            timeStr = timeStr.trim();

            if (/^\d+$/.test(timeStr)) {
                return parseFloat(timeStr);
            }

            let parts = timeStr.split(':');
            if (parts.length >= 2) {
                let hours = parseFloat(parts[0]) || 0;
                let minutes = parseFloat(parts[1]) || 0;
                let seconds = 0;
                let millis = 0;

                if (parts.length >= 3) {
                    let secPart = parts[2];
                    if (secPart === '--') {
                        return null;
                    }
                    if (secPart.includes('.')) {
                        let secSub = secPart.split('.');
                        seconds = parseFloat(secSub[0]) || 0;
                        millis = parseFloat(secSub[1]) || 0;
                        if (secSub[1].length === 1) millis *= 100;
                        else if (secSub[1].length === 2) millis *= 10;
                    } else {
                        seconds = parseFloat(secPart) || 0;
                    }
                }

                if (parts.length >= 4) {
                    let millisPart = parts[3];
                    if (millisPart !== '--') {
                        millis = parseFloat(millisPart) || 0;
                    }
                }

                return hours * 3600 + minutes * 60 + seconds + millis / 1000;
            }

            return null;
        }

        function formatTimeDifference(diffSeconds) {
            let absDiff = Math.abs(diffSeconds);
            let hours = Math.floor(absDiff / 3600);
            let minutes = Math.floor((absDiff % 3600) / 60);
            let seconds = Math.floor(absDiff % 60);
            let millis = Math.round((absDiff % 1) * 1000);

            let sign = diffSeconds < 0 ? '-' : '';
            return sign + String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0') + '.' +
                String(millis).padStart(3, '0');
        }

        $(document).on('input', '.time-specified, .time-observed, .time-point-label', function() {
            let ptNum = $(this).closest('.time-point-row').data('point');
            calculateTimePoint(ptNum);
        });

        // ============================================
        // SPEED ROWS - ADD/REMOVE & 3-READING ENGINE
        // ============================================
        function getSpeedStdUncertaintyPercent(B) {
            if (B <= 101.0) return 0.38;
            if (B <= 1001.0) return 0.24;
            if (B <= 10001.0) return 0.06;
            return 0.05;
        }

        function getSpeedCorrection(B) {
            if (B <= 501.0) return -0.1;
            return 0.0;
        }

        (function() {
            let maxSpeedRows = 8;

            function updateSpeedButtons() {
                let visibleRows = $('#speedTableBody .speed-row:visible').length;

                if (visibleRows >= maxSpeedRows) {
                    $('#addSpeedRow').hide();
                } else {
                    $('#addSpeedRow').show();
                }

                $('.remove-speed-row').hide();
                $('#speedTableBody .speed-row:visible .remove-speed-row').show();
                $('#speedTableBody .speed-row[data-row="1"] .remove-speed-row').hide();
            }

            $('#addSpeedRow').on('click', function() {
                let visibleRows = $('#speedTableBody .speed-row:visible').length;

                if (visibleRows < maxSpeedRows) {
                    let newRowNum = visibleRows + 1;

                    let newRow = `
                        <tr class="speed-row" data-row="${newRowNum}">
                            <td class="text-center font-weight-bold">${newRowNum}</td>
                            <td><input type="number" step="0.01" name="speed_specified_${newRowNum}" class="form-control speed-specified" value="" style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="speed_observed_${newRowNum}_1" class="form-control speed-observed speed-r1" value="" style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="speed_observed_${newRowNum}_2" class="form-control speed-observed speed-r2" value="" style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="speed_observed_${newRowNum}_3" class="form-control speed-observed speed-r3" value="" style="width:100%;"></td>
                            <td><input type="number" step="0.0001" name="speed_true_${newRowNum}" class="form-control speed-true bg-light" value="" readonly style="width:100%;"></td>
                            <td><input type="number" step="0.0001" name="speed_error_${newRowNum}" class="form-control speed-error bg-light" value="" readonly style="width:100%;"></td>
                            <td><input type="number" step="0.0001" name="speed_unc_${newRowNum}" class="form-control speed-uncertainty bg-light text-teal font-weight-bold" value="" readonly style="width:100%;"></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm remove-speed-row" title="Remove this row">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    `;

                    $('#speedTableBody').append(newRow);
                    updateSpeedButtons();
                    renderSpeedStandardBudgetTable();
                }
            });

            $(document).on('click', '.remove-speed-row', function() {
                let row = $(this).closest('.speed-row');
                let rowNum = parseInt(row.data('row'));

                if (rowNum > 1) {
                    row.remove();
                    $('#speedTableBody .speed-row').each(function(index) {
                        let newNum = index + 1;
                        $(this).find('td:first-child').text(newNum);
                        $(this).attr('data-row', newNum);
                        $(this).find('.speed-specified').attr('name', 'speed_specified_' + newNum);
                        $(this).find('.speed-r1').attr('name', `speed_observed_${newNum}_1`);
                        $(this).find('.speed-r2').attr('name', `speed_observed_${newNum}_2`);
                        $(this).find('.speed-r3').attr('name', `speed_observed_${newNum}_3`);
                        $(this).find('.speed-true').attr('name', 'speed_true_' + newNum);
                        $(this).find('.speed-error').attr('name', 'speed_error_' + newNum);
                        $(this).find('.speed-uncertainty').attr('name', 'speed_unc_' + newNum);
                    });
                    updateSpeedButtons();
                    renderSpeedStandardBudgetTable();
                }
            });

            $(document).ready(function() {
                updateSpeedButtons();
                $('#speedTableBody .speed-row').each(function() {
                    calculateSpeedRow($(this));
                });
            });
        })();

        function calculateSpeedRow(row) {
            let specified = parseFloat($(row).find('.speed-specified').val());
            let r1 = parseFloat($(row).find('.speed-r1').val());
            let r2 = parseFloat($(row).find('.speed-r2').val());
            let r3 = parseFloat($(row).find('.speed-r3').val());

            let readings = [r1, r2, r3].filter(v => !isNaN(v));

            if (!isNaN(specified) && readings.length > 0) {
                let B = readings.reduce((a, b) => a + b, 0) / readings.length;
                let F = specified;
                let stdInUnc = getSpeedStdUncertaintyPercent(B);
                let C = B * (stdInUnc / 100.0);
                let D = getSpeedCorrection(B);
                let E = B + D; // True Value
                let diff = F - E; // Error of UUC

                $(row).find('.speed-true').val(E.toFixed(2));
                $(row).find('.speed-error').val(diff.toFixed(2));

                let G = sampleStdev(readings) / Math.sqrt(readings.length);
                let I = C / 2.0;
                let J = C / Math.sqrt(3.0);
                let K = 0.1 / (2.0 * Math.sqrt(3.0));
                let L = 0.1 / Math.sqrt(3.0);

                let sumsq = Math.pow(G,2) + Math.pow(I,2) + Math.pow(J,2) + Math.pow(K,2) + Math.pow(L,2);
                let M = Math.sqrt(sumsq);
                let denom = Math.pow(G,4) / 4.0;
                let N = denom > 0 ? (Math.pow(M,4) / denom) : 100.0;
                let O = getTimeCoverageFactor(N);
                let P = M * O;

                $(row).find('.speed-uncertainty').val(P.toFixed(2));
            }

            renderSpeedStandardBudgetTable();
        }

        function renderSpeedStandardBudgetTable() {
            let tbody = $('#speedStandardBudgetTableBody');
            if (tbody.length === 0) return;
            tbody.empty();

            $('#speedTableBody .speed-row:visible').each(function(index) {
                let rowNum = index + 1;
                let specified = parseFloat($(this).find('.speed-specified').val());
                let r1 = parseFloat($(this).find('.speed-r1').val());
                let r2 = parseFloat($(this).find('.speed-r2').val());
                let r3 = parseFloat($(this).find('.speed-r3').val());
                let readings = [r1, r2, r3].filter(v => !isNaN(v));

                if (!isNaN(specified) && readings.length > 0) {
                    let B = readings.reduce((a, b) => a + b, 0) / readings.length;
                    let F = specified;
                    let stdInUnc = getSpeedStdUncertaintyPercent(B);
                    let C = B * (stdInUnc / 100.0);
                    let D = getSpeedCorrection(B);
                    let E = B + D;
                    let diff = F - E;

                    let G = sampleStdev(readings) / Math.sqrt(readings.length);
                    let I = C / 2.0;
                    let J = C / Math.sqrt(3.0);
                    let K = 0.1 / (2.0 * Math.sqrt(3.0));
                    let L = 0.1 / Math.sqrt(3.0);

                    let sumsq = Math.pow(G,2) + Math.pow(I,2) + Math.pow(J,2) + Math.pow(K,2) + Math.pow(L,2);
                    let M = Math.sqrt(sumsq);
                    let denom = Math.pow(G,4) / 4.0;
                    let N = denom > 0 ? (Math.pow(M,4) / denom) : 100.0;
                    let O = getTimeCoverageFactor(N);
                    let P = M * O;

                    let rowHtml = `
                        <tr>
                            <td class="font-weight-bold bg-light">Point ${rowNum}</td>
                            <td class="bg-light">${B.toFixed(2)}</td>
                            <td class="bg-light">${F.toFixed(2)}</td>
                            <td>${C.toFixed(4)}</td>
                            <td>${D.toFixed(2)}</td>
                            <td class="font-weight-bold text-success">${E.toFixed(2)}</td>
                            <td>${G.toFixed(4)}</td>
                            <td>${I.toFixed(4)}</td>
                            <td>${J.toFixed(4)}</td>
                            <td>${K.toFixed(4)}</td>
                            <td>${L.toFixed(4)}</td>
                            <td class="font-weight-bold text-teal">${M.toFixed(4)}</td>
                            <td>${Math.round(N)}</td>
                            <td>${O.toFixed(2)}</td>
                            <td class="font-weight-bold text-teal bg-light" style="font-size:12px;">${P.toFixed(2)}</td>
                            <td class="font-weight-bold text-danger">${diff.toFixed(2)}</td>
                        </tr>
                    `;
                    tbody.append(rowHtml);
                } else {
                    tbody.append(`<tr><td class="font-weight-bold bg-light">Point ${rowNum}</td><td colspan="15" class="text-muted">Enter readings</td></tr>`);
                }
            });
        }

        $(document).on('input', '.speed-specified, .speed-observed', function() {
            let row = $(this).closest('.speed-row');
            calculateSpeedRow(row);
        });

        // ============================================
        // TEMPERATURE ROWS - ADD/REMOVE & 3-READING ENGINE
        // ============================================
        (function() {
            let maxTempRows = 8;

            function updateTemperatureButtons() {
                let visibleRows = $('#temperatureTableBody .temperature-row:visible').length;

                if (visibleRows >= maxTempRows) {
                    $('#addTemperatureRow').hide();
                } else {
                    $('#addTemperatureRow').show();
                }

                $('.remove-temperature-row').hide();
                $('#temperatureTableBody .temperature-row:visible .remove-temperature-row').show();
                $('#temperatureTableBody .temperature-row[data-row="1"] .remove-temperature-row').hide();
            }

            $('#addTemperatureRow').on('click', function() {
                let visibleRows = $('#temperatureTableBody .temperature-row:visible').length;

                if (visibleRows < maxTempRows) {
                    let newRowNum = visibleRows + 1;

                    let newRow = `
                        <tr class="temperature-row" data-row="${newRowNum}">
                            <td class="text-center font-weight-bold">${newRowNum}</td>
                            <td><input type="number" step="0.1" name="temp_specified_${newRowNum}" class="form-control temp-specified" value="" placeholder="0.0" style="width:100%;"></td>
                            <td><input type="number" step="0.1" name="temp_observed_${newRowNum}_1" class="form-control temp-observed temp-r1" value="" placeholder="0.0" style="width:100%;"></td>
                            <td><input type="number" step="0.1" name="temp_observed_${newRowNum}_2" class="form-control temp-observed temp-r2" value="" placeholder="0.0" style="width:100%;"></td>
                            <td><input type="number" step="0.1" name="temp_observed_${newRowNum}_3" class="form-control temp-observed temp-r3" value="" placeholder="0.0" style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="temp_true_${newRowNum}" class="form-control temp-true bg-light" value="" readonly style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="temp_error_${newRowNum}" class="form-control temp-error bg-light" value="" readonly style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="temp_unc_${newRowNum}" class="form-control temp-uncertainty bg-light text-primary font-weight-bold" value="" readonly style="width:100%;"></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm remove-temperature-row" title="Remove this row">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    `;

                    $('#temperatureTableBody').append(newRow);
                    updateTemperatureButtons();
                }
            });

            $(document).on('click', '.remove-temperature-row', function() {
                let row = $(this).closest('.temperature-row');
                let rowNum = parseInt(row.data('row'));

                if (rowNum > 1) {
                    row.remove();
                    $('#temperatureTableBody .temperature-row').each(function(index) {
                        let newNum = index + 1;
                        $(this).find('td:first-child').text(newNum);
                        $(this).attr('data-row', newNum);
                        $(this).find('.temp-specified').attr('name', 'temp_specified_' + newNum);
                        $(this).find('.temp-r1').attr('name', `temp_observed_${newNum}_1`);
                        $(this).find('.temp-r2').attr('name', `temp_observed_${newNum}_2`);
                        $(this).find('.temp-r3').attr('name', `temp_observed_${newNum}_3`);
                        $(this).find('.temp-true').attr('name', 'temp_true_' + newNum);
                        $(this).find('.temp-error').attr('name', 'temp_error_' + newNum);
                        $(this).find('.temp-uncertainty').attr('name', 'temp_unc_' + newNum);
                    });
                    updateTemperatureButtons();
                }
            });

            $(document).ready(function() {
                updateTemperatureButtons();
                $('#temperatureTableBody .temperature-row').each(function() {
                    calculateTemperatureRow($(this));
                });
            });
        })();

        function getTempCorrection(B) {
            if (B < 11.0) return 0.177;
            if (B < 21.0) return 0.219;
            if (B < 31.0) return 0.329;
            if (B < 51.0) return 0.388;
            if (B < 81.0) return 0.579;
            return 0.729;
        }

        function calculateTemperatureRow(row) {
            let specified = parseFloat($(row).find('.temp-specified').val());
            let r1 = parseFloat($(row).find('.temp-r1').val());
            let r2 = parseFloat($(row).find('.temp-r2').val());
            let r3 = parseFloat($(row).find('.temp-r3').val());

            let readings = [r1, r2, r3].filter(v => !isNaN(v));

            if (!isNaN(specified) && readings.length > 0) {
                let B = readings.reduce((a, b) => a + b, 0) / readings.length;
                let F = specified;
                let C = 0.07;
                let D = getTempCorrection(B);
                let E = B - D; // Standard True Temp
                let diff = F - E; // Error of UUC

                $(row).find('.temp-true').val(E.toFixed(2));
                $(row).find('.temp-error').val(diff.toFixed(2));

                let G = sampleStdev(readings) / Math.sqrt(readings.length);
                let I = C / 2.0;
                let J = 0.25 * C / Math.sqrt(3.0);
                let K = 0.1 / (2.0 * Math.sqrt(3.0));
                let L = 0.1 / (2.0 * Math.sqrt(3.0));
                let M = 0.1 / Math.sqrt(3.0);
                let N = 0.1 / Math.sqrt(3.0);

                let sumsq = Math.pow(G,2) + Math.pow(I,2) + Math.pow(J,2) + Math.pow(K,2) + Math.pow(L,2) + Math.pow(M,2) + Math.pow(N,2);
                let O = Math.sqrt(sumsq);
                let denom = Math.pow(G,4) / 4.0;
                let P = denom > 0 ? (Math.pow(O,4) / denom) : 100.0;
                let Q = getTimeCoverageFactor(P);
                let R = O * Q;

                $(row).find('.temp-uncertainty').val(R.toFixed(2));
            }

            renderTemperatureStandardBudgetTable();
        }

        function renderTemperatureStandardBudgetTable() {
            let tbody = $('#temperatureStandardBudgetTableBody');
            if (tbody.length === 0) return;
            tbody.empty();

            $('#temperatureTableBody .temperature-row:visible').each(function(index) {
                let rowNum = index + 1;
                let specified = parseFloat($(this).find('.temp-specified').val());
                let r1 = parseFloat($(this).find('.temp-r1').val());
                let r2 = parseFloat($(this).find('.temp-r2').val());
                let r3 = parseFloat($(this).find('.temp-r3').val());
                let readings = [r1, r2, r3].filter(v => !isNaN(v));

                if (!isNaN(specified) && readings.length > 0) {
                    let B = readings.reduce((a, b) => a + b, 0) / readings.length;
                    let F = specified;
                    let C = 0.07;
                    let D = getTempCorrection(B);
                    let E = B - D;
                    let diff = F - E;

                    let G = sampleStdev(readings) / Math.sqrt(readings.length);
                    let I = C / 2.0;
                    let J = 0.25 * C / Math.sqrt(3.0);
                    let K = 0.1 / (2.0 * Math.sqrt(3.0));
                    let L = 0.1 / (2.0 * Math.sqrt(3.0));
                    let M = 0.1 / Math.sqrt(3.0);
                    let N = 0.1 / Math.sqrt(3.0);

                    let sumsq = Math.pow(G,2) + Math.pow(I,2) + Math.pow(J,2) + Math.pow(K,2) + Math.pow(L,2) + Math.pow(M,2) + Math.pow(N,2);
                    let O = Math.sqrt(sumsq);
                    let denom = Math.pow(G,4) / 4.0;
                    let P = denom > 0 ? (Math.pow(O,4) / denom) : 100.0;
                    let Q = getTimeCoverageFactor(P);
                    let R = O * Q;

                    let rowHtml = `
                        <tr>
                            <td class="font-weight-bold bg-light">Point ${rowNum}</td>
                            <td class="bg-light">${B.toFixed(2)}</td>
                            <td class="bg-light">${F.toFixed(1)}</td>
                            <td>${D.toFixed(3)}</td>
                            <td class="font-weight-bold">${E.toFixed(2)}</td>
                            <td>${G.toFixed(4)}</td>
                            <td>${I.toFixed(4)}</td>
                            <td>${J.toFixed(4)}</td>
                            <td>${K.toFixed(4)}</td>
                            <td>${L.toFixed(4)}</td>
                            <td>${M.toFixed(4)}</td>
                            <td>${N.toFixed(4)}</td>
                            <td class="font-weight-bold text-info">${O.toFixed(4)}</td>
                            <td>${Math.round(P)}</td>
                            <td>${Q.toFixed(2)}</td>
                            <td class="font-weight-bold text-primary bg-light">${R.toFixed(2)}</td>
                            <td class="font-weight-bold text-danger">${diff.toFixed(2)}</td>
                        </tr>
                    `;
                    tbody.append(rowHtml);
                } else {
                    tbody.append(`<tr><td class="font-weight-bold bg-light">Point ${rowNum}</td><td colspan="16" class="text-muted">Enter readings</td></tr>`);
                }
            });
        }

        $(document).on('input', '.temp-specified, .temp-observed', function() {
            let row = $(this).closest('tr');
            calculateTemperatureRow(row);
        });

        // ============================================
        // DIMENSION ROWS - ADD/REMOVE & 3-READING ENGINE
        // ============================================
        (function() {
            let maxDimRows = 8;

            function updateDimensionButtons() {
                let visibleRows = $('#dimensionTableBody .dimension-row:visible').length;

                if (visibleRows >= maxDimRows) {
                    $('#addDimensionRow').hide();
                } else {
                    $('#addDimensionRow').show();
                }

                $('.remove-dimension-row').hide();
                $('#dimensionTableBody .dimension-row:visible .remove-dimension-row').show();
                $('#dimensionTableBody .dimension-row[data-row="1"] .remove-dimension-row').hide();
            }

            $('#addDimensionRow').on('click', function() {
                let visibleRows = $('#dimensionTableBody .dimension-row:visible').length;

                if (visibleRows < maxDimRows) {
                    let newRowNum = visibleRows + 1;

                    let newRow = `
                        <tr class="dimension-row" data-row="${newRowNum}">
                            <td class="text-center font-weight-bold">${newRowNum}</td>
                            <td class="param-label">
                                <select name="dim_param_${newRowNum}" class="form-control dimension-param-select" style="width:100%;" onchange="toggleDimensionParamInput(this)">
                                    <option value="Canister Diameter(ISO)">Canister Diameter(ISO)</option>
                                    <option value="Canister Height(ISO)">Canister Height(ISO)</option>
                                    <option value="Canister Diameter(AATCC)">Canister Diameter(AATCC)</option>
                                    <option value="Canister Height(AATCC)">Canister Height(AATCC)</option>
                                    <option value="Steel Ball Dia">Steel Ball Dia</option>
                                    <option value="__custom__" selected>+ Add Custom...</option>
                                </select>
                                <input type="text" name="dim_param_custom_${newRowNum}" class="form-control dimension-param-custom" placeholder="Enter custom parameter" style="width:100%; display:block; margin-top:5px;" oninput="updateDimensionParamFromCustom(this)">
                            </td>
                            <td>
                                <div class="input-group-inline">
                                    <input type="number" step="0.01" name="dim_specified_${newRowNum}" class="form-control spec-input dimension-specified" value="0" placeholder="Spec">
                                    <span class="plus-minus">±</span>
                                    <input type="number" step="0.01" name="dim_tolerance_${newRowNum}" class="form-control tolerance-input dimension-tolerance" value="1" placeholder="Tol">
                                </div>
                            </td>
                            <td><input type="number" step="0.01" name="dim_observed_${newRowNum}_1" class="form-control dimension-observed dim-r1" value="0" style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="dim_observed_${newRowNum}_2" class="form-control dimension-observed dim-r2" value="0" style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="dim_observed_${newRowNum}_3" class="form-control dimension-observed dim-r3" value="0" style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="dim_true_${newRowNum}" class="form-control dimension-true bg-light" value="0" readonly style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="dim_error_${newRowNum}" class="form-control dimension-error bg-light" value="0" readonly style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="dim_unc_${newRowNum}" class="form-control dimension-uncertainty bg-light text-primary font-weight-bold" value="0" readonly style="width:100%;"></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm remove-dimension-row" title="Remove this row">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    `;

                    $('#dimensionTableBody').append(newRow);
                    updateDimensionButtons();
                }
            });

            $(document).on('click', '.remove-dimension-row', function() {
                let row = $(this).closest('.dimension-row');
                let rowNum = parseInt(row.data('row'));

                if (rowNum > 1) {
                    row.remove();
                    $('#dimensionTableBody .dimension-row').each(function(index) {
                        let newNum = index + 1;
                        $(this).find('td:first-child').text(newNum);
                        $(this).attr('data-row', newNum);
                        $(this).find('.dimension-param-select').attr('name', 'dim_param_' + newNum);
                        $(this).find('.dimension-param-custom').attr('name', 'dim_param_custom_' + newNum);
                        $(this).find('.dimension-specified').attr('name', 'dim_specified_' + newNum);
                        $(this).find('.dimension-tolerance').attr('name', 'dim_tolerance_' + newNum);
                        $(this).find('.dim-r1').attr('name', `dim_observed_${newNum}_1`);
                        $(this).find('.dim-r2').attr('name', `dim_observed_${newNum}_2`);
                        $(this).find('.dim-r3').attr('name', `dim_observed_${newNum}_3`);
                        $(this).find('.dimension-true').attr('name', 'dim_true_' + newNum);
                        $(this).find('.dimension-error').attr('name', 'dim_error_' + newNum);
                        $(this).find('.dimension-uncertainty').attr('name', 'dim_unc_' + newNum);
                    });
                    updateDimensionButtons();
                }
            });

            $(document).ready(function() {
                updateDimensionButtons();
                $('#dimensionTableBody .dimension-row').each(function() {
                    calculateDimensionRow($(this));
                });
            });
        })();

        function toggleDimensionParamInput(select) {
            let row = $(select).closest('.dimension-row');
            let customInput = row.find('.dimension-param-custom');

            if ($(select).val() === '__custom__') {
                customInput.show();
                customInput.focus();
                $(select).val('');
                let rowNum = row.data('row');
                customInput.attr('name', 'dim_param_' + rowNum);
                calculateDimensionRow(row);
            } else {
                customInput.hide();
                customInput.val('');
                let rowNum = row.data('row');
                customInput.attr('name', 'dim_param_custom_' + rowNum);
                calculateDimensionRow(row);
            }
        }

        function updateDimensionParamFromCustom(customInput) {
            let row = $(customInput).closest('.dimension-row');
            calculateDimensionRow(row);
        }

        function calculateDimensionRow(row) {
            let specified = parseFloat($(row).find('.dimension-specified').val());
            let r1 = parseFloat($(row).find('.dim-r1').val());
            let r2 = parseFloat($(row).find('.dim-r2').val());
            let r3 = parseFloat($(row).find('.dim-r3').val());

            let readings = [r1, r2, r3].filter(v => !isNaN(v));

            if (!isNaN(specified) && readings.length > 0) {
                let B = readings.reduce((a, b) => a + b, 0) / readings.length;
                let F = specified;
                let C = 0.01;
                let D = 0.03;
                let E = B - D; // True Value
                let diff = F - E; // Error of UUC

                $(row).find('.dimension-true').val(E.toFixed(2));
                $(row).find('.dimension-error').val(diff.toFixed(2));

                let G = sampleStdev(readings) / Math.sqrt(readings.length);
                let I = C / 2.0;
                let J = C / Math.sqrt(3.0);
                let K = 0.01 / Math.sqrt(3.0);
                let L = 0.01 / (2.0 * Math.sqrt(3.0));
                let M = (B * 2.0 * 11.5e-6) / Math.sqrt(3.0);
                let N = (B * 0.5 * 11.5e-6) / Math.sqrt(3.0);

                let sumsq = Math.pow(G,2) + Math.pow(I,2) + Math.pow(J,2) + Math.pow(K,2) + Math.pow(L,2) + Math.pow(M,2) + Math.pow(N,2);
                let O = Math.sqrt(sumsq);
                let denom = Math.pow(G,4) / 4.0;
                let P = denom > 0 ? (Math.pow(O,4) / denom) : 100.0;
                let Q = getTimeCoverageFactor(P);
                let R = O * Q;

                $(row).find('.dimension-uncertainty').val(R.toFixed(2));
            }

            renderDimensionStandardBudgetTable();
        }

        function renderDimensionStandardBudgetTable() {
            let tbody = $('#dimensionStandardBudgetTableBody');
            if (tbody.length === 0) return;
            tbody.empty();

            $('#dimensionTableBody .dimension-row:visible').each(function(index) {
                let rowNum = index + 1;
                let paramSelect = $(this).find('.dimension-param-select').val();
                let paramCustom = $(this).find('.dimension-param-custom').val();
                let param = (paramSelect === '__custom__' || !paramSelect) ? (paramCustom || `Item ${rowNum}`) : paramSelect;

                let specified = parseFloat($(this).find('.dimension-specified').val());
                let r1 = parseFloat($(this).find('.dim-r1').val());
                let r2 = parseFloat($(this).find('.dim-r2').val());
                let r3 = parseFloat($(this).find('.dim-r3').val());
                let readings = [r1, r2, r3].filter(v => !isNaN(v));

                if (!isNaN(specified) && readings.length > 0) {
                    let B = readings.reduce((a, b) => a + b, 0) / readings.length;
                    let F = specified;
                    let C = 0.01;
                    let D = 0.03;
                    let E = B - D;
                    let diff = F - E;

                    let G = sampleStdev(readings) / Math.sqrt(readings.length);
                    let I = C / 2.0;
                    let J = C / Math.sqrt(3.0);
                    let K = 0.01 / Math.sqrt(3.0);
                    let L = 0.01 / (2.0 * Math.sqrt(3.0));
                    let M = (B * 2.0 * 11.5e-6) / Math.sqrt(3.0);
                    let N = (B * 0.5 * 11.5e-6) / Math.sqrt(3.0);

                    let sumsq = Math.pow(G,2) + Math.pow(I,2) + Math.pow(J,2) + Math.pow(K,2) + Math.pow(L,2) + Math.pow(M,2) + Math.pow(N,2);
                    let O = Math.sqrt(sumsq);
                    let denom = Math.pow(G,4) / 4.0;
                    let P = denom > 0 ? (Math.pow(O,4) / denom) : 100.0;
                    let Q = getTimeCoverageFactor(P);
                    let R = O * Q;

                    let rowHtml = `
                        <tr>
                            <td class="font-weight-bold bg-light">Point ${rowNum}</td>
                            <td class="text-left font-weight-bold small">${param}</td>
                            <td class="bg-light">${B.toFixed(2)}</td>
                            <td class="bg-light">${F.toFixed(2)}</td>
                            <td>${D.toFixed(2)}</td>
                            <td class="font-weight-bold">${E.toFixed(2)}</td>
                            <td>${G.toFixed(4)}</td>
                            <td>${I.toFixed(4)}</td>
                            <td>${J.toFixed(4)}</td>
                            <td>${K.toFixed(4)}</td>
                            <td>${L.toFixed(4)}</td>
                            <td>${M.toFixed(6)}</td>
                            <td>${N.toFixed(6)}</td>
                            <td class="font-weight-bold text-info">${O.toFixed(4)}</td>
                            <td>${Math.round(P)}</td>
                            <td>${Q.toFixed(2)}</td>
                            <td class="font-weight-bold text-primary bg-light">${R.toFixed(2)}</td>
                            <td class="font-weight-bold text-danger">${diff.toFixed(2)}</td>
                        </tr>
                    `;
                    tbody.append(rowHtml);
                } else {
                    tbody.append(`<tr><td class="font-weight-bold bg-light">Point ${rowNum}</td><td colspan="17" class="text-muted">Enter readings</td></tr>`);
                }
            });
        }

        $(document).on('input', '.dimension-specified, .dimension-observed', function() {
            let row = $(this).closest('tr');
            calculateDimensionRow(row);
        });

        $(document).on('change', '.dimension-param-select', function() {
            let row = $(this).closest('tr');
            calculateDimensionRow(row);
        });

        $(document).on('input', '.dimension-param-custom', function() {
            let row = $(this).closest('tr');
            calculateDimensionRow(row);
        });

        // ============================================
        // VOLUME ROWS - ADD/REMOVE
        // ============================================
        (function() {
            let maxVolumeRows = 8;
            let currentVolumeRow = 3;

            function updateVolumeButtons() {
                let visibleRows = $('#volumeTableBody .volume-row:visible').length;

                if (visibleRows >= maxVolumeRows) {
                    $('#addVolumeRow').hide();
                } else {
                    $('#addVolumeRow').show();
                }

                $('.remove-volume-row').hide();
                $('#volumeTableBody .volume-row:visible .remove-volume-row').show();
                for (let i = 1; i <= 3; i++) {
                    $(`#volumeTableBody .volume-row[data-row="${i}"] .remove-volume-row`).hide();
                }
            }

            $('#addVolumeRow').on('click', function() {
                let visibleRows = $('#volumeTableBody .volume-row:visible').length;

                if (visibleRows < maxVolumeRows) {
                    currentVolumeRow++;
                    let newRowNum = currentVolumeRow;

                    let newRow = `
                        <tr class="volume-row" data-row="${newRowNum}">
                            <td>${newRowNum}</td>
                            <td class="param-label">
                                <div class="volume-param-wrapper">
                                    <select name="vol_param_${newRowNum}" class="form-control volume-param-select" style="width:100%;" onchange="toggleVolumeParamInput(this)">
                                        <option value="Canister(ISO)">Canister(ISO)</option>
                                        <option value="Canister(AATCC)">Canister(AATCC)</option>
                                        <option value="__custom__" selected>+ Add Custom...</option>
                                    </select>
                                    <input type="text" name="vol_param_custom_${newRowNum}" class="form-control volume-param-custom" placeholder="Enter custom parameter" style="width:100%; display:block; margin-top:5px;" oninput="updateVolumeParamFromCustom(this)">
                                </div>
                            </td>
                            <td>
                                <div class="input-group-inline">
                                    <input type="number" step="0.01" name="vol_specified_${newRowNum}" class="form-control spec-input volume-specified" value="0" placeholder="Spec">
                                    <span class="plus-minus">±</span>
                                    <input type="number" step="0.01" name="vol_tolerance_${newRowNum}" class="form-control tolerance-input volume-tolerance" value="1" placeholder="Tol">
                                </div>
                            </td>
                            <td><input type="number" step="0.01" name="vol_observed_${newRowNum}" class="form-control volume-observed" value="0" style="width:100%;"></td>
                            <td><input type="text" name="vol_error_${newRowNum}" class="form-control volume-error" value="" style="width:100%;" readonly></td>
                            <td><input type="text" name="vol_unc_${newRowNum}" class="form-control volume-uncertainty" value="--" style="width:100%;" readonly></td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-volume-row" title="Remove this row">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;

                    $('#volumeTableBody').append(newRow);
                    updateVolumeButtons();
                    let newRowElement = $(`#volumeTableBody .volume-row[data-row="${newRowNum}"]`);
                    calculateVolumeError(newRowElement);
                }
            });

            $(document).on('click', '.remove-volume-row', function() {
                let row = $(this).closest('.volume-row');
                let rowNum = parseInt(row.data('row'));

                if (rowNum > 3) {
                    row.remove();
                    $('#volumeTableBody .volume-row').each(function(index) {
                        let newNum = index + 1;
                        $(this).find('td:first-child').text(newNum);
                        $(this).attr('data-row', newNum);
                        $(this).find('.volume-param-select').attr('name', 'vol_param_' + newNum);
                        $(this).find('.volume-param-custom').attr('name', 'vol_param_custom_' + newNum);
                        $(this).find('.volume-specified').attr('name', 'vol_specified_' + newNum);
                        $(this).find('.volume-tolerance').attr('name', 'vol_tolerance_' + newNum);
                        $(this).find('.volume-observed').attr('name', 'vol_observed_' + newNum);
                        $(this).find('.volume-error').attr('name', 'vol_error_' + newNum);
                        $(this).find('.volume-uncertainty').attr('name', 'vol_unc_' + newNum);
                    });
                    updateVolumeButtons();
                }
            });

            $(document).ready(function() {
                updateVolumeButtons();
                $('.volume-error').each(function() {
                    let row = $(this).closest('tr');
                    calculateVolumeError(row);
                });
            });
        })();

        function toggleVolumeParamInput(select) {
            let row = $(select).closest('.volume-row');
            let customInput = row.find('.volume-param-custom');

            if ($(select).val() === '__custom__') {
                customInput.show();
                customInput.focus();
                $(select).val('');
                let rowNum = row.data('row');
                customInput.attr('name', 'vol_param_' + rowNum);
                calculateVolumeError(row);
            } else {
                customInput.hide();
                customInput.val('');
                let rowNum = row.data('row');
                customInput.attr('name', 'vol_param_custom_' + rowNum);
                calculateVolumeError(row);
            }
        }

        function updateVolumeParamFromCustom(customInput) {
            let row = $(customInput).closest('.volume-row');
            calculateVolumeError(row);
        }

        function calculateVolumeError(row) {
            let specified = parseFloat($(row).find('.volume-specified').val()) || 0;
            let observed = parseFloat($(row).find('.volume-observed').val()) || 0;

            if (specified && observed) {
                let diff = observed - specified;
                $(row).find('.volume-error').val(diff.toFixed(2));
                $(row).find('.volume-uncertainty').val('--');
            }
        }

        $(document).on('input', '.volume-specified, .volume-observed', function() {
            let row = $(this).closest('tr');
            calculateVolumeError(row);
        });

        $(document).on('change', '.volume-param-select', function() {
            let row = $(this).closest('tr');
            calculateVolumeError(row);
        });

        $(document).on('input', '.volume-param-custom', function() {
            let row = $(this).closest('tr');
            calculateVolumeError(row);
        });

        // ============================================
        // PRESSURE CALCULATION (EXCEL GUM FORMULA)
        // ============================================
        const PRESSURE_CONVERSIONS_TO_BAR = {
            'bar': 1.0,
            'kPa': 0.01,
            'Pa': 0.00001,
            'MPa': 10.0,
            'psi': 0.0689475729,
            'kg/cm²': 0.980665,
            'kg/cm2': 0.980665,
            'mbar': 0.001,
            'mmHg': 0.00133322387
        };

        function getPressureDecimals(unit) {
            switch (unit) {
                case 'bar': case 'kg/cm²': case 'kg/cm2': return 4;
                case 'MPa': return 5;
                case 'kPa': case 'psi': case 'mbar': case 'mmHg': return 2;
                case 'Pa': return 0;
                default: return 4;
            }
        }

        function toPressureBar(val, unit) {
            return val * (PRESSURE_CONVERSIONS_TO_BAR[unit] || 1.0);
        }

        function fromPressureBar(valInBar, unit) {
            return valInBar / (PRESSURE_CONVERSIONS_TO_BAR[unit] || 1.0);
        }

        function calculateAllPressureRows() {
            let currentUnit = $('#pressure_unit').val() || 'bar';
            let decimals = getPressureDecimals(currentUnit);

            // Step 1: Find zero-point hysteresis |M2 - M1| from the row where UUC = 0
            let zeroHysInBar = 0.0;
            $('#pressureTableBody .pressure-row:visible').each(function() {
                let uucRaw = $(this).find('.pressure-uuc').val();
                let m1Raw  = $(this).find('.pressure-std-up').val();
                let m2Raw  = $(this).find('.pressure-std-down').val();
                if (uucRaw !== '' && m1Raw !== '' && m2Raw !== '') {
                    let uucVal = parseFloat(uucRaw);
                    if (!isNaN(uucVal) && toPressureBar(uucVal, currentUnit) === 0) {
                        let m1v = parseFloat(m1Raw) || 0;
                        let m2v = parseFloat(m2Raw) || 0;
                        zeroHysInBar = Math.abs(toPressureBar(m2v, currentUnit) - toPressureBar(m1v, currentUnit));
                        return false; // break
                    }
                }
            });

            // Step 2: Calculate each row
            $('#pressureTableBody .pressure-row:visible').each(function() {
                let uucRaw = $(this).find('.pressure-uuc').val();
                let m1Raw  = $(this).find('.pressure-std-up').val();
                let m2Raw  = $(this).find('.pressure-std-down').val();

                if ((uucRaw === '' || uucRaw === undefined) &&
                    (m1Raw  === '' || m1Raw  === undefined) &&
                    (m2Raw  === '' || m2Raw  === undefined)) {
                    $(this).find('.pressure-mean').val('');
                    $(this).find('.pressure-error').val('');
                    $(this).find('.pressure-hysteresis').val('');
                    $(this).find('.pressure-uncertainty').val('');
                    return;
                }

                let uuc = (!isNaN(parseFloat(uucRaw)) ? parseFloat(uucRaw) : 0);
                let m1  = (!isNaN(parseFloat(m1Raw))  ? parseFloat(m1Raw)  : 0);
                let m2  = (!isNaN(parseFloat(m2Raw))  ? parseFloat(m2Raw)  : 0);

                let uuc_b  = toPressureBar(uuc, currentUnit);
                let m1_b   = toPressureBar(m1,  currentUnit);
                let m2_b   = toPressureBar(m2,  currentUnit);

                let mean_b = (m1_b + m2_b) / 2.0;
                let err_b  = uuc_b - mean_b;
                let hys_b  = Math.abs(m2_b - m1_b);

                $(this).find('.pressure-mean').val(fromPressureBar(mean_b, currentUnit).toFixed(decimals));
                $(this).find('.pressure-error').val(fromPressureBar(err_b,  currentUnit).toFixed(decimals));
                $(this).find('.pressure-hysteresis').val(fromPressureBar(hys_b, currentUnit).toFixed(decimals));

                // Row 1 (UUC=0, M1=0, M2=0) shows ---
                if (uuc_b === 0 && m1_b === 0 && m2_b === 0) {
                    $(this).find('.pressure-uncertainty').val('---');
                    return;
                }

                // GUM uncertainty budget (all in bar)
                // u_std: from standard certificate (C_n/k), using 0.0053 for ≤2 bar, 0.0051 above
                let u_std  = (uuc_b <= 2.0 ? 0.0053 : 0.0051) / 2.0;
                // u_res: resolution of standard = 0.001 bar
                let u_res  = 0.001 / (2.0 * Math.sqrt(3.0));
                // u_zero: zero deviation (from first-point hysteresis)
                let u_zero = zeroHysInBar / (2.0 * Math.sqrt(3.0));
                // u_hys: hysteresis at this point
                let u_hys  = hys_b / (2.0 * Math.sqrt(3.0));
                // u_rep: repeatability (assumed 0 for single pass)
                let u_rep  = 0.0;

                let uc    = Math.sqrt(u_std*u_std + u_res*u_res + u_zero*u_zero + u_hys*u_hys + u_rep*u_rep);
                let U_bar = 2.0 * uc;
                $(this).find('.pressure-uncertainty').val(fromPressureBar(U_bar, currentUnit).toFixed(decimals));
            });
        }

        (function() {
            let maxPressureRows = 8;
            let currentPressureRow = 5;
            let previousPressureUnit = 'bar';

            function updatePressureButtons() {
                let visibleRows = $('#pressureTableBody .pressure-row:visible').length;
                if (visibleRows >= maxPressureRows) $('#addPressureRow').hide();
                else $('#addPressureRow').show();
                $('.remove-pressure-row').hide();
                $('#pressureTableBody .pressure-row:visible .remove-pressure-row').show();
                $('#pressureTableBody .pressure-row[data-row="1"] .remove-pressure-row').hide();
            }

            $('#pressure_unit').on('change', function() {
                let newUnit = $(this).val() || 'bar';
                let oldUnit = previousPressureUnit;
                if (oldUnit === newUnit) return;
                let ratio = (PRESSURE_CONVERSIONS_TO_BAR[oldUnit] || 1.0) / (PRESSURE_CONVERSIONS_TO_BAR[newUnit] || 1.0);
                let decimals = getPressureDecimals(newUnit);

                $('#pressureTableBody .pressure-row').each(function() {
                    ['.pressure-uuc', '.pressure-std-up', '.pressure-std-down'].forEach(function(cls) {
                        let inp = $(this).find(cls);
                        let v = parseFloat(inp.val());
                        if (!isNaN(v)) inp.val(decimals === 0 ? Math.round(v * ratio) : Number((v * ratio).toFixed(decimals)));
                    }.bind(this));
                });

                $('.pressure-unit-label').text(newUnit);
                previousPressureUnit = newUnit;
                calculateAllPressureRows();
            });

            $('#addPressureRow').on('click', function() {
                let visibleRows = $('#pressureTableBody .pressure-row:visible').length;
                if (visibleRows < maxPressureRows) {
                    currentPressureRow++;
                    let n = currentPressureRow;
                    let cu = $('#pressure_unit').val() || 'bar';
                    let d  = getPressureDecimals(cu);
                    let tr = `
                        <tr class="pressure-row" data-row="${n}">
                            <td class="font-weight-bold text-center align-middle">${n}</td>
                            <td><input type="number" step="any" name="pressure_uuc_${n}" class="form-control pressure-uuc" value="${fromPressureBar(n*2.0,cu).toFixed(d)}" style="width:100%;"></td>
                            <td><input type="number" step="any" name="pressure_std_up_${n}" class="form-control pressure-std-up" value="${fromPressureBar(n*2.0-0.005,cu).toFixed(d)}" style="width:100%;"></td>
                            <td><input type="number" step="any" name="pressure_std_down_${n}" class="form-control pressure-std-down" value="${fromPressureBar(n*2.0-0.003,cu).toFixed(d)}" style="width:100%;"></td>
                            <td><input type="text" name="pressure_mean_${n}" class="form-control pressure-mean" value="" style="width:100%;background:#f8fafc;" readonly></td>
                            <td><input type="text" name="pressure_error_${n}" class="form-control pressure-error" value="" style="width:100%;background:#f8fafc;" readonly></td>
                            <td><input type="text" name="pressure_hysteresis_${n}" class="form-control pressure-hysteresis" value="" style="width:100%;background:#f8fafc;" readonly></td>
                            <td><input type="text" name="pressure_unc_${n}" class="form-control pressure-uncertainty" value="" style="width:100%;background:#f8fafc;" readonly></td>
                            <td class="text-center align-middle">
                                <button type="button" class="btn btn-danger btn-sm remove-pressure-row"><i class="fas fa-times"></i></button>
                            </td>
                        </tr>`;
                    $('#pressureTableBody').append(tr);
                    updatePressureButtons();
                    calculateAllPressureRows();
                }
            });

            $(document).on('click', '.remove-pressure-row', function() {
                let row = $(this).closest('.pressure-row');
                if (parseInt(row.data('row')) > 1) {
                    row.remove();
                    $('#pressureTableBody .pressure-row').each(function(i) {
                        let n = i + 1;
                        $(this).find('td:first-child').text(n);
                        $(this).attr('data-row', n);
                    });
                    updatePressureButtons();
                    calculateAllPressureRows();
                }
            });

            $(document).on('input change keyup', '.pressure-uuc, .pressure-std-up, .pressure-std-down', function() {
                calculateAllPressureRows();
            });

            $(document).ready(function() {
                updatePressureButtons();
                calculateAllPressureRows();
            });
        })();

        // ============================================
        // REMARKS - ADD/REMOVE ROWS
        // ============================================
        (function() {
            let maxRemarkRows = 50;
            let currentRemarkRow = 8;

            function updateRemarkButtons() {
                let visibleRows = $('#remarksTableBody .remark-row:visible').length;

                if (visibleRows >= maxRemarkRows) {
                    $('#addRemarkRow').hide();
                } else {
                    $('#addRemarkRow').show();
                }

                $('.remove-remark-row').show();

                if (visibleRows <= 1) {
                    $('#remarksTableBody .remark-row:visible .remove-remark-row').hide();
                }
            }

            $('#addRemarkRow').on('click', function() {
                let visibleRows = $('#remarksTableBody .remark-row:visible').length;

                if (visibleRows < maxRemarkRows) {
                    currentRemarkRow++;
                    let newRowNum = currentRemarkRow;

                    let newRow = `
                        <tr class="remark-row" data-row="${newRowNum}">
                            <td>${newRowNum}</td>
                            <td>
                                <input type="text" name="remark_${newRowNum}" class="form-control remark-text" placeholder="Enter remark here..." style="width:100%;">
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;

                    $('#remarksTableBody').append(newRow);
                    updateRemarkButtons();
                }
            });

            $(document).on('click', '.remove-remark-row', function() {
                let row = $(this).closest('.remark-row');
                let rowNum = parseInt(row.data('row'));
                let visibleRows = $('#remarksTableBody .remark-row:visible').length;

                if (visibleRows <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Cannot Remove',
                        text: 'You must have at least one remark.',
                        timer: 2000,
                        showConfirmButton: true
                    });
                    return;
                }

                row.remove();

                $('#remarksTableBody .remark-row').each(function(index) {
                    let newNum = index + 1;
                    $(this).find('td:first-child').text(newNum);
                    $(this).attr('data-row', newNum);
                    $(this).find('.remark-text').attr('name', 'remark_' + newNum);
                });

                currentRemarkRow = $('#remarksTableBody .remark-row').length;
                updateRemarkButtons();
            });

            $(document).ready(function() {
                updateRemarkButtons();
            });
        })();

        // ============================================
        // CERTIFICATE NUMBER GENERATION & LIVE SYNC
        // ============================================
        function generateCertNumber() {
            let companyId = $('#company_id').val();
            let orderId = $('#order_id').val();
            let calibDate = $('#calibration_date').val();

            $.ajax({
                url: '{{ route("certificates.get-next-number") }}',
                method: 'GET',
                data: {
                    company_id: companyId,
                    order_id: orderId,
                    calibration_date: calibDate
                },
                success: function(response) {
                    if (response.success || response.receipt_no) {
                        $('#receipt_no').val(response.receipt_no);
                        if (!$('#edit_cert_number').is(':checked')) {
                            $('#certificate_number').val(response.certificate_number);
                            $('#certificate_number_prefix').val(response.prefix);
                            $('#certificate_number_suffix').val(response.suffix);
                            if (window.CertAuditTracker) {
                                CertAuditTracker.updateCertBadge(response.certificate_number);
                            }
                        }
                        if (response.company) {
                            if (response.company.id && !$('#company_id').val()) {
                                $('#company_id').val(response.company.id).trigger('change.select2');
                            }
                            if (response.company.address && !$('#company_address').val()) {
                                $('#company_address').val(response.company.address);
                            }
                        }
                    }
                }
            });
        }

        window.fetchCertificateNumbers = generateCertNumber;

        $('#edit_cert_number').on('change', function() {
            if ($(this).is(':checked')) {
                $('#certificate_number').prop('readonly', false).focus().css('background', '#ffffff');
            } else {
                $('#certificate_number').prop('readonly', true).css('background', '#f8fafc');
                generateCertNumber();
            }
        });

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
                        return;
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

        // When Link Order changes
        $('#order_id').on('change', function() {
            let selected = $(this).find(':selected');
            let orderText = selected.text().trim();
            let compId = selected.attr('data-company-id') || selected.data('company-id');
            let compAddress = selected.attr('data-company-address') || selected.data('company-address');
            let taskId = selected.attr('data-task-id') || selected.data('task-id');
            let orderDate = selected.attr('data-order-date') || selected.data('order-date');
            let receiptNo = selected.attr('data-receipt-no') || selected.data('receipt-no');
            let challanNo = selected.attr('data-challan-no') || selected.data('challan-no');
            let challanDate = selected.attr('data-challan-date') || selected.data('challan-date');
            let certNum = selected.attr('data-cert-num') || selected.data('cert-num');

            $('#task_id').val(taskId || '');

            if ($(this).val()) {
                CertAuditTracker.addEvent('Linked Order Selected', orderText, 'fa-shopping-cart', 'primary', '#cce5ff', 'order_' + $(this).val());
            }

            if (compId) {
                $('#company_id').val(compId).trigger('change.select2');
            }
            if (compAddress) {
                $('#company_address').val(compAddress);
            } else if (compId) {
                let compOpt = $('#company_id').find(`option[value="${compId}"]`);
                let addr = compOpt.attr('data-address') || compOpt.data('address');
                if (addr) {
                    $('#company_address').val(addr);
                }
            }

            if (orderDate) {
                $('#calibration_date').val(orderDate);
                $('#receipt_date').val(orderDate);
            }
            if (receiptNo) {
                $('#receipt_no').val(receiptNo);
            }
            if (challanNo) {
                $('#challan_no').val(challanNo);
            }
            if (challanDate) {
                $('#challan_date').val(challanDate);
            }
            if (certNum && !$('#edit_cert_number').is(':checked')) {
                $('#certificate_number').val(certNum);
                CertAuditTracker.updateCertBadge(certNum);
            }
            generateCertNumber();
        });

        // When Company changes
        $('#company_id').on('change', function() {
            let selected = $(this).find(':selected');
            let compName = selected.text().trim();
            let address = selected.attr('data-address') || selected.data('address');
            if ($(this).val()) {
                CertAuditTracker.addEvent('Company Selected', compName, 'fa-building', 'info', '#d1ecf1', 'comp_' + $(this).val());
            }
            if (address) {
                $('#company_address').val(address);
            }
            generateCertNumber();
        });

        $('#calibration_date').on('change', function() {
            let dt = $(this).val();
            CertAuditTracker.addEvent('Calibration Date Set', dt, 'fa-calendar-alt', 'warning', '#fff3cd', 'cal_date_' + dt);
            generateCertNumber();
        });

        $('#certificateForm').on('submit', function(e) {
            let orderId = $('#order_id').val();
            let taskId = $('#task_id').val();
            if (!orderId && !taskId) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Pending Task Required',
                    text: 'Please search and select a Pending Task before saving the certificate.',
                    confirmButtonColor: '#2563eb'
                });
                return false;
            }
            let certNum = $('#certificate_number').val() || 'In Progress';
            CertAuditTracker.addEvent('Submitting Certificate', 'Saving record #' + certNum + ' to database', 'fa-save', 'success', '#d4edda');
        });

        // ============================================
        // DOCUMENT READY - MAIN
        // ============================================
        $(document).ready(function() {
            if ($('#order_id').val()) {
                $('#order_id').trigger('change');
            } else if ($('#company_id').val()) {
                $('#company_id').trigger('change');
            } else {
                generateCertNumber();
            }
        });

        // ============================================
        // PDF GENERATION - PREVIEW & DOWNLOAD
        // ============================================
        function generatePDF() {
            let orderId = $('#order_id').val();
            let taskId = $('#task_id').val();
            if (!orderId && !taskId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pending Task Required',
                    text: 'Please search and select a Pending Task before generating the certificate.',
                    confirmButtonColor: '#2563eb'
                });
                return;
            }

            let selectedCount = $('.standard-param-checkbox:checked').length;
            if (selectedCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Parameter Selected',
                    text: 'Please select at least one calibration parameter (Speed, Time, Length, or Temperature) to generate the certificate.',
                    confirmButtonColor: '#2563eb'
                });
                return;
            }

            Swal.fire({
                title: '<i class="fas fa-file-pdf text-danger"></i> PDF Header & Watermark Options',
                html: `
                    <p class="text-muted" style="font-size:14px; margin-bottom:16px;">
                        Select which header logos & watermark to include in the generated Certificate PDF:
                    </p>
                    <div style="text-align:left; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px;">
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="swal_left_logo" checked>
                            <label class="custom-control-label font-weight-bold text-dark" for="swal_left_logo" style="cursor:pointer; font-size:14px;">
                                <i class="fas fa-shield-alt text-primary mr-1"></i> Show Left Logo (PCSL Company Logo)
                            </label>
                            <div class="text-muted ml-4" style="font-size:12px;">Top-left company logo on all pages</div>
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
                            <div class="text-muted ml-4" style="font-size:12px;">Top-right accreditation logo on all pages</div>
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
            const certData = getCertificateData();
            var formData = new FormData(document.getElementById('certificateForm'));

            // Append selected parameters
            formData.set('selected_parameters', JSON.stringify(certData.selected_parameters));

            // Append collected structured data as JSON
            formData.set('standard_instruments', JSON.stringify(certData.standard_instruments));
            formData.set('remarks', JSON.stringify(certData.remarks));
            formData.set('notes', JSON.stringify(certData.notes));
            formData.set('time_data', JSON.stringify(certData.time_data));
            formData.set('speed_data', JSON.stringify(certData.speed_data));
            formData.set('temperature_data', JSON.stringify(certData.temperature_data));
            formData.set('dimension_data', JSON.stringify(certData.dimension_data));
            formData.set('volume_data', JSON.stringify(certData.volume_data));
            formData.set('pressure_data', JSON.stringify(certData.pressure_data));

            // Set explicit string values
            formData.set('certificate_number', certData.certificate_number);
            formData.set('company_name', certData.company_name);
            formData.set('company_address', certData.company_address);
            formData.set('reference_standard', certData.reference_standard);

            // Logo & watermark permissions
            formData.set('include_left_logo', leftLogo);
            formData.set('include_right_logo', rightLogo);
            formData.set('include_header_title', headerTitle !== undefined ? headerTitle : '1');
            formData.set('include_watermark', watermark !== undefined ? watermark : '1');
            formData.set('include_company_address', companyAddress !== undefined ? companyAddress : '1');

            // Show loading spinner
            Swal.fire({
                title: '<i class="fas fa-file-pdf" style="color:#dc3545;"></i> Generating PDF Preview...',
                html: '<p>Please wait while we generate your certificate PDF.</p><br><div class="spinner-border text-danger"></div>',
                allowOutsideClick: false,
                showConfirmButton: false
            });

            $.ajax({
                url: '{{ route("speedtimetemplength.preview-from-form") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        Swal.close();
                        showPDFPreviewModal(response.preview_url, response.download_url, response.cert_number);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'PDF Generation Failed',
                            text: response.message || 'Unknown error occurred.',
                        });
                    }
                },
                error: function(xhr) {
                    var msg = 'Server error occurred.';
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
                                    <h5 class="modal-title font-weight-bold"><i class="fas fa-file-pdf mr-2"></i> Calibration Certificate Preview <small class="text-white-50 ml-2">(Cert No: <span id="modalCertNum"></span>)</small></h5>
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

        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' || e.keyCode === 27) {
                closePDFPreviewModal();
            }
        });

        window.generatePDF = generatePDF;
        window.processPDFGeneration = processPDFGeneration;
        window.showPDFPreviewModal = showPDFPreviewModal;
        window.closePDFPreviewModal = closePDFPreviewModal;

        // ============================================
        // GET CERTIFICATE DATA FROM FORM
        // ============================================
        function getCertificateData() {
            // Get standard instruments data from table
            let standardInstruments = [];
            $('#weightSetsBody .weight-set-row:visible').each(function() {
                let row = $(this);
                let stdSelect = row.find('.weight-select');
                let stdName = stdSelect.find(':selected').text().trim();
                let srId = row.find('.weight-sr-input').val() || '';
                let traceability = row.find('.weight-traceability-input').val() || '';
                let validUpto = row.find('.weight-valid-upto-input').val() || '';

                if (stdSelect.val() && srId) {
                    standardInstruments.push({
                        name: stdName.replace(/\s*\(.*?\)$/, '').trim() || stdName,
                        sr_id: srId,
                        traceability: traceability,
                        valid_upto: validUpto
                    });
                }
            });

            // Fallback to standardInstrumentsBody if populated
            if (standardInstruments.length === 0) {
                $('#standardInstrumentsBody .standard-instrument-row:visible').each(function() {
                    let row = $(this);
                    let isChecked = row.find('.standard-checkbox').prop('checked');
                    if (isChecked) {
                        standardInstruments.push({
                            name: row.find('.standard-name').val() || '',
                            sr_id: row.find('.standard-sr-id').val() || '',
                            traceability: row.find('.standard-traceability').val() || '',
                            valid_upto: row.find('.standard-valid-upto').val() || ''
                        });
                    }
                });
            }

            // Get remarks data
            let remarks = [];
            $('#remarksTableBody .remark-row:visible').each(function() {
                let text = $(this).find('.remark-text').val() || '';
                if (text.trim()) {
                    remarks.push(text.trim());
                }
            });

            // Get notes data
            let notes = [];
            $('#notesTableBody .note-row:visible').each(function() {
                let text = $(this).find('.note-text').val() || '';
                if (text.trim()) {
                    notes.push(text.trim());
                }
            });

            // Get Selected Parameters
            let selectedParameters = [];
            $('.standard-param-checkbox:checked').each(function() {
                let val = $(this).val();
                if (val && selectedParameters.indexOf(val) === -1) {
                    selectedParameters.push(val);
                }
            });

            let isTimeSelected = selectedParameters.indexOf('time') !== -1;
            let isSpeedSelected = selectedParameters.indexOf('speed') !== -1;
            let isTempSelected = selectedParameters.indexOf('temperature') !== -1;
            let isDimSelected = selectedParameters.indexOf('dimension') !== -1;

            // Get Time data (3 readings per calibration point)
            let timeData = [];
            if (isTimeSelected) {
                let timePoints = [];
                $('#timeTableBody .time-point-row').each(function() {
                    let pt = parseInt($(this).data('point'));
                    if (pt && timePoints.indexOf(pt) === -1) timePoints.push(pt);
                });
                timePoints.forEach(function(pt) {
                    let pointRows = $(`#timeTableBody .time-point-row.time-point-${pt}`);
                    let pointLabel = pointRows.first().find('.time-point-label').val() || `Reading ${pt}`;
                    let unc = pointRows.first().find('.time-uncertainty').val() || '';
                    pointRows.each(function() {
                        let sub = $(this).data('sub');
                        let spec = $(this).find('.time-specified').val() || '';
                        let obs = $(this).find('.time-observed').val() || '';
                        let err = $(this).find('.time-error').val() || '';
                        if (spec || obs) {
                            timeData.push({
                                point: pt,
                                sub: sub,
                                parameter: pointLabel,
                                point_label: pointLabel,
                                specified: spec,
                                observed: obs,
                                error: err,
                                uncertainty: unc
                            });
                        }
                    });
                });
            }

            // Get Speed data (3 readings per point)
            let speedData = [];
            if (isSpeedSelected) {
                $('#speedTableBody .speed-row:visible').each(function() {
                    let row = $(this);
                    let spec = row.find('.speed-specified').val() || '';
                    let r1 = row.find('.speed-r1').val() || '';
                    let r2 = row.find('.speed-r2').val() || '';
                    let r3 = row.find('.speed-r3').val() || '';
                    let trueVal = row.find('.speed-true').val() || '';
                    let err = row.find('.speed-error').val() || '';
                    let unc = row.find('.speed-uncertainty').val() || '';
                    if (spec || r1) {
                        speedData.push({
                            specified: spec,
                            r1: r1,
                            r2: r2,
                            r3: r3,
                            observed: trueVal || r1,
                            true_value: trueVal,
                            error: err,
                            uncertainty: unc
                        });
                    }
                });
            }

            // Get Temperature data (3 readings per point)
            let temperatureData = [];
            if (isTempSelected) {
                $('#temperatureTableBody .temperature-row:visible').each(function() {
                    let row = $(this);
                    let spec = row.find('.temp-specified').val() || '';
                    let r1 = row.find('.temp-r1').val() || '';
                    let r2 = row.find('.temp-r2').val() || '';
                    let r3 = row.find('.temp-r3').val() || '';
                    let trueVal = row.find('.temp-true').val() || '';
                    let err = row.find('.temp-error').val() || '';
                    let unc = row.find('.temp-uncertainty').val() || '';
                    if (spec || r1) {
                        temperatureData.push({
                            specified: spec,
                            r1: r1,
                            r2: r2,
                            r3: r3,
                            observed: trueVal || r1,
                            true_value: trueVal,
                            error: err,
                            uncertainty: unc
                        });
                    }
                });
            }

            // Get Dimension data (3 readings per point)
            let dimensionData = [];
            if (isDimSelected) {
                $('#dimensionTableBody .dimension-row:visible').each(function() {
                    let row = $(this);
                    let paramSelect = row.find('.dimension-param-select');
                    let customInput = row.find('.dimension-param-custom');
                    let parameter = paramSelect.val() || '';
                    if (customInput.is(':visible') && customInput.val()) {
                        parameter = customInput.val();
                    }
                    let spec = row.find('.dimension-specified').val() || '';
                    let tol = row.find('.dimension-tolerance').val() || '';
                    let r1 = row.find('.dim-r1').val() || '';
                    let r2 = row.find('.dim-r2').val() || '';
                    let r3 = row.find('.dim-r3').val() || '';
                    let trueVal = row.find('.dimension-true').val() || '';
                    let err = row.find('.dimension-error').val() || '';
                    let unc = row.find('.dimension-uncertainty').val() || '';
                    if (parameter || spec || r1) {
                        dimensionData.push({
                            parameter: parameter,
                            specified: spec,
                            tolerance: tol,
                            r1: r1,
                            r2: r2,
                            r3: r3,
                            observed: trueVal || r1,
                            true_value: trueVal,
                            error: err,
                            uncertainty: unc
                        });
                    }
                });
            }

            // Get Volume data
            let volumeData = [];
            $('#volumeTableBody .volume-row:visible').each(function() {
                let row = $(this);
                let paramSelect = row.find('.volume-param-select');
                let customInput = row.find('.volume-param-custom');
                let parameter = paramSelect.val() || '';
                if (customInput.is(':visible') && customInput.val()) {
                    parameter = customInput.val();
                }
                volumeData.push({
                    parameter: parameter,
                    specified: row.find('.volume-specified').val() || '',
                    tolerance: row.find('.volume-tolerance').val() || '',
                    observed: row.find('.volume-observed').val() || '',
                    error: row.find('.volume-error').val() || ''
                });
            });

            // Get Pressure data
            let pressureData = [];
            let pressureUnit = $('#pressure_unit').val() || 'bar';
            $('#pressureTableBody .pressure-row:visible').each(function() {
                let row = $(this);
                pressureData.push({
                    uuc:         row.find('.pressure-uuc').val()         || '',
                    std_up:      row.find('.pressure-std-up').val()      || '',
                    std_down:    row.find('.pressure-std-down').val()    || '',
                    mean:        row.find('.pressure-mean').val()        || '',
                    error:       row.find('.pressure-error').val()       || '',
                    hysteresis:  row.find('.pressure-hysteresis').val()  || '',
                    uncertainty: row.find('.pressure-uncertainty').val() || ''
                });
            });
            pressureData = { rows: pressureData, unit: pressureUnit };

            return {
                certificate_number: $('#certificate_number').val() || $('#certificate_number_prefix').val() + $('#certificate_number_suffix').val(),
                calibration_date: $('#calibration_date').val() || '',
                issue_date: $('#issue_date').val() || '',
                next_calibration_date: $('#next_calibration_date').val() || '',
                company_name: $('#company_id option:selected').text() || '',
                company_address: $('input[name="company_address"]').val() || '',
                receipt_no: $('#receipt_no').val() || '',
                receipt_date: $('input[name="receipt_date"]').val() || '',
                calibrated_at: $('#calibrated_at').val() || '',
                condition_on_receipt: $('select[name="condition_on_receipt"]').val() || '',
                location: $('input[name="location"]').val() || '',
                equipment_description: $('input[name="equipment_description"]').val() || '',
                make: $('input[name="make"]').val() || '',
                range: $('#range').val() || 'As per Report',
                range_min: $('#range_min').val() || '',
                range_min_unit: $('#range_min_unit').val() || '',
                range_max: $('#range_max').val() || '',
                range_max_unit: $('#range_max_unit').val() || '',
                model_no: $('input[name="model_no"]').val() || '',
                least_count: $('#least_count').val() || 'As per Report',
                least_count_unit: $('select[name="least_count_unit"]').val() || '',
                serial_no: $('input[name="serial_no"]').val() || '',
                equipment_class: $('input[name="equipment_class"]').val() || '',
                identification_no: $('input[name="identification_no"]').val() || '',
                work_instruction_no: $('#work_instruction_no_1').val() || '',
                reference_standard: $('#reference_standard_1 option:selected').text() || '',
                ambient_temperature: $('#ambient_temperature').val() || '',
                ambient_humidity: $('#ambient_humidity').val() || '',
                authorized_signatory: $('input[name="authorized_signatory"]').val() || '',
                authorized_designation: $('input[name="authorized_designation"]').val() || '',
                calibrated_by: $('select[name="calibrated_by"]').val() || '',
                calibrated_designation: $('input[name="calibrated_designation"]').val() || '',
                selected_parameters: selectedParameters,
                standard_instruments: standardInstruments,
                remarks: remarks,
                time_data: timeData,
                speed_data: speedData,
                temperature_data: temperatureData,
                dimension_data: dimensionData,
                volume_data: volumeData,
                pressure_data: pressureData,
                notes: notes
            };
        }
        // ============================================
        // BUILD CERTIFICATE HTML
        // ============================================
        function buildCertificateHTML(data) {
            const totalPages = 3;

            // Build Standard Instruments Table Rows
            let standardRows = '';
            if (data.standard_instruments && data.standard_instruments.length > 0) {
                data.standard_instruments.forEach(function(item) {
                    standardRows += `<tr><td>${item.name || '-'}</td><td>${item.sr_id || '-'}</td><td>${item.valid_upto || '-'}</td><td>${item.traceability || '-'}</td></tr>`;
                });
            } else {
                standardRows = `<tr><td>Weight Set F1</td><td>17958/PCSL MS 17</td><td>31-Oct-26</td><td>TransCal Technologies LLP, Bengaluru</td></tr>
                        <tr><td>Standard Weight (M)</td><td>—/PCSL MS 12</td><td>30-Oct-26</td><td>TransCal Technologies LLP, Bengaluru</td></tr>`;
            }

            // Build Remarks List
            let remarksHtml = '';
            if (data.remarks && data.remarks.length > 0) {
                data.remarks.forEach(function(remark, index) {
                    remarksHtml += `<li>${index + 1}. ${remark}</li>`;
                });
            } else {
                remarksHtml = `<li>1. Please refer calibration values.</li>
                       <li>2. The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.</li>
                       <li>3. Certificate Valid date given based on Customer Request.</li>
                       <li>4. The results relate only to the items calibrated.</li>
                       <li>5. *Marked parameter not covered under BAB Scope.</li>
                       <li>6. Lab Accreditation Recommended Date is 29-Sep-2020 & Lab Accredited date is 29-Oct-2020 Valid up to 28-Oct-2023.</li>
                       <li>7. Volume is calculated by formula (πD²h)/4 where D is diameter & h is height of the vessel.</li>
                       <li>8. The Certificate Is Issued Subject To Conditions Stated Overleaf.</li>`;
            }

            // Build Time Table Rows
            let timeRows = '';
            if (data.time_data && data.time_data.length > 0) {
                data.time_data.forEach(function(item) {
                    timeRows += `<tr><td>${item.parameter || item.point_label || 'Reading'}</td><td>${item.specified || ''}</td><td>${item.observed || ''}</td><td>${item.error || ''}</td><td>${item.uncertainty || ''}</td></tr>`;
                });
            } else {
                timeRows = `<tr><td>Reading 1</td><td>00:30</td><td>00:30:00.475</td><td>00:00:00.475</td><td>99.4</td></tr>
                    <tr><td>Reading 1</td><td>00:31</td><td>00:31:00.475</td><td>00:00:00.475</td><td>99.4</td></tr>
                    <tr><td>Reading 1</td><td>00:32</td><td>00:32:00.475</td><td>00:00:00.475</td><td>99.4</td></tr>`;
            }

            // Build Speed Table Rows
            let speedRows = '';
            if (data.speed_data && data.speed_data.length > 0) {
                data.speed_data.forEach(function(item, index) {
                    speedRows += `<tr><td>${index + 1}</td><td>${item.specified || ''}</td><td>${item.observed || ''}</td><td>${item.error || ''}</td><td>${item.uncertainty || ''}</td></tr>`;
                });
            } else {
                speedRows = `<tr><td>1</td><td>40.0</td><td>39.97</td><td>0.03</td><td>0.2742</td></tr>`;
            }

            // Build Temperature Table Rows
            let tempRows = '';
            if (data.temperature_data && data.temperature_data.length > 0) {
                data.temperature_data.forEach(function(item, index) {
                    tempRows += `<tr><td>${index + 1}</td><td>${item.specified || ''}</td><td>${item.observed || ''}</td><td>${item.error || ''}</td><td>${item.uncertainty || ''}</td></tr>`;
                });
            } else {
                tempRows = `<tr><td>1</td><td>40.0</td><td>39.81</td><td>0.19</td><td>0.2337</td></tr>
                    <tr><td>2</td><td>50.0</td><td>49.65</td><td>0.35</td><td>0.2076</td></tr>
                    <tr><td>3</td><td>75.0</td><td>74.35</td><td>0.65</td><td>0.2447</td></tr>`;
            }

            // Build Dimension Table Rows
            let dimRows = '';
            if (data.dimension_data && data.dimension_data.length > 0) {
                data.dimension_data.forEach(function(item, index) {
                    let specDisplay = item.specified;
                    if (item.tolerance) {
                        specDisplay += ' ± ' + item.tolerance;
                    }
                    dimRows += `<tr><td>${index + 1}</td><td>${item.parameter || ''}</td><td>${specDisplay}</td><td>${item.observed || ''}</td><td>${item.error || ''}</td><td>${item.uncertainty || ''}</td></tr>`;
                });
            } else {
                dimRows = `<tr><td>1</td><td>Canister Diameter(ISO)</td><td>75 ± 5</td><td>74.97</td><td>0.03</td><td>0.0212</td></tr>
                   <tr><td>2</td><td>Canister Height(ISO)</td><td>125 ± 5</td><td>125.10</td><td>-0.10</td><td>0.1000</td></tr>
                   <tr><td>3</td><td>Canister Diameter(AATCC)</td><td>90 ± 10</td><td>90.10</td><td>-0.10</td><td>0.0999</td></tr>
                   <tr><td>4</td><td>Canister Height(AATCC)</td><td>200 ± 10</td><td>200.30</td><td>-0.30</td><td>0.1002</td></tr>
                   <tr><td>5</td><td>Steel Ball Dia</td><td>6 ± 0.1</td><td>6.03</td><td>-0.03</td><td>0.0284</td></tr>`;
            }

            // Build Volume Table Rows
            let volRows = '';
            if (data.volume_data && data.volume_data.length > 0) {
                data.volume_data.forEach(function(item, index) {
                    let specDisplay = item.specified;
                    if (item.tolerance) {
                        specDisplay += ' ± ' + item.tolerance;
                    }
                    volRows += `<tr><td>${index + 1}</td><td>${item.parameter || ''}</td><td>${specDisplay}</td><td>${item.observed || ''}</td><td>${item.error || ''}</td></tr>`;
                });
            } else {
                volRows = `<tr><td>1</td><td>Canister(ISO)</td><td>550 ± 50</td><td>554.06</td><td>4.06</td></tr>
                   <tr><td>2</td><td>Canister(AATCC)</td><td>1200 ± 50</td><td>1276.53</td><td>76.53</td></tr>
                   <tr><td>3</td><td>Canister(AATCC)</td><td>1200 ± 50</td><td>1181.40</td><td>-18.60</td></tr>`;
            }

            // Build Pressure Table Rows
            let pressureRows = '';
            if (data.pressure_data && data.pressure_data.length > 0) {
                data.pressure_data.forEach(function(item, index) {
                    pressureRows += `<tr><td>${index + 1}</td><td>${item.specified || ''}</td><td>${item.observed || ''}</td><td>${item.error || ''}</td><td>${item.uncertainty || ''}</td></tr>`;
                });
            } else {
                pressureRows = `<tr><td>1</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>`;
            }

            return `
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            @page { size: A4 portrait; margin: 8mm 10mm 8mm 10mm; }
            body { font-family: Arial, Helvetica, sans-serif; background: white; }
            .page { width: 100%; background: white; page-break-after: always; padding: 8px 12px 12px 12px; position: relative; display: flex; flex-direction: column; min-height: 270mm; }
            .page:last-child { page-break-after: auto; }
            .page-content { flex: 1; }
            .header-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
            .header-table td { vertical-align: middle; padding: 0; }
            .logo-cell { width: 20%; text-align: left; }
            .title-cell { width: 60%; text-align: center; }
            .right-logo-cell { width: 20%; text-align: right; }
            .title { font-size: 22px; font-weight: bold; letter-spacing: 1px; color: #1e3a5f; text-transform: uppercase; }
            .logo-img { height: 60px; width: auto; object-fit: contain; }
            .grid-table { width: 100%; border-collapse: collapse; border: 1.5px solid #000000; margin-top: 6px; }
            .grid-table td { border: none; padding: 4px 8px; vertical-align: top; }
            .inner-table { width: 100%; border-collapse: collapse; }
            .inner-table td { padding: 2px 3px; border: none; font-size: 10px; line-height: 1.3; vertical-align: top; }
            .label { font-weight: 700; white-space: nowrap; width: 1%; padding-right: 6px; color: #1e293b; font-size: 10px; }
            .colon-cell { width: auto; white-space: nowrap; padding-right: 6px; font-weight: 500; font-size: 10px; }
            .value-cell { font-weight: normal; color: #0f172a; word-break: break-word; font-size: 10px; }
            .subheading { font-weight: 700; font-size: 11px; margin: 0px 0 3px 0; letter-spacing: 0.3px; padding: 2px 2px; display: inline-block; }
            .address-text { line-height: 1.4; margin-top: 2px; margin-left: 2px; font-size: 10px; }
            .separator-row td { border-top: 1.5px solid black; padding: 0 !important; height: 1px; }
            .standard-details-table { width: 100%; border-collapse: collapse; font-size: 9px; }
            .standard-details-table th, .standard-details-table td { border: 1px solid #cbd5e1; padding: 3px 5px; text-align: left; vertical-align: top; }
            .standard-details-table th { font-weight: 700; color: #1e293b; font-size: 9px; }
            .env-details { margin-top: 6px; padding-top: 4px; }
            .env-row { display: flex; flex-wrap: wrap; gap: 15px; align-items: baseline; }
            .env-item { display: flex; align-items: baseline; gap: 4px; }
            .env-label { font-weight: 700; font-size: 10px; }
            .remarks-list { list-style: none; padding-left: 0; margin: 0; }
            .remarks-list li { margin-bottom: 2px; line-height: 1.3; font-size: 9px; }
            .signature-section { display: flex; flex-wrap: wrap; justify-content: space-between; margin-top: 15px; margin-bottom: 5px; }
            .signature-box { width: 45%; }
            .signature-line { margin-top: 15px; border-top: 1px solid #000; width: 80%; }
            .signature-detail { font-size: 10px; margin-top: 2px; }
            .results-table { width: 100%; border-collapse: collapse; font-size: 9px; margin-top: 6px; margin-bottom: 10px; }
            .results-table th, .results-table td { border: 1px solid #000000; padding: 3px 5px; text-align: center; vertical-align: middle; }
            .results-table th { font-weight: 700; font-size: 9px; }
            .test-title { font-weight: 700; font-size: 11px; margin: 6px 0 4px 0; background: #e8e8e8; padding: 2px 6px; }
            .page-footer { margin-top: 10px; font-size: 8px; text-align: center; color: #4b5563; border-top: 1px dashed #ccc; padding-top: 6px; }
            @media print { .page { padding: 4px 8px 8px 8px; } .logo-img { height: 50px; } .title { font-size: 18px; } }
        </style>
    </head>
    <body>
        <!-- PAGE 1 -->
            <div class="page">
            <div class="page-content">
            <table class="header-table">
            <tr>
            <td class="logo-cell"><img src="favicon.png" class="logo-img" style="height:60px;" onerror="this.style.display='none'"></td>
            <td class="title-cell"><div class="title">Calibration Certificate</div></td>
            <td class="right-logo-cell"><img src="OIP.png" class="logo-img" style="height:60px;" onerror="this.style.display='none'"></td>
            </tr>
            </table>
            <table class="grid-table">
            <tr><td colspan="2" style="border-bottom: 1.5px solid black; text-align: right; font-size: 9px;">Page 1 of ${totalPages}</td></tr>
            <tr>
            <td style="width:50%; padding-right: 8px;">
            <table class="inner-table">
            <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell">${data.certificate_number || 'PCSL-260503-366-87'}</td></tr>
            <tr><td class="label">Date of calibration</td><td class="colon-cell">:</td><td class="value-cell">${data.calibration_date || '06 June 2026'}</td></tr>
            </table>
            </td>
            <td style="width:50%;">
            <table class="inner-table">
            <tr><td class="label">Date of Issue</td><td class="colon-cell">:</td><td class="value-cell">${data.issue_date || '05-May-26'}</td></tr>
            <tr><td class="label">Recom. Due Date</td><td class="colon-cell">:</td><td class="value-cell">${data.next_calibration_date || '04-May-27'}</td></tr>
            </table>
            </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr>
            <td style="width:50%; vertical-align: top;">
            <table class="inner-table">
            <tr><td colspan="3"><span class="subheading">Customer Details</span></td></tr>
            <tr><td colspan="3" class="value-cell address-text">${data.company_name || 'Vintage Denim Ltd.'}<br>${data.company_address || 'Gilarchala Sreepur, Gazipur 1740'}</td></tr>
            </table>
            </td>
            <td style="width:50%; vertical-align: top;">
            <table class="inner-table">
            <tr><td class="label">Receipt No</td><td class="colon-cell">:</td><td class="value-cell">${data.receipt_no || 'PCSL-260503-366'}</td></tr>
            <tr><td class="label">Date of Receipt</td><td class="colon-cell">:</td><td class="value-cell">${data.receipt_date || '04-May-27'}</td></tr>
            <tr><td class="label">Calibrated at</td><td class="colon-cell">:</td><td class="value-cell">${data.calibrated_at || 'Onsite'}</td></tr>
            <tr><td class="label">Condition On Receipt</td><td class="colon-cell">:</td><td class="value-cell">${data.condition_on_receipt || 'Satisfactory'}</td></tr>
            <tr><td class="label">Location</td><td class="colon-cell">:</td><td class="value-cell">${data.location || 'Packing'}</td></tr>
            </table>
            </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr><td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Details of Unit Under Calibration :</span></td></tr>
            <tr>
            <td colspan="2" style="padding-top: 0;">
            <table style="width:100%; border-collapse: collapse; font-size:10px;">
            <tr>
            <td style="width: 18%; padding: 3px 3px 3px 0; font-weight: 700;">Description</td>
            <td style="width: 2%; padding: 3px 0;">:</td>
            <td style="width: 30%; padding: 3px 3px;">${data.equipment_description || 'Rotawash'}</td>
            <td style="width: 15%; padding: 3px 3px; font-weight: 700;">Make</td>
            <td style="width: 2%; padding: 3px 0;">:</td>
            <td style="width: 33%; padding: 3px 3px;">${data.make || 'SDL ATLAS'}</td>
            </tr>
            <tr>
            <td style="padding: 3px 3px 3px 0; font-weight: 700;">Range</td>
            <td style="padding: 3px 0;">:</td>
            <td style="padding: 3px 3px;">${data.range || (data.range_min ? (data.range_min + ' ' + (data.range_min_unit || '') + ' to ' + data.range_max + ' ' + (data.range_max_unit || '')) : 'As per Report')}</td>
            <td style="padding: 3px 3px; font-weight: 700;">Model No.</td>
            <td style="padding: 3px 0;">:</td>
            <td style="padding: 3px 3px;">${data.model_no || 'M22813B'}</td>
            </tr>
            <tr>
            <td style="padding: 3px 3px 3px 0; font-weight: 700;">Least Count</td>
            <td style="padding: 3px 0;">:</td>
            <td style="padding: 3px 3px;">${data.least_count || 'As per Report'}</td>
            <td style="padding: 3px 3px; font-weight: 700;">Serial No.</td>
            <td style="padding: 3px 0;">:</td>
            <td style="padding: 3px 3px;">${data.serial_no || '628D0047'}</td>
            </tr>
            <tr>
            <td style="padding: 3px 3px 3px 0; font-weight: 700;">Class</td>
            <td style="padding: 3px 0;">:</td>
            <td style="padding: 3px 3px;">${data.equipment_class || '—'}</td>
            <td style="padding: 3px 3px; font-weight: 700;">Identification No.</td>
            <td style="padding: 3px 0;">:</td>
            <td style="padding: 3px 3px;">${data.identification_no || 'JM/LAB/E-15'}</td>
            </tr>
            </table>
            </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr><td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Details of Standard Used :</span></td></tr>
            <tr>
            <td colspan="2" style="padding-top: 0;">
            <table class="standard-details-table">
            <thead><tr><th style="width:22%;">Name</th><th style="width:22%;">Sr. No./Id. No.</th><th style="width:22%;">Valid Upto</th><th style="width:34%;">Traceable To</th></tr></thead>
            <tbody>${standardRows}</tbody>
            </table>
            <div style="margin-top: 6px; display: flex; flex-wrap: wrap; gap: 10px; align-items: baseline; padding-top: 4px; border-top: 1.5px solid black;">
            <div style="display: flex; align-items: baseline; gap: 4px;"><span style="font-weight: 700; font-size:10px;">Work Instruction No.</span><span>:</span><span style="font-size:10px;">${data.work_instruction_no || 'MS-01'}</span></div>
            <div style="display: flex; align-items: baseline; gap: 4px;"><span style="font-weight: 700; font-size:10px;">Ref. Standard No.</span><span>:</span><span style="font-size:10px;">${data.reference_standard || 'OIML R-76 - 1 & 2'}</span></div>
            </div>
            <div class="env-details" style="border-top: 1.5px solid black;">
            <div class="env-row">
            <div class="env-item"><span class="env-label">Environmental Details</span><span>:</span><span>Temperature : ${data.ambient_temperature || '27.8'}°C</span></div>
            <div class="env-item"><span class="env-label"></span><span></span><span>Relative Humidity : ${data.ambient_humidity || '63.4'}% RH</span></div>
            </div>
            </div>
            </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr><td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Remarks :</span></td></tr>
            <tr><td colspan="2" style="padding-top: 0;">
            <ul class="remarks-list" style="margin: 0; padding-left: 15px;">${remarksHtml}</ul>
            </td></tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr><td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Certification Approval :</span></td></tr>
            <tr><td colspan="2" style="padding-top: 0;">
            <div class="signature-section">
            <div class="signature-box"><div class="signature-line"></div><div class="signature-detail">Authorized Signatory: ${data.authorized_signatory || 'Afzal Hussain'}</div><div class="signature-detail">Designation: ${data.authorized_designation || 'QM'}</div></div>
            <div class="signature-box"><div class="signature-line"></div><div class="signature-detail">Calibrated By: ${data.calibrated_by || 'Md. Tufajjal Miah'}</div><div class="signature-detail">Designation: ${data.calibrated_designation || 'Sr. Calibration Engineer'}</div></div>
            </div>
            </td></tr>
            </table>
            </div>
            <div class="page-footer">This certificate shall not be reproduced except in full, without written approval of the laboratory.</div>
            </div>

                <!-- PAGE 2 -->
            <div class="page">
            <div class="page-content">
            <table class="header-table">
            <tr><td class="logo-cell"><img src="favicon.png" class="logo-img" style="height:60px;" onerror="this.style.display='none'"></td>
            <td class="title-cell"><div class="title">Calibration Certificate</div></td>
            <td class="right-logo-cell"><img src="OIP.png" class="logo-img" style="height:60px;" onerror="this.style.display='none'"></td></tr>
            </table>
            <table class="grid-table">
            <tr><td colspan="2" style="border-bottom: 1.5px solid black; text-align: right; font-size: 9px;">Page 2 of ${totalPages}</td></tr>
            <tr>
            <td style="width:50%; padding-right: 8px;">
            <table class="inner-table">
            <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell">${data.certificate_number || 'PCSL-260503-366-87'}</td></tr>
            <tr><td class="label">Date of Calibration</td><td class="colon-cell">:</td><td class="value-cell">${data.calibration_date || '04-May-26'}</td></tr>
            </table>
            </td>
            <td style="width:50%;">
            <table class="inner-table">
            <tr><td class="label">Date of Issue</td><td class="colon-cell">:</td><td class="value-cell">${data.issue_date || '05-May-26'}</td></tr>
            <tr><td class="label">Recom. Due Date</td><td class="colon-cell">:</td><td class="value-cell">${data.next_calibration_date || '04-May-27'}</td></tr>
            </table>
            </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr><td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Calibration Results :</span></td></tr>

                ${data.time_data && data.time_data.length > 0 ? `
                <tr><td colspan="2" style="padding-top: 0;">
                    <div class="test-title">A) Time :</div>
                    <table class="results-table">
                        <thead><tr><th>S.No.</th><th>Specified Reading</th><th>Observed Reading</th><th>Error</th><th>Uncertainty(±)</th></tr></thead>
                        <tbody>${timeRows}</tbody>
            </table>
            </td></tr>` : ''}

                    ${data.speed_data && data.speed_data.length > 0 ? `
                    <tr><td colspan="2" style="padding-top: 3px;">
                        <div class="test-title">B) Speed :</div>
                        <table class="results-table">
                            <thead><tr><th>S.No.</th><th>Specified Reading (r/min)</th><th>Observed Reading (r/min)</th><th>Error (r/min)</th><th>Uncertainty(±) (r/min)</th></tr></thead>
                            <tbody>${speedRows}</tbody>
                        </table>
                    </td></tr>` : ''}

                    ${data.temperature_data && data.temperature_data.length > 0 ? `
                    <tr><td colspan="2" style="padding-top: 3px;">
                        <div class="test-title">C) Temperature :</div>
                        <table class="results-table">
                            <thead><tr><th>S.No.</th><th>Specified Reading (°C)</th><th>Observed Reading (°C)</th><th>Error (°C)</th><th>Uncertainty(±) (°C)</th></tr></thead>
                            <tbody>${tempRows}</tbody>
                        </table>
                    </td></tr>` : ''}
                </table>
            </div>
            <div class="page-footer">This certificate shall not be reproduced except in full, without written approval of the laboratory.</div>
        </div>

        <!-- PAGE 3 -->
        <div class="page">
                <div class="page-content">
                <table class="header-table">
                <tr><td class="logo-cell"><img src="favicon.png" class="logo-img" style="height:60px;" onerror="this.style.display='none'"></td>
                <td class="title-cell"><div class="title">Calibration Certificate</div></td>
            <td class="right-logo-cell"><img src="OIP.png" class="logo-img" style="height:60px;" onerror="this.style.display='none'"></td></tr>
            </table>
            <table class="grid-table">
                <tr><td colspan="2" style="border-bottom: 1.5px solid black; text-align: right; font-size: 9px;">Page 3 of ${totalPages}</td></tr>
            <tr>
            <td style="width:50%; padding-right: 8px;">
                <table class="inner-table">
                <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell">${data.certificate_number || 'PCSL-260503-366-87'}</td></tr>
            <tr><td class="label">Date of Calibration</td><td class="colon-cell">:</td><td class="value-cell">${data.calibration_date || '04-May-26'}</td></tr>
            </table>
            </td>
            <td style="width:50%;">
                <table class="inner-table">
                <tr><td class="label">Date of Issue</td><td class="colon-cell">:</td><td class="value-cell">${data.issue_date || '05-May-26'}</td></tr>
            <tr><td class="label">Recom. Due Date</td><td class="colon-cell">:</td><td class="value-cell">${data.next_calibration_date || '04-May-27'}</td></tr>
            </table>
            </td>
            </tr>
            <tr class="separator-row"><td colspan="2"></td></tr>
            <tr><td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Calibration Results (Cont.) :</span></td></tr>

            ${data.dimension_data && data.dimension_data.length > 0 ? `
            <tr><td colspan="2" style="padding-top: 0;">
                <div class="test-title">D) Dimension* :</div>
                <table class="results-table">
                    <thead><tr><th>S.No.</th><th>Parameter</th><th>Specified Reading (mm)</th><th>Observed Reading (mm)</th><th>Error (mm)</th><th>Uncertainty(±) (mm)</th></tr></thead>
                    <tbody>${dimRows}</tbody>
            </table>
            </td></tr>` : ''}

                    ${data.volume_data && data.volume_data.length > 0 ? `
                    <tr><td colspan="2" style="padding-top: 3px;">
                        <div class="test-title">E) Volume* :</div>
                        <table class="results-table">
                            <thead><tr><th>S.No.</th><th>Parameter</th><th>Specified Reading (ml)</th><th>Observed Reading (ml)</th><th>Error (ml)</th></tr></thead>
                            <tbody>${volRows}</tbody>
                        </table>
                    </td></tr>` : ''}

                    ${data.pressure_data && data.pressure_data.length > 0 ? `
                    <tr><td colspan="2" style="padding-top: 3px;">
                        <div class="test-title">F) Pressure :</div>
                        <table class="results-table">
                            <thead><tr><th>S.No.</th><th>Specified Reading</th><th>Observed Reading</th><th>Error</th><th>Uncertainty(±)</th></tr></thead>
                            <tbody>${pressureRows}</tbody>
                        </table>
                    </td></tr>` : ''}

                    <tr><td colspan="2" style="padding-top: 10px;">
                        <div class="signature-section">
                            <div class="signature-box"><div class="signature-line"></div><div class="signature-detail">Authorized Signatory: ${data.authorized_signatory || 'Afzal Hussain'}</div><div class="signature-detail">Designation: ${data.authorized_designation || 'QM'}</div></div>
                            <div class="signature-box"><div class="signature-line"></div><div class="signature-detail">Calibrated By: ${data.calibrated_by || 'Md. Tufajjal Miah'}</div><div class="signature-detail">Designation: ${data.calibrated_designation || 'Sr. Calibration Engineer'}</div></div>
                        </div>
                    </td></tr>
                </table>
            </div>
            <div class="page-footer">--- End of Certificate ---</div>
        </div>
    </body>
    </html>
    `;
        }
        // ============================================
        // NOTES - COLLAPSIBLE ACCORDION & ADD/REMOVE ROWS
        // ============================================
        window.toggleNotesSection = function() {
            var body = document.getElementById('notesSectionBody');
            var badgeText = document.getElementById('notesToggleText');
            var badgeToggle = document.getElementById('notesBadgeToggle');
            
            if (!body) return;

            var isHidden = (body.style.display === 'none' || window.getComputedStyle(body).display === 'none');
            
            if (isHidden) {
                body.style.display = 'block';
                if (badgeText) badgeText.innerText = 'Click to Collapse';
                if (badgeToggle) {
                    badgeToggle.className = 'badge badge-primary';
                    badgeToggle.innerHTML = '<i class="fas fa-chevron-up mr-1"></i> <span id="notesToggleText">Click to Collapse</span>';
                }
            } else {
                body.style.display = 'none';
                if (badgeText) badgeText.innerText = 'Click to Expand';
                if (badgeToggle) {
                    badgeToggle.className = 'badge badge-secondary';
                    badgeToggle.innerHTML = '<i class="fas fa-chevron-down mr-1"></i> <span id="notesToggleText">Click to Expand</span>';
                }
            }
        };

        window.addNoteRow = function() {
            var tableBody = document.getElementById('notesTableBody');
            if (!tableBody) return;
            var rows = tableBody.querySelectorAll('.note-row');
            if (rows.length >= 50) {
                alert('Maximum 50 notes allowed.');
                return;
            }
            var newRowNum = rows.length + 1;
            var tr = document.createElement('tr');
            tr.className = 'note-row';
            tr.setAttribute('data-row', newRowNum);
            tr.innerHTML = `
                <td class="font-weight-bold text-center align-middle">${newRowNum}</td>
                <td>
                    <input type="text" name="note_${newRowNum}" class="form-control note-text" placeholder="Enter note detail..." style="width:100%;">
                </td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-danger btn-sm remove-note-row" onclick="removeNoteRow(this)" title="Remove this note">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            `;
            tableBody.appendChild(tr);
            updateNoteButtons();
        };

        window.removeNoteRow = function(btn) {
            var row = btn.closest('.note-row');
            var tableBody = document.getElementById('notesTableBody');
            if (!tableBody || !row) return;
            var rows = tableBody.querySelectorAll('.note-row');
            if (rows.length <= 1) return;
            row.remove();
            
            // Renumber
            var remaining = tableBody.querySelectorAll('.note-row');
            remaining.forEach(function(r, idx) {
                var num = idx + 1;
                r.setAttribute('data-row', num);
                r.querySelector('td:first-child').innerText = num;
                var input = r.querySelector('.note-text');
                if (input) input.name = 'note_' + num;
            });
            updateNoteButtons();
        };

        function updateNoteButtons() {
            var tableBody = document.getElementById('notesTableBody');
            if (!tableBody) return;
            var rows = tableBody.querySelectorAll('.note-row');
            var addBtn = document.getElementById('addNoteRow');
            if (addBtn) {
                addBtn.style.display = (rows.length >= 50) ? 'none' : 'inline-block';
            }
            var removeBtns = tableBody.querySelectorAll('.remove-note-row');
            removeBtns.forEach(function(b) {
                b.style.display = (rows.length <= 1) ? 'none' : 'inline-block';
            });
        }

        function toggleChallanFields() {
            var val = ($('#calibrated_at').val() || '').toLowerCase();
            if (val === 'location' || val === 'inhouse') {
                $('#locationFields').show();
                $('#challan_no, #challan_date').prop('disabled', false);
            } else {
                $('#locationFields').hide();
                $('#challan_no, #challan_date').prop('disabled', true);
            }
        }

        $(document).ready(function() {
            $('#calibrated_at').on('change', toggleChallanFields);
            toggleChallanFields();
            updateNoteButtons();
        });
    </script>
@endsection
