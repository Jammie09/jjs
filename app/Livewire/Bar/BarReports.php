<?php

namespace App\Livewire\Bar;

use App\Models\Bill;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class BarReports extends Component
{
    public string $reportType = 'daily';
    public ?string $startDate = null;
    public ?string $endDate   = null;
    public array   $reportData = [];
    public bool    $isLoading  = false;

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate   = now()->format('Y-m-d');
        $this->generateReport();
    }

    public function generateReport(): void
    {
        $this->isLoading = true;
        try {
            match ($this->reportType) {
                'daily' => $this->generateDailyReport(),
                'sales' => $this->generateSalesReport(),
                'staff' => $this->generateStaffReport(),
                default => $this->reportData = [],
            };
        } finally {
            $this->isLoading = false;
        }
    }

    private function dateRange(): array
    {
        // endOfDay() ensures records from the entire end date are included
        return [
            Carbon::parse($this->startDate)->startOfDay(),
            Carbon::parse($this->endDate)->endOfDay(),
        ];
    }

    private function generateDailyReport(): void
    {
        [$start, $end] = $this->dateRange();

        $this->reportData = Bill::whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as bill_count, SUM(total_amount) as total_sales')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy(DB::raw('DATE(created_at)'), 'desc')
            ->get()
            ->toArray();
    }

    private function generateSalesReport(): void
    {
        [$start, $end] = $this->dateRange();

        // Join inventory_categories so we show the category NAME not the raw ID
        $this->reportData = Order::whereBetween('orders.created_at', [$start, $end])
            ->join('order_items',         'orders.id',                    '=', 'order_items.order_id')
            ->join('inventory_items',     'order_items.inventory_item_id','=', 'inventory_items.id')
            ->join('inventory_categories','inventory_items.inventory_category_id','=','inventory_categories.id')
            ->select('inventory_categories.name as category_name')
            ->selectRaw('COUNT(DISTINCT orders.id) as order_count, SUM(order_items.subtotal) as total_sales')
            ->groupBy('inventory_categories.id', 'inventory_categories.name')
            ->orderBy('total_sales', 'desc')
            ->get()
            ->toArray();
    }

    private function generateStaffReport(): void
    {
        [$start, $end] = $this->dateRange();

        $this->reportData = Order::whereBetween('created_at', [$start, $end])
            ->with('user:id,name')
            ->select('user_id')
            ->selectRaw('COUNT(*) as orders_count, SUM(subtotal) as total_sales')
            ->groupBy('user_id')
            ->orderBy('total_sales', 'desc')
            ->get()
            ->toArray();
    }

    public function updatedReportType(): void { $this->generateReport(); }
    public function updatedStartDate(): void  { $this->generateReport(); }
    public function updatedEndDate(): void    { $this->generateReport(); }

    public function render()
    {
        return view('livewire.bar.bar-reports')
            ->layout('layouts.app', ['title' => 'Reports']);
    }
}
