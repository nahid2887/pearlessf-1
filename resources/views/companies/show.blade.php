@extends('admin.admin_dashboard')
@section('title')
    Company Details - {{ $company->name }}
@endsection

@section('admin')

{{--    <div class="content-wrapper">--}}
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="card-title">Company Details</h1>
                        <div>
                            <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit Company
                            </a>
                            <a href="{{ route('companies.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to Companies
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- Company Information Column -->
                    <div class="col-md-4">
                        <!-- Company Logo Card -->
                        <div class="card card-primary card-outline">
                            <div class="card-body box-profile">
                                <div class="text-center">
                                    @php
                                        $companyLogo = $company && $company->logo ? asset('storage/' . $company->logo) : null;
                                        $firstLetter = $company ? strtoupper(substr($company->name, 0, 1)) : 'C';
                                    @endphp

                                    @if($companyLogo && file_exists(public_path(str_replace('/storage/', '/storage/', parse_url($companyLogo, PHP_URL_PATH)))))
                                        <div class="circular-frame-show mx-auto">
                                            <img src="{{ $companyLogo }}" alt="{{ $company->name }}">
                                        </div>
                                    @else
                                        <div class="letter-avatar-show mx-auto">
                                            {{ $firstLetter }}
                                        </div>
                                    @endif
                                </div>

                                <h3 class="profile-username text-center">{{ $company->name }}</h3>
                                <p class="text-muted text-center">
                                <span class="payment-status-badge">
                                    {!! $company->payment_status_badge !!}
                                </span>
                                </p>

                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item">
                                        <b><i class="fas fa-envelope"></i> Primary Email</b>
                                        <a class="float-right">{{ $company->email_primary ?? 'N/A' }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b><i class="fas fa-envelope"></i> Alternative Email</b>
                                        <a class="float-right">{{ $company->email_alternative ?? 'N/A' }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b><i class="fas fa-phone"></i> Primary Contact</b>
                                        <a class="float-right">{{ $company->contact_primary ?? 'N/A' }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b><i class="fas fa-phone"></i> Alternative Contact</b>
                                        <a class="float-right">{{ $company->contact_alternative ?? 'N/A' }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b><i class="fas fa-map-marker-alt"></i> Address</b>
                                        <a class="float-right">{{ $company->full_address }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b><i class="fas fa-calendar"></i> Member Since</b>
                                        <a class="float-right">{{ $company->created_at->format('M d, Y') }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b><i class="fas fa-clock"></i> Last Updated</b>
                                        <a class="float-right">{{ $company->updated_at->format('M d, Y') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Order Statistics Column -->
                    <div class="col-md-8">
                        <!-- Statistics Cards -->
                        <div class="row">
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3>{{ $company->orders->count() }}</h3>
                                        <p>Total Orders</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <a href="{{ route('orders.index', ['company_id' => $company->id]) }}"
                                       class="small-box-footer">
                                        View All <i class="fas fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3>{{ $company->orders->where('work_status', 'completed')->count() }}</h3>
                                        <p>Completed</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <a href="{{ route('orders.index', ['company_id' => $company->id, 'work_status' => 'completed']) }}"
                                       class="small-box-footer">
                                        View <i class="fas fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h3>{{ $company->orders->where('work_status', 'ongoing')->count() }}</h3>
                                        <p>Ongoing</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-spinner"></i>
                                    </div>
                                    <a href="{{ route('orders.index', ['company_id' => $company->id, 'work_status' => 'ongoing']) }}"
                                       class="small-box-footer">
                                        View <i class="fas fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-danger">
                                    <div class="inner">
                                        <h3>{{ $company->orders->where('payment_status', 'not_paid')->count() }}</h3>
                                        <p>Not Paid</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <a href="{{ route('orders.index', ['company_id' => $company->id, 'payment_status' => 'not_paid']) }}"
                                       class="small-box-footer">
                                        View <i class="fas fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Summary -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card card-info">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="fas fa-chart-line"></i> Financial Summary
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4 text-center">
                                                <h4>Total Amount</h4>
                                                <h3 class="text-primary">৳{{ number_format($company->orders->sum('total_amount'), 2) }}</h3>
                                            </div>
                                            <div class="col-md-4 text-center">
                                                <h4>Paid Amount</h4>
                                                <h3 class="text-success">৳{{ number_format($company->orders->sum('paid_amount'), 2) }}</h3>
                                            </div>
                                            <div class="col-md-4 text-center">
                                                <h4>Due Amount</h4>
                                                <h3 class="text-danger">৳{{ number_format($company->orders->sum('total_amount') - $company->orders->sum('paid_amount'), 2) }}</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Orders List -->
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-list"></i> Orders List ({{ $company->orders->count() }} Orders)
                                </h3>
                                <div class="card-tools">
                                    <a href="{{ route('orders.create', ['company_id' => $company->id]) }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-plus"></i> Add Order
                                    </a>
                                </div>
                            </div>
                            {{-- #orders-table-wrapper is swapped on AJAX pagination --}}
                            <div class="card-body p-0" id="orders-table-wrapper">
                                @include('companies._orders_table', [
                                    'company' => $company,
                                    'orders'  => $company->orders()->orderBy('created_at','desc')->paginate(10),
                                ])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // ── Delete order (SweetAlert) ────────────────────────────────────
        function deleteOrder(orderId, orderNumber) {
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete order: ${orderNumber}. This action cannot be undone!`,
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
                    form.action = `/orders/${orderId}`;
                    form.innerHTML = `@csrf @method('DELETE')`;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // ── AJAX pagination — only the #orders-table-wrapper refreshes ───
        const ordersAjaxUrl = '{{ route('companies.orders', $company->id) }}';
        const wrapper       = document.getElementById('orders-table-wrapper');

        function loadOrdersPage(page) {
            // Show a subtle loading indicator
            wrapper.style.opacity = '0.5';
            wrapper.style.pointerEvents = 'none';

            fetch(`${ordersAjaxUrl}?page=${page}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            })
            .then(r => r.json())
            .then(data => {
                wrapper.innerHTML = data.html;
                wrapper.style.opacity = '1';
                wrapper.style.pointerEvents = '';
                // Scroll smoothly to the orders card
                wrapper.closest('.card').scrollIntoView({ behavior: 'smooth', block: 'start' });
                // Re-bind pagination clicks in the newly injected HTML
                bindPaginationClicks();
            })
            .catch(() => {
                wrapper.style.opacity = '1';
                wrapper.style.pointerEvents = '';
            });
        }

        function bindPaginationClicks() {
            wrapper.querySelectorAll('.ajax-page').forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const page = parseInt(this.dataset.page, 10);
                    if (!isNaN(page)) loadOrdersPage(page);
                });
            });
        }

        // Bind on initial load
        bindPaginationClicks();
    </script>

    <style>
        .circular-frame-show {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border: 3px solid #007bff;
            margin: 0 auto;
        }

        .circular-frame-show img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .letter-avatar-show {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border: 3px solid #007bff;
            margin: 0 auto;
        }

        .mx-auto {
            margin-left: auto !important;
            margin-right: auto !important;
        }

        .small-box {
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .small-box .inner {
            padding: 10px;
        }

        .small-box h3 {
            font-size: 35px;
            font-weight: bold;
            margin: 0 0 10px 0;
            white-space: nowrap;
            padding: 0;
        }

        .small-box p {
            font-size: 15px;
            margin-bottom: 0;
        }

        .small-box .icon {
            font-size: 70px;
            position: absolute;
            top: 10px;
            right: 10px;
            opacity: 0.3;
        }

        .table th {
            background-color: #f8f9fa;
            border-top: none;
        }

        .badge {
            padding: 5px 10px;
            font-size: 11px;
            border-radius: 3px;
        }

        .btn-group-sm .btn {
            margin: 0 2px;
        }
    </style>

@endsection
