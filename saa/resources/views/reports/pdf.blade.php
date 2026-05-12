<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAA Rapport — {{ $company->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #1e293b; background: #fff; }
        .header { background: #1e1b4b; color: #fff; padding: 24px 32px; margin-bottom: 24px; }
        .header h1 { font-size: 20px; font-weight: 700; margin-bottom: 4px; }
        .header p { font-size: 10px; color: #a5b4fc; }
        .meta-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; padding: 0 32px 20px; border-bottom: 1px solid #e2e8f0; margin-bottom: 20px; }
        .meta-item label { font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; display: block; margin-bottom: 3px; }
        .meta-item span { font-size: 11px; font-weight: 600; color: #1e293b; }
        .section { padding: 0 32px; margin-bottom: 24px; }
        .section h2 { font-size: 13px; font-weight: 700; color: #1e1b4b; border-bottom: 2px solid #4f46e5; padding-bottom: 6px; margin-bottom: 12px; }
        .section h3 { font-size: 11px; font-weight: 600; color: #334155; margin: 14px 0 6px; }
        .section p { font-size: 9.5px; color: #475569; line-height: 1.6; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; font-size: 9px; margin-bottom: 12px; }
        thead tr { background: #4f46e5; color: #fff; }
        thead th { padding: 7px 10px; text-align: left; font-weight: 600; font-size: 8px; text-transform: uppercase; letter-spacing: 0.05em; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody tr:hover { background: #ede9fe; }
        tbody td { padding: 7px 10px; border-bottom: 1px solid #e2e8f0; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 8px; font-weight: 600; }
        .badge-open { background: #fef3c7; color: #92400e; }
        .badge-resolved { background: #d1fae5; color: #065f46; }
        .amount { font-family: monospace; text-align: right; }
        .variance { font-weight: 700; color: #dc2626; }
        .flag-block { border: 1px solid #e2e8f0; border-radius: 6px; padding: 14px; margin-bottom: 12px; }
        .flag-block .gl { font-size: 10px; font-weight: 700; color: #4f46e5; margin-bottom: 6px; }
        .flag-block .analysis { font-size: 9.5px; color: #475569; line-height: 1.6; background: #f8fafc; padding: 10px; border-radius: 4px; border-left: 3px solid #4f46e5; margin-top: 8px; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; background: #f1f5f9; border-top: 1px solid #e2e8f0; padding: 8px 32px; display: flex; justify-content: space-between; font-size: 8px; color: #94a3b8; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>

{{-- Header --}}
<div class="header">
    <h1>SAA Financial Variance Report</h1>
    <p>Smart Accounting Analysis — {{ $company->name }}</p>
</div>

{{-- Meta --}}
<div class="meta-grid">
    <div class="meta-item">
        <label>Company</label>
        <span>{{ $company->name }}</span>
    </div>
    <div class="meta-item">
        <label>Standard</label>
        <span>{{ $company->accounting_standard }}</span>
    </div>
    <div class="meta-item">
        <label>Threshold</label>
        <span>€ {{ number_format($company->variance_threshold, 2, ',', '.') }}</span>
    </div>
    <div class="meta-item">
        <label>Report Title</label>
        <span>{{ $report->title ?? 'Report #' . $report->id }}</span>
    </div>
    <div class="meta-item">
        <label>Generated</label>
        <span>{{ \Carbon\Carbon::parse($report->generated_at)->format('d-m-Y H:i') }}</span>
    </div>
    <div class="meta-item">
        <label>Total Flags</label>
        <span>{{ count($flags) }}</span>
    </div>
</div>

{{-- Report Body --}}
@if($report->report_body)
<div class="section">
    <h2>AI Analysis</h2>
    {!! $report->report_body !!}
</div>
@endif

{{-- Flags Table --}}
@if(count($flags) > 0)
<div class="section page-break">
    <h2>Flagged GL Accounts ({{ count($flags) }})</h2>
    <table>
        <thead>
            <tr>
                <th>GL Account</th>
                <th>Period A</th>
                <th>Period B</th>
                <th class="amount">Balance A (€)</th>
                <th class="amount">Balance B (€)</th>
                <th class="amount">Variance (€)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($flags as $flag)
            <tr>
                <td><strong>{{ $flag->gl_account_code }}</strong></td>
                <td>Y{{ $flag->period_a_year }} P{{ $flag->period_a }}</td>
                <td>Y{{ $flag->period_b_year }} P{{ $flag->period_b }}</td>
                <td class="amount">{{ number_format($flag->balance_a, 2, ',', '.') }}</td>
                <td class="amount">{{ number_format($flag->balance_b, 2, ',', '.') }}</td>
                <td class="amount variance">{{ number_format($flag->variance, 2, ',', '.') }}</td>
                <td><span class="badge badge-{{ $flag->status }}">{{ ucfirst($flag->status) }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Per-Flag AI Summaries --}}
@php $summaryMap = collect($summaries)->keyBy('flag_id'); @endphp
@foreach($flags as $flag)
@if($summaryMap->has($flag->id))
<div class="section">
    @if($loop->first) <h2>Detailed Flag Analysis</h2> @endif
    <div class="flag-block">
        <div class="gl">GL {{ $flag->gl_account_code }} — Variance: € {{ number_format($flag->variance, 2, ',', '.') }}</div>
        <table>
            <thead><tr><th>Period</th><th class="amount">Balance (€)</th></tr></thead>
            <tbody>
                <tr><td>Y{{ $flag->period_a_year }} P{{ $flag->period_a }} (Base)</td><td class="amount">{{ number_format($flag->balance_a, 2, ',', '.') }}</td></tr>
                <tr><td>Y{{ $flag->period_b_year }} P{{ $flag->period_b }} (Compare)</td><td class="amount">{{ number_format($flag->balance_b, 2, ',', '.') }}</td></tr>
            </tbody>
        </table>
        <div class="analysis">{{ $summaryMap[$flag->id]->summary_text }}</div>
    </div>
</div>
@endif
@endforeach
@endif

<div class="footer">
    <span>SAA Platform — Smart Accounting Analysis</span>
    <span>Generated: {{ now()->format('d-m-Y H:i') }}</span>
</div>

</body>
</html>
