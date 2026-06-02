<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Sales Reports</h1>
            <p class="text-muted">View sales analytics and performance metrics</p>
        </div>
    </div>

    <div class="row mb-4 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Report Type</label>
            <select class="form-select" wire:model.live="reportType">
                <option value="daily">Daily Sales</option>
                <option value="sales">Sales by Category</option>
                <option value="staff">Sales by Staff</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Start Date</label>
            <input type="date" class="form-control" wire:model.live="startDate">
        </div>
        <div class="col-md-3">
            <label class="form-label">End Date</label>
            <input type="date" class="form-control" wire:model.live="endDate">
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100" wire:click="generateReport" wire:loading.attr="disabled">
                <span wire:loading wire:target="generateReport" class="spinner-border spinner-border-sm me-1"></span>
                <i class="bi bi-arrow-clockwise" wire:loading.remove wire:target="generateReport"></i>
                Generate Report
            </button>
        </div>
    </div>

    @if($isLoading)
        <div class="text-center py-5"><div class="spinner-border text-primary"></div></div>
    @elseif(count($reportData) > 0)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    @if($reportType === 'daily') Daily Sales Report
                    @elseif($reportType === 'sales') Sales by Category
                    @else Sales by Staff Member
                    @endif
                </h5>
                <small class="text-muted">
                    {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} –
                    {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                </small>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            @if($reportType === 'daily')
                                <th>Date</th>
                                <th>Bills</th>
                                <th>Total Sales</th>
                            @elseif($reportType === 'sales')
                                <th>Category</th>
                                <th>Orders</th>
                                <th>Total Sales</th>
                            @else
                                <th>Staff Member</th>
                                <th>Orders Processed</th>
                                <th>Total Sales</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach($reportData as $row)
                            @php $grandTotal += (float)($row['total_sales'] ?? 0); @endphp
                            <tr>
                                @if($reportType === 'daily')
                                    <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                                    <td><span class="badge bg-info">{{ $row['bill_count'] }}</span></td>
                                @elseif($reportType === 'sales')
                                    {{-- category_name is now populated by the query (not raw ID) --}}
                                    <td><strong>{{ $row['category_name'] ?? '—' }}</strong></td>
                                    <td><span class="badge bg-info">{{ $row['order_count'] }}</span></td>
                                @else
                                    <td><strong>{{ $row['user']['name'] ?? 'Unknown' }}</strong></td>
                                    <td><span class="badge bg-info">{{ $row['orders_count'] }}</span></td>
                                @endif
                                <td><strong class="text-primary">MWK {{ number_format($row['total_sales'], 2) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="{{ $reportType === 'daily' ? 2 : 2 }}" class="text-end fw-bold">Grand Total</td>
                            <td class="fw-bold text-primary">MWK {{ number_format($grandTotal, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-bar-chart-line" style="font-size:2rem;"></i>
            <p class="mt-3 mb-0">No data available for the selected period</p>
        </div>
    @endif
</div>
