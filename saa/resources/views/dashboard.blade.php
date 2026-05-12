<x-layouts.app>
    @section('page-title', 'Dashboard')

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">

        @php
            $user      = auth()->user();
            $companies = $user->isAdmin() ? \App\Models\Company::all() : $user->companies;
        @endphp

        <div class="relative overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 p-6">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold uppercase tracking-widest text-slate-500">Companies</span>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-500/15">
                    <svg class="h-4 w-4 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-white">{{ $companies->count() }}</p>
            <p class="mt-1 text-sm text-slate-500">Active clients</p>
            <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-full bg-indigo-500/5"></div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 p-6">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold uppercase tracking-widest text-slate-500">Exact Connected</span>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500/15">
                    <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-white">
                {{ $user->hasExactToken() && !$user->exactTokenExpired() ? 'Yes' : 'No' }}
            </p>
            <p class="mt-1 text-sm text-slate-500">Exact Online status</p>
        </div>

        @if($user->isAdmin())
        <div class="relative overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 p-6">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold uppercase tracking-widest text-slate-500">Total Users</span>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-violet-500/15">
                    <svg class="h-4 w-4 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-white">{{ \App\Models\User::where('is_active', true)->count() }}</p>
            <p class="mt-1 text-sm text-slate-500">Active accounts</p>
        </div>
        @endif

        <div class="relative overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 p-6">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold uppercase tracking-widest text-slate-500">Role</span>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500/15">
                    <svg class="h-4 w-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xl font-bold text-white capitalize">{{ str_replace('_', ' ', $user->role) }}</p>
            <p class="mt-1 text-sm text-slate-500">{{ $user->name }}</p>
        </div>
    </div>

    {{-- Recent Companies --}}
    <div class="rounded-2xl bg-slate-900 border border-slate-800">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
            <h2 class="text-sm font-semibold text-white">Your Companies</h2>
            <a href="{{ route('companies.index') }}"
               class="text-xs font-medium text-indigo-400 hover:text-indigo-300 transition-colors">
                View all →
            </a>
        </div>
        <div class="divide-y divide-slate-800">
            @forelse($companies->take(5) as $company)
            <div class="flex items-center justify-between px-6 py-4 hover:bg-slate-800/40 transition-colors">
                <div class="flex items-center gap-4">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500/20 to-violet-500/20 text-indigo-400 font-bold text-sm">
                        {{ strtoupper(substr($company->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-white">{{ $company->name }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $company->accounting_standard }} •
                            Division: {{ $company->division_id ?? '—' }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium
                        {{ $company->db_provisioned ? 'bg-emerald-500/10 text-emerald-400' : 'bg-amber-500/10 text-amber-400' }}">
                        {{ $company->db_provisioned ? 'Ready' : 'Provisioning' }}
                    </span>
                    <a href="{{ route('companies.edit', $company) }}"
                       class="text-xs text-slate-500 hover:text-indigo-400 transition-colors">
                        Manage →
                    </a>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center">
                <p class="text-sm text-slate-500">No companies yet.</p>
                <a href="{{ route('accounting-integration.connect') }}"
                   class="mt-3 inline-flex items-center gap-2 text-sm font-medium text-indigo-400 hover:text-indigo-300">
                    Connect Exact to import companies →
                </a>
            </div>
            @endforelse
        </div>
    </div>
</x-layouts.app>
