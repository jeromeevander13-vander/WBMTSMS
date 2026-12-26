@props(['title' => 'Salon Management Workspace'])

<!DOCTYPE html>
<html lang="en" class="scroll-smooth bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ auth()->user()?->salon_name ?? 'Salon Workspace' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-[#0b0e13] text-slate-100 antialiased">
    @php
        $user = auth()->user();
        $isOwner = $user?->role === 'salon_owner';
        $salonTitle = $user?->salon_name ?? $user?->owner?->salon_name ?? 'Salonify';
        $roleTitle = $isOwner ? 'Salon Owner' : 'Salon Team';
        $initials = collect(explode(' ', trim($user?->name ?? 'S')))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div class="min-h-screen md:flex">
        <aside class="hidden w-64 shrink-0 flex-col border-r border-white/[0.07] bg-[#10141b] px-4 py-5 md:fixed md:inset-y-0 md:flex">
            <a href="{{ route('tenant.dashboard') }}" class="mb-7 flex items-center gap-3 px-2">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400 to-indigo-500 text-lg font-black text-slate-950 shadow-lg shadow-cyan-500/10">S</span>
                <span class="min-w-0">
                    <span class="block truncate text-sm font-bold text-white">{{ $salonTitle }}</span>
                    <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500">{{ $roleTitle }} workspace</span>
                </span>
            </a>

            <nav aria-label="Salon workspace navigation" class="flex-1 space-y-5 overflow-y-auto">
                <div>
                    <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Overview</p>
                    <a href="{{ route('tenant.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('tenant.dashboard', 'admin.dashboard', 'staff.dashboard') ? 'bg-slate-800 text-white ring-1 ring-white/10' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10.5 12 3l9 7.5M5.5 9v11h13V9M9 20v-6h6v6"/></svg>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div>
                    <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Daily operations</p>
                    <div class="space-y-1">
                        <a href="{{ route('tenant.online-bookings') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('tenant.online-bookings') ? 'bg-slate-800 text-white ring-1 ring-white/10' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 text-sky-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z"/></svg>
                            <span>Online Bookings</span>
                        </a>
                        <a href="{{ route('tenant.queue') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('tenant.queue', 'admin.queue') ? 'bg-slate-800 text-white ring-1 ring-white/10' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 7v5l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            <span>Appointment Queue</span>
                        </a>
                        <a href="{{ route('tenant.pos') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('tenant.pos', 'admin.pos') ? 'bg-slate-800 text-white ring-1 ring-white/10' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 text-violet-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3h12a2 2 0 0 1 2 2v14H4V5a2 2 0 0 1 2-2Zm2 4h8M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01"/></svg>
                            <span>Point of Sale (POS)</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Management</p>
                    <div class="space-y-1">
                        <a href="{{ route('tenant.services') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('tenant.services', 'admin.services') ? 'bg-slate-800 text-white ring-1 ring-white/10' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M7 4v6m10-6v6M5 13h14v7H5z"/></svg>
                            <span>Service Menu</span>
                        </a>
                        @if ($isOwner)
                            <a href="{{ route('tenant.staff') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('tenant.staff', 'admin.staff') ? 'bg-slate-800 text-white ring-1 ring-white/10' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                                <svg class="h-4 w-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-3v6m3-3h-6"/></svg>
                                <span>Staff Profiles</span>
                            </a>
                        @endif
                        <a href="{{ route('tenant.reports') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('tenant.reports', 'admin.reports') ? 'bg-slate-800 text-white ring-1 ring-white/10' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15V9m4 6V5m4 10v-4m4 4V7"/></svg>
                            <span>Sales Reports</span>
                        </a>
                        @if ($isOwner)
                            <a href="{{ route('tenant.settings') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('tenant.settings') ? 'bg-slate-800 text-white ring-1 ring-white/10' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                                <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm0-5v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.06 16.94l-1.42 1.42m12.72 0-1.42-1.42M7.06 7.06 5.64 5.64"/></svg>
                                <span>Workspace Settings</span>
                            </a>
                        @endif
                    </div>
                </div>
            </nav>

            <div class="mt-5 border-t border-white/[0.08] pt-4">
                <div class="mb-3 flex items-center gap-3 px-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-700 text-xs font-bold text-white">{{ $initials }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-xs font-semibold text-slate-200">{{ $user?->name }}</span>
                        <span class="block text-[10px] text-slate-500">{{ $roleTitle }}</span>
                    </span>
                    <span class="h-2 w-2 rounded-full bg-emerald-400" aria-label="Signed in"></span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm text-slate-400 transition hover:bg-rose-500/10 hover:text-rose-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        <main class="min-w-0 flex-1 md:ml-64">
            <header class="border-b border-white/[0.07] bg-[#0d1117] px-5 py-4 sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="hidden h-8 w-1 rounded-full bg-cyan-400 sm:block"></span>
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500">{{ now()->format('l, F j, Y') }}</p>
                            <h1 class="mt-0.5 text-base font-semibold text-white">{{ $title }}</h1>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden text-xs text-slate-400 sm:inline">{{ $salonTitle }}</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full border border-white/10 bg-slate-800 text-xs font-bold text-slate-200">{{ $initials }}</span>
                    </div>
                </div>

                <nav aria-label="Mobile tenant navigation" class="mt-4 flex gap-1 overflow-x-auto border-t border-white/[0.07] pt-3 md:hidden">
                    <a href="{{ route('tenant.dashboard') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('tenant.dashboard', 'admin.dashboard', 'staff.dashboard') ? 'bg-cyan-400/10 text-cyan-200' : 'text-slate-400 hover:bg-slate-800' }}">Dashboard</a>
                    <a href="{{ route('tenant.online-bookings') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('tenant.online-bookings') ? 'bg-cyan-400/10 text-cyan-200' : 'text-slate-400 hover:bg-slate-800' }}">Bookings</a>
                    <a href="{{ route('tenant.queue') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('tenant.queue', 'admin.queue') ? 'bg-cyan-400/10 text-cyan-200' : 'text-slate-400 hover:bg-slate-800' }}">Queue</a>
                    <a href="{{ route('tenant.pos') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('tenant.pos', 'admin.pos') ? 'bg-cyan-400/10 text-cyan-200' : 'text-slate-400 hover:bg-slate-800' }}">POS</a>
                    <a href="{{ route('tenant.services') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('tenant.services', 'admin.services') ? 'bg-cyan-400/10 text-cyan-200' : 'text-slate-400 hover:bg-slate-800' }}">Services</a>
                    @if ($isOwner)
                        <a href="{{ route('tenant.staff') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('tenant.staff', 'admin.staff') ? 'bg-cyan-400/10 text-cyan-200' : 'text-slate-400 hover:bg-slate-800' }}">Staff</a>
                    @endif
                    <a href="{{ route('tenant.reports') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('tenant.reports', 'admin.reports') ? 'bg-cyan-400/10 text-cyan-200' : 'text-slate-400 hover:bg-slate-800' }}">Reports</a>
                    @if ($isOwner)
                        <a href="{{ route('tenant.settings') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('tenant.settings') ? 'bg-cyan-400/10 text-cyan-200' : 'text-slate-400 hover:bg-slate-800' }}">Settings</a>
                    @endif
                </nav>
            </header>

            <div class="p-5 sm:p-7 lg:p-8">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
