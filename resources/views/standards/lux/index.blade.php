{{-- resources/views/standards/lux/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'LUX Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title">
                        <i class="fas fa-sun text-warning mr-2"></i> LUX Standards
                    </h1>
                    <div>
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#createLuxStandardModal">
                            <i class="fas fa-plus mr-1"></i> Add New LUX Standard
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
                        <i class="fas fa-list text-primary mr-1"></i> LUX Meter Standards &amp; Uncertainty Master Data
                    </h3>
                    <form method="GET" action="{{ route('standards.lux.index') }}" class="form-inline mt-2 mt-sm-0">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Search standard, SR ID..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('standards.lux.index') }}" class="btn btn-secondary">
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
                                <th>Uncertainty (%)</th>
                                <th>Valid Upto</th>
                                <th>Traceability</th>
                                <th>Status</th>
                                <th style="width: 150px;" class="text-center">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($standards as $index => $standard)
                                <tr>
                                    <td class="text-center font-weight-bold text-muted">{{ $standards->firstItem() + $index }}</td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $standard->name }}</div>
                                        <div class="text-muted small">{{ $standard->equipment_name ?? 'Digital Lux Meter' }} @if($standard->model_no) ({{ $standard->model_no }}) @endif</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border text-monospace font-weight-bold px-2 py-1">
                                            {{ $standard->sr_id_no }}
                                        </span>
                                    </td>
                                    <td>{{ $standard->range_min }} - {{ $standard->range_max }} {{ $standard->unit }}</td>
                                    <td>{{ $standard->resolution ?? '0.01/0.1/1/10/100' }}</td>
                                    <td><span class="badge badge-info">{{ $standard->expanded_uncertainty }} %</span></td>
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
                                        <button type="button" class="btn btn-sm btn-outline-info mr-1" data-toggle="modal" data-target="#editLuxStandardModal-{{ $standard->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('standards.lux.destroy', $standard->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this LUX standard?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editLuxStandardModal-{{ $standard->id }}" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <form action="{{ route('standards.lux.update', $standard->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header bg-light">
                                                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit text-info mr-1"></i> Edit LUX Standard</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Standard Name *</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $standard->name }}" required>
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">SR / ID No *</label>
                                                            <input type="text" name="sr_id_no" class="form-control" value="{{ $standard->sr_id_no }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-4 form-group">
                                                            <label>Make / Manufacturer</label>
                                                            <input type="text" name="manufacturer" class="form-control" value="{{ $standard->manufacturer }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label>Model No</label>
                                                            <input type="text" name="model_no" class="form-control" value="{{ $standard->model_no }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label>Serial No</label>
                                                            <input type="text" name="serial_no" class="form-control" value="{{ $standard->serial_no }}">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-4 form-group">
                                                            <label>Calibration Date</label>
                                                            <input type="date" name="calibration_date" class="form-control" value="{{ $standard->calibration_date ? $standard->calibration_date->format('Y-m-d') : '' }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label>Valid Upto</label>
                                                            <input type="date" name="valid_upto" class="form-control" value="{{ $standard->valid_upto ? $standard->valid_upto->format('Y-m-d') : '' }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label>Uncertainty (%)</label>
                                                            <input type="number" step="0.001" name="expanded_uncertainty" class="form-control" value="{{ $standard->expanded_uncertainty }}">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6 form-group">
                                                            <label>Resolution</label>
                                                            <input type="text" name="resolution" class="form-control" value="{{ $standard->resolution }}">
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label>Traceability</label>
                                                            <input type="text" name="traceability" class="form-control" value="{{ $standard->traceability }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">
                                        <i class="fas fa-info-circle mr-1"></i> No LUX Standards found.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($standards->hasPages())
                    <div class="card-footer bg-white border-top d-flex justify-content-end">
                        {{ $standards->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Create Modal -->
    <div class="modal fade" id="createLuxStandardModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="{{ route('standards.lux.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-light">
                        <h5 class="modal-title font-weight-bold"><i class="fas fa-plus-circle text-primary mr-1"></i> Add New LUX Standard</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Standard Name *</label>
                                <input type="text" name="name" class="form-control" value="Digital Lux Meter" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">SR / ID No *</label>
                                <input type="text" name="sr_id_no" class="form-control" placeholder="e.g. 7190417/PCSL_ENV_15" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Make / Manufacturer</label>
                                <input type="text" name="manufacturer" class="form-control" value="FLUKE">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Model No</label>
                                <input type="text" name="model_no" class="form-control" value="941">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Serial No</label>
                                <input type="text" name="serial_no" class="form-control" placeholder="Serial Number">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Calibration Date</label>
                                <input type="date" name="calibration_date" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Valid Upto</label>
                                <input type="date" name="valid_upto" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Uncertainty (%)</label>
                                <input type="number" step="0.001" name="expanded_uncertainty" class="form-control" value="6.0">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Resolution</label>
                                <input type="text" name="resolution" class="form-control" value="0.01/0.1/1/10/100 lux">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Traceability</label>
                                <input type="text" name="traceability" class="form-control" value="G & B, Mumbai / NABL">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm font-weight-bold">Create Standard</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(function() {
                $('.toggle-status').on('change', function() {
                    const id = $(this).data('id');
                    $.ajax({
                        url: `/standards/lux/${id}/toggle-status`,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(resp) {
                            toastr.success(resp.message || 'Status updated');
                        },
                        error: function() {
                            toastr.error('Failed to update status');
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
