{{-- resources/views/standards/temperature/show.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Temperature Standard Details')

@section('admin')
    <div class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title font-weight-bold" style="font-size: 20px;">
                        <i class="fas fa-temperature-high text-danger mr-2"></i> Temperature Standard: {{ $standard->name }}
                    </h1>
                    <div>
                        <a href="{{ route('standards.temperature.test-data', $standard->id) }}" class="btn btn-warning text-dark btn-sm font-weight-bold shadow-sm">
                            <i class="fas fa-calculator mr-1"></i> Uncertainty Calculation Sheet
                        </a>
                        <a href="{{ route('standards.temperature.index') }}" class="btn btn-secondary btn-sm font-weight-bold shadow-sm ml-2">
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
                                    <td>{{ $standard->name }} ({{ $standard->equipment_name }})</td>
                                </tr>
                                <tr>
                                    <th>SR / ID No</th>
                                    <td><span class="badge badge-light border text-monospace font-weight-bold">{{ $standard->sr_id_no }}</span></td>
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
                                    <th>Resolution</th>
                                    <td>{{ number_format($standard->resolution, 2) }} °C</td>
                                </tr>
                                <tr>
                                    <th>Accuracy</th>
                                    <td>{{ number_format($standard->accuracy, 2) }} °C</td>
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
                            <a href="{{ route('standards.temperature.test-data', $standard->id) }}" class="btn btn-sm btn-primary font-weight-bold">
                                <i class="fas fa-edit mr-1"></i> Edit Test Data
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped mb-0 text-center" style="font-size:12px;">
                                    <thead class="thead-light">
                                    <tr>
                                        <th>Pt</th>
                                        <th>Point Label</th>
                                        <th>Observed Mean</th>
                                        <th>Sensor Corr</th>
                                        <th>True Value</th>
                                        <th>Comb. Unc</th>
                                        <th>Coverage k</th>
                                        <th>Expanded Unc (± °C)</th>
                                        <th>Error</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($standard->testData as $pt)
                                        <tr>
                                            <td class="font-weight-bold">{{ $pt->point_number }}</td>
                                            <td>{{ $pt->point_label }}</td>
                                            <td>{{ number_format($pt->observed_mean, 4) }}</td>
                                            <td>{{ number_format($pt->correction, 3) }}</td>
                                            <td>{{ number_format($pt->true_value, 4) }}</td>
                                            <td>{{ number_format($pt->combined_uncertainty, 4) }}</td>
                                            <td>{{ number_format($pt->coverage_factor_k, 2) }}</td>
                                            <td class="font-weight-bold text-primary">{{ number_format($pt->expanded_uncertainty, 4) }}</td>
                                            <td>{{ number_format($pt->error_of_uuc, 4) }}</td>
                                        </tr>
                                    @endforeach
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
