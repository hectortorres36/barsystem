<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;

    public ?int $editingId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'mesero';
    public bool $active = true;

    protected function rules(): array
    {
        return [
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,' . ($this->editingId ?? 'NULL'),
            'password' => $this->editingId ? 'nullable|min:6' : 'required|min:6',
            'role'     => 'required|in:admin,mesero',
            'active'   => 'boolean',
        ];
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'name', 'email', 'password', 'role']);
        $this->active = true;
        $this->role = 'mesero';
        $this->showModal = true;
    }

    public function openEdit(User $user): void
    {
        $this->editingId = $user->id;
        $this->name      = $user->name;
        $this->email     = $user->email;
        $this->password  = '';
        $this->role      = $user->role;
        $this->active    = $user->active;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name'   => $this->name,
            'email'  => $this->email,
            'role'   => $this->role,
            'active' => $this->active,
        ];

        if ($this->password) {
            $data['password'] = $this->password;
        }

        if ($this->editingId) {
            User::find($this->editingId)->update($data);
            session()->flash('success', 'Usuario actualizado.');
        } else {
            User::create($data);
            session()->flash('success', 'Usuario creado.');
        }

        $this->showModal = false;
        $this->reset(['editingId', 'name', 'email', 'password']);
    }

    public function toggleActive(User $user): void
    {
        $user->update(['active' => !$user->active]);
    }

    public function render()
    {
        $users = User::when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")
                                                        ->orWhere('email', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.users.user-index', compact('users'))
            ->layout('layouts.app', ['title' => 'Usuarios']);
    }
}
