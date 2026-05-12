<div>
    <div class="page-title">
        <span>Exact</span>
        <span class="profile-btn" title="My Profile">👤</span>
    </div>

    @if(! $isConnected && count($connectedUsers) === 0)
    <!-- Screen 9: Not Connected (No users connected) -->
    <div style="display:flex;justify-content:center;margin-top:24px">
        <div class="card" style="width:340px;text-align:center">
            <div style="font-size:30px;margin-bottom:7px">Ⓔ</div>
            <div style="font-size:17px;font-weight:700;margin-bottom:6px">Not Connected</div>
            <div style="font-size:13px;color:#555;margin-bottom:13px">Connect your Exact account to import multiple businesses.</div>
            <button wire:click="connectExact" class="btn btn-primary" style="width:100%;font-size:16px;padding:7px">Connect with Exact</button>
            <hr class="hr">
            <div style="font-size:12px;color:#666;margin-top:6px">⊙ You will be redirected to Exact to login &amp; authorize.</div>
        </div>
    </div>
    @else
    <!-- Screen 10: Connected Accounts -->
    <div class="card">
        <div class="card-title">Connected Exact Accounts</div>
        <div class="ibox" style="margin-bottom:10px;">
            <span>ℹ</span>
            <span>Each accountant connects their own Exact account. Multiple connections can coexist — each one covers the companies accessible via that account.</span>
        </div>

        @foreach($connectedUsers as $user)
            @php
                $isExpired = $user->exactTokenExpired();
                // We truncate the raw token just for UI matching the wireframe
                $tokenString = $user->exact_token;
                $displayToken = strlen($tokenString) > 50 ? substr($tokenString, 0, 50) . '...' : ($tokenString ?? 'No token');
            @endphp
            <div style="border:1.5px solid {{ $isExpired ? '#e0a0a0' : '#bbb' }};padding:9px 12px;margin-bottom:8px;background:{{ $isExpired ? '#fff5f5' : '#f7f5ef' }};">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:13px;font-weight:700;">{{ $user->name }}</div>
                        <div style="font-size:12px;color:#555;margin-top:2px;">{{ $user->email }}</div>
                        <div style="font-size:11px;color:{{ $isExpired ? '#b00' : '#888' }};font-family:sans-serif;">
                            Connected: {{ $user->updated_at->format('d-m-Y H:i') }} &nbsp;·&nbsp;
                            {{ $isExpired ? 'Expired: ' : 'Expires: ' }}{{ $user->exact_token_expires_at ? $user->exact_token_expires_at->format('d-m-Y') : 'Unknown' }}
                        </div>
                        <div style="margin-top:6px;">
                            <div style="font-size:10px;color:{{ $isExpired ? '#b00' : '#888' }};font-family:sans-serif;margin-bottom:2px;text-transform:uppercase;letter-spacing:0.4px;">
                                Session Token{{ $isExpired ? ' — Expired' : '' }}
                            </div>
                            <div style="font-family:monospace;font-size:10px;background:{{ $isExpired ? '#fdf0f0' : '#e8e4d8' }};border:1px solid {{ $isExpired ? '#e0a0a0' : '#bbb' }};padding:2px 7px;color:{{ $isExpired ? '#b00' : '#555' }};overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:320px;">
                                {{ $displayToken }}
                            </div>
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;align-items:flex-end;gap:5px;margin-left:12px;">
                        @if($isExpired)
                            <span style="font-size:13px;font-weight:700;color:#b00;">● Inactive</span>
                        @else
                            <span style="font-size:13px;font-weight:700;color:#080;">● Active</span>
                        @endif

                        @if(auth()->id() === $user->id)
                            @if($isExpired)
                                <button wire:click="connectExact" class="btn btn-sm">Reconnect</button>
                                <button wire:click="disconnectCurrent" class="btn btn-sm btn-danger mt-1">Disconnect</button>
                            @else
                                <button wire:click="disconnectCurrent" class="btn btn-sm btn-danger">Disconnect</button>
                            @endif
                        @else
                            {{-- Cannot disconnect other people's tokens typically without admin --}}
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

        <div style="text-align:right; margin-top:15px;">
            <button wire:click="connectExact" class="btn btn-primary">+ Connect {{ $isConnected ? 'Another Exact Account' : 'Exact Account' }}</button>
        </div>
    </div>

    <!-- Setup wizard progress -->
    <div class="card mt-4">
        <div class="card-title">Import Businesses — Setup</div>
        <div class="bcrumb">
            <span style="background:#e0ddd5;padding:2px 8px;border:1px solid #bbb">① Connect ✓</span>
            &nbsp;→&nbsp; ② Select Exact Businesses
            &nbsp;→&nbsp; ③ Map Companies
        </div>
        <div style="text-align:right">
            <a href="{{ route('accounting-integration.companies') }}" class="btn">Next: Select Businesses →</a>
        </div>
    </div>
    @endif
</div>
