@extends('admin.admin_dashboard')
@section('title') Edit Task - {{ $task->task_name }} @endsection

@section('admin')

{{--    <div class="content-wrapper">--}}
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h1 class="card-title">Edit Task - {{ $task->task_name }}</h1>
                        <div>
                            <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View Task
                            </a>
                            <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to Tasks
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card card-warning">
                    <div class="card-header"><h3 class="card-title">Edit Task Information</h3></div>
                    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Task Name <span class="text-danger">*</span></label>
                                        <input type="text" name="task_name" class="form-control" value="{{ $task->task_name }}" required>
                                    </div>

                                    @if(isset($orders) && count($orders) > 0)
                                    <div class="form-group" style="background:#f1f5f9; padding:10px; border-radius:6px; border:1px solid #cbd5e1;">
                                        <label for="select_order_id"><i class="fas fa-search text-primary mr-1"></i> Search & Link Order</label>
                                        <select id="select_order_id" name="order_id" class="form-control select2" data-placeholder="Type order #, company name or date to search...">
                                            <option value=""></option>
                                            @foreach($orders as $ord)
                                                <option value="{{ $ord->id }}"
                                                        data-order-number="{{ $ord->order_number }}"
                                                        data-order-name="{{ $ord->description ?: ('Order #' . $ord->order_number) }}"
                                                        data-company-id="{{ $ord->company_id }}"
                                                        data-cert-num="{{ $ord->certificate_number }}"
                                                        {{ ($task->order_id == $ord->id || $task->order_number == $ord->order_number) ? 'selected' : '' }}>
                                                    Order #{{ $ord->order_number }} - {{ $ord->company->name ?? 'N/A' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Order Number</label>
                                                <input type="text" name="order_number" id="order_number" class="form-control" value="{{ $task->order_number }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Receipt No</label>
                                                <input type="text" name="receipt_no" id="receipt_no" class="form-control font-weight-bold" style="background:#f8fafc;" readonly value="{{ $task->receipt_no }}" placeholder="PCSL-YYMMDD-XXXXX">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Order Name</label>
                                        <input type="text" name="order_name" id="order_name" class="form-control" value="{{ $task->order_name }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Certificate Number</label>
                                        <input type="text" name="certificate_number" id="certificate_number" class="form-control font-weight-bold" value="{{ $task->certificate_number }}" placeholder="e.g. PCSL-260824-00001-0001">
                                        <div class="form-check mt-1">
                                            <input type="checkbox" class="form-check-input" id="edit_cert_number" checked>
                                            <label class="form-check-label text-muted small" for="edit_cert_number" style="cursor:pointer;">
                                                <i class="fas fa-edit"></i> Edit certificate number manually
                                            </label>
                                        </div>
                                        <small class="text-muted">Format: PCSL-YYMMDD-XXXXX-YYYY</small>
                                    </div>

                                    <div class="form-group">
                                        <label>Company</label>
                                        <select name="company_id" id="company_id" class="form-control select2" data-placeholder="Search company...">
                                            <option value=""></option>
                                            @foreach($companies as $company)
                                                <option value="{{ $company->id }}" {{ $task->company_id == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Assign To</label>
                                        <select name="assigned_to" class="form-control">
                                            <option value="">Select User</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ ucfirst($user->role) }})</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Assigned by: {{ $task->assignedBy->name ?? 'N/A' }}</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Payment Status</label>
                                        <select name="payment_status" class="form-control">
                                            <option value="due" {{ $task->payment_status == 'due' ? 'selected' : '' }}>Due</option>
                                            <option value="paid" {{ $task->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                            <option value="partial_paid" {{ $task->payment_status == 'partial_paid' ? 'selected' : '' }}>Partial Paid</option>
                                            <option value="unpaid" {{ $task->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Total Payment (৳)</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text font-weight-bold">৳</span>
                                            </div>
                                            <input type="number" step="0.01" name="total_payment" class="form-control" value="{{ $task->total_payment }}">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Initial Payment (৳)</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text font-weight-bold">৳</span>
                                            </div>
                                            <input type="number" step="0.01" name="initial_payment" class="form-control" value="{{ $task->initial_payment }}">
                                        </div>
                                        <small class="text-muted">Payable: ৳{{ number_format($task->payable_amount, 2) }}</small>
                                    </div>

                                    <div class="form-group">
                                        <label>Task Status</label>
                                        <select name="current_status" class="form-control">
                                            <option value="open" {{ $task->current_status == 'open' ? 'selected' : '' }}>Open</option>
                                            <option value="ongoing" {{ $task->current_status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                            <option value="closed_by_owner" {{ $task->current_status == 'closed_by_owner' ? 'selected' : '' }}>Closed by Owner</option>
                                            <option value="completed_without_payment" {{ $task->current_status == 'completed_without_payment' ? 'selected' : '' }}>Completed without Payment</option>
                                            <option value="completed" {{ $task->current_status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Due Date <small class="text-muted d-inline">(Auto-filled from Order)</small></label>
                                        <input type="date" name="due_date" id="due_date" class="form-control font-weight-bold" style="background:#f8fafc; cursor: not-allowed;" readonly value="{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="4">{{ $task->description }}</textarea>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Task</button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <script>
        $(document).ready(function() {
            $('#select_order_id').on('change', function() {
                let selected = $(this).find(':selected');
                let orderNum = selected.data('order-number');
                let orderName = selected.data('order-name');
                let companyId = selected.data('company-id');
                let certNum = selected.data('cert-num');

                if (orderNum) {
                    $('#order_number').val(orderNum);
                }
                if (orderName) {
                    $('#order_name').val(orderName);
                }
                if (companyId) {
                    $('#company_id').val(companyId).trigger('change.select2');
                }
                if (certNum) {
                    $('#certificate_number').val(certNum);
                }
            });
        });
    </script>
@endsection
