<?php

namespace App\Livewire\Reports;

use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Reports')]
class ReportIndex extends Component
{
    use WithPagination;

    public Company $company;
    public string  $statusFilter = '';

    public function mount(Company $company): void
    {
        $this->company = $company;
    }

    public function render()
    {
        $connection = 'company_' . $this->company->id;

        $reports = DB::connection($connection)->table('reports')
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('livewire.reports.report-index', [
            'reports' => $reports,
        ]);
    }
}
