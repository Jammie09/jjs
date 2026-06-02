<x-guest-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h2 class="h4 mb-0">Dashboard</h2>
                        <p class="text-muted small mb-0">Welcome to the Bar Management System</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="mb-3" style="font-size: 2rem;">
                                            <i class="bi bi-cup-hot text-primary"></i>
                                        </div>
                                        <h5 class="card-title">Bar POS</h5>
                                        <p class="text-muted small">Process orders and manage transactions</p>
                                        <a href="{{ route('bar.pos') }}" class="btn btn-sm btn-primary">Open POS</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="mb-3" style="font-size: 2rem;">
                                            <i class="bi bi-receipt text-success"></i>
                                        </div>
                                        <h5 class="card-title">Orders</h5>
                                        <p class="text-muted small">View and track all orders</p>
                                        <a href="{{ route('bar.orders') }}" class="btn btn-sm btn-primary">View Orders</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="mb-3" style="font-size: 2rem;">
                                            <i class="bi bi-file-earmark-text text-info"></i>
                                        </div>
                                        <h5 class="card-title">Bills</h5>
                                        <p class="text-muted small">Manage customer bills and payments</p>
                                        <a href="{{ route('bar.bills') }}" class="btn btn-sm btn-primary">View Bills</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="mb-3" style="font-size: 2rem;">
                                            <i class="bi bi-box-seam text-warning"></i>
                                        </div>
                                        <h5 class="card-title">Inventory</h5>
                                        <p class="text-muted small">Track stock and supplies</p>
                                        <a href="{{ route('bar.inventory') }}" class="btn btn-sm btn-primary">View Inventory</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'))
                        <hr class="my-4">
                        <h5 class="mb-3">Admin Tools</h5>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="mb-3" style="font-size: 2rem;">
                                            <i class="bi bi-bar-chart-line text-danger"></i>
                                        </div>
                                        <h5 class="card-title">Reports</h5>
                                        <p class="text-muted small">View sales and performance reports</p>
                                        <a href="{{ route('bar.reports') }}" class="btn btn-sm btn-primary">View Reports</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="mb-3" style="font-size: 2rem;">
                                            <i class="bi bi-people text-secondary"></i>
                                        </div>
                                        <h5 class="card-title">Staff</h5>
                                        <p class="text-muted small">Manage staff members and roles</p>
                                        <a href="{{ route('bar.staff') }}" class="btn btn-sm btn-primary">Manage Staff</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
