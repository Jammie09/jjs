<?php

namespace App\Livewire\Bar;

use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use Livewire\Component;

class BarInventory extends Component
{
    public array $items      = [];
    public array $categories = [];
    public ?int  $activeCategory = null;
    public string $searchQuery  = '';
    public bool   $showLowStock = false;

    // Stock-update modal
    public bool   $showEditModal = false;
    public ?array $editItem      = null;
    public string $newQuantity   = '';
    public string $editNote      = '';

    public function mount(): void
    {
        $this->categories = InventoryCategory::where('is_active', true)
            ->orderBy('name')
            ->get()
            ->toArray();

        if (!empty($this->categories)) {
            $this->activeCategory = $this->categories[0]['id'];
        }

        $this->loadItems();
    }

    public function selectCategory(int $id): void
    {
        $this->activeCategory = $id;
        $this->loadItems();
    }

    public function loadItems(): void
    {
        $query = InventoryItem::query();

        if ($this->activeCategory) {
            $query->where('inventory_category_id', $this->activeCategory);
        }

        if ($this->showLowStock) {
            $query->whereColumn('quantity_on_hand', '<', 'reorder_level');
        }

        if ($this->searchQuery) {
            $query->where('name', 'like', '%' . $this->searchQuery . '%');
        }

        $this->items = $query->with('category')->orderBy('name')->get()->toArray();
    }

    public function updatedSearchQuery(): void  { $this->loadItems(); }
    public function updatedShowLowStock(): void { $this->loadItems(); }

    public function openEditModal(int $itemId): void
    {
        $item = InventoryItem::findOrFail($itemId);
        $this->editItem    = $item->toArray();
        $this->newQuantity = (string) $item->quantity_on_hand;
        $this->editNote    = '';
        $this->showEditModal = true;
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
        $this->editItem      = null;
        $this->newQuantity   = '';
        $this->editNote      = '';
    }

    public function updateStock(): void
    {
        $this->validate([
            'newQuantity' => 'required|numeric|min:0',
        ]);

        $item = InventoryItem::findOrFail($this->editItem['id']);
        $item->update([
            'quantity_on_hand' => (float) $this->newQuantity,
            'is_available'     => (float) $this->newQuantity > 0,
        ]);

        $this->closeEditModal();
        $this->loadItems();
        session()->flash('success', $item->name . ' stock updated to ' . $this->newQuantity . '.');
    }

    public function render()
    {
        return view('livewire.bar.bar-inventory')
            ->layout('layouts.app', ['title' => 'Inventory']);
    }
}
