<?php

namespace App\Livewire\Bar;

use Livewire\Component;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\RestaurantTable;
use App\Models\Bill;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockLog;
use Illuminate\Support\Facades\DB;

class BarPos extends Component
{
    // Menu state
    public $categories = [];
    public $activeCategory = null;
    public $items = [];
    public $searchQuery = '';

    // Cart
    public array $cart = [];

    // Table & bill
    public $tables = [];
    public $selectedTableId = null;
    public $currentBill = null;

    // Payment modal
    public bool $showPaymentModal = false;
    public string $paymentMethod = 'cash';
    public string $amountTendered = '';
    public string $paymentNotes = '';

    // Success message
    public string $successMessage = '';

    public function mount(): void
    {
        $this->categories = InventoryCategory::where('type', 'drink')
            ->where('is_active', true)
            ->get();

        $this->tables = RestaurantTable::where('section', 'bar')
            ->orderBy('table_number')
            ->get();

        if ($this->categories->isNotEmpty()) {
            $this->activeCategory = $this->categories->first()->id;
            $this->loadItems();
        }
    }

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

    public function updatedSearchQuery(): void
    {
        $this->loadItems();
    }

    public function selectTable(int $tableId): void
    {
        $this->selectedTableId = $tableId;
        $this->cart = [];

        // Load existing open bill for this table if any
        $this->currentBill = Bill::where('restaurant_table_id', $tableId)
            ->where('status', 'open')
            ->first();
    }

    public function addToCart(int $itemId): void
    {
        $item = InventoryItem::find($itemId);
        if (!$item || !$item->is_available) return;

        if ($item->track_stock && $item->quantity_on_hand <= 0) {
            $this->dispatch('notify', type: 'error', message: $item->name . ' is out of stock.');
            return;
        }

        if (isset($this->cart[$itemId])) {
            $newQty = $this->cart[$itemId]['quantity'] + 1;
            if ($item->track_stock && $newQty > $item->quantity_on_hand) {
                $this->dispatch('notify', type: 'error', message: 'Only ' . $item->quantity_on_hand . ' units left.');
                return;
            }
            $this->cart[$itemId]['quantity'] = $newQty;
            $this->cart[$itemId]['subtotal']  = round($newQty * $this->cart[$itemId]['unit_price'], 2);
        } else {
            $this->cart[$itemId] = [
                'id'         => $item->id,
                'name'       => $item->name,
                'unit_price' => $item->price,
                'quantity'   => 1,
                'subtotal'   => $item->price,
                'unit'       => $item->unit,
            ];
        }
    }

    public function removeFromCart(int $itemId): void
    {
        unset($this->cart[$itemId]);
    }

    public function incrementQty(int $itemId): void
    {
        $this->addToCart($itemId);
    }

    public function decrementQty(int $itemId): void
    {
        if (!isset($this->cart[$itemId])) return;

        if ($this->cart[$itemId]['quantity'] <= 1) {
            $this->removeFromCart($itemId);
            return;
        }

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
        $tendered = (float) $this->amountTendered;
        return max(0, round($tendered - $this->cartTotal, 2));
    }

    public function openPaymentModal(): void
    {
        if (empty($this->cart)) return;
        if (!$this->selectedTableId) {
            $this->dispatch('notify', type: 'error', message: 'Select a table first.');
            return;
        }
        $this->showPaymentModal = true;
    }

    public function placeOrder(): void
    {
        if (empty($this->cart) || !$this->selectedTableId) return;

        DB::transaction(function () {
            // Open bill if none exists
            if (!$this->currentBill) {
                $this->currentBill = Bill::create([
                    'restaurant_table_id' => $this->selectedTableId,
                    'opened_by'           => auth()->id(),
                    'status'              => 'open',
                    'total_amount'        => 0,
                    'amount_paid'         => 0,
                    'balance_due'         => 0,
                ]);

                // Mark table occupied
                RestaurantTable::find($this->selectedTableId)
                    ->update(['status' => 'occupied']);
            }

            // Create order
            $subtotal = $this->cartTotal;
            $order = Order::create([
                'bill_id'  => $this->currentBill->id,
                'user_id'  => auth()->id(),
                'status'   => 'pending',
                'subtotal' => $subtotal,
            ]);

            // Create order items + deduct stock
            foreach ($this->cart as $itemId => $line) {
                OrderItem::create([
                    'order_id'          => $order->id,
                    'inventory_item_id' => $itemId,
                    'quantity'          => $line['quantity'],
                    'unit_price'        => $line['unit_price'],
                    'subtotal'          => $line['subtotal'],
                ]);

                $inventoryItem = InventoryItem::find($itemId);
                if ($inventoryItem->track_stock) {
                    $before = $inventoryItem->quantity_on_hand;
                    $after  = max(0, $before - $line['quantity']);

                    $inventoryItem->update(['quantity_on_hand' => $after]);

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

            // Recalculate bill totals
            $this->currentBill->recalculate();
            $this->currentBill->refresh();
        });

        $this->cart = [];
        $this->successMessage = 'Order placed successfully.';
        $this->loadItems(); // refresh stock counts
    }

    public function processPayment(): void
    {
        $this->validate([
            'amountTendered' => 'required|numeric|min:0.01',
            'paymentMethod'  => 'required|in:cash,card,mobile_money,credit',
        ]);

        if (!$this->currentBill) return;

        $tendered = (float) $this->amountTendered;

        DB::transaction(function () use ($tendered) {
            $bill = $this->currentBill;
            $applying = min($tendered, $bill->balance_due);

            $bill->amount_paid += $applying;
            $bill->balance_due  = max(0, $bill->total_amount - $bill->amount_paid);

            if ($bill->balance_due <= 0) {
                $bill->status       = 'settled';
                $bill->closure_type = 'settled';
                $bill->closed_by    = auth()->id();
                $bill->closed_at    = now();

                RestaurantTable::find($this->selectedTableId)
                    ->update(['status' => 'available']);
            } else {
                $bill->status = 'partially_paid';
            }

            $bill->save();
            $this->currentBill = $bill;
        });

        $this->showPaymentModal = false;
        $this->amountTendered   = '';
        $this->paymentNotes     = '';

        if ($this->currentBill->status === 'settled') {
            $this->currentBill    = null;
            $this->selectedTableId = null;
            $this->successMessage = 'Bill settled. Table is now available.';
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