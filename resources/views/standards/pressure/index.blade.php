{{-- resources/views/standards/pressure/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Pressure Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title">
                        <i class="fas fa-tachometer-alt text-success mr-2"></i> Pressure Standards
                    </h1>
                    <div>
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#createPressureStandardModal">
                            <i class="fas fa-plus mr-1"></i> Add New Pressure Standard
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
                        <i class="fas fa-list text-primary mr-1"></i> Pressure Standards &amp; Uncertainty Calculation Sheets
                    </h3>
                    <form method="GET" action="{{ route('standards.pressure.index') }}" class="form-inline mt-2 mt-sm-0">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Search standard, SR ID..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('standards.pressure.index') }}" class="btn btn-secondary">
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
                                <th>Range</th>
                                <th>Resolution</th>
                                <th>Accuracy</th>
                                <th>Valid Upto</th>
                                <th>Traceability</th>
                                <th>Status</th>
                                <th style="width: 220px;" class="text-center">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($standards as $index => $standard)
                                <tr>
                                    <td class="text-center font-weight-bold text-muted">{{ $standards->firstItem() + $index }}</td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $standard->name }}</div>
                                        <div class="text-muted small">{{ $standard->equipment_name ?? 'Pressure' }} @if($standard->model_no) ({{ $standard->model_no }}) @endif</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border text-monospace font-weight-bold px-2 py-1">
                                            {{ $standard->sr_id_no ?: '—' }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($standard->range_min, 2) }} - {{ number_format($standard->range_max, 2) }} {{ $standard->unit }}</td>
                                    <td>{{ number_format($standard->resolution, 4) }} {{ $standard->unit }}</td>
                                    <td>{{ number_format($standard->accuracy, 4) }} {{ $standard->unit }}</td>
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
                                            <a href="{{ route('standards.pressure.test-data', $standard->id) }}" class="btn btn-warning font-weight-bold" title="Uncertainty Calculation Sheet">
                                                <i class="fas fa-calculator mr-1"></i> Budget
                                            </a>
                                            <a href="{{ route('standards.pressure.show', $standard->id) }}" class="btn btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editModal-{{ $standard->id }}" title="Edit Standard">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('standards.pressure.destroy', $standard->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this Pressure Standard?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editModal-{{ $standard->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content" style="border-radius: 12px;">
                                            <form action="{{ route('standards.pressure.update', $standard->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title font-weight-bold">
                                                        <i class="fas fa-edit mr-1"></i> Edit Pressure Standard: {{ $standard->name }}
                                                    </h5>
                                                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Standard Name <span class="text-danger">*</span></label>
                                                            <input type="text" name="name" class="form-control" value="{{ $standard->name }}" required>
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Equipment Category</label>
                                                            <input type="text" name="equipment_name" class="form-control" value="{{ $standard->equipment_name ?? 'Pressure' }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">SR. No. / ID. No. <span class="text-danger">*</span></label>
                                                            <input type="text" name="sr_id_no" class="form-control" value="{{ $standard->sr_id_no }}" required>
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Model No.</label>
                                                            <input type="text" name="model_no" class="form-control" value="{{ $standard->model_no }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Serial No.</label>
                                                            <input type="text" name="serial_no" class="form-control" value="{{ $standard->serial_no }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Pressure Unit</label>
                                                            <select name="unit" class="form-control">
                                                                <option value="bar" {{ $standard->unit == 'bar' ? 'selected' : '' }}>bar</option>
                                                                <option value="kPa" {{ $standard->unit == 'kPa' ? 'selected' : '' }}>kPa</option>
                                                                <option value="Pa" {{ $standard->unit == 'Pa' ? 'selected' : '' }}>Pa</option>
                                                                <option value="MPa" {{ $standard->unit == 'MPa' ? 'selected' : '' }}>MPa</option>
                                                                <option value="psi" {{ $standard->unit == 'psi' ? 'selected' : '' }}>psi</option>
                                                                <option value="kg/cm²" {{ $standard->unit == 'kg/cm²' ? 'selected' : '' }}>kg/cm²</option>
                                                                <option value="mbar" {{ $standard->unit == 'mbar' ? 'selected' : '' }}>mbar</option>
                                                                <option value="mmHg" {{ $standard->unit == 'mmHg' ? 'selected' : '' }}>mmHg</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Range Min</label>
                                                            <input type="number" step="any" name="range_min" class="form-control" value="{{ $standard->range_min }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Range Max</label>
                                                            <input type="number" step="any" name="range_max" class="form-control" value="{{ $standard->range_max }}">
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Resolution</label>
                                                            <input type="number" step="any" name="resolution" class="form-control" value="{{ $standard->resolution }}">
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Accuracy</label>
                                                            <input type="number" step="any" name="accuracy" class="form-control" value="{{ $standard->accuracy }}">
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Calibration Date</label>
                                                            <input type="date" name="calibration_date" class="form-control" value="{{ $standard->calibration_date ? $standard->calibration_date->format('Y-m-d') : '' }}">
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Valid Upto</label>
                                                            <input type="date" name="valid_upto" class="form-control" value="{{ $standard->valid_upto ? $standard->valid_upto->format('Y-m-d') : '' }}">
                                                        </div>
                                                        <div class="col-md-12 form-group">
                                                            <label class="font-weight-bold">Traceability Details</label>
                                                            <input type="text" name="traceability" class="form-control" value="{{ $standard->traceability }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary font-weight-bold">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                        No Pressure Standards found. Click "Add New Pressure Standard" to create one.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($standards->hasPages())
                    <div class="card-footer bg-white d-flex justify-content-end py-2">
                        {{ $standards->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Create Standard Modal -->
    <div class="modal fade" id="createPressureStandardModal" tabindex="-1" role="dialog" aria-labelledby="createPressureStandardModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border-radius: 12px;">
                <form action="{{ route('standards.pressure.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title font-weight-bold" id="createPressureStandardModalLabel">
                            <i class="fas fa-plus-circle mr-1"></i> Add New Pressure Standard
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Standard Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="Digital Pressure Gauge" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Equipment Category</label>
                                <input type="text" name="equipment_name" class="form-control" value="Pressure">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">SR. No. / ID. No. <span class="text-danger">*</span></label>
                                <input type="text" name="sr_id_no" class="form-control" placeholder="e.g. NVEM1702092/PCSL_PS_02" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Model No.</label>
                                <input type="text" name="model_no" class="form-control" placeholder="e.g. DPG-100">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Serial No.</label>
                                <input type="text" name="serial_no" class="form-control" placeholder="e.g. SN-892301">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Pressure Unit</label>
                                <select name="unit" class="form-control font-weight-bold">
                                    <option value="bar" selected>bar (Default)</option>
                                    <option value="kPa">kPa (Kilopascal)</option>
                                    <option value="Pa">Pa (Pascal)</option>
                                    <option value="MPa">MPa (Megapascal)</option>
                                    <option value="psi">psi (Pound/sq inch)</option>
                                    <option value="kg/cm²">kg/cm² (kg/sq cm)</option>
                                    <option value="mbar">mbar (Millibar)</option>
                                    <option value="mmHg">mmHg (mm Mercury)</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Range Min</label>
                                <input type="number" step="any" name="range_min" class="form-control" value="0.0">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Range Max</label>
                                <input type="number" step="any" name="range_max" class="form-control" value="10.0">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Resolution</label>
                                <input type="number" step="any" name="resolution" class="form-control" value="0.001">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Accuracy</label>
                                <input type="number" step="any" name="accuracy" class="form-control" value="0.05">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Calibration Date</label>
                                <input type="date" name="calibration_date" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Valid Upto</label>
                                <input type="date" name="valid_upto" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                            </div>
                            <div class="col-md-12 form-group">
                                <label class="font-weight-bold">Traceability Details</label>
                                <input type="text" name="traceability" class="form-control" value="Transcal Technologies LLP,Bengaluru">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success font-weight-bold">
                            <i class="fas fa-check mr-1"></i> Create &amp; Setup Test Points
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).on('change', '.toggle-status', function() {
            let id = $(this).data('id');
            let isChecked = $(this).is(':checked');
            let url = "{{ route('standards.pressure.toggle-status', ':id') }}".replace(':id', id);

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message || 'Status updated successfully.');
                    }
                },
                error: function() {
                    toastr.error('Failed to update status.');
                }
            });
        });
    </script>
@endsection
