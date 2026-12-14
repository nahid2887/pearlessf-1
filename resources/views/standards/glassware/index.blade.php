{{-- resources/views/standards/glassware/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Glassware Measuring Cylinder Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title">
                        <i class="fas fa-flask text-teal mr-2" style="color: #0f766e;"></i> Glassware Standards &amp; Master Calibrators
                    </h1>
                    <div>
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#createGlasswareStandardModal">
                            <i class="fas fa-plus mr-1"></i> Add New Standard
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
                        <i class="fas fa-list text-primary mr-1"></i> Master Balances &amp; Volume Calibration Instruments (ISO 4787:2021)
                    </h3>
                    <form method="GET" action="{{ route('standards.glassware.index') }}" class="form-inline mt-2 mt-sm-0">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Search standard, SR ID..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('standards.glassware.index') }}" class="btn btn-secondary">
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
                                <th>Uncertainty</th>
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
                                        <div class="text-muted small">{{ $standard->equipment_name ?? 'Digital Weighing Balance' }} @if($standard->model_no) ({{ $standard->model_no }}) @endif</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border text-monospace font-weight-bold px-2 py-1">
                                            {{ $standard->sr_id_no }}
                                        </span>
                                    </td>
                                    <td>{{ $standard->range_min }} - {{ $standard->range_max }} {{ $standard->unit }}</td>
                                    <td>{{ $standard->resolution ?? '0.0001 g' }}</td>
                                    <td><span class="badge badge-info">± {{ $standard->expanded_uncertainty }} {{ $standard->unit }}</span></td>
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
                                                   id="status_{{ $standard->id }}"
                                                   data-id="{{ $standard->id }}"
                                                    {{ $standard->is_active ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="status_{{ $standard->id }}"></label>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-outline-primary btn-sm btn-edit-standard mr-1"
                                                data-id="{{ $standard->id }}"
                                                data-toggle="modal"
                                                data-target="#editGlasswareStandardModal"
                                                title="Edit Standard">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('standards.glassware.destroy', $standard->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this Glassware Standard?');">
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
                                    <td colspan="10" class="text-center py-5">
                                        <i class="fas fa-flask fa-3x mb-2 text-secondary d-block"></i>
                                        No Glassware Standards found. Click <strong>Add New Standard</strong> to create one.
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

    <!-- Modal: Create Standard -->
    <div class="modal fade" id="createGlasswareStandardModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form action="{{ route('standards.glassware.store') }}" method="POST">
                @csrf
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-teal text-white" style="background: #0f766e; color: #fff;">
                        <h5 class="modal-title"><i class="fas fa-plus-circle mr-1"></i> Add New Glassware Standard</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Standard Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="Digital Weighing Balance" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Equipment Name</label>
                                <input type="text" name="equipment_name" class="form-control" value="Digital Weighing Balance">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">SR / ID No <span class="text-danger">*</span></label>
                                <input type="text" name="sr_id_no" class="form-control" value="D482641044/PCSL_MS_02" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Model No</label>
                                <input type="text" name="model_no" class="form-control" value="--">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Manufacturer / Make</label>
                                <input type="text" name="manufacturer" class="form-control" value="Mettler Toledo / Transcal">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Range Min</label>
                                <input type="number" step="any" name="range_min" class="form-control" value="0.0">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Range Max</label>
                                <input type="number" step="any" name="range_max" class="form-control" value="6200.0">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Unit</label>
                                <input type="text" name="unit" class="form-control" value="g">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Resolution</label>
                                <input type="text" name="resolution" class="form-control" value="0.0001 g">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Expanded Uncertainty</label>
                                <input type="number" step="any" name="expanded_uncertainty" class="form-control" value="0.0003">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Calibration Date</label>
                                <input type="date" name="calibration_date" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Valid Upto</label>
                                <input type="date" name="valid_upto" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Traceability</label>
                                <input type="text" name="traceability" class="form-control" value="TranscalTechnologies LLP,Bengaluru">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Work Instruction / Standard</label>
                                <input type="text" name="ref_standard" class="form-control" value="ISO 4787:2021">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Save Standard</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Standard -->
    <div class="modal fade" id="editGlasswareStandardModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form id="editGlasswareStandardForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-teal text-white" style="background: #0f766e; color: #fff;">
                        <h5 class="modal-title"><i class="fas fa-edit mr-1"></i> Edit Glassware Standard</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Standard Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Equipment Name</label>
                                <input type="text" name="equipment_name" id="edit_equipment_name" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">SR / ID No <span class="text-danger">*</span></label>
                                <input type="text" name="sr_id_no" id="edit_sr_id_no" class="form-control" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Model No</label>
                                <input type="text" name="model_no" id="edit_model_no" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Manufacturer / Make</label>
                                <input type="text" name="manufacturer" id="edit_manufacturer" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Range Min</label>
                                <input type="number" step="any" name="range_min" id="edit_range_min" class="form-control">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Range Max</label>
                                <input type="number" step="any" name="range_max" id="edit_range_max" class="form-control">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Unit</label>
                                <input type="text" name="unit" id="edit_unit" class="form-control">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Resolution</label>
                                <input type="text" name="resolution" id="edit_resolution" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Expanded Uncertainty</label>
                                <input type="number" step="any" name="expanded_uncertainty" id="edit_expanded_uncertainty" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Calibration Date</label>
                                <input type="date" name="calibration_date" id="edit_calibration_date" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Valid Upto</label>
                                <input type="date" name="valid_upto" id="edit_valid_upto" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Traceability</label>
                                <input type="text" name="traceability" id="edit_traceability" class="form-control">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Work Instruction / Standard</label>
                                <input type="text" name="ref_standard" id="edit_ref_standard" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Update Standard</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.btn-edit-standard').on('click', function() {
            const id = $(this).data('id');
            const showUrl = "{{ route('standards.glassware.show', ':id') }}".replace(':id', id);

            $.get(showUrl, function(response) {
                if (response.success && response.data) {
                    const d = response.data;
                    $('#edit_name').val(d.name);
                    $('#edit_equipment_name').val(d.equipment_name);
                    $('#edit_sr_id_no').val(d.sr_id_no);
                    $('#edit_model_no').val(d.model_no);
                    $('#edit_manufacturer').val(d.manufacturer);
                    $('#edit_range_min').val(d.range_min);
                    $('#edit_range_max').val(d.range_max);
                    $('#edit_unit').val(d.unit);
                    $('#edit_resolution').val(d.resolution);
                    $('#edit_expanded_uncertainty').val(d.expanded_uncertainty);
                    $('#edit_calibration_date').val(d.calibration_date ? d.calibration_date.substring(0, 10) : '');
                    $('#edit_valid_upto').val(d.valid_upto ? d.valid_upto.substring(0, 10) : '');
                    $('#edit_traceability').val(d.traceability);
                    $('#edit_ref_standard').val(d.ref_standard);

                    const updateUrl = "{{ route('standards.glassware.update', ':id') }}".replace(':id', id);
                    $('#editGlasswareStandardForm').attr('action', updateUrl);
                }
            });
        });

        $('.toggle-status').on('change', function() {
            const id = $(this).data('id');
            const url = "{{ route('standards.glassware.toggle-status', ':id') }}".replace(':id', id);
            $.post(url, { _token: '{{ csrf_token() }}' }, function(res) {
                if (!res.success) alert('Failed to update status.');
            });
        });
    });
</script>
@endpush
