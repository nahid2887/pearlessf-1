@extends('admin.admin_dashboard')
@section('title')
    Tasks
@endsection

@section('admin')

    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title">Task Management</h1>
                    <div class="responsive-action-buttons">
                        @auth
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('tasks.create') }}" class="btn btn-success btn-sm action-btn">
                                    <i class="fas fa-plus"></i>
                                    <span class="btn-text">Add New Task</span>
                                </a>
                            @endif
                        @endauth

                        @auth
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('tasks.export.csv', request()->query()) }}" class="btn btn-info btn-sm action-btn">
                                    <i class="fas fa-file-csv"></i>
                                    <span class="btn-text">Export CSV</span>
                                </a>
                            @endif
                        @endauth

                        <div class="search-wrapper">
                            <div class="input-group input-group-sm">
                                <input type="text" id="searchInput" class="form-control" placeholder="Search tasks..." value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button type="button" id="searchBtn" class="btn btn-info">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <button type="button" id="clearSearchBtn" class="btn btn-secondary" style="display: {{ request('search') ? 'inline-block' : 'none' }}">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="filter-buttons">
                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span class="d-none d-sm-inline">
                                    @if(request('month'))
                                            {{ \Carbon\Carbon::create()->month(request('month'))->format('F') }}
                                        @else
                                            Month
                                        @endif
                                </span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('month'), ['month' => ''])) }}">All Months</a>
                                    <div class="dropdown-divider"></div>
                                    @for($m = 1; $m <= 12; $m++)
                                        <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('month'), ['month' => $m])) }}">
                                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                        </a>
                                    @endfor
                                </div>
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                    <i class="fas fa-calendar-year"></i>
                                    <span class="d-none d-sm-inline">
                                    @if(request('year'))
                                            {{ request('year') }}
                                        @else
                                            Year
                                        @endif
                                </span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('year'), ['year' => ''])) }}">All Years</a>
                                    <div class="dropdown-divider"></div>
                                    @php
                                        $currentYear = date('Y');
                                        $startYear = $currentYear - 2;
                                    @endphp
                                    @for($y = $currentYear + 1; $y >= $startYear; $y--)
                                        <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('year'), ['year' => $y])) }}">
                                            {{ $y }}
                                        </a>
                                    @endfor
                                </div>
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                    <i class="fas fa-filter"></i> <span class="d-none d-sm-inline">Status</span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('status'), ['status' => ''])) }}">All</a>
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('status'), ['status' => 'open'])) }}">Open</a>
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('status'), ['status' => 'ongoing'])) }}">Ongoing</a>
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('status'), ['status' => 'closed_by_owner'])) }}">Closed by Owner</a>
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('status'), ['status' => 'completed_without_payment'])) }}">Completed w/o Payment</a>
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('status'), ['status' => 'completed'])) }}">Completed</a>
                                </div>
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                    <i class="fas fa-money-bill"></i> <span class="d-none d-sm-inline">Payment</span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('payment_status'), ['payment_status' => ''])) }}">All</a>
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('payment_status'), ['payment_status' => 'due'])) }}">Due</a>
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('payment_status'), ['payment_status' => 'paid'])) }}">Paid</a>
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('payment_status'), ['payment_status' => 'partial_paid'])) }}">Partial Paid</a>
                                    <a class="dropdown-item" href="{{ route('tasks.index', array_merge(request()->except('payment_status'), ['payment_status' => 'unpaid'])) }}">Unpaid</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Active Filters Display -->
    @if(request('month') || request('year') || request('status') || request('payment_status') || request('search'))
        <div class="container-fluid mt-2">
            <div class="alert alert-info alert-dismissible fade show">
                <i class="fas fa-filter"></i> Active Filters:
                @if(request('month'))
                    <span class="badge badge-primary">Month: {{ \Carbon\Carbon::create()->month(request('month'))->format('F') }}</span>
                @endif
                @if(request('year'))
                    <span class="badge badge-primary">Year: {{ request('year') }}</span>
                @endif
                @if(request('status'))
                    <span class="badge badge-primary">Status: {{ ucfirst(str_replace('_', ' ', request('status'))) }}</span>
                @endif
                @if(request('payment_status'))
                    <span class="badge badge-primary">Payment: {{ ucfirst(str_replace('_', ' ', request('payment_status'))) }}</span>
                @endif
                @if(request('search'))
                    <span class="badge badge-primary">Search: "{{ request('search') }}"</span>
                @endif
                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-warning float-right">
                    <i class="fas fa-times"></i> Clear All
                </a>
            </div>
        </div>
    @endif

    <section class="content">
        <div class="card card-solid">
            <div class="card-body">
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

            <!-- Summary Statistics - Single Row Grid of Clickable Cards -->
                <div class="stats-container">
                    <div class="stats-grid-6">
                        <a href="{{ route('tasks.index') }}" class="stat-card-link" title="View All Tasks">
                            <div class="stat-box bg-info {{ !request()->has('status') && !request()->has('payment_status') ? 'active-filter' : '' }}">
                                <div class="stat-inner">
                                    <div class="stat-number">{{ $tasks->total() }}</div>
                                    <div class="stat-label">Total Tasks</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-tasks"></i>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('tasks.index', ['status' => 'open']) }}" class="stat-card-link" title="Filter by Open Tasks">
                            <div class="stat-box bg-warning {{ request('status') === 'open' ? 'active-filter' : '' }}">
                                <div class="stat-inner">
                                    <div class="stat-number">{{ $tasks->where('current_status', 'open')->count() }}</div>
                                    <div class="stat-label">Open Tasks</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-folder-open"></i>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('tasks.index', ['status' => 'ongoing']) }}" class="stat-card-link" title="Filter by Ongoing Tasks">
                            <div class="stat-box bg-primary {{ request('status') === 'ongoing' ? 'active-filter' : '' }}">
                                <div class="stat-inner">
                                    <div class="stat-number">{{ $tasks->where('current_status', 'ongoing')->count() }}</div>
                                    <div class="stat-label">Ongoing</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-spinner"></i>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('tasks.index', ['status' => 'completed']) }}" class="stat-card-link" title="Filter by Completed Tasks">
                            <div class="stat-box bg-success {{ request('status') === 'completed' ? 'active-filter' : '' }}">
                                <div class="stat-inner">
                                    <div class="stat-number">{{ $tasks->where('current_status', 'completed')->count() }}</div>
                                    <div class="stat-label">Completed</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('tasks.index', ['payment_status' => 'due']) }}" class="stat-card-link" title="Filter by Due Payment">
                            <div class="stat-box bg-danger {{ request('payment_status') === 'due' ? 'active-filter' : '' }}">
                                <div class="stat-inner">
                                    <div class="stat-number">৳{{ number_format($tasks->sum('payable_amount'), 0) }}</div>
                                    <div class="stat-label">Total Payable</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-hand-holding-usd"></i>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('tasks.index') }}" class="stat-card-link" title="Total Tasks Value">
                            <div class="stat-box bg-secondary">
                                <div class="stat-inner">
                                    <div class="stat-number">৳{{ number_format($tasks->sum('total_payment'), 0) }}</div>
                                    <div class="stat-label">Total Value</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Desktop Table View - Full width table, not grid -->
                <div class="desktop-table-view">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover tasks-table">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Task Name</th>
                                <th>Order #</th>
                                <th>Certificate #</th>
                                <th>Company</th>
                                <th>Assigned To</th>
                                @if(Auth::user()->role === 'admin')
                                    <th>Assigned By</th>
                                @endif
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Total</th>
                                <th>Payable</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($tasks as $task)
                                <tr>
                                    <td>{{ $task->id }}</td>
                                    <td class="task-name-cell">
                                        <strong>{{ $task->task_name }}</strong>
                                        <small class="text-muted d-block">{{ $task->created_at->format('Y-m-d') }}</small>
                                    </td>
                                    <td>
                                        @if($task->order_number)
                                            <span class="badge badge-secondary font-weight-bold">#{{ $task->order_number }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $latestCert = $task->latestCertificate();
                                            $certNumDisplay = $task->certificate_number ?? ($latestCert->certificate_number ?? null);
                                        @endphp
                                        @if($certNumDisplay)
                                            <span class="badge badge-info font-weight-bold" title="Certificate #: {{ $certNumDisplay }}" style="font-size: 11px; padding: 5px 8px;">
                                                <i class="fas fa-certificate mr-1"></i> {{ $certNumDisplay }}
                                            </span>
                                            @if($latestCert && $latestCert->pdf_path)
                                                <div class="mt-1">
                                                    <a href="{{ asset('storage/' . $latestCert->pdf_path) }}" target="_blank" class="btn btn-xs btn-outline-danger" title="View / Download Latest Certificate PDF">
                                                        <i class="fas fa-file-pdf mr-1"></i> PDF
                                                    </a>
                                                </div>
                                            @endif
                                        @elseif($task->receipt_no)
                                            <span class="badge badge-light border text-muted" title="Receipt No">{{ $task->receipt_no }}</span>
                                        @else
                                            <span class="text-muted">--</span>
                                        @endif
                                    </td>
                                    <td>{{ $task->company->name ?? 'N/A' }}</td>
                                    <td>{{ $task->assignedTo->name ?? 'Unassigned' }}</td>
                                    @if(Auth::user()->role === 'admin')
                                        <td>{{ $task->assignedBy->name ?? 'N/A' }}</td>
                                    @endif
                                    <td class="{{ $task->due_date && $task->due_date < now() && $task->current_status != 'completed' ? 'text-danger font-weight-bold' : '' }}">
                                        {{ $task->due_date ? $task->due_date->format('Y-m-d') : 'N/A' }}
                                        @if($task->due_date && $task->due_date < now() && $task->current_status != 'completed')
                                            <span class="badge badge-danger">Overdue</span>
                                        @endif
                                    </td>
                                    <td>{!! $task->status_badge !!}</td>
                                    <td>
                                        <form action="{{ route('tasks.update.payment-status', $task->id) }}" method="POST" class="mb-1">
                                            @csrf
                                            @php
                                                $payColors = [
                                                    'paid' => 'background-color: #d1fae5; color: #065f46; border-color: #10b981;',
                                                    'due' => 'background-color: #fef3c7; color: #92400e; border-color: #f59e0b;',
                                                    'partial_paid' => 'background-color: #dbeafe; color: #1e40af; border-color: #3b82f6;',
                                                    'unpaid' => 'background-color: #fee2e2; color: #991b1b; border-color: #ef4444;',
                                                ];
                                                $payStyle = $payColors[$task->payment_status] ?? '';
                                            @endphp
                                            <select name="payment_status"
                                                    class="form-control form-control-sm font-weight-bold"
                                                    style="min-width: 118px; font-size: 12px; padding: 2px 6px; height: auto; {{ $payStyle }}"
                                                    onchange="this.form.submit()"
                                                    title="Change Payment Status">
                                                <option value="due" {{ $task->payment_status === 'due' ? 'selected' : '' }}>Due</option>
                                                <option value="partial_paid" {{ $task->payment_status === 'partial_paid' ? 'selected' : '' }}>Partial Paid</option>
                                                <option value="unpaid" {{ $task->payment_status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                                <option value="paid" {{ $task->payment_status === 'paid' ? 'selected' : '' }}>Paid (Completed)</option>
                                            </select>
                                        </form>
                                        @if($task->invoice)
                                            <div>
                                                <a href="{{ route('invoices.pdf', $task->invoice->id) }}?inline=1" target="_blank"
                                                   class="btn btn-xs btn-outline-primary"
                                                   title="View Saved Invoice PDF ({{ $task->invoice->invoice_number }})">
                                                    <i class="fas fa-file-invoice-dollar mr-1"></i> {{ $task->invoice->invoice_number }}
                                                </a>
                                            </div>
                                        @endif
                                    </td>
                                    <td><span class="font-weight-bold">৳{{ number_format($task->total_payment, 2) }}</span></td>
                                    <td class="text-danger font-weight-bold">৳{{ number_format($task->payable_amount, 2) }}</td>
                                    <td class="actions-cell">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('mailbox.compose', ['to' => ($task->company->email_primary ?? ($task->company->email_alternative ?? '')), 'subject' => 'Update on Task: ' . $task->task_name . ' (Order #' . ($task->order_number ?? 'N/A') . ')']) }}" class="btn btn-success" title="Email Client">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                            <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#quickStatusModal{{ $task->id }}" title="Update Status">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                            @auth
                                                @if(Auth::user()->role === 'admin')
                                                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $task->id }}, '{{ addslashes($task->task_name) }}')" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
                                            @endauth
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center">
                                        <div class="alert alert-warning mb-0">No tasks found.</div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Mobile Cards View (hidden on desktop, visible on mobile) -->
                <div class="mobile-cards-view">
                    @forelse($tasks as $task)
                        <div class="task-card">
                            <div class="task-card-header">
                                <div class="task-title-section">
                                    <h4 class="task-title">{{ $task->task_name }}</h4>
                                    <div class="task-badges">
                                        {!! $task->payment_status_badge !!}
                                        {!! $task->status_badge !!}
                                    </div>
                                </div>
                                <div class="task-actions">
                                    <a href="{{ route('tasks.show', $task->id) }}" class="btn-action view" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button type="button" class="btn-action status" data-toggle="modal" data-target="#quickStatusModal{{ $task->id }}" title="Update Status">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                    @auth
                                        @if(Auth::user()->role === 'admin')
                                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn-action edit" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn-action delete" onclick="confirmDelete({{ $task->id }}, '{{ addslashes($task->task_name) }}')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                            <div class="task-card-body">
                                <div class="info-grid">
                                    <!-- Row 1: Full-width prominent Order # -->
                                    <div class="info-item info-item-order">
                                        <span class="info-label">Order #</span>
                                        <span class="info-value info-value-order">{{ $task->order_number ?? 'N/A' }}</span>
                                    </div>

                                    <!-- Row 2: Company & Assigned To -->
                                    <div class="info-item">
                                        <span class="info-label">Company</span>
                                        <span class="info-value">{{ $task->company->name ?? 'N/A' }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Assigned To</span>
                                        <span class="info-value">{{ $task->assignedTo->name ?? 'Unassigned' }}</span>
                                    </div>

                                    <!-- Row 3: Assigned By & Due Date -->
                                    @if(Auth::user()->role === 'admin')
                                        <div class="info-item">
                                            <span class="info-label">Assigned By</span>
                                            <span class="info-value">{{ $task->assignedBy->name ?? 'N/A' }}</span>
                                        </div>
                                    @endif
                                    <div class="info-item">
                                        <span class="info-label">Due Date</span>
                                        <span class="info-value {{ $task->due_date && $task->due_date < now() && $task->current_status != 'completed' ? 'text-danger' : '' }}">
                                            {{ $task->due_date ? $task->due_date->format('Y-m-d') : 'N/A' }}
                                            @if($task->due_date && $task->due_date < now() && $task->current_status != 'completed')
                                                <span class="badge badge-danger ml-1">Overdue</span>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="financial-info">
                                    <div class="financial-item">
                                        <span class="financial-label">Total:</span>
                                        <span class="financial-value">৳{{ number_format($task->total_payment, 2) }}</span>
                                    </div>
                                    <div class="financial-item">
                                        <span class="financial-label">Payable:</span>
                                        <span class="financial-value text-danger">৳{{ number_format($task->payable_amount, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="task-card-footer">
                                <div class="task-meta">
                                    <span><i class="fas fa-calendar-alt"></i> Created: {{ $task->created_at ? $task->created_at->format('Y-m-d') : 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning text-center">No tasks found.</div>
                    @endforelse
                </div>
            </div>

            @if($tasks->hasPages())
                <div class="card-footer clearfix">
                    <div class="pagination-wrapper">
                        {{ $tasks->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Quick Status Update Modals -->
    @foreach($tasks as $task)
        <div class="modal fade" id="quickStatusModal{{ $task->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-info">
                        <h5 class="modal-title">
                            <i class="fas fa-sync-alt"></i> Update Status - {{ Str::limit($task->task_name, 40) }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{ route('tasks.update.status', $task->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Task Status</label>
                                <select name="current_status" class="form-control" required>
                                    <option value="open" {{ $task->current_status == 'open' ? 'selected' : '' }}>Open</option>
                                    <option value="ongoing" {{ $task->current_status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                    <option value="closed_by_owner" {{ $task->current_status == 'closed_by_owner' ? 'selected' : '' }}>Closed by Owner</option>
                                    <option value="completed_without_payment" {{ $task->current_status == 'completed_without_payment' ? 'selected' : '' }}>Completed without Payment</option>
                                    <option value="completed" {{ $task->current_status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Payment Status</label>
                                <select name="payment_status" class="form-control" required>
                                    <option value="due" {{ $task->payment_status == 'due' ? 'selected' : '' }}>Due</option>
                                    <option value="partial_paid" {{ $task->payment_status == 'partial_paid' ? 'selected' : '' }}>Partial Paid</option>
                                    <option value="unpaid" {{ $task->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                    <option value="paid" {{ $task->payment_status == 'paid' ? 'selected' : '' }}>Paid (Completed)</option>
                                </select>
                            </div>
                            <div class="alert alert-info mt-2 mb-0">
                                <small>
                                    <i class="fas fa-info-circle"></i>
                                    Current: <strong>{{ ucfirst(str_replace('_', ' ', $task->current_status)) }}</strong> &bull;
                                    Payment: <strong>{{ ucfirst(str_replace('_', ' ', $task->payment_status)) }}</strong><br>
                                    • <strong>Completed + Paid:</strong> Sends Paid Invoice PDF &amp; Certificate PDF.<br>
                                    • <strong>Completed + Due:</strong> Creates &amp; sends Invoice PDF only.
                                </small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchBtn = document.getElementById('searchBtn');
            const searchInput = document.getElementById('searchInput');
            const clearSearchBtn = document.getElementById('clearSearchBtn');

            if (searchBtn) {
                searchBtn.addEventListener('click', function() { performSearch(); });
            }

            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') performSearch();
                });
            }

            if (clearSearchBtn) {
                clearSearchBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    performSearch();
                });
            }
        });

        function performSearch() {
            let searchTerm = document.getElementById('searchInput').value;
            let url = new URL(window.location.href);
            const currentParams = new URLSearchParams(window.location.search);

            const filters = ['month', 'year', 'status', 'payment_status'];
            filters.forEach(filter => {
                if (currentParams.has(filter)) url.searchParams.set(filter, currentParams.get(filter));
            });

            if (searchTerm && searchTerm.trim() !== '') {
                url.searchParams.set('search', searchTerm.trim());
            } else {
                url.searchParams.delete('search');
            }

            window.location.href = url.toString();
        }

        function confirmDelete(taskId, taskName) {
            Swal.fire({
                title: 'Are you sure?',
                text: `Delete task: ${taskName}? This cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/tasks/${taskId}`;
                    form.innerHTML = `@csrf @method('DELETE')`;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>

    <style>
        /* Stats Container - Single Row Grid of 6 Cards */
        .stats-container {
            margin-bottom: 22px;
        }

        .stats-grid-6 {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 12px;
            width: 100%;
        }

        .stat-card-link {
            text-decoration: none !important;
            display: block;
            color: inherit;
        }

        .stat-box {
            position: relative;
            border-radius: 10px;
            padding: 12px 14px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            height: 100%;
            display: flex;
            align-items: center;
        }

        .stat-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.18);
            filter: brightness(1.05);
        }

        .stat-box.active-filter {
            box-shadow: 0 0 0 3px #ffffff, 0 8px 20px rgba(0,0,0,0.25);
            transform: translateY(-2px);
        }

        .stat-inner {
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .stat-number {
            font-size: 22px;
            font-weight: 800;
            color: white;
            line-height: 1.15;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .stat-label {
            font-size: 11px;
            color: rgba(255,255,255,0.92);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .stat-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 34px;
            opacity: 0.22;
            color: white;
            pointer-events: none;
        }

        /* Color variations */
        .bg-info { background: linear-gradient(135deg, #17a2b8, #0f8a9c); }
        .bg-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-primary { background: linear-gradient(135deg, #0284c7, #0369a1); }
        .bg-success { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-danger { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .bg-secondary { background: linear-gradient(135deg, #64748b, #475569); }

        @media (max-width: 1300px) {
            .stats-grid-6 {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stats-grid-6 {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }
            .stat-number {
                font-size: 18px;
            }
        }

        /* Desktop Table View - Full width */
        .desktop-table-view {
            display: block;
        }

        .tasks-table {
            width: 100%;
            margin-bottom: 0;
        }

        .tasks-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-top: none;
        }

        .tasks-table td {
            vertical-align: middle;
            font-size: 13px;
        }

        .task-name-cell {
            min-width: 180px;
        }

        .task-name-cell strong {
            font-size: 14px;
        }

        .actions-cell {
            white-space: nowrap;
        }

        .actions-cell .btn-group {
            gap: 5px;
        }

        .actions-cell .btn {
            padding: 4px 8px;
        }

        /* Mobile Cards View - Hidden on desktop */
        .mobile-cards-view {
            display: none;
        }

        /* Task Card Styles for Mobile */
        .task-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            border: 1px solid #e9ecef;
            margin-bottom: 15px;
        }

        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .task-card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
            padding: 16px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
        }

        .task-title-section {
            flex: 1;
        }

        .task-title {
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 8px 0;
            color: #2c3e50;
            line-height: 1.3;
            word-break: break-word;
        }

        .task-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .task-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-action.view {
            background: #e3f2fd;
            color: #1976d2;
        }
        .btn-action.view:hover { background: #1976d2; color: white; }

        .btn-action.status {
            background: #fff3e0;
            color: #f57c00;
        }
        .btn-action.status:hover { background: #f57c00; color: white; }

        .btn-action.edit {
            background: #e8f5e9;
            color: #388e3c;
        }
        .btn-action.edit:hover { background: #388e3c; color: white; }

        .btn-action.delete {
            background: #ffebee;
            color: #d32f2f;
        }
        .btn-action.delete:hover { background: #d32f2f; color: white; }

        .task-card-body {
            padding: 16px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 14px;
            margin-bottom: 12px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .info-item-order {
            grid-column: 1 / -1;
            flex-direction: row;
            align-items: baseline;
            justify-content: flex-start;
            gap: 8px;
            padding: 8px 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            flex-wrap: wrap;
        }

        .info-item-order .info-label {
            font-size: 12px;
            color: #475569;
        }

        .info-item-order .info-value-order {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: 0.2px;
        }

        .info-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            color: #6c757d;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 500;
            color: #2c3e50;
            word-break: break-word;
        }

        .financial-info {
            display: flex;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid #f0f0f0;
            margin-top: 4px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .financial-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .financial-label {
            font-size: 11px;
            font-weight: 600;
            color: #6c757d;
            text-transform: uppercase;
        }

        .financial-value {
            font-size: 16px;
            font-weight: 700;
        }

        .task-card-footer {
            background: #f8f9fa;
            padding: 10px 16px;
            border-top: 1px solid #e9ecef;
        }

        .task-meta {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            font-size: 11px;
            color: #6c757d;
            flex-wrap: wrap;
        }

        .task-meta i {
            margin-right: 4px;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        .badge {
            padding: 4px 10px;
            font-size: 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* Action Buttons Wrapper */
        .responsive-action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .search-wrapper {
            min-width: 180px;
            max-width: 250px;
            flex: 1;
        }

        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        /* Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: center;
        }
        .pagination {
            flex-wrap: wrap;
            justify-content: center;
            gap: 5px;
            margin-bottom: 0;
        }
        .page-item { margin: 2px; }

        /* Responsive Breakpoints */
        @media (max-width: 1200px) {
            .stat-card {
                flex: 1 1 calc(33.333% - 15px);
            }
        }

        @media (max-width: 992px) {
            .stat-card {
                flex: 1 1 calc(33.333% - 15px);
            }

            .tasks-table {
                font-size: 12px;
            }

            .tasks-table th,
            .tasks-table td {
                padding: 8px;
            }
        }

        @media (max-width: 768px) {
            /* Hide desktop table on mobile */
            .desktop-table-view {
                display: none;
            }

            /* Show mobile cards on mobile */
            .mobile-cards-view {
                display: block;
            }

            .stat-card {
                flex: 1 1 calc(50% - 15px);
            }

            .stat-number {
                font-size: 22px;
            }

            .stat-label {
                font-size: 10px;
            }

            .stat-icon {
                font-size: 36px;
            }

            .responsive-action-buttons {
                width: 100%;
                flex-direction: column;
            }

            .responsive-action-buttons .action-btn {
                width: 100%;
                justify-content: center;
            }

            .search-wrapper {
                width: 100%;
                max-width: 100%;
            }

            .filter-buttons {
                width: 100%;
            }

            .filter-buttons .dropdown {
                flex: 1;
            }

            .filter-buttons .dropdown .btn {
                width: 100%;
                justify-content: center;
            }

            .card-header .d-flex {
                flex-direction: column;
                align-items: stretch !important;
            }

            .btn-text {
                display: inline;
            }
        }

        @media (max-width: 480px) {
            .stat-card {
                flex: 1 1 calc(50% - 15px);
                min-width: 100px;
            }

            .stat-box {
                padding: 10px;
            }

            .stat-number {
                font-size: 18px;
            }

            .stat-label {
                font-size: 9px;
            }

            .stat-icon {
                font-size: 28px;
                right: 10px;
            }

            .stats-grid-6 {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }

            .task-card-header {
                flex-direction: row;
                flex-wrap: wrap;
                align-items: flex-start;
                padding: 12px 14px;
            }

            .task-actions {
                width: auto;
                justify-content: flex-end;
            }

            .task-card-body {
                padding: 12px 14px;
            }

            .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px 12px;
            }

            .info-item-order .info-value-order {
                font-size: 16px;
            }

            .financial-info {
                flex-direction: row;
                justify-content: space-between;
            }

            .task-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
        }

        @media (max-width: 360px) {
            .stat-card {
                flex: 1 1 100%;
                min-width: auto;
            }

            .financial-info {
                flex-direction: column;
                align-items: flex-start;
            }

            .btn-text {
                font-size: 11px;
            }
        }
    </style>

@endsection
