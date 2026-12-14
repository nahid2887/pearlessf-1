{{-- resources/views/standards/pressure/show.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Pressure Standard Details')

@section('admin')
    <div class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title font-weight-bold" style="font-size: 20px;">
                        <i class="fas fa-tachometer-alt text-success mr-2"></i> Pressure Standard: {{ $standard->name }}
                    </h1>
                    <div>
                        <a href="{{ route('standards.pressure.test-data', $standard->id) }}" class="btn btn-warning text-dark btn-sm font-weight-bold shadow-sm">
                            <i class="fas fa-calculator mr-1"></i> Uncertainty Calculation Sheet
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
            <div class="row">
                <div class="col-md-4">
                    <div class="card shadow-sm border mb-4" style="border-radius: 12px;">
                        <div class="card-header bg-white py-3">
                            <h3 class="card-title font-weight-bold text-dark mb-0">
                                <i class="fas fa-info-circle text-primary mr-1"></i> Standard Specifications
                            </h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <tr>
                                    <th style="width:40%;">Equipment</th>
                                    <td>{{ $standard->name }} ({{ $standard->equipment_name ?? 'Pressure' }})</td>
                                </tr>
                                <tr>
                                    <th>SR / ID No</th>
                                    <td><span class="badge badge-light border text-monospace font-weight-bold">{{ $standard->sr_id_no ?: '—' }}</span></td>
                                </tr>
                                <tr>
                                    <th>Model No</th>
                                    <td>{{ $standard->model_no ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th>Serial No</th>
                                    <td>{{ $standard->serial_no ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th>Pressure Unit</th>
                                    <td><span class="badge badge-info">{{ $standard->unit }}</span></td>
                                </tr>
                                <tr>
                                    <th>Range</th>
                                    <td>{{ number_format($standard->range_min, 2) }} - {{ number_format($standard->range_max, 2) }} {{ $standard->unit }}</td>
                                </tr>
                                <tr>
                                    <th>Resolution</th>
                                    <td>{{ number_format($standard->resolution, 4) }} {{ $standard->unit }}</td>
                                </tr>
                                <tr>
                                    <th>Accuracy</th>
                                    <td>{{ number_format($standard->accuracy, 4) }} {{ $standard->unit }}</td>
                                </tr>
                                <tr>
                                    <th>Valid Upto</th>
                                    <td>
                                        <span class="badge badge-{{ $standard->valid_upto && $standard->valid_upto >= now() ? 'success' : 'danger' }}">
                                            {{ $standard->valid_upto ? $standard->valid_upto->format('d-M-Y') : 'N/A' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Traceability</th>
                                    <td>{{ $standard->traceability ?? '—' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card shadow-sm border mb-4" style="border-radius: 12px;">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h3 class="card-title font-weight-bold text-dark mb-0">
                                <i class="fas fa-chart-line text-success mr-1"></i> Calibrated Points Summary
                            </h3>
                            <a href="{{ route('standards.pressure.test-data', $standard->id) }}" class="btn btn-sm btn-primary font-weight-bold">
                                <i class="fas fa-edit mr-1"></i> Edit Test Data
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped mb-0 text-center" style="font-size:12px;">
                                    <thead class="thead-light">
                                    <tr>
                                        <th>Pt</th>
                                        <th>Label</th>
                                        <th>UUC ({{ $standard->unit }})</th>
                                        <th>Mean ({{ $standard->unit }})</th>
                                        <th>Error ({{ $standard->unit }})</th>
                                        <th>Hysteresis ({{ $standard->unit }})</th>
                                        <th>Comb. Unc uc</th>
                                        <th>Expanded Unc (± {{ $standard->unit }})</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($standard->testData as $pt)
                                        <tr>
                                            <td class="font-weight-bold">{{ $pt->point_number }}</td>
                                            <td>{{ $pt->point_label }}</td>
                                            <td>{{ $pt->uuc_reading !== null ? number_format((float)$pt->uuc_reading, 4) : '—' }}</td>
                                            <td>{{ $pt->mean_value !== null ? number_format((float)$pt->mean_value, 4) : '—' }}</td>
                                            <td>{{ $pt->error_value !== null ? number_format((float)$pt->error_value, 4) : '—' }}</td>
                                            <td>{{ $pt->hysteresis !== null ? number_format((float)$pt->hysteresis, 4) : '—' }}</td>
                                            <td>{{ $pt->combined_uncertainty !== null ? number_format((float)$pt->combined_uncertainty, 5) : '—' }}</td>
                                            <td class="font-weight-bold text-primary">
                                                {{ $pt->expanded_uncertainty !== null ? number_format((float)$pt->expanded_uncertainty, 4) : '---' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-muted py-3">No test data points recorded.</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
