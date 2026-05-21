<?php

namespace App\Livewire\Bar;

use Livewire\Component;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\Customer;
use App\Models\Bill;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockLog;
use Illuminate\Support\Facades\DB;

class BarPos extends Component
{
    // Menu
    public $categories   = [];
    public $activeCategory = null;
    public $items        = [];
    public string $searchQuery = '';

    // Cart
    public array $cart = [];

    // Customer
    public $customers        = [];
    public $selectedCustomerId = null;
    public $currentCustomer  = null;
    public $currentBill      = null;
    public string $customerSearch = '';
    public bool $showCustomerSearch = false;

    // Payment
    public bool   $showPaymentModal = false;
    public string $paymentMethod    = 'cash';
    public string $amountTendered   = '';

    // Feedback
    public string $successMessage = '';

    public function mount(): void
    {
        $this->categories = InventoryCategory::where('type', 'drink')
            ->where('is_active', true)
            ->get()
            ->toArray();

        if (!empty($this->categories)) {
            $this->activeCategory = $this->categories[0]['id'];
            $this->loadItems();
        }

        $this->customers = Customer::orderBy('name')->get()->toArray();
    }

    // ── Menu ──────────────────────────────────────────────

    public function selectCategory(int $id): void
    {
        $this->activeCategory = $id;
        $this->loadItems();
    }

    public function loadItems(): void
    {
        $this->items = InventoryItem::where('inventory_category_id', $this->activeCategory)
            ->where('is_available', true)
            ->when($this->searchQuery, fn($q) =>
                $q->where('name', 'like', '%' . $this->searchQuery . '%')
            )
            ->get()
            ->toArray();
    }

    public function updatedSearchQuery(): void { $this->loadItems(); }

    // ── Customer ──────────────────────────────────────────

    public function selectCustomer(int $id): void
    {
        $this->selectedCustomerId = $id;
        $this->currentCustomer    = Customer::find($id);
        $this->showCustomerSearch = false;
        $this->customerSearch     = '';
        $this->cart               = [];

        // Pick up existing open bill for this customer if any
        $this->currentBill = Bill::where('customer_id', $id)
            ->where('status', 'open')
            ->latest()
            ->first();
    }

    public function getFilteredCustomersProperty(): array
    {
        if (strlen($this->customerSearch) < 1) return $this->customers;

        return array_values(array_filter(
            $this->customers,
            fn($c) => str_contains(strtolower($c['name']), strtolower($this->customerSearch))
                   || str_contains($c['phone'] ?? '', $this->customerSearch)
        ));
    }

    // ── Cart ──────────────────────────────────────────────

    public function addToCart(int $itemId): void
    {
        $item = InventoryItem::find($itemId);
        if (!$item) return;

        if ($item->track_stock && $item->quantity_on_hand <= 0) {
            $this->successMessage = '';
            session()->flash('pos_error', $item->name . ' is out of stock.');
            return;
        }

        if (isset($this->cart[$itemId])) {
            $newQty = $this->cart[$itemId]['quantity'] + 1;
            if ($item->track_stock && $newQty > $item->quantity_on_hand) {
                session()->flash('pos_error', 'Only ' . (int)$item->quantity_on_hand . ' left in stock.');
                return;
            }
            $this->cart[$itemId]['quantity'] = $newQty;
            $this->cart[$itemId]['subtotal']  = round($newQty * $this->cart[$itemId]['unit_price'], 2);
        } else {
            $this->cart[$itemId] = [
                'id'         => $item->id,
                'name'       => $item->name,
                'unit_price' => (float) $item->price,
                'quantity'   => 1,
                'subtotal'   => (float) $item->price,
                'unit'       => $item->unit,
            ];
        }
    }

    public function removeFromCart(int $itemId): void { unset($this->cart[$itemId]); }

    public function incrementQty(int $itemId): void { $this->addToCart($itemId); }

    public function decrementQty(int $itemId): void
    {
        if (!isset($this->cart[$itemId])) return;
        if ($this->cart[$itemId]['quantity'] <= 1) { $this->removeFromCart($itemId); return; }
        $this->cart[$itemId]['quantity']--;
        $this->cart[$itemId]['subtotal'] = round(
            $this->cart[$itemId]['quantity'] * $this->cart[$itemId]['unit_price'], 2
        );
    }

    public function getCartTotalProperty(): float
    {
        return round(array_sum(array_column($this->cart, 'subtotal')), 2);
    }

    public function getChangeProperty(): float
    {
        return max(0, round((float)$this->amountTendered - $this->cartTotal, 2));
    }

    // ── Order ─────────────────────────────────────────────

    public function placeOrder(): void
    {
        if (empty($this->cart) || !$this->selectedCustomerId) return;

        DB::transaction(function () {
            if (!$this->currentBill) {
                $this->currentBill = Bill::create([
                    'customer_id' => $this->selectedCustomerId,
                    'opened_by'   => auth()->id(),
                    'status'      => 'open',
                    'total_amount' => 0,
                    'amount_paid'  => 0,
                    'balance_due'  => 0,
                ]);
            }

            $order = Order::create([
                'bill_id'  => $this->currentBill->id,
                'user_id'  => auth()->id(),
                'status'   => 'pending',
                'subtotal' => $this->cartTotal,
            ]);

            foreach ($this->cart as $itemId => $line) {
                OrderItem::create([
                    'order_id'          => $order->id,
                    'inventory_item_id' => $itemId,
                    'quantity'          => $line['quantity'],
                    'unit_price'        => $line['unit_price'],
                    'subtotal'          => $line['subtotal'],
                ]);

                $inv = InventoryItem::find($itemId);
                if ($inv->track_stock) {
                    $before = $inv->quantity_on_hand;
                    $after  = max(0, $before - $line['quantity']);
                    $inv->update(['quantity_on_hand' => $after]);

                    StockLog::create([
                        'inventory_item_id' => $itemId,
                        'user_id'           => auth()->id(),
                        'action'            => 'sale',
                        'quantity_before'   => $before,
                        'quantity_change'   => -$line['quantity'],
                        'quantity_after'    => $after,
                        'reference_type'    => Order::class,
                        'reference_id'      => $order->id,
                    ]);
                }
            }

            $this->currentBill->recalculate();
            $this->currentBill->refresh();
        });

        $this->cart = [];
        $this->loadItems();
        $this->successMessage = 'Order placed and added to bill.';
    }

    // ── Payment ───────────────────────────────────────────

    public function openPaymentModal(): void
    {
        if (!$this->currentBill) return;
        $this->showPaymentModal = true;
    }

    public function processPayment(): void
    {
        $this->validate([
            'amountTendered' => 'required|numeric|min:0.01',
            'paymentMethod'  => 'required|in:cash,card,mobile_money,credit',
        ]);

        DB::transaction(function () {
            $bill     = $this->currentBill;
            $applying = min((float)$this->amountTendered, $bill->balance_due);

            $bill->amount_paid += $applying;
            $bill->recalculate();
            $bill->refresh();
            $this->currentBill = $bill;

            // Update customer outstanding balance
            if ($this->currentCustomer) {
                $this->currentCustomer->update([
                    'outstanding_balance' => $this->currentCustomer->totalOutstanding(),
                ]);
                $this->currentCustomer->refresh();
            }
        });

        $this->showPaymentModal = false;
        $this->amountTendered   = '';

        if ($this->currentBill->status === 'settled') {
            $this->successMessage = 'Bill #' . $this->currentBill->id . ' fully settled.';
            $this->currentBill    = null;
        } else {
            $this->successMessage = 'Payment applied. Balance remaining: MWK ' .
                number_format($this->currentBill->balance_due, 2);
        }
    }

    public function render()
    {
        return view('livewire.bar.bar-pos')
            ->layout('layouts.app', ['title' => 'Bar POS']);
    }
}