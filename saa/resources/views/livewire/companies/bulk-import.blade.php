<div>
    <div class="page-title" style="font-size:20px;">
        Import / Export — Companies 
        <a href="{{ route('companies.index') }}" style="font-size:13px;font-weight:400;margin-left:10px;color:#555;text-decoration:underline;">← Back to Companies</a>
    </div>

    <!-- Export section -->
    <div class="card" style="margin-bottom:12px;">
        <div class="card-title">⬆ Export</div>
        <div style="font-size:13px;color:#555;margin-bottom:10px;">Download all companies as an Excel/CSV file. Use this as a template for importing.</div>
        <div style="background:#f0ede4;border:1.5px solid #ccc;padding:8px 12px;font-size:12px;margin-bottom:10px;">
            <div style="font-weight:700;margin-bottom:4px;">File columns (in order):</div>
            <div style="font-family:monospace;color:#333;">Company ID &nbsp;|&nbsp; Account ID &nbsp;|&nbsp; Name &nbsp;|&nbsp; Business Type &nbsp;|&nbsp; Address &nbsp;|&nbsp; Contact Name &nbsp;|&nbsp; Phone &nbsp;|&nbsp; Status</div>
        </div>
        <button wire:click="exportCompanies" class="btn btn-primary" style="font-size:13px;">⬇ Download companies template</button>
    </div>

    <!-- Import section -->
    <div class="card">
        <div class="card-title">⬇ Import</div>
        <div style="font-size:13px;color:#555;margin-bottom:10px;">Upload a filled file. New companies will be added; existing Account IDs will be updated.</div>
        <div class="ibox" style="margin-bottom:10px;">
            <span>ℹ</span>
            <span>Download the export template first to ensure correct column format. Account ID is required for each row.</span>
        </div>
        
        <div style="border:2px dashed #aaa;padding:22px;text-align:center;background:#faf8f2;margin-bottom:10px;color:#888;font-size:13px;">
            📂 Drag &amp; drop file here, or &nbsp;
            <label style="text-decoration:underline;cursor:pointer;color:#555;">
                browse file
                <input type="file" wire:model="companiesFile" style="display:none;">
            </label>
        </div>
        <div wire:loading wire:target="companiesFile" style="font-size:12px;color:#080;margin-bottom:10px;">Uploading and parsing...</div>

        @if(count($preview) > 0)
        <div style="font-size:12px;font-weight:700;margin-bottom:5px;color:#555;">Preview:</div>
        <table style="font-size:12px;">
            <thead><tr><th>Account ID</th><th>Name</th><th>Business Type</th><th>Status</th><th>Result</th></tr></thead>
            <tbody>
                @foreach($preview as $row)
                <tr>
                    <td>{{ $row['account_id'] }}</td>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ $row['type'] }}</td>
                    <td>{{ $row['status'] }}</td>
                    <td><span style="color:{{ $row['color'] }};font-size:11px;">{{ $row['result'] }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:10px;">
            <button wire:click="$set('preview', [])" class="btn">Cancel</button>
            <button wire:click="importCompanies" class="btn btn-primary">Import valid rows</button>
        </div>
        @endif
    </div>
</div>
