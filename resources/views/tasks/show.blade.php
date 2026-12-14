@extends('admin.admin_dashboard')
@section('title') Task Details - {{ $task->task_name }} @endsection

@section('admin')

{{--    <div class="content-wrapper">--}}
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between flex-wrap align-items-center">
                        <h1 class="card-title mb-2 mb-sm-0">Task Details - {{ $task->task_name }}</h1>
                        <div class="action-buttons">
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> <span class="d-none d-sm-inline">Edit Task</span>
                                </a>
                            @endif
                            <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> <span class="d-none d-sm-inline">Back to Tasks</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!-- Responsive Info Cards -->
                <div class="details-grid">
                    <!-- Task Information Card -->
                    <div class="detail-card">
                        <div class="detail-card-header bg-primary">
                            <i class="fas fa-info-circle"></i> Task Information
                        </div>
                        <div class="detail-card-body">
                            <div class="detail-item">
                                <div class="detail-label">Task Name</div>
                                <div class="detail-value"><strong>{{ $task->task_name }}</strong></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Order Number</div>
                                <div class="detail-value">{{ $task->order_number ?? 'N/A' }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Receipt No</div>
                                <div class="detail-value"><span class="badge badge-info font-weight-bold" style="font-size:12px;">{{ $task->receipt_no ?? 'N/A' }}</span></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Certificate No</div>
                                <div class="detail-value">
                                    @php $latestCert = $task->latestCertificate(); @endphp
                                    <span class="badge badge-primary font-weight-bold" style="font-size:12px;">{{ $task->certificate_number ?? ($latestCert->certificate_number ?? 'N/A') }}</span>
                                    @if($latestCert && $latestCert->pdf_path)
                                        <a href="{{ asset('storage/' . $latestCert->pdf_path) }}" target="_blank" class="btn btn-sm btn-outline-danger ml-2">
                                            <i class="fas fa-file-pdf mr-1"></i> Download PDF
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Order Name</div>
                                <div class="detail-value">{{ $task->order_name ?? 'N/A' }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Company</div>
                                <div class="detail-value">{{ $task->company->name ?? 'N/A' }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Assigned To</div>
                                <div class="detail-value">
                                    {{ $task->assignedTo->name ?? 'Unassigned' }}
                                    @if($task->assignedTo)
                                        <span class="badge badge-{{ $task->assignedTo->role === 'admin' ? 'danger' : ($task->assignedTo->role === 'agent' ? 'warning' : 'info') }}">
                                        {{ ucfirst($task->assignedTo->role) }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Assigned By</div>
                                <div class="detail-value">{{ $task->assignedBy->name ?? 'N/A' }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Due Date</div>
                                <div class="detail-value">
                                    {{ $task->due_date ? $task->due_date->format('Y-m-d') : 'N/A' }}
                                    @if($task->due_date && $task->due_date < now() && $task->current_status != 'completed')
                                        <span class="badge badge-danger">Overdue</span>
                                    @endif
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Created At</div>
                                <div class="detail-value">{{ $task->created_at->format('Y-m-d H:i:s') }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment & Status Card -->
                    <div class="detail-card">
                        <div class="detail-card-header bg-success">
                            <i class="fas fa-credit-card"></i> Payment & Status
                        </div>
                        <div class="detail-card-body">
                            <div class="detail-item">
                                <div class="detail-label">Payment Status</div>
                                <div class="detail-value">{!! $task->payment_status_badge !!}</div>
                            </div>
                                <div class="detail-group">
                                    <div class="detail-label">Total Payment</div>
                                    <div class="detail-value font-weight-bold">৳{{ number_format($task->total_payment, 2) }}</div>
                                </div>
                                <div class="detail-group">
                                    <div class="detail-label">Initial Payment</div>
                                    <div class="detail-value">৳{{ number_format($task->initial_payment, 2) }}</div>
                                </div>
                                <div class="detail-group">
                                    <div class="detail-label">Payable Amount</div>
                                    <div class="detail-value text-danger font-weight-bold">৳{{ number_format($task->payable_amount, 2) }}</div>
                                </div>
                            <div class="detail-item">
                                <div class="detail-label">Task Status</div>
                                <div class="detail-value">{!! $task->status_badge !!}</div>
                            </div>
                            @if($task->completed_at)
                                <div class="detail-item">
                                    <div class="detail-label">Completed At</div>
                                    <div class="detail-value">{{ $task->completed_at->format('Y-m-d') }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Description Section -->
                @if($task->description)
                    <div class="description-card">
                        <div class="description-card-header bg-info">
                            <i class="fas fa-file-alt"></i> Description
                        </div>
                        <div class="description-card-body">
                            {{ $task->description }}
                        </div>
                    </div>
            @endif

            <!-- Update Status Section -->
                <div class="update-card">
                    <div class="update-card-header bg-warning">
                        <i class="fas fa-sync-alt"></i> Update Task Status
                    </div>
                    <div class="update-card-body">
                        <form action="{{ route('tasks.update.status', $task->id) }}" method="POST">
                            @csrf
                            <div class="status-update-form">
                                <div class="status-select-wrapper">
                                    <select name="current_status" class="form-control" required>
                                        <option value="open" {{ $task->current_status == 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="ongoing" {{ $task->current_status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                        <option value="closed_by_owner" {{ $task->current_status == 'closed_by_owner' ? 'selected' : '' }}>Closed by Owner</option>
                                        <option value="completed_without_payment" {{ $task->current_status == 'completed_without_payment' ? 'selected' : '' }}>Completed without Payment</option>
                                        <option value="completed" {{ $task->current_status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>
                                <div class="status-button-wrapper">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-save"></i> Update Status
                                    </button>
                                </div>
                            </div>
                        </form>
                        <small class="text-muted mt-2 d-block">
                            <i class="fas fa-info-circle"></i> Anyone can update the task status. This will help track progress in real-time.
                        </small>
                    </div>
                </div>

                <!-- Activity Timeline -->
                <div class="timeline-card">
                    <div class="timeline-card-header bg-secondary">
                        <i class="fas fa-history"></i> Activity Timeline
                    </div>
                    <div class="timeline-card-body">
                        <div class="timeline">
                            @forelse($task->activities->sortByDesc('created_at') as $activity)
                                <div class="timeline-item-wrapper">
                                    <div class="timeline-icon
                                    @if($activity->action == 'created') timeline-icon-success
                                    @elseif($activity->action == 'status_updated') timeline-icon-warning
                                    @elseif($activity->action == 'completed') timeline-icon-success
                                    @else timeline-icon-primary
                                    @endif">
                                        <i class="fas
                                        @if($activity->action == 'created') fa-plus
                                        @elseif($activity->action == 'status_updated') fa-edit
                                        @elseif($activity->action == 'completed') fa-check
                                        @else fa-tasks
                                        @endif"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="timeline-time">
                                            <i class="fas fa-clock"></i> {{ $activity->created_at->format('M d, Y H:i') }}
                                        </div>
                                        <div class="timeline-title">
                                            @if($activity->action == 'created')
                                                Task Created
                                            @elseif($activity->action == 'status_updated')
                                                Status Updated
                                            @elseif($activity->action == 'completed')
                                                Task Completed
                                            @else
                                                {{ ucfirst($activity->action) }}
                                            @endif
                                        </div>
                                        <div class="timeline-body">
                                            <strong>{{ $activity->user->name ?? 'System' }}</strong>
                                            @if($activity->user)
                                                <span class="badge badge-{{ $activity->user->role === 'admin' ? 'danger' : ($activity->user->role === 'agent' ? 'warning' : 'info') }}">
                                                {{ ucfirst($activity->user->role) }}
                                            </span>
                                            @endif

                                            @if($activity->action == 'created')
                                                created this task
                                            @elseif($activity->action == 'status_updated')
                                                changed status from
                                                <strong class="text-warning">{{ ucfirst(str_replace('_', ' ', $activity->old_status ?? 'Unknown')) }}</strong>
                                                to
                                                <strong class="text-success">{{ ucfirst(str_replace('_', ' ', $activity->new_status ?? 'Unknown')) }}</strong>
                                            @elseif($activity->action == 'completed')
                                                marked this task as completed
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle"></i> No activities recorded yet.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <style>
        /* Responsive Grid Layout */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        /* Detail Cards */
        .detail-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
        }

        .detail-card-header {
            padding: 15px 20px;
            font-weight: 600;
            color: white;
        }

        .detail-card-header i {
            margin-right: 8px;
        }

        .detail-card-body {
            padding: 20px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            color: #6c757d;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 500;
            color: #2c3e50;
            text-align: right;
            word-break: break-word;
            max-width: 60%;
        }

        /* Description Card */
        .description-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 20px;
        }

        .description-card-header {
            padding: 15px 20px;
            font-weight: 600;
            color: white;
        }

        .description-card-header i {
            margin-right: 8px;
        }

        .description-card-body {
            padding: 20px;
            line-height: 1.6;
            color: #495057;
        }

        /* Update Status Card */
        .update-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 20px;
        }

        .update-card-header {
            padding: 15px 20px;
            font-weight: 600;
            color: #856404;
            background: #fff3cd;
        }

        .update-card-header i {
            margin-right: 8px;
        }

        .update-card-body {
            padding: 20px;
        }

        .status-update-form {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .status-select-wrapper {
            flex: 2;
        }

        .status-button-wrapper {
            flex: 1;
        }

        /* Timeline Card */
        .timeline-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
        }

        .timeline-card-header {
            padding: 15px 20px;
            font-weight: 600;
            color: white;
            background: #6c757d;
        }

        .timeline-card-header i {
            margin-right: 8px;
        }

        .timeline-card-body {
            padding: 20px;
            max-height: 500px;
            overflow-y: auto;
        }

        /* Timeline Styles */
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }

        .timeline-item-wrapper {
            position: relative;
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
        }

        .timeline-item-wrapper:last-child {
            margin-bottom: 0;
        }

        .timeline-icon {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            z-index: 1;
        }

        .timeline-icon-success {
            background: #28a745;
            color: white;
        }

        .timeline-icon-warning {
            background: #ffc107;
            color: #856404;
        }

        .timeline-icon-primary {
            background: #007bff;
            color: white;
        }

        .timeline-content {
            flex: 1;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 12px 15px;
        }

        .timeline-time {
            font-size: 11px;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .timeline-time i {
            margin-right: 3px;
        }

        .timeline-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: #2c3e50;
            font-size: 14px;
        }

        .timeline-body {
            font-size: 13px;
            color: #6c757d;
            line-height: 1.5;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* Badge Styles */
        .badge {
            padding: 4px 8px;
            font-size: 10px;
            border-radius: 20px;
            margin-left: 5px;
        }

        .text-danger {
            color: #dc3545 !important;
            font-weight: 600;
        }

        .text-warning {
            color: #ffc107 !important;
        }

        .text-success {
            color: #28a745 !important;
        }

        /* Responsive Breakpoints */
        @media (max-width: 992px) {
            .details-grid {
                gap: 15px;
            }
        }

        @media (max-width: 768px) {
            .details-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .detail-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }

            .detail-value {
                text-align: left;
                max-width: 100%;
            }

            .status-update-form {
                flex-direction: column;
            }

            .status-select-wrapper,
            .status-button-wrapper {
                width: 100%;
            }

            .action-buttons {
                width: 100%;
                justify-content: flex-start;
                margin-top: 10px;
            }

            .card-header .d-flex {
                flex-direction: column;
                align-items: flex-start !important;
            }

            .timeline {
                padding-left: 20px;
            }

            .timeline::before {
                left: 6px;
            }

            .timeline-icon {
                width: 32px;
                height: 32px;
                font-size: 12px;
            }

            .timeline-content {
                padding: 10px 12px;
            }

            .timeline-title {
                font-size: 13px;
            }

            .timeline-body {
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            .detail-card-header,
            .description-card-header,
            .update-card-header,
            .timeline-card-header {
                padding: 12px 15px;
                font-size: 14px;
            }

            .detail-card-body,
            .description-card-body,
            .update-card-body,
            .timeline-card-body {
                padding: 15px;
            }

            .detail-label {
                font-size: 11px;
            }

            .detail-value {
                font-size: 13px;
            }

            .btn-sm {
                padding: 5px 10px;
                font-size: 12px;
            }

            .timeline-icon {
                width: 28px;
                height: 28px;
                font-size: 10px;
            }

            .timeline-content {
                padding: 8px 10px;
            }

            .timeline-title {
                font-size: 12px;
            }

            .badge {
                font-size: 9px;
                padding: 3px 6px;
            }
        }
    </style>

@endsection
