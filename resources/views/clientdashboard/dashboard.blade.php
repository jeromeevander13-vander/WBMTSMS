<!DOCTYPE html>
<html lang="en" class="bg-[#0b0e13]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - Salonify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-[#0b0e13] text-slate-100 antialiased" x-data="{ profileOpen: false }">
    <nav class="sticky top-0 z-40 border-b border-white/[0.07] bg-[#10141b]/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
            <a href="{{ route('client.dashboard') }}" class="flex items-center gap-3" aria-label="Salonify home">
                <x-salon-mark class="h-9 w-9" />
                <span class="text-sm font-bold tracking-[.14em] text-white">SALONIFY</span>
            </a>
            <div class="flex items-center gap-2 sm:gap-5">
                <a href="#my-bookings" class="hidden text-sm font-medium text-slate-400 transition-colors hover:text-white sm:block">My bookings</a>
                <a href="#salon-directory" class="hidden text-sm font-medium text-slate-400 transition-colors hover:text-white sm:block">Browse salons</a>
                <div class="relative" @click.outside="profileOpen = false">
                    <button type="button" @click="profileOpen = !profileOpen" class="flex items-center gap-2 rounded-lg px-2 py-2 text-sm font-medium text-slate-300 transition-colors hover:bg-slate-800 hover:text-white" aria-haspopup="true" :aria-expanded="profileOpen">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-cyan-400/10 text-xs font-bold text-cyan-200">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="hidden max-w-28 truncate sm:block">{{ auth()->user()->name }}</span>
                        <span class="text-slate-500" aria-hidden="true">⌄</span>
                    </button>
                    <div x-show="profileOpen" x-cloak class="absolute right-0 mt-2 w-56 rounded-xl border border-white/[0.08] bg-[#141922] p-2 shadow-2xl" role="menu">
                        <p class="px-3 py-2 text-xs text-slate-500">Signed in as {{ auth()->user()->email }}</p>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-400 transition-colors hover:bg-red-500/10">Sign out</button></form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl space-y-8 px-5 py-8 sm:px-8 lg:py-10">
        <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-cyan-400/15 bg-cyan-400/[0.07] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-cyan-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-cyan-300"></span>
                    Your beauty calendar
                </div>
                <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">Welcome back, {{ auth()->user()->name }}</h1>
                <p class="mt-1 text-sm text-slate-400">Manage your visits and find your next favorite salon.</p>
            </div>
            <a href="#salon-directory" class="inline-flex items-center justify-center gap-2 rounded-lg bg-cyan-400 px-4 py-2.5 text-xs font-bold text-slate-950 transition hover:bg-cyan-300">
                Explore salons <span aria-hidden="true">→</span>
            </a>
        </header>

        <section aria-label="Client overview" class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <a href="#salon-directory" class="group rounded-xl border border-cyan-400/15 bg-cyan-400/[0.06] p-4 transition hover:border-cyan-300/30 hover:bg-cyan-400/[0.09]">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-cyan-200/80">Discover</p>
                    <span class="rounded-md bg-cyan-400/10 p-1.5 text-cyan-300" aria-hidden="true">✦</span>
                </div>
                <p class="mt-4 text-lg font-semibold text-white">Book a service</p>
                <p class="mt-1 text-[11px] text-slate-400">Find a salon that fits your day <span class="ml-1 inline-block transition-transform group-hover:translate-x-1">→</span></p>
            </a>
            <article class="rounded-xl border border-white/[0.08] bg-[#141922] p-4">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-500">Upcoming bookings</p>
                    <span class="rounded-md bg-sky-400/10 p-1.5 text-sky-300" aria-hidden="true">◷</span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-white">{{ $upcomingBookings->count() }}</p>
                <p class="mt-1 text-[11px] text-slate-500">{{ $pendingBookings->count() > 0 ? $pendingBookings->count() . ' pending request(s)' : 'No pending requests' }}</p>
            </article>
            <article class="rounded-xl border border-white/[0.08] bg-[#141922] p-4">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-500">Salon locations</p>
                    <span class="rounded-md bg-cyan-400/10 p-1.5 text-cyan-300" aria-hidden="true">⌖</span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-white">{{ $salons->count() + $branches->count() }}</p>
                <p class="mt-1 text-[11px] text-slate-500">Available to book</p>
            </article>
        </section>

        <section id="my-bookings" class="scroll-mt-24" aria-labelledby="bookings-heading">
            <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-cyan-300">Your appointments</p>
                    <h2 id="bookings-heading" class="mt-1 text-xl font-semibold tracking-tight text-white">My bookings</h2>
                    <p class="mt-1 text-sm text-slate-400">Track requests waiting for salon approval and confirmed visits.</p>
                </div>
                <span class="text-sm text-slate-500">{{ $pendingBookings->count() + $upcomingBookings->count() }} total upcoming</span>
            </div>
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div class="rounded-xl border border-white/[0.08] bg-[#141922] p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-sm font-semibold text-white">Pending requests</h3>
                        <span class="rounded-full bg-amber-500/10 px-2.5 py-1 text-xs font-medium text-amber-300">{{ $pendingBookings->count() }}</span>
                    </div>
                    <div class="mt-5 space-y-3">
                        @forelse ($pendingBookings as $booking)
                            <article class="rounded-lg border border-white/[0.06] bg-[#0f131a] p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4 class="font-semibold text-white">{{ $booking->service_name }}</h4>
                                        <p class="mt-1 text-sm text-slate-400">{{ $booking->owner->salon_name }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full bg-amber-500/10 px-2 py-1 text-xs font-medium text-amber-300">Pending</span>
                                </div>
                                <p class="mt-4 text-xs text-slate-500">{{ $booking->appointment_date->format('M d, Y') }} at {{ date('g:i A', strtotime($booking->appointment_time)) }} · Stylist: {{ $booking->staff?->name ?? 'Any Stylist' }}</p>
                            </article>
                        @empty
                            <p class="rounded-lg border border-dashed border-white/[0.1] p-6 text-center text-sm text-slate-500">No pending booking requests.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-xl border border-white/[0.08] bg-[#141922] p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-sm font-semibold text-white">Confirmed upcoming</h3>
                        <span class="rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-300">{{ $upcomingBookings->count() }}</span>
                    </div>
                    <div class="mt-5 space-y-3">
                        @forelse ($upcomingBookings as $booking)
                            <article class="rounded-lg border border-white/[0.06] bg-[#0f131a] p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4 class="font-semibold text-white">{{ $booking->service_name }}</h4>
                                        <p class="mt-1 text-sm text-slate-400">{{ $booking->owner->salon_name }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full bg-emerald-500/10 px-2 py-1 text-xs font-medium text-emerald-300">Confirmed</span>
                                </div>
                                <p class="mt-4 text-xs text-slate-500">{{ $booking->appointment_date->format('M d, Y') }} at {{ date('g:i A', strtotime($booking->appointment_time)) }} · Stylist: {{ $booking->staff?->name ?? 'Any Stylist' }}</p>
                            </article>
                        @empty
                            <p class="rounded-lg border border-dashed border-white/[0.1] p-6 text-center text-sm text-slate-500">No confirmed upcoming appointments.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <section id="salon-directory" class="scroll-mt-24">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-cyan-300">Salon directory</p>
                    <h2 class="mt-1 text-xl font-semibold tracking-tight text-white">Find your next favorite place</h2>
                    <p class="mt-1 text-sm text-slate-400">Browse salons currently available for booking.</p>
                </div>
                <span class="text-sm text-slate-500">{{ $salons->count() + $branches->count() }} {{ Str::plural('location', $salons->count() + $branches->count()) }} found</span>
            </div>

            <form method="GET" action="{{ route('client.dashboard') }}" class="mb-6 flex items-center rounded-xl border border-white/[0.08] bg-[#141922] p-1.5 focus-within:ring-2 focus-within:ring-cyan-400/30">
                <label for="salon-search" class="sr-only">Search salons</label>
                <span class="pl-3 text-slate-500" aria-hidden="true">⌕</span>
                <input id="salon-search" name="search" value="{{ $search }}" placeholder="Search by salon name, location, or phone" class="min-w-0 flex-1 bg-transparent px-3 py-3 text-sm text-white placeholder-slate-500 focus:outline-none">
                <button type="submit" class="rounded-lg bg-cyan-400 px-4 py-2.5 text-sm font-semibold text-slate-950 transition-colors duration-200 hover:bg-cyan-300">Search salons</button>
                @if ($search !== '')
                    <a href="{{ route('client.dashboard') }}" class="px-3 py-2 text-sm font-medium text-slate-400 hover:text-white">Clear</a>
                @endif
            </form>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($salons as $salon)
                    <article class="group flex flex-col rounded-xl border border-white/[0.08] bg-[#141922] p-5 transition hover:border-cyan-300/25 hover:bg-[#171d27]">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="text-lg font-bold tracking-tight text-white">{{ $salon->salon_name }}</h3>
                            <span class="shrink-0 rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-400">Available</span>
                        </div>
                        <div class="mt-5 space-y-2 text-sm text-slate-400">
                            <p class="flex items-center gap-2"><span class="text-cyan-300">⌖</span>{{ $salon->salon_address ?: 'Location not provided' }}</p>
                            <p class="flex items-center gap-2"><span class="text-cyan-300">◌</span>{{ $salon->salon_phone ?: 'Phone not provided' }}</p>
                        </div>
                        <a href="{{ route('client.booking', $salon) }}" class="mt-6 block w-full rounded-lg border border-white/[0.08] bg-slate-800/80 px-4 py-3 text-center text-sm font-semibold text-slate-200 transition-colors hover:border-cyan-300/20 hover:bg-cyan-400 hover:text-slate-950">View booking options <span class="ml-1">→</span></a>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-white/[0.1] bg-[#141922] p-12 text-center md:col-span-2 lg:col-span-3">
                        <h3 class="text-lg font-semibold text-white">No salons found</h3>
                        <p class="mt-2 text-sm text-slate-400">Try a different search or check back when more salons are approved.</p>
                    </div>
                @endforelse
                @foreach ($branches as $branch)
                    <article class="group flex flex-col rounded-xl border border-white/[0.08] bg-[#141922] p-5 transition hover:border-cyan-300/25 hover:bg-[#171d27]">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-cyan-300">Branch location</p>
                                <h3 class="mt-2 text-lg font-bold tracking-tight text-white">{{ $branch->branch_name }}</h3>
                                <p class="mt-1 text-xs text-slate-500">{{ $branch->owner->salon_name }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-400">Available</span>
                        </div>
                        <div class="mt-5 space-y-2 text-sm text-slate-400">
                            <p class="flex items-center gap-2"><span class="text-cyan-300">⌖</span>{{ $branch->branch_address }}</p>
                            @if ($branch->branch_phone)
                                <p class="flex items-center gap-2"><span class="text-cyan-300">◌</span>{{ $branch->branch_phone }}</p>
                            @endif
                        </div>
                        <a href="{{ route('client.booking', [$branch->owner, 'branch_id' => $branch->id]) }}" class="mt-6 block w-full rounded-lg border border-white/[0.08] bg-slate-800/80 px-4 py-3 text-center text-sm font-semibold text-slate-200 transition-colors hover:border-cyan-300/20 hover:bg-cyan-400 hover:text-slate-950">View branch services <span class="ml-1">→</span></a>
                    </article>
                @endforeach
            </div>
        </section>
    </main>
</body>
</html>
