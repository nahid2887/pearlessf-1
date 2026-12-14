{{-- resources/views/standards/balance/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Balance Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="card-title">
                        <i class="fas fa-balance-scale"></i> Balance Standards
                    </h1>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createStandardModal">
                        <i class="fas fa-plus"></i> Add New Balance Standard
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

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="balanceStandardsTable">
                            <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Use Range</th>
                                <th>Name</th>
                                <th>SR/ID No</th>
                                <th>Valid Upto</th>
                                <th>Traceability</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($balanceStandards as $index => $standard)
                                <tr id="standard-row-{{ $standard->id }}">
                                    <td>{{ $balanceStandards->firstItem() + $index }}</td>
                                    <td>{{ $standard->use_range }}</td>
                                    <td>{{ $standard->name }}</td>
                                    <td>
                                        <a href="{{ route('standards.balance.sr-details', $standard->id) }}" class="btn btn-link btn-sm p-0 view-sr-details">
                                            <strong>{{ $standard->sr_id_no }}</strong>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $standard->valid_upto >= now() ? 'success' : 'danger' }}">
                                            {{ $standard->valid_upto->format('d-M-Y') }}
                                        </span>
                                    </td>
                                    <td>{{ $standard->traceability }}</td>
                                    <td>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox"
                                                   class="custom-control-input toggle-status"
                                                   id="status-{{ $standard->id }}"
                                                   data-id="{{ $standard->id }}"
                                                   data-url="{{ route('standards.balance.toggle-status', $standard->id) }}"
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
                                            <button type="button" class="btn btn-info" onclick="viewStandard({{ $standard->id }})" title="View">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-warning" onclick="editStandard({{ $standard->id }})" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $standard->id }}, '{{ addslashes($standard->sr_id_no) }}')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="alert alert-warning mb-0">
                                            <i class="fas fa-exclamation-triangle"></i> No balance standards found.
                                            <button type="button" class="btn btn-link" data-toggle="modal" data-target="#createStandardModal">Click here</button> to add your first balance standard.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $balanceStandards->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Create Standard Modal -->
    <div class="modal fade" id="createStandardModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle"></i> Add New Balance Standard
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">×</button>
                </div>
                <form id="createStandardForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_use_range">Use Range *</label>
                                    <input type="text" name="use_range" id="create_use_range" class="form-control" placeholder="e.g., 1mg-200g" required>
                                    <small class="text-danger error-create-use-range"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_name">Name *</label>
                                    <input type="text" name="name" id="create_name" class="form-control" placeholder="e.g., Weights Set (E1)" required>
                                    <small class="text-danger error-create-name"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_sr_id_no">SR/ID No *</label>
                                    <input type="text" name="sr_id_no" id="create_sr_id_no" class="form-control" placeholder="e.g., 6667/PCSL_MS_05" required>
                                    <small class="text-danger error-create-sr-id-no"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_valid_upto">Valid Upto *</label>
                                    <input type="date" name="valid_upto" id="create_valid_upto" class="form-control" required>
                                    <small class="text-danger error-create-valid-upto"></small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="create_traceability">Traceability *</label>
                                    <input type="text" name="traceability" id="create_traceability" class="form-control" value="TransCal Technologies LLP" required>
                                    <small class="text-danger error-create-traceability"></small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="create_description">Description</label>
                                    <textarea name="description" id="create_description" class="form-control" rows="3" placeholder="Enter description (optional)"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox mt-4 pt-2">
                                        <input type="checkbox" name="is_active" id="create_is_active" class="custom-control-input" value="1" checked>
                                        <label class="custom-control-label" for="create_is_active">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="createSubmitBtn">
                            <i class="fas fa-save"></i> Save Standard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Standard Modal -->
    <div class="modal fade" id="editStandardModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-edit"></i> Edit Balance Standard
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">×</button>
                </div>
                <form id="editStandardForm">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_use_range">Use Range *</label>
                                    <input type="text" name="use_range" id="edit_use_range" class="form-control" required>
                                    <small class="text-danger error-edit-use-range"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_name">Name *</label>
                                    <input type="text" name="name" id="edit_name" class="form-control" required>
                                    <small class="text-danger error-edit-name"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_sr_id_no">SR/ID No *</label>
                                    <input type="text" name="sr_id_no" id="edit_sr_id_no" class="form-control" required>
                                    <small class="text-danger error-edit-sr-id-no"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_valid_upto">Valid Upto *</label>
                                    <input type="date" name="valid_upto" id="edit_valid_upto" class="form-control" required>
                                    <small class="text-danger error-edit-valid-upto"></small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="edit_traceability">Traceability *</label>
                                    <input type="text" name="traceability" id="edit_traceability" class="form-control" required>
                                    <small class="text-danger error-edit-traceability"></small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="edit_description">Description</label>
                                    <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox mt-4 pt-2">
                                        <input type="checkbox" name="is_active" id="edit_is_active" class="custom-control-input" value="1">
                                        <label class="custom-control-label" for="edit_is_active">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning" id="editSubmitBtn">
                            <i class="fas fa-save"></i> Update Standard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Standard Modal -->
    <div class="modal fade" id="viewStandardModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-info-circle"></i> Balance Standard Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">×</button>
                </div>
                <div class="modal-body" id="viewStandardContent">
                    <div class="text-center">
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
                    url: '{{ route("standards.balance.store") }}',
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
                        } else {
                            Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong!', 'error');
                        }
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Standard');
                    }
                });
            });

            // Edit Standard - Load data
            window.editStandard = function(id) {
                $.ajax({
                    url: `/standards/balance/${id}`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            const data = response.data;
                            $('#edit_id').val(data.id);
                            $('#edit_use_range').val(data.use_range);
                            $('#edit_name').val(data.name);
                            $('#edit_sr_id_no').val(data.sr_id_no);
                            $('#edit_valid_upto').val(data.valid_upto);
                            $('#edit_traceability').val(data.traceability);
                            $('#edit_description').val(data.description || '');
                            $('#edit_is_active').prop('checked', data.is_active === 1);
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
                    url: `/standards/balance/${id}`,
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
                            submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Update Standard');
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
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Update Standard');
                    }
                });
            });

            // View Standard
            window.viewStandard = function(id) {
                $('#viewStandardModal').modal('show');
                $('#viewStandardContent').html(`
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                `);

                $.ajax({
                    url: `/standards/balance/${id}`,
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
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="30%">Use Range</th>
                                                <td>${data.use_range}</td>
                                            </tr>
                                            <tr>
                                                <th>Name</th>
                                                <td>${data.name}</td>
                                            </tr>
                                            <tr>
                                                <th>SR/ID No</th>
                                                <td><strong>${data.sr_id_no}</strong></td>
                                            </tr>
                                            <td>
                                                <th>Valid Upto</th>
                                                <td>${new Date(data.valid_upto).toLocaleDateString('en-GB', {day:'2-digit', month:'short', year:'numeric'})}</td>
                                            </tr>
                                            <tr>
                                                <th>Traceability</th>
                                                <td>${data.traceability}</td>
                                            </tr>
                                            <tr>
                                                <th>Description</th>
                                                <td>${data.description || 'No description provided'}</td>
                                            </tr>
                                            <tr>
                                                <th>Status</th>
                                                <td>
                                                    <span class="badge badge-${data.is_active ? 'success' : 'danger'}">
                                                        ${data.is_active ? 'Active' : 'Inactive'}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Created By</th>
                                                <td>${data.creator ? data.creator.name : 'N/A'}</td>
                                            </td>
                                            <tr>
                                                <th>Created At</th>
                                                <td>${new Date(data.created_at).toLocaleString()}</td>
                                            </tr>
                                            <tr>
                                                <th>Last Updated</th>
                                                <td>${new Date(data.updated_at).toLocaleString()}</td>
                                            </tr>
                                        </table>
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

            // Toggle Status
            $('.toggle-status').on('change', function() {
                const id = $(this).data('id');
                const url = $(this).data('url');
                const isChecked = $(this).is(':checked');

                Swal.fire({
                    title: 'Are you sure?',
                    text: `Do you want to ${isChecked ? 'activate' : 'deactivate'} this balance standard?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, change it!'
                }).then((result) => {
                    if (!result.isConfirmed) {
                        $(this).prop('checked', !isChecked);
                        return;
                    }

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                const badge = $(`#status-${id}`).closest('td').find('.badge');
                                if (response.is_active) {
                                    badge.removeClass('badge-danger').addClass('badge-success').text('Active');
                                } else {
                                    badge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                                }
                                Swal.fire('Success!', response.message, 'success');
                            }
                        },
                        error: function() {
                            $(this).prop('checked', !isChecked);
                            Swal.fire('Error!', 'Failed to update status!', 'error');
                        }
                    });
                });
            });

            // Delete Standard
            window.confirmDelete = function(id, srIdNo) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `Delete balance standard "${srIdNo}"? This action cannot be undone!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/standards/balance/${id}`,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Deleted!', response.message, 'success').then(() => {
                                        location.reload();
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire('Error!', 'Failed to delete balance standard!', 'error');
                            }
                        });
                    }
                });
            };
        });

        // Reset form when modals are closed
        $('#createStandardModal').on('hidden.bs.modal', function() {
            $('#createStandardForm')[0].reset();
            $('.error-create-use-range, .error-create-name, .error-create-sr-id-no, .error-create-valid-upto, .error-create-traceability').text('');
            $('#create_traceability').val('TransCal Technologies LLP');
            $('#create_is_active').prop('checked', true);
        });

        $('#editStandardModal').on('hidden.bs.modal', function() {
            $('#editStandardForm')[0].reset();
            $('.error-edit-use-range, .error-edit-name, .error-edit-sr-id-no, .error-edit-valid-upto, .error-edit-traceability').text('');
        });
    </script>

    <style>
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        .table td {
            vertical-align: middle;
        }
        .modal-lg {
            max-width: 800px;
        }
        .modal-xl {
            max-width: 95%;
        }
        .btn-group-sm .btn {
            margin: 0 2px;
        }
        .view-sr-details {
            text-decoration: none;
            font-weight: 600;
            padding: 0 !important;
        }
        .view-sr-details:hover {
            text-decoration: underline;
        }
    </style>
@endsection
