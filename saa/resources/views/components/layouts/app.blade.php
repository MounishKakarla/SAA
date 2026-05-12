<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SAA Platform' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="antialiased">

    @auth
    <div class="app">
        <!-- Sidebar (Dark Mode) -->
        <div class="sidebar flex flex-col pt-6">
            <div class="px-6 mb-8">
                <div class="text-indigo-400 font-bold text-xl tracking-tight">SAA Platform</div>
            </div>
            
            <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') || request()->routeIs('companies.reports*') ? 'active' : '' }}">
                <span>📊</span> Reports
            </a>
            
            <a href="{{ route('companies.index') }}" class="nav-item {{ request()->routeIs('companies.index') || request()->routeIs('companies.edit') || request()->routeIs('companies.transactions') ? 'active' : '' }}">
                <span>🏢</span> Companies
            </a>
            
            <a href="{{ route('accounting-integration.connect') }}" class="nav-item {{ request()->routeIs('accounting-integration.*') ? 'active' : '' }}">
                <span>🔗</span> Integration
            </a>
            
            @can('manage-users')
            <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span>👤</span> Users
            </a>
            @endcan
            
            <div class="mt-auto mb-6">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-item opacity-60">
                    <span>⏻</span> Logout
                </a>
            </div>
        </div>
        
        <!-- Main Content Wrapper -->
        <div class="content {{ request()->routeIs('reports.*') || request()->routeIs('companies.reports*') ? 'theme-wireframe' : '' }}">
            {{ $slot }}
        </div>
    </div>
    @else
        <div class="min-h-screen bg-slate-950 flex items-center justify-center">
            {{ $slot }}
        </div>
    @endauth

    <!-- Flash Notifications -->
    <div x-data="{ toasts: [] }" 
         @notify.window="
            let evt = $event.detail[0] || $event.detail;
            toasts.push({ id: Date.now(), type: evt.type, message: evt.message });
            setTimeout(() => toasts.shift(), 3000);
         "
         style="position:fixed; bottom:20px; right:20px; z-index:9999; display:flex; flex-direction:column; gap:8px;">
        <template x-for="toast in toasts" :key="toast.id">
            <div class="flash-notify" :class="toast.type === 'error' ? 'border-red-500 text-red-600' : 'border-green-500 text-green-600'" x-text="toast.message">
            </div>
        </template>
    </div>

    @livewireScripts
</body>
</html>
