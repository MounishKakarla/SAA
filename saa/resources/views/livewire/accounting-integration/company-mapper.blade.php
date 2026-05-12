<div>
    <div class="page-title" style="font-size:20px;">
        <span>Map Businesses to Companies</span>
        <span class="profile-btn" title="My Profile">👤</span>
    </div>
    
    <div class="bcrumb">① Connect ✓ → <span class="cur">② Select Exact Businesses</span> → ③ Map Companies</div>

    @if($activeUser && $activeUser->hasExactToken() && !$activeUser->exactTokenExpired())
    <div style="border:1.5px solid #aaa;background:#f0ede4;padding:8px 12px;margin-bottom:11px;font-size:12px;">
        <div style="font-weight:700;margin-bottom:4px;">Your Active Exact Connection</div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:3px;">
            <span style="font-weight:700;color:#080;font-size:13px;">● Active</span>
            <span><strong>{{ $activeUser->name }}</strong> ({{ $activeUser->email }})</span>
        </div>
        <div style="color:#555;">Connected: {{ $activeUser->updated_at->format('d-m-Y H:i') }} &nbsp;·&nbsp; Expires: {{ $activeUser->exact_token_expires_at ? $activeUser->exact_token_expires_at->format('d-m-Y') : 'Unknown' }}</div>
    </div>
    @endif

    <div class="ibox" style="margin-bottom:11px">
        <span>ℹ</span>
        <span>System first matches by Division ID → Account ID. If matched, that company is pre-selected. Choose "+ Create Company" only if no match exists.</span>
    </div>

    @if($error)
        <div style="margin-bottom:10px;color:#b00;font-size:13px;background:#fdf0f0;padding:6px;border:1px solid #b00;">{{ $error }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width:32px"><input type="checkbox" checked title="Select all"></th>
                <th>Exact Business</th>
                <th>Div ID <span style="font-size:10px;font-weight:400;color:#888;">(Exact)</span></th>
                <th>Map to Company</th>
                <th>Connection Used</th>
            </tr>
        </thead>
        <tbody>
            @forelse($exactDivisions as $division)
            @php
                $code = (string)($division['Code'] ?? $division['HID'] ?? '—');
                $name = $division['Description'] ?? 'Unknown Division';
                $mapped = collect($saaDivisions)->firstWhere('division_id', $code);
                $isMapped = !empty($mapped);
                $isConnected = $activeUser && $activeUser->hasExactToken() && !$activeUser->exactTokenExpired();
            @endphp
            <tr>
                <td style="text-align:center">
                    <input type="checkbox" wire:model.live="selectedDivisions.{{ $code }}">
                </td>
                <td>{{ $name }}</td>
                <td>({{ $code }})</td>
                <td>
                    <select class="fselect" style="width:180px" wire:model="divisionMappings.{{ $code }}">
                        <option value="create">+ Create Company</option>
                        @foreach($saaDivisions as $saaCompany)
                            <option value="{{ $saaCompany['id'] }}">
                                {{ $saaCompany['name'] }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td>
                    @if($isConnected)
                        <div style="font-size:12px;color:#080;font-weight:700;">● Active</div>
                        <div style="font-size:11px;">{{ $activeUser->name }}</div>
                        <div style="font-size:10px;color:#888;font-family:sans-serif;">Connected: {{ $activeUser->updated_at->format('d-m-Y') }}</div>
                    @else
                        <div style="font-size:11px;color:#aaa;font-family:sans-serif;">No active connection</div>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;padding:20px;color:#888;">No divisions found to map.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px">
        <div style="font-size:12px;color:#888;font-family:sans-serif">{{ count(array_filter($selectedDivisions)) }} of {{ count($exactDivisions) }} selected · Uncheck any rows you don't want to sync</div>
        <button wire:click="confirmAndSync" class="btn btn-primary" {{ count(array_filter($selectedDivisions)) === 0 ? 'disabled' : '' }}>Confirm & Sync</button>
    </div>
</div>
