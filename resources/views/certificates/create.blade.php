{{-- resources/views/certificates/create.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Add Balance Certificate')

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
    </style>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner">
            <i class="fas fa-spinner fa-pulse fa-3x"></i>
            <p>Generating linearity points...</p>
        </div>
    </div>

    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="card-title">
                        <i class="fas fa-certificate"></i> Add Balance Certificate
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
                                            <i class="fas fa-tasks mr-1"></i> Search & Select Pending Task <span class="text-danger">*</span>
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
                                                            data-company-address="{{ $tsk->company->address ?? '' }}"
                                                            data-order-date="{{ $tsk->order && $tsk->order->order_date ? $tsk->order->order_date->format('Y-m-d') : '' }}"
                                                            data-receipt-no="{{ $tsk->receipt_no }}"
                                                            data-cert-num="{{ $tsk->certificate_number }}"
                                                            {{ request('order_id') == $tsk->order_id || request('task_id') == $tsk->id ? 'selected' : '' }}>
                                                        Task #{{ $tsk->id }} - {{ $tsk->task_name }} (Order #{{ $tsk->order_number }} - {{ $tsk->company->name ?? 'N/A' }})
                                                    </option>
                                                @endforeach
                                            @else
                                                @foreach($orders ?? [] as $ord)
                                                    <option value="{{ $ord->id }}"
                                                            data-company-id="{{ $ord->company_id }}"
                                                            data-company-name="{{ $ord->company->name ?? '' }}"
                                                            data-company-address="{{ $ord->company->address ?? '' }}"
                                                            data-order-date="{{ $ord->order_date ? $ord->order_date->format('Y-m-d') : '' }}"
                                                            data-receipt-no="{{ $ord->receipt_no }}"
                                                            data-cert-num="{{ $ord->certificate_number }}"
                                                            {{ request('order_id') == $ord->id ? 'selected' : '' }}>
                                                        Order #{{ $ord->order_number }} - {{ $ord->company->name ?? 'N/A' }}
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
                                                        data-address="{{ $company->address ?? '' }}"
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
                                    <!-- Additional fields for Challan No and Date (shown when "Location" is selected) -->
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
                                        <input type="text" name="equipment_description" class="form-control" value="Digital Weighing Balance">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Make</label>
                                        <input type="text" name="make" class="form-control" placeholder="Manufacturer">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Range Min</label>
                                        <div class="input-group">
                                            <input type="number" step="0.000001" name="range_min" id="range_min" class="form-control" placeholder="Min value">
                                            <div class="input-group-append">
                                                <select name="range_min_unit" id="range_min_unit" class="form-control" style="width: 70px;">
                                                    <option value="g">g</option>
                                                    <option value="kg">kg</option>
                                                    <option value="mg">mg</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Range Max</label>
                                        <div class="input-group">
                                            <input type="number" step="0.000001" name="range_max" id="range_max" class="form-control" placeholder="Max value">
                                            <div class="input-group-append">
                                                <select name="range_max_unit" id="range_max_unit" class="form-control" style="width: 70px;">
                                                    <option value="g">g</option>
                                                    <option value="kg">kg</option>
                                                    <option value="mg">mg</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Model No</label>
                                        <input type="text" name="model_no" class="form-control" placeholder="Model Number">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Least Count</label>
                                        <div class="input-group">
                                            <input type="number" step="0.000001" name="least_count" id="least_count" class="form-control" value="0.01">
                                            <div class="input-group-append">
                                                <select name="least_count_unit" id="least_count_unit" class="form-control" style="width: 70px;">
                                                    <option value="g">g</option>
                                                    <option value="mg">mg</option>
                                                    <option value="kg">kg</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Serial No</label>
                                        <input type="text" name="serial_no" class="form-control" placeholder="Serial Number">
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
                                        <input type="text" name="identification_no" class="form-control" placeholder="ID Number">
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
                            <!-- Weight Set 1 -->
                            <div class="row weight-row" data-row="1">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Weight Set Name 1</label>
                                        <select name="weight_set_name_1" id="weight_set_name_1" class="form-control weight-select">
                                            <option value="">Select Weight Set</option>
                                            @foreach($weightSets ?? [] as $weightSet)
                                                <option value="{{ $weightSet->id }}"
                                                        data-valid-upto="{{ $weightSet->valid_upto }}"
                                                        data-traceability="{{ $weightSet->traceability }}"
                                                        data-sr-id="{{ $weightSet->sr_id_no }}">
                                                    {{ $weightSet->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>SR No. / ID No. 1</label>
                                        <input type="text" name="sr_id_no_1" id="sr_id_no_1" class="form-control sr-input" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Traceability 1</label>
                                        <input type="text" name="traceability_1" id="traceability_1" class="form-control traceability-input" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Valid Upto 1</label>
                                        <input type="date" name="valid_upto_1" id="valid_upto_1" class="form-control valid-upto-input" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-sm btn-success add-weight" title="Add another weight set">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger remove-weight" title="Remove this weight set" style="display:none;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Weight Set 2 (Hidden by default) -->
                            <div class="row weight-row" data-row="2" style="display:none;">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Weight Set Name 2</label>
                                        <select name="weight_set_name_2" id="weight_set_name_2" class="form-control weight-select">
                                            <option value="">Select Weight Set</option>
                                            @foreach($weightSets ?? [] as $weightSet)
                                                <option value="{{ $weightSet->id }}"
                                                        data-valid-upto="{{ $weightSet->valid_upto }}"
                                                        data-traceability="{{ $weightSet->traceability }}"
                                                        data-sr-id="{{ $weightSet->sr_id_no }}">
                                                    {{ $weightSet->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>SR No. / ID No. 2</label>
                                        <input type="text" name="sr_id_no_2" id="sr_id_no_2" class="form-control sr-input" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Traceability 2</label>
                                        <input type="text" name="traceability_2" id="traceability_2" class="form-control traceability-input" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Valid Upto 2</label>
                                        <input type="date" name="valid_upto_2" id="valid_upto_2" class="form-control valid-upto-input" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-sm btn-success add-weight" title="Add another weight set">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger remove-weight" title="Remove this weight set">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Weight Set 3 (Hidden by default) -->
                            <div class="row weight-row" data-row="3" style="display:none;">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Weight Set Name 3</label>
                                        <select name="weight_set_name_3" id="weight_set_name_3" class="form-control weight-select">
                                            <option value="">Select Weight Set</option>
                                            @foreach($weightSets ?? [] as $weightSet)
                                                <option value="{{ $weightSet->id }}"
                                                        data-valid-upto="{{ $weightSet->valid_upto }}"
                                                        data-traceability="{{ $weightSet->traceability }}"
                                                        data-sr-id="{{ $weightSet->sr_id_no }}">
                                                    {{ $weightSet->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>SR No. / ID No. 3</label>
                                        <input type="text" name="sr_id_no_3" id="sr_id_no_3" class="form-control sr-input" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Traceability 3</label>
                                        <input type="text" name="traceability_3" id="traceability_3" class="form-control traceability-input" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Valid Upto 3</label>
                                        <input type="date" name="valid_upto_3" id="valid_upto_3" class="form-control valid-upto-input" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-sm btn-success add-weight" title="Add another weight set" style="display:none;">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger remove-weight" title="Remove this weight set">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <hr>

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

                            <!-- Reference Standard 2 (Hidden by default) -->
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

                            <!-- Reference Standard 3 (Hidden by default) -->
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

                            <div class="row">
                                <div class="col-md-12">
                                    <h6 class="mt-3 mb-2"><i class="fas fa-thermometer-half"></i> Environmental Details</h6>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Temperature (°C)</label>
                                        <input type="number" step="0.1" name="ambient_temperature" id="ambient_temperature" class="form-control" value="25.5">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Relative Humidity (%)</label>
                                        <input type="number" step="0.1" name="ambient_humidity" id="ambient_humidity" class="form-control" value="55">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Repeatability Test (Smart Redesigned) -->
                    <div class="section-card shadow-sm" style="border: 1px solid #cbd5e1; border-radius: 12px; overflow: hidden; background: #ffffff; margin-bottom: 25px;">
                        <div class="section-header d-flex justify-content-between align-items-center flex-wrap" style="background: linear-gradient(135deg, #1e293b, #0f172a); padding: 14px 20px; color: white;">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 36px; height: 36px; background: rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.4);">
                                    <i class="fas fa-wave-square text-primary" style="font-size: 16px;"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 font-weight-bold" style="font-size: 16px; letter-spacing: 0.2px;">1. Repeatability Test</h5>
                                    <small class="text-white-50" style="font-size: 11.5px;">Type A Uncertainty Evaluation &middot; 10 Consecutive Load Repetitions</small>
                                </div>
                            </div>
                            <div class="btn-group mt-2 mt-sm-0" role="group">
                                <button type="button" class="btn btn-sm btn-outline-light font-weight-600" onclick="generateRandomReadings()" title="Generate realistic small variances for 100% load">
                                    <i class="fas fa-magic text-warning mr-1"></i> Auto Sample Data
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-light font-weight-600" onclick="resetReadingsToDefault()" title="Reset to standard defaults">
                                    <i class="fas fa-undo-alt mr-1"></i> Reset
                                </button>
                                <button type="button" class="btn btn-sm btn-primary font-weight-600" onclick="toggleCalculationTable()">
                                    <i class="fas fa-chart-bar mr-1"></i> <span id="toggleDetailsBtnText">Analysis Breakdown</span>
                                </button>
                            </div>
                        </div>

                        <div class="card-body p-4" style="background: #fafbfc;">
                            <!-- Top Executive KPI Grid -->
                            <div class="row mb-4">
                                <!-- Mean Value -->
                                <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
                                    <div class="p-3 bg-white rounded-lg shadow-sm border position-relative h-100" style="border-radius: 10px; border-left: 4px solid #0284c7 !important;">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <span class="text-uppercase text-muted font-weight-bold" style="font-size: 11px; letter-spacing: 0.5px;">Mean (X̄)</span>
                                                <h3 class="font-weight-bold mb-0 text-dark mt-1" id="mean_value" style="font-family: 'JetBrains Mono', 'Courier New', monospace; font-size: 20px; color: #0f172a;">-</h3>
                                                <small class="text-muted" style="font-size: 11px;">Sample Average (g)</small>
                                            </div>
                                            <div class="rounded-circle p-2" style="background: #e0f2fe; color: #0284c7;">
                                                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Standard Deviation -->
                                <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
                                    <div class="p-3 bg-white rounded-lg shadow-sm border position-relative h-100" style="border-radius: 10px; border-left: 4px solid #d97706 !important;">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <span class="text-uppercase text-muted font-weight-bold" style="font-size: 11px; letter-spacing: 0.5px;">Std Deviation (s)</span>
                                                <h3 class="font-weight-bold mb-0 text-dark mt-1" id="std_deviation" style="font-family: 'JetBrains Mono', 'Courier New', monospace; font-size: 20px; color: #0f172a;">-</h3>
                                                <small class="text-muted" style="font-size: 11px;">Standard Error (s)</small>
                                            </div>
                                            <div class="rounded-circle p-2" style="background: #fef3c7; color: #d97706;">
                                                <i class="fas fa-chart-line" style="font-size: 16px;"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Type A Uncertainty -->
                                <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
                                    <div class="p-3 bg-white rounded-lg shadow-sm border position-relative h-100" style="border-radius: 10px; border-left: 4px solid #10b981 !important;">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <span class="text-uppercase text-muted font-weight-bold" style="font-size: 11px; letter-spacing: 0.5px;">Type A Uncertainty (uA)</span>
                                                <h3 class="font-weight-bold mb-0 text-success mt-1" id="type_a_unc" style="font-family: 'JetBrains Mono', 'Courier New', monospace; font-size: 20px;">-</h3>
                                                <small class="text-muted" style="font-size: 11px;">uA = s / &radic;10 (g)</small>
                                            </div>
                                            <div class="rounded-circle p-2" style="background: #d1fae5; color: #10b981;">
                                                <i class="fas fa-shield-alt" style="font-size: 16px;"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Degrees of Freedom -->
                                <div class="col-xl-3 col-sm-6">
                                    <div class="p-3 bg-white rounded-lg shadow-sm border position-relative h-100" style="border-radius: 10px; border-left: 4px solid #8b5cf6 !important;">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <span class="text-uppercase text-muted font-weight-bold" style="font-size: 11px; letter-spacing: 0.5px;">Degrees of Freedom (&nu;)</span>
                                                <h3 class="font-weight-bold mb-0 text-dark mt-1" id="degrees_freedom" style="font-family: 'JetBrains Mono', 'Courier New', monospace; font-size: 20px;">9</h3>
                                                <small class="text-muted" style="font-size: 11px;">&nu; = n - 1 (n = 10)</small>
                                            </div>
                                            <div class="rounded-circle p-2" style="background: #ede9fe; color: #8b5cf6;">
                                                <i class="fas fa-sliders-h" style="font-size: 16px;"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 50% Load Range Container -->
                            <div class="card mb-4 border shadow-sm" style="border-radius: 10px; overflow: hidden; border-color: #fcd34d !important;">
                                <div class="card-header py-2 px-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #fffbeb, #fef3c7); border-bottom: 1px solid #fde68a;">
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-warning text-dark font-weight-bold mr-2 px-2 py-1" style="font-size: 11px;">50% Range</span>
                                        <span class="font-weight-bold text-dark" style="font-size: 13px;">Reference Readings (Half Load Capacity)</span>
                                    </div>
                                    <span class="badge badge-light text-muted border px-2 py-1" style="font-size: 10.5px;">Reference Only</span>
                                </div>
                                <div class="card-body p-3 bg-white">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless text-center mb-0" style="min-width: 700px;">
                                            <thead>
                                                <tr style="color: #64748b; font-size: 11.5px;">
                                                    <th style="width: 70px;" class="text-left font-weight-bold">Repetition</th>
                                                    @for($i = 1; $i <= 10; $i++)
                                                        <th class="font-weight-600"><span class="badge badge-light border text-secondary px-2 py-1" style="font-size: 11px;">#{{ $i }}</span></th>
                                                    @endfor
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-left align-middle font-weight-bold text-dark" style="font-size: 12px;">Reading (g)</td>
                                                    @for($i = 1; $i <= 10; $i++)
                                                        <td style="padding: 4px;">
                                                            <input type="number" step="0.000001" name="fifty_reading_{{ $i }}" id="fifty_reading_{{ $i }}" class="form-control form-control-sm text-center font-weight-600 shadow-none" value="600.0000" style="border-radius: 6px; border: 1px solid #cbd5e1; font-family: monospace; font-size: 12.5px; background: #fffdf5;">
                                                        </td>
                                                    @endfor
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- 100% Load Range Container (Primary Calculation) -->
                            <div class="card mb-3 border shadow-sm" style="border-radius: 10px; overflow: hidden; border-color: #86efac !important;">
                                <div class="card-header py-2 px-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #f0fdf4, #dcfce7); border-bottom: 1px solid #bbf7d0;">
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-success font-weight-bold mr-2 px-2 py-1" style="font-size: 11px;">100% Range</span>
                                        <span class="font-weight-bold text-dark" style="font-size: 13px;">Full Load Capacity (Active Calibration Calculation)</span>
                                    </div>
                                    <span class="badge badge-success text-white px-2 py-1" style="font-size: 10.5px;"><i class="fas fa-check-circle mr-1"></i>Feeds Type A Uncertainty</span>
                                </div>
                                <div class="card-body p-3 bg-white">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless text-center mb-0" style="min-width: 700px;">
                                            <thead>
                                                <tr style="color: #166534; font-size: 11.5px;">
                                                    <th style="width: 70px;" class="text-left font-weight-bold">Repetition</th>
                                                    @for($i = 1; $i <= 10; $i++)
                                                        <th class="font-weight-600"><span class="badge badge-light border text-success px-2 py-1" style="font-size: 11px; background: #f0fdf4; border-color: #bbf7d0 !important;">#{{ $i }}</span></th>
                                                    @endfor
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-left align-middle font-weight-bold text-dark" style="font-size: 12px;">Reading (g)</td>
                                                    @for($i = 1; $i <= 10; $i++)
                                                        <td style="padding: 4px;">
                                                            <input type="number" step="0.000001" name="reading_{{ $i }}" id="reading_{{ $i }}" class="form-control form-control-sm text-center font-weight-600 reading-input shadow-none" value="1200.0000" style="border-radius: 6px; border: 1.5px solid #86efac; font-family: monospace; font-size: 12.5px; background: #fafffc; color: #0f172a;">
                                                        </td>
                                                    @endfor
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Expandable Statistical Details & Formula Matrix -->
                            <div id="calculationTable" style="display: none;" class="mt-4">
                                <div class="card border-0 shadow-sm" style="border-radius: 10px; overflow: hidden; background: #ffffff; border: 1px solid #e2e8f0 !important;">
                                    <div class="card-header bg-dark text-white py-2 px-3 d-flex justify-content-between align-items-center">
                                        <span class="font-weight-bold" style="font-size: 12.5px;"><i class="fas fa-calculator text-warning mr-1"></i> Variance & Deviation Analysis (100% Load)</span>
                                        <small class="text-white-50">Formula: s = &radic;(&sum;(Xi - X̄)&sup2; / (n - 1))</small>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped table-hover mb-0 text-center" style="font-size: 12px;">
                                            <thead class="bg-light text-secondary">
                                                <tr>
                                                    <th style="width: 80px;">SN</th>
                                                    <th>Xi (Reading g)</th>
                                                    <th>X̄ (Mean g)</th>
                                                    <th>(Xi - X̄) Deviation</th>
                                                    <th>(Xi - X̄)&sup2; Squared Dev.</th>
                                                </tr>
                                            </thead>
                                            <tbody id="calculationTableBody" style="font-family: monospace;">
                                                @for($i = 1; $i <= 10; $i++)
                                                    <tr>
                                                        <td class="font-weight-bold text-secondary">{{ $i }}</td>
                                                        <td><span id="calc_reading_{{ $i }}">-</span></td>
                                                        <td><span id="calc_mean_{{ $i }}">-</span></td>
                                                        <td><span id="calc_deviation_{{ $i }}">-</span></td>
                                                        <td><span id="calc_squared_{{ $i }}">-</span></td>
                                                    </tr>
                                                @endfor
                                            </tbody>
                                            <tfoot class="bg-light font-weight-bold text-dark" style="font-size: 12px;">
                                                <tr class="border-top">
                                                    <td colspan="4" class="text-right pr-4 text-muted font-weight-600">Sum of Squares &sum;(Xi - X̄)&sup2;:</td>
                                                    <td class="text-primary font-weight-bold" id="calc_sum_squared" style="font-family: monospace;">-</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4" class="text-right pr-4 text-muted font-weight-600">Standard Deviation (s):</td>
                                                    <td class="text-dark font-weight-bold" id="calc_std_dev" style="font-family: monospace;">-</td>
                                                </tr>
                                                <tr style="background: #ecfdf5;">
                                                    <td colspan="4" class="text-right pr-4 text-success font-weight-bold">Type A Uncertainty (uA = s / &radic;10):</td>
                                                    <td class="text-success font-weight-bold" id="calc_type_a" style="font-family: monospace;">-</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Linearity Test - Dynamic -->
                    <div class="section-card">
                        <div class="section-header"><i class="fas fa-chart-simple"></i> Linearity Test</div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Linearity points are automatically generated based on Min/Max range and selected weight set.
                                <button type="button" class="btn btn-sm btn-primary float-right" onclick="regenerateLinearityPoints()"><i class="fas fa-sync-alt"></i> Regenerate Points</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="linearityTable">
                                    <thead class="bg-light">
                                    <tr><th>S.No.</th><th>Applied Mass (g)</th><th>Test Reading (g)</th><th>Error (g)</th><th>Uncertainty (g)</th></tr>
                                    </thead>
                                    <tbody id="linearityTableBody">
                                    <tr><td colspan="5" class="text-center">Enter min/max range and select weight set to generate points</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Eccentricity Test -->
                    <div class="section-card">
                        <div class="section-header"><i class="fas fa-dot-circle"></i> Eccentricity Test</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3"><label>Top Left (g)</label><input type="number" step="0.000001" name="ecc_top_left" class="form-control eccentricity-input" value="200.00011"></div>
                                <div class="col-md-3"><label>Top Right (g)</label><input type="number" step="0.000001" name="ecc_top_right" class="form-control eccentricity-input" value="200.00010"></div>
                                <div class="col-md-3"><label>Centre (g)</label><input type="number" step="0.000001" name="ecc_centre" id="ecc_centre" class="form-control eccentricity-input" value="200.00011"></div>
                                <div class="col-md-3"><label>Bottom Left (g)</label><input type="number" step="0.000001" name="ecc_bottom_left" class="form-control eccentricity-input" value="200.00009"></div>
                                <div class="col-md-3"><label>Bottom Right (g)</label><input type="number" step="0.000001" name="ecc_bottom_right" class="form-control eccentricity-input" value="200.00008"></div>
                                <div class="col-md-3"><div class="info-box-small bg-light-blue"><h4 id="max_ecc_error">-</h4><p>Max Eccentricity Error (g)</p></div></div>
                                <div class="col-md-3"><label>d1 (Half Radius) mm</label><input type="number" id="radius_d1" class="form-control" value="150"></div>
                                <div class="col-md-3"><label>d2 (Full Radius) mm</label><input type="number" id="radius_d2" class="form-control" value="300"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Uncertainty Budget -->
                    <div class="section-card">
                        <div class="section-header"><i class="fas fa-calculator"></i> Uncertainty Budget</div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="bg-light"><tr><th>Source</th><th>Value</th><th>Distribution</th><th>Standard Uncertainty</th></tr></thead>
                                    <tbody>
                                    <tr><td>Uncertainty of Standard</td><td><input type="number" step="0.000001" id="u1_estimate" class="form-control u-estimate" value="0.000001"></td><td>Normal</td><td><span id="u1_result">-</span></td></tr>
                                    <tr><td>Drift of Standard</td><td><input type="number" step="0.000001" id="u2_estimate" class="form-control u-estimate" value="0.000000"></td><td>Rectangular</td><td><span id="u2_result">-</span></td></tr>
                                    <tr><td>Temperature Variation</td><td><input type="number" step="0.000001" id="u3_estimate" class="form-control" value="0.000240"></td><td>Rectangular</td><td><span id="u3_result">-</span></td></tr>
                                    <tr><td>Resolution of UUC</td><td><input type="number" step="0.001" id="u4_estimate" class="form-control" value="0.01"></td><td>Rectangular</td><td><span id="u4_result">-</span></td></tr>
                                    <tr><td>Eccentricity</td><td><input type="text" id="u5_estimate_display" class="form-control" readonly></td><td>Rectangular</td><td><span id="u5_result_display">-</span></td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <table class="table table-bordered">
                                        <tr><th>Type A Uncertainty (UA):</th><td><span id="final_ua">-</span> g</td></tr>
                                        <tr><th>U1:</th><td><span id="final_u1">-</span> g</td></tr>
                                        <tr><th>U2:</th><td><span id="final_u2">-</span> g</td></tr>
                                        <tr><th>U3:</th><td><span id="final_u3">-</span> g</td></tr>
                                        <tr><th>U4:</th><td><span id="final_u4">-</span> g</td></tr>
                                        <tr><th>U5:</th><td><span id="final_u5">-</span> g</td></tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <div class="calculation-box">
                                        <strong>Combined Uncertainty (uc):</strong>
                                        <h3 id="combined_unc">-</h3>
                                        <p>uc = √(U1² + U2² + U3² + U4² + U5² + UA²)</p>
                                        <hr>
                                        <strong>Expanded Uncertainty (U):</strong>
                                        <h3 id="expanded_unc">-</h3>
                                        <p>U = uc × k (k=2 for 95% confidence)</p>
                                        <hr>
                                        <strong>Effective Degrees of Freedom (Veff):</strong>
                                        <h4 id="veff">-</h4>
                                    </div>
                                </div>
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
        let linearityPointsCount = 9;
        let debounceTimer;

        // ============================================
        // DECIMAL PLACE DETECTION AND FORMATTING
        // ============================================
        function getDecimalPlaces(value) {
            if (value === undefined || value === null || isNaN(value)) return 2;
            const str = value.toString().trim();
            const decimalIndex = str.indexOf('.');
            if (decimalIndex === -1) return 0;
            return Math.max(0, str.length - decimalIndex - 1);
        }

        function formatNumberWithDecimal(value, decimalPlaces) {
            if (value === null || value === undefined || isNaN(value) || !isFinite(value)) {
                if (decimalPlaces <= 0) return '0';
                return '0.' + '0'.repeat(decimalPlaces);
            }
            return Number(value).toFixed(decimalPlaces);
        }

        function getLeastCountDecimalPlaces() {
            let raw = $('#least_count').val();
            if (raw === undefined || raw === null || raw === '') return 2;
            let str = raw.toString().trim();
            let decimalIndex = str.indexOf('.');
            if (decimalIndex === -1) return 0;
            return Math.max(0, str.length - decimalIndex - 1);
        }

        function formatAllNumbers() {
            let decimalPlaces = getLeastCountDecimalPlaces();

            // Format Repeatability Test readings (50% and 100%)
            $('.reading-input, #fifty_reading_1, #fifty_reading_2, #fifty_reading_3, #fifty_reading_4, #fifty_reading_5, #fifty_reading_6, #fifty_reading_7, #fifty_reading_8, #fifty_reading_9, #fifty_reading_10').each(function() {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    $(this).val(formatNumberWithDecimal(val, decimalPlaces));
                }
            });

            // Format Linearity Test readings
            $('.test-reading, .applied-mass').each(function() {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    $(this).val(formatNumberWithDecimal(val, decimalPlaces));
                }
            });

            // Format Eccentricity Test inputs
            $('.eccentricity-input').each(function() {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    $(this).val(formatNumberWithDecimal(val, decimalPlaces));
                }
            });

            // Format Uncertainty Budget inputs
            $('.u-estimate, #u3_estimate, #u4_estimate').each(function() {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    $(this).val(formatNumberWithDecimal(val, Math.min(decimalPlaces + 3, 6)));
                }
            });

            // Update all displayed values
            updateAllDisplayedValues(decimalPlaces);
        }

        function updateAllDisplayedValues(decimalPlaces) {
            // Update info boxes
            let mean = parseFloat($('#mean_value').text());
            $('#mean_value').text(!isNaN(mean) ? formatNumberWithDecimal(mean, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));

            let stdDev = parseFloat($('#std_deviation').text());
            $('#std_deviation').text(!isNaN(stdDev) ? formatNumberWithDecimal(stdDev, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));

            let typeA = parseFloat($('#type_a_unc').text());
            $('#type_a_unc').text(!isNaN(typeA) ? formatNumberWithDecimal(typeA, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));

            let maxEcc = parseFloat($('#max_ecc_error').text());
            $('#max_ecc_error').text(!isNaN(maxEcc) ? formatNumberWithDecimal(maxEcc, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));

            // Update calculation table
            for(let i = 1; i <= 10; i++) {
                let reading = parseFloat($(`#calc_reading_${i}`).text());
                if (!isNaN(reading)) {
                    $(`#calc_reading_${i}`).text(formatNumberWithDecimal(reading, decimalPlaces));
                }
                let mean2 = parseFloat($(`#calc_mean_${i}`).text());
                if (!isNaN(mean2)) {
                    $(`#calc_mean_${i}`).text(formatNumberWithDecimal(mean2, decimalPlaces));
                }
                let deviation = parseFloat($(`#calc_deviation_${i}`).text());
                if (!isNaN(deviation)) {
                    $(`#calc_deviation_${i}`).text(formatNumberWithDecimal(deviation, decimalPlaces));
                }
                let squared = parseFloat($(`#calc_squared_${i}`).text());
                if (!isNaN(squared)) {
                    $(`#calc_squared_${i}`).text(formatNumberWithDecimal(squared, decimalPlaces));
                }
            }

            // Update uncertainty values
            let finalUa = parseFloat($('#final_ua').text());
            $('#final_ua').text(!isNaN(finalUa) ? formatNumberWithDecimal(finalUa, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));

            let finalU1 = parseFloat($('#final_u1').text());
            $('#final_u1').text(!isNaN(finalU1) ? formatNumberWithDecimal(finalU1, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));

            let finalU2 = parseFloat($('#final_u2').text());
            $('#final_u2').text(!isNaN(finalU2) ? formatNumberWithDecimal(finalU2, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));

            let finalU3 = parseFloat($('#final_u3').text());
            $('#final_u3').text(!isNaN(finalU3) ? formatNumberWithDecimal(finalU3, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));

            let finalU4 = parseFloat($('#final_u4').text());
            $('#final_u4').text(!isNaN(finalU4) ? formatNumberWithDecimal(finalU4, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));

            let finalU5 = parseFloat($('#final_u5').text());
            $('#final_u5').text(!isNaN(finalU5) ? formatNumberWithDecimal(finalU5, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));

            let combined = parseFloat($('#combined_unc').text());
            $('#combined_unc').text(!isNaN(combined) ? formatNumberWithDecimal(combined, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));

            let expanded = parseFloat($('#expanded_unc').text());
            $('#expanded_unc').text(!isNaN(expanded) ? formatNumberWithDecimal(expanded, decimalPlaces) : '0.'.padEnd(decimalPlaces + 2, '0'));
        }

        // ============================================
        // MULTIPLE WEIGHT SETS - ADD/REMOVE
        // ============================================
        (function() {
            let maxWeightRows = 3;

            function updateWeightButtons() {
                let visibleRows = $('.weight-row:visible').length;
                $('.add-weight').hide();
                $('.weight-row:visible .add-weight').show();
                if (visibleRows >= maxWeightRows) {
                    $('.weight-row:visible .add-weight').hide();
                }
                $('.remove-weight').hide();
                $('.weight-row:visible .remove-weight').show();
                $('.weight-row[data-row="1"] .remove-weight').hide();
            }

            $(document).on('click', '.add-weight', function() {
                let currentRowElement = $(this).closest('.weight-row');
                let currentRowNum = parseInt(currentRowElement.data('row'));
                let nextRowNum = currentRowNum + 1;
                if (nextRowNum <= maxWeightRows) {
                    let nextRow = $(`.weight-row[data-row="${nextRowNum}"]`);
                    nextRow.show('slow');
                    updateWeightButtons();
                    let select = nextRow.find('.weight-select');
                    if (select.val()) {
                        select.trigger('change');
                    }
                }
            });

            $(document).on('click', '.remove-weight', function() {
                let row = $(this).closest('.weight-row');
                let rowNum = parseInt(row.data('row'));
                if (rowNum > 1) {
                    row.find('.weight-select').val('');
                    row.find('.sr-input').val('');
                    row.find('.traceability-input').val('');
                    row.find('.valid-upto-input').val('');
                    row.hide('slow');
                    updateWeightButtons();
                }
            });

            $(document).on('change', '.weight-select', function() {
                let selected = $(this).find(':selected');
                let srId = selected.data('sr-id');
                let traceability = selected.data('traceability');
                let validUpto = selected.data('valid-upto');
                let row = $(this).closest('.weight-row');
                let rowNum = row.data('row');
                let srInput = $(`#sr_id_no_${rowNum}`);
                srInput.val(srId || '');
                let traceInput = $(`#traceability_${rowNum}`);
                traceInput.val(traceability || '');
                let validInput = $(`#valid_upto_${rowNum}`);
                validInput.val(validUpto || '');
            });

            $(document).ready(function() {
                updateWeightButtons();
                $('.weight-select').each(function() {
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
        // MULTIPLE REFERENCE STANDARDS - ADD/REMOVE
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
        // CERTIFICATE NUMBER GENERATION
        // ============================================
        function generateCertNumber() {
            let companyId = $('#company_id').val();
            let orderId = $('#order_id').val();
            let taskId = $('#task_id').val();
            let calibDate = $('#calibration_date').val();

            $.ajax({
                url: '{{ route("certificates.get-next-number") }}',
                method: 'GET',
                data: {
                    company_id: companyId,
                    order_id: orderId,
                    task_id: taskId,
                    calibration_date: calibDate
                },
                success: function(response) {
                    if (response.success || response.receipt_no) {
                        $('#receipt_no').val(response.receipt_no || '');
                        if (!$('#edit_cert_number').is(':checked')) {
                            $('#certificate_number').val(response.certificate_number || '');
                            $('#certificate_number_prefix').val(response.prefix || '');
                            $('#certificate_number_suffix').val(response.suffix || '');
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

        // ============================================
        // LINEARITY POINTS
        // ============================================
        function regenerateLinearityPoints() {
            let rangeMin = parseFloat($('#range_min').val());
            let rangeMax = parseFloat($('#range_max').val());
            let weightSetId = $('#weight_set_id').val();

            if (isNaN(rangeMin) || isNaN(rangeMax) || rangeMin === '' || rangeMax === '') {
                console.log('Waiting for valid range values...');
                return;
            }

            if (rangeMin >= rangeMax) {
                Swal.fire('Error', 'Minimum range must be less than Maximum range', 'warning');
                return;
            }

            $('#loadingOverlay').show();

            $.ajax({
                url: '{{ route("certificates.get-linearity-points") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    range_min: rangeMin,
                    range_max: rangeMax,
                    weight_set_id: weightSetId
                },
                success: function(response) {
                    if (response.success && response.points) {
                        updateLinearityTable(response.points);
                    } else {
                        Swal.fire('Error', response.message || 'Failed to generate points', 'error');
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'Server error: ' + (xhr.responseJSON?.message || xhr.statusText);
                    Swal.fire('Error', errorMsg, 'error');
                },
                complete: function() {
                    $('#loadingOverlay').hide();
                }
            });
        }

        function updateLinearityTable(points) {
            let decimalPlaces = getLeastCountDecimalPlaces();
            let tbody = $('#linearityTableBody');
            tbody.empty();

            if (!points || points.length === 0) {
                tbody.html('<tr><td colspan="5" class="text-center">No points generated. Please check your range values.</td></tr>');
                return;
            }

            points.forEach(function(point, index) {
                let formattedPoint = formatNumberWithDecimal(point, decimalPlaces);
                let row = `<tr class="linearity-row">
                <td>${index + 1}</td>
                <td>
                    <input type="number" step="0.000001" name="applied_mass_${index + 1}" class="form-control applied-mass" value="${formattedPoint}" readonly style="background:#f0f0f0;">
                </td>
                <td>
                    <input type="number" step="0.000001" name="test_reading_${index + 1}" class="form-control test-reading" value="${formattedPoint}">
                </td>
                <td>
                    <span class="linearity_error_${index + 1}">${formatNumberWithDecimal(0, decimalPlaces)}</span>
                </td>
                <td>
                    <span class="linearity_unc_${index + 1}">-</span>
                </td>
            </tr>`;
                tbody.append(row);
            });

            $('.test-reading').off('input').on('input', function() {
                let name = $(this).attr('name');
                let index = name.split('_').pop();
                let applied = parseFloat($(`input[name="applied_mass_${index}"]`).val()) || 0;
                let reading = parseFloat($(this).val()) || 0;
                let error = reading - applied;
                $(`.linearity_error_${index}`).text(formatNumberWithDecimal(error, decimalPlaces));
            });
        }

        // ============================================
        // REPEATABILITY CALCULATIONS
        // ============================================
        function calculateRepeatability() {
            let decimalPlaces = getLeastCountDecimalPlaces();
            let readings = [];
            for(let i = 1; i <= 10; i++) {
                let val = parseFloat($(`#reading_${i}`).val());
                if (isNaN(val)) val = 1200.0000;
                readings.push(val);
                $(`#calc_reading_${i}`).text(formatNumberWithDecimal(val, decimalPlaces));
            }
            let n = readings.length, sum = readings.reduce((a,b)=>a+b,0), mean = sum / n;
            let sumSqDiff = 0;
            for(let i = 0; i < n; i++) {
                let dev = readings[i] - mean;
                sumSqDiff += Math.pow(dev, 2);
                $(`#calc_mean_${i+1}`).text(i === 0 ? formatNumberWithDecimal(mean, decimalPlaces) : '');
                $(`#calc_deviation_${i+1}`).text(formatNumberWithDecimal(dev, decimalPlaces));
                $(`#calc_squared_${i+1}`).text(formatNumberWithDecimal(Math.pow(dev,2), decimalPlaces));
            }
            let stdDev = n > 1 ? Math.sqrt(sumSqDiff / (n - 1)) : 0;
            let typeA = stdDev / Math.sqrt(n);
            $('#mean_value').text(formatNumberWithDecimal(mean, decimalPlaces));
            $('#std_deviation').text(formatNumberWithDecimal(stdDev, decimalPlaces));
            $('#type_a_unc').text(formatNumberWithDecimal(typeA, decimalPlaces));
            $('#final_ua').text(formatNumberWithDecimal(typeA, decimalPlaces));
            $('#calc_sum_squared').text(formatNumberWithDecimal(sumSqDiff, decimalPlaces));
            $('#calc_std_dev').text(formatNumberWithDecimal(stdDev, decimalPlaces));
            $('#calc_type_a').text(formatNumberWithDecimal(typeA, decimalPlaces));
            calculateCombinedUncertainty();
        }

        // ============================================
        // UNCERTAINTY CALCULATIONS
        // ============================================
        function calculateCombinedUncertainty() {
            let decimalPlaces = getLeastCountDecimalPlaces();
            let ua = parseFloat($('#final_ua').text()) || 0;
            let u1 = parseFloat($('#final_u1').text()) || 0;
            let u2 = parseFloat($('#final_u2').text()) || 0;
            let u3 = parseFloat($('#final_u3').text()) || 0;
            let u4 = parseFloat($('#final_u4').text()) || 0;
            let u5 = parseFloat($('#final_u5').text()) || 0;
            let combined = Math.sqrt(Math.pow(ua,2)+Math.pow(u1,2)+Math.pow(u2,2)+Math.pow(u3,2)+Math.pow(u4,2)+Math.pow(u5,2));
            let expanded = combined * 2;
            let veff = (Math.pow(combined,4)) / (Math.pow(ua,4)/9);
            $('#combined_unc').text(formatNumberWithDecimal(combined, decimalPlaces));
            $('#expanded_unc').text(formatNumberWithDecimal(expanded, decimalPlaces));
            $('#veff').text(formatNumberWithDecimal(veff, 2));
            $('[class^="linearity_unc_"]').each(function(){
                $(this).text(formatNumberWithDecimal(expanded, decimalPlaces));
            });
            let remarks = $('#remarks_text').val();
            remarks = remarks.replace(/± \[Uncertainty\]/g, '± ' + formatNumberWithDecimal(expanded, decimalPlaces));
            $('#remarks_text').val(remarks);
        }

        function calculateEccentricity() {
            let decimalPlaces = getLeastCountDecimalPlaces();
            let centre = parseFloat($('#ecc_centre').val()) || 0;
            let maxError = 0;
            $('.eccentricity-input').each(function() {
                let error = Math.abs((parseFloat($(this).val()) || 0) - centre);
                if(error > maxError) maxError = error;
            });
            $('#max_ecc_error').text(formatNumberWithDecimal(maxError, decimalPlaces));
            let d1 = parseFloat($('#radius_d1').val()) || 0;
            let d2 = parseFloat($('#radius_d2').val()) || 0;
            let u5 = ((d1/d2) * maxError) / (2 * Math.sqrt(3));
            $('#u5_estimate_display').val(formatNumberWithDecimal(((d1/d2)*maxError), decimalPlaces));
            $('#u5_result_display').text(formatNumberWithDecimal(u5, decimalPlaces));
            $('#final_u5').text(formatNumberWithDecimal(u5, decimalPlaces));
            calculateCombinedUncertainty();
        }

        function calculateTypeB() {
            let decimalPlaces = getLeastCountDecimalPlaces();
            let u1 = (parseFloat($('#u1_estimate').val())||0)/2;
            let u2 = (parseFloat($('#u2_estimate').val())||0)/Math.sqrt(3);
            let u3 = (parseFloat($('#u3_estimate').val())||0)/Math.sqrt(3);
            let u4 = (parseFloat($('#u4_estimate').val())||0)/(2*Math.sqrt(3));
            $('#u1_result').text(formatNumberWithDecimal(u1, decimalPlaces));
            $('#final_u1').text(formatNumberWithDecimal(u1, decimalPlaces));
            $('#u2_result').text(formatNumberWithDecimal(u2, decimalPlaces));
            $('#final_u2').text(formatNumberWithDecimal(u2, decimalPlaces));
            $('#u3_result').text(formatNumberWithDecimal(u3, decimalPlaces));
            $('#final_u3').text(formatNumberWithDecimal(u3, decimalPlaces));
            $('#u4_result').text(formatNumberWithDecimal(u4, decimalPlaces));
            $('#final_u4').text(formatNumberWithDecimal(u4, decimalPlaces));
            calculateCombinedUncertainty();
        }

        // ============================================
        // PDF GENERATION - PREVIEW & DOWNLOAD
        // ============================================
        // PDF GENERATION WITH LOGO & TITLE CHOICES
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
                title: '<i class="fas fa-file-pdf text-danger"></i> PDF Header Logo & Title Options',
                html: `
                    <p class="text-muted" style="font-size:14px; margin-bottom:16px;">
                        Select header options to include in the generated Certificate PDF:
                    </p>
                    <div style="text-align:left; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px;">
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="swal_left_logo" checked>
                            <label class="custom-control-label font-weight-bold text-dark" for="swal_left_logo" style="cursor:pointer; font-size:14px;">
                                <i class="fas fa-shield-alt text-primary mr-1"></i> Show Left Logo (PCSL Company Logo)
                            </label>
                            <div class="text-muted ml-4" style="font-size:12px;">Top-left company logo on all 3 pages</div>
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
                            <div class="text-muted ml-4" style="font-size:12px;">Top-right accreditation logo on all 3 pages</div>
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
            // Collect all form data
            var formData = new FormData(document.getElementById('certificateForm'));
            // Also include fields that are not part of the form (eccentricity radii, u-estimates)
            formData.append('radius_d1', document.getElementById('radius_d1').value || '150');
            formData.append('radius_d2', document.getElementById('radius_d2').value || '300');
            formData.append('u1_estimate', document.getElementById('u1_estimate').value || '0.000001');
            formData.append('u2_estimate', document.getElementById('u2_estimate').value || '0');
            formData.append('u3_estimate', document.getElementById('u3_estimate').value || '0.000240');
            formData.append('u4_estimate', document.getElementById('u4_estimate').value || '0.01');

            // Logo and Title permissions from the popup
            formData.set('include_left_logo', leftLogo);
            formData.set('include_right_logo', rightLogo);
            formData.set('include_header_title', headerTitle !== undefined ? headerTitle : '1');
            formData.set('include_watermark', watermark !== undefined ? watermark : '0');
            formData.set('include_company_address', companyAddress !== undefined ? companyAddress : '1');

            // Collect all linearity rows (applied_mass, test_reading)
            $('#linearityTableBody .linearity-row').each(function(index) {
                var rowNum = index + 1;
                var appliedInput = $(this).find('input[name^="applied_mass_"]');
                var readingInput = $(this).find('input[name^="test_reading_"]');
                if (appliedInput.length) formData.set('applied_mass_' + rowNum, appliedInput.val());
                if (readingInput.length) formData.set('test_reading_' + rowNum, readingInput.val());
            });

            // Show loading
            Swal.fire({
                title: '<i class="fas fa-file-pdf" style="color:#dc3545;"></i> Generating PDF Preview...',
                html: '<p>Please wait while we generate your certificate PDF.</p><br><div class="spinner-border text-danger"></div>',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => { /* keep open while loading */ }
            });

            $.ajax({
                url: '{{ route("certificates.preview-from-form") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        Swal.close();
                        // Show preview modal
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
                    var msg = 'Server error.';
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

        // Allow closing modal by clicking outside
        $(document).on('click', '#pdfPreviewModalOverlay', function(e) {
            if (e.target === this) {
                closePDFPreviewModal();
            }
        });



        // ============================================
        // DOCUMENT READY - MAIN
        // ============================================
        $(document).ready(function() {
            generateCertNumber();
            $('#company_id').on('change', generateCertNumber);

            // Update certificate number when suffix changes
            $('#certificate_number_suffix').on('input', function() {
                updateCertificateNumber();
            });

            // Auto-format numbers when Least Count changes
            $('#least_count').on('input', function() {
                formatAllNumbers();
                calculateRepeatability();
                calculateEccentricity();
                calculateTypeB();
            });

            // Trigger linearity point generation when range or weight set changes
            function handleRangeChange() {
                if (debounceTimer) clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    let rangeMin = $('#range_min').val();
                    let rangeMax = $('#range_max').val();
                    if (rangeMin && rangeMax && rangeMin !== '' && rangeMax !== '') {
                        regenerateLinearityPoints();
                    }
                }, 500);
            }

            // Bind events for range inputs
            $('#range_min, #range_max').on('input', handleRangeChange);
            $('#weight_set_id').on('change', function() {
                let rangeMin = $('#range_min').val();
                let rangeMax = $('#range_max').val();
                if (rangeMin && rangeMax && rangeMin !== '' && rangeMax !== '') {
                    regenerateLinearityPoints();
                }
            });

            // Bind other calculation events
            $('.reading-input').on('input', calculateRepeatability);
            $('.eccentricity-input, #radius_d1, #radius_d2').on('input', calculateEccentricity);
            $('.u-estimate, #u3_estimate, #u4_estimate').on('input', calculateTypeB);

            // Window functions for buttons
            window.toggleCalculationTable = function() {
                $('#calculationTable').slideToggle(200, function() {
                    if ($(this).is(':visible')) {
                        $('#toggleDetailsBtnText').text('Hide Breakdown');
                    } else {
                        $('#toggleDetailsBtnText').text('Analysis Breakdown');
                    }
                });
            };

            window.generateRandomReadings = function() {
                let decimalPlaces = getLeastCountDecimalPlaces();
                for(let i=1;i<=10;i++) {
                    $(`#reading_${i}`).val(formatNumberWithDecimal((1200.0000 + (Math.random()-0.5)*0.024), decimalPlaces));
                }
                calculateRepeatability();
            };

            window.resetReadingsToDefault = function() {
                let decimalPlaces = getLeastCountDecimalPlaces();
                let defaults = [1200.0000,1200.0000,1200.0000,1200.0000,1200.0100,1200.0300,1200.0000,1200.0000,1200.0000,1200.0000];
                for(let i=1;i<=10;i++) {
                    $(`#reading_${i}`).val(formatNumberWithDecimal(defaults[i-1], decimalPlaces));
                }
                calculateRepeatability();
            };

            window.regenerateLinearityPoints = regenerateLinearityPoints;

            // Initial calculations with formatting
            setTimeout(function() {
                formatAllNumbers();
                calculateRepeatability();
                calculateEccentricity();
                calculateTypeB();

                let rangeMin = $('#range_min').val();
                let rangeMax = $('#range_max').val();
                if (rangeMin && rangeMax && rangeMin !== '' && rangeMax !== '') {
                    regenerateLinearityPoints();
                }
            }, 1000);
        });

        // ============================================
        // REMARKS - ADD/REMOVE ROWS (All rows removable)
        // ============================================
        (function() {
            let maxRemarkRows = 50;
            let currentRemarkRow = 8;

            function updateRemarkButtons() {
                let visibleRows = $('#remarksTableBody .remark-row:visible').length;

                // Show/hide add button
                if (visibleRows >= maxRemarkRows) {
                    $('#addRemarkRow').hide();
                } else {
                    $('#addRemarkRow').show();
                }

                // Show all remove buttons (all rows can be removed)
                $('.remove-remark-row').show();

                // If only one row is visible, hide its remove button (keep at least one remark)
                if (visibleRows <= 1) {
                    $('#remarksTableBody .remark-row:visible .remove-remark-row').hide();
                }
            }

            // Add remark row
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

            // Remove remark row
            $(document).on('click', '.remove-remark-row', function() {
                let row = $(this).closest('.remark-row');
                let rowNum = parseInt(row.data('row'));
                let visibleRows = $('#remarksTableBody .remark-row:visible').length;

                // Don't allow removing the last row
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

                // Renumber remaining rows
                $('#remarksTableBody .remark-row').each(function(index) {
                    let newNum = index + 1;
                    $(this).find('td:first-child').text(newNum);
                    $(this).attr('data-row', newNum);

                    // Update name attributes
                    $(this).find('.remark-text').attr('name', 'remark_' + newNum);
                });

                // Update current row counter
                currentRemarkRow = $('#remarksTableBody .remark-row').length;

                updateRemarkButtons();
            });

            // Initialize
            $(document).ready(function() {
                updateRemarkButtons();
            });
        })();

        // ============================================
        // NOTES - COLLAPSIBLE ACCORDION & ADD/REMOVE ROWS
        // ============================================
        (function() {
            // Toggle collapse
            $('#notesSectionHeader').on('click', function() {
                $('#notesSectionBody').slideToggle(200, function() {
                    if ($(this).is(':visible')) {
                        $('#notesToggleText').text('Click to Collapse');
                        $('#notesBadgeToggle i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                        $('#notesBadgeToggle').removeClass('badge-secondary').addClass('badge-primary');
                    } else {
                        $('#notesToggleText').text('Click to Expand');
                        $('#notesBadgeToggle i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                        $('#notesBadgeToggle').removeClass('badge-primary').addClass('badge-secondary');
                    }
                });
            });

            let maxNoteRows = 50;
            let currentNoteRow = $('#notesTableBody .note-row').length || 5;

            function updateNoteButtons() {
                let visibleRows = $('#notesTableBody .note-row:visible').length;
                if (visibleRows >= maxNoteRows) {
                    $('#addNoteRow').hide();
                } else {
                    $('#addNoteRow').show();
                }
                $('.remove-note-row').show();
                if (visibleRows <= 1) {
                    $('#notesTableBody .note-row:visible .remove-note-row').hide();
                }
            }

            // Add note row
            $('#addNoteRow').on('click', function(e) {
                e.stopPropagation();
                let visibleRows = $('#notesTableBody .note-row:visible').length;
                if (visibleRows < maxNoteRows) {
                    currentNoteRow++;
                    let newRowNum = currentNoteRow;
                    let newRow = `
                        <tr class="note-row" data-row="${newRowNum}">
                            <td class="font-weight-bold text-center align-middle">${newRowNum}</td>
                            <td>
                                <input type="text" name="note_${newRowNum}" class="form-control note-text" placeholder="Enter note detail..." style="width:100%;">
                            </td>
                            <td class="text-center align-middle">
                                <button type="button" class="btn btn-danger btn-sm remove-note-row" title="Remove this note">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                    $('#notesTableBody').append(newRow);
                    updateNoteButtons();
                }
            });

            // Remove note row
            $(document).on('click', '.remove-note-row', function(e) {
                e.stopPropagation();
                let row = $(this).closest('.note-row');
                let visibleRows = $('#notesTableBody .note-row:visible').length;
                if (visibleRows <= 1) {
                    return;
                }
                row.remove();
                // Renumber remaining note rows
                $('#notesTableBody .note-row').each(function(index) {
                    let newNum = index + 1;
                    $(this).find('td:first-child').text(newNum);
                    $(this).attr('data-row', newNum);
                    $(this).find('.note-text').attr('name', 'note_' + newNum);
                });
                currentNoteRow = $('#notesTableBody .note-row').length;
                updateNoteButtons();
            });

            $(document).ready(function() {
                updateNoteButtons();
            });
        })();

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
                        return; // prevent duplicate rapid firing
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

        // ============================================
        // CERTIFICATE NUMBER & RECEIPT NUMBER LIVE SYNC
        // ============================================
        function fetchCertificateNumbers() {
            let companyId = $('#company_id').val();
            let orderId = $('#order_id').val();
            let taskId = $('#task_id').val();
            let calibDate = $('#calibration_date').val();

            $.ajax({
                url: "{{ route('certificates.get-next-number') }}",
                type: 'GET',
                data: {
                    company_id: companyId,
                    order_id: orderId,
                    task_id: taskId,
                    calibration_date: calibDate
                },
                success: function(res) {
                    if (res.receipt_no) {
                        $('#receipt_no').val(res.receipt_no);
                    }
                    if (!$('#edit_cert_number').is(':checked')) {
                        $('#certificate_number').val(res.certificate_number);
                        $('#certificate_number_prefix').val(res.prefix);
                        $('#certificate_number_suffix').val(res.suffix);
                        CertAuditTracker.updateCertBadge(res.certificate_number);
                        CertAuditTracker.addEvent('Certificate No Assigned', res.certificate_number, 'fa-certificate', 'success', '#d4edda', 'cert_num_' + res.certificate_number);
                    }
                    if (res.company) {
                        if (res.company.id && !$('#company_id').val()) {
                            $('#company_id').val(res.company.id);
                        }
                        if (res.company.address && !$('#company_address').val()) {
                            $('#company_address').val(res.company.address);
                        }
                    }
                }
            });
        }

        $('#edit_cert_number').on('change', function() {
            if ($(this).is(':checked')) {
                $('#certificate_number').prop('readonly', false).focus().css('background', '#ffffff');
                CertAuditTracker.addEvent('Manual Edit Enabled', 'Certificate number unlocked for custom editing', 'fa-unlock', 'warning', '#fff3cd');
            } else {
                $('#certificate_number').prop('readonly', true).css('background', '#f8fafc');
                fetchCertificateNumbers();
            }
        });

        $('#certificate_number').on('change', function() {
            let val = $(this).val();
            if (val) {
                CertAuditTracker.updateCertBadge(val);
                CertAuditTracker.addEvent('Custom Certificate No Set', val, 'fa-certificate', 'primary', '#cce5ff', 'custom_cert_' + val);
            }
        });

        // When Link Order changes: Auto-fills company, address, dates, receipt_no, and cert_number
        $('#order_id').on('change', function() {
            let selected = $(this).find(':selected');
            let orderText = selected.text().trim();
            let compId = selected.data('company-id');
            let compAddress = selected.data('company-address');
            let taskId = selected.attr('data-task-id') || selected.data('task-id');
            let orderDate = selected.data('order-date');
            let receiptNo = selected.data('receipt-no');
            let certNum = selected.data('cert-num');

            $('#task_id').val(taskId || '');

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
            fetchCertificateNumbers();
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
            fetchCertificateNumbers();
        });

        $('#calibration_date').on('change', function() {
            let dt = $(this).val();
            CertAuditTracker.addEvent('Calibration Date Set', dt, 'fa-calendar-alt', 'warning', '#fff3cd', 'cal_date_' + dt);
            fetchCertificateNumbers();
        });

        $('#weight_set_id').on('change', function() {
            let wsName = $(this).find(':selected').text().trim();
            if ($(this).val()) {
                CertAuditTracker.addEvent('Weight Set Standard Selected', wsName, 'fa-weight-hanging', 'secondary', '#e2d9f3', 'ws_' + $(this).val());
            }
        });

        $('#calibrated_at').on('change', function() {
            let val = $(this).val();
            CertAuditTracker.addEvent('Calibration Location Set', 'Calibrated at: ' + val, 'fa-map-marker-alt', 'info', '#d1ecf1', 'cal_at_' + val);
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

        // Hook PDF preview button
        let originalPreviewFromForm = window.previewFromForm;
        if (typeof originalPreviewFromForm === 'function') {
            window.previewFromForm = function() {
                CertAuditTracker.addEvent('Generated PDF Preview', 'Opening certificate preview modal', 'fa-file-pdf', 'danger', '#f8d7da');
                return originalPreviewFromForm.apply(this, arguments);
            };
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

            if ($('#order_id').val()) {
                $('#order_id').trigger('change');
            } else if ($('#company_id').val()) {
                $('#company_id').trigger('change');
            } else {
                fetchCertificateNumbers();
            }
            updateNoteButtons();
        });
    </script>
@endsection
