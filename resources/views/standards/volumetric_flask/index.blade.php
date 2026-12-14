@extends('admin.admin_dashboard')

@section('title', 'Volumetric Flask Standards Management')

@section('admin')
<div class="container-fluid px-4 py-3">
    <!-- TOP HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-balance-scale text-primary mr-2"></i> Volumetric Flask Standards Management
            </h4>
            <div class="text-muted small">Manage master calibration equipment, analytical balances, and temperature sensors for Volumetric Flask calibration.</div>
        </div>
        <div>
            <button type="button" class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#addStandardModal">
                <i class="fas fa-plus mr-1"></i> Add New Master Standard
            </button>
            <a href="{{ route('volumetric_flask.index') }}" class="btn btn-outline-secondary btn-sm shadow-sm ml-2">
                <i class="fas fa-arrow-left mr-1"></i> Back to Certificate
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- STANDARDS TABLE CARD -->
    <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
        <div class="card-header bg-gradient-primary text-white py-3 px-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);">
            <h6 class="mb-0 font-weight-bold"><i class="fas fa-list mr-2"></i> Active Master Standards Database</h6>
            <span class="badge badge-light text-primary font-weight-bold">{{ $standards->count() }} Records</span>
        </div>
        <div class="card-body p-0 bg-white">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="thead-light">
                        <tr style="font-size: 13px;">
                            <th style="width: 5%;">#</th>
                            <th style="width: 25%;">Master Standard Name</th>
                            <th style="width: 18%;">Sr. No. / ID No.</th>
                            <th style="width: 12%;">Valid Upto</th>
                            <th style="width: 20%;">Traceability</th>
                            <th style="width: 10%;">Status</th>
                            <th style="width: 10%; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($standards as $idx => $std)
                            <tr>
                                <td class="font-weight-bold">{{ $idx + 1 }}</td>
                                <td>
                                    <strong>{{ $std->name }}</strong>
                                    @if($std->range)
                                        <div class="small text-muted">Range: {{ $std->range }} | Res: {{ $std->resolution ?? '--' }}</div>
                                    @endif
                                </td>
                                <td class="font-monospace font-weight-bold text-primary">{{ $std->sr_id_no }}</td>
                                <td>
                                    @if($std->valid_upto)
                                        <span class="badge badge-{{ $std->valid_upto->isPast() ? 'danger' : 'success' }} px-2 py-1">
                                            {{ $std->valid_upto->format('d-M-Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted">--</span>
                                    @endif
                                </td>
                                <td>{{ $std->traceability ?? 'Transcal Technologies LLP' }}</td>
                                <td>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input btn-toggle-status" id="toggle_{{ $std->id }}" data-id="{{ $std->id }}" {{ $std->is_active ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="toggle_{{ $std->id }}"></label>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-info btn-sm btn-edit-std" data-id="{{ $std->id }}" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('standards.volumetric_flask.destroy', $std->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete standard permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No standards found. Add master instruments to begin.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ADD STANDARD MODAL -->
<div class="modal fade" id="addStandardModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <form action="{{ route('standards.volumetric_flask.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-gradient-primary text-white py-3 px-4" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);">
                    <h6 class="modal-title font-weight-bold"><i class="fas fa-plus mr-2"></i> Add Volumetric Flask Master Standard</h6>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Master Calibrator Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Digital Weighing Balance" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Sr. No. / ID No.</label>
                        <input type="text" name="sr_id_no" class="form-control font-monospace" placeholder="e.g. D482641044/PCSL_MS-02" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark">Valid Upto Date</label>
                            <input type="date" name="valid_upto" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark">Measurement Range</label>
                            <input type="text" name="range" class="form-control" placeholder="e.g. 1020 g">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark">Resolution</label>
                            <input type="text" name="resolution" class="form-control" placeholder="e.g. 0.001 g">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark">Uncertainty</label>
                            <input type="text" name="uncertainty" class="form-control" placeholder="e.g. 0.001 g">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Traceability</label>
                        <input type="text" name="traceability" class="form-control" placeholder="e.g. Transcal Technologies LLP" value="Transcal Technologies LLP">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">Save Master Standard</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.btn-toggle-status').on('change', function() {
            const id = $(this).data('id');
            $.ajax({
                url: `/standards/volumetric_flask/${id}/toggle-status`,
                method: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function(res) {
                    if (res.success) {
                        // status updated
                    }
                }
            });
        });
    });
</script>
@endpush
