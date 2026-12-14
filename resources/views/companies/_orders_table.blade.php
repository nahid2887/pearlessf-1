{{-- Partial: companies/_orders_table.blade.php
     Rendered server-side and swapped in via AJAX on pagination.
     DO NOT include full page layout here — table + pagination only. --}}

<div class="table-responsive">
    <table class="table table-hover table-striped mb-0" id="ordersTable">
        <thead>
        <tr>
            <th>#</th>
            <th>Order #</th>
            <th>Date</th>
            <th>Total</th>
            <th>Completed</th>
            <th>Ongoing</th>
            <th>Amount</th>
            <th>Payment</th>
            <th>Work Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $orders->firstItem() + $loop->index }}</td>
                <td><strong>{{ $order->order_number }}</strong></td>
                <td>{{ $order->order_date ? $order->order_date->format('d M Y') : 'N/A' }}</td>
                <td>{{ $order->total_order }}</td>
                <td>{{ $order->completed_order }}</td>
                <td>{{ $order->ongoing_order }}</td>
                <td><span class="font-weight-bold">৳{{ number_format($order->total_amount, 2) }}</span></td>
                <td>{!! $order->payment_status_badge !!}</td>
                <td>{!! $order->work_status_badge !!}</td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('orders.show', $order->id) }}"
                           class="btn btn-primary" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        @auth
                            @if(Auth::user()->role === 'admin' || Auth::user()->hasPermission('orders'))
                                <a href="{{ route('orders.edit', $order->id) }}"
                                   class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger"
                                        onclick="deleteOrder({{ $order->id }}, '{{ $order->order_number }}')"
                                        title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            @endif
                        @endauth
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="text-center py-4">
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle"></i> No orders found for this company.
                        <a href="{{ route('orders.create', ['company_id' => $company->id]) }}"
                           class="btn btn-success btn-sm ml-2">
                            <i class="fas fa-plus"></i> Create First Order
                        </a>
                    </div>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
@if($orders->lastPage() > 1)
<div class="d-flex justify-content-between align-items-center px-3 pt-3 pb-1">
    <small class="text-muted">
        Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }}
        of {{ $orders->total() }} orders
    </small>
    <nav aria-label="Orders pagination">
        <ul class="pagination pagination-sm mb-0">

            {{-- Previous --}}
            <li class="page-item {{ $orders->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link ajax-page" href="#"
                   data-page="{{ $orders->currentPage() - 1 }}"
                   aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            {{-- Page numbers --}}
            @for($p = max(1, $orders->currentPage() - 2); $p <= min($orders->lastPage(), $orders->currentPage() + 2); $p++)
                <li class="page-item {{ $orders->currentPage() === $p ? 'active' : '' }}">
                    <a class="page-link ajax-page" href="#" data-page="{{ $p }}">{{ $p }}</a>
                </li>
            @endfor

            {{-- Next --}}
            <li class="page-item {{ $orders->currentPage() === $orders->lastPage() ? 'disabled' : '' }}">
                <a class="page-link ajax-page" href="#"
                   data-page="{{ $orders->currentPage() + 1 }}"
                   aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>

        </ul>
    </nav>
</div>
@endif
