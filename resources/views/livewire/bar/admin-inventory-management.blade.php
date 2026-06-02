<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Inventory Management</h1>
            <p class="text-muted">Add, edit, and manage bar products and stock</p>
        </div>
        <div class="col-md-4 text-end">
            <button wire:click="openCreateModal" class="btn btn-success">
                <i class="bi bi-plus-lg"></i> Add Product
            </button>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" 
                   class="form-control" 
                   placeholder="Search products..." 
                   wire:model.live="searchQuery">
        </div>
        <div class="col-md-6">
            <select class="form-select" wire:model.live="filterCategory">
                <option value="all">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @if(count($items) > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>On Hand</th>
                        <th>Reorder Level</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td><strong>{{ $item['name'] }}</strong></td>
                            <td>{{ $item['category']['name'] ?? 'N/A' }}</td>
                            <td>MWK {{ number_format($item['price'], 2) }}</td>
                            <td>
                                <span class="badge bg-info">{{ $item['quantity_on_hand'] }} {{ $item['unit'] }}</span>
                            </td>
                            <td>{{ $item['reorder_level'] }}</td>
                            <td>
                                @if($item['quantity_on_hand'] <= $item['reorder_level'])
                                    <span class="badge bg-danger">Low Stock</span>
                                @elseif($item['is_available'])
                                    <span class="badge bg-success">In Stock</span>
                                @else
                                    <span class="badge bg-secondary">Out of Stock</span>
                                @endif
                            </td>
                            <td>
                                <button wire:click="openEditModal({{ $item['id'] }})" 
                                        class="btn btn-sm btn-outline-primary" 
                                        title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button wire:click="deleteItem({{ $item['id'] }})" 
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
            <i class="bi bi-box-seam" style="font-size: 2rem;"></i>
            <p class="mt-3 mb-0">No products found</p>
        </div>
    @endif

    <!-- Modal -->
    @if($showModal)
        <div class="modal show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title">
                            {{ $isEditing ? 'Edit Product' : 'Add Product' }}
                        </h5>
                        <button type="button" wire:click="closeModal" class="btn-close" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit="save">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Product Name *</label>
                                    <input type="text" 
                                           class="form-control @error('form.name') is-invalid @enderror" 
                                           wire:model="form.name"
                                           placeholder="Product name">
                                    @error('form.name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Category *</label>
                                    <select class="form-select @error('form.category_id') is-invalid @enderror" 
                                            wire:model="form.category_id">
                                        <option value="">Select category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('form.category_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Price (MWK) *</label>
                                    <input type="number" 
                                           step="0.01"
                                           class="form-control @error('form.price') is-invalid @enderror" 
                                           wire:model="form.price"
                                           placeholder="0.00">
                                    @error('form.price') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Unit *</label>
                                    <select class="form-select @error('form.unit') is-invalid @enderror" 
                                            wire:model="form.unit">
                                        <option value="bottle">Bottle</option>
                                        <option value="glass">Glass</option>
                                        <option value="liter">Liter</option>
                                        <option value="box">Box</option>
                                        <option value="case">Case</option>
                                    </select>
                                    @error('form.unit') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Quantity on Hand *</label>
                                    <input type="number" 
                                           class="form-control @error('form.quantity_on_hand') is-invalid @enderror" 
                                           wire:model="form.quantity_on_hand"
                                           placeholder="0">
                                    @error('form.quantity_on_hand') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Reorder Level *</label>
                                    <input type="number" 
                                           class="form-control @error('form.reorder_level') is-invalid @enderror" 
                                           wire:model="form.reorder_level"
                                           placeholder="Minimum stock level">
                                    @error('form.reorder_level') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" 
                                           class="form-check-input" 
                                           id="is_available"
                                           wire:model="form.is_available">
                                    <label class="form-check-label" for="is_available">
                                        Product Available
                                    </label>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" wire:click="closeModal" class="btn btn-secondary">Cancel</button>
                                <button type="submit" class="btn btn-primary">
                                    {{ $isEditing ? 'Update' : 'Add' }} Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
