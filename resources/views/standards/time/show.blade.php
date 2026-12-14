{{-- resources/views/standards/time/show.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Time Standard Details')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title">
                        <i class="fas fa-stopwatch text-info mr-2"></i> Time Standard: {{ $standard->name }}
                    </h1>
                    <div>
                        <a href="{{ route('standards.time.test-data', $standard->id) }}" class="btn btn-success btn-sm font-weight-bold shadow-sm mr-2">
                            <i class="fas fa-calculator mr-1"></i> Uncertainty Calculation Sheet
                        </a>
                        <a href="{{ route('standards.time.index') }}" class="btn btn-secondary btn-sm font-weight-bold shadow-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Standard Summary Card -->
            <div class="card shadow-sm border mb-4" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-light py-3">
                    <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-info-circle text-primary mr-1"></i> Standard Specification
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="text-muted small">Standard Name</div>
                            <div class="font-weight-bold">{{ $standard->name }}</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-muted small">Equipment Description</div>
                            <div class="font-weight-bold">{{ $standard->equipment_name ?? 'Timer / Stopwatch' }}</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-muted small">SR / ID No</div>
                            <div class="font-weight-bold text-monospace">{{ $standard->sr_id_no }}</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-muted small">Resolution</div>
                            <div class="font-weight-bold">{{ number_format($standard->resolution, 4) }} s</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-muted small">Standard Accuracy</div>
                            <div class="font-weight-bold">{{ number_format($standard->accuracy, 4) }} s</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-muted small">Valid Upto</div>
                            <div class="font-weight-bold {{ $standard->valid_upto && $standard->valid_upto >= now() ? 'text-success' : 'text-danger' }}">
                                {{ $standard->valid_upto ? $standard->valid_upto->format('d-M-Y') : 'N/A' }}
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="text-muted small">Traceability</div>
                            <div class="font-weight-bold">{{ $standard->traceability ?? '—' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="text-muted small">Work Order No</div>
                            <div class="font-weight-bold">{{ $standard->work_order_no ?? '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Saved Test Data & Uncertainty Table -->
            <div class="card shadow-sm border mb-4" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-table text-success mr-1"></i> Calibrated Points &amp; Uncertainty Summary
                    </h5>
                    <a href="{{ route('standards.time.test-data', $standard->id) }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                        <i class="fas fa-edit mr-1"></i> Edit Test Data
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0" style="font-size: 12.5px;">
                            <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">Point</th>
                                <th>Specified Time</th>
                                <th>Observed Mean (s)</th>
                                <th>True Value (s)</th>
                                <th>Correction (s)</th>
                                <th>Combined Unc (s)</th>
                                <th>Coverage $k$</th>
                                <th class="bg-primary text-white">Expanded Unc ($\pm$ s)</th>
                                <th>Error of UUC (s)</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($standard->testData as $pt)
                                <tr>
                                    <td class="text-center font-weight-bold">{{ $pt->point_number }}</td>
                                    <td>{{ $pt->specified_time_str ?? ($pt->specified_r1 ? number_format($pt->specified_r1, 2) . ' s' : '—') }}</td>
                                    <td class="text-monospace">{{ $pt->observed_mean !== null ? number_format($pt->observed_mean, 3) : '—' }}</td>
                                    <td class="text-monospace">{{ $pt->true_value !== null ? number_format($pt->true_value, 3) : '—' }}</td>
                                    <td class="text-monospace">{{ $pt->correction !== null ? number_format($pt->correction, 3) : '—' }}</td>
                                    <td class="text-monospace">{{ $pt->combined_uncertainty !== null ? number_format($pt->combined_uncertainty, 4) : '—' }}</td>
                                    <td class="text-monospace font-weight-bold">{{ $pt->coverage_factor_k !== null ? number_format($pt->coverage_factor_k, 2) : '—' }}</td>
                                    <td class="text-monospace font-weight-bold text-success bg-light">
                                        {{ $pt->expanded_uncertainty !== null ? '± ' . number_format($pt->expanded_uncertainty, 4) . ' s' : '—' }}
                                    </td>
                                    <td class="text-monospace">{{ $pt->error_of_uuc !== null ? number_format($pt->error_of_uuc, 3) : '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        No test data recorded yet. <a href="{{ route('standards.time.test-data', $standard->id) }}">Click here</a> to enter readings.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
