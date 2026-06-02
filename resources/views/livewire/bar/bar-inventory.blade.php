<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Inventory</h1>
            <p class="text-muted">View stock levels and update quantities</p>
        </div>
        <div class="col-md-4">
            <div class="d-flex gap-2 align-items-center">
                <input type="text"
                       class="form-control"
                       placeholder="Search items..."
                       wire:model.live="searchQuery">
                <div class="form-check form-switch ms-1 text-nowrap">
                    <input class="form-check-input" type="checkbox" id="lowStock" wire:model.live="showLowStock">
                    <label class="form-check-label small" for="lowStock">Low Stock</label>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Category tabs --}}
    <div class="mb-3">
        <div class="btn-group flex-wrap" role="group">
            @foreach($categories as $cat)
                <button type="button"
                        class="btn btn-outline-secondary {{ $activeCategory === $cat['id'] ? 'active' : '' }}"
                        wire:click="selectCategory({{ $cat['id'] }})">
                    {{ $cat['name'] }}
                </button>
            @endforeach
        </div>
    </div>

    @if(count($items) > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Unit</th>
                        <th>Price</th>
                        <th>On Hand</th>
                        <th>Reorder Level</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr class="{{ $item['quantity_on_hand'] <= $item['reorder_level'] ? 'table-warning' : '' }}">
                            <td><strong>{{ $item['name'] }}</strong></td>
                            <td>{{ $item['category']['name'] ?? 'N/A' }}</td>
                            <td>{{ $item['unit'] }}</td>
                            <td>MWK {{ number_format($item['price'], 2) }}</td>
                            <td>
                                <span class="fw-bold {{ $item['quantity_on_hand'] <= $item['reorder_level'] ? 'text-danger' : 'text-success' }}">
                                    {{ $item['quantity_on_hand'] }}
                                </span>
                            </td>
                            <td>{{ $item['reorder_level'] }}</td>
                            <td>
                                @if($item['quantity_on_hand'] <= 0)
                                    <span class="badge bg-danger">Out of Stock</span>
                                @elseif($item['quantity_on_hand'] <= $item['reorder_level'])
                                    <span class="badge bg-warning text-dark">Low Stock</span>
                                @elseif($item['is_available'])
                                    <span class="badge bg-success">In Stock</span>
                                @else
                                    <span class="badge bg-secondary">Unavailable</span>
                                @endif
                            </td>
                            <td>
                                <button wire:click="openEditModal({{ $item['id'] }})"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Update Stock">
                                    <i class="bi bi-pencil"></i> Update
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-box-seam" style="font-size:2rem;"></i>
            <p class="mt-3 mb-0">No inventory items found</p>
        </div>
    @endif

    {{-- Stock Update Modal --}}
    @if($showEditModal && $editItem)
        <div class="modal show d-block" tabindex="-1" style="background:rgba(0,0,0,.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Update Stock — {{ $editItem['name'] }}</h5>
                        <button wire:click="closeEditModal" class="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="bg-light rounded p-3 mb-3 d-flex justify-content-between">
                            <div>
                                <small class="text-muted d-block">Current stock</small>
                                <strong>{{ $editItem['quantity_on_hand'] }} {{ $editItem['unit'] }}</strong>
                            </div>
                            <div>
                                <small class="text-muted d-block">Reorder level</small>
                                <strong>{{ $editItem['reorder_level'] }}</strong>
                            </div>
                            <div>
                                <small class="text-muted d-block">Price</small>
                                <strong>MWK {{ number_format($editItem['price'], 2) }}</strong>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Quantity ({{ $editItem['unit'] }})</label>
                            <input type="number"
                                   class="form-control form-control-lg @error('newQuantity') is-invalid @enderror"
                                   wire:model="newQuantity"
                                   min="0"
                                   step="1"
                                   placeholder="Enter new quantity">
                            @error('newQuantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="closeEditModal" class="btn btn-secondary">Cancel</button>
                        <button wire:click="updateStock" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Save Stock
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
