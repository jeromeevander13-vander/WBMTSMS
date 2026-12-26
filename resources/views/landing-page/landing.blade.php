<x-layout landing salonHome>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;600;700&display=swap');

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

        .salon-home {
            min-height: 100vh;
            background: var(--salon-ivory);
            color: var(--salon-ink);
            font-family: 'DM Sans', sans-serif;
        }

        .salon-home h1,
        .salon-home .salon-serif {
            font-family: 'DM Serif Display', Georgia, serif;
            font-weight: 400;
        }

        .salon-hero {
            position: relative;
            aspect-ratio: 627 / 310;
            min-height: 650px;
            overflow: hidden;
            background: var(--salon-forest);
            isolation: isolate;
            color: white;
        }

        .salon-hero-photo {
            position: absolute;
            z-index: -2;
            inset: 0 0 0 auto;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .salon-hero-shade {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(90deg, var(--salon-forest) 0%, rgba(9, 26, 20, .96) 24%, rgba(9, 26, 20, .60) 48%, rgba(9, 26, 20, .08) 78%),
                linear-gradient(0deg, rgba(9, 26, 20, .36), transparent 35%);
        }

        .salon-cta { background: var(--salon-coral); color: #1b1311; transition: background .2s ease, transform .2s ease, box-shadow .2s ease; }
        .salon-cta:hover { background: var(--salon-peach); transform: translateY(-1px); box-shadow: 0 12px 24px -8px rgba(232, 141, 114, .45); }
        .salon-outline { border: 1px solid rgba(255,255,255,.35); color: white; transition: background .2s ease, border-color .2s ease; }
        .salon-outline:hover { background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.6); }
        .salon-directory {
            position: relative;
            background: var(--salon-forest-soft);
            color: var(--salon-ivory);
        }
        .salon-directory::before {
            position: absolute;
            right: 0;
            bottom: 100%;
            left: 0;
            height: 56px;
            background: var(--salon-forest-soft);
            clip-path: polygon(0 100%, 100% 0, 100% 100%);
            content: '';
        }
        .salon-directory-copy { color: rgba(250,247,242,.74); }
        .salon-directory-link { color: var(--salon-peach); transition: color .18s ease; }
        .salon-directory-link:hover { color: #ffd7cc; }
        .salon-card { border: 1px solid var(--salon-line); background: var(--salon-surface); color: var(--salon-ink); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
        .salon-card:hover { transform: translateY(-4px); border-color: rgba(232, 141, 114, .55); box-shadow: 0 20px 40px -15px rgba(13, 33, 26, .14); }
        .salon-home a:focus-visible,
        .salon-home button:focus-visible { outline: 3px solid var(--salon-coral); outline-offset: 3px; }

        @keyframes salonFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        @keyframes salonFadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .salon-float { animation: salonFloat 6s ease-in-out infinite; }
        .salon-enter { animation: salonFadeUp .7s cubic-bezier(.16, 1, .3, 1) both; }
        .salon-enter-delay-1 { animation-delay: .1s; }
        .salon-enter-delay-2 { animation-delay: .2s; }
        .salon-enter-delay-3 { animation-delay: .3s; }

        @media (max-width: 640px) {
            .salon-hero { aspect-ratio: auto; min-height: 690px; }
            .salon-hero-photo { object-fit: contain; object-position: center; }
            .salon-directory::before { height: 30px; }
            .salon-hero-shade {
                background:
                    linear-gradient(90deg, rgba(13,33,26,.92), rgba(13,33,26,.55)),
                    linear-gradient(0deg, rgba(13,33,26,.92), rgba(13,33,26,.12) 85%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .salon-cta, .salon-outline, .salon-directory-link, .salon-card { transition: none; }
            .salon-float, .salon-enter, .salon-enter-delay-1, .salon-enter-delay-2, .salon-enter-delay-3 { animation: none; }
        }
    </style>

    <main class="salon-home">
        <section class="salon-hero">
            <img
                class="salon-hero-photo"
                src="{{ asset('images/Screenshot 2026-11-06 224100.png') }}"
                alt="Woman relaxing during a floral bath spa treatment"
                fetchpriority="high"
            >
            <div class="salon-hero-shade" aria-hidden="true"></div>

            <x-salon-nav active="home" />

            <div class="relative z-10 mx-auto grid min-h-[620px] max-w-7xl items-center gap-12 px-5 pb-24 pt-28 sm:px-8 lg:min-h-[680px] lg:grid-cols-[1.08fr_.92fr] lg:px-10 lg:pb-28 lg:pt-32">
                <div class="max-w-xl">
                    <div class="salon-enter inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-[11px] font-medium tracking-wide text-white/90 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        <span>Multi-Tenant Salon SaaS · 100% Free</span>
                    </div>

                    <h1 class="salon-enter salon-enter-delay-1 mt-6 max-w-lg text-5xl leading-[1.03] tracking-tight sm:text-6xl lg:text-[4.25rem]">
                        Run your salon with calm, modern precision.
                    </h1>

                    <p class="salon-enter salon-enter-delay-2 mt-6 max-w-md text-sm leading-6 text-white/75 sm:text-base sm:leading-7">
                        Online bookings, live walk-in queues, POS sales, and multi-branch management—built into one effortless workspace for owners and clients.
                    </p>

                    <div class="salon-enter salon-enter-delay-3 mt-8 flex flex-wrap items-center gap-3.5">
                        <a href="{{ route('signup', ['role' => 'salon_owner']) }}" class="salon-cta inline-flex items-center gap-3 rounded-full px-7 py-3.5 text-[11px] font-bold uppercase tracking-[.12em]">
                            Start free workspace <span aria-hidden="true">→</span>
                        </a>
                        <a href="{{ route('salonplace') }}" class="salon-outline inline-flex items-center rounded-full px-6 py-3.5 text-xs font-medium">
                            Browse salons
                        </a>
                    </div>

                    <p class="salon-enter salon-enter-delay-3 mt-6 text-xs text-white/60">
                        Want to see the flow first? <a href="{{ route('how-it-works') }}" class="underline underline-offset-4 transition hover:text-white">See how Salonify works</a>
                    </p>
                </div>

                <!-- Floating SaaS Dashboard Preview -->
                <div class="salon-enter salon-enter-delay-2 relative mx-auto w-full max-w-lg lg:mx-0 lg:ml-auto">
                    <div class="pointer-events-none absolute -inset-6 rounded-full opacity-35 blur-3xl" style="background: radial-gradient(circle, rgba(232,141,114,.55), rgba(16,185,129,.2), transparent 70%);" aria-hidden="true"></div>

                    <div class="salon-float relative rounded-3xl border border-white/15 bg-[#0d211a]/80 p-5 shadow-2xl backdrop-blur-xl sm:p-6">
                        <div class="flex items-center justify-between border-b border-white/10 pb-4">
                            <div class="flex items-center gap-2.5">
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                                <span class="text-xs font-semibold tracking-wide text-white/90">Today’s Salon Overview</span>
                            </div>
                            <span class="rounded-full border border-white/15 bg-white/5 px-2.5 py-1 text-[10px] font-medium text-white/75">Main Branch</span>
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-3">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                                <p class="text-[10px] uppercase tracking-wider text-white/55">Bookings</p>
                                <p class="mt-1 text-xl font-bold tabular-nums text-white">24</p>
                                <p class="mt-0.5 text-[10px] text-emerald-300">+18% today</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                                <p class="text-[10px] uppercase tracking-wider text-white/55">In Queue</p>
                                <p class="mt-1 text-xl font-bold tabular-nums text-white">5</p>
                                <p class="mt-0.5 text-[10px]" style="color: var(--salon-peach)">~12m wait</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                                <p class="text-[10px] uppercase tracking-wider text-white/55">POS Sales</p>
                                <p class="mt-1 text-xl font-bold tabular-nums text-white">₱18.4k</p>
                                <p class="mt-0.5 text-[10px] text-emerald-300">Live sync</p>
                            </div>
                        </div>

                        <div class="mt-4 space-y-2.5">
                            <div class="flex items-center justify-between rounded-xl border border-white/10 bg-white/[.04] px-3.5 py-2.5">
                                <div>
                                    <p class="text-xs font-medium text-white">Balayage &amp; Gloss</p>
                                    <p class="text-[11px] text-white/55">Camille R. · Stylist Maya</p>
                                </div>
                                <span class="rounded-full bg-emerald-500/15 px-2.5 py-1 text-[10px] font-semibold text-emerald-300">In Chair</span>
                            </div>
                            <div class="flex items-center justify-between rounded-xl border border-white/10 bg-white/[.04] px-3.5 py-2.5">
                                <div>
                                    <p class="text-xs font-medium text-white">Scalp Spa Ritual</p>
                                    <p class="text-[11px] text-white/55">Marco D. · 2:30 PM</p>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold" style="background: rgba(232,141,114,.18); color: var(--salon-peach)">Confirmed</span>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-4 -left-3 hidden items-center gap-2.5 rounded-2xl border border-white/15 bg-[#163329]/95 px-4 py-2.5 shadow-xl backdrop-blur-md sm:flex">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold" style="background: var(--salon-coral); color: #1b1311">✓</span>
                        <div>
                            <p class="text-[11px] font-semibold text-white">New online booking</p>
                            <p class="text-[10px] text-white/60">Auto-assigned to Stylist Maya</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-7 right-8 z-10 hidden items-center gap-2 text-[9px] font-medium uppercase tracking-[.2em] text-white/65 sm:flex lg:right-10">
                <span class="h-px w-8" style="background: var(--salon-coral)"></span>
                Beauty, at your own pace
            </div>
        </section>

        <!-- Trust Metrics Strip -->
        <section class="border-b py-8 sm:py-10" style="border-color: var(--salon-line); background: var(--salon-surface)">
            <div
                x-data="{ shown: false }"
                x-intersect.once="shown = true"
                :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-5 transition-all duration-700 ease-out sm:px-8 lg:grid-cols-4 lg:px-10"
            >
                <div class="border-l-2 pl-4" style="border-color: var(--salon-coral)">
                    <p class="text-2xl font-bold tracking-tight sm:text-3xl" style="color: var(--salon-forest)">Multi-Branch</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-wider" style="color: var(--salon-muted)">Centralized Salon Control</p>
                </div>
                <div class="border-l-2 pl-4" style="border-color: var(--salon-coral)">
                    <p class="text-2xl font-bold tracking-tight sm:text-3xl" style="color: var(--salon-forest)">Real-Time</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-wider" style="color: var(--salon-muted)">Walk-in Queue &amp; Chairs</p>
                </div>
                <div class="border-l-2 pl-4" style="border-color: var(--salon-coral)">
                    <p class="text-2xl font-bold tracking-tight sm:text-3xl" style="color: var(--salon-forest)">POS + CRM</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-wider" style="color: var(--salon-muted)">Sales &amp; Client Loyalty</p>
                </div>
                <div class="border-l-2 pl-4" style="border-color: var(--salon-coral)">
                    <p class="text-2xl font-bold tracking-tight sm:text-3xl" style="color: var(--salon-forest)">100% Free</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-wider" style="color: var(--salon-muted)">No Setup Fees</p>
                </div>
            </div>
        </section>

        <!-- Bento Features Grid -->
        <section class="relative py-20 sm:py-24" style="background: var(--salon-ivory)">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
                <div
                    x-data="{ shown: false }"
                    x-intersect.once="shown = true"
                    :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                    class="flex flex-col gap-4 transition-all duration-700 ease-out sm:flex-row sm:items-end sm:justify-between"
                >
                    <div class="max-w-2xl">
                        <p class="text-[11px] font-semibold uppercase tracking-[.22em]" style="color: var(--salon-coral-hover)">Built for modern salons</p>
                        <h2 class="salon-serif mt-2 text-4xl leading-tight sm:text-5xl" style="color: var(--salon-forest)">Everything your front desk and stylists need.</h2>
                    </div>
                    <a href="{{ route('features') }}" class="inline-flex items-center gap-2 text-sm font-semibold transition hover:opacity-80" style="color: var(--salon-forest)">
                        Explore all features <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-6">
                    <!-- Feature 1 -->
                    <article
                        x-data="{ shown: false }"
                        x-intersect.once="shown = true"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                        class="salon-card group rounded-3xl p-7 transition-all duration-700 ease-out sm:col-span-2 lg:col-span-3"
                    >
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl text-sm font-bold" style="background: #f9ebe5; color: var(--salon-coral-hover)">01</span>
                            <span class="rounded-full border px-3 py-1 text-[10px] font-semibold uppercase tracking-wider" style="border-color: var(--salon-line); color: var(--salon-muted)">Scheduling</span>
                        </div>
                        <h3 class="mt-6 text-2xl font-semibold tracking-tight" style="color: var(--salon-forest)">Smart Online Booking</h3>
                        <p class="mt-2.5 text-sm leading-6" style="color: var(--salon-muted)">Clients pick their branch, service, and preferred stylist in seconds—automatically preventing double bookings.</p>
                        <div class="mt-6 flex flex-wrap gap-2">
                            <span class="rounded-full px-3 py-1 text-xs font-medium" style="background: var(--salon-ivory); color: var(--salon-forest)">Instant Confirmation</span>
                            <span class="rounded-full px-3 py-1 text-xs font-medium" style="background: var(--salon-ivory); color: var(--salon-forest)">Stylist Assignment</span>
                        </div>
                    </article>

                    <!-- Feature 2 -->
                    <article
                        x-data="{ shown: false }"
                        x-intersect.once="shown = true"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                        class="salon-card group rounded-3xl p-7 transition-all delay-100 duration-700 ease-out sm:col-span-2 lg:col-span-3"
                    >
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl text-sm font-bold" style="background: #e9f3ee; color: var(--salon-forest)">02</span>
                            <span class="rounded-full border px-3 py-1 text-[10px] font-semibold uppercase tracking-wider" style="border-color: var(--salon-line); color: var(--salon-muted)">Front Desk</span>
                        </div>
                        <h3 class="mt-6 text-2xl font-semibold tracking-tight" style="color: var(--salon-forest)">Live Walk-In Queue</h3>
                        <p class="mt-2.5 text-sm leading-6" style="color: var(--salon-muted)">Keep walk-in guests and scheduled appointments balanced in real time so nobody is left guessing wait times.</p>
                        <div class="mt-6 flex flex-wrap gap-2">
                            <span class="rounded-full px-3 py-1 text-xs font-medium" style="background: var(--salon-ivory); color: var(--salon-forest)">Live Wait Status</span>
                            <span class="rounded-full px-3 py-1 text-xs font-medium" style="background: var(--salon-ivory); color: var(--salon-forest)">Zero Paper Logs</span>
                        </div>
                    </article>

                    <!-- Feature 3 -->
                    <article
                        x-data="{ shown: false }"
                        x-intersect.once="shown = true"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                        class="salon-card group rounded-3xl p-7 transition-all delay-150 duration-700 ease-out lg:col-span-2"
                    >
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-xs font-bold" style="background: #f9ebe5; color: var(--salon-coral-hover)">03</span>
                        <h3 class="mt-5 text-xl font-semibold tracking-tight" style="color: var(--salon-forest)">POS &amp; Daily Sales</h3>
                        <p class="mt-2 text-sm leading-6" style="color: var(--salon-muted)">Record completed services, track daily revenue per branch, and keep clean financial summaries.</p>
                    </article>

                    <!-- Feature 4 -->
                    <article
                        x-data="{ shown: false }"
                        x-intersect.once="shown = true"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                        class="salon-card group rounded-3xl p-7 transition-all delay-200 duration-700 ease-out lg:col-span-2"
                    >
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-xs font-bold" style="background: #e9f3ee; color: var(--salon-forest)">04</span>
                        <h3 class="mt-5 text-xl font-semibold tracking-tight" style="color: var(--salon-forest)">Client CRM &amp; Loyalty</h3>
                        <p class="mt-2 text-sm leading-6" style="color: var(--salon-muted)">Remember visit history, preferences, and reward returning guests with built-in loyalty programs.</p>
                    </article>

                    <!-- Feature 5 -->
                    <article
                        x-data="{ shown: false }"
                        x-intersect.once="shown = true"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                        class="salon-card group rounded-3xl p-7 transition-all delay-300 duration-700 ease-out sm:col-span-2 lg:col-span-2"
                    >
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-xs font-bold" style="background: #f9ebe5; color: var(--salon-coral-hover)">05</span>
                        <h3 class="mt-5 text-xl font-semibold tracking-tight" style="color: var(--salon-forest)">Multi-Branch Control</h3>
                        <p class="mt-2 text-sm leading-6" style="color: var(--salon-muted)">Manage staff accounts, services, and branch performance from one unified owner dashboard.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Interactive Owner vs Client Workflow Switcher -->
        <section class="border-t py-20 sm:py-24" style="border-color: var(--salon-line); background: var(--salon-surface)">
            <div
                x-data="{ role: 'owner', shown: false }"
                x-intersect.once="shown = true"
                :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                class="mx-auto max-w-7xl px-5 transition-all duration-700 ease-out sm:px-8 lg:px-10"
            >
                <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[.22em]" style="color: var(--salon-coral-hover)">Two experiences, one platform</p>
                        <h2 class="salon-serif mt-2 text-4xl sm:text-5xl" style="color: var(--salon-forest)">How Salonify fits your day</h2>
                    </div>

                    <div class="inline-flex rounded-full border p-1.5" style="border-color: var(--salon-line); background: var(--salon-ivory)">
                        <button
                            type="button"
                            @click="role = 'owner'"
                            :class="role === 'owner' ? 'bg-[#0d211a] text-white shadow-sm' : 'text-[#5f6662] hover:text-[#0d211a]'"
                            class="rounded-full px-5 py-2 text-xs font-semibold tracking-wide transition-all duration-200"
                        >
                            For Salon Owners
                        </button>
                        <button
                            type="button"
                            @click="role = 'client'"
                            :class="role === 'client' ? 'bg-[#0d211a] text-white shadow-sm' : 'text-[#5f6662] hover:text-[#0d211a]'"
                            class="rounded-full px-5 py-2 text-xs font-semibold tracking-wide transition-all duration-200"
                        >
                            For Clients
                        </button>
                    </div>
                </div>

                <!-- Owner Steps -->
                <div
                    x-show="role === 'owner'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-3"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="mt-10 grid gap-5 md:grid-cols-3"
                >
                    <div class="salon-card rounded-3xl p-7">
                        <span class="text-xs font-bold uppercase tracking-[.18em]" style="color: var(--salon-coral-hover)">Step 01</span>
                        <h3 class="mt-3 text-xl font-semibold" style="color: var(--salon-forest)">Register your salon</h3>
                        <p class="mt-2.5 text-sm leading-6" style="color: var(--salon-muted)">Create your owner account, submit your salon profile, and get approved to launch your workspace.</p>
                    </div>
                    <div class="salon-card rounded-3xl p-7">
                        <span class="text-xs font-bold uppercase tracking-[.18em]" style="color: var(--salon-coral-hover)">Step 02</span>
                        <h3 class="mt-3 text-xl font-semibold" style="color: var(--salon-forest)">Set branches &amp; staff</h3>
                        <p class="mt-2.5 text-sm leading-6" style="color: var(--salon-muted)">Add your services, pricing, branches, and staff accounts so every stylist has their own schedule.</p>
                    </div>
                    <div class="salon-card rounded-3xl p-7">
                        <span class="text-xs font-bold uppercase tracking-[.18em]" style="color: var(--salon-coral-hover)">Step 03</span>
                        <h3 class="mt-3 text-xl font-semibold" style="color: var(--salon-forest)">Manage queue &amp; sales</h3>
                        <p class="mt-2.5 text-sm leading-6" style="color: var(--salon-muted)">Accept online bookings, run the live walk-in queue, and track POS revenue and client loyalty.</p>
                    </div>
                </div>

                <!-- Client Steps -->
                <div
                    x-show="role === 'client'"
                    x-cloak
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-3"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="mt-10 grid gap-5 md:grid-cols-3"
                >
                    <div class="salon-card rounded-3xl p-7">
                        <span class="text-xs font-bold uppercase tracking-[.18em]" style="color: var(--salon-coral-hover)">Step 01</span>
                        <h3 class="mt-3 text-xl font-semibold" style="color: var(--salon-forest)">Browse approved salons</h3>
                        <p class="mt-2.5 text-sm leading-6" style="color: var(--salon-muted)">Explore verified salons near you, compare services, and pick the branch that fits your day.</p>
                    </div>
                    <div class="salon-card rounded-3xl p-7">
                        <span class="text-xs font-bold uppercase tracking-[.18em]" style="color: var(--salon-coral-hover)">Step 02</span>
                        <h3 class="mt-3 text-xl font-semibold" style="color: var(--salon-forest)">Choose service &amp; time</h3>
                        <p class="mt-2.5 text-sm leading-6" style="color: var(--salon-muted)">Select your treatment, preferred stylist, and an open time slot with transparent pricing.</p>
                    </div>
                    <div class="salon-card rounded-3xl p-7">
                        <span class="text-xs font-bold uppercase tracking-[.18em]" style="color: var(--salon-coral-hover)">Step 03</span>
                        <h3 class="mt-3 text-xl font-semibold" style="color: var(--salon-forest)">Walk in stress-free</h3>
                        <p class="mt-2.5 text-sm leading-6" style="color: var(--salon-muted)">Track your appointment status from your client dashboard and earn loyalty rewards on every visit.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="salon-directory">
            <div class="mx-auto max-w-7xl px-5 pb-16 pt-24 sm:px-8 sm:pb-20 sm:pt-28 lg:px-10">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[.22em]" style="color: var(--salon-coral)">Find your next favorite</p>
                        <h2 class="salon-serif mt-2 text-4xl sm:text-5xl">Salons to explore</h2>
                        <p class="salon-directory-copy mt-3 max-w-xl text-sm leading-6 sm:text-base">Browse approved salons, see what they offer, and choose where you’d like to book.</p>
                    </div>
                    <a href="{{ route('salonplace') }}" class="salon-directory-link inline-flex items-center gap-2 text-sm font-semibold">See all salons <span aria-hidden="true">→</span></a>
                </div>

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($salons->take(3) as $salon)
                        @php
                            $delayClass = match ($loop->index) {
                                1 => 'delay-100',
                                2 => 'delay-200',
                                default => '',
                            };
                        @endphp
                        <a
                            href="{{ route('client.booking', $salon) }}"
                            x-data="{ shown: false }"
                            x-intersect.once="shown = true"
                            :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                            class="salon-card group rounded-3xl p-6 transition-all duration-700 ease-out sm:p-7 {{ $delayClass }}"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[.14em]" style="background: #f9ebe5; color: var(--salon-coral-hover)">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Approved salon
                                    </span>
                                    <h3 class="mt-3.5 text-xl font-semibold tracking-tight" style="color: var(--salon-forest)">{{ $salon->salon_name }}</h3>
                                </div>
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-lg transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" style="background: #f8e9e3; color: var(--salon-plum)" aria-hidden="true">↗</span>
                            </div>
                            <p class="mt-4 min-h-12 text-sm leading-6" style="color: var(--salon-muted)">{{ $salon->salon_address ?: 'Open the salon profile to see services and details.' }}</p>
                            <span class="mt-5 flex w-full items-center justify-between border-t pt-4 text-sm font-semibold" style="border-color: var(--salon-line); color: var(--salon-forest)">
                                <span>View salon and services</span>
                                <span class="transition-transform duration-200 group-hover:translate-x-1" style="color: var(--salon-coral-hover)" aria-hidden="true">→</span>
                            </span>
                        </a>
                    @empty
                        <div class="rounded-3xl border border-dashed p-7 sm:col-span-2 lg:col-span-3" style="border-color: rgba(250,247,242,.35); background: rgba(250,247,242,.08)">
                            <h3 class="font-semibold">New salons are on their way</h3>
                            <p class="salon-directory-copy mt-2 text-sm leading-6">There are no approved salons to show just yet. Check back soon or register your salon to join the directory.</p>
                            <a href="{{ route('signup', ['role' => 'salon_owner']) }}" class="salon-directory-link mt-4 inline-block text-sm font-semibold underline underline-offset-4">Register a salon →</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Final Conversion CTA Banner -->
        <section class="py-16 sm:py-20" style="background: var(--salon-ivory)">
            <div
                x-data="{ shown: false }"
                x-intersect.once="shown = true"
                :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                class="mx-auto max-w-7xl px-5 transition-all duration-700 ease-out sm:px-8 lg:px-10"
            >
                <div class="relative overflow-hidden rounded-3xl p-8 text-white shadow-2xl sm:p-12 lg:flex lg:items-center lg:justify-between lg:p-14" style="background: linear-gradient(135deg, var(--salon-forest) 0%, var(--salon-forest-soft) 100%)">
                    <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full opacity-25 blur-3xl" style="background: var(--salon-coral)" aria-hidden="true"></div>
                    <div class="relative max-w-xl">
                        <p class="text-[11px] font-semibold uppercase tracking-[.22em]" style="color: var(--salon-peach)">Ready to launch?</p>
                        <h2 class="salon-serif mt-2 text-3xl sm:text-4xl lg:text-5xl">Modernize your salon operations today.</h2>
                        <p class="mt-3 text-sm leading-6 text-white/75 sm:text-base">Set up your multi-branch workspace in minutes—completely free, with bookings, live queue, POS, and CRM included.</p>
                    </div>
                    <div class="relative mt-7 flex flex-wrap items-center gap-3.5 lg:mt-0 lg:shrink-0">
                        <a href="{{ route('signup', ['role' => 'salon_owner']) }}" class="salon-cta inline-flex items-center gap-2.5 rounded-full px-7 py-3.5 text-xs font-bold uppercase tracking-[.12em]">
                            Create workspace <span aria-hidden="true">→</span>
                        </a>
                        <a href="{{ route('salonplace') }}" class="salon-outline inline-flex items-center rounded-full px-6 py-3.5 text-xs font-medium">
                            Browse salons
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

</x-layout>
