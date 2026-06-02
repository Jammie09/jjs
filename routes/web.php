<?php

use App\Http\Controllers\SalesExportController;
use App\Livewire\Bar\AdminBillManagement;
use App\Livewire\Bar\AdminInventoryManagement;
use App\Livewire\Bar\AdminSalesReconciliation;
use App\Livewire\Bar\AdminUserManagement;
use App\Livewire\Bar\BarBills;
use App\Livewire\Bar\BarDashboard;
use App\Livewire\Bar\BarInventory;
use App\Livewire\Bar\BarOrders;
use App\Livewire\Bar\BarPos;
use App\Livewire\Bar\BarReports;
use App\Livewire\Bar\BarStaff;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('bar.dashboard'));

/*
|--------------------------------------------------------------------------
| Authenticated bar staff
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard',  BarDashboard::class)->name('bar.dashboard');
    Route::get('/pos',        BarPos::class)->name('bar.pos');
    Route::get('/orders',     BarOrders::class)->name('bar.orders');
    Route::get('/bills',      BarBills::class)->name('bar.bills');
    Route::get('/inventory',  BarInventory::class)->name('bar.inventory');
    Route::get('/staff',      BarStaff::class)->name('bar.staff');
    Route::get('/reports',    BarReports::class)->name('bar.reports');
});

/*
|--------------------------------------------------------------------------
| Admin-only
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin|manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users',     AdminUserManagement::class)->name('users');
    Route::get('/inventory', AdminInventoryManagement::class)->name('inventory');
    Route::get('/bills',     AdminBillManagement::class)->name('bills');
    Route::get('/sales',     AdminSalesReconciliation::class)->name('sales');

    // CSV export — plain controller, no Livewire
    Route::get('/sales/export', [SalesExportController::class, 'export'])->name('sales.export');
});
