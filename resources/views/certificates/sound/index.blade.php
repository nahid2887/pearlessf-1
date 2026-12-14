{{-- resources/views/certificates/sound/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Sound Level Meter Calibration Certificate')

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

<!-- Top Section Header (Identical to LUX) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="card-title font-weight-bold" style="color: #0f766e;">
                    <i class="fas fa-certificate"></i> Sound Level Meter Calibration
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
                <form id="soundCertForm" method="POST" action="{{ route('sound.preview') }}">
                    @csrf

                    <!-- SECTION 1: General Information (Identical to LUX) -->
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
                                        <input type="date" name="issue_date" id="issue_date" class="form-control" value="2026-04-27" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="required font-weight-bold text-dark">Recom. Due Date</label>
                                        <input type="date" name="next_calibration_date" id="next_calibration_date" class="form-control" value="2027-04-25" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: Customer & Order Details (Identical to LUX) -->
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
                                            <option value="">-- Select Company --</option>
                                            @foreach($companies ?? [] as $company)
                                                <option value="{{ $company->id }}"
                                                        data-name="{{ $company->name }}"
                                                        data-address="{{ $company->full_address ?? ($company->address ?? '') }}"
                                                        {{ $loop->first ? 'selected' : '' }}>
                                                    {{ $company->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="company_name" id="company_name" value="{{ $companies->first()->name ?? 'OP-SEED CO.(BD) LTD.' }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="font-weight-bold text-dark">Address</label>
                                        <textarea name="company_address" id="company_address" class="form-control" rows="2">{{ $companies->first()->address ?? 'Plot No#29-32,56-59,Sector-7, Export Processing Zone,South Halishahar, Chittagong,Bangladesh' }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-dark">Date of Receipt</label>
                                                <input type="date" name="receipt_date" id="receipt_date" class="form-control" value="2026-04-25">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-dark">Calibrated at</label>
                                                <select name="calibrated_at" id="calibrated_at" class="form-control">
                                                    <option value="Inhouse" selected>Inhouse</option>
                                                    <option value="Onsite">Onsite</option>
                                                    <option value="Location">Location</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-dark">Cond. On Receipt</label>
                                                <select name="condition_on_receipt" class="form-control">
                                                    <option value="Satisfactory" selected>Satisfactory</option>
                                                    <option value="Good">Good</option>
                                                    <option value="Damaged">Damaged</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-dark">Location</label>
                                                <input type="text" name="location" id="location" class="form-control" value="ENV & COM">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" id="locationFields">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-dark">Challan No</label>
                                                <input type="text" name="challan_no" id="challan_no" class="form-control" value="PCSL/CH/336">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-dark">Challan Date</label>
                                                <input type="date" name="challan_date" id="challan_date" class="form-control" value="2026-04-23">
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
                                    <input type="text" name="equipment_name" class="form-control" value="Sound Level Meter" required>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Make</label>
                                    <input type="text" name="make" class="form-control" value="CEM">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-dark">Model No.</label>
                                    <input type="text" name="model_no" class="form-control" value="DT-8850">
                                </div>
                            </div>

                            <!-- Range with Min and Max inputs -->
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark d-flex justify-content-between">
                                        <span>Range (Min &amp; Max Option)</span>
                                        <span class="text-primary small" id="rangeDisplayPreview">35 to 130 dB</span>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text bg-light text-muted">Min</span></div>
                                        <input type="number" step="any" name="range_min" id="range_min" class="form-control range-builder" value="35">
                                        <div class="input-group-prepend input-group-append"><span class="input-group-text bg-light text-muted">Max</span></div>
                                        <input type="number" step="any" name="range_max" id="range_max" class="form-control range-builder" value="130">
                                        <div class="input-group-append">
                                            <input type="text" name="range_unit" id="range_unit" class="form-control range-builder" value="dB" style="max-width: 80px; text-align: center;">
                                        </div>
                                    </div>
                                    <input type="hidden" name="range" id="range_full" value="35 to 130 dB">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-dark">Least Count / Resolution</label>
                                    <input type="text" name="least_count" id="least_count" class="form-control" value="0.1 dB">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-dark">Serial No.</label>
                                    <input type="text" name="serial_no" class="form-control" value="150500527">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-dark">Accuracy</label>
                                    <input type="text" name="accuracy" class="form-control" value="--">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-dark">Identification No.</label>
                                    <input type="text" name="identification_no" class="form-control" value="SLM-01">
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
                                                    {{ $ref->work_instruction_number == 'SD-01' || $ref->work_instruction_number == 'WI-SD-01' ? 'selected' : '' }}>
                                                {{ $ref->reference_standard }} ({{ $ref->work_instruction_number }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="reference_standard" id="reference_standard_input" value="IS:9779:1981">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-dark">Work Instruction No.</label>
                                    <input type="text" name="work_instruction_no" id="work_instruction_no_input" class="form-control font-weight-bold" style="background:#f8fafc;" value="SD-01">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 4: Details of Standard Used (Master Calibrator) in SAME ROW -->
                    <div class="section-card shadow-sm">
                        <div class="section-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-balance-scale mr-1"></i> Details of Standard Used (Master Calibrator)</span>
                            <a href="{{ route('standards.sound.index') }}" target="_blank" class="btn btn-light btn-xs text-primary font-weight-bold">
                                <i class="fas fa-external-link-alt mr-1"></i> Manage Sound Standards Hub
                            </a>
                        </div>
                        <div class="card-body">
                            <!-- All Standard fields in SAME ROW as requested -->
                            <div class="row align-items-center">
                                <div class="col-md-3 form-group mb-2">
                                    <label class="font-weight-bold text-primary mb-1">
                                        <i class="fas fa-database mr-1"></i> Select Standard from Database
                                    </label>
                                    <select id="standardMasterSelect" class="form-control select2" data-placeholder="-- Choose Standard --">
                                        <option value="">-- Choose Standard --</option>
                                        @foreach($standards as $std)
                                            <option value="{{ $std->id }}"
                                                    data-name="{{ $std->name }}"
                                                    data-sr="{{ $std->sr_id_no }}"
                                                    data-valid="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                    data-trace="{{ $std->traceability }}"
                                                    data-unc="{{ $std->expanded_uncertainty }}"
                                                    data-accuracy="{{ $std->accuracy }}"
                                                    data-procedure="{{ $std->cal_procedure }}"
                                                    data-ref-std="{{ $std->ref_standard }}"
                                                    {{ $loop->first ? 'selected' : '' }}>
                                                {{ $std->name }} [{{ $std->sr_id_no }}]
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1">Master Calibrator Name</label>
                                    <select id="std_name_select" class="form-control select2" data-placeholder="-- Select Calibrator Name --">
                                        @foreach($standards as $std)
                                            <option value="{{ $std->id }}"
                                                    data-name="{{ $std->name }}"
                                                    data-sr="{{ $std->sr_id_no }}"
                                                    data-valid="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                    data-trace="{{ $std->traceability }}"
                                                    data-unc="{{ $std->expanded_uncertainty }}"
                                                    data-accuracy="{{ $std->accuracy }}"
                                                    data-procedure="{{ $std->cal_procedure }}"
                                                    data-ref-std="{{ $std->ref_standard }}"
                                                    {{ $loop->first ? 'selected' : '' }}>
                                                {{ $std->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="standard_instruments[0][name]" id="std_name" value="{{ $standards->first()->name ?? 'Sound Level Calibrator' }}">
                                    <input type="hidden" name="standard_instruments[0][standard_id]" id="std_id_hidden" value="{{ $standards->first()->id ?? '' }}">
                                </div>
                                <div class="col-md-2 form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1">Sr. No. / ID No.</label>
                                    <input type="text" name="standard_instruments[0][sr_id]" id="std_sr_id" class="form-control font-weight-bold" value="{{ $standards->first()->sr_id_no ?? 'Q667864/PCSL_ENV_17' }}">
                                </div>
                                <div class="col-md-2 form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1">Valid Upto</label>
                                    <input type="date" name="standard_instruments[0][valid_upto]" id="std_valid_upto" class="form-control" value="{{ $standards->first() && $standards->first()->valid_upto ? $standards->first()->valid_upto->format('Y-m-d') : '2026-10-17' }}">
                                </div>
                                <div class="col-md-2 form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1">Traceability</label>
                                    <input type="text" name="standard_instruments[0][traceability]" id="std_traceability" class="form-control" value="{{ $standards->first()->traceability ?? 'Transcal Technologies LLP,Bengaluru' }}">
                                </div>
                            </div>

                            <div class="row mt-2 pt-2 border-top">
                                <div class="col-md-6 form-group mb-0">
                                    <label class="font-weight-bold text-dark mb-1">Ambient Temperature</label>
                                    <input type="text" name="ambient_temperature" class="form-control form-control-sm" value="20.2°C">
                                </div>
                                <div class="col-md-6 form-group mb-0">
                                    <label class="font-weight-bold text-dark mb-1">Relative Humidity</label>
                                    <input type="text" name="ambient_humidity" class="form-control form-control-sm" value="65.3% RH">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Uncertainty Budget Summary Box (Placed immediately after Details of Standard Used as requested) -->
                    <div class="card shadow-sm border mb-4 p-3 bg-light" style="border-radius: 8px;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h5 class="font-weight-bold text-dark mb-1">
                                    <i class="fas fa-calculator text-primary mr-1"></i> Uncertainty Budget Summary: <span class="text-success font-weight-bold" id="statExpandedUnc">± 0.27 dB</span>
                                </h5>
                                <p class="text-muted small mb-0">Expanded Uncertainty ($U$ @ $k=2$) calculated across all test settings.</p>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                                <span class="badge badge-primary px-2 py-1 mr-2"><i class="fas fa-check mr-1"></i> BAB / ISO GUM Standard</span>
                                <span class="badge badge-info px-2 py-1 mr-2"><i class="fas fa-check mr-1"></i> Coverage Factor k = 2.0</span>
                                <span class="badge badge-success px-2 py-1 mr-2"><i class="fas fa-check mr-1"></i> 95.45% Confidence Level</span>
                                <span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-check mr-1"></i> 3-Reading Averaging</span>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Small Cards Row -->
                    <div class="row mb-3">
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box-small shadow-sm">
                                <h4 class="text-primary" id="statTotalPoints">{{ count($calculatedPoints) }}</h4>
                                <p>Total Test Points</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box-small shadow-sm">
                                <h4 class="text-info" id="statOperatingRange">94 - 114 dB</h4>
                                <p>Standard Setting Range</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box-small shadow-sm">
                                <h4 class="text-danger" id="statMaxError">+0.50 dB</h4>
                                <p>Max Observed Error</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box-small shadow-sm">
                                <h4 class="text-success font-weight-bold" id="statSummaryUnc">± 0.27 dB</h4>
                                <p>Expanded Uncertainty</p>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 5: Calibration Results Table -->
                    <div class="section-card shadow-sm">
                        <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <i class="fas fa-table mr-1"></i> Calibration Results (Sound Level Settings @ 1 kHz)
                                <span class="badge badge-light ml-2 text-dark font-weight-bold" style="font-size: 11px; padding: 4px 8px; border: 1px solid rgba(255,255,255,0.4);">
                                    <i class="fas fa-info-circle text-primary mr-1"></i> Settings: 94 dB &amp; 114 dB ('A' Wtg. @ 1 kHz)
                                </span>
                            </div>
                            <button type="button" class="btn btn-light btn-sm font-weight-bold text-primary btn-add-test-point mt-1 mt-sm-0" id="btnAddRow">
                                <i class="fas fa-plus mr-1"></i> Add Setting Point
                            </button>
                        </div>
                        <div class="card-body p-2">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped result-table mb-0" id="soundTestTable">
                                    <thead>
                                    <tr>
                                        <th style="width: 45px;">#</th>
                                        <th style="width: 140px;">Standard Setting (dB)</th>
                                        <th style="width: 100px;">Frequency</th>
                                        <th style="width: 110px;">Weighting</th>
                                        <th style="width: 85px;" class="bg-primary text-white">R1 (dB)</th>
                                        <th style="width: 85px;" class="bg-primary text-white">R2 (dB)</th>
                                        <th style="width: 85px;" class="bg-primary text-white">R3 (dB)</th>
                                        <th style="width: 105px;" class="bg-light text-primary font-weight-bold">UUC Avg (dB)</th>
                                        <th style="width: 95px;" class="bg-light text-danger font-weight-bold">Error (dB)</th>
                                        <th style="width: 115px;" class="bg-light text-success font-weight-bold">Uncertainty (± dB)</th>
                                        <th style="width: 85px;">Remarks</th>
                                        <th style="width: 40px;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="testPointsTbody">
                                    @foreach($calculatedPoints as $idx => $p)
                                        <tr class="point-row" data-index="{{ $idx }}">
                                            <td class="row-num font-weight-bold">{{ $idx + 1 }}</td>
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][nominal_setting]" class="form-control form-control-sm nominal-input font-weight-bold text-center" value="{{ $p['nominal_setting'] }}" required>
                                            </td>
                                            <td>
                                                <input type="text" name="test_points[{{ $idx }}][frequency]" class="form-control form-control-sm freq-input text-center" value="{{ $p['frequency'] ?? '@ 1 kHz' }}">
                                            </td>
                                            <td>
                                                <input type="text" name="test_points[{{ $idx }}][weighting]" class="form-control form-control-sm wtg-input text-center" value="{{ $p['weighting'] ?? "'A' Wtg." }}">
                                            </td>
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][uuc_r1]" class="form-control form-control-sm uuc-r1 reading-input text-center" value="{{ $p['uuc_r1'] }}">
                                            </td>
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][uuc_r2]" class="form-control form-control-sm uuc-r2 reading-input text-center" value="{{ $p['uuc_r2'] }}">
                                            </td>
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][uuc_r3]" class="form-control form-control-sm uuc-r3 reading-input text-center" value="{{ $p['uuc_r3'] }}">
                                            </td>
                                            <td class="uuc-avg-cell font-weight-bold text-primary bg-light">
                                                {{ number_format($p['uuc_avg'], 1) }}
                                            </td>
                                            <td class="error-cell font-weight-bold {{ $p['error'] >= 0 ? 'text-success' : 'text-danger' }} bg-light">
                                                {{ ($p['error'] > 0 ? '+' : '') . number_format($p['error'], 1) }}
                                            </td>
                                            <td class="unc-cell font-weight-bold text-success bg-light">
                                                ± {{ number_format($p['expanded_uncertainty_rounded'] ?? ($p['uncertainty'] ?? 0.27), 2) }}
                                            </td>
                                            <td>
                                                <input type="text" name="test_points[{{ $idx }}][remarks]" class="form-control form-control-sm text-center font-weight-bold text-success" value="{{ $p['remarks'] ?? 'Pass' }}">
                                            </td>
                                            <td>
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
                                <button type="button" class="btn btn-sm btn-primary font-weight-bold shadow-sm btn-add-test-point" id="btnAddRowBottom">
                                    <i class="fas fa-plus mr-1"></i> Add New Test Point Row
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 6: Remarks Section (In Separate Section as requested) -->
                    <div class="section-card shadow-sm">
                        <div class="section-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-sticky-note mr-2"></i> Remarks</span>
                            <button type="button" class="btn btn-light btn-xs text-primary font-weight-bold btn-add-remark">
                                <i class="fas fa-plus mr-1"></i> Add Remark
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="remarksContainer">
                                @foreach($defaultRemarks as $rem)
                                    <div class="input-group mb-2 remark-row">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text font-weight-bold">{{ $loop->iteration }}</span>
                                        </div>
                                        <input type="text" name="remarks[]" class="form-control form-control-sm" value="{{ $rem }}">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-rem-row"><i class="fas fa-times"></i></button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 7: Notes Section (In Separate Section as requested) -->
                    <div class="section-card shadow-sm">
                        <div class="section-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-info-circle mr-2"></i> Notes</span>
                            <button type="button" class="btn btn-light btn-xs text-primary font-weight-bold btn-add-note">
                                <i class="fas fa-plus mr-1"></i> Add Note
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="notesContainer">
                                @foreach($defaultNotes as $nt)
                                    <div class="input-group mb-2 note-row">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text font-weight-bold">{{ $loop->iteration }}</span>
                                        </div>
                                        <input type="text" name="notes[]" class="form-control form-control-sm" value="{{ $nt }}">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-note-row"><i class="fas fa-times"></i></button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 8: Signatures Section (In Separate Section as requested) -->
                    <div class="section-card shadow-sm">
                        <div class="section-header">
                            <i class="fas fa-signature mr-2"></i> Certification Signatures &amp; Approval
                        </div>
                        <div class="card-body">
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

                    <!-- Bottom Action Controls with Save to Database button (Identical to LUX) -->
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

            <!-- Right Side: Sidebar Panel (3 Cols, exactly matching LUX) -->
            <div class="col-xl-3 col-lg-4">
                <div class="sticky-top" style="top: 20px; z-index: 10;">
                    <!-- Dedicated Certificate Audit Log Card -->
                    <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2 px-3">
                            <div>
                                <h5 class="card-title font-weight-bold mb-0" style="font-size: 13.5px;">
                                    <i class="fas fa-history text-danger mr-1"></i> Certificate Audit Log
                                </h5>
                                <span id="currentCertBadge" class="badge badge-warning text-dark font-weight-bold" style="font-size: 10px;">PCSL-260425-336-02</span>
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

                    <!-- Quick Standards Reference Card -->
                    <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-primary text-white py-2 px-3">
                            <h6 class="card-title font-weight-bold mb-0" style="font-size: 13px;">
                                <i class="fas fa-volume-up mr-1"></i> Sound Calibration Reference
                            </h6>
                        </div>
                        <div class="card-body p-3" style="font-size: 12px;">
                            <p class="text-muted mb-2"><strong>Standard:</strong> Sound Level Calibrator ENV_17</p>
                            <p class="text-muted mb-2"><strong>Master Uncertainty ($u_1$):</strong> 0.13 dB (0.26 dB / 2)</p>
                            <p class="text-muted mb-2"><strong>Master Error ($u_2$):</strong> 0.00 dB (0.0 / &radic;3)</p>
                            <p class="text-muted mb-2"><strong>UUC Resolution ($u_3$):</strong> 0.029 dB (0.05 / &radic;3)</p>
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

<!-- PDF Preview Modal (Matching LUX Standard 90vw x 90vh) -->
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
    // REAL-TIME AUDIT LOG TRACKER (Identical to LUX)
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

    // Select2
    if ($('.select2').length) {
        $('.select2').select2({ width: '100%' });
    }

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
            CertAuditTracker.addEvent('Manual Edit Enabled', 'Certificate number unlocked for editing', 'fa-lock-open', 'warning', '#fff3cd');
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
            const taskId = opt.data('task-id') || opt.attr('data-task-id');
            $('#task_id').val(taskId || '');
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

            CertAuditTracker.addEvent('Task Linked', 'Linked Task/Order #' + opt.val() + ' (' + (compName || 'Client') + ')', 'fa-link', 'primary', '#cff4fc');
            generateCertNumber();
        } else {
            $('#task_id').val('');
        }
    });

    // 3. Company Change
    $('#company_id').on('change', function() {
        const opt = $(this).find(':selected');
        if (opt.val()) {
            $('#company_name').val(opt.data('name') || '');
            $('#company_address').val(opt.data('address') || '');
            CertAuditTracker.addEvent('Company Selected', opt.data('name') || 'Client', 'fa-building', 'info', '#e0f2fe');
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

    // 4. Reference Standard Select
    $('#refStandardSelect').on('change', function() {
        const opt = $(this).find(':selected');
        if (opt.val()) {
            const refStd = opt.data('ref-standard');
            const wiNo = opt.data('work-instruction');
            if (refStd) $('#reference_standard_input').val(refStd);
            if (wiNo) $('#work_instruction_no_input').val(wiNo);
            CertAuditTracker.addEvent('Reference Standard Updated', refStd + ' (' + wiNo + ')', 'fa-book-bookmark', 'primary', '#ede9fe');
        }
    });

    // 5. Standard Master & Calibrator Name Synchronization & Auto-fill
    function handleStandardChange(sourceSelector) {
        const sel = $(sourceSelector);
        const opt = sel.find(':selected');
        if (!opt.length || !opt.val()) return;

        const stdId = opt.val();
        const name = opt.data('name') || 'Sound Level Calibrator';
        const sr = opt.data('sr') || '';
        const valid = opt.data('valid') || '';
        const trace = opt.data('trace') || '';
        const proc = opt.data('procedure');
        const refStd = opt.data('ref-std');

        $('#std_name').val(name);
        $('#std_id_hidden').val(stdId);
        $('#std_sr_id').val(sr);
        $('#std_valid_upto').val(valid);
        $('#std_traceability').val(trace);

        if (proc) $('#work_instruction_no_input').val(proc);
        if (refStd) $('#reference_standard_input').val(refStd);

        const otherSelector = sourceSelector === '#standardMasterSelect' ? '#std_name_select' : '#standardMasterSelect';
        if ($(otherSelector).val() !== stdId) {
            $(otherSelector).val(stdId).trigger('change.select2');
        }

        CertAuditTracker.addEvent('Master Standard Auto-filled', name + ' [' + sr + ']', 'fa-database', 'success', '#d1fae5');
        recalcAllRows();
    }

    let isSyncing = false;
    $('#standardMasterSelect').on('change', function() {
        if (isSyncing) return;
        isSyncing = true;
        handleStandardChange('#standardMasterSelect');
        isSyncing = false;
    });

    $('#std_name_select').on('change', function() {
        if (isSyncing) return;
        isSyncing = true;
        handleStandardChange('#std_name_select');
        isSyncing = false;
    });

    // 6. Live Calculations
    $(document).on('input', '.reading-input, .nominal-input', function() {
        const row = $(this).closest('.point-row');
        recalcRow(row);
    });

    function recalcRow(row) {
        const nom = parseFloat(row.find('.nominal-input').val()) || 94.0;
        const r1 = parseFloat(row.find('.uuc-r1').val());
        const r2 = parseFloat(row.find('.uuc-r2').val());
        const r3 = parseFloat(row.find('.uuc-r3').val());

        const readings = [r1, r2, r3].filter(v => !isNaN(v));
        if (readings.length === 0) return;

        const avg = readings.reduce((a, b) => a + b, 0) / readings.length;
        const err = avg - nom;

        row.find('.uuc-avg-cell').text(avg.toFixed(1));
        row.find('.error-cell').text((err > 0 ? '+' : '') + err.toFixed(1))
           .removeClass('text-success text-danger')
           .addClass(err >= 0 ? 'text-success' : 'text-danger');

        let typeA = 0.0;
        if (readings.length >= 2) {
            const sumSq = readings.reduce((acc, v) => acc + Math.pow(v - avg, 2), 0);
            const s = Math.sqrt(sumSq / (readings.length - 1));
            typeA = s / Math.sqrt(readings.length);
        }

        const u1 = 0.26 / 2.0; // 0.13 dB
        const u2 = 0.0;
        const u3 = 0.05 / Math.sqrt(3.0); // 0.02887 dB
        const uc = Math.sqrt(Math.pow(u1, 2) + Math.pow(u2, 2) + Math.pow(u3, 2) + Math.pow(typeA, 2));
        const expanded = uc * 2.0;

        row.find('.unc-cell').text('± ' + expanded.toFixed(2));
        updateSummaryStats();
    }

    function recalcAllRows() {
        $('#soundTestTable .point-row').each(function() {
            recalcRow($(this));
        });
    }

    function updateSummaryStats() {
        let maxErr = 0.0;
        let maxUnc = 0.27;
        const rows = $('#soundTestTable .point-row');
        $('#statTotalPoints').text(rows.length);

        rows.each(function() {
            const errStr = $(this).find('.error-cell').text().replace('+', '');
            const uncStr = $(this).find('.unc-cell').text().replace('±', '').trim();
            const err = Math.abs(parseFloat(errStr) || 0.0);
            const unc = parseFloat(uncStr) || 0.27;
            if (err > maxErr) maxErr = err;
            if (unc > maxUnc) maxUnc = unc;
        });

        $('#statMaxError').text(maxErr.toFixed(2) + ' dB');
        $('#statExpandedUnc').text('± ' + maxUnc.toFixed(2) + ' dB');
        $('#statSummaryUnc').text('± ' + maxUnc.toFixed(2) + ' dB');
    }

    // 7. Add Setting / Test Point Row
    $(document).on('click', '#btnAddRow, #btnAddRowBottom, .btn-add-test-point', function() {
        const tbody = $('#testPointsTbody');
        const count = tbody.find('.point-row').length;
        const newNom = count === 0 ? 94.0 : (count === 1 ? 114.0 : 94.0);

        const newRow = `
            <tr class="point-row" data-index="${count}">
                <td class="row-num font-weight-bold">${count + 1}</td>
                <td>
                    <input type="number" step="any" name="test_points[${count}][nominal_setting]" class="form-control form-control-sm nominal-input font-weight-bold text-center" value="${newNom}" required>
                </td>
                <td>
                    <input type="text" name="test_points[${count}][frequency]" class="form-control form-control-sm freq-input text-center" value="@ 1 kHz">
                </td>
                <td>
                    <input type="text" name="test_points[${count}][weighting]" class="form-control form-control-sm wtg-input text-center" value="'A' Wtg.">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${count}][uuc_r1]" class="form-control form-control-sm uuc-r1 reading-input text-center" value="${newNom}">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${count}][uuc_r2]" class="form-control form-control-sm uuc-r2 reading-input text-center" value="${newNom}">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${count}][uuc_r3]" class="form-control form-control-sm uuc-r3 reading-input text-center" value="${newNom}">
                </td>
                <td class="uuc-avg-cell font-weight-bold text-primary bg-light">${newNom.toFixed(1)}</td>
                <td class="error-cell font-weight-bold text-success bg-light">+0.0</td>
                <td class="unc-cell font-weight-bold text-success bg-light">± 0.27</td>
                <td>
                    <input type="text" name="test_points[${count}][remarks]" class="form-control form-control-sm text-center font-weight-bold text-success" value="Pass">
                </td>
                <td>
                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(newRow);
        tbody.find('.btn-remove-row').prop('disabled', false);
        recalcRow(tbody.find('.point-row').last());
        updateSummaryStats();
        CertAuditTracker.addEvent('Test Setting Added', 'Point #' + (count + 1) + ' (' + newNom + ' dB)', 'fa-plus', 'info', '#e0f2fe');
    });

    // Remove Point Row
    $(document).on('click', '.btn-remove-row', function() {
        const tbody = $('#testPointsTbody');
        if (tbody.find('.point-row').length > 1) {
            $(this).closest('.point-row').remove();
            tbody.find('.point-row').each(function(idx) {
                $(this).find('.row-num').text(idx + 1);
            });
            if (tbody.find('.point-row').length === 1) {
                tbody.find('.btn-remove-row').prop('disabled', true);
            }
            updateSummaryStats();
            CertAuditTracker.addEvent('Test Setting Removed', 'Point removed from calibration table', 'fa-trash', 'danger', '#fee2e2');
        }
    });

    // 8. Add & Remove Remarks
    $('.btn-add-remark').on('click', function() {
        const container = $('#remarksContainer');
        const count = container.find('.remark-row').length + 1;
        const html = `
            <div class="input-group mb-2 remark-row">
                <div class="input-group-prepend">
                    <span class="input-group-text font-weight-bold">${count}</span>
                </div>
                <input type="text" name="remarks[]" class="form-control form-control-sm" placeholder="Enter new remark...">
                <div class="input-group-append">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-rem-row"><i class="fas fa-times"></i></button>
                </div>
            </div>
        `;
        container.append(html);
        CertAuditTracker.addEvent('Remark Added', 'Custom remark row appended', 'fa-comment', 'secondary', '#f1f5f9');
    });

    $(document).on('click', '.remove-rem-row', function() {
        $(this).closest('.remark-row').remove();
        $('#remarksContainer .remark-row').each(function(idx) {
            $(this).find('.input-group-text').text(idx + 1);
        });
    });

    // 9. Add & Remove Notes
    $('.btn-add-note').on('click', function() {
        const container = $('#notesContainer');
        const count = container.find('.note-row').length + 1;
        const html = `
            <div class="input-group mb-2 note-row">
                <div class="input-group-prepend">
                    <span class="input-group-text font-weight-bold">${count}</span>
                </div>
                <input type="text" name="notes[]" class="form-control form-control-sm" placeholder="Enter new note...">
                <div class="input-group-append">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-note-row"><i class="fas fa-times"></i></button>
                </div>
            </div>
        `;
        container.append(html);
        CertAuditTracker.addEvent('Note Added', 'Custom note row appended', 'fa-sticky-note', 'secondary', '#f1f5f9');
    });

    $(document).on('click', '.remove-note-row', function() {
        $(this).closest('.note-row').remove();
        $('#notesContainer .note-row').each(function(idx) {
            $(this).find('.input-group-text').text(idx + 1);
        });
    });

    // 10. Generate PDF Preview with Logo Prompt (Matches LUX & Tachometer)
    function promptSoundLogoOptions(callback) {
        Swal.fire({
            title: '<i class="fas fa-images text-primary mr-2"></i> PDF Header & Watermark Options',
            html: `
                <p class="text-muted small mb-3">Choose which header & watermark options to display on the generated certificate PDF:</p>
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

    $('.btn-generate-pdf').on('click', function(e) {
        e.preventDefault();
        if (!$('#order_id').val() && !$('#task_id').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'Pending Task Required',
                text: 'Please search and select a Pending Task before generating the certificate.',
                confirmButtonColor: '#2563eb'
            });
            return false;
        }
        promptSoundLogoOptions((leftLogo, rightLogo, headerTitle, watermark, companyAddress) => {
            $('#loadingText').text('Rendering High-Definition PDF Preview...');
            $('#loadingOverlay').css('display', 'flex');

            const formData = new FormData($('#soundCertForm')[0]);
            formData.set('include_left_logo', leftLogo);
            formData.set('include_right_logo', rightLogo);
            if (headerTitle !== undefined) formData.set('include_header_title', headerTitle);
            formData.set('include_watermark', watermark);
            formData.set('include_company_address', companyAddress !== undefined ? companyAddress : '1');

            $.ajax({
                url: "{{ route('sound.preview') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#loadingOverlay').hide();
                    if (response.success) {
                        CertAuditTracker.addEvent('PDF Preview Generated', 'Rendered preview for #' + response.cert_number, 'fa-file-pdf', 'danger', '#fee2e2');
                        $('#pdfPreviewFrame').attr('src', response.preview_url);
                        $('#pdfDownloadBtn').attr('href', response.download_url);
                        $('#pdfPreviewModal').modal('show');
                    } else {
                        alert('Error: ' + (response.message || 'Unable to generate PDF preview.'));
                    }
                },
                error: function(xhr) {
                    $('#loadingOverlay').hide();
                    let errMsg = 'Failed to generate PDF.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    alert('Error: ' + errMsg);
                }
            });
        });
    });

    // 11. Save to Database (Matches LUX exactly)
    $('.btn-save-db').on('click', function(e) {
        e.preventDefault();
        if (!$('#order_id').val() && !$('#task_id').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'Pending Task Required',
                text: 'Please search and select a Pending Task before saving the certificate.',
                confirmButtonColor: '#2563eb'
            });
            return false;
        }
        promptSoundLogoOptions((leftLogo, rightLogo, headerTitle, watermark) => {
            $('#loadingText').text('Saving Certificate to Database...');
            $('#loadingOverlay').css('display', 'flex');

            const formData = new FormData($('#soundCertForm')[0]);
            formData.set('include_left_logo', leftLogo);
            formData.set('include_right_logo', rightLogo);
            if (headerTitle !== undefined) formData.set('include_header_title', headerTitle);
            formData.set('include_watermark', watermark);

            $.ajax({
                url: "{{ route('sound.save') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#loadingOverlay').hide();
                    if (response.success) {
                        CertAuditTracker.addEvent('Certificate Saved to Database', 'Certificate #' + response.cert_number + ' recorded', 'fa-save', 'success', '#d4edda');
                        alert('Certificate #' + response.cert_number + ' saved successfully!');
                        if (response.preview_url) {
                            $('#pdfPreviewFrame').attr('src', response.preview_url);
                            $('#pdfDownloadBtn').attr('href', response.download_url);
                            $('#pdfPreviewModal').modal('show');
                        }
                    } else {
                        alert('Error: ' + (response.message || 'Unable to save certificate.'));
                    }
                },
                error: function(xhr) {
                    $('#loadingOverlay').hide();
                    let errMsg = 'Failed to save certificate.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    alert('Error: ' + errMsg);
                }
            });
        });
    });

    // Range builder sync
    $('.range-builder').on('input', function() {
        const min = $('#range_min').val();
        const max = $('#range_max').val();
        const unit = $('#range_unit').val();
        const full = `${min} to ${max} ${unit}`;
        $('#rangeDisplayPreview').text(full);
        $('#range_full').val(full);
    });
});
</script>
@endpush
@endsection
