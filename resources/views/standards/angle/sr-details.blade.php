{{-- resources/views/standards/angle/sr-details.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'SR/ID No Details - ' . $angleStandard->sr_id_no)

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title">
                        <i class="fas fa-drafting-compass mr-1"></i> Angle Standard Details: <strong>{{ $angleStandard->sr_id_no }}</strong>
                    </h1>
                    <div class="btn-group mt-2 mt-md-0" role="group">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addDetailModal">
                            <i class="fas fa-plus"></i> Add Angle Detail
                        </button>
                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#importCsvModal">
                            <i class="fas fa-file-upload"></i> Import CSV
                        </button>
                        <a href="{{ url('/standards/angle/' . $angleStandard->id . '/download-sample-csv') }}" class="btn btn-dark">
                            <i class="fas fa-download"></i> Download Sample CSV
                        </a>
                        <a href="{{ route('standards.angle.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Angle Standards
                        </a>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="alert alert-{{ $angleStandard->valid_upto >= now() ? 'info' : 'danger' }} mb-0">
                        <div class="row">
                            <div class="col-md-3"><strong>Name:</strong> {{ $angleStandard->name }}</div>
                            <div class="col-md-3"><strong>Range:</strong> {{ $angleStandard->use_range }}</div>
                            <div class="col-md-3"><strong>ID No:</strong> {{ $angleStandard->sr_id_no }}</div>
                            <div class="col-md-3">
                                <strong>Valid Upto:</strong> {{ $angleStandard->valid_upto->format('d-M-Y') }}
                                @if($angleStandard->valid_upto < now())
                                    <span class="badge badge-danger ml-1">EXPIRED</span>
                                @endif
                            </div>
                            <div class="col-md-3 mt-1"><strong>Sl. No:</strong> {{ $angleStandard->serial_no ?? 'N/A' }}</div>
                            <div class="col-md-3 mt-1"><strong>Cert No:</strong> {{ $angleStandard->certificate_no ?? 'N/A' }}</div>
                            <div class="col-md-3 mt-1"><strong>Uncertainty:</strong> {{ $angleStandard->unc ?? 'N/A' }}</div>
                            <div class="col-md-3 mt-1"><strong>Traceability:</strong> {{ $angleStandard->traceability }}</div>
                        </div>
                    </div>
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

            @php
                $isExpired = $angleStandard->valid_upto < now();
            @endphp

            @if($isExpired)
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <strong>Note:</strong> This standard has expired. Previous data has been preserved and current data fields are ready for new calibration values.
                </div>
            @endif

            <div class="card card-outline card-primary">
                <div class="card-body">
                    <!-- Filter Section -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="form-group mb-0">
                                <label for="filterIdentifier" class="font-weight-bold">Filter by Identifier:</label>
                                <div class="input-group">
                                    <input type="text" id="filterIdentifier" class="form-control" placeholder="Search identifier/block...">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button" id="searchFilterBtn">
                                            <i class="fas fa-search"></i> Search
                                        </button>
                                        <button class="btn btn-secondary" type="button" id="clearFilterBtn">
                                            <i class="fas fa-times"></i> Clear
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8 text-right d-flex align-items-end justify-content-end">
                            <span class="badge badge-info p-2" id="filterBadge" style="display:none;">
                                Filtered by: <span id="filterValue"></span>
                            </span>
                            <span class="badge badge-secondary p-2 ml-2">
                                Total Items: <strong id="totalCount">{{ $angleStandard->angleDetails->count() }}</strong>
                            </span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="angleDetailsTable">
                            <thead class="thead-dark">
                            <tr>
                                <th width="50px">No.</th>
                                <th>Identifier / Block</th>
                                <th>Nominal Angle</th>
                                <th>Unit</th>
                                <th>Std. Value from Current Certificate</th>
                                <th>Std. Unc in Current Report</th>
                                <th>Std. Value from Previous Report</th>
                                <th>Drift</th>
                                <th>Material / Grade</th>
                                <th width="100px">Actions</th>
                            </tr>
                            </thead>
                            <tbody id="angleDetailsBody">
                            @forelse($angleStandard->angleDetails as $index => $detail)
                                <tr id="detail-row-{{ $detail->id }}" class="angle-detail-row" data-identifier="{{ strtolower($detail->identifier) }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $detail->identifier }}</strong></td>
                                    <td>{{ $detail->nominal_angle !== null ? number_format((float)$detail->nominal_angle, 4, '.', '') : '-' }}</td>
                                    <td><span class="badge badge-light border">{{ $detail->angle_unit ?? '°' }}</span></td>
                                    <td>{{ $detail->std_value_current !== null ? number_format((float)$detail->std_value_current, 6, '.', '') : '-' }}</td>
                                    <td>{{ $detail->std_unc_current !== null ? number_format((float)$detail->std_unc_current, 6, '.', '') : '-' }}</td>
                                    <td>{{ $detail->std_value_previous !== null ? number_format((float)$detail->std_value_previous, 6, '.', '') : '-' }}</td>
                                    <td class="{{ ($detail->drift ?? 0) < 0 ? 'text-danger font-weight-bold' : (($detail->drift ?? 0) > 0 ? 'text-success font-weight-bold' : '') }}">
                                        {{ $detail->drift !== null ? number_format((float)$detail->drift, 6, '.', '') : '-' }}
                                    </td>
                                    <td>{{ $detail->material_grade ?? '-' }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-warning" onclick="editDetail({{ $detail->id }})" title="Edit Item">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger" onclick="confirmDeleteDetail({{ $detail->id }}, '{{ addslashes($detail->identifier) }}')" title="Delete Item">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="no-data-row">
                                    <td colspan="10" class="text-center py-4">
                                        <div class="alert alert-warning mb-0">
                                            <i class="fas fa-exclamation-triangle mr-1"></i> No angle details or blocks found.
                                            <button type="button" class="btn btn-link p-0 align-baseline" data-toggle="modal" data-target="#addDetailModal">Click here</button> to add your first item or import via CSV.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Add Detail Modal -->
    <div class="modal fade" id="addDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle mr-1"></i> Add Angle Detail / Component
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addDetailForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_identifier">Identifier / Block Name *</label>
                                    <input type="text" name="identifier" id="create_identifier" class="form-control" placeholder="e.g., {{ $angleStandard->sr_id_no }} 3° Block" required>
                                    <small class="text-danger error-create-identifier"></small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="create_nominal_angle">Nominal Angle</label>
                                    <input type="number" step="any" name="nominal_angle" id="create_nominal_angle" class="form-control" placeholder="e.g., 3, 5, 90">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="create_angle_unit">Unit *</label>
                                    <select name="angle_unit" id="create_angle_unit" class="form-control" required>
                                        <option value="°" selected>Degree (°)</option>
                                        <option value="deg">deg</option>
                                        <option value="'">Minute (')</option>
                                        <option value="&quot;">Second (&quot;)</option>
                                        <option value="rad">Radian (rad)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_std_value_current">Std. Value from Current Certificate</label>
                                    <input type="number" step="any" name="std_value_current" id="create_std_value_current" class="form-control" placeholder="e.g., 3.00001">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_std_unc_current">Std. Uncertainty in Current Report</label>
                                    <input type="number" step="any" name="std_unc_current" id="create_std_unc_current" class="form-control" placeholder="e.g., 0.00012">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_std_value_previous">Std. Value from Previous Report</label>
                                    <input type="number" step="any" name="std_value_previous" id="create_std_value_previous" class="form-control" placeholder="e.g., 3.00000" {{ $isExpired ? 'disabled' : '' }}>
                                    @if($isExpired)
                                        <small class="text-muted">Disabled because standard is expired</small>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="create_material_grade">Material / Grade</label>
                                    <input type="text" name="material_grade" id="create_material_grade" class="form-control" value="Grade 0 / Steel" placeholder="e.g., Grade 0 / Steel">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addDetailSubmitBtn">
                            <i class="fas fa-save mr-1"></i> Save Detail
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Detail Modal -->
    <div class="modal fade" id="editDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-edit mr-1"></i> Edit Angle Detail / Component
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editDetailForm">
                    @csrf
                    <input type="hidden" name="detail_id" id="edit_detail_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_identifier">Identifier / Block Name *</label>
                                    <input type="text" name="identifier" id="edit_identifier" class="form-control" required>
                                    <small class="text-danger error-edit-identifier"></small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_nominal_angle">Nominal Angle</label>
                                    <input type="number" step="any" name="nominal_angle" id="edit_nominal_angle" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_angle_unit">Unit *</label>
                                    <select name="angle_unit" id="edit_angle_unit" class="form-control" required>
                                        <option value="°">Degree (°)</option>
                                        <option value="deg">deg</option>
                                        <option value="'">Minute (')</option>
                                        <option value="&quot;">Second (&quot;)</option>
                                        <option value="rad">Radian (rad)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_std_value_current">Std. Value from Current Certificate</label>
                                    <input type="number" step="any" name="std_value_current" id="edit_std_value_current" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_std_unc_current">Std. Uncertainty in Current Report</label>
                                    <input type="number" step="any" name="std_unc_current" id="edit_std_unc_current" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_std_value_previous">Std. Value from Previous Report</label>
                                    <input type="number" step="any" name="std_value_previous" id="edit_std_value_previous" class="form-control" {{ $isExpired ? 'disabled' : '' }}>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_material_grade">Material / Grade</label>
                                    <input type="text" name="material_grade" id="edit_material_grade" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning" id="editDetailSubmitBtn">
                            <i class="fas fa-save mr-1"></i> Update Detail
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Import CSV Modal -->
    <div class="modal fade" id="importCsvModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-file-upload mr-1"></i> Import Angle Details from CSV
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="importCsvForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-1"></i>
                            Please upload a CSV file with the following column structure:
                            <br><code>identifier, nominal_angle, angle_unit, std_value_current, std_unc_current, std_value_previous, material_grade</code>
                        </div>
                        <div class="form-group">
                            <label for="csv_file">Select CSV File *</label>
                            <input type="file" name="csv_file" id="csv_file" class="form-control-file" accept=".csv, .txt" required>
                        </div>
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="skip_first_row" id="skip_first_row" class="custom-control-input" value="1" checked>
                                <label class="custom-control-label" for="skip_first_row">Skip first row (header row)</label>
                            </div>
                        </div>
                        <div id="importProgress" style="display: none;" class="my-3">
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: 100%">Importing...</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="importSubmitBtn">
                            <i class="fas fa-upload mr-1"></i> Start Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            // Client-side search filtering
            function applyFilter() {
                const term = $('#filterIdentifier').val().toLowerCase().trim();
                let visibleCount = 0;

                if (term === '') {
                    $('.angle-detail-row').show();
                    $('#filterBadge').hide();
                    $('#no-data-row').toggle($('.angle-detail-row').length === 0);
                    return;
                }

                $('.angle-detail-row').each(function() {
                    const identifier = $(this).data('identifier') || '';
                    if (identifier.includes(term)) {
                        $(this).show();
                        visibleCount++;
                    } else {
                        $(this).hide();
                    }
                });

                $('#filterValue').text(term);
                $('#filterBadge').show();

                if (visibleCount === 0 && $('.angle-detail-row').length > 0) {
                    if ($('#no-filter-match-row').length === 0) {
                        $('#angleDetailsBody').append(`
                            <tr id="no-filter-match-row">
                                <td colspan="10" class="text-center text-muted py-3">
                                    <i class="fas fa-search mr-1"></i> No records match the filter "<strong>${term}</strong>"
                                </td>
                            </tr>
                        `);
                    }
                } else {
                    $('#no-filter-match-row').remove();
                }
            }

            $('#searchFilterBtn').on('click', applyFilter);
            $('#filterIdentifier').on('keyup', function(e) {
                if (e.key === 'Enter') {
                    applyFilter();
                } else if ($(this).val() === '') {
                    applyFilter();
                }
            });

            $('#clearFilterBtn').on('click', function() {
                $('#filterIdentifier').val('');
                $('#no-filter-match-row').remove();
                applyFilter();
            });

            // Add Detail
            $('#addDetailForm').on('submit', function(e) {
                e.preventDefault();

                const submitBtn = $('#addDetailSubmitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    url: '{{ url("/standards/angle/" . $angleStandard->id . "/angle-details") }}',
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
                            $('.error-create-identifier').text(errors.identifier ? errors.identifier[0] : '');
                            Swal.fire('Validation Error!', 'Please check your inputs.', 'warning');
                        } else {
                            Swal.fire('Error!', xhr.responseJSON?.message || 'Failed to add detail!', 'error');
                        }
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save Detail');
                    }
                });
            });

            // Edit Detail - Load data
            window.editDetail = function(detailId) {
                $.ajax({
                    url: `/standards/angle/angle-details/${detailId}`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            const data = response.data;
                            $('#edit_detail_id').val(data.id);
                            $('#edit_identifier').val(data.identifier);
                            $('#edit_nominal_angle').val(data.nominal_angle);
                            $('#edit_angle_unit').val(data.angle_unit || '°');
                            $('#edit_std_value_current').val(data.std_value_current);
                            $('#edit_std_unc_current').val(data.std_unc_current);
                            $('#edit_std_value_previous').val(data.std_value_previous);
                            $('#edit_material_grade').val(data.material_grade || '');
                            $('#editDetailModal').modal('show');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to load detail data!', 'error');
                    }
                });
            };

            // Update Detail
            $('#editDetailForm').on('submit', function(e) {
                e.preventDefault();

                const detailId = $('#edit_detail_id').val();
                const submitBtn = $('#editDetailSubmitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: `/standards/angle/angle-details/${detailId}`,
                    type: 'POST',
                    data: $(this).serialize() + '&_method=PUT',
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
                            $('.error-edit-identifier').text(errors.identifier ? errors.identifier[0] : '');
                            Swal.fire('Validation Error!', 'Please check your inputs.', 'warning');
                        } else {
                            Swal.fire('Error!', xhr.responseJSON?.message || 'Failed to update detail!', 'error');
                        }
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Update Detail');
                    }
                });
            });

            // Delete Detail
            window.confirmDeleteDetail = function(detailId, name) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `Do you want to delete item "${name}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/standards/angle/angle-details/${detailId}`,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Deleted!', response.message, 'success').then(() => {
                                        $(`#detail-row-${detailId}`).fadeOut(400, function() {
                                            $(this).remove();
                                            const remaining = $('.angle-detail-row:visible').length;
                                            $('#totalCount').text($('.angle-detail-row').length);
                                            if ($('.angle-detail-row').length === 0) {
                                                location.reload();
                                            }
                                        });
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire('Error!', xhr.responseJSON?.message || 'Failed to delete detail!', 'error');
                            }
                        });
                    }
                });
            };

            // Import CSV
            $('#importCsvForm').on('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const submitBtn = $('#importSubmitBtn');
                submitBtn.prop('disabled', true);
                $('#importProgress').show();

                $.ajax({
                    url: '{{ url("/standards/angle/" . $angleStandard->id . "/import-angle-details") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#importProgress').hide();
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Import Complete!',
                                html: `<p>${response.message}</p>` +
                                    (response.errors && response.errors.length > 0 ?
                                        `<p class="text-danger small">${response.errors.join('<br>')}</p>` : '')
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        $('#importProgress').hide();
                        submitBtn.prop('disabled', false);
                        Swal.fire('Import Error!', xhr.responseJSON?.message || 'Failed to import CSV.', 'error');
                    }
                });
            });
        });
    </script>
@endsection
