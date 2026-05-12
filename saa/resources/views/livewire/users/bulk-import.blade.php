<div>
    <div class="page-title" style="font-size:20px;">
        Bulk Import / Export 
        <a href="{{ route('users.index') }}" style="font-size:13px;font-weight:400;margin-left:10px;color:#555;text-decoration:underline;">← Back to Users</a>
    </div>

    <!-- Tabs -->
    <div class="tabs" style="margin-bottom:16px;">
        <div wire:click="switchTab('users')" class="tab {{ $tab === 'users' ? 'on' : '' }}">
            Users <span style="font-size:11px;font-weight:400;color:#888;">(Import Users)</span>
        </div>
        <div wire:click="switchTab('mapping')" class="tab {{ $tab === 'mapping' ? 'on' : '' }}">
            User–Company Mapping <span style="font-size:11px;font-weight:400;color:#888;">(Import Mapping)</span>
        </div>
    </div>

    <!-- ══ TAB 1: USERS ══ -->
    @if($tab === 'users')
    <div>
        <!-- Export -->
        <div class="card" style="margin-bottom:12px;">
            <div class="card-title">⬆ Export Users</div>
            <div style="font-size:13px;color:#555;margin-bottom:10px;">Download all users as Excel/CSV. Use as a template for importing new users or updating existing ones.</div>
            <div style="background:#f0ede4;border:1.5px solid #ccc;padding:8px 12px;font-size:12px;margin-bottom:10px;">
                <div style="font-weight:700;margin-bottom:4px;">File columns (in order):</div>
                <div style="font-family:monospace;color:#333;">User ID &nbsp;|&nbsp; Name &nbsp;|&nbsp; Email &nbsp;|&nbsp; Role &nbsp;|&nbsp; Phone Country Code &nbsp;|&nbsp; Phone Number &nbsp;|&nbsp; Language</div>
            </div>
            <button wire:click="exportUsers" class="btn btn-primary" style="font-size:13px;">⬇ Download users template</button>
        </div>

        <!-- Import -->
        <div class="card">
            <div class="card-title">⬇ Import Users</div>
            <div style="font-size:13px;color:#555;margin-bottom:10px;">Upload a filled file to bulk-create or update users. If the email already exists, that user's record will be updated.</div>
            <div class="ibox" style="margin-bottom:10px;">
                <span>ℹ</span>
                <span>Email is the unique identifier. Existing email = update record. New email = create account + send welcome email.</span>
            </div>
            
            <div style="border:2px dashed #aaa;padding:22px;text-align:center;background:#faf8f2;margin-bottom:10px;color:#888;font-size:13px;">
                📂 Drag &amp; drop file here, or &nbsp;
                <label style="text-decoration:underline;cursor:pointer;color:#555;">
                    browse file
                    <input type="file" wire:model="usersFile" style="display:none;">
                </label>
            </div>
            <div wire:loading wire:target="usersFile" style="font-size:12px;color:#080;margin-bottom:10px;">Uploading and parsing...</div>

            @if(count($usersPreview) > 0)
            <div style="font-size:12px;font-weight:700;margin-bottom:5px;color:#555;">Preview:</div>
            <table style="font-size:11px;">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Phone</th><th>Language</th><th>Result</th></tr></thead>
                <tbody>
                    @foreach($usersPreview as $row)
                    <tr>
                        <td>{{ $row['name'] }}</td>
                        <td>{{ $row['email'] }}</td>
                        <td>{{ $row['role'] }}</td>
                        <td>{{ $row['phone'] }}</td>
                        <td>{{ $row['language'] }}</td>
                        <td><span style="color:{{ $row['status_color'] }};font-size:11px;">{{ $row['status'] }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;">
                <div style="font-size:12px;color:#888;">Rows parsed successfully.</div>
                <div style="display:flex;gap:8px;">
                    <button wire:click="$set('usersPreview', [])" class="btn">Cancel</button>
                    <button wire:click="importUsers" class="btn btn-primary">Import valid rows</button>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- ══ TAB 2: USER–COMPANY MAPPING ══ -->
    @if($tab === 'mapping')
    <div>
        <!-- Export mapping -->
        <div class="card" style="margin-bottom:12px;">
            <div class="card-title">⬆ Export User–Company Mapping</div>
            <div style="font-size:13px;color:#555;margin-bottom:10px;">Download the full mapping of all users to all their assigned companies.</div>
            <div style="background:#f0ede4;border:1.5px solid #ccc;padding:8px 12px;font-size:12px;margin-bottom:10px;">
                <div style="font-weight:700;margin-bottom:4px;">File columns (in order):</div>
                <div style="font-family:monospace;color:#333;">User Email &nbsp;|&nbsp; Company Account ID &nbsp;|&nbsp; Company Name &nbsp;|&nbsp; Access (Add / Remove)</div>
            </div>
            <button wire:click="exportMapping" class="btn btn-primary" style="font-size:13px;">⬇ Download mapping template</button>
        </div>

        <!-- Import mapping -->
        <div class="card">
            <div class="card-title">⬇ Import User–Company Mapping</div>
            <div style="font-size:13px;color:#555;margin-bottom:10px;">Upload a mapping file to bulk-assign companies to users across the whole firm.</div>
            <div class="ibox" style="margin-bottom:10px;">
                <span>ℹ</span>
                <span>Both User Email and Company Account ID must exist. Access must be "Add" or "Remove".</span>
            </div>
            <div style="border:2px dashed #aaa;padding:22px;text-align:center;background:#faf8f2;margin-bottom:10px;color:#888;font-size:13px;">
                📂 Drag &amp; drop file here, or &nbsp;
                <label style="text-decoration:underline;cursor:pointer;color:#555;">
                    browse file
                    <input type="file" wire:model="mappingFile" style="display:none;">
                </label>
            </div>
            <div wire:loading wire:target="mappingFile" style="font-size:12px;color:#080;margin-bottom:10px;">Uploading and parsing...</div>

            @if(count($mappingPreview) > 0)
            <div style="font-size:12px;font-weight:700;margin-bottom:5px;color:#555;">Preview:</div>
            <table style="font-size:11px;">
                <thead><tr><th>User ID / Email</th><th>Company Account ID</th><th>Access</th><th>Result</th></tr></thead>
                <tbody>
                    @foreach($mappingPreview as $row)
                    <tr>
                        <td>{{ $row['email'] }}</td>
                        <td>{{ $row['account_id'] }}</td>
                        <td>
                            @if($row['access'] === 'Add')
                            <span style="background:#e8f5e9;border:1px solid #4caf50;padding:1px 6px;font-size:10px;border-radius:2px;color:#080">Add</span>
                            @else
                            <span style="background:#fdecea;border:1px solid #e53935;padding:1px 6px;font-size:10px;border-radius:2px;color:#b00;">Remove</span>
                            @endif
                        </td>
                        <td><span style="color:{{ $row['status_color'] }};font-size:11px;">{{ $row['status'] }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;">
                <div style="font-size:12px;color:#888;">Rows parsed successfully.</div>
                <div style="display:flex;gap:8px;">
                    <button wire:click="$set('mappingPreview', [])" class="btn">Cancel</button>
                    <button wire:click="importMapping" class="btn btn-primary">Import valid rows</button>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
