<?php

namespace App\Livewire\Bar;

use Livewire\Component;
use App\Models\Bill;

class AdminBillManagement extends Component
{
    public $bills       = [];
    public $searchQuery = '';
    public $filterStatus = 'all';
    public $showModal   = false;
    public $selectedBill = null;
    public $paymentAmount = '';
    public $isLoading   = false;

    public function mount(): void
    {
        $this->loadBills();
    }

    public function loadBills(): void
    {
        $this->isLoading = true;

        try {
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
                ->with('customer:id,name,phone')
                ->select('id', 'customer_id', 'total_amount', 'amount_paid', 'balance_due', 'status', 'created_at')
                ->latest()
                ->limit(100)
                ->get()
                ->toArray();
        } finally {
            $this->isLoading = false;
        }
    }

    public function updatedSearchQuery(): void  { $this->loadBills(); }
    public function updatedFilterStatus(): void { $this->loadBills(); }

    public function openPaymentModal(int $billId): void
    {
        $this->selectedBill = Bill::with('customer:id,name,phone')
            ->select('id', 'customer_id', 'total_amount', 'amount_paid', 'balance_due', 'status')
            ->findOrFail($billId)
            ->toArray();

        $this->paymentAmount = $this->selectedBill['balance_due'];
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal    = false;
        $this->selectedBill = null;
        $this->paymentAmount = '';
    }

    public function recordPayment(): void
    {
        $this->validate([
            'paymentAmount' => 'required|numeric|min:0.01|max:' . ($this->selectedBill['balance_due'] ?? 0),
        ], [
            'paymentAmount.max' => 'Payment cannot exceed the outstanding balance.',
        ]);

        $bill = Bill::findOrFail($this->selectedBill['id']);
        $bill->amount_paid += (float) $this->paymentAmount;
        // recalculate() recomputes total, balance, status, and sets closure fields
        $bill->recalculate();

        $amount = (float) $this->paymentAmount;
        $this->closeModal();
        $this->loadBills();
        $this->dispatch('success', 'Payment of MWK ' . number_format($amount, 2) . ' recorded successfully.');
    }

    public function markAsPaid(int $billId): void
    {
        $bill = Bill::findOrFail($billId);
        $bill->amount_paid = $bill->total_amount;
        $bill->recalculate(); // sets status = settled, closure fields, saves
        $this->loadBills();
        $this->dispatch('success', 'Bill #' . $billId . ' marked as fully paid.');
    }

    public function render()
    {
        return view('livewire.bar.admin-bill-management')
            ->layout('layouts.app', ['title' => 'Bill Management']);
    }
}
