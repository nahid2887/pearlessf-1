{{-- resources/views/standards/dead_weight_200g/sr-details.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'SR/ID No Details - ' . $deadWeightStandard->sr_id_no)

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header bg-white border-bottom-0 shadow-sm rounded mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1 class="card-title text-dark font-weight-bold mb-1" style="font-size: 1.5rem;">
                            <i class="fas fa-list-ol text-primary mr-2"></i> SR/ID Details: <strong class="text-primary">{{ $deadWeightStandard->sr_id_no }}</strong>
                        </h1>
                        <p class="text-muted mb-0 small">
                            Full weight breakdown & drift tracking from Excel Standard Tab
                        </p>
                    </div>
                    <div class="btn-group mt-2 mt-md-0" role="group">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addWeightModal">
                            <i class="fas fa-plus mr-1"></i> Add Weight Detail
                        </button>
                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#importCsvModal">
                            <i class="fas fa-file-upload mr-1"></i> Import CSV
                        </button>
                        <a href="{{ url('/standards/dead-weight-200g/' . $deadWeightStandard->id . '/download-weight-sample-csv') }}" class="btn btn-dark">
                            <i class="fas fa-download mr-1"></i> Sample CSV
                        </a>
                        <a href="{{ route('standards.dead-weight-200g.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Back
                        </a>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="alert alert-{{ $deadWeightStandard->valid_upto >= now() ? 'info' : 'danger' }} mb-0 shadow-sm">
                        <div class="row align-items-center">
                            <div class="col-md-3"><strong>Use Range:</strong> {{ $deadWeightStandard->use_range }}</div>
                            <div class="col-md-3"><strong>Name:</strong> {{ $deadWeightStandard->name }}</div>
                            <div class="col-md-2"><strong>Class:</strong> <span class="badge badge-primary">{{ $deadWeightStandard->class ?? 'N/A' }}</span></div>
                            <div class="col-md-2">
                                <strong>Valid Upto:</strong> {{ $deadWeightStandard->valid_upto->format('d-M-Y') }}
                                @if($deadWeightStandard->valid_upto < now())
                                    <span class="badge badge-danger text-uppercase ml-1">EXPIRED</span>
                                @endif
                            </div>
                            <div class="col-md-2 text-md-right">
                                <span class="badge badge-light px-2 py-1 font-weight-bold">{{ $deadWeightStandard->weightDetails->count() }} Weights</span>
                            </div>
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

            @php
                $isExpired = $deadWeightStandard->valid_upto < now();
            @endphp

            @if($isExpired)
                <div class="alert alert-warning shadow-sm">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <strong>Note:</strong> This standard has expired. Previous calibration values have been preserved and current calibration values can be updated.
                </div>
            @endif

            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-body">
                    <!-- Filter Section -->
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-5">
                            <div class="form-group mb-0">
                                <div class="input-group">
                                    <input type="text" id="filterIdentifier" class="form-control" placeholder="Search by identifier, denom, SR/ID, class...">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button" id="searchFilterBtn">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        <button class="btn btn-secondary" type="button" id="clearFilterBtn">
                                            <i class="fas fa-times"></i> Clear
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7 text-right">
                            <span class="badge badge-info" id="filterBadge" style="display:none;">
                                Filtered by: <span id="filterValue"></span>
                            </span>
                            <span class="text-muted small ml-2">Total Points: <strong>{{ $deadWeightStandard->weightDetails->count() }}</strong></span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0" id="weightDetailsTable">
                            <thead class="thead-dark text-nowrap">
                            <tr>
                                <th style="width: 45px;">No.</th>
                                <th>UUC Denomination</th>
                                <th>Weight</th>
                                <th>Unit</th>
                                <th>L.C. Std Balance</th>
                                <th>Std. Value Current(g)</th>
                                <th>Std. Unc Current(g)</th>
                                <th>Std. Value Previous(g)</th>
                                <th>Drift</th>
                                <th>Class</th>
                                <th>SR/ID</th>
                                <th>CMC</th>
                                <th style="width: 90px;">Actions</th>
                            </tr>
                            </thead>
                            <tbody id="weightDetailsBody">
                            @forelse($deadWeightStandard->weightDetails as $index => $detail)
                                <tr id="detail-row-{{ $detail->id }}" class="weight-detail-row"
                                    data-search="{{ strtolower($detail->identifier . ' ' . $detail->denomination . ' ' . $detail->class . ' ' . $detail->sr_id) }}">
                                    <td class="text-center font-weight-bold">{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $detail->denomination !== null ? (float)$detail->denomination : $detail->weight }}</strong>
                                        <div class="text-muted small">{{ $detail->identifier }}</div>
                                    </td>
                                    <td>{{ (float)$detail->weight }}</td>
                                    <td><span class="badge badge-light border">{{ $detail->weight_unit }}</span></td>
                                    <td><code>{{ $detail->lc_std_balance ?? '-' }}</code></td>
                                    <td>
                                        @if($detail->std_value_current !== null)
                                            <span class="font-weight-bold text-dark">{{ number_format((float)$detail->std_value_current, 6, '.', '') }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($detail->std_unc_current !== null)
                                            <span>{{ number_format((float)$detail->std_unc_current, 6, '.', '') }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($detail->std_value_previous !== null)
                                            <span>{{ number_format((float)$detail->std_value_previous, 6, '.', '') }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="{{ ($detail->drift ?? 0) < 0 ? 'text-danger font-weight-bold' : (($detail->drift ?? 0) > 0 ? 'text-success font-weight-bold' : 'text-muted') }}">
                                        @if($detail->drift !== null)
                                            {{ ($detail->drift > 0 ? '+' : '') . number_format((float)$detail->drift, 6, '.', '') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($detail->class)
                                            <span class="badge badge-primary">{{ $detail->class }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td><small class="text-secondary font-weight-bold">{{ $detail->sr_id ?? '-' }}</small></td>
                                    <td><small class="text-muted">{{ $detail->cmc ?? '-' }}</small></td>
                                    <td class="text-nowrap text-center">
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
                                    <td colspan="13" class="text-center py-4">
                                        <div class="alert alert-warning mb-0 d-inline-block">
                                            <i class="fas fa-exclamation-triangle mr-1"></i> No weight details found for this standard.
                                            <button type="button" class="btn btn-link p-0 ml-1 font-weight-bold" data-toggle="modal" data-target="#addWeightModal">Click here</button> to add weight details.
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
    <div class="modal fade" id="addWeightModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content shadow border-0" style="border-radius: 12px;">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-plus-circle mr-1"></i> Add Weight Detail for {{ $deadWeightStandard->sr_id_no }}
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">×</button>
                </div>
                <form id="addWeightForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="identifier" class="font-weight-bold">Identifier / Label *</label>
                                    <input type="text" name="identifier" id="identifier" class="form-control" placeholder="e.g., 6667/PCSL_MS_05 1mg" required>
                                    <small class="text-danger error-identifier"></small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="denomination" class="font-weight-bold">Denomination</label>
                                    <input type="number" step="0.0000000001" name="denomination" id="denomination" class="form-control" placeholder="e.g., 0.001, 200">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="class" class="font-weight-bold">Class</label>
                                    <select name="class" id="class" class="form-control">
                                        <option value="">Select Class</option>
                                        <option value="E1" {{ $deadWeightStandard->class == 'E1' ? 'selected' : '' }}>E1</option>
                                        <option value="E2" {{ $deadWeightStandard->class == 'E2' ? 'selected' : '' }}>E2</option>
                                        <option value="F1" {{ $deadWeightStandard->class == 'F1' ? 'selected' : '' }}>F1</option>
                                        <option value="F2" {{ $deadWeightStandard->class == 'F2' ? 'selected' : '' }}>F2</option>
                                        <option value="M1" {{ $deadWeightStandard->class == 'M1' ? 'selected' : '' }}>M1</option>
                                        <option value="M2">M2</option>
                                        <option value="M3" {{ $deadWeightStandard->class == 'M3' ? 'selected' : '' }}>M3</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="weight" class="font-weight-bold">Weight Value *</label>
                                    <input type="number" step="0.0000000001" name="weight" id="weight" class="form-control" placeholder="Weight numeric" required>
                                    <small class="text-danger error-weight"></small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="weight_unit" class="font-weight-bold">Unit *</label>
                                    <select name="weight_unit" id="weight_unit" class="form-control" required>
                                        <option value="g" selected>g (Gram)</option>
                                        <option value="mg">mg (Milligram)</option>
                                        <option value="kg">kg (Kilogram)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="lc_std_balance" class="font-weight-bold">L.C. Std Balance</label>
                                    <input type="text" name="lc_std_balance" id="lc_std_balance" class="form-control" placeholder="e.g., 1.0E-5 or 0.00001">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="std_value_current" class="font-weight-bold">Std. Value Current (g)</label>
                                    <input type="number" step="0.0000000001" name="std_value_current" id="std_value_current" class="form-control drift-input" placeholder="Current certificate value">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="std_unc_current" class="font-weight-bold">Std. Unc Current (g)</label>
                                    <input type="number" step="0.0000000001" name="std_unc_current" id="std_unc_current" class="form-control" placeholder="Current uncertainty">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="std_value_previous" class="font-weight-bold">Std. Value Previous (g)</label>
                                    <input type="number" step="0.0000000001" name="std_value_previous" id="std_value_previous" class="form-control drift-input" placeholder="Previous report value">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="drift_display" class="font-weight-bold">Drift (Auto Calculated)</label>
                                    <input type="text" id="drift_display" class="form-control bg-light font-weight-bold" readonly placeholder="Auto calculated">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="sr_id" class="font-weight-bold">SR/ID</label>
                                    <input type="text" name="sr_id" id="sr_id" class="form-control" value="{{ $deadWeightStandard->sr_id_no }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cmc" class="font-weight-bold">CMC</label>
                                    <input type="text" name="cmc" id="cmc" class="form-control" placeholder="e.g., 6.0E-6">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addWeightSubmitBtn">
                            <i class="fas fa-save mr-1"></i> Save Weight Detail
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Weight Detail Modal -->
    <div class="modal fade" id="editWeightModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content shadow border-0" style="border-radius: 12px;">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-edit mr-1"></i> Edit Weight Detail
                    </h5>
                    <button type="button" class="close text-dark" data-dismiss="modal">×</button>
                </div>
                <form id="editWeightForm">
                    @csrf
                    <input type="hidden" id="edit_detail_id" name="detail_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_identifier" class="font-weight-bold">Identifier / Label *</label>
                                    <input type="text" name="identifier" id="edit_identifier" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_denomination" class="font-weight-bold">Denomination</label>
                                    <input type="number" step="0.0000000001" name="denomination" id="edit_denomination" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="edit_class" class="font-weight-bold">Class</label>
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

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_weight" class="font-weight-bold">Weight Value *</label>
                                    <input type="number" step="0.0000000001" name="weight" id="edit_weight" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_weight_unit" class="font-weight-bold">Unit *</label>
                                    <select name="weight_unit" id="edit_weight_unit" class="form-control" required>
                                        <option value="g">g (Gram)</option>
                                        <option value="mg">mg (Milligram)</option>
                                        <option value="kg">kg (Kilogram)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_lc_std_balance" class="font-weight-bold">L.C. Std Balance</label>
                                    <input type="text" name="lc_std_balance" id="edit_lc_std_balance" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_std_value_current" class="font-weight-bold">Std. Value Current (g)</label>
                                    <input type="number" step="0.0000000001" name="std_value_current" id="edit_std_value_current" class="form-control edit-drift-input">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_std_unc_current" class="font-weight-bold">Std. Unc Current (g)</label>
                                    <input type="number" step="0.0000000001" name="std_unc_current" id="edit_std_unc_current" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_std_value_previous" class="font-weight-bold">Std. Value Previous (g)</label>
                                    <input type="number" step="0.0000000001" name="std_value_previous" id="edit_std_value_previous" class="form-control edit-drift-input">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_drift_display" class="font-weight-bold">Drift (Auto)</label>
                                    <input type="text" id="edit_drift_display" class="form-control bg-light font-weight-bold" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_sr_id" class="font-weight-bold">SR/ID</label>
                                    <input type="text" name="sr_id" id="edit_sr_id" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_cmc" class="font-weight-bold">CMC</label>
                                    <input type="text" name="cmc" id="edit_cmc" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning font-weight-bold" id="editWeightSubmitBtn">
                            <i class="fas fa-save mr-1"></i> Update Weight Detail
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Import CSV Modal -->
    <div class="modal fade" id="importCsvModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content shadow border-0" style="border-radius: 12px;">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-file-upload mr-1"></i> Import Weight Details CSV
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">×</button>
                </div>
                <form id="importCsvForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="csv_file" class="font-weight-bold">Choose CSV File *</label>
                            <input type="file" name="csv_file" id="csv_file" class="form-control-file border p-2 rounded" accept=".csv,.txt" required>
                            <small class="text-muted d-block mt-1">Must be formatted matching the standard weight template (.csv).</small>
                        </div>
                        <div class="custom-control custom-checkbox mt-2">
                            <input type="checkbox" class="custom-control-input" id="skip_first_row" name="skip_first_row" checked>
                            <label class="custom-control-label" for="skip_first_row">Skip First Row (Headers)</label>
                        </div>
                        <div class="alert alert-light border mt-3 small mb-0">
                            <strong>Expected CSV format:</strong><br>
                            <code>No, Denomination, LC, Std Current, Unc, Std Prev, Class, SR/ID, CMC</code>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="importSubmitBtn">
                            <i class="fas fa-upload mr-1"></i> Upload & Import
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
            // Live drift calculator for Add form
            $('.drift-input').on('input', function() {
                calculateDrift('#std_value_current', '#std_value_previous', '#drift_display');
            });

            // Live drift calculator for Edit form
            $('.edit-drift-input').on('input', function() {
                calculateDrift('#edit_std_value_current', '#edit_std_value_previous', '#edit_drift_display');
            });

            function calculateDrift(currentSelector, previousSelector, displaySelector) {
                const current = parseFloat($(currentSelector).val());
                const previous = parseFloat($(previousSelector).val());

                if (!isNaN(current) && !isNaN(previous)) {
                    const drift = current - previous;
                    const formatted = drift.toFixed(6);
                    $(displaySelector).val((drift > 0 ? '+' : '') + formatted);
                    if (drift < 0) {
                        $(displaySelector).removeClass('text-success text-dark').addClass('text-danger');
                    } else if (drift > 0) {
                        $(displaySelector).removeClass('text-danger text-dark').addClass('text-success');
                    } else {
                        $(displaySelector).removeClass('text-danger text-success').addClass('text-dark');
                    }
                } else {
                    $(displaySelector).val('').removeClass('text-danger text-success').addClass('text-dark');
                }
            }

            // Client-side quick filter
            function applyFilter() {
                const term = $('#filterIdentifier').val().toLowerCase().trim();
                if (term === '') {
                    $('.weight-detail-row').show();
                    $('#filterBadge').hide();
                    return;
                }

                $('#filterValue').text(term);
                $('#filterBadge').show();

                $('.weight-detail-row').each(function() {
                    const searchData = $(this).data('search') || '';
                    if (searchData.indexOf(term) !== -1) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            }

            $('#filterIdentifier').on('keyup', applyFilter);
            $('#searchFilterBtn').on('click', applyFilter);
            $('#clearFilterBtn').on('click', function() {
                $('#filterIdentifier').val('');
                applyFilter();
            });

            // Add Weight Detail AJAX
            $('#addWeightForm').on('submit', function(e) {
                e.preventDefault();

                const submitBtn = $('#addWeightSubmitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    url: '{{ route("standards.dead-weight-200g.weight-details.store", $deadWeightStandard->id) }}',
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
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save Weight Detail');
                        Swal.fire('Error!', xhr.responseJSON?.message || 'Failed to save weight detail!', 'error');
                    }
                });
            });

            // Edit Weight Detail - Load Data
            window.editWeightDetail = function(detailId) {
                $.ajax({
                    url: `{{ url('/standards/dead-weight-200g/weight-details') }}/${detailId}`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            const data = response.data;
                            $('#edit_detail_id').val(data.id);
                            $('#edit_identifier').val(data.identifier);
                            $('#edit_denomination').val(data.denomination !== null ? data.denomination : '');
                            $('#edit_class').val(data.class || '');
                            $('#edit_weight').val(data.weight);
                            $('#edit_weight_unit').val(data.weight_unit || 'g');
                            $('#edit_lc_std_balance').val(data.lc_std_balance || '');
                            $('#edit_std_value_current').val(data.std_value_current !== null ? data.std_value_current : '');
                            $('#edit_std_unc_current').val(data.std_unc_current !== null ? data.std_unc_current : '');
                            $('#edit_std_value_previous').val(data.std_value_previous !== null ? data.std_value_previous : '');
                            $('#edit_sr_id').val(data.sr_id || '');
                            $('#edit_cmc').val(data.cmc || '');

                            calculateDrift('#edit_std_value_current', '#edit_std_value_previous', '#edit_drift_display');
                            $('#editWeightModal').modal('show');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to load weight detail!', 'error');
                    }
                });
            };

            // Update Weight Detail AJAX
            $('#editWeightForm').on('submit', function(e) {
                e.preventDefault();

                const detailId = $('#edit_detail_id').val();
                const submitBtn = $('#editWeightSubmitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: `{{ url('/standards/dead-weight-200g/weight-details') }}/${detailId}`,
                    type: 'POST',
                    data: $(this).serialize() + '&_method=PUT',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Update Weight Detail');
                        Swal.fire('Error!', xhr.responseJSON?.message || 'Update failed!', 'error');
                    }
                });
            });

            // Delete Weight Detail
            window.confirmDeleteDetail = function(detailId, identifier) {
                Swal.fire({
                    title: 'Delete Weight Detail?',
                    text: `Are you sure you want to delete "${identifier}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ url('/standards/dead-weight-200g/weight-details') }}/${detailId}`,
                            type: 'POST',
                            data: {
                                _method: 'DELETE',
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: response.message,
                                        timer: 1500,
                                        showConfirmButton: false
                                    }).then(() => {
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

            // Import CSV AJAX
            $('#importCsvForm').on('submit', function(e) {
                e.preventDefault();

                const submitBtn = $('#importSubmitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Importing...');

                const formData = new FormData(this);

                $.ajax({
                    url: '{{ route("standards.dead-weight-200g.import-weight-details", $deadWeightStandard->id) }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Import Complete!',
                                text: response.message
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        submitBtn.prop('disabled', false).html('<i class="fas fa-upload mr-1"></i> Upload & Import');
                        Swal.fire('Import Error', xhr.responseJSON?.message || 'CSV Import failed!', 'error');
                    }
                });
            });
        });
    </script>
@endsection
