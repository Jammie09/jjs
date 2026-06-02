<?php

namespace App\Livewire\Bar;

use Livewire\Component;
use App\Models\InventoryItem;
use App\Models\Bill;
use App\Models\User;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class BarDashboard extends Component
{
    public $inventoryCount = 0;
    public $lowStockCount = 0;
    public $billsOpenCount = 0;
    public $billsOpenAmount = 0;
    public $staffCount = 0;
    public $todaySales = 0;
    public $todayOrders = 0;
    public $recentBills = [];
    public $recentOrders = [];
    public $isLoading = false;

    public function mount(): void
    {
        $this->loadDashboardData();
    }

    public function loadDashboardData(): void
    {
        $this->isLoading = true;
        
        try {
            // Cache dashboard stats for 5 minutes
            $cacheKey = 'dashboard_stats_' . auth()->id();
            $cached = Cache::get($cacheKey);
            
            if ($cached && now()->diffInMinutes($cached['timestamp'] ?? now()) < 5) {
                $this->fillFromCache($cached);
                return;
            }

            // Inventory stats
            $this->inventoryCount = InventoryItem::where('is_available', true)->count();
            $this->lowStockCount = InventoryItem::whereColumn('quantity_on_hand', '<', 'reorder_level')->count();

            // Bills stats
            $this->billsOpenCount = Bill::where('status', 'open')->count();
            $this->billsOpenAmount = Bill::where('status', 'open')->sum('balance_due');

            // Staff stats
            $this->staffCount = User::count();

            // Today's sales
            $today = Carbon::now()->startOfDay();
            $todayOrders = Order::whereBetween('created_at', [$today, now()])
                ->select('id', 'subtotal')
                ->get();
            $this->todayOrders = $todayOrders->count();
            $this->todaySales = $todayOrders->sum('subtotal');

            // Recent bills
            $this->recentBills = Bill::with('customer:id,name')
                ->latest()
                ->limit(5)
                ->select('id', 'customer_id', 'total_amount', 'amount_paid', 'balance_due', 'status', 'created_at')
                ->get()
                ->toArray();

            // Recent orders
            $this->recentOrders = Order::with('bill.customer:id,name', 'user:id,name')
                ->latest()
                ->limit(5)
                ->select('id', 'bill_id', 'user_id', 'status', 'subtotal', 'created_at')
                ->get()
                ->toArray();

            // Cache the data
            Cache::put($cacheKey, [
                'inventoryCount' => $this->inventoryCount,
                'lowStockCount' => $this->lowStockCount,
                'billsOpenCount' => $this->billsOpenCount,
                'billsOpenAmount' => $this->billsOpenAmount,
                'staffCount' => $this->staffCount,
                'todayOrders' => $this->todayOrders,
                'todaySales' => $this->todaySales,
                'recentBills' => $this->recentBills,
                'recentOrders' => $this->recentOrders,
                'timestamp' => now(),
            ], now()->addMinutes(5));
        } finally {
            $this->isLoading = false;
        }
    }

    private function fillFromCache($cached): void
    {
        $this->inventoryCount = $cached['inventoryCount'];
        $this->lowStockCount = $cached['lowStockCount'];
        $this->billsOpenCount = $cached['billsOpenCount'];
        $this->billsOpenAmount = $cached['billsOpenAmount'];
        $this->staffCount = $cached['staffCount'];
        $this->todayOrders = $cached['todayOrders'];
        $this->todaySales = $cached['todaySales'];
        $this->recentBills = $cached['recentBills'];
        $this->recentOrders = $cached['recentOrders'];
    }

    public function render()
    {
        return view('livewire.bar.bar-dashboard')
            ->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
