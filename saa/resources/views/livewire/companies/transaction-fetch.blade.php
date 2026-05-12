<div class="modal-bg" style="position:fixed; top:0; left:0; width:100%; height:100%; z-index:999; background:rgba(0,0,0,0.12);" wire:poll.3000ms="pollStatus">
    <div class="modal" style="margin: 0 auto; margin-top: 100px;">
        <div class="modal-hd">
            Fetch Data from Exact 
            <a href="{{ route('companies.edit', $company) }}" style="cursor:pointer;font-size:16px;text-decoration:none;color:#333;">✕</a>
        </div>
        <div class="modal-body">
            @if(!$company->db_provisioned)
            <div style="margin-bottom:10px;color:#b00;font-size:13px;background:#fdf0f0;padding:6px;border:1px solid #b00;">
                Company database is still being provisioned. Please wait.
            </div>
            @endif

            <div style="font-size:13px;margin-bottom:5px;"><strong>Company:</strong> {{ $company->name }} &nbsp;<span style="color:#666;font-size:12px;">(Account ID: ACC-{{ $company->division_id }})</span></div>
            
            <div style="display:flex;align-items:flex-start;gap:8px;margin-bottom:10px;">
                <div style="flex:1;border:1.5px solid #bbb;background:#f7f5ef;padding:5px 10px;font-size:12px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span style="font-size:12px;font-weight:700;color:#080;">● Active</span>
                            <span style="font-size:12px;color:#444;">Exact: {{ auth()->user()->name }}</span>
                        </div>
                    </div>
                    <div style="margin-top:7px;padding-top:7px;border-top:1px solid #ddd;">
                        <div style="color:#555;margin-bottom:2px;">{{ auth()->user()->email }}</div>
                        <div style="font-size:10px;color:#888;font-family:sans-serif;margin-top:4px;">Connected: {{ auth()->user()->updated_at?->format('d-m-Y H:i') }}</div>
                    </div>
                </div>
            </div>
            
            <hr class="hr">
            
            <form wire:submit="fetchTransactions">
                <div style="font-weight:700;font-size:14px;margin-bottom:6px">Period</div>
                <div style="display:flex;gap:18px;margin-bottom:6px">
                    <label class="crow"><input type="radio" name="pt" checked> Range</label>
                    <label class="crow"><input type="radio" name="pt"> Single Period</label>
                </div>
                
                <div class="prow" style="margin-top:6px;flex-wrap:wrap;gap:6px;">
                    <span style="font-size:12px;width:76px;flex-shrink:0;">Start Period</span>
                    <select wire:model="year" class="psel" style="width:56px;">
                        <option>2020</option><option>2021</option><option>2022</option><option>2023</option><option value="2024">2024</option><option>2025</option><option>2026</option>
                    </select>
                    <select wire:model="periodFrom" class="psel" style="width:56px;">
                        <option value="1">P01</option><option value="2">P02</option><option value="3">P03</option><option value="4">P04</option><option value="5">P05</option><option value="6">P06</option>
                        <option value="7">P07</option><option value="8">P08</option><option value="9">P09</option><option value="10">P10</option><option value="11">P11</option><option value="12">P12</option>
                    </select>
                    
                    <span style="font-size:12px;width:66px;flex-shrink:0;margin-left:6px;">End Period</span>
                    <select wire:model="year" class="psel" style="width:56px;" disabled>
                        <option value="{{ $year }}">{{ $year }}</option>
                    </select>
                    <select wire:model="periodTo" class="psel" style="width:56px;">
                        <option value="1">P01</option><option value="2">P02</option><option value="3">P03</option><option value="4">P04</option><option value="5">P05</option><option value="6">P06</option>
                        <option value="7">P07</option><option value="8">P08</option><option value="9">P09</option><option value="10">P10</option><option value="11">P11</option><option value="12">P12</option>
                    </select>
                </div>
                <div style="font-size:11px;color:#888;font-family:sans-serif;margin:4px 0 11px">Fetching: {{ $year }} P{{ str_pad($periodFrom, 2, '0', STR_PAD_LEFT) }} – P{{ str_pad($periodTo, 2, '0', STR_PAD_LEFT) }}</div>
                
                <hr class="hr">
                
                @if($company->last_transaction_fetch)
                <div class="ibox" style="margin-bottom:9px">
                    <span style="font-size:14px">📋</span>
                    <span><strong>Last sync:</strong> {{ $company->last_transaction_fetch->format('d-m-Y') }}</span>
                </div>
                @endif
                
                <label class="crow">
                    <input type="checkbox" id="ov">
                    <span style="font-size:14px">Overwrite existing data for this period</span>
                </label>
                <div style="font-size:11px;color:#888;font-family:sans-serif;margin:2px 0 0 20px">Not checked by default — check to overwrite data that was already fetched for this period</div>
                
                @if(!$jobDispatched)
                <div class="ibox" style="margin-top:9px">
                    <span style="font-size:13px">ℹ</span>
                    <span>This request will be queued and may take a few minutes depending on the period.</span>
                </div>
                @else
                <div class="ibox" style="margin-top:9px; border-color:#080; background:#e8f5e9;">
                    <span style="font-size:13px;color:#080">ℹ</span>
                    <span style="color:#080;">{{ $statusMessage }}</span>
                </div>
                @endif

                <div class="modal-ft" style="margin-top:20px; margin-left:-15px; margin-right:-15px; margin-bottom:-15px;">
                    <a href="{{ route('companies.edit', $company) }}" class="btn">Cancel</a>
                    <button type="submit" class="btn btn-primary" {{ !$company->db_provisioned || $jobDispatched ? 'disabled' : '' }}>Request Pull</button>
                </div>
            </form>

            @if($history->isNotEmpty())
            <hr class="hr" style="margin-top:25px;">
            <div style="font-weight:700;font-size:13px;margin-bottom:8px;margin-top:10px;">Recent Pulls</div>
            <table style="width:100%;font-size:11px;border-collapse:collapse;">
                <thead>
                    <tr style="text-align:left;border-bottom:1.5px solid #aaa;">
                        <th style="padding:4px 0;">Date</th>
                        <th style="padding:4px 0;">Range</th>
                        <th style="padding:4px 0;">User</th>
                        <th style="padding:4px 0;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($history as $req)
                    <tr style="border-bottom:1px solid #ddd;">
                        <td style="padding:4px 0;white-space:nowrap;">{{ $req->created_at->format('d-m H:i') }}</td>
                        <td style="padding:4px 0;">{{ $req->period_range }}</td>
                        <td style="padding:4px 0;">{{ $req->user->name }}</td>
                        <td style="padding:4px 0;">
                            @php
                                $badgeClass = match($req->status) {
                                    'QUEUED'      => 'badge-q',
                                    'COMPLETED'   => 'badge-done',
                                    'FAILED'      => 'badge-inactive',
                                    'PROCESSING'  => 'badge-new',
                                    default       => 'badge-q'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}" style="font-size:9px;padding:1px 4px;">{{ ucfirst(strtolower($req->status)) }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>
