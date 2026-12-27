<x-tenant-layout title="Salon Dashboard">
    @php
        $isOwner = auth()->user()?->role === 'salon_owner';
        $weeklyRevenueMax = max((float) $weeklyRevenue->max('value'), 1);
    @endphp

    <div class="space-y-6">
        <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end salon-enter">
            <div>
                <div class="mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#0d211a]/15 bg-[#0d211a]/5 px-3 py-1 text-[10px] font-semibold uppercase tracking-[.16em] text-[#0d211a]">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Salon operations live
                </div>
                <h2 class="salon-serif text-2xl tracking-tight text-[#1f2421] sm:text-3xl">Welcome back, {{ auth()->user()->name }}</h2>
                <p class="mt-1 text-sm text-[#5f6662]">Here is what is happening at {{ auth()->user()->salon_name ?? 'your salon' }} today.</p>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('tenant.online-bookings') }}" class="inline-flex items-center gap-2 rounded-full border border-[#eae2da] bg-white px-4 py-2.5 text-xs font-semibold text-[#1f2421] transition hover:border-[#e88d72]/60 hover:bg-[#faf7f2]">
                    <svg class="h-4 w-4 text-[#d9785c]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z"/></svg>
                    View bookings
                </a>
                <a href="{{ route('tenant.pos') }}" class="salon-cta inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-xs font-bold">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3h12a2 2 0 0 1 2 2v14H4V5a2 2 0 0 1 2-2Zm2 4h8M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01"/></svg>
                    Open POS
                </a>
            </div>
        </section>

        @if (($pendingAppointmentsCount ?? 0) > 0)
            <section class="flex flex-col justify-between gap-3 rounded-2xl border border-[#e88d72]/45 bg-[#ffc0af]/20 p-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-[#d9785c] shadow-xs">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-[#1f2421]">{{ $pendingAppointmentsCount }} booking {{ Str::plural('request', $pendingAppointmentsCount) }} awaiting confirmation</p>
                        <p class="mt-0.5 text-xs text-[#5f6662]">Review the requests and confirm your upcoming schedule.</p>
                    </div>
                </div>
                <a href="{{ route('tenant.online-bookings') }}" class="shrink-0 rounded-full bg-[#0d211a] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#163329]">Review bookings <span aria-hidden="true">&rarr;</span></a>
            </section>
        @endif

        <section aria-label="Today's salon performance" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 salon-enter salon-enter-delay-1">
            <article class="salon-card rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662]">Today's revenue</p>
                    <span class="rounded-xl bg-[#0d211a]/5 p-2 text-[#0d211a]"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.66 0-3 .9-3 2s1.34 2 3 2 3 .9 3 2-1.34 2-3 2m0-8c1.1 0 2.08.4 2.6 1M12 8V7m0 1v8m0 0v1m0-1c-1.1 0-2.08-.4-2.6-1M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></span>
                </div>
                <p class="salon-serif mt-4 text-3xl tracking-tight text-[#1f2421]">&#8369;{{ number_format((float) $todayRevenue, 2) }}</p>
                <p class="mt-1 text-xs text-[#5f6662]">{{ ($todaySalesCount ?? 0) > 0 ? $todaySalesCount . ' transactions today' : 'No sales recorded today' }}</p>
            </article>

            <article class="salon-card rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662]">Appointments today</p>
                    <span class="rounded-xl bg-[#ffc0af]/30 p-2 text-[#d9785c]"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z"/></svg></span>
                </div>
                <p class="salon-serif mt-4 text-3xl tracking-tight text-[#1f2421]">{{ $todayAppointmentsCount }}</p>
                <p class="mt-1 text-xs text-[#5f6662]">{{ $waitingQueueCount }} {{ Str::plural('client', $waitingQueueCount) }} currently in queue</p>
            </article>

            <article class="salon-card rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662]">Completed services</p>
                    <span class="rounded-xl bg-emerald-50 p-2 text-emerald-700"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 12 2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></span>
                </div>
                <p class="salon-serif mt-4 text-3xl tracking-tight text-[#1f2421]">{{ $completedServicesCount }}</p>
                <p class="mt-1 text-xs text-[#5f6662]">Clients served today</p>
            </article>

            <article class="salon-card rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662]">Salon team</p>
                    <span class="rounded-xl bg-[#704653]/10 p-2 text-[#704653]"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-3v6m3-3h-6"/></svg></span>
                </div>
                <p class="salon-serif mt-4 text-3xl tracking-tight text-[#1f2421]">{{ $staffCount }}</p>
                <p class="mt-1 text-xs text-[#5f6662]">{{ $servicesCount }} services in your menu</p>
            </article>
        </section>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-[minmax(0,1.65fr)_minmax(290px,0.9fr)] salon-enter salon-enter-delay-2">
            <section class="salon-card rounded-2xl p-5 sm:p-6" aria-labelledby="revenue-chart-heading">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 id="revenue-chart-heading" class="salon-serif text-lg text-[#1f2421]">Revenue overview</h3>
                        <p class="mt-0.5 text-xs text-[#5f6662]">Daily sales for the last 7 days</p>
                    </div>
                    <a href="{{ route('tenant.reports') }}" class="text-xs font-semibold text-[#0d211a] underline decoration-[#e88d72] decoration-2 underline-offset-4 transition hover:text-[#d9785c]">View reports <span aria-hidden="true">&rarr;</span></a>
                </div>
                <div class="mt-6 grid h-48 grid-cols-7 items-end gap-2 border-b border-l border-[#eae2da] px-2 pb-0 sm:gap-4" role="img" aria-label="Bar chart showing daily salon revenue for the last seven days">
                    @foreach ($weeklyRevenue as $day)
                        @php
                            $barHeight = $day['value'] > 0 ? max(8, ($day['value'] / $weeklyRevenueMax) * 100) : 3;
                        @endphp
                        <div class="flex h-full min-w-0 flex-col items-center justify-end gap-2">
                            <span class="sr-only">{{ $day['label'] }}: &#8369;{{ number_format($day['value'], 2) }}</span>
                            <div class="salon-bar-grow w-full max-w-10 rounded-t-lg bg-gradient-to-t from-[#e88d72] to-[#ffc0af] transition-all duration-200 hover:from-[#d9785c] hover:to-[#e88d72]" style="height: {{ $barHeight }}%; animation-delay: {{ $loop->index * 45 }}ms;" title="{{ $day['label'] }}: &#8369;{{ number_format($day['value'], 2) }}"></div>
                            <span class="pb-2 text-[10px] font-medium text-[#5f6662]">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
                <p class="mt-3 text-right text-[11px] text-[#5f6662]">Amounts reflect recorded POS sales.</p>
            </section>

            <section class="salon-card rounded-2xl p-5 sm:p-6" aria-labelledby="team-heading">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 id="team-heading" class="salon-serif text-lg text-[#1f2421]">Your salon team</h3>
                        <p class="mt-0.5 text-xs text-[#5f6662]">{{ $staffCount }} {{ Str::plural('staff member', $staffCount) }} registered</p>
                    </div>
                    @if ($isOwner)
                        <a href="{{ route('tenant.staff') }}" class="rounded-full border border-[#eae2da] bg-[#faf7f2] px-3 py-1.5 text-[11px] font-semibold text-[#1f2421] transition hover:border-[#e88d72]/60 hover:bg-white">Manage staff</a>
                    @endif
                </div>
                <div class="mt-4 divide-y divide-[#eae2da]">
                    @forelse ($staffMembers->take(5) as $member)
                        <div class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                            @if ($member->photo_path)
                                <img src="{{ asset('storage/' . $member->photo_path) }}" alt="" class="h-9 w-9 rounded-full border border-[#eae2da] object-cover">
                            @else
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#0d211a] text-xs font-semibold text-[#ffc0af]">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                            @endif
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-xs font-semibold text-[#1f2421]">{{ $member->name }}</span>
                                <span class="mt-0.5 block truncate text-[11px] text-[#5f6662]">{{ $member->position ?: 'Stylist' }}</span>
                            </span>
                            <span class="flex items-center gap-1.5 text-[10px] font-medium text-[#5f6662]"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Team</span>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-[#eae2da] bg-[#faf7f2] px-4 py-8 text-center">
                            <p class="text-xs font-semibold text-[#1f2421]">No staff profiles yet</p>
                            <p class="mt-1 text-[11px] text-[#5f6662]">Add your stylists to manage your salon team.</p>
                            @if ($isOwner)
                                <a href="{{ route('tenant.staff') }}" class="salon-cta mt-3 inline-flex rounded-full px-4 py-2 text-[11px] font-bold">Add staff</a>
                            @endif
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2 salon-enter salon-enter-delay-3">
            <section class="salon-card rounded-2xl p-5 sm:p-6" aria-labelledby="appointments-heading">
                <div class="flex items-center justify-between gap-3 border-b border-[#eae2da] pb-3.5">
                    <div>
                        <h3 id="appointments-heading" class="salon-serif text-lg text-[#1f2421]">Upcoming appointments</h3>
                        <p class="mt-0.5 text-xs text-[#5f6662]">Your next client bookings</p>
                    </div>
                    <a href="{{ route('tenant.online-bookings') }}" class="text-xs font-semibold text-[#0d211a] underline decoration-[#e88d72] decoration-2 underline-offset-4 transition hover:text-[#d9785c]">All bookings <span aria-hidden="true">&rarr;</span></a>
                </div>
                <div class="mt-1 divide-y divide-[#eae2da]">
                    @forelse ($upcomingAppointments as $appointment)
                        <article class="flex items-center justify-between gap-3 py-3.5">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#ffc0af]/30 text-xs font-bold text-[#0d211a]">{{ $appointment->appointment_date->format('d') }}</span>
                                <span class="min-w-0">
                                    <span class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#1f2421]">
                                        {{ $appointment->client?->name ?? 'Online Client' }}
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $appointment->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700' : ($appointment->status === 'pending' ? 'bg-[#ffc0af]/35 text-[#704653]' : 'bg-[#faf7f2] text-[#5f6662]') }}">{{ ucfirst($appointment->status) }}</span>
                                    </span>
                                    <span class="mt-1 block truncate text-[11px] text-[#5f6662]">{{ $appointment->service_name }} <span class="text-[#eae2da]">&middot;</span> {{ $appointment->staff?->name ?? 'Any stylist' }}</span>
                                </span>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-xs font-semibold text-[#1f2421]">{{ date('g:i A', strtotime($appointment->appointment_time)) }}</p>
                                <p class="mt-0.5 text-[10px] text-[#5f6662]">{{ $appointment->appointment_date->format('M j') }}</p>
                            </div>
                        </article>
                    @empty
                        <p class="py-8 text-center text-xs text-[#5f6662]">No upcoming appointments scheduled.</p>
                    @endforelse
                </div>
            </section>

            <section class="salon-card rounded-2xl p-5 sm:p-6" aria-labelledby="sales-heading">
                <div class="flex items-center justify-between gap-3 border-b border-[#eae2da] pb-3.5">
                    <div>
                        <h3 id="sales-heading" class="salon-serif text-lg text-[#1f2421]">Recent sales</h3>
                        <p class="mt-0.5 text-xs text-[#5f6662]">POS transactions recorded today</p>
                    </div>
                    <a href="{{ route('tenant.reports') }}" class="text-xs font-semibold text-[#0d211a] underline decoration-[#e88d72] decoration-2 underline-offset-4 transition hover:text-[#d9785c]">Sales report <span aria-hidden="true">&rarr;</span></a>
                </div>
                <div class="mt-1 divide-y divide-[#eae2da]">
                    @forelse ($recentSales as $sale)
                        <div class="flex items-center justify-between gap-3 py-3.5">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-[#1f2421]">Sale #{{ $sale->id }}</p>
                                <p class="mt-1 truncate text-[11px] text-[#5f6662]">{{ $sale->cashier?->name ?? 'Salon team' }} <span class="text-[#eae2da]">&middot;</span> {{ $sale->created_at->format('g:i A') }}</p>
                            </div>
                            <p class="shrink-0 text-sm font-bold text-[#0d211a]">&#8369;{{ number_format((float) $sale->total, 2) }}</p>
                        </div>
                    @empty
                        <div class="py-8 text-center">
                            <p class="text-xs text-[#5f6662]">No sales recorded today yet.</p>
                            <a href="{{ route('tenant.pos') }}" class="mt-2 inline-flex text-xs font-semibold text-[#0d211a] underline decoration-[#e88d72] decoration-2 underline-offset-4 hover:text-[#d9785c]">Open POS <span class="ml-1" aria-hidden="true">&rarr;</span></a>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-tenant-layout>
