<?php

namespace App\Jobs;

use App\Models\Company;
use App\Models\User;
use App\Services\AiAnalysisService;
use App\Services\ExactService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

/**
 * Orchestrates the full AI report pipeline:
 *  1. Fetch documents from Exact for each flag
 *  2. Generate per-flag AI summaries
 *  3. Generate final structured report
 */
class GenerateReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 1800; // 30 minutes
    public int $tries   = 2;

    public function __construct(
        public readonly int $reportId,
        public readonly int $companyId,
        public readonly int $userId,
    ) {}

    public function handle(ExactService $exactService, AiAnalysisService $aiService): void
    {
        $company    = Company::findOrFail($this->companyId);
        $user       = User::findOrFail($this->userId);
        $connection = 'company_' . $this->companyId;

        $report = DB::connection($connection)->table('reports')->find($this->reportId);

        if (! $report) {
            return;
        }

        // --- Step 1: Fetch documents for each flag --------------------------------
        DB::connection($connection)->table('reports')
            ->where('id', $this->reportId)
            ->update(['status' => 'fetching_documents']);

        $flags = DB::connection($connection)->table('flags')
            ->where('report_id', $this->reportId)
            ->where('status', 'open')
            ->get();

        $periods = json_decode($report->periods_compared, true);

        foreach ($flags as $flag) {
            foreach ($periods as $period) {
                $documents = $exactService->getDocumentsForGlAccount(
                    $user,
                    (int) $company->division_id,
                    $flag->gl_account_code,
                    $period['year'],
                    $period['period']
                );

                $now = now();

                foreach ($documents as $doc) {
                    DB::connection($connection)->table('documents')->updateOrInsert(
                        ['exact_document_id' => $doc['ID'] ?? null, 'flag_id' => $flag->id],
                        [
                            'flag_id'           => $flag->id,
                            'gl_account_code'   => $flag->gl_account_code,
                            'exact_document_id' => $doc['ID'] ?? null,
                            'document_type'     => $doc['Type'] ?? null,
                            'subject'           => $doc['Subject'] ?? null,
                            'content'           => json_encode($doc),
                            'fetched_at'        => $now,
                            'created_at'        => $now,
                            'updated_at'        => $now,
                        ]
                    );
                }
            }
        }

        // --- Step 2: Per-flag AI summaries ----------------------------------------
        DB::connection($connection)->table('reports')
            ->where('id', $this->reportId)
            ->update(['status' => 'generating']);

        $summaries = [];

        foreach ($flags as $flag) {
            // Convert stdClass to object with necessary properties
            $flagModel = (object) (array) $flag;

            $docs = DB::connection($connection)->table('documents')
                ->where('flag_id', $flag->id)
                ->get()
                ->map(fn($d) => [
                    'subject' => $d->subject,
                    'content' => json_decode($d->content, true),
                ])
                ->toArray();

            $summary = $aiService->analyzeFlag(
                $connection,
                $flagModel,
                $docs,
                $company->accounting_standard
            );

            // Attach flag back for final report generation
            $summary->flag = $flagModel;
            $summaries[]   = $summary;
        }

        // --- Step 3: Final report generation --------------------------------------
        // Re-fetch report with updated threshold
        $report = DB::connection($connection)->table('reports')->find($this->reportId);

        $reportBody = $aiService->generateFinalReport(
            $connection,
            $report,
            $summaries,
            $company->name
        );

        DB::connection($connection)->table('reports')
            ->where('id', $this->reportId)
            ->update([
                'status'       => 'completed',
                'report_body'  => $reportBody,
                'generated_at' => now(),
                'updated_at'   => now(),
            ]);
    }

    public function failed(\Throwable $exception): void
    {
        $connection = 'company_' . $this->companyId;

        DB::connection($connection)->table('reports')
            ->where('id', $this->reportId)
            ->update(['status' => 'failed', 'updated_at' => now()]);
    }
}
