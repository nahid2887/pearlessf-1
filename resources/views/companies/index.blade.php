@extends('admin.admin_dashboard')
@section('title')
    Companies
@endsection

@section('admin')

    <!-- Content Wrapper. Contains page content -->
{{--    <div class="content-wrapper">--}}
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h1 class="card-title">Company Management</h1>
                        <div class="d-flex gap-2">
                            <!-- Add New Company Button -->
                            <a href="{{ route('companies.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus"></i> Add New Company
                            </a>

                            <!-- Export Dropdown -->
                            <div class="dropdown mr-2">
                                <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-download"></i> Export
                                </button>
                                <div class="dropdown-menu" aria-labelledby="exportDropdown">
                                    <a class="dropdown-item" href="{{ route('companies.export.csv') }}">
                                        <i class="fas fa-file-csv"></i> Export as CSV
                                    </a>
                                    <a class="dropdown-item" href="{{ route('companies.export.pdf') }}">
                                        <i class="fas fa-file-pdf"></i> Export as PDF
                                    </a>
                                </div>
                            </div>

                            <!-- Import Button -->
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#importModal">
                                <i class="fas fa-upload"></i> Import CSV
                            </button>

                            <!-- Payment Status Filter -->
                            <div class="dropdown mr-2">
                                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" id="paymentStatusFilter" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-filter"></i>
                                    @if(request('payment_status'))
                                        Payment: {{ ucfirst(request('payment_status')) }}
                                    @else
                                        Filter by Payment
                                    @endif
                                </button>
                                <div class="dropdown-menu" aria-labelledby="paymentStatusFilter">
                                    <a class="dropdown-item" href="{{ route('companies.index') }}">All</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('companies.index', ['payment_status' => 'paid']) }}">Paid</a>
                                    <a class="dropdown-item" href="{{ route('companies.index', ['payment_status' => 'pending']) }}">Pending</a>
                                    <a class="dropdown-item" href="{{ route('companies.index', ['payment_status' => 'partial']) }}">Partial</a>
                                    <a class="dropdown-item" href="{{ route('companies.index', ['payment_status' => 'not_paid']) }}">Not Paid</a>
                                </div>
                            </div>

                            <!-- Search Box -->
                            <div class="input-group input-group-sm" style="width: 300px;">
                                <input type="text" id="searchInput" class="form-control" placeholder="Search by name, email, phone, city..." value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button type="button" id="searchBtn" class="btn btn-info">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <button type="button" id="clearSearchBtn" class="btn btn-secondary" style="display: {{ request('search') ? 'inline-block' : 'none' }}">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- View Toggle Buttons -->
                            <div class="btn-group">
                                <button type="button" id="gridViewBtn" class="btn btn-primary btn-sm active">
                                    <i class="fas fa-th-large"></i> Grid View
                                </button>
                                <button type="button" id="listViewBtn" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-list"></i> List View
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Import Modal -->
        <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white" id="importModalLabel">
                            <i class="fas fa-upload"></i> Import Companies from CSV
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('companies.import.csv') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Instructions:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Download the sample CSV file to see the correct format</li>
                                    <li>File must be in CSV format (.csv)</li>
                                    <li>Maximum file size: 5MB</li>
                                    <li>Required columns: name, email_primary, contact_primary</li>
                                    <li>Optional columns: house, city, zip_code, contact_alternative, email_alternative</li>
                                </ul>
                            </div>

                            <div class="form-group">
                                <label for="csv_file">Select CSV File <span class="text-danger">*</span></label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input @error('csv_file') is-invalid @enderror"
                                           id="csv_file" name="csv_file" accept=".csv" required>
                                    <label class="custom-file-label" for="csv_file">Choose file...</label>
                                    @error('csv_file')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                <a href="{{ route('companies.download.sample') }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-download"></i> Download Sample CSV Format
                                </a>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload"></i> Import Companies
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Payment Status Update Modal -->
        <div class="modal fade" id="paymentStatusModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">Update Payment Status</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="paymentStatusForm" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="payment_status">Select Payment Status</label>
                                <select name="payment_status" id="payment_status" class="form-control" required>
                                    <option value="pending">Pending</option>
                                    <option value="paid">Paid</option>
                                    <option value="partial">Partial</option>
                                    <option value="not_paid">Not Paid</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Status</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="card card-solid">
                <div class="card-body pb-0">
                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                <!-- Active Filters Display -->
                    @if(request('search') || request('payment_status'))
                        <div class="alert alert-info alert-dismissible fade show">
                            <i class="fas fa-filter"></i>
                            Active Filters:
                            @if(request('search'))
                                <strong>Search: "{{ request('search') }}"</strong>
                            @endif
                            @if(request('payment_status'))
                                @if(request('search')) & @endif
                                <strong>Payment Status: {{ ucfirst(request('payment_status')) }}</strong>
                            @endif
                            <a href="{{ route('companies.index') }}" class="btn btn-sm btn-warning float-right">
                                <i class="fas fa-times"></i> Clear All Filters
                            </a>
                        </div>
                @endif

                <!-- Grid View -->
                    <div id="gridView" class="row">
                        @forelse($companies as $company)
                            @php
                                $totalOrders = $company->orders->count();
                                $completedOrders = $company->orders->where('work_status', 'completed')->count();
                                $pendingOrders = $company->orders->where('work_status', 'ongoing')->count();
                                $pendingPayments = $company->orders->where('payment_status', 'pending')->count();
                                $lastCalibration = $company->orders->whereNotNull('calibrated_at')->sortByDesc('calibrated_at')->first();
                                $lastCalibrationDate = $lastCalibration ? $lastCalibration->calibrated_at->format('M d, Y') : 'N/A';
                            @endphp
                            <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column company-card">
                                <div class="card bg-light d-flex flex-fill">
                                    <div class="card-header text-muted border-bottom-0">
                                        <i class="fas fa-building"></i> Company Profile
                                        <span class="float-right">
                                        <span class="badge badge-info">ID: {{ $company->id }}</span>
                                    </span>
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-7">
                                                <h2 class="lead"><b>{{ $company->name }}</b></h2>
                                                <ul class="ml-4 mb-0 fa-ul text-muted">
                                                    <li class="small">
                                                        <span class="fa-li"><i class="fas fa-lg fa-envelope"></i></span>
                                                        Email: {{ $company->email_primary ?? 'N/A' }}
                                                    </li>
                                                    <li class="small">
                                                        <span class="fa-li"><i class="fas fa-lg fa-phone"></i></span>
                                                        Phone: {{ $company->contact_primary ?? 'N/A' }}
                                                    </li>
                                                    <li class="small">
                                                        <span class="fa-li"><i class="fas fa-lg fa-map-marker-alt"></i></span>
                                                        Address: {{ $company->full_address }}
                                                    </li>
                                                    <li class="small">
                                                        <span class="fa-li"><i class="fas fa-lg fa-chart-line"></i></span>
                                                        Total Orders: {{ $totalOrders }}
                                                    </li>
                                                    <li class="small">
                                                        <span class="fa-li"><i class="fas fa-lg fa-check-circle"></i></span>
                                                        Completed: {{ $completedOrders }}
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-5 text-center">
                                                @php
                                                    $companyLogo = $company && $company->logo ? asset('storage/' . $company->logo) : null;
                                                    $firstLetter = $company ? strtoupper(substr($company->name, 0, 1)) : 'C';
                                                @endphp

                                                @if($companyLogo && file_exists(public_path(str_replace('/storage/', '/storage/', parse_url($companyLogo, PHP_URL_PATH)))))
                                                    <div class="circular-frame mx-auto">
                                                        <img src="{{ $companyLogo }}" alt="{{ $company->name }}">
                                                    </div>
                                                @else
                                                    <div class="letter-avatar mx-auto">
                                                        {{ $firstLetter }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="text-right">
                                            <a href="{{ route('companies.show', $company->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $company->id }}, '{{ $company->name }}')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-warning text-center">
                                    <i class="fas fa-exclamation-triangle"></i> No companies found matching your criteria.
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- List View with Order Statistics -->
                    <div id="listView" style="display: none;">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                <tr>
                                    <th>Logo</th>
                                    <th>Company Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Total Orders</th>
                                    <th>Completed</th>
                                    <th>Pending Orders</th>
                                    <th>Pending Payments</th>
                                    <th>Last Calibration</th>
                                    <th>Payment Status</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($companies as $company)
                                    @php
                                        $totalOrders = $company->orders->count();
                                        $completedOrders = $company->orders->where('work_status', 'completed')->count();
                                        $pendingOrders = $company->orders->where('work_status', 'ongoing')->count();
                                        $pendingPayments = $company->orders->where('payment_status', 'pending')->count();
                                        $lastCalibration = $company->orders->whereNotNull('calibrated_at')->sortByDesc('calibrated_at')->first();
                                        $lastCalibrationDate = $lastCalibration ? $lastCalibration->calibrated_at->format('M d, Y') : 'N/A';
                                    @endphp
                                    <tr class="company-row">
                                        <td>
                                            @php
                                                $companyLogo = $company && $company->logo ? asset('storage/' . $company->logo) : null;
                                                $firstLetter = $company ? strtoupper(substr($company->name, 0, 1)) : 'C';
                                            @endphp

                                            @if($companyLogo && file_exists(public_path(str_replace('/storage/', '/storage/', parse_url($companyLogo, PHP_URL_PATH)))))
                                                <div class="circular-frame-sm">
                                                    <img src="{{ $companyLogo }}" alt="{{ $company->name }}">
                                                </div>
                                            @else
                                                <div class="letter-avatar-sm">
                                                    {{ $firstLetter }}
                                                </div>
                                            @endif
                                        </td>
                                        <td><strong>{{ $company->name }}</strong></td>
                                        <td>{{ $company->email_primary ?? 'N/A' }}</td>
                                        <td>{{ $company->contact_primary ?? 'N/A' }}</td>
                                        <td>{{ $company->full_address }}</td>
                                        <td><span class="badge badge-primary">{{ $totalOrders }}</span></td>
                                        <td><span class="badge badge-success">{{ $completedOrders }}</span></td>
                                        <td><span class="badge badge-warning">{{ $pendingOrders }}</span></td>
                                        <td><span class="badge badge-danger">{{ $pendingPayments }}</span></td>
                                        <td><span class="badge badge-info">{{ $lastCalibrationDate }}</span></td>
                                        <td>
                                            <div class="payment-status-container" data-company-id="{{ $company->id }}">
                                                <span class="payment-status-badge badge badge-{{ $company->payment_status === 'paid' ? 'success' : ($company->payment_status === 'pending' ? 'warning' : ($company->payment_status === 'partial' ? 'info' : 'danger')) }}">
                                                    {{ ucfirst($company->payment_status ?? 'Pending') }}
                                                </span>
                                                <button class="btn btn-xs btn-secondary ml-2 toggle-payment-status"
                                                        data-id="{{ $company->id }}"
                                                        data-status="{{ $company->payment_status ?? 'pending' }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ route('companies.show', $company->id) }}" class="btn btn-sm btn-primary" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $company->id }}, '{{ $company->name }}')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center">
                                            No companies found matching your criteria.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->

                <!-- Pagination -->
                @if($companies->hasPages())
                    <div class="card-footer clearfix">
                        <div class="d-flex justify-content-center">
                            {{ $companies->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
            @endif
            <!-- /.card-footer -->
            </div>
            <!-- /.card -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchBtn = document.getElementById('searchBtn');
            const clearSearchBtn = document.getElementById('clearSearchBtn');

            function performSearch() {
                const searchTerm = searchInput.value.trim();
                let url = '{{ route("companies.index") }}';
                const params = new URLSearchParams();

                // Preserve payment status filter
                const paymentStatus = '{{ request("payment_status") }}';
                if (paymentStatus) {
                    params.append('payment_status', paymentStatus);
                }

                if (searchTerm && searchTerm !== '') {
                    params.append('search', searchTerm);
                }

                const queryString = params.toString();
                if (queryString) {
                    window.location.href = url + '?' + queryString;
                } else {
                    window.location.href = url;
                }
            }

            if (searchBtn) {
                searchBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    performSearch();
                });
            }

            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        performSearch();
                    }
                });
            }

            if (clearSearchBtn) {
                clearSearchBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    let url = '{{ route("companies.index") }}';
                    const paymentStatus = '{{ request("payment_status") }}';
                    if (paymentStatus) {
                        url += '?payment_status=' + paymentStatus;
                    }
                    window.location.href = url;
                });
            }

            // View toggle functionality
            initViewToggle();
            loadViewPreference();

            // Payment status toggle
            $('.toggle-payment-status').on('click', function() {
                var companyId = $(this).data('id');
                var currentStatus = $(this).data('status');

                $('#payment_status').val(currentStatus);
                $('#paymentStatusForm').attr('action', '/companies/' + companyId + '/update-payment-status');
                $('#paymentStatusModal').modal('show');
            });

            // File input label update
            $('.custom-file-input').on('change', function() {
                var fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').html(fileName);
            });
        });

        function initViewToggle() {
            const gridViewBtn = document.getElementById('gridViewBtn');
            const listViewBtn = document.getElementById('listViewBtn');
            const gridView = document.getElementById('gridView');
            const listView = document.getElementById('listView');

            if (gridViewBtn && listViewBtn) {
                gridViewBtn.addEventListener('click', function() {
                    gridView.style.display = 'flex';
                    listView.style.display = 'none';
                    this.classList.add('active');
                    this.classList.remove('btn-secondary');
                    this.classList.add('btn-primary');
                    listViewBtn.classList.remove('active');
                    listViewBtn.classList.remove('btn-primary');
                    listViewBtn.classList.add('btn-secondary');
                    localStorage.setItem('companyViewPreference', 'grid');
                });

                listViewBtn.addEventListener('click', function() {
                    gridView.style.display = 'none';
                    listView.style.display = 'block';
                    this.classList.add('active');
                    this.classList.remove('btn-secondary');
                    this.classList.add('btn-primary');
                    gridViewBtn.classList.remove('active');
                    gridViewBtn.classList.remove('btn-primary');
                    gridViewBtn.classList.add('btn-secondary');
                    localStorage.setItem('companyViewPreference', 'list');
                });
            }
        }

        function loadViewPreference() {
            const savedView = localStorage.getItem('companyViewPreference');
            if (savedView === 'list') {
                const listViewBtn = document.getElementById('listViewBtn');
                if (listViewBtn) listViewBtn.click();
            } else {
                const gridViewBtn = document.getElementById('gridViewBtn');
                if (gridViewBtn) gridViewBtn.click();
            }
        }

        function confirmDelete(companyId, companyName) {
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete company: ${companyName}. This action cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/companies/${companyId}`;
                    form.innerHTML = `
                    @csrf
                    @method('DELETE')
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>

    <style>
        .table th {
            background-color: #f8f9fa;
            border-top: none;
            font-size: 12px;
        }

        .table td {
            vertical-align: middle;
            font-size: 12px;
        }

        .table-hover tbody tr:hover {
            background-color: #f5f5f5;
        }

        #gridView, #listView {
            transition: all 0.3s ease;
        }

        #gridView {
            display: flex;
            flex-wrap: wrap;
        }

        .company-card {
            display: flex !important;
        }

        .card.bg-light:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .circular-frame {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .circular-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .letter-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .circular-frame-sm {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .circular-frame-sm img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .letter-avatar-sm {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .pagination {
            margin-bottom: 0;
        }

        .page-link {
            color: #007bff;
        }

        .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
        }

        .gap-2 {
            gap: 10px;
        }

        .alert {
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .btn-group .btn {
            margin: 0 2px;
        }

        .card-footer .btn {
            margin: 0 2px;
        }

        .input-group-sm {
            width: 300px;
        }

        #searchInput:focus {
            border-color: #17a2b8;
            box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
        }

        .mx-auto {
            margin-left: auto !important;
            margin-right: auto !important;
        }

        .badge {
            padding: 4px 8px;
            font-size: 11px;
            border-radius: 3px;
        }

        .toggle-payment-status {
            cursor: pointer;
            padding: 2px 6px;
        }

        .custom-file-label::after {
            content: "Browse";
        }
    </style>

@endsection
