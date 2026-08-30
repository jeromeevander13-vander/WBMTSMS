<!DOCTYPE html>
<html lang="en" class="bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - Salonify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased" x-data="{ profileOpen: false }">
    <nav class="sticky top-0 z-40 border-b border-slate-800 bg-slate-950/80 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
            <a href="{{ route('client.dashboard') }}" class="flex items-center gap-3" aria-label="Salonify home">

                <span class="text-lg font-bold tracking-tight text-white">Salonify</span>
            </a>
            <div class="flex items-center gap-2 sm:gap-5">
                <a href="#my-bookings" class="hidden text-sm font-medium text-slate-400 transition-colors hover:text-white sm:block">My bookings</a>
                <a href="#salon-directory" class="hidden text-sm font-medium text-slate-400 transition-colors hover:text-white sm:block">Favorites</a>
                <div class="relative" @click.outside="profileOpen = false">
                    <button type="button" @click="profileOpen = !profileOpen" class="flex items-center gap-2 rounded-lg px-2 py-2 text-sm font-medium text-slate-300 transition-colors hover:bg-slate-800 hover:text-white" aria-haspopup="true" :aria-expanded="profileOpen">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-violet-500/20 text-xs font-bold text-violet-200">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="hidden max-w-28 truncate sm:block">{{ auth()->user()->name }}</span>
                        <span class="text-slate-500" aria-hidden="true">⌄</span>
                    </button>
                    <div x-show="profileOpen" x-cloak class="absolute right-0 mt-2 w-48 rounded-xl border border-slate-800 bg-slate-900 p-2 shadow-2xl" role="menu">
                        <p class="px-3 py-2 text-xs text-slate-500">Signed in as {{ auth()->user()->email }}</p>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-400 transition-colors hover:bg-red-500/10">Sign out</button></form>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="hidden rounded-lg bg-red-500/10 px-3 py-2 text-sm font-semibold text-red-400 transition-colors hover:bg-red-500/20 md:block">Sign out</button></form>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-5 py-10 sm:px-8 lg:py-14">
        <header class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-pink-300">Your beauty calendar</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">Welcome, {{ auth()->user()->name }}</h1>
            <p class="mt-2 max-w-xl text-sm leading-6 text-slate-400">Find a space that fits your mood, your schedule, and the way you want to feel.</p>
        </header>

        <section aria-label="Client overview" class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <a href="#salon-directory" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-pink-600 to-rose-500 p-6 transition-all duration-200 ease-in-out hover:-translate-y-1 hover:shadow-lg hover:shadow-pink-500/25">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 text-2xl text-white">✦</span>
                <p class="mt-8 text-sm font-medium text-pink-100">Ready when you are</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-white">Book a service</h2>
                <span class="mt-5 inline-flex items-center text-sm font-semibold text-white">Explore salons <span class="ml-2 transition-transform group-hover:translate-x-1">→</span></span>
            </a>
            <article class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <p class="text-sm font-medium text-slate-400">Upcoming bookings</p>
                <p class="mt-6 text-4xl font-bold tracking-tight text-white">{{ $upcomingBookings->count() }}</p>
                <p class="mt-2 text-xs text-slate-500">{{ $pendingBookings->count() > 0 ? $pendingBookings->count() . ' pending request(s)' : 'No pending requests' }}</p>
            </article>
            <article class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <p class="text-sm font-medium text-slate-400">Loyalty points</p>
                <p class="mt-6 text-4xl font-bold tracking-tight text-amber-300">0</p>
                <p class="mt-2 text-xs text-slate-500">Earn points with every visit</p>
            </article>
        </section>

        <section id="my-bookings" class="mt-14 scroll-mt-24" aria-labelledby="bookings-heading">
            <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-violet-300">Your appointments</p>
                    <h2 id="bookings-heading" class="mt-2 text-2xl font-bold tracking-tight text-white">My bookings</h2>
                    <p class="mt-1 text-sm text-slate-400">Track requests waiting for salon approval and confirmed visits.</p>
                </div>
                <span class="text-sm text-slate-500">{{ $pendingBookings->count() + $upcomingBookings->count() }} total upcoming</span>
            </div>
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="rounded-2xl border border-amber-400/20 bg-slate-900 p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-base font-semibold text-white">Pending requests</h3>
                        <span class="rounded-full bg-amber-500/10 px-2.5 py-1 text-xs font-medium text-amber-300">{{ $pendingBookings->count() }}</span>
                    </div>
                    <div class="mt-5 space-y-3">
                        @forelse ($pendingBookings as $booking)
                            <article class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4 class="font-semibold text-white">{{ $booking->service_name }}</h4>
                                        <p class="mt-1 text-sm text-slate-400">{{ $booking->owner->salon_name }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full bg-amber-500/10 px-2 py-1 text-xs font-medium text-amber-300">Pending</span>
                                </div>
                                <p class="mt-4 text-xs text-slate-500">{{ $booking->appointment_date->format('M d, Y') }} at {{ date('g:i A', strtotime($booking->appointment_time)) }}</p>
                            </article>
                        @empty
                            <p class="rounded-xl border border-dashed border-slate-700 p-6 text-center text-sm text-slate-500">No pending booking requests.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-emerald-400/20 bg-slate-900 p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-base font-semibold text-white">Confirmed upcoming</h3>
                        <span class="rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-300">{{ $upcomingBookings->count() }}</span>
                    </div>
                    <div class="mt-5 space-y-3">
                        @forelse ($upcomingBookings as $booking)
                            <article class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4 class="font-semibold text-white">{{ $booking->service_name }}</h4>
                                        <p class="mt-1 text-sm text-slate-400">{{ $booking->owner->salon_name }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full bg-emerald-500/10 px-2 py-1 text-xs font-medium text-emerald-300">Confirmed</span>
                                </div>
                                <p class="mt-4 text-xs text-slate-500">{{ $booking->appointment_date->format('M d, Y') }} at {{ date('g:i A', strtotime($booking->appointment_time)) }}</p>
                            </article>
                        @empty
                            <p class="rounded-xl border border-dashed border-slate-700 p-6 text-center text-sm text-slate-500">No confirmed upcoming appointments.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <section id="salon-directory" class="mt-14 scroll-mt-24">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-pink-300">Salon directory</p>
                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-white">Find your next favorite place</h2>
                    <p class="mt-1 text-sm text-slate-400">Browse salons currently available for booking.</p>
                </div>
                <span class="text-sm text-slate-500">{{ $salons->count() }} {{ Str::plural('salon', $salons->count()) }} found</span>
            </div>

            <form method="GET" action="{{ route('client.dashboard') }}" class="mb-8 flex items-center rounded-xl border border-slate-800 bg-slate-900 p-1.5 focus-within:ring-2 focus-within:ring-pink-500/50">
                <label for="salon-search" class="sr-only">Search salons</label>
                <span class="pl-3 text-slate-500" aria-hidden="true">⌕</span>
                <input id="salon-search" name="search" value="{{ $search }}" placeholder="Search by salon name, location, or phone" class="min-w-0 flex-1 bg-transparent px-3 py-3 text-sm text-white placeholder-slate-500 focus:outline-none">
                <button type="submit" class="rounded-lg bg-pink-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-pink-500">Search salons</button>
                @if ($search !== '')
                    <a href="{{ route('client.dashboard') }}" class="px-3 py-2 text-sm font-medium text-slate-400 hover:text-white">Clear</a>
                @endif
            </form>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($salons as $salon)
                    <article class="group flex flex-col rounded-xl border border-slate-800 bg-slate-900 p-6 transition-all duration-200 ease-in-out hover:-translate-y-1 hover:border-pink-500/40 hover:shadow-xl hover:shadow-pink-950/20">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="text-lg font-bold tracking-tight text-white">{{ $salon->salon_name }}</h3>
                            <span class="shrink-0 rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-400">Available</span>
                        </div>
                        <div class="mt-6 space-y-2 text-sm text-slate-400">
                            <p class="flex items-center gap-2"><span class="text-pink-300">⌖</span>{{ $salon->salon_address ?: 'Location not provided' }}</p>
                            <p class="flex items-center gap-2"><span class="text-pink-300">◌</span>{{ $salon->salon_phone ?: 'Phone not provided' }}</p>
                        </div>
                        <a href="{{ route('client.booking', $salon) }}" class="mt-7 block w-full rounded-lg bg-slate-800 px-4 py-3 text-center text-sm font-semibold text-slate-200 transition-colors duration-200 hover:bg-pink-600 hover:text-white">View booking options <span class="ml-1">→</span></a>
                    </article>
                @empty
                    <div class="md:col-span-2 lg:col-span-3 rounded-xl border border-dashed border-slate-700 bg-slate-900 p-12 text-center">
                        <h3 class="text-lg font-semibold text-white">No salons found</h3>
                        <p class="mt-2 text-sm text-slate-400">Try a different search or check back when more salons are approved.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </main>
</body>
</html>
