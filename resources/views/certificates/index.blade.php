{{-- resources/views/certificates/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Manage Calibration Certificates')

@section('admin')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />

    <style>
        .cert-manage-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .filter-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px 20px;
            margin-bottom: 22px;
        }
        .status-pill-btn {
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 12.5px;
            font-weight: 600;
            transition: all 0.2s;
            border: 1px solid transparent;
            margin-right: 6px;
            margin-bottom: 6px;
            display: inline-flex;
            align-items: center;
            text-decoration: none !important;
        }
        .status-pill-btn.active {
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        }
        .status-pill-all { background: #e2e8f0; color: #334155; }
        .status-pill-all.active { background: #334155; color: #ffffff; }
        .status-pill-draft { background: #fef3c7; color: #92400e; }
        .status-pill-draft.active { background: #d97706; color: #ffffff; }
        .status-pill-issued { background: #e0f2fe; color: #0369a1; }
        .status-pill-issued.active { background: #0284c7; color: #ffffff; }
        .status-pill-approved { background: #dcfce7; color: #166534; }
        .status-pill-approved.active { background: #16a34a; color: #ffffff; }

        .table th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 12.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-top: none;
            vertical-align: middle;
        }
        .table td {
            vertical-align: middle;
            font-size: 13px;
        }
        .select2-container--bootstrap4 .select2-selection {
            border-radius: 6px;
            height: calc(1.5em + .75rem + 2px) !important;
        }
    </style>

    <div class="content-header pt-3 pb-2">
        <div class="container-fluid">
            <!-- Header with Quick Actions -->
            <div class="cert-manage-header d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1 class="h3 font-weight-bold text-dark mb-1" style="font-size: 22px;">
                        <i class="fas fa-certificate text-primary mr-2"></i> Manage Calibration Certificates
                    </h1>
                    <p class="text-muted small mb-0">
                        View, search, filter, download, and manage all issued calibration certificates across all parameters.
                    </p>
                </div>
                <div class="d-flex flex-wrap align-items-center mt-2 mt-md-0 gap-2">
                    <a href="{{ route('certificates.home') }}" class="btn btn-primary btn-sm font-weight-bold mr-2 shadow-sm">
                        <i class="fas fa-plus-circle mr-1"></i> Add Certificate
                    </a>
                    <a href="{{ route('audit-logs.index', ['module' => 'Certificates']) }}" class="btn btn-outline-dark btn-sm font-weight-bold shadow-sm">
                        <i class="fas fa-history mr-1"></i> Audit Logs
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <!-- Status Quick Filter Pills -->
            <div class="d-flex align-items-center flex-wrap mb-3">
                <a href="{{ route('certificates.index', array_merge(request()->except('status', 'page'))) }}" 
                   class="status-pill-btn status-pill-all {{ !request('status') || request('status') == 'all' ? 'active' : '' }}">
                    <i class="fas fa-layer-group mr-1"></i> All Status ({{ $totalCount ?? 0 }})
                </a>
                <a href="{{ route('certificates.index', array_merge(request()->except('page'), ['status' => 'draft'])) }}" 
                   class="status-pill-btn status-pill-draft {{ request('status') == 'draft' ? 'active' : '' }}">
                    <i class="fas fa-file-alt mr-1"></i> Draft ({{ $draftCount ?? 0 }})
                </a>
                <a href="{{ route('certificates.index', array_merge(request()->except('page'), ['status' => 'issued'])) }}" 
                   class="status-pill-btn status-pill-issued {{ request('status') == 'issued' ? 'active' : '' }}">
                    <i class="fas fa-paper-plane mr-1"></i> Issued ({{ $issuedCount ?? 0 }})
                </a>
                <a href="{{ route('certificates.index', array_merge(request()->except('page'), ['status' => 'approved'])) }}" 
                   class="status-pill-btn status-pill-approved {{ request('status') == 'approved' ? 'active' : '' }}">
                    <i class="fas fa-check-circle mr-1"></i> Approved ({{ $approvedCount ?? 0 }})
                </a>
            </div>

            <!-- Advanced Filter Card -->
            <div class="filter-card shadow-sm">
                <form method="GET" action="{{ route('certificates.index') }}" id="filterForm">
                    <div class="row align-items-end">
                        
                        <!-- 1. Search Box -->
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <label class="font-weight-bold small text-dark mb-1">
                                <i class="fas fa-search text-muted mr-1"></i> Search Keyword
                            </label>
                            <div class="input-group">
                                <input type="text" name="search" id="searchInput" class="form-control" 
                                       placeholder="Certificate #, equipment, SR/ID..." 
                                       value="{{ request('search') }}">
                                @if(request('search'))
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary" id="clearSearchOnlyBtn" title="Clear Search">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- 2. Filter by Company (Searchable Dropdown) -->
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <label class="font-weight-bold small text-dark mb-1">
                                <i class="fas fa-building text-muted mr-1"></i> Filter by Company
                            </label>
                            <select name="company_id" id="companySelect" class="form-control select2" style="width: 100%;">
                                <option value="all">-- All Companies --</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- 3. Filter by Date Range (From & To) -->
                        <div class="col-lg-2 col-md-3 col-6 mb-3 mb-lg-0">
                            <label class="font-weight-bold small text-dark mb-1">
                                <i class="far fa-calendar-alt text-muted mr-1"></i> Date From
                            </label>
                            <input type="date" name="date_from" id="dateFrom" class="form-control" 
                                   value="{{ request('date_from') }}">
                        </div>
                        <div class="col-lg-2 col-md-3 col-6 mb-3 mb-lg-0">
                            <label class="font-weight-bold small text-dark mb-1">
                                <i class="far fa-calendar-alt text-muted mr-1"></i> Date To
                            </label>
                            <input type="date" name="date_to" id="dateTo" class="form-control" 
                                   value="{{ request('date_to') }}">
                        </div>

                        <!-- 4. Per Page & Action Buttons -->
                        <div class="col-lg-2 col-md-12 text-right">
                            <input type="hidden" name="status" value="{{ request('status', 'all') }}">
                            <div class="d-flex justify-content-lg-end gap-2">
                                <button type="submit" class="btn btn-primary font-weight-bold flex-grow-1 flex-lg-grow-0">
                                    <i class="fas fa-filter mr-1"></i> Filter
                                </button>
                                <a href="{{ route('certificates.index') }}" class="btn btn-outline-secondary font-weight-bold ml-1" title="Reset All Filters">
                                    <i class="fas fa-undo"></i> Reset
                                </a>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

            <!-- Certificates List Card -->
            <div class="card shadow-sm border" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <div class="font-weight-bold text-dark" style="font-size: 15px;">
                        <i class="fas fa-list mr-1 text-primary"></i> Certificates Listing
                        <span class="badge badge-light border ml-1 font-weight-normal text-muted">
                            Total: {{ $certificates->total() }}
                        </span>
                    </div>

                    <!-- Per Page Selector in Header -->
                    <div class="d-flex align-items-center mt-2 mt-sm-0">
                        <label for="perPageSelect" class="small text-muted font-weight-bold mr-2 mb-0">Show per page:</label>
                        <select id="perPageSelect" class="form-control form-control-sm" style="width: 80px; display: inline-block;">
                            <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>
                </div>

                <div class="card-body p-0">
                    <!-- Desktop Table View -->
                    <div class="table-responsive d-none d-md-block">
                        <table class="table table-hover table-striped mb-0">
                            <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th>Certificate No.</th>
                                <th>Equipment / Details</th>
                                <th>Company / Customer</th>
                                <th>SR/ID No</th>
                                <th>Certificate Date</th>
                                <th>Valid Upto</th>
                                <th>Status</th>
                                <th style="width: 175px;" class="text-center">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($certificates as $index => $cert)
                                <tr>
                                    <td class="text-center font-weight-bold text-muted">
                                        {{ $certificates->firstItem() + $index }}
                                    </td>
                                    <td>
                                        <a href="{{ route('certificates.show', $cert->id) }}" class="font-weight-bold text-primary" style="font-size: 13.5px;">
                                            {{ $cert->certificate_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge badge-info px-2 py-1" style="font-size: 11px;">
                                            {{ $cert->equipment_description ?? 'Certificate' }}
                                        </span>
                                        @if($cert->model_no)
                                            <div class="text-muted small mt-1">Model: {{ $cert->model_no }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">
                                            {{ $cert->company->name ?? ($cert->customer_name ?? '—') }}
                                        </div>
                                        @if($cert->company_address)
                                            <div class="text-muted small text-truncate" style="max-width: 220px;" title="{{ $cert->company_address }}">
                                                {{ $cert->company_address }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-monospace font-weight-600">
                                            {{ $cert->sr_id_no ?? ($cert->balanceStandard->sr_id_no ?? '—') }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $cert->certificate_date ? $cert->certificate_date->format('d-M-Y') : ($cert->issue_date ? date('d-M-Y', strtotime($cert->issue_date)) : '—') }}
                                    </td>
                                    <td>
                                        @if($cert->next_calibration_date)
                                            <span class="badge badge-light border {{ $cert->next_calibration_date >= now() ? 'text-success' : 'text-danger' }}">
                                                {{ $cert->next_calibration_date->format('d-M-Y') }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $cert->status == 'approved' ? 'success' : ($cert->status == 'issued' ? 'info' : ($cert->status == 'draft' ? 'warning' : 'secondary')) }} px-2 py-1">
                                            {{ ucfirst($cert->status ?? 'Draft') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm shadow-sm" role="group">
                                            <a href="{{ route('certificates.show', $cert->id) }}" class="btn btn-info" title="View Full Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('certificates.download', $cert->id) }}?inline=1" target="_blank" class="btn btn-danger" title="Open PDF Preview">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <a href="{{ route('certificates.edit', $cert->id) }}" class="btn btn-warning" title="Edit Certificate">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('certificates.download', $cert->id) }}" class="btn btn-success" title="Download PDF File">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <button type="button" class="btn btn-dark view-cert-audit-btn" 
                                                    data-id="{{ $cert->id }}" 
                                                    data-cert-num="{{ $cert->certificate_number }}" 
                                                    title="View Individual Audit Trail">
                                                <i class="fas fa-history"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="confirmDelete({{ $cert->id }}, '{{ addslashes($cert->certificate_number) }}')" 
                                                    title="Delete Certificate">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-muted mb-2" style="font-size: 40px;">
                                            <i class="fas fa-folder-open text-black-50"></i>
                                        </div>
                                        <h5 class="font-weight-bold text-dark">No certificates found</h5>
                                        <p class="text-muted small mb-3">
                                            Try adjusting your search keyword, company filter, or date range.
                                        </p>
                                        <a href="{{ route('certificates.home') }}" class="btn btn-primary btn-sm font-weight-bold">
                                            <i class="fas fa-plus-circle mr-1"></i> Add New Certificate
                                        </a>
                                        <a href="{{ route('certificates.index') }}" class="btn btn-outline-secondary btn-sm font-weight-bold ml-2">
                                            <i class="fas fa-undo mr-1"></i> Clear Filters
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Card View -->
                    <div class="d-md-none mobile-card-list p-2">
                        @forelse($certificates as $index => $cert)
                            <div class="mobile-record-card">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div style="min-width: 0;">
                                        <a href="{{ route('certificates.show', $cert->id) }}" class="font-weight-bold text-primary d-block" style="font-size: 15px;">
                                            {{ $cert->certificate_number }}
                                        </a>
                                        <span class="badge badge-info mt-1" style="font-size: 11px;">
                                            {{ $cert->equipment_description ?? 'Certificate' }}
                                        </span>
                                        @if($cert->model_no)
                                            <small class="text-muted d-block mt-1">Model: {{ $cert->model_no }}</small>
                                        @endif
                                    </div>
                                    <span class="badge badge-{{ $cert->status == 'approved' ? 'success' : ($cert->status == 'issued' ? 'info' : ($cert->status == 'draft' ? 'warning' : 'secondary')) }} px-2 py-1 ml-2">
                                        {{ ucfirst($cert->status ?? 'Draft') }}
                                    </span>
                                </div>

                                <div class="mb-2" style="font-size: 13px;">
                                    <div class="font-weight-bold text-dark">
                                        <i class="fas fa-building text-muted mr-1"></i> {{ $cert->company->name ?? ($cert->customer_name ?? '—') }}
                                    </div>
                                    <div class="d-flex flex-wrap text-muted small mt-1" style="gap: 8px 14px;">
                                        <span><strong>SR/ID:</strong> {{ $cert->sr_id_no ?? ($cert->balanceStandard->sr_id_no ?? '—') }}</span>
                                        <span><strong>Date:</strong> {{ $cert->certificate_date ? $cert->certificate_date->format('d-M-Y') : ($cert->issue_date ? date('d-M-Y', strtotime($cert->issue_date)) : '—') }}</span>
                                        @if($cert->next_calibration_date)
                                            <span>
                                                <strong>Valid:</strong>
                                                <span class="{{ $cert->next_calibration_date >= now() ? 'text-success' : 'text-danger' }} font-weight-bold">
                                                    {{ $cert->next_calibration_date->format('d-M-Y') }}
                                                </span>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mobile-card-actions d-flex flex-wrap" style="gap: 6px;">
                                    <a href="{{ route('certificates.show', $cert->id) }}" class="btn btn-sm btn-info flex-fill" title="View Full Details">
                                        <i class="fas fa-eye mr-1"></i> View
                                    </a>
                                    <a href="{{ route('certificates.download', $cert->id) }}?inline=1" target="_blank" class="btn btn-sm btn-danger flex-fill" title="Open PDF Preview">
                                        <i class="fas fa-file-pdf mr-1"></i> PDF
                                    </a>
                                    <a href="{{ route('certificates.edit', $cert->id) }}" class="btn btn-sm btn-warning" title="Edit Certificate">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('certificates.download', $cert->id) }}" class="btn btn-sm btn-success" title="Download PDF File">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-dark view-cert-audit-btn"
                                            data-id="{{ $cert->id }}"
                                            data-cert-num="{{ $cert->certificate_number }}"
                                            title="View Individual Audit Trail">
                                        <i class="fas fa-history"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            onclick="confirmDelete({{ $cert->id }}, '{{ addslashes($cert->certificate_number) }}')"
                                            title="Delete Certificate">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 px-3">
                                <div class="text-muted mb-2" style="font-size: 36px;">
                                    <i class="fas fa-folder-open text-black-50"></i>
                                </div>
                                <h5 class="font-weight-bold text-dark">No certificates found</h5>
                                <p class="text-muted small mb-3">
                                    Try adjusting your search keyword, company filter, or date range.
                                </p>
                                <a href="{{ route('certificates.home') }}" class="btn btn-primary btn-sm font-weight-bold">
                                    <i class="fas fa-plus-circle mr-1"></i> Add New Certificate
                                </a>
                                <a href="{{ route('certificates.index') }}" class="btn btn-outline-secondary btn-sm font-weight-bold ml-1">
                                    <i class="fas fa-undo mr-1"></i> Clear Filters
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Pagination Footer -->
                @if($certificates->hasPages() || $certificates->total() > 0)
                    <div class="card-footer bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="text-muted small mb-2 mb-md-0 font-weight-600">
                                Showing {{ $certificates->firstItem() ?? 0 }} to {{ $certificates->lastItem() ?? 0 }} of {{ $certificates->total() }} certificates
                            </div>
                            <div>
                                {{ $certificates->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </section>

    <!-- Certificate Audit Modal -->
    <div class="modal fade" id="certAuditModal" tabindex="-1" role="dialog" aria-labelledby="certAuditModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border-radius: 10px; overflow: hidden;">
                <div class="modal-header bg-dark text-white py-2 px-3">
                    <h5 class="modal-title font-weight-bold mb-0" id="certAuditModalLabel" style="font-size: 14px;">
                        <i class="fas fa-history text-danger mr-2"></i> Individual Certificate Audit Trail: <span id="modalCertNumber" class="text-warning"></span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-3 bg-light" id="certAuditModalBody" style="max-height: 520px; overflow-y: auto;">
                </div>
                <div class="modal-footer bg-white py-2 d-flex justify-content-between">
                    <a href="#" id="modalFullAuditLink" class="btn btn-sm btn-outline-primary font-weight-bold" target="_blank">
                        <i class="fas fa-external-link-alt mr-1"></i> Open in Full Audit Log System
                    </a>
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Select2 & Filter Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Searchable Company Select2
            $('#companySelect').select2({
                theme: 'bootstrap4',
                placeholder: '-- All Companies --',
                allowClear: true
            });

            // Per page dropdown auto-submit
            $('#perPageSelect').on('change', function() {
                let perPage = $(this).val();
                let url = new URL(window.location.href);
                url.searchParams.set('per_page', perPage);
                url.searchParams.delete('page');
                window.location.href = url.toString();
            });

            // Clear search only button
            $('#clearSearchOnlyBtn').on('click', function() {
                let url = new URL(window.location.href);
                url.searchParams.delete('search');
                url.searchParams.delete('page');
                window.location.href = url.toString();
            });
        });

        function confirmDelete(id, certNumber) {
            Swal.fire({
                title: 'Are you sure?',
                text: `Delete certificate "${certNumber}"? This action cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/certificates/${id}`;
                    form.innerHTML = `@csrf @method('DELETE')`;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Individual Certificate Audit Modal
        $(document).on('click', '.view-cert-audit-btn', function() {
            const certId = $(this).data('id');
            const certNum = $(this).data('cert-num');

            $('#modalCertNumber').text(certNum || `#${certId}`);
            $('#modalFullAuditLink').attr('href', `/audit-logs?search=${encodeURIComponent(certNum || '')}`);
            $('#certAuditModalBody').html(`
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-spinner fa-spin fa-2x mb-2 text-primary"></i>
                    <div>Fetching individual audit trail...</div>
                </div>
            `);
            $('#certAuditModal').modal('show');

            $.ajax({
                url: `/certificates/${certId}/audit-logs`,
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.logs && response.logs.length > 0) {
                        let html = `
                            <div class="card shadow-none border mb-3 bg-white">
                                <div class="card-body p-2 d-flex justify-content-between align-items-center flex-wrap" style="font-size: 12px;">
                                    <div><strong>Company:</strong> ${response.certificate.company_name}</div>
                                    <div><strong>Status:</strong> <span class="badge badge-success">${response.certificate.status}</span></div>
                                    <div><strong>Created:</strong> ${response.certificate.created_at}</div>
                                </div>
                            </div>
                            <div class="timeline timeline-inverse mb-0">
                        `;

                        const actMap = {
                            'Created': { bg: 'bg-success', icon: 'fa-plus-circle' },
                            'Updated': { bg: 'bg-primary', icon: 'fa-edit' },
                            'Downloaded': { bg: 'bg-info', icon: 'fa-file-download' },
                            'Printed': { bg: 'bg-secondary', icon: 'fa-print' },
                            'Viewed': { bg: 'bg-dark', icon: 'fa-eye' },
                            'Deleted': { bg: 'bg-danger', icon: 'fa-trash' },
                            'Status Changed': { bg: 'bg-warning', icon: 'fa-exchange-alt' }
                        };

                        response.logs.forEach(function(log) {
                            const act = actMap[log.action] || { bg: 'bg-info', icon: 'fa-info-circle' };
                            let propHtml = '';
                            if (log.properties && Object.keys(log.properties).length > 0) {
                                propHtml = '<div class="mt-1 p-1 bg-light rounded text-monospace" style="font-size: 10.5px;">';
                                for (let [k, v] of Object.entries(log.properties)) {
                                    propHtml += `<span class="badge badge-light border mr-1 mb-1"><strong>${k}:</strong> ${typeof v === 'object' ? JSON.stringify(v) : v}</span>`;
                                }
                                propHtml += '</div>';
                            }

                            html += `
                                <div>
                                    <i class="fas ${act.icon} ${act.bg}"></i>
                                    <div class="timeline-item shadow-none border bg-white" style="border-radius: 6px;">
                                        <span class="time font-weight-bold text-muted" style="font-size: 11px;">
                                            <i class="far fa-clock mr-1"></i> ${log.created_at} (${log.time_ago})
                                        </span>
                                        <h3 class="timeline-header" style="font-size: 12.5px; border-bottom: 1px dashed #e2e8f0; padding-bottom: 4px;">
                                            <span class="badge ${act.bg} mr-1">${log.action}</span>
                                            <strong>${log.user_name}</strong>
                                        </h3>
                                        <div class="timeline-body py-1 text-dark" style="font-size: 12px;">
                                            ${log.description}
                                            ${propHtml}
                                        </div>
                                        <div class="timeline-footer py-1 px-2 bg-light border-top d-flex justify-content-between" style="font-size: 10.5px; color: #64748b;">
                                            <span><i class="fas fa-network-wired mr-1"></i> IP: ${log.ip_address}</span>
                                            <span><i class="fas fa-tag mr-1"></i> ${log.module}</span>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });

                        html += `
                            <div>
                                <i class="far fa-clock bg-gray"></i>
                            </div>
                        </div>`;

                        $('#certAuditModalBody').html(html);
                    } else {
                        $('#certAuditModalBody').html(`
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-history fa-2x mb-2 text-secondary d-block"></i>
                                No audit events logged for this certificate yet.
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#certAuditModalBody').html(`
                        <div class="alert alert-danger mb-0">
                            <i class="fas fa-exclamation-circle mr-1"></i> Failed to fetch audit trail for this certificate.
                        </div>
                    `);
                }
            });
        });
    </script>
@endsection
