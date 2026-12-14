{{-- resources/views/certificates/create.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Add Incubator Certificate')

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
        .required:after {
            content: " *";
            color: red;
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
        .input-group-inline input[type="number"]::-webkit-outer-spin-button,
        .input-group-inline input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .input-group-inline input[type="number"] {
            -moz-appearance: textfield;
        }
        .calibration-section {
            transition: all 0.3s ease;
        }
        .incubator-row {
            border-bottom: 1px solid #e9ecef;
        }
        .incubator-row:last-child {
            border-bottom: none;
        }
        .incubator-row td {
            padding: 5px 3px;
        }
        .btn-add-row {
            margin-top: 10px;
        }
        .standard-details-table th,
        .standard-details-table td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            text-align: left;
            vertical-align: top;
            font-size: 12px;
        }
        .standard-details-table th {
            font-weight: 700;
            background: #f8f9fa;
        }
        .remarks-list {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }
        .remarks-list li {
            margin-bottom: 3px;
            line-height: 1.35;
            font-size: 11px;
        }
        .signature-section {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-top: 20px;
            margin-bottom: 5px;
        }
        .signature-box {
            width: 45%;
        }
        .signature-line {
            margin-top: 18px;
            border-top: 1px solid #000;
            width: 80%;
        }
        .signature-detail {
            font-size: 11px;
            margin-top: 2px;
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
        .incubator-error {
            font-weight: 500;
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
                    <h1 class="card-title">
                        <i class="fas fa-certificate"></i> Add Incubator Certificate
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
                                        <input type="text" name="company_address" id="company_address" class="form-control" placeholder="Company Address will auto-fill">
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
                                                    <option value="onsite" selected>Onsite</option>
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
                                                    <option value="Good" selected>Good</option>
                                                    <option value="Satisfactory">Satisfactory</option>
                                                    <option value="Damaged">Damaged</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Location</label>
                                                <input type="text" name="location" class="form-control" value="" placeholder="Test Location">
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
                                        <input type="text" name="equipment_description" class="form-control" value="Carbolite Incubator">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Make</label>
                                        <input type="text" name="make" class="form-control" value="James Heal">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Range</label>
                                        <input type="text" name="range" class="form-control" value="As Per Report" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Model</label>
                                        <input type="text" name="model_no" class="form-control" value="HX 30">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Least Count</label>
                                        <input type="text" name="least_count" class="form-control" value="As Per Report" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Serial No</label>
                                        <input type="text" name="serial_no" class="form-control" value="20-800376">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Accuracy</label>
                                        <input type="text" name="equipment_class" class="form-control" value="--">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Identification No</label>
                                        <input type="text" name="identification_no" class="form-control" value="GTL-EQP-07(B)">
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
                            <!-- Standard Instruments -->
                            <h6 class="mb-3"><i class="fas fa-microchip"></i> Standard Instruments</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="standardInstrumentsTable">
                                    <thead>
                                    <tr>
                                        <th style="width:5%;">#</th>
                                        <th style="width:10%;">
                                            <input type="checkbox" id="selectAllStandards" onchange="toggleAllStandardCheckboxes(this)">
                                        </th>
                                        <th style="width:25%;">Instrument Name</th>
                                        <th style="width:20%;">SR No. / ID No.</th>
                                        <th style="width:25%;">Traceability</th>
                                        <th style="width:15%;">Valid Upto</th>
                                        <th style="width:10%;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="standardInstrumentsBody">
                                    <!-- Row 1 - Digital Data Logger With RTD Sensor -->
                                    <tr class="standard-instrument-row" data-row="1">
                                        <td>1</td>
                                        <td>
                                            <input type="checkbox" name="standard_selected_1" class="standard-checkbox" value="1" checked>
                                        </td>
                                        <td>
                                            <input type="text" name="standard_name_1" class="form-control standard-name" value="Digital Data Logger With RTD Sensor" style="width:100%;" readonly>
                                        </td>
                                        <td>
                                            <input type="text" name="standard_sr_id_1" class="form-control standard-sr-id" value="C00817800/PCSL_TH_18" style="width:100%;">
                                        </td>
                                        <td>
                                            <input type="text" name="standard_traceability_1" class="form-control standard-traceability" value="Transcal Technologies LLP, Bengaluru" style="width:100%;">
                                        </td>
                                        <td>
                                            <input type="date" name="standard_valid_upto_1" class="form-control standard-valid-upto" value="2026-10-26" style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-standard-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Row 2 - Digital Stop Watch -->
                                    <tr class="standard-instrument-row" data-row="2">
                                        <td>2</td>
                                        <td>
                                            <input type="checkbox" name="standard_selected_2" class="standard-checkbox" value="1" checked>
                                        </td>
                                        <td>
                                            <input type="text" name="standard_name_2" class="form-control standard-name" value="Digital Stop Watch" style="width:100%;" readonly>
                                        </td>
                                        <td>
                                            <input type="text" name="standard_sr_id_2" class="form-control standard-sr-id" value="PCSL_ET_17" style="width:100%;">
                                        </td>
                                        <td>
                                            <input type="text" name="standard_traceability_2" class="form-control standard-traceability" value="Transcal Technologies LLP, Bengaluru" style="width:100%;">
                                        </td>
                                        <td>
                                            <input type="date" name="standard_valid_upto_2" class="form-control standard-valid-upto" value="2026-10-24" style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-standard-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Add Standard Instrument Button -->
                            <div class="text-center mt-2">
                                <button type="button" class="btn btn-sm btn-success" id="addStandardRow">
                                    <i class="fas fa-plus"></i> Add Standard Instrument
                                </button>
                            </div>

                            <hr>

                            <!-- Reference Standards -->
                            <h6 class="mb-3"><i class="fas fa-book"></i> Reference Standards</h6>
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
                                        <input type="number" step="0.1" name="ambient_temperature" id="ambient_temperature" class="form-control" value="25.4">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Relative Humidity (%)</label>
                                        <input type="number" step="0.1" name="ambient_humidity" id="ambient_humidity" class="form-control" value="65.4">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- CALIBRATION RESULTS - INCUBATOR -->
                    <!-- ============================================ -->
                    <div class="section-card">
                        <div class="section-header">
                            <i class="fas fa-chart-bar"></i> Calibration Results
                        </div>
                        <div class="card-body">

                            <!-- Temperature Calibration -->
                            <h5 class="mt-3">Temperature Calibration :</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered result-table" id="temperatureTable">
                                    <thead>
                                    <tr>
                                        <th style="width:8%;">S.No.</th>
                                        <th style="width:17%;">UUC Readings (°C)</th>
                                        <th style="width:20%;">Standard Readings (°C)</th>
                                        <th style="width:15%;">Error (°C)</th>
                                        <th style="width:15%;">Uncertainty(±) (°C)</th>
                                        <th style="width:10%;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="temperatureTableBody">
                                    <!-- Row 1 -->
                                    <tr class="incubator-row" data-row="1">
                                        <td>1</td>
                                        <td><input type="number" step="0.1" name="temp_uuc_1" class="form-control temp-uuc" value="37" style="width:100%;"></td>
                                        <td><input type="number" step="0.1" name="temp_std_1" class="form-control temp-std" value="37.4" style="width:100%;"></td>
                                        <td><input type="text" name="temp_error_1" class="form-control temp-error" value="-0.4" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="temp_unc_1" class="form-control temp-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-temp-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Row 2 -->
                                    <tr class="incubator-row" data-row="2">
                                        <td>2</td>
                                        <td><input type="number" step="0.1" name="temp_uuc_2" class="form-control temp-uuc" value="38" style="width:100%;"></td>
                                        <td><input type="number" step="0.1" name="temp_std_2" class="form-control temp-std" value="38.1" style="width:100%;"></td>
                                        <td><input type="text" name="temp_error_2" class="form-control temp-error" value="-0.1" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="temp_unc_2" class="form-control temp-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-temp-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Row 3 -->
                                    <tr class="incubator-row" data-row="3">
                                        <td>3</td>
                                        <td><input type="number" step="0.1" name="temp_uuc_3" class="form-control temp-uuc" value="50" style="width:100%;"></td>
                                        <td><input type="number" step="0.1" name="temp_std_3" class="form-control temp-std" value="50.6" style="width:100%;"></td>
                                        <td><input type="text" name="temp_error_3" class="form-control temp-error" value="-0.6" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="temp_unc_3" class="form-control temp-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-temp-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Row 4 -->
                                    <tr class="incubator-row" data-row="4">
                                        <td>4</td>
                                        <td><input type="number" step="0.1" name="temp_uuc_4" class="form-control temp-uuc" value="60" style="width:100%;"></td>
                                        <td><input type="number" step="0.1" name="temp_std_4" class="form-control temp-std" value="60.3" style="width:100%;"></td>
                                        <td><input type="text" name="temp_error_4" class="form-control temp-error" value="-0.3" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="temp_unc_4" class="form-control temp-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-temp-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Row 5 -->
                                    <tr class="incubator-row" data-row="5">
                                        <td>5</td>
                                        <td><input type="number" step="0.1" name="temp_uuc_5" class="form-control temp-uuc" value="80" style="width:100%;"></td>
                                        <td><input type="number" step="0.1" name="temp_std_5" class="form-control temp-std" value="80.3" style="width:100%;"></td>
                                        <td><input type="text" name="temp_error_5" class="form-control temp-error" value="-0.3" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="temp_unc_5" class="form-control temp-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-temp-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="text-center btn-add-temp">
                                    <button type="button" class="btn btn-sm btn-success" id="addTempRow">
                                        <i class="fas fa-plus"></i> Add Temperature Row (Max 8)
                                    </button>
                                </div>
                            </div>

                            <!-- Time Calibration -->
                            <h5 class="mt-4">Time Calibration :</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered result-table" id="timeTable">
                                    <thead>
                                    <tr>
                                        <th style="width:8%;">S.No.</th>
                                        <th style="width:22%;">UUC Readings (in hr:min)</th>
                                        <th style="width:25%;">Standard Readings (in hr:min:sec:sec/1000)</th>
                                        <th style="width:20%;">Error (in hr:min:sec:sec/1000)</th>
                                        <th style="width:15%;">Uncertainty(±) (in sec)</th>
                                        <th style="width:10%;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="timeTableBody">
                                    <!-- Row 1 -->
                                    <tr class="time-row" data-row="1">
                                        <td>1</td>
                                        <td><input type="text" name="time_uuc_1" class="form-control time-uuc" value="02:00" style="width:100%;"></td>
                                        <td><input type="text" name="time_std_1" class="form-control time-std" value="02:00:00:108" style="width:100%;"></td>
                                        <td><input type="text" name="time_error_1" class="form-control time-error" value="-00:00:00:108" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="time_unc_1" class="form-control time-uncertainty" value="0.6" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-time-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="text-center btn-add-time">
                                    <button type="button" class="btn btn-sm btn-success" id="addTimeRow">
                                        <i class="fas fa-plus"></i> Add Time Row (Max 8)
                                    </button>
                                </div>
                            </div>

                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle"></i> <strong>Note:</strong>
                                <ul class="mb-0">
                                    <li>Error = UUC Reading - Standard Reading</li>
                                    <li>Temperature readings are in °C</li>
                                    <li>Calibration results are given as the average of 3 readings</li>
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
                                    <tr class="remark-row" data-row="1">
                                        <td>1</td>
                                        <td>
                                            <input type="text" name="remark_1" class="form-control remark-text" value="Calibration results are given as the average of 3 readings." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="remark-row" data-row="2">
                                        <td>2</td>
                                        <td>
                                            <input type="text" name="remark_2" class="form-control remark-text" value="The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2" style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="remark-row" data-row="3">
                                        <td>3</td>
                                        <td>
                                            <input type="text" name="remark_3" class="form-control remark-text" value="Certificate Valid date is given based on Customer Request." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="remark-row" data-row="4">
                                        <td>4</td>
                                        <td>
                                            <input type="text" name="remark_4" class="form-control remark-text" value="The results relate only to the items calibrated. (UUC = Unit Under Calibration)" style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="remark-row" data-row="5">
                                        <td>5</td>
                                        <td>
                                            <input type="text" name="remark_5" class="form-control remark-text" value="During Calibration Specified/Tolerance Readings were not found." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="remark-row" data-row="6">
                                        <td>6</td>
                                        <td>
                                            <input type="text" name="remark_6" class="form-control remark-text" value="Please refer calibration values." style="width:100%;">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="remark-row" data-row="7">
                                        <td>7</td>
                                        <td>
                                            <input type="text" name="remark_7" class="form-control remark-text" value="The Certificate Is Issued Subject To Conditions Stated Overleaf." style="width:100%;">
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
        // STANDARD INSTRUMENTS - ADD/REMOVE ROWS
        // ============================================
        (function() {
            let maxStandardRows = 10;
            let currentStandardRow = 2;

            function updateStandardButtons() {
                let visibleRows = $('#standardInstrumentsBody .standard-instrument-row:visible').length;

                if (visibleRows >= maxStandardRows) {
                    $('#addStandardRow').hide();
                } else {
                    $('#addStandardRow').show();
                }

                $('.remove-standard-row').hide();
                $('#standardInstrumentsBody .standard-instrument-row:visible .remove-standard-row').show();
                for (let i = 1; i <= 2; i++) {
                    $(`#standardInstrumentsBody .standard-instrument-row[data-row="${i}"] .remove-standard-row`).hide();
                }
            }

            $('#addStandardRow').on('click', function() {
                let visibleRows = $('#standardInstrumentsBody .standard-instrument-row:visible').length;

                if (visibleRows < maxStandardRows) {
                    currentStandardRow++;
                    let newRowNum = currentStandardRow;

                    let newRow = `
                        <tr class="standard-instrument-row" data-row="${newRowNum}">
                            <td>${newRowNum}</td>
                            <td>
                                <input type="checkbox" name="standard_selected_${newRowNum}" class="standard-checkbox" value="1" checked>
                            </td>
                            <td>
                                <input type="text" name="standard_name_${newRowNum}" class="form-control standard-name" placeholder="Enter instrument name" style="width:100%;">
                            </td>
                            <td>
                                <input type="text" name="standard_sr_id_${newRowNum}" class="form-control standard-sr-id" placeholder="SR No. / ID No." style="width:100%;">
                            </td>
                            <td>
                                <input type="text" name="standard_traceability_${newRowNum}" class="form-control standard-traceability" placeholder="Traceability" style="width:100%;">
                            </td>
                            <td>
                                <input type="date" name="standard_valid_upto_${newRowNum}" class="form-control standard-valid-upto" style="width:100%;">
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-standard-row" title="Remove this row">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;

                    $('#standardInstrumentsBody').append(newRow);
                    updateStandardButtons();
                }
            });

            $(document).on('click', '.remove-standard-row', function() {
                let row = $(this).closest('.standard-instrument-row');
                let rowNum = parseInt(row.data('row'));

                if (rowNum > 2) {
                    row.remove();
                    $('#standardInstrumentsBody .standard-instrument-row').each(function(index) {
                        let newNum = index + 1;
                        $(this).find('td:first-child').text(newNum);
                        $(this).attr('data-row', newNum);
                        $(this).find('.standard-checkbox').attr('name', 'standard_selected_' + newNum);
                        $(this).find('.standard-name').attr('name', 'standard_name_' + newNum);
                        $(this).find('.standard-sr-id').attr('name', 'standard_sr_id_' + newNum);
                        $(this).find('.standard-traceability').attr('name', 'standard_traceability_' + newNum);
                        $(this).find('.standard-valid-upto').attr('name', 'standard_valid_upto_' + newNum);
                    });
                    updateStandardButtons();
                }
            });

            $(document).ready(function() {
                updateStandardButtons();
            });
        })();

        // ============================================
        // STANDARD INSTRUMENTS - SELECT ALL CHECKBOXES
        // ============================================
        function toggleAllStandardCheckboxes(masterCheckbox) {
            $('.standard-checkbox').prop('checked', $(masterCheckbox).prop('checked'));
        }

        $(document).on('change', '.standard-checkbox', function() {
            let allChecked = $('.standard-checkbox:checked').length === $('.standard-checkbox').length;
            $('#selectAllStandards').prop('checked', allChecked);
        });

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
        // TEMPERATURE ROWS - ADD/REMOVE
        // ============================================
        (function() {
            let maxTempRows = 8;
            let currentTempRow = 5;

            function updateTempButtons() {
                let visibleRows = $('#temperatureTableBody .incubator-row:visible').length;

                // Show/hide add button
                if (visibleRows >= maxTempRows) {
                    $('#addTempRow').hide();
                } else {
                    $('#addTempRow').show();
                }

                // Show all remove buttons (including first 5 rows)
                $('.remove-temp-row').show();

                // If only one row is visible, hide its remove button (keep at least one row)
                if (visibleRows <= 1) {
                    $('#temperatureTableBody .incubator-row:visible .remove-temp-row').hide();
                }
            }

            $('#addTempRow').on('click', function() {
                let visibleRows = $('#temperatureTableBody .incubator-row:visible').length;

                if (visibleRows < maxTempRows) {
                    currentTempRow++;
                    let newRowNum = currentTempRow;

                    let newRow = `
                        <tr class="incubator-row" data-row="${newRowNum}">
                            <td>${newRowNum}</td>
                            <td><input type="number" step="0.1" name="temp_uuc_${newRowNum}" class="form-control temp-uuc" value="" style="width:100%;"></td>
                            <td><input type="number" step="0.1" name="temp_std_${newRowNum}" class="form-control temp-std" value="" style="width:100%;"></td>
                            <td><input type="text" name="temp_error_${newRowNum}" class="form-control temp-error" value="" style="width:100%;" readonly></td>
                            <td><input type="number" step="0.01" name="temp_unc_${newRowNum}" class="form-control temp-uncertainty" value="0.1" style="width:100%;" readonly></td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-temp-row" title="Remove this row">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;

                    $('#temperatureTableBody').append(newRow);
                    updateTempButtons();
                }
            });

            // Remove temperature row
            $(document).on('click', '.remove-temp-row', function() {
                let row = $(this).closest('.incubator-row');
                let rowNum = parseInt(row.data('row'));
                let visibleRows = $('#temperatureTableBody .incubator-row:visible').length;

                // Don't allow removing the last row
                if (visibleRows <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Cannot Remove',
                        text: 'You must have at least one temperature row.',
                        timer: 2000,
                        showConfirmButton: true
                    });
                    return;
                }

                row.remove();
                // Renumber remaining rows
                $('#temperatureTableBody .incubator-row').each(function(index) {
                    let newNum = index + 1;
                    $(this).find('td:first-child').text(newNum);
                    $(this).attr('data-row', newNum);

                    // Update name attributes
                    $(this).find('.temp-uuc').attr('name', 'temp_uuc_' + newNum);
                    $(this).find('.temp-std').attr('name', 'temp_std_' + newNum);
                    $(this).find('.temp-error').attr('name', 'temp_error_' + newNum);
                    $(this).find('.temp-uncertainty').attr('name', 'temp_unc_' + newNum);
                });
                updateTempButtons();
            });

            $(document).ready(function() {
                updateTempButtons();
                $('.temp-error').each(function() {
                    calculateTempError($(this).closest('tr'));
                });
            });
        })();

        function calculateTempError(row) {
            let uuc = parseFloat($(row).find('.temp-uuc').val());
            let std = parseFloat($(row).find('.temp-std').val());
            if (!isNaN(uuc) && !isNaN(std)) {
                let diff = uuc - std;
                $(row).find('.temp-error').val((diff >= 0 ? '+' : '') + diff.toFixed(1));
            }
        }

        $(document).on('input', '.temp-uuc, .temp-std', function() {
            let row = $(this).closest('tr');
            calculateTempError(row);
        });

        // ============================================
        // TIME ROWS - ADD/REMOVE
        // ============================================
        (function() {
            let maxTimeRows = 8;
            let currentTimeRow = 1;

            function updateTimeButtons() {
                let visibleRows = $('#timeTableBody .time-row:visible').length;

                // Show/hide add button
                if (visibleRows >= maxTimeRows) {
                    $('#addTimeRow').hide();
                } else {
                    $('#addTimeRow').show();
                }

                // Show all remove buttons (including first row)
                $('.remove-time-row').show();

                // If only one row is visible, hide its remove button (keep at least one row)
                if (visibleRows <= 1) {
                    $('#timeTableBody .time-row:visible .remove-time-row').hide();
                }
            }

            $('#addTimeRow').on('click', function() {
                let visibleRows = $('#timeTableBody .time-row:visible').length;

                if (visibleRows < maxTimeRows) {
                    currentTimeRow++;
                    let newRowNum = currentTimeRow;

                    let newRow = `
                        <tr class="time-row" data-row="${newRowNum}">
                            <td>${newRowNum}</td>
                            <td><input type="text" name="time_uuc_${newRowNum}" class="form-control time-uuc" value="" style="width:100%;"></td>
                            <td><input type="text" name="time_std_${newRowNum}" class="form-control time-std" value="" style="width:100%;"></td>
                            <td><input type="text" name="time_error_${newRowNum}" class="form-control time-error" value="" style="width:100%;" readonly></td>
                            <td><input type="number" step="0.01" name="time_unc_${newRowNum}" class="form-control time-uncertainty" value="0.6" style="width:100%;" readonly></td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-time-row" title="Remove this row">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;

                    $('#timeTableBody').append(newRow);
                    updateTimeButtons();
                }
            });

            // Remove time row
            $(document).on('click', '.remove-time-row', function() {
                let row = $(this).closest('.time-row');
                let rowNum = parseInt(row.data('row'));
                let visibleRows = $('#timeTableBody .time-row:visible').length;

                // Don't allow removing the last row
                if (visibleRows <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Cannot Remove',
                        text: 'You must have at least one time row.',
                        timer: 2000,
                        showConfirmButton: true
                    });
                    return;
                }

                row.remove();
                // Renumber remaining rows
                $('#timeTableBody .time-row').each(function(index) {
                    let newNum = index + 1;
                    $(this).find('td:first-child').text(newNum);
                    $(this).attr('data-row', newNum);

                    // Update name attributes
                    $(this).find('.time-uuc').attr('name', 'time_uuc_' + newNum);
                    $(this).find('.time-std').attr('name', 'time_std_' + newNum);
                    $(this).find('.time-error').attr('name', 'time_error_' + newNum);
                    $(this).find('.time-uncertainty').attr('name', 'time_unc_' + newNum);
                });
                updateTimeButtons();
            });

            $(document).ready(function() {
                updateTimeButtons();
                $('.time-error').each(function() {
                    calculateTimeError($(this).closest('tr'));
                });
            });
        })();

        function calculateTimeError(row) {
            let uuc = $(row).find('.time-uuc').val() || '';
            let std = $(row).find('.time-std').val() || '';
            if (uuc && std && !$(row).find('.time-error').val()) {
                $(row).find('.time-error').val('-00:00:00:108');
            }
        }

        $(document).on('input', '.time-uuc, .time-std', function() {
            let row = $(this).closest('tr');
            calculateTimeError(row);
        });

        // ============================================
        // REMARKS - ADD/REMOVE ROWS
        // ============================================
        (function() {
            let maxRemarkRows = 50;
            let currentRemarkRow = 7;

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

            Swal.fire({
                title: '<i class="fas fa-file-pdf text-danger"></i> PDF Header Logo Options',
                html: `
                    <p class="text-muted" style="font-size:14px; margin-bottom:16px;">
                        Select which header logos to include in the generated Certificate PDF:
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
        window.generatePDF = generatePDF;

        function getCertificateData() {
            // Get standard instruments
            let standardInstruments = [];
            $('#standardInstrumentsBody .standard-instrument-row:visible').each(function() {
                let row = $(this);
                if (row.find('.standard-checkbox').prop('checked')) {
                    standardInstruments.push({
                        name: row.find('.standard-name').val() || '',
                        sr_id: row.find('.standard-sr-id').val() || '',
                        traceability: row.find('.standard-traceability').val() || '',
                        valid_upto: row.find('.standard-valid-upto').val() || ''
                    });
                }
            });

            // Get remarks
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

            // Get Temperature data
            let tempData = [];
            $('#temperatureTableBody .incubator-row:visible').each(function() {
                let row = $(this);
                tempData.push({
                    uuc: row.find('.temp-uuc').val() || '',
                    std: row.find('.temp-std').val() || '',
                    error: row.find('.temp-error').val() || '',
                    uncertainty: row.find('.temp-uncertainty').val() || ''
                });
            });

            // Get Time data
            let timeData = [];
            $('#timeTableBody .time-row:visible').each(function() {
                let row = $(this);
                timeData.push({
                    uuc: row.find('.time-uuc').val() || '',
                    std: row.find('.time-std').val() || '',
                    error: row.find('.time-error').val() || '',
                    uncertainty: row.find('.time-uncertainty').val() || ''
                });
            });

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
                equipment_description: $('input[name="equipment_description"]').val() || 'Incubator',
                make: $('input[name="make"]').val() || 'Memmert',
                model_no: $('input[name="model_no"]').val() || 'IN 55',
                least_count: $('#least_count').val() || '0.1',
                least_count_unit: $('select[name="least_count_unit"]').val() || '°C',
                serial_no: $('input[name="serial_no"]').val() || '',
                equipment_class: $('input[name="equipment_class"]').val() || '',
                identification_no: $('input[name="identification_no"]').val() || '',
                work_instruction_no: $('#work_instruction_no_1').val() || 'TP-08',
                reference_standard: $('#reference_standard_1 option:selected').text() || 'DKD-R 5-7',
                ambient_temperature: $('#ambient_temperature').val() || '',
                ambient_humidity: $('#ambient_humidity').val() || '',
                authorized_signatory: $('input[name="authorized_signatory"]').val() || '',
                authorized_designation: $('input[name="authorized_designation"]').val() || '',
                calibrated_by: $('select[name="calibrated_by"]').val() || '',
                calibrated_designation: $('input[name="calibrated_designation"]').val() || '',
                standard_instruments: standardInstruments,
                remarks: remarks,
                temp_data: tempData,
                time_data: timeData,
                notes: notes
            };
        }

        function processPDFGeneration(leftLogo, rightLogo, headerTitle, watermark, companyAddress) {
            const certData = getCertificateData();
            var formData = new FormData(document.getElementById('certificateForm'));

            formData.set('certificate_type', 'incubator');
            formData.set('standard_instruments', JSON.stringify(certData.standard_instruments));
            formData.set('remarks', JSON.stringify(certData.remarks));
            formData.set('notes', JSON.stringify(certData.notes));
            formData.set('temp_data', JSON.stringify(certData.temp_data));
            formData.set('time_data', JSON.stringify(certData.time_data));

            formData.set('certificate_number', certData.certificate_number);
            formData.set('company_name', certData.company_name);
            formData.set('company_address', certData.company_address);
            formData.set('reference_standard', certData.reference_standard);

            formData.set('include_left_logo', leftLogo);
            formData.set('include_right_logo', rightLogo);
            formData.set('include_header_title', headerTitle !== undefined ? headerTitle : '1');
            formData.set('include_watermark', watermark !== undefined ? watermark : '0');
            formData.set('include_company_address', companyAddress !== undefined ? companyAddress : '1');

            Swal.fire({
                title: '<i class="fas fa-file-pdf" style="color:#dc3545;"></i> Generating PDF Preview...',
                html: '<p>Please wait while we generate your certificate PDF.</p><br><div class="spinner-border text-danger"></div>',
                allowOutsideClick: false,
                showConfirmButton: false
            });

            $.ajax({
                url: '{{ route("oven.preview-from-form") }}',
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
            let compId = selected.data('company-id');
            let compAddress = selected.data('company-address');
            let taskId = selected.attr('data-task-id') || selected.data('task-id');
            let orderDate = selected.data('order-date');
            let receiptNo = selected.data('receipt-no');
            let challanNo = selected.attr('data-challan-no') || selected.data('challan-no');
            let challanDate = selected.attr('data-challan-date') || selected.data('challan-date');
            let certNum = selected.data('cert-num');

            $('#task_id').val(taskId || '');
            if (challanNo) $('#challan_no').val(challanNo);
            if (challanDate) $('#challan_date').val(challanDate);

            if ($(this).val()) {
                CertAuditTracker.addEvent('Linked Order Selected', orderText, 'fa-shopping-cart', 'primary', '#cce5ff', 'order_' + $(this).val());
            }

            if (compId) {
                $('#company_id').val(compId).trigger('change.select2');
            }
            if (compAddress) {
                $('#company_address').val(compAddress);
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
            generateCertNumber();
        });

        // When Company changes
        $('#company_id').on('change', function() {
            let selected = $(this).find(':selected');
            let compName = selected.text().trim();
            let address = selected.data('address');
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

        $('#certificateForm').on('submit', function() {
            let certNum = $('#certificate_number').val() || 'In Progress';
            CertAuditTracker.addEvent('Submitting Certificate', 'Saving record #' + certNum + ' to database', 'fa-save', 'success', '#d4edda');
        });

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

        $(document).ready(function() {
            updateNoteButtons();
        });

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

        // ============================================
        // DOCUMENT READY - MAIN
        // ============================================
        $(document).ready(function() {
            $('#calibrated_at').on('change', toggleChallanFields);
            toggleChallanFields();

            if ($('#order_id').val()) {
                $('#order_id').trigger('change');
            } else if ($('#company_id').val()) {
                $('#company_id').trigger('change');
            } else {
                generateCertNumber();
            }
        });
    </script>
@endsection
