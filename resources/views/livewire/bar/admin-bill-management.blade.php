<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Bill Management</h1>
            <p class="text-muted">Track and manage customer bills and payments</p>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text"
                   class="form-control"
                   placeholder="Search by customer name or phone..."
                   wire:model.live="searchQuery">
        </div>
        <div class="col-md-6">
            <select class="form-select" wire:model.live="filterStatus">
                <option value="all">All Bills</option>
                <option value="open">Open</option>
                <option value="partially_paid">Partially Paid</option>
                <option value="settled">Settled</option>
            </select>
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
    @elseif(count($bills) > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Bill #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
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
                            <td>
                                <p class="mb-0 fw-bold">{{ $bill['customer']['name'] ?? 'N/A' }}</p>
                                <small class="text-muted">{{ $bill['customer']['phone'] ?? '' }}</small>
                            </td>
                            <td>MWK {{ number_format($bill['total_amount'], 2) }}</td>
                            <td class="text-success fw-semibold">MWK {{ number_format($bill['amount_paid'], 2) }}</td>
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
                            <td>{{ \Carbon\Carbon::parse($bill['created_at'])->format('d M Y') }}</td>
                            <td>
                                @if(in_array($bill['status'], ['open', 'partially_paid']) && $bill['balance_due'] > 0)
                                    <button wire:click="openPaymentModal({{ $bill['id'] }})"
                                            class="btn btn-sm btn-outline-success"
                                            title="Record Payment">
                                        <i class="bi bi-cash-coin"></i> Pay
                                    </button>
                                    <button wire:click="markAsPaid({{ $bill['id'] }})"
                                            onclick="confirm('Mark bill #{{ $bill['id'] }} as fully paid?') || event.stopImmediatePropagation()"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Mark Fully Paid">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                @else
                                    <span class="badge bg-success-subtle text-success px-3 py-2">
                                        <i class="bi bi-check-circle me-1"></i>Settled
                                    </span>
                                @endif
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

    {{-- Payment Modal --}}
    @if($showModal && $selectedBill)
        <div class="modal show d-block" tabindex="-1" style="background:rgba(0,0,0,.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Record Payment — Bill #{{ $selectedBill['id'] }}</h5>
                        <button wire:click="closeModal" class="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card bg-light mb-3">
                            <div class="card-body">
                                <p class="mb-1"><strong>{{ $selectedBill['customer']['name'] ?? 'N/A' }}</strong></p>
                                <p class="mb-1 small text-muted">{{ $selectedBill['customer']['phone'] ?? '' }}</p>
                                <hr class="my-2">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <small class="text-muted d-block">Total</small>
                                        <strong>MWK {{ number_format($selectedBill['total_amount'], 2) }}</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block">Paid</small>
                                        <strong class="text-success">MWK {{ number_format($selectedBill['amount_paid'], 2) }}</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block">Balance</small>
                                        <strong class="text-danger">MWK {{ number_format($selectedBill['balance_due'], 2) }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Payment Amount (MWK)</label>
                            <input type="number"
                                   step="0.01"
                                   min="0.01"
                                   max="{{ $selectedBill['balance_due'] }}"
                                   class="form-control form-control-lg @error('paymentAmount') is-invalid @enderror"
                                   wire:model="paymentAmount"
                                   placeholder="0.00">
                            @error('paymentAmount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Max: MWK {{ number_format($selectedBill['balance_due'], 2) }}</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="closeModal" class="btn btn-secondary">Cancel</button>
                        <button wire:click="recordPayment" class="btn btn-success">
                            <i class="bi bi-check-lg me-1"></i>Record Payment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
