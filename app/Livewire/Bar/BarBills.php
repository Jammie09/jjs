<?php

namespace App\Livewire\Bar;

use App\Models\Bill;
use Livewire\Component;

class BarBills extends Component
{
    public array  $bills        = [];
    public string $searchQuery  = '';
    public string $filterStatus = 'all';

    // View-bill modal
    public bool   $showBillModal = false;
    public ?array $selectedBill  = null;

    public function mount(): void
    {
        $this->loadBills();
    }

    public function loadBills(): void
    {
        $query = Bill::query();

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->searchQuery) {
            $query->whereHas('customer', fn ($q) =>
                $q->where('name', 'like', '%' . $this->searchQuery . '%')
                  ->orWhere('phone', 'like', '%' . $this->searchQuery . '%')
            );
        }

        $this->bills = $query
            ->with(['customer:id,name,phone', 'openedByUser:id,name'])
            ->latest()
            ->get()
            ->toArray();
    }

    public function updatedSearchQuery(): void  { $this->loadBills(); }
    public function updatedFilterStatus(): void { $this->loadBills(); }

    public function viewBill(int $billId): void
    {
        $this->selectedBill = Bill::with([
            'customer:id,name,phone',
            'openedByUser:id,name',
            'orders.orderItems.inventoryItem:id,name,unit',
            'orders.user:id,name',
        ])->findOrFail($billId)->toArray();

        $this->showBillModal = true;
    }

    public function closeBillModal(): void
    {
        $this->showBillModal = false;
        $this->selectedBill  = null;
    }

    public function render()
    {
        return view('livewire.bar.bar-bills')
            ->layout('layouts.app', ['title' => 'Bills']);
    }
}
