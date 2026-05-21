<div>
    {{-- Success message --}}
    @if($successMessage)
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ $successMessage }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    wire:click="$set('successMessage', '')"></button>
        </div>
    @endif

    {{-- Page header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Bar POS</h4>
            <small class="text-muted">Select a table, add drinks, charge the bill.</small>
        </div>
        @if($selectedTableId)
            @php $table = collect($tables)->firstWhere('id', $selectedTableId); @endphp
            <span class="badge bg-primary fs-6 px-3 py-2">
                <i class="bi bi-geo-alt me-1"></i>Table {{ $table['table_number'] ?? '' }}
                @if($currentBill)
                    &nbsp;· Bill #{{ $currentBill->id }}
                @endif
            </span>
        @endif
    </div>

    {{-- Table selector --}}
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body py-3">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="text-muted small fw-semibold me-2">TABLE:</span>
                @foreach($tables as $table)
                    @php
                        $isSelected = $selectedTableId == $table['id'];
                        $btnClass   = $isSelected ? 'btn-primary' : ($table['status'] === 'occupied' ? 'btn-warning' : 'btn-outline-secondary');
                    @endphp
                    <button wire:click="selectTable({{ $table['id'] }})"
                            class="btn btn-sm {{ $btnClass }}">
                        <i class="bi bi-geo-alt me-1"></i>{{ $table['table_number'] }}
                        @if($table['status'] === 'occupied')<small>(open)</small>@endif
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- LEFT: Menu panel --}}
        <div class="col-lg-8">
            {{-- Search + Categories --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body pb-2">
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0"
                                   wire:model.live.debounce.300ms="searchQuery"
                                   placeholder="Search drinks...">
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach($categories as $cat)
                            <button wire:click="selectCategory({{ $cat['id'] }})"
                                    class="btn btn-sm {{ $activeCategory == $cat['id'] ? 'btn-primary' : 'btn-outline-secondary' }}">
                                <i class="{{ $cat['icon'] ?? 'bi-cup' }} me-1"></i>{{ $cat['name'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Drink grid --}}
            <div class="row g-3">
                @forelse($items as $item)
                    @php
                        $inCart    = isset($cart[$item['id']]);
                        $lowStock  = $item['track_stock'] && $item['quantity_on_hand'] <= $item['reorder_level'];
                        $outOfStock = $item['track_stock'] && $item['quantity_on_hand'] <= 0;
                    @endphp
                    <div class="col-6 col-md-4 col-xl-3">
                        <div class="card border-0 shadow-sm h-100 {{ $inCart ? 'border border-primary' : '' }} {{ $outOfStock ? 'opacity-50' : '' }}"
                             style="{{ $inCart ? 'border-width:2px !important' : '' }}">
                            <div class="card-body p-3 d-flex flex-column">
                                <div class="text-center mb-2" style="font-size:2.2rem;">
                                    <i class="{{ $item['inventory_category_id'] ? 'bi-cup' : 'bi-cup' }}"></i>
                                </div>
                                <p class="fw-semibold mb-1 text-center small">{{ $item['name'] }}</p>
                                <p class="text-primary fw-bold text-center mb-1">
                                    MWK {{ number_format($item['price'], 2) }}
                                </p>

                                {{-- Stock badge --}}
                                @if($item['track_stock'])
                                    <div class="text-center mb-2">
                                        @if($outOfStock)
                                            <span class="badge bg-danger">Out of stock</span>
                                        @elseif($lowStock)
                                            <span class="badge bg-warning text-dark">
                                                Low: {{ $item['quantity_on_hand'] }} left
                                            </span>
                                        @else
                                            <span class="badge bg-success-subtle text-success">
                                                {{ $item['quantity_on_hand'] }} {{ $item['unit'] }}s
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div class="mt-auto">
                                    @if($inCart)
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button wire:click="decrementQty({{ $item['id'] }})"
                                                    class="btn btn-sm btn-outline-danger px-2">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <span class="fw-bold">{{ $cart[$item['id']]['quantity'] }}</span>
                                            <button wire:click="incrementQty({{ $item['id'] }})"
                                                    class="btn btn-sm btn-outline-primary px-2">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                    @else
                                        <button wire:click="addToCart({{ $item['id'] }})"
                                                class="btn btn-sm btn-primary w-100"
                                                @disabled($outOfStock)>
                                            <i class="bi bi-plus-circle me-1"></i>Add
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-cup fs-1 d-block mb-2"></i>
                            No drinks found in this category.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- RIGHT: Order panel --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 80px;">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="bi bi-receipt me-2"></i>Current Order</span>
                    @if(!empty($cart))
                        <span class="badge bg-primary">{{ count($cart) }} item(s)</span>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if(empty($cart))
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-cart fs-1 d-block mb-2"></i>
                            No items added yet.
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($cart as $itemId => $line)
                                <li class="list-group-item px-3 py-2">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <p class="mb-0 small fw-semibold">{{ $line['name'] }}</p>
                                            <small class="text-muted">
                                                {{ $line['quantity'] }} × MWK {{ number_format($line['unit_price'], 2) }}
                                            </small>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 ms-2">
                                            <span class="fw-bold small">
                                                MWK {{ number_format($line['subtotal'], 2) }}
                                            </span>
                                            <button wire:click="removeFromCart({{ $itemId }})"
                                                    class="btn btn-sm btn-link text-danger p-0">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                @if(!empty($cart))
                    <div class="card-footer">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Subtotal</span>
                            <span class="fw-bold text-primary">MWK {{ number_format($cartTotal, 2) }}</span>
                        </div>

                        @if($currentBill)
                            <div class="d-flex justify-content-between mb-3 text-muted small">
                                <span>Bill total after this order</span>
                                <span>MWK {{ number_format($currentBill->total_amount + $cartTotal, 2) }}</span>
                            </div>
                        @endif

                        <div class="d-grid gap-2">
                            <button wire:click="placeOrder"
                                    wire:loading.attr="disabled"
                                    class="btn btn-success">
                                <span wire:loading wire:target="placeOrder">
                                    <span class="spinner-border spinner-border-sm me-1"></span>
                                </span>
                                <i class="bi bi-send wire:loading.remove" wire:target="placeOrder"></i>
                                Send to Bar
                            </button>
                        </div>
                    </div>
                @endif

                {{-- Bill summary if open bill exists --}}
                @if($currentBill)
                    <div class="card-footer bg-light">
                        <p class="small fw-bold mb-2 text-dark">
                            <i class="bi bi-file-earmark-text me-1"></i>Open Bill Summary
                        </p>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Total</span>
                            <span>MWK {{ number_format($currentBill->total_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Paid</span>
                            <span class="text-success">MWK {{ number_format($currentBill->amount_paid, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-3">
                            <span class="text-muted fw-semibold">Balance Due</span>
                            <span class="text-danger fw-bold">
                                MWK {{ number_format($currentBill->balance_due, 2) }}
                            </span>
                        </div>
                        <div class="d-grid">
                            <button wire:click="openPaymentModal"
                                    class="btn btn-primary btn-sm">
                                <i class="bi bi-credit-card me-1"></i>Charge Bill
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Payment Modal --}}
    @if($showPaymentModal)
        <div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title">
                            <i class="bi bi-credit-card me-2"></i>Process Payment
                        </h5>
                        <button wire:click="$set('showPaymentModal', false)"
                                class="btn-close btn-close-white"></button>
                    </div>
                    <div class="modal-body">
                        @if($currentBill)
                            <div class="bg-light rounded p-3 mb-4">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Bill Total</span>
                                    <span>MWK {{ number_format($currentBill->total_amount, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Already Paid</span>
                                    <span class="text-success">MWK {{ number_format($currentBill->amount_paid, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between fw-bold border-top pt-2 mt-1">
                                    <span>Balance Due</span>
                                    <span class="text-danger fs-5">
                                        MWK {{ number_format($currentBill->balance_due, 2) }}
                                    </span>
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Payment Method</label>
                            <div class="d-flex gap-2 flex-wrap">
                                @foreach(['cash' => 'Cash', 'card' => 'Card', 'mobile_money' => 'Mobile Money', 'credit' => 'Credit'] as $value => $label)
                                    <button wire:click="$set('paymentMethod', '{{ $value }}')"
                                            class="btn btn-sm {{ $paymentMethod === $value ? 'btn-primary' : 'btn-outline-secondary' }}">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Amount Tendered (MWK)</label>
                            <input type="number" wire:model.live="amountTendered"
                                   class="form-control form-control-lg @error('amountTendered') is-invalid @enderror"
                                   placeholder="0.00" min="0" step="0.01">
                            @error('amountTendered')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @if($amountTendered && (float)$amountTendered > 0)
                            <div class="d-flex justify-content-between bg-success-subtle rounded p-2 mb-3">
                                <span class="fw-semibold">Change</span>
                                <span class="fw-bold text-success fs-5">
                                    MWK {{ number_format($change, 2) }}
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button wire:click="$set('showPaymentModal', false)"
                                class="btn btn-secondary">Cancel</button>
                        <button wire:click="processPayment"
                                wire:loading.attr="disabled"
                                class="btn btn-success px-4">
                            <span wire:loading wire:target="processPayment">
                                <span class="spinner-border spinner-border-sm me-1"></span>
                            </span>
                            <i class="bi bi-check-circle"></i> Confirm Payment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>