<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Companies')]
class CompanyIndex extends Component
{
    use WithPagination;

    public string $search    = '';
    public string $sortField = 'name';
    public string $sortDir   = 'asc';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDir   = 'asc';
        }
    }

    public function render()
    {
        $user  = auth()->user();
        $query = Company::query()
            ->when(! $user->isAdmin(), function ($q) use ($user) {
                $q->whereHas('users', fn($q) => $q->where('user_id', $user->id));
            })
            ->when($this->search, function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('division_id', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDir);

        return view('livewire.companies.company-index', [
            'companies' => $query->paginate(15),
        ]);
    }
}
