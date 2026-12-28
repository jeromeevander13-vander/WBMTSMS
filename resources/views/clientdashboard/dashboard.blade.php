<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - Salonify</title>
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
         .salon-client :focus-visible { outline: 2px solid #e88d72; outline-offset: 2px; }
        .salon-client {
            min-height: 100vh;
            background: var(--salon-ivory);
            color: var(--salon-ink);
            font-family: 'DM Sans', sans-serif;
        }
        .salon-client .salon-serif { font-family: 'DM Serif Display', Georgia, serif; font-weight: 400; }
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
            transform: translateY(-3px);
            border-color: rgba(232, 141, 114, .6);
            box-shadow: 0 20px 40px -16px rgba(13, 33, 26, .12);
        }
        @keyframes salonFadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .salon-enter { animation: salonFadeUp .55s cubic-bezier(.16, 1, .3, 1) both; }
        .salon-enter-delay-1 { animation-delay: .06s; }
        .salon-enter-delay-2 { animation-delay: .12s; }
        .salon-enter-delay-3 { animation-delay: .18s; }
        @media (prefers-reduced-motion: reduce) {
            .salon-cta, .salon-card { transition: none; }
            .salon-enter, .salon-enter-delay-1, .salon-enter-delay-2, .salon-enter-delay-3 { animation: none; }
        }
    </style>
</head>
<body class="salon-client antialiased selection:bg-[#ffc0af] selection:text-[#0d211a]" x-data="{ profileOpen: false, bookingTab: 'all' }">
    <nav class="sticky top-0 z-40 border-b border-white/10 bg-[#0d211a]/95 text-[#faf7f2] backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-3.5 sm:px-8">
            <a href="{{ route('client.dashboard') }}" class="flex items-center" aria-label="Salonify home">
                <x-salon-mark class="h-10 w-auto" />
            </a>
            <div class="flex items-center gap-3 sm:gap-6">
                <a href="#my-bookings" class="hidden text-xs font-semibold uppercase tracking-[.12em] text-[#faf7f2]/80 transition-colors hover:text-[#ffc0af] sm:block">My bookings</a>
                <a href="#salon-directory" class="hidden text-xs font-semibold uppercase tracking-[.12em] text-[#faf7f2]/80 transition-colors hover:text-[#ffc0af] sm:block">Browse salons</a>
                <div class="relative" @click.outside="profileOpen = false">
                    <button type="button" @click="profileOpen = !profileOpen" class="flex items-center gap-2 rounded-full border border-white/15 bg-[#163329] px-2.5 py-1.5 text-xs font-semibold text-white transition hover:border-[#e88d72]/60" aria-haspopup="true" :aria-expanded="profileOpen">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#e88d72] text-[11px] font-bold text-[#1b1311]">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="hidden max-w-28 truncate sm:block">{{ auth()->user()->name }}</span>
                        <span class="text-[#ffc0af]" aria-hidden="true">⌄</span>
                    </button>
                    <div x-show="profileOpen" x-cloak x-transition class="absolute right-0 mt-2 w-56 rounded-2xl border border-[#eae2da] bg-white p-2 text-[#1f2421] shadow-xl" role="menu">
                        <p class="truncate px-3 py-2 text-xs text-[#5f6662]">Signed in as {{ auth()->user()->email }}</p>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-xs font-semibold text-red-600 transition-colors hover:bg-red-50">Sign out</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl space-y-10 px-5 py-8 sm:px-8 lg:py-10">
        <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end salon-enter">
            <div>
                <div class="mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#0d211a]/15 bg-[#0d211a]/5 px-3 py-1 text-[10px] font-semibold uppercase tracking-[.16em] text-[#0d211a]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#e88d72]"></span>
                    Your beauty calendar
                </div>
                <h1 class="salon-serif text-3xl tracking-tight text-[#1f2421] sm:text-4xl">Welcome back, {{ auth()->user()->name }}</h1>
                <p class="mt-1 text-sm text-[#5f6662]">Manage your visits and find your next favorite salon.</p>
            </div>
            <a href="#salon-directory" class="salon-cta inline-flex items-center justify-center gap-2 rounded-full px-5 py-3 text-xs font-bold">
                Explore salons <span aria-hidden="true">→</span>
            </a>
        </header>

        <section aria-label="Client overview" class="grid grid-cols-1 gap-4 sm:grid-cols-3 salon-enter salon-enter-delay-1">
            <a href="#salon-directory" class="group rounded-2xl border border-[#0d211a] bg-[#0d211a] p-5 text-[#faf7f2] transition duration-200 hover:-translate-y-1 hover:shadow-xl">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#ffc0af]">Discover</p>
                    <span class="rounded-xl bg-white/10 p-2 text-[#ffc0af]" aria-hidden="true">✦</span>
                </div>
                <p class="salon-serif mt-4 text-2xl text-white">Book a service</p>
                <p class="mt-1 text-xs text-[#faf7f2]/75">Find a salon that fits your day <span class="ml-1 inline-block transition-transform group-hover:translate-x-1">→</span></p>
            </a>
            <article class="salon-card rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662]">Upcoming bookings</p>
                    <span class="rounded-xl bg-[#ffc0af]/30 p-2 text-[#d9785c]" aria-hidden="true">◷</span>
                </div>
                <p class="salon-serif mt-4 text-3xl tracking-tight text-[#1f2421]">{{ $upcomingBookings->count() }}</p>
                <p class="mt-1 text-xs text-[#5f6662]">{{ $pendingBookings->count() > 0 ? $pendingBookings->count() . ' pending request(s)' : 'No pending requests' }}</p>
            </article>
            <article class="salon-card rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662]">Salon locations</p>
                    <span class="rounded-xl bg-[#0d211a]/5 p-2 text-[#0d211a]" aria-hidden="true">⌖</span>
                </div>
                <p class="salon-serif mt-4 text-3xl tracking-tight text-[#1f2421]">{{ $salons->count() + $branches->count() }}</p>
                <p class="mt-1 text-xs text-[#5f6662]">Available to book</p>
            </article>
        </section>

        <section id="my-bookings" class="scroll-mt-24 salon-enter salon-enter-delay-2" aria-labelledby="bookings-heading">
            <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#e88d72]">Your appointments</p>
                    <h2 id="bookings-heading" class="salon-serif mt-1 text-2xl tracking-tight text-[#1f2421]">My bookings</h2>
                    <p class="mt-1 text-sm text-[#5f6662]">Track requests waiting for salon approval and confirmed visits.</p>
                </div>
                <span class="text-xs font-semibold text-[#5f6662]">{{ $pendingBookings->count() + $upcomingBookings->count() }} total upcoming</span>
            </div>
            <div class="mb-4 flex gap-2" role="tablist">
                <button type="button" @click="bookingTab = 'all'" :class="bookingTab === 'all' ? 'bg-[#0d211a] text-white' : 'bg-white text-[#5f6662]'" class="rounded-full px-4 py-2 text-xs font-semibold transition">All</button>
                <button type="button" @click="bookingTab = 'pending'" :class="bookingTab === 'pending' ? 'bg-[#0d211a] text-white' : 'bg-white text-[#5f6662]'" class="rounded-full px-4 py-2 text-xs font-semibold transition">Pending</button>
                <button type="button" @click="bookingTab = 'confirmed'" :class="bookingTab === 'confirmed' ? 'bg-[#0d211a] text-white' : 'bg-white text-[#5f6662]'" class="rounded-full px-4 py-2 text-xs font-semibold transition">Confirmed</button>
            </div>
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div x-show="bookingTab === 'all' || bookingTab === 'pending'" x-transition class="salon-card rounded-2xl p-5 sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="salon-serif text-lg text-[#1f2421]">Pending requests</h3>
                        <span class="rounded-full bg-[#ffc0af]/35 px-2.5 py-1 text-xs font-semibold text-[#704653]">{{ $pendingBookings->count() }}</span>
                    </div>
                    <div class="mt-5 space-y-3">
                        @forelse ($pendingBookings as $booking)
                            <article class="rounded-xl border border-[#eae2da] bg-[#faf7f2] p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4 class="font-semibold text-[#1f2421]">{{ $booking->service_name }}</h4>
                                        <p class="mt-1 text-sm text-[#5f6662]">{{ $booking->owner->salon_name }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full bg-[#ffc0af]/40 px-2.5 py-1 text-xs font-semibold text-[#704653]">Pending</span>
                                </div>
                                <p class="mt-3 text-xs text-[#5f6662]">{{ $booking->appointment_date->format('M d, Y') }} at {{ date('g:i A', strtotime($booking->appointment_time)) }} · Stylist: {{ $booking->staff?->name ?? 'Any Stylist' }}</p>
                            </article>
                        @empty
                            <p class="rounded-xl border border-dashed border-[#eae2da] bg-[#faf7f2] p-6 text-center text-sm text-[#5f6662]">No pending booking requests.</p>
                        @endforelse
                    </div>
                </div>

                <div x-show="bookingTab === 'all' || bookingTab === 'confirmed'" x-transition class="salon-card rounded-2xl p-5 sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="salon-serif text-lg text-[#1f2421]">Confirmed upcoming</h3>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">{{ $upcomingBookings->count() }}</span>
                    </div>
                    <div class="mt-5 space-y-3">
                        @forelse ($upcomingBookings as $booking)
                            <article class="rounded-xl border border-[#eae2da] bg-[#faf7f2] p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4 class="font-semibold text-[#1f2421]">{{ $booking->service_name }}</h4>
                                        <p class="mt-1 text-sm text-[#5f6662]">{{ $booking->owner->salon_name }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Confirmed</span>
                                </div>
                                <p class="mt-3 text-xs text-[#5f6662]">{{ $booking->appointment_date->format('M d, Y') }} at {{ date('g:i A', strtotime($booking->appointment_time)) }} · Stylist: {{ $booking->staff?->name ?? 'Any Stylist' }}</p>
                            </article>
                        @empty
                            <p class="rounded-xl border border-dashed border-[#eae2da] bg-[#faf7f2] p-6 text-center text-sm text-[#5f6662]">No confirmed upcoming appointments.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <section id="salon-directory" class="scroll-mt-24 salon-enter salon-enter-delay-3">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#e88d72]">Salon directory</p>
                    <h2 class="salon-serif mt-1 text-2xl tracking-tight text-[#1f2421]">Find your next favorite place</h2>
                    <p class="mt-1 text-sm text-[#5f6662]">Browse salons currently available for booking.</p>
                </div>
                <span class="text-xs font-semibold text-[#5f6662]">{{ $salons->count() + $branches->count() }} {{ Str::plural('location', $salons->count() + $branches->count()) }} found</span>
            </div>

            <form method="GET" action="{{ route('client.dashboard') }}" class="mb-6 flex items-center rounded-2xl border border-[#eae2da] bg-white p-1.5 shadow-xs focus-within:border-[#e88d72] focus-within:ring-2 focus-within:ring-[#e88d72]/25">
                <label for="salon-search" class="sr-only">Search salons</label>
                <span class="pl-3.5 text-[#5f6662]" aria-hidden="true">⌕</span>
                <input id="salon-search" name="search" value="{{ $search }}" placeholder="Search by salon name, location, or phone" class="min-w-0 flex-1 bg-transparent px-3 py-2.5 text-sm text-[#1f2421] placeholder-[#9ca39e] focus:outline-none">
                <button type="submit" class="salon-cta rounded-xl px-5 py-2.5 text-xs font-bold">Search salons</button>
                @if ($search !== '')
                    <a href="{{ route('client.dashboard') }}" class="px-3 py-2 text-xs font-semibold text-[#5f6662] hover:text-[#1f2421]">Clear</a>
                @endif
            </form>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($salons as $salon)
                    <article class="salon-card group flex flex-col rounded-2xl p-6 salon-enter" style="animation-delay: {{ ($loop->index * 0.06) + 0.18 }}s">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="salon-serif text-xl tracking-tight text-[#1f2421]">{{ $salon->salon_name }}</h3>
                            <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Available</span>
                        </div>
                        <div class="mt-4 space-y-2 text-sm text-[#5f6662]">
                            <p class="flex items-center gap-2"><span class="text-[#e88d72]">⌖</span>{{ $salon->salon_address ?: 'Location not provided' }}</p>
                            <p class="flex items-center gap-2"><span class="text-[#e88d72]">◌</span>{{ $salon->salon_phone ?: 'Phone not provided' }}</p>
                        </div>
                        <a href="{{ route('client.booking', $salon) }}" class="mt-6 block w-full rounded-full border border-[#eae2da] bg-[#faf7f2] px-4 py-3 text-center text-xs font-bold text-[#0d211a] transition-colors hover:border-[#e88d72] hover:bg-[#e88d72] hover:text-[#1b1311]">View booking options <span class="ml-1">→</span></a>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#eae2da] bg-white p-12 text-center md:col-span-2 lg:col-span-3">
                        <h3 class="salon-serif text-xl text-[#1f2421]">No salons found</h3>
                        <p class="mt-2 text-sm text-[#5f6662]">Try a different search or check back when more salons are approved.</p>
                    </div>
                @endforelse
                @foreach ($branches as $branch)
                    <article class="salon-card group flex flex-col rounded-2xl p-6 salon-enter" style="animation-delay: {{ ($loop->index * 0.06) + 0.18 }}s">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#e88d72]">Branch location</p>
                                <h3 class="salon-serif mt-1.5 text-xl tracking-tight text-[#1f2421]">{{ $branch->branch_name }}</h3>
                                <p class="mt-0.5 text-xs text-[#5f6662]">{{ $branch->owner->salon_name }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Available</span>
                        </div>
                        <div class="mt-4 space-y-2 text-sm text-[#5f6662]">
                            <p class="flex items-center gap-2"><span class="text-[#e88d72]">⌖</span>{{ $branch->branch_address }}</p>
                            @if ($branch->branch_phone)
                                <p class="flex items-center gap-2"><span class="text-[#e88d72]">◌</span>{{ $branch->branch_phone }}</p>
                            @endif
                        </div>
                        <a href="{{ route('client.booking', [$branch->owner, 'branch_id' => $branch->id]) }}" class="mt-6 block w-full rounded-full border border-[#eae2da] bg-[#faf7f2] px-4 py-3 text-center text-xs font-bold text-[#0d211a] transition-colors hover:border-[#e88d72] hover:bg-[#e88d72] hover:text-[#1b1311]">View branch services <span class="ml-1">→</span></a>
                    </article>
                @endforeach
            </div>
        </section>
    </main>
</body>
</html>
