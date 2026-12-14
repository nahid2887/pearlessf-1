{{-- resources/views/standards/tachometer/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Tachometer Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title">
                        <i class="fas fa-tachometer-alt text-info mr-2"></i> Tachometer Standards &amp; Calibrators
                    </h1>
                    <div>
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#createTachometerStandardModal">
                            <i class="fas fa-plus mr-1"></i> Add New Tachometer Standard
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
                        <i class="fas fa-list text-primary mr-1"></i> Master Calibrators &amp; Speed Uncertainty Budget Data
                    </h3>
                    <form method="GET" action="{{ route('standards.tachometer.index') }}" class="form-inline mt-2 mt-sm-0">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Search standard, SR ID..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('standards.tachometer.index') }}" class="btn btn-secondary">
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
                                <th>Uncertainty (rpm)</th>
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
                                        <div class="text-muted small">{{ $standard->equipment_name ?? 'Digital Tachometer' }} @if($standard->model_no) ({{ $standard->model_no }}) @endif</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border text-monospace font-weight-bold px-2 py-1">
                                            {{ $standard->sr_id_no }}
                                        </span>
                                    </td>
                                    <td>{{ $standard->range_min }} - {{ $standard->range_max }} {{ $standard->unit }}</td>
                                    <td>{{ $standard->resolution ?? '0.1 rpm' }}</td>
                                    <td><span class="badge badge-info">± {{ $standard->expanded_uncertainty }} rpm</span></td>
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
                                                   id="statusSwitch{{ $standard->id }}"
                                                   data-id="{{ $standard->id }}"
                                                    {{ $standard->is_active ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="statusSwitch{{ $standard->id }}"></label>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-outline-info btn-xs mr-1 edit-standard-btn"
                                                data-toggle="modal"
                                                data-target="#editTachometerStandardModal"
                                                data-id="{{ $standard->id }}"
                                                data-name="{{ $standard->name }}"
                                                data-equipment-name="{{ $standard->equipment_name }}"
                                                data-type="{{ $standard->type }}"
                                                data-sr-id-no="{{ $standard->sr_id_no }}"
                                                data-model-no="{{ $standard->model_no }}"
                                                data-serial-no="{{ $standard->serial_no }}"
                                                data-manufacturer="{{ $standard->manufacturer }}"
                                                data-calibration-date="{{ $standard->calibration_date ? $standard->calibration_date->format('Y-m-d') : '' }}"
                                                data-valid-upto="{{ $standard->valid_upto ? $standard->valid_upto->format('Y-m-d') : '' }}"
                                                data-range-min="{{ $standard->range_min }}"
                                                data-range-max="{{ $standard->range_max }}"
                                                data-unit="{{ $standard->unit }}"
                                                data-resolution="{{ $standard->resolution }}"
                                                data-accuracy="{{ $standard->accuracy }}"
                                                data-expanded-uncertainty="{{ $standard->expanded_uncertainty }}"
                                                data-traceability="{{ $standard->traceability }}"
                                                data-cal-procedure="{{ $standard->cal_procedure }}"
                                                data-ref-standard="{{ $standard->ref_standard }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('standards.tachometer.destroy', $standard->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this Tachometer Standard?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-xs">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">
                                        <i class="fas fa-tachometer-alt fa-3x mb-2 text-secondary d-block"></i>
                                        No Tachometer Standards found. Click <strong>Add New Tachometer Standard</strong> to create one.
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
    <div class="modal fade" id="createTachometerStandardModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form action="{{ route('standards.tachometer.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-plus-circle mr-1"></i> Add New Tachometer Standard</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="required font-weight-bold">Standard / Master Name</label>
                                <input type="text" name="name" class="form-control" value="Digital Tachometer" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Equipment Description</label>
                                <input type="text" name="equipment_name" class="form-control" value="Digital Tachometer">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="required font-weight-bold">SR. No. / ID No.</label>
                                <input type="text" name="sr_id_no" class="form-control" value="21118263 / PCSL_ET_35" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Model No.</label>
                                <input type="text" name="model_no" class="form-control" value="DT-8850">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Manufacturer / Make</label>
                                <input type="text" name="manufacturer" class="form-control" value="CEM">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Range Min (rpm)</label>
                                <input type="number" step="any" name="range_min" class="form-control" value="5.0">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Range Max (rpm)</label>
                                <input type="number" step="any" name="range_max" class="form-control" value="99999.0">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Unit</label>
                                <input type="text" name="unit" class="form-control" value="rpm">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Resolution</label>
                                <input type="text" name="resolution" class="form-control" value="0.1 rpm upto 999.9 rpm then 1 rpm">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Master Accuracy (rpm)</label>
                                <input type="number" step="any" name="accuracy" class="form-control" value="0.05">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Master Uncertainty (rpm)</label>
                                <input type="number" step="any" name="expanded_uncertainty" class="form-control" value="0.52">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Calibration Date</label>
                                <input type="date" name="calibration_date" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Valid Upto</label>
                                <input type="date" name="valid_upto" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Traceability</label>
                                <input type="text" name="traceability" class="form-control" value="Transcal Technologies LLP">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Procedure No</label>
                                <input type="text" name="cal_procedure" class="form-control" value="SP-01">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Ref Standard</label>
                                <input type="text" name="ref_standard" class="form-control" value="IS:12508 :1988">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Save Tachometer Standard</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editTachometerStandardModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form id="editStandardForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title"><i class="fas fa-edit mr-1"></i> Edit Tachometer Standard</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="required font-weight-bold">Standard / Master Name</label>
                                <input type="text" name="name" id="edit_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Equipment Description</label>
                                <input type="text" name="equipment_name" id="edit_equipment_name" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="required font-weight-bold">SR. No. / ID No.</label>
                                <input type="text" name="sr_id_no" id="edit_sr_id_no" class="form-control" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Model No.</label>
                                <input type="text" name="model_no" id="edit_model_no" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Manufacturer / Make</label>
                                <input type="text" name="manufacturer" id="edit_manufacturer" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Range Min (rpm)</label>
                                <input type="number" step="any" name="range_min" id="edit_range_min" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Range Max (rpm)</label>
                                <input type="number" step="any" name="range_max" id="edit_range_max" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Unit</label>
                                <input type="text" name="unit" id="edit_unit" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Resolution</label>
                                <input type="text" name="resolution" id="edit_resolution" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Master Accuracy (rpm)</label>
                                <input type="number" step="any" name="accuracy" id="edit_accuracy" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Master Uncertainty (rpm)</label>
                                <input type="number" step="any" name="expanded_uncertainty" id="edit_expanded_uncertainty" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Calibration Date</label>
                                <input type="date" name="calibration_date" id="edit_calibration_date" class="form-control">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Valid Upto</label>
                                <input type="date" name="valid_upto" id="edit_valid_upto" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Traceability</label>
                                <input type="text" name="traceability" id="edit_traceability" class="form-control">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Procedure No</label>
                                <input type="text" name="cal_procedure" id="edit_cal_procedure" class="form-control">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="font-weight-bold">Ref Standard</label>
                                <input type="text" name="ref_standard" id="edit_ref_standard" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-info font-weight-bold"><i class="fas fa-check mr-1"></i> Update Standard</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.edit-standard-btn').on('click', function() {
            const btn = $(this);
            const id = btn.data('id');
            const url = "{{ route('standards.tachometer.update', ':id') }}".replace(':id', id);

            $('#editStandardForm').attr('action', url);
            $('#edit_name').val(btn.data('name'));
            $('#edit_equipment_name').val(btn.data('equipment-name'));
            $('#edit_sr_id_no').val(btn.data('sr-id-no'));
            $('#edit_model_no').val(btn.data('model-no'));
            $('#edit_manufacturer').val(btn.data('manufacturer'));
            $('#edit_range_min').val(btn.data('range-min'));
            $('#edit_range_max').val(btn.data('range-max'));
            $('#edit_unit').val(btn.data('unit'));
            $('#edit_resolution').val(btn.data('resolution'));
            $('#edit_accuracy').val(btn.data('accuracy'));
            $('#edit_expanded_uncertainty').val(btn.data('expanded-uncertainty'));
            $('#edit_calibration_date').val(btn.data('calibration-date'));
            $('#edit_valid_upto').val(btn.data('valid-upto'));
            $('#edit_traceability').val(btn.data('traceability'));
            $('#edit_cal_procedure').val(btn.data('cal-procedure'));
            $('#edit_ref_standard').val(btn.data('ref-standard'));
        });

        $('.toggle-status').on('change', function() {
            const id = $(this).data('id');
            const url = "{{ route('standards.tachometer.toggle-status', ':id') }}".replace(':id', id);

            $.post(url, { _token: '{{ csrf_token() }}' }, function(res) {
                if (res.success) {
                    toastr.success(res.message || 'Status updated.');
                }
            });
        });
    });
</script>
@endpush
