<div>
    <div class="page-title">{{ $isNew ? 'Add User' : 'Edit User' }}</div>

    <div class="two-col">
        <div class="card">
            <div class="card-title">Basic Information</div>
            
            <form wire:submit="save">
                <div style="display:flex;gap:10px;margin-bottom:9px">
                    <div style="border:2px solid #999;width:62px;height:62px;display:flex;align-items:center;justify-content:center;font-size:11px;color:#888;flex-shrink:0;background:#e0ddd5">
                        {{ strtoupper(substr($name ?? 'U', 0, 1)) }}
                    </div>
                    <div style="flex:1">
                        <input wire:model="name" class="finput" style="width:100%;margin-bottom:7px" placeholder="Name">
                        <select wire:model="role" class="fselect" style="width:100%">
                            <option value="">Role ▾</option>
                            <option value="admin">Admin</option>
                            <option value="accountant">Accountant</option>
                            <option value="jr_accountant">Jr Accountant</option>
                        </select>
                    </div>
                </div>

                <div class="frow">
                    <div class="flabel">Status</div>
                    <select wire:model="is_active" class="fselect">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                
                <div class="frow">
                    <div class="flabel">Email</div>
                    <input wire:model="email" class="finput">
                </div>
                <!-- Location, Phone, Language are faked for UI matching per wireframes -->
                <div class="frow"><div class="flabel">Location</div><input class="finput" placeholder="City, Country"></div>
                
                <div class="frow">
                    <div class="flabel">Phone</div>
                    <select class="fselect" style="width:50px;flex-shrink:0;margin-right:4px;font-size:11px;padding:3px 1px;overflow:hidden;text-overflow:clip;">
                        <option>🇳🇱 +31</option><option>🇩🇪 +49</option><option>🇧🇪 +32</option><option>🇬🇧 +44</option><option>🇺🇸 +1</option>
                    </select>
                    <input wire:model="phone" class="finput" style="width:180px;" placeholder="6 12345678">
                    @error('phone') <div class="error" style="color:red; font-size:11px;">{{ $message }}</div> @enderror
                </div>
                
                <div class="frow">
                    <div class="flabel">Language</div>
                    <select class="fselect">
                        <option>English</option>
                        <option selected>Dutch (Nederlands)</option>
                        <option>German (Deutsch)</option>
                        <option>French (Français)</option>
                    </select>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
                    <div>
                        <button type="button" class="btn btn-sm" style="font-size:12px;">✉ Resend Verification Email</button>
                        <div style="font-size:10px;color:#888;font-family:sans-serif;margin-top:3px;">Only active if user has not yet verified.</div>
                    </div>
                    <button type="submit" class="btn">Save</button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="card-title">Change Password</div>
            <div style="margin-bottom:5px;font-size:13px">New password</div>
            <input wire:model="password" class="finput" style="width:100%;margin-bottom:9px" type="password">
            <div style="text-align:right"><button wire:click="save" type="button" class="btn">Update</button></div>
        </div>
    </div>

    @if(!$isNew && count($companies) > 0)
    <div style="margin-top:20px;">
        <div class="tabs">
            <div class="tab">User Info</div>
            <div class="tab on">Companies</div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Company ID</th>
                    <th>Name</th>
                    <th>Access</th>
                </tr>
            </thead>
            <tbody>
                @foreach($companies as $company)
                <tr>
                    <td>CMP-{{ str_pad($company['id'], 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $company['name'] }}</td>
                    <td>
                        <input type="checkbox" wire:model="assignedCompanyIds" value="{{ $company['id'] }}">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="text-align:right;margin-top:10px">
            <button wire:click="save" class="btn">Save</button>
        </div>
    </div>
    @endif
</div>
