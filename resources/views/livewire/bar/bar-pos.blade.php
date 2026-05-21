<div>
    {{-- Alerts --}}
    @if($successMessage)
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ $successMessage }}
            <button type="button" class="btn-close" wire:click="$set('successMessage','')"></button>
        </div>
    @endif
    @if(session('pos_error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('pos_error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Bar POS</h4>
            <small class="text-muted">Select a customer, add drinks, charge the bill.</small>
        </div>
        @if($currentCustomer)
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary fs-6 px-3 py-2">
                    <i class="bi bi-person me-1"></i>{{ $currentCustomer->name }}
                </span>
                @if($currentCustomer->outstanding_balance > 0)
                    <span class="badge bg-warning text-dark px-3 py-2">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Outstanding: MWK {{ number_format($currentCustomer->outstanding_balance, 2) }}
                    </span>
                @endif
                <button wire:click="$set('selectedCustomerId', null);$set('currentCustomer', null);$set('currentBill', null);$set('cart', [])"
                        class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x"></i> Change
                </button>
            </div>
        @endif
    </div>

    {{-- Customer selector --}}
    @if(!$currentCustomer)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-person-check me-2"></i>Select Customer</h6>
                <div class="mb-3">
                    <input type="text"
                           wire:model.live.debounce.250ms="customerSearch"
                           class="form-control"
                           placeholder="Search by name or phone...">
                </div>
                <div class="row g-2" style="max-height:220px;overflow-y:auto;">
                    @foreach($this->filteredCustomers as $c)
                        <div class="col-12 col-md-6 col-lg-4">
                            <button wire:click="selectCustomer({{ $c['id'] }})"
                                    class="btn btn-outline-secondary w-100 text-start d-flex justify-content-between align-items-center px-3 py-2">
                                <div>
                                    <span class="fw-semibold d-block">{{ $c['name'] }}</span>
                                    <small class="text-muted">{{ $c['phone'] ?? 'No phone' }}</small>
                                </div>
                                @if(($c['outstanding_balance'] ?? 0) > 0)
                                    <span class="badge bg-warning text-dark ms-2">
                                        Owes MWK {{ number_format($c['outstanding_balance'], 2) }}
                                    </span>
                                @endif
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if($currentCustomer)
    <div class="row g-4">
        {{-- LEFT: Menu --}}
        <div class="col-lg-8">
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

            <div class="row g-3">
                @forelse($items as $item)
                    @php
                        $inCart     = isset($cart[$item['id']]);
                        $outOfStock = $item['track_stock'] && $item['quantity_on_hand'] <= 0;
                        $lowStock   = $item['track_stock'] && !$outOfStock && $item['quantity_on_hand'] <= $item['reorder_level'];
                    @endphp
                    <div class="col-6 col-md-4 col-xl-3">
                        <div class="card border-0 shadow-sm h-100 {{ $inCart ? 'border border-primary border-2' : '' }} {{ $outOfStock ? 'opacity-50' : '' }}">
                            <div class="card-body p-3 d-flex flex-column text-center">
                                <div style="font-size:2rem;" class="mb-1">
                                    <i class="bi-cup"></i>
                                </div>
                                <p class="fw-semibold small mb-1">{{ $item['name'] }}</p>
                                <p class="text-primary fw-bold mb-1">MWK {{ number_format($item['price'], 2) }}</p>

                                @if($item['track_stock'])
                                    <div class="mb-2">
                                        @if($outOfStock)
                                            <span class="badge bg-danger">Out of stock</span>
                                        @elseif($lowStock)
                                            <span class="badge bg-warning text-dark">Low: {{ (int)$item['quantity_on_hand'] }} left</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success">{{ (int)$item['quantity_on_hand'] }} in stock</span>
                                        @endif
                                    </div>
                                @endif

                                <div class="mt-auto">
                                    @if($inCart)
                                        <div class="d-flex align-items-center justify-content-center gap-3">
                                            <button wire:click="decrementQty({{ $item['id'] }})" class="btn btn-sm btn-outline-danger px-2"><i class="bi bi-dash"></i></button>
                                            <span class="fw-bold">{{ $cart[$item['id']]['quantity'] }}</span>
                                            <button wire:click="incrementQty({{ $item['id'] }})" class="btn btn-sm btn-outline-primary px-2"><i class="bi bi-plus"></i></button>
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
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="bi bi-cup fs-1 d-block mb-2"></i>No drinks found.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- RIGHT: Order panel --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top:80px;">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="bi bi-receipt me-2"></i>Order — {{ $currentCustomer->name }}</span>
                    @if(!empty($cart))
                        <span class="badge bg-primary">{{ count($cart) }}</span>
                    @endif
                </div>

                <div class="card-body p-0">
                    @if(empty($cart))
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-cart fs-2 d-block mb-2"></i>No items yet.
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($cart as $itemId => $line)
                                <li class="list-group-item px-3 py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="mb-0 small fw-semibold">{{ $line['name'] }}</p>
                                            <small class="text-muted">{{ $line['quantity'] }} × MWK {{ number_format($line['unit_price'], 2) }}</small>
                                        </div>
                                        <div class="d-flex gap-2 align-items-center">
                                            <span class="fw-bold small">MWK {{ number_format($line['subtotal'], 2) }}</span>
                                            <button wire:click="removeFromCart({{ $itemId }})" class="btn btn-sm btn-link text-danger p-0">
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
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold">Subtotal</span>
                            <span class="fw-bold text-primary">MWK {{ number_format($cartTotal, 2) }}</span>
                        </div>
                        <button wire:click="placeOrder"
                                wire:loading.attr="disabled"
                                class="btn btn-success w-100">
                            <span wire:loading wire:target="placeOrder" class="spinner-border spinner-border-sm me-1"></span>
                            <i class="bi bi-send" wire:loading.remove wire:target="placeOrder"></i>
                            Send Order
                        </button>
                    </div>
                @endif

                {{-- Open bill summary --}}
                @if($currentBill)
                    <div class="card-footer bg-light">
                        <p class="small fw-bold mb-2">
                            <i class="bi bi-file-earmark-text me-1"></i>Bill #{{ $currentBill->id }}
                            <span class="badge bg-{{ $currentBill->status === 'partially_paid' ? 'warning text-dark' : 'secondary' }} ms-1">
                                {{ ucfirst(str_replace('_', ' ', $currentBill->status)) }}
                            </span>
                        </p>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Total</span>
                            <span>MWK {{ number_format($currentBill->total_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Paid</span>
                            <span class="text-success">MWK {{ number_format($currentBill->amount_paid, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between small fw-bold mb-3">
                            <span>Balance Due</span>
                            <span class="text-danger">MWK {{ number_format($currentBill->balance_due, 2) }}</span>
                        </div>
                        <button wire:click="openPaymentModal" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-credit-card me-1"></i>Charge Bill
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- Payment Modal --}}
    @if($showPaymentModal && $currentBill)
        <div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,.5)">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title"><i class="bi bi-credit-card me-2"></i>Charge Bill #{{ $currentBill->id }}</h5>
                        <button wire:click="$set('showPaymentModal',false)" class="btn-close btn-close-white"></button>
                    </div>
                    <div class="modal-body">
                        <div class="bg-light rounded p-3 mb-4">
                            <div class="d-flex justify-content-between mb-1 small">
                                <span class="text-muted">Customer</span>
                                <span class="fw-semibold">{{ $currentCustomer->name }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1 small">
                                <span class="text-muted">Bill Total</span>
                                <span>MWK {{ number_format($currentBill->total_amount, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1 small">
                                <span class="text-muted">Already Paid</span>
                                <span class="text-success">MWK {{ number_format($currentBill->amount_paid, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold border-top pt-2 mt-1">
                                <span>Balance Due</span>
                                <span class="text-danger fs-5">MWK {{ number_format($currentBill->balance_due, 2) }}</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Payment Method</label>
                            <div class="d-flex gap-2 flex-wrap">
                                @foreach(['cash' => 'Cash', 'card' => 'Card', 'mobile_money' => 'Mobile Money', 'credit' => 'Credit'] as $val => $label)
                                    <button wire:click="$set('paymentMethod','{{ $val }}')"
                                            class="btn btn-sm {{ $paymentMethod === $val ? 'btn-primary' : 'btn-outline-secondary' }}">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Amount Tendered (MWK)</label>
                            <input type="number" wire:model.live="amountTendered"
                                   class="form-control form-control-lg @error('amountTendered') is-invalid @enderror"
                                   placeholder="0.00" min="0" step="50">
                            @error('amountTendered')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @if((float)$amountTendered > 0)
                            <div class="d-flex justify-content-between bg-success-subtle rounded p-2">
                                <span class="fw-semibold">Change</span>
                                <span class="fw-bold text-success fs-5">MWK {{ number_format($change, 2) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button wire:click="$set('showPaymentModal',false)" class="btn btn-secondary">Cancel</button>
                        <button wire:click="processPayment"
                                wire:loading.attr="disabled"
                                class="btn btn-success px-4">
                            <span wire:loading wire:target="processPayment" class="spinner-border spinner-border-sm me-1"></span>
                            Confirm Payment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>