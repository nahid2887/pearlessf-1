@extends('admin.admin_dashboard')
@section('title')
    Orders
@endsection

@section('admin')

{{--    <div class="content-wrapper">--}}
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h1 class="card-title">Order Management</h1>
                        <div class="d-flex gap-2">
                            @auth
                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('orders.create') }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-plus"></i> Add New Order
                                    </a>
                                @endif
                            @endauth

                        <!-- Export Dropdown - Admin Only -->
                            @auth
                                @if(Auth::user()->role === 'admin')
                                    <div class="dropdown mr-2">
                                        <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                            <i class="fas fa-download"></i> Export
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('orders.export.csv') }}">
                                                <i class="fas fa-file-csv"></i> Export as CSV
                                            </a>
                                            <a class="dropdown-item" href="{{ route('orders.export.pdf') }}">
                                                <i class="fas fa-file-pdf"></i> Export as PDF
                                            </a>
                                        </div>
                                    </div>
                            @endif
                        @endauth

                        <!-- Search Box -->
                            <div class="input-group input-group-sm" style="width: 300px;">
                                <input type="text" id="searchInput" class="form-control" placeholder="Search by order number or company..." value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button type="button" id="searchBtn" class="btn btn-info">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <button type="button" id="clearSearchBtn" class="btn btn-secondary" style="display: {{ request('search') ? 'inline-block' : 'none' }}">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Filter Dropdowns -->
                            <div class="dropdown mr-2">
                                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                    <i class="fas fa-filter"></i> Payment Status
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('orders.index') }}">All</a>
                                    <a class="dropdown-item" href="{{ route('orders.index', ['payment_status' => 'pending']) }}">Pending</a>
                                    <a class="dropdown-item" href="{{ route('orders.index', ['payment_status' => 'paid']) }}">Paid</a>
                                    <a class="dropdown-item" href="{{ route('orders.index', ['payment_status' => 'partial']) }}">Partial</a>
                                    <a class="dropdown-item" href="{{ route('orders.index', ['payment_status' => 'not_paid']) }}">Not Paid</a>
                                </div>
                            </div>

                            <div class="dropdown mr-2">
                                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                    <i class="fas fa-filter"></i> Work Status
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('orders.index') }}">All</a>
                                    <a class="dropdown-item" href="{{ route('orders.index', ['work_status' => 'ongoing']) }}">Ongoing</a>
                                    <a class="dropdown-item" href="{{ route('orders.index', ['work_status' => 'completed']) }}">Completed</a>
                                    <a class="dropdown-item" href="{{ route('orders.index', ['work_status' => 'not_paid']) }}">Not Paid</a>
                                    <a class="dropdown-item" href="{{ route('orders.index', ['work_status' => 'closed']) }}">Closed</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="card card-solid">
                <div class="card-body pb-0">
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

                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Company</th>
                                <th>Total Orders</th>
                                <th>Completed</th>
                                <th>Ongoing</th>
                                <th>Total Amount</th>
                                <th>Payment Status</th>
                                <th>Work Status</th>
                                <th>Order Date</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>
                                        <strong>{{ $order->order_number }}</strong>
                                        @if($order->receipt_no)
                                            <br><span class="badge badge-light border text-muted" style="font-size:11px;" title="Receipt No">{{ $order->receipt_no }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $order->company->name }}</td>
                                    <td>{{ $order->total_order }}</td>
                                    <td>{{ $order->completed_order }}</td>
                                    <td>{{ $order->ongoing_order }}</td>
                                    <td><span class="font-weight-bold">৳{{ number_format($order->total_amount, 2) }}</span></td>
                                    <td>{!! $order->payment_status_badge !!}</td>
                                    <td>{!! $order->work_status_badge !!}</td>
                                    <td>{{ $order->order_date ? $order->order_date->format('Y-m-d') : 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-primary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @auth
                                            @if(Auth::user()->role === 'admin')
                                                <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $order->id }}, '{{ $order->order_number }}')" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        @endauth
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">No orders found.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($orders->hasPages())
                    <div class="card-footer clearfix">
                        <div class="d-flex justify-content-center">
                            {{ $orders->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.getElementById('searchBtn')?.addEventListener('click', function() {
            let searchTerm = document.getElementById('searchInput').value;
            let url = new URL(window.location.href);
            if (searchTerm) {
                url.searchParams.set('search', searchTerm);
            } else {
                url.searchParams.delete('search');
            }
            window.location.href = url.toString();
        });

        document.getElementById('searchInput')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('searchBtn').click();
            }
        });

        document.getElementById('clearSearchBtn')?.addEventListener('click', function() {
            document.getElementById('searchInput').value = '';
            document.getElementById('searchBtn').click();
        });

        function confirmDelete(orderId, orderNumber) {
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
    </script>

    <style>
        .table th { background-color: #f8f9fa; border-top: none; }
        .badge { padding: 5px 10px; font-size: 11px; border-radius: 3px; }
        .btn-group .btn, .dropdown { margin-left: 5px; }
    </style>

@endsection
