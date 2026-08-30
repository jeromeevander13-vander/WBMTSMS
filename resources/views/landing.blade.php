<x-layout landing>
    <style>
        :root { --ink: #0a0a0a; --glass: rgba(24, 24, 27, .58); --line: rgba(255, 255, 255, .10); --lime: #d9f99d; }
        .bento-page { background: radial-gradient(circle at 78% 16%, rgba(165,243,252,.08), transparent 24rem), var(--ink); color: #fafafa; min-height: 100vh; overflow-x: hidden; }
        .glass-tile { background: linear-gradient(135deg, rgba(255,255,255,.075), rgba(24,24,27,.42) 38%, rgba(24,24,27,.62)); border: 1px solid var(--line); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); box-shadow: inset 0 1px rgba(255,255,255,.09), 0 22px 60px rgba(0,0,0,.20); transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease; }
        .glass-tile:hover { transform: translateY(-4px) rotate(.15deg); border-color: rgba(217,249,157,.28); box-shadow: inset 0 1px rgba(255,255,255,.12), 0 28px 70px rgba(0,0,0,.35); }
        .clay-button { box-shadow: inset 3px 3px 0 rgba(255,255,255,.30), inset -4px -4px 0 rgba(101,130,52,.25), 0 12px 0 rgba(101,130,52,.32), 0 20px 36px rgba(0,0,0,.25); }
        .clay-button:active { transform: translateY(5px); box-shadow: inset 2px 2px 0 rgba(255,255,255,.25), inset -2px -2px 0 rgba(101,130,52,.2), 0 5px 0 rgba(101,130,52,.32); }
        .liquid-orb { width: 13rem; height: 13rem; border-radius: 42% 58% 61% 39% / 45% 42% 58% 55%; background: linear-gradient(135deg, rgba(165,243,252,.18), rgba(217,249,157,.06)); border: 1px solid rgba(165,243,252,.22); animation: drift 9s ease-in-out infinite; }
        .brutal-label { border: 1px solid #fef08a; color: #fef08a; box-shadow: 4px 4px 0 #fef08a; transform: rotate(-2deg); }
        .neo-inset { background: rgba(0,0,0,.24); box-shadow: inset 5px 5px 12px rgba(0,0,0,.34), inset -3px -3px 8px rgba(255,255,255,.035); }
        .glass-tile:nth-child(2) { transform: perspective(900px) rotateX(2deg) rotateY(-3deg); transform-origin: center; }
        .grid-lines { background-image: linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px); background-size: 48px 48px; mask-image: linear-gradient(to bottom, black, transparent 78%); }
        .reveal { animation: rise .7s cubic-bezier(.2,.75,.25,1) both; }
        .delay-1 { animation-delay: .08s; } .delay-2 { animation-delay: .16s; } .delay-3 { animation-delay: .24s; }
        .scroll-reveal { animation: none; transition: opacity .65s cubic-bezier(.2,.75,.25,1), transform .65s cubic-bezier(.2,.75,.25,1); }
        .scroll-reveal-ready { opacity: 0; transform: translateY(2rem); }
        .scroll-reveal-visible { opacity: 1; transform: translateY(0); }
        .scroll-reveal { transition: opacity .7s cubic-bezier(.2,.75,.25,1), transform .7s cubic-bezier(.2,.75,.25,1); }
        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes drift { 0%, 100% { transform: translate3d(0,0,0) rotate(0deg); } 50% { transform: translate3d(18px,10px,0) rotate(8deg); } }
        @media (prefers-reduced-motion: reduce) { .reveal, .liquid-orb { animation: none; } .scroll-reveal { transition: none; } .glass-tile { transition: none; } }

        /* ── Salon cards ───────────────────────────────────── */
        .salon-card { min-height: 9rem; }

        /* ── Pagination ─────────────────────────────────────── */
        .pagination-btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: .35rem .75rem; border-radius: .6rem;
            font-size: .7rem; font-weight: 500; letter-spacing: .04em;
            color: #a1a1aa; /* zinc-400 */
            transition: background .18s ease, color .18s ease;
        }
        .pagination-btn:hover { background: rgba(255,255,255,.07); color: #e4e4e7; }
        .pagination-page {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 2rem; height: 2rem; border-radius: .5rem;
            font-size: .72rem; font-weight: 500;
            color: #71717a; /* zinc-500 */
            transition: background .18s ease, color .18s ease;
        }
        .pagination-page:hover { background: rgba(255,255,255,.07); color: #e4e4e7; }
        .pagination-page--active {
            background: rgba(34,211,238,.1); /* cyan-400/10 */
            border: 1px solid rgba(34,211,238,.22);
            color: #67e8f9; /* cyan-300 */
            font-weight: 600;
        }
    </style>

    <main class="bento-page relative">
        <div class="grid-lines pointer-events-none absolute inset-0"></div>
        <div class="relative mx-auto max-w-7xl px-5 py-6 sm:px-8 lg:px-10">
            <header class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-[#0a0a0a]/90 px-4 py-3 backdrop-blur-xl sm:px-8 lg:px-10">
                <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-3">
                    <a href="{{ route('home') }}" class="text-xs font-semibold tracking-[.22em] text-white sm:text-sm">SALONIFY</a>

                    <button type="button"
                            id="mobile-menu-button"
                            class="inline-flex items-center justify-center rounded-lg border border-white/10 bg-white/5 p-2 text-zinc-200 transition hover:border-cyan-400/30 hover:text-white lg:hidden"
                            aria-controls="mobile-menu"
                            aria-expanded="false"
                            aria-label="Toggle navigation menu">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16"></path>
                        </svg>
                    </button>

                    <nav class="hidden items-center gap-4 text-[11px] text-zinc-400 lg:flex lg:gap-8 lg:text-xs">
                        <a href="#salons" class="transition hover:text-white">Salons</a>
                        <a href="#features" class="transition hover:text-white">Features</a>
                        <a href="{{ route('login') }}" class="text-zinc-100 transition hover:text-lime-200">Sign in <span aria-hidden="true">↗</span></a>
                        <a href="{{ route('signup') }}" class="rounded-md bg-lime-300 px-3.5 py-2 font-bold text-zinc-950 transition hover:bg-lime-200">Register</a>
                    </nav>
                </div>

                <div id="mobile-menu" class="hidden lg:hidden">
                    <nav class="mt-3 space-y-2 rounded-2xl border border-white/10 bg-zinc-950/95 p-3 text-sm shadow-2xl shadow-black/30">
                        <a href="#salons" class="block rounded-lg px-3 py-2.5 text-zinc-300 transition hover:bg-white/5 hover:text-white">Salons</a>
                        <a href="#features" class="block rounded-lg px-3 py-2.5 text-zinc-300 transition hover:bg-white/5 hover:text-white">Features</a>
                        <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2.5 text-zinc-100 transition hover:bg-white/5 hover:text-lime-200">Sign in <span aria-hidden="true">↗</span></a>
                        <a href="{{ route('signup') }}" class="mt-1 block rounded-lg bg-lime-300 px-3 py-2.5 text-center font-bold text-zinc-950 transition hover:bg-lime-200">Register</a>
                    </nav>
                </div>
            </header>

            <section class="grid gap-6 pb-16 pt-16 sm:pt-24 lg:grid-cols-[1.1fr_.9fr] lg:items-end lg:pb-24">
                <div class="reveal max-w-3xl">
                    <p class="mb-6 text-xs font-medium uppercase tracking-[.28em] text-lime-300">A calmer way to run the room</p>
                    <h1 class="max-w-4xl text-left text-5xl font-semibold leading-[.98] tracking-[-.04em] text-white sm:text-7xl lg:text-[88px]">The operating system for your salon.</h1>
                    <p class="mt-7 max-w-xl text-left text-base leading-7 text-zinc-400 sm:text-lg">Bookings, people, services, and the everyday rush in one quiet workspace built for owners, staff, and clients.</p>
                    <div class="mt-9 flex flex-wrap items-center gap-4">
                        <a href="{{ route('signup') }}" class="clay-button inline-flex items-center gap-3 rounded-lg bg-lime-300 px-5 py-3.5 text-sm font-bold text-zinc-950 transition hover:bg-lime-200">Open your workspace <span aria-hidden="true">→</span></a>
                        <a href="#workspace" class="text-sm text-zinc-400 transition hover:text-white">See how it works <span aria-hidden="true">↓</span></a>
                    </div>
                </div>
                <div class="reveal delay-1 relative border-l border-white/10 pl-5 lg:mb-2 lg:pl-8">
                    <div class="liquid-orb pointer-events-none absolute -right-4 -top-20 opacity-70"></div>
                    <p class="max-w-xs text-sm leading-6 text-zinc-500">Less tab switching. Fewer missed requests. A clear view of what needs attention next.</p>
                    <div class="mt-8 flex items-center gap-3 text-xs text-zinc-500"><span class="h-2 w-2 rounded-full bg-lime-300"></span> Free to start · Built for independent salons</div>
                </div>
            </section>

            <section id="features" class="grid auto-rows-[minmax(180px,auto)] grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <article class="glass-tile reveal delay-1 flex flex-col justify-between rounded-2xl p-6 sm:col-span-1 lg:col-span-1"><div class="flex items-start justify-between"><span class="text-2xl text-lime-200">01</span><span class="brutal-label px-2 py-1 text-[9px] font-bold tracking-wider">CORE</span></div><div><h2 class="mt-12 text-xl font-medium text-white">Smart appointment booking</h2><p class="mt-3 text-sm leading-6 text-zinc-500">Let clients request a time online while your team sees every detail.</p></div></article>

                <article id="workspace" class="glass-tile reveal delay-2 overflow-hidden rounded-2xl p-6 sm:col-span-2 lg:col-span-2 lg:row-span-2"><div class="flex items-center justify-between border-b border-white/10 pb-5"><div><p class="text-[10px] uppercase tracking-[.22em] text-zinc-500">Live workspace</p><h2 class="mt-2 text-xl font-medium text-white">Mantilla Salon</h2></div><span class="rounded-full border border-lime-300/20 bg-lime-300/10 px-3 py-1 text-[10px] text-lime-200">ALL SYSTEMS CLEAR</span></div><div class="mt-6 grid gap-3 sm:grid-cols-[.72fr_1.28fr]"><div class="rounded-xl border border-white/8 bg-black/25 p-4"><p class="text-[10px] uppercase tracking-wider text-zinc-600">Overview</p><div class="mt-5 space-y-4 text-sm"><div class="flex items-center justify-between"><span class="text-zinc-500">Appointments</span><strong class="text-white">12</strong></div><div class="flex items-center justify-between"><span class="text-zinc-500">Pending requests</span><strong class="text-lime-200">03</strong></div><div class="flex items-center justify-between"><span class="text-zinc-500">Team on shift</span><strong class="text-white">06</strong></div></div></div><div class="rounded-xl border border-white/8 bg-black/25 p-4"><div class="flex items-center justify-between text-[10px] uppercase tracking-wider text-zinc-600"><span>Upcoming</span><span>View all →</span></div><div class="mt-3 space-y-2"><div class="flex items-center justify-between rounded-lg bg-white/[.04] px-3 py-3"><div><p class="text-xs font-medium text-white">Mia Santos</p><p class="mt-1 text-[10px] text-zinc-500">Cut + styling</p></div><span class="text-[10px] text-lime-200">09:30</span></div><div class="flex items-center justify-between rounded-lg bg-white/[.04] px-3 py-3"><div><p class="text-xs font-medium text-white">Luca Reyes</p><p class="mt-1 text-[10px] text-zinc-500">Color refresh</p></div><span class="text-[10px] text-zinc-400">11:00</span></div><div class="flex items-center justify-between rounded-lg bg-white/[.04] px-3 py-3"><div><p class="text-xs font-medium text-white">Ana Cruz</p><p class="mt-1 text-[10px] text-zinc-500">Gel manicure</p></div><span class="text-[10px] text-zinc-400">13:15</span></div></div></div></div><div class="mt-4 flex items-center justify-between border-t border-white/10 pt-4"><span class="text-xs text-zinc-500">Revenue this week</span><span class="text-lg font-medium text-white">₱48,260 <span class="ml-2 text-xs text-lime-200">+18.4%</span></span></div></article>

                <article class="glass-tile reveal delay-3 rounded-2xl p-6 lg:col-span-1"><div class="flex items-start justify-between"><span class="text-2xl text-cyan-200">02</span><span class="text-xs text-zinc-600">STOCK</span></div><h2 class="mt-12 text-xl font-medium text-white">Inventory tracking</h2><p class="mt-3 text-sm leading-6 text-zinc-500">Know what is running low before it interrupts a service.</p><div class="mt-6 h-1.5 overflow-hidden rounded-full bg-white/10"><div class="h-full w-3/4 rounded-full bg-cyan-200"></div></div><p class="mt-2 text-xs text-zinc-500">24 products monitored</p></article>
                <article class="glass-tile reveal delay-2 rounded-2xl p-6 sm:col-span-1 lg:col-span-1"><div class="flex items-start justify-between"><span class="text-2xl text-orange-200">03</span><span class="text-xs text-zinc-600">PEOPLE</span></div><h2 class="mt-12 text-xl font-medium text-white">Client relationships</h2><p class="mt-3 text-sm leading-6 text-zinc-500">Keep notes, visits, and loyalty close to the service.</p><div class="mt-5 flex -space-x-2"><span class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-zinc-900 bg-orange-200 text-[9px] text-zinc-900">MS</span><span class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-zinc-900 bg-cyan-200 text-[9px] text-zinc-900">LR</span><span class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-zinc-900 bg-lime-200 text-[9px] text-zinc-900">+28</span></div></article>
                <article class="glass-tile reveal delay-3 flex flex-col justify-between rounded-2xl p-6 sm:col-span-2 lg:col-span-2"><div class="flex items-start justify-between"><span class="text-2xl text-white">04</span><span class="text-xs text-zinc-600">CHECKOUT</span></div><div class="mt-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-end"><div><h2 class="text-xl font-medium text-white">A faster front desk</h2><p class="mt-3 max-w-sm text-sm leading-6 text-zinc-500">Move from appointment to payment without losing the human part.</p></div><a href="{{ route('login') }}" class="whitespace-nowrap text-sm text-lime-200 transition hover:text-white">Enter POS <span aria-hidden="true">↗</span></a></div></article>
            </section>

            {{-- ═══════════════════════════════════════════
                 REGISTERED SALONS  –  Premium redesign
            ═══════════════════════════════════════════ --}}
            <section id="salons" class="mt-16 scroll-mt-24 border-t border-white/10 pt-12 sm:mt-24">

                {{-- Section header --}}
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-[10px] font-medium uppercase tracking-[.30em] text-cyan-300">Book a salon</p>
                        <h2 class="mt-2.5 text-3xl font-semibold tracking-[-0.02em] text-white sm:text-4xl">Registered salons</h2>
                        <p class="mt-3 max-w-lg text-sm leading-7 text-zinc-500">Choose an approved salon to view its services and request an appointment.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/5 px-3.5 py-1.5 text-[11px] font-medium uppercase tracking-widest text-zinc-500">
                        <span class="h-1.5 w-1.5 rounded-full bg-cyan-400/70"></span>
                        {{ $salons->total() }} {{ Str::plural('salon', $salons->total()) }}
                    </span>
                </div>

                {{-- Salon card grid --}}
                <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3" style="align-items: stretch;">
                    @forelse ($salons as $salon)
                        <a href="{{ route('client.booking', $salon) }}"
                           class="salon-card glass-tile group flex min-w-0 flex-col rounded-2xl border border-white/[.07] p-4 transition-all duration-300 hover:border-cyan-400/20 hover:shadow-[0_20px_60px_rgba(0,0,0,.45)] sm:p-5 md:p-6">

                            {{-- Card header row --}}
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="min-w-0 text-sm font-semibold leading-snug tracking-[-0.01em] text-white transition-colors group-hover:text-cyan-100 sm:text-base">
                                    {{ $salon->salon_name }}
                                </h3>
                                {{-- Elegant "Open" badge --}}
                                <span class="mt-0.5 inline-flex shrink-0 items-center gap-1 rounded-full border border-cyan-400/20 bg-cyan-400/[.06] px-2 py-1 text-[9px] font-medium tracking-wider text-cyan-300 transition-colors group-hover:border-cyan-300/40 group-hover:text-cyan-200 sm:text-[10px]">
                                    Open
                                    <svg class="h-2.5 w-2.5" viewBox="0 0 10 10" fill="none" aria-hidden="true">
                                        <path d="M1 9L9 1M9 1H3M9 1V7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>

                            {{-- Hairline divider --}}
                            <div class="my-4 h-px bg-gradient-to-r from-white/10 via-white/5 to-transparent"></div>

                            {{-- Card body – location & contact --}}
                            <div class="mt-auto flex flex-col gap-2.5">
                                {{-- Location --}}
                                <div class="flex items-start gap-2.5">
                                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-zinc-600" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                                        <path d="M7 1C4.79 1 3 2.79 3 5c0 3.25 4 8 4 8s4-4.75 4-8c0-2.21-1.79-4-4-4z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/>
                                        <circle cx="7" cy="5" r="1.25" stroke="currentColor" stroke-width="1.2"/>
                                    </svg>
                                    <span class="min-w-0 break-words text-[11px] leading-5 text-zinc-400 sm:text-xs">
                                        {{ $salon->salon_address ?: 'Location available on request' }}
                                    </span>
                                </div>
                                {{-- Phone --}}
                                <div class="flex items-center gap-2.5">
                                    <svg class="h-3.5 w-3.5 shrink-0 text-zinc-600" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                                        <path d="M9.5 8.5c-.39.39-1 .5-1.5.25L5.25 6.25C5 5.75 5.11 5.11 5.5 4.75l.75-.75c.2-.2.2-.5 0-.7L4.7 1.75A.5.5 0 004 1.75L2.75 3c-.75.75-.75 2 0 3.25l5 5C9 12.5 10.25 12.5 11 11.75L12.25 10.5a.5.5 0 000-.7l-1.55-1.55a.5.5 0 00-.7 0l-.5.25z" stroke="currentColor" stroke-width="1.1" stroke-linejoin="round"/>
                                    </svg>
                                    <span class="min-w-0 break-words text-[11px] leading-5 text-zinc-500 sm:text-xs">
                                        {{ $salon->salon_phone ?: 'Contact salon for details' }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="glass-tile rounded-2xl p-8 text-center sm:col-span-2 md:col-span-2 lg:col-span-3">
                            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/5">
                                <svg class="h-5 w-5 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72L4.318 3.44A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72m-13.5 8.65h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .415.336.75.75.75Z" />
                                </svg>
                            </div>
                            <h3 class="text-base font-semibold text-white">No registered salons yet</h3>
                            <p class="mt-2 text-sm text-zinc-500">Approved salons will appear here when they are ready for bookings.</p>
                        </div>
                    @endforelse
                </div>

                {{-- ─────────────────────────────────────
                     Elegant custom pagination
                ───────────────────────────────────── --}}
                @if ($salons->hasPages())
                <nav class="mt-12 flex flex-col items-center gap-4 px-2" aria-label="Salon list pagination">

                    {{-- Page info label --}}
                    <p class="text-center text-[11px] text-zinc-600 sm:text-xs">
                        Showing <span class="text-zinc-400">{{ $salons->firstItem() }}–{{ $salons->lastItem() }}</span> of <span class="text-zinc-400">{{ $salons->total() }}</span> salons
                    </p>

                    {{-- Pagination controls --}}
                    <div class="inline-flex flex-wrap items-center justify-center gap-1 rounded-2xl border border-white/[.07] bg-white/[.03] p-1.5 backdrop-blur-sm">

                        {{-- Previous --}}
                        @if ($salons->onFirstPage())
                            <span class="pagination-btn cursor-not-allowed opacity-30" aria-disabled="true">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                                    <path d="M9 11L5 7l4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Prev</span>
                            </span>
                        @else
                            <a href="{{ $salons->previousPageUrl() }}" class="pagination-btn" aria-label="Previous page">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                                    <path d="M9 11L5 7l4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Prev</span>
                            </a>
                        @endif

                        {{-- Separator --}}
                        <div class="mx-1 h-5 w-px bg-white/10"></div>

                        {{-- Page numbers --}}
                        @foreach ($salons->getUrlRange(1, $salons->lastPage()) as $page => $url)
                            @if ($page == $salons->currentPage())
                                <span class="pagination-page pagination-page--active" aria-current="page">{{ $page }}</span>
                            @elseif ($salons->lastPage() > 7 && $page > 2 && $page < $salons->currentPage() - 1)
                                @if ($page == 3) <span class="px-1 text-xs text-zinc-600">…</span> @endif
                            @elseif ($salons->lastPage() > 7 && $page < $salons->lastPage() - 1 && $page > $salons->currentPage() + 1)
                                @if ($page == $salons->currentPage() + 2) <span class="px-1 text-xs text-zinc-600">…</span> @endif
                            @else
                                <a href="{{ $url }}" class="pagination-page" aria-label="Page {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        {{-- Separator --}}
                        <div class="mx-1 h-5 w-px bg-white/10"></div>

                        {{-- Next --}}
                        @if ($salons->hasMorePages())
                            <a href="{{ $salons->nextPageUrl() }}" class="pagination-btn" aria-label="Next page">
                                <span>Next</span>
                                <svg class="h-3.5 w-3.5" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                                    <path d="M5 3l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        @else
                            <span class="pagination-btn cursor-not-allowed opacity-30" aria-disabled="true">
                                <span>Next</span>
                                <svg class="h-3.5 w-3.5" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                                    <path d="M5 3l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        @endif
                    </div>
                </nav>
                @endif
            </section>
            <footer class="flex flex-col gap-4 border-t border-white/10 py-8 text-xs text-zinc-600 sm:flex-row sm:items-center sm:justify-between"><span>Salonify · salon operations, made legible.</span><div class="flex gap-5"><a href="{{ route('login') }}" class="transition hover:text-white">Owner login</a><a href="{{ route('login') }}" class="transition hover:text-white">Client login</a></div></footer>
        </div>
    </main>
    <script>
        const navigation = performance.getEntriesByType('navigation')[0];
        if (navigation?.type === 'reload') {
            history.scrollRestoration = 'manual';
            history.replaceState(null, '', `${window.location.pathname}${window.location.search}`);
            window.scrollTo(0, 0);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', () => {
                    const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
                    mobileMenuButton.setAttribute('aria-expanded', String(!isExpanded));
                    mobileMenu.classList.toggle('hidden');
                });

                mobileMenu.querySelectorAll('a').forEach((link) => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        mobileMenuButton.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            const cards = document.querySelectorAll('#features > article, #salons .salon-card');

            cards.forEach((card, index) => {
                card.classList.add('scroll-reveal', 'scroll-reveal-ready');
                card.style.transitionDelay = `${(index % 3) * 90}ms`;
            });

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                cards.forEach((card) => card.classList.add('scroll-reveal-visible'));
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    entry.target.classList.toggle('scroll-reveal-visible', entry.isIntersecting);
                });
            }, { threshold: 0.15, rootMargin: '0px 0px -8% 0px' });

            cards.forEach((card) => observer.observe(card));
        });
    </script>
</x-layout>
