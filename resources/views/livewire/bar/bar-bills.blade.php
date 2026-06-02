<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Bills</h1>
            <p class="text-muted">Track and manage customer bills and payments</p>
        </div>
        <div class="col-md-4">
            <div class="input-group">
                <input type="text"
                       class="form-control"
                       placeholder="Search by customer..."
                       wire:model.live="searchQuery">
                <select class="form-select" wire:model.live="filterStatus" style="max-width:150px;">
                    <option value="all">All Bills</option>
                    <option value="open">Open</option>
                    <option value="partially_paid">Part Paid</option>
                    <option value="settled">Settled</option>
                </select>
            </div>
        </div>
    </div>

    @if(count($bills) > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Bill #</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Opened By</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bills as $bill)
                        @php
                            $statusColor = match($bill['status']) {
                                'settled'        => 'success',
                                'partially_paid' => 'warning',
                                default          => 'danger',
                            };
                            $statusLabel = match($bill['status']) {
                                'settled'        => 'Settled',
                                'partially_paid' => 'Part Paid',
                                default          => 'Open',
                            };
                        @endphp
                        <tr>
                            <td><strong>#{{ $bill['id'] }}</strong></td>
                            <td>{{ $bill['customer']['name'] ?? 'N/A' }}</td>
                            <td>{{ $bill['customer']['phone'] ?? '—' }}</td>
                            <td>MWK {{ number_format($bill['total_amount'], 2) }}</td>
                            <td class="text-success">MWK {{ number_format($bill['amount_paid'], 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $bill['balance_due'] > 0 ? 'danger' : 'success' }}">
                                    MWK {{ number_format($bill['balance_due'], 2) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $statusColor }} {{ $statusColor === 'warning' ? 'text-dark' : '' }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td>{{ $bill['opened_by_user']['name'] ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($bill['created_at'])->format('d M Y H:i') }}</td>
                            <td>
                                <button wire:click="viewBill({{ $bill['id'] }})"
                                        class="btn btn-sm btn-outline-primary"
                                        title="View Details">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-file-earmark-text" style="font-size:2rem;"></i>
            <p class="mt-3 mb-0">No bills found</p>
        </div>
    @endif

    {{-- Bill Detail Modal --}}
    @if($showBillModal && $selectedBill)
        <div class="modal show d-block" tabindex="-1" style="background:rgba(0,0,0,.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            Bill #{{ $selectedBill['id'] }}
                            &mdash; {{ $selectedBill['customer']['name'] ?? 'N/A' }}
                        </h5>
                        <button wire:click="closeBillModal" class="btn-close"></button>
                    </div>
                    <div class="modal-body">

                        {{-- Bill summary --}}
                        <div class="row mb-3 g-2">
                            <div class="col-sm-3">
                                <div class="bg-light rounded p-2 text-center">
                                    <small class="text-muted d-block">Total</small>
                                    <strong>MWK {{ number_format($selectedBill['total_amount'], 2) }}</strong>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="bg-light rounded p-2 text-center">
                                    <small class="text-muted d-block">Paid</small>
                                    <strong class="text-success">MWK {{ number_format($selectedBill['amount_paid'], 2) }}</strong>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="bg-light rounded p-2 text-center">
                                    <small class="text-muted d-block">Balance</small>
                                    <strong class="text-danger">MWK {{ number_format($selectedBill['balance_due'], 2) }}</strong>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="bg-light rounded p-2 text-center">
                                    <small class="text-muted d-block">Opened by</small>
                                    <strong>{{ $selectedBill['opened_by_user']['name'] ?? 'N/A' }}</strong>
                                </div>
                            </div>
                        </div>

                        {{-- Orders on this bill --}}
                        @if(isset($selectedBill['orders']) && count($selectedBill['orders']) > 0)
                            @foreach($selectedBill['orders'] as $order)
                                <div class="card mb-2 border-0 shadow-sm">
                                    <div class="card-header bg-light d-flex justify-content-between py-2">
                                        <span class="small fw-semibold">
                                            Order #{{ $order['id'] }} &mdash; {{ $order['user']['name'] ?? 'N/A' }}
                                        </span>
                                        <span class="badge bg-{{ $order['status'] === 'completed' ? 'success' : ($order['status'] === 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($order['status']) }}
                                        </span>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-sm mb-0">
                                            <tbody>
                                                @foreach($order['order_items'] as $line)
                                                    <tr>
                                                        <td class="ps-3">{{ $line['inventory_item']['name'] ?? '—' }}</td>
                                                        <td class="text-center text-muted">× {{ $line['quantity'] }}</td>
                                                        <td class="text-end pe-3">MWK {{ number_format($line['subtotal'], 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted text-center py-3">No orders on this bill yet.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button wire:click="closeBillModal" class="btn btn-secondary btn-sm">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
