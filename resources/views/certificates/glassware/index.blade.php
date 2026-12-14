{{-- resources/views/certificates/glassware/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Glass wear - Measuring Cylinder for All range')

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
    .badge-preset {
        cursor: pointer;
        transition: all 0.2s;
    }
    .badge-preset:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }
</style>

<!-- Top Section Header (Identical to Tachometer / Sound) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="card-title font-weight-bold" style="color: #0f766e;">
                    <i class="fas fa-flask"></i> Glass wear - Measuring Cylinder for All range
                </h1>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-danger btn-generate-pdf" id="btnGeneratePdf">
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
                <form id="glasswareCertificateForm" method="POST" action="{{ route('glassware.preview') }}" autocomplete="off">
                    @csrf
                    <input type="hidden" name="certificate_id" id="certificate_id" value="">

                    <!-- SECTION 1: General Information (Identical to Tachometer) -->
                    <div class="section-card shadow-sm mb-4">
                        <div class="section-header">
                            <i class="fas fa-info-circle mr-1"></i> General Information
                        </div>
                        <div class="card-body bg-white p-4">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Certificate No</label>
                                    <input type="text" name="certificate_number" id="certificate_number" class="form-control font-weight-bold font-monospace" style="background:#f8fafc;" readonly placeholder="PCSL-YYMMDD-XXXXX-YY">
                                    <div class="form-check mt-1">
                                        <input type="checkbox" class="form-check-input" id="edit_cert_number">
                                        <label class="form-check-label text-muted small" for="edit_cert_number" style="cursor:pointer;">
                                            <i class="fas fa-edit"></i> Edit certificate number manually
                                        </label>
                                    </div>
                                    <input type="hidden" name="certificate_number_prefix" id="certificate_number_prefix" value="">
                                    <input type="hidden" name="certificate_number_suffix" id="certificate_number_suffix" value="">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Receipt No</label>
                                    <input type="text" name="receipt_no" id="receipt_no" class="form-control font-weight-bold font-monospace" style="background:#f8fafc;" readonly placeholder="PCSL-YYMMDD-XXXXX">
                                    <small class="text-muted">Auto format: PCSL-YYMMDD-XXXXX</small>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Date of Calibration</label>
                                    <input type="date" name="calibration_date" id="calibration_date" class="form-control" value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark">Date of Issue</label>
                                    <input type="date" name="issue_date" id="issue_date" class="form-control" value="{{ date('Y-m-d', strtotime('+2 days')) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark">Recom. Due Date</label>
                                    <input type="date" name="next_calibration_date" id="next_calibration_date" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: CUSTOMER & ORDER DETAILS (Identical to Tachometer) -->
                    <div class="section-card shadow-sm mb-4">
                        <div class="section-header">
                            <span class="font-weight-bold"><i class="fas fa-building mr-2"></i> 2. Customer &amp; Order Details</span>
                        </div>
                        <div class="card-body bg-white p-4">
                            <div class="row">
                                <!-- Left: Order Search & Company -->
                                <div class="col-md-6">
                                    <div class="form-group p-3 rounded border" style="background-color: #f8fafc;">
                                        <label for="order_id" class="font-weight-bold text-primary mb-1">
                                            <i class="fas fa-tasks mr-1"></i> Search &amp; Select Pending Task
                                        </label>
                                        <select name="order_id" id="order_id" class="form-control select2" data-placeholder="Type task name, order # or company to search...">
                                            <option value=""></option>
                                            @if(!empty($tasks) && count($tasks) > 0)
                                                @foreach($tasks as $tsk)
                                                    <option value="{{ $tsk->order_id }}"
                                                            data-task-id="{{ $tsk->id }}"
                                                            data-company-id="{{ $tsk->company_id }}"
                                                            data-company-name="{{ $tsk->company->name ?? '' }}"
                                                            data-company-address="{{ $tsk->company->full_address ?? ($tsk->company->address ?? '') }}"
                                                            data-receipt-no="{{ $tsk->receipt_no ?? '' }}"
                                                            data-challan-no="{{ $tsk->order->challan_no ?? '' }}"
                                                            data-challan-date="{{ $tsk->order && $tsk->order->challan_date ? (is_string($tsk->order->challan_date) ? $tsk->order->challan_date : $tsk->order->challan_date->format('Y-m-d')) : '' }}"
                                                            data-cert-num="{{ $tsk->certificate_number ?? '' }}">
                                                        Task #{{ $tsk->id }} - {{ $tsk->task_name }} (Order #{{ $tsk->order_number }} - {{ $tsk->company->name ?? 'N/A' }})
                                                    </option>
                                                @endforeach
                                            @else
                                                @foreach($orders ?? [] as $ord)
                                                    <option value="{{ $ord->id }}"
                                                            data-company-id="{{ $ord->company_id }}"
                                                            data-company-name="{{ $ord->company->name ?? '' }}"
                                                            data-company-address="{{ $ord->company->full_address ?? ($ord->company->address ?? '') }}"
                                                            data-receipt-no="{{ $ord->receipt_no ?? '' }}"
                                                            data-challan-no="{{ $ord->challan_no ?? '' }}"
                                                            data-challan-date="{{ $ord->challan_date ? (is_string($ord->challan_date) ? $ord->challan_date : $ord->challan_date->format('Y-m-d')) : '' }}"
                                                            data-cert-num="{{ $ord->certificate_number ?? '' }}">
                                                        Order #{{ $ord->order_number ?? $ord->id }} - {{ $ord->company->name ?? 'N/A' }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <small class="text-muted d-block mt-1"><i class="fas fa-info-circle text-info"></i> Search by typing task name, order # or company. Only tasks without generated certificates are shown.</small>
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-bold text-dark">Company / Customer Name</label>
                                        <select name="company_id" id="company_id" class="form-control select2">
                                            <option value="">-- Select Company --</option>
                                            @foreach($companies as $comp)
                                                <option value="{{ $comp->id }}" data-name="{{ $comp->name }}" data-address="{{ $comp->full_address ?? $comp->address }}">
                                                    {{ $comp->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="company_name" id="company_name" value="">
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-bold text-dark">Company Address</label>
                                        <textarea name="company_address" id="company_address" class="form-control" rows="2" placeholder="Customer address..."></textarea>
                                    </div>
                                </div>

                                <!-- Right: Receipt & Location Details -->
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold text-dark">Date of Receipt</label>
                                            <input type="date" name="receipt_date" id="receipt_date" class="form-control" value="{{ date('Y-m-d') }}">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold text-dark">Calibrated at</label>
                                            <select name="calibrated_at" id="calibrated_at" class="form-control font-weight-bold">
                                                <option value="Inhouse" selected>Inhouse</option>
                                                <option value="Onsite">Onsite</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold text-dark">Cond. On Receipt</label>
                                            <select name="condition_on_receipt" class="form-control">
                                                <option value="Satisfactory" selected>Satisfactory</option>
                                                <option value="Good">Good</option>
                                                <option value="Damaged">Damaged</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold text-dark">Location</label>
                                            <input type="text" name="location" id="location" class="form-control" value="3.12 Fiber Analysis Lab">
                                        </div>
                                    </div>

                                    <!-- Dynamic Challan Row -->
                                    <div class="row" id="locationFields">
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold text-dark">Challan No</label>
                                            <input type="text" name="challan_no" id="challan_no" class="form-control" value="PCSL/CH/429" placeholder="Enter Challan Number">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold text-dark">Challan Date</label>
                                            <input type="date" name="challan_date" id="challan_date" class="form-control" value="{{ date('Y-m-d', strtotime('-1 day')) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: DETAILS OF UNIT UNDER CALIBRATION (UUC) -->
                    <div class="section-card shadow-sm mb-4">
                        <div class="section-header d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold"><i class="fas fa-microscope mr-2"></i> 3. Details of Unit Under Calibration (UUC)</span>
                            <div class="d-none d-md-block">
                                <span class="text-white small mr-2 font-weight-bold">Quick Range Presets:</span>
                                <span class="badge badge-light badge-preset p-1" onclick="applyRangePreset(1, 0.01, '0.1 to 1 ml')">1 ml</span>
                                <span class="badge badge-light badge-preset p-1" onclick="applyRangePreset(10, 0.1, '1 to 10 ml')">10 ml</span>
                                <span class="badge badge-light badge-preset p-1" onclick="applyRangePreset(25, 0.5, '2 to 25 ml')">25 ml</span>
                                <span class="badge badge-warning badge-preset p-1" onclick="applyRangePreset(100, 1.0, '10 to 100 ml')">100 ml</span>
                                <span class="badge badge-light badge-preset p-1" onclick="applyRangePreset(200, 2.0, '20 to 200 ml')">200 ml</span>
                                <span class="badge badge-light badge-preset p-1" onclick="applyRangePreset(500, 5.0, '50 to 500 ml')">500 ml</span>
                                <span class="badge badge-light badge-preset p-1" onclick="applyRangePreset(1000, 10.0, '100 to 1000 ml')">1000 ml</span>
                                <span class="badge badge-light badge-preset p-1" onclick="applyRangePreset(5000, 50.0, '500 to 5000 ml')">5000 ml</span>
                            </div>
                        </div>
                        <div class="card-body bg-white p-4">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Description</label>
                                    <input type="text" name="equipment_name" id="equipment_name" class="form-control font-weight-bold" value="Measuring Cylinder">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Make</label>
                                    <input type="text" name="make" id="make" class="form-control" value="PYREX">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Model</label>
                                    <input type="text" name="model_no" id="model_no" class="form-control" value="--">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Range</label>
                                    <input type="text" name="range" id="range" class="form-control font-weight-bold text-primary" value="10 to 100 ml">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Least Count</label>
                                    <input type="text" name="least_count" id="least_count" class="form-control" value="1 ml">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Serial No.</label>
                                    <input type="text" name="serial_no" id="serial_no" class="form-control" value="--">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Identification No.</label>
                                    <input type="text" name="identification_no" id="identification_no" class="form-control" value="13 10 72 18 BD">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Accuracy</label>
                                    <input type="text" name="accuracy" id="accuracy" class="form-control" value="--">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Acceptance Criteria</label>
                                    <input type="text" name="acceptance_criteria" id="acceptance_criteria" class="form-control" value="---">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 4: DETAILS OF STANDARD USED (MASTER CALIBRATOR) -->
                    <div class="section-card shadow-sm mb-4">
                        <div class="section-header d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold"><i class="fas fa-weight mr-2"></i> 4. Details of Standard Used (Master Calibrator)</span>
                            <button type="button" class="btn btn-light btn-sm font-weight-bold" id="btnAddStandard">
                                <i class="fas fa-plus mr-1"></i> Add Standard
                            </button>
                        </div>
                        <div class="card-body bg-white p-4">
                            <p class="text-muted small mb-2">Select master instruments from the database or type details directly. They will be formatted in the same row on the certificate.</p>
                            
                            <div id="standardsContainer">
                                <!-- Standard 1 (Digital Weighing Balance) -->
                                <div class="standard-row border rounded p-3 mb-2 bg-light">
                                    <div class="row align-items-center">
                                        <div class="col-md-3 form-group mb-md-0">
                                            <label class="font-weight-bold text-primary mb-1 small">
                                                <i class="fas fa-database mr-1"></i> Select Standard from Database
                                            </label>
                                            <select name="standard_instruments[0][standard_id]" class="form-control form-control-sm select2-standard" onchange="syncStandardRow(this)">
                                                <option value="">-- Choose Standard --</option>
                                                @foreach($standards as $std)
                                                    <option value="{{ $std->id }}"
                                                            data-name="{{ $std->name }}"
                                                            data-srid="{{ $std->sr_id_no }}"
                                                            data-valid="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                            data-trace="{{ $std->traceability }}"
                                                            {{ $loop->first ? 'selected' : '' }}>
                                                        {{ $std->name }} ({{ $std->sr_id_no }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3 form-group mb-md-0">
                                            <label class="font-weight-bold text-dark mb-1 small">Master Calibrator Name</label>
                                            <input type="text" name="standard_instruments[0][name]" class="form-control form-control-sm std-name font-weight-bold" value="{{ $standards->first()->name ?? 'Digital Weighing Balance' }}">
                                        </div>
                                        <div class="col-md-2 form-group mb-md-0">
                                            <label class="font-weight-bold text-dark mb-1 small">Sr. No. / ID No.</label>
                                            <input type="text" name="standard_instruments[0][sr_id]" class="form-control form-control-sm std-srid font-monospace font-weight-bold" value="{{ $standards->first()->sr_id_no ?? 'D482641044/PCSL_MS_02' }}">
                                        </div>
                                        <div class="col-md-2 form-group mb-md-0">
                                            <label class="font-weight-bold text-dark mb-1 small">Valid Upto</label>
                                            <input type="date" name="standard_instruments[0][valid_upto]" class="form-control form-control-sm std-valid font-weight-bold" value="{{ $standards->first() && $standards->first()->valid_upto ? $standards->first()->valid_upto->format('Y-m-d') : '2026-10-30' }}">
                                        </div>
                                        <div class="col-md-2 form-group mb-md-0">
                                            <label class="font-weight-bold text-dark mb-1 small">Traceability</label>
                                            <input type="text" name="standard_instruments[0][traceability]" class="form-control form-control-sm std-trace font-weight-bold" value="{{ $standards->first()->traceability ?? 'TranscalTechnologies LLP,Bengaluru' }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Standard 2 (4 Wire RTD Sensor with Indicator) -->
                                <div class="standard-row border rounded p-3 mb-2 bg-light">
                                    <div class="row align-items-center">
                                        <div class="col-md-3 form-group mb-md-0">
                                            <label class="font-weight-bold text-primary mb-1 small">
                                                <i class="fas fa-database mr-1"></i> Select Standard from Database
                                            </label>
                                            <select name="standard_instruments[1][standard_id]" class="form-control form-control-sm select2-standard" onchange="syncStandardRow(this)">
                                                <option value="">-- Choose Standard --</option>
                                                @foreach($standards as $std)
                                                    <option value="{{ $std->id }}"
                                                            data-name="{{ $std->name }}"
                                                            data-srid="{{ $std->sr_id_no }}"
                                                            data-valid="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                            data-trace="{{ $std->traceability }}"
                                                            {{ $loop->iteration == 2 ? 'selected' : '' }}>
                                                        {{ $std->name }} ({{ $std->sr_id_no }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3 form-group mb-md-0">
                                            <label class="font-weight-bold text-dark mb-1 small">Master Calibrator Name</label>
                                            <input type="text" name="standard_instruments[1][name]" class="form-control form-control-sm std-name font-weight-bold" value="{{ $standards->skip(1)->first()->name ?? '4 Wire RTD Sensor with Indicator' }}">
                                        </div>
                                        <div class="col-md-2 form-group mb-md-0">
                                            <label class="font-weight-bold text-dark mb-1 small">Sr. No. / ID No.</label>
                                            <input type="text" name="standard_instruments[1][sr_id]" class="form-control form-control-sm std-srid font-monospace font-weight-bold" value="{{ $standards->skip(1)->first()->sr_id_no ?? 'PCSL_TH_09' }}">
                                        </div>
                                        <div class="col-md-2 form-group mb-md-0">
                                            <label class="font-weight-bold text-dark mb-1 small">Valid Upto</label>
                                            <input type="date" name="standard_instruments[1][valid_upto]" class="form-control form-control-sm std-valid font-weight-bold" value="{{ $standards->skip(1)->first() && $standards->skip(1)->first()->valid_upto ? $standards->skip(1)->first()->valid_upto->format('Y-m-d') : '2026-10-25' }}">
                                        </div>
                                        <div class="col-md-2 form-group mb-md-0">
                                            <label class="font-weight-bold text-dark mb-1 small">Traceability</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="standard_instruments[1][traceability]" class="form-control std-trace font-weight-bold" value="{{ $standards->skip(1)->first()->traceability ?? 'TranscalTechnologies LLP,Bengaluru' }}">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-danger btn-remove-standard"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3 border-top pt-3">
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-book-bookmark mr-1"></i> Reference Standard (From Database)
                                    </label>
                                    <select id="refStandardSelect" name="ref_standard_id" class="form-control select2">
                                        <option value="">-- Choose Reference Standard --</option>
                                        @foreach($referenceStandards as $ref)
                                            <option value="{{ $ref->id }}"
                                                    data-ref-standard="{{ $ref->reference_standard }}"
                                                    data-work-instruction="{{ $ref->work_instruction_number }}"
                                                    {{ $ref->reference_standard == 'ISO 4787:2021' || $ref->work_instruction_number == 'VM-02' ? 'selected' : '' }}>
                                                {{ $ref->reference_standard }} ({{ $ref->work_instruction_number }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="reference_standard" id="reference_standard_input" value="ISO 4787:2021">
                                </div>
                                <div class="col-md-2 form-group">
                                    <label class="font-weight-bold text-dark">Work Instruction No.</label>
                                    <input type="text" name="work_instruction_no" id="work_instruction_no_input" class="form-control font-weight-bold text-primary" style="background:#f8fafc;" value="VM-02">
                                    <small class="text-muted d-block">Auto-populated from Reference Standard</small>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label class="font-weight-bold text-dark">Ambient Temp (°C)</label>
                                    <input type="number" step="0.1" name="ambient_temperature" id="ambient_temperature" class="form-control env-input" value="20.2">
                                </div>
                                <div class="col-md-2 form-group">
                                    <label class="font-weight-bold text-dark">Humidity (% RH)</label>
                                    <input type="number" step="0.1" name="ambient_humidity" id="ambient_humidity" class="form-control env-input" value="53.2">
                                </div>
                                <div class="col-md-2 form-group">
                                    <label class="font-weight-bold text-dark">Air Pressure (mbar)</label>
                                    <input type="number" step="1" name="air_pressure" id="air_pressure" class="form-control env-input" value="1010">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Water Temp (°C)</label>
                                    <input type="number" step="0.1" name="water_temperature" id="water_temperature" class="form-control env-input" value="20.1">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Reference Temp (°C)</label>
                                    <input type="number" step="0.1" name="reference_temperature" id="reference_temperature" class="form-control env-input" value="20.1">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Computed Z-Factor</label>
                                    <input type="text" id="display_z_factor" class="form-control font-weight-bold bg-light" value="1.0029" readonly>
                                </div>
                            </div>

                            <!-- UNCERTAINTY BUDGET SUMMARY BOX (AFTER STANDARD) -->
                            <div class="p-3 mt-3 rounded border" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-color: #86efac !important;">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <div>
                                        <h6 class="font-weight-bold text-success mb-1">
                                            <i class="fas fa-calculator mr-1"></i> Gravimetric Z-Factor Engine &amp; Uncertainty Budget (ISO 4787:2021)
                                        </h6>
                                        <p class="small text-muted mb-0">
                                            Formula: $V = \bar{M} \times Z$ &nbsp;|&nbsp;
                                            Tanaka Water Density &amp; CIPM Air Density &nbsp;|&nbsp;
                                            Coverage Factor $k = 2.0$ &nbsp;|&nbsp; Confidence Level = 95.45%
                                        </p>
                                    </div>
                                    <div class="text-right mt-2 mt-sm-0">
                                        <span class="badge badge-success px-3 py-2 font-weight-bold shadow-sm" style="font-size: 15px;" id="statSummaryUnc">
                                            Z = 1.002868
                                        </span>
                                        <div class="small text-muted">Active Volume Factor ($Z$)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CERTIFICATE STATUS CARD (AFTER STANDARD USED - Identical to Tachometer) -->
                    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; background: #ffffff; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                            <span class="font-weight-bold text-dark" style="font-size: 15px;">
                                <i class="fas fa-chart-bar mr-2 text-primary"></i> Certificate Status
                            </span>
                            <span class="badge badge-success px-3 py-1 font-weight-bold" id="badgeReadyStatus">
                                <i class="fas fa-check-circle mr-1"></i> Ready / Verified
                            </span>
                        </div>
                        <div class="card-body p-3">
                            <div class="row text-center align-items-center">
                                <div class="col-md-3 col-6 border-right mb-2 mb-md-0 py-2">
                                    <span class="text-muted small d-block font-weight-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Standard Type:</span>
                                    <strong class="text-primary font-weight-bold" style="font-size: 14px;">Glassware (Volumetric)</strong>
                                </div>
                                <div class="col-md-2 col-6 border-right mb-2 mb-md-0 py-2">
                                    <span class="text-muted small d-block font-weight-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Test Points:</span>
                                    <strong class="text-dark font-weight-bold" style="font-size: 15px;" id="statTotalPointsStatus">{{ count($calculatedPoints) }}</strong>
                                </div>
                                <div class="col-md-2 col-6 border-right mb-2 mb-md-0 py-2">
                                    <span class="text-muted small d-block font-weight-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Max Error:</span>
                                    <strong class="text-danger font-weight-bold" style="font-size: 15px;" id="statMaxErrorStatus">-0.1311 ml</strong>
                                </div>
                                <div class="col-md-3 col-6 border-right mb-2 mb-md-0 py-2">
                                    <span class="text-muted small d-block font-weight-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Max Uncertainty:</span>
                                    <strong class="text-success font-weight-bold" style="font-size: 15px;" id="statExpandedUncStatus">± 0.008 ml</strong>
                                </div>
                                <div class="col-md-2 col-12 py-2">
                                    <span class="text-muted small d-block font-weight-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Status:</span>
                                    <span class="badge badge-success px-3 py-1 font-weight-bold mt-1" style="font-size: 12px;">Active</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 5: CALIBRATION RESULTS TABLE -->
                    <div class="section-card shadow-sm mb-4">
                        <div class="section-header d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold"><i class="fas fa-table mr-2"></i> 5. Observations &amp; Calibration Results (ISO 4787:2021)</span>
                            <div>
                                <button type="button" class="btn btn-light btn-sm font-weight-bold text-primary" id="btnAddRow">
                                    <i class="fas fa-plus mr-1"></i> Add Test Point Row
                                </button>
                                <button type="button" class="btn btn-light btn-sm font-weight-bold text-success ml-1" id="btnRecalcAll">
                                    <i class="fas fa-calculator mr-1"></i> Re-Calculate
                                </button>
                            </div>
                        </div>
                        <div class="card-body bg-white p-4">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm text-center mb-0" id="testPointsTable">
                                    <thead class="thead-light">
                                        <tr>
                                            <th style="width: 3%; vertical-align: middle;">#</th>
                                            <th style="width: 17%; vertical-align: middle;">Reading / Percentage</th>
                                            <th style="width: 12%; vertical-align: middle;">Nominal Value<br>(in ml)</th>
                                            <th style="width: 11%; vertical-align: middle;">Mass M1<br>(in g)</th>
                                            <th style="width: 11%; vertical-align: middle;">Mass M2<br>(in g)</th>
                                            <th style="width: 11%; vertical-align: middle;">Mass M3<br>(in g)</th>
                                            <th style="width: 11%; vertical-align: middle; background: #f0fdf4; color: #15803d;">Avg Mass<br>(in g)</th>
                                            <th style="width: 12%; vertical-align: middle; background: #e0f2fe; color: #0369a1;">Measured Vol<br>(in ml)</th>
                                            <th style="width: 11%; vertical-align: middle;">Error<br>(in ml)</th>
                                            <th style="width: 11%; vertical-align: middle;">Uncertainty (±)<br>(in ml)</th>
                                            <th style="width: 5%; vertical-align: middle;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="testPointsBody">
                                        @foreach($calculatedPoints as $idx => $pt)
                                            <tr class="point-row" data-index="{{ $idx }}">
                                                <td class="text-center font-weight-bold row-num align-middle">{{ $idx + 1 }}</td>
                                                <td>
                                                    <input type="text" name="test_points[{{ $idx }}][reading_label]" class="form-control form-control-sm text-left" value="{{ $pt['reading_label'] ?? (($idx === 0 ? '10 %' : ($idx === 1 ? '50 %' : '100 %')) . ' of Nominal Value') }}">
                                                </td>
                                                <td>
                                                    <input type="number" step="any" name="test_points[{{ $idx }}][nominal_value]" class="form-control form-control-sm font-weight-bold input-nom text-center" value="{{ $pt['nominal_value'] ?? 10 }}">
                                                </td>
                                                <td>
                                                    <input type="number" step="any" name="test_points[{{ $idx }}][m1]" class="form-control form-control-sm input-m input-m1 text-center" value="{{ $pt['m1'] ?? 9.90 }}">
                                                </td>
                                                <td>
                                                    <input type="number" step="any" name="test_points[{{ $idx }}][m2]" class="form-control form-control-sm input-m input-m2 text-center" value="{{ $pt['m2'] ?? 9.98 }}">
                                                </td>
                                                <td>
                                                    <input type="number" step="any" name="test_points[{{ $idx }}][m3]" class="form-control form-control-sm input-m input-m3 text-center" value="{{ $pt['m3'] ?? 9.99 }}">
                                                </td>
                                                <td class="text-center font-weight-bold align-middle" style="background-color: #f0fdf4 !important; color: #15803d;">
                                                    <span class="disp-avg-mass">{{ number_format($pt['avg_mass'] ?? 0, 4) }}</span>
                                                    <input type="hidden" name="test_points[{{ $idx }}][avg_mass]" class="val-avg-mass" value="{{ $pt['avg_mass'] ?? 0 }}">
                                                </td>
                                                <td class="text-center font-weight-bold align-middle" style="background-color: #f0f9ff !important; color: #0284c7;">
                                                    <span class="disp-measured-vol">{{ number_format($pt['measured_volume'] ?? 0, 4) }}</span>
                                                    <input type="hidden" name="test_points[{{ $idx }}][measured_volume]" class="val-measured-vol" value="{{ $pt['measured_volume'] ?? 0 }}">
                                                </td>
                                                <td class="text-center font-weight-bold align-middle bg-light">
                                                    <span class="disp-error {{ ($pt['error'] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">{{ ($pt['error'] ?? 0) > 0 ? '+' : '' }}{{ number_format($pt['error'] ?? 0, 4) }}</span>
                                                    <input type="hidden" name="test_points[{{ $idx }}][error]" class="val-error" value="{{ $pt['error'] ?? 0 }}">
                                                </td>
                                                <td>
                                                    <input type="number" step="any" name="test_points[{{ $idx }}][uncertainty]" class="form-control form-control-sm font-weight-bold text-center text-success input-unc" value="{{ $pt['uncertainty'] ?? 0.005 }}">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" {{ count($calculatedPoints) <= 1 ? 'disabled' : '' }}>
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Add Test Point Row Button at bottom of table -->
                            <div class="text-center mt-3 mb-1">
                                <button type="button" class="btn btn-sm btn-primary font-weight-bold shadow-sm" id="btnAddRowBottom">
                                    <i class="fas fa-plus mr-1"></i> Add New Test Point Row
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 6: REMARKS -->
                    <div class="section-card shadow-sm mb-4">
                        <div class="section-header d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold"><i class="fas fa-comment-alt mr-2"></i> 6. Remarks</span>
                            <button type="button" class="btn btn-light btn-sm font-weight-bold" id="btnAddRemark">
                                <i class="fas fa-plus mr-1"></i> Add Remark Line
                            </button>
                        </div>
                        <div class="card-body bg-white p-4">
                            <div id="remarksContainer">
                                @foreach($defaultRemarks as $rIndex => $remark)
                                    <div class="input-group mb-2 remark-row">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text font-weight-bold remark-num">{{ $rIndex + 1 }}</span>
                                        </div>
                                        <input type="text" name="remarks[]" class="form-control" value="{{ $remark }}">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-danger btn-remove-remark">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 7: NOTES -->
                    <div class="section-card shadow-sm mb-4">
                        <div class="section-header d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold"><i class="fas fa-sticky-note mr-2"></i> 7. Notes</span>
                            <button type="button" class="btn btn-light btn-sm font-weight-bold" id="btnAddNote">
                                <i class="fas fa-plus mr-1"></i> Add Note Line
                            </button>
                        </div>
                        <div class="card-body bg-white p-4">
                            <div id="notesContainer">
                                @foreach($defaultNotes as $nIndex => $note)
                                    <div class="input-group mb-2 note-row">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text font-weight-bold note-num">{{ $nIndex + 1 }}</span>
                                        </div>
                                        <input type="text" name="notes[]" class="form-control" value="{{ $note }}">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-danger btn-remove-note">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 8: SIGNATURES -->
                    <div class="section-card shadow-sm mb-4">
                        <div class="section-header">
                            <span class="font-weight-bold"><i class="fas fa-signature mr-2"></i> 8. Certification Signatures &amp; Approval</span>
                        </div>
                        <div class="card-body bg-white p-4">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark">Calibrated By (Engineer)</label>
                                    <input type="text" name="calibrated_by" class="form-control font-weight-bold" value="Md. Tufajjal Miah">
                                    <input type="text" name="calibrated_designation" class="form-control form-control-sm text-muted mt-1" value="Sr. Calibration Engineer">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark">Authorized Signatory (QM / In-Charge)</label>
                                    <input type="text" name="authorized_signatory" class="form-control font-weight-bold" value="Afzal Hussain">
                                    <input type="text" name="authorized_designation" class="form-control form-control-sm text-muted mt-1" value="QM">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Action Controls (Save to Database & Generate PDF) -->
                    <div class="card shadow-sm mb-5 border-0" style="border-radius: 8px;">
                        <div class="card-body d-flex justify-content-end align-items-center py-3">
                            <a href="{{ route('certificates.home') }}" class="btn btn-secondary mr-3 font-weight-bold">
                                <i class="fas fa-times mr-1"></i> Cancel
                            </a>
                            <button type="button" class="btn btn-success mr-2 font-weight-bold btn-save-db" id="btnSaveToDb">
                                <i class="fas fa-database mr-1"></i> Save to Database
                            </button>
                            <button type="submit" class="btn btn-primary font-weight-bold btn-generate-pdf" id="btnGeneratePdfBottom">
                                <i class="fas fa-file-pdf mr-1"></i> Generate Certificate PDF
                            </button>
                        </div>
                    </div>

                </form>
            </div>

            <!-- Right Side: Sidebar Panel (3 Cols - Matching Tachometer / Sound) -->
            <div class="col-xl-3 col-lg-4">
                <div class="sticky-top" style="top: 20px; z-index: 10;">
                    <!-- Dedicated Certificate Audit Log Card -->
                    <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2 px-3">
                            <div>
                                <h5 class="card-title font-weight-bold mb-0" style="font-size: 13.5px;">
                                    <i class="fas fa-history text-danger mr-1"></i> Certificate Audit Log
                                </h5>
                                <span id="currentCertBadge" class="badge badge-warning text-dark font-weight-bold" style="font-size: 10px;">PCSL-{{ date('ymd') }}-00001-0001</span>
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

                    <!-- Quick Standards Reference Card (Matching Tachometer Reference) -->
                    <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-primary text-white py-2 px-3">
                            <h6 class="card-title font-weight-bold mb-0" style="font-size: 13px;">
                                <i class="fas fa-flask mr-1"></i> Glassware Calibration Reference
                            </h6>
                        </div>
                        <div class="card-body p-3" style="font-size: 12px;">
                            <p class="text-muted mb-2"><strong>Standard:</strong> Digital Weighing Balance (PCSL_MS_02)</p>
                            <p class="text-muted mb-2"><strong>Ref. Temp Sensor:</strong> 4 Wire RTD Sensor (PCSL_TH_09)</p>
                            <p class="text-muted mb-2"><strong>Gravimetric Method:</strong> $V = \bar{M} \times Z$ (ISO 4787:2021)</p>
                            <p class="text-muted mb-2"><strong>Tanaka Water Density:</strong> Formula calibrated at $T_w$</p>
                            <p class="text-muted mb-0"><strong>Confidence Level:</strong> 95.45 % ($k = 2.0$)</p>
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

<!-- PDF Preview Modal (Matching Tachometer / SOUND Standard 90vw x 90vh) -->
<div class="modal fade" id="pdfPreviewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 90vw; height: 90vh;">
        <div class="modal-content" style="height: 100%;">
            <div class="modal-header bg-primary text-white py-2">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-file-pdf mr-2"></i> Glassware Calibration Certificate Preview
                    <small class="text-white-50 ml-2">(<span id="modalCertNum"></span>)</small>
                </h5>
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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // REAL-TIME AUDIT LOG TRACKER (Identical to Tachometer & Sound)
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
                <li class="list-group-item px-3 py-2 border-bottom" style="font-size: 12px; background: #fafbfc;">
                    <div class="d-flex align-items-start">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-2 mt-1 flex-shrink-0" style="width: 26px; height: 26px; background: ${iconBg || '#e2e3e5'};">
                            <i class="fas ${icon || 'fa-info'} text-${badgeClass || 'secondary'}" style="font-size: 11px;"></i>
                        </div>
                        <div class="flex-grow-1" style="min-width: 0;">
                            <div class="font-weight-bold text-dark" style="line-height: 1.3;">${action}</div>
                            <div class="text-muted small text-truncate" style="font-size: 11px;">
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

    // Range Presets Helper
    function applyRangePreset(maxVol, lc, rangeLabel) {
        $('#range').val(rangeLabel);
        $('#least_count').val(lc + ' ml');

        const p1 = (maxVol * 0.1).toFixed(maxVol < 10 ? 2 : 1);
        const p2 = (maxVol * 0.5).toFixed(maxVol < 10 ? 2 : 1);
        const p3 = (maxVol * 1.0).toFixed(maxVol < 10 ? 2 : 1);

        const tbody = $('#testPointsBody');
        tbody.empty();

        const points = [
            { label: '10 % of Nominal Value', nom: p1, m1: (p1 * 0.998).toFixed(2), m2: (p1 * 0.999).toFixed(2), m3: (p1 * 1.000).toFixed(2) },
            { label: '50 % of Nominal Value', nom: p2, m1: (p2 * 0.998).toFixed(2), m2: (p2 * 0.999).toFixed(2), m3: (p2 * 1.000).toFixed(2) },
            { label: '100 % of Nominal Value', nom: p3, m1: (p3 * 0.998).toFixed(2), m2: (p3 * 0.999).toFixed(2), m3: (p3 * 1.000).toFixed(2) }
        ];

        points.forEach((pt, idx) => {
            appendTestPointRow(idx, pt.label, pt.nom, pt.m1, pt.m2, pt.m3);
        });

        recalculateAllRows();
        CertAuditTracker.addEvent('Range Preset Applied', rangeLabel + ' (' + maxVol + ' ml)', 'fa-sliders-h', 'info', '#e0f2fe');
    }

    function appendTestPointRow(idx, label, nom, m1, m2, m3) {
        const unc = getLookupUncertainty(parseFloat(nom));
        const html = `
            <tr class="point-row" data-index="${idx}">
                <td class="text-center font-weight-bold row-num align-middle">${idx + 1}</td>
                <td>
                    <input type="text" name="test_points[${idx}][reading_label]" class="form-control form-control-sm text-left" value="${label}">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${idx}][nominal_value]" class="form-control form-control-sm font-weight-bold input-nom text-center" value="${nom}">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${idx}][m1]" class="form-control form-control-sm input-m input-m1 text-center" value="${m1}">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${idx}][m2]" class="form-control form-control-sm input-m input-m2 text-center" value="${m2}">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${idx}][m3]" class="form-control form-control-sm input-m input-m3 text-center" value="${m3}">
                </td>
                <td class="text-center font-weight-bold align-middle" style="background-color: #f0fdf4 !important; color: #15803d;">
                    <span class="disp-avg-mass">0.0000</span>
                    <input type="hidden" name="test_points[${idx}][avg_mass]" class="val-avg-mass" value="0">
                </td>
                <td class="text-center font-weight-bold align-middle" style="background-color: #f0f9ff !important; color: #0284c7;">
                    <span class="disp-measured-vol">0.0000</span>
                    <input type="hidden" name="test_points[${idx}][measured_volume]" class="val-measured-vol" value="0">
                </td>
                <td class="text-center font-weight-bold align-middle bg-light">
                    <span class="disp-error">0.0000</span>
                    <input type="hidden" name="test_points[${idx}][error]" class="val-error" value="0">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${idx}][uncertainty]" class="form-control form-control-sm font-weight-bold text-center text-success input-unc" value="${unc}">
                </td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#testPointsBody').append(html);
        $('#statTotalPointsStatus').text($('#testPointsBody .point-row').length);
    }

    function getLookupUncertainty(nom) {
        if (nom <= 5.1) return 0.001;
        if (nom <= 10.1) return 0.005;
        if (nom <= 50.1) return 0.007;
        if (nom <= 100.1) return 0.008;
        if (nom <= 500.1) return 0.3;
        if (nom <= 1000.1) return 0.6;
        return 0.8;
    }

    // Standard Selection Syncer - Auto-populates all 4 fields from Database
    function syncStandardRow(selectElem) {
        const opt = $(selectElem).find(':selected');
        const row = $(selectElem).closest('.standard-row');
        if (opt.val()) {
            const name = opt.data('name') || '';
            const srid = opt.data('srid') || '';
            const valid = opt.data('valid') || '';
            const trace = opt.data('trace') || '';

            row.find('.std-name').val(name);
            row.find('.std-srid').val(srid);
            row.find('.std-valid').val(valid);
            row.find('.std-trace').val(trace);

            CertAuditTracker.addEvent('Master Standard Selected', name + (srid ? ' (' + srid + ')' : ''), 'fa-weight', 'primary', '#e0f2fe');
        }
    }

    // Auto-populate Sr. No., Valid Upto, and Traceability when Master Calibrator Name is typed or changed
    $(document).on('change input', '.std-name', function() {
        const row = $(this).closest('.standard-row');
        const typedName = $(this).val().trim().toLowerCase();
        const selectElem = row.find('.select2-standard');

        selectElem.find('option').each(function() {
            const optName = ($(this).data('name') || $(this).text()).trim().toLowerCase();
            if (optName && (optName === typedName || optName.includes(typedName))) {
                selectElem.val($(this).val());
                row.find('.std-srid').val($(this).data('srid') || '');
                row.find('.std-valid').val($(this).data('valid') || '');
                row.find('.std-trace').val($(this).data('trace') || '');
                return false; // Break loop
            }
        });
    });

    // Auto Next Certificate Number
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
                        let certNum = response.certificate_number || '';
                        $('#certificate_number').val(certNum);
                        $('#certificate_number_prefix').val(response.prefix || '');
                        $('#certificate_number_suffix').val(response.suffix || '');
                        CertAuditTracker.updateCertBadge(certNum);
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

    // Full BAB Uncertainty Breakdown Matrix & Math
    function getMeniscusParams(nom) {
        if (nom <= 1.5) return { d: 0.2, h: 0.005 };
        if (nom <= 12.0) return { d: 0.8, h: 0.01 };
        if (nom <= 35.0) return { d: 1.2, h: 0.02 };
        if (nom <= 120.0) return { d: 2.5, h: 0.05 };
        if (nom <= 250.0) return { d: 3.2, h: 0.08 };
        if (nom <= 600.0) return { d: 4.5, h: 0.10 };
        if (nom <= 1500.0) return { d: 6.0, h: 0.20 };
        return { d: 11.0, h: 0.50 };
    }

    function getBalanceParams(nom) {
        if (nom <= 250.0) return { unc: 0.0003, lin: 0.0001 };
        if (nom <= 1000.0) return { unc: 0.02, lin: 0.01 };
        return { unc: 0.05, lin: 0.02 };
    }

    function getStudentTCoverageFactor(veff) {
        if (veff >= 30.0 || !isFinite(veff) || isNaN(veff)) return 2.00;
        const tTable = {
            1: 13.97, 2: 4.53, 3: 3.31, 4: 2.87, 5: 2.65, 6: 2.52, 7: 2.43,
            8: 2.37, 9: 2.32, 10: 2.28, 11: 2.25, 12: 2.23, 13: 2.21, 14: 2.20,
            15: 2.18, 16: 2.17, 17: 2.16, 18: 2.15, 19: 2.14, 20: 2.13, 25: 2.09, 30: 2.00
        };
        const rounded = Math.max(1, Math.min(30, Math.round(veff)));
        return tTable[rounded] || 2.00;
    }

    // Live Calculation Engine with BAB Uncertainty Budget
    function calculateRowData(row) {
        const nom = parseFloat(row.find('.input-nom').val()) || 0;
        const m1 = parseFloat(row.find('.input-m1').val()) || 0;
        const m2 = parseFloat(row.find('.input-m2').val()) || 0;
        const m3 = parseFloat(row.find('.input-m3').val()) || 0;

        const airTemp = parseFloat($('#ambient_temperature').val()) || 20.2;
        const hum = parseFloat($('#ambient_humidity').val()) || 53.2;
        const press = parseFloat($('#air_pressure').val()) || 1010.0;
        const waterTemp = parseFloat($('#water_temperature').val()) || 20.1;
        const refTemp = parseFloat($('#reference_temperature').val()) || 20.1;

        // CIPM Air density (g/ml)
        const num = (0.34848 * press) - (0.009 * hum * Math.exp(0.061 * airTemp));
        const den = 273.15 + airTemp;
        const airDensity = (num / den) / 1000.0;

        // Tanaka Water density (g/ml)
        const term1 = Math.pow(waterTemp - 3.983035, 2) * (waterTemp + 301.797);
        const term2 = 522528.9 * (waterTemp + 69.34881);
        const waterDensity = 0.99997495 * (1.0 - (term1 / term2));

        // Z Factor parameters
        const densityDiff = waterDensity - airDensity;
        const weightsDensity = 7.95;
        const gamma = 0.000027; // Borosilicate 3.3

        const A = densityDiff !== 0 ? (1.0 / densityDiff) : 1.0039;
        const B = 1.0 - (airDensity / weightsDensity);
        const C = 1.0 - (gamma * (waterTemp - refTemp));
        const zFactor = A * B * C;

        $('#display_z_factor').val(zFactor.toFixed(6));
        $('#statSummaryUnc').text('Z = ' + zFactor.toFixed(6));

        // Mass average & standard deviation (Type A)
        const readings = [m1, m2, m3].filter(v => v > 0);
        const n = readings.length;
        const avgMass = n > 0 ? (readings.reduce((a, b) => a + b, 0) / n) : nom;
        const measuredVol = avgMass * zFactor;
        const error = measuredVol - nom;

        let stdDev = 0.0;
        if (n > 1) {
            const sumSq = readings.reduce((acc, val) => acc + Math.pow(val - avgMass, 2), 0);
            stdDev = Math.sqrt(sumSq / (n - 1));
        }
        const stdDevMean = n > 0 ? (stdDev / Math.sqrt(n)) : 0.0;
        const uA = stdDevMean * zFactor;

        // Type B Components per BAB standard (auto-scaled by capacity)
        const bal = getBalanceParams(nom);
        const u1_balance = Math.abs(zFactor * (bal.unc / 2.0)); // U1: Master balance
        const u2_linearity = Math.abs(zFactor * (bal.lin / Math.sqrt(3.0))); // U2: Linearity
        const u3_water_temp = Math.abs((avgMass * A * B * (-gamma)) * (0.3 / 2.0)); // U3: Temp
        const u4_water_density = Math.abs((-avgMass * Math.pow(A, 2) * B * C) * (9.0e-7 / Math.sqrt(3.0))); // U4: Water Density
        const u5_air_density = Math.abs((avgMass * A * C * (A * B - (1.0 / weightsDensity))) * (1.0e-5 / Math.sqrt(3.0))); // U5: Air Density
        const u6_expansion = Math.abs((avgMass * A * B * (-(waterTemp - refTemp))) * ((0.05 * gamma) / Math.sqrt(3.0))); // U6: Expansion

        const mp = getMeniscusParams(nom);
        const vMeniscus = (Math.PI * Math.pow(mp.d / 2.0, 2) * mp.h) / 1000.0;
        const u7_meniscus = vMeniscus / Math.sqrt(3.0); // U7: Meniscus

        // Combined Standard Uncertainty (Uc)
        const ucSq = Math.pow(u1_balance, 2) + Math.pow(u2_linearity, 2) + Math.pow(u3_water_temp, 2) +
                     Math.pow(u4_water_density, 2) + Math.pow(u5_air_density, 2) + Math.pow(u6_expansion, 2) +
                     Math.pow(u7_meniscus, 2) + Math.pow(uA, 2);
        const uc = Math.sqrt(ucSq);

        // Effective degrees of freedom (Welch-Satterthwaite)
        let veff = 100.0;
        if (uA > 0.0 && (n - 1) > 0) {
            const denom = Math.pow(uA, 4) / (n - 1);
            if (denom > 0) veff = Math.pow(uc, 4) / denom;
        }

        const k = getStudentTCoverageFactor(veff);
        const calcExpandedU = k * uc;
        const lookupFloor = getLookupUncertainty(nom);
        const finalUncertainty = Math.max(calcExpandedU, lookupFloor);

        row.find('.disp-avg-mass').text(avgMass.toFixed(4));
        row.find('.val-avg-mass').val(avgMass.toFixed(4));

        row.find('.disp-measured-vol').text(measuredVol.toFixed(4));
        row.find('.val-measured-vol').val(measuredVol.toFixed(4));

        const errSign = error > 0 ? '+' : '';
        const errElem = row.find('.disp-error');
        errElem.text(errSign + error.toFixed(4));
        errElem.removeClass('text-success text-danger').addClass(error >= 0 ? 'text-success' : 'text-danger');
        row.find('.val-error').val(error.toFixed(4));

        row.find('.input-unc').val(finalUncertainty.toFixed(finalUncertainty < 0.01 ? 4 : 3));

        return { error: error, unc: finalUncertainty, uc: uc, veff: veff, k: k };
    }

    function recalculateAllRows() {
        let maxErr = 0;
        let maxUnc = 0;
        $('#testPointsBody .point-row').each(function() {
            const res = calculateRowData($(this));
            if (Math.abs(res.error) > Math.abs(maxErr)) maxErr = res.error;
            if (res.unc > maxUnc) maxUnc = res.unc;
        });

        $('#statTotalPointsStatus').text($('#testPointsBody .point-row').length);
        const maxErrSign = maxErr > 0 ? '+' : '';
        $('#statMaxErrorStatus').text(maxErrSign + maxErr.toFixed(4) + ' ml');
        $('#statExpandedUncStatus').text('± ' + maxUnc.toFixed(3) + ' ml');
    }

    // Logo Prompt Modal
    function promptLogoOptions(callback) {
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
            confirmButtonColor: '#007bff',
            cancelButtonColor: '#6c757d',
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

    function processFormSubmission(isSave, leftLogo, rightLogo, headerTitle, watermark, companyAddress) {
        const form = document.getElementById('glasswareCertificateForm');
        const formData = new FormData(form);

        if (!formData.get('company_name')) {
            const compName = $('#company_id option:selected').data('name');
            if (compName) formData.set('company_name', compName);
        }

        if (leftLogo !== undefined) formData.set('include_left_logo', leftLogo);
        if (rightLogo !== undefined) formData.set('include_right_logo', rightLogo);
        if (headerTitle !== undefined) formData.set('include_header_title', headerTitle);
        if (watermark !== undefined) formData.set('include_watermark', watermark);
        if (companyAddress !== undefined) formData.set('include_company_address', companyAddress);

        const url = isSave ? "{{ route('glassware.save') }}" : "{{ route('glassware.preview') }}";

        Swal.fire({
            title: isSave ? 'Saving to Database...' : 'Generating PDF Preview...',
            html: '<p class="text-muted small">Please wait while the Glassware Measuring Cylinder Certificate is compiled.</p>',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.close();
                if (res.success) {
                    $('#modalCertNum').text(res.cert_number);
                    $('#pdfPreviewFrame').attr('src', res.preview_url);
                    $('#pdfDownloadBtn').attr('href', res.download_url);
                    $('#pdfPreviewModal').modal('show');

                    if (isSave) {
                        CertAuditTracker.addEvent('Certificate Saved', 'Cert #' + res.cert_number + ' recorded to database', 'fa-save', 'success', '#d1fae5');
                        Swal.fire('Saved!', 'Certificate #' + res.cert_number + ' saved successfully.', 'success');
                    } else {
                        CertAuditTracker.addEvent('PDF Preview Rendered', 'Preview loaded for #' + res.cert_number, 'fa-file-pdf', 'primary', '#e0f2fe');
                    }
                } else {
                    Swal.fire('Error', res.message || 'Unable to process certificate.', 'error');
                }
            },
            error: function(xhr) {
                Swal.close();
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Server error occurred.';
                Swal.fire('Failed', msg, 'error');
            }
        });
    }

    // Document Ready Handlers
    $(document).ready(function() {
        if ($('.select2').length) {
            $('.select2').select2({ width: '100%' });
        }

        // Manual edit cert number
        $('#edit_cert_number').on('change', function() {
            if ($(this).is(':checked')) {
                $('#certificate_number').prop('readonly', false).focus().css('background', '#ffffff');
            } else {
                $('#certificate_number').prop('readonly', true).css('background', '#f8fafc');
                generateCertNumber();
            }
        });

        $('#certificate_number').on('input', function() {
            CertAuditTracker.updateCertBadge($(this).val());
        });

        // Order selection
        $('#order_id').on('change', function() {
            const opt = $(this).find(':selected');
            if (opt.val()) {
                const compId = opt.data('company-id');
                const compName = opt.data('company-name');
                const compAddr = opt.data('company-address');
                const receiptNo = opt.data('receipt-no');
                const challanNo = opt.data('challan-no');
                const challanDate = opt.data('challan-date');
                const certNum = opt.data('cert-num');

                if (compId) $('#company_id').val(compId).trigger('change.select2');
                if (compName) $('#company_name').val(compName);
                if (compAddr) $('#company_address').val(compAddr);
                if (receiptNo) $('#receipt_no').val(receiptNo);
                if (challanNo) $('#challan_no').val(challanNo);
                if (challanDate) $('#challan_date').val(challanDate);
                if (certNum && !$('#edit_cert_number').is(':checked')) {
                    $('#certificate_number').val(certNum);
                    CertAuditTracker.updateCertBadge(certNum);
                }

                CertAuditTracker.addEvent('Order Linked', 'Linked Order #' + opt.val(), 'fa-link', 'primary', '#cff4fc');
                generateCertNumber();
            }
        });

        // Company selection
        $('#company_id').on('change', function() {
            const opt = $(this).find(':selected');
            if (opt.val()) {
                $('#company_name').val(opt.data('name') || '');
                $('#company_address').val(opt.data('address') || '');
                generateCertNumber();
                CertAuditTracker.addEvent('Company Selected', opt.data('name'), 'fa-building', 'primary', '#e0f2fe');
            }
        });

        // Reference Standard selection from DB -> Auto-populate Work Instruction No.
        $('#refStandardSelect').on('change', function() {
            const opt = $(this).find(':selected');
            if (opt.val()) {
                const refStd = opt.data('ref-standard');
                const workInst = opt.data('work-instruction');
                if (refStd) $('#reference_standard_input').val(refStd);
                if (workInst) $('#work_instruction_no_input').val(workInst);
                CertAuditTracker.addEvent('Reference Standard Linked', refStd + ' (' + workInst + ')', 'fa-book-bookmark', 'primary', '#e0f2fe');
            }
        });

        // Add Standard row
        let stdCount = $('#standardsContainer .standard-row').length;
        $('#btnAddStandard').on('click', function() {
            const html = `
                <div class="standard-row border rounded p-3 mb-2 bg-light">
                    <div class="row align-items-center">
                        <div class="col-md-3 form-group mb-md-0">
                            <label class="font-weight-bold text-primary mb-1 small">
                                <i class="fas fa-database mr-1"></i> Select Standard from Database
                            </label>
                            <select name="standard_instruments[${stdCount}][standard_id]" class="form-control form-control-sm select2-standard" onchange="syncStandardRow(this)">
                                <option value="">-- Choose Standard --</option>
                                @foreach($standards as $std)
                                    <option value="{{ $std->id }}"
                                            data-name="{{ $std->name }}"
                                            data-srid="{{ $std->sr_id_no }}"
                                            data-valid="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                            data-trace="{{ $std->traceability }}">
                                        {{ $std->name }} ({{ $std->sr_id_no }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group mb-md-0">
                            <label class="font-weight-bold text-dark mb-1 small">Master Calibrator Name</label>
                            <input type="text" name="standard_instruments[${stdCount}][name]" class="form-control form-control-sm std-name font-weight-bold" placeholder="Master Calibrator Name">
                        </div>
                        <div class="col-md-2 form-group mb-md-0">
                            <label class="font-weight-bold text-dark mb-1 small">Sr. No. / ID No.</label>
                            <input type="text" name="standard_instruments[${stdCount}][sr_id]" class="form-control form-control-sm std-srid font-monospace font-weight-bold" placeholder="Sr. / ID No.">
                        </div>
                        <div class="col-md-2 form-group mb-md-0">
                            <label class="font-weight-bold text-dark mb-1 small">Valid Upto</label>
                            <input type="date" name="standard_instruments[${stdCount}][valid_upto]" class="form-control form-control-sm std-valid font-weight-bold" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                        </div>
                        <div class="col-md-2 form-group mb-md-0">
                            <label class="font-weight-bold text-dark mb-1 small">Traceability</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="standard_instruments[${stdCount}][traceability]" class="form-control std-trace font-weight-bold" placeholder="Traceability">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-danger btn-remove-standard"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            $('#standardsContainer').append(html);
            stdCount++;
            CertAuditTracker.addEvent('Master Standard Row Added', 'Row #' + stdCount, 'fa-plus', 'info', '#f0fdf4');
        });

        $(document).on('click', '.btn-remove-standard', function() {
            $(this).closest('.standard-row').remove();
        });

        // Add Test Point Row
        $('#btnAddRow, #btnAddRowBottom').on('click', function() {
            const count = $('#testPointsBody .point-row').length;
            appendTestPointRow(count, 'Additional Point', 50, 49.9, 49.5, 49.98);
            recalculateAllRows();
            $('#testPointsBody .btn-remove-row').prop('disabled', false);
            CertAuditTracker.addEvent('Test Point Added', 'Point #' + (count + 1), 'fa-plus-circle', 'success', '#ecfdf5');
        });

        $(document).on('click', '.btn-remove-row', function() {
            if ($('#testPointsBody .point-row').length > 1) {
                $(this).closest('.point-row').remove();
                $('#testPointsBody .point-row').each(function(idx) {
                    $(this).find('.row-num').text(idx + 1);
                });
                if ($('#testPointsBody .point-row').length === 1) {
                    $('#testPointsBody .btn-remove-row').prop('disabled', true);
                }
                recalculateAllRows();
            }
        });

        // Inputs changed
        $(document).on('input', '.input-nom, .input-m, .env-input', function() {
            recalculateAllRows();
        });

        $('#btnRecalcAll').on('click', function() {
            recalculateAllRows();
            CertAuditTracker.addEvent('Re-Calculation Triggered', 'All points updated', 'fa-calculator', 'info', '#e0f2fe');
        });

        // Remarks & Notes
        $('#btnAddRemark').on('click', function() {
            const count = $('#remarksContainer .remark-row').length + 1;
            const html = `
                <div class="input-group mb-2 remark-row">
                    <div class="input-group-prepend">
                        <span class="input-group-text font-weight-bold remark-num">${count}</span>
                    </div>
                    <input type="text" name="remarks[]" class="form-control" placeholder="Enter remark detail...">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-danger btn-remove-remark">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            $('#remarksContainer').append(html);
        });

        $(document).on('click', '.btn-remove-remark', function() {
            $(this).closest('.remark-row').remove();
            $('#remarksContainer .remark-row').each(function(idx) {
                $(this).find('.remark-num').text(idx + 1);
            });
        });

        $('#btnAddNote').on('click', function() {
            const count = $('#notesContainer .note-row').length + 1;
            const html = `
                <div class="input-group mb-2 note-row">
                    <div class="input-group-prepend">
                        <span class="input-group-text font-weight-bold note-num">${count}</span>
                    </div>
                    <input type="text" name="notes[]" class="form-control" placeholder="Enter note detail...">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-danger btn-remove-note">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            $('#notesContainer').append(html);
        });

        $(document).on('click', '.btn-remove-note', function() {
            $(this).closest('.note-row').remove();
            $('#notesContainer .note-row').each(function(idx) {
                $(this).find('.note-num').text(idx + 1);
            });
        });

        // Generate PDF & Save buttons
        $(document).on('click', '#btnGeneratePdf, #btnGeneratePdfBottom, .btn-generate-pdf', function(e) {
            e.preventDefault();
            promptLogoOptions((leftLogo, rightLogo, headerTitle, watermark, companyAddress) => {
                processFormSubmission(false, leftLogo, rightLogo, headerTitle, watermark, companyAddress);
            });
        });

        $(document).on('click', '#btnSaveToDb, .btn-save-db', function(e) {
            e.preventDefault();
            promptLogoOptions((leftLogo, rightLogo, headerTitle, watermark, companyAddress) => {
                processFormSubmission(true, leftLogo, rightLogo, headerTitle, watermark, companyAddress);
            });
        });

        // Initialize
        recalculateAllRows();
        if ($('#order_id').val()) {
            $('#order_id').trigger('change');
        } else if ($('#company_id').val()) {
            $('#company_id').trigger('change');
        } else {
            generateCertNumber();
        }

        CertAuditTracker.addEvent('Session Ready', 'Measuring Cylinder workspace initialized', 'fa-check', 'success', '#d1fae5');
    });
</script>
@endpush
