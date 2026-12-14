@extends('admin.admin_dashboard')
@section('title') Edit Order - {{ $order->order_number }} @endsection

@section('admin')

{{--    <div class="content-wrapper">--}}
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h1 class="card-title">Edit Order - {{ $order->order_number }}</h1>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Orders
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary">
                    <div class="card-header"><h3 class="card-title">Edit Order Information</h3></div>
                    <form action="{{ route('orders.update', $order->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company <span class="text-danger">*</span></label>
                                        <select name="company_id" class="form-control" required>
                                            @foreach($companies as $company)
                                                <option value="{{ $company->id }}" {{ $order->company_id == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Order Number <span class="text-danger">*</span></label>
                                        <input type="text" name="order_number" class="form-control" value="{{ $order->order_number }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Total Orders</label>
                                        <input type="number" name="total_order" class="form-control" value="{{ $order->total_order }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Completed Orders</label>
                                        <input type="number" name="completed_order" class="form-control" value="{{ $order->completed_order }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                     <div class="form-group">
                                         <label>Total Amount (৳)</label>
                                         <div class="input-group">
                                             <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                             <input type="number" step="0.01" name="total_amount" class="form-control" value="{{ $order->total_amount }}">
                                         </div>
                                     </div>

                                     <div class="form-group">
                                         <label>Paid Amount (৳)</label>
                                         <div class="input-group">
                                             <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                             <input type="number" step="0.01" name="paid_amount" class="form-control" value="{{ $order->paid_amount }}">
                                         </div>
                                     </div>

                                    <div class="form-group">
                                        <label>Payment Status</label>
                                        <select name="payment_status" class="form-control">
                                            <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                            <option value="partial" {{ $order->payment_status == 'partial' ? 'selected' : '' }}>Partial</option>
                                            <option value="not_paid" {{ $order->payment_status == 'not_paid' ? 'selected' : '' }}>Not Paid</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Work Status</label>
                                        <select name="work_status" class="form-control">
                                            <option value="ongoing" {{ $order->work_status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                            <option value="completed" {{ $order->work_status == 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="not_paid" {{ $order->work_status == 'not_paid' ? 'selected' : '' }}>Not Paid</option>
                                            <option value="closed" {{ $order->work_status == 'closed' ? 'selected' : '' }}>Closed</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Due Date <span class="text-danger">*</span></label>
                                        <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date', $order->due_date ? $order->due_date->format('Y-m-d') : '') }}" required>
                                        @error('due_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Calibrated At</label>
                                        <input type="date" name="calibrated_at" class="form-control" value="{{ $order->calibrated_at ? $order->calibrated_at->format('Y-m-d') : '' }}">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Receipt No</label>
                                                <input type="text" name="receipt_no" id="receipt_no" class="form-control font-weight-bold" style="background:#f8fafc;" readonly value="{{ $order->receipt_no }}" placeholder="PCSL-YYMMDD-XXXXX">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Certificate Number</label>
                                                <input type="text" name="certificate_number" id="certificate_number" class="form-control font-weight-bold" value="{{ $order->certificate_number }}" placeholder="PCSL-YYMMDD-XXXXX-0001">
                                                <div class="form-check mt-1">
                                                    <input type="checkbox" class="form-check-input" id="edit_cert_number" checked>
                                                    <label class="form-check-label text-muted small" for="edit_cert_number" style="cursor:pointer;">
                                                        <i class="fas fa-edit"></i> Edit certificate number manually
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ $order->description }}</textarea>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Order</button>
                            <a href="{{ route('orders.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
