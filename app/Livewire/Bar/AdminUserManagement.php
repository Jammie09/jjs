<?php

namespace App\Livewire\Bar;

use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class AdminUserManagement extends Component
{
    public $users      = [];
    public $roles      = [];
    public $searchQuery = '';
    public $filterRole  = 'all';

    public $showModal  = false;
    public $isEditing  = false;

    public $form = [
        'id'       => null,
        'name'     => '',
        'email'    => '',
        'password' => '',
        'role'     => 'bartender',
    ];

    public function mount(): void
    {
        $this->loadUsers();
        $this->loadRoles();
    }

    public function loadUsers(): void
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

        $this->users = $query->with('roles')->orderBy('name')->get()->toArray();
    }

    public function loadRoles(): void
    {
        $this->roles = Role::orderBy('name')->get()->toArray();
    }

    public function updatedSearchQuery(): void { $this->loadUsers(); }
    public function updatedFilterRole(): void  { $this->loadUsers(); }

    public function openCreateModal(): void
    {
        $this->form = ['id' => null, 'name' => '', 'email' => '', 'password' => '', 'role' => 'bartender'];
        $this->isEditing = false;
        $this->showModal = true;
    }

    public function openEditModal(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->form = [
            'id'       => $user->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'password' => '',
            'role'     => $user->roles->first()?->name ?? 'bartender',
        ];
        $this->isEditing = true;
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->form = ['id' => null, 'name' => '', 'email' => '', 'password' => '', 'role' => 'bartender'];
    }

    public function save(): void
    {
        $rules = [
            'form.name'  => 'required|string|max:255',
            'form.email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->form['id'])],
            'form.role'  => 'required|exists:roles,name',
        ];

        if (!$this->isEditing) {
            $rules['form.password'] = 'required|min:8';
        }

        $this->validate($rules);

        if ($this->isEditing) {
            $user = User::findOrFail($this->form['id']);
            $updateData = ['name' => $this->form['name'], 'email' => $this->form['email']];
            if ($this->form['password']) {
                // User model has 'password' => 'hashed' cast — assign plaintext, Laravel auto-bcrypts
                $updateData['password'] = $this->form['password'];
            }
            $user->update($updateData);
            $message = 'Staff member updated successfully.';
        } else {
            $user = User::create([
                'name'     => $this->form['name'],
                'email'    => $this->form['email'],
                'password' => $this->form['password'], // hashed cast handles bcrypt
            ]);
            $message = 'Staff member created successfully.';
        }

        // syncRoles directly on the already-fetched $user — no redundant re-query
        $user->syncRoles([$this->form['role']]);

        $this->closeModal();
        $this->loadUsers();
        session()->flash('success', $message);
    }

    public function deleteUser(int $userId): void
    {
        if ($userId === auth()->id()) {
            session()->flash('error', 'You cannot delete your own account.');
            return;
        }

        User::findOrFail($userId)->delete();
        $this->loadUsers();
        session()->flash('success', 'Staff member removed successfully.');
    }

    public function render()
    {
        return view('livewire.bar.admin-user-management')
            ->layout('layouts.app', ['title' => 'User Management']);
    }
}
