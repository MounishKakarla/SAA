<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Company\AggregatedBalance;
use App\Models\Company\Flag;
use App\Models\Company\GlAccount;
use App\Models\Company\Report;
use App\Models\Company\Transaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Core engine for period comparison, variance calculation, GL tree building, and flag raising.
 */
class ReportEngine
{
    // -------------------------------------------------------------------------
    // Balance Aggregation
    // -------------------------------------------------------------------------

    /**
     * Recompute aggregated balances for a company DB after transaction import.
     * Balance = SUM(credit) - SUM(debit)
     *
     * @param string $connection  The company's DB connection name
     * @param int    $year
     * @param int    $period
     */
    public static function recomputeBalances(string $connection, int $year, int $period): void
    {
        // Aggregate transactions grouped by GL account code
        $aggregates = DB::connection($connection)
            ->table('transactions')
            ->select('gl_account_code')
            ->selectRaw("SUM(CASE WHEN type = 'credit' THEN amount ELSE 0 END) as total_credit")
            ->selectRaw("SUM(CASE WHEN type = 'debit'  THEN amount ELSE 0 END) as total_debit")
            ->where('financial_year', $year)
            ->where('period', $period)
            ->groupBy('gl_account_code')
            ->get();

        $now = now();

        foreach ($aggregates as $agg) {
            $netBalance = $agg->total_credit - $agg->total_debit;

            DB::connection($connection)->table('aggregated_balances')->updateOrInsert(
                [
                    'gl_account_code' => $agg->gl_account_code,
                    'financial_year'  => $year,
                    'period'          => $period,
                ],
                [
                    'total_credit' => $agg->total_credit,
                    'total_debit'  => $agg->total_debit,
                    'net_balance'  => $netBalance,
                    'computed_at'  => $now,
                    'updated_at'   => $now,
                    'created_at'   => $now,
                ]
            );
        }
    }

    // -------------------------------------------------------------------------
    // Period Comparison & Flag Raising
    // -------------------------------------------------------------------------

    /**
     * Compare two periods and raise flags where variance exceeds threshold.
     * Returns the created Report model.
     *
     * @param string  $connection  Company DB connection name
     * @param int     $companyId   Central companies.id
     * @param int     $yearA
     * @param int     $periodA
     * @param int     $yearB
     * @param int     $periodB
     * @param float   $threshold
     */
    public static function compareAndFlag(
        string $connection,
        int $companyId,
        int $yearA,
        int $periodA,
        int $yearB,
        int $periodB,
        float $threshold
    ): Report {
        // Load balances for both periods
        $balancesA = DB::connection($connection)->table('aggregated_balances')
            ->where('financial_year', $yearA)
            ->where('period', $periodA)
            ->pluck('net_balance', 'gl_account_code');

        $balancesB = DB::connection($connection)->table('aggregated_balances')
            ->where('financial_year', $yearB)
            ->where('period', $periodB)
            ->pluck('net_balance', 'gl_account_code');

        // Create report record
        $report = DB::connection($connection)->table('reports')->insertGetId([
            'company_id'       => $companyId,
            'title'            => "Period {$yearA}-{$periodA} vs {$yearB}-{$periodB}",
            'periods_compared' => json_encode([
                ['year' => $yearA, 'period' => $periodA],
                ['year' => $yearB, 'period' => $periodB],
            ]),
            'threshold_used'   => $threshold,
            'status'           => 'pending',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        // Merge all GL account codes
        $allCodes = collect(array_keys($balancesA->toArray()))
            ->merge(array_keys($balancesB->toArray()))
            ->unique();

        $flagsToInsert = [];

        foreach ($allCodes as $code) {
            $balA     = (float) ($balancesA[$code] ?? 0);
            $balB     = (float) ($balancesB[$code] ?? 0);
            $variance = abs($balA - $balB);

            if ($variance > $threshold) {
                $flagsToInsert[] = [
                    'report_id'      => $report,
                    'gl_account_code'=> $code,
                    'period_a_year'  => $yearA,
                    'period_a'       => $periodA,
                    'period_b_year'  => $yearB,
                    'period_b'       => $periodB,
                    'balance_a'      => $balA,
                    'balance_b'      => $balB,
                    'variance'       => $variance,
                    'threshold'      => $threshold,
                    'status'         => 'open',
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
            }
        }

        if (! empty($flagsToInsert)) {
            foreach (array_chunk($flagsToInsert, 500) as $chunk) {
                DB::connection($connection)->table('flags')->insert($chunk);
            }
        }

        return Report::on($connection)->find($report);
    }

    // -------------------------------------------------------------------------
    // GL Hierarchy Tree Builder
    // -------------------------------------------------------------------------

    /**
     * Build GL account classification tree for display.
     *
     * Returns nested array structure:
     * GBR:  category → subcategory → [ GL accounts ]
     * RGS:  category → subcategory → sub_subcategory → [ GL accounts ]
     *
     * @param  string  $connection
     * @param  string  $standard  'GBR' or 'RGS'
     * @param  int     $year
     * @param  int     $period
     * @param  int|null $reportId  If provided, annotates with flag data
     */
    public static function buildGlTree(string $connection, string $standard, int $year, int $period, ?int $reportId = null): array
    {
        // Load balances for the period
        $balances = DB::connection($connection)->table('aggregated_balances')
            ->where('financial_year', $year)
            ->where('period', $period)
            ->get()
            ->keyBy('gl_account_code');

        // Load GL accounts
        $accounts = DB::connection($connection)->table('gl_accounts')
            ->where('standard', $standard)
            ->orderBy('sort_order')
            ->get();

        // Load flags for this report
        $flags = collect();
        if ($reportId) {
            $flags = DB::connection($connection)->table('flags')
                ->where('report_id', $reportId)
                ->get()
                ->keyBy('gl_account_code');
        }

        $tree = [];

        foreach ($accounts as $account) {
            $balance = $balances[$account->code] ?? null;
            $flag    = $flags[$account->code] ?? null;

            $node = [
                'code'         => $account->code,
                'name'         => $account->name,
                'total_credit' => $balance ? $balance->total_credit : 0,
                'total_debit'  => $balance ? $balance->total_debit  : 0,
                'net_balance'  => $balance ? $balance->net_balance  : 0,
                'flagged'      => (bool) $flag,
                'flag'         => $flag,
            ];

            if ($standard === 'GBR') {
                $tree[$account->category][$account->subcategory][] = $node;
            } else {
                // RGS — 4 levels
                $tree[$account->category][$account->subcategory][$account->sub_subcategory][] = $node;
            }
        }

        return $tree;
    }
}
