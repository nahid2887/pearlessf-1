{{-- resources/views/certificates/caliper/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Digital Caliper Calibration')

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
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            color: white;
            padding: 12px 20px;
            font-weight: 600;
            font-size: 16px;
        }
        .signatures-header {
            background: linear-gradient(135deg, #0f172a, #1e3a8a) !important;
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
        .standard-details-table th,
        .standard-details-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
            vertical-align: middle;
            font-size: 12px;
        }
        .standard-details-table th {
            font-weight: 700;
            background: #f8f9fa;
        }
        .range-pill-btn {
            border: 2px solid #2563eb;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            padding: 6px 16px;
            transition: all 0.2s;
            cursor: pointer;
            background: #fff;
            color: #2563eb;
            text-decoration: none;
            display: inline-block;
        }
        .range-pill-btn.active, .range-pill-btn:hover {
            background: #2563eb;
            color: #fff;
            text-decoration: none;
        }
        .calc-summary-card {
            background: #eff6ff;
            border: 1.5px solid #bfdbfe;
            border-radius: 8px;
            padding: 15px;
        }
    </style>

    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title font-weight-bold" style="color: #1e40af;">
                        <i class="fas fa-certificate mr-1"></i> Digital Caliper Calibration
                    </h1>
                    <div class="btn-group mt-2 mt-sm-0" role="group">
                        <button type="button" class="btn btn-danger font-weight-bold shadow-sm" onclick="generatePDF()">
                            <i class="fas fa-file-pdf mr-1"></i> Generate PDF
                        </button>
                        <a href="{{ route('certificates.index') }}" class="btn btn-secondary font-weight-bold shadow-sm ml-2">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Certificates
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
                        <!-- 0. QUICK RANGE PRESET PILLS                  -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-ruler-combined mr-1"></i> Digital Caliper Range Presets</span>
                                <span class="badge badge-light text-dark font-weight-bold px-3 py-1" id="activeRangeBadge">Active Range: {{ $selectedMinRange ?? 0 }} to {{ $selectedMaxRange ?? 100 }} mm (Max Limit: {{ $selectedMaxRange ?? 100 }}mm)</span>
                            </div>
                            <div class="card-body bg-light py-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div>
                                        <label class="font-weight-bold text-dark mb-0 mr-3">Preset Ranges:</label>
                                        <div class="btn-group mt-1 mt-sm-0" role="group">
                                            <button type="button" class="range-pill-btn preset-btn {{ ($selectedMaxRange ?? 100) == 100 && ($selectedMinRange ?? 0) == 0 ? 'active' : '' }} mr-2" data-min="0" data-max="100" data-limit="100">
                                                0 - 100mm
                                            </button>
                                            <button type="button" class="range-pill-btn preset-btn {{ ($selectedMaxRange ?? 100) == 150 ? 'active' : '' }} mr-2" data-min="0" data-max="150" data-limit="150">
                                                0 - 150mm
                                            </button>
                                            <button type="button" class="range-pill-btn preset-btn {{ ($selectedMaxRange ?? 100) == 200 ? 'active' : '' }} mr-2" data-min="0" data-max="200" data-limit="200">
                                                0 - 200mm
                                            </button>
                                            <button type="button" class="range-pill-btn preset-btn {{ ($selectedMaxRange ?? 100) == 300 ? 'active' : '' }}" data-min="0" data-max="300" data-limit="300">
                                                0 - 300mm
                                            </button>
                                        </div>
                                    </div>
                                    <input type="hidden" name="range_max" id="range_max" value="{{ $selectedMaxRange ?? 100 }}">
                                    <input type="hidden" id="category_limit" value="{{ $selectedMaxRange ?? 100 }}">
                                </div>
                            </div>
                        </div>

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
                                            <input type="text" name="certificate_number" id="certificate_number" class="form-control font-weight-bold font-monospace" style="background:#f8fafc;" readonly placeholder="PCSL-YYMMDD-XXXXX-YYYY" value="PCSL-{{ date('ymd') }}-{{ rand(100,999) }}-01">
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
                                            <input type="text" name="receipt_no" id="receipt_no" class="form-control font-weight-bold" style="background:#f8fafc;" readonly placeholder="PCSL-YYMMDD-XXXXX" value="PCSL-{{ date('ymd') }}-{{ rand(100,999) }}">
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
                                            <label class="required">Company Name</label>
                                            <select name="company_id" id="company_id" class="form-control select2" data-placeholder="Search or select company..." required>
                                                <option value=""></option>
                                                @foreach($companies ?? [] as $company)
                                                    <option value="{{ $company->id }}"
                                                            data-address="{{ $company->full_address ?? ($company->address ?? '') }}"
                                                            {{ $company->name == 'Pacific Jeans Ltd.' ? 'selected' : '' }}>
                                                        {{ $company->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Address</label>
                                            <input type="text" name="company_address" id="company_address" class="form-control" value="Plot # 14-19, Sector # 05, CEPZ, Chattogram." placeholder="Company Address will auto-fill">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Date of Receipt</label>
                                                    <input type="date" name="receipt_date" id="receipt_date" class="form-control" value="{{ date('Y-m-d', strtotime('-2 days')) }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Calibrated at</label>
                                                    <select name="calibrated_at" id="calibrated_at" class="form-control">
                                                        <option value="Inhouse" selected>Inhouse</option>
                                                        <option value="Onsite">Onsite</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" id="challanFields">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Challan No.</label>
                                                    <input type="text" name="challan_no" id="challan_no" class="form-control" value="PCSL/CH/607">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Challan Date</label>
                                                    <input type="date" name="challan_date" id="challan_date" class="form-control" value="{{ date('Y-m-d', strtotime('-3 days')) }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Cond. On Receipt</label>
                                                    <select name="condition_on_receipt" class="form-control">
                                                        <option value="Satisfactory" selected>Satisfactory</option>
                                                        <option value="Good">Good</option>
                                                        <option value="Damaged">Damaged</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Location</label>
                                                    <input type="text" name="location" class="form-control" value="Inhouse-Lab" placeholder="Test Location">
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
                                            <input type="text" name="equipment_name" id="equipment_name" class="form-control font-weight-bold" value="Digimatic Caliper" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Make</label>
                                            <input type="text" name="make" class="form-control" value="TOYO">
                                        </div>
                                    </div>
                                </div>

                                <!-- Range Selection: Min Range & Max Range -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Min Range &amp; Max Range</label>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">Min</span></div>
                                                    <input type="number" step="any" name="min_range" id="min_range" class="form-control font-weight-bold text-center" value="{{ $selectedMinRange ?? 0 }}" placeholder="0">
                                                    <div class="input-group-append"><span class="input-group-text">mm</span></div>
                                                </div>
                                                <span class="font-weight-bold text-muted mx-2">to</span>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text font-weight-bold">Max</span></div>
                                                    <input type="number" step="any" name="max_range" id="max_range" class="form-control font-weight-bold text-center" value="{{ $selectedMaxRange ?? 100 }}" placeholder="100">
                                                    <div class="input-group-append"><span class="input-group-text">mm</span></div>
                                                </div>
                                            </div>
                                            <input type="hidden" name="range" id="range" value="{{ $selectedMinRange ?? 0 }} to {{ $selectedMaxRange ?? 100 }} mm">
                                            <small class="text-muted"><i class="fas fa-bolt text-warning mr-1"></i> Calibration Results table automatically adapts to Min/Max range.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Model No</label>
                                            <input type="text" name="model_no" id="model_no" class="form-control" value="CD-10AX">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Least Count</label>
                                            <div class="input-group">
                                                <input type="number" step="0.001" name="least_count" id="least_count" class="form-control font-weight-bold" value="0.01">
                                                <div class="input-group-append">
                                                    <span class="input-group-text font-weight-bold">mm</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Serial No</label>
                                            <input type="text" name="serial_no" class="form-control" value="--">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Identification No</label>
                                            <input type="text" name="identification_no" class="form-control font-weight-bold" value="PJL/QAD/DC-02">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Accuracy</label>
                                            <input type="text" name="accuracy" class="form-control" value="±0.02 mm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 4. DETAILS OF STANDARD USED (FROM DB)        -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-balance-scale mr-1"></i> Details of Standard Used (From Database)</span>
                                <small class="text-white opacity-75">3 Standard rows default + Add New Option</small>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0 standard-details-table" id="standardsTable">
                                        <thead class="thead-light">
                                        <tr>
                                            <th style="width: 5%;">#</th>
                                            <th style="width: 28%;">Master Standard Name</th>
                                            <th style="width: 25%;">SR. No / ID. No</th>
                                            <th style="width: 15%;">Valid Upto</th>
                                            <th style="width: 22%;">Traceable To</th>
                                            <th style="width: 5%;">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody id="standardsBody">
                                        @php
                                            $defaultSelectedNames = [
                                                1 => 'Slip gauge Set',
                                                2 => 'Slip Gauge Accessories',
                                                3 => 'Optical Parallel Set',
                                            ];
                                            $defaultSelectedSrs = [
                                                1 => '4317 / PCSL_DM_17',
                                                2 => '885 / PCSL_DM_02',
                                                3 => 'PCSL_DM_11',
                                            ];
                                        @endphp
                                        @for($i = 1; $i <= 3; $i++)
                                            @php
                                                $defName = $defaultSelectedNames[$i] ?? '';
                                                $defSr = $defaultSelectedSrs[$i] ?? '';
                                                $defStd = $caliperStandards->firstWhere('sr_id_no', $defSr) 
                                                    ?: $caliperStandards->firstWhere('name', $defName);
                                            @endphp
                                            <tr class="std-row" data-row="{{ $i }}">
                                                <td class="font-weight-bold text-center std-row-num">{{ $i }}</td>
                                                <td>
                                                    <select name="std_name_{{ $i }}" class="form-control form-control-sm std-name-select font-weight-bold">
                                                        <option value="">-- Select Master Standard --</option>
                                                        @foreach($masterStandardNames as $name)
                                                            <option value="{{ $name }}" {{ ($defStd && $defStd->name == $name) || $defName == $name ? 'selected' : '' }}>
                                                                {{ $name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="std_sr_{{ $i }}" class="form-control form-control-sm std-sr-select">
                                                        <option value="">-- Select SR / ID No --</option>
                                                        @foreach($caliperStandards as $std)
                                                            @if(!$defName || $std->name == $defName)
                                                                <option value="{{ $std->sr_id_no }}"
                                                                        data-name="{{ $std->name }}"
                                                                        data-valid="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                                        data-trace="{{ $std->traceability }}"
                                                                        data-unc="{{ $std->expanded_uncertainty ?: 0.57 }}"
                                                                        data-acc="{{ $std->accuracy ?: 0.09 }}"
                                                                        data-res="{{ $std->resolution ?: 0.01 }}"
                                                                        data-points="{{ json_encode($std->testData) }}"
                                                                        {{ ($defStd && $defStd->sr_id_no == $std->sr_id_no) || $defSr == $std->sr_id_no ? 'selected' : '' }}>
                                                                    {{ $std->sr_id_no }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="date" name="std_valid_{{ $i }}" class="form-control form-control-sm std-valid-input" value="{{ $defStd && $defStd->valid_upto ? $defStd->valid_upto->format('Y-m-d') : ($i == 2 ? '2026-10-22' : '2026-10-17') }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="std_trace_{{ $i }}" class="form-control form-control-sm std-trace-input" value="{{ $defStd->traceability ?? 'TransCal Technologies LLP,Bengaluru' }}">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-outline-danger btn-xs remove-std-row" title="Remove standard row" {{ $i <= 3 ? 'disabled' : '' }}>
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endfor
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer bg-light d-flex justify-content-between align-items-center py-2">
                                <button type="button" class="btn btn-sm btn-outline-success font-weight-bold" id="addStandardRowBtn">
                                    <i class="fas fa-plus mr-1"></i> Add Standard Row
                                </button>
                                <span class="text-muted small"><i class="fas fa-info-circle text-info mr-1"></i> Minimum 3 standards active by default. You can add extra standards as needed.</span>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 5. STANDARDS & ENVIRONMENTAL CONDITIONS      -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header">
                                <i class="fas fa-clipboard-check mr-1"></i> Standards &amp; Environmental Conditions
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Ref. Standard No. (From Database)</label>
                                            <select name="reference_standard" id="reference_standard" class="form-control select2" data-placeholder="Select Reference Standard...">
                                                <option value=""></option>
                                                @foreach($references ?? [] as $ref)
                                                    <option value="{{ $ref->reference_standard }}"
                                                            data-work-instruction="{{ $ref->work_instruction_number }}"
                                                            {{ $ref->reference_standard == 'IS:3651-P1 & P2' ? 'selected' : '' }}>
                                                        {{ $ref->reference_standard }} (WI: {{ $ref->work_instruction_number }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Work Instruction No</label>
                                            <input type="text" name="work_instruction_no" id="work_instruction_no" class="form-control font-weight-bold" value="DM-01" placeholder="Auto-populated from Reference Standard" readonly style="background:#f8fafc;">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Ambient Temperature</label>
                                            <input type="text" name="ambient_temperature" id="ambient_temperature" class="form-control" value="20.4°C">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Relative Humidity</label>
                                            <input type="text" name="ambient_humidity" id="ambient_humidity" class="form-control" value="50.7 %RH">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 6. CALIBRATION RESULTS: PART 1 VISUAL CHECKS -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header">
                                <i class="fas fa-check-double mr-1"></i> Calibration Results (Part 1: Functional Checks) &nbsp;<span style="font-size: 13px; font-weight: normal; opacity: 0.9;">All readings in mm</span>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0 result-table">
                                        <thead class="thead-light">
                                        <tr>
                                            <th style="width: 10%;">Sr.No.</th>
                                            <th style="width: 55%; text-align: left;">Parameter / Functional Test</th>
                                            <th style="width: 35%;">Observed Value (mm)</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="font-weight-bold">1</td>
                                            <td class="text-left font-weight-600">Zero Error</td>
                                            <td>
                                                <input type="number" step="0.001" name="visual_zero_error" class="form-control form-control-sm text-center font-weight-bold" value="0.00">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">2</td>
                                            <td class="text-left font-weight-600">Parallelism of External Jaw</td>
                                            <td>
                                                <input type="number" step="0.001" name="visual_parallelism_ext" class="form-control form-control-sm text-center font-weight-bold" value="0.00">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">3</td>
                                            <td class="text-left font-weight-600">Parallelism of Internal Jaw</td>
                                            <td>
                                                <input type="number" step="0.001" name="visual_parallelism_int" class="form-control form-control-sm text-center font-weight-bold" value="0.00">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">4</td>
                                            <td class="text-left font-weight-600">Zero Error of Depth Measurement</td>
                                            <td>
                                                <input type="number" step="0.001" name="visual_depth_zero_error" class="form-control form-control-sm text-center font-weight-bold" value="0.00">
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 7. CALIBRATION RESULTS: PART 2 READINGS      -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex align-items-center">
                                    <span><i class="fas fa-table mr-1"></i> Calibration Results (Part 2: External &amp; Internal Jaws)</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <label class="mb-0 mr-2 text-white font-weight-bold" style="font-size: 12.5px;">No. of Test Rows:</label>
                                    <select id="numberOfPointsSelect" class="form-control form-control-sm font-weight-bold text-dark" style="width: auto; min-width: 140px; border-radius: 6px;">
                                        <option value="5">5 Test Points</option>
                                        <option value="6">6 Test Points</option>
                                        <option value="7">7 Test Points</option>
                                        <option value="8">8 Test Points</option>
                                        <option value="9" selected>9 Points (Default)</option>
                                        <option value="10">10 Test Points</option>
                                        <option value="11">11 Test Points</option>
                                        <option value="12">12 Test Points</option>
                                        <option value="13">13 Test Points</option>
                                        <option value="15">15 Test Points</option>
                                    </select>
                                    <span class="badge badge-light text-primary font-weight-bold ml-2">Live ISO/GUM Calculation</span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped mb-0 result-table" id="caliperPointsTable">
                                        <thead class="thead-light">
                                        <tr>
                                            <th rowspan="2" style="width: 4%;">#</th>
                                            <th rowspan="2" style="width: 12%;">Nominal (mm)</th>
                                            <th rowspan="2" style="width: 14%;" class="bg-light">Std. Reading (mm)</th>
                                            <th colspan="4" class="text-center bg-primary text-white" style="border-right: 2px solid #cbd5e1;">U.U.C. Readings Ext. Jaw (mm)</th>
                                            <th colspan="4" class="text-center bg-info text-white">U.U.C. Readings Int. Jaw (mm)</th>
                                            <th rowspan="2" style="width: 5%;">Action</th>
                                        </tr>
                                        <tr>
                                            <th style="width: 8%;">R1</th>
                                            <th style="width: 8%;">R2</th>
                                            <th style="width: 8%;">R3</th>
                                            <th style="width: 10%; border-right: 2px solid #cbd5e1;" class="bg-light font-weight-bold">Error (mm)</th>
                                            <th style="width: 8%;">R1</th>
                                            <th style="width: 8%;">R2</th>
                                            <th style="width: 8%;">R3</th>
                                            <th style="width: 10%;" class="bg-light font-weight-bold">Error (mm)</th>
                                        </tr>
                                        </thead>
                                        <tbody id="caliperPointsBody">
                                        @foreach($defaultPoints as $pIdx => $pt)
                                            @php $p = $pIdx + 1; @endphp
                                            <tr class="caliper-point-row" data-row="{{ $p }}">
                                                <td class="font-weight-bold text-muted row-number">{{ $p }}</td>
                                                <td>
                                                    <input type="number" step="any" class="form-control form-control-sm text-center pt-nominal font-weight-bold" value="{{ $pt['nominal'] }}" style="width:100%;">
                                                </td>
                                                <td>
                                                    <input type="number" step="any" class="form-control form-control-sm text-center pt-std font-monospace text-primary font-weight-bold" value="{{ number_format($pt['std'], 5, '.', '') }}" style="width:100%;">
                                                </td>
                                                <!-- Ext Jaw -->
                                                <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r1-ext" value="{{ $pt['r1_ext'] }}"></td>
                                                <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r2-ext" value="{{ $pt['r2_ext'] }}"></td>
                                                <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r3-ext" value="{{ $pt['r3_ext'] }}"></td>
                                                <td style="border-right: 2px solid #cbd5e1;">
                                                    <input type="text" class="form-control form-control-sm text-center pt-error-ext font-weight-bold bg-light" readonly value="0.00000">
                                                </td>
                                                <!-- Int Jaw -->
                                                <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r1-int" value="{{ $pt['r1_int'] }}"></td>
                                                <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r2-int" value="{{ $pt['r2_int'] }}"></td>
                                                <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r3-int" value="{{ $pt['r3_int'] }}"></td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm text-center pt-error-int font-weight-bold bg-light" readonly value="0.00000">
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm remove-caliper-row" title="Remove row">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer bg-light d-flex justify-content-between align-items-center py-2">
                                <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" id="addCaliperPointBtn">
                                    <i class="fas fa-plus mr-1"></i> Add Custom Test Point
                                </button>
                                <span class="text-muted small"><i class="fas fa-info-circle text-info mr-1"></i> Error = Average(R1, R2, R3) - Standard Reading</span>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 8. CALCULATION SUMMARY & UNCERTAINTY         -->
                        <!-- ============================================ -->
                        <div class="calc-summary-card mb-4 shadow-sm">
                            <h5 class="font-weight-bold text-dark mb-3">
                                <i class="fas fa-chart-line text-danger mr-1"></i> Deviation Summary &amp; Uncertainty of Measurement
                            </h5>
                            <div class="row text-center">
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <div class="bg-white p-3 rounded border">
                                        <div class="text-muted small font-weight-bold">Max Deviation (Ext. Jaw)</div>
                                        <div class="h4 font-weight-bold text-primary mb-0 mt-1" id="displayMaxDevExt">0.00061 mm</div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <div class="bg-white p-3 rounded border">
                                        <div class="text-muted small font-weight-bold">Max Deviation (Int. Jaw)</div>
                                        <div class="h4 font-weight-bold text-info mb-0 mt-1" id="displayMaxDevInt">0.00061 mm</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="bg-white p-3 rounded border" style="border: 2px solid #2563eb !important;">
                                        <div class="text-muted small font-weight-bold">Expanded Uncertainty (±)</div>
                                        <div class="h4 font-weight-bold text-success mb-0 mt-1" id="displayUncertainty">± 5.92 µm</div>
                                        <small class="text-muted">(at 95.45% C.L., k=2)</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- ============================================ -->
                        <!-- 9. REMARKS                                   -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-comment-alt mr-1"></i> 9. Remarks</span>
                                <button type="button" class="btn btn-xs btn-light text-primary font-weight-bold" id="addRemarkBtn">
                                    <i class="fas fa-plus mr-1"></i> Add Remark
                                </button>
                            </div>
                            <div class="card-body">
                                <label class="font-weight-bold text-dark mb-2">Standard Remarks (Printed on Certificate Page 1):</label>
                                <div id="remarksContainer">
                                    <div class="input-group mb-2 remark-item">
                                        <div class="input-group-prepend"><span class="input-group-text">1</span></div>
                                        <input type="text" name="remarks[]" class="form-control" value="Reported readings are average of 3 readings.">
                                        <div class="input-group-append"><button type="button" class="btn btn-outline-danger remove-remark-btn"><i class="fas fa-times"></i></button></div>
                                    </div>
                                    <div class="input-group mb-2 remark-item">
                                        <div class="input-group-prepend"><span class="input-group-text">2</span></div>
                                        <input type="text" name="remarks[]" class="form-control" value="The reported Expanded Uncertainty is calculated at 95.45 % C.L with coverage factor k=2.">
                                        <div class="input-group-append"><button type="button" class="btn btn-outline-danger remove-remark-btn"><i class="fas fa-times"></i></button></div>
                                    </div>
                                    <div class="input-group mb-2 remark-item">
                                        <div class="input-group-prepend"><span class="input-group-text">3</span></div>
                                        <input type="text" name="remarks[]" class="form-control" value="Certificate Valid date given based on Customer Request.">
                                        <div class="input-group-append"><button type="button" class="btn btn-outline-danger remove-remark-btn"><i class="fas fa-times"></i></button></div>
                                    </div>
                                    <div class="input-group mb-2 remark-item">
                                        <div class="input-group-prepend"><span class="input-group-text">4</span></div>
                                        <input type="text" name="remarks[]" class="form-control" value="The results relate only to the items calibrated. UUC = Unit Under Calibration.">
                                        <div class="input-group-append"><button type="button" class="btn btn-outline-danger remove-remark-btn"><i class="fas fa-times"></i></button></div>
                                    </div>
                                    <div class="input-group mb-2 remark-item">
                                        <div class="input-group-prepend"><span class="input-group-text">5</span></div>
                                        <input type="text" name="remarks[]" class="form-control" value="The certificate is issued subject to conditions stated overleaf.">
                                        <div class="input-group-append"><button type="button" class="btn btn-outline-danger remove-remark-btn"><i class="fas fa-times"></i></button></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 10. NOTES                                    -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-sticky-note mr-1"></i> 10. Notes</span>
                                <button type="button" class="btn btn-xs btn-light text-primary font-weight-bold" id="addNoteBtn">
                                    <i class="fas fa-plus mr-1"></i> Add Note
                                </button>
                            </div>
                            <div class="card-body">
                                <label class="font-weight-bold text-dark mb-2">Additional Technical / Client Notes:</label>
                                <div id="notesContainer">
                                    <div class="input-group mb-2 note-item">
                                        <div class="input-group-prepend"><span class="input-group-text">1</span></div>
                                        <input type="text" name="notes[]" class="form-control" value="Re-calibration due date is recommended based on standard usage.">
                                        <div class="input-group-append"><button type="button" class="btn btn-outline-danger remove-note-btn"><i class="fas fa-times"></i></button></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 11. SIGNATURES & AUTHORIZATION               -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header signatures-header">
                                <i class="fas fa-file-signature mr-1"></i> 11. Signatures &amp; Authorization
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Calibrated By</label>
                                            <select name="calibrated_by" id="calibrated_by" class="form-control select2" required>
                                                <option value="Md. Tufajjal Miah" data-desig="Sr. Calibration Engineer" selected>Md. Tufajjal Miah</option>
                                                <option value="Md Maphi" data-desig="Calibration Engineer">Md Maphi</option>
                                                <option value="Md. Al-Amin" data-desig="Calibration Engineer">Md. Al-Amin</option>
                                                <option value="Afzal Hussain" data-desig="Quality Manager">Afzal Hussain</option>
                                                <option value="Salekin Rifat" data-desig="Technical Manager">Salekin Rifat</option>
                                                <option value="Tasmina Mohsin" data-desig="Sr. Calibration Engineer">Tasmina Mohsin</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Authorized Signatory</label>
                                            <input type="text" name="authorized_signatory" id="authorized_signatory" class="form-control font-weight-bold" value="Afzal Hussain" required>
                                            <input type="hidden" name="authorized_designation" id="authorized_designation" value="QM">
                                            <small class="text-muted">Designation: QM</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Calibrated Designation</label>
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

                                <div class="form-group mb-0 mt-3 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap">
                                    <div class="custom-control custom-checkbox mr-3">
                                        <input type="checkbox" class="custom-control-input" id="include_left_logo" name="include_left_logo" value="1" checked>
                                        <label class="custom-control-label" for="include_left_logo">Include PCSL Header Logo</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="include_right_logo" name="include_right_logo" value="1" checked>
                                        <label class="custom-control-label" for="include_right_logo">Include Accreditation Logo</label>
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
                                    <i class="fas fa-info-circle text-info mr-1"></i> Dynamic Range &amp; Standards Info
                                </h6>
                                <div class="p-2 bg-white border rounded mb-2 text-center">
                                    <code class="font-weight-bold text-primary" style="font-size: 12px;">PCSL-YYMMDD-XXXXX-YYYY</code>
                                </div>
                                <ul class="list-unstyled mb-0 text-muted" style="font-size: 11px; line-height: 1.5;">
                                    <li>&bull; <strong>Range:</strong> <span id="infoRangeText">0 to 100 mm</span></li>
                                    <li>&bull; <strong>Standard Masters:</strong> 3 default + dynamic add/remove rows.</li>
                                    <li>&bull; <strong>Live Uncertainty:</strong> Auto calculated based on active max range.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PDF Preview Modal Overlay Container -->
    <div id="pdfModalContainer"></div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Database Caliper Standards Master Store
        const CaliperDBStandards = @json($caliperStandards);
        const AllCaliperPoints = @json(\App\Services\CaliperCalculationService::ALL_CALIPER_POINTS);
        const MasterNamesList = @json($masterStandardNames);

        // Active Master Standard Uncertainty Parameters
        let activeMasterUnc = 0.57; // Default E1 µm
        let activeMasterAcc = 0.09; // Default E2 µm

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

        // Active Caliper Category Limit (100, 150, 200, 300 mm)
        let currentCategoryLimit = parseFloat($('#category_limit').val()) || 100.0;

        // Generate / Regenerate Calibration Points according to Min & Max Range and Row Count
        function rebuildPointsTableForRange(minRange, maxRange, targetCount) {
            minRange = parseFloat(minRange) || 0.0;
            maxRange = parseFloat(maxRange) || currentCategoryLimit;
            if (!targetCount) {
                targetCount = parseInt($('#numberOfPointsSelect').val()) || 9;
            }

            // Enforce category limit
            if (maxRange > currentCategoryLimit) {
                maxRange = currentCategoryLimit;
                $('#max_range').val(maxRange);
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'warning',
                    title: `Max Range cannot exceed ${currentCategoryLimit} mm for this caliper!`,
                    showConfirmButton: false,
                    timer: 2500
                });
            }

            if (minRange < 0) {
                minRange = 0;
                $('#min_range').val(0);
            }

            if (maxRange <= minRange) {
                if (minRange >= currentCategoryLimit) {
                    minRange = Math.max(0, currentCategoryLimit - 10);
                    $('#min_range').val(minRange);
                }
                maxRange = Math.min(currentCategoryLimit, minRange + 10.0);
                $('#max_range').val(maxRange);
            }

            // Filter points pool within [minRange, maxRange]
            let pool = [];
            AllCaliperPoints.forEach(p => {
                if (p.nominal >= minRange && p.nominal <= maxRange) {
                    pool.push(Object.assign({}, p));
                }
            });

            // Ensure max point exists in pool
            let hasMax = pool.some(p => Math.abs(p.nominal - maxRange) < 0.001);
            if (!hasMax && maxRange > minRange) {
                pool.push({
                    nominal: maxRange,
                    std: maxRange,
                    r1_ext: maxRange, r2_ext: maxRange, r3_ext: maxRange,
                    r1_int: maxRange, r2_int: maxRange, r3_int: maxRange
                });
            }

            // Select exact targetCount points
            let pts = [];
            let totalAvailable = pool.length;
            if (totalAvailable <= targetCount) {
                pts = pool;
            } else {
                let step = (totalAvailable - 1) / (targetCount - 1);
                for (let i = 0; i < targetCount; i++) {
                    let idx = Math.round(i * step);
                    if (idx >= totalAvailable) idx = totalAvailable - 1;
                    if (!pts.length || pts[pts.length - 1].nominal !== pool[idx].nominal) {
                        pts.push(Object.assign({}, pool[idx]));
                    }
                }
                // Ensure exact last element is the max point
                if (pts.length > 0) {
                    pts[pts.length - 1] = Object.assign({}, pool[totalAvailable - 1]);
                }
            }

            // Render Rows
            let tbody = $('#caliperPointsBody');
            tbody.empty();

            pts.forEach((pt, idx) => {
                let rowNum = idx + 1;
                let rowHtml = `
                    <tr class="caliper-point-row" data-row="${rowNum}">
                        <td class="font-weight-bold text-muted row-number">${rowNum}</td>
                        <td>
                            <input type="number" step="any" class="form-control form-control-sm text-center pt-nominal font-weight-bold" value="${pt.nominal}" style="width:100%;">
                        </td>
                        <td>
                            <input type="number" step="any" class="form-control form-control-sm text-center pt-std font-monospace text-primary font-weight-bold" value="${parseFloat(pt.std).toFixed(5)}" style="width:100%;">
                        </td>
                        <!-- Ext Jaw -->
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r1-ext" value="${pt.nominal}"></td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r2-ext" value="${pt.nominal}"></td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r3-ext" value="${pt.nominal}"></td>
                        <td style="border-right: 2px solid #cbd5e1;">
                            <input type="text" class="form-control form-control-sm text-center pt-error-ext font-weight-bold bg-light" readonly value="0.00000">
                        </td>
                        <!-- Int Jaw -->
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r1-int" value="${pt.nominal}"></td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r2-int" value="${pt.nominal}"></td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r3-int" value="${pt.nominal}"></td>
                        <td>
                            <input type="text" class="form-control form-control-sm text-center pt-error-int font-weight-bold bg-light" readonly value="0.00000">
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm remove-caliper-row" title="Remove row">
                                <i class="fas fa-times"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.append(rowHtml);
            });

            // Update range text everywhere
            let rangeFormatted = `${minRange} to ${maxRange} mm`;
            $('#range').val(rangeFormatted);
            $('#range_max').val(maxRange);
            $('#activeRangeBadge').text(`Active Range: ${rangeFormatted} (Max Limit: ${currentCategoryLimit}mm)`);
            $('#infoRangeText').text(rangeFormatted);

            // Update model number placeholder if standard
            if (currentCategoryLimit === 100) $('#model_no').val('CD-10AX');
            else if (currentCategoryLimit === 150) $('#model_no').val('CD-15AX');
            else if (currentCategoryLimit === 200) $('#model_no').val('CD-20AX');
            else if (currentCategoryLimit === 300) $('#model_no').val('CD-30AX');

            // Apply active master standard custom test points if available
            applyActiveStandardSlipDeviations();

            // Run calculations
            calculateCaliperData();
        }

        function applyActiveStandardSlipDeviations() {
            let primaryStdSel = $('#standardsBody tr:first-child .std-sr-select option:selected');
            let pts = primaryStdSel.data('points');
            if (pts && Array.isArray(pts) && pts.length > 0) {
                pts.forEach(pt => {
                    let matchRow = $('#caliperPointsBody .caliper-point-row').filter(function() {
                        return Math.abs(parseFloat($(this).find('.pt-nominal').val()) - parseFloat(pt.nominal_size)) < 0.001;
                    });
                    if (matchRow.length) {
                        matchRow.find('.pt-std').val(parseFloat(pt.standard_value).toFixed(5));
                    }
                });
            }
        }

        // Live Caliper Calculation Engine
        function calculateCaliperData() {
            let minRange = parseFloat($('#min_range').val()) || 0.0;
            let rangeMm = parseFloat($('#max_range').val()) || currentCategoryLimit;
            let leastCountMm = parseFloat($('#least_count').val()) || 0.01;
            let lc_um = leastCountMm * 1000.0;

            let maxDevExt = 0.0;
            let maxDevInt = 0.0;
            let lastRowReadings = [];

            $('#caliperPointsBody .caliper-point-row').each(function() {
                let row = $(this);
                let std = parseFloat(row.find('.pt-std').val()) || 0.0;

                // Ext Jaw
                let r1_e = parseFloat(row.find('.pt-r1-ext').val());
                let r2_e = parseFloat(row.find('.pt-r2-ext').val());
                let r3_e = parseFloat(row.find('.pt-r3-ext').val());

                let extArr = [r1_e, r2_e, r3_e].filter(v => !isNaN(v));
                let meanExt = extArr.length ? (extArr.reduce((a, b) => a + b, 0) / extArr.length) : null;
                let errExt = meanExt !== null ? (meanExt - std) : 0.0;
                row.find('.pt-error-ext').val(meanExt !== null ? (errExt >= 0 ? '+' : '') + errExt.toFixed(5) : '0.00000');

                if (meanExt !== null && Math.abs(errExt) > maxDevExt) {
                    maxDevExt = Math.abs(errExt);
                }

                // Int Jaw
                let r1_i = parseFloat(row.find('.pt-r1-int').val());
                let r2_i = parseFloat(row.find('.pt-r2-int').val());
                let r3_i = parseFloat(row.find('.pt-r3-int').val());

                let intArr = [r1_i, r2_i, r3_i].filter(v => !isNaN(v));
                let meanInt = intArr.length ? (intArr.reduce((a, b) => a + b, 0) / intArr.length) : null;
                let errInt = meanInt !== null ? (meanInt - std) : 0.0;
                row.find('.pt-error-int').val(meanInt !== null ? (errInt >= 0 ? '+' : '') + errInt.toFixed(5) : '0.00000');

                if (meanInt !== null && Math.abs(errInt) > maxDevInt) {
                    maxDevInt = Math.abs(errInt);
                }

                lastRowReadings = extArr.length ? extArr : [rangeMm, rangeMm, rangeMm];
            });

            // Update UI Max Devs
            $('#displayMaxDevExt').text(maxDevExt.toFixed(5) + ' mm');
            $('#displayMaxDevInt').text(maxDevInt.toFixed(5) + ' mm');

            // GUM / BAB Uncertainty Budget
            let L_mtr = rangeMm / 1000.0;
            let masterUnc = activeMasterUnc || 0.57; // µm
            let masterAcc = activeMasterAcc || 0.09; // µm
            let alphaUuc = 11.5;
            let alphaStd = 11.5;
            let alpha_diff = 0.2 * alphaUuc; // 2.3
            let alpha_avg = 11.5;
            let tempLimit = 1.0;
            let tempDeviceUnc = 0.18;

            // Type A
            let UA = 0.0;
            if (lastRowReadings.length >= 2) {
                let n = lastRowReadings.length;
                let mean = lastRowReadings.reduce((a, b) => a + b, 0) / n;
                let sumSq = lastRowReadings.reduce((a, b) => a + Math.pow(b - mean, 2), 0);
                let stdev_s = Math.sqrt(sumSq / (n - 1));
                let stdev_mean = stdev_s / Math.sqrt(n);
                UA = stdev_mean * 1000.0; // in µm
            }

            // Type B
            let u1 = masterUnc / 2.0;
            let u2 = masterAcc / Math.sqrt(3.0);
            let u3 = (lc_um / 2.0) / Math.sqrt(3.0);
            let u4 = (0.2 * tempLimit * alpha_avg * L_mtr) / Math.sqrt(3.0);
            let u5 = (alpha_diff * tempLimit * L_mtr) / Math.sqrt(3.0);
            let u6 = (tempDeviceUnc * alpha_diff * L_mtr) / Math.sqrt(3.0);

            let uc = Math.sqrt(Math.pow(u1, 2) + Math.pow(u2, 2) + Math.pow(u3, 2) + Math.pow(u4, 2) + Math.pow(u5, 2) + Math.pow(u6, 2) + Math.pow(UA, 2));
            let U = 2.0 * uc;

            $('#displayUncertainty').text('± ' + U.toFixed(2) + ' µm');
        }

        $(document).ready(function() {
            // Initialize Select2
            if ($.fn.select2) {
                $('.select2').select2({ theme: 'bootstrap4', width: '100%' });
            }

            // Min Range and Max Range Change Trigger
            $('#min_range, #max_range').on('change keyup', function() {
                let minVal = parseFloat($('#min_range').val()) || 0.0;
                let maxVal = parseFloat($('#max_range').val()) || currentCategoryLimit;

                if (maxVal > currentCategoryLimit) {
                    maxVal = currentCategoryLimit;
                    $('#max_range').val(maxVal);
                }

                $('.preset-btn').removeClass('active');
                $(`.preset-btn[data-limit="${currentCategoryLimit}"][data-min="${minVal}"][data-max="${maxVal}"]`).addClass('active');

                rebuildPointsTableForRange(minVal, maxVal);
                CertAuditTracker.addEvent('Range Updated', `Set to ${minVal} - ${maxVal} mm (Limit: ${currentCategoryLimit}mm)`, 'fa-ruler', 'info', '#d1ecf1', 'range_change');
            });

            // Preset Range Buttons
            $('.preset-btn').on('click', function() {
                $('.preset-btn').removeClass('active');
                $(this).addClass('active');
                let minVal = parseFloat($(this).data('min')) || 0.0;
                let maxVal = parseFloat($(this).data('max')) || 100.0;
                let limitVal = parseFloat($(this).data('limit')) || maxVal;
                currentCategoryLimit = limitVal;
                $('#category_limit').val(limitVal);
                $('#min_range').val(minVal);
                $('#max_range').val(maxVal);
                rebuildPointsTableForRange(minVal, maxVal);
            });

            // Number of Test Points Selector Handler
            $('#numberOfPointsSelect').on('change', function() {
                let targetCount = parseInt($(this).val()) || 9;
                let minVal = parseFloat($('#min_range').val()) || 0.0;
                let maxVal = parseFloat($('#max_range').val()) || currentCategoryLimit;
                rebuildPointsTableForRange(minVal, maxVal, targetCount);
                CertAuditTracker.addEvent('Test Point Rows Changed', `Generated ${targetCount} test rows for ${minVal} - ${maxVal} mm`, 'fa-list-ol', 'info', '#d1ecf1');
            });

            // Reference Standard change handler -> Auto-populate Work Instruction No
            $('#reference_standard').on('change', function() {
                let sel = $(this).find(':selected');
                let wi = sel.data('work-instruction') || '';
                $('#work_instruction_no').val(wi);
                if ($(this).val()) {
                    CertAuditTracker.addEvent('Ref. Standard Selected', `${$(this).val()} (WI: ${wi})`, 'fa-book-bookmark', 'primary', '#cce5ff');
                }
            });

            // Dynamic Add Standard Row
            $('#addStandardRowBtn').on('click', function() {
                let currentRows = $('#standardsBody tr').length + 1;
                let nameOptions = MasterNamesList.map(n => `<option value="${n}">${n}</option>`).join('');

                let newRow = `
                    <tr class="std-row" data-row="${currentRows}">
                        <td class="font-weight-bold text-center std-row-num">${currentRows}</td>
                        <td>
                            <select name="std_name_${currentRows}" class="form-control form-control-sm std-name-select font-weight-bold">
                                <option value="">-- Select Master Standard --</option>
                                ${nameOptions}
                            </select>
                        </td>
                        <td>
                            <select name="std_sr_${currentRows}" class="form-control form-control-sm std-sr-select">
                                <option value="">-- Select SR / ID No --</option>
                            </select>
                        </td>
                        <td>
                            <input type="date" name="std_valid_${currentRows}" class="form-control form-control-sm std-valid-input" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                        </td>
                        <td>
                            <input type="text" name="std_trace_${currentRows}" class="form-control form-control-sm std-trace-input" value="TransCal Technologies LLP,Bengaluru">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-outline-danger btn-xs remove-std-row" title="Remove standard row">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $('#standardsBody').append(newRow);
                CertAuditTracker.addEvent('Standard Row Added', `Added Master Standard Row #${currentRows}`, 'fa-plus', 'success', '#d4edda');
            });

            // Remove Standard Row
            $(document).on('click', '.remove-std-row', function() {
                if ($('#standardsBody tr').length > 3) {
                    $(this).closest('tr').remove();
                    $('#standardsBody tr').each(function(idx) {
                        let num = idx + 1;
                        $(this).find('.std-row-num').text(num);
                        $(this).attr('data-row', num);
                    });
                    CertAuditTracker.addEvent('Standard Row Removed', 'Standard row removed.', 'fa-minus', 'warning', '#fff3cd');
                } else {
                    Swal.fire('Minimum Standards', 'At least 3 master standards are required by default.', 'info');
                }
            });

            // Master Standard Name change -> Populates SR. No / ID. No dropdown for that row
            $(document).on('change', '.std-name-select', function() {
                let row = $(this).closest('tr');
                let selectedName = $(this).val();
                let srSelect = row.find('.std-sr-select');

                srSelect.empty().append('<option value="">-- Select SR / ID No --</option>');

                if (selectedName) {
                    let matchingStds = CaliperDBStandards.filter(s => s.name === selectedName);
                    matchingStds.forEach(std => {
                        let validStr = std.valid_upto ? std.valid_upto.split('T')[0] : '';
                        let opt = $(`<option value="${std.sr_id_no}">${std.sr_id_no}</option>`);
                        opt.attr('data-name', std.name);
                        opt.attr('data-valid', validStr);
                        opt.attr('data-trace', std.traceability || '');
                        opt.attr('data-unc', std.expanded_uncertainty || 0.57);
                        opt.attr('data-acc', std.accuracy || 0.09);
                        opt.attr('data-res', std.resolution || 0.01);
                        opt.data('points', std.test_data || []);
                        srSelect.append(opt);
                    });

                    // Auto-select first if only 1 exists
                    if (matchingStds.length === 1) {
                        srSelect.val(matchingStds[0].sr_id_no).trigger('change');
                    }
                }
            });

            // SR. No / ID. No change -> Auto-populates Valid Upto, Traceable To, and binds calculations
            $(document).on('change', '.std-sr-select', function() {
                let row = $(this).closest('tr');
                let sel = $(this).find(':selected');

                if (sel.val()) {
                    let valid = sel.attr('data-valid') || sel.data('valid') || '';
                    let trace = sel.attr('data-trace') || sel.data('trace') || '';
                    let unc = parseFloat(sel.attr('data-unc') || sel.data('unc')) || 0.57;
                    let acc = parseFloat(sel.attr('data-acc') || sel.data('acc')) || 0.09;
                    let stdName = sel.attr('data-name') || sel.data('name') || '';

                    row.find('.std-valid-input').val(valid);
                    row.find('.std-trace-input').val(trace);

                    // If primary Slip gauge master is selected, apply its uncertainty and points to calculation
                    if (stdName.toLowerCase().includes('slip gauge set') || row.data('row') == 1) {
                        activeMasterUnc = unc;
                        activeMasterAcc = acc;

                        // Check if standard has custom test points
                        let pts = sel.data('points');
                        if (pts && Array.isArray(pts) && pts.length > 0) {
                            pts.forEach(pt => {
                                let matchRow = $('#caliperPointsBody .caliper-point-row').filter(function() {
                                    return Math.abs(parseFloat($(this).find('.pt-nominal').val()) - parseFloat(pt.nominal_size)) < 0.001;
                                });
                                if (matchRow.length) {
                                    matchRow.find('.pt-std').val(parseFloat(pt.standard_value).toFixed(5));
                                }
                            });
                        }
                        calculateCaliperData();
                    }

                    CertAuditTracker.addEvent('Master Standard Updated', `${stdName} (${sel.val()})`, 'fa-balance-scale', 'success', '#d4edda');
                }
            });

            // Initial calculation
            calculateCaliperData();

            // When Link Order changes — fill all fields from the order's data attributes
            $('#order_id').on('change', function() {
                let selected    = $(this).find(':selected');
                let orderText   = selected.text().trim();
                let compId      = selected.attr('data-company-id')  || selected.data('company-id')  || '';
                let compName    = selected.attr('data-company-name') || selected.data('company-name') || '';
                let compAddress = selected.attr('data-company-address') || selected.data('company-address') || '';
                let orderDate   = selected.attr('data-order-date')  || selected.data('order-date')  || '';
                let receiptNo   = selected.attr('data-receipt-no')  || selected.data('receipt-no')  || '';
                let challanNo   = selected.attr('data-challan-no')  || selected.data('challan-no')  || '';
                let challanDate = selected.attr('data-challan-date') || selected.data('challan-date') || '';
                let certNum     = selected.attr('data-cert-num')    || selected.data('cert-num')    || '';
                let taskId      = selected.attr('data-task-id')     || selected.data('task-id')     || '';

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
                    let addr = compOpt.attr('data-address') || compOpt.data('address') || '';
                    if (addr) $('#company_address').val(addr);
                }

                if (orderDate) {
                    $('#calibration_date').val(orderDate);
                    $('#receipt_date').val(orderDate);
                    $('#issue_date').val(orderDate);
                }

                if (receiptNo) $('#receipt_no').val(receiptNo);
                if (challanNo) $('#challan_no').val(challanNo);
                if (challanDate) $('#challan_date').val(challanDate);

                if (certNum && !$('#edit_cert_number').is(':checked')) {
                    $('#certificate_number').val(certNum);
                    CertAuditTracker.updateCertBadge(certNum);
                }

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

            // Calibrated By Designation Sync
            $('#calibrated_by').on('change', function() {
                let desig = $(this).find('option:selected').data('desig') || 'Sr. Calibration Engineer';
                $('#calibrated_designation').val(desig);
            });

            // Recalculate on any input change
            $(document).on('input change keyup', '#caliperPointsTable input, #least_count', function() {
                calculateCaliperData();
            });

            // Add Custom Test Point
            $('#addCaliperPointBtn').on('click', function() {
                let rowCount = $('#caliperPointsBody .caliper-point-row').length + 1;
                let newRow = `
                    <tr class="caliper-point-row" data-row="${rowCount}">
                        <td class="font-weight-bold text-muted row-number">${rowCount}</td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-nominal font-weight-bold" value="${rowCount * 10}" style="width:100%;"></td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-std font-monospace text-primary font-weight-bold" value="${(rowCount * 10).toFixed(5)}" style="width:100%;"></td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r1-ext" value="${rowCount * 10}"></td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r2-ext" value="${rowCount * 10}"></td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r3-ext" value="${rowCount * 10}"></td>
                        <td style="border-right: 2px solid #cbd5e1;"><input type="text" class="form-control form-control-sm text-center pt-error-ext font-weight-bold bg-light" readonly value="0.00000"></td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r1-int" value="${rowCount * 10}"></td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r2-int" value="${rowCount * 10}"></td>
                        <td><input type="number" step="any" class="form-control form-control-sm text-center pt-r3-int" value="${rowCount * 10}"></td>
                        <td><input type="text" class="form-control form-control-sm text-center pt-error-int font-weight-bold bg-light" readonly value="0.00000"></td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm remove-caliper-row" title="Remove row">
                                <i class="fas fa-times"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $('#caliperPointsBody').append(newRow);
                calculateCaliperData();
                CertAuditTracker.addEvent('Test Point Added', `Added Row #${rowCount}`, 'fa-plus', 'success', '#d4edda');
            });

            // Remove Test Point
            $(document).on('click', '.remove-caliper-row', function() {
                if ($('#caliperPointsBody .caliper-point-row').length > 1) {
                    $(this).closest('.caliper-point-row').remove();
                    $('#caliperPointsBody .caliper-point-row').each(function(idx) {
                        $(this).find('.row-number').text(idx + 1);
                        $(this).attr('data-row', idx + 1);
                    });
                    calculateCaliperData();
                } else {
                    Swal.fire('Notice', 'At least 1 calibration point is required.', 'info');
                }
            });

            // Remarks - Add / Remove
            $('#addRemarkBtn').on('click', function() {
                let count = $('#remarksContainer .remark-item').length + 1;
                let html = `
                    <div class="input-group mb-2 remark-item">
                        <div class="input-group-prepend"><span class="input-group-text">${count}</span></div>
                        <input type="text" name="remarks[]" class="form-control" placeholder="Enter remark...">
                        <div class="input-group-append"><button type="button" class="btn btn-outline-danger remove-remark-btn"><i class="fas fa-times"></i></button></div>
                    </div>
                `;
                $('#remarksContainer').append(html);
            });

            $(document).on('click', '.remove-remark-btn', function() {
                $(this).closest('.remark-item').remove();
                $('#remarksContainer .remark-item').each(function(idx) {
                    $(this).find('.input-group-text').text(idx + 1);
                });
            });

            // Notes - Add / Remove
            $('#addNoteBtn').on('click', function() {
                let count = $('#notesContainer .note-item').length + 1;
                let html = `
                    <div class="input-group mb-2 note-item">
                        <div class="input-group-prepend"><span class="input-group-text">${count}</span></div>
                        <input type="text" name="notes[]" class="form-control" placeholder="Enter note...">
                        <div class="input-group-append"><button type="button" class="btn btn-outline-danger remove-note-btn"><i class="fas fa-times"></i></button></div>
                    </div>
                `;
                $('#notesContainer').append(html);
            });

            $(document).on('click', '.remove-note-btn', function() {
                $(this).closest('.note-item').remove();
                $('#notesContainer .note-item').each(function(idx) {
                    $(this).find('.input-group-text').text(idx + 1);
                });
            });
        });

        // Gather all form and matrix data for submission
        function gatherCaliperPayload() {
            let pointsData = [];
            $('#caliperPointsBody .caliper-point-row').each(function() {
                let r = $(this);
                pointsData.push({
                    nominal: parseFloat(r.find('.pt-nominal').val()) || 0,
                    std: parseFloat(r.find('.pt-std').val()) || 0,
                    r1_ext: parseFloat(r.find('.pt-r1-ext').val()) || 0,
                    r2_ext: parseFloat(r.find('.pt-r2-ext').val()) || 0,
                    r3_ext: parseFloat(r.find('.pt-r3-ext').val()) || 0,
                    r1_int: parseFloat(r.find('.pt-r1-int').val()) || 0,
                    r2_int: parseFloat(r.find('.pt-r2-int').val()) || 0,
                    r3_int: parseFloat(r.find('.pt-r3-int').val()) || 0,
                });
            });

            let standardInstruments = [];
            $('#standardsBody .std-row').each(function() {
                let r = $(this);
                let nameVal = r.find('.std-name-select').val() || r.find('input[name^="std_name"]').val();
                let srVal = r.find('.std-sr-select').val() || r.find('input[name^="std_sr"]').val();
                let validVal = r.find('.std-valid-input').val() || r.find('input[name^="std_valid"]').val();
                let traceVal = r.find('.std-trace-input').val() || r.find('input[name^="std_trace"]').val();

                if (nameVal || srVal) {
                    standardInstruments.push({
                        name: nameVal,
                        sr_id: srVal,
                        valid_upto: validVal,
                        traceability: traceVal,
                    });
                }
            });

            let remarks = [];
            $('input[name="remarks[]"]').each(function() {
                let val = $(this).val().trim();
                if (val) remarks.push(val);
            });

            let notes = [];
            $('input[name="notes[]"]').each(function() {
                let val = $(this).val().trim();
                if (val) notes.push(val);
            });

            let formData = $('#certificateForm').serializeArray();
            let payload = {};
            formData.forEach(item => {
                payload[item.name] = item.value;
            });
            payload['points_data'] = JSON.stringify(pointsData);
            payload['standard_instruments'] = JSON.stringify(standardInstruments);
            payload['remarks'] = JSON.stringify(remarks);
            payload['notes'] = JSON.stringify(notes);

            return payload;
        }

        function promptCaliperLogoOptions(callback) {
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
                confirmButtonText: '<i class="fas fa-file-pdf mr-1"></i> Continue',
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

        // ============================================
        // SAVE TO DATABASE
        // ============================================
        function saveToDatabase() {
            promptCaliperLogoOptions((leftLogo, rightLogo, headerTitle, watermark, companyAddress) => {
                let payload = gatherCaliperPayload();
                payload['include_left_logo'] = leftLogo;
                payload['include_right_logo'] = rightLogo;
                payload['include_header_title'] = headerTitle !== undefined ? headerTitle : '1';
                payload['include_watermark'] = watermark !== undefined ? watermark : '0';
                payload['include_company_address'] = companyAddress !== undefined ? companyAddress : '1';

                Swal.fire({
                    title: 'Saving Certificate...',
                    html: '<i class="fas fa-spinner fa-spin fa-2x text-primary mb-2"></i><br>Saving Digital Caliper Certificate to database...',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                });

                $.ajax({
                    url: '{{ route("caliper.store") }}',
                    type: 'POST',
                    data: payload,
                    success: function(response) {
                        Swal.close();
                        if (response.success) {
                            CertAuditTracker.addEvent('Saved to Database', `Certificate #${response.cert_number} saved successfully.`, 'fa-save', 'success', '#d4edda');
                            Swal.fire({
                                icon: 'success',
                                title: 'Saved to Database!',
                                html: `Digital Caliper Certificate <strong>#${response.cert_number}</strong> has been saved successfully.`,
                                showCancelButton: true,
                                confirmButtonColor: '#2563eb',
                                cancelButtonColor: '#64748b',
                                confirmButtonText: '<i class="fas fa-file-pdf mr-1"></i> View PDF Preview',
                                cancelButtonText: '<i class="fas fa-check mr-1"></i> Done'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    showCaliperPDFModal(response.preview_url, response.download_url, response.cert_number);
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
            });
        }

        // ============================================
        // GENERATE PDF FUNCTION (MATCHING PRESSURETIMELENGTH)
        // ============================================
        function generatePDF() {
            promptCaliperLogoOptions((leftLogo, rightLogo, headerTitle, watermark, companyAddress) => {
                let payload = gatherCaliperPayload();
                payload['include_left_logo'] = leftLogo;
                payload['include_right_logo'] = rightLogo;
                payload['include_header_title'] = headerTitle !== undefined ? headerTitle : '1';
                payload['include_watermark'] = watermark !== undefined ? watermark : '0';
                payload['include_company_address'] = companyAddress !== undefined ? companyAddress : '1';

                Swal.fire({
                    title: 'Generating Digital Caliper Certificate...',
                    html: '<i class="fas fa-spinner fa-spin fa-2x text-primary mb-2"></i><br>Rendering 2-page ISO & BAB compliant PDF...',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                });

                $.ajax({
                    url: '{{ route("caliper.preview-from-form") }}',
                    type: 'POST',
                    data: payload,
                    success: function(response) {
                        Swal.close();
                        if (response.success) {
                            CertAuditTracker.addEvent('PDF Generated', `Certificate #${response.cert_number} successfully compiled.`, 'fa-file-pdf', 'success', '#d4edda');
                            showCaliperPDFModal(response.preview_url, response.download_url, response.cert_number);
                        } else {
                            Swal.fire('Generation Failed', response.message || 'Unknown error occurred.', 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        let msg = 'Server error occurred during PDF generation.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', msg, 'error');
                    }
                });
            });
        }

        // PDF Preview Modal
        function showCaliperPDFModal(previewUrl, downloadUrl, certNumber) {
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

        function toggleChallanFields() {
            var val = ($('#calibrated_at').val() || '').toLowerCase();
            if (val === 'location' || val === 'inhouse') {
                $('#challanFields').show();
                $('#challan_no, #challan_date').prop('disabled', false);
            } else {
                $('#challanFields').hide();
                $('#challan_no, #challan_date').prop('disabled', true);
            }
        }

        $(document).ready(function() {
            $('#calibrated_at').on('change', toggleChallanFields);
            toggleChallanFields();
        });

        function closeCaliperPDFModal() {
            $('#pdfPreviewModal').modal('hide');
        }
    </script>
@endsection
