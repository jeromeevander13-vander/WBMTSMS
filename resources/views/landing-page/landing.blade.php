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

        .salon-home .salon-site-header {
            background: rgba(9, 26, 20, .58);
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
        .salon-float { animation: salonFloat 6s ease-in-out infinite; }

        @media (max-width: 640px) {
            .salon-hero { aspect-ratio: auto; min-height: 690px; }
            .salon-hero-photo { object-fit: contain; object-position: center; }
            .salon-directory::before { height: 30px; }
            .salon-hero-shade {
                background:
                    linear-gradient(90deg, rgba(9,26,20,.88), rgba(9,26,20,.42)),
                    linear-gradient(0deg, rgba(9,26,20,.88), rgba(9,26,20,.04) 85%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .salon-cta, .salon-outline, .salon-directory-link, .salon-card { transition: none; }
            .salon-float { animation: none; }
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

            <div class="relative z-10 mx-auto flex min-h-[570px] max-w-7xl items-center px-5 pb-20 pt-16 sm:px-8 lg:min-h-[590px] lg:translate-y-8 lg:px-10">
                <div class="max-w-xl">
                    <p class="mb-6 text-[10px] font-semibold uppercase tracking-[.28em]" style="color: var(--salon-coral)">A little care goes a long way</p>
                    <h1 class="max-w-lg text-5xl leading-[1.02] tracking-tight sm:text-6xl lg:text-7xl">Feel good in your own skin.</h1>
                    <p class="mt-6 max-w-md text-sm leading-6 text-white/75 sm:text-base sm:leading-7">Discover salons near you, find a service you’ll love, and request a time that works for your day.</p>
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="{{ route('salonplace') }}" class="salon-cta inline-flex items-center gap-3 rounded-full px-7 py-3.5 text-[11px] font-bold uppercase tracking-[.12em]">Book an appointment <span aria-hidden="true">→</span></a>
                        <a href="{{ route('how-it-works') }}" class="salon-outline inline-flex items-center rounded-full px-6 py-3 text-xs font-medium">How it works</a>
                    </div>
                    <p class="mt-6 text-xs text-white/60">Own a salon? <a href="{{ route('signup', ['role' => 'salon_owner']) }}" class="underline underline-offset-4 transition hover:text-white">Create your salon workspace</a></p>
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
