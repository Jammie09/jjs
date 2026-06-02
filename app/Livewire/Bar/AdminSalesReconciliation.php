<?php

namespace App\Livewire\Bar;

use App\Models\Bill;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AdminSalesReconciliation extends Component
{
    public ?string $startDate = null;
    public ?string $endDate   = null;

    public float $totalSales   = 0;
    public int   $totalOrders  = 0;
    public int   $totalBills   = 0;
    public float $totalCash    = 0;
    public float $totalUnpaid  = 0;
    public float $totalOverdue = 0;
    public float $balance      = 0;

    public array $dailySales  = [];
    public array $unpaidBills = [];

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate   = now()->format('Y-m-d');
        $this->generateReconciliation();
    }

    public function generateReconciliation(): void
    {
        // endOfDay() ensures the full end date is included
        $start = Carbon::parse($this->startDate)->startOfDay();
        $end   = Carbon::parse($this->endDate)->endOfDay();

        $orders = Order::whereBetween('created_at', [$start, $end])->get();
        $this->totalOrders = $orders->count();
        $this->totalSales  = (float) $orders->sum('subtotal');

        $bills = Bill::whereBetween('created_at', [$start, $end])->get();
        $this->totalBills = $bills->count();
        $this->totalCash  = (float) $bills->sum('amount_paid');

        $unpaid = Bill::where('status', '!=', 'settled')
            ->whereBetween('created_at', [$start, $end])
            ->get();
        $this->totalUnpaid = (float) $unpaid->sum('balance_due');

        $this->totalOverdue = (float) Bill::where('status', '!=', 'settled')
            ->where('created_at', '<', now()->subDays(7))
            ->sum('balance_due');

        $this->balance = $this->totalCash - $this->totalSales;

        $this->dailySales = Order::whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as orders_count, SUM(subtotal) as total')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc')
            ->get()
            ->toArray();

        $this->unpaidBills = Bill::where('status', '!=', 'settled')
            ->with('customer:id,name')
            ->orderBy('created_at', 'asc')
            ->limit(20)
            ->get()
            ->toArray();
    }

    public function updatedStartDate(): void { $this->generateReconciliation(); }
    public function updatedEndDate(): void   { $this->generateReconciliation(); }

    public function render()
    {
        return view('livewire.bar.admin-sales-reconciliation')
            ->layout('layouts.app', ['title' => 'Sales Reconciliation']);
    }
}
