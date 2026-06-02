<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Orders</h1>
            <p class="text-muted">Track and manage all customer orders</p>
        </div>
        <div class="col-md-4">
            <div class="input-group">
                <input type="text"
                       class="form-control"
                       placeholder="Search by customer..."
                       wire:model.live="searchQuery">
                <select class="form-select" wire:model.live="filterStatus" style="max-width:150px;">
                    <option value="all">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($isLoading)
        <div class="text-center py-5"><div class="spinner-border text-primary"></div></div>
    @elseif(count($orders) > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Bill</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Staff</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><strong>#{{ $order['id'] }}</strong></td>
                            <td>{{ $order['bill']['customer']['name'] ?? 'N/A' }}</td>
                            <td>#{{ $order['bill']['id'] }}</td>
                            <td>
                                <span class="badge bg-{{ $order['status'] === 'pending' ? 'warning' : ($order['status'] === 'completed' ? 'success' : 'danger') }}">
                                    {{ ucfirst($order['status']) }}
                                </span>
                            </td>
                            <td>MWK {{ number_format($order['subtotal'], 2) }}</td>
                            <td>{{ $order['user']['name'] ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($order['created_at'])->format('d M Y H:i') }}</td>
                            <td>
                                <button wire:click="viewOrder({{ $order['id'] }})"
                                        class="btn btn-sm btn-outline-primary"
                                        title="View Details">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @if($order['status'] === 'pending')
                                    <button wire:click="updateOrderStatus({{ $order['id'] }}, 'completed')"
                                            class="btn btn-sm btn-outline-success"
                                            title="Mark Completed">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                    <button wire:click="updateOrderStatus({{ $order['id'] }}, 'cancelled')"
                                            onclick="confirm('Cancel this order?') || event.stopImmediatePropagation()"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Cancel">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-inbox" style="font-size:2rem;"></i>
            <p class="mt-3 mb-0">No orders found</p>
        </div>
    @endif

    {{-- Order Detail Modal --}}
    @if($showOrderModal && $selectedOrder)
        <div class="modal show d-block" tabindex="-1" style="background:rgba(0,0,0,.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            Order #{{ $selectedOrder['id'] }}
                            <span class="badge ms-2 bg-{{ $selectedOrder['status'] === 'pending' ? 'warning' : ($selectedOrder['status'] === 'completed' ? 'success' : 'danger') }}">
                                {{ ucfirst($selectedOrder['status']) }}
                            </span>
                        </h5>
                        <button wire:click="closeOrderModal" class="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <small class="text-muted d-block">Customer</small>
                                <strong>{{ $selectedOrder['bill']['customer']['name'] ?? 'N/A' }}</strong>
                                <small class="text-muted d-block">{{ $selectedOrder['bill']['customer']['phone'] ?? '' }}</small>
                            </div>
                            <div class="col-sm-3">
                                <small class="text-muted d-block">Served by</small>
                                <strong>{{ $selectedOrder['user']['name'] ?? 'N/A' }}</strong>
                            </div>
                            <div class="col-sm-3">
                                <small class="text-muted d-block">Bill</small>
                                <strong>#{{ $selectedOrder['bill']['id'] }}</strong>
                            </div>
                        </div>

                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($selectedOrder['order_items'] as $line)
                                    <tr>
                                        <td>{{ $line['inventory_item']['name'] ?? '—' }}</td>
                                        <td class="text-center">{{ $line['quantity'] }}</td>
                                        <td class="text-end">MWK {{ number_format($line['unit_price'], 2) }}</td>
                                        <td class="text-end">MWK {{ number_format($line['subtotal'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="fw-bold">
                                    <td colspan="3" class="text-end">Total</td>
                                    <td class="text-end text-primary">MWK {{ number_format($selectedOrder['subtotal'], 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <div>
                            @if($selectedOrder['status'] === 'pending')
                                <button wire:click="updateOrderStatus({{ $selectedOrder['id'] }}, 'completed')"
                                        class="btn btn-success btn-sm me-2">
                                    <i class="bi bi-check-circle me-1"></i>Mark Completed
                                </button>
                                <button wire:click="updateOrderStatus({{ $selectedOrder['id'] }}, 'cancelled')"
                                        onclick="confirm('Cancel this order?') || event.stopImmediatePropagation()"
                                        class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-x-circle me-1"></i>Cancel Order
                                </button>
                            @endif
                        </div>
                        <button wire:click="closeOrderModal" class="btn btn-secondary btn-sm">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
