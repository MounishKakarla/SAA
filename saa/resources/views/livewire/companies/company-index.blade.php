<div>
    <div class="page-title">
        <span>Companies</span>
        <span style="display:inline-flex;align-items:center;gap:8px;">
            <a href="{{ route('accounting-integration.companies') }}" class="btn" style="background:#5a54d9; color:white;">+ Import from Exact</a>
            <a href="{{ route('companies.create') }}" class="btn">+ New</a>
            <a href="{{ route('companies.import') }}" class="btn" style="font-size:13px;">⬇ Import / Export</a>
            <span class="profile-btn" title="My Profile">👤</span>
        </span>
    </div>

    <div style="display:flex;align-items:center;gap:9px;margin-bottom:10px;">
        <span style="font-size:13px;font-weight:700;">Status:</span>
        <select wire:model.live="statusFilter" class="fselect" style="width:140px;font-size:13px;">
            <option value="">All</option>
            <option value="new">New</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="archived">Archived</option>
        </select>
        <span style="font-size:11px;color:#888;font-family:sans-serif;">Archived companies only visible when Archived is selected</span>
        
        <input wire:model.live.debounce.300ms="search" class="finput pl-2" style="margin-left:auto;width:200px" placeholder="Search companies...">
    </div>

    <table>
        <thead>
            <tr>
                <th style="cursor:pointer" wire:click="sortBy('id')">COMPANY ↕</th>
                <th style="cursor:pointer" wire:click="sortBy('division_id')">DIVISION ID ↕</th>
                <th style="cursor:pointer" wire:click="sortBy('accounting_standard')">STANDARD ↕</th>
                <th style="cursor:pointer" wire:click="sortBy('variance_threshold')">THRESHOLD ↕</th>
                <th>STATUS</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($companies as $company)
            @php
                $status = $company->status_label ?? 'Active';
                $statusClass = 'badge-active';
                if (!$company->db_provisioned) {
                    $status = 'Provisioning';
                    $statusClass = 'badge-new';
                }
            @endphp
            <tr>
                <td><strong>{{ $company->name }}</strong></td>
                <td>{{ $company->division_id ?? '—' }}</td>
                <td>
                    <span class="badge" style="background:#f3e8ff; color:#6b21a8; border:1.5px solid #d8b4fe;">
                        {{ $company->accounting_standard }}
                    </span>
                </td>
                <td>€ {{ number_format((float) $company->variance_threshold, 0, ',', '.') }}</td>
                <td>
                    <span class="badge {{ $statusClass }}">
                        @if($status === 'Provisioning') ● @endif {{ $status }}
                    </span>
                </td>
                <td style="text-align:center;">
                    <a href="{{ route('companies.edit', $company) }}" style="color:#5a54d9; text-decoration:none; font-weight:700;">Edit</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:20px;color:#888;">No companies found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:10px">
        {{ $companies->links() }}
    </div>
</div>
