<?php

namespace App\Jobs;

use App\Models\Company;
use App\Models\FetchRequest;
use App\Services\ExactService;
use App\Services\ReportEngine;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\FetchCompletedMail;
use App\Mail\FetchFailedMail;

/**
 * Fetches transaction lines from Exact Online and stores them in the company's dedicated database.
 * Recomputes aggregated balances after import.
 */
class FetchTransactionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 600; // 10 minutes
    public int $tries   = 3;

    public function __construct(
        public readonly int $companyId,
        public readonly int $userId,
        public readonly int $year,
        public readonly int $periodFrom,
        public readonly int $periodTo,
    ) {}

    public function handle(ExactService $exactService): void
    {
        $company = Company::findOrFail($this->companyId);
        $user    = \App\Models\User::findOrFail($this->userId);

        // Find the most recent QUEUED request for this company to track progress
        $request = FetchRequest::where('company_id', $this->companyId)
            ->where('status', 'QUEUED')
            ->orderBy('created_at', 'desc')
            ->first();

        if ($request) {
            $request->update(['status' => 'PROCESSING']);
        }

        if (! $company->db_provisioned) {
            $e = new \RuntimeException("Company database for [{$company->name}] is not yet provisioned.");
            if ($request) $request->update(['status' => 'FAILED', 'error_message' => $e->getMessage()]);
            Mail::to($user->email)->send(new FetchFailedMail($company, $user, $e->getMessage()));
            throw $e;
        }

        try {
            $connection = 'company_' . $this->companyId;
        $lines      = $exactService->getTransactionLines(
            $user,
            (int) $company->division_id,
            $this->year,
            $this->periodFrom,
            $this->periodTo
        );

        $now      = now();
        $inserted = 0;

        foreach (array_chunk($lines, 500) as $chunk) {
            $rows = array_map(function ($line) use ($now) {
                $amount = abs($line['AmountDC'] ?? 0);
                $type   = ($line['AmountDC'] ?? 0) >= 0 ? 'credit' : 'debit';

                return [
                    'financial_year'    => $line['FinancialYear'],
                    'period'            => $line['FinancialPeriod'],
                    'gl_account_code'   => $line['GLAccountCode'] ?? '',
                    'amount'            => $amount,
                    'type'              => $type,
                    'report_type'       => $line['ReportingCode'] ?? 'PL',
                    'journal'           => $line['Journal'] ?? null,
                    'vat_code'          => $line['VATCode'] ?? null,
                    'vat_amount'        => abs($line['VATBaseAmountDC'] ?? 0),
                    'document_number'   => (string) ($line['EntryNumber'] ?? ''),
                    'document_reference'=> (string) ($line['Document'] ?? ''),
                    'exact_entry_id'    => $line['ID'] ?? null,
                    'fetched_at'        => $now,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ];
            }, $chunk);

            // Skip duplicates via ON DUPLICATE KEY UPDATE (exact_entry_id is unique)
            DB::connection($connection)->table('transactions')->upsert(
                $rows,
                ['exact_entry_id'],
                ['amount', 'type', 'fetched_at', 'updated_at']
            );

            $inserted += count($rows);
        }

        // Recompute aggregated balances for affected periods
        for ($p = $this->periodFrom; $p <= $this->periodTo; $p++) {
            ReportEngine::recomputeBalances($connection, $this->year, $p);
        }

        // Update last fetch timestamp
        $company->update(['last_transaction_fetch' => $now]);

        if ($request) {
            $request->update(['status' => 'COMPLETED']);
        }

        Mail::to($user->email)->send(new FetchCompletedMail($company, $user, $inserted));
        
        } catch (\Throwable $e) {
            if ($request) {
                $request->update(['status' => 'FAILED', 'error_message' => $e->getMessage()]);
            }
            Mail::to($user->email)->send(new FetchFailedMail($company, $user, $e->getMessage()));
            throw $e;
        }
    }
}
