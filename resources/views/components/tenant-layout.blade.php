@props(['title' => 'Salon Management Workspace'])

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ auth()->user()?->salon_name ?? 'Salon Workspace' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --salon-peach: #ffc0af;
            --salon-coral: #e88d72;
            --salon-coral-hover: #d9785c;
            --salon-forest: #0d211a;
            --salon-forest-soft: #163329;
            --salon-ivory: #faf7f2;
            --salon-surface: #ffffff;
            --salon-plum: #704653;
            --salon-ink: #1f2421;
            --salon-muted: #5f6662;
            --salon-line: #eae2da;
        }

        [x-cloak] { display: none !important; }

        .salon-workspace {
            min-height: 100vh;
            background: var(--salon-ivory);
            color: var(--salon-ink);
            font-family: 'DM Sans', sans-serif;
        }

        .salon-workspace .salon-serif {
            font-family: 'DM Serif Display', Georgia, serif;
            font-weight: 400;
        }

        .salon-cta {
            background: var(--salon-coral);
            color: #1b1311;
            transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
        }
        .salon-cta:hover {
            background: var(--salon-peach);
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -8px rgba(232, 141, 114, .45);
        }

        .salon-card {
            border: 1px solid var(--salon-line);
            background: var(--salon-surface);
            transition: transform .28s cubic-bezier(.16, 1, .3, 1), box-shadow .28s cubic-bezier(.16, 1, .3, 1), border-color .2s ease;
        }
        .salon-card:hover {
            transform: translateY(-2px);
            border-color: rgba(232, 141, 114, .55);
            box-shadow: 0 18px 36px -16px rgba(13, 33, 26, .12);
        }

        @keyframes salonFadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes salonBarGrow {
            from { transform: scaleY(0); opacity: .4; }
            to { transform: scaleY(1); opacity: 1; }
        }
        .salon-enter { animation: salonFadeUp .55s cubic-bezier(.16, 1, .3, 1) both; }
        .salon-enter-delay-1 { animation-delay: .06s; }
        .salon-enter-delay-2 { animation-delay: .12s; }
        .salon-enter-delay-3 { animation-delay: .18s; }
        .salon-bar-grow {
            transform-origin: bottom;
            animation: salonBarGrow .65s cubic-bezier(.16, 1, .3, 1) both;
        }

        @media (prefers-reduced-motion: reduce) {
            .salon-cta, .salon-card { transition: none; }
            .salon-enter, .salon-enter-delay-1, .salon-enter-delay-2, .salon-enter-delay-3, .salon-bar-grow { animation: none; }
        }
    </style>
</head>
<body class="salon-workspace antialiased selection:bg-[#ffc0af] selection:text-[#0d211a]">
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
        <!-- Deep Forest Sidebar -->
        <aside class="hidden w-64 shrink-0 flex-col border-r border-white/10 bg-[#0d211a] px-4 py-5 text-[#faf7f2] md:fixed md:inset-y-0 md:flex">
            <a href="{{ route('tenant.dashboard') }}" class="mb-7 flex items-center gap-3 px-2 group">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#e88d72] text-lg font-bold text-[#1b1311] shadow-lg shadow-[#e88d72]/20 transition-transform duration-200 group-hover:scale-105">
                    {{ strtoupper(substr($salonTitle, 0, 1)) }}
                </span>
                <span class="min-w-0">
                    <span class="block truncate text-sm font-bold text-white">{{ $salonTitle }}</span>
                    <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.18em] text-[#ffc0af]/80">{{ $roleTitle }}</span>
                </span>
            </a>

            <nav aria-label="Salon workspace navigation" class="flex-1 space-y-5 overflow-y-auto">
                <div>
                    <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-[#faf7f2]/45">Overview</p>
                    <a href="{{ route('tenant.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.dashboard', 'admin.dashboard', 'staff.dashboard') ? 'bg-[#163329] text-white ring-1 ring-[#e88d72]/35 shadow-sm' : 'text-[#faf7f2]/70 hover:bg-[#163329]/70 hover:text-white' }}">
                        <svg class="h-4 w-4 {{ request()->routeIs('tenant.dashboard', 'admin.dashboard', 'staff.dashboard') ? 'text-[#e88d72]' : 'text-[#ffc0af]/80' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10.5 12 3l9 7.5M5.5 9v11h13V9M9 20v-6h6v6"/></svg>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div>
                    <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-[#faf7f2]/45">Daily operations</p>
                    <div class="space-y-1">
                        <a href="{{ route('tenant.online-bookings') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.online-bookings') ? 'bg-[#163329] text-white ring-1 ring-[#e88d72]/35 shadow-sm' : 'text-[#faf7f2]/70 hover:bg-[#163329]/70 hover:text-white' }}">
                            <svg class="h-4 w-4 {{ request()->routeIs('tenant.online-bookings') ? 'text-[#e88d72]' : 'text-[#ffc0af]/80' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z"/></svg>
                            <span>Online Bookings</span>
                        </a>
                        <a href="{{ route('tenant.queue') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.queue', 'admin.queue') ? 'bg-[#163329] text-white ring-1 ring-[#e88d72]/35 shadow-sm' : 'text-[#faf7f2]/70 hover:bg-[#163329]/70 hover:text-white' }}">
                            <svg class="h-4 w-4 {{ request()->routeIs('tenant.queue', 'admin.queue') ? 'text-[#e88d72]' : 'text-[#ffc0af]/80' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 7v5l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            <span>Appointment Queue</span>
                        </a>
                        <a href="{{ route('tenant.pos') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.pos', 'admin.pos') ? 'bg-[#163329] text-white ring-1 ring-[#e88d72]/35 shadow-sm' : 'text-[#faf7f2]/70 hover:bg-[#163329]/70 hover:text-white' }}">
                            <svg class="h-4 w-4 {{ request()->routeIs('tenant.pos', 'admin.pos') ? 'text-[#e88d72]' : 'text-[#ffc0af]/80' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3h12a2 2 0 0 1 2 2v14H4V5a2 2 0 0 1 2-2Zm2 4h8M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01"/></svg>
                            <span>Point of Sale (POS)</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-[#faf7f2]/45">Management</p>
                    <div class="space-y-1">
                        <a href="{{ route('tenant.services') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.services', 'admin.services') ? 'bg-[#163329] text-white ring-1 ring-[#e88d72]/35 shadow-sm' : 'text-[#faf7f2]/70 hover:bg-[#163329]/70 hover:text-white' }}">
                            <svg class="h-4 w-4 {{ request()->routeIs('tenant.services', 'admin.services') ? 'text-[#e88d72]' : 'text-[#ffc0af]/80' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M7 4v6m10-6v6M5 13h14v7H5z"/></svg>
                            <span>Service Menu</span>
                        </a>
                        @if ($isOwner)
                            <a href="{{ route('tenant.staff') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.staff', 'admin.staff') ? 'bg-[#163329] text-white ring-1 ring-[#e88d72]/35 shadow-sm' : 'text-[#faf7f2]/70 hover:bg-[#163329]/70 hover:text-white' }}">
                                <svg class="h-4 w-4 {{ request()->routeIs('tenant.staff', 'admin.staff') ? 'text-[#e88d72]' : 'text-[#ffc0af]/80' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-3v6m3-3h-6"/></svg>
                                <span>Staff Profiles</span>
                            </a>
                        @endif
                        <a href="{{ route('tenant.reports') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.reports', 'admin.reports') ? 'bg-[#163329] text-white ring-1 ring-[#e88d72]/35 shadow-sm' : 'text-[#faf7f2]/70 hover:bg-[#163329]/70 hover:text-white' }}">
                            <svg class="h-4 w-4 {{ request()->routeIs('tenant.reports', 'admin.reports') ? 'text-[#e88d72]' : 'text-[#ffc0af]/80' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15V9m4 6V5m4 10v-4m4 4V7"/></svg>
                            <span>Sales Reports</span>
                        </a>
                        @if ($isOwner)
                            <a href="{{ route('tenant.settings') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.settings') ? 'bg-[#163329] text-white ring-1 ring-[#e88d72]/35 shadow-sm' : 'text-[#faf7f2]/70 hover:bg-[#163329]/70 hover:text-white' }}">
                                <svg class="h-4 w-4 {{ request()->routeIs('tenant.settings') ? 'text-[#e88d72]' : 'text-[#ffc0af]/80' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm0-5v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.06 16.94l-1.42 1.42m12.72 0-1.42-1.42M7.06 7.06 5.64 5.64"/></svg>
                                <span>Workspace Settings</span>
                            </a>
                        @endif
                    </div>
                </div>
            </nav>

            <div class="mt-5 border-t border-white/10 pt-4">
                <div class="mb-3 flex items-center gap-3 px-2">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#163329] text-xs font-bold text-[#ffc0af] ring-1 ring-white/10">{{ $initials }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-xs font-semibold text-white">{{ $user?->name }}</span>
                        <span class="block text-[10px] text-[#faf7f2]/55">{{ $roleTitle }}</span>
                    </span>
                    <span class="h-2 w-2 rounded-full bg-emerald-400" aria-label="Signed in"></span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm text-[#faf7f2]/70 transition hover:bg-white/10 hover:text-[#ffc0af]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Ivory Canvas -->
        <main class="min-w-0 flex-1 md:ml-64">
            <header class="sticky top-0 z-30 border-b border-[#eae2da] bg-white/90 px-5 py-4 backdrop-blur-md sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="hidden h-8 w-1 rounded-full bg-[#e88d72] sm:block"></span>
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#5f6662]">{{ now()->format('l, F j, Y') }}</p>
                            <h1 class="salon-serif mt-0.5 text-xl tracking-tight text-[#1f2421]">{{ $title }}</h1>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden text-xs font-medium text-[#5f6662] sm:inline">{{ $salonTitle }}</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full border border-[#eae2da] bg-[#faf7f2] text-xs font-bold text-[#0d211a]">{{ $initials }}</span>
                    </div>
                </div>

                <nav aria-label="Mobile tenant navigation" class="mt-4 flex gap-1.5 overflow-x-auto border-t border-[#eae2da] pt-3 md:hidden">
                    <a href="{{ route('tenant.dashboard') }}" class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ request()->routeIs('tenant.dashboard', 'admin.dashboard', 'staff.dashboard') ? 'bg-[#0d211a] text-white' : 'bg-[#faf7f2] text-[#5f6662] hover:text-[#1f2421]' }}">Dashboard</a>
                    <a href="{{ route('tenant.online-bookings') }}" class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ request()->routeIs('tenant.online-bookings') ? 'bg-[#0d211a] text-white' : 'bg-[#faf7f2] text-[#5f6662] hover:text-[#1f2421]' }}">Bookings</a>
                    <a href="{{ route('tenant.queue') }}" class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ request()->routeIs('tenant.queue', 'admin.queue') ? 'bg-[#0d211a] text-white' : 'bg-[#faf7f2] text-[#5f6662] hover:text-[#1f2421]' }}">Queue</a>
                    <a href="{{ route('tenant.pos') }}" class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ request()->routeIs('tenant.pos', 'admin.pos') ? 'bg-[#0d211a] text-white' : 'bg-[#faf7f2] text-[#5f6662] hover:text-[#1f2421]' }}">POS</a>
                    <a href="{{ route('tenant.services') }}" class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ request()->routeIs('tenant.services', 'admin.services') ? 'bg-[#0d211a] text-white' : 'bg-[#faf7f2] text-[#5f6662] hover:text-[#1f2421]' }}">Services</a>
                    @if ($isOwner)
                        <a href="{{ route('tenant.staff') }}" class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ request()->routeIs('tenant.staff', 'admin.staff') ? 'bg-[#0d211a] text-white' : 'bg-[#faf7f2] text-[#5f6662] hover:text-[#1f2421]' }}">Staff</a>
                    @endif
                    <a href="{{ route('tenant.reports') }}" class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ request()->routeIs('tenant.reports', 'admin.reports') ? 'bg-[#0d211a] text-white' : 'bg-[#faf7f2] text-[#5f6662] hover:text-[#1f2421]' }}">Reports</a>
                    @if ($isOwner)
                        <a href="{{ route('tenant.settings') }}" class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ request()->routeIs('tenant.settings') ? 'bg-[#0d211a] text-white' : 'bg-[#faf7f2] text-[#5f6662] hover:text-[#1f2421]' }}">Settings</a>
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
