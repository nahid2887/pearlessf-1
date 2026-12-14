@extends('admin.admin_dashboard')
@section('title') Add New Order @endsection

@section('admin')

{{--    <div class="content-wrapper">--}}
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h1 class="card-title">Add New Order</h1>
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
                    <div class="card-header"><h3 class="card-title">Order Information</h3></div>
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company <span class="text-danger">*</span></label>
                                        <select name="company_id" class="form-control @error('company_id') is-invalid @enderror" required>
                                            <option value="">Select Company</option>
                                            @foreach($companies as $company)
                                                <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('company_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                         <label>Order Number <span class="text-danger">*</span></label>
                                         <input type="text" name="order_number" class="form-control @error('order_number') is-invalid @enderror" value="{{ old('order_number', $nextOrderNumber ?? '0001') }}" required>
                                         <small class="text-muted">Auto-incrementing sequence starting from 0001</small>
                                         @error('order_number')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                     </div>

                                    <div class="form-group">
                                        <label>Total Orders <span class="text-danger">*</span></label>
                                        <input type="number" name="total_order" class="form-control @error('total_order') is-invalid @enderror" value="{{ old('total_order', 0) }}" required>
                                        @error('total_order')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Completed Orders</label>
                                        <input type="number" name="completed_order" class="form-control @error('completed_order') is-invalid @enderror" value="{{ old('completed_order', 0) }}">
                                        @error('completed_order')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Ongoing Orders</label>
                                        <input type="number" name="ongoing_order" class="form-control @error('ongoing_order') is-invalid @enderror" value="{{ old('ongoing_order', 0) }}">
                                        @error('ongoing_order')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                     <div class="form-group">
                                         <label>Total Amount (৳) <span class="text-danger">*</span></label>
                                         <div class="input-group">
                                             <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                             <input type="number" step="0.01" name="total_amount" class="form-control @error('total_amount') is-invalid @enderror" value="{{ old('total_amount', 0) }}" placeholder="0.00" required>
                                         </div>
                                         @error('total_amount')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                                     </div>

                                     <div class="form-group">
                                         <label>Paid Amount (৳)</label>
                                         <div class="input-group">
                                             <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                             <input type="number" step="0.01" name="paid_amount" class="form-control @error('paid_amount') is-invalid @enderror" value="{{ old('paid_amount', 0) }}" placeholder="0.00">
                                         </div>
                                         @error('paid_amount')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                                     </div>

                                    <div class="form-group">
                                        <label>Payment Status</label>
                                        <select name="payment_status" class="form-control">
                                            <option value="pending">Pending</option>
                                            <option value="paid">Paid</option>
                                            <option value="partial">Partial</option>
                                            <option value="not_paid">Not Paid</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Work Status</label>
                                        <select name="work_status" class="form-control">
                                            <option value="ongoing">Ongoing</option>
                                            <option value="completed">Completed</option>
                                            <option value="not_paid">Not Paid</option>
                                            <option value="closed">Closed</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Order Date</label>
                                        <input type="date" name="order_date" class="form-control" value="{{ old('order_date') }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Due Date <span class="text-danger">*</span></label>
                                        <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date') }}" required>
                                        @error('due_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Calibrated At</label>
                                        <input type="date" name="calibrated_at" id="calibrated_at" class="form-control" value="{{ old('calibrated_at') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Receipt No</label>
                                        <input type="text" name="receipt_no" id="receipt_no" class="form-control font-weight-bold" style="background:#f8fafc;" readonly value="{{ old('receipt_no') }}" placeholder="PCSL-YYMMDD-XXXXX">
                                        <small class="text-muted">Format: PCSL-YYMMDD-XXXXX</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Certificate Number</label>
                                        <input type="text" name="certificate_number" id="certificate_number" class="form-control font-weight-bold" style="background:#f8fafc;" readonly value="{{ old('certificate_number') }}" placeholder="PCSL-YYMMDD-XXXXX-0001">
                                        <div class="form-check mt-1">
                                            <input type="checkbox" class="form-check-input" id="edit_cert_number">
                                            <label class="form-check-label text-muted small" for="edit_cert_number" style="cursor:pointer;">
                                                <i class="fas fa-edit"></i> Edit certificate number manually
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>Calibration Notes</label>
                                <textarea name="calibration_notes" class="form-control" rows="3">{{ old('calibration_notes') }}</textarea>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create Order</button>
                            <a href="{{ route('orders.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <script>
        $(document).ready(function() {
            function updateOrderCertNumbers() {
                let companyId = $('select[name="company_id"]').val();
                let orderDate = $('input[name="order_date"]').val();

                if (!companyId) return;

                $.ajax({
                    url: '{{ route("certificates.get-next-number") }}',
                    method: 'GET',
                    data: {
                        company_id: companyId,
                        order_date: orderDate
                    },
                    success: function(res) {
                        if (res.receipt_no) {
                            $('#receipt_no').val(res.receipt_no);
                        }
                        if (!$('#edit_cert_number').is(':checked')) {
                            $('#certificate_number').val(res.certificate_number);
                        }
                    }
                });
            }

            $('#edit_cert_number').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#certificate_number').prop('readonly', false).focus().css('background', '#ffffff');
                } else {
                    $('#certificate_number').prop('readonly', true).css('background', '#f8fafc');
                    updateOrderCertNumbers();
                }
            });

            $('select[name="company_id"]').on('change', updateOrderCertNumbers);
            $('input[name="order_date"]').on('change', updateOrderCertNumbers);
        });
    </script>
@endsection
