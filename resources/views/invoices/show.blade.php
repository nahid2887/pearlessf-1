@extends('admin.admin_dashboard')
@section('title', 'Invoice ' . $invoice->invoice_number)

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center flex-wrap py-2">
                <h1 class="m-0" style="font-size: 24px; font-weight: 700; color: #1e293b;">
                    <i class="fas fa-file-invoice-dollar text-primary mr-2"></i> Invoice {{ $invoice->invoice_number }}
                </h1>
                <div>
                    <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Invoices
                    </a>
                    <a href="{{ route('invoices.pdf', $invoice->id) }}?inline=1" target="_blank" class="btn btn-info btn-sm ml-1">
                        <i class="fas fa-eye mr-1"></i> View PDF
                    </a>
                    <a href="{{ route('invoices.pdf', $invoice->id) }}" class="btn btn-danger btn-sm ml-1">
                        <i class="fas fa-download mr-1"></i> Download PDF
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

            <div class="invoice p-3 p-md-4 mb-3 shadow-sm bg-white" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                <div class="row mb-4">
                    <div class="col-12 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center border-bottom pb-3" style="gap: 10px;">
                        <div>
                            <h3 class="m-0 font-weight-bold text-primary">Peerless Calibration Services Ltd.</h3>
                            <small class="text-muted">Calibration &amp; Testing Laboratory Services</small>
                        </div>
                        <div class="text-left text-sm-right">
                            <h4 class="m-0 font-weight-bold">{{ $invoice->invoice_number }}</h4>
                            <div class="mt-1">{!! $invoice->payment_status_badge !!}</div>
                        </div>
                    </div>
                </div>

                <div class="row invoice-info mb-4">
                    <div class="col-sm-4 invoice-col mb-3 mb-sm-0">
                        <strong>From</strong>
                        <address class="mt-1 mb-0">
                            <strong>Peerless Calibration Services Ltd.</strong><br>
                            Email: {{ config('mail.from.address', 'noreply@peerless.com') }}
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col mb-3 mb-sm-0">
                        <strong>To (Company)</strong>
                        <address class="mt-1 mb-0">
                            <strong>{{ $invoice->company->name ?? 'N/A' }}</strong><br>
                            @if($invoice->company && $invoice->company->full_address && $invoice->company->full_address !== 'N/A')
                                {{ $invoice->company->full_address }}<br>
                            @endif
                            Email: {{ $invoice->company ? ($invoice->company->email_primary ?: ($invoice->company->email_alternative ?: 'N/A')) : 'N/A' }}<br>
                            Phone: {{ $invoice->company ? ($invoice->company->contact_primary ?: ($invoice->company->contact_alternative ?: 'N/A')) : 'N/A' }}
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        <b>Invoice #:</b> {{ $invoice->invoice_number }}<br>
                        <b>Invoice Date:</b> {{ $invoice->invoice_date ? $invoice->invoice_date->format('d M, Y') : $invoice->created_at->format('d M, Y') }}<br>
                        <b>Due Date:</b> {{ $invoice->due_date ? $invoice->due_date->format('d M, Y') : 'On Receipt' }}<br>
                        <b>Order #:</b> {{ $invoice->order_number ?: 'N/A' }}<br>
                        <b>Receipt #:</b> {{ $invoice->receipt_no ?: 'N/A' }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Task / Work Description</th>
                                    <th>Order #</th>
                                    <th class="text-right">Total Amount</th>
                                    <th class="text-right">Paid Amount</th>
                                    <th class="text-right">Due Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <strong>{{ $invoice->task_name }}</strong>
                                        @if($invoice->notes)
                                            <div class="text-muted small mt-1">{{ $invoice->notes }}</div>
                                        @endif
                                    </td>
                                    <td>{{ $invoice->order_number ?: 'N/A' }}</td>
                                    <td class="text-right">{{ number_format((float) $invoice->total_amount, 2) }}</td>
                                    <td class="text-right text-success">{{ number_format((float) $invoice->paid_amount, 2) }}</td>
                                    <td class="text-right font-weight-bold {{ (float) $invoice->due_amount > 0 ? 'text-danger' : 'text-success' }}">
                                        {{ number_format((float) $invoice->due_amount, 2) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <p class="lead mb-2">Email Status</p>
                        @if($invoice->email_sent)
                            <div class="alert alert-success py-2">
                                <i class="fas fa-check-circle mr-1"></i>
                                Invoice email sent {{ $invoice->email_sent_at ? 'on ' . $invoice->email_sent_at->format('d M, Y h:i A') : '' }}.
                                <a href="{{ route('mailbox.index', ['folder' => 'sent']) }}" class="alert-link ml-2">View in Mailbox &rarr;</a>
                            </div>
                        @else
                            <div class="alert alert-warning py-2">
                                <i class="fas fa-info-circle mr-1"></i> Not sent via email yet.
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <th style="width:50%">Total Amount:</th>
                                    <td class="text-right">{{ number_format((float) $invoice->total_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Paid Amount:</th>
                                    <td class="text-right text-success">{{ number_format((float) $invoice->paid_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Balance Due:</th>
                                    <td class="text-right font-weight-bold {{ (float) $invoice->due_amount > 0 ? 'text-danger' : 'text-success' }}" style="font-size: 18px;">
                                        {{ number_format((float) $invoice->due_amount, 2) }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row no-print mt-3 pt-3 border-top">
                    <div class="col-12 d-flex justify-content-between flex-wrap" style="gap: 8px;">
                        <div class="d-flex flex-wrap" style="gap: 6px;">
                            <button onclick="window.print()" class="btn btn-default">
                                <i class="fas fa-print mr-1"></i> Print
                            </button>
                            @if($invoice->task)
                                <a href="{{ route('tasks.show', $invoice->task_id) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-tasks mr-1"></i> View Task
                                </a>
                            @endif
                        </div>
                        <div class="d-flex flex-wrap" style="gap: 6px;">
                            <form action="{{ route('invoices.resend', $invoice->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane mr-1"></i> Send / Resend to Company Email
                                </button>
                            </form>
                            @if($invoice->payment_status !== 'paid')
                                <form action="{{ route('invoices.mark-paid', $invoice->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Mark this invoice as Paid?');">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check-circle mr-1"></i> Mark as Paid
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
