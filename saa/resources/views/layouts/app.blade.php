<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SAA — Smart Accounting Analysis Platform for Dutch accounting firms.">
    <title>{{ config('app.name', 'SAA') }} — @yield('title', 'Dashboard')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite / App CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="h-full bg-slate-950 font-inter text-slate-100 antialiased">

<div x-data="{ sidebarOpen: false }" class="flex h-full">

    {{-- ── Sidebar ──────────────────────────────────────────────────────── --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-slate-900 border-r border-slate-800 shadow-2xl
                  lg:static lg:translate-x-0 transition-transform duration-300
                  -translate-x-full" :class="{ 'translate-x-0': sidebarOpen }">

        {{-- Logo --}}
        <div class="flex h-16 items-center gap-3 px-6 border-b border-slate-800">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 shadow-lg">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-white tracking-wide">SAA Platform</p>
                <p class="text-xs text-slate-400">Smart Accounting Analysis</p>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1">
            <x-nav-item href="{{ route('dashboard') }}" icon="home" label="Dashboard"/>
            <x-nav-item href="{{ route('accounting-integration.connect') }}" icon="link" label="Accounting Integration"/>
            <x-nav-item href="{{ route('companies.index') }}" icon="building" label="Companies"/>
            @if(auth()->user()?->isAdmin())
                <x-nav-item href="{{ route('users.index') }}" icon="users" label="Users"/>
            @endif
        </nav>

        {{-- User Footer --}}
        <div class="border-t border-slate-800 p-4">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-500/20 text-indigo-400 font-semibold text-sm">
                    {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()?->name }}</p>
                    <p class="text-xs text-slate-400 capitalize">{{ str_replace('_', ' ', auth()->user()?->role ?? '') }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-400 hover:text-white transition-colors" title="Log out">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ── Main Content ──────────────────────────────────────────────────── --}}
    <div class="flex flex-1 flex-col min-w-0">

        {{-- Top bar --}}
        <header class="sticky top-0 z-40 flex h-16 items-center gap-4 border-b border-slate-800 bg-slate-950/80 backdrop-blur-sm px-6">
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-400 hover:text-white">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div class="flex-1">
                <h1 class="text-base font-semibold text-white">@yield('page-title', 'Dashboard')</h1>
            </div>
            {{-- Notification toast container --}}
            <div x-data="notifications()" class="relative">
                <template x-for="notif in stack" :key="notif.id">
                    <div x-show="notif.visible"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-4"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-end="opacity-0 translate-x-4"
                         class="fixed top-4 right-4 z-50 flex items-center gap-3 rounded-xl border px-4 py-3 shadow-2xl backdrop-blur-sm text-sm font-medium"
                         :class="{
                             'bg-emerald-950/90 border-emerald-700 text-emerald-300': notif.type === 'success',
                             'bg-red-950/90 border-red-700 text-red-300': notif.type === 'error',
                             'bg-blue-950/90 border-blue-700 text-blue-300': notif.type === 'info',
                             'bg-amber-950/90 border-amber-700 text-amber-300': notif.type === 'warning',
                         }"
                         x-text="notif.message">
                    </div>
                </template>
            </div>
        </header>

        {{-- Slot --}}
        <main class="flex-1 overflow-y-auto p-6">
            {{ $slot }}
        </main>
    </div>

</div>

@livewireScripts

<script>
function notifications() {
    return {
        stack: [],
        init() {
            window.addEventListener('notify', (e) => {
                const notif = { id: Date.now(), type: e.detail[0].type, message: e.detail[0].message, visible: true };
                this.stack.push(notif);
                setTimeout(() => { notif.visible = false; setTimeout(() => { this.stack = this.stack.filter(n => n.id !== notif.id); }, 300); }, 4000);
            });
        }
    }
}
</script>

</body>
</html>
