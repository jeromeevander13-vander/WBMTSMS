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

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($salons->take(3) as $salon)
                        <a href="{{ route('client.booking', $salon) }}" class="salon-card group rounded-2xl p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <span class="text-[10px] font-semibold uppercase tracking-[.16em]" style="color: var(--salon-plum)">Approved salon</span>
                                    <h3 class="mt-3 text-xl font-semibold">{{ $salon->salon_name }}</h3>
                                </div>
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-lg" style="background: #f8e9e3; color: var(--salon-plum)" aria-hidden="true">↗</span>
                            </div>
                            <p class="mt-4 min-h-12 text-sm leading-6" style="color: var(--salon-muted)">{{ $salon->salon_address ?: 'Open the salon profile to see services and details.' }}</p>
                            <span class="mt-5 inline-block w-full border-t pt-4 text-sm font-medium" style="border-color: var(--salon-line); color: var(--salon-plum)">View salon and services</span>
                        </a>
                    @empty
                        <div class="rounded-2xl border border-dashed p-7 sm:col-span-2 lg:col-span-3" style="border-color: rgba(255,248,243,.35); background: rgba(255,248,243,.08)">
                            <h3 class="font-semibold">New salons are on their way</h3>
                            <p class="salon-directory-copy mt-2 text-sm leading-6">There are no approved salons to show just yet. Check back soon or register your salon to join the directory.</p>
                            <a href="{{ route('signup', ['role' => 'salon_owner']) }}" class="salon-directory-link mt-4 inline-block text-sm font-semibold underline underline-offset-4">Register a salon →</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

</x-layout>
