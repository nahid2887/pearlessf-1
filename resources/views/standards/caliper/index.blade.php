{{-- resources/views/standards/caliper/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Digital Caliper Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title">
                        <i class="fas fa-ruler-combined text-primary mr-2"></i> Digital Caliper Standards
                    </h1>
                    <div>
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#createCaliperStandardModal">
                            <i class="fas fa-plus mr-1"></i> Add New Caliper Standard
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
                        <i class="fas fa-list text-primary mr-1"></i> Digital Caliper Reference Masters &amp; Slip Gauge Sets
                    </h3>
                    <form method="GET" action="{{ route('standards.caliper.index') }}" class="form-inline mt-2 mt-sm-0">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Search standard, SR ID..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('standards.caliper.index') }}" class="btn btn-secondary">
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
                                <th>Accuracy (µm)</th>
                                <th>Uncertainty (µm)</th>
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
                                        <div class="text-muted small">{{ $standard->equipment_name ?? 'Caliper Master' }} @if($standard->model_no) ({{ $standard->model_no }}) @endif</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border text-monospace font-weight-bold px-2 py-1">
                                            {{ $standard->sr_id_no ?: '—' }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($standard->range_min, 1) }} - {{ number_format($standard->range_max, 1) }} {{ $standard->unit }}</td>
                                    <td>{{ number_format($standard->resolution, 3) }} {{ $standard->unit }}</td>
                                    <td>{{ number_format($standard->accuracy, 2) }} µm</td>
                                    <td>
                                        <span class="badge badge-primary px-2 py-1">
                                            ±{{ number_format($standard->expanded_uncertainty ?: 0.57, 2) }} µm
                                        </span>
                                    </td>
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
                                                   class="custom-control-input status-toggle"
                                                   id="customSwitch{{ $standard->id }}"
                                                   data-id="{{ $standard->id }}"
                                                    {{ $standard->is_active ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="customSwitch{{ $standard->id }}"></label>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('standards.caliper.show', $standard->id) }}" class="btn btn-outline-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('standards.caliper.test-data', $standard->id) }}" class="btn btn-outline-primary" title="Slip Sizes & Master Deviations">
                                                <i class="fas fa-table"></i> Deviations
                                            </a>
                                            <button type="button" class="btn btn-outline-danger delete-btn" data-id="{{ $standard->id }}" data-name="{{ $standard->name }}" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <form id="delete-form-{{ $standard->id }}" action="{{ route('standards.caliper.destroy', $standard->id) }}" method="POST" style="display:none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-4 text-muted">
                                        <i class="fas fa-ruler-combined fa-3x mb-2 text-secondary"></i>
                                        <div>No digital caliper standards found. Click "Add New Caliper Standard" to create one.</div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($standards->hasPages())
                    <div class="card-footer bg-white border-top py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Showing {{ $standards->firstItem() }} to {{ $standards->lastItem() }} of {{ $standards->total() }} standards</span>
                            {{ $standards->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Create Modal -->
    <div class="modal fade" id="createCaliperStandardModal" tabindex="-1" role="dialog" aria-labelledby="createCaliperModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                <form action="{{ route('standards.caliper.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-primary text-white py-3">
                        <h5 class="modal-title font-weight-bold" id="createCaliperModalLabel">
                            <i class="fas fa-plus-circle mr-1"></i> Add Digital Caliper Standard / Master
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-dark">Standard Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="Slip gauge Set" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-dark">Equipment Name</label>
                                <input type="text" name="equipment_name" class="form-control" value="Slip Gauge Set / Caliper Master">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Type / Category</label>
                                <input type="text" name="type" class="form-control" value="Slip Gauge Set">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">SR / ID No <span class="text-danger">*</span></label>
                                <input type="text" name="sr_id_no" class="form-control" placeholder="e.g. 4317 / PCSL_DM_17" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Model No</label>
                                <input type="text" name="model_no" class="form-control" placeholder="e.g. Grade 0 / ISO 3650">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Serial No</label>
                                <input type="text" name="serial_no" class="form-control" placeholder="e.g. 4317">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Manufacturer</label>
                                <input type="text" name="manufacturer" class="form-control" value="Mitutoyo / Standard Master">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Calibration Date</label>
                                <input type="date" name="calibration_date" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Valid Upto</label>
                                <input type="date" name="valid_upto" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Range Max (mm)</label>
                                <input type="number" step="0.1" name="range_max" class="form-control" value="100.0">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Resolution (mm)</label>
                                <input type="number" step="0.001" name="resolution" class="form-control" value="0.01">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Accuracy (µm)</label>
                                <input type="number" step="0.01" name="accuracy" class="form-control" value="0.09">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Master Uncertainty (µm)</label>
                                <input type="number" step="0.01" name="expanded_uncertainty" class="form-control" value="0.57">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-dark">Work Instruction / Procedure</label>
                                <input type="text" name="cal_procedure" class="form-control" value="WI-DM-01">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-dark">Traceability</label>
                                <input type="text" name="traceability" class="form-control" value="TransCal Technologies LLP,Bengaluru">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-dark">Reference Standard No</label>
                                <input type="text" name="ref_standard" class="form-control" value="IS:3651-P1 & P2">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary font-weight-bold">
                            <i class="fas fa-save mr-1"></i> Save Caliper Standard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Status toggle
            $('.status-toggle').on('change', function() {
                let standardId = $(this).data('id');
                $.ajax({
                    url: `/standards/caliper/${standardId}/toggle-status`,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Status Updated',
                                text: response.message,
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 2500
                            });
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Failed to update standard status.', 'error');
                    }
                });
            });

            // Delete confirmation
            $('.delete-btn').on('click', function() {
                let id = $(this).data('id');
                let name = $(this).data('name');
                Swal.fire({
                    title: 'Delete Standard?',
                    text: `Are you sure you want to delete "${name}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $(`#delete-form-${id}`).submit();
                    }
                });
            });
        });
    </script>
@endsection
