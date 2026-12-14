@extends('admin.admin_dashboard')
@section('title')
    Users
@endsection

@section('admin')

    <!-- Content Wrapper. Contains page content -->
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h1 class="card-title">User Management</h1>
                        <div class="d-flex gap-2">
                            <!-- Add New User Button -->
                            <a href="{{ route('users.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus"></i> Add New User
                            </a>

                            <!-- Search Box -->
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <input type="text" id="searchInput" class="form-control" placeholder="Search by name, email or phone..." value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button type="button" id="searchBtn" class="btn btn-info">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <button type="button" id="clearSearchBtn" class="btn btn-secondary" style="display: {{ request('search') ? 'inline-block' : 'none' }}">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Filter Dropdown -->
                            <div class="dropdown mr-2">
                                <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="filterDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-filter"></i> Filter by Role
                                </button>
                                <div class="dropdown-menu" aria-labelledby="filterDropdown">
                                    <a class="dropdown-item filter-btn {{ request('role') == 'all' || !request('role') ? 'active' : '' }}" href="javascript:void(0)" data-filter="all">
                                        <i class="fas fa-users"></i> All Users
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item filter-btn {{ request('role') == 'admin' ? 'active' : '' }}" href="javascript:void(0)" data-filter="admin">
                                        <i class="fas fa-user-shield"></i> Admin
                                    </a>
                                    <a class="dropdown-item filter-btn {{ request('role') == 'agent' ? 'active' : '' }}" href="javascript:void(0)" data-filter="agent">
                                        <i class="fas fa-user-tie"></i> Agent
                                    </a>
                                    <a class="dropdown-item filter-btn {{ request('role') == 'user' ? 'active' : '' }}" href="javascript:void(0)" data-filter="user">
                                        <i class="fas fa-user"></i> User
                                    </a>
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
                    @if(request('role') || request('search'))
                        <div class="alert alert-info alert-dismissible fade show">
                            <i class="fas fa-filter"></i>
                            Showing:
                            @if(request('role') && request('role') != 'all')
                                <strong>{{ ucfirst(request('role')) }}s</strong>
                            @endif
                            @if(request('search'))
                                @if(request('role')) & @endif
                                <strong>Search: "{{ request('search') }}"</strong>
                            @endif
                            <a href="{{ route('users.index') }}" class="btn btn-sm btn-warning float-right">
                                <i class="fas fa-times"></i> Clear All Filters
                            </a>
                        </div>
                @endif

                <!-- Grid View -->
                    <div id="gridView" class="row">
                        @forelse($users as $user)
                            <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column user-card" data-role="{{ $user->role }}">
                                <div class="card bg-light d-flex flex-fill">
                                    <div class="card-header text-muted border-bottom-0">
                                        {{ ucfirst($user->role) }}
                                        @if($user->role === 'admin')
                                            <span class="badge badge-danger float-right">Admin</span>
                                        @elseif($user->role === 'agent')
                                            <span class="badge badge-warning float-right">Agent</span>
                                        @else
                                            <span class="badge badge-info float-right">User</span>
                                        @endif
                                    </div>
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-7">
                                                <h2 class="lead"><b>{{ $user->name }}</b></h2>
                                                <p class="text-muted text-sm">
                                                    <b>Status: </b>
                                                    @if($user->status === 'active')
                                                        <span class="badge badge-success">Active</span>
                                                    @else
                                                        <span class="badge badge-danger">Inactive</span>
                                                    @endif
                                                </p>
                                                <ul class="ml-4 mb-0 fa-ul text-muted">
                                                    <li class="small">
                                                        <span class="fa-li"><i class="fas fa-lg fa-envelope"></i></span>
                                                        Email: {{ $user->email }}
                                                    </li>
                                                    <li class="small">
                                                        <span class="fa-li"><i class="fas fa-lg fa-building"></i></span>
                                                        Address: {{ $user->address ?? 'N/A' }}
                                                    </li>
                                                    <li class="small">
                                                        <span class="fa-li"><i class="fas fa-lg fa-phone"></i></span>
                                                        Phone #: {{ $user->phone ?? 'N/A' }}
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-5 text-center">
                                                @php
                                                    $userPhoto = $user && $user->photo ? asset('storage/' . $user->photo) : null;
                                                    $firstLetter = $user ? strtoupper(substr($user->name, 0, 1)) : 'U';
                                                @endphp

                                                @if($userPhoto && file_exists(public_path(str_replace('/storage/', '/storage/', parse_url($userPhoto, PHP_URL_PATH)))))
                                                    <div class="circular-frame mx-auto">
                                                        <img src="{{ $userPhoto }}" alt="{{ $user->name }}">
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
                                            <button type="button" class="btn btn-sm btn-primary" onclick="viewUser({{ $user->id }})">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm {{ $user->status === 'active' ? 'btn-secondary' : 'btn-success' }}" onclick="toggleStatus({{ $user->id }}, '{{ $user->name }}', '{{ $user->status }}')">
                                                @if($user->status === 'active')
                                                    <i class="fas fa-ban"></i> Deactivate
                                                @else
                                                    <i class="fas fa-check-circle"></i> Activate
                                                @endif
                                            </button>
                                            @if(Auth::user()->id !== $user->id)
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-warning text-center">
                                    <i class="fas fa-exclamation-triangle"></i> No users found matching your criteria.
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- List View -->
                    <div id="listView" style="display: none;">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($users as $user)
                                    <tr class="user-row" data-role="{{ $user->role }}">
                                        <td>
                                            @php
                                                $userPhoto = $user && $user->photo ? asset('storage/' . $user->photo) : null;
                                                $firstLetter = $user ? strtoupper(substr($user->name, 0, 1)) : 'U';
                                            @endphp

                                            @if($userPhoto && file_exists(public_path(str_replace('/storage/', '/storage/', parse_url($userPhoto, PHP_URL_PATH)))))
                                                <div class="circular-frame-sm">
                                                    <img src="{{ $userPhoto }}" alt="{{ $user->name }}">
                                                </div>
                                            @else
                                                <div class="letter-avatar-sm">
                                                    {{ $firstLetter }}
                                                </div>
                                            @endif
                                        </td>
                                        <td><strong>{{ $user->name }}</strong></td>
                                        <td>
                                            @if($user->role === 'admin')
                                                <span class="badge badge-danger">Admin</span>
                                            @elseif($user->role === 'agent')
                                                <span class="badge badge-warning">Agent</span>
                                            @else
                                                <span class="badge badge-info">User</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->status === 'active')
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone ?? 'N/A' }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-primary" onclick="viewUser({{ $user->id }})" title="View">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm {{ $user->status === 'active' ? 'btn-secondary' : 'btn-success' }}" onclick="toggleStatus({{ $user->id }}, '{{ $user->name }}', '{{ $user->status }}')" title="{{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                                @if($user->status === 'active')
                                                    <i class="fas fa-ban"></i>
                                                @else
                                                    <i class="fas fa-check-circle"></i>
                                                @endif
                                            </button>
                                            @if(Auth::user()->id !== $user->id)
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            No users found matching your criteria.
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
                @if($users->hasPages())
                    <div class="card-footer clearfix">
                        <div class="d-flex justify-content-center">
                            {{ $users->links('pagination::bootstrap-4') }}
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

    <!-- Modal Container -->
    <div id="userModalContainer"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Search and Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const searchBtn = document.getElementById('searchBtn');
            const clearSearchBtn = document.getElementById('clearSearchBtn');

            if (searchBtn) {
                searchBtn.addEventListener('click', function() {
                    performSearch();
                });
            }

            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        performSearch();
                    }
                });
            }

            if (clearSearchBtn) {
                clearSearchBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    performSearch();
                });
            }

            // Filter functionality
            const filterButtons = document.querySelectorAll('.filter-btn');
            filterButtons.forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const role = this.getAttribute('data-filter');
                    applyFilter(role);
                });
            });

            // View toggle functionality
            initViewToggle();

            // Load saved view preference
            loadViewPreference();
        });

        function performSearch() {
            const searchTerm = document.getElementById('searchInput').value;
            const currentRole = getCurrentRole();

            let url = '{{ route("users.index") }}?';
            const params = [];

            if (searchTerm && searchTerm.trim() !== '') {
                params.push('search=' + encodeURIComponent(searchTerm.trim()));
            }

            if (currentRole && currentRole !== 'all') {
                params.push('role=' + currentRole);
            }

            window.location.href = url + params.join('&');
        }

        function applyFilter(role) {
            const currentSearch = getCurrentSearch();

            let url = '{{ route("users.index") }}?';
            const params = [];

            if (role && role !== 'all') {
                params.push('role=' + role);
            }

            if (currentSearch && currentSearch !== '') {
                params.push('search=' + encodeURIComponent(currentSearch));
            }

            window.location.href = url + params.join('&');
        }

        function getCurrentRole() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('role');
        }

        function getCurrentSearch() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('search');
        }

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
                    localStorage.setItem('userViewPreference', 'grid');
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
                    localStorage.setItem('userViewPreference', 'list');
                });
            }
        }

        function loadViewPreference() {
            const savedView = localStorage.getItem('userViewPreference');
            if (savedView === 'list') {
                document.getElementById('listViewBtn').click();
            } else {
                document.getElementById('gridViewBtn').click();
            }
        }

        // View User in Modal Popup
        function viewUser(userId) {
            Swal.fire({
                title: 'Loading...',
                text: 'Please wait while we load user details',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: '/users/' + userId,
                type: 'GET',
                data: { ajax: 1 },
                success: function(response) {
                    Swal.close();
                    $('#userModal').remove();
                    $('body').append(response);
                    $('#userModal').modal('show');
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to load user details. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }

        // Delete confirmation with SweetAlert2 popup
        function confirmDelete(userId, userName) {
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete user: ${userName}. This action cannot be undone!`,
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
                    form.action = `/users/${userId}`;
                    form.innerHTML = `
                    @csrf
                    @method('DELETE')
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Toggle status with SweetAlert2 popup
        function toggleStatus(userId, userName, currentStatus) {
            const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
            const action = newStatus === 'active' ? 'activate' : 'deactivate';
            const title = action === 'activate' ? 'Activate User' : 'Deactivate User';
            const message = `Are you sure you want to ${action} user: ${userName}?`;
            const confirmButtonText = action === 'activate' ? 'Yes, activate it!' : 'Yes, deactivate it!';

            Swal.fire({
                title: title,
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: action === 'activate' ? '#28a745' : '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: confirmButtonText,
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/users/${userId}/toggle-status`;
                    form.innerHTML = `
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="${newStatus}">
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

        .user-card {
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
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: 100%;
            object-fit: scale-down;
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

        .dropdown-menu {
            min-width: 150px;
        }

        .dropdown-item i {
            margin-right: 8px;
            width: 20px;
        }

        .dropdown-item.active {
            background-color: #007bff;
            color: white;
        }

        .filter-btn.active {
            background-color: #007bff;
            color: white;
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
            width: 260px;
        }

        #searchInput:focus {
            border-color: #17a2b8;
            box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
        }

        .mx-auto {
            margin-left: auto !important;
            margin-right: auto !important;
        }
    </style>

@endsection
