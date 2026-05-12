<div wire:poll.2500ms="loadReport">
    <div class="page-title">Comparison View</div>

    <div class="bcrumb">
        @auth
        <a href="{{ route('reports.index') }}" style="color:#333;text-decoration:none;">① Select Company ✓</a> &nbsp;→&nbsp; 
        <a href="{{ route('companies.reports.compare', $company) }}" style="color:#333;text-decoration:none;">② Select Periods ✓</a> &nbsp;→&nbsp; 
        <span class="cur">③ Comparison View</span>
        @else
        <span class="cur">Public Report View</span>
        @endauth
    </div>

    @if($report)
    <div class="card" style="margin-top:16px;" x-data="{ copied: false }">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px">
            <div style="font-weight:700;font-size:16px;">{{ $report->title ?? 'Report #' . $report->id }}</div>
            <div style="display:flex;gap:6px">
                @auth
                <button @click="navigator.clipboard.writeText('{{ URL::signedRoute('reports.shared', ['company' => $company->id, 'reportId' => $report->id]) }}'); copied = true; setTimeout(() => copied = false, 2000)" class="btn btn-sm">
                    <span x-show="!copied">🔗 Copy Share Link</span>
                    <span x-show="copied" style="color:#080">✓ Copied</span>
                </button>
                @endauth
                <button class="btn btn-sm" disabled>📄 Download Excel</button>
                <button wire:click="downloadPdf" class="btn btn-sm">📉 Download PDF</button>
            </div>
        </div>

        <div style="display:flex;gap:15px;margin-bottom:6px">
            <div>
                <div class="flabel">Status</div>
                <span style="font-size:12px;font-weight:700;color:{{ $report->status === 'completed' ? '#080' : ($report->status === 'failed' ? '#b00' : '#d80') }}">
                    ● {{ ucfirst($report->status) }}
                </span>
            </div>
            <div>
                <div class="flabel">Periods</div>
                @php
                    $periods = json_decode($report->periods_compared, true) ?? [];
                    $periodString = collect($periods)->map(fn($p) => "{$p['year']} P{$p['period']}")->implode(' vs ');
                @endphp
                <div class="fro" style="font-size:12px">{{ $periodString }}</div>
            </div>
            <div>
                <div class="flabel">Threshold used</div>
                <div class="fro" style="font-size:12px">EUR {{ number_format($report->threshold_used, 0, ',', '.') }}</div>
            </div>
            <div>
                <div class="flabel">Created by</div>
                <div class="fro" style="font-size:12px">System</div>
            </div>
        </div>
    </div>

    @if($report->status !== 'completed')
        <div style="padding:40px;text-align:center;color:#666;background:#fff;border:1.5px solid #bbb;">
            <div style="font-size:24px;margin-bottom:10px;">⏳</div>
            <div>Report is currently {{ $report->status }}. Please wait...</div>
        </div>
    @else
        <div class="two-col" style="margin-top:16px;">
            <!-- Left: Executive Summary -->
            <div class="card">
                <div class="card-title">AI Executive Summary / P&L Analysis</div>
                <div style="font-size:13px;line-height:1.6;color:#333;">
                    {!! $report->report_body !!}
                </div>
            </div>

            <!-- Right: Flags -->
            <div class="card">
                <div class="card-title">Identified Anomalies (Flags)</div>
                <div class="ibox" style="margin-bottom:14px;padding:8px 10px;font-size:12px;">
                    <span style="font-size:12px;">ℹ</span>
                    <span>Review each flag, inspect the AI sub-analysis, and choose an action.</span>
                </div>

                @if(count($flags) === 0)
                <div style="padding:20px;text-align:center;color:#888;">No anomalies identified.</div>
                @else
                    @foreach($flags as $flag)
                    @php $summary = $summaries[$flag->id] ?? null; @endphp
                    <div style="border:1.5px solid #ccc;margin-bottom:12px;">
                        <div style="background:#f7f5ef;padding:6px 12px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #ccc">
                            <div style="font-size:13px;font-weight:700;">GL: {{ $flag->gl_account_code }}</div>
                            <div style="display:flex;gap:5px;">
                                @auth
                                    @if($flag->status === 'open')
                                        <button wire:click="resolveFlag({{ $flag->id }})" class="btn btn-sm" style="font-size:10px;padding:2px 5px">Resolve ✓</button>
                                        <button wire:click="dismissFlag({{ $flag->id }})" class="btn btn-sm" style="font-size:10px;padding:2px 5px">Dismiss</button>
                                    @else
                                        <span style="font-size:12px;font-weight:700;color:{{ $flag->status === 'resolved' ? '#080' : '#888' }}">
                                            {{ ucfirst($flag->status) }}
                                        </span>
                                        <button wire:click="reopenFlag({{ $flag->id }})" class="btn btn-sm" style="font-size:10px;padding:2px 5px;margin-left:5px;">Reopen</button>
                                    @endif
                                @else
                                    <span style="font-size:12px;font-weight:700;color:{{ $flag->status === 'resolved' ? '#080' : ($flag->status === 'open' ? '#d80' : '#888') }}">
                                        {{ ucfirst($flag->status) }}
                                    </span>
                                @endauth
                            </div>
                        </div>
                        <div style="padding:10px 12px;font-size:12px;">
                            <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                                <div><span style="color:#555">Bal A:</span> {{ number_format($flag->balance_a, 2, ',', '.') }}</div>
                                <div><span style="color:#555">Bal B:</span> {{ number_format($flag->balance_b, 2, ',', '.') }}</div>
                                <div style="font-weight:700;color:#c00">Δ {{ number_format($flag->variance, 2, ',', '.') }}</div>
                            </div>
                            @if($summary)
                            <div style="background:#f0eef5;padding:8px;border-left:3px solid #8b5cf6;">
                                <div style="font-size:11px;font-weight:700;color:#6b21a8;margin-bottom:3px;">✦ AI Sub-Analysis</div>
                                <div>{{ $summary->summary_text }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    @endif
    @endif
</div>
