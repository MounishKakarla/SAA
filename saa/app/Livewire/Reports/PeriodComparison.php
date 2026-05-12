<?php

namespace App\Livewire\Reports;

use App\Jobs\GenerateReportJob;
use App\Models\Company;
use App\Services\ReportEngine;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Generate Period Comparison Report')]
class PeriodComparison extends Component
{
    public Company $company;

    public string $reportName = '';
    public array $periods = [
        ['year' => 2024, 'period' => 3],
        ['year' => 2024, 'period' => 4],
    ];
    public string $analysisLevel = 'gl'; // 'gl', 'rgs1', 'rgs2'
    public float $thresholdAmount = 1000.00;
    public string $thresholdLogic = 'fixed';

    public ?int $reportId = null;

    public function mount(Company $company): void
    {
        $this->company = $company;
        $this->reportName = "Comparison " . now()->format('Y-m-d');
        $this->thresholdAmount = (float)$this->company->variance_threshold;
    }

    public function addPeriod(): void
    {
        if (count($this->periods) < 4) {
            $last = end($this->periods);
            $nextPeriod = $last['period'] < 12 ? $last['period'] + 1 : 1;
            $nextYear = $last['period'] < 12 ? $last['year'] : $last['year'] + 1;
            $this->periods[] = ['year' => $nextYear, 'period' => $nextPeriod];
        }
    }

    public function removePeriod(int $index): void
    {
        if (count($this->periods) > 2) {
            unset($this->periods[$index]);
            $this->periods = array_values($this->periods);
        }
    }

    public function generateReport(): void
    {
        $this->validate([
            'reportName' => 'required|string|max:255',
            'periods' => 'required|array|min:2|max:4',
            'periods.*.year' => 'required|integer|min:2000|max:2099',
            'periods.*.period' => 'required|integer|min:1|max:12',
            'analysisLevel' => 'required|in:gl,rgs1,rgs2',
            'thresholdAmount' => 'required|numeric|min:0',
        ]);

        if (! $this->company->db_provisioned) {
            $this->dispatch('notify', type: 'error', message: 'Company database is not provisioned.');
            return;
        }

        $connection = 'company_' . $this->company->id;

        // Current ReportEngine only supports 2 periods via compareAndFlag.
        // For the UI rewrite to match Screen 15, we trigger the job using the first 2 periods.
        $report = ReportEngine::compareAndFlag(
            $connection,
            $this->company->id,
            $this->periods[0]['year'],
            $this->periods[0]['period'],
            $this->periods[1]['year'],
            $this->periods[1]['period'],
            $this->thresholdAmount
        );

        // Update the report with the custom title and save it
        DB::connection($connection)->table('reports')
            ->where('id', $report->id)
            ->update([
                'title' => $this->reportName,
                // Status is set to 'pending' by compareAndFlag, we leave it pending so queue picks it up if needed.
            ]);

        $this->reportId = $report->id;

        // Dispatch AI Generator
        GenerateReportJob::dispatch($this->reportId, $this->company->id, auth()->id());

        $this->dispatch('notify', type: 'info', message: 'Report generated successfully. Redirecting...');
        
        $this->redirect(route('companies.reports.view', [$this->company, $this->reportId]));
    }

    public function render()
    {
        return view('livewire.reports.period-comparison');
    }
}
