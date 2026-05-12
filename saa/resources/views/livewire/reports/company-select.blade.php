<div>
    <div class="page-title">
        <span>Reports</span>
        <span style="display:inline-flex;align-items:center;gap:8px;">
            <a href="#" class="btn">+ New Report</a>
            <span class="profile-btn" title="My Profile">👤</span>
        </span>
    </div>

    <div class="card">
        <div class="card-title">Select Company</div>
        
        <div style="display:flex;align-items:center;margin-bottom:12px;">
            <input wire:model.live.debounce.300ms="search" class="finput pl-2" style="max-width:300px" placeholder="Search companies...">
        </div>

        <table>
            <thead>
                <tr>
                    <th>Company ID</th>
                    <th>Name</th>
                    <th>Account ID</th>
                    <th>Last Report</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($companies as $company)
                <tr>
                    <td>CMP-{{ str_pad($company->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td style="font-weight:700">{{ $company->name }}</td>
                    <td>ACC-{{ $company->division_id ?? '—' }}</td>
                    <td>—</td>
                    <td style="text-align:right;">
                        <a href="{{ route('companies.reports', $company) }}" class="btn btn-sm">View Reports →</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:20px;color:#888;">
                        No companies found. Make sure companies have been synced from Exact first.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:10px;">
            {{ $companies->links() }}
        </div>
    </div>
</div>
