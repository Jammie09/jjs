<?php

namespace App\Livewire\Bar;

use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use Livewire\Component;

class AdminInventoryManagement extends Component
{
    public $items      = [];
    public $categories = [];
    public $searchQuery    = '';
    public $filterCategory = 'all';

    public $showModal  = false;
    public $isEditing  = false;

    public $form = [
        'id'               => null,
        'name'             => '',
        'category_id'      => '',
        'price'            => '',
        'quantity_on_hand' => '',
        'reorder_level'    => '',
        'unit'             => 'bottle',
        'is_available'     => true,
    ];

    public function mount(): void
    {
        $this->loadItems();
        $this->loadCategories();
    }

    public function loadItems(): void
    {
        $query = InventoryItem::query();

        if ($this->filterCategory !== 'all') {
            $query->where('inventory_category_id', $this->filterCategory);
        }

        if ($this->searchQuery) {
            $query->where('name', 'like', '%' . $this->searchQuery . '%');
        }

        $this->items = $query->with('category')->orderBy('name')->get()->toArray();
    }

    public function loadCategories(): void
    {
        $this->categories = InventoryCategory::where('is_active', true)
            ->orderBy('name')
            ->get()
            ->toArray();
    }

    public function updatedSearchQuery(): void    { $this->loadItems(); }
    public function updatedFilterCategory(): void { $this->loadItems(); }

    public function openCreateModal(): void
    {
        $this->form = [
            'id'               => null,
            'name'             => '',
            'category_id'      => $this->categories[0]['id'] ?? '',
            'price'            => '',
            'quantity_on_hand' => 0,
            'reorder_level'    => 5,
            'unit'             => 'bottle',
            'is_available'     => true,
        ];
        $this->isEditing = false;
        $this->showModal = true;
    }

    public function openEditModal(int $itemId): void
    {
        $item = InventoryItem::findOrFail($itemId);
        $this->form = [
            'id'               => $item->id,
            'name'             => $item->name,
            'category_id'      => $item->inventory_category_id,
            'price'            => $item->price,
            'quantity_on_hand' => $item->quantity_on_hand,
            'reorder_level'    => $item->reorder_level,
            'unit'             => $item->unit,
            'is_available'     => $item->is_available,
        ];
        $this->isEditing = true;
        $this->showModal = true;
    }

    public function closeModal(): void { $this->showModal = false; }

    public function save(): void
    {
        $this->validate([
            'form.name'             => 'required|string|max:255',
            'form.category_id'      => 'required|exists:inventory_categories,id',
            'form.price'            => 'required|numeric|min:0',
            'form.quantity_on_hand' => 'required|numeric|min:0',
            'form.reorder_level'    => 'required|numeric|min:0',
            'form.unit'             => 'required|string',
        ]);

        $data = [
            'name'                  => $this->form['name'],
            'inventory_category_id' => $this->form['category_id'],
            'price'                 => $this->form['price'],
            'quantity_on_hand'      => $this->form['quantity_on_hand'],
            'reorder_level'         => $this->form['reorder_level'],
            'unit'                  => $this->form['unit'],
            'is_available'          => $this->form['is_available'],
            'track_stock'           => true,
        ];

        if ($this->isEditing) {
            InventoryItem::findOrFail($this->form['id'])->update($data);
            $message = 'Item updated successfully.';
        } else {
            InventoryItem::create($data);
            $message = 'Item added successfully.';
        }

        $this->closeModal();
        $this->loadItems();
        session()->flash('success', $message);
    }

    public function deleteItem(int $itemId): void
    {
        InventoryItem::findOrFail($itemId)->delete();
        $this->loadItems();
        session()->flash('success', 'Item deleted successfully.');
    }

    public function render()
    {
        return view('livewire.bar.admin-inventory-management')
            ->layout('layouts.app', ['title' => 'Inventory Management']);
    }
}
