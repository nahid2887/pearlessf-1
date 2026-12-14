{{-- resources/views/certificates/lux/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Digital Lux Meter Calibration Certificate')

@section('admin')
<style>
    .section-card {
        margin-bottom: 25px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
    }
    .section-header {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
        padding: 12px 20px;
        font-weight: 600;
        font-size: 15px;
    }
    .info-box-small {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 12px;
        text-align: center;
        margin-bottom: 15px;
        border: 1px solid #e9ecef;
    }
    .info-box-small h4 {
        margin: 0;
        font-size: 20px;
        font-weight: bold;
    }
    .info-box-small p {
        margin: 4px 0 0;
        color: #6c757d;
        font-size: 12px;
    }
    .result-table th {
        background: #f1f4f8;
        font-weight: 600;
        font-size: 12px;
        text-align: center;
        vertical-align: middle;
    }
    .result-table td {
        text-align: center;
        vertical-align: middle;
        padding: 6px 4px;
    }
    .result-table input {
        text-align: center;
        font-size: 12px;
    }
    .required:after {
        content: " *";
        color: red;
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
        padding: 25px 35px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
</style>

<!-- Top Section Header (as per screenshot) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="card-title font-weight-bold" style="color: #0f766e;">
                    <i class="fas fa-certificate"></i> Digital Lux Meter Calibration
                </h1>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-danger btn-generate-pdf">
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
            
            <!-- Left Side: Main Form Column (9 Cols) -->
            <div class="col-xl-9 col-lg-8">
                <form id="luxCertForm" method="POST" action="{{ route('lux.preview') }}">
                    @csrf

                    <!-- SECTION 1: General Information (Same as speedtimetemplength) -->
                    <div class="section-card shadow-sm">
                        <div class="section-header">
                            <i class="fas fa-info-circle mr-1"></i> General Information
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="required font-weight-bold text-dark">Certificate No</label>
                                        <input type="text" name="certificate_number" id="certificate_number" class="form-control font-weight-bold font-monospace" style="background:#f8fafc;" readonly placeholder="PCSL-YYMMDD-XXXXX-YYYY" required>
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
                                        <label class="font-weight-bold text-dark">Receipt No</label>
                                        <input type="text" name="receipt_no" id="receipt_no" class="form-control font-weight-bold font-monospace" style="background:#f8fafc;" readonly placeholder="PCSL-YYMMDD-XXXXX">
                                        <small class="text-muted">Auto format: PCSL-YYMMDD-XXXXX</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="required font-weight-bold text-dark">Date of Calibration</label>
                                        <input type="date" name="calibration_date" id="calibration_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="required font-weight-bold text-dark">Date of Issue</label>
                                        <input type="date" name="issue_date" id="issue_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="required font-weight-bold text-dark">Recom. Due Date</label>
                                        <input type="date" name="next_calibration_date" id="next_calibration_date" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: Customer & Order Details (Same as speedtimetemplength) -->
                    <div class="section-card shadow-sm">
                        <div class="section-header">
                            <i class="fas fa-building mr-1"></i> Customer &amp; Order Details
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
                                            <label class="required font-weight-bold text-dark">Company Name</label>
                                            <select name="company_id" id="company_id" class="form-control select2" data-placeholder="Search or select company..." required>
                                                <option value=""></option>
                                                @foreach($companies ?? [] as $company)
                                                    <option value="{{ $company->id }}"
                                                            data-name="{{ $company->name }}"
                                                            data-address="{{ $company->full_address ?? ($company->address ?? '') }}"
                                                            {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                                        {{ $company->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="company_name" id="company_name" value="{{ $companies->first()->name ?? '' }}">
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold text-dark">Address</label>
                                            <input type="text" name="company_address" id="company_address" class="form-control" placeholder="Company Address will auto-fill">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-dark">Date of Receipt</label>
                                                    <input type="date" name="receipt_date" id="receipt_date" class="form-control" value="{{ date('Y-m-d') }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-dark">Calibrated at</label>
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
                                                    <label class="font-weight-bold text-dark">Cond. On Receipt</label>
                                                    <select name="condition_on_receipt" class="form-control">
                                                        <option value="Good" selected>Good</option>
                                                        <option value="Satisfactory">Satisfactory</option>
                                                        <option value="Damaged">Damaged</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-dark">Location</label>
                                                    <input type="text" name="location" id="location" class="form-control" value="" placeholder="Test Location">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" id="locationFields" style="display:none;">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-dark">Challan No</label>
                                                <input type="text" name="challan_no" id="challan_no" class="form-control" value="PCSL/CH/001">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-dark">Challan Date</label>
                                                <input type="date" name="challan_date" id="challan_date" class="form-control" value="{{ date('Y-m-d', strtotime('-3 days')) }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: Details of Unit Under Calibration (UUC) -->
                    <div class="section-card shadow-sm">
                        <div class="section-header">
                            <i class="fas fa-microscope mr-1"></i> Details of Unit Under Calibration (UUC)
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="required font-weight-bold text-dark">Description</label>
                                    <input type="text" name="equipment_name" class="form-control" value="Digital Lux Meter" required>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Make</label>
                                    <input type="text" name="make" class="form-control" value="FLUKE">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Model No.</label>
                                    <input type="text" name="model_no" class="form-control" value="941">
                                </div>
                            </div>

                            <!-- Range with Min and Max inputs -->
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark d-flex justify-content-between">
                                        <span>Range (Min &amp; Max Option)</span>
                                        <span class="text-primary small" id="rangeDisplayPreview">0 to 200000 lux</span>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text bg-light text-muted">Min</span></div>
                                        <input type="number" step="any" name="range_min" id="range_min" class="form-control range-builder" value="0">
                                        <div class="input-group-prepend input-group-append"><span class="input-group-text bg-light text-muted">Max</span></div>
                                        <input type="number" step="any" name="range_max" id="range_max" class="form-control range-builder" value="200000">
                                        <div class="input-group-append">
                                            <input type="text" name="range_unit" id="range_unit" class="form-control range-builder" value="lux" style="max-width: 80px; text-align: center;">
                                        </div>
                                    </div>
                                    <input type="hidden" name="range" id="range_full" value="0 to 200000 lux">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-dark">Least Count / Resolution</label>
                                    <input type="text" name="least_count" id="least_count" class="form-control" value="0.01/0.1/1/10/100 lux">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-dark">Serial No.</label>
                                    <input type="text" name="serial_no" class="form-control" value="1980123">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-dark">Accuracy</label>
                                    <input type="text" name="accuracy" class="form-control" value="± 3%">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-dark">Identification No.</label>
                                    <input type="text" name="identification_no" class="form-control" value="PCSL_ENV_20">
                                </div>

                                <!-- Reference Standard from DB -->
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-book-bookmark mr-1"></i> Reference Standard (DB)
                                    </label>
                                    <select id="refStandardSelect" class="form-control">
                                        <option value="">-- Choose Reference Standard --</option>
                                        @foreach($referenceStandards as $ref)
                                            <option value="{{ $ref->id }}"
                                                    data-ref-standard="{{ $ref->reference_standard }}"
                                                    data-work-instruction="{{ $ref->work_instruction_number }}"
                                                    {{ $ref->work_instruction_number == 'LX-01' ? 'selected' : '' }}>
                                                {{ $ref->reference_standard }} ({{ $ref->work_instruction_number }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="reference_standard" id="reference_standard_input" value="IS:3646 / ISO / In-House">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-dark">Work Instruction No.</label>
                                    <input type="text" name="work_instruction_no" id="work_instruction_no_input" class="form-control font-weight-bold" style="background:#f8fafc;" value="LX-01">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 4: Standard Used & Environmental Conditions -->
                    <div class="section-card shadow-sm">
                        <div class="section-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-balance-scale mr-1"></i> Standard Used &amp; Environmental Conditions</span>
                            <a href="{{ route('standards.lux.index') }}" target="_blank" class="btn btn-light btn-xs text-primary font-weight-bold">
                                <i class="fas fa-external-link-alt mr-1"></i> Manage Standards Hub
                            </a>
                        </div>
                        <div class="card-body">
                            <!-- Master Standard Dropdown aligned with table -->
                            <div class="row align-items-center mb-3">
                                <div class="col-md-6 form-group mb-2 mb-md-0">
                                    <label class="font-weight-bold text-primary mb-1">
                                        <i class="fas fa-database mr-1"></i> Select Standard Instrument Master (From Database)
                                    </label>
                                    <select id="standardMasterSelect" class="form-control select2">
                                        <option value="">-- Select Master Standard to Auto-fill --</option>
                                        @foreach($standards as $std)
                                            <option value="{{ $std->id }}"
                                                    data-name="{{ $std->name }}"
                                                    data-sr="{{ $std->sr_id_no }}"
                                                    data-valid="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                    data-trace="{{ $std->traceability }}"
                                                    data-unc="{{ $std->expanded_uncertainty }}"
                                                    {{ $loop->first ? 'selected' : '' }}>
                                                {{ $std->name }} [SR/ID: {{ $std->sr_id_no }}] - Trace: {{ $std->traceability }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 form-group mb-2 mb-md-0">
                                    <label class="font-weight-bold text-dark mb-1">Ambient Temperature</label>
                                    <input type="text" name="ambient_temperature" class="form-control" value="(25 ± 5)°C">
                                </div>
                                <div class="col-md-3 form-group mb-2 mb-md-0">
                                    <label class="font-weight-bold text-dark mb-1">Relative Humidity</label>
                                    <input type="text" name="ambient_humidity" class="form-control" value="(50 ± 15)% RH">
                                </div>
                            </div>

                            <!-- Standards Table -->
                            <div class="table-responsive mt-3">
                                <table class="table table-bordered table-striped" id="standardsTable">
                                    <thead class="thead-light">
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 32%;">Standard Instrument Name</th>
                                        <th style="width: 25%;">SR / ID No</th>
                                        <th style="width: 18%;">Valid Upto</th>
                                        <th style="width: 20%;">Traceability</th>
                                        <th style="width: 5%;" class="text-center">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="standardsTableBody">
                                    <tr class="std-row" data-row="0">
                                        <td class="text-center font-weight-bold">1</td>
                                        <td>
                                            <select class="form-control form-control-sm std-name-select" name="standard_instruments[0][standard_id]">
                                                @foreach($standards as $std)
                                                    <option value="{{ $std->id }}"
                                                            data-name="{{ $std->name }}"
                                                            data-sr="{{ $std->sr_id_no }}"
                                                            data-valid="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                            data-trace="{{ $std->traceability }}"
                                                            {{ $loop->first ? 'selected' : '' }}>
                                                        {{ $std->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="standard_instruments[0][name]" class="std-name-input" value="{{ $standards->first()->name ?? 'Digital Lux Meter' }}">
                                        </td>
                                        <td>
                                            <input type="text" name="standard_instruments[0][sr_id]" class="form-control form-control-sm std-sr-input font-weight-bold" value="{{ $standards->first()->sr_id_no ?? '7190417/PCSL_ENV_15' }}">
                                        </td>
                                        <td>
                                            <input type="date" name="standard_instruments[0][valid_upto]" class="form-control form-control-sm std-valid-input" value="{{ $standards->first()->valid_upto ? $standards->first()->valid_upto->format('Y-m-d') : '2026-10-30' }}">
                                        </td>
                                        <td>
                                            <input type="text" name="standard_instruments[0][traceability]" class="form-control form-control-sm std-trace-input" value="{{ $standards->first()->traceability ?? 'G & B, Mumbai / NABL' }}">
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-std-row" disabled><i class="fas fa-times"></i></button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Add Standard Instrument Row Button -->
                            <div class="text-center mt-2">
                                <button type="button" class="btn btn-sm btn-primary font-weight-bold shadow-sm" id="btnAddStdRow">
                                    <i class="fas fa-plus mr-1"></i> Add Standard Instrument Row
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 5: Calibration Results (Observation Table with Standard & Range Badge) -->
                    <div class="section-card shadow-sm">
                        <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <i class="fas fa-table mr-1"></i> Calibration Results (Observation Table)
                                <span class="badge badge-light ml-2 text-dark font-weight-bold" id="obsStandardRangeBadge" style="font-size: 11px; padding: 4px 8px; border: 1px solid rgba(255,255,255,0.4);">
                                    <i class="fas fa-info-circle text-primary mr-1"></i> Standard: <span id="badgeStandardText">LX-01 / IS ISO Standards</span> | Range: <span id="badgeRangeText">0 to 200000 lux</span>
                                </span>
                            </div>
                            <button type="button" class="btn btn-light btn-sm font-weight-bold text-primary btn-add-test-point mt-1 mt-sm-0">
                                <i class="fas fa-plus mr-1"></i> Add Test Point Row
                            </button>
                        </div>
                        <div class="card-body p-2">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm result-table" id="testPointsTable">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" style="width: 18%;">Parameter / Range<br>(Resolution)</th>
                                        <th rowspan="2" style="width: 7%;">Resolution<br>(lux)</th>
                                        <th colspan="4" class="bg-primary text-white">UUC Reading (lux)</th>
                                        <th colspan="4" class="bg-info text-white">Standard Reading (lux)</th>
                                        <th rowspan="2" style="width: 8%;">Error<br>(lux)</th>
                                        <th rowspan="2" style="width: 8%;">Uncertainty<br>(% rdg)</th>
                                        <th rowspan="2" style="width: 4%;">Action</th>
                                    </tr>
                                    <tr>
                                        <th style="width: 7%;">R1</th>
                                        <th style="width: 7%;">R2</th>
                                        <th style="width: 7%;">R3</th>
                                        <th style="width: 8%; background:#e6f2ff; font-weight: bold;">AVG</th>
                                        <th style="width: 7%;">R1</th>
                                        <th style="width: 7%;">R2</th>
                                        <th style="width: 7%;">R3</th>
                                        <th style="width: 8%; background:#e6f9fc; font-weight: bold;">AVG</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($calculatedPoints as $idx => $pt)
                                        <tr class="test-point-row" data-index="{{ $idx }}">
                                            <td>
                                                <input type="text" name="test_points[{{ $idx }}][range_label]" class="form-control form-control-sm text-left font-weight-bold" value="{{ $pt['range_label'] }}">
                                            </td>
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][resolution]" class="form-control form-control-sm row-res" value="{{ $pt['resolution'] }}">
                                            </td>
                                            <td><input type="number" step="any" name="test_points[{{ $idx }}][uuc_r1]" class="form-control form-control-sm uuc-r1 row-calc-trigger" value="{{ $pt['uuc_r1'] }}"></td>
                                            <td><input type="number" step="any" name="test_points[{{ $idx }}][uuc_r2]" class="form-control form-control-sm uuc-r2 row-calc-trigger" value="{{ $pt['uuc_r2'] }}"></td>
                                            <td><input type="number" step="any" name="test_points[{{ $idx }}][uuc_r3]" class="form-control form-control-sm uuc-r3 row-calc-trigger" value="{{ $pt['uuc_r3'] }}"></td>
                                            <td>
                                                <input type="text" name="test_points[{{ $idx }}][uuc_avg]" class="form-control form-control-sm uuc-avg font-weight-bold bg-light" value="{{ number_format($pt['uuc_avg'], 2) }}" readonly>
                                            </td>
                                            <td><input type="number" step="any" name="test_points[{{ $idx }}][std_r1]" class="form-control form-control-sm std-r1 row-calc-trigger" value="{{ $pt['std_r1'] }}"></td>
                                            <td><input type="number" step="any" name="test_points[{{ $idx }}][std_r2]" class="form-control form-control-sm std-r2 row-calc-trigger" value="{{ $pt['std_r2'] }}"></td>
                                            <td><input type="number" step="any" name="test_points[{{ $idx }}][std_r3]" class="form-control form-control-sm std-r3 row-calc-trigger" value="{{ $pt['std_r3'] }}"></td>
                                            <td>
                                                <input type="text" name="test_points[{{ $idx }}][std_avg]" class="form-control form-control-sm std-avg font-weight-bold bg-light" value="{{ number_format($pt['std_avg'], 2) }}" readonly>
                                            </td>
                                            <td>
                                                <input type="text" name="test_points[{{ $idx }}][error]" class="form-control form-control-sm row-error font-weight-bold text-danger bg-light" value="{{ sprintf('%+.2f', $pt['error']) }}" readonly>
                                            </td>
                                            <td>
                                                <input type="text" name="test_points[{{ $idx }}][uncertainty]" class="form-control form-control-sm row-unc font-weight-bold text-success bg-light" value="{{ number_format($pt['expanded_percent'], 2) }}" readonly>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-pt-row"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Observation Summary Statistics Row (Placed after Calibration Results Table) -->
                    <div class="row mb-3">
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box-small shadow-sm">
                                <h4 class="text-primary" id="statTotalPoints">{{ count($calculatedPoints) }}</h4>
                                <p>Total Test Points</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box-small shadow-sm">
                                <h4 class="text-info" id="statMaxRange">200,000 lux</h4>
                                <p>Max Operating Range</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box-small shadow-sm">
                                <h4 class="text-danger" id="statMaxError">0.00 lux</h4>
                                <p>Max Observed Error</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box-small shadow-sm">
                                <h4 class="text-success" id="statExpandedUnc">6.03 %</h4>
                                <p>Reported Expanded Uncertainty</p>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 6: Remarks, Notes & Signatures -->
                    <div class="section-card shadow-sm">
                        <div class="section-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-sticky-note mr-2"></i> Remarks, Notes &amp; Signatures</span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark d-flex justify-content-between">
                                        <span>Remarks</span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-add-remark"><i class="fas fa-plus"></i> Add</button>
                                    </label>
                                    <div id="remarksContainer">
                                        @foreach($defaultRemarks as $rem)
                                            <div class="input-group mb-2 remark-row">
                                                <input type="text" name="remarks[]" class="form-control form-control-sm" value="{{ $rem }}">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-danger btn-sm remove-rem-row"><i class="fas fa-times"></i></button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark d-flex justify-content-between">
                                        <span>Notes</span>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-add-note"><i class="fas fa-plus"></i> Add</button>
                                    </label>
                                    <div id="notesContainer">
                                        @foreach($defaultNotes as $nt)
                                            <div class="input-group mb-2 note-row">
                                                <input type="text" name="notes[]" class="form-control form-control-sm" value="{{ $nt }}">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-danger btn-sm remove-note-row"><i class="fas fa-times"></i></button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- Signatures -->
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark">Authorized Signatory</label>
                                    <input type="text" name="authorized_signatory" class="form-control form-control-sm" value="Afzal Hussain">
                                    <label class="font-weight-bold text-dark mt-2">Designation</label>
                                    <input type="text" name="authorized_designation" class="form-control form-control-sm" value="QM">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark">Calibrated By</label>
                                    <input type="text" name="calibrated_by" class="form-control form-control-sm" value="Md. Tufajjal Miah">
                                    <label class="font-weight-bold text-dark mt-2">Designation</label>
                                    <input type="text" name="calibrated_designation" class="form-control form-control-sm" value="Sr. Calibration Engineer">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Action Controls -->
                    <div class="card shadow-sm mb-5 border-0" style="border-radius: 8px;">
                        <div class="card-body d-flex justify-content-end align-items-center py-3">
                            <a href="{{ route('certificates.home') }}" class="btn btn-secondary mr-3 font-weight-bold">
                                <i class="fas fa-times mr-1"></i> Cancel
                            </a>
                            <button type="button" class="btn btn-success mr-2 font-weight-bold btn-save-db">
                                <i class="fas fa-database mr-1"></i> Save to Database
                            </button>
                            <button type="submit" class="btn btn-primary font-weight-bold btn-generate-pdf">
                                <i class="fas fa-file-pdf mr-1"></i> Generate Certificate PDF
                            </button>
                        </div>
                    </div>

                </form>
            </div>

            <!-- Right Side: Mini Audit Log & Quick Info Panel (3 Cols, exactly matching speedtimetemplength) -->
            <div class="col-xl-3 col-lg-4">
                <div class="sticky-top" style="top: 20px; z-index: 10;">
                    <!-- Dedicated Certificate Audit Log Card -->
                    <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2 px-3">
                            <div>
                                <h5 class="card-title font-weight-bold mb-0" style="font-size: 13.5px;">
                                    <i class="fas fa-history text-danger mr-1"></i> Certificate Audit Log
                                </h5>
                                <span id="currentCertBadge" class="badge badge-warning text-dark font-weight-bold" style="font-size: 10px;">PCSL-{{ date('ymd') }}-1-1</span>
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

                    <!-- Quick Standards Reference Card -->
                    <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-primary text-white py-2 px-3">
                            <h6 class="card-title font-weight-bold mb-0" style="font-size: 13px;">
                                <i class="fas fa-sun mr-1"></i> Lux Calibration Reference
                            </h6>
                        </div>
                        <div class="card-body p-3" style="font-size: 12px;">
                            <p class="text-muted mb-2"><strong>Standard:</strong> Digital Lux Meter ENV_15</p>
                            <p class="text-muted mb-2"><strong>Standard Uncertainty ($u_1$):</strong> 3.0 % (6.0% / 2)</p>
                            <p class="text-muted mb-2"><strong>Chamber Uniformity ($u_3$):</strong> 0.289 % (0.5% / &radic;3)</p>
                            <p class="text-muted mb-2"><strong>Chamber Stability ($u_4$):</strong> 0.115 % (0.2% / &radic;3)</p>
                            <p class="text-muted mb-0"><strong>Confidence Level:</strong> 95.45 % ($k = 2$)</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Processing...</span>
        </div>
        <h5 class="mt-3 font-weight-bold" id="loadingText">Processing Certificate...</h5>
        <p class="text-muted mb-0">Please wait while calculations &amp; PDF are rendered.</p>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="pdfPreviewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 90vw; height: 90vh;">
        <div class="modal-content" style="height: 100%;">
            <div class="modal-header bg-primary text-white py-2">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-file-pdf mr-2"></i> Calibration Certificate Preview</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-0" style="height: calc(100% - 110px);">
                <iframe id="pdfPreviewFrame" src="" style="width: 100%; height: 100%; border: none;"></iframe>
            </div>
            <div class="modal-footer py-2">
                <a href="" id="pdfDownloadBtn" class="btn btn-primary btn-sm font-weight-bold" download>
                    <i class="fas fa-download mr-1"></i> Download PDF
                </a>
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(function() {
    // REAL-TIME AUDIT LOG TRACKER (Identical to speedtimetemplength)
    const CertAuditTracker = {
        eventCount: 0,
        loggedKeys: new Set(),

        addEvent: function(action, detail, icon, badgeClass, iconBg, dedupeKey) {
            if (dedupeKey) {
                if (this.loggedKeys.has(dedupeKey)) return;
                this.loggedKeys.add(dedupeKey);
            }

            this.eventCount++;
            $('#certLogCount').text(this.eventCount);

            const now = new Date();
            const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            const user = "{{ Auth::user() ? Auth::user()->name : 'User' }}";

            const html = `
                <li class="list-group-item px-3 py-2 border-bottom" style="font-size: 12px; background: #fff;">
                    <div class="d-flex align-items-start">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-2 mt-1 flex-shrink-0" style="width: 26px; height: 26px; background: ${iconBg || '#e2e8f0'};">
                            <i class="fas ${icon || 'fa-info'} text-${badgeClass || 'secondary'}" style="font-size: 11px;"></i>
                        </div>
                        <div class="flex-grow-1" style="min-width: 0;">
                            <div class="font-weight-600 text-dark" style="line-height: 1.3;">
                                ${action}
                            </div>
                            <div class="text-muted small text-truncate" style="font-size: 11px;" title="${detail || ''}">
                                ${detail || ''}
                            </div>
                            <div class="text-muted d-flex justify-content-between align-items-center mt-1" style="font-size: 10px;">
                                <span><i class="fas fa-user mr-1 text-secondary"></i>${user}</span>
                                <span class="cert-log-time"><i class="far fa-clock mr-1 text-secondary"></i>${timeStr}</span>
                            </div>
                        </div>
                    </div>
                </li>
            `;

            $('#currentCertAuditList').prepend(html);
        },

        updateCertBadge: function(certNum) {
            if (certNum) {
                $('#currentCertBadge').text(certNum);
            }
        }
    };

    // Automatic Next Certificate Number Generation
    function generateCertNumber() {
        let companyId = $('#company_id').val();
        let orderId   = $('#order_id').val();
        let calibDate = $('#calibration_date').val();

        $.ajax({
            url: '{{ route("certificates.get-next-number") }}',
            method: 'GET',
            data: {
                company_id: companyId,
                order_id:   orderId,
                calibration_date: calibDate
            },
            success: function(response) {
                if (response.success || response.receipt_no) {
                    $('#receipt_no').val(response.receipt_no || '');

                    if (!$('#edit_cert_number').is(':checked')) {
                        $('#certificate_number').val(response.certificate_number || '');
                        $('#certificate_number_prefix').val(response.prefix || '');
                        $('#certificate_number_suffix').val(response.suffix || '');
                        CertAuditTracker.updateCertBadge(response.certificate_number);
                    }

                    if (response.company) {
                        if (response.company.id && !$('#company_id').val()) {
                            $('#company_id').val(response.company.id).trigger('change.select2');
                        }
                        let addr = response.company.full_address || response.company.address || '';
                        if (addr && !$('#company_address').val()) {
                            $('#company_address').val(addr);
                        }
                    }
                }
            }
        });
    }

    function updateCertificateNumber() {
        let prefix = $('#certificate_number_prefix').val();
        let suffix = $('#certificate_number_suffix').val();
        if (prefix && suffix) {
            let cleanPrefix = prefix.endsWith('-') ? prefix.slice(0, -1) : prefix;
            let cleanSuffix = suffix.startsWith('-') ? suffix.slice(1) : suffix;
            $('#certificate_number').val(cleanPrefix + '-' + cleanSuffix);
        } else if (prefix) {
            $('#certificate_number').val(prefix);
        }
    }

    // 1. Manual Certificate Number Toggle
    $('#edit_cert_number').on('change', function() {
        if ($(this).is(':checked')) {
            $('#certificate_number').prop('readonly', false).focus().css('background', '#ffffff');
        } else {
            $('#certificate_number').prop('readonly', true).css('background', '#f8fafc');
            generateCertNumber();
        }
    });

    $('#certificate_number').on('input', function() {
        const val = $(this).val();
        CertAuditTracker.updateCertBadge(val);
        CertAuditTracker.addEvent('Certificate Number Modified', val, 'fa-hashtag', 'secondary', '#e2e3e5');
    });

    // 2. Order Search & Auto-fill
    $('#order_id').on('change', function() {
        const opt = $(this).find(':selected');
        if (opt.val()) {
            const compId = opt.data('company-id');
            const compName = opt.data('company-name');
            const compAddr = opt.data('company-address');
            const taskId = opt.attr('data-task-id') || opt.data('task-id');
            const recNo = opt.data('receipt-no');
            const challanNo = opt.data('challan-no');
            const challanDate = opt.data('challan-date');
            const certNum = opt.data('cert-num');
            const orderText = opt.text().trim();

            $('#task_id').val(taskId || '');

            if (compId) {
                $('#company_id').val(compId).trigger('change.select2');
            }
            if (compName) {
                $('#company_name').val(compName);
            }
            if (compAddr) {
                $('#company_address').val(compAddr);
            }
            if (recNo) {
                $('#receipt_no').val(recNo);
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

            CertAuditTracker.addEvent('Linked Order Selected', orderText, 'fa-shopping-cart', 'primary', '#cce5ff', 'order_' + $(this).val());
            generateCertNumber();
        }
    });

    // 3. Company Autofill
    $('#company_id').on('change', function() {
        const opt = $(this).find(':selected');
        if (opt.val()) {
            const compName = opt.data('name') || opt.text().trim();
            $('#company_name').val(compName);
            $('#company_address').val(opt.data('address') || '');
            CertAuditTracker.addEvent('Customer Selected', compName, 'fa-building', 'info', '#d1ecf1', 'company_' + $(this).val());
            generateCertNumber();
        }
    });

    $('#calibration_date').on('change', function() {
        generateCertNumber();
    });

    // Trigger initial generation on page load
    if ($('#order_id').val()) {
        $('#order_id').trigger('change');
    } else if ($('#company_id').val()) {
        $('#company_id').trigger('change');
    } else {
        generateCertNumber();
    }

    // 3.1 Toggle Challan Fields based on Calibrated at
    function toggleChallanFields() {
        var val = ($('#calibrated_at').val() || '').toLowerCase();
        if (val === 'location' || val === 'inhouse') {
            $('#locationFields').slideDown(150);
            $('#challan_no, #challan_date').prop('disabled', false);
        } else {
            $('#locationFields').slideUp(150);
            $('#challan_no, #challan_date').prop('disabled', true);
        }
    }
    $('#calibrated_at').on('change', toggleChallanFields);
    toggleChallanFields();

    // 4. Range Min / Max Builder
    function updateRange() {
        const minVal = $('#range_min').val();
        const maxVal = $('#range_max').val();
        const unitVal = $('#range_unit').val() || 'lux';
        const rangeText = `${minVal} to ${maxVal} ${unitVal}`;

        $('#range_full').val(rangeText);
        $('#rangeDisplayPreview').text(rangeText);
        $('#badgeRangeText').text(rangeText);
        $('#statMaxRange').text(Number(maxVal).toLocaleString() + ' ' + unitVal);
    }

    $('.range-builder').on('input', function() {
        updateRange();
    });

    // 5. Reference Standard from DB Auto-fill
    $('#refStandardSelect').on('change', function() {
        const opt = $(this).find(':selected');
        if (opt.val()) {
            const refStd = opt.data('ref-standard');
            const workInst = opt.data('work-instruction');

            $('#reference_standard_input').val(refStd);
            $('#work_instruction_no_input').val(workInst);
            $('#badgeStandardText').text(`${workInst} / ${refStd}`);

            CertAuditTracker.addEvent('Reference Standard Selected', `${refStd} (${workInst})`, 'fa-book-bookmark', 'primary', '#cce5ff', 'ref_std_' + $(this).val());
        }
    });

    // 6. Standards Master & Rows Management
    const standardOptions = `
        @foreach($standards as $std)
            <option value="{{ $std->id }}"
                    data-name="{{ $std->name }}"
                    data-sr="{{ $std->sr_id_no }}"
                    data-valid="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                    data-trace="{{ $std->traceability }}">
                {{ $std->name }}
            </option>
        @endforeach
    `;

    $('#standardMasterSelect').on('change', function() {
        const opt = $(this).find(':selected');
        if (opt.val()) {
            const firstRow = $('#standardsTableBody tr:first');
            firstRow.find('.std-name-select').val(opt.val()).trigger('change');
            CertAuditTracker.addEvent('Standard Master Selected', opt.text().trim(), 'fa-database', 'success', '#d4edda');
        }
    });

    $(document).on('change', '.std-name-select', function() {
        const opt = $(this).find(':selected');
        const row = $(this).closest('tr');
        if (opt.val()) {
            const stdName = opt.data('name') || opt.text().trim();
            row.find('.std-name-input').val(stdName);
            row.find('.std-sr-input').val(opt.data('sr') || '');
            row.find('.std-valid-input').val(opt.data('valid') || '');
            row.find('.std-trace-input').val(opt.data('trace') || '');
            CertAuditTracker.addEvent('Standard Instrument Selected', stdName, 'fa-tools', 'secondary', '#e2e3e5');
        }
    });

    $('#btnAddStdRow').on('click', function() {
        const tbody = $('#standardsTableBody');
        const rowCount = tbody.find('tr').length;
        const newRowHtml = `
            <tr class="std-row" data-row="${rowCount}">
                <td class="text-center font-weight-bold">${rowCount + 1}</td>
                <td>
                    <select class="form-control form-control-sm std-name-select" name="standard_instruments[${rowCount}][standard_id]">
                        <option value="">-- Select Standard --</option>
                        ${standardOptions}
                    </select>
                    <input type="hidden" name="standard_instruments[${rowCount}][name]" class="std-name-input" value="">
                </td>
                <td>
                    <input type="text" name="standard_instruments[${rowCount}][sr_id]" class="form-control form-control-sm std-sr-input font-weight-bold" placeholder="SR / ID No">
                </td>
                <td>
                    <input type="date" name="standard_instruments[${rowCount}][valid_upto]" class="form-control form-control-sm std-valid-input">
                </td>
                <td>
                    <input type="text" name="standard_instruments[${rowCount}][traceability]" class="form-control form-control-sm std-trace-input" placeholder="Traceability">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-std-row"><i class="fas fa-times"></i></button>
                </td>
            </tr>
        `;
        tbody.append(newRowHtml);
        tbody.find('tr:first .remove-std-row').prop('disabled', false);
        CertAuditTracker.addEvent('Standard Instrument Row Added', `Row #${rowCount + 1}`, 'fa-plus', 'success', '#d4edda');
    });

    $(document).on('click', '.remove-std-row', function() {
        const tbody = $('#standardsTableBody');
        if (tbody.find('tr').length > 1) {
            $(this).closest('tr').remove();
            tbody.find('tr').each(function(idx) {
                $(this).find('td:first').text(idx + 1);
            });
            if (tbody.find('tr').length === 1) {
                tbody.find('tr:first .remove-std-row').prop('disabled', true);
            }
            CertAuditTracker.addEvent('Standard Instrument Row Removed', 'Row deleted from table', 'fa-trash', 'danger', '#f8d7da');
        }
    });

    // 7. Dynamic Calculation on Test Point Input
    function recalcRow(row) {
        const uucR1 = parseFloat(row.find('.uuc-r1').val()) || 0;
        const uucR2 = parseFloat(row.find('.uuc-r2').val()) || 0;
        const uucR3 = parseFloat(row.find('.uuc-r3').val()) || 0;
        const stdR1 = parseFloat(row.find('.std-r1').val()) || 0;
        const stdR2 = parseFloat(row.find('.std-r2').val()) || 0;
        const stdR3 = parseFloat(row.find('.std-r3').val()) || 0;
        const res = parseFloat(row.find('.row-res').val()) || 0.1;

        const uucAvg = (uucR1 + uucR2 + uucR3) / 3.0;
        const stdAvg = (stdR1 + stdR2 + stdR3) / 3.0;
        const error = uucAvg - stdAvg;

        row.find('.uuc-avg').val(uucAvg.toFixed(2));
        row.find('.std-avg').val(stdAvg.toFixed(2));
        row.find('.row-error').val((error >= 0 ? '+' : '') + error.toFixed(2));

        // Type B & Type A calculation
        const u1 = 6.0 / 2.0; // 3%
        const u2 = uucAvg > 0 ? ((res * 0.5) / uucAvg * 100) / Math.sqrt(3) : 0;
        const u3 = 0.5 / Math.sqrt(3);
        const u4 = 0.2 / Math.sqrt(3);

        let typeAPercent = 0;
        const vals = [uucR1, uucR2, uucR3];
        const sumSq = vals.reduce((acc, v) => acc + Math.pow(v - uucAvg, 2), 0);
        const s = Math.sqrt(sumSq / 2.0);
        const typeALux = s / Math.sqrt(3.0);
        if (uucAvg > 0) typeAPercent = (typeALux / uucAvg) * 100;

        const uc = Math.sqrt(Math.pow(u1, 2) + Math.pow(u2, 2) + Math.pow(u3, 2) + Math.pow(u4, 2) + Math.pow(typeAPercent, 2));
        const expandedUnc = uc * 2.0;

        row.find('.row-unc').val(expandedUnc.toFixed(2));
        updateSummaryStats();
    }

    $(document).on('input', '.row-calc-trigger, .row-res', function() {
        const row = $(this).closest('tr');
        recalcRow(row);
    });

    function updateSummaryStats() {
        let maxErr = 0;
        let maxUnc = 6.0;
        const rows = $('.test-point-row');
        $('#statTotalPoints').text(rows.length);

        rows.each(function() {
            const err = Math.abs(parseFloat($(this).find('.row-error').val()) || 0);
            const unc = parseFloat($(this).find('.row-unc').val()) || 6.0;
            if (err > maxErr) maxErr = err;
            if (unc > maxUnc) maxUnc = unc;
        });

        $('#statMaxError').text(maxErr.toFixed(2) + ' lux');
        $('#statExpandedUnc').text(maxUnc.toFixed(2) + ' %');
    }

    // 8. Add / Remove Test Point Row
    $('.btn-add-test-point').on('click', function() {
        const tbody = $('#testPointsTable tbody');
        const idx = tbody.find('tr').length;
        const newRowHtml = `
            <tr class="test-point-row" data-index="${idx}">
                <td>
                    <input type="text" name="test_points[${idx}][range_label]" class="form-control form-control-sm text-left font-weight-bold" value="0 to 2000 lux (1 lux)">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${idx}][resolution]" class="form-control form-control-sm row-res" value="1.0">
                </td>
                <td><input type="number" step="any" name="test_points[${idx}][uuc_r1]" class="form-control form-control-sm uuc-r1 row-calc-trigger" value="1000"></td>
                <td><input type="number" step="any" name="test_points[${idx}][uuc_r2]" class="form-control form-control-sm uuc-r2 row-calc-trigger" value="1000"></td>
                <td><input type="number" step="any" name="test_points[${idx}][uuc_r3]" class="form-control form-control-sm uuc-r3 row-calc-trigger" value="1000"></td>
                <td><input type="text" name="test_points[${idx}][uuc_avg]" class="form-control form-control-sm uuc-avg font-weight-bold bg-light" value="1000.00" readonly></td>
                <td><input type="number" step="any" name="test_points[${idx}][std_r1]" class="form-control form-control-sm std-r1 row-calc-trigger" value="1000"></td>
                <td><input type="number" step="any" name="test_points[${idx}][std_r2]" class="form-control form-control-sm std-r2 row-calc-trigger" value="1000"></td>
                <td><input type="number" step="any" name="test_points[${idx}][std_r3]" class="form-control form-control-sm std-r3 row-calc-trigger" value="1000"></td>
                <td><input type="text" name="test_points[${idx}][std_avg]" class="form-control form-control-sm std-avg font-weight-bold bg-light" value="1000.00" readonly></td>
                <td><input type="text" name="test_points[${idx}][error]" class="form-control form-control-sm row-error font-weight-bold text-danger bg-light" value="+0.00" readonly></td>
                <td><input type="text" name="test_points[${idx}][uncertainty]" class="form-control form-control-sm row-unc font-weight-bold text-success bg-light" value="6.03" readonly></td>
                <td><button type="button" class="btn btn-outline-danger btn-sm remove-pt-row"><i class="fas fa-trash"></i></button></td>
            </tr>
        `;
        tbody.append(newRowHtml);
        updateSummaryStats();
        CertAuditTracker.addEvent('Test Point Added', `Added test row #${idx + 1}`, 'fa-plus', 'success', '#d4edda');
    });

    $(document).on('click', '.remove-pt-row', function() {
        if ($('#testPointsTable tbody tr').length > 1) {
            $(this).closest('tr').remove();
            updateSummaryStats();
            CertAuditTracker.addEvent('Test Point Removed', 'Test point row deleted', 'fa-trash', 'danger', '#f8d7da');
        } else {
            alert('At least one calibration test point is required.');
        }
    });

    // 9. Remarks & Notes Dynamic Addition/Removal
    $('.btn-add-remark').on('click', function() {
        $('#remarksContainer').append(`
            <div class="input-group mb-2 remark-row">
                <input type="text" name="remarks[]" class="form-control form-control-sm" placeholder="Enter remark...">
                <div class="input-group-append">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-rem-row"><i class="fas fa-times"></i></button>
                </div>
            </div>
        `);
    });
    $(document).on('click', '.remove-rem-row', function() {
        $(this).closest('.remark-row').remove();
    });

    $('.btn-add-note').on('click', function() {
        $('#notesContainer').append(`
            <div class="input-group mb-2 note-row">
                <input type="text" name="notes[]" class="form-control form-control-sm" placeholder="Enter note...">
                <div class="input-group-append">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-note-row"><i class="fas fa-times"></i></button>
                </div>
            </div>
        `);
    });
    $(document).on('click', '.remove-note-row', function() {
        $(this).closest('.note-row').remove();
    });

    function promptLuxLogoOptions(callback) {
        Swal.fire({
            title: '<i class="fas fa-images text-primary mr-2"></i> PDF Header & Logo Options',
            html: `
                <p class="text-muted small mb-3">Choose which header options to display on the generated certificate PDF:</p>
                <div style="text-align:left; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px;">
                    <div class="custom-control custom-checkbox mb-3">
                        <input type="checkbox" class="custom-control-input" id="swal_left_logo" checked>
                        <label class="custom-control-label font-weight-bold text-dark" for="swal_left_logo" style="cursor:pointer; font-size:13.5px;">
                            <i class="fas fa-shield-alt text-primary mr-1"></i> Show Left Logo (Company Logo)
                        </label>
                        <div class="text-muted ml-4" style="font-size:11.5px;">Top-left company logo on certificate</div>
                    </div>
                    <div class="custom-control custom-checkbox mb-3">
                        <input type="checkbox" class="custom-control-input" id="swal_header_title" checked>
                        <label class="custom-control-label font-weight-bold text-dark" for="swal_header_title" style="cursor:pointer; font-size:13.5px;">
                            <i class="fas fa-heading text-info mr-1"></i> Show Header Title (CALIBRATION CERTIFICATE)
                        </label>
                        <div class="text-muted ml-4" style="font-size:11.5px;">Center title & company subtitle on header</div>
                    </div>
                    <div class="custom-control custom-checkbox mb-3">
                        <input type="checkbox" class="custom-control-input" id="swal_right_logo" checked>
                        <label class="custom-control-label font-weight-bold text-dark" for="swal_right_logo" style="cursor:pointer; font-size:13.5px;">
                            <i class="fas fa-award text-success mr-1"></i> Show Right Logo (Accreditation Logo)
                        </label>
                        <div class="text-muted ml-4" style="font-size:11.5px;">Top-right accreditation / BAB logo on certificate</div>
                    </div>
                    <div class="custom-control custom-checkbox mb-3">
                        <input type="checkbox" class="custom-control-input" id="swal_watermark" checked>
                        <label class="custom-control-label font-weight-bold text-dark" for="swal_watermark" style="cursor:pointer; font-size:13.5px;">
                            <i class="fas fa-tint text-secondary mr-1"></i> Show Center Watermark (Peerless Logo)
                        </label>
                        <div class="text-muted ml-4" style="font-size:11.5px;">Center watermark on the middle of all certificate pages</div>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="swal_company_address" checked>
                        <label class="custom-control-label font-weight-bold text-dark" for="swal_company_address" style="cursor:pointer; font-size:13.5px;">
                            <i class="fas fa-map-marker-alt text-danger mr-1"></i> Show Customer / Company Address
                        </label>
                        <div class="text-muted ml-4" style="font-size:11.5px;">Show customer task address under Customer Details on certificate</div>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-file-pdf mr-1"></i> Generate PDF',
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
                callback(result.value.leftLogo, result.value.rightLogo, result.value.headerTitle, result.value.watermark, result.value.companyAddress);
            }
        });
    }

    // 10. Form Submission: PDF Generation & Database Save
    function submitCertForm(saveToDb, leftLogo, rightLogo, headerTitle, watermark, companyAddress) {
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

        const formEl = document.getElementById('luxCertForm');
        if (!formEl.checkValidity()) {
            formEl.reportValidity();
            return;
        }

        $('#loadingOverlay').css('display', 'flex');
        $('#loadingText').text(saveToDb ? 'Saving to Database & Generating PDF...' : 'Rendering PDF Preview...');

        const certNum = $('#certificate_number').val();
        CertAuditTracker.addEvent(
            saveToDb ? 'Saving to Database' : 'Generating PDF Preview',
            `Processing certificate #${certNum}`,
            saveToDb ? 'fa-database' : 'fa-file-pdf',
            saveToDb ? 'success' : 'primary',
            saveToDb ? '#d4edda' : '#cce5ff'
        );

        const form = $('#luxCertForm');
        const actionUrl = saveToDb ? '{{ route("lux.save") }}' : '{{ route("lux.preview") }}';
        let formData = form.serialize();
        if (leftLogo !== undefined) formData += '&include_left_logo=' + encodeURIComponent(leftLogo);
        if (rightLogo !== undefined) formData += '&include_right_logo=' + encodeURIComponent(rightLogo);
        if (headerTitle !== undefined) formData += '&include_header_title=' + encodeURIComponent(headerTitle);
        if (watermark !== undefined) formData += '&include_watermark=' + encodeURIComponent(watermark);
        if (companyAddress !== undefined) formData += '&include_company_address=' + encodeURIComponent(companyAddress);

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: formData,
            success: function(res) {
                $('#loadingOverlay').hide();
                if (res.success) {
                    if (saveToDb) {
                        toastr.success('Certificate ' + res.cert_number + ' saved to database successfully!');
                        CertAuditTracker.addEvent('Saved Successfully', `Certificate #${res.cert_number} stored to DB`, 'fa-check-circle', 'success', '#d4edda');
                    }
                    $('#pdfPreviewFrame').attr('src', res.preview_url);
                    $('#pdfDownloadBtn').attr('href', res.download_url);
                    $('#pdfPreviewModal').modal('show');
                } else {
                    toastr.error(res.message || 'An error occurred.');
                }
            },
            error: function(xhr) {
                $('#loadingOverlay').hide();
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Server error during generation.';
                toastr.error(msg);
                console.error(xhr);
            }
        });
    }

    $('.btn-generate-pdf').on('click', function(e) {
        e.preventDefault();
        promptLuxLogoOptions((leftLogo, rightLogo, headerTitle, watermark, companyAddress) => {
            submitCertForm(false, leftLogo, rightLogo, headerTitle, watermark, companyAddress);
        });
    });

    $('.btn-save-db').on('click', function(e) {
        e.preventDefault();
        promptLuxLogoOptions((leftLogo, rightLogo, headerTitle, watermark, companyAddress) => {
            submitCertForm(true, leftLogo, rightLogo, headerTitle, watermark, companyAddress);
        });
    });
});
</script>
@endpush
@endsection
