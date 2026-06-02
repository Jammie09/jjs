<?php

namespace App\Livewire\Bar;

use App\Models\User;
use Livewire\Component;

class BarStaff extends Component
{
    public array  $staff       = [];
    public string $searchQuery = '';
    public string $filterRole  = 'all';

    // View-staff modal
    public bool   $showStaffModal = false;
    public ?array $selectedStaff  = null;

    public function mount(): void
    {
        $this->loadStaff();
    }

    public function loadStaff(): void
    {
        $query = User::query();

        if ($this->filterRole !== 'all') {
            $query->whereHas('roles', fn ($q) => $q->where('name', $this->filterRole));
        }

        if ($this->searchQuery) {
            $query->where(fn ($q) =>
                $q->where('name', 'like', '%' . $this->searchQuery . '%')
                  ->orWhere('email', 'like', '%' . $this->searchQuery . '%')
            );
        }

        $this->staff = $query->with('roles')->orderBy('name')->get()->toArray();
    }

    public function updatedSearchQuery(): void { $this->loadStaff(); }
    public function updatedFilterRole(): void  { $this->loadStaff(); }

    public function viewStaff(int $userId): void
    {
        $this->selectedStaff = User::with('roles')->findOrFail($userId)->toArray();
        $this->showStaffModal = true;
    }

    public function closeStaffModal(): void
    {
        $this->showStaffModal = false;
        $this->selectedStaff  = null;
    }

    public function render()
    {
        return view('livewire.bar.bar-staff')
            ->layout('layouts.app', ['title' => 'Staff']);
    }
}
