<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Staff Management</h1>
            <p class="text-muted">Add, edit, and manage your bar staff members</p>
        </div>
        <div class="col-md-4 text-end">
            <button wire:click="openCreateModal" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add Staff Member
            </button>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" 
                   class="form-control" 
                   placeholder="Search by name or email..." 
                   wire:model.live="searchQuery">
        </div>
        <div class="col-md-6">
            <select class="form-select" wire:model.live="filterRole">
                <option value="all">All Roles</option>
                @foreach($roles as $role)
                    <option value="{{ $role['name'] }}">{{ ucfirst($role['name']) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @if(count($users) > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td><strong>{{ $user['name'] }}</strong></td>
                            <td>{{ $user['email'] }}</td>
                            <td>
                                @if(count($user['roles']) > 0)
                                    @foreach($user['roles'] as $role)
                                        <span class="badge bg-info">{{ ucfirst($role['name']) }}</span>
                                    @endforeach
                                @else
                                    <span class="badge bg-secondary">No Role</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($user['created_at'])->format('d M Y') }}</td>
                            <td>
                                <button wire:click="openEditModal({{ $user['id'] }})" 
                                        class="btn btn-sm btn-outline-primary" 
                                        title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button wire:click="deleteUser({{ $user['id'] }})" 
                                        onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                                        class="btn btn-sm btn-outline-danger" 
                                        title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-people" style="font-size: 2rem;"></i>
            <p class="mt-3 mb-0">No staff members found</p>
        </div>
    @endif

    <!-- Modal -->
    @if($showModal)
        <div class="modal show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title">
                            {{ $isEditing ? 'Edit Staff Member' : 'Add Staff Member' }}
                        </h5>
                        <button type="button" wire:click="closeModal" class="btn-close" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit="save">
                            <div class="mb-3">
                                <label class="form-label">Name *</label>
                                <input type="text" 
                                       class="form-control @error('form.name') is-invalid @enderror" 
                                       wire:model="form.name"
                                       placeholder="Full name">
                                @error('form.name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" 
                                       class="form-control @error('form.email') is-invalid @enderror" 
                                       wire:model="form.email"
                                       placeholder="email@example.com">
                                @error('form.email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ $isEditing ? 'New Password (leave empty to keep current)' : 'Password' }} *</label>
                                <input type="password" 
                                       class="form-control @error('form.password') is-invalid @enderror" 
                                       wire:model="form.password"
                                       placeholder="Enter password">
                                @error('form.password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Role *</label>
                                <select class="form-select @error('form.role') is-invalid @enderror" 
                                        wire:model="form.role">
                                    <option value="">Select a role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role['name'] }}">{{ ucfirst($role['name']) }}</option>
                                    @endforeach
                                </select>
                                @error('form.role') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="modal-footer">
                                <button type="button" wire:click="closeModal" class="btn btn-secondary">Cancel</button>
                                <button type="submit" class="btn btn-primary">
                                    {{ $isEditing ? 'Update' : 'Add' }} Staff Member
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
