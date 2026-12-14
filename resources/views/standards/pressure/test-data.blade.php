{{-- resources/views/standards/pressure/test-data.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Pressure Standard - Uncertainty Calculation Sheet')

@section('admin')
    <style>
        .sheet-table th, .sheet-table td {
            font-size: 11.5px;
            padding: 5px 6px;
            vertical-align: middle;
            text-align: center;
        }
        .sheet-table thead th {
            background-color: #1e293b;
            color: #ffffff;
            font-weight: 600;
            border-color: #334155;
        }
        .sheet-header-group {
            background-color: #0f172a !important;
            color: #38bdf8 !important;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .input-cell {
            background-color: #fef08a !important; /* Yellow marked user input */
            font-weight: bold;
            text-align: right;
            padding: 2px 4px !important;
        }
        .calc-cell {
            background-color: #f1f5f9;
            text-align: right;
            font-family: monospace;
            font-size: 11px;
        }
        .highlight-calc {
            background-color: #dbeafe !important;
            color: #1e40af;
            font-weight: bold;
        }
    </style>

    <div class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1 class="card-title font-weight-bold" style="font-size: 20px;">
                            <i class="fas fa-tachometer-alt text-success mr-2"></i> Pressure Standard Uncertainty Calculation Sheet
                        </h1>
                        <p class="text-muted mb-0 small">
                            Standard: <strong>{{ $standard->name }}</strong> | SR/ID: <strong>{{ $standard->sr_id_no }}</strong> | Unit: <strong>{{ $standard->unit }}</strong> | Resolution: <strong>{{ $standard->resolution }} {{ $standard->unit }}</strong> | Range: <strong>{{ $standard->range_min }} - {{ $standard->range_max }} {{ $standard->unit }}</strong>
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('standards.pressure.show', $standard->id) }}" class="btn btn-info btn-sm font-weight-bold shadow-sm">
                            <i class="fas fa-eye mr-1"></i> View Details
                        </a>
                        <a href="{{ route('standards.pressure.index') }}" class="btn btn-secondary btn-sm font-weight-bold shadow-sm ml-2">
                            <i class="fas fa-arrow-left mr-1"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <form action="{{ route('standards.pressure.save-test-data', $standard->id) }}" method="POST" id="pressureUncertaintyForm">
                @csrf
                <div class="card shadow-sm border mb-4" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap">
                        <div class="font-weight-bold text-dark">
                            <i class="fas fa-table text-primary mr-1"></i> Pressure Calibration &amp; Uncertainty Budget Matrix (Excel Model)
                        </div>
                        <button type="submit" class="btn btn-success btn-sm font-weight-bold shadow-sm px-4">
                            <i class="fas fa-save mr-1"></i> Save &amp; Recalculate Budget
                        </button>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered sheet-table mb-0">
                                <thead>
                                <tr>
                                    <th rowspan="2" style="width:40px;">Pt</th>
                                    <th rowspan="2" style="width:130px;">Point Label</th>
                                    <th rowspan="2" class="sheet-header-group" style="width:100px;">UUC Reading<br>({{ $standard->unit }})</th>
                                    <th colspan="2" class="sheet-header-group">Std Readings ({{ $standard->unit }})</th>
                                    <th rowspan="2" style="width:90px;">Mean<br>({{ $standard->unit }})</th>
                                    <th rowspan="2" style="width:85px;">Error<br>({{ $standard->unit }})</th>
                                    <th rowspan="2" style="width:85px;">Hysteresis<br>({{ $standard->unit }})</th>
                                    <th rowspan="2" style="width:90px;">Std U (k=2)<br>({{ $standard->unit }})</th>
                                    <th rowspan="2" style="width:80px;">u(std)</th>
                                    <th rowspan="2" style="width:80px;">u(res)</th>
                                    <th rowspan="2" style="width:80px;">u(f0)</th>
                                    <th rowspan="2" style="width:80px;">u(hys)</th>
                                    <th rowspan="2" style="width:85px;">uc (Combined)</th>
                                    <th rowspan="2" style="width:100px;" class="bg-primary text-white">Expanded U<br>(± {{ $standard->unit }})</th>
                                </tr>
                                <tr>
                                    <th style="width:90px;">M1 (Up)</th>
                                    <th style="width:90px;">M2 (Down)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($standard->testData as $point)
                                    @php $p = $point->point_number; @endphp
                                    <tr class="point-row" data-point="{{ $p }}">
                                        <td class="font-weight-bold text-center bg-light">{{ $p }}</td>
                                        <td>
                                            <input type="text"
                                                   name="points[{{ $p }}][label]"
                                                   class="form-control form-control-sm text-center font-weight-bold"
                                                   value="{{ $point->point_label ?? "Point {$p}" }}">
                                        </td>
                                        <!-- UUC Reading -->
                                        <td>
                                            <input type="number" step="any"
                                                   name="points[{{ $p }}][uuc]"
                                                   class="form-control form-control-sm input-cell pt-uuc"
                                                   value="{{ $point->uuc_reading !== null ? number_format((float)$point->uuc_reading, 4, '.', '') : '' }}">
                                        </td>
                                        <!-- Std M1 (Up) -->
                                        <td>
                                            <input type="number" step="any"
                                                   name="points[{{ $p }}][m1]"
                                                   class="form-control form-control-sm input-cell pt-m1"
                                                   value="{{ $point->std_m1_up !== null ? number_format((float)$point->std_m1_up, 4, '.', '') : '' }}">
                                        </td>
                                        <!-- Std M2 (Down) -->
                                        <td>
                                            <input type="number" step="any"
                                                   name="points[{{ $p }}][m2]"
                                                   class="form-control form-control-sm input-cell pt-m2"
                                                   value="{{ $point->std_m2_down !== null ? number_format((float)$point->std_m2_down, 4, '.', '') : '' }}">
                                        </td>
                                        <!-- Mean -->
                                        <td class="calc-cell pt-mean">{{ $point->mean_value !== null ? number_format((float)$point->mean_value, 4) : '—' }}</td>
                                        <!-- Error -->
                                        <td class="calc-cell pt-error">{{ $point->error_value !== null ? number_format((float)$point->error_value, 4) : '—' }}</td>
                                        <!-- Hysteresis -->
                                        <td class="calc-cell pt-hys">{{ $point->hysteresis !== null ? number_format((float)$point->hysteresis, 4) : '—' }}</td>
                                        <!-- Std Expanded Uncertainty (User editable standard reference unc) -->
                                        <td>
                                            <input type="number" step="any"
                                                   name="points[{{ $p }}][std_unc]"
                                                   class="form-control form-control-sm input-cell pt-std-unc"
                                                   value="{{ $point->std_expanded_unc !== null ? number_format((float)$point->std_expanded_unc, 4, '.', '') : '0.0051' }}">
                                        </td>
                                        <!-- Budget Contributors -->
                                        <td class="calc-cell pt-u-std">{{ $point->u_standard !== null ? number_format((float)$point->u_standard, 5) : '—' }}</td>
                                        <td class="calc-cell pt-u-res">{{ $point->u_resolution !== null ? number_format((float)$point->u_resolution, 5) : '—' }}</td>
                                        <td class="calc-cell pt-u-zero">{{ $point->u_zero_dev !== null ? number_format((float)$point->u_zero_dev, 5) : '—' }}</td>
                                        <td class="calc-cell pt-u-hys">{{ $point->u_hysteresis !== null ? number_format((float)$point->u_hysteresis, 5) : '—' }}</td>
                                        <td class="calc-cell highlight-calc pt-uc">{{ $point->combined_uncertainty !== null ? number_format((float)$point->combined_uncertainty, 5) : '—' }}</td>
                                        <!-- Expanded Uncertainty -->
                                        <td class="calc-cell font-weight-bold text-primary pt-exp-unc" style="font-size:12px; background:#eff6ff;">
                                            {{ $point->expanded_uncertainty !== null ? number_format((float)$point->expanded_uncertainty, 4) : '---' }}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer bg-light py-3">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle mr-1 text-info"></i>
                                    <strong>Formula Reference:</strong> Values are converted to bar internally and calculated as per the DKD-R / ISO Guide to Expression of Uncertainty in Measurement (GUM).
                                    Yellow-highlighted cells are user inputs with instant live calculation.
                                </small>
                            </div>
                            <div class="col-md-4 text-right">
                                <button type="submit" class="btn btn-success font-weight-bold shadow-sm px-4">
                                    <i class="fas fa-save mr-1"></i> Save Calibration Data
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        const RESOLUTION = {{ (float)$standard->resolution ?: 0.001 }};
        const UNIT = @json($standard->unit ?? 'bar');
        const CALC_AJAX_URL = "{{ route('standards.pressure.calculate-ajax') }}";

        function recalculateRow(row) {
            let uuc = parseFloat($(row).find('.pt-uuc').val());
            let m1 = parseFloat($(row).find('.pt-m1').val());
            let m2 = parseFloat($(row).find('.pt-m2').val());
            let stdUnc = parseFloat($(row).find('.pt-std-unc').val());

            if (isNaN(uuc) && isNaN(m1) && isNaN(m2)) {
                return;
            }

            // Find zero point hysteresis from point 1 if UUC=0
            let zeroHys = 0.0;
            let firstRow = $('.point-row:first');
            if (firstRow.length) {
                let uuc1 = parseFloat(firstRow.find('.pt-uuc').val()) || 0;
                let m1_1 = parseFloat(firstRow.find('.pt-m1').val()) || 0;
                let m2_1 = parseFloat(firstRow.find('.pt-m2').val()) || 0;
                if (uuc1 === 0) {
                    zeroHys = Math.abs(m2_1 - m1_1);
                }
            }

            $.ajax({
                url: CALC_AJAX_URL,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    uuc: isNaN(uuc) ? 0 : uuc,
                    m1: isNaN(m1) ? 0 : m1,
                    m2: isNaN(m2) ? 0 : m2,
                    unit: UNIT,
                    resolution: RESOLUTION,
                    std_unc: isNaN(stdUnc) ? null : stdUnc,
                    zero_hys: zeroHys
                },
                success: function(response) {
                    if (response.success && response.data) {
                        let d = response.data;
                        $(row).find('.pt-mean').text(d.mean_value.toFixed(4));
                        $(row).find('.pt-error').text(d.error_value.toFixed(4));
                        $(row).find('.pt-hys').text(d.hysteresis.toFixed(4));
                        $(row).find('.pt-u-std').text(d.u_standard.toFixed(5));
                        $(row).find('.pt-u-res').text(d.u_resolution.toFixed(5));
                        $(row).find('.pt-u-zero').text(d.u_zero_dev.toFixed(5));
                        $(row).find('.pt-u-hys').text(d.u_hysteresis.toFixed(5));
                        $(row).find('.pt-uc').text(d.combined_uncertainty.toFixed(5));
                        $(row).find('.pt-exp-unc').text(d.expanded_uncertainty !== null ? d.expanded_uncertainty.toFixed(4) : '---');
                    }
                }
            });
        }

        $(document).on('input', '.input-cell', function() {
            let row = $(this).closest('.point-row');
            recalculateRow(row);
        });
    </script>
@endsection
