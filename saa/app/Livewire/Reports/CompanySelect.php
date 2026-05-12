<?php

namespace App\Livewire\Reports;

use App\Models\Company;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Reports — Select Company')]
class CompanySelect extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();

        // Get companies accessible to this user where db is provisioned.
        $query = Company::query()
            ->where('db_provisioned', true)
            ->when(! $user->isAdmin(), function ($q) use ($user) {
                $q->whereHas('users', fn($q) => $q->where('user_id', $user->id));
            })
            ->when($this->search, function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('division_id', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name');

        return view('livewire.reports.company-select', [
            'companies' => $query->paginate(15),
        ]);
    }
}
