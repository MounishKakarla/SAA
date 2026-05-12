<?php

namespace App\Livewire\Companies;

use App\Jobs\FetchTransactionsJob;
use App\Models\Company;
use App\Models\FetchRequest;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Fetch Transactions')]
class TransactionFetch extends Component
{
    public Company $company;

    public int    $year          = 2024;
    public int    $periodFrom    = 1;
    public int    $periodTo      = 12;
    public bool   $jobDispatched = false;
    public string $statusMessage = '';
    public int    $importedCount = 0;

    public function mount(Company $company): void
    {
        $this->company = $company;
        $this->year    = now()->year;
    }

    public function fetchTransactions(): void
    {
        $this->validate([
            'year'       => 'required|integer|min:2000|max:2099',
            'periodFrom' => 'required|integer|min:1|max:12',
            'periodTo'   => 'required|integer|min:1|max:12|gte:periodFrom',
        ]);

        if (! $this->company->db_provisioned) {
            $this->dispatch('notify', type: 'error', message: 'Company database is not yet provisioned.');
            return;
        }

        FetchTransactionsJob::dispatch(
            $this->company->id,
            auth()->id(),
            $this->year,
            $this->periodFrom,
            $this->periodTo
        );

        $this->jobDispatched  = true;
        
        // Log the request
        FetchRequest::create([
            'company_id'   => $this->company->id,
            'user_id'      => auth()->id(),
            'type'         => 'FETCH',
            'period_range' => "{$this->year} P" . str_pad($this->periodFrom, 2, '0', STR_PAD_LEFT) . " – P" . str_pad($this->periodTo, 2, '0', STR_PAD_LEFT),
            'status'       => 'QUEUED',
        ]);

        $this->statusMessage  = "Importing transactions for {$this->company->name} — Year {$this->year}, Periods {$this->periodFrom}–{$this->periodTo}…";
        $this->dispatch('notify', type: 'success', message: 'Import started in the background.');
    }

    /**
     * Poll every 3 seconds while job is running to update the transaction count.
     */
    public function pollStatus(): void
    {
        if (! $this->jobDispatched || ! $this->company->db_provisioned) {
            return;
        }

        try {
            $connection = 'company_' . $this->company->id;
            $this->importedCount = DB::connection($connection)
                ->table('transactions')
                ->where('financial_year', $this->year)
                ->whereBetween('period', [$this->periodFrom, $this->periodTo])
                ->count();

            $this->statusMessage = "Importing… {$this->importedCount} transaction lines found so far.";

            // Refresh company to check last_transaction_fetch timestamp
            $this->company->refresh();
        } catch (\Throwable) {
            // Company DB not ready yet — silently skip
        }
    }

    public function render()
    {
        $history = FetchRequest::where('company_id', $this->company->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('livewire.companies.transaction-fetch', [
            'history' => $history,
        ]);
    }
}

