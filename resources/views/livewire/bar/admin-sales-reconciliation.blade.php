<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Sales Reconciliation</h1>
            <p class="text-muted">Balance cash received vs outstanding bills</p>
        </div>
    </div>

    {{-- Date Range --}}
    <div class="row mb-4 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Start Date</label>
            <input type="date" class="form-control" wire:model.live="startDate">
        </div>
        <div class="col-md-3">
            <label class="form-label">End Date</label>
            <input type="date" class="form-control" wire:model.live="endDate">
        </div>
        <div class="col-md-3">
            <button wire:click="generateReconciliation" class="btn btn-primary" wire:loading.attr="disabled">
                <span wire:loading wire:target="generateReconciliation" class="spinner-border spinner-border-sm me-1"></span>
                <i class="bi bi-arrow-clockwise" wire:loading.remove wire:target="generateReconciliation"></i>
                Refresh
            </button>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <p class="small mb-1 opacity-75">Total Sales</p>
                    <h3 class="mb-0">MWK {{ number_format($totalSales, 0) }}</h3>
                    <small class="opacity-75">{{ $totalOrders }} orders</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <p class="small mb-1 opacity-75">Cash Received</p>
                    <h3 class="mb-0">MWK {{ number_format($totalCash, 0) }}</h3>
                    <small class="opacity-75">{{ $totalBills }} bills</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body">
                    <p class="small mb-1 opacity-75">Unpaid Amount</p>
                    <h3 class="mb-0">MWK {{ number_format($totalUnpaid, 0) }}</h3>
                    <small class="opacity-75">{{ count($unpaidBills) }} open bills</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm {{ $balance >= 0 ? 'bg-success' : 'bg-danger' }} text-white">
                <div class="card-body">
                    <p class="small mb-1 opacity-75">Balance</p>
                    <h3 class="mb-0">MWK {{ number_format(abs($balance), 0) }}</h3>
                    <small class="opacity-75">{{ $balance >= 0 ? 'Surplus' : 'Shortage' }}</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Reconciliation Status Banner --}}
    <div class="alert {{ $balance >= 0 ? 'alert-success' : 'alert-danger' }} d-flex justify-content-between align-items-center mb-4">
        <div>
            <strong>Reconciliation Status:</strong>
            @if($balance >= 0)
                All cash accounted for. MWK {{ number_format($balance, 0) }} surplus.
            @else
                There is a shortage of MWK {{ number_format(abs($balance), 0) }} unaccounted for.
            @endif
        </div>
        {{-- Export wired to a real Livewire action that streams CSV --}}
        <a href="{{ route('admin.sales.export', ['start' => $startDate, 'end' => $endDate]) }}"
           class="btn btn-sm btn-outline-{{ $balance >= 0 ? 'success' : 'danger' }}">
            <i class="bi bi-download me-1"></i>Export CSV
        </a>
    </div>

    <div class="row mb-4">
        {{-- Daily Breakdown --}}
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Daily Sales Breakdown</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Orders</th>
                                <th>Total Sales</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dailySales as $day)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($day['date'])->format('d M Y') }}</td>
                                    <td><span class="badge bg-info">{{ $day['orders_count'] }}</span></td>
                                    <td><strong>MWK {{ number_format($day['total'], 2) }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">No sales data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Outstanding Bills --}}
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Outstanding Bills</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Bill #</th>
                                <th>Customer</th>
                                <th>Amount Due</th>
                                <th>Age</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($unpaidBills as $bill)
                                @php $days = \Carbon\Carbon::parse($bill['created_at'])->diffInDays(now()); @endphp
                                <tr>
                                    <td>#{{ $bill['id'] }}</td>
                                    <td>{{ $bill['customer']['name'] ?? 'N/A' }}</td>
                                    <td><span class="badge bg-danger">MWK {{ number_format($bill['balance_due'], 2) }}</span></td>
                                    <td class="{{ $days > 7 ? 'text-danger fw-bold' : '' }}">{{ $days }}d</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">All bills settled!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary Stats --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0">Summary</h5>
        </div>
        <div class="card-body">
            <div class="row text-center g-3">
                <div class="col-6 col-md-3">
                    <p class="text-muted small mb-1">Total Transactions</p>
                    <h4 class="mb-0">{{ $totalOrders }}</h4>
                </div>
                <div class="col-6 col-md-3">
                    <p class="text-muted small mb-1">Total Bills</p>
                    <h4 class="mb-0">{{ $totalBills }}</h4>
                </div>
                <div class="col-6 col-md-3">
                    <p class="text-muted small mb-1">Overdue (&gt;7 days)</p>
                    @php
                        $overdueCount = count(array_filter($unpaidBills, fn($b) =>
                            \Carbon\Carbon::parse($b['created_at'])->diffInDays(now()) > 7
                        ));
                    @endphp
                    <h4 class="mb-0 {{ $overdueCount > 0 ? 'text-danger' : '' }}">{{ $overdueCount }}</h4>
                </div>
                <div class="col-6 col-md-3">
                    <p class="text-muted small mb-1">Collection Rate</p>
                    <h4 class="mb-0">
                        {{ $totalSales > 0 ? round(($totalCash / $totalSales) * 100, 1) : 0 }}%
                    </h4>
                </div>
            </div>
        </div>
    </div>
</div>
