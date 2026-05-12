<div>
    <div class="page-title">Generate Period Comparison Report</div>

    <div class="bcrumb">
        <a href="{{ route('reports.index') }}" style="color:#333;text-decoration:none;">① Select Company ✓</a> &nbsp;→&nbsp; <span class="cur">② Select Periods</span> &nbsp;→&nbsp; ③ Comparison View
    </div>

    <div class="card" style="margin-top:16px;">
        <div class="card-title">Report Settings</div>
        
        <form wire:submit="generateReport">
            <div class="frow">
                <div class="flabel">Name of Report</div>
                <input wire:model="reportName" class="finput">
            </div>

            <hr class="hr">
            
            <div style="font-weight:700;font-size:14px;margin-bottom:8px;">Select Data</div>
            <div style="font-size:12px;color:#666;margin-bottom:12px;">Select 2 to 4 reporting periods to compare. The first period selected is the base period.</div>
            
            <div style="background:#f7f5ef;border:1.5px solid #bbb;padding:12px;margin-bottom:12px;">
                @foreach($periods as $index => $period)
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
                    <span style="font-size:13px;font-weight:700;width:24px;">{{ chr(65 + $index) }}</span>
                    <select wire:model="periods.{{ $index }}.year" class="fselect" style="width:100px;">
                        <option value="2023">2023</option><option value="2024">2024</option><option value="2025">2025</option>
                    </select>
                    <select wire:model="periods.{{ $index }}.period" class="fselect" style="width:100px;">
                        <option value="1">P01</option><option value="2">P02</option><option value="3">P03</option><option value="4">P04</option><option value="5">P05</option>
                        <option value="6">P06</option><option value="7">P07</option><option value="8">P08</option><option value="9">P09</option><option value="10">P10</option>
                        <option value="11">P11</option><option value="12">P12</option>
                    </select>
                    @if(count($periods) > 2)
                        <button type="button" wire:click="removePeriod({{ $index }})" style="background:none;border:none;color:#b00;cursor:pointer;font-size:16px;">✕</button>
                    @endif
                </div>
                @endforeach
                
                @if(count($periods) < 4)
                <button type="button" wire:click="addPeriod" class="btn btn-sm" style="margin-left:36px;margin-top:4px;">+ Add Period</button>
                @endif
            </div>

            <hr class="hr">

            <div style="font-weight:700;font-size:14px;margin-bottom:8px;">Analysis Level</div>
            <div style="display:flex;gap:12px;margin-bottom:12px;">
                <label class="crow"><input type="radio" wire:model="analysisLevel" value="gl"> GL Account</label>
                <label class="crow"><input type="radio" wire:model="analysisLevel" value="rgs1"> RGS Level 1</label>
                <label class="crow"><input type="radio" wire:model="analysisLevel" value="rgs2"> RGS Level 2</label>
            </div>
            
            <hr class="hr">

            <div style="font-weight:700;font-size:14px;margin-bottom:8px;">Threshold</div>
            <div style="font-size:12px;color:#666;margin-bottom:12px;">Only variances exceeding this threshold will be flagged for investigation.</div>
            
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
                <input wire:model="thresholdAmount" class="finput" style="width:120px;" placeholder="e.g. 50">
                <select wire:model="thresholdLogic" class="fselect" style="width:180px;">
                    <option value="fixed">EUR Absolute Difference</option>
                    <option value="percentage">% Difference</option>
                </select>
            </div>

            <div style="display:flex;justify-content:flex-end;">
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <span wire:loading.remove>Generate Report</span>
                    <span wire:loading>Generating...</span>
                </button>
            </div>
        </form>
    </div>
</div>
