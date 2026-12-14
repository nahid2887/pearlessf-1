@extends('admin.admin_dashboard')
@section('title') Add New Task @endsection

@section('admin')

{{--    <div class="content-wrapper">--}}
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h1 class="card-title">Add New Task</h1>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> <span class="d-none d-sm-inline">Back to Tasks</span>
                            <span class="d-inline d-sm-none">Back</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-tasks"></i> Task Information
                        </h3>
                    </div>

                    <form action="{{ route('tasks.store') }}" method="POST" id="taskForm">
                        @csrf
                        <div class="card-body">
                            <!-- Responsive Form Grid -->
                            <div class="form-grid">
                                <!-- Left Column -->
                                <div class="form-column">
                                    <div class="form-group">
                                        <label for="task_name">Task Name <span class="required">*</span></label>
                                        <input type="text" name="task_name" id="task_name"
                                               class="form-control @error('task_name') is-invalid @enderror"
                                               value="{{ old('task_name') }}"
                                               placeholder="Enter task name" required>
                                        @error('task_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    @if(isset($orders) && count($orders) > 0)
                                    <div class="form-group" style="background:#f1f5f9; padding:10px; border-radius:6px; border:1px solid #cbd5e1;">
                                        <label for="select_order_id"><i class="fas fa-search text-primary mr-1"></i> Search & Link from Order</label>
                                        <select id="select_order_id" name="order_id" class="form-control select2" data-placeholder="Type order #, company name or date to search...">
                                            <option value=""></option>
                                            @foreach($orders as $ord)
                                                <option value="{{ $ord->id }}"
                                                        data-order-number="{{ $ord->order_number }}"
                                                        data-order-name="{{ $ord->description ?: ('Order #' . $ord->order_number) }}"
                                                        data-company-id="{{ $ord->company_id }}"
                                                        data-order-date="{{ $ord->order_date ? $ord->order_date->format('Y-m-d') : '' }}"
                                                        data-due-date="{{ $ord->due_date ? $ord->due_date->format('Y-m-d') : '' }}"
                                                        data-receipt-no="{{ $ord->receipt_no }}"
                                                        data-cert-num="{{ $ord->certificate_number }}">
                                                    Order #{{ $ord->order_number }} - {{ $ord->company->name ?? 'N/A' }} (Due: {{ $ord->due_date ? $ord->due_date->format('Y-m-d') : 'N/A' }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="order_number">Order Number</label>
                                                <input type="text" name="order_number" id="order_number"
                                                       class="form-control" value="{{ old('order_number') }}"
                                                       placeholder="e.g., 0001">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="receipt_no">Receipt No</label>
                                                <input type="text" name="receipt_no" id="receipt_no"
                                                       class="form-control font-weight-bold" style="background:#f8fafc;" readonly
                                                       value="{{ old('receipt_no') }}" placeholder="PCSL-YYMMDD-XXXXX">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="order_name">Order Name</label>
                                        <input type="text" name="order_name" id="order_name"
                                               class="form-control" value="{{ old('order_name') }}"
                                               placeholder="Enter order name">
                                    </div>

                                    <div class="form-group">
                                        <label for="certificate_number">Certificate Number</label>
                                        <input type="text" name="certificate_number" id="certificate_number"
                                               class="form-control font-weight-bold" style="background:#f8fafc;" readonly
                                               value="{{ old('certificate_number') }}"
                                               placeholder="e.g. PCSL-260824-00001-0001">
                                        <div class="form-check mt-1">
                                            <input type="checkbox" class="form-check-input" id="edit_cert_number">
                                            <label class="form-check-label text-muted small" for="edit_cert_number" style="cursor:pointer;">
                                                <i class="fas fa-edit"></i> Edit certificate number manually
                                            </label>
                                        </div>
                                        <small class="text-muted">Format: PCSL-YYMMDD-XXXXX-YYYY</small>
                                    </div>

                                    <div class="form-group">
                                        <label for="company_id">Company</label>
                                        <select name="company_id" id="company_id" class="form-control select2">
                                            <option value="">Select Company</option>
                                            @foreach($companies as $company)
                                                <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                                    {{ $company->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="assigned_to">Assign To</label>
                                        <select name="assigned_to" id="assigned_to" class="form-control select2">
                                            <option value="">Select User</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }} <span class="text-muted">({{ ucfirst($user->role) }})</span>
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="form-column">
                                    <div class="form-group">
                                        <label for="payment_status">Payment Status <span class="required">*</span></label>
                                        <select name="payment_status" id="payment_status" class="form-control" required>
                                            <option value="due" {{ old('payment_status') == 'due' ? 'selected' : '' }}>Due</option>
                                            <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                            <option value="partial_paid" {{ old('payment_status') == 'partial_paid' ? 'selected' : '' }}>Partial Paid</option>
                                            <option value="unpaid" {{ old('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                        </select>
                                    </div>

                                    <div class="form-row">
                                         <div class="form-group half">
                                             <label for="total_payment">Total Payment (৳) <span class="required">*</span></label>
                                             <div class="input-group">
                                                 <div class="input-group-prepend">
                                                     <span class="input-group-text font-weight-bold">৳</span>
                                                 </div>
                                                 <input type="number" step="0.01" name="total_payment" id="total_payment"
                                                        class="form-control @error('total_payment') is-invalid @enderror"
                                                        value="{{ old('total_payment', 0) }}" required>
                                             </div>
                                             @error('total_payment')
                                             <span class="invalid-feedback">{{ $message }}</span>
                                             @enderror
                                         </div>

                                         <div class="form-group half">
                                             <label for="initial_payment">Initial Payment (৳)</label>
                                             <div class="input-group">
                                                 <div class="input-group-prepend">
                                                     <span class="input-group-text font-weight-bold">৳</span>
                                                 </div>
                                                 <input type="number" step="0.01" name="initial_payment" id="initial_payment"
                                                        class="form-control" value="{{ old('initial_payment', 0) }}">
                                             </div>
                                             <small class="text-muted">Payable: ৳<span id="payable_amount">0.00</span></small>
                                         </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="current_status">Task Status <span class="required">*</span></label>
                                        <select name="current_status" id="current_status" class="form-control" required>
                                            <option value="open" {{ old('current_status') == 'open' ? 'selected' : '' }}>Open</option>
                                            <option value="ongoing" {{ old('current_status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                            <option value="closed_by_owner" {{ old('current_status') == 'closed_by_owner' ? 'selected' : '' }}>Closed by Owner</option>
                                            <option value="completed_without_payment" {{ old('current_status') == 'completed_without_payment' ? 'selected' : '' }}>Completed without Payment</option>
                                            <option value="completed" {{ old('current_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="due_date">Due Date <small class="text-muted d-inline">(Auto-filled from Order)</small></label>
                                        <input type="date" name="due_date" id="due_date"
                                               class="form-control font-weight-bold" style="background:#f8fafc; cursor: not-allowed;" readonly
                                               value="{{ old('due_date') }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Description Section -->
                            <div class="form-group full-width">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" class="form-control"
                                          rows="4" placeholder="Enter task description...">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> <span class="d-none d-sm-inline">Create Task</span>
                                <span class="d-inline d-sm-none">Create</span>
                            </button>
                            <button type="reset" class="btn btn-secondary" onclick="resetForm()">
                                <i class="fas fa-undo"></i> <span class="d-none d-sm-inline">Reset</span>
                            </button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-danger">
                                <i class="fas fa-times"></i> <span class="d-none d-sm-inline">Cancel</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <script>
        // Calculate payable amount dynamically
        const totalPaymentInput = document.getElementById('total_payment');
        const initialPaymentInput = document.getElementById('initial_payment');
        const payableSpan = document.getElementById('payable_amount');

        function calculatePayable() {
            const total = parseFloat(totalPaymentInput.value) || 0;
            const initial = parseFloat(initialPaymentInput.value) || 0;
            const payable = total - initial;
            payableSpan.textContent = payable.toFixed(2);
        }

        totalPaymentInput.addEventListener('input', calculatePayable);
        initialPaymentInput.addEventListener('input', calculatePayable);

        // Reset form function
        function resetForm() {
            document.getElementById('taskForm').reset();
            calculatePayable();

            // Reset select dropdowns to default
            document.getElementById('payment_status').value = 'due';
            document.getElementById('current_status').value = 'open';

            // Clear validation errors
            document.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
        }

        // Initial calculation
        calculatePayable();
    </script>

    <style>
        /* Form Grid Layout */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 20px;
        }

        .form-column {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.half {
            margin-bottom: 0;
        }

        .full-width {
            grid-column: span 2;
        }

        .required {
            color: #dc3545;
        }

        label {
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
            color: #495057;
            font-size: 13px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
        }

        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
        }

        .input-group-text {
            background-color: #e9ecef;
            border: 1px solid #ced4da;
            border-radius: 6px 0 0 6px;
        }

        .input-group .form-control {
            border-radius: 0 6px 6px 0;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .invalid-feedback {
            display: block;
            font-size: 12px;
            color: #dc3545;
            margin-top: 5px;
        }

        .text-muted {
            font-size: 12px;
            color: #6c757d;
            margin-top: 5px;
            display: block;
        }

        /* Card Footer Buttons */
        .card-footer .btn {
            margin-right: 8px;
            padding: 8px 20px;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .full-width {
                grid-column: span 1;
            }
        }

        @media (max-width: 768px) {
            .card-header .d-flex {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .form-group.half {
                margin-bottom: 20px;
            }

            .card-footer {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            }

            .card-footer .btn {
                flex: 1;
                text-align: center;
                margin-right: 0;
            }
        }

        @media (max-width: 480px) {
            .form-control {
                padding: 8px 10px;
                font-size: 13px;
            }

            label {
                font-size: 12px;
            }

            .card-footer .btn {
                padding: 6px 12px;
                font-size: 12px;
            }

            .card-title {
                font-size: 16px;
            }
        }

        /* Animation */
        .form-control:focus {
            border-color: #007bff;
        }

        /* Loading state for select2 if used */
        .select2-container .select2-selection--single {
            height: 42px;
            border-radius: 6px;
            border-color: #ced4da;
        }
    </style>

    <script>
        $(document).ready(function() {
            function updateTaskCertNumbers() {
                let companyId = $('#company_id').val();
                let orderId = $('#select_order_id').val();
                let dueDate = $('#due_date').val();

                if (!companyId && !orderId) return;

                $.ajax({
                    url: '{{ route("certificates.get-next-number") }}',
                    method: 'GET',
                    data: {
                        company_id: companyId,
                        order_id: orderId,
                        order_date: dueDate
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
                    updateTaskCertNumbers();
                }
            });

            $('#select_order_id').on('change', function() {
                let selected = $(this).find(':selected');
                let orderNum = selected.data('order-number');
                let orderName = selected.data('order-name');
                let companyId = selected.data('company-id');
                let receiptNo = selected.data('receipt-no');
                let certNum = selected.data('cert-num');
                let dueDate = selected.data('due-date');

                if (orderNum) {
                    $('#order_number').val(orderNum);
                }
                if (orderName && !$('#order_name').val()) {
                    $('#order_name').val(orderName);
                }
                if (companyId) {
                    $('#company_id').val(companyId).trigger('change.select2');
                }
                if (receiptNo) {
                    $('#receipt_no').val(receiptNo);
                }
                if (dueDate) {
                    $('#due_date').val(dueDate);
                }
                if (certNum) {
                    $('#certificate_number').val(certNum);
                } else {
                    updateTaskCertNumbers();
                }
            });

            $('#company_id').on('change', function() {
                updateTaskCertNumbers();
            });

            $('#due_date').on('change', function() {
                updateTaskCertNumbers();
            });
        });
    </script>
@endsection
