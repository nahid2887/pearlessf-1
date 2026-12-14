{{-- resources/views/certificates/tachometer/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Tachometer Calibration Certificate')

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

<!-- Top Section Header (Identical to SOUND / LUX) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="card-title font-weight-bold" style="color: #0f766e;">
                    <i class="fas fa-certificate"></i> Digital Tachometer Calibration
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
                <form id="tachometerCertificateForm" method="POST" action="{{ route('tachometer.preview') }}" autocomplete="off">
                    @csrf
                    <input type="hidden" name="certificate_id" id="certificate_id" value="">

                    <!-- SECTION 1: General Information (Identical to SOUND) -->
                    <div class="section-card shadow-sm">
                        <div class="section-header">
                            <i class="fas fa-info-circle mr-1"></i> General Information
                        </div>
                        <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="required font-weight-bold text-dark">Certificate No</label>
                                <input type="text" name="certificate_number" id="certificate_number" class="form-control font-weight-bold font-monospace" style="background:#f8fafc;" readonly placeholder="PCSL-YYMMDD-XXXXX-YYYY">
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
                                <label class="required font-weight-bold text-dark">Date of Calibration</label>
                                <input type="date" name="calibration_date" id="calibration_date" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="required font-weight-bold text-dark">Date of Issue</label>
                                <input type="date" name="issue_date" id="issue_date" class="form-control" value="{{ date('Y-m-d', strtotime('+2 days')) }}">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="required font-weight-bold text-dark">Recom. Due Date</label>
                                <input type="date" name="next_calibration_date" id="next_calibration_date" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- SECTION 2: CUSTOMER & ORDER DETAILS          -->
                <!-- ============================================ -->
                <div class="section-card shadow-sm mb-4">
                    <div class="section-header">
                        <span class="font-weight-bold"><i class="fas fa-building mr-2 text-primary"></i> 2. Customer &amp; Order Details</span>
                    </div>
                    <div class="card-body bg-white p-4">
                        <div class="row">
                            <!-- Left: Order Search & Company -->
                            <div class="col-md-6">
                                <div class="form-group p-3 rounded border" style="background-color: #f8fafc;">
                                    <label for="order_id" class="font-weight-bold text-primary mb-1">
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
                                    <small class="text-muted d-block mt-1"><i class="fas fa-info-circle text-info"></i> Search by typing task name, order # or company. Only tasks without generated certificates are shown.</small>
                                </div>

                                <div class="form-group">
                                    <label class="required font-weight-bold text-dark">Company / Customer Name</label>
                                    <select name="company_id" id="company_id" class="form-control select2" data-placeholder="Search or select company..." required>
                                        <option value=""></option>
                                        @foreach($companies as $comp)
                                            <option value="{{ $comp->id }}"
                                                    data-name="{{ $comp->name }}"
                                                    data-address="{{ $comp->full_address ?? $comp->address }}"
                                                    {{ request('company_id') == $comp->id ? 'selected' : '' }}>
                                                {{ $comp->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="company_name" id="company_name" value="">
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">Company Address</label>
                                    <input type="text" name="company_address" id="company_address" class="form-control" placeholder="Company Address will auto-fill">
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
                                            <option value="onsite" selected>Onsite</option>
                                            <option value="location">Inhouse</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold text-dark">Cond. On Receipt</label>
                                        <select name="condition_on_receipt" class="form-control">
                                            <option value="Good" selected>Good</option>
                                            <option value="Satisfactory">Satisfactory</option>
                                            <option value="Damaged">Damaged</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold text-dark">Location</label>
                                        <input type="text" name="location" id="location" class="form-control" value="" placeholder="Test Location">
                                    </div>
                                </div>

                                <!-- Dynamic Challan Row (Visible when Inhouse) -->
                                <div class="row" id="locationFields" style="display:none;">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold text-dark">Challan No</label>
                                        <input type="text" name="challan_no" id="challan_no" class="form-control" value="PCSL/CH/001" placeholder="Enter Challan Number">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold text-dark">Challan Date</label>
                                        <input type="date" name="challan_date" id="challan_date" class="form-control" value="{{ date('Y-m-d', strtotime('-2 days')) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- SECTION 3: DETAILS OF UNIT UNDER CALIBRATION -->
                <!-- ============================================ -->
                <div class="section-card shadow-sm mb-4">
                    <div class="section-header">
                        <span class="font-weight-bold"><i class="fas fa-microscope mr-2 text-primary"></i> 3. Details of Unit Under Calibration (UUC)</span>
                    </div>
                    <div class="card-body bg-white p-4">
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="required font-weight-bold text-dark">Description</label>
                                <input type="text" name="equipment_name" id="equipment_name" class="form-control font-weight-bold" value="Digital Tachometer">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Make</label>
                                <input type="text" name="make" id="make" class="form-control" value="CEM">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Model No.</label>
                                <input type="text" name="model_no" id="model_no" class="form-control" value="DT-8850">
                            </div>
                        </div>

                        <!-- Range and Least Count -->
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold text-dark">Range Min (rpm)</label>
                                <input type="number" step="any" name="range_min" id="range_min" class="form-control range-builder" value="5">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold text-dark">Range Max (rpm)</label>
                                <input type="number" step="any" name="range_max" id="range_max" class="form-control range-builder" value="99999">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-dark">Full Range Description</label>
                                <input type="text" name="range" id="range_full" class="form-control font-weight-bold bg-light" value="5 to 99999 rpm" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Least Count</label>
                                <input type="text" name="least_count" id="least_count" class="form-control" value="0.1 rpm upto 999.9 rpm then 1 rpm">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Serial No.</label>
                                <input type="text" name="serial_no" id="serial_no" class="form-control" value="150500527">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Identification No.</label>
                                <input type="text" name="identification_no" id="identification_no" class="form-control" value="TAC-01">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Accuracy</label>
                                <input type="text" name="accuracy" class="form-control" value="± 0.05%">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-primary">
                                    <i class="fas fa-book-bookmark mr-1"></i> Reference Standard (From DB)
                                </label>
                                <select id="refStandardSelect" name="ref_standard_id" class="form-control select2">
                                    <option value="">-- Choose Reference Standard --</option>
                                    @foreach($referenceStandards as $ref)
                                        <option value="{{ $ref->id }}"
                                                data-ref-standard="{{ $ref->reference_standard }}"
                                                data-work-instruction="{{ $ref->work_instruction_number }}"
                                                {{ $ref->reference_standard == 'IS:12508 :1988' || $ref->work_instruction_number == 'SP-01' ? 'selected' : '' }}>
                                            {{ $ref->reference_standard }} ({{ $ref->work_instruction_number }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="reference_standard" id="reference_standard_input" value="IS:12508 :1988">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Work Instruction No.</label>
                                <input type="text" name="work_instruction_no" id="work_instruction_no_input" class="form-control font-weight-bold text-primary" style="background:#f8fafc;" value="SP-01">
                                <small class="text-muted d-block">Auto-populated from Reference Standard</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- SECTION 4: DETAILS OF STANDARD USED          -->
                <!-- ============================================ -->
                <div class="section-card shadow-sm mb-4">
                    <div class="section-header d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold"><i class="fas fa-balance-scale mr-2 text-primary"></i> 4. Details of Standard Used (Master Calibrator)</span>
                        <a href="{{ route('standards.tachometer.index') }}" target="_blank" class="badge badge-light text-primary border font-weight-bold">
                            <i class="fas fa-external-link-alt mr-1"></i> Manage Standards DB
                        </a>
                    </div>
                    <div class="card-body bg-white p-4">
                        <div class="p-3 mb-3 rounded border" style="background-color: #f8fafc;">
                            <!-- SINGLE ROW FOR STANDARD FROM DATABASE, MASTER NAME, SR NO, VALID UPTO, TRACEABILITY -->
                            <div class="row align-items-end">
                                <div class="col-md-3 form-group mb-md-0">
                                    <label class="font-weight-bold text-primary mb-1">
                                        <i class="fas fa-database mr-1"></i> Select Standard from Database
                                    </label>
                                    <select id="standardMasterSelect" class="form-control form-control-sm select2">
                                        <option value="">-- Choose Standard --</option>
                                        @forelse($standards as $std)
                                            <option value="{{ $std->id }}"
                                                    data-name="{{ $std->name }}"
                                                    data-sr="{{ $std->sr_id_no }}"
                                                    data-valid="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                    data-trace="{{ $std->traceability }}"
                                                    data-unc="{{ $std->expanded_uncertainty }}"
                                                    data-accuracy="{{ $std->accuracy }}"
                                                    data-wi="{{ $std->cal_procedure }}"
                                                    data-ref="{{ $std->ref_standard }}"
                                                    {{ $loop->first ? 'selected' : '' }}>
                                                {{ $std->name }} - {{ $std->sr_id_no }}
                                            </option>
                                        @empty
                                            <option value=""
                                                    data-name="Digital Tachometer"
                                                    data-sr="21118263 / PCSL_ET_35"
                                                    data-valid="2026-10-24"
                                                    data-trace="Transcal Technologies LLP"
                                                    data-unc="0.52"
                                                    data-accuracy="0.05"
                                                    data-wi="SP-01"
                                                    data-ref="IS:12508 :1988"
                                                    selected>
                                                Digital Tachometer (21118263 / PCSL_ET_35)
                                            </option>
                                        @endforelse
                                    </select>
                                </div>
                                <div class="col-md-3 form-group mb-md-0">
                                    <label class="font-weight-bold text-dark mb-1">Master Calibrator Name</label>
                                    <select class="form-control form-control-sm select2" id="std_name_select">
                                        <option value="">-- Select Calibrator Name --</option>
                                        @foreach($standards as $std)
                                            <option value="{{ $std->id }}"
                                                    data-name="{{ $std->name }}"
                                                    data-sr="{{ $std->sr_id_no }}"
                                                    data-valid="{{ $std->valid_upto ? $std->valid_upto->format('Y-m-d') : '' }}"
                                                    data-trace="{{ $std->traceability }}"
                                                    data-unc="{{ $std->expanded_uncertainty }}"
                                                    data-accuracy="{{ $std->accuracy }}"
                                                    data-wi="{{ $std->cal_procedure }}"
                                                    data-ref="{{ $std->ref_standard }}"
                                                    {{ $loop->first ? 'selected' : '' }}>
                                                {{ $std->name }}
                                            </option>
                                        @endforeach
                                        @if($standards->isEmpty())
                                            <option value=""
                                                    data-name="Digital Tachometer"
                                                    data-sr="21118263 / PCSL_ET_35"
                                                    data-valid="2026-10-24"
                                                    data-trace="Transcal Technologies LLP"
                                                    data-unc="0.52"
                                                    data-accuracy="0.05"
                                                    data-wi="SP-01"
                                                    data-ref="IS:12508 :1988"
                                                    selected>
                                                Digital Tachometer
                                            </option>
                                        @endif
                                    </select>
                                    <input type="hidden" name="standard_instruments[0][name]" id="std_name_input" value="{{ $standards->first()->name ?? 'Digital Tachometer' }}">
                                    <input type="hidden" name="standard_instruments[0][standard_id]" id="std_id_hidden" value="{{ $standards->first()->id ?? '' }}">
                                </div>
                                <div class="col-md-2 form-group mb-md-0">
                                    <label class="font-weight-bold text-dark mb-1">Sr. No. / ID No.</label>
                                    <input type="text" name="standard_instruments[0][sr_id]" id="std_sr_id" class="form-control form-control-sm font-monospace font-weight-bold" value="{{ $standards->first()->sr_id_no ?? '21118263 / PCSL_ET_35' }}">
                                </div>
                                <div class="col-md-2 form-group mb-md-0">
                                    <label class="font-weight-bold text-dark mb-1">Valid Upto</label>
                                    <input type="date" name="standard_instruments[0][valid_upto]" id="std_valid_upto" class="form-control form-control-sm font-weight-bold" value="{{ $standards->first() && $standards->first()->valid_upto ? $standards->first()->valid_upto->format('Y-m-d') : '2026-10-24' }}">
                                </div>
                                <div class="col-md-2 form-group mb-md-0">
                                    <label class="font-weight-bold text-dark mb-1">Traceability</label>
                                    <input type="text" name="standard_instruments[0][traceability]" id="std_traceability" class="form-control form-control-sm font-weight-bold" value="{{ $standards->first()->traceability ?? 'Transcal Technologies LLP' }}">
                                </div>
                            </div>
                        </div>

                        <!-- Environmental Conditions -->
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-dark">Ambient Temperature (°C)</label>
                                <input type="text" name="ambient_temperature" id="ambient_temperature" class="form-control" value="20.3°C">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-dark">Relative Humidity (% RH)</label>
                                <input type="text" name="ambient_humidity" id="ambient_humidity" class="form-control" value="55.0% RH">
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- UNCERTAINTY BUDGET SUMMARY BOX (AFTER STANDARD) -->
                        <!-- ============================================ -->
                        <div class="p-3 mt-3 rounded border" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-color: #86efac !important;">
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <div>
                                    <h6 class="font-weight-bold text-success mb-1">
                                        <i class="fas fa-calculator mr-1"></i> Uncertainty Budget Summary (Speed / Tachometer @ BAB / ISO GUM Standard)
                                    </h6>
                                    <p class="small text-muted mb-0">
                                        Formula: Combined $U_c = \sqrt{u_1^2 + u_2^2 + u_3^2 + u_4^2 + u_A^2}$ &nbsp;|&nbsp;
                                        Coverage Factor $k = 2.0$ &nbsp;|&nbsp; Confidence Level = 95.45% &nbsp;|&nbsp; 3-Reading Averaging
                                    </p>
                                </div>
                                <div class="text-right mt-2 mt-sm-0">
                                    <span class="badge badge-success px-3 py-2 font-weight-bold shadow-sm" style="font-size: 15px;" id="statSummaryUnc">
                                        ± 1.03 rpm
                                    </span>
                                    <div class="small text-muted">Expanded Uncertainty ($U$ @ $k=2$)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- CERTIFICATE STATUS CARD (AFTER STANDARD USED)-->
                <!-- ============================================ -->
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
                                <strong class="text-primary font-weight-bold" style="font-size: 14px;">Tachometer (Speed)</strong>
                            </div>
                            <div class="col-md-2 col-6 border-right mb-2 mb-md-0 py-2">
                                <span class="text-muted small d-block font-weight-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Test Points:</span>
                                <strong class="text-dark font-weight-bold" style="font-size: 15px;" id="statTotalPointsStatus">6</strong>
                            </div>
                            <div class="col-md-2 col-6 border-right mb-2 mb-md-0 py-2">
                                <span class="text-muted small d-block font-weight-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Max Error:</span>
                                <strong class="text-danger font-weight-bold" style="font-size: 15px;" id="statMaxErrorStatus">6.3 rpm</strong>
                            </div>
                            <div class="col-md-3 col-6 border-right mb-2 mb-md-0 py-2">
                                <span class="text-muted small d-block font-weight-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Max Uncertainty:</span>
                                <strong class="text-success font-weight-bold" style="font-size: 15px;" id="statExpandedUncStatus">± 1.03 rpm</strong>
                            </div>
                            <div class="col-md-2 col-12 py-2">
                                <span class="text-muted small d-block font-weight-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">Status:</span>
                                <span class="badge badge-success px-3 py-1 font-weight-bold mt-1" style="font-size: 12px;">Active</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- SECTION 5: CALIBRATION RESULTS TABLE         -->
                <!-- ============================================ -->
                <div class="section-card shadow-sm mb-4">
                    <div class="section-header d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold"><i class="fas fa-table mr-2 text-primary"></i> 5. Calibration Results (Speed / Tachometer Settings)</span>
                        <button type="button" class="btn btn-light btn-sm font-weight-bold text-primary btn-add-test-point" id="btnAddRow">
                            <i class="fas fa-plus mr-1"></i> Add Test Point Row
                        </button>
                    </div>
                    <div class="card-body bg-white p-4">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center mb-0" id="tachometerTestTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th rowspan="2" style="width: 3%; vertical-align: middle;">#</th>
                                        <th rowspan="2" style="width: 9%; vertical-align: middle;">Nominal<br>(rpm)</th>
                                        <th rowspan="2" style="width: 8%; vertical-align: middle;">Mode</th>
                                        <th colspan="4" style="background: #f0fdf4; color: #15803d; width: 28%;">UUC Readings (rpm)</th>
                                        <th colspan="4" style="background: #e0f2fe; color: #0369a1; width: 28%;">Standard / Master Readings (rpm)</th>
                                        <th rowspan="2" style="width: 9%; vertical-align: middle;">Error<br><span style="font-size: 10px; font-weight: normal; color: #475569;">(UUC Avg - Std Avg)</span></th>
                                        <th rowspan="2" style="width: 10%; vertical-align: middle;">Uncertainty (±)<br>(rpm)</th>
                                        <th rowspan="2" style="width: 5%; vertical-align: middle;">Action</th>
                                    </tr>
                                    <tr style="font-size: 11px;">
                                        <th style="background: #f0fdf4; color: #16a34a; width: 7%;">R1</th>
                                        <th style="background: #f0fdf4; color: #16a34a; width: 7%;">R2</th>
                                        <th style="background: #f0fdf4; color: #16a34a; width: 7%;">R3</th>
                                        <th style="background: #dcfce7; color: #15803d; font-weight: bold; width: 7%;">Avg</th>
                                        <th style="background: #f0f9ff; color: #0284c7; width: 7%;">R1</th>
                                        <th style="background: #f0f9ff; color: #0284c7; width: 7%;">R2</th>
                                        <th style="background: #f0f9ff; color: #0284c7; width: 7%;">R3</th>
                                        <th style="background: #e0f2fe; color: #0369a1; font-weight: bold; width: 7%;">Avg</th>
                                    </tr>
                                </thead>
                                <tbody id="testPointsTbody">
                                    @forelse($calculatedPoints as $idx => $pt)
                                        <tr class="point-row" data-index="{{ $idx }}">
                                            <td class="row-num font-weight-bold align-middle">{{ $idx + 1 }}</td>
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][nominal_setting]" class="form-control form-control-sm nominal-input font-weight-bold text-center" value="{{ $pt['nominal_setting'] }}" required>
                                            </td>
                                            <td>
                                                <select name="test_points[{{ $idx }}][mode]" class="form-control form-control-sm mode-input text-center">
                                                    <option value="Non Contact" {{ ($pt['mode'] ?? '') == 'Non Contact' ? 'selected' : '' }}>Non Contact</option>
                                                    <option value="Contact" {{ ($pt['mode'] ?? '') == 'Contact' ? 'selected' : '' }}>Contact</option>
                                                </select>
                                            </td>
                                            <!-- UUC Readings (User Input) -->
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][uuc_r1]" class="form-control form-control-sm uuc-r1 reading-input text-center px-1" style="min-width: 58px;" value="{{ $pt['uuc_r1'] ?? $pt['nominal_setting'] }}">
                                            </td>
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][uuc_r2]" class="form-control form-control-sm uuc-r2 reading-input text-center px-1" style="min-width: 58px;" value="{{ $pt['uuc_r2'] ?? $pt['nominal_setting'] }}">
                                            </td>
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][uuc_r3]" class="form-control form-control-sm uuc-r3 reading-input text-center px-1" style="min-width: 58px;" value="{{ $pt['uuc_r3'] ?? $pt['nominal_setting'] }}">
                                            </td>
                                            <td class="uuc-avg-cell font-weight-bold text-success align-middle" style="background-color: #f0fdf4 !important;">
                                                {{ ($pt['nominal_setting'] >= 1000) ? number_format($pt['uuc_avg'] ?? $pt['nominal_setting'], 0) : number_format($pt['uuc_avg'] ?? $pt['nominal_setting'], 1) }}
                                            </td>

                                            <!-- Standard Readings (User Input) -->
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][std_r1]" class="form-control form-control-sm std-r1 std-reading-input text-center px-1" style="min-width: 58px;" value="{{ $pt['std_r1'] ?? $pt['standard_reading'] ?? $pt['nominal_setting'] }}">
                                            </td>
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][std_r2]" class="form-control form-control-sm std-r2 std-reading-input text-center px-1" style="min-width: 58px;" value="{{ $pt['std_r2'] ?? $pt['standard_reading'] ?? $pt['nominal_setting'] }}">
                                            </td>
                                            <td>
                                                <input type="number" step="any" name="test_points[{{ $idx }}][std_r3]" class="form-control form-control-sm std-r3 std-reading-input text-center px-1" style="min-width: 58px;" value="{{ $pt['std_r3'] ?? $pt['standard_reading'] ?? $pt['nominal_setting'] }}">
                                            </td>
                                            <td class="std-avg-cell font-weight-bold text-info align-middle" style="background-color: #f0f9ff !important;">
                                                {{ ($pt['nominal_setting'] >= 1000) ? number_format($pt['std_avg'] ?? $pt['standard_reading'] ?? $pt['nominal_setting'], 0) : number_format($pt['std_avg'] ?? $pt['standard_reading'] ?? $pt['nominal_setting'], 1) }}
                                            </td>

                                            <!-- Error & Uncertainty -->
                                            <td class="error-cell font-weight-bold {{ ($pt['error'] ?? 0) >= 0 ? 'text-success' : 'text-danger' }} bg-light align-middle">
                                                {{ ($pt['error'] ?? 0) > 0 ? '+' : '' }}{{ ($pt['nominal_setting'] >= 1000) ? number_format($pt['error'] ?? 0, 0) : number_format($pt['error'] ?? 0, 1) }}
                                            </td>
                                            <td class="unc-cell font-weight-bold text-success bg-light align-middle">
                                                ± {{ number_format($pt['uncertainty'] ?? 0.52, 2) }}
                                            </td>
                                            <td class="align-middle">
                                                <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" {{ count($calculatedPoints) <= 1 ? 'disabled' : '' }}>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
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

                <!-- ============================================ -->
                <!-- SECTION 6: REMARKS                           -->
                <!-- ============================================ -->
                <div class="section-card shadow-sm mb-4">
                    <div class="section-header d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold"><i class="fas fa-comment-alt mr-2 text-primary"></i> 6. Remarks</span>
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

                <!-- ============================================ -->
                <!-- SECTION 7: NOTES                             -->
                <!-- ============================================ -->
                <div class="section-card shadow-sm mb-4">
                    <div class="section-header d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold"><i class="fas fa-sticky-note mr-2 text-primary"></i> 7. Notes</span>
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

                <!-- ============================================ -->
                <!-- SECTION 8: SIGNATURES                        -->
                <!-- ============================================ -->
                <div class="section-card shadow-sm mb-4">
                    <div class="section-header">
                        <span class="font-weight-bold"><i class="fas fa-signature mr-2 text-primary"></i> 8. Certification Signatures &amp; Approval</span>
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

                    <!-- Bottom Action Controls with Save to Database button (Identical to SOUND) -->
                    <div class="card shadow-sm mb-5 border-0" style="border-radius: 8px;">
                        <div class="card-body d-flex justify-content-end align-items-center py-3">
                            <a href="{{ route('certificates.home') }}" class="btn btn-secondary mr-3 font-weight-bold">
                                <i class="fas fa-times mr-1"></i> Cancel
                            </a>
                            <button type="button" class="btn btn-success mr-2 font-weight-bold btn-save-db" id="btnSaveToDb">
                                <i class="fas fa-database mr-1"></i> Save to Database
                            </button>
                            <button type="submit" class="btn btn-primary font-weight-bold btn-generate-pdf" id="btnGeneratePdf">
                                <i class="fas fa-file-pdf mr-1"></i> Generate Certificate PDF
                            </button>
                        </div>
                    </div>

                </form>
            </div>

            <!-- Right Side: Sidebar Panel (3 Cols - Matching Sound Certificate) -->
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

                    <!-- Quick Standards Reference Card -->
                    <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-primary text-white py-2 px-3">
                            <h6 class="card-title font-weight-bold mb-0" style="font-size: 13px;">
                                <i class="fas fa-tachometer-alt mr-1"></i> Tachometer Calibration Reference
                            </h6>
                        </div>
                        <div class="card-body p-3" style="font-size: 12px;">
                            <p class="text-muted mb-2"><strong>Standard:</strong> Digital Tachometer (PCSL_ET_35)</p>
                            <p class="text-muted mb-2"><strong>Master Uncertainty ($u_1$):</strong> 0.26 rpm (0.52 rpm / 2)</p>
                            <p class="text-muted mb-2"><strong>Master Error ($u_2$):</strong> 0.029 rpm (0.05 / &radic;3)</p>
                            <p class="text-muted mb-2"><strong>Resolution UUC ($u_4$):</strong> 0.029 rpm (0.1 / 2&radic;3)</p>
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

<!-- PDF Preview Modal (Matching SOUND Standard 90vw x 90vh) -->
<div class="modal fade" id="pdfPreviewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 90vw; height: 90vh;">
        <div class="modal-content" style="height: 100%;">
            <div class="modal-header bg-primary text-white py-2">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-file-pdf mr-2"></i> Tachometer Calibration Certificate Preview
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
<script>
    // REAL-TIME AUDIT LOG TRACKER (Identical to SOUND)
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
                $('#badgeCertNum').text(certNum);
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

    // 2. Order Link Select2 Handler
    $('#order_id').on('change', function() {
        const opt = $(this).find(':selected');
        if (opt.val()) {
            const compId = opt.data('company-id');
            const compName = opt.data('company-name');
            const compAddr = opt.data('company-address');
            const taskId = opt.attr('data-task-id') || opt.data('task-id');
            const receiptNo = opt.data('receipt-no');
            const challanNo = opt.data('challan-no');
            const challanDate = opt.data('challan-date');
            const certNum = opt.data('cert-num');

            $('#task_id').val(taskId || '');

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

            CertAuditTracker.addEvent('Order Linked', 'Linked Order #' + opt.val() + ' (' + (compName || 'Client') + ')', 'fa-link', 'primary', '#cff4fc');
            generateCertNumber();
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

    // 4. Standard from DB Sync & Selection
    function populateStandardData(opt) {
        if (!opt || !opt.length) return;
        const stdId = opt.val();
        const stdName = opt.data('name') || opt.text().trim();
        const srId = opt.data('sr') || opt.data('sr-id') || '';
        const validUpto = opt.data('valid') || opt.data('valid-upto') || '';
        const traceability = opt.data('trace') || opt.data('traceability') || '';
        const wi = opt.data('wi') || opt.data('procedure') || 'SP-01';
        const ref = opt.data('ref') || opt.data('ref-std') || 'IS:12508 :1988';

        if (stdName) $('#std_name_input').val(stdName);
        if (stdId) $('#std_id_hidden').val(stdId);
        if (srId) $('#std_sr_id').val(srId);
        if (validUpto) $('#std_valid_upto').val(validUpto);
        if (traceability) $('#std_traceability').val(traceability);
        if (wi) $('#work_instruction_no_input').val(wi);
        if (ref) $('#reference_standard_input').val(ref);

        CertAuditTracker.addEvent('Master Standard Selected', stdName + (srId ? ' (' + srId + ')' : ''), 'fa-balance-scale', 'success', '#d1fae5');
        recalcAllRows();
    }

    $('#standardMasterSelect').on('change', function() {
        const val = $(this).val();
        const opt = $(this).find(':selected');
        if (val) {
            $('#std_name_select').val(val).trigger('change.select2');
            populateStandardData(opt);
        }
    });

    $('#std_name_select').on('change', function() {
        const val = $(this).val();
        const opt = $(this).find(':selected');
        if (val) {
            $('#standardMasterSelect').val(val).trigger('change.select2');
            populateStandardData(opt);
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

    // 5. Range Builder
    $('.range-builder').on('input', function() {
        const min = $('#range_min').val();
        const max = $('#range_max').val();
        $('#range_full').val(`${min} to ${max} rpm`);
    });

    // Student's t-table lookup (95.45% Confidence Level)
    const tTable = {
        1: 12.71, 2: 4.30, 3: 3.18, 4: 2.78, 5: 2.57, 6: 2.45, 7: 2.36, 8: 2.31, 9: 2.26,
        10: 2.23, 11: 2.20, 12: 2.18, 13: 2.16, 14: 2.14, 15: 2.13, 16: 2.12, 17: 2.11,
        18: 2.10, 19: 2.09, 20: 2.09, 21: 2.06, 22: 2.06, 23: 2.06, 24: 2.06, 25: 2.06,
        26: 2.04, 27: 2.04, 28: 2.04, 29: 2.04, 30: 2.04
    };

    function getReferenceParameters(uucAvg, stdAvg, nominal) {
        const val = (uucAvg && uucAvg > 0) ? uucAvg : ((nominal && nominal > 0) ? nominal : (stdAvg || 0));
        const rounded = Math.round(val);
        if (val <= 10.0 || rounded <= 10 || (nominal && nominal <= 10)) {
            return { sheet: 'RPM 10(NC)', master_unc: 0.52, master_acc: 0.05, master_res: 0.1, uuc_lc: 0.1 };
        } else if (val <= 100.0 || rounded <= 100 || (nominal && nominal <= 100)) {
            return { sheet: 'RPM 100(NC)', master_unc: 0.38, master_acc: 0.05, master_res: 0.1, uuc_lc: 0.1 };
        } else if (val <= 500.0 || rounded <= 500 || (nominal && nominal <= 500)) {
            return { sheet: '500rpm', master_unc: 1.20, master_acc: 0.05, master_res: 0.1, uuc_lc: 0.1 };
        } else if (val <= 1000.0 || rounded <= 1000 || (nominal && nominal <= 1000) || (val <= 1005.0 && nominal == 1000)) {
            return { sheet: 'RPM 1000(NC)', master_unc: 0.24, master_acc: 0.05, master_res: 0.1, uuc_lc: 1.0 };
        } else if (val <= 9999.0 || (nominal && nominal <= 5000) || (val >= 4999.0 && val <= 9999.0)) {
            return { sheet: 'RPM 5000(NC)', master_unc: 3.00, master_acc: 1.00, master_res: 0.1, uuc_lc: 1.0 };
        } else { // >= 10000 (RPM 10000(NC))
            return { sheet: 'RPM 10000(NC)', master_unc: 5.00, master_acc: 0.50, master_res: 0.1, uuc_lc: 1.0 };
        }
    }

    // 6. Test Points Math Engine & Calculations
    function recalcRow(row) {
        const nom = parseFloat(row.find('.nominal-input').val()) || 10.0;

        // Standard readings (User inputs)
        const std1 = parseFloat(row.find('.std-r1').val());
        const std2 = parseFloat(row.find('.std-r2').val());
        const std3 = parseFloat(row.find('.std-r3').val());
        const stdVals = [];
        if (!isNaN(std1)) stdVals.push(std1);
        if (!isNaN(std2)) stdVals.push(std2);
        if (!isNaN(std3)) stdVals.push(std3);
        const rawStdAvg = stdVals.length > 0 ? stdVals.reduce((a, b) => a + b, 0) / stdVals.length : nom;

        // UUC readings (User inputs)
        const uuc1 = parseFloat(row.find('.uuc-r1').val());
        const uuc2 = parseFloat(row.find('.uuc-r2').val());
        const uuc3 = parseFloat(row.find('.uuc-r3').val());
        const uucVals = [];
        if (!isNaN(uuc1)) uucVals.push(uuc1);
        if (!isNaN(uuc2)) uucVals.push(uuc2);
        if (!isNaN(uuc3)) uucVals.push(uuc3);
        const rawUucAvg = uucVals.length > 0 ? uucVals.reduce((a, b) => a + b, 0) / uucVals.length : rawStdAvg;

        // If >= 1000 rpm (LC = 1 rpm), averages are full whole numbers (ceil: e.g. 1001.3 -> 1002)
        const isWhole = (nom >= 1000 || rawUucAvg >= 1000 || rawStdAvg >= 1000);
        const stdAvg = isWhole ? Math.ceil(rawStdAvg) : rawStdAvg;
        const uucAvg = isWhole ? Math.ceil(rawUucAvg) : rawUucAvg;

        const error = uucAvg - stdAvg;

        row.find('.std-avg-cell').text(isWhole ? stdAvg.toFixed(0) : stdAvg.toFixed(1));
        row.find('.uuc-avg-cell').text(isWhole ? uucAvg.toFixed(0) : uucAvg.toFixed(1));

        const errText = (error > 0 ? '+' : '') + (isWhole ? error.toFixed(0) : error.toFixed(1));
        row.find('.error-cell').text(errText);
        if (error >= 0) {
            row.find('.error-cell').removeClass('text-danger').addClass('text-success');
        } else {
            row.find('.error-cell').removeClass('text-success').addClass('text-danger');
        }

        // Type B from Reference Sheet parameters (based on max(Avg UUC, Avg Std))
        const refParams = getReferenceParameters(uucAvg, stdAvg, nom);

        // Type A from UUC readings
        // For RPM 5000(NC) and RPM 10(NC), Excel template uses 5 rows [r1, r2, r3, nominal, nominal]
        let typeAVals = [...uucVals];
        if (refParams.sheet === 'RPM 5000(NC)') {
            const nomVal = nom > 0 ? nom : 5000.0;
            typeAVals = [...uucVals, nomVal, nomVal];
        } else if (refParams.sheet === 'RPM 10(NC)') {
            const nomVal = nom > 0 ? nom : 10.0;
            typeAVals = [...uucVals, nomVal, nomVal];
        }

        let typeA = 0.0;
        if (typeAVals.length >= 2) {
            const avgTypeA = typeAVals.reduce((acc, v) => acc + v, 0) / typeAVals.length;
            const sumSq = typeAVals.reduce((acc, v) => acc + Math.pow(v - avgTypeA, 2), 0);
            const s = Math.sqrt(sumSq / (typeAVals.length - 1));
            typeA = s / Math.sqrt(typeAVals.length);
        }

        const u1 = refParams.master_unc / 2.0;
        const u2 = refParams.master_acc / Math.sqrt(3.0);
        const u9 = (0.1 / 2.0) / Math.sqrt(3.0); // 0.0288675
        const u3 = (refParams.uuc_lc * 0.5) / Math.sqrt(3.0);

        // Combined Uncertainty
        const uc = Math.sqrt(Math.pow(u1, 2) + Math.pow(u2, 2) + Math.pow(u9, 2) + Math.pow(u3, 2) + Math.pow(typeA, 2));

        // Welch-Satterthwaite Effective DOF
        let veff = 999999.0;
        if (typeA > 0.000001) {
            veff = Math.pow(uc, 4) / (Math.pow(typeA, 4) / 9.0);
        }

        const k = 2.0;
        const expanded = uc * k;

        row.find('.unc-cell').text('± ' + expanded.toFixed(2));
        updateSummaryStats();
    }

    function recalcAllRows() {
        $('#tachometerTestTable .point-row').each(function() {
            recalcRow($(this));
        });
    }

    function updateSummaryStats() {
        let maxErr = 0.0;
        let maxUnc = 0.52;
        const rows = $('#tachometerTestTable .point-row');
        $('#statTotalPoints').text(rows.length);
        $('#statTotalPointsStatus').text(rows.length);

        rows.each(function() {
            const errStr = $(this).find('.error-cell').text().replace('+', '');
            const uncStr = $(this).find('.unc-cell').text().replace('±', '').trim();
            const err = Math.abs(parseFloat(errStr) || 0.0);
            const unc = parseFloat(uncStr) || 0.52;
            if (err > maxErr) maxErr = err;
            if (unc > maxUnc) maxUnc = unc;
        });

        $('#statMaxError').text(maxErr.toFixed(1) + ' rpm');
        $('#statMaxErrorStatus').text(maxErr.toFixed(1) + ' rpm');
        $('#statExpandedUnc').text('± ' + maxUnc.toFixed(2) + ' rpm');
        $('#statExpandedUncStatus').text('± ' + maxUnc.toFixed(2) + ' rpm');
        $('#statSummaryUnc').text('± ' + maxUnc.toFixed(2) + ' rpm');
    }

    // 7. Add Setting / Test Point Row
    $(document).on('click', '#btnAddRow, #btnAddRowBottom, .btn-add-test-point', function() {
        const tbody = $('#testPointsTbody');
        const count = tbody.find('.point-row').length;
        const presetNoms = [10.0, 100.0, 500.0, 1000.0, 5000.0, 10000.0, 20000.0];
        const newNom = count < presetNoms.length ? presetNoms[count] : 1000.0 * (count + 1);

        const newRow = `
            <tr class="point-row" data-index="${count}">
                <td class="row-num font-weight-bold align-middle">${count + 1}</td>
                <td>
                    <input type="number" step="any" name="test_points[${count}][nominal_setting]" class="form-control form-control-sm nominal-input font-weight-bold text-center" value="${newNom}" required>
                </td>
                <td>
                    <select name="test_points[${count}][mode]" class="form-control form-control-sm mode-input text-center">
                        <option value="Non Contact" selected>Non Contact</option>
                        <option value="Contact">Contact</option>
                    </select>
                </td>
                <!-- UUC Readings (User Input) -->
                <td>
                    <input type="number" step="any" name="test_points[${count}][uuc_r1]" class="form-control form-control-sm uuc-r1 reading-input text-center px-1" style="min-width: 58px;" value="${newNom}">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${count}][uuc_r2]" class="form-control form-control-sm uuc-r2 reading-input text-center px-1" style="min-width: 58px;" value="${newNom}">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${count}][uuc_r3]" class="form-control form-control-sm uuc-r3 reading-input text-center px-1" style="min-width: 58px;" value="${newNom}">
                </td>
                <td class="uuc-avg-cell font-weight-bold text-success align-middle" style="background-color: #f0fdf4 !important;">
                    ${newNom.toFixed(1)}
                </td>

                <!-- Standard Readings (User Input) -->
                <td>
                    <input type="number" step="any" name="test_points[${count}][std_r1]" class="form-control form-control-sm std-r1 std-reading-input text-center px-1" style="min-width: 58px;" value="${newNom}">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${count}][std_r2]" class="form-control form-control-sm std-r2 std-reading-input text-center px-1" style="min-width: 58px;" value="${newNom}">
                </td>
                <td>
                    <input type="number" step="any" name="test_points[${count}][std_r3]" class="form-control form-control-sm std-r3 std-reading-input text-center px-1" style="min-width: 58px;" value="${newNom}">
                </td>
                <td class="std-avg-cell font-weight-bold text-info align-middle" style="background-color: #f0f9ff !important;">
                    ${newNom.toFixed(1)}
                </td>

                <!-- Error & Uncertainty -->
                <td class="error-cell font-weight-bold text-success bg-light align-middle">+0.0</td>
                <td class="unc-cell font-weight-bold text-success bg-light align-middle">± 0.52</td>
                <td class="align-middle">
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
        CertAuditTracker.addEvent('Test Setting Added', 'Point #' + (count + 1) + ' (' + newNom + ' rpm)', 'fa-plus', 'info', '#e0f2fe');
    });

    $(document).on('input change', '.nominal-input, .std-reading-input, .reading-input', function() {
        const row = $(this).closest('.point-row');
        recalcRow(row);
    });

    $(document).on('click', '.btn-remove-row', function() {
        const tbody = $('#testPointsTbody');
        if (tbody.find('.point-row').length > 1) {
            $(this).closest('.point-row').remove();
            tbody.find('.point-row').each(function(idx) {
                $(this).attr('data-index', idx);
                $(this).find('.row-num').text(idx + 1);
                $(this).find('input, select').each(function() {
                    const name = $(this).attr('name');
                    if (name) {
                        $(this).attr('name', name.replace(/test_points\[\d+\]/, `test_points[${idx}]`));
                    }
                });
            });
            if (tbody.find('.point-row').length === 1) {
                tbody.find('.btn-remove-row').prop('disabled', true);
            }
            updateSummaryStats();
            CertAuditTracker.addEvent('Test Setting Removed', 'Point row removed', 'fa-minus', 'warning', '#fef3c7');
        }
    });

    // 8. Remarks Management
    $('#btnAddRemark').on('click', function() {
        const container = $('#remarksContainer');
        const count = container.find('.remark-row').length + 1;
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
        container.append(html);
        CertAuditTracker.addEvent('Remark Added', 'Line #' + count, 'fa-comment', 'info', '#f0f9ff');
    });

    $(document).on('click', '.btn-remove-remark', function() {
        $(this).closest('.remark-row').remove();
        $('#remarksContainer .remark-row').each(function(idx) {
            $(this).find('.remark-num').text(idx + 1);
        });
    });

    // 9. Notes Management
    $('#btnAddNote').on('click', function() {
        const container = $('#notesContainer');
        const count = container.find('.note-row').length + 1;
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
        container.append(html);
        CertAuditTracker.addEvent('Note Added', 'Line #' + count, 'fa-sticky-note', 'info', '#f0f9ff');
    });

    $(document).on('click', '.btn-remove-note', function() {
        $(this).closest('.note-row').remove();
        $('#notesContainer .note-row').each(function(idx) {
            $(this).find('.note-num').text(idx + 1);
        });
    });

    // 10. Generate PDF Preview & Save Handlers with Logo & Title Options
    function promptLogoOptions(callback) {
        Swal.fire({
            title: '<i class="fas fa-images text-primary mr-2"></i> PDF Header & Watermark Options',
            html: `
                <p class="text-muted small mb-3">Choose which header elements & watermark to display on the generated certificate PDF:</p>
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
            confirmButtonColor: '#0f766e',
            cancelButtonColor: '#64748b',
            focusConfirm: false,
            preConfirm: () => {
                return {
                    leftLogo: document.getElementById('swal_left_logo').checked ? '1' : '0',
                    rightLogo: document.getElementById('swal_right_logo').checked ? '1' : '0',
                    headerTitle: document.getElementById('swal_header_title').checked ? '1' : '0',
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
        const orderId = $('#order_id').val();
        const taskId = $('#task_id').val();
        if (!orderId && !taskId) {
            Swal.fire({
                icon: 'warning',
                title: 'Pending Task Required',
                text: 'Please search and select a Pending Task before generating the certificate.',
                confirmButtonColor: '#2563eb'
            });
            return false;
        }

        const form = document.getElementById('tachometerCertificateForm');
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

        const url = isSave ? "{{ route('tachometer.save') }}" : "{{ route('tachometer.preview') }}";

        Swal.fire({
            title: isSave ? 'Saving to Database...' : 'Generating PDF Preview...',
            html: '<p class="text-muted small">Please wait while the Tachometer Calibration Certificate is compiled.</p>',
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
                        CertAuditTracker.addEvent('Certificate Saved', 'Cert #' + res.cert_number + ' saved to database', 'fa-save', 'success', '#d1fae5');
                        toastr.success('Certificate saved to database successfully!');
                    } else {
                        CertAuditTracker.addEvent('PDF Generated', 'Preview loaded for #' + res.cert_number, 'fa-file-pdf', 'primary', '#e0f2fe');
                    }
                } else {
                    Swal.fire('Error', res.message || 'Unable to generate certificate.', 'error');
                }
            },
            error: function(xhr) {
                Swal.close();
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Server error occurred.';
                Swal.fire('Failed', msg, 'error');
            }
        });
    }

    $(document).on('click', '#btnGeneratePdf, .btn-generate-pdf', function(e) {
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

    $('#btnResetForm').on('click', function() {
        if (confirm('Are you sure you want to reset the form to defaults?')) {
            window.location.reload();
        }
    });

    // Init
    $(document).ready(function() {
        if ($('.select2').length) {
            $('.select2').select2({ width: '100%' });
        }

        recalcAllRows();

        const activeStdOpt = $('#std_name_select option:selected');
        if (activeStdOpt.length && activeStdOpt.val()) {
            populateStandardData(activeStdOpt);
        }

        if ($('#order_id').val()) {
            $('#order_id').trigger('change');
        } else if ($('#company_id').val()) {
            $('#company_id').trigger('change');
        } else {
            generateCertNumber();
        }
        CertAuditTracker.addEvent('Session Initialized', 'Tachometer Certificate creator ready', 'fa-check', 'primary', '#e0f2fe');
    });
</script>
@endpush
