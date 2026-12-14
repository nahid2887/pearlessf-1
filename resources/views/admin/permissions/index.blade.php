@extends('admin.admin_dashboard')
@section('title', 'Permission Management')

@section('admin')

{{-- ===== Content Header ===== --}}
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-shield-alt mr-2 text-primary"></i>Permission Management</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Permissions</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Quick actions --}}
        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route('admin.groups.index') }}" class="btn btn-outline-info">
                    <i class="fas fa-users mr-1"></i> Manage User Groups
                </a>
            </div>
        </div>

        {{-- Permission Legend --}}
        <div class="card card-outline card-primary mb-4" id="availablePermissionsCard">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Available Permissions</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Minimize / Expand">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="maximize" title="Maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <!-- Desktop Table View -->
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Permission Key</th>
                                <th>Label</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($permissions as $perm)
                            <tr>
                                <td><code>{{ $perm->name }}</code></td>
                                <td><strong>{{ $perm->label }}</strong></td>
                                <td class="text-muted small">{{ $perm->description }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card List View -->
                <div class="d-md-none p-2">
                    @foreach($permissions as $perm)
                        <div class="mobile-record-card">
                            <div class="d-flex justify-content-between align-items-center flex-wrap mb-1" style="gap: 4px;">
                                <strong class="text-dark" style="font-size: 13.5px;">{{ $perm->label }}</strong>
                                <code class="small">{{ $perm->name }}</code>
                            </div>
                            <div class="text-muted small">{{ $perm->description }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Users & Their Grants --}}
        <div class="card card-outline card-secondary">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                <h3 class="card-title mb-0"><i class="fas fa-user-lock mr-1"></i>Users & Permission Grants</h3>
                <div class="card-tools ml-md-auto w-100 w-md-auto" style="max-width: 280px;">
                    <form action="{{ route('admin.permissions.index') }}" method="GET" class="w-100">
                        <div class="input-group input-group-sm w-100">
                            <input type="text" name="search" class="form-control" placeholder="Search by name, email, role..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('admin.permissions.index') }}" class="btn btn-default" title="Clear search">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body p-0">
                <!-- Desktop Table View -->
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover table-bordered mb-0" id="usersTable">
                        <thead class="thead-dark">
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Directly Granted Permissions</th>
                                <th>Via Groups</th>
                                <th style="width:110px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td>
                                    <strong>{{ $user->name }}</strong><br>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </td>
                                <td>{!! $user->role_badge !!}</td>
                                <td>
                                    @forelse($user->grantedPermissions as $perm)
                                        <span class="badge badge-success mr-1">{{ $perm->label }}</span>
                                    @empty
                                        <span class="text-muted small">None</span>
                                    @endforelse
                                </td>
                                <td>
                                    @php
                                        $viaGroup = collect();
                                        foreach($user->groups as $grp) {
                                            foreach($grp->permissions as $gp) {
                                                $viaGroup->push(['perm' => $gp->label, 'group' => $grp->name]);
                                            }
                                        }
                                    @endphp
                                    @forelse($viaGroup as $item)
                                        <span class="badge badge-info mr-1" title="Via group: {{ $item['group'] }}">
                                            {{ $item['perm'] }} <small>({{ $item['group'] }})</small>
                                        </span>
                                    @empty
                                        <span class="text-muted small">None</span>
                                    @endforelse
                                </td>
                                <td>
                                    <a href="{{ route('admin.permissions.user', $user) }}"
                                       class="btn btn-sm btn-primary btn-block">
                                        <i class="fas fa-edit mr-1"></i>Manage
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No non-admin users found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="d-md-none mobile-card-list p-2">
                    @forelse($users as $user)
                        @php
                            $viaGroup = collect();
                            foreach($user->groups as $grp) {
                                foreach($grp->permissions as $gp) {
                                    $viaGroup->push(['perm' => $gp->label, 'group' => $grp->name]);
                                }
                            }
                        @endphp
                        <div class="mobile-record-card">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div style="min-width: 0;">
                                    <strong class="text-dark d-block" style="font-size: 14.5px;">{{ $user->name }}</strong>
                                    <small class="text-muted text-break">{{ $user->email }}</small>
                                </div>
                                <div class="ml-2 flex-shrink-0">{!! $user->role_badge !!}</div>
                            </div>

                            <div class="mb-2">
                                <div class="small font-weight-bold text-secondary mb-1">Direct Permissions:</div>
                                <div class="d-flex flex-wrap" style="gap: 4px;">
                                    @forelse($user->grantedPermissions as $perm)
                                        <span class="badge badge-success">{{ $perm->label }}</span>
                                    @empty
                                        <span class="text-muted small">None</span>
                                    @endforelse
                                </div>
                            </div>

                            <div class="mb-2">
                                <div class="small font-weight-bold text-secondary mb-1">Via Groups:</div>
                                <div class="d-flex flex-wrap" style="gap: 4px;">
                                    @forelse($viaGroup as $item)
                                        <span class="badge badge-info">{{ $item['perm'] }} <small>({{ $item['group'] }})</small></span>
                                    @empty
                                        <span class="text-muted small">None</span>
                                    @endforelse
                                </div>
                            </div>

                            <a href="{{ route('admin.permissions.user', $user) }}" class="btn btn-sm btn-primary btn-block mt-2">
                                <i class="fas fa-edit mr-1"></i> Manage Permissions
                            </a>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4 px-3">No non-admin users found.</div>
                    @endforelse
                </div>
            </div>

            {{-- Pagination footer --}}
            @if($users->hasPages())
                <div class="card-footer clearfix bg-white d-flex justify-content-between align-items-center flex-wrap py-2">
                    <small class="text-muted mb-2 mb-sm-0">
                        Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
                    </small>
                    <div class="pagination-sm mb-0">
                        {{ $users->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</section>

@endsection
