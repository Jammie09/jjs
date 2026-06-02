<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Staff</h1>
            <p class="text-muted">View your bar team members and their roles</p>
        </div>
        @if(auth()->user()->hasRole('admin'))
            <div class="col-md-4 text-end">
                <a href="{{ route('admin.users') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus me-1"></i>Manage Staff
                </a>
            </div>
        @endif
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text"
                   class="form-control"
                   placeholder="Search staff..."
                   wire:model.live="searchQuery">
        </div>
        <div class="col-md-6">
            <select class="form-select" wire:model.live="filterRole">
                <option value="all">All Roles</option>
                <option value="admin">Admin</option>
                <option value="manager">Manager</option>
                <option value="bartender">Bartender</option>
                <option value="staff">Staff</option>
            </select>
        </div>
    </div>

    @if(count($staff) > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staff as $user)
                        <tr>
                            <td><strong>{{ $user['name'] }}</strong></td>
                            <td>{{ $user['email'] }}</td>
                            <td>
                                @forelse($user['roles'] as $role)
                                    <span class="badge bg-info">{{ ucfirst($role['name']) }}</span>
                                @empty
                                    <span class="badge bg-secondary">No Role</span>
                                @endforelse
                            </td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>{{ \Carbon\Carbon::parse($user['created_at'])->format('d M Y') }}</td>
                            <td>
                                <button wire:click="viewStaff({{ $user['id'] }})"
                                        class="btn btn-sm btn-outline-primary"
                                        title="View Profile">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @if(auth()->user()->hasRole('admin'))
                                    <a href="{{ route('admin.users') }}"
                                       class="btn btn-sm btn-outline-secondary"
                                       title="Edit in Admin Panel">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-people" style="font-size:2rem;"></i>
            <p class="mt-3 mb-0">No staff members found</p>
        </div>
    @endif

    {{-- Staff Profile Modal --}}
    @if($showStaffModal && $selectedStaff)
        <div class="modal show d-block" tabindex="-1" style="background:rgba(0,0,0,.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-person-circle me-2"></i>{{ $selectedStaff['name'] }}
                        </h5>
                        <button wire:click="closeStaffModal" class="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">Name</dt>
                            <dd class="col-sm-8">{{ $selectedStaff['name'] }}</dd>

                            <dt class="col-sm-4 text-muted">Email</dt>
                            <dd class="col-sm-8">{{ $selectedStaff['email'] }}</dd>

                            <dt class="col-sm-4 text-muted">Role</dt>
                            <dd class="col-sm-8">
                                @forelse($selectedStaff['roles'] as $role)
                                    <span class="badge bg-info">{{ ucfirst($role['name']) }}</span>
                                @empty
                                    <span class="badge bg-secondary">No Role</span>
                                @endforelse
                            </dd>

                            <dt class="col-sm-4 text-muted">Joined</dt>
                            <dd class="col-sm-8">{{ \Carbon\Carbon::parse($selectedStaff['created_at'])->format('d M Y') }}</dd>
                        </dl>
                    </div>
                    <div class="modal-footer">
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('admin.users') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-pencil me-1"></i>Edit in Admin Panel
                            </a>
                        @endif
                        <button wire:click="closeStaffModal" class="btn btn-secondary btn-sm">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
