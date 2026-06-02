<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1">Welcome back, {{ auth()->user()->name }}</h1>
                    <p class="text-muted">Here's what's happening in your bar today</p>
                </div>
                <div class="text-end">
                    <p class="mb-0 small text-muted">{{ now()->format('l, F j, Y') }}</p>
                    <p class="mb-0 small text-muted">{{ now()->format('H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics Row 1 -->
    <div class="row mb-4">
        <!-- Inventory Tile -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-2">📦 Inventory</p>
                            <h3 class="mb-0">{{ $inventoryCount }}</h3>
                            <p class="text-muted small mb-0">Total Items</p>
                        </div>
                        <span class="badge bg-danger">{{ $lowStockCount }} Low</span>
                    </div>
                </div>
                <div class="card-footer bg-light border-top">
                    <a href="{{ route('bar.inventory') }}" class="btn btn-sm btn-outline-primary w-100">
                        Manage Stock
                    </a>
                </div>
            </div>
        </div>

        <!-- Bills Tile -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-2">💰 Bills</p>
                            <h3 class="mb-0">{{ $billsOpenCount }}</h3>
                            <p class="text-muted small mb-0">Open Bills</p>
                        </div>
                        <span class="badge bg-warning">MWK {{ number_format($billsOpenAmount, 0) }}</span>
                    </div>
                </div>
                <div class="card-footer bg-light border-top">
                    <a href="{{ route('bar.bills') }}" class="btn btn-sm btn-outline-primary w-100">
                        View Bills
                    </a>
                </div>
            </div>
        </div>

        <!-- Staff Tile -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-2">👥 Staff</p>
                            <h3 class="mb-0">{{ $staffCount }}</h3>
                            <p class="text-muted small mb-0">Team Members</p>
                        </div>
                        <span class="badge bg-info">Active</span>
                    </div>
                </div>
                <div class="card-footer bg-light border-top">
                    <a href="{{ route('bar.staff') }}" class="btn btn-sm btn-outline-primary w-100">
                        Manage Team
                    </a>
                </div>
            </div>
        </div>

        <!-- Today's Sales Tile -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-2">📊 Today</p>
                            <h3 class="mb-0">MWK {{ number_format($todaySales, 0) }}</h3>
                            <p class="text-muted small mb-0">{{ $todayOrders }} transactions</p>
                        </div>
                        <span class="badge bg-success">{{ $todayOrders }}</span>
                    </div>
                </div>
                <div class="card-footer bg-light border-top">
                    <a href="{{ route('bar.pos') }}" class="btn btn-sm btn-outline-primary w-100">
                        Open POS
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Section -->
    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'))
    <div class="row mb-4">
        <div class="col-12">
            <h5 class="mb-3">📈 Admin Tools</h5>
        </div>
        <!-- Admin Features Row -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card h-100 border-0 shadow-sm border-top border-primary" style="border-top-width: 3px !important;">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-plus-circle text-primary" style="font-size: 2rem;"></i>
                    </div>
                    <h5 class="card-title">Add Staff</h5>
                    <p class="card-text small text-muted">Manage team members, assign roles</p>
                </div>
                <div class="card-footer bg-light border-top">
                    <a href="{{ route('admin.users') }}" class="btn btn-sm btn-primary w-100">
                        Manage Staff
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card h-100 border-0 shadow-sm border-top border-success" style="border-top-width: 3px !important;">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-box-seam text-success" style="font-size: 2rem;"></i>
                    </div>
                    <h5 class="card-title">Manage Inventory</h5>
                    <p class="card-text small text-muted">Add/edit products and quantities</p>
                </div>
                <div class="card-footer bg-light border-top">
                    <a href="{{ route('admin.inventory') }}" class="btn btn-sm btn-success w-100">
                        Inventory
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card h-100 border-0 shadow-sm border-top border-danger" style="border-top-width: 3px !important;">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-graph-up text-danger" style="font-size: 2rem;"></i>
                    </div>
                    <h5 class="card-title">Sales Reconciliation</h5>
                    <p class="card-text small text-muted">Cash in vs unpaid bills balance</p>
                </div>
                <div class="card-footer bg-light border-top">
                    <a href="{{ route('admin.sales') }}" class="btn btn-sm btn-danger w-100">
                        Reconcile Sales
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card h-100 border-0 shadow-sm border-top border-warning" style="border-top-width: 3px !important;">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-file-earmark-text text-warning" style="font-size: 2rem;"></i>
                    </div>
                    <h5 class="card-title">Check Bills</h5>
                    <p class="card-text small text-muted">Filter and manage customer bills</p>
                </div>
                <div class="card-footer bg-light border-top">
                    <a href="{{ route('admin.bills') }}" class="btn btn-sm btn-warning w-100">
                        View Bills
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Activity Section -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">Recent Orders</h5>
                </div>
                <div class="card-body p-0">
                    @if(count($recentOrders) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders as $order)
                                        <tr>
                                            <td>{{ $order['bill']['customer']['name'] ?? 'N/A' }}</td>
                                            <td>MWK {{ number_format($order['subtotal'], 2) }}</td>
                                            <td>{{ \Carbon\Carbon::parse($order['created_at'])->diffForHumans() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            No recent orders
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">Recent Bills</h5>
                </div>
                <div class="card-body p-0">
                    @if(count($recentBills) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Bill #</th>
                                        <th>Customer</th>
                                        <th>Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentBills as $bill)
                                        <tr>
                                            <td>#{{ $bill['id'] }}</td>
                                            <td>{{ $bill['customer']['name'] ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $bill['balance_due'] > 0 ? 'danger' : 'success' }}">
                                                    MWK {{ number_format($bill['balance_due'], 2) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            No recent bills
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
