<div>
    <div class="page-title">
        <span>{{ $isNew ? 'New Company' : 'Company' }}</span>
        <span style="display:inline-flex;align-items:center;gap:8px;">
            @if(!$isNew)
            <a href="{{ route('companies.transactions', $company) }}" class="btn">Fetch</a>
            @endif
            <span class="profile-btn" title="My Profile">👤</span>
        </span>
    </div>

    <!-- Wireframe Screen 6 / 7 simulated via Tabs -->
    <div class="tabs" x-data="{ tab: 'info' }">
        <div @click="tab = 'info'" class="tab" :class="tab === 'info' ? 'on' : ''">Company Info</div>
        <div @click="tab = 'requests'" class="tab" :class="tab === 'requests' ? 'on' : ''">Requests</div>

        <!-- COMPANY INFO TAB (Screen 6) -->
        <div x-show="tab === 'info'" class="card" style="margin-top:13px;width:100%;">
            <div class="card-title">Company Info</div>
            <form wire:submit="save">
                <div class="frow">
                    <div class="flabel">Company ID</div>
                    <div class="fro" style="color:#666;font-size:13px;">
                        @if($isNew) (New) @else CMP-{{ str_pad($company->id, 3, '0', STR_PAD_LEFT) }} @endif
                        <span style="font-size:10px;color:#aaa;font-family:sans-serif;">(system-generated)</span>
                    </div>
                </div>
                
                <div class="frow">
                    <div class="flabel">DIVISION ID</div>
                    <input wire:model="division_id" class="finput" @if(!$isNew) readonly style="background:#f0f0f0;color:#666;" @endif placeholder="e.g. 100001">
                </div>
                <div style="font-size:10px;color:#888;font-family:sans-serif;margin:-4px 0 7px 130px;">Mapped from Exact Division ID · read-only</div>
                
                <div class="frow">
                    <div class="flabel">Name</div>
                    <input wire:model="name" class="finput">
                </div>
                
                <div class="frow">
                    <div class="flabel">Business Type</div>
                    <select wire:model="business_type" class="fselect">
                        <option value="Consulting">Consulting</option><option value="Manufacturing">Manufacturing</option><option value="Retail">Retail</option>
                        <option value="Technology">Technology</option><option value="Solar / Energy">Solar / Energy</option><option value="Electronics">Electronics</option>
                        <option value="Construction">Construction</option><option value="Healthcare">Healthcare</option><option value="Logistics">Logistics</option>
                        <option value="Financial Services">Financial Services</option><option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="frow"><div class="flabel">Address</div><input wire:model="address" class="finput" placeholder="Street, City, Postcode"></div>
                <div class="frow"><div class="flabel">Contact Name</div><input wire:model="contact_name" class="finput" placeholder="Full name"></div>
                <div class="frow">
                    <div class="flabel">Contact Phone</div>
                    <input wire:model="contact_phone" class="finput" style="width:215px;" placeholder="+31 6 12345678">
                </div>
                
                <div class="frow">
                    <div class="flabel">Status</div>
                    <select wire:model="status_label" class="fselect">
                        <option value="New">New</option><option value="Active">Active</option><option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div style="font-size:10px;color:#888;font-family:sans-serif;margin:-4px 0 7px 130px;">New = no sync yet · Active = synced at least once · Inactive = no sync in over a year</div>
                
                <div class="frow">
                    <div class="flabel">Integration</div>
                    <div class="fro" style="font-size:13px;">
                        <span style="color:#080;font-weight:700;">● Active</span> &nbsp;Admin &nbsp;<span style="font-size:11px;color:#888;font-family:sans-serif;">Connected: 23-03-2024 · Expires: 15-06-2026</span>
                    </div>
                </div>
                <div style="font-size:10px;color:#888;font-family:sans-serif;margin:-4px 0 7px 130px;">Exact connection used to sync this company · manage via Accounting Integration</div>
                
                <hr class="hr">
                <div style="font-size:14px;font-weight:700;margin-bottom:8px">Assigned Staff</div>
                <div class="frow">
                    <div class="flabel">Staff</div>
                    <div style="flex:1;border:1.5px solid #666;background:#fff;padding:5px 8px;min-height:34px;display:flex;align-items:center;flex-wrap:wrap;gap:5px;">
                        @foreach($accountants as $acc)
                            <label style="background:#e0ddd5;border:1px solid #bbb;padding:1px 7px;font-size:12px;border-radius:2px;display:flex;align-items:center;gap:4px;cursor:pointer;">
                                <input type="checkbox" wire:model="assignedUserIds" value="{{ $acc['id'] }}">
                                {{ $acc['name'] }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <div style="font-size:11px;color:#888;font-family:sans-serif;margin:3px 0 10px 130px">Checkboxes denote assigned staff. All assigned users can access this company.</div>
                
                <hr class="hr" style="margin-bottom:10px">
                <div style="display:flex;justify-content:flex-end;align-items:center;gap:8px;margin-top:8px;">
                    <button type="button" class="btn">Archive</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>

        <!-- REQUESTS TAB (Screen 7) -->
        <div x-show="tab === 'requests'" class="card" style="margin-top:13px;width:100%;">
            <div class="card-title">Requests List</div>
            <div style="margin-bottom:12px;border:1.5px solid #aaa;background:#f0ede4;padding:9px 13px;border-radius:2px;">
                <div style="font-size:12px;font-weight:700;margin-bottom:4px;">Exact Connection</div>
                <div style="font-size:12px;display:flex;align-items:center;gap:6px;margin-bottom:3px;">
                    <span style="font-weight:700;color:#080;">● Active</span>
                    <span style="color:#ccc;">|</span>
                    <span><strong>By:</strong> Controller</span>
                </div>
                <div style="font-size:11px;color:#666;">Connected: 23-03-2024 07:55 &nbsp;·&nbsp; Expires: 15-06-2026</div>
                <div style="font-size:10px;color:#b00;font-family:sans-serif;margin-top:3px;">If expired, reconnect via Accounting Integration.</div>
            </div>
            <table>
                <thead>
                    <tr><th>Request ID</th><th>Type</th><th>Created At</th><th>Range</th><th>User</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($fetchRequests as $req)
                    <tr>
                        <td>{{ str_pad($req->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $req->type }}</td>
                        <td>{{ $req->created_at->format('d-m-Y H:i') }}</td>
                        <td>{{ $req->period_range ?? '—' }}</td>
                        <td>{{ $req->user->name }}</td>
                        <td>
                            @php
                                $badgeClass = match($req->status) {
                                    'QUEUED'      => 'badge-q',
                                    'COMPLETED'   => 'badge-done',
                                    'FAILED'      => 'badge-inactive',
                                    'PROCESSING'  => 'badge-new',
                                    default       => 'badge-q'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst(strtolower($req->status)) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:20px;color:#888;">No history found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
