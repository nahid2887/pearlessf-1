{{-- resources/views/standards/angle/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Angle Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="card-title">
                        <i class="fas fa-drafting-compass"></i> Angle Standards
                    </h1>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createStandardModal">
                        <i class="fas fa-plus"></i> Add New Angle Standard
                    </button>
                </div>
                <div class="mt-2">
                    <a href="{{ route('standards.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to Standards
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">×</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">×</button>
                </div>
            @endif

            <div class="card card-primary card-outline">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped" id="angleStandardsTable">
                            <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Ref No.</th>
                                <th>Range</th>
                                <th>Name / Description</th>
                                <th>SR/ID No</th>
                                <th>Sl. No.</th>
                                <th>Valid Upto</th>
                                <th>Certificate No.</th>
                                <th>Uncertainty</th>
                                <th>Accuracy</th>
                                <th>Traceability</th>
                                <th>Status</th>
                                <th width="120px">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($angleStandards as $index => $standard)
                                <tr id="standard-row-{{ $standard->id }}">
                                    <td>{{ $angleStandards->firstItem() + $index }}</td>
                                    <td><span class="badge badge-secondary">{{ $standard->ref_no ?? '-' }}</span></td>
                                    <td><strong>{{ $standard->use_range }}</strong></td>
                                    <td>{{ $standard->name }}</td>
                                    <td>
                                        <a href="{{ route('standards.angle.sr-details', $standard->id) }}" class="btn btn-link btn-sm p-0 text-primary font-weight-bold" title="View Details / Components">
                                            <i class="fas fa-external-link-alt mr-1"></i>{{ $standard->sr_id_no }}
                                        </a>
                                    </td>
                                    <td>{{ $standard->serial_no ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $standard->valid_upto >= now() ? 'success' : 'danger' }}">
                                            {{ $standard->valid_upto->format('d-M-Y') }}
                                        </span>
                                    </td>
                                    <td>{{ $standard->certificate_no ?? '-' }}</td>
                                    <td>{{ $standard->unc ?? '-' }}</td>
                                    <td>{{ $standard->acc ?? '-' }}</td>
                                    <td>{{ $standard->traceability }}</td>
                                    <td>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox"
                                                   class="custom-control-input toggle-status"
                                                   id="status-{{ $standard->id }}"
                                                   data-id="{{ $standard->id }}"
                                                   data-url="{{ route('standards.angle.toggle-status', $standard->id) }}"
                                                {{ $standard->is_active ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="status-{{ $standard->id }}">
                                                <span class="badge badge-{{ $standard->is_active ? 'success' : 'danger' }}">
                                                    {{ $standard->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-info" onclick="viewStandard({{ $standard->id }})" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-warning" onclick="editStandard({{ $standard->id }})" title="Edit Standard">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $standard->id }}, '{{ addslashes($standard->sr_id_no) }}')" title="Delete Standard">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center py-4">
                                        <div class="alert alert-warning mb-0">
                                            <i class="fas fa-exclamation-triangle mr-1"></i> No angle standards found.
                                            <button type="button" class="btn btn-link p-0 align-baseline" data-toggle="modal" data-target="#createStandardModal">Click here</button> to add your first angle standard.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $angleStandards->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Create Standard Modal -->
    <div class="modal fade" id="createStandardModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle mr-1"></i> Add New Angle Standard
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="createStandardForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="create_ref_no">Ref No.</label>
                                    <input type="text" name="ref_no" id="create_ref_no" class="form-control" placeholder="e.g., 6, 9, 23">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="create_name">Name / Description *</label>
                                    <input type="text" name="name" id="create_name" class="form-control" placeholder="e.g., Digital Bevel Protractor / Angle Block Gauge" required>
                                    <small class="text-danger error-create-name"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_use_range">Range / Use Range *</label>
                                    <input type="text" name="use_range" id="create_use_range" class="form-control" placeholder="e.g., 0 - 360 ˚ or 3˚, 5˚, 90˚ or 0 - 90 ˚" required>
                                    <small class="text-danger error-create-use-range"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_sr_id_no">ID No. / SR No. *</label>
                                    <input type="text" name="sr_id_no" id="create_sr_id_no" class="form-control" placeholder="e.g., PCSL_DM_06" required>
                                    <small class="text-danger error-create-sr-id-no"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_serial_no">Sl. No. (Serial Number)</label>
                                    <input type="text" name="serial_no" id="create_serial_no" class="form-control" placeholder="e.g., 171965">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_certificate_no">Certificate No.</label>
                                    <input type="text" name="certificate_no" id="create_certificate_no" class="form-control" placeholder="e.g., M-221130-2-3">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_cal_date">Calibration Date</label>
                                    <input type="date" name="cal_date" id="create_cal_date" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_valid_upto">Due Date / Valid Upto *</label>
                                    <input type="date" name="valid_upto" id="create_valid_upto" class="form-control" required>
                                    <small class="text-danger error-create-valid-upto"></small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="create_unc">Uncertainty (Unc)</label>
                                    <input type="text" name="unc" id="create_unc" class="form-control" placeholder="e.g., 1.6 / 0.123 / 2.9">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="create_acc">Accuracy (Acc)</label>
                                    <input type="text" name="acc" id="create_acc" class="form-control" placeholder="e.g., 1 / 0.01">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="create_material">Material</label>
                                    <input type="text" name="material" id="create_material" class="form-control" value="Steel" placeholder="e.g., Steel, Carbide">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="create_traceability">Calibrated By / Traceability *</label>
                                    <input type="text" name="traceability" id="create_traceability" class="form-control" value="Transcal Technologies LLP" required>
                                    <small class="text-danger error-create-traceability"></small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="create_description">Description / Notes</label>
                                    <textarea name="description" id="create_description" class="form-control" rows="2" placeholder="Enter notes or additional specifications (optional)"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" name="is_active" id="create_is_active" class="custom-control-input" value="1" checked>
                                        <label class="custom-control-label" for="create_is_active">Active Standard</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="createSubmitBtn">
                            <i class="fas fa-save mr-1"></i> Save Angle Standard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Standard Modal -->
    <div class="modal fade" id="editStandardModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-edit mr-1"></i> Edit Angle Standard
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editStandardForm">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_ref_no">Ref No.</label>
                                    <input type="text" name="ref_no" id="edit_ref_no" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="edit_name">Name / Description *</label>
                                    <input type="text" name="name" id="edit_name" class="form-control" required>
                                    <small class="text-danger error-edit-name"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_use_range">Range / Use Range *</label>
                                    <input type="text" name="use_range" id="edit_use_range" class="form-control" required>
                                    <small class="text-danger error-edit-use-range"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_sr_id_no">ID No. / SR No. *</label>
                                    <input type="text" name="sr_id_no" id="edit_sr_id_no" class="form-control" required>
                                    <small class="text-danger error-edit-sr-id-no"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_serial_no">Sl. No. (Serial Number)</label>
                                    <input type="text" name="serial_no" id="edit_serial_no" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_certificate_no">Certificate No.</label>
                                    <input type="text" name="certificate_no" id="edit_certificate_no" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_cal_date">Calibration Date</label>
                                    <input type="date" name="cal_date" id="edit_cal_date" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_valid_upto">Due Date / Valid Upto *</label>
                                    <input type="date" name="valid_upto" id="edit_valid_upto" class="form-control" required>
                                    <small class="text-danger error-edit-valid-upto"></small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_unc">Uncertainty (Unc)</label>
                                    <input type="text" name="unc" id="edit_unc" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_acc">Accuracy (Acc)</label>
                                    <input type="text" name="acc" id="edit_acc" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_material">Material</label>
                                    <input type="text" name="material" id="edit_material" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="edit_traceability">Calibrated By / Traceability *</label>
                                    <input type="text" name="traceability" id="edit_traceability" class="form-control" required>
                                    <small class="text-danger error-edit-traceability"></small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="edit_description">Description / Notes</label>
                                    <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" name="is_active" id="edit_is_active" class="custom-control-input" value="1">
                                        <label class="custom-control-label" for="edit_is_active">Active Standard</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning" id="editSubmitBtn">
                            <i class="fas fa-save mr-1"></i> Update Angle Standard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Standard Modal -->
    <div class="modal fade" id="viewStandardModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-info-circle mr-1"></i> Angle Standard Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="viewStandardContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            // Create Standard
            $('#createStandardForm').on('submit', function(e) {
                e.preventDefault();

                const submitBtn = $('#createSubmitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    url: '{{ route("standards.angle.store") }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success!', response.message, 'success').then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $('.error-create-use-range').text(errors.use_range ? errors.use_range[0] : '');
                            $('.error-create-name').text(errors.name ? errors.name[0] : '');
                            $('.error-create-sr-id-no').text(errors.sr_id_no ? errors.sr_id_no[0] : '');
                            $('.error-create-valid-upto').text(errors.valid_upto ? errors.valid_upto[0] : '');
                            $('.error-create-traceability').text(errors.traceability ? errors.traceability[0] : '');
                            Swal.fire('Validation Error!', 'Please check the required fields.', 'warning');
                        } else {
                            Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong!', 'error');
                        }
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save Angle Standard');
                    }
                });
            });

            // Edit Standard - Load data
            window.editStandard = function(id) {
                $.ajax({
                    url: `/standards/angle/${id}`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            const data = response.data;
                            $('#edit_id').val(data.id);
                            $('#edit_ref_no').val(data.ref_no || '');
                            $('#edit_use_range').val(data.use_range);
                            $('#edit_name').val(data.name);
                            $('#edit_sr_id_no').val(data.sr_id_no);
                            $('#edit_serial_no').val(data.serial_no || '');
                            $('#edit_certificate_no').val(data.certificate_no || '');
                            $('#edit_cal_date').val(data.cal_date ? data.cal_date.substring(0, 10) : '');
                            $('#edit_valid_upto').val(data.valid_upto ? data.valid_upto.substring(0, 10) : '');
                            $('#edit_unc').val(data.unc || '');
                            $('#edit_acc').val(data.acc || '');
                            $('#edit_material').val(data.material || 'Steel');
                            $('#edit_traceability').val(data.traceability);
                            $('#edit_description').val(data.description || '');
                            $('#edit_is_active').prop('checked', data.is_active === 1 || data.is_active === true);
                            $('#editStandardModal').modal('show');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to load standard data!', 'error');
                    }
                });
            };

            // Update Standard
            $('#editStandardForm').on('submit', function(e) {
                e.preventDefault();

                const id = $('#edit_id').val();
                const submitBtn = $('#editSubmitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

                const formData = $(this).serialize();

                $.ajax({
                    url: `/standards/angle/${id}`,
                    type: 'POST',
                    data: formData + '&_method=PUT',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success!', response.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message || 'Something went wrong!', 'error');
                            submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Update Angle Standard');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $('.error-edit-use-range').text(errors.use_range ? errors.use_range[0] : '');
                            $('.error-edit-name').text(errors.name ? errors.name[0] : '');
                            $('.error-edit-sr-id-no').text(errors.sr_id_no ? errors.sr_id_no[0] : '');
                            $('.error-edit-valid-upto').text(errors.valid_upto ? errors.valid_upto[0] : '');
                            $('.error-edit-traceability').text(errors.traceability ? errors.traceability[0] : '');
                            Swal.fire('Validation Error!', 'Please check your input.', 'warning');
                        } else {
                            Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong!', 'error');
                        }
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Update Angle Standard');
                    }
                });
            });

            // View Standard
            window.viewStandard = function(id) {
                $('#viewStandardModal').modal('show');
                $('#viewStandardContent').html(`
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                `);

                $.ajax({
                    url: `/standards/angle/${id}`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            const data = response.data;
                            $('#viewStandardContent').html(`
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-striped">
                                            <tr>
                                                <th width="35%">Ref No.</th>
                                                <td>${data.ref_no || '-'}</td>
                                            </tr>
                                            <tr>
                                                <th>Range / Use Range</th>
                                                <td><span class="badge badge-info">${data.use_range}</span></td>
                                            </tr>
                                            <tr>
                                                <th>Name / Description</th>
                                                <td><strong>${data.name}</strong></td>
                                            </tr>
                                            <tr>
                                                <th>ID No. / SR No.</th>
                                                <td><code>${data.sr_id_no}</code></td>
                                            </tr>
                                            <tr>
                                                <th>Serial Number (Sl. No.)</th>
                                                <td>${data.serial_no || '-'}</td>
                                            </tr>
                                            <tr>
                                                <th>Certificate Number</th>
                                                <td>${data.certificate_no || '-'}</td>
                                            </tr>
                                            <tr>
                                                <th>Calibration Date</th>
                                                <td>${data.cal_date ? new Date(data.cal_date).toLocaleDateString() : '-'}</td>
                                            </tr>
                                            <tr>
                                                <th>Valid Upto (Due Date)</th>
                                                <td><span class="badge badge-${new Date(data.valid_upto) >= new Date() ? 'success' : 'danger'}">${new Date(data.valid_upto).toLocaleDateString()}</span></td>
                                            </tr>
                                            <tr>
                                                <th>Uncertainty (Unc)</th>
                                                <td>${data.unc || '-'}</td>
                                            </tr>
                                            <tr>
                                                <th>Accuracy (Acc)</th>
                                                <td>${data.acc || '-'}</td>
                                            </tr>
                                            <tr>
                                                <th>Material</th>
                                                <td>${data.material || '-'}</td>
                                            </tr>
                                            <tr>
                                                <th>Calibrated By / Traceability</th>
                                                <td>${data.traceability}</td>
                                            </tr>
                                            <tr>
                                                <th>Status</th>
                                                <td><span class="badge badge-${data.is_active ? 'success' : 'danger'}">${data.is_active ? 'Active' : 'Inactive'}</span></td>
                                            </tr>
                                            <tr>
                                                <th>Description / Notes</th>
                                                <td>${data.description || 'N/A'}</td>
                                            </tr>
                                        </table>
                                        <div class="text-right mt-3">
                                            <a href="/standards/angle/${data.id}/sr-details" class="btn btn-primary">
                                                <i class="fas fa-list-ol mr-1"></i> View Angle Blocks & Components (${data.angle_details ? data.angle_details.length : 0})
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            `);
                        }
                    },
                    error: function() {
                        $('#viewStandardContent').html(`
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> Failed to load standard details!
                            </div>
                        `);
                    }
                });
            };

            // Toggle Status Switch
            $(document).on('change', '.toggle-status', function() {
                const checkbox = $(this);
                const id = checkbox.data('id');
                const url = checkbox.data('url');
                const label = $(`label[for="status-${id}"]`);

                checkbox.prop('disabled', true);

                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            label.html(`
                                <span class="badge badge-${response.is_active ? 'success' : 'danger'}">
                                    ${response.is_active ? 'Active' : 'Inactive'}
                                </span>
                            `);
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: response.message,
                                showConfirmButton: false,
                                timer: 3000
                            });
                        }
                    },
                    error: function() {
                        checkbox.prop('checked', !checkbox.prop('checked'));
                        Swal.fire('Error!', 'Failed to update status!', 'error');
                    },
                    complete: function() {
                        checkbox.prop('disabled', false);
                    }
                });
            });

            // Delete Standard
            window.confirmDelete = function(id, name) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `Do you want to delete Angle Standard "${name}" and all its components? This action cannot be undone!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/standards/angle/${id}`,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Deleted!', response.message, 'success').then(() => {
                                        $(`#standard-row-${id}`).fadeOut(400, function() {
                                            $(this).remove();
                                        });
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire('Error!', xhr.responseJSON?.message || 'Failed to delete standard!', 'error');
                            }
                        });
                    }
                });
            };
        });
    </script>
@endsection
