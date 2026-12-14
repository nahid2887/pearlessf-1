@extends('admin.admin_dashboard')
@section('title') Order Details - {{ $order->order_number }} @endsection

@section('admin')
{{----}}
{{--    <div class="content-wrapper">--}}
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h1 class="card-title">Order Details - {{ $order->order_number }}</h1>
                        <div>
                            @auth @if(Auth::user()->role === 'admin')
                                <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            @endif @endauth
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-primary">
                            <div class="card-header"><h3>Order Information</h3></div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <tr><th width="40%">Order Number</th><td>{{ $order->order_number }}</td></tr>
                                    <tr><th>Company</th><td>{{ $order->company->name }}</td></tr>
                                    <tr><th>Total Orders</th><td>{{ $order->total_order }}</td></tr>
                                    <tr><th>Completed Orders</th><td>{{ $order->completed_order }}</td></tr>
                                    <tr><th>Ongoing Orders</th><td>{{ $order->ongoing_order }}</td></tr>
                                    <tr><th>Order Date</th><td>{{ $order->order_date ? $order->order_date->format('Y-m-d') : 'N/A' }}</td></tr>
                                    <tr><th>Due Date</th><td>{{ $order->due_date ? $order->due_date->format('Y-m-d') : 'N/A' }}</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card card-success">
                            <div class="card-header"><h3>Payment & Status</h3></div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <tr><th width="40%">Total Amount</th><td><strong class="text-primary">৳{{ number_format($order->total_amount, 2) }}</strong></td></tr>
                                    <tr><th>Paid Amount</th><td><strong class="text-success">৳{{ number_format($order->paid_amount, 2) }}</strong></td></tr>
                                    <tr><th>Remaining Amount</th><td class="text-danger"><strong>৳{{ number_format($order->remaining_amount, 2) }}</strong></td></tr>
                                    <tr><th>Payment Status</th><td>{!! $order->payment_status_badge !!}</td></tr>
                                    <tr><th>Work Status</th><td>{!! $order->work_status_badge !!}</td></tr>
                                    <tr><th>Calibrated At</th><td>{{ $order->calibrated_at ? $order->calibrated_at->format('Y-m-d') : 'N/A' }}</td></tr>
                                    <tr><th>Receipt No</th><td><span class="badge badge-info font-weight-bold" style="font-size:13px;">{{ $order->receipt_no ?? 'N/A' }}</span></td></tr>
                                    <tr><th>Certificate Number</th><td><span class="badge badge-primary font-weight-bold" style="font-size:13px;">{{ $order->certificate_number ?? 'N/A' }}</span></td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                @if($order->description)
                    <div class="card card-info">
                        <div class="card-header"><h3>Description</h3></div>
                        <div class="card-body">{{ $order->description }}</div>
                    </div>
                @endif

                @if($order->calibration_notes)
                    <div class="card card-warning">
                        <div class="card-header"><h3>Calibration Notes</h3></div>
                        <div class="card-body">{{ $order->calibration_notes }}</div>
                    </div>
                @endif
            </div>
        </section>
    </div>

@endsection
