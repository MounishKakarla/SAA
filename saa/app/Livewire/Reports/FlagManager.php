<?php

namespace App\Livewire\Reports;

use App\Models\Company;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Flag Manager')]
class FlagManager extends Component
{
    public Company $company;
    public int     $reportId;
    public string  $statusFilter = '';

    public function mount(Company $company, int $reportId): void
    {
        $this->company  = $company;
        $this->reportId = $reportId;
    }

    public function resolveFlag(int $flagId): void
    {
        $this->updateFlagStatus($flagId, 'resolved');
        $this->dispatch('notify', type: 'success', message: 'Flag marked as resolved.');
    }

    public function dismissFlag(int $flagId): void
    {
        $this->updateFlagStatus($flagId, 'dismissed');
        $this->dispatch('notify', type: 'info', message: 'Flag dismissed.');
    }

    public function reopenFlag(int $flagId): void
    {
        $this->updateFlagStatus($flagId, 'open');
        $this->dispatch('notify', type: 'info', message: 'Flag reopened.');
    }

    protected function updateFlagStatus(int $flagId, string $status): void
    {
        $connection = 'company_' . $this->company->id;
        DB::connection($connection)->table('flags')
            ->where('id', $flagId)
            ->where('report_id', $this->reportId)
            ->update(['status' => $status, 'updated_at' => now()]);
    }

    public function render()
    {
        $connection = 'company_' . $this->company->id;

        $query = DB::connection($connection)->table('flags')
            ->where('report_id', $this->reportId)
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->orderByDesc('variance');

        $flags    = $query->get();
        $allCount = DB::connection($connection)->table('flags')->where('report_id', $this->reportId)->count();
        $openCount= DB::connection($connection)->table('flags')->where('report_id', $this->reportId)->where('status', 'open')->count();

        return view('livewire.reports.flag-manager', compact('flags', 'allCount', 'openCount'));
    }
}
