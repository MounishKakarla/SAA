<div>
    <div class="page-title">
        <a href="{{ route('reports.index') }}" style="color:#555;text-decoration:none">Reports:</a> 
        <span style="font-weight:700">CMP-{{ str_pad($company->id, 3, '0', STR_PAD_LEFT) }} {{ $company->name }}</span>
        
        <span style="display:inline-flex;align-items:center;gap:8px;float:right;font-size:16px;">
            <a href="{{ route('companies.reports.compare', $company) }}" class="btn">+ New Report</a>
            <span class="profile-btn" title="My Profile">👤</span>
        </span>
    </div>

    <!-- Sub Navigation for report types (mostly UI placeholder as per v1 spec) -->
    <div class="tabs" style="margin-bottom:12px;">
        <div class="tab on">Period Comparison</div>
        <div class="tab">Year End <span style="font-size:10px;color:#888;">(Soon)</span></div>
        <div class="tab">Custom <span style="font-size:10px;color:#888;">(Soon)</span></div>
    </div>

    <div style="display:flex;align-items:center;gap:9px;margin-bottom:10px;">
        <input class="finput" style="width:120px" placeholder="Date From">
        <span style="font-size:13px;color:#555">—</span>
        <input class="finput" style="width:120px" placeholder="Date To">
        
        <select wire:model.live="statusFilter" class="fselect" style="width:140px;margin-left:15px">
            <option value="">All Statuses</option>
            <option value="completed">Completed</option>
            <option value="generating">Generating</option>
            <option value="pending">Pending</option>
            <option value="failed">Failed</option>
        </select>
        
        <select class="fselect" style="width:140px;margin-left:auto">
            <option>All Users</option>
            <option>My Reports</option>
        </select>
    </div>

    <table>
        <thead>
            <tr>
                <th>Report ID ↕</th>
                <th>Report Name ↕</th>
                <th>Periods Compared</th>
                <th>Created ↕</th>
                <th>Status</th>
                <th>Action</th>
                <th style="text-align:center">Export</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
            @php
                $periods = json_decode($report->periods_compared, true) ?? [];
                $periodString = collect($periods)->map(fn($p) => "{$p['year']} P{$p['period']}")->implode(' vs ');
                
                $statusMap = [
                    'pending'            => ['label' => 'Queued', 'class' => 'badge-q'],
                    'fetching_documents' => ['label' => 'Fetching', 'class' => 'badge-q'],
                    'generating'         => ['label' => 'Generating', 'class' => 'badge-q'],
                    'completed'          => ['label' => 'Ready', 'class' => 'badge-done'],
                    'failed'             => ['label' => 'Failed', 'class' => 'badge-error'],
                ];
                $st = $statusMap[$report->status] ?? ['label' => ucfirst($report->status), 'class' => ''];
            @endphp
            <tr>
                <td>RPT-{{ str_pad($report->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td style="font-weight:700">{{ $report->title ?? 'Report #' . $report->id }}</td>
                <td>{{ $periodString }}</td>
                <td>{{ \Carbon\Carbon::parse($report->created_at)->format('d-m-Y H:i') }}</td>
                <td><span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span></td>
                <td>
                    <a href="{{ route('companies.reports.view', [$company, $report->id]) }}" class="btn btn-sm">View Report →</a>
                </td>
                <td style="text-align:center;">
                    <button class="btn btn-sm" title="Download Excel" {{ $report->status !== 'completed' ? 'disabled' : '' }}>📄</button>
                    <button class="btn btn-sm" title="Download PDF" {{ $report->status !== 'completed' ? 'disabled' : '' }}>📉</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:20px;color:#888;">
                    No reports generated yet. Click + New Report to start.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($reports->hasPages())
    <div style="margin-top:10px;">
        {{ $reports->links() }}
    </div>
    @endif
</div>
