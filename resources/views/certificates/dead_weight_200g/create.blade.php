{{-- resources/views/certificates/dead_weight_200g/create.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Add Dead Weight 200g Certificate')

@section('admin')
    <style>
        .section-card {
            margin-bottom: 22px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .section-header {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff;
            padding: 12px 20px;
            font-weight: 700;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .env-calc-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 15px;
        }
        .required:after {
            content: " *";
            color: #dc2626;
        }
        .run-input {
            width: 82px;
            font-size: 11.5px;
            padding: 3px 5px;
            text-align: right;
            display: inline-block;
        }
        .table-compact th, .table-compact td {
            padding: 6px 6px;
            font-size: 11.5px;
            vertical-align: middle;
        }
        .badge-pill-soft {
            background: #e0f2fe;
            color: #0369a1;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 12px;
        }
    </style>

    <div class="content-header pt-3 pb-2">
        <div class="container-fluid">
            <div class="card-header bg-white shadow-sm border-0 rounded mb-3 py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1 class="card-title text-dark font-weight-bold mb-1" style="font-size: 1.55rem;">
                            <i class="fas fa-certificate text-primary mr-2"></i> Add Dead Weight 200g Calibration Certificate
                        </h1>
                        <p class="text-muted mb-0 small">
                            Calibration certificate following ISO/IEC 17025, OIML R111-1&amp;2, with live buoyancy &amp; uncertainty calculations
                        </p>
                    </div>
                    <div class="btn-group mt-2 mt-md-0" role="group">
                        <button type="button" class="btn btn-outline-primary" id="btnPreviewPdfTop">
                            <i class="fas fa-eye mr-1"></i> Preview PDF
                        </button>
                        <button type="button" class="btn btn-success" id="btnSaveCertTop">
                            <i class="fas fa-save mr-1"></i> Save Certificate
                        </button>
                        <a href="{{ route('certificates.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Certificates
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <form id="deadWeightCertForm">
                @csrf
                <div class="row">
                    <!-- Left / Main Column -->
                    <div class="col-xl-9 col-lg-8">

                        <!-- 1. General Certificate Information -->
                        <div class="section-card">
                            <div class="section-header">
                                <span><i class="fas fa-info-circle mr-2"></i> General Certificate Information</span>
                                <span class="badge badge-light">Step 1</span>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Certificate No</label>
                                            <input type="text" name="certificate_number" id="certificate_number" class="form-control font-weight-bold" value="{{ $suggestedCertNo }}" required>
                                            <small class="text-muted">Format: PCSL-YYMMDD-XXXXX-YYY</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Receipt No</label>
                                            <input type="text" name="receipt_no" id="receipt_no" class="form-control font-weight-bold" value="{{ $suggestedReceiptNo }}">
                                            <small class="text-muted">Auto format: PCSL-YYMMDD-XXXXX</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Date of Calibration</label>
                                            <input type="date" name="calibration_date" id="calibration_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Date of Issue</label>
                                            <input type="date" name="issue_date" id="issue_date" class="form-control" value="{{ date('Y-m-d', strtotime('+2 days')) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Recommended Due Date</label>
                                            <input type="date" name="next_calibration_date" id="next_calibration_date" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Customer & Order Details -->
                        <div class="section-card">
                            <div class="section-header">
                                <span><i class="fas fa-building mr-2"></i> Customer &amp; Order Details</span>
                                <span class="badge badge-light">Step 2</span>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group p-3 border rounded bg-light">
                                            <label for="order_id" class="font-weight-bold text-primary">
                                                <i class="fas fa-tasks mr-1"></i> Link Pending Task / Order
                                            </label>
                                            <input type="hidden" name="task_id" id="task_id" value="{{ request('task_id') }}">
                                            <select name="order_id" id="order_id" class="form-control select2">
                                                <option value="">-- Choose Task / Order (Optional) --</option>
                                                @foreach($tasks as $tsk)
                                                    <option value="{{ $tsk->order_id }}"
                                                            data-task-id="{{ $tsk->id }}"
                                                            data-company-id="{{ $tsk->company_id }}"
                                                            data-company-name="{{ $tsk->company->name ?? '' }}"
                                                            data-company-address="{{ $tsk->company->address ?? '' }}"
                                                            data-receipt-no="{{ $tsk->receipt_no }}"
                                                            {{ request('task_id') == $tsk->id ? 'selected' : '' }}>
                                                        Task #{{ $tsk->id }} - {{ $tsk->task_name }} ({{ $tsk->company->name ?? 'N/A' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="text-muted d-block mt-1">Selecting task will auto-fill company and receipt details.</small>
                                        </div>

                                        <div class="form-group">
                                            <label class="required font-weight-bold">Customer / Company Name</label>
                                            <select name="company_id" id="company_id" class="form-control select2" required>
                                                <option value="">-- Select Company --</option>
                                                @foreach($companies as $cmp)
                                                    <option value="{{ $cmp->id }}"
                                                            data-address="{{ $cmp->address ?? '' }}"
                                                            {{ $loop->first ? 'selected' : '' }}>
                                                        {{ $cmp->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label class="font-weight-bold">Customer Address</label>
                                            <textarea name="company_address" id="company_address" class="form-control" rows="2" placeholder="Customer address...">{{ $companies->first()->address ?? '' }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Date of Receipt</label>
                                                    <input type="date" name="receipt_date" id="receipt_date" class="form-control" value="{{ date('Y-m-d', strtotime('-1 day')) }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Calibrated At</label>
                                                    <select name="calibrated_at" id="calibrated_at" class="form-control">
                                                        <option value="Inhouse" selected>Inhouse</option>
                                                        <option value="Onsite">Onsite</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Challan No.</label>
                                                    <input type="text" name="challan_no" id="challan_no" class="form-control" value="PCSL/CH/378">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Challan Date</label>
                                                    <input type="date" name="challan_date" id="challan_date" class="form-control" value="{{ date('Y-m-d', strtotime('-2 days')) }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Condition on Receipt</label>
                                                    <select name="condition_on_receipt" id="condition_on_receipt" class="form-control">
                                                        <option value="Satisfactory" selected>Satisfactory</option>
                                                        <option value="Good">Good</option>
                                                        <option value="Damaged">Damaged</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Location</label>
                                                    <input type="text" name="location" id="location" class="form-control" value="Conditioning Lab">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Details of Unit Under Calibration (UUC) -->
                        <div class="section-card">
                            <div class="section-header">
                                <span><i class="fas fa-weight-hanging mr-2"></i> Details of Unit Under Calibration (UUC)</span>
                                <span class="badge badge-light">Step 3</span>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Description</label>
                                            <input type="text" name="equipment_description" id="equipment_description" class="form-control" value="Dead Weight" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Range</label>
                                            <input type="text" name="range_display" id="range_display" class="form-control font-weight-bold" value="200 g" required>
                                            <small class="text-muted">e.g., 200 g, 1mg - 200g</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Class</label>
                                            <select name="equipment_class" id="equipment_class" class="form-control font-weight-bold text-primary">
                                                <option value="F1" selected>Class F1</option>
                                                <option value="E1">Class E1</option>
                                                <option value="E2">Class E2</option>
                                                <option value="F2">Class F2</option>
                                                <option value="M1">Class M1</option>
                                                <option value="M2">Class M2</option>
                                                <option value="M3">Class M3</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Make</label>
                                            <input type="text" name="make" id="make" class="form-control" value="--">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Model</label>
                                            <input type="text" name="model_no" id="model_no" class="form-control" value="--">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Serial No.</label>
                                            <input type="text" name="serial_no" id="serial_no" class="form-control" value="--">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Identification No.</label>
                                            <input type="text" name="identification_no" id="identification_no" class="form-control font-weight-bold text-dark" value="9048542" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Details of Standards Used (From /standards/dead-weight-200g) -->
                        <div class="section-card">
                            <div class="section-header">
                                <span><i class="fas fa-cubes mr-2"></i> Standards Used (Dead Weight 200g Standards)</span>
                                <span class="badge badge-light">Step 4</span>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="font-weight-bold text-dark">Select Reference Standards Used:</label>
                                        <select name="standard_ids[]" id="standard_ids" class="form-control select2" multiple="multiple" data-placeholder="Choose standards from Dead Weight 200g Standard module...">
                                            @foreach($standards as $std)
                                                <option value="{{ $std->id }}"
                                                        data-srid="{{ $std->sr_id_no }}"
                                                        data-class="{{ $std->class }}"
                                                        data-range="{{ $std->use_range }}"
                                                        data-valid="{{ $std->valid_upto->format('d-M-Y') }}"
                                                        data-trace="{{ $std->traceability }}"
                                                        {{ $std->sr_id_no == '6732/PCSL_MS_06' || $std->sr_id_no == 'D316300433/PCSL_MS_01' ? 'selected' : '' }}>
                                                    {{ $std->name }} - {{ $std->sr_id_no }} ({{ $std->use_range }}{{ $std->class ? ', Class ' . $std->class : '' }}) - Valid: {{ $std->valid_upto->format('d-M-Y') }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Standards are synchronized directly from <a href="{{ route('standards.dead-weight-200g.index') }}" target="_blank">Dead Weight 200g Standards</a>.</small>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Work Instruction No.</label>
                                            <input type="text" name="work_instruction_no" id="work_instruction_no" class="form-control font-weight-bold" value="MS-02">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Reference Standard No.</label>
                                            <input type="text" name="ref_standard_no" id="ref_standard_no" class="form-control font-weight-bold" value="OIML R111-1&2, 2004'E'">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 5. Reading Tab Rows 1 to 18: Environmental & Material Inputs -->
                        <div class="section-card">
                            <div class="section-header" style="background: linear-gradient(135deg, #0d9488, #0f766e);">
                                <span><i class="fas fa-temperature-low mr-2"></i> Environmental &amp; Material Measurement (Reading Tab Rows 1 to 18)</span>
                                <span class="badge badge-light">Step 5</span>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- UUC Material & Density -->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">UUC Material</label>
                                            <select name="uuc_material" id="uuc_material" class="form-control font-weight-bold">
                                                @foreach($materialDensities as $mat => $data)
                                                    <option value="{{ $mat }}" data-density="{{ $data['density'] }}" data-unc="{{ $data['uncertainty'] }}" {{ $mat == 'Stainless steel' ? 'selected' : '' }}>
                                                        {{ $mat }} ({{ $data['density'] }} kg/m³)
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Density (kg/m³)</label>
                                            <input type="number" step="0.1" name="uuc_density" id="uuc_density" class="form-control font-weight-bold bg-light" value="7950.0" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Uncertainty for Density (kg/m³)</label>
                                            <input type="number" step="0.1" name="uuc_density_unc" id="uuc_density_unc" class="form-control font-weight-bold bg-light" value="140.0" readonly>
                                        </div>
                                    </div>

                                    <!-- Temperature -->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Beginning Temperature (°C)</label>
                                            <input type="number" step="0.01" name="temp_begin" id="temp_begin" class="form-control env-input" value="{{ $defaultEnv['temp_begin'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">End Temperature (°C)</label>
                                            <input type="number" step="0.01" name="temp_end" id="temp_end" class="form-control env-input" value="{{ $defaultEnv['temp_end'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Mean Temperature (°C)</label>
                                            <input type="number" step="0.01" name="temp_mean" id="temp_mean" class="form-control font-weight-bold text-primary bg-light" value="{{ $defaultEnv['temp_mean'] }}" readonly>
                                        </div>
                                    </div>

                                    <!-- Humidity -->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Beginning %RH</label>
                                            <input type="number" step="0.1" name="humidity_begin" id="humidity_begin" class="form-control env-input" value="{{ $defaultEnv['humidity_begin'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">End %RH</label>
                                            <input type="number" step="0.1" name="humidity_end" id="humidity_end" class="form-control env-input" value="{{ $defaultEnv['humidity_end'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Mean %RH</label>
                                            <input type="number" step="0.1" name="humidity_mean" id="humidity_mean" class="form-control font-weight-bold text-primary bg-light" value="{{ $defaultEnv['humidity_mean'] }}" readonly>
                                        </div>
                                    </div>

                                    <!-- Barometric Pressure & Air Density Box -->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="required font-weight-bold">Barometric Pressure (mbar)</label>
                                            <input type="number" step="0.1" name="barometric_pressure" id="barometric_pressure" class="form-control font-weight-bold env-input" value="{{ $defaultEnv['barometric_pressure'] }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="env-calc-box">
                                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                                <div>
                                                    <span class="text-muted small font-weight-bold">Moist Air Density (ρa):</span>
                                                    <div class="h5 font-weight-bold text-success mb-0" id="displayRhoA">
                                                        {{ number_format($airDensityData['rho_a'], 9) }} g/cm³
                                                    </div>
                                                </div>
                                                <div>
                                                    <span class="text-muted small font-weight-bold">Ref Air Density (ρ0):</span>
                                                    <div class="h6 font-weight-bold text-secondary mb-0">0.001200000 g/cm³</div>
                                                </div>
                                                <div>
                                                    <span class="text-muted small font-weight-bold">Unc u(ρa) (10%):</span>
                                                    <div class="h6 font-weight-bold text-dark mb-0" id="displayURhoA">
                                                        {{ number_format($airDensityData['u_rho_a'], 10) }} g/cm³
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-muted mt-1" style="font-size: 10px;">
                                                Formula: <code>ρa = [ (0.348444 x P) - h(0.00252 x t - 0.020582) ] / (273.15 + t) / 1000</code>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 6. Test Data & Readings Table (Reading Tab & Masters Calculation) -->
                        <div class="section-card">
                            <div class="section-header" style="background: linear-gradient(135deg, #1e293b, #334155);">
                                <span><i class="fas fa-table mr-2"></i> Calibration Results &amp; Repeatability Runs (A-B-B-A Scheme)</span>
                                <div>
                                    <button type="button" class="btn btn-sm btn-info" id="btnRecalculateAll">
                                        <i class="fas fa-sync-alt mr-1"></i> Recalculate All
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success ml-2" id="btnAddPoint">
                                        <i class="fas fa-plus mr-1"></i> Add Point
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-compact mb-0" id="pointsTable">
                                        <thead class="thead-dark text-nowrap text-center">
                                            <tr>
                                                <th style="width: 30px;">#</th>
                                                <th style="width: 90px;">Denomination</th>
                                                <th style="width: 40px;">*</th>
                                                <th style="width: 100px;">Std. Value (g)</th>
                                                <th>Run 1: Master(A1), Test(B1), Test(B2), Master(A2)</th>
                                                <th>Run 2: Master(A1), Test(B1), Test(B2), Master(A2)</th>
                                                <th>Run 3: Master(A1), Test(B1), Test(B2), Master(A2)</th>
                                                <th style="width: 110px;">Mass Value (g)</th>
                                                <th style="width: 95px;">Error (g)</th>
                                                <th style="width: 95px;">Unc ± (g)</th>
                                                <th style="width: 35px;">Del</th>
                                            </tr>
                                        </thead>
                                        <tbody id="pointsBody">
                                            @foreach($initialCalculatedPoints as $idx => $pt)
                                                <tr id="point-row-{{ $idx }}" class="point-row" data-idx="{{ $idx }}">
                                                    <td class="text-center font-weight-bold">{{ $idx + 1 }}</td>
                                                    <td>
                                                        <input type="text" name="points[{{ $idx }}][denom_label]" class="form-control form-control-sm text-center font-weight-bold" value="{{ $pt['denom_label'] }}">
                                                        <input type="hidden" name="points[{{ $idx }}][denomination]" class="point-denom" value="{{ $pt['denomination'] }}">
                                                        <input type="hidden" name="points[{{ $idx }}][std_unc]" value="{{ $pt['std_unc'] }}">
                                                        <input type="hidden" name="points[{{ $idx }}][drift]" value="{{ $pt['drift'] }}">
                                                        <input type="hidden" name="points[{{ $idx }}][lc_balance]" value="{{ $pt['lc_balance'] }}">
                                                        <input type="hidden" name="points[{{ $idx }}][cmc]" value="{{ $pt['cmc'] }}">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" name="points[{{ $idx }}][mark]" class="form-control form-control-sm text-center text-primary font-weight-bold" style="width: 35px; margin: 0 auto;" value="{{ $pt['mark'] ?? '' }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][std_value]" class="form-control form-control-sm point-stdval text-right font-weight-bold" value="{{ $pt['std_value'] }}">
                                                    </td>
                                                    <!-- Run 1 -->
                                                    <td class="text-nowrap text-center">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run1][0]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run1'][0] ?? '' }}" placeholder="A1">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run1][1]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run1'][1] ?? '' }}" placeholder="B1">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run1][2]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run1'][2] ?? '' }}" placeholder="B2">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run1][3]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run1'][3] ?? '' }}" placeholder="A2">
                                                    </td>
                                                    <!-- Run 2 -->
                                                    <td class="text-nowrap text-center">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run2][0]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run2'][0] ?? '' }}" placeholder="A1">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run2][1]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run2'][1] ?? '' }}" placeholder="B1">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run2][2]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run2'][2] ?? '' }}" placeholder="B2">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run2][3]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run2'][3] ?? '' }}" placeholder="A2">
                                                    </td>
                                                    <!-- Run 3 -->
                                                    <td class="text-nowrap text-center">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run3][0]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run3'][0] ?? '' }}" placeholder="A1">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run3][1]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run3'][1] ?? '' }}" placeholder="B1">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run3][2]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run3'][2] ?? '' }}" placeholder="B2">
                                                        <input type="number" step="0.0000000001" name="points[{{ $idx }}][run3][3]" class="form-control form-control-sm run-input run-val" value="{{ $pt['run3'][3] ?? '' }}" placeholder="A2">
                                                    </td>
                                                    <!-- Calculated Mass Mc -->
                                                    <td class="text-right">
                                                        <span class="font-weight-bold text-dark calc-mc" id="calc-mc-{{ $idx }}">{{ $pt['formatted_mass'] }}</span>
                                                    </td>
                                                    <!-- Calculated Error -->
                                                    <td class="text-right">
                                                        <span class="font-weight-bold calc-error {{ ($pt['error'] ?? 0) < 0 ? 'text-danger' : 'text-success' }}" id="calc-error-{{ $idx }}">
                                                            {{ $pt['formatted_error'] }}
                                                        </span>
                                                    </td>
                                                    <!-- Reported Uncertainty -->
                                                    <td class="text-right">
                                                        <span class="text-muted calc-unc" id="calc-unc-{{ $idx }}">± {{ $pt['formatted_unc'] }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-outline-danger btn-xs btn-del-point" title="Remove Point">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- 7. Remarks -->
                        <div class="section-card">
                            <div class="section-header bg-secondary">
                                <span><i class="fas fa-comment-dots mr-2"></i> Remarks &amp; Compliance Notes</span>
                                <span class="badge badge-light">Step 6</span>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-0">
                                    <textarea name="remarks" id="remarks" class="form-control" rows="6" style="font-size: 12px; line-height: 1.5;">@foreach($defaultRemarks as $rmk){{ $rmk }}&#10;@endforeach</textarea>
                                    <small class="text-muted">Standard remarks strictly matching Excel Report tab rows 36 to 47.</small>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Sticky Sidebar Column -->
                    <div class="col-xl-3 col-lg-4">
                        <div class="card shadow-sm border-0 sticky-top" style="top: 20px; border-radius: 10px;">
                            <div class="card-header bg-dark text-white font-weight-bold py-3">
                                <i class="fas fa-sliders-h mr-1"></i> Actions &amp; Verification
                            </div>
                            <div class="card-body">
                                <button type="button" class="btn btn-outline-primary btn-block font-weight-bold py-2 mb-2" id="btnPreviewPdf">
                                    <i class="fas fa-file-pdf mr-1 text-danger"></i> Preview PDF Certificate
                                </button>
                                <button type="button" class="btn btn-success btn-block font-weight-bold py-2 mb-3" id="btnSaveCert">
                                    <i class="fas fa-save mr-1"></i> Save &amp; Generate Certificate
                                </button>

                                <hr>

                                <div class="small font-weight-bold text-muted mb-2">SIGNATORIES (REPORT TAB)</div>
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Calibrated By</label>
                                    <input type="text" name="calibrated_by" class="form-control form-control-sm" value="Md. Tufajjal Miah">
                                </div>
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Designation</label>
                                    <input type="text" name="calibrated_designation" class="form-control form-control-sm" value="Sr. Calibration Engineer">
                                </div>
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Authorized Signatory</label>
                                    <input type="text" name="authorized_signatory" class="form-control form-control-sm" value="Afzal Hussain">
                                </div>
                                <div class="form-group mb-3">
                                    <label class="small font-weight-bold">Designation</label>
                                    <input type="text" name="authorized_designation" class="form-control form-control-sm" value="QM">
                                </div>

                                <div class="alert alert-light border small text-muted mb-0">
                                    <i class="fas fa-info-circle text-info mr-1"></i>
                                    All calculations adhere to <strong>OIML R111-1&amp;2:2004</strong> and ISO GUM uncertainty analysis with coverage factor $k=2$.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- PDF Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl" style="max-width: 90vw;" role="document">
            <div class="modal-content shadow border-0" style="border-radius: 12px; height: 90vh;">
                <div class="modal-header bg-primary text-white py-2">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-file-pdf mr-1"></i> Dead Weight Certificate PDF Preview
                    </h5>
                    <div>
                        <a href="#" id="previewDownloadBtn" class="btn btn-sm btn-light font-weight-bold text-primary mr-2" target="_blank">
                            <i class="fas fa-download mr-1"></i> Download PDF
                        </a>
                        <button type="button" class="close text-white" data-dismiss="modal">×</button>
                    </div>
                </div>
                <div class="modal-body p-0" style="height: calc(90vh - 60px);">
                    <iframe id="previewIframe" src="" style="width: 100%; height: 100%; border: none;"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            let nextPointIdx = {{ count($initialCalculatedPoints) }};

            // Calculate environmental means and air density live
            function updateAirDensityLive() {
                const tb = parseFloat($('#temp_begin').val()) || 20.4;
                const te = parseFloat($('#temp_end').val()) || 20.5;
                const tMean = (tb + te) / 2.0;
                $('#temp_mean').val(tMean.toFixed(2));

                const hb = parseFloat($('#humidity_begin').val()) || 52.0;
                const he = parseFloat($('#humidity_end').val()) || 51.0;
                const hMean = (hb + he) / 2.0;
                $('#humidity_mean').val(hMean.toFixed(1));

                const pressure = parseFloat($('#barometric_pressure').val()) || 1010.0;

                $.ajax({
                    url: '{{ route("certificates.dead_weight_200g.calculate-air-density") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        temp_mean: tMean,
                        humidity_mean: hMean,
                        barometric_pressure: pressure
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#displayRhoA').text(res.data.rho_a.toFixed(9) + ' g/cm³');
                            $('#displayURhoA').text(res.data.u_rho_a.toFixed(10) + ' g/cm³');
                        }
                    }
                });
            }

            $('.env-input').on('input change', function() {
                updateAirDensityLive();
            });

            // Material selection updates density and unc
            $('#uuc_material').on('change', function() {
                const opt = $(this).find(':selected');
                const density = opt.data('density');
                const unc = opt.data('unc');
                $('#uuc_density').val(density);
                $('#uuc_density_unc').val(unc);
                recalculateAllRows();
            });

            // Task selection autofill
            $('#order_id').on('change', function() {
                const opt = $(this).find(':selected');
                const taskId = opt.data('task-id');
                const compId = opt.data('company-id');
                const address = opt.data('company-address');
                const receipt = opt.data('receipt-no');

                if (taskId) {
                    $('#task_id').val(taskId);
                }
                if (compId) {
                    $('#company_id').val(compId).trigger('change');
                }
                if (address) {
                    $('#company_address').val(address);
                }
                if (receipt) {
                    $('#receipt_no').val(receipt);
                }
            });

            $('#company_id').on('change', function() {
                const opt = $(this).find(':selected');
                const address = opt.data('address');
                if (address && !$('#company_address').val()) {
                    $('#company_address').val(address);
                }
            });

            // Calculate single point on run input change
            $(document).on('input change', '.run-val, .point-stdval', function() {
                const row = $(this).closest('tr');
                calculateRow(row);
            });

            function calculateRow(row) {
                const idx = row.data('idx');
                const denom = parseFloat(row.find('.point-denom').val()) || 0.0;
                const mark = row.find('input[name="points[' + idx + '][mark]"]').val() || '';
                const denomLabel = row.find('input[name="points[' + idx + '][denom_label]"]').val() || '';
                const stdVal = parseFloat(row.find('.point-stdval').val()) || denom;
                const stdUnc = parseFloat(row.find('input[name="points[' + idx + '][std_unc]"]').val()) || 0.000001;
                const drift = parseFloat(row.find('input[name="points[' + idx + '][drift]"]').val()) || 0.000001;
                const lcBalance = parseFloat(row.find('input[name="points[' + idx + '][lc_balance]"]').val()) || 0.00001;
                const cmc = parseFloat(row.find('input[name="points[' + idx + '][cmc]"]').val()) || 0.000006;

                const run1 = [
                    parseFloat(row.find('input[name="points[' + idx + '][run1][0]"]').val()) || stdVal,
                    parseFloat(row.find('input[name="points[' + idx + '][run1][1]"]').val()) || stdVal,
                    parseFloat(row.find('input[name="points[' + idx + '][run1][2]"]').val()) || stdVal,
                    parseFloat(row.find('input[name="points[' + idx + '][run1][3]"]').val()) || stdVal,
                ];

                const run2 = [
                    parseFloat(row.find('input[name="points[' + idx + '][run2][0]"]').val()) || stdVal,
                    parseFloat(row.find('input[name="points[' + idx + '][run2][1]"]').val()) || stdVal,
                    parseFloat(row.find('input[name="points[' + idx + '][run2][2]"]').val()) || stdVal,
                    parseFloat(row.find('input[name="points[' + idx + '][run2][3]"]').val()) || stdVal,
                ];

                const run3 = [
                    parseFloat(row.find('input[name="points[' + idx + '][run3][0]"]').val()) || stdVal,
                    parseFloat(row.find('input[name="points[' + idx + '][run3][1]"]').val()) || stdVal,
                    parseFloat(row.find('input[name="points[' + idx + '][run3][2]"]').val()) || stdVal,
                    parseFloat(row.find('input[name="points[' + idx + '][run3][3]"]').val()) || stdVal,
                ];

                const payload = {
                    _token: '{{ csrf_token() }}',
                    denomination: denom,
                    mark: mark,
                    denom_label: denomLabel,
                    std_value: stdVal,
                    std_unc: stdUnc,
                    drift: drift,
                    lc_balance: lcBalance,
                    cmc: cmc,
                    run1: run1,
                    run2: run2,
                    run3: run3,
                    barometric_pressure: parseFloat($('#barometric_pressure').val()) || 1010.0,
                    temp_mean: parseFloat($('#temp_mean').val()) || 20.45,
                    humidity_mean: parseFloat($('#humidity_mean').val()) || 51.5,
                    uuc_density: parseFloat($('#uuc_density').val()) || 7950.0,
                    uuc_density_unc: parseFloat($('#uuc_density_unc').val()) || 140.0,
                };

                $.ajax({
                    url: '{{ route("certificates.dead_weight_200g.calculate-point") }}',
                    type: 'POST',
                    data: payload,
                    success: function(res) {
                        if (res.success) {
                            const d = res.data;
                            $('#calc-mc-' + idx).text(d.formatted_mass);
                            const errEl = $('#calc-error-' + idx);
                            errEl.text(d.formatted_error);
                            if (d.error < 0) {
                                errEl.removeClass('text-success').addClass('text-danger');
                            } else {
                                errEl.removeClass('text-danger').addClass('text-success');
                            }
                            $('#calc-unc-' + idx).text('± ' + d.formatted_unc);
                        }
                    }
                });
            }

            function recalculateAllRows() {
                $('.point-row').each(function() {
                    calculateRow($(this));
                });
            }

            $('#btnRecalculateAll').on('click', function() {
                recalculateAllRows();
                Swal.fire({
                    icon: 'success',
                    title: 'Recalculation Complete',
                    text: 'All points, buoyancy corrections, and uncertainties updated.',
                    timer: 1500,
                    showConfirmButton: false
                });
            });

            // Delete Point Row
            $(document).on('click', '.btn-del-point', function() {
                $(this).closest('tr').remove();
            });

            // Add Custom Point Row
            $('#btnAddPoint').on('click', function() {
                const idx = nextPointIdx++;
                const newRow = `
                    <tr id="point-row-${idx}" class="point-row" data-idx="${idx}">
                        <td class="text-center font-weight-bold">${idx + 1}</td>
                        <td>
                            <input type="text" name="points[${idx}][denom_label]" class="form-control form-control-sm text-center font-weight-bold" value="10 g">
                            <input type="hidden" name="points[${idx}][denomination]" class="point-denom" value="10">
                            <input type="hidden" name="points[${idx}][std_unc]" value="0.000005">
                            <input type="hidden" name="points[${idx}][drift]" value="0.000001">
                            <input type="hidden" name="points[${idx}][lc_balance]" value="0.00001">
                            <input type="hidden" name="points[${idx}][cmc]" value="0.00006">
                        </td>
                        <td class="text-center">
                            <input type="text" name="points[${idx}][mark]" class="form-control form-control-sm text-center text-primary font-weight-bold" style="width: 35px; margin: 0 auto;" value="">
                        </td>
                        <td>
                            <input type="number" step="0.0000000001" name="points[${idx}][std_value]" class="form-control form-control-sm point-stdval text-right font-weight-bold" value="10.00001">
                        </td>
                        <td class="text-nowrap text-center">
                            <input type="number" step="0.0000000001" name="points[${idx}][run1][0]" class="form-control form-control-sm run-input run-val" value="10.00002" placeholder="A1">
                            <input type="number" step="0.0000000001" name="points[${idx}][run1][1]" class="form-control form-control-sm run-input run-val" value="10.00010" placeholder="B1">
                            <input type="number" step="0.0000000001" name="points[${idx}][run1][2]" class="form-control form-control-sm run-input run-val" value="10.00010" placeholder="B2">
                            <input type="number" step="0.0000000001" name="points[${idx}][run1][3]" class="form-control form-control-sm run-input run-val" value="10.00002" placeholder="A2">
                        </td>
                        <td class="text-nowrap text-center">
                            <input type="number" step="0.0000000001" name="points[${idx}][run2][0]" class="form-control form-control-sm run-input run-val" value="10.00002" placeholder="A1">
                            <input type="number" step="0.0000000001" name="points[${idx}][run2][1]" class="form-control form-control-sm run-input run-val" value="10.00010" placeholder="B1">
                            <input type="number" step="0.0000000001" name="points[${idx}][run2][2]" class="form-control form-control-sm run-input run-val" value="10.00010" placeholder="B2">
                            <input type="number" step="0.0000000001" name="points[${idx}][run2][3]" class="form-control form-control-sm run-input run-val" value="10.00002" placeholder="A2">
                        </td>
                        <td class="text-nowrap text-center">
                            <input type="number" step="0.0000000001" name="points[${idx}][run3][0]" class="form-control form-control-sm run-input run-val" value="10.00002" placeholder="A1">
                            <input type="number" step="0.0000000001" name="points[${idx}][run3][1]" class="form-control form-control-sm run-input run-val" value="10.00010" placeholder="B1">
                            <input type="number" step="0.0000000001" name="points[${idx}][run3][2]" class="form-control form-control-sm run-input run-val" value="10.00010" placeholder="B2">
                            <input type="number" step="0.0000000001" name="points[${idx}][run3][3]" class="form-control form-control-sm run-input run-val" value="10.00002" placeholder="A2">
                        </td>
                        <td class="text-right"><span class="font-weight-bold text-dark calc-mc" id="calc-mc-${idx}">10.00009</span></td>
                        <td class="text-right"><span class="font-weight-bold calc-error text-success" id="calc-error-${idx}">+0.00009</span></td>
                        <td class="text-right"><span class="text-muted calc-unc" id="calc-unc-${idx}">± 0.000060</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-outline-danger btn-xs btn-del-point" title="Remove Point"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                `;
                $('#pointsBody').append(newRow);
                calculateRow($('#point-row-' + idx));
            });

            // Preview PDF
            function previewPdf() {
                const form = $('#deadWeightCertForm');
                const btn = $('#btnPreviewPdf');
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Generating Preview...');

                $.ajax({
                    url: '{{ route("certificates.dead_weight_200g.preview") }}',
                    type: 'POST',
                    data: form.serialize(),
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        btn.prop('disabled', false).html('<i class="fas fa-file-pdf mr-1 text-danger"></i> Preview PDF Certificate');
                        if (res.success) {
                            $('#previewIframe').attr('src', res.preview_url);
                            $('#previewDownloadBtn').attr('href', res.download_url);
                            $('#previewModal').modal('show');
                        }
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html('<i class="fas fa-file-pdf mr-1 text-danger"></i> Preview PDF Certificate');
                        Swal.fire('Preview Error', xhr.responseJSON?.message || 'Failed to generate PDF preview.', 'error');
                    }
                });
            }

            $('#btnPreviewPdf, #btnPreviewPdfTop').on('click', previewPdf);

            // Save Certificate
            function saveCertificate() {
                const form = $('#deadWeightCertForm');
                const btn = $('#btnSaveCert');

                if (!$('#company_id').val()) {
                    Swal.fire('Required Field', 'Please select a customer / company.', 'warning');
                    return;
                }

                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Saving Certificate...');

                $.ajax({
                    url: '{{ route("certificates.dead_weight_200g.save") }}',
                    type: 'POST',
                    data: form.serialize(),
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save &amp; Generate Certificate');
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Certificate Issued!',
                                text: res.message,
                                showCancelButton: true,
                                confirmButtonText: 'View in All Certificates',
                                cancelButtonText: 'Download PDF'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = res.redirect_url;
                                } else {
                                    window.open(res.pdf_url, '_blank');
                                }
                            });
                        }
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save &amp; Generate Certificate');
                        Swal.fire('Save Error', xhr.responseJSON?.message || 'Failed to save certificate.', 'error');
                    }
                });
            }

            $('#btnSaveCert, #btnSaveCertTop').on('click', saveCertificate);
        });
    </script>
@endsection
