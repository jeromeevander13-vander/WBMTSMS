<x-tenant-layout title="Salon Dashboard">
    @php
        $isOwner = auth()->user()?->role === 'salon_owner';
        $weeklyRevenueMax = max((float) $weeklyRevenue->max('value'), 1);
    @endphp

    <div class="space-y-5">
        <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-emerald-400/15 bg-emerald-400/[0.07] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-emerald-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Salon operations live
                </div>
                <h2 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">Welcome back, {{ auth()->user()->name }}</h2>
                <p class="mt-1 text-sm text-slate-400">Here is what is happening at {{ auth()->user()->salon_name ?? 'your salon' }} today.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('tenant.online-bookings') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-slate-800/80 px-3.5 py-2.5 text-xs font-semibold text-slate-200 transition hover:border-cyan-300/30 hover:bg-slate-800 hover:text-white">
                    <svg class="h-4 w-4 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z"/></svg>
                    View bookings
                </a>
                <a href="{{ route('tenant.pos') }}" class="inline-flex items-center gap-2 rounded-lg bg-cyan-400 px-3.5 py-2.5 text-xs font-bold text-slate-950 transition hover:bg-cyan-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3h12a2 2 0 0 1 2 2v14H4V5a2 2 0 0 1 2-2Zm2 4h8M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01"/></svg>
                    Open POS
                </a>
            </div>
        </section>

        @if (($pendingAppointmentsCount ?? 0) > 0)
            <section class="flex flex-col justify-between gap-3 rounded-xl border border-amber-400/20 bg-amber-400/[0.07] p-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-300/10 text-amber-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-amber-100">{{ $pendingAppointmentsCount }} booking {{ Str::plural('request', $pendingAppointmentsCount) }} awaiting confirmation</p>
                        <p class="mt-0.5 text-xs text-amber-200/60">Review the requests and confirm your upcoming schedule.</p>
                    </div>
                </div>
                <a href="{{ route('tenant.online-bookings') }}" class="shrink-0 rounded-lg bg-amber-300 px-3.5 py-2 text-xs font-bold text-slate-950 transition hover:bg-amber-200">Review bookings <span aria-hidden="true">&rarr;</span></a>
            </section>
        @endif

        <section aria-label="Today's salon performance" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-xl border border-white/[0.08] bg-[#141922] p-4">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-500">Today's revenue</p>
                    <span class="rounded-md bg-emerald-400/10 p-1.5 text-emerald-300"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.66 0-3 .9-3 2s1.34 2 3 2 3 .9 3 2-1.34 2-3 2m0-8c1.1 0 2.08.4 2.6 1M12 8V7m0 1v8m0 0v1m0-1c-1.1 0-2.08-.4-2.6-1M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-white">&#8369;{{ number_format((float) $todayRevenue, 2) }}</p>
                <p class="mt-1 text-[11px] text-slate-500">{{ ($todaySalesCount ?? 0) > 0 ? $todaySalesCount . ' transactions today' : 'No sales recorded today' }}</p>
            </article>

            <article class="rounded-xl border border-white/[0.08] bg-[#141922] p-4">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-500">Appointments today</p>
                    <span class="rounded-md bg-sky-400/10 p-1.5 text-sky-300"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z"/></svg></span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-white">{{ $todayAppointmentsCount }}</p>
                <p class="mt-1 text-[11px] text-slate-500">{{ $waitingQueueCount }} {{ Str::plural('client', $waitingQueueCount) }} currently in queue</p>
            </article>

            <article class="rounded-xl border border-white/[0.08] bg-[#141922] p-4">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-500">Completed services</p>
                    <span class="rounded-md bg-teal-400/10 p-1.5 text-teal-300"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 12 2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-white">{{ $completedServicesCount }}</p>
                <p class="mt-1 text-[11px] text-slate-500">Clients served today</p>
            </article>

            <article class="rounded-xl border border-white/[0.08] bg-[#141922] p-4">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-500">Salon team</p>
                    <span class="rounded-md bg-indigo-400/10 p-1.5 text-indigo-300"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-3v6m3-3h-6"/></svg></span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-white">{{ $staffCount }}</p>
                <p class="mt-1 text-[11px] text-slate-500">{{ $servicesCount }} services in your menu</p>
            </article>
        </section>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-[minmax(0,1.65fr)_minmax(290px,0.9fr)]">
            <section class="rounded-xl border border-white/[0.08] bg-[#141922] p-4 sm:p-5" aria-labelledby="revenue-chart-heading">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 id="revenue-chart-heading" class="text-sm font-semibold text-white">Revenue overview</h3>
                        <p class="mt-1 text-xs text-slate-500">Daily sales for the last 7 days</p>
                    </div>
                    <a href="{{ route('tenant.reports') }}" class="text-xs font-medium text-cyan-300 transition hover:text-cyan-200">View reports <span aria-hidden="true">&rarr;</span></a>
                </div>
                <div class="mt-5 grid h-44 grid-cols-7 items-end gap-2 border-b border-l border-white/[0.07] px-2 pb-0 sm:gap-4" role="img" aria-label="Bar chart showing daily salon revenue for the last seven days">
                    @foreach ($weeklyRevenue as $day)
                        @php
                            $barHeight = $day['value'] > 0 ? max(8, ($day['value'] / $weeklyRevenueMax) * 100) : 3;
                        @endphp
                        <div class="flex h-full min-w-0 flex-col items-center justify-end gap-2">
                            <span class="sr-only">{{ $day['label'] }}: &#8369;{{ number_format($day['value'], 2) }}</span>
                            <div class="w-full max-w-10 rounded-t-md bg-gradient-to-t from-cyan-500/60 to-cyan-300 transition hover:from-cyan-400 hover:to-cyan-200" style="height: {{ $barHeight }}%" title="{{ $day['label'] }}: &#8369;{{ number_format($day['value'], 2) }}"></div>
                            <span class="pb-2 text-[10px] text-slate-500">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
                <p class="mt-3 text-right text-[10px] text-slate-500">Amounts reflect recorded POS sales.</p>
            </section>

            <section class="rounded-xl border border-white/[0.08] bg-[#141922] p-4 sm:p-5" aria-labelledby="team-heading">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 id="team-heading" class="text-sm font-semibold text-white">Your salon team</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ $staffCount }} {{ Str::plural('staff member', $staffCount) }} registered</p>
                    </div>
                    @if ($isOwner)
                        <a href="{{ route('tenant.staff') }}" class="rounded-lg border border-white/10 px-2.5 py-1.5 text-[11px] font-semibold text-slate-300 transition hover:bg-slate-800 hover:text-white">Manage staff</a>
                    @endif
                </div>
                <div class="mt-4 divide-y divide-white/[0.06]">
                    @forelse ($staffMembers->take(5) as $member)
                        <div class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                            @if ($member->photo_path)
                                <img src="{{ asset('storage/' . $member->photo_path) }}" alt="" class="h-9 w-9 rounded-full border border-white/10 object-cover">
                            @else
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-indigo-400/30 to-cyan-400/20 text-xs font-semibold text-cyan-100">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                            @endif
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-xs font-semibold text-slate-200">{{ $member->name }}</span>
                                <span class="mt-0.5 block truncate text-[10px] text-slate-500">{{ $member->position ?: 'Stylist' }}</span>
                            </span>
                            <span class="flex items-center gap-1.5 text-[10px] text-slate-500"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>Team</span>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-white/10 px-4 py-8 text-center">
                            <p class="text-xs font-medium text-slate-300">No staff profiles yet</p>
                            <p class="mt-1 text-[11px] text-slate-500">Add your stylists to manage your salon team.</p>
                            @if ($isOwner)
                                <a href="{{ route('tenant.staff') }}" class="mt-3 inline-flex rounded-lg bg-emerald-400 px-3 py-2 text-[11px] font-bold text-slate-950 hover:bg-emerald-300">Add staff</a>
                            @endif
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
            <section class="rounded-xl border border-white/[0.08] bg-[#141922] p-4 sm:p-5" aria-labelledby="appointments-heading">
                <div class="flex items-center justify-between gap-3 border-b border-white/[0.07] pb-3">
                    <div>
                        <h3 id="appointments-heading" class="text-sm font-semibold text-white">Upcoming appointments</h3>
                        <p class="mt-1 text-xs text-slate-500">Your next client bookings</p>
                    </div>
                    <a href="{{ route('tenant.online-bookings') }}" class="text-xs font-medium text-cyan-300 transition hover:text-cyan-200">All bookings <span aria-hidden="true">&rarr;</span></a>
                </div>
                <div class="mt-1 divide-y divide-white/[0.06]">
                    @forelse ($upcomingAppointments as $appointment)
                        <article class="flex items-center justify-between gap-3 py-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-400/10 text-[10px] font-bold text-sky-200">{{ $appointment->appointment_date->format('d') }}</span>
                                <span class="min-w-0">
                                    <span class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-200">
                                        {{ $appointment->client?->name ?? 'Online Client' }}
                                        <span class="rounded-full px-1.5 py-0.5 text-[9px] font-semibold {{ $appointment->status === 'confirmed' ? 'bg-emerald-400/10 text-emerald-300' : ($appointment->status === 'pending' ? 'bg-amber-400/10 text-amber-300' : 'bg-slate-700 text-slate-300') }}">{{ ucfirst($appointment->status) }}</span>
                                    </span>
                                    <span class="mt-1 block truncate text-[10px] text-slate-500">{{ $appointment->service_name }} <span class="text-slate-600">&middot;</span> {{ $appointment->staff?->name ?? 'Any stylist' }}</span>
                                </span>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-[11px] font-semibold text-slate-200">{{ date('g:i A', strtotime($appointment->appointment_time)) }}</p>
                                <p class="mt-0.5 text-[10px] text-slate-500">{{ $appointment->appointment_date->format('M j') }}</p>
                            </div>
                        </article>
                    @empty
                        <p class="py-8 text-center text-xs text-slate-500">No upcoming appointments scheduled.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-xl border border-white/[0.08] bg-[#141922] p-4 sm:p-5" aria-labelledby="sales-heading">
                <div class="flex items-center justify-between gap-3 border-b border-white/[0.07] pb-3">
                    <div>
                        <h3 id="sales-heading" class="text-sm font-semibold text-white">Recent sales</h3>
                        <p class="mt-1 text-xs text-slate-500">POS transactions recorded today</p>
                    </div>
                    <a href="{{ route('tenant.reports') }}" class="text-xs font-medium text-cyan-300 transition hover:text-cyan-200">Sales report <span aria-hidden="true">&rarr;</span></a>
                </div>
                <div class="mt-1 divide-y divide-white/[0.06]">
                    @forelse ($recentSales as $sale)
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-slate-200">Sale #{{ $sale->id }}</p>
                                <p class="mt-1 truncate text-[10px] text-slate-500">{{ $sale->cashier?->name ?? 'Salon team' }} <span class="text-slate-600">&middot;</span> {{ $sale->created_at->format('g:i A') }}</p>
                            </div>
                            <p class="shrink-0 text-sm font-semibold text-emerald-300">&#8369;{{ number_format((float) $sale->total, 2) }}</p>
                        </div>
                    @empty
                        <div class="py-8 text-center">
                            <p class="text-xs text-slate-400">No sales recorded today yet.</p>
                            <a href="{{ route('tenant.pos') }}" class="mt-2 inline-flex text-[11px] font-semibold text-cyan-300 hover:text-cyan-200">Open POS <span class="ml-1" aria-hidden="true">&rarr;</span></a>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-tenant-layout>
