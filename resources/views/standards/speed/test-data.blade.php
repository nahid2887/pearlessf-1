{{-- resources/views/standards/speed/test-data.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Speed Standard - Uncertainty Calculation Sheet')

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
                            <i class="fas fa-tachometer-alt text-purple mr-2"></i> Speed Standard Uncertainty Calculation Sheet
                        </h1>
                        <p class="text-muted mb-0 small">
                            Standard: <strong>{{ $standard->name }}</strong> | SR/ID: <strong>{{ $standard->sr_id_no }}</strong> | Resolution: <strong>{{ $standard->resolution }} RPM</strong> | Accuracy: <strong>{{ $standard->accuracy }} RPM</strong>
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('standards.speed.show', $standard->id) }}" class="btn btn-info btn-sm font-weight-bold shadow-sm">
                            <i class="fas fa-eye mr-1"></i> View Details
                        </a>
                        <a href="{{ route('standards.speed.index') }}" class="btn btn-secondary btn-sm font-weight-bold shadow-sm ml-2">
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

            <form action="{{ route('standards.speed.save-test-data', $standard->id) }}" method="POST" id="speedUncertaintyForm">
                @csrf
                <div class="card shadow-sm border mb-4" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap">
                        <div class="font-weight-bold text-dark">
                            <i class="fas fa-table text-primary mr-1"></i> 8-Point Speed &amp; ISO/GUM Uncertainty Budget Matrix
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
                                    <th colspan="3" class="sheet-header-group">Observed Readings (r/min)</th>
                                    <th colspan="3" class="sheet-header-group">Specified Readings (r/min)</th>
                                    <th rowspan="2" style="width:80px;">STD IN UNC(%)</th>
                                    <th rowspan="2" style="width:80px;">Obs Mean (B)</th>
                                    <th rowspan="2" style="width:70px;">Corr (D)</th>
                                    <th rowspan="2" style="width:80px;">True Val (E)</th>
                                    <th rowspan="2" style="width:80px;">Spec Mean (F)</th>
                                    <th rowspan="2" style="width:70px;">Type A (G)</th>
                                    <th rowspan="2" style="width:70px;">Comb Unc (M)</th>
                                    <th rowspan="2" style="width:60px;">Veff (N)</th>
                                    <th rowspan="2" style="width:50px;">k (O)</th>
                                    <th rowspan="2" class="highlight-calc" style="width:90px;">Exp Unc (± RPM) (P)</th>
                                    <th rowspan="2" style="width:80px;">Error (Q)</th>
                                </tr>
                                <tr>
                                    <th style="width:75px;">R1</th>
                                    <th style="width:75px;">R2</th>
                                    <th style="width:75px;">R3</th>
                                    <th style="width:75px;">S1</th>
                                    <th style="width:75px;">S2</th>
                                    <th style="width:75px;">S3</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($standard->testData as $point)
                                    <tr class="point-row" data-point="{{ $point->point_number }}">
                                        <td class="font-weight-bold text-center">{{ $point->point_number }}</td>
                                        <td>
                                            <input type="text" name="points[{{ $point->point_number }}][label]" class="form-control form-control-sm" value="{{ $point->point_label }}">
                                        </td>
                                        <!-- Observed Readings (Yellow) -->
                                        <td><input type="number" step="0.0001" name="points[{{ $point->point_number }}][obs_1]" class="form-control form-control-sm input-cell obs-input" value="{{ $point->observed_r1 }}"></td>
                                        <td><input type="number" step="0.0001" name="points[{{ $point->point_number }}][obs_2]" class="form-control form-control-sm input-cell obs-input" value="{{ $point->observed_r2 }}"></td>
                                        <td><input type="number" step="0.0001" name="points[{{ $point->point_number }}][obs_3]" class="form-control form-control-sm input-cell obs-input" value="{{ $point->observed_r3 }}"></td>
                                        <!-- Specified Readings (Yellow) -->
                                        <td><input type="number" step="0.0001" name="points[{{ $point->point_number }}][spec_1]" class="form-control form-control-sm input-cell spec-input" value="{{ $point->specified_r1 }}"></td>
                                        <td><input type="number" step="0.0001" name="points[{{ $point->point_number }}][spec_2]" class="form-control form-control-sm input-cell spec-input" value="{{ $point->specified_r2 }}"></td>
                                        <td><input type="number" step="0.0001" name="points[{{ $point->point_number }}][spec_3]" class="form-control form-control-sm input-cell spec-input" value="{{ $point->specified_r3 }}"></td>
                                        <!-- Std Unc % (Yellow) -->
                                        <td><input type="number" step="0.0001" name="points[{{ $point->point_number }}][std_in_unc_percent]" class="form-control form-control-sm input-cell std-unc-input" value="{{ $point->std_in_unc_percent }}"></td>
                                        
                                        <!-- Calculations -->
                                        <td class="calc-cell obs-mean-cell">{{ number_format($point->observed_mean, 4) }}</td>
                                        <td><input type="number" step="0.0001" name="points[{{ $point->point_number }}][correction]" class="form-control form-control-sm input-cell corr-input" value="{{ $point->correction }}"></td>
                                        <td class="calc-cell true-val-cell">{{ number_format($point->true_value, 4) }}</td>
                                        <td class="calc-cell spec-mean-cell">{{ number_format($point->specified_mean, 4) }}</td>
                                        <td class="calc-cell type-a-cell">{{ number_format($point->type_a_std, 4) }}</td>
                                        <td class="calc-cell comb-unc-cell">{{ number_format($point->combined_uncertainty, 4) }}</td>
                                        <td class="calc-cell veff-cell">{{ number_format($point->veff, 1) }}</td>
                                        <td class="calc-cell k-cell">{{ number_format($point->coverage_factor_k, 2) }}</td>
                                        <td class="calc-cell highlight-calc exp-unc-cell">{{ number_format($point->expanded_uncertainty, 4) }}</td>
                                        <td class="calc-cell error-cell">{{ number_format($point->error_of_uuc, 4) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer bg-light py-3 d-flex justify-content-between align-items-center flex-wrap">
                        <div class="small text-muted">
                            <i class="fas fa-info-circle mr-1"></i> Yellow cells are direct inputs. Derived values (Mean, True Value, Combined Uncertainty, Coverage Factor $k$, and Expanded Uncertainty $\pm P$) recalculate live using ISO/GUM math models.
                        </div>
                        <button type="submit" class="btn btn-success font-weight-bold shadow-sm px-4">
                            <i class="fas fa-save mr-1"></i> Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let res = {{ $standard->resolution ?? 0.1 }};
            let acc = {{ $standard->accuracy ?? 0.1 }};

            $('.obs-input, .spec-input, .std-unc-input, .corr-input').on('input', function() {
                let row = $(this).closest('.point-row');
                recalcRow(row);
            });

            function recalcRow(row) {
                let obs = [];
                row.find('.obs-input').each(function() {
                    let v = $(this).val();
                    if (v !== '' && !isNaN(v)) obs.push(parseFloat(v));
                });

                let spec = [];
                row.find('.spec-input').each(function() {
                    let v = $(this).val();
                    if (v !== '' && !isNaN(v)) spec.push(parseFloat(v));
                });

                let stdUnc = parseFloat(row.find('.std-unc-input').val()) || 0.38;
                let corr = parseFloat(row.find('.corr-input').val()) || -0.1;

                $.ajax({
                    url: '{{ route("standards.speed.calculate-ajax") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        observed: obs,
                        specified: spec,
                        std_in_unc_percent: stdUnc,
                        correction: corr,
                        resolution: res,
                        accuracy: acc
                    },
                    success: function(data) {
                        row.find('.obs-mean-cell').text(data.observed_mean.toFixed(4));
                        row.find('.true-val-cell').text(data.true_value.toFixed(4));
                        row.find('.spec-mean-cell').text(data.specified_mean.toFixed(4));
                        row.find('.type-a-cell').text(data.type_a_std.toFixed(4));
                        row.find('.comb-unc-cell').text(data.combined_uncertainty.toFixed(4));
                        row.find('.veff-cell').text(data.veff.toFixed(1));
                        row.find('.k-cell').text(data.coverage_factor_k.toFixed(2));
                        row.find('.exp-unc-cell').text(data.expanded_uncertainty.toFixed(4));
                        row.find('.error-cell').text(data.error_of_uuc.toFixed(4));
                    }
                });
            }
        });
    </script>
@endsection
