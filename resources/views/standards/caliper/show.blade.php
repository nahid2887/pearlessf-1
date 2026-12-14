{{-- resources/views/standards/caliper/show.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Caliper Standard Details')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1 class="card-title">
                            <i class="fas fa-ruler-combined text-primary mr-2"></i> {{ $standard->name }}
                        </h1>
                        <span class="badge badge-light border ml-2 text-monospace">{{ $standard->sr_id_no }}</span>
                    </div>
                    <div>
                        <a href="{{ route('standards.caliper.test-data', $standard->id) }}" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
                            <i class="fas fa-table mr-1"></i> View Slip Sizes &amp; Master Deviations ({{ $standard->testData->count() }})
                        </a>
                        <a href="{{ route('standards.caliper.index') }}" class="btn btn-secondary btn-sm font-weight-bold shadow-sm ml-2">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Standards
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <div class="row">
                <!-- Details Card & Edit Form -->
                <div class="col-md-7">
                    <div class="card shadow-sm border" style="border-radius: 12px;">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title font-weight-bold text-dark mb-0">
                                <i class="fas fa-edit text-info mr-1"></i> Standard Specifications &amp; Master Metadata
                            </h5>
                        </div>
                        <form action="{{ route('standards.caliper.update', $standard->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Standard Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" value="{{ old('name', $standard->name) }}" required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Equipment Description</label>
                                        <input type="text" name="equipment_name" class="form-control" value="{{ old('equipment_name', $standard->equipment_name) }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">Type / Category</label>
                                        <input type="text" name="type" class="form-control" value="{{ old('type', $standard->type) }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">SR / ID No <span class="text-danger">*</span></label>
                                        <input type="text" name="sr_id_no" class="form-control" value="{{ old('sr_id_no', $standard->sr_id_no) }}" required>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">Model No</label>
                                        <input type="text" name="model_no" class="form-control" value="{{ old('model_no', $standard->model_no) }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">Serial No</label>
                                        <input type="text" name="serial_no" class="form-control" value="{{ old('serial_no', $standard->serial_no) }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">Manufacturer</label>
                                        <input type="text" name="manufacturer" class="form-control" value="{{ old('manufacturer', $standard->manufacturer) }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">Calibration Date</label>
                                        <input type="date" name="calibration_date" class="form-control" value="{{ old('calibration_date', $standard->calibration_date ? $standard->calibration_date->format('Y-m-d') : '') }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">Valid Upto</label>
                                        <input type="date" name="valid_upto" class="form-control" value="{{ old('valid_upto', $standard->valid_upto ? $standard->valid_upto->format('Y-m-d') : '') }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">Range Max (mm)</label>
                                        <input type="number" step="0.1" name="range_max" class="form-control" value="{{ old('range_max', $standard->range_max) }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">Resolution (mm)</label>
                                        <input type="number" step="0.001" name="resolution" class="form-control" value="{{ old('resolution', $standard->resolution) }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">Accuracy (µm)</label>
                                        <input type="number" step="0.01" name="accuracy" class="form-control" value="{{ old('accuracy', $standard->accuracy) }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">Master Uncertainty (µm)</label>
                                        <input type="number" step="0.01" name="expanded_uncertainty" class="form-control" value="{{ old('expanded_uncertainty', $standard->expanded_uncertainty) }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label class="font-weight-bold">Procedure (WI)</label>
                                        <input type="text" name="cal_procedure" class="form-control" value="{{ old('cal_procedure', $standard->cal_procedure) }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Traceability</label>
                                        <input type="text" name="traceability" class="form-control" value="{{ old('traceability', $standard->traceability) }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-bold">Ref Standard No</label>
                                        <input type="text" name="ref_standard" class="form-control" value="{{ old('ref_standard', $standard->ref_standard) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                                <span class="text-muted small">Created: {{ $standard->created_at->format('d-M-Y H:i') }}</span>
                                <button type="submit" class="btn btn-primary font-weight-bold px-4">
                                    <i class="fas fa-save mr-1"></i> Update Standard
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Summary Info & Test Points Preview -->
                <div class="col-md-5">
                    <div class="card shadow-sm border mb-4" style="border-radius: 12px;">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title font-weight-bold text-dark mb-0">
                                <i class="fas fa-calculator text-success mr-1"></i> Digital Caliper GUM Parameters
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush" style="font-size: 13.5px;">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Master Uncertainty ($E_1$ / $U_1$):</span>
                                    <strong class="text-primary font-weight-bold">±{{ number_format($standard->expanded_uncertainty ?: 0.57, 2) }} µm (k=2)</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Master Accuracy ($E_2$ / $U_2$):</span>
                                    <strong class="text-dark">{{ number_format($standard->accuracy ?: 0.09, 2) }} µm</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Nominal Resolution:</span>
                                    <strong class="text-dark">{{ number_format($standard->resolution ?: 0.01, 3) }} mm</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Stored Slip Size Points:</span>
                                    <span class="badge badge-success badge-pill">{{ $standard->testData->count() }} Points</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Active in Certificates:</span>
                                    <span class="badge badge-{{ $standard->is_active ? 'success' : 'secondary' }}">
                                        {{ $standard->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer bg-light text-center">
                            <a href="{{ route('standards.caliper.test-data', $standard->id) }}" class="btn btn-outline-primary btn-block font-weight-bold">
                                <i class="fas fa-external-link-alt mr-1"></i> Manage Slip Gauge Master Values (Std.)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
