{{-- resources/views/certificates/edit.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Edit Calibration Certificate - ' . ($certificate->certificate_number ?? 'N/A'))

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
                        <i class="fas fa-edit"></i> Edit Calibration Certificate: <strong>{{ $certificate->certificate_number ?? 'N/A' }}</strong>
                    </h1>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-danger" onclick="generatePDF()">
                            <i class="fas fa-file-pdf"></i> Generate PDF
                        </button>
                        <a href="{{ route('certificates.show', $certificate->id) }}" class="btn btn-info">
                            <i class="fas fa-eye"></i> View Certificate
                        </a>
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
                        <form action="{{ route('certificates.update', $certificate->id) }}" method="POST" id="certificateForm">
                        @csrf
                        @method('PUT')

                <!-- Certificate Information -->
                    <div class="section-card">
                        <div class="section-header">
                            <i class="fas fa-info-circle"></i> General Information
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="required">Certificate No</label>
                                        <input type="text" name="certificate_number" id="certificate_number" class="form-control" value="{{ $certificate->certificate_number ?? '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="required">Date of Calibration</label>
                                        <input type="date" name="calibration_date" id="calibration_date" class="form-control" value="{{ $certificate->certificate_date ? $certificate->certificate_date->format('Y-m-d') : date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="required">Date of Issue</label>
                                        <input type="date" name="issue_date" id="issue_date" class="form-control" value="{{ $certificate->issue_date ? $certificate->issue_date->format('Y-m-d') : date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="required">Recom. Due Date</label>
                                        <input type="date" name="next_calibration_date" id="next_calibration_date" class="form-control" value="{{ $certificate->next_calibration_date ? $certificate->next_calibration_date->format('Y-m-d') : date('Y-m-d', strtotime('+1 year')) }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Details -->
                    <div class="section-card">
                        <div class="section-header">
                            <i class="fas fa-building"></i> Customer Details
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="required">Company Name</label>
                                        <select name="company_id" id="company_id" class="form-control" required>
                                            <option value="">Select Company</option>
                                            @foreach($companies ?? [] as $company)
                                                <option value="{{ $company->id }}" data-code="{{ substr($company->name, 0, 3) }}" {{ ($certificate->company_id ?? '') == $company->id ? 'selected' : '' }}>
                                                    {{ $company->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Address</label>
                                        <input type="text" name="company_address" class="form-control" value="{{ $certificate->company_address ?? '' }}" placeholder="Company Address">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Receipt No</label>
                                                <input type="text" name="receipt_no" id="receipt_no" class="form-control" value="{{ $certificate->receipt_no ?? '' }}" readonly>
                                            </div>
                                        </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Date of Receipt</label>
                                                <input type="date" name="receipt_date" class="form-control" value="{{ $certificate->receipt_date ? $certificate->receipt_date->format('Y-m-d') : date('Y-m-d') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Calibrated at</label>
                                                <select name="calibrated_at" id="calibrated_at" class="form-control">
                                                    <option value="location" {{ strtolower($certificate->calibrated_at ?? '') == 'location' || strtolower($certificate->calibrated_at ?? '') == 'inhouse' ? 'selected' : '' }}>Inhouse</option>
                                                    <option value="onsite" {{ strtolower($certificate->calibrated_at ?? '') == 'onsite' ? 'selected' : '' }}>Onsite</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Cond. On Receipt</label>
                                                <select name="condition_on_receipt" class="form-control">
                                                    <option value="Good" {{ $certificate->condition_on_receipt == 'Good' ? 'selected' : '' }}>Good</option>
                                                    <option value="Satisfactory" {{ $certificate->condition_on_receipt == 'Satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                                    <option value="Damaged" {{ $certificate->condition_on_receipt == 'Damaged' ? 'selected' : '' }}>Damaged</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Location</label>
                                                <input type="text" name="location" class="form-control" value="{{ $certificate->location ?? '' }}" placeholder="Test Location">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" id="locationFields">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Challan No</label>
                                                <input type="text" name="challan_no" id="challan_no" class="form-control" value="{{ $certificate->challan_no ?? '' }}" placeholder="Enter Challan Number">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Challan Date</label>
                                                <input type="date" name="challan_date" id="challan_date" class="form-control" value="{{ $certificate->challan_date ? (is_string($certificate->challan_date) ? $certificate->challan_date : $certificate->challan_date->format('Y-m-d')) : date('Y-m-d') }}">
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
                                        <input type="text" name="equipment_description" class="form-control" value="{{ $certificate->equipment_description ?? 'Digital Weighing Balance' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Make</label>
                                        <input type="text" name="make" class="form-control" value="{{ $certificate->make ?? '' }}" placeholder="Manufacturer">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Range Min (g)</label>
                                        <input type="number" step="0.000001" name="range_min" id="range_min" class="form-control" value="{{ $certificate->range_min ?? '' }}" placeholder="Min value">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Range Max (g)</label>
                                        <input type="number" step="0.000001" name="range_max" id="range_max" class="form-control" value="{{ $certificate->range_max ?? '' }}" placeholder="Max value">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Model No</label>
                                        <input type="text" name="model_no" class="form-control" value="{{ $certificate->model_no ?? '' }}" placeholder="Model Number">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Least Count</label>
                                        <div class="input-group">
                                            <input type="number" step="0.000001" name="least_count" id="least_count" class="form-control" value="{{ $certificate->least_count ?? '0.01' }}">
                                            <div class="input-group-append">
                                                <select name="least_count_unit" class="form-control" style="width: 80px;">
                                                    <option value="g" {{ ($certificate->least_count_unit ?? 'g') == 'g' ? 'selected' : '' }}>g</option>
                                                    <option value="mg" {{ ($certificate->least_count_unit ?? 'g') == 'mg' ? 'selected' : '' }}>mg</option>
                                                    <option value="kg" {{ ($certificate->least_count_unit ?? 'g') == 'kg' ? 'selected' : '' }}>kg</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Serial No</label>
                                        <input type="text" name="serial_no" class="form-control" value="{{ $certificate->serial_no ?? '' }}" placeholder="Serial Number">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Class</label>
                                        <input type="text" name="equipment_class" class="form-control" value="{{ $certificate->equipment_class ?? '' }}" placeholder="Equipment class">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Identification No</label>
                                        <input type="text" name="identification_no" class="form-control" value="{{ $certificate->identification_no ?? '' }}" placeholder="ID Number">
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
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Weight Set Name</label>
                                        <select name="weight_set_id" id="weight_set_id" class="form-control">
                                            <option value="">Select Weight Set</option>
                                            @foreach($weightSets ?? [] as $weightSet)
                                                <option value="{{ $weightSet->id }}"
                                                        data-valid-upto="{{ $weightSet->valid_upto }}"
                                                        data-traceability="{{ $weightSet->traceability }}"
                                                    {{ ($certificate->weight_set_id ?? '') == $weightSet->id ? 'selected' : '' }}>
                                                    {{ $weightSet->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>SR No. / ID No.</label>
                                        <select name="sr_id_no" id="sr_id_no" class="form-control">
                                            <option value="">Select SR/ID No</option>
                                            @foreach($srIdNos ?? [] as $srIdNo)
                                                <option value="{{ $srIdNo->sr_id_no }}" {{ ($certificate->sr_id_no ?? '') == $srIdNo->sr_id_no ? 'selected' : '' }}>
                                                    {{ $srIdNo->sr_id_no }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Traceability</label>
                                        <input type="text" name="traceability" id="traceability" class="form-control" value="{{ $certificate->traceability ?? '' }}" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Valid Upto</label>
                                        <input type="date" name="standard_valid_upto" id="standard_valid_upto" class="form-control" value="{{ $certificate->standard_valid_upto ?? '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Work Instruction No.</label>
                                        <input type="text" name="work_instruction_no" class="form-control" value="{{ $certificate->work_instruction_no ?? 'WI/CAL/001' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Ref. Standard No.</label>
                                        <input type="text" name="ref_standard_no" class="form-control" value="{{ $certificate->ref_standard_no ?? 'OIML R-76 - 1 & 2' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h6 class="mt-2 mb-2"><i class="fas fa-thermometer-half"></i> Environmental Details</h6>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Temperature (°C)</label>
                                        <input type="number" step="0.1" name="ambient_temperature" id="ambient_temperature" class="form-control" value="{{ $certificate->ambient_temperature ?? '25.5' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Relative Humidity (%)</label>
                                        <input type="number" step="0.1" name="ambient_humidity" id="ambient_humidity" class="form-control" value="{{ $certificate->ambient_humidity ?? '55' }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        $('#weight_set_id').on('change', function() {
                            let selected = $(this).find(':selected');
                            let validUpto = selected.data('valid-upto');
                            let traceability = selected.data('traceability');
                            $('#standard_valid_upto').val(validUpto || '');
                            $('#traceability').val(traceability || '');
                        });
                    </script>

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
                                                <h3 class="font-weight-bold mb-0 text-dark mt-1" id="mean_value" style="font-family: 'JetBrains Mono', 'Courier New', monospace; font-size: 20px; color: #0f172a;">{{ number_format($repeatabilityData->avg('hundred_percent_reading') ?? 0, 6) }}</h3>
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
                                                <h3 class="font-weight-bold mb-0 text-dark mt-1" id="std_deviation" style="font-family: 'JetBrains Mono', 'Courier New', monospace; font-size: 20px; color: #0f172a;">{{ number_format($repeatabilityData->avg('standard_deviation') ?? 0, 6) }}</h3>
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
                                                <h3 class="font-weight-bold mb-0 text-success mt-1" id="type_a_unc" style="font-family: 'JetBrains Mono', 'Courier New', monospace; font-size: 20px;">{{ number_format($repeatabilityData->avg('type_a_uncertainty') ?? 0, 6) }}</h3>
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
                                                        @php
                                                            $readingVal = $repeatabilityData->where('reading_number', $i)->first();
                                                        @endphp
                                                        <td style="padding: 4px;">
                                                            <input type="number" step="0.000001" name="fifty_reading_{{ $i }}" id="fifty_reading_{{ $i }}" class="form-control form-control-sm text-center font-weight-600 shadow-none" value="{{ number_format($readingVal->fifty_percent_reading ?? 600.0000, 6) }}" style="border-radius: 6px; border: 1px solid #cbd5e1; font-family: monospace; font-size: 12.5px; background: #fffdf5;">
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
                                                        @php
                                                            $readingVal = $repeatabilityData->where('reading_number', $i)->first();
                                                        @endphp
                                                        <td style="padding: 4px;">
                                                            <input type="number" step="0.000001" name="reading_{{ $i }}" id="reading_{{ $i }}" class="form-control form-control-sm text-center font-weight-600 reading-input shadow-none" value="{{ number_format($readingVal->hundred_percent_reading ?? 1200.0000, 6) }}" style="border-radius: 6px; border: 1.5px solid #86efac; font-family: monospace; font-size: 12.5px; background: #fafffc; color: #0f172a;">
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
                                    @foreach($linearityData as $data)
                                        <tr class="linearity-row">
                                            <td>{{ $data->serial_no }}</td>
                                            <td><input type="number" step="0.000001" name="applied_mass_{{ $data->serial_no }}" class="form-control applied-mass" value="{{ number_format($data->applied_mass, 6) }}" readonly style="background:#f0f0f0;"></td>
                                            <td><input type="number" step="0.000001" name="test_reading_{{ $data->serial_no }}" class="form-control test-reading" value="{{ number_format($data->test_reading, 6) }}"></td>
                                            <td><span class="linearity_error_{{ $data->serial_no }}">{{ number_format($data->error, 10) }}</span></td>
                                            <td><span class="linearity_unc_{{ $data->serial_no }}">{{ number_format($data->uncertainty, 10) }}</span></td>
                                        </tr>
                                    @endforeach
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
                                <div class="col-md-3"><label>Top Left (g)</label><input type="number" step="0.000001" name="ecc_top_left" class="form-control eccentricity-input" value="{{ number_format($eccentricityData->where('position', 'Top Left')->first()->test_reading ?? 200.00011, 6) }}"></div>
                                <div class="col-md-3"><label>Top Right (g)</label><input type="number" step="0.000001" name="ecc_top_right" class="form-control eccentricity-input" value="{{ number_format($eccentricityData->where('position', 'Top Right')->first()->test_reading ?? 200.00010, 6) }}"></div>
                                <div class="col-md-3"><label>Centre (g)</label><input type="number" step="0.000001" name="ecc_centre" id="ecc_centre" class="form-control eccentricity-input" value="{{ number_format($eccentricityData->where('position', 'Centre')->first()->test_reading ?? 200.00011, 6) }}"></div>
                                <div class="col-md-3"><label>Bottom Left (g)</label><input type="number" step="0.000001" name="ecc_bottom_left" class="form-control eccentricity-input" value="{{ number_format($eccentricityData->where('position', 'Bottom Left')->first()->test_reading ?? 200.00009, 6) }}"></div>
                                <div class="col-md-3"><label>Bottom Right (g)</label><input type="number" step="0.000001" name="ecc_bottom_right" class="form-control eccentricity-input" value="{{ number_format($eccentricityData->where('position', 'Bottom Right')->first()->test_reading ?? 200.00008, 6) }}"></div>
                                <div class="col-md-3"><div class="info-box-small bg-light-blue"><h4 id="max_ecc_error">{{ number_format($eccentricityData->max('deviation_from_centre') ?? 0, 6) }}</h4><p>Max Eccentricity Error (g)</p></div></div>
                                <div class="col-md-3"><label>d1 (Half Radius) mm</label><input type="number" id="radius_d1" class="form-control" value="{{ $eccentricityData->first()->d1 ?? 150 }}"></div>
                                <div class="col-md-3"><label>d2 (Full Radius) mm</label><input type="number" id="radius_d2" class="form-control" value="{{ $eccentricityData->first()->d2 ?? 300 }}"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Uncertainty Budget -->
                    <div class="section-card">
                        <div class="section-header"><i class="fas fa-calculator"></i> Uncertainty Budget</div>
                        <div class="card-body">
                            @php $uncBudget = $uncertaintyBudgets->first(); @endphp
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="bg-light"><tr><th>Source</th><th>Value</th><th>Distribution</th><th>Standard Uncertainty</th></tr></thead>
                                    <tbody>
                                    <tr>
                                        <td>Uncertainty of Standard</td>
                                        <td><input type="number" step="0.000001" id="u1_estimate" class="form-control u-estimate" value="{{ $uncBudget->u1_value ?? 0.000001 }}"></td>
                                        <td>Normal</td>
                                        <td><span id="u1_result">{{ number_format($uncBudget->u1_standard_uncertainty ?? 0, 10) }}</span></td>
                                    </tr>
                                    <tr>
                                        <td>Drift of Standard</td>
                                        <td><input type="number" step="0.000001" id="u2_estimate" class="form-control u-estimate" value="{{ $uncBudget->u2_value ?? 0 }}"></td>
                                        <td>Rectangular</td>
                                        <td><span id="u2_result">{{ number_format($uncBudget->u2_drift_uncertainty ?? 0, 10) }}</span></td>
                                    </tr>
                                    <tr>
                                        <td>Temperature Variation</td>
                                        <td><input type="number" step="0.000001" id="u3_estimate" class="form-control" value="{{ $uncBudget->u3_value ?? 0.000240 }}"></td>
                                        <td>Rectangular</td>
                                        <td><span id="u3_result">{{ number_format($uncBudget->u3_temperature_uncertainty ?? 0, 10) }}</span></td>
                                    </tr>
                                    <tr>
                                        <td>Resolution of UUC</td>
                                        <td><input type="number" step="0.001" id="u4_estimate" class="form-control" value="{{ $uncBudget->u4_value ?? 0.01 }}"></td>
                                        <td>Rectangular</td>
                                        <td><span id="u4_result">{{ number_format($uncBudget->u4_resolution_uncertainty ?? 0, 10) }}</span></td>
                                    </tr>
                                    <tr>
                                        <td>Eccentricity</td>
                                        <td><input type="text" id="u5_estimate_display" class="form-control" readonly value="{{ number_format($uncBudget->u5_eccentricity_uncertainty ?? 0, 10) }}"></td>
                                        <td>Rectangular</td>
                                        <td><span id="u5_result_display">{{ number_format($uncBudget->u5_eccentricity_uncertainty ?? 0, 10) }}</span></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <table class="table table-bordered">
                                        <tr><th>Type A Uncertainty (UA):</th><td><span id="final_ua">{{ number_format($uncBudget->type_a_uncertainty ?? 0, 10) }}</span> g</td></tr>
                                        <tr><th>U1:</th><td><span id="final_u1">{{ number_format($uncBudget->u1_standard_uncertainty ?? 0, 10) }}</span> g</td></tr>
                                        <tr><th>U2:</th><td><span id="final_u2">{{ number_format($uncBudget->u2_drift_uncertainty ?? 0, 10) }}</span> g</td></tr>
                                        <tr><th>U3:</th><td><span id="final_u3">{{ number_format($uncBudget->u3_temperature_uncertainty ?? 0, 10) }}</span> g</td></tr>
                                        <tr><th>U4:</th><td><span id="final_u4">{{ number_format($uncBudget->u4_resolution_uncertainty ?? 0, 10) }}</span> g</td></tr>
                                        <tr><th>U5:</th><td><span id="final_u5">{{ number_format($uncBudget->u5_eccentricity_uncertainty ?? 0, 10) }}</span> g</td></tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <div class="calculation-box">
                                        <strong>Combined Uncertainty (uc):</strong>
                                        <h3 id="combined_unc">{{ number_format($uncBudget->combined_uncertainty ?? 0, 10) }}</h3>
                                        <p>uc = √(U1² + U2² + U3² + U4² + U5² + UA²)</p>
                                        <hr>
                                        <strong>Expanded Uncertainty (U):</strong>
                                        <h3 id="expanded_unc">{{ number_format($uncBudget->expanded_uncertainty ?? 0, 10) }}</h3>
                                        <p>U = uc × k (k=2 for 95% confidence)</p>
                                        <hr>
                                        <strong>Effective Degrees of Freedom (Veff):</strong>
                                        <h4 id="veff">{{ number_format($uncBudget->effective_degrees_freedom ?? 0, 2) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Remarks -->
                    <div class="section-card">
                        <div class="section-header"><i class="fas fa-file-alt"></i> Remarks</div>
                        <div class="card-body">
                            <textarea name="remarks" class="form-control" rows="8" id="remarks_text">{{ $certificate->remarks ?? '' }}</textarea>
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
                                    @php
                                        $notesList = array_values(array_filter(explode("\n", $certificate->notes ?? '')));
                                        if (empty($notesList)) {
                                            $notesList = ['Note 1', 'Note 2', 'Note 3', 'Note 4', 'Note 5'];
                                        }
                                    @endphp
                                    @foreach($notesList as $index => $noteItem)
                                        <tr class="note-row" data-row="{{ $index + 1 }}">
                                            <td class="font-weight-bold text-center align-middle">{{ $index + 1 }}</td>
                                            <td>
                                                <input type="text" name="note_{{ $index + 1 }}" class="form-control note-text" value="{{ $noteItem }}" placeholder="Enter note detail..." style="width:100%;">
                                            </td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-danger btn-sm remove-note-row" onclick="removeNoteRow(this)" title="Remove this note">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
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
                                <div class="col-md-4"><label>Authorized Signatory</label><input type="text" name="authorized_signatory" class="form-control" value="{{ $certificate->authorized_signatory ?? 'Afzal Hussain' }}"></div>
                                <div class="col-md-4"><label>Designation</label><input type="text" name="authorized_designation" class="form-control" value="{{ $certificate->authorized_designation ?? 'QM' }}"></div>
                                <div class="col-md-4"><label>Calibrated By</label><select name="calibrated_by" class="form-control"><option value="Md. Tufajjal Miah" {{ ($certificate->calibrated_by ?? '') == 'Md. Tufajjal Miah' ? 'selected' : '' }}>Md. Tufajjal Miah</option><option value="Other" {{ ($certificate->calibrated_by ?? '') == 'Other' ? 'selected' : '' }}>Other</option></select></div>
                                <div class="col-md-6"><label>Designation</label><input type="text" name="calibrated_designation" class="form-control" value="{{ $certificate->calibrated_designation ?? 'Sr. Calibration Engineer' }}"></div>
                                <div class="col-md-6"><label>Laboratory In-charge</label><input type="text" name="laboratory_incharge" class="form-control" value="{{ $certificate->laboratory_incharge ?? '' }}"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Update Certificate</button>
                        <button type="button" class="btn btn-danger btn-lg" onclick="generatePDF()"><i class="fas fa-file-pdf"></i> Generate PDF</button>
                        <a href="{{ route('certificates.show', $certificate->id) }}" class="btn btn-info btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Side: Dedicated Certificate Audit Log & History Panel -->
        <div class="col-xl-3 col-lg-4">
            <div class="sticky-top" style="top: 20px; z-index: 10;">
                <!-- Dedicated Certificate Audit Log Card -->
                <div class="card shadow-sm border-0 mb-3" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2 px-3">
                        <div>
                            <h5 class="card-title font-weight-bold mb-0" style="font-size: 13.5px;">
                                <i class="fas fa-history text-danger mr-1"></i> Certificate Audit Log
                            </h5>
                            <span id="currentCertBadge" class="badge badge-primary text-white font-weight-bold" style="font-size: 10px;">
                                {{ $certificate->certificate_number }}
                            </span>
                        </div>
                        <a href="{{ route('audit-logs.index') }}" target="_blank" class="btn btn-xs btn-outline-light font-weight-bold">
                            View All <i class="fas fa-external-link-alt ml-1" style="font-size: 9px;"></i>
                        </a>
                    </div>
                    
                    <!-- Session Activity Header -->
                    <div class="bg-light p-2 border-bottom d-flex justify-content-between align-items-center" style="font-size: 11.5px;">
                        <span class="text-muted"><i class="fas fa-edit mr-1 text-primary"></i> <span id="certLogCount">{{ count($auditLogs ?? []) + 1 }}</span> Event(s) logged</span>
                        <span class="badge badge-warning text-dark px-2 py-1" id="certLiveStatus"><i class="fas fa-edit mr-1" style="font-size: 8px;"></i> Edit Mode Active</span>
                    </div>

                    <div class="card-body p-0" style="max-height: 440px; overflow-y: auto;">
                        <ul class="list-group list-group-flush" id="currentCertAuditList">
                            <!-- Live session item -->
                            <li class="list-group-item px-3 py-2 border-bottom" style="font-size: 12px; background: #fffbe6;">
                                <div class="d-flex align-items-start">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center mr-2 mt-1 flex-shrink-0" style="width: 26px; height: 26px; background: #fff3cd;">
                                        <i class="fas fa-edit text-warning" style="font-size: 11px;"></i>
                                    </div>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="font-weight-600 text-dark" style="line-height: 1.3;">
                                            Opened certificate for editing
                                        </div>
                                        <div class="text-muted d-flex justify-content-between align-items-center mt-1" style="font-size: 10.5px;">
                                            <span><i class="fas fa-user mr-1 text-secondary"></i>{{ Auth::user() ? Auth::user()->name : 'User' }}</span>
                                            <span class="cert-log-time"><i class="far fa-clock mr-1 text-secondary"></i>Just now</span>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- Previous Persistent Logs for this Certificate -->
                            @forelse($auditLogs ?? [] as $log)
                                @php
                                    $actionStyles = [
                                        'Created' => ['icon' => 'fa-plus-circle', 'color' => 'success', 'bg' => '#d4edda'],
                                        'Updated' => ['icon' => 'fa-edit', 'color' => 'primary', 'bg' => '#cce5ff'],
                                        'Viewed' => ['icon' => 'fa-eye', 'color' => 'info', 'bg' => '#d1ecf1'],
                                        'Downloaded' => ['icon' => 'fa-download', 'color' => 'purple', 'bg' => '#e2d9f3'],
                                        'Printed' => ['icon' => 'fa-print', 'color' => 'secondary', 'bg' => '#e9ecef'],
                                        'Deleted' => ['icon' => 'fa-trash-alt', 'color' => 'danger', 'bg' => '#f8d7da'],
                                    ];
                                    $style = $actionStyles[$log->action] ?? ['icon' => 'fa-circle', 'color' => 'secondary', 'bg' => '#e2e8f0'];
                                @endphp
                                <li class="list-group-item px-3 py-2 border-bottom" style="font-size: 12px; background: #fafbfc;">
                                    <div class="d-flex align-items-start">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-2 mt-1 flex-shrink-0" style="width: 26px; height: 26px; background: {{ $style['bg'] }};">
                                            <i class="fas {{ $style['icon'] }} text-{{ $style['color'] }}" style="font-size: 11px;"></i>
                                        </div>
                                        <div class="flex-grow-1" style="min-width: 0;">
                                            <div class="font-weight-600 text-dark" style="line-height: 1.3;">
                                                {{ $log->description }}
                                            </div>
                                            <div class="text-muted d-flex justify-content-between align-items-center mt-1" style="font-size: 10px;">
                                                <span><i class="fas fa-user mr-1 text-secondary"></i>{{ $log->user_name ?: 'System' }}</span>
                                                <span><i class="far fa-clock mr-1 text-secondary"></i>{{ $log->created_at ? $log->created_at->diffForHumans(null, true) : 'past' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @empty
                            @endforelse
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
                            <li>&bull; <strong>Current ID:</strong> #{{ $certificate->id }}</li>
                            <li>&bull; <strong>Cert Number:</strong> {{ $certificate->certificate_number }}</li>
                            <li>&bull; <strong>Customer:</strong> {{ $certificate->customer_name }}</li>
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

        function regenerateLinearityPoints() {
            let rangeMin = parseFloat($('#range_min').val());
            let rangeMax = parseFloat($('#range_max').val());
            let weightSetId = $('#weight_set_id').val();

            if (isNaN(rangeMin) || isNaN(rangeMax)) {
                Swal.fire('Error', 'Please enter Min and Max range values first', 'warning');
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
                    Swal.fire('Error', 'Server error: ' + xhr.responseText, 'error');
                },
                complete: function() {
                    $('#loadingOverlay').hide();
                }
            });
        }

        function updateLinearityTable(points) {
            let tbody = $('#linearityTableBody');
            tbody.empty();

            points.forEach(function(point, index) {
                let row = `<tr class="linearity-row">
                    <td>${index + 1}</td>
                    <td><input type="number" step="0.000001" name="applied_mass_${index + 1}" class="form-control applied-mass" value="${point}" readonly style="background:#f0f0f0;"></td>
                    <td><input type="number" step="0.000001" name="test_reading_${index + 1}" class="form-control test-reading" value="${point}"></td>
                    <td><span class="linearity_error_${index + 1}">0.000000</span></td>
                    <td><span class="linearity_unc_${index + 1}">-</span></td>
                <tr>`;
                tbody.append(row);
            });

            $('.test-reading').off('input').on('input', function() {
                let name = $(this).attr('name');
                let index = name.split('_').pop();
                let applied = parseFloat($(`input[name="applied_mass_${index}"]`).val()) || 0;
                let reading = parseFloat($(this).val()) || 0;
                $(`.linearity_error_${index}`).text((reading - applied).toFixed(10));
            });
        }

        function calculateRepeatability() {
            let readings = [];
            for(let i = 1; i <= 10; i++) {
                let val = parseFloat($(`#reading_${i}`).val());
                if (isNaN(val)) val = 1200.0000;
                readings.push(val);
                $(`#calc_reading_${i}`).text(val.toFixed(6));
            }
            let n = readings.length, sum = readings.reduce((a,b)=>a+b,0), mean = sum / n;
            let sumSqDiff = 0;
            for(let i = 0; i < n; i++) {
                let dev = readings[i] - mean;
                sumSqDiff += Math.pow(dev, 2);
                $(`#calc_mean_${i+1}`).text(i === 0 ? mean.toFixed(6) : '');
                $(`#calc_deviation_${i+1}`).text(dev.toFixed(6));
                $(`#calc_squared_${i+1}`).text(Math.pow(dev,2).toExponential(6));
            }
            let stdDev = n > 1 ? Math.sqrt(sumSqDiff / (n - 1)) : 0;
            let typeA = stdDev / Math.sqrt(n);
            $('#mean_value').text(mean.toFixed(6));
            $('#std_deviation').text(stdDev.toFixed(10));
            $('#type_a_unc').text(typeA.toFixed(10));
            $('#final_ua').text(typeA.toFixed(10));
            $('#calc_sum_squared').text(sumSqDiff.toExponential(6));
            $('#calc_std_dev').text(stdDev.toFixed(10));
            $('#calc_type_a').text(typeA.toFixed(10));
            calculateCombinedUncertainty();
        }

        function calculateCombinedUncertainty() {
            let ua = parseFloat($('#final_ua').text()) || 0;
            let u1 = parseFloat($('#final_u1').text()) || 0;
            let u2 = parseFloat($('#final_u2').text()) || 0;
            let u3 = parseFloat($('#final_u3').text()) || 0;
            let u4 = parseFloat($('#final_u4').text()) || 0;
            let u5 = parseFloat($('#final_u5').text()) || 0;
            let combined = Math.sqrt(Math.pow(ua,2)+Math.pow(u1,2)+Math.pow(u2,2)+Math.pow(u3,2)+Math.pow(u4,2)+Math.pow(u5,2));
            let expanded = combined * 2;
            let veff = (Math.pow(combined,4)) / (Math.pow(ua,4)/9);
            $('#combined_unc').text(combined.toFixed(10));
            $('#expanded_unc').text(expanded.toFixed(10));
            $('#veff').text(veff.toFixed(2));
            $('[class^="linearity_unc_"]').each(function(){ $(this).text(expanded.toFixed(10)); });
        }

        function calculateEccentricity() {
            let centre = parseFloat($('#ecc_centre').val()) || 0;
            let maxError = 0;
            $('.eccentricity-input').each(function() {
                let error = Math.abs((parseFloat($(this).val()) || 0) - centre);
                if(error > maxError) maxError = error;
            });
            $('#max_ecc_error').text(maxError.toFixed(10));
            let d1 = parseFloat($('#radius_d1').val()) || 0;
            let d2 = parseFloat($('#radius_d2').val()) || 0;
            let u5 = ((d1/d2) * maxError) / (2 * Math.sqrt(3));
            $('#u5_estimate_display').val(((d1/d2)*maxError).toFixed(10));
            $('#u5_result_display').text(u5.toFixed(10));
            $('#final_u5').text(u5.toFixed(10));
            calculateCombinedUncertainty();
        }

        function calculateTypeB() {
            let u1 = (parseFloat($('#u1_estimate').val())||0)/2;
            let u2 = (parseFloat($('#u2_estimate').val())||0)/Math.sqrt(3);
            let u3 = (parseFloat($('#u3_estimate').val())||0)/Math.sqrt(3);
            let u4 = (parseFloat($('#u4_estimate').val())||0)/(2*Math.sqrt(3));
            $('#u1_result').text(u1.toFixed(10)); $('#final_u1').text(u1.toFixed(10));
            $('#u2_result').text(u2.toFixed(10)); $('#final_u2').text(u2.toFixed(10));
            $('#u3_result').text(u3.toFixed(10)); $('#final_u3').text(u3.toFixed(10));
            $('#u4_result').text(u4.toFixed(10)); $('#final_u4').text(u4.toFixed(10));
            calculateCombinedUncertainty();
        }

        // ============================================
        // ============================================
        // PDF GENERATION - PREVIEW & DOWNLOAD
        // ============================================
        function generatePDF() {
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
            var formEl = document.getElementById('certificateForm');
            var formData = new FormData(formEl);

            formData.append('certificate_id', '{{ $certificate->id }}');
            formData.append('id', '{{ $certificate->id }}');
            if (document.getElementById('radius_d1')) formData.append('radius_d1', document.getElementById('radius_d1').value || '150');
            if (document.getElementById('radius_d2')) formData.append('radius_d2', document.getElementById('radius_d2').value || '300');
            if (document.getElementById('u1_estimate')) formData.append('u1_estimate', document.getElementById('u1_estimate').value || '0.000001');
            if (document.getElementById('u2_estimate')) formData.append('u2_estimate', document.getElementById('u2_estimate').value || '0');
            if (document.getElementById('u3_estimate')) formData.append('u3_estimate', document.getElementById('u3_estimate').value || '0.000240');
            if (document.getElementById('u4_estimate')) formData.append('u4_estimate', document.getElementById('u4_estimate').value || '0.01');

            formData.set('include_left_logo', leftLogo);
            formData.set('include_right_logo', rightLogo);
            formData.set('include_header_title', headerTitle !== undefined ? headerTitle : '1');
            formData.set('include_watermark', watermark !== undefined ? watermark : '0');
            formData.set('include_company_address', companyAddress !== undefined ? companyAddress : '1');

            Swal.fire({
                title: '<i class="fas fa-file-pdf text-danger"></i> Generating PDF...',
                html: '<p>Please wait while we update data and generate your certificate PDF.</p><br><div class="spinner-border text-danger"></div>',
                allowOutsideClick: false,
                showConfirmButton: false,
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
            $('#pdfPreviewModalOverlay').remove();
            var modalHtml = `
                <div id="pdfPreviewModalOverlay" style="
                    position:fixed; top:0; left:0; width:100%; height:100%; z-index:99999;
                    background:rgba(0,0,0,0.75); display:flex; flex-direction:column;
                    align-items:center; justify-content:center; padding:20px;">
                    <div style="
                        background:#fff; border-radius:12px; width:100%; max-width:900px;
                        max-height:95vh; display:flex; flex-direction:column;
                        box-shadow:0 20px 60px rgba(0,0,0,0.5); overflow:hidden;">
                        <!-- Header -->
                        <div style="
                            background:linear-gradient(135deg,#1e3a5f,#2563eb);
                            color:white; padding:16px 24px;
                            display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <h4 style="margin:0; font-size:18px;">
                                    <i class="fas fa-file-pdf" style="color:#f87171;"></i>
                                    Certificate PDF Preview
                                </h4>
                                <small style="opacity:0.8;">Cert No: ${certNumber}</small>
                            </div>
                            <button onclick="closePDFPreviewModal()" style="
                                background:rgba(255,255,255,0.2); border:none; color:white;
                                width:36px; height:36px; border-radius:50%; cursor:pointer;
                                font-size:18px; display:flex; align-items:center; justify-content:center;">
                                ✕
                            </button>
                        </div>
                        <!-- PDF Embed -->
                        <div style="flex:1; overflow:hidden; position:relative; min-height:450px;">
                            <iframe src="${previewUrl}" style="
                                width:100%; height:100%; border:none; min-height:500px;"
                                title="Certificate PDF Preview">
                                <p>Your browser cannot display PDFs inline.
                                <a href="${previewUrl}" target="_blank">Click here to open PDF</a></p>
                            </iframe>
                        </div>
                        <!-- Footer actions -->
                        <div style="
                            background:#f8fafc; border-top:1px solid #e2e8f0;
                            padding:16px 24px; display:flex; justify-content:space-between; align-items:center;">
                            <div style="color:#64748b; font-size:13px;">
                                <i class="fas fa-info-circle"></i>
                                Review the preview above. Click <strong>Download PDF</strong> to save it locally.
                            </div>
                            <div style="display:flex; gap:10px;">
                                <button onclick="closePDFPreviewModal()" style="
                                    padding:10px 20px; border:1px solid #cbd5e1; background:white;
                                    border-radius:8px; cursor:pointer; font-size:14px; color:#475569;">
                                    <i class="fas fa-times"></i> Close
                                </button>
                                <a href="${downloadUrl}" target="_blank"
                                    onclick="setTimeout(closePDFPreviewModal, 500)"
                                    style="
                                    padding:10px 22px; background:linear-gradient(135deg,#dc3545,#b91c1c);
                                    color:white; border:none; border-radius:8px; cursor:pointer;
                                    font-size:14px; text-decoration:none; display:inline-flex;
                                    align-items:center; gap:6px; font-weight:600;
                                    box-shadow:0 4px 12px rgba(220,53,69,0.4);">
                                    <i class="fas fa-download"></i> Download PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>`;

            $('body').append(modalHtml);
            $('body').css('overflow', 'hidden');
        }

        function closePDFPreviewModal() {
            $('#pdfPreviewModalOverlay').remove();
            $('body').css('overflow', 'auto');
        }

        // ============================================
        // TARGETED LIVE CERTIFICATE AUDIT TRACKER
        // ============================================
        window.CertAuditTracker = {
            logCount: parseInt('{{ count($auditLogs ?? []) + 1 }}') || 1,
            loggedKeys: {},
            addEvent: function(title, subtitle, icon, color, bg, debounceKey) {
                if (debounceKey) {
                    let nowTs = Date.now();
                    if (this.loggedKeys[debounceKey] && (nowTs - this.loggedKeys[debounceKey] < 2500)) {
                        return;
                    }
                    this.loggedKeys[debounceKey] = nowTs;
                }

                icon = icon || 'fa-edit';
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
            }
        };

        $(document).ready(function() {
            $('#range_min, #range_max, #weight_set_id').on('change', function() {
                let rangeMin = $('#range_min').val();
                let rangeMax = $('#range_max').val();
                if (rangeMin && rangeMax && rangeMin !== '' && rangeMax !== '') {
                    regenerateLinearityPoints();
                }
            });

            $('#company_id').on('change', function() {
                let compName = $(this).find(':selected').text().trim();
                if (compName) {
                    CertAuditTracker.addEvent('Company Modified', compName, 'fa-building', 'info', '#d1ecf1', 'comp_mod_' + $(this).val());
                }
            });

            $('#calibration_date').on('change', function() {
                CertAuditTracker.addEvent('Calibration Date Modified', $(this).val(), 'fa-calendar-alt', 'warning', '#fff3cd', 'cal_date_' + $(this).val());
            });

            $('#issue_date').on('change', function() {
                CertAuditTracker.addEvent('Issue Date Modified', $(this).val(), 'fa-calendar-check', 'primary', '#cce5ff', 'iss_date_' + $(this).val());
            });

            $('#weight_set_id').on('change', function() {
                let wsName = $(this).find(':selected').text().trim();
                if (wsName) {
                    CertAuditTracker.addEvent('Weight Set Standard Changed', wsName, 'fa-weight-hanging', 'secondary', '#e2d9f3', 'ws_mod_' + $(this).val());
                }
            });

            $('.reading-input').on('change', function() {
                CertAuditTracker.addEvent('Test Readings Modified', 'Repeatability readings adjusted', 'fa-calculator', 'success', '#d4edda', 'readings_mod');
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

            $('#certificateForm').on('submit', function() {
                CertAuditTracker.addEvent('Saving Changes', 'Updating certificate in database...', 'fa-save', 'primary', '#cce5ff');
            });

            $('.reading-input').on('input', calculateRepeatability);
            $('.eccentricity-input, #radius_d1, #radius_d2').on('input', calculateEccentricity);
            $('.u-estimate, #u3_estimate, #u4_estimate').on('input', calculateTypeB);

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
                for(let i=1;i<=10;i++) $(`#reading_${i}`).val((1200.0000 + (Math.random()-0.5)*0.024).toFixed(6));
                calculateRepeatability();
            };
            window.resetReadingsToDefault = function() {
                let defaults = [1200.0000,1200.0000,1200.0000,1200.0000,1200.0100,1200.0300,1200.0000,1200.0000,1200.0000,1200.0000];
                for(let i=1;i<=10;i++) $(`#reading_${i}`).val(defaults[i-1].toFixed(6));
                calculateRepeatability();
            };
            window.regenerateLinearityPoints = regenerateLinearityPoints;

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

        $('#calibrated_at').on('change', toggleChallanFields);
        toggleChallanFields();

        calculateRepeatability();
        calculateEccentricity();
        calculateTypeB();
    });
</script>
@endsection
