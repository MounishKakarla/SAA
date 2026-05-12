<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Users')]
class UserIndex extends Component
{
    use WithPagination;

    public string $search    = '';
    public string $roleFilter= '';
    public bool   $showModal = false;
    public ?int   $deleteId  = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function confirmDelete(int $userId): void
    {
        $this->deleteId  = $userId;
        $this->showModal = true;
    }

    public function deleteUser(): void
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        if ($this->deleteId === auth()->id()) {
            $this->dispatch('notify', type: 'error', message: 'You cannot delete your own account.');
            return;
        }

        User::findOrFail($this->deleteId)->update(['is_active' => false]);
        $this->showModal = false;
        $this->deleteId  = null;
        $this->dispatch('notify', type: 'success', message: 'User deactivated.');
    }

    public function cancelDelete(): void
    {
        $this->showModal = false;
        $this->deleteId  = null;
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")
                             ->orWhere('email', 'like', "%{$this->search}%"))
            ->when($this->roleFilter, fn($q) => $q->where('role', $this->roleFilter))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.users.user-index', compact('users'));
    }
}
