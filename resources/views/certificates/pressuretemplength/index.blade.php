{{-- resources/views/certificates/pressuretemplength/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Speed-Time-Temp-Vol-Pressure Calibration')

@section('admin')
    <style>
        .section-card {
            margin-bottom: 25px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .section-header {
            background: linear-gradient(135deg, #c2410c, #ea580c);
            color: white;
            padding: 12px 20px;
            font-weight: 600;
            font-size: 16px;
        }
        .signatures-header {
            background: linear-gradient(135deg, #0284c7, #0369a1) !important;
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
        .standard-details-table th,
        .standard-details-table td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            text-align: left;
            vertical-align: middle;
            font-size: 12px;
        }
        .standard-details-table th {
            font-weight: 700;
            background: #f8f9fa;
        }

        /* Parameter Selection Cards */
        .cursor-pointer {
            cursor: pointer;
        }
        .param-card {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            transition: all 0.25s ease;
            cursor: pointer;
            background: #ffffff;
            position: relative;
        }
        .param-card:hover {
            border-color: #f97316;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(249, 115, 22, 0.12);
        }
        .param-card.active {
            border-color: #ea580c;
            background: #fff7ed;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.15);
        }
        .param-card .custom-control-input:checked ~ .custom-control-label::before {
            background-color: #ea580c;
            border-color: #ea580c;
        }
    </style>

    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="card-title font-weight-bold" style="color: #c2410c;">
                        <i class="fas fa-certificate"></i> Speed-Time-Temp-Vol-Pressure Calibration
                    </h1>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-danger font-weight-bold shadow-sm" onclick="generatePDF()">
                            <i class="fas fa-file-pdf"></i> Generate PDF
                        </button>
                        <a href="{{ route('certificates.index') }}" class="btn btn-secondary font-weight-bold shadow-sm">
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
                <!-- Left Side: Main Form (9 Cols) -->
                <div class="col-xl-9 col-lg-8">
                    <form id="certificateForm">
                        @csrf

                        <!-- ============================================ -->
                        <!-- 1. GENERAL INFORMATION                       -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header">
                                <i class="fas fa-info-circle mr-1"></i> General Information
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

                        <!-- ============================================ -->
                        <!-- 2. CUSTOMER & ORDER DETAILS                  -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header">
                                <i class="fas fa-building mr-1"></i> Customer & Order Details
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
                                                            data-address="{{ $company->full_address ?? ($company->address ?? '') }}">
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

                        <!-- ============================================ -->
                        <!-- 3. DETAILS OF UNIT UNDER CALIBRATION (UUC)   -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header">
                                <i class="fas fa-microscope mr-1"></i> Details of Unit Under Calibration (UUC)
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Equipment Description</label>
                                            <input type="text" name="equipment_description" id="equipment_description" class="form-control" value="Speed-Time-Temp-Vol-Pressure Apparatus" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Make</label>
                                            <input type="text" name="make" class="form-control" value="James Heal / Custom">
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
                                            <input type="text" name="model_no" class="form-control" value="142TRUBURST 3 DC">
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
                                            <input type="text" name="serial_no" class="form-control" value="SN-{{ rand(10000, 99999) }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Accuracy / Class</label>
                                            <input type="text" name="equipment_class" class="form-control" value="As Below">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Identification No</label>
                                            <input type="text" name="identification_no" class="form-control" value="ID-{{ rand(100, 999) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 4. DETAILS OF STANDARD USED                  -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header">
                                <i class="fas fa-weight-hanging mr-1"></i> Details of Standard Used
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0 font-weight-bold text-dark"><i class="fas fa-tools text-primary mr-1"></i> Calibrating Instruments / Standards Used</h6>
                                    <a href="{{ route('standards.index') }}" target="_blank" class="btn btn-outline-info btn-sm">
                                        <i class="fas fa-external-link-alt mr-1"></i> Manage Standards Hub
                                    </a>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped standard-details-table" id="weightSetsTable">
                                        <thead class="thead-light">
                                        <tr>
                                            <th style="width:5%;" class="text-center">#</th>
                                            <th style="width:16%;">Parameter / Type</th>
                                            <th style="width:28%;">Calibration Standard Name</th>
                                            <th style="width:18%;">SR No. / ID No.</th>
                                            <th style="width:18%;">Traceability</th>
                                            <th style="width:11%;">Valid Upto</th>
                                            <th style="width:4%;" class="text-center">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody id="weightSetsBody">
                                        @for($r = 1; $r <= 5; $r++)
                                        <tr class="weight-set-row" data-row="{{ $r }}" style="{{ $r > 1 ? 'display:none;' : '' }}">
                                            <td class="text-center font-weight-bold">{{ $r }}</td>
                                            <td>
                                                <select class="form-control cert-type-select" style="width:100%;">
                                                    <option value="Speed" {{ $r == 1 ? 'selected' : '' }}>Speed</option>
                                                    <option value="Time" {{ $r == 2 ? 'selected' : '' }}>Time</option>
                                                    <option value="Temperature" {{ $r == 3 ? 'selected' : '' }}>Temperature</option>
                                                    <option value="Volume" {{ $r == 4 ? 'selected' : '' }}>Volume</option>
                                                    <option value="Pressure" {{ $r == 5 ? 'selected' : '' }}>Pressure</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="weight_set_name_{{ $r }}" id="weight_set_name_{{ $r }}" class="form-control weight-select" style="width:100%;">
                                                    <option value="">Select Standard Instrument</option>
                                                    @if(isset($speedStandards) && count($speedStandards))
                                                        <optgroup label="⚡ Speed Standards">
                                                            @foreach($speedStandards as $std)
                                                                <option value="{{ $std->id }}"
                                                                        data-type="Speed"
                                                                        data-valid-upto="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                                        data-traceability="{{ $std->traceability }}"
                                                                        data-sr-id="{{ $std->sr_id_no }}"
                                                                        {{ $r == 1 && $loop->first ? 'selected' : '' }}>
                                                                    {{ $std->name }} ({{ $std->sr_id_no }})
                                                                </option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endif
                                                    @if(isset($timeStandards) && count($timeStandards))
                                                        <optgroup label="⏱ Time Standards">
                                                            @foreach($timeStandards as $std)
                                                                <option value="{{ $std->id }}"
                                                                        data-type="Time"
                                                                        data-valid-upto="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                                        data-traceability="{{ $std->traceability }}"
                                                                        data-sr-id="{{ $std->sr_id_no }}">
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
                                                                        data-sr-id="{{ $std->sr_id_no }}">
                                                                    {{ $std->name }} ({{ $std->sr_id_no }})
                                                                </option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endif
                                                     @if(isset($weightSets) && count($weightSets))
                                                        <optgroup label="⚖ Balance / Pressure Standards">
                                                            @foreach($weightSets as $weightSet)
                                                                <option value="{{ $weightSet->id }}"
                                                                        data-type="Pressure"
                                                                        data-valid-upto="{{ $weightSet->valid_upto }}"
                                                                        data-traceability="{{ $weightSet->traceability }}"
                                                                        data-sr-id="{{ $weightSet->sr_id_no }}"
                                                                        data-expanded-unc=""
                                                                        data-resolution="0.001"
                                                                        data-coverage-factor="2">
                                                                    {{ $weightSet->name }}
                                                                </option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endif
                                                    @php
                                                        $pStdsStatic = (!empty($pressureStandards) && count($pressureStandards) > 0) ? $pressureStandards : [];
                                                    @endphp
                                                    @if(count($pStdsStatic))
                                                        <optgroup label="🔵 Pressure Standards">
                                                            @foreach($pStdsStatic as $std)
                                                                @php
                                                                    $maxExpUnc = $std->testData->whereNotNull('expanded_uncertainty')->max('expanded_uncertainty') ?? $std->accuracy ?? 0;
                                                                    $stdRes    = $std->resolution ?? 0.001;
                                                                @endphp
                                                                <option value="{{ $std->id }}"
                                                                        data-type="Pressure"
                                                                        data-valid-upto="{{ $std->valid_upto ? (($std->valid_upto instanceof \Carbon\Carbon) ? $std->valid_upto->format('Y-m-d') : date('Y-m-d', strtotime($std->valid_upto))) : '' }}"
                                                                        data-traceability="{{ $std->traceability }}"
                                                                        data-sr-id="{{ $std->sr_id_no }}"
                                                                        data-expanded-unc="{{ $maxExpUnc }}"
                                                                        data-resolution="{{ $stdRes }}"
                                                                        data-coverage-factor="2">
                                                                    {{ $std->name }} ({{ $std->sr_id_no }})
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
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-weight-set-row" title="Remove this row" style="{{ $r == 1 ? 'display:none;' : '' }}">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endfor
                                        </tbody>
                                    </table>
                                </div>

                                <div class="text-center mt-3">
                                    <button type="button" class="btn btn-sm btn-primary font-weight-bold" id="addWeightSetRow">
                                        <i class="fas fa-plus mr-1"></i> Add Standard Instrument Row
                                    </button>
                                </div>

                                <hr>

                                <!-- Parameter Checkout Section (Exact Speed-Time-Temp-Length Design) -->
                                <div class="param-selector-container mb-3 mt-2 p-3 bg-white rounded shadow-sm border">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-1 font-weight-bold text-dark">
                                                <i class="fas fa-sliders-h text-primary mr-1"></i> Select Parameters Included in Certificate
                                            </h6>
                                            <p class="text-muted small mb-0">Check the parameters you want to calibrate and print in the PDF.</p>
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" id="btnSelectAllParams">
                                                <i class="fas fa-check-double mr-1"></i> Select All
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary" id="btnClearAllParams">
                                                <i class="fas fa-times mr-1"></i> Clear All
                                            </button>
                                        </div>
                                    </div>

                                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-5 g-2" id="paramSelectorCards">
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
                                                    <small class="text-muted d-block mt-1">RPM tests</small>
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
                                                        <span class="font-weight-bold text-dark param-title"><i class="fas fa-stopwatch text-primary mr-1"></i> Time</span>
                                                        <span class="badge badge-primary">s/min</span>
                                                    </div>
                                                    <small class="text-muted d-block mt-1">Duration tests</small>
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
                                                        <span class="font-weight-bold text-dark param-title"><i class="fas fa-temperature-high text-danger mr-1"></i> Temp</span>
                                                        <span class="badge badge-danger">°C</span>
                                                    </div>
                                                    <small class="text-muted d-block mt-1">Thermal tests</small>
                                                </div>
                                            </label>
                                        </div>

                                        <!-- Volume Card -->
                                        <div class="col mb-2">
                                            <label class="param-card d-flex align-items-center p-3 rounded border h-100 cursor-pointer active" for="param_volume">
                                                <div class="custom-control custom-checkbox mr-3">
                                                    <input type="checkbox" class="custom-control-input standard-param-checkbox" id="param_volume" name="selected_parameters[]" value="volume" data-param="volume" checked>
                                                    <span class="custom-control-label"></span>
                                                </div>
                                                <div class="param-card-content flex-grow-1">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <span class="font-weight-bold text-dark param-title"><i class="fas fa-flask text-info mr-1"></i> Volume</span>
                                                        <span class="badge badge-info">ml</span>
                                                    </div>
                                                    <small class="text-muted d-block mt-1">Volume tests</small>
                                                </div>
                                            </label>
                                        </div>

                                        <!-- Pressure Card -->
                                        <div class="col mb-2">
                                            <label class="param-card d-flex align-items-center p-3 rounded border h-100 cursor-pointer active" for="param_pressure">
                                                <div class="custom-control custom-checkbox mr-3">
                                                    <input type="checkbox" class="custom-control-input standard-param-checkbox" id="param_pressure" name="selected_parameters[]" value="pressure" data-param="pressure" checked>
                                                    <span class="custom-control-label"></span>
                                                </div>
                                                <div class="param-card-content flex-grow-1">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <span class="font-weight-bold text-dark param-title"><i class="fas fa-compress-arrows-alt text-success mr-1"></i> Pressure</span>
                                                        <span class="badge badge-success">kPa</span>
                                                    </div>
                                                    <small class="text-muted d-block mt-1">Pressure tests</small>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                        <div class="text-muted small">
                                            <span id="selectedParamsSummary"><i class="fas fa-check-circle text-success mr-1"></i> <strong>5</strong> parameters selected (Speed, Time, Temp, Volume, Pressure)</span>
                                        </div>
                                    </div>
                                </div>

                                <hr>

                                <!-- Reference Standard Section (Exact Speed-Time-Temp-Length Design) -->
                                <h6 class="mb-3 font-weight-bold text-dark"><i class="fas fa-book text-secondary mr-1"></i> Reference Standards</h6>

                                <!-- Reference Standard 1 -->
                                <div class="row reference-row mb-2" data-row="1">
                                    <div class="col-md-5">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-600 text-muted small">Reference Standard 1</label>
                                            <select name="reference_standard_1" id="reference_standard_1" class="form-control reference-select">
                                                <option value="">Select Reference Standard</option>
                                                @foreach($references ?? [] as $ref)
                                                    <option value="{{ $ref->id }}"
                                                            data-work-instruction="{{ $ref->work_instruction_number }}"
                                                            data-ref-standard="{{ $ref->reference_standard }}"
                                                            {{ $loop->first ? 'selected' : '' }}>
                                                        {{ $ref->reference_standard }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-600 text-muted small">Work Instruction Number 1</label>
                                            <input type="text" name="work_instruction_no_1" id="work_instruction_no_1" class="form-control work-instruction-input" readonly placeholder="Auto-populated">
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <div class="form-group mb-0">
                                            <button type="button" class="btn btn-sm btn-success add-reference" title="Add another reference standard">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger remove-reference" title="Remove this reference standard" style="display:none;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Reference Standard 2 -->
                                <div class="row reference-row mb-2" data-row="2" style="display:none;">
                                    <div class="col-md-5">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-600 text-muted small">Reference Standard 2</label>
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
                                        <div class="form-group mb-0">
                                            <label class="font-weight-600 text-muted small">Work Instruction Number 2</label>
                                            <input type="text" name="work_instruction_no_2" id="work_instruction_no_2" class="form-control work-instruction-input" readonly placeholder="Auto-populated">
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <div class="form-group mb-0">
                                            <button type="button" class="btn btn-sm btn-success add-reference" title="Add another reference standard">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger remove-reference" title="Remove this reference standard">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Reference Standard 3 -->
                                <div class="row reference-row mb-2" data-row="3" style="display:none;">
                                    <div class="col-md-5">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-600 text-muted small">Reference Standard 3</label>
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
                                        <div class="form-group mb-0">
                                            <label class="font-weight-600 text-muted small">Work Instruction Number 3</label>
                                            <input type="text" name="work_instruction_no_3" id="work_instruction_no_3" class="form-control work-instruction-input" readonly placeholder="Auto-populated">
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <div class="form-group mb-0">
                                            <button type="button" class="btn btn-sm btn-success add-reference" title="Add another reference standard" style="display:none;">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger remove-reference" title="Remove this reference standard">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <hr>

                                <!-- Environmental Details -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <h6 class="mb-2 font-weight-bold text-dark"><i class="fas fa-thermometer-half text-danger mr-1"></i> Environmental Details</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Temperature (°C)</label>
                                            <input type="number" step="0.1" name="ambient_temperature" id="ambient_temperature" class="form-control" value="25.0">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Relative Humidity (%)</label>
                                            <input type="number" step="0.1" name="ambient_humidity" id="ambient_humidity" class="form-control" value="50.0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 5. CALIBRATION RESULTS                       -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header">
                                <i class="fas fa-chart-bar mr-1"></i> Calibration Results
                            </div>
                            <div class="card-body">

                                <!-- A) SPEED CALIBRATION (Observed R1, Observed R2, Observed R3) -->
                                <div class="calibration-section" id="calibrationSection_Speed" data-param-section="speed">
                                    <div class="d-flex justify-content-between align-items-center mt-2 mb-2">
                                        <h5 class="font-weight-bold text-dark mb-0">
                                            <i class="fas fa-tachometer-alt text-warning mr-1"></i> A) Speed Check (r/min)
                                        </h5>
                                        <span class="text-muted small"><i class="fas fa-info-circle mr-1"></i> 3 observed readings calculate True Value, Error & ISO Uncertainty</span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered result-table" id="speedTable">
                                            <thead class="thead-light">
                                            <tr>
                                                <th style="width:5%;">#</th>
                                                <th style="width:16%;">Specified (r/min)</th>
                                                <th style="width:13%;">Observed R1</th>
                                                <th style="width:13%;">Observed R2</th>
                                                <th style="width:13%;">Observed R3</th>
                                                <th style="width:14%;">True Value (r/min)</th>
                                                <th style="width:11%;">Error (r/min)</th>
                                                <th style="width:11%;">Uncertainty (±)</th>
                                                <th style="width:4%;">Action</th>
                                            </tr>
                                            </thead>
                                            <tbody id="speedTableBody">
                                            @for($s = 1; $s <= 3; $s++)
                                            <tr class="speed-row" data-row="{{ $s }}">
                                                <td class="text-center font-weight-bold">{{ $s }}</td>
                                                <td><input type="number" step="0.01" name="speed_specified_{{ $s }}" class="form-control speed-specified" value="{{ $s == 1 ? '500.00' : ($s == 2 ? '1000.00' : '1500.00') }}" style="width:100%;"></td>
                                                <td><input type="number" step="0.01" name="speed_observed_{{ $s }}_1" class="form-control speed-observed speed-r1" value="{{ $s == 1 ? '500.20' : ($s == 2 ? '999.80' : '1500.10') }}" style="width:100%;"></td>
                                                <td><input type="number" step="0.01" name="speed_observed_{{ $s }}_2" class="form-control speed-observed speed-r2" value="{{ $s == 1 ? '500.10' : ($s == 2 ? '1000.00' : '1500.20') }}" style="width:100%;"></td>
                                                <td><input type="number" step="0.01" name="speed_observed_{{ $s }}_3" class="form-control speed-observed speed-r3" value="{{ $s == 1 ? '500.30' : ($s == 2 ? '999.90' : '1500.00') }}" style="width:100%;"></td>
                                                <td><input type="number" step="0.0001" name="speed_true_{{ $s }}" class="form-control speed-true bg-light" value="500.10" readonly style="width:100%; font-weight:bold;"></td>
                                                <td><input type="number" step="0.0001" name="speed_error_{{ $s }}" class="form-control speed-error bg-light" value="-0.10" readonly style="width:100%;"></td>
                                                <td><input type="number" step="0.0001" name="speed_unc_{{ $s }}" class="form-control speed-uncertainty bg-light text-primary font-weight-bold" value="0.12" readonly style="width:100%;"></td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-danger btn-sm remove-speed-row" title="Remove this row" style="{{ $s == 1 ? 'display:none;' : '' }}">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-center mt-2 mb-4">
                                        <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addSpeedRow">
                                            <i class="fas fa-plus mr-1"></i> Add Speed Row (Max 8)
                                        </button>
                                    </div>
                                </div>

                                <!-- B) TIME CALIBRATION (Reading 1, Reading 2, Reading 3, ...) -->
                                <div class="calibration-section" id="calibrationSection_Time" data-param-section="time">
                                    <div class="d-flex justify-content-between align-items-center mt-2 mb-2">
                                        <h5 class="font-weight-bold text-dark mb-0">
                                            <i class="fas fa-stopwatch text-primary mr-1"></i> B) Time Calibration (Duration)
                                        </h5>
                                        <span class="text-muted small"><i class="fas fa-info-circle mr-1"></i> 3 readings per Calibration Point feed into Time Standard uncertainty budget</span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered result-table" id="timeTable">
                                            <thead class="thead-light">
                                            <tr>
                                                <th style="width:15%;">Parameter / Point</th>
                                                <th style="width:8%;">Reading</th>
                                                <th style="width:20%;">Specified Reading<br><small class="text-muted">Hrs:min (e.g. 00:30)</small></th>
                                                <th style="width:24%;">Observed Reading<br><small class="text-muted">hr:min:sec:sec/1000</small></th>
                                                <th style="width:17%;">Error<br><small class="text-muted">hr:min:sec:sec/1000</small></th>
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
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-center mt-2 mb-4">
                                        <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addTimePoint">
                                            <i class="fas fa-plus mr-1"></i> Add Time Calibration Point (3 Readings)
                                        </button>
                                    </div>
                                </div>

                                <!-- C) TEMPERATURE CALIBRATION (Observed R1, Observed R2, Observed R3) -->
                                <div class="calibration-section" id="calibrationSection_Temperature" data-param-section="temperature">
                                    <div class="d-flex justify-content-between align-items-center mt-2 mb-2">
                                        <h5 class="font-weight-bold text-dark mb-0">
                                            <i class="fas fa-temperature-high text-danger mr-1"></i> C) Temperature Calibration (°C)
                                        </h5>
                                        <span class="text-muted small"><i class="fas fa-info-circle mr-1"></i> 3 observed readings calculate True Temp, Error & ISO Uncertainty</span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered result-table" id="temperatureTable">
                                            <thead class="thead-light">
                                            <tr>
                                                <th style="width:5%;">#</th>
                                                <th style="width:16%;">Specified (°C)</th>
                                                <th style="width:13%;">Observed R1</th>
                                                <th style="width:13%;">Observed R2</th>
                                                <th style="width:13%;">Observed R3</th>
                                                <th style="width:14%;">True Value (°C)</th>
                                                <th style="width:11%;">Error (°C)</th>
                                                <th style="width:11%;">Uncertainty (±)</th>
                                                <th style="width:4%;">Action</th>
                                            </tr>
                                            </thead>
                                            <tbody id="temperatureTableBody">
                                            @for($t = 1; $t <= 3; $t++)
                                            <tr class="temperature-row" data-row="{{ $t }}">
                                                <td class="text-center font-weight-bold">{{ $t }}</td>
                                                <td><input type="number" step="0.1" name="temp_specified_{{ $t }}" class="form-control temp-specified" value="{{ $t == 1 ? '40.0' : ($t == 2 ? '60.0' : '80.0') }}" style="width:100%;"></td>
                                                <td><input type="number" step="0.1" name="temp_observed_{{ $t }}_1" class="form-control temp-r1" value="{{ $t == 1 ? '40.1' : ($t == 2 ? '60.2' : '79.9') }}" style="width:100%;"></td>
                                                <td><input type="number" step="0.1" name="temp_observed_{{ $t }}_2" class="form-control temp-r2" value="{{ $t == 1 ? '40.2' : ($t == 2 ? '60.1' : '80.0') }}" style="width:100%;"></td>
                                                <td><input type="number" step="0.1" name="temp_observed_{{ $t }}_3" class="form-control temp-r3" value="{{ $t == 1 ? '40.0' : ($t == 2 ? '60.3' : '80.1') }}" style="width:100%;"></td>
                                                <td><input type="text" name="temp_true_{{ $t }}" class="form-control temp-true bg-light" value="{{ $t == 1 ? '39.71' : ($t == 2 ? '59.62' : '79.42') }}" style="width:100%; font-weight:bold;" readonly></td>
                                                <td><input type="text" name="temp_error_{{ $t }}" class="form-control temp-error bg-light" value="{{ $t == 1 ? '0.29' : ($t == 2 ? '0.38' : '0.58') }}" style="width:100%;" readonly></td>
                                                <td><input type="text" name="temp_unc_{{ $t }}" class="form-control temp-uncertainty bg-light text-primary font-weight-bold" value="0.25" style="width:100%;" readonly></td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-danger btn-sm remove-temperature-row" title="Remove this row" style="{{ $t == 1 ? 'display:none;' : '' }}">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-center mt-2 mb-4">
                                        <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addTemperatureRow">
                                            <i class="fas fa-plus mr-1"></i> Add Temperature Row (Max 8)
                                        </button>
                                    </div>
                                </div>

                                <!-- D) VOLUME CALIBRATION -->
                                <div class="calibration-section" id="calibrationSection_Volume" data-param-section="volume">
                                    <div class="d-flex justify-content-between align-items-center mt-2 mb-2">
                                        <h5 class="font-weight-bold text-dark mb-0">
                                            <i class="fas fa-flask text-info mr-1"></i> D) Volume Check (ml)
                                        </h5>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered result-table" id="volumeTable">
                                            <thead class="thead-light">
                                            <tr>
                                                <th style="width:8%;">S.No.</th>
                                                <th style="width:28%;">Parameter</th>
                                                <th style="width:24%;">Specified Value (ml)</th>
                                                <th style="width:20%;">Observed Value (ml)</th>
                                                <th style="width:15%;">Error (ml)</th>
                                                <th style="width:5%;">Action</th>
                                            </tr>
                                            </thead>
                                            <tbody id="volumeTableBody">
                                            @for($v = 1; $v <= 2; $v++)
                                            <tr class="volume-row" data-row="{{ $v }}">
                                                <td>{{ $v }}</td>
                                                <td>
                                                    <input type="text" name="vol_param_{{ $v }}" class="form-control volume-param" value="{{ $v == 1 ? 'Vessel 1 (100 ml)' : 'Vessel 2 (500 ml)' }}" style="width:100%;">
                                                </td>
                                                <td>
                                                    <div class="input-group-inline">
                                                        <input type="number" step="0.01" name="vol_specified_{{ $v }}" class="form-control spec-input volume-specified" value="{{ $v == 1 ? '100.00' : '500.00' }}" style="width:55%;">
                                                        <span class="plus-minus">±</span>
                                                        <input type="number" step="0.01" name="vol_tolerance_{{ $v }}" class="form-control tolerance-input volume-tolerance" value="{{ $v == 1 ? '1.00' : '2.50' }}" style="width:25%;">
                                                    </div>
                                                </td>
                                                <td><input type="number" step="0.01" name="vol_observed_{{ $v }}" class="form-control volume-observed" value="{{ $v == 1 ? '99.85' : '499.50' }}" style="width:100%;"></td>
                                                <td><input type="text" name="vol_error_{{ $v }}" class="form-control volume-error" value="{{ $v == 1 ? '-0.15' : '-0.50' }}" style="width:100%;" readonly></td>
                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm remove-volume-row" title="Remove this row" style="{{ $v == 1 ? 'display:none;' : '' }}">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-center mt-2 mb-4">
                                        <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addVolumeRow">
                                            <i class="fas fa-plus mr-1"></i> Add Volume Row (Max 8)
                                        </button>
                                    </div>
                                </div>

                                <!-- E) PRESSURE CALIBRATION -->
                                <div class="calibration-section" id="calibrationSection_Pressure" data-param-section="pressure">
                                    <div class="d-flex justify-content-between align-items-center mt-2 mb-2">
                                        <h5 class="font-weight-bold text-dark mb-0">
                                            <i class="fas fa-compress-arrows-alt text-success mr-1"></i> E) Pressure Calibration
                                        </h5>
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
                                    <div class="text-center mt-2 mb-4">
                                        <button type="button" class="btn btn-sm btn-success font-weight-bold" id="addPressureRow">
                                            <i class="fas fa-plus mr-1"></i> Add Pressure Row (Max 8)
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 6. REMARKS (DEDICATED SECTION)               -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header">
                                <i class="fas fa-comment-alt mr-1"></i> Remarks
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered mb-2" id="remarksTable">
                                        <thead class="bg-light" style="font-size: 12px;">
                                        <tr>
                                            <th style="width:5%;" class="text-center">#</th>
                                            <th style="width:87%;">Remark Content</th>
                                            <th style="width:8%;" class="text-center">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody id="remarksTableBody">
                                        <tr class="remark-row" data-row="1">
                                            <td class="font-weight-bold text-center align-middle">1</td>
                                            <td>
                                                <input type="text" name="remark_1" class="form-control remark-text" value="The calibration results reported in this certificate apply only to the item tested." style="width:100%;">
                                            </td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-danger btn-sm remove-remark-row" style="display:none;" title="Remove this remark">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr class="remark-row" data-row="2">
                                            <td class="font-weight-bold text-center align-middle">2</td>
                                            <td>
                                                <input type="text" name="remark_2" class="form-control remark-text" value="The expanded uncertainty of measurement corresponds to a coverage probability of approx. 95% with k=2." style="width:100%;">
                                            </td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr class="remark-row" data-row="3">
                                            <td class="font-weight-bold text-center align-middle">3</td>
                                            <td>
                                                <input type="text" name="remark_3" class="form-control remark-text" value="The Certificate Is Issued Subject To Conditions Stated Overleaf." style="width:100%;">
                                            </td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center mt-3">
                                    <button type="button" class="btn btn-sm btn-success" id="addRemarkRow">
                                        <i class="fas fa-plus mr-1"></i> Add Remark Row
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 7. NOTES (SEPARATE COLLAPSIBLE SECTION)      -->
                        <!-- ============================================ -->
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
                                            <th style="width:5%;" class="text-center">#</th>
                                            <th style="width:85%;">Note Content</th>
                                            <th style="width:10%;" class="text-center">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody id="notesTableBody">
                                        @for($n = 1; $n <= 3; $n++)
                                        <tr class="note-row" data-row="{{ $n }}">
                                            <td class="font-weight-bold text-center align-middle">{{ $n }}</td>
                                            <td>
                                                <input type="text" name="note_{{ $n }}" class="form-control note-text" value="{{ $n == 1 ? 'This certificate shall not be reproduced except in full without written approval of the laboratory.' : ($n == 2 ? 'The UUC was cleaned and inspected before testing.' : '') }}" placeholder="Enter note detail..." style="width:100%;">
                                            </td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-danger btn-sm remove-note-row" onclick="removeNoteRow(this)" title="Remove this note" style="{{ $n == 1 ? 'display:none;' : '' }}">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endfor
                                        </tbody>
                                    </table>
                                </div>

                                <div class="text-center mt-3">
                                    <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" id="addNoteRow" onclick="addNoteRow()">
                                        <i class="fas fa-plus mr-1"></i> Add Another Note
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 8. SIGNATURES (MATCHING SCREENSHOT)          -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header signatures-header" style="background: linear-gradient(135deg, #0284c7, #0369a1); color: white;">
                                <i class="fas fa-signature mr-1"></i> Signatures
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Authorized Signatory</label>
                                            <input type="text" name="authorized_signatory" class="form-control" value="Afzal Hussain">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Designation</label>
                                            <input type="text" name="authorized_designation" class="form-control" value="QM">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Calibrated By</label>
                                            <select name="calibrated_by" id="calibrated_by" class="form-control">
                                                <option value="Md. Tufajjal Miah" selected>Md. Tufajjal Miah</option>
                                                <option value="Md Maphi">Md Maphi</option>
                                                <option value="Md. Al-Amin">Md. Al-Amin</option>
                                                <option value="Afzal Hussain">Afzal Hussain</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Designation</label>
                                            <input type="text" name="calibrated_designation" id="calibrated_designation" class="form-control" value="Sr. Calibration Engineer">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Laboratory In-charge</label>
                                            <input type="text" name="laboratory_incharge" id="laboratory_incharge" class="form-control" value="">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group text-center mt-4 pt-3 border-top d-flex justify-content-center flex-wrap gap-2">
                                    <button type="button" class="btn btn-primary btn-lg font-weight-bold px-4 shadow mr-2 mb-2" id="saveToDbBtn" onclick="saveToDatabase()">
                                        <i class="fas fa-save mr-1"></i> Save to Database
                                    </button>
                                    <button type="button" class="btn btn-danger btn-lg font-weight-bold px-4 shadow mr-2 mb-2" onclick="generatePDF()">
                                        <i class="fas fa-file-pdf mr-1"></i> Generate Certificate PDF
                                    </button>
                                    <a href="{{ route('certificates.index') }}" class="btn btn-secondary btn-lg font-weight-bold px-4 shadow mb-2">
                                        <i class="fas fa-times mr-1"></i> Cancel
                                    </a>
                                </div>
                            </div>
                        </div>

                    </form>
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
                                    <i class="fas fa-info-circle text-info mr-1"></i> Speed-Time-Temp-Vol-Pressure
                                </h6>
                                <div class="p-2 bg-white border rounded mb-2 text-center">
                                    <code class="font-weight-bold text-primary" style="font-size: 12px;">PCSL-YYMMDD-XXXXX-YYYY</code>
                                </div>
                                <ul class="list-unstyled mb-0 text-muted" style="font-size: 11px; line-height: 1.5;">
                                    <li>&bull; <strong>Dynamic Checkouts:</strong> Speed, Time, Temp, Vol, Pressure.</li>
                                    <li>&bull; <strong>Auto ISO Math:</strong> Mean, Error, Uncertainty ($k=2$).</li>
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
    <script>
        // ============================================
        // REAL-TIME AUDIT LOG TRACKER
        // ============================================
        const CertAuditTracker = {
            events: [],
            lastActions: {},
            addEvent: function(title, subtitle, icon, color, bg, debounceKey) {
                let now = new Date();
                let timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });

                if (debounceKey) {
                    let lastTime = this.lastActions[debounceKey];
                    if (lastTime && (now - lastTime < 3000)) {
                        return;
                    }
                    this.lastActions[debounceKey] = now;
                }

                this.events.unshift({ title, subtitle, icon, color, bg, timeStr });
                let count = this.events.length + 1;
                $('#certLogCount').text(count);

                let html = `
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
                        // Always fill receipt no
                        $('#receipt_no').val(response.receipt_no || '');

                        // Fill cert number unless the user is manually editing it
                        if (!$('#edit_cert_number').is(':checked')) {
                            $('#certificate_number').val(response.certificate_number || '');
                            $('#certificate_number_prefix').val(response.prefix || '');
                            $('#certificate_number_suffix').val(response.suffix || '');
                            CertAuditTracker.updateCertBadge(response.certificate_number);
                        }

                        // Fill company info if returned and not yet set
                        if (response.company) {
                            if (response.company.id && !$('#company_id').val()) {
                                $('#company_id').val(response.company.id).trigger('change.select2');
                            }
                            let addr = response.company.full_address || response.company.address || '';
                            if (addr && !$('#company_address').val()) {
                                $('#company_address').val(addr);
                            }
                        }

                        // Fill order company info if returned
                        if (response.order && response.order.company_id) {
                            if (!$('#company_id').val()) {
                                $('#company_id').val(response.order.company_id).trigger('change.select2');
                            }
                            if (!$('#company_address').val() && response.order.company_address) {
                                $('#company_address').val(response.order.company_address);
                            }
                        }
                    }
                }
            });
        }

        // When Link Order changes — fill all fields from the order's data attributes
        $('#order_id').on('change', function() {
            let selected    = $(this).find(':selected');
            let orderText   = selected.text().trim();
            let compId      = selected.attr('data-company-id')  || selected.data('company-id')  || '';
            let compName    = selected.attr('data-company-name') || selected.data('company-name') || '';
            let compAddress = selected.attr('data-company-address') || selected.data('company-address') || '';
            let taskId      = selected.attr('data-task-id')     || selected.data('task-id')     || '';
            let orderDate   = selected.attr('data-order-date')  || selected.data('order-date')  || '';
            let receiptNo   = selected.attr('data-receipt-no')  || selected.data('receipt-no')  || '';
            let challanNo   = selected.attr('data-challan-no')  || selected.data('challan-no')  || '';
            let challanDate = selected.attr('data-challan-date')|| selected.data('challan-date')|| '';
            let certNum     = selected.attr('data-cert-num')    || selected.data('cert-num')    || '';

            $('#task_id').val(taskId || '');
            if (challanNo) $('#challan_no').val(challanNo);
            if (challanDate) $('#challan_date').val(challanDate);

            if ($(this).val()) {
                CertAuditTracker.addEvent('Linked Order Selected', orderText, 'fa-shopping-cart', 'primary', '#cce5ff', 'order_' + $(this).val());
            }

            // Fill company dropdown
            if (compId) {
                $('#company_id').val(compId).trigger('change.select2');
            }

            // Fill company address: prefer the order's address attribute, fall back to the company option's data-address
            if (compAddress) {
                $('#company_address').val(compAddress);
            } else if (compId) {
                let compOpt = $('#company_id').find(`option[value="${compId}"]`);
                let addr = compOpt.attr('data-address') || compOpt.data('address') || '';
                if (addr) $('#company_address').val(addr);
            }

            // Fill dates
            if (orderDate) {
                $('#calibration_date').val(orderDate);
                $('#receipt_date').val(orderDate);
                $('#issue_date').val(orderDate);
            }

            // Fill receipt no and cert number directly from order attributes (they come from DB)
            // Then always call generateCertNumber for a fresh auto-generated number from the service
            if (receiptNo) {
                $('#receipt_no').val(receiptNo);
            }
            if (certNum && !$('#edit_cert_number').is(':checked')) {
                $('#certificate_number').val(certNum);
                CertAuditTracker.updateCertBadge(certNum);
            }

            // Always regenerate cert number via AJAX so the service can produce the correct sequential number
            generateCertNumber();
        });

        $('#edit_cert_number').on('change', function() {
            if ($(this).is(':checked')) {
                $('#certificate_number').prop('readonly', false).focus().css('background', '#ffffff');
            } else {
                $('#certificate_number').prop('readonly', true).css('background', '#f8fafc');
                generateCertNumber();
            }
        });



        // When company changes
        $('#company_id').on('change', function() {
            let compName = $(this).find(':selected').text().trim();
            if ($(this).val()) {
                CertAuditTracker.addEvent('Customer Selected', compName, 'fa-building', 'info', '#d1ecf1', 'company_' + $(this).val());
            }
            let addr = $(this).find(':selected').attr('data-address') || $(this).find(':selected').data('address') || '';
            if (addr) {
                $('#company_address').val(addr);
            }
            generateCertNumber();
        });

        // When calibration date changes
        $('#calibration_date').on('change', function() {
            generateCertNumber();
        });

        // When certificate number changes
        $('#certificate_number').on('input', function() {
            let val = $(this).val().trim();
            CertAuditTracker.updateCertBadge(val);
            CertAuditTracker.addEvent('Certificate Number Modified', val, 'fa-hashtag', 'secondary', '#e2e3e5', 'cert_num_change');
        });

        // ============================================
        // REFERENCE STANDARDS & WORK INSTRUCTIONS
        // ============================================
        (function() {
            let maxRefRows = 3;

            function updateRefButtons() {
                let visibleRows = $('.reference-row:visible').length;
                if (visibleRows >= maxRefRows) {
                    $('.add-reference').hide();
                } else {
                    $('.add-reference').hide();
                    $('.reference-row:visible:last .add-reference').show();
                }

                if (visibleRows <= 1) {
                    $('.remove-reference').hide();
                } else {
                    $('.remove-reference').show();
                    $('.reference-row[data-row="1"] .remove-reference').hide();
                }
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
                    CertAuditTracker.addEvent('Reference Standard Row Added', `Row #${nextRowNum}`, 'fa-book', 'info', '#d1ecf1', 'ref_add_' + nextRowNum);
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
                    CertAuditTracker.addEvent('Reference Standard Row Removed', `Row #${rowNum}`, 'fa-trash', 'warning', '#fff3cd', 'ref_rem_' + rowNum);
                }
            });

            $(document).on('change', '.reference-select', function() {
                let selected = $(this).find(':selected');
                let workInstruction = selected.data('work-instruction');
                let refName = selected.data('ref-standard');
                let row = $(this).closest('.reference-row');
                let rowNum = row.data('row');
                let inputField = $(`#work_instruction_no_${rowNum}`);
                inputField.val(workInstruction || '');
                if (refName) {
                    CertAuditTracker.addEvent('Reference Standard Selected', `${refName} -> ${workInstruction || ''}`, 'fa-book', 'primary', '#cce5ff', 'ref_select_' + rowNum);
                }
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

        // ============================================
        // VISIBILITY OF CALIBRATION SECTIONS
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
                    'temperature': 'calibrationSection_Temperature',
                    'volume': 'calibrationSection_Volume',
                    'pressure': 'calibrationSection_Pressure'
                };

                let secId = sectionMap[param];

                if (isChecked) {
                    card.addClass('active');
                    selectedCount++;
                    if (param === 'speed') selectedNames.push('Speed');
                    else if (param === 'time') selectedNames.push('Time');
                    else if (param === 'temperature') selectedNames.push('Temperature');
                    else if (param === 'volume') selectedNames.push('Volume');
                    else if (param === 'pressure') selectedNames.push('Pressure');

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
            CertAuditTracker.addEvent('All Parameters Selected', 'Speed, Time, Temp, Volume, Pressure enabled', 'fa-check-double', 'primary', '#cce5ff', 'select_all_params');
            updateCalibrationSectionsVisibility();
            if (typeof window.syncParametersToStandardsTable === 'function') {
                window.syncParametersToStandardsTable();
            }
        });

        $(document).on('click', '#btnClearAllParams', function(e) {
            e.preventDefault();
            $('.standard-param-checkbox').prop('checked', false);
            CertAuditTracker.addEvent('All Parameters Cleared', 'No parameters selected', 'fa-undo', 'warning', '#fff3cd', 'clear_all_params');
            updateCalibrationSectionsVisibility();
        });

        // ============================================
        // CALIBRATING INSTRUMENTS & PARAMETER SYNC
        // ============================================
        (function() {
            let maxWeightRows = 5;

            function mapTypeToParamKey(type) {
                if (!type) return '';
                let t = type.toLowerCase();
                if (t === 'speed') return 'speed';
                if (t === 'time') return 'time';
                if (t.indexOf('temp') !== -1) return 'temperature';
                if (t === 'volume') return 'volume';
                if (t === 'pressure') return 'pressure';
                return t;
            }

            const STANDARDS_DATA = {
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
                'Volume': [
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
                'Pressure': [
                    @php
                        $pStds = (!empty($pressureStandards) && count($pressureStandards) > 0) ? $pressureStandards : ($weightSets ?? []);
                    @endphp
                    @foreach($pStds as $std)
                    @php
                        $maxExpUncJs = isset($std->testData)
                            ? ($std->testData->whereNotNull('expanded_uncertainty')->max('expanded_uncertainty') ?? $std->accuracy ?? 0)
                            : ($std->accuracy ?? 0);
                        $stdResJs = $std->resolution ?? 0.001;
                    @endphp
                    {
                        id: {{ $std->id }},
                        name: @json($std->name),
                        sr_id: @json($std->sr_id_no ?? ''),
                        traceability: @json($std->traceability ?? ''),
                        valid_upto: @json($std->valid_upto ? (($std->valid_upto instanceof \Carbon\Carbon) ? $std->valid_upto->format('Y-m-d') : date('Y-m-d', strtotime($std->valid_upto))) : ''),
                        expanded_unc: {{ (float)$maxExpUncJs }},
                        resolution: {{ (float)$stdResJs }},
                        coverage_factor: 2
                    },
                    @endforeach
                ],
                'Length': [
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
                ]
            };

            function filterWeightOptionsByType(row) {
                let selectedType = row.find('.cert-type-select').val();
                let standards = STANDARDS_DATA[selectedType] || [];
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
                        .attr('data-expanded-unc',    item.expanded_unc    !== undefined ? item.expanded_unc    : '')
                        .attr('data-resolution',      item.resolution      !== undefined ? item.resolution      : 0.001)
                        .attr('data-coverage-factor', item.coverage_factor !== undefined ? item.coverage_factor : 2)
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

            function syncStandardsToParameters() {
                let activeParamKeys = [];

                $('#weightSetsBody .weight-set-row:visible').each(function() {
                    let typeVal = $(this).find('.cert-type-select').val();
                    let key = mapTypeToParamKey(typeVal);
                    if (key && activeParamKeys.indexOf(key) === -1) {
                        activeParamKeys.push(key);
                    }
                });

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

            $(document).on('change', '.cert-type-select', function() {
                let row = $(this).closest('.weight-set-row');
                filterWeightOptionsByType(row);
                syncStandardsToParameters();
                // Re-run pressure calc because the standard type changed
                if (typeof calculateAllPressureRows === 'function') calculateAllPressureRows();
                CertAuditTracker.addEvent('Standard Type Changed', `Selected ${row.find('.cert-type-select').val()}`, 'fa-balance-scale', 'info', '#d1ecf1', 'std_type_change');
            });

            $(document).on('change', '.weight-select', function() {
                let row = $(this).closest('.weight-set-row');
                updateRowFieldsFromSelectedWeight(row);
                let stdName = $(this).find(':selected').text().trim();
                let stdType = row.find('.cert-type-select').val() || '';
                if (stdName) {
                    CertAuditTracker.addEvent('Standard Instrument Selected', stdName, 'fa-tools', 'secondary', '#e2e3e5', 'std_inst_' + $(this).val());
                }
                // Re-run pressure calc whenever ANY standard changes (uncertainty depends on the pressure standard)
                if (typeof calculateAllPressureRows === 'function') calculateAllPressureRows();
            });

            $(document).on('click', '#addWeightSetRow', function() {
                let visibleRows = $('#weightSetsBody .weight-set-row:visible').length;

                if (visibleRows < maxWeightRows) {
                    let nextRowNum = visibleRows + 1;
                    let nextRow = $(`.weight-set-row[data-row="${nextRowNum}"]`);
                    if (nextRow.length) {
                        let usedTypes = [];
                        $('#weightSetsBody .weight-set-row:visible').each(function() {
                            usedTypes.push($(this).find('.cert-type-select').val());
                        });

                        const defaultOrder = ['Speed', 'Time', 'Temperature', 'Volume', 'Pressure'];
                        let availableType = defaultOrder.find(t => usedTypes.indexOf(t) === -1) || 'Time';
                        nextRow.find('.cert-type-select').val(availableType);

                        nextRow.show('fast');
                        updateWeightSetButtons();
                        filterWeightOptionsByType(nextRow);
                        syncStandardsToParameters();
                        CertAuditTracker.addEvent('Standard Row Added', `Row #${nextRowNum} (${availableType})`, 'fa-plus', 'success', '#d4edda', 'std_add_row');
                    }
                }
            });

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
                        CertAuditTracker.addEvent('Standard Row Removed', `Row #${rowNum}`, 'fa-trash', 'danger', '#f8d7da', 'std_rem_row');
                    });
                }
            });

            window.syncParametersToStandardsTable = function() {
                let checkedParams = [];
                $('.standard-param-checkbox:checked').each(function() {
                    checkedParams.push($(this).val());
                });

                if (checkedParams.length === 0) {
                    return;
                }

                const paramToTypeMap = {
                    'speed': 'Speed',
                    'time': 'Time',
                    'temperature': 'Temperature',
                    'volume': 'Volume',
                    'pressure': 'Pressure'
                };

                $('#weightSetsBody .weight-set-row').each(function(idx) {
                    if (idx < checkedParams.length) {
                        let param = checkedParams[idx];
                        let typeName = paramToTypeMap[param] || 'Speed';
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
                updateCalibrationSectionsVisibility();
                if (typeof window.syncParametersToStandardsTable === 'function') {
                    window.syncParametersToStandardsTable();
                }
                if ($('#order_id').val()) {
                    $('#order_id').trigger('change');
                } else if ($('#company_id').val()) {
                    $('#company_id').trigger('change');
                } else {
                    generateCertNumber();
                }
            });
        })();

        // ============================================
        // SPEED CALCULATION LOGIC (Observed R1, R2, R3)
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
                if (visibleRows >= maxSpeedRows) $('#addSpeedRow').hide();
                else $('#addSpeedRow').show();

                $('.remove-speed-row').hide();
                $('#speedTableBody .speed-row:visible .remove-speed-row').show();
                $('#speedTableBody .speed-row[data-row="1"] .remove-speed-row').hide();
            }

            $('#addSpeedRow').on('click', function() {
                let visibleRows = $('#speedTableBody .speed-row:visible').length;
                if (visibleRows < maxSpeedRows) {
                    let newRowNum = visibleRows + 1;
                    let tr = `
                        <tr class="speed-row" data-row="${newRowNum}">
                            <td class="text-center font-weight-bold">${newRowNum}</td>
                            <td><input type="number" step="0.01" name="speed_specified_${newRowNum}" class="form-control speed-specified" value="" style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="speed_observed_${newRowNum}_1" class="form-control speed-observed speed-r1" value="" style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="speed_observed_${newRowNum}_2" class="form-control speed-observed speed-r2" value="" style="width:100%;"></td>
                            <td><input type="number" step="0.01" name="speed_observed_${newRowNum}_3" class="form-control speed-observed speed-r3" value="" style="width:100%;"></td>
                            <td><input type="number" step="0.0001" name="speed_true_${newRowNum}" class="form-control speed-true bg-light" value="" readonly style="width:100%; font-weight:bold;"></td>
                            <td><input type="number" step="0.0001" name="speed_error_${newRowNum}" class="form-control speed-error bg-light" value="" readonly style="width:100%;"></td>
                            <td><input type="number" step="0.0001" name="speed_unc_${newRowNum}" class="form-control speed-uncertainty bg-light text-primary font-weight-bold" value="" readonly style="width:100%;"></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm remove-speed-row" title="Remove this row">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                    $('#speedTableBody').append(tr);
                    updateSpeedButtons();
                }
            });

            $(document).on('click', '.remove-speed-row', function() {
                let row = $(this).closest('.speed-row');
                if (parseInt(row.data('row')) > 1) {
                    row.remove();
                    $('#speedTableBody .speed-row').each(function(idx) {
                        let n = idx + 1;
                        $(this).find('td:first-child').text(n);
                        $(this).attr('data-row', n);
                        $(this).find('.speed-specified').attr('name', 'speed_specified_' + n);
                        $(this).find('.speed-r1').attr('name', `speed_observed_${n}_1`);
                        $(this).find('.speed-r2').attr('name', `speed_observed_${n}_2`);
                        $(this).find('.speed-r3').attr('name', `speed_observed_${n}_3`);
                        $(this).find('.speed-true').attr('name', 'speed_true_' + n);
                        $(this).find('.speed-error').attr('name', 'speed_error_' + n);
                        $(this).find('.speed-uncertainty').attr('name', 'speed_unc_' + n);
                    });
                    updateSpeedButtons();
                }
            });

            $(document).on('input', '.speed-specified, .speed-r1, .speed-r2, .speed-r3', function() {
                calculateSpeedRow($(this).closest('.speed-row'));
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
                let D = getSpeedCorrection(B);
                let E = B + D; // True Value
                let diff = specified - E; // Error

                $(row).find('.speed-true').val(E.toFixed(2));
                $(row).find('.speed-error').val(diff.toFixed(2));

                let G = sampleStdev(readings) / Math.sqrt(readings.length);
                let stdInUnc = getSpeedStdUncertaintyPercent(B);
                let C = B * (stdInUnc / 100.0);
                let I = C / 2.0;
                let J = C / Math.sqrt(3.0);
                let K = 0.1 / (2.0 * Math.sqrt(3.0));
                let L = 0.1 / Math.sqrt(3.0);

                let sumsq = Math.pow(G,2) + Math.pow(I,2) + Math.pow(J,2) + Math.pow(K,2) + Math.pow(L,2);
                let M = Math.sqrt(sumsq);
                let P = M * 2.0; // k=2

                $(row).find('.speed-uncertainty').val(P.toFixed(2));
            }
        }

        // ============================================
        // TIME CALCULATION LOGIC (Reading 1, Reading 2, etc.)
        // ============================================
        function getTimeCorrection(B) {
            if (B < 2.0) return -0.005;
            if (B < 61.0) return -0.339;
            if (B < 3601.0) return 0.289;
            if (B < 21601.0) return -1.195;
            if (B < 36001.0) return -2.699;
            return -20.198;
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

        (function() {
            let maxTimePoints = 8;

            function updateTimeButtons() {
                let totalPoints = getUniqueTimePoints().length;
                if (totalPoints >= maxTimePoints) $('#addTimePoint').hide();
                else $('#addTimePoint').show();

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
                                <input type="number" step="0.01" name="time_unc_${newPt}" class="form-control font-weight-bold text-primary time-uncertainty" value="" readonly>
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

            $(document).on('input', '.time-specified, .time-observed, .time-point-label', function() {
                let ptNum = $(this).closest('.time-point-row').data('point');
                calculateTimePoint(ptNum);
            });

            $(document).ready(function() {
                updateTimeButtons();
                getUniqueTimePoints().forEach(function(ptNum) {
                    calculateTimePoint(ptNum);
                });
            });
        })();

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

                pointRows.first().find('.time-uncertainty').val(Q.toFixed(2));
            }
        }

        // ============================================
        // TEMPERATURE CALCULATION LOGIC (Observed R1, R2, R3)
        // ============================================
        function getTempCorrection(B) {
            if (B < 11.0) return 0.177;
            if (B < 21.0) return 0.219;
            if (B < 31.0) return 0.329;
            if (B < 51.0) return 0.388;
            if (B < 81.0) return 0.579;
            return 0.729;
        }

        (function() {
            let maxTempRows = 8;

            function updateTempButtons() {
                let visibleRows = $('#temperatureTableBody .temperature-row:visible').length;
                if (visibleRows >= maxTempRows) $('#addTemperatureRow').hide();
                else $('#addTemperatureRow').show();

                $('.remove-temperature-row').hide();
                $('#temperatureTableBody .temperature-row:visible .remove-temperature-row').show();
                $('#temperatureTableBody .temperature-row[data-row="1"] .remove-temperature-row').hide();
            }

            $('#addTemperatureRow').on('click', function() {
                let visibleRows = $('#temperatureTableBody .temperature-row:visible').length;
                if (visibleRows < maxTempRows) {
                    let newRowNum = visibleRows + 1;
                    let tr = `
                        <tr class="temperature-row" data-row="${newRowNum}">
                            <td class="text-center font-weight-bold">${newRowNum}</td>
                            <td><input type="number" step="0.1" name="temp_specified_${newRowNum}" class="form-control temp-specified" value="100.0" style="width:100%;"></td>
                            <td><input type="number" step="0.1" name="temp_observed_${newRowNum}_1" class="form-control temp-r1" value="100.1" style="width:100%;"></td>
                            <td><input type="number" step="0.1" name="temp_observed_${newRowNum}_2" class="form-control temp-r2" value="100.0" style="width:100%;"></td>
                            <td><input type="number" step="0.1" name="temp_observed_${newRowNum}_3" class="form-control temp-r3" value="100.2" style="width:100%;"></td>
                            <td><input type="text" name="temp_true_${newRowNum}" class="form-control temp-true bg-light" value="99.37" style="width:100%; font-weight:bold;" readonly></td>
                            <td><input type="text" name="temp_error_${newRowNum}" class="form-control temp-error bg-light" value="0.63" style="width:100%;" readonly></td>
                            <td><input type="text" name="temp_unc_${newRowNum}" class="form-control temp-uncertainty bg-light text-primary font-weight-bold" value="0.25" style="width:100%;" readonly></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm remove-temperature-row" title="Remove this row">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                    $('#temperatureTableBody').append(tr);
                    updateTempButtons();
                    calculateTemperatureRow($('#temperatureTableBody .temperature-row:last'));
                }
            });

            $(document).on('click', '.remove-temperature-row', function() {
                let row = $(this).closest('.temperature-row');
                if (parseInt(row.data('row')) > 1) {
                    row.remove();
                    $('#temperatureTableBody .temperature-row').each(function(idx) {
                        let n = idx + 1;
                        $(this).find('td:first-child').text(n);
                        $(this).attr('data-row', n);
                    });
                    updateTempButtons();
                }
            });

            $(document).on('input', '.temp-specified, .temp-r1, .temp-r2, .temp-r3', function() {
                calculateTemperatureRow($(this).closest('.temperature-row'));
            });

            $(document).ready(function() {
                updateTempButtons();
                $('#temperatureTableBody .temperature-row').each(function() {
                    calculateTemperatureRow($(this));
                });
            });
        })();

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
                let E = B - D;
                let diff = F - E;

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
        }

        // ============================================
        // VOLUME CALCULATION LOGIC
        // ============================================
        (function() {
            let maxVolRows = 8;
            let currentVolRow = 2;

            function updateVolButtons() {
                let visibleRows = $('#volumeTableBody .volume-row:visible').length;
                if (visibleRows >= maxVolRows) $('#addVolumeRow').hide();
                else $('#addVolumeRow').show();

                $('.remove-volume-row').hide();
                $('#volumeTableBody .volume-row:visible .remove-volume-row').show();
                $('#volumeTableBody .volume-row[data-row="1"] .remove-volume-row').hide();
            }

            $('#addVolumeRow').on('click', function() {
                let visibleRows = $('#volumeTableBody .volume-row:visible').length;
                if (visibleRows < maxVolRows) {
                    currentVolRow++;
                    let newNum = currentVolRow;
                    let tr = `
                        <tr class="volume-row" data-row="${newNum}">
                            <td>${newNum}</td>
                            <td><input type="text" name="vol_param_${newNum}" class="form-control volume-param" value="Vessel ${newNum} (1000 ml)" style="width:100%;"></td>
                            <td>
                                <div class="input-group-inline">
                                    <input type="number" step="0.01" name="vol_specified_${newNum}" class="form-control spec-input volume-specified" value="1000.00" style="width:55%;">
                                    <span class="plus-minus">±</span>
                                    <input type="number" step="0.01" name="vol_tolerance_${newNum}" class="form-control tolerance-input volume-tolerance" value="5.00" style="width:25%;">
                                </div>
                            </td>
                            <td><input type="number" step="0.01" name="vol_observed_${newNum}" class="form-control volume-observed" value="999.20" style="width:100%;"></td>
                            <td><input type="text" name="vol_error_${newNum}" class="form-control volume-error" value="-0.80" style="width:100%;" readonly></td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-volume-row" title="Remove this row">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                    $('#volumeTableBody').append(tr);
                    updateVolButtons();
                    calculateVolumeRow($('#volumeTableBody .volume-row:last'));
                }
            });

            $(document).on('click', '.remove-volume-row', function() {
                let row = $(this).closest('.volume-row');
                if (parseInt(row.data('row')) > 1) {
                    row.remove();
                    $('#volumeTableBody .volume-row').each(function(idx) {
                        let n = idx + 1;
                        $(this).find('td:first-child').text(n);
                        $(this).attr('data-row', n);
                    });
                    updateVolButtons();
                }
            });

            $(document).on('input', '.volume-specified, .volume-observed', function() {
                calculateVolumeRow($(this).closest('.volume-row'));
            });

            $(document).ready(function() {
                updateVolButtons();
                $('#volumeTableBody .volume-row').each(function() {
                    calculateVolumeRow($(this));
                });
            });
        })();

        function calculateVolumeRow(row) {
            let spec = parseFloat($(row).find('.volume-specified').val());
            let obs = parseFloat($(row).find('.volume-observed').val());
            if (!isNaN(spec) && !isNaN(obs)) {
                let err = spec - obs;
                $(row).find('.volume-error').val(err.toFixed(2));
            }
        }

        // ============================================
        // PRESSURE CALCULATION LOGIC (EXCEL FORMULA & MULTI-UNIT)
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
                case 'bar':
                case 'kg/cm²':
                case 'kg/cm2':
                    return 4;
                case 'MPa':
                    return 5;
                case 'kPa':
                case 'psi':
                case 'mbar':
                case 'mmHg':
                    return 2;
                case 'Pa':
                    return 0;
                default:
                    return 4;
            }
        }

        function toPressureBar(val, unit) {
            let factor = PRESSURE_CONVERSIONS_TO_BAR[unit] || 1.0;
            return val * factor;
        }

        function fromPressureBar(valInBar, unit) {
            let factor = PRESSURE_CONVERSIONS_TO_BAR[unit] || 1.0;
            return valInBar / factor;
        }

        function getPressureStandardParams() {
            // Find the Pressure standard row in the standards table
            let expandedUnc  = 0.0;
            let resolution   = 0.001;   // bar default
            let coverFactor  = 2.0;
            let found        = false;

            $('#weightSetsBody .weight-set-row:visible').each(function() {
                let typeVal = $(this).find('.cert-type-select').val() || '';
                if (typeVal.toLowerCase() === 'pressure') {
                    let selOpt = $(this).find('.weight-select option:selected');
                    let eu  = parseFloat(selOpt.attr('data-expanded-unc')  || selOpt.data('expanded-unc'));
                    let res = parseFloat(selOpt.attr('data-resolution')     || selOpt.data('resolution'));
                    let cf  = parseFloat(selOpt.attr('data-coverage-factor')|| selOpt.data('coverage-factor'));
                    if (!isNaN(eu)  && eu  > 0) expandedUnc  = eu;
                    if (!isNaN(res) && res > 0) resolution   = res;
                    if (!isNaN(cf)  && cf  > 0) coverFactor  = cf;
                    found = true;
                    return false; // break
                }
            });

            // Convert standard resolution to bar
            let currentUnit = $('#pressure_unit').val() || 'bar';
            let resInBar = resolution * (PRESSURE_CONVERSIONS_TO_BAR[currentUnit] || 1.0);
            let expandedUncInBar = expandedUnc > 0
                ? expandedUnc * (PRESSURE_CONVERSIONS_TO_BAR[currentUnit] || 1.0)
                : 0.0;  // 0 means fallback to hardcoded

            return { expandedUncInBar, resInBar, coverFactor };
        }

        function calculateAllPressureRows() {
            let currentUnit = $('#pressure_unit').val() || 'bar';
            let decimals = getPressureDecimals(currentUnit);

            // Get standard parameters from the selected Pressure Standard
            let stdParams = getPressureStandardParams();
            let resInBar      = stdParams.resInBar;       // standard resolution in bar
            let coverFactor   = stdParams.coverFactor;    // k (coverage factor)
            // expandedUncInBar: if 0, use old fallback; if >0, use from standard
            let stdExpandedUncInBar = stdParams.expandedUncInBar;

            // Step 1: Find Zero point hysteresis in bar (from any row where UUC ≈ 0
            let zeroHysInBar = 0.0;
            $('#pressureTableBody .pressure-row:visible').each(function() {
                let uucRaw = $(this).find('.pressure-uuc').val();
                let m1Raw  = $(this).find('.pressure-std-up').val();
                let m2Raw  = $(this).find('.pressure-std-down').val();

                if (uucRaw !== '' && m1Raw !== '' && m2Raw !== '') {
                    let uucVal = parseFloat(uucRaw);
                    // Use epsilon comparison instead of === 0 to avoid floating-point issues
                    if (!isNaN(uucVal) && Math.abs(toPressureBar(uucVal, currentUnit)) < 0.0001) {
                        let m1Val = parseFloat(m1Raw) || 0;
                        let m2Val = parseFloat(m2Raw) || 0;
                        zeroHysInBar = Math.abs(toPressureBar(m2Val, currentUnit) - toPressureBar(m1Val, currentUnit));
                        return false; // break
                    }
                }
            });

            // Step 2: Calculate each row
            $('#pressureTableBody .pressure-row:visible').each(function() {
                let uucRaw = $(this).find('.pressure-uuc').val();
                let m1Raw = $(this).find('.pressure-std-up').val();
                let m2Raw = $(this).find('.pressure-std-down').val();

                if ((uucRaw === '' || uucRaw === undefined) && 
                    (m1Raw === '' || m1Raw === undefined) && 
                    (m2Raw === '' || m2Raw === undefined)) {
                    $(this).find('.pressure-mean').val('');
                    $(this).find('.pressure-error').val('');
                    $(this).find('.pressure-hysteresis').val('');
                    $(this).find('.pressure-uncertainty').val('');
                    return;
                }

                let uuc = (uucRaw !== '' && !isNaN(parseFloat(uucRaw))) ? parseFloat(uucRaw) : 0;
                let m1 = (m1Raw !== '' && !isNaN(parseFloat(m1Raw))) ? parseFloat(m1Raw) : 0;
                let m2 = (m2Raw !== '' && !isNaN(parseFloat(m2Raw))) ? parseFloat(m2Raw) : 0;

                // Conversion to bar for calculations
                let uuc_b = toPressureBar(uuc, currentUnit);
                let m1_b  = toPressureBar(m1,  currentUnit);
                let m2_b  = toPressureBar(m2,  currentUnit);

                // Check if this is the zero reference row (UUC ≈ 0)
                let isZeroRow = Math.abs(uuc_b) < 0.0001;

                // Always compute and display Mean, Error, Hysteresis for every row
                let mean_b = (m1_b + m2_b) / 2.0;
                let err_b  = uuc_b - mean_b;
                let hys_b  = Math.abs(m2_b - m1_b);

                // Convert results to selected unit
                let mean_user = fromPressureBar(mean_b, currentUnit);
                let err_user  = fromPressureBar(err_b,  currentUnit);
                let hys_user  = fromPressureBar(hys_b,  currentUnit);

                $(this).find('.pressure-mean').val(mean_user.toFixed(decimals));
                $(this).find('.pressure-error').val(err_user.toFixed(decimals));
                $(this).find('.pressure-hysteresis').val(hys_user.toFixed(decimals));

                if (isZeroRow) {
                    // Row 1 (zero reference): show --- for uncertainty
                    $(this).find('.pressure-uncertainty').val('---');
                } else {
                    // u_std: use the selected standard's expanded uncertainty / k
                    //        fallback to 0.0053 / 0.0051 (bar) when no standard selected
                    let u_std;
                    if (stdExpandedUncInBar > 0) {
                        u_std = stdExpandedUncInBar / coverFactor;
                    } else {
                        u_std = (uuc_b <= 2.0 ? 0.0053 : 0.0051) / 2.0;
                    }

                    // u_res: use the standard's resolution (in bar), else 0.001 bar default
                    let u_res  = resInBar / (2.0 * Math.sqrt(3.0));
                    let u_zero = zeroHysInBar / (2.0 * Math.sqrt(3.0));
                    let u_hys  = hys_b / (2.0 * Math.sqrt(3.0));
                    let u_rep  = 0.0;

                    let uc = Math.sqrt(
                        Math.pow(u_std,  2) +
                        Math.pow(u_res,  2) +
                        Math.pow(u_zero, 2) +
                        Math.pow(u_hys,  2) +
                        Math.pow(u_rep,  2)
                    );
                    let U_b    = coverFactor * uc;
                    let U_user = fromPressureBar(U_b, currentUnit);
                    $(this).find('.pressure-uncertainty').val(U_user.toFixed(decimals));
                }
            });
        }

        // Expose globally so event listeners in any scope can always call these
        window.calculateAllPressureRows  = calculateAllPressureRows;
        window.getPressureStandardParams = getPressureStandardParams;

        (function() {
            let maxPressRows = 8;
            let currentPressRow = 5;
            let previousPressureUnit = 'bar';

            function updatePressButtons() {
                let visibleRows = $('#pressureTableBody .pressure-row:visible').length;
                if (visibleRows >= maxPressRows) $('#addPressureRow').hide();
                else $('#addPressureRow').show();

                $('.remove-pressure-row').hide();
                $('#pressureTableBody .pressure-row:visible .remove-pressure-row').show();
                $('#pressureTableBody .pressure-row[data-row="1"] .remove-pressure-row').hide();
            }

            $('#pressure_unit').on('change', function() {
                let newUnit = $(this).val() || 'bar';
                let oldUnit = previousPressureUnit;
                if (oldUnit === newUnit) return;

                let oldFactor = PRESSURE_CONVERSIONS_TO_BAR[oldUnit] || 1.0;
                let newFactor = PRESSURE_CONVERSIONS_TO_BAR[newUnit] || 1.0;
                let ratio = oldFactor / newFactor;
                let decimals = getPressureDecimals(newUnit);

                $('#pressureTableBody .pressure-row').each(function() {
                    let uucInput = $(this).find('.pressure-uuc');
                    let stdUpInput = $(this).find('.pressure-std-up');
                    let stdDownInput = $(this).find('.pressure-std-down');

                    let uucVal = parseFloat(uucInput.val());
                    let stdUpVal = parseFloat(stdUpInput.val());
                    let stdDownVal = parseFloat(stdDownInput.val());

                    if (!isNaN(uucVal)) {
                        let converted = uucVal * ratio;
                        uucInput.val(decimals === 0 ? Math.round(converted) : Number(converted.toFixed(decimals)));
                    }
                    if (!isNaN(stdUpVal)) {
                        let converted = stdUpVal * ratio;
                        stdUpInput.val(decimals === 0 ? Math.round(converted) : Number(converted.toFixed(decimals)));
                    }
                    if (!isNaN(stdDownVal)) {
                        let converted = stdDownVal * ratio;
                        stdDownInput.val(decimals === 0 ? Math.round(converted) : Number(converted.toFixed(decimals)));
                    }
                });

                $('.pressure-unit-label').text(newUnit);
                previousPressureUnit = newUnit;

                calculateAllPressureRows();
                CertAuditTracker.addEvent('Pressure Unit Changed', `Unit set to ${newUnit}`, 'fa-tachometer-alt', 'info', '#d1ecf1', 'press_unit_change');
            });

            $('#addPressureRow').on('click', function() {
                let visibleRows = $('#pressureTableBody .pressure-row:visible').length;
                if (visibleRows < maxPressRows) {
                    currentPressRow++;
                    let newNum = currentPressRow;
                    let currentUnit = $('#pressure_unit').val() || 'bar';
                    let decimals = getPressureDecimals(currentUnit);
                    let defUuc = fromPressureBar(newNum * 2.0, currentUnit);
                    let defM1 = fromPressureBar(newNum * 2.0 - 0.005, currentUnit);
                    let defM2 = fromPressureBar(newNum * 2.0 - 0.003, currentUnit);

                    let tr = `
                        <tr class="pressure-row" data-row="${newNum}">
                            <td class="font-weight-bold text-center align-middle">${newNum}</td>
                            <td><input type="number" step="any" name="pressure_uuc_${newNum}" class="form-control pressure-uuc" value="${defUuc.toFixed(decimals)}" style="width:100%;"></td>
                            <td><input type="number" step="any" name="pressure_std_up_${newNum}" class="form-control pressure-std-up" value="${defM1.toFixed(decimals)}" style="width:100%;"></td>
                            <td><input type="number" step="any" name="pressure_std_down_${newNum}" class="form-control pressure-std-down" value="${defM2.toFixed(decimals)}" style="width:100%;"></td>
                            <td><input type="text" name="pressure_mean_${newNum}" class="form-control pressure-mean" value="0.000" style="width:100%; background:#f8fafc;" readonly></td>
                            <td><input type="text" name="pressure_error_${newNum}" class="form-control pressure-error" value="0.000" style="width:100%; background:#f8fafc;" readonly></td>
                            <td><input type="text" name="pressure_hysteresis_${newNum}" class="form-control pressure-hysteresis" value="0.000" style="width:100%; background:#f8fafc;" readonly></td>
                            <td><input type="text" name="pressure_unc_${newNum}" class="form-control pressure-uncertainty" value="0.005" style="width:100%; background:#f8fafc;" readonly></td>
                            <td class="text-center align-middle">
                                <button type="button" class="btn btn-danger btn-sm remove-pressure-row" title="Remove this row">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                    $('#pressureTableBody').append(tr);
                    updatePressButtons();
                    calculateAllPressureRows();
                }
            });

            $(document).on('click', '.remove-pressure-row', function() {
                let row = $(this).closest('.pressure-row');
                if (parseInt(row.data('row')) > 1) {
                    row.remove();
                    $('#pressureTableBody .pressure-row').each(function(idx) {
                        let n = idx + 1;
                        $(this).find('td:first-child').text(n);
                        $(this).attr('data-row', n);
                    });
                    updatePressButtons();
                    calculateAllPressureRows();
                }
            });

            $(document).on('input change keyup', '.pressure-uuc, .pressure-std-up, .pressure-std-down', function() {
                calculateAllPressureRows();
            });

            $(document).ready(function() {
                updatePressButtons();
                calculateAllPressureRows();
            });
        })();

        // ============================================
        // REMARKS MANAGEMENT
        // ============================================
        let maxRemarks = 8;
        let currentRemarkCount = 3;

        $('#addRemarkRow').on('click', function() {
            let visibleRows = $('#remarksTableBody .remark-row').length;
            if (visibleRows < maxRemarks) {
                currentRemarkCount++;
                let newNum = currentRemarkCount;
                let tr = `
                    <tr class="remark-row" data-row="${newNum}">
                        <td class="font-weight-bold text-center align-middle">${newNum}</td>
                        <td>
                            <input type="text" name="remark_${newNum}" class="form-control remark-text" placeholder="Enter remark detail..." style="width:100%;">
                        </td>
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-danger btn-sm remove-remark-row" title="Remove this remark">
                                <i class="fas fa-times"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $('#remarksTableBody').append(tr);
                updateRemarkButtons();
            }
        });

        $(document).on('click', '.remove-remark-row', function() {
            $(this).closest('.remark-row').remove();
            $('#remarksTableBody .remark-row').each(function(idx) {
                let n = idx + 1;
                $(this).find('td:first-child').text(n);
                $(this).attr('data-row', n);
                $(this).find('.remark-text').attr('name', `remark_${n}`);
            });
            updateRemarkButtons();
        });

        function updateRemarkButtons() {
            let visibleRows = $('#remarksTableBody .remark-row').length;
            if (visibleRows >= maxRemarks) $('#addRemarkRow').hide();
            else $('#addRemarkRow').show();
        }

        // ============================================
        // NOTES MANAGEMENT (COLLAPSIBLE)
        // ============================================
        function toggleNotesSection() {
            let body = $('#notesSectionBody');
            let isExpanded = body.is(':visible');
            if (isExpanded) {
                body.slideUp(200);
                $('#notesBadgeToggle').html('<i class="fas fa-chevron-down mr-1"></i> <span id="notesToggleText">Click to Expand</span>').removeClass('badge-primary').addClass('badge-secondary');
            } else {
                body.slideDown(200);
                $('#notesBadgeToggle').html('<i class="fas fa-chevron-up mr-1"></i> <span id="notesToggleText">Click to Collapse</span>').removeClass('badge-secondary').addClass('badge-primary');
            }
        }

        let currentNoteCount = 3;
        function addNoteRow() {
            currentNoteCount++;
            let newNum = currentNoteCount;
            let tr = `
                <tr class="note-row" data-row="${newNum}">
                    <td class="font-weight-bold text-center align-middle">${newNum}</td>
                    <td>
                        <input type="text" name="note_${newNum}" class="form-control note-text" placeholder="Enter note detail..." style="width:100%;">
                    </td>
                    <td class="text-center align-middle">
                        <button type="button" class="btn btn-danger btn-sm remove-note-row" onclick="removeNoteRow(this)" title="Remove this note" style="{{ $n == 1 ? 'display:none;' : '' }}">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            `;
            $('#notesTableBody').append(tr);
        }

        function removeNoteRow(btn) {
            $(btn).closest('.note-row').remove();
            $('#notesTableBody .note-row').each(function(idx) {
                let n = idx + 1;
                $(this).find('td:first-child').text(n);
                $(this).attr('data-row', n);
                $(this).find('.note-text').attr('name', `note_${n}`);
            });
        }

        // ============================================
        // CERTIFICATE DATA COLLECTION
        // ============================================
        function getCertificateData() {
            let selectedParameters = [];
            $('.standard-param-checkbox:checked').each(function() {
                let val = $(this).val();
                if (val && selectedParameters.indexOf(val) === -1) {
                    selectedParameters.push(val);
                }
            });

            let isSpeed = selectedParameters.indexOf('speed') !== -1;
            let isTime = selectedParameters.indexOf('time') !== -1;
            let isTemp = selectedParameters.indexOf('temperature') !== -1;
            let isVol = selectedParameters.indexOf('volume') !== -1;
            let isPress = selectedParameters.indexOf('pressure') !== -1;

            // Standard instruments
            let standardInstruments = [];
            $('#weightSetsBody .weight-set-row:visible').each(function() {
                let name = $(this).find('.weight-select option:selected').text();
                let srId = $(this).find('.weight-sr-input').val();
                let traceability = $(this).find('.weight-traceability-input').val();
                let validUpto = $(this).find('.weight-valid-upto-input').val();
                if (name && name !== 'Select Standard Instrument') {
                    standardInstruments.push({
                        name: name.split('(')[0].trim(),
                        sr_id: srId,
                        traceability: traceability,
                        valid_upto: validUpto
                    });
                }
            });

            // Remarks
            let remarks = [];
            $('#remarksTableBody .remark-text').each(function() {
                if ($(this).val().trim()) remarks.push($(this).val().trim());
            });

            // Notes
            let notes = [];
            $('#notesTableBody .note-text').each(function() {
                if ($(this).val().trim()) notes.push($(this).val().trim());
            });

            // Speed data
            let speedData = [];
            if (isSpeed) {
                $('#speedTableBody .speed-row:visible').each(function() {
                    let spec = $(this).find('.speed-specified').val();
                    let r1 = $(this).find('.speed-r1').val();
                    let r2 = $(this).find('.speed-r2').val();
                    let r3 = $(this).find('.speed-r3').val();
                    let trueVal = $(this).find('.speed-true').val();
                    let err = $(this).find('.speed-error').val();
                    let unc = $(this).find('.speed-uncertainty').val();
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

            // Time data
            let timeData = [];
            if (isTime) {
                let timePoints = [];
                $('#timeTableBody .time-point-row').each(function() {
                    let pt = parseInt($(this).data('point'));
                    if (pt && timePoints.indexOf(pt) === -1) timePoints.push(pt);
                });
                timePoints.forEach(function(pt) {
                    let pRows = $(`#timeTableBody .time-point-row.time-point-${pt}`);
                    let label = pRows.first().find('.time-point-label').val() || `Reading ${pt}`;
                    let unc = pRows.first().find('.time-uncertainty').val() || '';
                    pRows.each(function() {
                        let sub = $(this).data('sub');
                        let spec = $(this).find('.time-specified').val();
                        let obs = $(this).find('.time-observed').val();
                        let err = $(this).find('.time-error').val();
                        if (spec || obs) {
                            timeData.push({
                                point: pt,
                                sub: sub,
                                parameter: label,
                                point_label: label,
                                specified: spec,
                                observed: obs,
                                error: err,
                                uncertainty: unc
                            });
                        }
                    });
                });
            }

            // Temperature data
            let temperatureData = [];
            if (isTemp) {
                $('#temperatureTableBody .temperature-row:visible').each(function() {
                    let spec = $(this).find('.temp-specified').val();
                    let r1 = $(this).find('.temp-r1').val();
                    let r2 = $(this).find('.temp-r2').val();
                    let r3 = $(this).find('.temp-r3').val();
                    let trueVal = $(this).find('.temp-true').val();
                    let err = $(this).find('.temp-error').val();
                    let unc = $(this).find('.temp-uncertainty').val();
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

            // Volume data
            let volumeData = [];
            if (isVol) {
                $('#volumeTableBody .volume-row:visible').each(function() {
                    let param = $(this).find('.volume-param').val();
                    let spec = $(this).find('.volume-specified').val();
                    let obs = $(this).find('.volume-observed').val();
                    let err = $(this).find('.volume-error').val();
                    if (param || spec || obs) {
                        volumeData.push({
                            parameter: param,
                            specified: spec,
                            observed: obs,
                            error: err
                        });
                    }
                });
            }

            // Pressure data
            let pressureData = [];
            let pressureUnit = $('#pressure_unit').val() || 'bar';
            if (isPress) {
                $('#pressureTableBody .pressure-row:visible').each(function() {
                    let uuc = $(this).find('.pressure-uuc').val();
                    let stdUp = $(this).find('.pressure-std-up').val();
                    let stdDown = $(this).find('.pressure-std-down').val();
                    let mean = $(this).find('.pressure-mean').val();
                    let err = $(this).find('.pressure-error').val();
                    let hyst = $(this).find('.pressure-hysteresis').val();
                    let unc = $(this).find('.pressure-uncertainty').val();
                    if (uuc !== '' || stdUp !== '' || stdDown !== '') {
                        pressureData.push({
                            uuc: uuc,
                            std_up: stdUp,
                            std_down: stdDown,
                            mean: mean,
                            error: err,
                            hysteresis: hyst,
                            uncertainty: unc
                        });
                    }
                });
            }

            return {
                certificate_number: $('#certificate_number').val() || '',
                company_name: $('#company_id option:selected').text() || '',
                company_address: $('#company_address').val() || '',
                range: $('#range').val() || 'As per Report',
                least_count: $('#least_count').val() || 'As per Report',
                work_instruction_no: $('#work_instruction_no_1').val() || '',
                reference_standard: $('#reference_standard_1 option:selected').data('ref-standard') || '',
                authorized_signatory: $('input[name="authorized_signatory"]').val() || 'Afzal Hussain',
                authorized_designation: $('input[name="authorized_designation"]').val() || 'QM',
                calibrated_by: $('#calibrated_by').val() || 'Md. Tufajjal Miah',
                calibrated_designation: $('#calibrated_designation').val() || 'Sr. Calibration Engineer',
                laboratory_incharge: $('#laboratory_incharge').val() || '',
                selected_parameters: selectedParameters,
                standard_instruments: standardInstruments,
                remarks: remarks,
                notes: notes,
                speed_data: speedData,
                time_data: timeData,
                temperature_data: temperatureData,
                volume_data: volumeData,
                pressure_unit: pressureUnit,
                pressure_data: pressureData
            };
        }

        // ============================================
        // PDF GENERATION & PREVIEW MODAL
        // ============================================
        function generatePDF() {
            let orderId = $('#order_id').val();
            let taskId = $('#task_id').val();
            if (!orderId && !taskId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pending Task Required',
                    text: 'Please search and select a Pending Task before generating the certificate.',
                    confirmButtonColor: '#ea580c'
                });
                return;
            }

            let selectedCount = $('.standard-param-checkbox:checked').length;
            if (selectedCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Parameter Selected',
                    text: 'Please select at least one calibration parameter (Speed, Time, Temperature, Volume, or Pressure) to generate the certificate.',
                    confirmButtonColor: '#ea580c'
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
                confirmButtonColor: '#ea580c',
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

            formData.set('selected_parameters', JSON.stringify(certData.selected_parameters));
            formData.set('standard_instruments', JSON.stringify(certData.standard_instruments));
            formData.set('remarks', JSON.stringify(certData.remarks));
            formData.set('notes', JSON.stringify(certData.notes));
            formData.set('speed_data', JSON.stringify(certData.speed_data));
            formData.set('time_data', JSON.stringify(certData.time_data));
            formData.set('temperature_data', JSON.stringify(certData.temperature_data));
            formData.set('volume_data', JSON.stringify(certData.volume_data));
            formData.set('pressure_unit', certData.pressure_unit || 'bar');
            formData.set('pressure_data', JSON.stringify(certData.pressure_data));

            formData.set('calibrated_by', certData.calibrated_by);
            formData.set('calibrated_designation', certData.calibrated_designation);
            formData.set('authorized_signatory', certData.authorized_signatory);
            formData.set('authorized_designation', certData.authorized_designation);
            formData.set('laboratory_incharge', certData.laboratory_incharge);

            formData.set('include_left_logo', leftLogo);
            formData.set('include_right_logo', rightLogo);
            formData.set('include_header_title', headerTitle !== undefined ? headerTitle : '1');
            formData.set('include_watermark', watermark !== undefined ? watermark : '0');
            formData.set('include_company_address', companyAddress !== undefined ? companyAddress : '1');

            Swal.fire({
                title: '<i class="fas fa-file-pdf" style="color:#ea580c;"></i> Generating PDF Preview...',
                html: '<p>Please wait while we generate your certificate PDF.</p><br><div class="spinner-border text-danger"></div>',
                allowOutsideClick: false,
                showConfirmButton: false
            });

            CertAuditTracker.addEvent('PDF Generation Triggered', `Building PDF for cert #${certData.certificate_number || 'new'}`, 'fa-file-pdf', 'danger', '#f8d7da', 'gen_pdf');

            $.ajax({
                url: '{{ route("pressuretimelength.preview-from-form") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        Swal.close();
                        CertAuditTracker.addEvent('PDF Generated Successfully', `Ready to view & download #${response.cert_number}`, 'fa-check-circle', 'success', '#d4edda', 'pdf_success');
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
        // SAVE TO DATABASE
        // ============================================
        function saveToDatabase() {
            let selectedCount = $('.standard-param-checkbox:checked').length;
            if (selectedCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Parameter Selected',
                    text: 'Please select at least one calibration parameter (Speed, Time, Temperature, Volume, or Pressure) to save the certificate.',
                    confirmButtonColor: '#2563eb'
                });
                return;
            }

            const certData = getCertificateData();
            var formData = new FormData(document.getElementById('certificateForm'));

            formData.set('selected_parameters', JSON.stringify(certData.selected_parameters));
            formData.set('standard_instruments', JSON.stringify(certData.standard_instruments));
            formData.set('remarks', JSON.stringify(certData.remarks));
            formData.set('notes', JSON.stringify(certData.notes));
            formData.set('speed_data', JSON.stringify(certData.speed_data));
            formData.set('time_data', JSON.stringify(certData.time_data));
            formData.set('temperature_data', JSON.stringify(certData.temperature_data));
            formData.set('volume_data', JSON.stringify(certData.volume_data));
            formData.set('pressure_unit', certData.pressure_unit || 'bar');
            formData.set('pressure_data', JSON.stringify(certData.pressure_data));

            formData.set('calibrated_by', certData.calibrated_by);
            formData.set('calibrated_designation', certData.calibrated_designation);
            formData.set('authorized_signatory', certData.authorized_signatory);
            formData.set('authorized_designation', certData.authorized_designation);
            formData.set('laboratory_incharge', certData.laboratory_incharge);

            formData.set('include_left_logo', '1');
            formData.set('include_right_logo', '1');

            Swal.fire({
                title: 'Saving Certificate...',
                html: '<p>Please wait while we save your certificate to the database.</p><br><div class="spinner-border text-primary"></div>',
                allowOutsideClick: false,
                showConfirmButton: false
            });

            $.ajax({
                url: '{{ route("pressuretimelength.preview-from-form") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.close();
                    if (response.success) {
                        CertAuditTracker.addEvent('Saved to Database', `Certificate #${response.certificate_number} saved successfully.`, 'fa-save', 'success', '#d4edda');
                        Swal.fire({
                            icon: 'success',
                            title: 'Saved to Database!',
                            html: `Calibration Certificate <strong>#${response.certificate_number}</strong> has been saved successfully.`,
                            showCancelButton: true,
                            confirmButtonColor: '#2563eb',
                            cancelButtonColor: '#64748b',
                            confirmButtonText: '<i class="fas fa-file-pdf mr-1"></i> View PDF Preview',
                            cancelButtonText: '<i class="fas fa-check mr-1"></i> Done'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                openPreviewModal(response.preview_url, response.download_url, response.certificate_number);
                            }
                        });
                    } else {
                        Swal.fire('Save Failed', response.message || 'Unknown error occurred.', 'error');
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    let msg = 'Server error occurred while saving certificate.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire('Error', msg, 'error');
                }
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
        });

        window.saveToDatabase = saveToDatabase;
        window.generatePDF = generatePDF;
        window.closePDFPreviewModal = closePDFPreviewModal;
        window.toggleNotesSection = toggleNotesSection;
        window.addNoteRow = addNoteRow;
        window.removeNoteRow = removeNoteRow;
    </script>
@endsection
