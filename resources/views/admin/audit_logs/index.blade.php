@extends('admin.admin_dashboard')
@section('title', 'Audit Logs & Activity History')

@section('admin')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-history text-primary mr-2"></i> Audit Logs & Activity History
                </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Audit Logs</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <!-- Stat Widgets Row -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info shadow-sm">
                    <div class="inner">
                        <h3>{{ $totalLogsCount }}</h3>
                        <p>Total Audit Events</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-database"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success shadow-sm">
                    <div class="inner">
                        <h3>{{ $todayLogsCount }}</h3>
                        <p>Events Logged Today</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning shadow-sm">
                    <div class="inner">
                        <h3>{{ count($modules) }}</h3>
                        <p>Tracked Modules</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-cubes"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-purple shadow-sm" style="background-color: #6f42c1 !important; color: white;">
                    <div class="inner">
                        <h3>{{ count($users) }}</h3>
                        <p>Registered Users</p>
                    </div>
                    <div class="icon" style="color: rgba(255,255,255,0.4);">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-filter text-primary mr-1"></i> Filter & Search Audit Trail
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('audit-logs.index') }}" method="GET" id="auditFilterForm">
                    <div class="row">
                        <!-- Search input -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="small font-weight-bold">Keyword Search</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    </div>
                                    <input type="text" name="search" class="form-control" placeholder="Search description, user..." value="{{ request('search') }}">
                                </div>
                            </div>
                        </div>

                        <!-- Module Filter -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="small font-weight-bold">Module</label>
                                <select name="module" class="form-control select2" data-placeholder="All Modules">
                                    <option value="all">All Modules</option>
                                    @foreach($modules as $mod)
                                        <option value="{{ $mod }}" {{ request('module') == $mod ? 'selected' : '' }}>{{ $mod }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Action Filter -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="small font-weight-bold">Action</label>
                                <select name="action" class="form-control select2" data-placeholder="All Actions">
                                    <option value="all">All Actions</option>
                                    @foreach($actions as $act)
                                        <option value="{{ $act }}" {{ request('action') == $act ? 'selected' : '' }}>{{ $act }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- User Filter -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="small font-weight-bold">User</label>
                                <select name="user_id" class="form-control select2" data-placeholder="All Users">
                                    <option value="all">All Users</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Date Range -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="small font-weight-bold">Date Range</label>
                                <div class="row no-gutters">
                                    <div class="col-6 pr-1">
                                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" title="From Date">
                                    </div>
                                    <div class="col-6 pl-1">
                                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" title="To Date">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center mt-2">
                        <a href="{{ route('audit-logs.index') }}" class="btn btn-outline-secondary btn-sm mr-2">
                            <i class="fas fa-undo mr-1"></i> Reset Filters
                        </a>
                        <button type="submit" class="btn btn-primary btn-sm px-3">
                            <i class="fas fa-filter mr-1"></i> Apply Filters
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Audit Log Table Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap py-2" style="gap: 8px;">
                <h3 class="card-title font-weight-bold mb-0">
                    <i class="fas fa-list text-secondary mr-1"></i> Activity & Audit Records 
                    <span class="badge badge-secondary ml-1">{{ $logs->total() }} Total</span>
                </h3>
                <div class="card-tools ml-auto">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-tachometer-alt mr-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>

            @php
                $modColors = [
                    'Certificates' => 'success',
                    'Orders' => 'primary',
                    'Tasks' => 'warning',
                    'Companies' => 'info',
                    'Users' => 'cyan',
                    'Permissions' => 'purple',
                    'Mailbox' => 'secondary',
                ];
                $actColors = [
                    'Created' => 'badge-success',
                    'Updated' => 'badge-info',
                    'Deleted' => 'badge-danger',
                    'Status Changed' => 'badge-warning',
                    'Login' => 'badge-primary',
                    'Issued' => 'badge-success',
                    'Downloaded' => 'badge-secondary',
                    'Printed' => 'badge-dark',
                ];
            @endphp

            <div class="card-body p-0">
                <!-- Desktop Table View -->
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="bg-dark text-white text-uppercase" style="font-size: 12px; letter-spacing: 0.5px;">
                            <tr>
                                <th style="width: 170px;">Date & Time</th>
                                <th style="width: 160px;">User</th>
                                <th style="width: 120px;">Module</th>
                                <th style="width: 110px;">Action</th>
                                <th>Description</th>
                                <th style="width: 120px;">IP Address</th>
                                <th style="width: 70px;" class="text-center">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                @php
                                    $mColor = $modColors[$log->module] ?? 'secondary';
                                    $aClass = $actColors[$log->action] ?? 'badge-light border';
                                @endphp
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-dark" style="font-size: 13px;">
                                            {{ $log->created_at ? $log->created_at->format('d-M-Y H:i:s') : '--' }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="far fa-clock mr-1"></i>{{ $log->created_at ? $log->created_at->diffForHumans() : '' }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle mr-2 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; font-size: 13px; font-weight: bold;">
                                                {{ strtoupper(substr($log->user_name ?: 'S', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="font-weight-bold text-dark" style="font-size: 13px;">{{ $log->user_name ?: 'System' }}</div>
                                                <small class="text-muted">{{ $log->user->email ?? 'System Process' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $mColor }} px-2 py-1" style="font-size: 11px;">
                                            {{ $log->module }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $aClass }} px-2 py-1" style="font-size: 11px;">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-dark" style="font-size: 13px; line-height: 1.4;">
                                            {{ $log->description }}
                                        </span>
                                    </td>
                                    <td>
                                        <code class="text-muted small" style="font-size: 11px;">{{ $log->ip_address ?: '127.0.0.1' }}</code>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-outline-info" data-toggle="modal" data-target="#logModal{{ $log->id }}" title="View JSON Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-history fa-2x mb-2 text-secondary d-block"></i>
                                        No audit logs matching your criteria found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="d-md-none mobile-card-list p-2">
                    @forelse($logs as $log)
                        @php
                            $mColor = $modColors[$log->module] ?? 'secondary';
                            $aClass = $actColors[$log->action] ?? 'badge-light border';
                        @endphp
                        <div class="mobile-record-card">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center" style="min-width: 0;">
                                    <div class="avatar-circle mr-2 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px; font-size: 12px; font-weight: bold;">
                                        {{ strtoupper(substr($log->user_name ?: 'S', 0, 1)) }}
                                    </div>
                                    <div style="min-width: 0;">
                                        <div class="font-weight-bold text-dark text-truncate" style="font-size: 13.5px;">{{ $log->user_name ?: 'System' }}</div>
                                        <small class="text-muted d-block" style="font-size: 11.5px;">
                                            <i class="far fa-clock mr-1"></i>{{ $log->created_at ? $log->created_at->format('d-M-Y H:i') : '--' }}
                                        </small>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-info ml-2 flex-shrink-0" data-toggle="modal" data-target="#logModal{{ $log->id }}">
                                    <i class="fas fa-eye mr-1"></i> Details
                                </button>
                            </div>

                            <div class="mb-2 d-flex flex-wrap" style="gap: 6px;">
                                <span class="badge badge-{{ $mColor }} px-2 py-1" style="font-size: 11px;">{{ $log->module }}</span>
                                <span class="badge {{ $aClass }} px-2 py-1" style="font-size: 11px;">{{ $log->action }}</span>
                                <code class="text-muted small ml-auto" style="font-size: 11px;">{{ $log->ip_address ?: '127.0.0.1' }}</code>
                            </div>

                            <div class="text-dark" style="font-size: 13px; line-height: 1.45; word-break: break-word;">
                                {{ $log->description }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 px-3 text-muted">
                            <i class="fas fa-history fa-2x mb-2 text-secondary d-block"></i>
                            No audit logs matching your criteria found.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Detail Modals (rendered outside responsive wrappers so they work on both desktop & mobile) -->
            @foreach($logs as $log)
                <div class="modal fade text-left" id="logModal{{ $log->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-dark text-white py-2">
                                <h5 class="modal-title font-weight-bold" style="font-size: 15px;">
                                    <i class="fas fa-info-circle mr-1 text-info"></i> Audit Event #{{ $log->id }}
                                </h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3 p-2 bg-light rounded border">
                                    <div class="row mb-1">
                                        <div class="col-5 col-sm-4 text-muted small font-weight-bold">Timestamp:</div>
                                        <div class="col-7 col-sm-8 small font-weight-bold text-dark">{{ $log->created_at ? $log->created_at->format('d-M-Y H:i:s') : '--' }}</div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-5 col-sm-4 text-muted small font-weight-bold">User:</div>
                                        <div class="col-7 col-sm-8 small text-dark">{{ $log->user_name ?: 'System' }} (ID: {{ $log->user_id ?? 'N/A' }})</div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-5 col-sm-4 text-muted small font-weight-bold">Module / Action:</div>
                                        <div class="col-7 col-sm-8 small text-dark">{{ $log->module }} &bull; {{ $log->action }}</div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-5 col-sm-4 text-muted small font-weight-bold">IP & Agent:</div>
                                        <div class="col-7 col-sm-8 small text-muted font-italic" style="word-break: break-word;">{{ $log->ip_address }} | {{ Str::limit($log->user_agent, 40) }}</div>
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <label class="small font-weight-bold text-secondary">Event Description</label>
                                    <p class="p-2 bg-white border rounded text-dark small mb-2">{{ $log->description }}</p>
                                </div>

                                @if($log->properties)
                                    <div class="form-group mb-0">
                                        <label class="small font-weight-bold text-secondary">Properties / Metadata</label>
                                        <pre class="bg-dark text-success p-2 rounded small mb-0" style="max-height: 180px; overflow-y: auto;">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </div>
                                @endif
                            </div>
                            <div class="modal-footer py-2">
                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            @if($logs->hasPages())
                <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap py-2" style="gap: 8px;">
                    <div class="text-muted small">
                        Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} records
                    </div>
                    <div>
                        {{ $logs->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</section>
@endsection
