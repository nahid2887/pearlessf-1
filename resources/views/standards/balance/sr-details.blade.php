{{-- resources/views/standards/balance/sr-details.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'SR/ID No Details - ' . $balanceStandard->sr_id_no)

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="card-title">
                        <i class="fas fa-list-ol"></i> SR/ID No Details: <strong>{{ $balanceStandard->sr_id_no }}</strong>
                    </h1>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addWeightModal">
                            <i class="fas fa-plus"></i> Add Weight Detail
                        </button>
                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#importCsvModal">
                            <i class="fas fa-file-upload"></i> Import CSV
                        </button>
                        <a href="{{ url('/standards/balance/' . $balanceStandard->id . '/download-weight-sample-csv') }}" class="btn btn-dark">
                            <i class="fas fa-download"></i> Download Sample CSV
                        </a>
                        <a href="{{ route('standards.balance.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="alert alert-{{ $balanceStandard->valid_upto >= now() ? 'info' : 'danger' }}">
                        <strong>Use Range:</strong> {{ $balanceStandard->use_range }} |
                        <strong>Name:</strong> {{ $balanceStandard->name }} |
                        <strong>Valid Upto:</strong> {{ $balanceStandard->valid_upto->format('d-M-Y') }}
                        @if($balanceStandard->valid_upto < now())
                            <strong class="expired-badge">EXPIRED</strong>
                        @endif
                        |
                        <strong>Traceability:</strong> {{ $balanceStandard->traceability }}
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

        <!-- Expiry Warning Note -->
            @php
                $isExpired = $balanceStandard->valid_upto < now();
            @endphp

            @if($isExpired)
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Note:</strong> This standard has expired. Previous data has been preserved and current data fields are ready for new calibration values.
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <!-- Filter Section -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="filterIdentifier">Filter by Identifier:</label>
                                <div class="input-group">
                                    <input type="text" id="filterIdentifier" class="form-control" placeholder="Search identifier...">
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
                        <div class="col-md-8 text-right">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div>
                                    <span class="badge badge-info" id="filterBadge" style="display:none;">
                                        Filtered by: <span id="filterValue"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="weightDetailsTable">
                            <thead class="thead-dark">
                            <tr>
                                <th>No.</th>
                                <th>ID</th>
                                <th>Weight</th>
                                <th>Unit</th>
                                <th>Std. Value from Current Certificate(g)</th>
                                <th>Std. Unc in Current Report(g)</th>
                                <th>Std. Value from Previous Report(g)</th>
                                <th>Drift</th>
                                <th>Class</th>
                                <th width="100px">Actions</th>
                            </tr>
                            </thead>
                            <tbody id="weightDetailsBody">
                            @forelse($balanceStandard->weightDetails as $index => $detail)
                                <tr id="detail-row-{{ $detail->id }}" class="weight-detail-row" data-identifier="{{ strtolower($detail->identifier) }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $detail->identifier }}</td>
                                    <td>{{ $detail->weight }}</td>
                                    <td>{{ $detail->weight_unit }}</td>
                                    <td>{{ number_format((float)$detail->std_value_current, 6, '.', '') ?? '-' }}</td>
                                    <td>{{ number_format((float)$detail->std_unc_current, 6, '.', '') ?? '-' }}</td>
                                    <td>{{ number_format((float)$detail->std_value_previous, 6, '.', '') ?? '-' }}</td>
                                    <td class="{{ ($detail->drift ?? 0) < 0 ? 'text-danger' : (($detail->drift ?? 0) > 0 ? 'text-success' : '') }}">
                                        {{ $detail->drift !== null ? number_format((float)$detail->drift, 6, '.', '') : '-' }}
                                    </td>
                                    <td>{{ $detail->class ?? '-' }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-warning" onclick="editWeightDetail({{ $detail->id }})" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger" onclick="confirmDeleteDetail({{ $detail->id }}, '{{ addslashes($detail->identifier) }}')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="no-data-row">
                                    <td colspan="10" class="text-center">
                                        <div class="alert alert-warning mb-0">
                                            <i class="fas fa-exclamation-triangle"></i> No weight details found.
                                            <button type="button" class="btn btn-link" data-toggle="modal" data-target="#addWeightModal">Click here</button> to add weight details.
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

    <!-- Add Weight Detail Modal -->
    <div class="modal fade" id="addWeightModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle"></i> Add Weight Detail for {{ $balanceStandard->sr_id_no }}
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">×</button>
                </div>
                <form id="addWeightForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="identifier">Identifier *</label>
                                    <input type="text" name="identifier" id="identifier" class="form-control" placeholder="e.g., PCSL_MS_05 6667 1mg" required>
                                    <small class="text-danger error-identifier"></small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="class">Class</label>
                                    <select name="class" id="class" class="form-control">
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="weight">Weight *</label>
                                    <input type="number" step="0.000001" name="weight" id="weight" class="form-control" placeholder="Weight value" required>
                                    <small class="text-danger error-weight"></small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="weight_unit">Unit *</label>
                                    <select name="weight_unit" id="weight_unit" class="form-control" required>
                                        <option value="mg">mg (Milligram)</option>
                                        <option value="g">g (Gram)</option>
                                        <option value="kg">kg (Kilogram)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="std_value_current">Std. Value Current (g)</label>
                                    <input type="number" step="0.000001" name="std_value_current" id="std_value_current" class="form-control" placeholder="Current certificate value">
                                    <small class="text-danger error-std-value-current"></small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="std_unc_current">Std. Unc Current (g)</label>
                                    <input type="number" step="0.000001" name="std_unc_current" id="std_unc_current" class="form-control" placeholder="Uncertainty">
                                    <small class="text-danger error-std-unc-current"></small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="std_value_previous">Std. Value Previous (g)</label>
                                    <input type="number" step="0.000001" name="std_value_previous" id="std_value_previous" class="form-control" placeholder="Previous value">
                                    <small class="text-danger error-std-value-previous"></small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="drift_display">Drift (Auto)</label>
                                    <input type="text" id="drift_display" class="form-control" readonly placeholder="Auto calculated">
                                    <input type="hidden" name="drift" id="drift_hidden" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addWeightSubmitBtn">
                            <i class="fas fa-save"></i> Save Weight Detail
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Import CSV Modal -->
    <div class="modal fade" id="importCsvModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-file-upload"></i> Import Weight Details from CSV
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">×</button>
                </div>
                <form id="importCsvForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Instructions:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Download the sample CSV file using the "Download Sample CSV" button</li>
                                <li>Do not change the column headers</li>
                                <li>Fill in your data following the sample format</li>
                                <li>Required fields: identifier, weight, weight_unit</li>
                                <li>Optional fields: std_value_current, std_unc_current, std_value_previous, class</li>
                                <li>Maximum file size: 5MB</li>
                                <li>Supported format: .csv only</li>
                            </ul>
                        </div>

                        <div class="alert alert-secondary">
                            <i class="fas fa-table"></i>
                            <strong>Sample CSV Format:</strong>
                            <button type="button" class="btn btn-sm btn-link float-right" onclick="toggleSampleCSV()">
                                <i class="fas fa-eye"></i> View/Hide Sample
                            </button>
                            <div id="sampleCSVPreview" style="display: none; margin-top: 15px;">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                        <tr class="bg-primary text-white">
                                            <th>identifier</th>
                                            <th>weight</th>
                                            <th>weight_unit</th>
                                            <th>std_value_current</th>
                                            <th>std_unc_current</th>
                                            <th>std_value_previous</th>
                                            <th>class</th>
                                            </td>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>PCSL_MS_05 6667 1mg</td>
                                            <td>1.000000</td>
                                            <td>mg</td>
                                            <td>0.001001</td>
                                            <td>0.000001</td>
                                            <td>0.001002</td>
                                            <td>E1</td>
                                        </tr>
                                        <tr style="background-color: #f8f9fa;">
                                            <td>PCSL_MS_05 6667 2mg</td>
                                            <td>2.000000</td>
                                            <td>mg</td>
                                            <td>0.001999</td>
                                            <td>0.000001</td>
                                            <td>0.002000</td>
                                            <td>E1</td>
                                        </tr>
                                        <tr>
                                            <td>PCSL_MS_05 6667 5mg</td>
                                            <td>5.000000</td>
                                            <td>mg</td>
                                            <td>0.004999</td>
                                            <td>0.000001</td>
                                            <td>0.005000</td>
                                            <td>E1</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Choose CSV File *</label>
                            <div class="custom-file">
                                <input type="file" name="csv_file" id="csv_file" class="custom-file-input" accept=".csv" required>
                                <label class="custom-file-label" for="csv_file">Choose file</label>
                            </div>
                            <small class="text-muted">Only CSV files are allowed</small>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="skip_first_row" class="custom-control-input" id="skip_first_row" checked value="1">
                                <label class="custom-control-label" for="skip_first_row">Skip first row (headers)</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="importCsvBtn">
                            <i class="fas fa-upload"></i> Import CSV
                        </button>
                    </div>
                </form>

                <div id="importProgress" style="display:none;" class="p-3">
                    <div class="progress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%">0%</div>
                    </div>
                    <p class="text-center mt-2" id="progressStatus">Processing...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Weight Detail Modal -->
    <div class="modal fade" id="editWeightModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-edit"></i> Edit Weight Detail
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">×</button>
                </div>
                <form id="editWeightForm">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="detail_id" id="edit_detail_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="edit_identifier">Identifier *</label>
                                    <input type="text" name="identifier" id="edit_identifier" class="form-control" required>
                                    <small class="text-danger error-edit-identifier"></small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_class">Class</label>
                                    <select name="class" id="edit_class" class="form-control">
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_weight">Weight *</label>
                                    <input type="number" step="0.000001" name="weight" id="edit_weight" class="form-control" required>
                                    <small class="text-danger error-edit-weight"></small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_weight_unit">Unit *</label>
                                    <select name="weight_unit" id="edit_weight_unit" class="form-control" required>
                                        <option value="mg">mg (Milligram)</option>
                                        <option value="g">g (Gram)</option>
                                        <option value="kg">kg (Kilogram)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_std_value_current">Std. Value Current (g)</label>
                                    <input type="number" step="0.000001" name="std_value_current" id="edit_std_value_current" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_std_unc_current">Std. Unc Current (g)</label>
                                    <input type="number" step="0.000001" name="std_unc_current" id="edit_std_unc_current" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_std_value_previous">Std. Value Previous (g)</label>
                                    <input type="number" step="0.000001" name="std_value_previous" id="edit_std_value_previous" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_drift_display">Drift (Auto)</label>
                                    <input type="text" id="edit_drift_display" class="form-control" readonly>
                                    <input type="hidden" name="drift" id="edit_drift_hidden">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning" id="editWeightSubmitBtn">
                            <i class="fas fa-save"></i> Update Weight Detail
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

    <script>
        function formatToSixDecimals(value) {
            if (value === null || value === undefined || value === '') return '';
            var num = parseFloat(value);
            if (isNaN(num)) return '';
            return num.toFixed(6);
        }

        function calculateDriftAdd() {
            var current = parseFloat($('#std_value_current').val()) || 0;
            var previous = parseFloat($('#std_value_previous').val()) || 0;
            var drift = current - previous;
            $('#drift_display').val(formatToSixDecimals(drift));
            $('#drift_hidden').val(drift);
        }

        function calculateDriftEdit() {
            var current = parseFloat($('#edit_std_value_current').val()) || 0;
            var previous = parseFloat($('#edit_std_value_previous').val()) || 0;
            var drift = current - previous;
            $('#edit_drift_display').val(formatToSixDecimals(drift));
            $('#edit_drift_hidden').val(drift);
        }

        $(document).ready(function() {
            $('#std_value_current, #std_value_previous').on('input', calculateDriftAdd);
            $('#edit_std_value_current, #edit_std_value_previous').on('input', calculateDriftEdit);

            $('#searchFilterBtn').on('click', function() {
                var filterValue = $('#filterIdentifier').val().toLowerCase().trim();
                if (filterValue === '') {
                    $('#filterBadge').hide();
                    $('.weight-detail-row').show();
                    return;
                }
                $('#filterValue').text(filterValue);
                $('#filterBadge').show();
                $('.weight-detail-row').each(function() {
                    var identifier = $(this).data('identifier');
                    if (identifier && identifier.indexOf(filterValue) !== -1) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            $('#clearFilterBtn').on('click', function() {
                $('#filterIdentifier').val('');
                $('#filterBadge').hide();
                $('.weight-detail-row').show();
            });

            $('#filterIdentifier').on('keypress', function(e) {
                if (e.which === 13) $('#searchFilterBtn').click();
            });

            $('#addWeightModal').on('shown.bs.modal', calculateDriftAdd);

            $('#addWeightForm').on('submit', function(e) {
                e.preventDefault();
                const submitBtn = $('#addWeightSubmitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
                $.ajax({
                    url: '{{ route("standards.balance.weight-details.store", $balanceStandard->id) }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success!', response.message, 'success').then(() => location.reload());
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $('.error-identifier').text(errors.identifier ? errors.identifier[0] : '');
                            $('.error-weight').text(errors.weight ? errors.weight[0] : '');
                            $('.error-std-value-current').text(errors.std_value_current ? errors.std_value_current[0] : '');
                            $('.error-std-unc-current').text(errors.std_unc_current ? errors.std_unc_current[0] : '');
                            $('.error-std-value-previous').text(errors.std_value_previous ? errors.std_value_previous[0] : '');
                        } else {
                            Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong!', 'error');
                        }
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Weight Detail');
                    }
                });
            });

            $('#importCsvForm').on('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const submitBtn = $('#importCsvBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Importing...');
                $('#importProgress').show();
                $.ajax({
                    url: '{{ route("standards.balance.import-weight-details", $balanceStandard->id) }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener('progress', function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = (evt.loaded / evt.total) * 100;
                                $('.progress-bar').width(percentComplete + '%').text(Math.round(percentComplete) + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success!', response.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error!', response.message || 'Something went wrong!', 'error');
                        }
                        $('#importCsvModal').modal('hide');
                    },
                    error: function(xhr) {
                        let errorMessage = 'An error occurred during import.';
                        if (xhr.responseJSON && xhr.responseJSON.message) errorMessage = xhr.responseJSON.message;
                        else if (xhr.status === 422) errorMessage = 'Validation error. Please check your CSV format.';
                        Swal.fire('Error!', errorMessage, 'error');
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).html('<i class="fas fa-upload"></i> Import CSV');
                        $('#importProgress').hide();
                        $('.progress-bar').width('0%').text('0%');
                    }
                });
            });

            window.editWeightDetail = function(id) {
                $.ajax({
                    url: `/standards/balance/weight-details/${id}`,
                    type: 'GET',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            const data = response.data;
                            $('#edit_detail_id').val(data.id);
                            $('#edit_identifier').val(data.identifier);
                            $('#edit_weight').val(data.weight);
                            $('#edit_weight_unit').val(data.weight_unit);
                            $('#edit_std_value_current').val(data.std_value_current);
                            $('#edit_std_unc_current').val(data.std_unc_current);
                            $('#edit_std_value_previous').val(data.std_value_previous);
                            $('#edit_class').val(data.class);
                            var drift = (parseFloat(data.std_value_current) || 0) - (parseFloat(data.std_value_previous) || 0);
                            $('#edit_drift_display').val(formatToSixDecimals(drift));
                            $('#edit_drift_hidden').val(drift);
                            $('#editWeightModal').modal('show');
                        }
                    },
                    error: function() { Swal.fire('Error!', 'Failed to load weight detail data!', 'error'); }
                });
            };

            $('#editWeightForm').on('submit', function(e) {
                e.preventDefault();
                const detailId = $('#edit_detail_id').val();
                const submitBtn = $('#editWeightSubmitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
                $.ajax({
                    url: `/standards/balance/weight-details/${detailId}`,
                    type: 'POST',
                    data: $(this).serialize() + '&_method=PUT',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) Swal.fire('Success!', response.message, 'success').then(() => location.reload());
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $('.error-edit-identifier').text(errors.identifier ? errors.identifier[0] : '');
                            $('.error-edit-weight').text(errors.weight ? errors.weight[0] : '');
                        } else {
                            Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong!', 'error');
                        }
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Update Weight Detail');
                    }
                });
            });

            window.confirmDeleteDetail = function(id, identifier) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `Delete weight detail "${identifier}"? This action cannot be undone!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/standards/balance/weight-details/${id}`,
                            type: 'DELETE',
                            data: { _token: '{{ csrf_token() }}' },
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            success: function(response) {
                                if (response.success) Swal.fire('Deleted!', response.message, 'success').then(() => location.reload());
                            },
                            error: function() { Swal.fire('Error!', 'Failed to delete weight detail!', 'error'); }
                        });
                    }
                });
            };
        });

        function toggleSampleCSV() {
            var preview = document.getElementById('sampleCSVPreview');
            preview.style.display = preview.style.display === 'none' ? 'block' : 'none';
        }

        document.querySelector('.custom-file-input')?.addEventListener('change', function(e) {
            var fileName = document.getElementById("csv_file").files[0]?.name;
            var nextSibling = e.target.nextElementSibling;
            if (nextSibling) nextSibling.innerText = fileName;
        });

        $('#addWeightModal').on('hidden.bs.modal', function() {
            $('#addWeightForm')[0].reset();
            $('.error-identifier, .error-weight, .error-std-value-current, .error-std-unc-current, .error-std-value-previous').text('');
            $('#weight_unit').val('mg');
            $('#drift_display').val('');
            $('#drift_hidden').val('');
        });

        $('#importCsvModal').on('hidden.bs.modal', function() {
            $('#importCsvForm')[0].reset();
            $('#csv_file').next('.custom-file-label').text('Choose file');
        });
    </script>

    <style>
        .table th { background-color: #343a40; color: white; }
        .table td { vertical-align: middle; }
        .modal-lg { max-width: 800px; }
        .btn-group-sm .btn { margin: 0 2px; }
        .text-danger { font-weight: bold; }
        .text-success { font-weight: bold; }
        .custom-file-label::after { content: "Browse"; }
        .progress { height: 30px; }
        .progress-bar { font-size: 14px; line-height: 30px; }
        #filterBadge { font-size: 14px; padding: 8px 12px; }
        .expired-badge { background-color: #dc3545; color: white; padding: 2px 8px; border-radius: 4px; font-size: 12px; margin-left: 10px; }
        input[readonly] { background-color: #f5f5f5; }
        .btn-group { gap: 5px; flex-wrap: wrap; }
    </style>
@endsection
