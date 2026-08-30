@props(['title' => 'Platform overview'])

<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} · Salonify Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { font-family: 'Inter', system-ui, sans-serif; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,.08); border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,.14); }
    </style>
</head>
<body class="h-full bg-slate-950 text-slate-100 antialiased">

    <div class="flex h-full">

        {{-- ── SIDEBAR (fixed, desktop only) ────────────────────────── --}}
        <aside class="hidden md:flex w-[220px] lg:w-[240px] shrink-0 flex-col
                       fixed inset-y-0 left-0 z-30
                       bg-slate-900 border-r border-slate-800">

            {{-- Brand --}}
            <div class="px-6 pt-7 pb-6 border-b border-slate-800">
                <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-cyan-400/80">Platform control</p>
                <h1 class="mt-2 text-[15px] font-bold tracking-tight text-white">Salonify</h1>
                <p class="mt-0.5 text-[11px] font-medium tracking-wide text-slate-500">Super Administrator</p>
            </div>

            {{-- Navigation --}}
            <nav aria-label="Super admin navigation" class="flex-1 px-3 py-5 space-y-0.5 overflow-y-auto">
                @php
                    $navItems = [
                        [
                            'route' => 'super-admin.dashboard',
                            'label' => 'Overview',
                            'path'  => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                        ],
                        [
                            'route' => 'super-admin.approvals',
                            'label' => 'Salon approvals',
                            'path'  => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                        ],
                        [
                            'route' => 'super-admin.analytics',
                            'label' => 'Platform analytics',
                            'path'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                        ],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium transition-colors duration-150
                              {{ $active ? 'bg-cyan-500/10 text-cyan-300' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                        {{-- Active left-edge accent --}}
                        @if ($active)
                            <span class="absolute left-0 inset-y-1.5 w-0.5 rounded-r-full bg-cyan-400"></span>
                        @endif
                        <svg class="h-4 w-4 shrink-0 {{ $active ? 'text-cyan-400' : 'text-slate-500 group-hover:text-slate-300' }} transition-colors"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['path'] }}"/>
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- User footer --}}
            <div class="px-3 py-4 border-t border-slate-800">
                <p class="px-3 mb-2 text-[11px] text-slate-500 truncate">{{ auth()->user()?->email }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="group flex w-full items-center gap-2.5 rounded-lg px-3 py-2.5
                                   text-[13px] font-medium text-slate-400
                                   hover:bg-red-500/10 hover:text-red-400 transition-colors duration-150">
                        <svg class="h-4 w-4 shrink-0 text-slate-500 group-hover:text-red-400 transition-colors"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        {{-- ── MAIN CONTENT AREA ─────────────────────────────────────── --}}
        <div class="flex flex-col flex-1 min-w-0 md:ml-[220px] lg:ml-[240px]">

            {{-- Mobile top bar --}}
            <nav aria-label="Mobile navigation"
                 class="md:hidden flex items-center justify-between gap-4
                         px-5 py-4 border-b border-slate-800 bg-slate-900">
                <span class="text-sm font-bold tracking-tight text-white">Salonify</span>
                <div class="flex items-center gap-4 text-[12px] font-medium">
                    <a href="{{ route('super-admin.dashboard') }}"  class="{{ request()->routeIs('super-admin.dashboard')  ? 'text-cyan-300' : 'text-slate-400' }}">Overview</a>
                    <a href="{{ route('super-admin.approvals') }}"  class="{{ request()->routeIs('super-admin.approvals')  ? 'text-cyan-300' : 'text-slate-400' }}">Approvals</a>
                    <a href="{{ route('super-admin.analytics') }}"  class="{{ request()->routeIs('super-admin.analytics')  ? 'text-cyan-300' : 'text-slate-400' }}">Analytics</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="text-red-400">Sign out</button>
                    </form>
                </div>
            </nav>

            {{-- Page top-bar header --}}
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3
                           px-6 lg:px-8 py-6 border-b border-slate-800 bg-slate-900/60 backdrop-blur-sm">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[.22em] text-cyan-400/80">Super Admin</p>
                    <h2 class="mt-1.5 text-xl font-semibold tracking-tight text-white">{{ $title }}</h2>
                </div>
                {{-- Live status pill --}}
                <div class="flex items-center gap-2 self-start sm:self-center
                            rounded-full border border-slate-700 bg-slate-800/60 px-3.5 py-1.5">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-60"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                    </span>
                    <span class="text-[11px] font-medium text-slate-400">Platform online</span>
                </div>
            </header>

            {{-- Slot --}}
            <main class="flex-1 px-6 lg:px-8 py-8 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

</body>
</html>