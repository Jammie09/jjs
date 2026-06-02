<?php

namespace App\Livewire\Bar;

use App\Models\Order;
use Livewire\Attributes\On;
use Livewire\Component;

class BarOrders extends Component
{
    public array $orders      = [];
    public string $searchQuery  = '';
    public string $filterStatus = 'all';
    public bool   $isLoading    = false;

    // View-order modal
    public bool  $showOrderModal = false;
    public ?array $selectedOrder = null;

    public function mount(): void
    {
        $this->loadOrders();
    }

    // Proper event listener — separate method, not mount()
    #[On('refresh-orders')]
    public function refreshOrders(): void
    {
        $this->loadOrders();
    }

    public function loadOrders(): void
    {
        $this->isLoading = true;

        try {
            $query = Order::with(['bill.customer:id,name,phone', 'user:id,name', 'orderItems.inventoryItem:id,name']);

            if ($this->filterStatus !== 'all') {
                $query->where('status', $this->filterStatus);
            }

            if ($this->searchQuery) {
                $query->whereHas('bill.customer', fn ($q) =>
                    $q->where('name', 'like', '%' . $this->searchQuery . '%')
                      ->orWhere('phone', 'like', '%' . $this->searchQuery . '%')
                );
            }

            $this->orders = $query->latest()->limit(100)->get()->toArray();
        } finally {
            $this->isLoading = false;
        }
    }

    // Livewire property lifecycle hooks — no #[On] needed
    public function updatedSearchQuery(): void  { $this->loadOrders(); }
    public function updatedFilterStatus(): void { $this->loadOrders(); }

    public function viewOrder(int $orderId): void
    {
        $this->selectedOrder = Order::with([
            'bill.customer:id,name,phone',
            'user:id,name',
            'orderItems.inventoryItem:id,name,unit',
        ])->findOrFail($orderId)->toArray();

        $this->showOrderModal = true;
    }

    public function closeOrderModal(): void
    {
        $this->showOrderModal = false;
        $this->selectedOrder  = null;
    }

    public function updateOrderStatus(int $orderId, string $status): void
    {
        $allowed = ['pending', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) return;

        Order::findOrFail($orderId)->update(['status' => $status]);
        $this->loadOrders();

        if ($this->selectedOrder && $this->selectedOrder['id'] === $orderId) {
            $this->selectedOrder['status'] = $status;
        }
    }

    public function render()
    {
        return view('livewire.bar.bar-orders')
            ->layout('layouts.app', ['title' => 'Orders']);
    }
}
