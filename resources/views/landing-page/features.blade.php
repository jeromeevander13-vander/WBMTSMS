<x-layout landing salonHome>
    <style>
        .bento-page { min-height: 100vh; overflow-x: hidden; background: #f7f1e9; color: #263b30; }
        .glass-tile { border: 1px solid #e8dfd3; background: #fffdf9; box-shadow: 0 18px 45px rgba(47, 55, 43, .07); }
        .grid-lines { display: none; }
        .soft-card { border: 1px solid #e9dfd3; background: #f8f2e9; }
        .page-shell { max-width: 1180px; padding-top: 4.5rem; }
        .feature-pill { border: 1px solid #e8dfd3; background: #f8f2e9; }
        .bento-page h1, .bento-page h2, .bento-page h3 { color: #263b30 !important; }
        .bento-page p, .bento-page .text-zinc-200, .bento-page .text-zinc-300,
        .bento-page .text-zinc-400, .bento-page .text-zinc-500 { color: #686e66 !important; }
        .bento-page [class~="text-lime-200"], .bento-page [class~="text-lime-300"],
        .bento-page [class~="text-cyan-200"], .bento-page [class~="text-cyan-300"],
        .bento-page [class~="text-orange-200"] { color: #a45b49 !important; }
        .bento-page .bg-lime-300 { background: #f5a18e !important; color: #281b18 !important; }
        .bento-page [class~="hover:bg-lime-200"]:hover { background: #ffc0af !important; }
        .bento-page [class~="border-white/10"], .bento-page [class~="border-white/[.10]"] { border-color: #e8dfd3 !important; }
        .top-cta { box-shadow: 0 14px 28px rgba(164, 91, 73, .15); transition: transform .2s ease, box-shadow .2s ease, background .2s ease; }
        .top-cta:hover { transform: translateY(-1px); box-shadow: 0 18px 34px rgba(164, 91, 73, .22); }
        .glass-tile {
            border: 1px solid #e8dfd3;
            background: #fffdf9;
            box-shadow: 0 18px 45px rgba(47, 55, 43, .07);
            transition: transform .32s cubic-bezier(.16, 1, .3, 1), box-shadow .32s cubic-bezier(.16, 1, .3, 1), border-color .25s ease, opacity .5s cubic-bezier(.16, 1, .3, 1);
        }
        .glass-tile:hover {
            transform: translateY(-4px);
            border-color: rgba(232, 141, 114, .65) !important;
            box-shadow: 0 24px 48px -12px rgba(47, 55, 43, .14);
        }
        .soft-card {
            border: 1px solid #e9dfd3;
            background: #f8f2e9;
            transition: transform .25s cubic-bezier(.16, 1, .3, 1), border-color .25s ease, background .25s ease;
        }
        .soft-card:hover {
            transform: translateX(4px);
            border-color: #e8c7bb;
        }

        @keyframes salonFadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .salon-enter { animation: salonFadeUp .7s cubic-bezier(.16, 1, .3, 1) both; }
        .salon-enter-delay-1 { animation-delay: .1s; }
        .salon-enter-delay-2 { animation-delay: .2s; }
        .salon-enter-delay-3 { animation-delay: .3s; }

        @media (prefers-reduced-motion: reduce) {
            .top-cta, .glass-tile, .soft-card { transition: none; }
            .salon-enter, .salon-enter-delay-1, .salon-enter-delay-2, .salon-enter-delay-3 { animation: none; }
        }
    </style>

    <main class="bento-page relative">
        <div class="grid-lines pointer-events-none absolute inset-0"></div>

        <div class="page-shell relative mx-auto px-5 py-6 sm:px-8 lg:px-10">
            <x-salon-nav active="features" />

            <section class="pt-12 pb-8 sm:pt-16">
                <div class="max-w-3xl">
                    <p class="salon-enter mb-5 text-[10px] font-medium uppercase tracking-[.28em] text-cyan-300">Features</p>
                    <h1 class="salon-enter salon-enter-delay-1 text-4xl font-semibold tracking-[-0.04em] text-white sm:text-6xl">Everything your salon needs, in one calmer workspace.</h1>
                    <p class="salon-enter salon-enter-delay-2 mt-5 max-w-xl text-base leading-7 text-zinc-400">From appointments to client communication, Salonify keeps the front desk, your team, and the day-to-day flow moving without the chaos.</p>
                </div>
                <div class="salon-enter salon-enter-delay-3 mt-8 flex flex-wrap items-center gap-4">
                    <a href="{{ route('signup') }}" class="top-cta inline-flex items-center justify-center rounded-xl bg-lime-300 px-5 py-3 text-sm font-bold text-zinc-950 transition hover:bg-lime-200">Open your workspace</a>
                    <a href="{{ route('salonplace') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-medium text-zinc-200 transition hover:-translate-y-0.5 hover:bg-white/10">Browse nearby salons</a>
                </div>
            </section>

            <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <article
                    x-data="{ shown: false }"
                    x-intersect:enter="shown = true"
                    x-intersect:leave="shown = false"
                    :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.97]'"
                    class="glass-tile rounded-2xl p-6"
                >
                    <div class="mb-10 flex items-start justify-between">
                        <span class="text-2xl text-lime-200">01</span>
                        <span class="feature-pill rounded-full px-2 py-1 text-[9px] uppercase tracking-widest text-zinc-200">Core</span>
                    </div>
                    <h2 class="text-xl font-medium text-white">Smart scheduling</h2>
                    <p class="mt-3 text-sm leading-6 text-zinc-500">Organize client requests, confirm bookings, and keep each appointment in sync.</p>
                </article>

                <article
                    x-data="{ shown: false }"
                    x-intersect:enter="shown = true"
                    x-intersect:leave="shown = false"
                    :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.97]'"
                    class="glass-tile rounded-2xl p-6 delay-75"
                >
                    <div class="mb-10 flex items-start justify-between">
                        <span class="text-2xl text-cyan-200">02</span>
                        <span class="feature-pill rounded-full px-2 py-1 text-[9px] uppercase tracking-widest text-zinc-200">Flow</span>
                    </div>
                    <h2 class="text-xl font-medium text-white">Front desk control</h2>
                    <p class="mt-3 text-sm leading-6 text-zinc-500">Track what is booked, what is pending, and who needs attention next.</p>
                </article>

                <article
                    x-data="{ shown: false }"
                    x-intersect:enter="shown = true"
                    x-intersect:leave="shown = false"
                    :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.97]'"
                    class="glass-tile rounded-2xl p-6 delay-150"
                >
                    <div class="mb-10 flex items-start justify-between">
                        <span class="text-2xl text-orange-200">03</span>
                        <span class="feature-pill rounded-full px-2 py-1 text-[9px] uppercase tracking-widest text-zinc-200">People</span>
                    </div>
                    <h2 class="text-xl font-medium text-white">Client records</h2>
                    <p class="mt-3 text-sm leading-6 text-zinc-500">Keep notes, preferences, and history right where the service happens.</p>
                </article>

                <article
                    x-data="{ shown: false }"
                    x-intersect:enter="shown = true"
                    x-intersect:leave="shown = false"
                    :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.97]'"
                    class="glass-tile rounded-2xl p-6 delay-200"
                >
                    <div class="mb-10 flex items-start justify-between">
                        <span class="text-2xl text-pink-200">04</span>
                        <span class="feature-pill rounded-full px-2 py-1 text-[9px] uppercase tracking-widest text-zinc-200">Sales</span>
                    </div>
                    <h2 class="text-xl font-medium text-white">Inventory & sales</h2>
                    <p class="mt-3 text-sm leading-6 text-zinc-500">Track products, monitor stock, and manage daily sales without extra tools.</p>
                </article>
            </section>

            <section class="mt-10 grid gap-5 lg:grid-cols-[1.2fr_.8fr]">
                <div
                    x-data="{ shown: false }"
                    x-intersect:enter="shown = true"
                    x-intersect:leave="shown = false"
                    :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.98]'"
                    class="glass-tile rounded-3xl p-6 sm:p-8"
                >
                    <p class="text-[10px] uppercase tracking-[.26em] text-lime-200">Built for real salon days</p>
                    <h2 class="mt-3 text-2xl font-semibold text-white sm:text-3xl">One dashboard, multiple roles.</h2>
                    <div class="mt-6 space-y-4 text-zinc-300">
                        <div class="soft-card rounded-2xl p-4">
                            <h3 class="text-sm font-semibold uppercase tracking-[.18em] text-cyan-300">Owner</h3>
                            <p class="mt-2 text-sm leading-6 text-zinc-400">Monitor bookings, staff, and services while keeping daily operations clear and manageable.</p>
                        </div>
                        <div class="soft-card rounded-2xl p-4">
                            <h3 class="text-sm font-semibold uppercase tracking-[.18em] text-cyan-300">Staff</h3>
                            <p class="mt-2 text-sm leading-6 text-zinc-400">See appointments and service flow without missing the next task or customer need.</p>
                        </div>
                        <div class="soft-card rounded-2xl p-4">
                            <h3 class="text-sm font-semibold uppercase tracking-[.18em] text-cyan-300">Client</h3>
                            <p class="mt-2 text-sm leading-6 text-zinc-400">Discover nearby salons and request bookings with a smoother, simpler experience.</p>
                        </div>
                    </div>
                </div>

                <div
                    x-data="{ shown: false }"
                    x-intersect:enter="shown = true"
                    x-intersect:leave="shown = false"
                    :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.98]'"
                    class="glass-tile rounded-3xl p-6 delay-150 sm:p-8"
                >
                    <p class="text-[10px] uppercase tracking-[.26em] text-cyan-300">Why teams switch</p>
                    <ul class="mt-6 space-y-5 text-sm text-zinc-300">
                        <li class="flex gap-3"><span class="mt-1 h-2.5 w-2.5 rounded-full bg-lime-300"></span><span>Clean, centralized scheduling for the full salon operation.</span></li>
                        <li class="flex gap-3"><span class="mt-1 h-2.5 w-2.5 rounded-full bg-lime-300"></span><span>Less back-and-forth and fewer missed appointments.</span></li>
                        <li class="flex gap-3"><span class="mt-1 h-2.5 w-2.5 rounded-full bg-lime-300"></span><span>Built for independent salons that want clarity, not complexity.</span></li>
                    </ul>
                </div>
            </section>
        </div>

    </main>
</x-layout>
