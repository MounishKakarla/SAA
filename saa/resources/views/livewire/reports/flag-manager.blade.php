<x-slot:title>Flag Manager</x-slot:title>

<div class="space-y-5">

    {{-- Back + stats --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('companies.reports.view', [$company, $reportId]) }}"
           class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-white transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Report
        </a>
        <div class="flex items-center gap-3 text-xs text-slate-400">
            <span>Total: <span class="text-white font-semibold">{{ $allCount }}</span></span>
            <span>Open: <span class="text-amber-400 font-semibold">{{ $openCount }}</span></span>
        </div>
    </div>

    {{-- Filter tabs --}}
    <div class="flex gap-2">
        @foreach(['' => 'All', 'open' => 'Open', 'resolved' => 'Resolved', 'dismissed' => 'Dismissed'] as $val => $label)
        <button wire:click="$set('statusFilter', '{{ $val }}')"
                class="rounded-lg px-3 py-1.5 text-xs font-medium transition-colors
                {{ $statusFilter === $val
                    ? 'bg-indigo-600 text-white'
                    : 'bg-slate-800 text-slate-400 hover:text-white border border-slate-700' }}">
            {{ $label }}
        </button>
        @endforeach
    </div>

    {{-- Flags --}}
    <div class="space-y-3">
        @forelse($flags as $flag)
        @php
            $statusConfig = [
                'open'      => ['bg-amber-500/10 text-amber-400 border-amber-500/20',  'bg-amber-400'],
                'resolved'  => ['bg-emerald-500/10 text-emerald-400 border-emerald-500/20', 'bg-emerald-400'],
                'dismissed' => ['bg-slate-500/10 text-slate-400 border-slate-500/20',  'bg-slate-400'],
            ];
            [$badgeCls, $dotCls] = $statusConfig[$flag->status] ?? $statusConfig['open'];
        @endphp
        <div class="rounded-2xl bg-slate-900 border border-slate-800 p-5">
            <div class="flex items-start justify-between gap-4">
                {{-- Left: GL info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-medium {{ $badgeCls }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $dotCls }}"></span>
                            {{ ucfirst($flag->status) }}
                        </span>
                        <span class="font-mono text-sm font-bold text-white">{{ $flag->gl_account_code }}</span>
                    </div>

                    <div class="grid grid-cols-3 gap-4 text-xs">
                        <div class="rounded-lg bg-slate-800/50 px-3 py-2">
                            <p class="text-slate-500 mb-0.5">Period A — Y{{ $flag->period_a_year }} P{{ $flag->period_a }}</p>
                            <p class="font-mono font-semibold text-white">€ {{ number_format($flag->balance_a, 2, ',', '.') }}</p>
                        </div>
                        <div class="rounded-lg bg-slate-800/50 px-3 py-2">
                            <p class="text-slate-500 mb-0.5">Period B — Y{{ $flag->period_b_year }} P{{ $flag->period_b }}</p>
                            <p class="font-mono font-semibold text-white">€ {{ number_format($flag->balance_b, 2, ',', '.') }}</p>
                        </div>
                        <div class="rounded-lg bg-amber-500/10 border border-amber-500/20 px-3 py-2">
                            <p class="text-amber-400/70 mb-0.5">Variance</p>
                            <p class="font-mono font-bold text-amber-400">€ {{ number_format($flag->variance, 2, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Right: Action buttons --}}
                <div class="flex flex-col gap-2 flex-shrink-0">
                    @if($flag->status === 'open')
                        <button wire:click="resolveFlag({{ $flag->id }})"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border border-emerald-500/20 px-3 py-1.5 text-xs font-medium transition-all">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Resolve
                        </button>
                        <button wire:click="dismissFlag({{ $flag->id }})"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-slate-700/50 hover:bg-slate-700 text-slate-400 border border-slate-600 px-3 py-1.5 text-xs font-medium transition-all">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Dismiss
                        </button>
                    @else
                        <button wire:click="reopenFlag({{ $flag->id }})"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-500/10 hover:bg-indigo-500/20 text-indigo-400 border border-indigo-500/20 px-3 py-1.5 text-xs font-medium transition-all">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Reopen
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="rounded-2xl bg-slate-900 border border-slate-800 p-12 text-center">
            <p class="text-sm text-slate-500">No flags found for this filter.</p>
        </div>
        @endforelse
    </div>

</div>
