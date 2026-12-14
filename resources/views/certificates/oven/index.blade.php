{{-- resources/views/certificates/create.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Add Oven Certificate')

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
        .oven-row {
            border-bottom: 1px solid #e9ecef;
        }
        .oven-row:last-child {
            border-bottom: none;
        }
        .oven-row td {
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
        .oven-error {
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
                        <i class="fas fa-certificate"></i> Add Oven Certificate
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
                                        <input type="text" name="equipment_description" class="form-control" value="Oven">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Make</label>
                                        <input type="text" name="make" class="form-control" value="Binder">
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
                                        <input type="text" name="model_no" class="form-control" value="ED 56">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Least Count</label>
                                        <div class="input-group">
                                            <input type="number" step="0.000001" name="least_count" id="least_count" class="form-control" value="0.1">
                                            <div class="input-group-append">
                                                <select name="least_count_unit" class="form-control" style="width: 80px;">
                                                    <option value="°C" selected>°C</option>
                                                    <option value="°F">°F</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Serial No</label>
                                        <input type="text" name="serial_no" class="form-control" value="16-07009">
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
                                        <input type="text" name="identification_no" class="form-control" value="Eq. ID-248">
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
                                    <!-- Row 1 - Data Logger With RTD Sensor -->
                                    <tr class="standard-instrument-row" data-row="1">
                                        <td>1</td>
                                        <td>
                                            <input type="checkbox" name="standard_selected_1" class="standard-checkbox" value="1" checked>
                                        </td>
                                        <td>
                                            <input type="text" name="standard_name_1" class="form-control standard-name" value="Data Logger With RTD Sensor" style="width:100%;" readonly>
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
                                        <input type="number" step="0.1" name="ambient_humidity" id="ambient_humidity" class="form-control" value="65.3">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- CALIBRATION RESULTS - OVEN -->
                    <!-- ============================================ -->
                    <div class="section-card">
                        <div class="section-header">
                            <i class="fas fa-chart-bar"></i> Calibration Results
                        </div>
                        <div class="card-body">

                            <!-- Oven Temperature Calibration -->
                            <h5 class="mt-3">Temperature Calibration :</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered result-table" id="ovenTable">
                                    <thead>
                                    <tr>
                                        <th style="width:10%;">S.No.</th>
                                        <th style="width:20%;">Temperature Set At (°C)</th>
                                        <th style="width:25%;">UUC Readings (°C)</th>
                                        <th style="width:20%;">Standard Readings (°C)</th>
                                        <th style="width:15%;">Error (°C)</th>
                                        <th style="width:15%;">Uncertainty(±) (°C)</th>
                                        <th style="width:5%;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="ovenTableBody">
                                    <!-- Row 1 -->
                                    <tr class="oven-row" data-row="1">
                                        <td>1</td>
                                        <td><input type="number" step="0.1" name="oven_set_1" class="form-control oven-set" value="35" style="width:100%;"></td>
                                        <td>
                                            <div class="input-group-inline">
                                                <input type="number" step="0.1" name="oven_uuc_1" class="form-control spec-input oven-uuc" value="35.0" style="width:55%;">
                                                <span class="plus-minus">±</span>
                                                <input type="number" step="0.1" name="oven_tolerance_1" class="form-control tolerance-input oven-tolerance" value="2" style="width:25%;">
                                            </div>
                                        </td>
                                        <td><input type="number" step="0.1" name="oven_std_1" class="form-control oven-std" value="35.1" style="width:100%;"></td>
                                        <td><input type="text" name="oven_error_1" class="form-control oven-error" value="-0.1" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="oven_unc_1" class="form-control oven-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-oven-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Row 2 -->
                                    <tr class="oven-row" data-row="2">
                                        <td>2</td>
                                        <td><input type="number" step="0.1" name="oven_set_2" class="form-control oven-set" value="37" style="width:100%;"></td>
                                        <td>
                                            <div class="input-group-inline">
                                                <input type="number" step="0.1" name="oven_uuc_2" class="form-control spec-input oven-uuc" value="37.0" style="width:55%;">
                                                <span class="plus-minus">±</span>
                                                <input type="number" step="0.1" name="oven_tolerance_2" class="form-control tolerance-input oven-tolerance" value="2" style="width:25%;">
                                            </div>
                                        </td>
                                        <td><input type="number" step="0.1" name="oven_std_2" class="form-control oven-std" value="37.3" style="width:100%;"></td>
                                        <td><input type="text" name="oven_error_2" class="form-control oven-error" value="-0.3" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="oven_unc_2" class="form-control oven-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-oven-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Row 3 -->
                                    <tr class="oven-row" data-row="3">
                                        <td>3</td>
                                        <td><input type="number" step="0.1" name="oven_set_3" class="form-control oven-set" value="40" style="width:100%;"></td>
                                        <td>
                                            <div class="input-group-inline">
                                                <input type="number" step="0.1" name="oven_uuc_3" class="form-control spec-input oven-uuc" value="40.0" style="width:55%;">
                                                <span class="plus-minus">±</span>
                                                <input type="number" step="0.1" name="oven_tolerance_3" class="form-control tolerance-input oven-tolerance" value="2" style="width:25%;">
                                            </div>
                                        </td>
                                        <td><input type="number" step="0.1" name="oven_std_3" class="form-control oven-std" value="40.3" style="width:100%;"></td>
                                        <td><input type="text" name="oven_error_3" class="form-control oven-error" value="-0.3" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="oven_unc_3" class="form-control oven-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-oven-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Row 4 -->
                                    <tr class="oven-row" data-row="4">
                                        <td>4</td>
                                        <td><input type="number" step="0.1" name="oven_set_4" class="form-control oven-set" value="50" style="width:100%;"></td>
                                        <td>
                                            <div class="input-group-inline">
                                                <input type="number" step="0.1" name="oven_uuc_4" class="form-control spec-input oven-uuc" value="50.0" style="width:55%;">
                                                <span class="plus-minus">±</span>
                                                <input type="number" step="0.1" name="oven_tolerance_4" class="form-control tolerance-input oven-tolerance" value="2" style="width:25%;">
                                            </div>
                                        </td>
                                        <td><input type="number" step="0.1" name="oven_std_4" class="form-control oven-std" value="50.2" style="width:100%;"></td>
                                        <td><input type="text" name="oven_error_4" class="form-control oven-error" value="-0.2" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="oven_unc_4" class="form-control oven-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-oven-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Row 5 -->
                                    <tr class="oven-row" data-row="5">
                                        <td>5</td>
                                        <td><input type="number" step="0.1" name="oven_set_5" class="form-control oven-set" value="60" style="width:100%;"></td>
                                        <td>
                                            <div class="input-group-inline">
                                                <input type="number" step="0.1" name="oven_uuc_5" class="form-control spec-input oven-uuc" value="60.0" style="width:55%;">
                                                <span class="plus-minus">±</span>
                                                <input type="number" step="0.1" name="oven_tolerance_5" class="form-control tolerance-input oven-tolerance" value="2" style="width:25%;">
                                            </div>
                                        </td>
                                        <td><input type="number" step="0.1" name="oven_std_5" class="form-control oven-std" value="60.4" style="width:100%;"></td>
                                        <td><input type="text" name="oven_error_5" class="form-control oven-error" value="-0.4" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="oven_unc_5" class="form-control oven-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-oven-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Row 6 -->
                                    <tr class="oven-row" data-row="6">
                                        <td>6</td>
                                        <td><input type="number" step="0.1" name="oven_set_6" class="form-control oven-set" value="105" style="width:100%;"></td>
                                        <td>
                                            <div class="input-group-inline">
                                                <input type="number" step="0.1" name="oven_uuc_6" class="form-control spec-input oven-uuc" value="105.0" style="width:55%;">
                                                <span class="plus-minus">±</span>
                                                <input type="number" step="0.1" name="oven_tolerance_6" class="form-control tolerance-input oven-tolerance" value="2" style="width:25%;">
                                            </div>
                                        </td>
                                        <td><input type="number" step="0.1" name="oven_std_6" class="form-control oven-std" value="104.6" style="width:100%;"></td>
                                        <td><input type="text" name="oven_error_6" class="form-control oven-error" value="0.4" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="oven_unc_6" class="form-control oven-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-oven-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- Row 7 -->
                                    <tr class="oven-row" data-row="7">
                                        <td>7</td>
                                        <td><input type="number" step="0.1" name="oven_set_7" class="form-control oven-set" value="110" style="width:100%;"></td>
                                        <td>
                                            <div class="input-group-inline">
                                                <input type="number" step="0.1" name="oven_uuc_7" class="form-control spec-input oven-uuc" value="110.0" style="width:55%;">
                                                <span class="plus-minus">±</span>
                                                <input type="number" step="0.1" name="oven_tolerance_7" class="form-control tolerance-input oven-tolerance" value="2" style="width:25%;">
                                            </div>
                                        </td>
                                        <td><input type="number" step="0.1" name="oven_std_7" class="form-control oven-std" value="109.7" style="width:100%;"></td>
                                        <td><input type="text" name="oven_error_7" class="form-control oven-error" value="0.3" style="width:100%;" readonly></td>
                                        <td><input type="number" step="0.01" name="oven_unc_7" class="form-control oven-uncertainty" value="0.1" style="width:100%;" readonly></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-oven-row" title="Remove this row" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="text-center btn-add-oven">
                                    <button type="button" class="btn btn-sm btn-success" id="addOvenRow">
                                        <i class="fas fa-plus"></i> Add Oven Row (Max 8)
                                    </button>
                                </div>
                            </div>

                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle"></i> <strong>Note:</strong>
                                <ul class="mb-0">
                                    <li>Error = UUC Reading - Standard Reading</li>
                                    <li>All readings are in °C</li>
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
                                            <input type="text" name="remark_2" class="form-control remark-text" value="Calibration points are taken as per customer request. UUC = Unit Under Calibration." style="width:100%;">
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
                                            <input type="text" name="remark_3" class="form-control remark-text" value="The results relate only to the items calibrated." style="width:100%;">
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
                                            <input type="text" name="remark_4" class="form-control remark-text" value="Certificate Valid date are given based on Customer Request." style="width:100%;">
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
                                            <input type="text" name="remark_5" class="form-control remark-text" value="The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2" style="width:100%;">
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
                                            <input type="text" name="remark_6" class="form-control remark-text" value="The Certificate Is Issued Subject To Conditions Stated Overleaf." style="width:100%;">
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
                                <div class="col-md-4"><label>Calibrated By</label><select name="calibrated_by" class="form-control"><option value="Mujammil Hossen">Mujammil Hossen</option></select></div>
                                <div class="col-md-6"><label>Designation</label><input type="text" name="calibrated_designation" class="form-control" value="Asst. Technical Manager"></div>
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
            let currentStandardRow = 1;

            function updateStandardButtons() {
                let visibleRows = $('#standardInstrumentsBody .standard-instrument-row:visible').length;

                if (visibleRows >= maxStandardRows) {
                    $('#addStandardRow').hide();
                } else {
                    $('#addStandardRow').show();
                }

                $('.remove-standard-row').hide();
                $('#standardInstrumentsBody .standard-instrument-row:visible .remove-standard-row').show();
                $('#standardInstrumentsBody .standard-instrument-row[data-row="1"] .remove-standard-row').hide();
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

                if (rowNum > 1) {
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
        // OVEN ROWS - ADD/REMOVE
        // ============================================
        (function() {
            let maxOvenRows = 8;
            let currentOvenRow = 7;

            function updateOvenButtons() {
                let visibleRows = $('#ovenTableBody .oven-row:visible').length;

                // Show/hide add button
                if (visibleRows >= maxOvenRows) {
                    $('#addOvenRow').hide();
                } else {
                    $('#addOvenRow').show();
                }

                // Show all remove buttons (including first 7 rows)
                $('.remove-oven-row').show();

                // If only one row is visible, hide its remove button (keep at least one row)
                if (visibleRows <= 1) {
                    $('#ovenTableBody .oven-row:visible .remove-oven-row').hide();
                }
            }

            // Add oven row
            $('#addOvenRow').on('click', function() {
                let visibleRows = $('#ovenTableBody .oven-row:visible').length;

                if (visibleRows < maxOvenRows) {
                    currentOvenRow++;
                    let newRowNum = currentOvenRow;

                    let newRow = `
                        <tr class="oven-row" data-row="${newRowNum}">
                            <td>${newRowNum}</td>
                            <td><input type="number" step="0.1" name="oven_set_${newRowNum}" class="form-control oven-set" value="" style="width:100%;"></td>
                            <td>
                                <div class="input-group-inline">
                                    <input type="number" step="0.1" name="oven_uuc_${newRowNum}" class="form-control spec-input oven-uuc" value="" style="width:55%;">
                                    <span class="plus-minus">±</span>
                                    <input type="number" step="0.1" name="oven_tolerance_${newRowNum}" class="form-control tolerance-input oven-tolerance" value="2" style="width:25%;">
                                </div>
                            </td>
                            <td><input type="number" step="0.1" name="oven_std_${newRowNum}" class="form-control oven-std" value="" style="width:100%;"></td>
                            <td><input type="text" name="oven_error_${newRowNum}" class="form-control oven-error" value="" style="width:100%;" readonly></td>
                            <td><input type="number" step="0.01" name="oven_unc_${newRowNum}" class="form-control oven-uncertainty" value="0.1" style="width:100%;" readonly></td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-oven-row" title="Remove this row">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;

                    $('#ovenTableBody').append(newRow);
                    updateOvenButtons();
                }
            });

            // Remove oven row
            $(document).on('click', '.remove-oven-row', function() {
                let row = $(this).closest('.oven-row');
                let rowNum = parseInt(row.data('row'));
                let visibleRows = $('#ovenTableBody .oven-row:visible').length;

                // Don't allow removing the last row
                if (visibleRows <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Cannot Remove',
                        text: 'You must have at least one row.',
                        timer: 2000,
                        showConfirmButton: true
                    });
                    return;
                }

                row.remove();
                // Renumber remaining rows
                $('#ovenTableBody .oven-row').each(function(index) {
                    let newNum = index + 1;
                    $(this).find('td:first-child').text(newNum);
                    $(this).attr('data-row', newNum);

                    // Update name attributes
                    $(this).find('.oven-set').attr('name', 'oven_set_' + newNum);
                    $(this).find('.oven-uuc').attr('name', 'oven_uuc_' + newNum);
                    $(this).find('.oven-tolerance').attr('name', 'oven_tolerance_' + newNum);
                    $(this).find('.oven-std').attr('name', 'oven_std_' + newNum);
                    $(this).find('.oven-error').attr('name', 'oven_error_' + newNum);
                    $(this).find('.oven-uncertainty').attr('name', 'oven_unc_' + newNum);
                });
                updateOvenButtons();
            });

            // Initialize
            $(document).ready(function() {
                updateOvenButtons();
                $('.oven-error').each(function() {
                    calculateOvenError($(this).closest('tr'));
                });
            });
        })();

        // ============================================
        // OVEN CALCULATIONS - AUTO CALCULATE ERROR AND UNCERTAINTY
        // ============================================
        function calculateOvenError(row) {
            let uuc = parseFloat($(row).find('.oven-uuc').val()) || 0;
            let std = parseFloat($(row).find('.oven-std').val()) || 0;

            if (uuc || std) {
                let diff = uuc - std;
                $(row).find('.oven-error').val(diff.toFixed(1));

                // Uncertainty is 0.1°C as per Excel data
                $(row).find('.oven-uncertainty').val(0.1);
            }
        }

        $(document).on('input', '.oven-uuc, .oven-std', function() {
            calculateOvenError($(this).closest('tr'));
        });

        // ============================================
        // REMARKS - ADD/REMOVE ROWS
        // ============================================
        (function() {
            let maxRemarkRows = 50;
            let currentRemarkRow = 6;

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

        function processPDFGeneration(leftLogo, rightLogo, headerTitle, watermark, companyAddress) {
            const certData = getCertificateData();
            var formData = new FormData(document.getElementById('certificateForm'));

            // Append collected structured data as JSON
            formData.set('standard_instruments', JSON.stringify(certData.standard_instruments));
            formData.set('remarks', JSON.stringify(certData.remarks));
            formData.set('notes', JSON.stringify(certData.notes));
            formData.set('oven_data', JSON.stringify(certData.oven_data));

            // Set explicit string values
            formData.set('certificate_number', certData.certificate_number);
            formData.set('company_name', certData.company_name);
            formData.set('company_address', certData.company_address);
            formData.set('reference_standard', certData.reference_standard);

            // Logo permissions
            formData.set('include_left_logo', leftLogo);
            formData.set('include_right_logo', rightLogo);
            formData.set('include_header_title', headerTitle !== undefined ? headerTitle : '1');
            formData.set('include_watermark', watermark !== undefined ? watermark : '0');
            formData.set('include_company_address', companyAddress !== undefined ? companyAddress : '1');

            // Show loading spinner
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

            // Get Oven data
            let ovenData = [];
            $('#ovenTableBody .oven-row:visible').each(function() {
                let row = $(this);
                ovenData.push({
                    set: row.find('.oven-set').val() || '',
                    uuc: row.find('.oven-uuc').val() || '',
                    tolerance: row.find('.oven-tolerance').val() || '',
                    std: row.find('.oven-std').val() || '',
                    error: row.find('.oven-error').val() || '',
                    uncertainty: row.find('.oven-uncertainty').val() || ''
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
                equipment_description: $('input[name="equipment_description"]').val() || '',
                make: $('input[name="make"]').val() || '',
                model_no: $('input[name="model_no"]').val() || '',
                least_count: $('#least_count').val() || '',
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
                standard_instruments: standardInstruments,
                remarks: remarks,
                oven_data: ovenData,
                notes: notes
            };
        }

        // ============================================
        // BUILD CERTIFICATE HTML
        // ============================================
        function buildCertificateHTML(data) {
            const totalPages = 1;

            let standardRows = '';
            if (data.standard_instruments && data.standard_instruments.length > 0) {
                data.standard_instruments.forEach(function(item) {
                    standardRows += `<tr><td>${item.name || '-'}</td><td>${item.sr_id || '-'}</td><td>${item.valid_upto || '-'}</td><td>${item.traceability || '-'}</td></tr>`;
                });
            } else {
                standardRows = `<tr><td>Data Logger With RTD Sensor</td><td>C00817800/PCSL_TH_18</td><td>2026-10-26</td><td>Transcal Technologies LLP, Bengaluru</td></tr>`;
            }

            let remarksHtml = '';
            if (data.remarks && data.remarks.length > 0) {
                data.remarks.forEach(function(remark, index) {
                    remarksHtml += `<li>${index + 1}. ${remark}</li>`;
                });
            } else {
                remarksHtml = `<li>1. Calibration results are given as the average of 3 readings.</li>
                               <li>2. Calibration points are taken as per customer request. UUC = Unit Under Calibration.</li>
                               <li>3. The results relate only to the items calibrated.</li>
                               <li>4. Certificate Valid date are given based on Customer Request.</li>
                               <li>5. The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2</li>
                               <li>6. The Certificate Is Issued Subject To Conditions Stated Overleaf.</li>`;
            }

            let ovenRows = '';
            if (data.oven_data && data.oven_data.length > 0) {
                data.oven_data.forEach(function(item, index) {
                    let uucDisplay = item.uuc;
                    if (item.tolerance) {
                        uucDisplay += ' ± ' + item.tolerance;
                    }
                    ovenRows += `<tr>
                        <td>${index + 1}</td>
                        <td>${item.set || ''}</td>
                        <td>${uucDisplay}</td>
                        <td>${item.std || ''}</td>
                        <td>${item.error || ''}</td>
                        <td>${item.uncertainty || ''}</td>
                    </tr>`;
                });
            } else {
                ovenRows = `<tr><td>1</td><td>35</td><td>35.0 ± 2</td><td>35.1</td><td>-0.1</td><td>0.1</td></tr>
                            <tr><td>2</td><td>37</td><td>37.0 ± 2</td><td>37.3</td><td>-0.3</td><td>0.1</td></tr>
                            <tr><td>3</td><td>40</td><td>40.0 ± 2</td><td>40.3</td><td>-0.3</td><td>0.1</td></tr>
                            <tr><td>4</td><td>50</td><td>50.0 ± 2</td><td>50.2</td><td>-0.2</td><td>0.1</td></tr>
                            <tr><td>5</td><td>60</td><td>60.0 ± 2</td><td>60.4</td><td>-0.4</td><td>0.1</td></tr>
                            <tr><td>6</td><td>105</td><td>105.0 ± 2</td><td>104.6</td><td>0.4</td><td>0.1</td></tr>
                            <tr><td>7</td><td>110</td><td>110.0 ± 2</td><td>109.7</td><td>0.3</td><td>0.1</td></tr>`;
            }

            return `
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    * { margin: 0; padding: 0; box-sizing: border-box; }
                    @page { size: A4 portrait; margin: 8mm 10mm 8mm 10mm; }
                    body { font-family: Arial, Helvetica, sans-serif; background: white; }
                    .page { width: 100%; background: white; padding: 8px 12px 12px 12px; position: relative; }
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
                    .results-table th { font-weight: 700; font-size: 9px; background: #f5f5f5; }
                    .test-title { font-weight: 700; font-size: 11px; margin: 6px 0 4px 0; background: #e8e8e8; padding: 2px 6px; }
                    .page-footer { margin-top: 10px; font-size: 8px; text-align: center; color: #4b5563; border-top: 1px dashed #ccc; padding-top: 6px; }
                    @media print { .page { padding: 4px 8px 8px 8px; } .logo-img { height: 50px; } .title { font-size: 18px; } }
                </style>
            </head>
            <body>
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
                                        <tr><td class="label">Certificate No</td><td class="colon-cell">:</td><td class="value-cell">${data.certificate_number || 'PCSL-260401-277-12'}</td></tr>
                                        <tr><td class="label">Date of calibration</td><td class="colon-cell">:</td><td class="value-cell">${data.calibration_date || '2026-04-01'}</td></tr>
                                    </table>
                                </td>
                                <td style="width:50%;">
                                    <table class="inner-table">
                                        <tr><td class="label">Date of Issue</td><td class="colon-cell">:</td><td class="value-cell">${data.issue_date || '2026-04-02'}</td></tr>
                                        <tr><td class="label">Recom. Due Date</td><td class="colon-cell">:</td><td class="value-cell">${data.next_calibration_date || '2027-04-01'}</td></tr>
                                    </table>
                                </td>
                            </tr>
                            <tr class="separator-row"><td colspan="2"></td></tr>
                            <tr>
                                <td style="width:50%; vertical-align: top;">
                                    <table class="inner-table">
                                        <tr><td colspan="3"><span class="subheading">Customer Details</span></td></tr>
                                        <tr><td colspan="3" class="value-cell address-text">${data.company_name || 'Textile Testing Services Ltd. (DBL Group)'}<br>${data.company_address || 'Nayapara, Kashimpur, Gazipur, Bangladesh.'}</td></tr>
                                    </table>
                                </td>
                                <td style="width:50%; vertical-align: top;">
                                    <table class="inner-table">
                                        <tr><td class="label">Receipt No</td><td class="colon-cell">:</td><td class="value-cell">${data.receipt_no || 'PCSL-260401-277'}</td></tr>
                                        <tr><td class="label">Date of Receipt</td><td class="colon-cell">:</td><td class="value-cell">${data.receipt_date || '2026-03-31'}</td></tr>
                                        <tr><td class="label">Calibrated At</td><td class="colon-cell">:</td><td class="value-cell">${data.calibrated_at || 'Onsite'}</td></tr>
                                        <tr><td class="label">Cond. On Receipt</td><td class="colon-cell">:</td><td class="value-cell">${data.condition_on_receipt || 'Satisfactory'}</td></tr>
                                        <tr><td class="label">Location</td><td class="colon-cell">:</td><td class="value-cell">${data.location || 'TTSL'}</td></tr>
                                    </table>
                                </td>
                            </tr>
                            <tr class="separator-row"><td colspan="2"></td></tr>
                            <tr><td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Details of Unit Under Calibration :</span></td></tr>
                            <tr>
                                <td colspan="2" style="padding-top: 0;">
                                    <table style="width:100%; border-collapse: collapse; font-size:10px;">
                                        <tr>
                                            <td style="width: 15%; padding: 3px 3px 3px 0; font-weight: 700;">Description</td>
                                            <td style="width: 2%; padding: 3px 0;">:</td>
                                            <td style="width: 30%; padding: 3px 3px;">${data.equipment_description || 'Oven'}</td>
                                            <td style="width: 15%; padding: 3px 3px; font-weight: 700;">Make</td>
                                            <td style="width: 2%; padding: 3px 0;">:</td>
                                            <td style="width: 36%; padding: 3px 3px;">${data.make || 'Binder'}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 3px 3px 3px 0; font-weight: 700;">Range</td>
                                            <td style="padding: 3px 0;">:</td>
                                            <td style="padding: 3px 3px;">As Per Report</td>
                                            <td style="padding: 3px 3px; font-weight: 700;">Model</td>
                                            <td style="padding: 3px 0;">:</td>
                                            <td style="padding: 3px 3px;">${data.model_no || 'ED 56'}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 3px 3px 3px 0; font-weight: 700;">Least Count</td>
                                            <td style="padding: 3px 0;">:</td>
                                            <td style="padding: 3px 3px;">${data.least_count || '0.1'} ${data.least_count_unit || '°C'}</td>
                                            <td style="padding: 3px 3px; font-weight: 700;">Serial No.</td>
                                            <td style="padding: 3px 0;">:</td>
                                            <td style="padding: 3px 3px;">${data.serial_no || '16-07009'}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 3px 3px 3px 0; font-weight: 700;">Accuracy</td>
                                            <td style="padding: 3px 0;">:</td>
                                            <td style="padding: 3px 3px;">${data.equipment_class || '--'}</td>
                                            <td style="padding: 3px 3px; font-weight: 700;">Identification No.</td>
                                            <td style="padding: 3px 0;">:</td>
                                            <td style="padding: 3px 3px;">${data.identification_no || 'Eq. ID-248'}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr class="separator-row"><td colspan="2"></td></tr>
                            <tr><td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Details of Standard Used :</span></td></tr>
                            <tr>
                                <td colspan="2" style="padding-top: 0;">
                                    <table class="standard-details-table">
                                        <thead><tr><th style="width:22%;">Name</th><th style="width:22%;">Sr. No./Id. No.</th><th style="width:22%;">Valid Upto</th><th style="width:34%;">Traceability</th></tr></thead>
                                        <tbody>${standardRows}</tbody>
                                    </table>
                                    <div style="margin-top: 6px; display: flex; flex-wrap: wrap; gap: 10px; align-items: baseline; padding-top: 4px; border-top: 1.5px solid black;">
                                        <div style="display: flex; align-items: baseline; gap: 4px;"><span style="font-weight: 700; font-size:10px;">Work Instruction No.</span><span>:</span><span style="font-size:10px;">${data.work_instruction_no || 'TP-08'}</span></div>
                                        <div style="display: flex; align-items: baseline; gap: 4px;"><span style="font-weight: 700; font-size:10px;">Ref. Standard No.</span><span>:</span><span style="font-size:10px;">${data.reference_standard || 'DKD-R 5-7'}</span></div>
                                    </div>
                                    <div class="env-details" style="border-top: 1.5px solid black;">
                                        <div class="env-row">
                                            <div class="env-item"><span class="env-label">Environmental Details</span><span>:</span><span>Temperature : ${data.ambient_temperature || '25.4'}°C</span></div>
                                            <div class="env-item"><span class="env-label"></span><span></span><span>Relative Humidity : ${data.ambient_humidity || '65.3'}% RH</span></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr class="separator-row"><td colspan="2"></td></tr>
                            <tr><td colspan="2" style="padding-bottom: 0; padding-top: 3px;"><span class="subheading">Calibration Results :</span></td></tr>
                            <tr><td colspan="2" style="padding-top: 0;">
                                <div class="test-title">Temperature Calibration :</div>
                                <table class="results-table">
                                    <thead>
                                        <tr>
                                            <th>S.No.</th>
                                            <th>Temperature Set At (°C)</th>
                                            <th>UUC Readings (°C)</th>
                                            <th>Standard Readings (°C)</th>
                                            <th>Error (°C)</th>
                                            <th>Uncertainty(±) (°C)</th>
                                        </tr>
                                    </thead>
                                    <tbody>${ovenRows}</tbody>
                                </table>
                            </td></tr>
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
                                    <div class="signature-box"><div class="signature-line"></div><div class="signature-detail">Calibrated By: ${data.calibrated_by || 'Mujammil Hossen'}</div><div class="signature-detail">Designation: ${data.calibrated_designation || 'Asst. Technical Manager'}</div></div>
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

            generateCertNumber();
            $('#company_id').on('change', generateCertNumber);
            $('#certificate_number_suffix').on('input', function() {
                updateCertificateNumber();
            });
        });
    </script>
@endsection
