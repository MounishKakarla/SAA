<?php

namespace App\Livewire\Reports;

use App\Models\Company;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Report Comparison View')]
class ReportViewer extends Component
{
    public Company $company;
    public int     $reportId;
    public ?object $report    = null;
    public array   $flags     = [];
    public array   $summaries = [];

    public function mount(Company $company, int $reportId): void
    {
        $this->company  = $company;
        $this->reportId = $reportId;
        $this->loadReport();
    }

    public function loadReport(): void
    {
        $connection   = 'company_' . $this->company->id;
        $this->report = DB::connection($connection)->table('reports')->find($this->reportId);

        if (! $this->report) {
            return;
        }

        if ($this->report->status === 'completed') {
            $this->flags = DB::connection($connection)->table('flags')
                ->where('report_id', $this->reportId)
                ->orderByDesc('variance')
                ->get()
                ->toArray();

            $this->summaries = DB::connection($connection)->table('report_summaries')
                ->where('report_id', $this->reportId)
                ->get()
                ->keyBy('flag_id')
                ->toArray();
        }
    }

    public function resolveFlag(int $flagId): void
    {
        $this->updateFlagStatus($flagId, 'resolved');
    }

    public function dismissFlag(int $flagId): void
    {
        $this->updateFlagStatus($flagId, 'dismissed');
    }

    public function reopenFlag(int $flagId): void
    {
        $this->updateFlagStatus($flagId, 'open');
    }

    protected function updateFlagStatus(int $flagId, string $status): void
    {
        $connection = 'company_' . $this->company->id;
        DB::connection($connection)->table('flags')
            ->where('id', $flagId)
            ->where('report_id', $this->reportId)
            ->update(['status' => $status, 'updated_at' => now()]);
            
        $this->loadReport(); // refresh flags
        $this->dispatch('notify', type: 'success', message: 'Flag status updated.');
    }

    public function downloadPdf(): mixed
    {
        if (! $this->report || $this->report->status !== 'completed') {
            return null;
        }
        
        $this->dispatch('notify', type: 'error', message: 'PDF Export not fully implemented yet.');
        return null;
    }

    public function render()
    {
        return view('livewire.reports.report-viewer');
    }
}
