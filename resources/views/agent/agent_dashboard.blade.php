@extends('admin.admin_dashboard')
@section('title', 'Agent | Dashboard')

@section('admin')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-user-tie mr-2 text-warning"></i>
                    Agent Dashboard
                </h1>
                <small class="text-muted">Welcome back, {{ $agent->name }}</small>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('agent.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Agent Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        {{-- Stat Cards --}}
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $totalAssignedTasks }}</h3>
                        <p>Assigned Tasks</p>
                    </div>
                    <div class="icon"><i class="fas fa-tasks"></i></div>
                    <a href="{{ route('tasks.index') }}" class="small-box-footer">
                        View Tasks <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $ongoingTasks }}</h3>
                        <p>Open / Ongoing</p>
                    </div>
                    <div class="icon"><i class="fas fa-spinner"></i></div>
                    <a href="{{ route('tasks.index', ['status' => 'ongoing']) }}" class="small-box-footer">
                        View Ongoing <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $completedTasks }}</h3>
                        <p>Completed Tasks</p>
                    </div>
                    <div class="icon"><i class="fas fa-check-circle"></i></div>
                    <a href="{{ route('tasks.index', ['status' => 'completed']) }}" class="small-box-footer">
                        View Completed <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $totalCertificates }}</h3>
                        <p>Certificates</p>
                    </div>
                    <div class="icon"><i class="fas fa-certificate"></i></div>
                    <a href="{{ route('certificates.index') }}" class="small-box-footer">
                        Manage Certificates <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="card card-outline card-warning">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-bolt mr-1 text-warning"></i> Quick Actions</h3>
                    </div>
                    <div class="card-body d-flex flex-wrap" style="gap: 0.5rem;">
                        <a href="{{ route('tasks.index') }}" class="btn btn-info btn-sm">
                            <i class="fas fa-tasks mr-1"></i> Manage Tasks
                        </a>
                        <a href="{{ route('certificates.home') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-certificate mr-1"></i> Add Certificate
                        </a>
                        <a href="{{ route('standards.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-balance-scale mr-1"></i> Standards
                        </a>
                        <a href="{{ route('mailbox.index') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-envelope mr-1"></i> Mailbox
                        </a>
                        <a href="{{ route('invoices.index') }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-file-invoice-dollar mr-1"></i> Invoices
                        </a>
                        <a href="{{ route('profile.view') }}" class="btn btn-outline-dark btn-sm">
                            <i class="fas fa-user mr-1"></i> Agent Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Tasks --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-primary">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title m-0"><i class="fas fa-clipboard-list mr-1"></i> Recent Tasks</h3>
                        <a href="{{ route('tasks.index') }}" class="btn btn-xs btn-primary">View All Tasks</a>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Task Name</th>
                                    <th>Company</th>
                                    <th>Order #</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Due Date</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTasks as $task)
                                    <tr>
                                        <td>{{ $task->id }}</td>
                                        <td><strong>{{ $task->task_name }}</strong></td>
                                        <td>{{ $task->company->name ?? 'N/A' }}</td>
                                        <td>{{ $task->order_number ? '#' . $task->order_number : 'N/A' }}</td>
                                        <td>{!! $task->status_badge !!}</td>
                                        <td>{!! $task->payment_status_badge !!}</td>
                                        <td>{{ $task->due_date ? $task->due_date->format('Y-m-d') : 'N/A' }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-xs btn-info">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">No tasks found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
