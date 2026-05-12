<div class="flex items-center justify-between px-5 py-2.5 pl-10 hover:bg-slate-800/20 transition-colors
            {{ $account['flagged'] ? 'bg-amber-500/5 border-l-2 border-amber-500/40' : '' }}">
    <div class="flex items-center gap-3 min-w-0">
        @if($account['flagged'])
            <svg class="h-3.5 w-3.5 text-amber-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
        @endif
        <span class="text-xs font-mono text-slate-500">{{ $account['code'] }}</span>
        <span class="text-xs text-slate-300 truncate">{{ $account['name'] }}</span>
    </div>
    <div class="flex items-center gap-6 text-xs font-mono flex-shrink-0 ml-4">
        <span class="text-red-400 w-24 text-right">{{ number_format($account['total_debit'], 2, ',', '.') }}</span>
        <span class="text-emerald-400 w-24 text-right">{{ number_format($account['total_credit'], 2, ',', '.') }}</span>
        <span class="font-semibold w-28 text-right {{ $account['net_balance'] >= 0 ? 'text-white' : 'text-red-300' }}">
            {{ number_format($account['net_balance'], 2, ',', '.') }}
        </span>
        @if($account['flagged'] && $account['flag'])
            <span class="text-amber-400 w-28 text-right">
                Δ {{ number_format($account['flag']->variance ?? 0, 2, ',', '.') }}
            </span>
        @endif
    </div>
</div>
