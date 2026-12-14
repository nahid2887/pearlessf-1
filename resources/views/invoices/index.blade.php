@extends('admin.admin_dashboard')
@section('title', 'Invoices')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center flex-wrap py-2">
                <h1 class="m-0" style="font-size: 24px; font-weight: 700; color: #1e293b;">
                    <i class="fas fa-file-invoice-dollar text-primary mr-2"></i> Invoices
                </h1>
                <div>
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-tasks mr-1"></i> Go to Tasks
                    </a>
                    <a href="{{ route('mailbox.index', ['folder' => 'sent']) }}" class="btn btn-outline-primary btn-sm ml-1">
                        <i class="fas fa-envelope mr-1"></i> Check Mailbox
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <!-- Summary Cards -->
            <div class="row mb-3">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $stats['total_count'] }}</h3>
                            <p>Total Invoices</p>
                        </div>
                        <div class="icon"><i class="fas fa-file-invoice"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>{{ number_format($stats['total_billed'], 2) }}</h3>
                            <p>Total Billed</p>
                        </div>
                        <div class="icon"><i class="fas fa-calculator"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ number_format($stats['total_paid'], 2) }}</h3>
                            <p>Total Paid</p>
                        </div>
                        <div class="icon"><i class="fas fa-check-circle"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ number_format($stats['total_due'], 2) }}</h3>
                            <p>Total Due</p>
                        </div>
                        <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
                    </div>
                </div>
            </div>

            <!-- Filters & Table -->
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <form method="GET" action="{{ route('invoices.index') }}" class="row align-items-center">
                        <div class="col-md-5 mb-2 mb-md-0">
                            <input type="text" name="search" class="form-control form-control-sm"
                                   placeholder="Search invoice #, task name, order #, company..."
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3 mb-2 mb-md-0">
                            <select name="payment_status" class="form-control form-control-sm">
                                <option value="">All Payment Statuses</option>
                                <option value="due" {{ request('payment_status') === 'due' ? 'selected' : '' }}>Due</option>
                                <option value="partial_paid" {{ request('payment_status') === 'partial_paid' ? 'selected' : '' }}>Partial Paid</option>
                                <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                        <div class="col-md-4 text-md-right">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-search mr-1"></i> Filter
                            </button>
                            @if(request('search') || request('payment_status'))
                                <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm ml-1">
                                    <i class="fas fa-times mr-1"></i> Clear
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Invoice #</th>
                                <th>Task</th>
                                <th>Company</th>
                                <th>Order #</th>
                                <th class="text-right">Total</th>
                                <th class="text-right">Paid</th>
                                <th class="text-right">Due</th>
                                <th>Status</th>
                                <th>Mail</th>
                                <th>Date</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoices as $invoice)
                                <tr>
                                    <td>
                                        <a href="{{ route('invoices.show', $invoice->id) }}" class="font-weight-bold text-primary">
                                            {{ $invoice->invoice_number }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($invoice->task)
                                            <a href="{{ route('tasks.show', $invoice->task_id) }}">{{ $invoice->task_name }}</a>
                                        @else
                                            {{ $invoice->task_name }}
                                        @endif
                                    </td>
                                    <td>
                                        <div>{{ $invoice->company->name ?? 'N/A' }}</div>
                                        @if($invoice->company && ($invoice->company->email_primary || $invoice->company->email_alternative))
                                            <small class="text-muted">{{ $invoice->company->email_primary ?: $invoice->company->email_alternative }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $invoice->order_number ?: 'N/A' }}</td>
                                    <td class="text-right">{{ number_format((float) $invoice->total_amount, 2) }}</td>
                                    <td class="text-right text-success">{{ number_format((float) $invoice->paid_amount, 2) }}</td>
                                    <td class="text-right font-weight-bold {{ (float) $invoice->due_amount > 0 ? 'text-danger' : 'text-success' }}">
                                        {{ number_format((float) $invoice->due_amount, 2) }}
                                    </td>
                                    <td>{!! $invoice->payment_status_badge !!}</td>
                                    <td>
                                        @if($invoice->email_sent)
                                            <span class="badge badge-success" title="Sent {{ $invoice->email_sent_at ? $invoice->email_sent_at->format('d M Y H:i') : '' }}">
                                                <i class="fas fa-check"></i> Sent
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">Not Sent</span>
                                        @endif
                                    </td>
                                    <td>{{ $invoice->invoice_date ? $invoice->invoice_date->format('d M, Y') : $invoice->created_at->format('d M, Y') }}</td>
                                    <td class="text-right text-nowrap">
                                        <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-xs btn-info" title="View Invoice">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('invoices.pdf', $invoice->id) }}" class="btn btn-xs btn-danger" title="Download PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                        @if($invoice->payment_status !== 'paid')
                                            <form action="{{ route('invoices.mark-paid', $invoice->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Mark invoice {{ $invoice->invoice_number }} as Paid?');">
                                                @csrf
                                                <button type="submit" class="btn btn-xs btn-success" title="Mark as Paid">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('invoices.resend', $invoice->id) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Resend invoice {{ $invoice->invoice_number }} to company email?');">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-primary" title="Resend Invoice Email">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </form>
                                        @if(Auth::user() && Auth::user()->role === 'admin')
                                            <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Delete invoice {{ $invoice->invoice_number }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-outline-danger" title="Delete Invoice">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-4 text-muted">
                                        <i class="fas fa-file-invoice fa-2x mb-2 d-block"></i>
                                        No invoices found yet. Invoices are automatically created and saved here when a task with payment due is marked as completed.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($invoices->hasPages())
                    <div class="card-footer bg-white">
                        {{ $invoices->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
