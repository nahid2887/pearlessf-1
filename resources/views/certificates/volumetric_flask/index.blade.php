{{-- resources/views/certificates/volumetric_flask/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Volumetric Flask Calibration')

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
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
        }
        .calc-summary-card {
            background: #eff6ff;
            border: 1.5px solid #bfdbfe;
            border-radius: 8px;
            padding: 15px;
        }
        .audit-log-item {
            border-left: 3px solid #2563eb;
            padding-left: 10px;
            margin-bottom: 8px;
            font-size: 11.5px;
        }
    </style>

    <!-- CONTENT HEADER (Exact Caliper Format) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title font-weight-bold" style="color: #1e40af;">
                        <i class="fas fa-certificate mr-1"></i> Volumetric Flask Calibration
                    </h1>
                    <div class="btn-group mt-2 mt-sm-0" role="group">
                        <button type="button" class="btn btn-danger font-weight-bold shadow-sm" id="btnTopGeneratePdf">
                            <i class="fas fa-file-pdf mr-1"></i> Generate PDF
                        </button>
                        <a href="{{ route('standards.volumetric_flask.index') }}" class="btn btn-primary font-weight-bold shadow-sm ml-2">
                            <i class="fas fa-balance-scale mr-1"></i> Standards Hub
                        </a>
                        <a href="{{ route('certificates.index') }}" class="btn btn-secondary font-weight-bold shadow-sm ml-2">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Certificates
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN CONTENT BODY -->
    <section class="content">
        <div class="container-fluid">
            <form id="volumetricFlaskCertificateForm" method="POST" action="{{ route('volumetric_flask.save') }}">
                @csrf
                <div class="row">
                    <!-- Left Side: Main Form (9 Cols) -->
                    <div class="col-xl-9 col-lg-8">

                        <!-- ============================================ -->
                        <!-- 0. QUICK RANGE PRESET PILLS                  -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-sliders mr-1"></i> Volumetric Flask Range Presets</span>
                                <span class="badge badge-light text-dark font-weight-bold px-3 py-1" id="activeRangeBadge">Active Range: 50 ml to 1000 ml (Multi-Point)</span>
                            </div>
                            <div class="card-body bg-light py-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div>
                                        <label class="font-weight-bold text-dark mb-0 mr-3">Preset Ranges:</label>
                                        <div class="btn-group mt-1 mt-sm-0 flex-wrap" role="group">
                                            <button type="button" class="range-pill-btn preset-btn mr-2 mb-1" data-range="50">
                                                50 ml
                                            </button>
                                            <button type="button" class="range-pill-btn preset-btn mr-2 mb-1" data-range="100">
                                                100 ml
                                            </button>
                                            <button type="button" class="range-pill-btn preset-btn mr-2 mb-1" data-range="500">
                                                500 ml
                                            </button>
                                            <button type="button" class="range-pill-btn preset-btn mr-2 mb-1" data-range="1000">
                                                1000 ml
                                            </button>
                                            <button type="button" class="range-pill-btn preset-btn mr-2 mb-1" data-range="5000">
                                                5000 ml
                                            </button>
                                            <button type="button" class="range-pill-btn preset-btn active mb-1" data-range="all">
                                                All Ranges (50 - 1000ml)
                                            </button>
                                        </div>
                                    </div>
                                    <input type="hidden" name="range_max" id="range_max" value="1000">
                                    <input type="hidden" id="category_limit" value="1000">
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
                                            <label class="required font-weight-bold">Certificate No</label>
                                            <input type="text" name="certificate_number" id="certificate_number" class="form-control font-weight-bold font-monospace text-primary" style="background:#f8fafc;" readonly placeholder="PCSL-YYMMDD-XXXXX" value="PCSL-{{ date('ymd') }}-1-5">
                                            <div class="form-check mt-1">
                                                <input type="checkbox" class="form-check-input" id="edit_cert_number">
                                                <label class="form-check-label text-muted small" for="edit_cert_number" style="cursor:pointer;">
                                                    <i class="fas fa-edit"></i> Edit certificate number manually
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Receipt No</label>
                                            <input type="text" name="receipt_no" id="receipt_no" class="form-control font-weight-bold" style="background:#f8fafc;" value="PCSL-{{ date('ymd') }}-557">
                                            <small class="text-muted">Auto format: PCSL-YYMMDD-XXXXX</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Date of Calibration</label>
                                            <input type="date" name="calibration_date" id="calibration_date" class="form-control font-weight-bold" value="{{ date('Y-m-d') }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Date of Receipt</label>
                                            <input type="date" name="receipt_date" id="receipt_date" class="form-control" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Date of Issue</label>
                                            <input type="date" name="issue_date" id="issue_date" class="form-control font-weight-bold" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Suggested Due Date</label>
                                            <input type="date" name="next_calibration_date" id="next_calibration_date" class="form-control font-weight-bold" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Calibrated At</label>
                                            <select name="calibrated_at" id="calibrated_at" class="form-control">
                                                <option value="Inhouse" selected>Inhouse (Lab)</option>
                                                <option value="Onsite">Onsite (Customer Location)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Challan No.</label>
                                            <input type="text" name="challan_no" id="challan_no" class="form-control" value="PCSL/CH/001">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Challan Date</label>
                                            <input type="date" name="challan_date" id="challan_date" class="form-control" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Condition on Receipt</label>
                                            <input type="text" name="condition_on_receipt" id="condition_on_receipt" class="form-control" value="Satisfactory">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Location / Lab</label>
                                            <input type="text" name="location" id="location" class="form-control" value="Chemical Lab-2">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 2. CUSTOMER DETAILS                          -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header">
                                <i class="fas fa-building mr-1"></i> Customer &amp; Order Information
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Select Registered Customer</label>
                                            <select name="company_id" id="company_id" class="form-control select2">
                                                <option value="">-- Choose Registered Company --</option>
                                                @foreach($companies as $comp)
                                                    <option value="{{ $comp->id }}"
                                                            data-name="{{ $comp->name }}"
                                                            data-address="{{ $comp->full_address ?? $comp->address }}">
                                                        {{ $comp->name }} ({{ $comp->code ?? 'ID: '.$comp->id }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Link Existing Order (Optional)</label>
                                            <select name="order_id" id="order_id" class="form-control select2">
                                                <option value="">-- No Linked Order --</option>
                                                @foreach($orders as $ord)
                                                    <option value="{{ $ord->id }}"
                                                            data-company-id="{{ $ord->company_id }}"
                                                            data-company-name="{{ $ord->company ? $ord->company->name : '' }}"
                                                            data-company-address="{{ $ord->company ? ($ord->company->full_address ?? $ord->company->address) : '' }}"
                                                            data-receipt-no="{{ $ord->receipt_no ?? '' }}"
                                                            data-challan-no="{{ $ord->challan_no ?? '' }}"
                                                            data-challan-date="{{ $ord->challan_date ? $ord->challan_date->format('Y-m-d') : '' }}">
                                                        Order #{{ $ord->id }} - {{ $ord->company ? $ord->company->name : 'Unknown' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Customer Name (Printed)</label>
                                            <input type="text" name="company_name" id="company_name" class="form-control font-weight-bold" value="Peerless Calibration Services Ltd." required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Customer Full Address</label>
                                            <input type="text" name="company_address" id="company_address" class="form-control" value="2F, 8C & 9C, Zoo Road, Section - 1, Mirpur, Dhaka - 1216, Bangladesh.">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 3. UNIT UNDER CALIBRATION (UUC)              -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header">
                                <i class="fas fa-vial mr-1"></i> Details of Unit Under Calibration (UUC)
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Equipment Name</label>
                                            <input type="text" name="equipment_name" id="equipment_name" class="form-control font-weight-bold" value="Volumetric Flask" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Make / Brand</label>
                                            <input type="text" name="make" id="make" class="form-control" value="Glassco">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Model No.</label>
                                            <input type="text" name="model_no" id="model_no" class="form-control" value="--">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Serial No.</label>
                                            <input type="text" name="serial_no" id="serial_no" class="form-control" value="--">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Identification / Tag No.</label>
                                            <input type="text" name="identification_no" id="identification_no" class="form-control font-monospace font-weight-bold" value="PCSL_VM_01" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Nominal Capacity / Range</label>
                                            <input type="text" name="range" id="range" class="form-control font-weight-bold text-primary" value="50 to 1000 ml" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Least Count / Class</label>
                                            <input type="text" name="least_count" id="least_count" class="form-control font-weight-bold" value="Class A">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Specified Accuracy</label>
                                            <input type="text" name="accuracy" id="accuracy" class="form-control font-weight-bold" value="± 0.4 ml">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Acceptance Criteria</label>
                                            <input type="text" name="acceptance_criteria" id="acceptance_criteria" class="form-control" value="---">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 4. DETAILS OF STANDARD USED (SAME ROW)       -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-balance-scale mr-1"></i> Details of Standard Used (Master Calibrator)</span>
                                <button type="button" class="btn btn-light btn-sm font-weight-bold" id="btnAddStandard">
                                    <i class="fas fa-plus mr-1"></i> Add Standard
                                </button>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small mb-3">
                                    Select Master Standards from the database. Master Standard Name, Sr. No. / ID No., Valid Upto, and Traceability are arranged in the same row and automatically populated.
                                </p>
                                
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
                                                <input type="text" name="standard_instruments[0][sr_id]" class="form-control form-control-sm std-srid font-monospace font-weight-bold" value="{{ $standards->first()->sr_id_no ?? 'D482641044/PCSL_MS-02' }}">
                                            </div>
                                            <div class="col-md-2 form-group mb-md-0">
                                                <label class="font-weight-bold text-dark mb-1 small">Valid Upto</label>
                                                <input type="date" name="standard_instruments[0][valid_upto]" class="form-control form-control-sm std-valid font-weight-bold" value="{{ $standards->first() && $standards->first()->valid_upto ? $standards->first()->valid_upto->format('Y-m-d') : '2026-10-30' }}">
                                            </div>
                                            <div class="col-md-2 form-group mb-md-0">
                                                <label class="font-weight-bold text-dark mb-1 small">Traceability</label>
                                                <input type="text" name="standard_instruments[0][traceability]" class="form-control form-control-sm std-trace font-weight-bold" value="{{ $standards->first()->traceability ?? 'Transcal Technologies LLP' }}">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Standard 2 (4 Wire RTD Sensor With Indicator) -->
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
                                                                {{ $std->sr_id_no == 'PCSL_TH_09' ? 'selected' : '' }}>
                                                            {{ $std->name }} ({{ $std->sr_id_no }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-group mb-md-0">
                                                <label class="font-weight-bold text-dark mb-1 small">Master Calibrator Name</label>
                                                <input type="text" name="standard_instruments[1][name]" class="form-control form-control-sm std-name font-weight-bold" value="{{ $standards->where('sr_id_no', 'PCSL_TH_09')->first()->name ?? '4 Wire RTD Sensor With Indicator' }}">
                                            </div>
                                            <div class="col-md-2 form-group mb-md-0">
                                                <label class="font-weight-bold text-dark mb-1 small">Sr. No. / ID No.</label>
                                                <input type="text" name="standard_instruments[1][sr_id]" class="form-control form-control-sm std-srid font-monospace font-weight-bold" value="PCSL_TH_09">
                                            </div>
                                            <div class="col-md-2 form-group mb-md-0">
                                                <label class="font-weight-bold text-dark mb-1 small">Valid Upto</label>
                                                <input type="date" name="standard_instruments[1][valid_upto]" class="form-control form-control-sm std-valid font-weight-bold" value="2026-10-25">
                                            </div>
                                            <div class="col-md-2 form-group mb-md-0">
                                                <label class="font-weight-bold text-dark mb-1 small">Traceability</label>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="standard_instruments[1][traceability]" class="form-control std-trace font-weight-bold" value="Transcal Technologies LLP">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-outline-danger btn-remove-standard"><i class="fas fa-trash"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ENVIRONMENTAL & PROCEDURE -->
                                <div class="row mt-3 border-top pt-3">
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
                                                        {{ $ref->reference_standard == 'ISO 4787:2010 ( E )' || $ref->work_instruction_number == 'VM-02' ? 'selected' : '' }}>
                                                    {{ $ref->reference_standard }} ({{ $ref->work_instruction_number }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="reference_standard" id="reference_standard_input" value="ISO 4787:2010 ( E )">
                                    </div>
                                    <div class="col-md-2 form-group">
                                        <label class="font-weight-bold text-dark">Work Instruction No.</label>
                                        <input type="text" name="work_instruction_no" id="work_instruction_no_input" class="form-control font-weight-bold text-primary" style="background:#f8fafc;" value="VM-02">
                                        <small class="text-muted d-block">Auto-populated from DB</small>
                                    </div>
                                    <div class="col-md-2 form-group">
                                        <label class="font-weight-bold text-dark">Ambient Temp (°C)</label>
                                        <input type="number" step="0.01" name="ambient_temperature" id="ambient_temperature" class="form-control env-input" value="20.05">
                                    </div>
                                    <div class="col-md-2 form-group">
                                        <label class="font-weight-bold text-dark">Humidity (% RH)</label>
                                        <input type="number" step="0.1" name="ambient_humidity" id="ambient_humidity" class="form-control env-input" value="55.5">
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
                                        <input type="number" step="0.1" name="reference_temperature" id="reference_temperature" class="form-control env-input" value="27.0">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold text-dark">Computed Z-Factor</label>
                                        <input type="text" id="display_z_factor" class="form-control font-weight-bold bg-light" value="1.003054" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 5. CALIBRATION READINGS TABLE                -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-table mr-1"></i> Calibration Readings &amp; Uncertainty Calculation</span>
                                <button type="button" class="btn btn-light btn-sm font-weight-bold shadow-sm" id="btnAddRow">
                                    <i class="fas fa-plus mr-1"></i> Add Test Point
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover mb-0 result-table" id="testPointsTable">
                                        <thead>
                                            <tr>
                                                <th style="width: 5%;">#</th>
                                                <th style="width: 22%;">Flask Capacity Label</th>
                                                <th style="width: 12%;">Nominal Vol ($V_0$) [ml]</th>
                                                <th style="width: 10%;">Mass M1 (g)</th>
                                                <th style="width: 10%;">Mass M2 (g)</th>
                                                <th style="width: 10%;">Mass M3 (g)</th>
                                                <th style="width: 11%;">Mean Mass ($\bar{M}$) [g]</th>
                                                <th style="width: 12%;">Measured Vol ($V_{20}$) [ml]</th>
                                                <th style="width: 10%;">Error [ml]</th>
                                                <th style="width: 10%;">Uncertainty (± ml)</th>
                                                <th style="width: 5%;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="testPointsBody">
                                            @foreach($calculatedPoints as $idx => $point)
                                                <tr class="point-row" data-index="{{ $idx }}">
                                                    <td class="text-center font-weight-bold align-middle row-num">{{ $idx + 1 }}</td>
                                                    <td>
                                                        <input type="text" name="test_points[{{ $idx }}][reading_label]" class="form-control form-control-sm font-weight-bold input-label" value="{{ $point['reading_label'] }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" step="any" name="test_points[{{ $idx }}][nominal_value]" class="form-control form-control-sm font-weight-bold text-center input-nom" value="{{ $point['nominal_value'] }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" step="any" name="test_points[{{ $idx }}][m1]" class="form-control form-control-sm text-center input-m input-m1" value="{{ $point['m1'] }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" step="any" name="test_points[{{ $idx }}][m2]" class="form-control form-control-sm text-center input-m input-m2" value="{{ $point['m2'] }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" step="any" name="test_points[{{ $idx }}][m3]" class="form-control form-control-sm text-center input-m input-m3" value="{{ $point['m3'] }}">
                                                    </td>
                                                    <td class="text-center font-weight-bold align-middle bg-light">
                                                        <span class="disp-avg-mass">{{ number_format($point['avg_mass'], 4) }}</span>
                                                        <input type="hidden" name="test_points[{{ $idx }}][avg_mass]" class="val-avg-mass" value="{{ $point['avg_mass'] }}">
                                                    </td>
                                                    <td class="text-center font-weight-bold align-middle" style="background-color: #eff6ff !important; color: #1e40af;">
                                                        <span class="disp-measured-vol">{{ number_format($point['measured_volume'], 4) }}</span>
                                                        <input type="hidden" name="test_points[{{ $idx }}][measured_volume]" class="val-measured-vol" value="{{ $point['measured_volume'] }}">
                                                    </td>
                                                    <td class="text-center font-weight-bold align-middle bg-light">
                                                        <span class="disp-error {{ $point['error'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                            {{ ($point['error'] > 0 ? '+' : '') . number_format($point['error'], 4) }}
                                                        </span>
                                                        <input type="hidden" name="test_points[{{ $idx }}][error]" class="val-error" value="{{ $point['error'] }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" step="any" name="test_points[{{ $idx }}][uncertainty]" class="form-control form-control-sm font-weight-bold text-center text-success input-unc" value="{{ $point['uncertainty'] }}">
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3 text-right">
                                    <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold" id="btnAddRowBottom">
                                        <i class="fas fa-plus mr-1"></i> Add Test Point Row
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================ -->
                        <!-- 6. REMARKS & SIGNATURES (Caliper Style)      -->
                        <!-- ============================================ -->
                        <div class="section-card">
                            <div class="section-header signatures-header">
                                <i class="fas fa-signature mr-1"></i> Remarks, Notes &amp; Signatories
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Certificate Remarks (One per line)</label>
                                        <textarea name="remarks" rows="6" class="form-control font-monospace" style="font-size: 13px;">@foreach($defaultRemarks as $rem){{ $rem }}&#10;@endforeach</textarea>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Calibration Notes (One per line)</label>
                                        <textarea name="notes" rows="6" class="form-control font-monospace" style="font-size: 13px;">@foreach($defaultNotes as $note){{ $note }}&#10;@endforeach</textarea>
                                    </div>
                                </div>

                                <div class="row border-top pt-3">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Calibrated By</label>
                                        <input type="text" name="calibrated_by" class="form-control font-weight-bold" value="Md. Tufajjal Miah">
                                        <small class="text-muted">Sr. Calibration Engineer</small>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Authorized Signatory</label>
                                        <input type="text" name="authorized_signatory" class="form-control font-weight-bold" value="Afzal Hussain">
                                        <small class="text-muted">Quality Manager (QM)</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Action Controls with Save to Database button (Identical to TACHOMETER) -->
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

                    </div>

                    <!-- Right Side: Sidebar Panel (3 Cols - Matching Tachometer Certificate) -->
                    <div class="col-xl-3 col-lg-4">
                        <div class="sticky-top" style="top: 20px; z-index: 10;">
                            <!-- Dedicated Certificate Audit Log Card -->
                            <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2 px-3">
                                    <div>
                                        <h5 class="card-title font-weight-bold mb-0" style="font-size: 13.5px;">
                                            <i class="fas fa-history text-danger mr-1"></i> Certificate Audit Log
                                        </h5>
                                        <span id="currentCertBadge" class="badge badge-warning text-dark font-weight-bold" style="font-size: 10px;">PCSL-{{ date('ymd') }}-1-5</span>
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
                                        <!-- Dynamic Events List -->
                                    </ul>
                                </div>
                            </div>

                            <!-- QUICK CALCULATION & CALIBRATION SUMMARY CARD -->
                            <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                                <div class="card-header bg-gradient-primary text-white py-2 px-3" style="background: linear-gradient(135deg, #1e40af, #3b82f6);">
                                    <h6 class="mb-0 font-weight-bold" style="font-size: 13px;">
                                        <i class="fas fa-calculator mr-1"></i> Calibration Summary
                                    </h6>
                                </div>
                                <div class="card-body p-3 bg-white">
                                    <div class="d-flex justify-content-between mb-1 small">
                                        <span class="text-muted">Total Test Points:</span>
                                        <strong id="statTotalPointsStatus">{{ count($calculatedPoints) }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1 small">
                                        <span class="text-muted">Max Volume Error:</span>
                                        <strong class="text-danger" id="statMaxErrorStatus">-0.0122 ml</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1 small">
                                        <span class="text-muted">Expanded Unc. (U):</span>
                                        <strong class="text-success" id="statExpandedUncStatus">± 0.095 ml</strong>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                        <span class="text-muted">Z-Factor @ 20°C:</span>
                                        <strong class="text-info" id="statSummaryZ">1.003054</strong>
                                    </div>

                                    <!-- Standards Reference Box -->
                                    <div class="p-2 bg-light border rounded mt-3 text-center">
                                        <code class="font-weight-bold text-primary" style="font-size: 11.5px;">ISO 4787:2010 (E) / VM-02</code>
                                    </div>
                                    <ul class="list-unstyled mb-0 text-muted mt-2" style="font-size: 11px; line-height: 1.5;">
                                        <li>&bull; <strong>Range:</strong> <span id="infoRangeText">50 to 1000 ml</span></li>
                                        <li>&bull; <strong>Standard Masters:</strong> Analytical Balances + RTD.</li>
                                        <li>&bull; <strong>Uncertainty Model:</strong> Tanaka + CIPM Buoyancy.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- 90VW x 90VH PDF PREVIEW MODAL -->
    <div class="modal fade" id="pdfPreviewModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 90vw; width: 90vw; margin: auto;">
            <div class="modal-content" style="height: 90vh; border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                <div class="modal-header bg-gradient-primary text-white py-2 px-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #1e40af, #3b82f6);">
                    <h6 class="modal-title font-weight-bold mb-0">
                        <i class="fas fa-file-pdf mr-2"></i> Volumetric Flask Certificate PDF Preview
                    </h6>
                    <div>
                        <a href="#" id="modalDownloadBtn" class="btn btn-sm btn-light font-weight-bold text-primary mr-2" download>
                            <i class="fas fa-download mr-1"></i> Download PDF
                        </a>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-0 bg-dark" style="height: calc(90vh - 50px);">
                    <iframe id="pdfPreviewIframe" src="about:blank" style="width: 100%; height: 100%; border: none;"></iframe>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Real-time Audit Tracker Engine (Exact Caliper Format)
    const CertAuditTracker = {
        events: [],
        addEvent: function(title, desc, icon = 'fa-info-circle', type = 'primary', bg = '#e0f2fe') {
            const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            this.events.unshift({ title, desc, icon, type, bg, time });
            this.render();
        },
        updateCertBadge: function(num) {
            $('#currentCertBadge').text(num || 'PCSL-NEW');
        },
        render: function() {
            let html = '';
            this.events.forEach(e => {
                html += `
                    <div class="audit-log-item border-left border-${e.type} p-2 border-bottom" style="font-size: 11.5px; background: #ffffff;">
                        <div class="d-flex justify-content-between">
                            <span class="font-weight-bold text-dark"><i class="fas ${e.icon} text-${e.type} mr-1"></i>${e.title}</span>
                            <span class="text-muted" style="font-size: 10px;">${e.time}</span>
                        </div>
                        <div class="text-muted small">${e.desc}</div>
                    </div>
                `;
            });
            $('#currentCertAuditList').html(html || '<div class="text-muted p-2 small">No audit events recorded yet.</div>');
            $('#certLogCount').text(this.events.length);
        }
    };

    // Full BAB Uncertainty Math & Scaling
    function getMeniscusParams(nom) {
        if (nom <= 100.0) return { d: 0.25, h: 0.009 };
        if (nom <= 500.0) return { d: 0.25, h: 0.009 };
        if (nom <= 1000.0) return { d: 0.25, h: 0.009 };
        return { d: 0.50, h: 0.015 };
    }

    function getBalanceParams(nom) {
        if (nom <= 100.0) return { unc: 0.001, lin: 0.0001 };
        if (nom <= 1000.0) return { unc: 0.01, lin: 0.0 };
        return { unc: 0.05, lin: 0.02 };
    }

    function getLookupUncertainty(nom) {
        if (nom <= 50.1) return 0.0016;  // 1.6 µl from 50ml tab
        if (nom <= 100.1) return 0.0016; // 1.6 µl from 100ml tab
        if (nom <= 500.1) return 0.0178; // 17.81 µl from 500ml tab
        if (nom <= 1000.1) return 0.0947; // 94.69 µl from 1000ml tab
        return 0.6696; // 669.65 µl from 5000ml tab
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

        const airTemp = parseFloat($('#ambient_temperature').val()) || 20.05;
        const hum = parseFloat($('#ambient_humidity').val()) || 55.5;
        const press = parseFloat($('#air_pressure').val()) || 1010.0;
        const waterTemp = parseFloat($('#water_temperature').val()) || 20.1;
        const refTemp = parseFloat($('#reference_temperature').val()) || 27.0;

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
        $('#statSummaryZ').text(zFactor.toFixed(6));

        // Mass average & standard deviation (Type A)
        const readings = [m1, m2, m3].filter(v => v > 0);
        const n = readings.length;
        const avgMass = n > 0 ? (readings.reduce((a, b) => a + b, 0) / n) : nom;
        const measuredVol = avgMass * zFactor;
        const error = nom - measuredVol; // Error = Nominal Value - Measured Value

        let stdDev = 0.0;
        if (n > 1) {
            const sumSq = readings.reduce((acc, val) => acc + Math.pow(val - avgMass, 2), 0);
            stdDev = Math.sqrt(sumSq / (n - 1));
        }
        const stdDevMean = n > 0 ? (stdDev / Math.sqrt(n)) : 0.0;
        const uA = stdDevMean * 1.0; // In Excel, uA is stdDevMean directly in ml

        // Type B Components per BAB standard (auto-scaled by capacity)
        const bal = getBalanceParams(nom);
        const u1_balance = Math.abs(zFactor * (bal.unc / 2.0)); // U1: Master balance
        const u2_linearity = Math.abs(zFactor * (bal.lin > 0 ? (bal.lin / Math.sqrt(3.0)) : 0)); // U2: Linearity
        const u3_water_temp = Math.abs((avgMass * A * B * (-gamma)) * (0.23 / 2.0)); // U3: Temp
        const u4_water_density = Math.abs((-avgMass * Math.pow(A, 2) * B * C) * (9.0e-7 / Math.sqrt(3.0))); // U4: Water Density
        const u5_air_density = Math.abs((avgMass * A * C * (A * B - (1.0 / weightsDensity))) * (-3.84537e-08 / Math.sqrt(3.0))); // U5: Air Density
        const u6_expansion = Math.abs((avgMass * A * B * (-(waterTemp - refTemp))) * ((0.05 * gamma) / Math.sqrt(3.0))); // U6: Expansion

        const mp = getMeniscusParams(nom);
        const vMeniscus = (Math.PI * Math.pow(mp.d / 2.0, 2) * mp.h) / 1000.0;
        const u7_meniscus = vMeniscus / Math.sqrt(3.0); // U7: Meniscus

        // Combined Standard Uncertainty (Uc)
        const ucSq = Math.pow(u1_balance, 2) + Math.pow(u2_linearity, 2) + Math.pow(u3_water_temp, 2) +
                     Math.pow(u4_water_density, 2) + Math.pow(u5_air_density, 2) + Math.pow(u6_expansion, 2) +
                     Math.pow(u7_meniscus, 2) + Math.pow(uA, 2);
        const uc = Math.sqrt(ucSq);

        const k = 2.00; // Fixed k=2 per BAB standard and Remark 5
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

        return { error: error, unc: finalUncertainty, uc: uc, veff: '> 30 (∞)', k: k };
    }

    function recalculateAllRows() {
        let maxErr = 0;
        let maxUnc = 0;
        $('#testPointsBody .point-row').each(function() {
            const res = calculateRowData($(this));
            if (Math.abs(res.error) > Math.abs(maxErr)) maxErr = res.error;
            if (res.unc > maxUnc) maxUnc = res.unc;
        });

        const count = $('#testPointsBody .point-row').length;
        $('#statTotalPointsStatus').text(count);
        const maxErrSign = maxErr > 0 ? '+' : '';
        $('#statMaxErrorStatus').text(maxErrSign + maxErr.toFixed(4) + ' ml');
        $('#statExpandedUncStatus').text('± ' + maxUnc.toFixed(3) + ' ml');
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

            CertAuditTracker.addEvent('Master Standard Selected', name + (srid ? ' (' + srid + ')' : ''), 'fa-balance-scale', 'primary', '#e0f2fe');
            recalculateAllRows();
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
                return false;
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

    // Logo & Header Title Prompt Modal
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
            confirmButtonColor: '#2563eb',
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
        const form = document.getElementById('volumetricFlaskCertificateForm');
        const formData = new FormData(form);

        if (leftLogo !== undefined) formData.append('include_left_logo', leftLogo);
        if (rightLogo !== undefined) formData.append('include_right_logo', rightLogo);
        if (headerTitle !== undefined) formData.append('include_header_title', headerTitle);
        if (watermark !== undefined) formData.append('include_watermark', watermark);
        if (companyAddress !== undefined) formData.append('include_company_address', companyAddress);

        const url = isSave ? '{{ route("volumetric_flask.save") }}' : '{{ route("volumetric_flask.preview") }}';

        Swal.fire({
            title: isSave ? 'Saving Certificate...' : 'Generating Preview...',
            text: 'Please wait while calculating and rendering PDF...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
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
                    if (isSave) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Saved Successfully!',
                            text: 'Certificate #' + res.cert_number + ' has been saved.',
                            showCancelButton: true,
                            confirmButtonText: '<i class="fas fa-file-pdf mr-1"></i> View PDF',
                            cancelButtonText: 'Stay on Page'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $('#pdfPreviewIframe').attr('src', res.preview_url);
                                $('#modalDownloadBtn').attr('href', res.download_url);
                                $('#pdfPreviewModal').modal('show');
                            }
                        });
                        CertAuditTracker.addEvent('Certificate Saved', '#' + res.cert_number, 'fa-save', 'success', '#dcfce7');
                    } else {
                        $('#pdfPreviewIframe').attr('src', res.preview_url);
                        $('#modalDownloadBtn').attr('href', res.download_url);
                        $('#pdfPreviewModal').modal('show');
                        CertAuditTracker.addEvent('PDF Preview Generated', '#' + res.cert_number, 'fa-file-pdf', 'info', '#e0f2fe');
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

                if (compId) $('#company_id').val(compId).trigger('change.select2');
                if (compName) $('#company_name').val(compName);
                if (compAddr) $('#company_address').val(compAddr);
                if (receiptNo) $('#receipt_no').val(receiptNo);
                if (challanNo) $('#challan_no').val(challanNo);
                if (challanDate) $('#challan_date').val(challanDate);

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
                CertAuditTracker.addEvent('Customer Selected', opt.data('name'), 'fa-building', 'primary', '#e0f2fe');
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
            recalculateAllRows();
        });

        // Add Test Point Row
        $('#btnAddRow, #btnAddRowBottom').on('click', function() {
            const count = $('#testPointsBody .point-row').length;
            const newNom = count === 0 ? 50 : (count === 1 ? 100 : (count === 2 ? 500 : (count === 3 ? 1000 : 5000)));
            const unc = getLookupUncertainty(newNom);

            const html = `
                <tr class="point-row" data-index="${count}">
                    <td class="text-center font-weight-bold align-middle row-num">${count + 1}</td>
                    <td>
                        <input type="text" name="test_points[${count}][reading_label]" class="form-control form-control-sm font-weight-bold input-label" value="${newNom} ml Volumetric Flask">
                    </td>
                    <td>
                        <input type="number" step="any" name="test_points[${count}][nominal_value]" class="form-control form-control-sm font-weight-bold text-center input-nom" value="${newNom}">
                    </td>
                    <td>
                        <input type="number" step="any" name="test_points[${count}][m1]" class="form-control form-control-sm text-center input-m input-m1" value="${newNom * 0.997}">
                    </td>
                    <td>
                        <input type="number" step="any" name="test_points[${count}][m2]" class="form-control form-control-sm text-center input-m input-m2" value="${newNom * 0.997}">
                    </td>
                    <td>
                        <input type="number" step="any" name="test_points[${count}][m3]" class="form-control form-control-sm text-center input-m input-m3" value="${newNom * 0.997}">
                    </td>
                    <td class="text-center font-weight-bold align-middle bg-light">
                        <span class="disp-avg-mass">0.0000</span>
                        <input type="hidden" name="test_points[${count}][avg_mass]" class="val-avg-mass" value="0">
                    </td>
                    <td class="text-center font-weight-bold align-middle" style="background-color: #eff6ff !important; color: #1e40af;">
                        <span class="disp-measured-vol">0.0000</span>
                        <input type="hidden" name="test_points[${count}][measured_volume]" class="val-measured-vol" value="0">
                    </td>
                    <td class="text-center font-weight-bold align-middle bg-light">
                        <span class="disp-error">0.0000</span>
                        <input type="hidden" name="test_points[${count}][error]" class="val-error" value="0">
                    </td>
                    <td>
                        <input type="number" step="any" name="test_points[${count}][uncertainty]" class="form-control form-control-sm font-weight-bold text-center text-success input-unc" value="${unc}">
                    </td>
                    <td class="text-center align-middle">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            $('#testPointsBody').append(html);
            recalculateAllRows();
            CertAuditTracker.addEvent('Test Point Added', newNom + ' ml Point', 'fa-plus-circle', 'primary', '#e0f2fe');
        });

        $(document).on('click', '.btn-remove-row', function() {
            $(this).closest('.point-row').remove();
            $('#testPointsBody .point-row').each(function(i) {
                $(this).find('.row-num').text(i + 1);
            });
            recalculateAllRows();
            CertAuditTracker.addEvent('Test Point Removed', 'Remaining: ' + $('#testPointsBody .point-row').length, 'fa-trash', 'warning', '#fef3c7');
        });

        // Live calculation trigger on input
        $(document).on('input change', '.input-nom, .input-m, .env-input', function() {
            recalculateAllRows();
        });

        // Range Presets Definition
        const FlaskRangePresets = {
            '50': {
                name: '50 ml Volumetric Flask',
                rangeText: '50 ml',
                accuracy: '± 0.05 ml',
                leastCount: 'Class A',
                maxLimit: 50,
                standardSrId: 'D482641044/PCSL_MS-02',
                points: [
                    { label: '50 ml Volumetric Flask', nominal: 50.0, m1: 49.85, m2: 49.85, m3: 49.85, unc: 0.0016 }
                ]
            },
            '100': {
                name: '100 ml Volumetric Flask',
                rangeText: '100 ml',
                accuracy: '± 0.10 ml',
                leastCount: 'Class A',
                maxLimit: 100,
                standardSrId: 'D482641044/PCSL_MS-02',
                points: [
                    { label: '100 ml Volumetric Flask', nominal: 100.0, m1: 99.70, m2: 99.70, m3: 99.70, unc: 0.0016 }
                ]
            },
            '500': {
                name: '500 ml Volumetric Flask',
                rangeText: '500 ml',
                accuracy: '± 0.25 ml',
                leastCount: 'Class A',
                maxLimit: 500,
                standardSrId: 'D446842331/PCSL_MS_03',
                points: [
                    { label: '500 ml Volumetric Flask', nominal: 500.0, m1: 498.47, m2: 498.49, m3: 498.49, unc: 0.0178 }
                ]
            },
            '1000': {
                name: '1000 ml Volumetric Flask',
                rangeText: '1000 ml',
                accuracy: '± 0.40 ml',
                leastCount: 'Class A',
                maxLimit: 1000,
                standardSrId: 'D446842331/PCSL_MS_03',
                points: [
                    { label: '1000 ml Volumetric Flask', nominal: 1000.0, m1: 996.85, m2: 996.99, m3: 996.99, unc: 0.0947 }
                ]
            },
            '5000': {
                name: '5000 ml Volumetric Flask',
                rangeText: '5000 ml',
                accuracy: '± 1.20 ml',
                leastCount: 'Class A',
                maxLimit: 5000,
                standardSrId: 'D446842331/PCSL_MS_03',
                points: [
                    { label: '5000 ml Volumetric Flask', nominal: 5000.0, m1: 4985.00, m2: 4986.00, m3: 4986.00, unc: 0.6696 }
                ]
            },
            'all': {
                name: 'All Ranges (50ml to 1000ml)',
                rangeText: '50 to 1000 ml',
                accuracy: '± 0.40 ml',
                leastCount: 'Class A',
                maxLimit: 1000,
                standardSrId: 'D482641044/PCSL_MS-02',
                points: [
                    { label: '50 ml Volumetric Flask', nominal: 50.0, m1: 49.85, m2: 49.85, m3: 49.85, unc: 0.0016 },
                    { label: '100 ml Volumetric Flask', nominal: 100.0, m1: 99.70, m2: 99.70, m3: 99.70, unc: 0.0016 },
                    { label: '500 ml Volumetric Flask', nominal: 500.0, m1: 498.47, m2: 498.49, m3: 498.49, unc: 0.0178 },
                    { label: '1000 ml Volumetric Flask', nominal: 1000.0, m1: 996.85, m2: 996.99, m3: 996.99, unc: 0.0947 }
                ]
            }
        };

        // Preset Button Click Event
        $(document).on('click', '.preset-btn', function() {
            const rangeKey = $(this).data('range');
            applyRangePreset(rangeKey);
        });

        function applyRangePreset(presetKey) {
            const preset = FlaskRangePresets[presetKey];
            if (!preset) return;

            // 1. Toggle Button UI
            $('.preset-btn').removeClass('active');
            $(`.preset-btn[data-range="${presetKey}"]`).addClass('active');

            // 2. Update Badge & Limit
            if (presetKey === 'all') {
                $('#activeRangeBadge').text('Active Range: 50 ml to 1000 ml (Multi-Point)');
            } else {
                $('#activeRangeBadge').text(`Active Range: ${preset.rangeText} (Max Limit: ${preset.maxLimit} ml)`);
            }
            $('#range_max').val(preset.maxLimit);
            $('#category_limit').val(preset.maxLimit);
            $('#infoRangeText').text(preset.rangeText);

            // 3. Update Equipment Specs
            $('#range').val(preset.rangeText);
            $('#accuracy').val(preset.accuracy);
            if (preset.leastCount) $('#least_count').val(preset.leastCount);

            // 4. Update Test Points Rows
            let rowsHtml = '';
            preset.points.forEach((pt, idx) => {
                rowsHtml += `
                    <tr class="point-row" data-index="${idx}">
                        <td class="text-center font-weight-bold align-middle row-num">${idx + 1}</td>
                        <td>
                            <input type="text" name="test_points[${idx}][reading_label]" class="form-control form-control-sm font-weight-bold input-label" value="${pt.label}">
                        </td>
                        <td>
                            <input type="number" step="any" name="test_points[${idx}][nominal_value]" class="form-control form-control-sm font-weight-bold text-center input-nom" value="${pt.nominal}">
                        </td>
                        <td>
                            <input type="number" step="any" name="test_points[${idx}][m1]" class="form-control form-control-sm text-center input-m input-m1" value="${pt.m1}">
                        </td>
                        <td>
                            <input type="number" step="any" name="test_points[${idx}][m2]" class="form-control form-control-sm text-center input-m input-m2" value="${pt.m2}">
                        </td>
                        <td>
                            <input type="number" step="any" name="test_points[${idx}][m3]" class="form-control form-control-sm text-center input-m input-m3" value="${pt.m3}">
                        </td>
                        <td class="text-center font-weight-bold align-middle bg-light">
                            <span class="disp-avg-mass">0.0000</span>
                            <input type="hidden" name="test_points[${idx}][avg_mass]" class="val-avg-mass" value="0">
                        </td>
                        <td class="text-center font-weight-bold align-middle" style="background-color: #eff6ff !important; color: #1e40af;">
                            <span class="disp-measured-vol">0.0000</span>
                            <input type="hidden" name="test_points[${idx}][measured_volume]" class="val-measured-vol" value="0">
                        </td>
                        <td class="text-center font-weight-bold align-middle bg-light">
                            <span class="disp-error">0.0000</span>
                            <input type="hidden" name="test_points[${idx}][error]" class="val-error" value="0">
                        </td>
                        <td>
                            <input type="number" step="any" name="test_points[${idx}][uncertainty]" class="form-control form-control-sm font-weight-bold text-center text-success input-unc" value="${pt.unc}">
                        </td>
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            $('#testPointsBody').html(rowsHtml);

            // 5. Update first Standard row if applicable
            if (preset.standardSrId) {
                const firstStdSelect = $('#standardsContainer .standard-row:first .select2-standard');
                firstStdSelect.find('option').each(function() {
                    if ($(this).data('srid') === preset.standardSrId) {
                        firstStdSelect.val($(this).val());
                        syncStandardRow(firstStdSelect);
                        return false;
                    }
                });
            }

            // 6. Recalculate rows and add audit event
            recalculateAllRows();
            CertAuditTracker.addEvent('Preset Range Applied', preset.name, 'fa-sliders', 'primary', '#e0f2fe');
        }

        // Generate PDF Button (Top and Bottom)
        $(document).on('click', '#btnGeneratePdf, .btn-generate-pdf, #btnTopGeneratePdf', function(e) {
            e.preventDefault();
            promptLogoOptions((leftLogo, rightLogo, headerTitle, watermark, companyAddress) => {
                processFormSubmission(false, leftLogo, rightLogo, headerTitle, watermark, companyAddress);
            });
        });

        // Save to Database Button
        $(document).on('click', '#btnSaveToDb, .btn-save-db', function(e) {
            e.preventDefault();
            promptLogoOptions((leftLogo, rightLogo, headerTitle, watermark, companyAddress) => {
                processFormSubmission(true, leftLogo, rightLogo, headerTitle, watermark, companyAddress);
            });
        });

        // Save Certificate Form Submit
        $('#volumetricFlaskCertificateForm').on('submit', function(e) {
            e.preventDefault();
            promptLogoOptions((leftLogo, rightLogo, headerTitle, watermark, companyAddress) => {
                processFormSubmission(true, leftLogo, rightLogo, headerTitle, watermark, companyAddress);
            });
        });

        // Reset Button
        $('#btnResetForm').on('click', function() {
            Swal.fire({
                title: 'Reset Form?',
                text: 'All unsaved modifications will be reverted to default.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, reset'
            }).then((result) => {
                if (result.isConfirmed) {
                    location.reload();
                }
            });
        });

        // Initial Calculation & Setup
        CertAuditTracker.addEvent('Session Initialized', 'Volumetric Flask module ready', 'fa-play', 'success', '#dcfce7');
        recalculateAllRows();
    });
</script>
@endpush
