{{-- resources/views/standards/dead_weight_200g/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Dead Weight 200g Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header bg-white border-bottom-0 shadow-sm rounded mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1 class="card-title text-dark font-weight-bold mb-1" style="font-size: 1.6rem;">
                            <i class="fas fa-weight-hanging text-primary mr-2"></i> Dead Weight 200g Standard
                        </h1>
                        <p class="text-muted mb-0 small">
                            Calibration and verification standards for Dead Weights & Reference Weight Sets (1mg - 200g, E1, E2, F1, F2, M1, M3 Classes)
                        </p>
                    </div>
                    <div class="mt-2 mt-md-0">
                        <button type="button" class="btn btn-primary shadow-sm" data-toggle="modal" data-target="#createStandardModal">
                            <i class="fas fa-plus-circle mr-1"></i> Add New Dead Weight Standard
                        </button>
                        <a href="{{ route('standards.index') }}" class="btn btn-secondary shadow-sm ml-2">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Standards
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Overview Cards -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info shadow-sm" style="border-radius: 10px;">
                        <div class="inner">
                            <h3>{{ $totalStandards }}</h3>
                            <p class="font-weight-bold">Total Standards</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-weight-hanging"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success shadow-sm" style="border-radius: 10px;">
                        <div class="inner">
                            <h3>{{ $activeStandards }}</h3>
                            <p class="font-weight-bold">Active Standards</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger shadow-sm" style="border-radius: 10px;">
                        <div class="inner">
                            <h3>{{ $expiredStandards }}</h3>
                            <p class="font-weight-bold">Expired Standards</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-purple shadow-sm" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: #fff; border-radius: 10px;">
                        <div class="inner">
                            <h3>{{ $totalWeightDetails }}</h3>
                            <p class="font-weight-bold">Weight Detail Points (Std Tab)</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-list-ol"></i>
                        </div>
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
                    <button type="button" class="close" data-dismiss="alert">×</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">×</button>
                </div>
            @endif

            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-header bg-white py-3 border-bottom">
                    <form method="GET" action="{{ route('standards.dead-weight-200g.index') }}" class="row align-items-center">
                        <div class="col-md-5 mb-2 mb-md-0">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search by name, SR/ID, class, range..." value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2 mb-md-0">
                            <select name="class_filter" class="form-control" onchange="this.form.submit()">
                                <option value="">-- All Classes --</option>
                                <option value="E1" {{ request('class_filter') == 'E1' ? 'selected' : '' }}>Class E1</option>
                                <option value="E2" {{ request('class_filter') == 'E2' ? 'selected' : '' }}>Class E2</option>
                                <option value="F1" {{ request('class_filter') == 'F1' ? 'selected' : '' }}>Class F1</option>
                                <option value="F2" {{ request('class_filter') == 'F2' ? 'selected' : '' }}>Class F2</option>
                                <option value="M1" {{ request('class_filter') == 'M1' ? 'selected' : '' }}>Class M1</option>
                                <option value="M3" {{ request('class_filter') == 'M3' ? 'selected' : '' }}>Class M3</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2 mb-md-0">
                            <select name="status" class="form-control" onchange="this.form.submit()">
                                <option value="">-- Status --</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active Only</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                            </select>
                        </div>
                        <div class="col-md-2 text-md-right">
                            @if(request()->hasAny(['search', 'class_filter', 'status']))
                                <a href="{{ route('standards.dead-weight-200g.index') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-undo mr-1"></i> Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0" id="deadWeightStandardsTable">
                            <thead class="thead-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Use Range</th>
                                <th>Name</th>
                                <th>SR/ID No</th>
                                <th style="width: 90px;">Class</th>
                                <th>Valid Upto</th>
                                <th>Traceability</th>
                                <th style="width: 100px;">Details</th>
                                <th style="width: 110px;">Status</th>
                                <th style="width: 130px;">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($deadWeightStandards as $index => $standard)
                                <tr id="standard-row-{{ $standard->id }}">
                                    <td>{{ $deadWeightStandards->firstItem() + $index }}</td>
                                    <td><strong>{{ $standard->use_range }}</strong></td>
                                    <td>
                                        <span>{{ $standard->name }}</span>
                                        @if($standard->description)
                                            <div class="text-muted small">{{ Str::limit($standard->description, 40) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('standards.dead-weight-200g.sr-details', $standard->id) }}" class="text-primary font-weight-bold" title="Click to view weight details">
                                            {{ $standard->sr_id_no }}
                                            <i class="fas fa-external-link-alt ml-1 small text-muted"></i>
                                        </a>
                                    </td>
                                    <td>
                                        @if($standard->class)
                                            <span class="badge badge-primary px-2 py-1 font-weight-normal">{{ $standard->class }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $isExpired = $standard->valid_upto < now();
                                        @endphp
                                        <span class="badge badge-{{ $isExpired ? 'danger' : 'success' }} px-2 py-1">
                                            {{ $standard->valid_upto->format('d-M-Y') }}
                                        </span>
                                        @if($isExpired)
                                            <span class="badge badge-danger text-uppercase ml-1" style="font-size: 0.65rem;">Expired</span>
                                        @endif
                                    </td>
                                    <td><small class="text-secondary">{{ $standard->traceability }}</small></td>
                                    <td class="text-center">
                                        <a href="{{ route('standards.dead-weight-200g.sr-details', $standard->id) }}" class="btn btn-sm btn-outline-info font-weight-bold">
                                            <i class="fas fa-list-ol mr-1"></i> {{ $standard->weight_details_count }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox"
                                                   class="custom-control-input toggle-status"
                                                   id="status-{{ $standard->id }}"
                                                   data-id="{{ $standard->id }}"
                                                   data-url="{{ route('standards.dead-weight-200g.toggle-status', $standard->id) }}"
                                                {{ $standard->is_active ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="status-{{ $standard->id }}">
                                                <span class="badge badge-{{ $standard->is_active ? 'success' : 'secondary' }}" id="status-badge-{{ $standard->id }}">
                                                    {{ $standard->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('standards.dead-weight-200g.sr-details', $standard->id) }}" class="btn btn-secondary" title="Manage Weights">
                                                <i class="fas fa-sliders-h"></i>
                                            </a>
                                            <button type="button" class="btn btn-info" onclick="viewStandard({{ $standard->id }})" title="Quick View">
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
                                    <td colspan="10" class="text-center py-4">
                                        <div class="alert alert-warning mb-0 d-inline-block">
                                            <i class="fas fa-exclamation-triangle mr-1"></i> No Dead Weight standards found.
                                            <button type="button" class="btn btn-link p-0 ml-1 font-weight-bold" data-toggle="modal" data-target="#createStandardModal">Click here</button> to add one.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($deadWeightStandards->hasPages())
                        <div class="p-3 border-top">
                            {{ $deadWeightStandards->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Create Dead Weight Standard Modal -->
    <div class="modal fade" id="createStandardModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content shadow border-0" style="border-radius: 12px;">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold" id="createModalLabel">
                        <i class="fas fa-plus-circle mr-1"></i> Add New Dead Weight Standard
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="createStandardForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_use_range" class="font-weight-bold">Use Range *</label>
                                    <input type="text" class="form-control" id="create_use_range" name="use_range" placeholder="e.g., 1mg- 200g, 1000g" required>
                                    <small class="text-danger error-create-use-range"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_name" class="font-weight-bold">Name *</label>
                                    <input type="text" class="form-control" id="create_name" name="name" placeholder="e.g., Weight Set, Standard Weight" required>
                                    <small class="text-danger error-create-name"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_sr_id_no" class="font-weight-bold">SR/ID No *</label>
                                    <input type="text" class="form-control" id="create_sr_id_no" name="sr_id_no" placeholder="e.g., 6667/PCSL_MS_05" required>
                                    <small class="text-danger error-create-sr-id-no"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_class" class="font-weight-bold">Class</label>
                                    <select class="form-control" id="create_class" name="class">
                                        <option value="">Select Class</option>
                                        <option value="E1">E1</option>
                                        <option value="E2">E2</option>
                                        <option value="F1">F1</option>
                                        <option value="F2">F2</option>
                                        <option value="M1">M1</option>
                                        <option value="M2">M2</option>
                                        <option value="M3">M3</option>
                                    </select>
                                    <small class="text-danger error-create-class"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_valid_upto" class="font-weight-bold">Valid Upto *</label>
                                    <input type="date" class="form-control" id="create_valid_upto" name="valid_upto" required>
                                    <small class="text-danger error-create-valid-upto"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_traceability" class="font-weight-bold">Traceability *</label>
                                    <input type="text" class="form-control" id="create_traceability" name="traceability" value="TransCal Technologies LLP,Bengaluru" required>
                                    <small class="text-danger error-create-traceability"></small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="create_description" class="font-weight-bold">Description / Notes</label>
                                    <textarea class="form-control" id="create_description" name="description" rows="2" placeholder="Optional notes..."></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="create_is_active" name="is_active" value="1" checked>
                                    <label class="custom-control-label font-weight-bold" for="create_is_active">Active Standard</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="createSubmitBtn">
                            <i class="fas fa-save mr-1"></i> Save Standard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Dead Weight Standard Modal -->
    <div class="modal fade" id="editStandardModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content shadow border-0" style="border-radius: 12px;">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title font-weight-bold" id="editModalLabel">
                        <i class="fas fa-edit mr-1"></i> Edit Dead Weight Standard
                    </h5>
                    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editStandardForm">
                    @csrf
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_use_range" class="font-weight-bold">Use Range *</label>
                                    <input type="text" class="form-control" id="edit_use_range" name="use_range" required>
                                    <small class="text-danger error-edit-use-range"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_name" class="font-weight-bold">Name *</label>
                                    <input type="text" class="form-control" id="edit_name" name="name" required>
                                    <small class="text-danger error-edit-name"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_sr_id_no" class="font-weight-bold">SR/ID No *</label>
                                    <input type="text" class="form-control" id="edit_sr_id_no" name="sr_id_no" required>
                                    <small class="text-danger error-edit-sr-id-no"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_class" class="font-weight-bold">Class</label>
                                    <select class="form-control" id="edit_class" name="class">
                                        <option value="">Select Class</option>
                                        <option value="E1">E1</option>
                                        <option value="E2">E2</option>
                                        <option value="F1">F1</option>
                                        <option value="F2">F2</option>
                                        <option value="M1">M1</option>
                                        <option value="M2">M2</option>
                                        <option value="M3">M3</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_valid_upto" class="font-weight-bold">Valid Upto *</label>
                                    <input type="date" class="form-control" id="edit_valid_upto" name="valid_upto" required>
                                    <small class="text-danger error-edit-valid-upto"></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_traceability" class="font-weight-bold">Traceability *</label>
                                    <input type="text" class="form-control" id="edit_traceability" name="traceability" required>
                                    <small class="text-danger error-edit-traceability"></small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="edit_description" class="font-weight-bold">Description / Notes</label>
                                    <textarea class="form-control" id="edit_description" name="description" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="edit_is_active" name="is_active" value="1">
                                    <label class="custom-control-label font-weight-bold" for="edit_is_active">Active Standard</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning font-weight-bold" id="editSubmitBtn">
                            <i class="fas fa-save mr-1"></i> Update Standard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Standard Modal -->
    <div class="modal fade" id="viewStandardModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content shadow border-0" style="border-radius: 12px;">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-info-circle mr-1"></i> Dead Weight Standard Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">×</button>
                </div>
                <div class="modal-body" id="viewStandardContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            // Create Standard AJAX
            $('#createStandardForm').on('submit', function(e) {
                e.preventDefault();

                const submitBtn = $('#createSubmitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    url: '{{ route("standards.dead-weight-200g.store") }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save Standard');
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $('.error-create-use-range').text(errors.use_range ? errors.use_range[0] : '');
                            $('.error-create-name').text(errors.name ? errors.name[0] : '');
                            $('.error-create-sr-id-no').text(errors.sr_id_no ? errors.sr_id_no[0] : '');
                            $('.error-create-valid-upto').text(errors.valid_upto ? errors.valid_upto[0] : '');
                            $('.error-create-traceability').text(errors.traceability ? errors.traceability[0] : '');
                            Swal.fire('Validation Error', 'Please check highlighted fields.', 'warning');
                        } else {
                            Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong!', 'error');
                        }
                    }
                });
            });

            // Edit Standard - Load data
            window.editStandard = function(id) {
                $.ajax({
                    url: `{{ url('/standards/dead-weight-200g') }}/${id}`,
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
                            $('#edit_class').val(data.class || '');
                            // Format date for date input (YYYY-MM-DD)
                            const dateVal = data.valid_upto ? data.valid_upto.substring(0, 10) : '';
                            $('#edit_valid_upto').val(dateVal);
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

            // Update Standard AJAX
            $('#editStandardForm').on('submit', function(e) {
                e.preventDefault();

                const id = $('#edit_id').val();
                const submitBtn = $('#editSubmitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

                const formData = $(this).serialize();

                $.ajax({
                    url: `{{ url('/standards/dead-weight-200g') }}/${id}`,
                    type: 'POST',
                    data: formData + '&_method=PUT',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message || 'Something went wrong!', 'error');
                            submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Update Standard');
                        }
                    },
                    error: function(xhr) {
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Update Standard');
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $('.error-edit-use-range').text(errors.use_range ? errors.use_range[0] : '');
                            $('.error-edit-name').text(errors.name ? errors.name[0] : '');
                            $('.error-edit-sr-id-no').text(errors.sr_id_no ? errors.sr_id_no[0] : '');
                            $('.error-edit-valid-upto').text(errors.valid_upto ? errors.valid_upto[0] : '');
                            $('.error-edit-traceability').text(errors.traceability ? errors.traceability[0] : '');
                            Swal.fire('Validation Error', 'Please check input values.', 'warning');
                        } else {
                            Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong!', 'error');
                        }
                    }
                });
            });

            // View Standard Modal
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
                    url: `{{ url('/standards/dead-weight-200g') }}/${id}`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            const data = response.data;
                            const validUpto = data.valid_upto ? data.valid_upto.substring(0, 10) : '-';
                            $('#viewStandardContent').html(`
                                <table class="table table-bordered mb-0">
                                    <tr><th width="35%" class="bg-light">Use Range</th><td><strong>${data.use_range}</strong></td></tr>
                                    <tr><th class="bg-light">Name</th><td>${data.name}</td></tr>
                                    <tr><th class="bg-light">SR/ID No</th><td><strong class="text-primary">${data.sr_id_no}</strong></td></tr>
                                    <tr><th class="bg-light">Class</th><td><span class="badge badge-primary">${data.class || '-'}</span></td></tr>
                                    <tr><th class="bg-light">Valid Upto</th><td><span class="badge badge-info">${validUpto}</span></td></tr>
                                    <tr><th class="bg-light">Traceability</th><td>${data.traceability}</td></tr>
                                    <tr><th class="bg-light">Status</th><td><span class="badge badge-${data.is_active ? 'success' : 'danger'}">${data.is_active ? 'Active' : 'Inactive'}</span></td></tr>
                                    <tr><th class="bg-light">Description</th><td>${data.description || '<em class="text-muted">None</em>'}</td></tr>
                                </table>
                                <div class="mt-3 text-right">
                                    <a href="{{ url('/standards/dead-weight-200g') }}/${data.id}/sr-details" class="btn btn-primary btn-sm">
                                        <i class="fas fa-list-ol mr-1"></i> View Weight Details
                                    </a>
                                </div>
                            `);
                        }
                    },
                    error: function() {
                        $('#viewStandardContent').html('<div class="alert alert-danger mb-0">Failed to load standard information.</div>');
                    }
                });
            };

            // Toggle Status Switch
            $('.toggle-status').on('change', function() {
                const id = $(this).data('id');
                const url = $(this).data('url');
                const isChecked = $(this).prop('checked');
                const badge = $(`#status-badge-${id}`);

                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            badge.removeClass('badge-success badge-secondary')
                                .addClass(response.is_active ? 'badge-success' : 'badge-secondary')
                                .text(response.is_active ? 'Active' : 'Inactive');

                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 2000
                            });
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                        }
                    },
                    error: function() {
                        // Revert checkbox state
                        $(`#status-${id}`).prop('checked', !isChecked);
                        Swal.fire('Error!', 'Failed to update status.', 'error');
                    }
                });
            });

            // Confirm Delete
            window.confirmDelete = function(id, srIdNo) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `Deleting standard "${srIdNo}" will also delete all its associated weight details!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ url('/standards/dead-weight-200g') }}/${id}`,
                            type: 'POST',
                            data: {
                                _method: 'DELETE',
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Deleted!', response.message, 'success').then(() => {
                                        location.reload();
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire('Error!', xhr.responseJSON?.message || 'Delete failed!', 'error');
                            }
                        });
                    }
                });
            };
        });
    </script>
@endsection
