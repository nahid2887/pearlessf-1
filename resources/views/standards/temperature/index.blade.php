{{-- resources/views/standards/temperature/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Temperature Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title">
                        <i class="fas fa-temperature-high text-danger mr-2"></i> Temperature Standards
                    </h1>
                    <div>
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#createTemperatureStandardModal">
                            <i class="fas fa-plus mr-1"></i> Add New Temperature Standard
                        </button>
                        <a href="{{ route('standards.index') }}" class="btn btn-secondary btn-sm font-weight-bold shadow-sm ml-2">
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

            <div class="card shadow-sm border" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h3 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-list text-primary mr-1"></i> Temperature Standards &amp; Uncertainty Calculation Sheets
                    </h3>
                    <form method="GET" action="{{ route('standards.temperature.index') }}" class="form-inline mt-2 mt-sm-0">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Search standard, SR ID..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('standards.temperature.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="thead-light">
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th>Equipment / Standard Name</th>
                                <th>SR / ID No</th>
                                <th>Resolution (°C)</th>
                                <th>Accuracy (°C)</th>
                                <th>Valid Upto</th>
                                <th>Traceability</th>
                                <th>Status</th>
                                <th style="width: 200px;" class="text-center">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($standards as $index => $standard)
                                <tr>
                                    <td class="text-center font-weight-bold text-muted">{{ $standards->firstItem() + $index }}</td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $standard->name }}</div>
                                        <div class="text-muted small">{{ $standard->equipment_name ?? 'Data Logger with RTD Sensor' }} @if($standard->model_no) ({{ $standard->model_no }}) @endif</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border text-monospace font-weight-bold px-2 py-1">
                                            {{ $standard->sr_id_no }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($standard->resolution, 2) }} °C</td>
                                    <td>{{ number_format($standard->accuracy, 2) }} °C</td>
                                    <td>
                                        <span class="badge badge-{{ $standard->valid_upto && $standard->valid_upto >= now() ? 'success' : 'danger' }}">
                                            {{ $standard->valid_upto ? $standard->valid_upto->format('d-M-Y') : 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-muted small">{{ $standard->traceability ?? '—' }}</span>
                                    </td>
                                    <td>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox"
                                                   class="custom-control-input toggle-status"
                                                   id="status-{{ $standard->id }}"
                                                   data-id="{{ $standard->id }}"
                                                   {{ $standard->is_active ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="status-{{ $standard->id }}"></label>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('standards.temperature.test-data', $standard->id) }}" class="btn btn-warning text-dark font-weight-bold" title="Uncertainty Calculation Sheet">
                                                <i class="fas fa-calculator mr-1"></i> Uncertainty Sheet
                                            </a>
                                            <a href="{{ route('standards.temperature.show', $standard->id) }}" class="btn btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form action="{{ route('standards.temperature.destroy', $standard->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this standard?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <i class="fas fa-temperature-high fa-3x mb-3 text-secondary d-block"></i>
                                        No Temperature Standards found. Click <strong>"Add New Temperature Standard"</strong> to create one.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($standards->hasPages())
                    <div class="card-footer bg-white border-top py-3 d-flex justify-content-end">
                        {{ $standards->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Create Temperature Standard Modal -->
    <div class="modal fade" id="createTemperatureStandardModal" tabindex="-1" role="dialog" aria-labelledby="createTemperatureStandardModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="{{ route('standards.temperature.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="createTemperatureStandardModalLabel">
                            <i class="fas fa-plus mr-1"></i> Add Temperature Calibration Standard
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Standard Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="Data Logger with RTD Sensor" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Equipment Name</label>
                                <input type="text" name="equipment_name" class="form-control" value="Temperature">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">SR / ID No <span class="text-danger">*</span></label>
                                <input type="text" name="sr_id_no" class="form-control" placeholder="e.g. C00817800/PCSL_TH_18" value="C00817800/PCSL_TH_18" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Model No</label>
                                <input type="text" name="model_no" class="form-control" placeholder="e.g. RTD-1000" value="RTD-1000">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Serial No</label>
                                <input type="text" name="serial_no" class="form-control" placeholder="e.g. C00817800" value="C00817800">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Resolution (°C)</label>
                                <input type="number" step="0.01" name="resolution" class="form-control" value="0.10" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Accuracy (°C)</label>
                                <input type="number" step="0.01" name="accuracy" class="form-control" value="0.10" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Calibration Date</label>
                                <input type="date" name="calibration_date" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Valid Upto Date</label>
                                <input type="date" name="valid_upto" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label class="font-weight-bold">Traceability Details</label>
                                <input type="text" name="traceability" class="form-control" value="Transcal Technologies LLP, Bengaluru" placeholder="Traceable to National / International Lab">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary font-weight-bold">
                            <i class="fas fa-save mr-1"></i> Save &amp; Configure Points
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $('.toggle-status').on('change', function() {
                let id = $(this).data('id');
                $.ajax({
                    url: `/standards/temperature/${id}/toggle-status`,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (!res.success) {
                            alert('Failed to update status.');
                        }
                    },
                    error: function() {
                        alert('Error updating status.');
                    }
                });
            });
        });
    </script>
@endsection
