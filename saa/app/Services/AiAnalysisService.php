<?php

namespace App\Services;

use App\Models\Company\Document;
use App\Models\Company\Flag;
use App\Models\Company\Report;
use App\Models\Company\ReportSummary;
use Illuminate\Support\Facades\DB;
use OpenAI\Laravel\Facades\OpenAI;

/**
 * AI-powered analysis service using OpenAI GPT-4o.
 *
 * Two main responsibilities:
 *   1. Per-flag analysis — given documents and flag context, produce a natural language explanation.
 *   2. Final report generation — compile all per-flag summaries into a structured HTML report.
 */
class AiAnalysisService
{
    protected string $model;

    public function __construct()
    {
        $this->model = config('openai.model', 'gpt-4o');
    }

    // -------------------------------------------------------------------------
    // Per-Flag Analysis
    // -------------------------------------------------------------------------

    /**
     * Generate a per-flag AI summary.
     *
     * @param  string  $connection  Company DB connection name
     * @param  Flag    $flag
     * @param  array   $documents   Array of document content arrays
     * @param  string  $standard    GBR or RGS
     */
    public function analyzeFlag(string $connection, $flag, array $documents, string $standard): ReportSummary
    {
        $docsText = collect($documents)->map(function ($doc, $i) {
            $subject = $doc['subject'] ?? "Document " . ($i + 1);
            $body    = is_array($doc['content']) ? json_encode($doc['content'], JSON_PRETTY_PRINT) : ($doc['body'] ?? '');
            return "--- Document: {$subject} ---\n{$body}";
        })->implode("\n\n");

        $prompt = $this->buildFlagPrompt($flag, $docsText, $standard);

        $response = OpenAI::chat()->create([
            'model'    => $this->model,
            'messages' => [
                [
                    'role'    => 'system',
                    'content' => 'You are a Dutch accounting analyst. Analyze the provided financial data and documents to explain variances concisely in English. Be precise, professional, and reference specific amounts.',
                ],
                [
                    'role'    => 'user',
                    'content' => $prompt,
                ],
            ],
            'max_tokens'  => 1000,
            'temperature' => 0.3,
        ]);

        $summaryText = $response->choices[0]->message->content;
        $tokensUsed  = $response->usage->totalTokens ?? null;

        // Store summary in company DB
        $summaryId = DB::connection($connection)->table('report_summaries')->insertGetId([
            'report_id'    => $flag->report_id,
            'flag_id'      => $flag->id,
            'summary_text' => $summaryText,
            'model_used'   => $this->model,
            'tokens_used'  => $tokensUsed,
            'generated_at' => now(),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return ReportSummary::on($connection)->find($summaryId);
    }

    // -------------------------------------------------------------------------
    // Final Report Generation
    // -------------------------------------------------------------------------

    /**
     * Compile all per-flag summaries into a structured final HTML report.
     *
     * @param  string  $connection
     * @param  Report  $report
     * @param  array   $summaries   Array of ReportSummary objects
     * @param  string  $companyName
     */
    public function generateFinalReport(string $connection, $report, array $summaries, string $companyName): string
    {
        $summariesText = collect($summaries)->map(function ($summary, $i) {
            $flag = $summary->flag;
            return "Flag " . ($i + 1) . " — GL Account: {$flag->gl_account_code}\n"
                 . "Period A (Y{$flag->period_a_year} P{$flag->period_a}): €" . number_format($flag->balance_a, 2) . "\n"
                 . "Period B (Y{$flag->period_b_year} P{$flag->period_b}): €" . number_format($flag->balance_b, 2) . "\n"
                 . "Variance: €" . number_format($flag->variance, 2) . "\n"
                 . "Analysis:\n{$summary->summary_text}";
        })->implode("\n\n" . str_repeat('=', 60) . "\n\n");

        $periods = collect($report->periods_compared)->map(fn($p) => "Year {$p['year']} Period {$p['period']}")->implode(' vs ');

        $finalPrompt = <<<PROMPT
You are preparing a professional financial variance analysis report for a Dutch accounting firm.

Company: {$companyName}
Comparison: {$periods}
Total Flags: {$report->flags()->count()}
Threshold: €{$report->threshold_used}

Per-Flag Analyses:
{$summariesText}

Generate a structured HTML report with the following sections:
1. Executive Summary (overview of findings)
2. Significant Variances (table of flagged accounts with amounts)
3. Detailed Analysis (per-flag explanations)
4. Conclusion & Recommendations

Use professional Dutch accounting terminology. Output valid HTML only (no markdown, no code blocks).
PROMPT;

        $response = OpenAI::chat()->create([
            'model'    => $this->model,
            'messages' => [
                [
                    'role'    => 'system',
                    'content' => 'You are an expert Dutch financial analyst. Output only clean, professional HTML report content.',
                ],
                [
                    'role'    => 'user',
                    'content' => $finalPrompt,
                ],
            ],
            'max_tokens'  => 4000,
            'temperature' => 0.2,
        ]);

        return $response->choices[0]->message->content;
    }

    // -------------------------------------------------------------------------
    // Prompt Builder
    // -------------------------------------------------------------------------

    protected function buildFlagPrompt($flag, string $docsText, string $standard): string
    {
        return <<<PROMPT
Analyze the following variance for GL Account Code: {$flag->gl_account_code} (Standard: {$standard})

Period A (Year {$flag->period_a_year}, Period {$flag->period_a}): Net Balance = €{$flag->balance_a}
Period B (Year {$flag->period_b_year}, Period {$flag->period_b}): Net Balance = €{$flag->balance_b}
Variance: €{$flag->variance} (threshold: €{$flag->threshold})

Supporting Documents:
{$docsText}

Explain what caused this variance. Reference specific documents and amounts. Be concise (max 200 words).
PROMPT;
    }
}
