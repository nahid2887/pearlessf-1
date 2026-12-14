{{-- resources/views/standards/balance/certificate-test-data.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Certificate Test Data - ' . $balanceStandard->sr_id_no)

@section('admin')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="card-title">
                            <i class="fas fa-certificate"></i> Certificate Test Data
                        </h1>
                        <div>
                            <a href="{{ route('standards.balance.sr-details', $balanceStandard->id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Details
                            </a>
                        </div>
                    </div>
                    <div class="mt-2">
                        <div class="alert alert-info">
                            <strong>SR/ID No:</strong> {{ $balanceStandard->sr_id_no }} |
                            <strong>Name:</strong> {{ $balanceStandard->name }} |
                            <strong>Use Range:</strong> {{ $balanceStandard->use_range }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <form id="testDataForm">
                @csrf

                <!-- Repeatability Test -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">1. Repeatability Test</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Test Load (g)</label>
                                        <input type="number" step="0.000001" name="test_load" id="test_load"
                                               class="form-control" value="1200" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <label>Readings (10 times)</label>
                                    <div class="row">
                                        @for($i = 1; $i <= 10; $i++)
                                            <div class="col-md-2 mb-2">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">{{ $i }}</span>
                                                    </div>
                                                    <input type="number" step="0.0001" name="reading_{{ $i }}"
                                                           class="form-control reading-input"
                                                           value="{{ $balanceStandard->repeatabilityTests->where('reading_number', $i)->first()->reading_value ?? '' }}"
                                                           placeholder="0.0000">
                                                </div>
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <div class="info-box bg-info">
                                        <div class="info-box-content">
                                            <span class="info-box-text">Mean (X̄)</span>
                                            <span class="info-box-number" id="mean_value">-</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box bg-warning">
                                        <div class="info-box-content">
                                            <span class="info-box-text">Std Deviation (s)</span>
                                            <span class="info-box-number" id="std_deviation">-</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box bg-success">
                                        <div class="info-box-content">
                                            <span class="info-box-text">Type A Uncertainty (UA)</span>
                                            <span class="info-box-number" id="type_a_unc">-</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box bg-secondary">
                                        <div class="info-box-content">
                                            <span class="info-box-text">Degrees of Freedom</span>
                                            <span class="info-box-number" id="dof">9</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Eccentricity Test -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">2. Eccentricity Test</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Test Load (g)</label>
                                        <input type="number" step="0.000001" name="ecc_test_load" id="ecc_test_load"
                                               class="form-control" value="200">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Half Radius (d1) mm</label>
                                        <input type="number" step="any" name="d1" id="d1" class="form-control" value="150">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Full Radius (d2) mm</label>
                                        <input type="number" step="any" name="d2" id="d2" class="form-control" value="300">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Eccentricity Value (D) g</label>
                                        <input type="number" step="0.0001" name="eccentricity" id="eccentricity"
                                               class="form-control" value="0.001">
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <label>Position Readings (g)</label>
                                    <div class="row">
                                        @foreach(['center', 'front', 'back', 'left', 'right'] as $position)
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="text-capitalize">{{ $position }}</label>
                                                    <input type="number" step="0.0001" name="position_{{ $position }}"
                                                           class="form-control position-reading"
                                                           data-position="{{ $position }}"
                                                           value="{{ $balanceStandard->eccentricityTests->where('position', $position)->first()->reading_value ?? '' }}">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <div class="info-box bg-danger">
                                        <div class="info-box-content">
                                            <span class="info-box-text">U5 (Eccentricity)</span>
                                            <span class="info-box-number" id="u5_value">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Linearity Test -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">3. Linearity Test</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr class="bg-secondary text-white">
                                        <th>Calibration Point</th>
                                        <th>Nominal Value (g)</th>
                                        <th>Actual Value (g)</th>
                                        <th>Error (g)</th>
                                        <th>Expanded Uncertainty (k=2)</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach([1, 2, 3] as $point)
                                        @php
                                            $defaultNominals = [1 => 0.200006, 2 => 1.000014, 3 => 2.000007];
                                            $linearityData = $balanceStandard->linearityTests->where('calibration_point', 'Cal Point ' . $point)->first();
                                        @endphp
                                        <tr>
                                            <td>Cal Point {{ $point }}</td>
                                            <td>
                                                <input type="number" step="0.000001" name="nominal_{{ $point }}"
                                                       class="form-control nominal-input" data-point="{{ $point }}"
                                                       value="{{ $linearityData->nominal_value ?? $defaultNominals[$point] }}">
                                            </td>
                                            <td>
                                                <input type="number" step="0.000001" name="actual_{{ $point }}"
                                                       class="form-control actual-input" data-point="{{ $point }}"
                                                       value="{{ $linearityData->actual_value ?? '' }}">
                                            </td>
                                            <td><span class="error_{{ $point }}">-</span></td>
                                            <td><span class="expanded_unc_{{ $point }}">-</span></td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Uncertainty Budget Summary -->
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">4. Uncertainty Budget Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Type B Contributions</h6>
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>U1: Uncertainty of Standard</th>
                                            <td><input type="number" step="0.000001" id="u1_input" class="form-control" placeholder="From Std Certificate"></td>
                                            <td><span id="u1_result">-</span></td>
                                        </tr>
                                        <tr>
                                            <th>U2: Drift of Standard</th>
                                            <td><input type="number" step="0.000001" id="u2_input" class="form-control" placeholder="From Std Certificate"></td>
                                            <td><span id="u2_result">-</span></td>
                                        </tr>
                                        <tr>
                                            <th>U3: Temperature Variation</th>
                                            <td>
                                                ΔT: <input type="number" step="0.1" id="temp_diff" class="form-control" style="width: 80px; display: inline-block;" value="0.1"> °C<br>
                                                Weight: <input type="number" step="0.000001" id="temp_weight" class="form-control" style="width: 100px; display: inline-block;" placeholder="g">
                                            </td>
                                            <td><span id="u3_result">-</span></td>
                                        </tr>
                                        <tr>
                                            <th>U4: Resolution of UUC</th>
                                            <td><input type="number" step="0.000001" id="u4_input" class="form-control" value="0.01"></td>
                                            <td><span id="u4_result">-</span></td>
                                        </tr>
                                        <tr>
                                            <th>U5: Eccentricity</th>
                                            <td colspan="2"><span id="u5_result">-</span></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-header bg-secondary text-white">
                                            <h6>Combined Results</h6>
                                        </div>
                                        <div class="card-body">
                                            <table class="table">
                                                <tr><th>Type A (UA):</th><td><strong id="final_ua">-</strong> g</td></td>
                                                <tr><th>U1:</th><td><span id="final_u1">-</span> g</td></tr>
                                                <tr><th>U2:</th><td><span id="final_u2">-</span> g</td></tr>
                                                <tr><th>U3:</th><td><span id="final_u3">-</span> g</td></tr>
                                                <tr><th>U4:</th><td><span id="final_u4">-</span> g</td></tr>
                                                <tr><th>U5:</th><td><span id="final_u5">-</span> g</td></tr>
                                                <tr class="bg-info text-white"><th>Combined (uc):</th><td><strong id="combined_unc">-</strong> g</td></tr>
                                                <tr class="bg-success text-white"><th>Expanded (U):</th><td><strong id="expanded_unc">-</strong> g (k=2)</td></tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-3 mb-3">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-save"></i> Save All Test Data
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            $(document).ready(function() {
                // Calculate U5 (Eccentricity)
                function calculateU5() {
                    var d1 = parseFloat($('#d1').val()) || 0;
                    var d2 = parseFloat($('#d2').val()) || 0;
                    var eccentricity = parseFloat($('#eccentricity').val()) || 0;

                    var ratio = d1 / d2;
                    var u5 = (ratio * eccentricity) / (2 * Math.sqrt(3));

                    $('#u5_value').text(u5.toFixed(10));
                    $('#u5_result').text(u5.toFixed(10));
                    $('#final_u5').text(u5.toFixed(10));

                    calculateCombinedUncertainty();
                }

                // Calculate Type B uncertainties
                function calculateTypeB() {
                    // U1 = Std Unc / 2
                    var u1_val = parseFloat($('#u1_input').val()) || 0;
                    var u1 = u1_val / 2;
                    $('#u1_result').text(u1.toFixed(10));
                    $('#final_u1').text(u1.toFixed(10));

                    // U2 = Drift / √3
                    var u2_val = parseFloat($('#u2_input').val()) || 0;
                    var u2 = u2_val / Math.sqrt(3);
                    $('#u2_result').text(u2.toFixed(10));
                    $('#final_u2').text(u2.toFixed(10));

                    // U3 = (ΔT × 2ppm × Weight) / √3
                    var tempDiff = parseFloat($('#temp_diff').val()) || 0;
                    var weight = parseFloat($('#temp_weight').val()) || 0;
                    var ppm = 0.000002;
                    var u3 = (tempDiff * ppm * weight) / Math.sqrt(3);
                    $('#u3_result').text(u3.toFixed(10));
                    $('#final_u3').text(u3.toFixed(10));

                    // U4 = Resolution / (2 × √3)
                    var u4_val = parseFloat($('#u4_input').val()) || 0;
                    var u4 = u4_val / (2 * Math.sqrt(3));
                    $('#u4_result').text(u4.toFixed(10));
                    $('#final_u4').text(u4.toFixed(10));

                    calculateCombinedUncertainty();
                }

                // Calculate combined uncertainty
                function calculateCombinedUncertainty() {
                    var ua = parseFloat($('#final_ua').text()) || 0;
                    var u1 = parseFloat($('#final_u1').text()) || 0;
                    var u2 = parseFloat($('#final_u2').text()) || 0;
                    var u3 = parseFloat($('#final_u3').text()) || 0;
                    var u4 = parseFloat($('#final_u4').text()) || 0;
                    var u5 = parseFloat($('#final_u5').text()) || 0;

                    var combined = Math.sqrt(Math.pow(ua, 2) + Math.pow(u1, 2) + Math.pow(u2, 2) +
                        Math.pow(u3, 2) + Math.pow(u4, 2) + Math.pow(u5, 2));
                    var expanded = combined * 2;

                    $('#combined_unc').text(combined.toFixed(10));
                    $('#expanded_unc').text(expanded.toFixed(10));

                    // Update linearity expanded uncertainty
                    $('[class^="expanded_unc_"]').each(function() {
                        $(this).text(expanded.toFixed(10));
                    });
                }

                // Calculate repeatability statistics
                function calculateRepeatability() {
                    var readings = [];
                    for(var i = 1; i <= 10; i++) {
                        var val = parseFloat($(`input[name="reading_${i}"]`).val());
                        if(!isNaN(val)) readings.push(val);
                    }

                    if(readings.length === 10) {
                        var n = readings.length;
                        var sum = readings.reduce((a, b) => a + b, 0);
                        var mean = sum / n;

                        var sumSquaredDiff = 0;
                        for(var i = 0; i < n; i++) {
                            sumSquaredDiff += Math.pow(readings[i] - mean, 2);
                        }

                        var stdDev = Math.sqrt(sumSquaredDiff / (n - 1));
                        var typeA = stdDev / Math.sqrt(n);

                        $('#mean_value').text(mean.toFixed(6));
                        $('#std_deviation').text(stdDev.toFixed(10));
                        $('#type_a_unc').text(typeA.toFixed(10));
                        $('#final_ua').text(typeA.toFixed(10));
                        $('#dof').text(n - 1);

                        calculateCombinedUncertainty();
                    }
                }

                // Calculate error for linearity
                function calculateError(point) {
                    var nominal = parseFloat($(`input[name="nominal_${point}"]`).val()) || 0;
                    var actual = parseFloat($(`input[name="actual_${point}"]`).val()) || 0;
                    var error = actual - nominal;
                    $(`.error_${point}`).text(error.toFixed(10));
                }

                // Event bindings
                $('.reading-input').on('input', calculateRepeatability);
                $('#d1, #d2, #eccentricity').on('input', calculateU5);
                $('#u1_input, #u2_input, #u4_input, #temp_diff, #temp_weight').on('input', calculateTypeB);
                $('.actual-input').on('input', function() {
                    var point = $(this).data('point');
                    calculateError(point);
                });

                // Form submission
                $('#testDataForm').on('submit', function(e) {
                    e.preventDefault();

                    var submitBtn = $(this).find('button[type="submit"]');
                    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

                    $.ajax({
                        url: '{{ route("standards.balance.save-test-data", $balanceStandard->id) }}',
                        type: 'POST',
                        data: $(this).serialize(),
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Success!', response.message, 'success').then(() => {
                                    window.location.href = '{{ route("standards.balance.sr-details", $balanceStandard->id) }}';
                                });
                            } else {
                                Swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function(xhr) {
                            Swal.fire('Error!', 'Something went wrong!', 'error');
                        },
                        complete: function() {
                            submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Save All Test Data');
                        }
                    });
                });

                // Initialize calculations
                calculateRepeatability();
                calculateU5();
                calculateTypeB();

                // Initialize linearity errors
                for(var point = 1; point <= 3; point++) {
                    calculateError(point);
                }
            });
        </script>
    @endpush

    <style>
        .info-box {
            min-height: 90px;
            border-radius: 8px;
        }
        .info-box-number {
            font-size: 18px;
            font-weight: bold;
        }
        .bg-info { background: linear-gradient(135deg, #17a2b8, #0f8a9c) !important; }
        .bg-warning { background: linear-gradient(135deg, #ffc107, #e0a800) !important; }
        .bg-success { background: linear-gradient(135deg, #28a745, #1e7e34) !important; }
        .bg-secondary { background: linear-gradient(135deg, #6c757d, #545b62) !important; }
        .bg-danger { background: linear-gradient(135deg, #dc3545, #b02a37) !important; }
        .bg-primary { background: linear-gradient(135deg, #007bff, #0056b3) !important; }
        .bg-info, .bg-warning, .bg-success, .bg-secondary, .bg-danger, .bg-primary {
            color: white;
        }
    </style>
@endsection
