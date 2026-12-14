{{-- resources/views/standards/time/test-data.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Time Standard Test Data & Uncertainty Sheet')

@section('admin')
    <style>
        .sheet-header-card {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 12px;
            color: #ffffff;
            padding: 20px 24px;
            margin-bottom: 22px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        .calc-matrix-table th {
            background-color: #f1f5f9;
            color: #1e293b;
            font-size: 11.5px;
            font-weight: 700;
            text-align: center;
            vertical-align: middle;
            padding: 8px 6px;
            border: 1px solid #cbd5e1;
        }
        .calc-matrix-table td {
            padding: 6px 5px;
            vertical-align: middle;
            border: 1px solid #e2e8f0;
            font-size: 12px;
        }
        .input-time-cell {
            font-family: 'Courier New', Courier, monospace;
            font-weight: 600;
            font-size: 12px;
            text-align: center;
            background-color: #fffbeb; /* Yellow marked input */
            border: 1px solid #fde68a;
        }
        .input-time-cell:focus {
            background-color: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
        }
        .calc-val-cell {
            text-align: center;
            font-family: 'Courier New', Courier, monospace;
            font-size: 11.5px;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .badge-unc {
            background: #dbeafe;
            color: #1e40af;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
        }
    </style>

    <div class="content-header pt-3 pb-2">
        <div class="container-fluid">
            <!-- Sheet Header -->
            <div class="sheet-header-card d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <div class="d-flex align-items-center mb-1">
                        <i class="fas fa-calculator text-warning mr-2" style="font-size: 22px;"></i>
                        <h2 class="font-weight-bold mb-0" style="font-size: 20px;">
                            Time Standard Calibration &amp; Uncertainty Calculation Sheet
                        </h2>
                    </div>
                    <p class="text-white-50 mb-0 small">
                        Standard: <strong>{{ $standard->name }}</strong> &middot; SR/ID: <span class="badge badge-light text-dark font-weight-bold">{{ $standard->sr_id_no }}</span> &middot; Valid Upto: <strong>{{ $standard->valid_upto ? $standard->valid_upto->format('d-M-Y') : 'N/A' }}</strong>
                    </p>
                </div>
                <div class="d-flex align-items-center mt-2 mt-md-0 gap-2">
                    <button type="button" id="saveAllTestDataBtn" class="btn btn-success btn-sm font-weight-bold shadow-sm px-3 mr-2">
                        <i class="fas fa-save mr-1"></i> Save Calculations
                    </button>
                    <a href="{{ route('standards.time.index') }}" class="btn btn-outline-light btn-sm font-weight-bold">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- Instrument Parameters Card -->
            <div class="card shadow-sm border mb-4" style="border-radius: 10px;">
                <div class="card-header bg-light py-2">
                    <span class="font-weight-bold text-dark small"><i class="fas fa-sliders-h mr-1 text-primary"></i> Standard &amp; UUC Parameters</span>
                </div>
                <div class="card-body py-3">
                    <div class="row">
                        <div class="col-md-3 col-6 mb-2">
                            <label class="small text-muted font-weight-bold mb-0">UUC Resolution (s):</label>
                            <input type="number" step="0.0001" id="param_resolution" class="form-control form-control-sm font-weight-bold" value="{{ $standard->resolution ?: '0.01' }}">
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <label class="small text-muted font-weight-bold mb-0">Standard Accuracy (s):</label>
                            <input type="number" step="0.0001" id="param_accuracy" class="form-control form-control-sm font-weight-bold" value="{{ $standard->accuracy ?: '0.01' }}">
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <label class="small text-muted font-weight-bold mb-0">Work Order No:</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $standard->work_order_no ?: 'WO-TIME-01' }}" readonly>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <label class="small text-muted font-weight-bold mb-0">Traceability:</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $standard->traceability ?: 'Transcal Technologies LLP' }}" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 1. Calibration Readings Input Table (Point 1 to 8) -->
            <div class="card shadow-sm border mb-4" style="border-radius: 10px; overflow: hidden;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h4 class="font-weight-bold text-dark mb-0" style="font-size: 15px;">
                            <i class="fas fa-edit text-warning mr-1"></i> Section 1: Calibration Readings Input (Points 1 to 8)
                        </h4>
                        <span class="text-muted small">Enter specified and observed readings (in HH:MM:SS.sss or seconds). Yellow cells are active user inputs.</span>
                    </div>
                    <span class="badge badge-warning px-2 py-1 small">Yellow = User Input</span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered calc-matrix-table mb-0">
                            <thead>
                            <tr>
                                <th rowspan="2" style="width: 130px;">Reading Point</th>
                                <th colspan="3" class="bg-warning text-dark">Observed Readings (Standard)</th>
                                <th colspan="3" class="bg-light text-dark">Specified Readings (UUC)</th>
                                <th rowspan="2" style="width: 110px;">Observed Mean (s)</th>
                                <th rowspan="2" style="width: 110px;">Specified Mean (s)</th>
                                <th rowspan="2" style="width: 100px;">Error (s)</th>
                                <th rowspan="2" style="width: 120px;" class="bg-primary text-white">Expanded Unc (± s)</th>
                            </tr>
                            <tr>
                                <th style="width: 110px;">Reading 1</th>
                                <th style="width: 110px;">Reading 2</th>
                                <th style="width: 110px;">Reading 3</th>
                                <th style="width: 100px;">Specified 1</th>
                                <th style="width: 100px;">Specified 2</th>
                                <th style="width: 100px;">Specified 3</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $defaultTimeSpecs = ['00:30', '00:40', '00:45', '01:00', '1000', '10000', '50000', '90000'];
                                $defaultTimeObs = ['00:30:00.475', '00:40:00.954', '00:45:00.074', '01:00:00.984', '1000.33', '10001.67', '50002.00', '90002.00'];
                            @endphp
                            @for($i = 1; $i <= 8; $i++)
                                @php
                                    $pt = $standard->testData->firstWhere('point_number', $i);
                                    $spec1 = $pt && $pt->specified_r1 !== null ? $pt->specified_r1 : ($i <= 4 ? $defaultTimeSpecs[$i-1] : '');
                                    $spec2 = $pt && $pt->specified_r2 !== null ? $pt->specified_r2 : ($i <= 4 ? $defaultTimeSpecs[$i-1] : '');
                                    $spec3 = $pt && $pt->specified_r3 !== null ? $pt->specified_r3 : ($i <= 4 ? $defaultTimeSpecs[$i-1] : '');
                                    $obs1 = $pt && $pt->observed_r1 !== null ? $pt->observed_r1 : ($i <= 4 ? $defaultTimeObs[$i-1] : '');
                                    $obs2 = $pt && $pt->observed_r2 !== null ? $pt->observed_r2 : ($i <= 4 ? $defaultTimeObs[$i-1] : '');
                                    $obs3 = $pt && $pt->observed_r3 !== null ? $pt->observed_r3 : ($i <= 4 ? $defaultTimeObs[$i-1] : '');
                                @endphp
                                <tr class="point-row" data-point="{{ $i }}">
                                    <td class="font-weight-bold text-center bg-light">
                                        Point {{ $i }}
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm input-time-cell obs-r" data-r="1" value="{{ $obs1 }}" placeholder="00:00:00.000">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm input-time-cell obs-r" data-r="2" value="{{ $obs2 }}" placeholder="00:00:00.000">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm input-time-cell obs-r" data-r="3" value="{{ $obs3 }}" placeholder="00:00:00.000">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm input-time-cell spec-r" data-r="1" value="{{ $spec1 }}" placeholder="00:00">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm input-time-cell spec-r" data-r="2" value="{{ $spec2 }}" placeholder="00:00">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm input-time-cell spec-r" data-r="3" value="{{ $spec3 }}" placeholder="00:00">
                                    </td>
                                    <td class="calc-val-cell font-weight-bold text-primary" id="disp_obs_mean_{{ $i }}">0.000</td>
                                    <td class="calc-val-cell font-weight-bold" id="disp_spec_mean_{{ $i }}">0.000</td>
                                    <td class="calc-val-cell" id="disp_error_{{ $i }}">0.000</td>
                                    <td class="text-center bg-light font-weight-bold text-success" id="disp_exp_unc_{{ $i }}">
                                        <span class="badge-unc">± 0.000</span>
                                    </td>
                                </tr>
                            @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 2. Detailed Uncertainty Budget Table (Excel Rows 40-49 Breakdown) -->
            <div class="card shadow-sm border mb-4" style="border-radius: 10px; overflow: hidden;">
                <div class="card-header bg-dark text-white py-2 d-flex justify-content-between align-items-center">
                    <span class="font-weight-bold small"><i class="fas fa-table mr-1 text-warning"></i> Section 2: Complete Uncertainty Budget &amp; Degrees of Freedom Breakdown</span>
                    <button class="btn btn-outline-light btn-xs" type="button" data-toggle="collapse" data-target="#budgetCollapse">
                        Toggle Details
                    </button>
                </div>
                <div class="collapse show" id="budgetCollapse">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered calc-matrix-table mb-0" style="font-size: 11px;">
                                <thead>
                                <tr>
                                    <th>Point</th>
                                    <th>Obs Mean (B)</th>
                                    <th>Delta (C)</th>
                                    <th>Correction (D)</th>
                                    <th>True Val (E)</th>
                                    <th>Type A Std (G)</th>
                                    <th>Type A UUC (H)</th>
                                    <th>Std Cert (I)</th>
                                    <th>Std Drift (J)</th>
                                    <th>UUC Res (K)</th>
                                    <th>Human React (L)</th>
                                    <th>Std Acc (M)</th>
                                    <th>Comb. Unc (N)</th>
                                    <th>Veff (O)</th>
                                    <th>Factor k (P)</th>
                                    <th class="bg-primary text-white">Exp. Unc (Q)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @for($i = 1; $i <= 8; $i++)
                                    <tr id="budget_row_{{ $i }}">
                                        <td class="font-weight-bold text-center bg-light">Point {{ $i }}</td>
                                        <td class="calc-val-cell" id="b_val_{{ $i }}">-</td>
                                        <td class="calc-val-cell" id="c_val_{{ $i }}">-</td>
                                        <td class="calc-val-cell" id="d_val_{{ $i }}">-</td>
                                        <td class="calc-val-cell" id="e_val_{{ $i }}">-</td>
                                        <td class="calc-val-cell" id="g_val_{{ $i }}">-</td>
                                        <td class="calc-val-cell" id="h_val_{{ $i }}">0.0156</td>
                                        <td class="calc-val-cell" id="i_val_{{ $i }}">-</td>
                                        <td class="calc-val-cell" id="j_val_{{ $i }}">-</td>
                                        <td class="calc-val-cell" id="k_val_{{ $i }}">0.0029</td>
                                        <td class="calc-val-cell" id="l_val_{{ $i }}">0.0058</td>
                                        <td class="calc-val-cell" id="m_val_{{ $i }}">0.0058</td>
                                        <td class="calc-val-cell font-weight-bold text-info" id="n_val_{{ $i }}">-</td>
                                        <td class="calc-val-cell" id="o_val_{{ $i }}">-</td>
                                        <td class="calc-val-cell font-weight-bold text-danger" id="p_val_{{ $i }}">2.00</td>
                                        <td class="calc-val-cell font-weight-bold text-success bg-light" id="q_val_{{ $i }}">-</td>
                                    </tr>
                                @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mathematical Model Card -->
            <div class="card shadow-sm border mb-4 bg-light" style="border-radius: 10px;">
                <div class="card-header bg-white py-2">
                    <span class="font-weight-bold text-dark small"><i class="fas fa-info-circle mr-1 text-info"></i> Mathematical Formulas Reference (ISO / GUM &amp; DKD-R Compliant)</span>
                </div>
                <div class="card-body py-3 small" style="line-height: 1.6;">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="mb-0 pl-3">
                                <li><strong>Standard Mean ($B$):</strong> $\bar{x} = \frac{1}{n}\sum C_i$</li>
                                <li><strong>Correction ($D$):</strong> Stepwise threshold function $D(B)$ from laboratory calibration records.</li>
                                <li><strong>True Value ($E$):</strong> $E = B - D$</li>
                                <li><strong>Type A Uncertainty ($G$):</strong> $u_A = \frac{s}{\sqrt{n}}$ where $s$ is the sample standard deviation.</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="mb-0 pl-3">
                                <li><strong>Combined Uncertainty ($N$):</strong> $u_c = \sqrt{u_A^2 + u_{\text{uuc}}^2 + u_{\text{cert}}^2 + u_{\text{drift}}^2 + u_{\text{res}}^2 + u_{\text{react}}^2 + u_{\text{acc}}^2}$</li>
                                <li><strong>Effective Degrees of Freedom ($V_{\text{eff}}$):</strong> Welch-Satterthwaite equation $\frac{u_c^4}{\frac{u_A^4}{n-1} + \dots}$</li>
                                <li><strong>Expanded Uncertainty ($Q$):</strong> $U = k \times u_c$ with coverage factor $k$ at $95.45\%$ confidence level.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function parseTimeToSeconds(val) {
            if (val === null || val === undefined || val === '') return null;
            if (!isNaN(val)) return parseFloat(val);
            var str = String(val).trim();
            var parts = str.split(':');
            if (parts.length === 2) {
                return (parseFloat(parts[0]) * 3600) + (parseFloat(parts[1]) * 60);
            } else if (parts.length === 3) {
                return (parseFloat(parts[0]) * 3600) + (parseFloat(parts[1]) * 60) + parseFloat(parts[2]);
            }
            return !isNaN(str) ? parseFloat(str) : null;
        }

        function getCorrection(B) {
            if (B < 2.0) return -0.005;
            if (B < 61.0) return -0.339;
            if (B < 3601.0) return 0.289;
            if (B < 21601.0) return -1.195;
            if (B < 36001.0) return -2.699;
            return -20.198;
        }

        function getCoverageFactor(veff) {
            if (veff <= 1.0) return 13.97;
            var tTable = {
                1.0: 13.97, 2.0: 4.53, 3.0: 3.31, 4.0: 2.87, 5.0: 2.65, 6.0: 2.52,
                7.0: 2.43, 8.0: 2.37, 9.0: 2.32, 10.0: 2.28, 15.0: 2.18, 20.0: 2.13,
                50.0: 2.05, 100.0: 2.00
            };
            var lastK = 13.97;
            for (var v in tTable) {
                if (veff >= parseFloat(v)) lastK = tTable[v];
            }
            return lastK;
        }

        function stdev(arr) {
            if (arr.length <= 1) return 0.0;
            var mean = arr.reduce((a,b)=>a+b, 0) / arr.length;
            var sumSq = arr.reduce((a,b)=>a + Math.pow(b - mean, 2), 0);
            return Math.sqrt(sumSq / (arr.length - 1));
        }

        function calculatePointRow(pointNum) {
            var row = $('.point-row[data-point="' + pointNum + '"]');
            if (!row.length) return;

            var obsArr = [];
            row.find('.obs-r').each(function() {
                var s = parseTimeToSeconds($(this).val());
                if (s !== null) obsArr.push(s);
            });

            var specArr = [];
            row.find('.spec-r').each(function() {
                var s = parseTimeToSeconds($(this).val());
                if (s !== null) specArr.push(s);
            });

            var res = parseFloat($('#param_resolution').val()) || 0.01;
            var acc = parseFloat($('#param_accuracy').val()) || 0.01;

            if (obsArr.length === 0 && specArr.length === 0) {
                $('#disp_obs_mean_' + pointNum).text('-');
                $('#disp_spec_mean_' + pointNum).text('-');
                $('#disp_error_' + pointNum).text('-');
                $('#disp_exp_unc_' + pointNum).html('<span class="badge-unc">± 0.000</span>');
                return;
            }

            var B = obsArr.length > 0 ? (obsArr.reduce((a,b)=>a+b, 0) / obsArr.length) : 0.0;
            var F = specArr.length > 0 ? (specArr.reduce((a,b)=>a+b, 0) / specArr.length) : B;
            var C = F - B;
            var D = getCorrection(B);
            var E = B - D;

            var G = obsArr.length > 0 ? (stdev(obsArr) / Math.sqrt(obsArr.length)) : 0.0;
            var H = 0.027 / Math.sqrt(3.0);
            var I = C / 2.0;
            var J = C / Math.sqrt(3.0);
            var K = res / (2.0 * Math.sqrt(3.0));
            var L = 0.01 / Math.sqrt(3.0);
            var M = acc / Math.sqrt(3.0);

            var sumsq = Math.pow(G,2) + Math.pow(H,2) + Math.pow(I,2) + Math.pow(J,2) + Math.pow(K,2) + Math.pow(L,2) + Math.pow(M,2);
            var N = Math.sqrt(sumsq);
            var denom = (Math.pow(G,4) / 4.0) + (Math.pow(H,4) / 4.0);
            var O = denom > 0 ? (Math.pow(N,4) / denom) : 100.0;
            var P = getCoverageFactor(O);
            var Q = N * P;
            var R = F - E;

            // Update UI Table 1
            $('#disp_obs_mean_' + pointNum).text(B.toFixed(3));
            $('#disp_spec_mean_' + pointNum).text(F.toFixed(3));
            $('#disp_error_' + pointNum).text(R.toFixed(3));
            $('#disp_exp_unc_' + pointNum).html('<span class="badge-unc">± ' + Q.toFixed(4) + ' s</span>');

            // Update UI Budget Table 2
            $('#b_val_' + pointNum).text(B.toFixed(3));
            $('#c_val_' + pointNum).text(C.toFixed(3));
            $('#d_val_' + pointNum).text(D.toFixed(3));
            $('#e_val_' + pointNum).text(E.toFixed(3));
            $('#g_val_' + pointNum).text(G.toFixed(4));
            $('#i_val_' + pointNum).text(I.toFixed(4));
            $('#j_val_' + pointNum).text(J.toFixed(4));
            $('#k_val_' + pointNum).text(K.toFixed(4));
            $('#l_val_' + pointNum).text(L.toFixed(4));
            $('#m_val_' + pointNum).text(M.toFixed(4));
            $('#n_val_' + pointNum).text(N.toFixed(4));
            $('#o_val_' + pointNum).text(O.toFixed(1));
            $('#p_val_' + pointNum).text(P.toFixed(2));
            $('#q_val_' + pointNum).text(Q.toFixed(4));
        }

        function calculateAllPoints() {
            for (var i = 1; i <= 8; i++) {
                calculatePointRow(i);
            }
        }

        $(document).ready(function() {
            calculateAllPoints();

            $(document).on('input change', '.input-time-cell, #param_resolution, #param_accuracy', function() {
                var pt = $(this).closest('.point-row').data('point');
                if (pt) {
                    calculatePointRow(pt);
                } else {
                    calculateAllPoints();
                }
            });

            // Save All Test Data via AJAX
            $('#saveAllTestDataBtn').on('click', function() {
                var pointsData = {};
                for (var i = 1; i <= 8; i++) {
                    var row = $('.point-row[data-point="' + i + '"]');
                    var obs = [];
                    row.find('.obs-r').each(function() { obs.push($(this).val()); });
                    var spec = [];
                    row.find('.spec-r').each(function() { spec.push($(this).val()); });

                    pointsData[i] = {
                        observed_r1: obs[0] || null,
                        observed_r2: obs[1] || null,
                        observed_r3: obs[2] || null,
                        specified_r1: spec[0] || null,
                        specified_r2: spec[1] || null,
                        specified_r3: spec[2] || null,
                        specified_time_str: spec[0] || null,
                        observed_time_str: obs[0] || null
                    };
                }

                Swal.fire({
                    title: 'Saving Calculations...',
                    text: 'Updating Time Standard test data and uncertainty budgets.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                $.ajax({
                    url: '{{ route("standards.time.save-test-data", $standard->id) }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        points: pointsData
                    },
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Calculations Saved!',
                            text: res.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(err) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Save Failed',
                            text: err.responseJSON ? err.responseJSON.message : 'An error occurred while saving.'
                        });
                    }
                });
            });
        });
    </script>
@endsection
