<x-staff-layout title="Dashboard">
    <div class="space-y-8">
        <section aria-labelledby="pulse-heading">
            <div class="mb-4 flex items-end justify-between gap-4">
                <div>
                    <h2 id="pulse-heading" class="text-base font-semibold text-white">The pulse</h2>
                    <p class="mt-1 text-sm text-slate-500">Your key numbers for today.</p>
                </div>
                <span class="hidden text-xs font-medium text-slate-500 sm:block">{{ now()->format('D, M j, Y') }}</span>
            </div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <article class="rounded-xl border border-slate-800/50 bg-slate-900 p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Today's appointments</p>
                    <p class="mt-5 text-3xl font-semibold tracking-tight text-emerald-300">{{ $todayAppointments->count() }}</p>
                    <p class="mt-2 text-xs text-slate-500">{{ $todayAppointments->count() > 0 ? 'Confirmed visits today' : 'No visits scheduled' }}</p>
                </article>
                <article class="rounded-xl border border-slate-800/50 bg-slate-900 p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Completed services</p>
                    <p class="mt-5 text-3xl font-semibold tracking-tight text-cyan-300">{{ $completedServices }}</p>
                    <p class="mt-2 text-xs text-slate-500">{{ $completedServices > 0 ? 'Services completed today' : 'No completed services yet' }}</p>
                </article>
                <article class="rounded-xl border border-emerald-400/20 bg-slate-900 p-6 shadow-lg shadow-emerald-950/20">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">My status</p>
                    <div class="mt-5 flex items-center gap-3">
                        <span class="relative flex h-3 w-3" aria-hidden="true"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span><span class="relative inline-flex h-3 w-3 rounded-full bg-emerald-400"></span></span>
                        <p class="text-xl font-semibold tracking-tight text-emerald-300">Available</p>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Ready to serve clients</p>
                </article>
            </div>
        </section>

        <section aria-labelledby="schedule-heading" class="rounded-xl border border-slate-800/50 bg-slate-900 p-6 sm:p-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 id="schedule-heading" class="text-xl font-semibold text-white">Upcoming schedule</h2>
                    <p class="mt-1 text-sm text-slate-500">Confirmed client bookings for your salon.</p>
                </div>
                <a href="{{ route('tenant.online-bookings') }}" class="inline-flex items-center text-sm font-medium text-cyan-300 transition-colors hover:text-cyan-200">Manage online bookings <span class="ml-1" aria-hidden="true">↗</span></a>
            </div>
            <div class="mt-8 space-y-3">
                @forelse ($upcomingAppointments as $appointment)
                    <div class="flex flex-col justify-between gap-2 rounded-lg border border-slate-800 bg-slate-950/70 p-4 sm:flex-row sm:items-center">
                        <div>
                            <p class="font-semibold text-white">{{ $appointment->client->name }}</p>
                            <p class="mt-1 text-sm text-cyan-300">{{ $appointment->service_name }}</p>
                        </div>
                        <span class="text-sm text-slate-300">{{ $appointment->appointment_date->format('M d') }} · {{ date('g:i A', strtotime($appointment->appointment_time)) }}</span>
                    </div>
                @empty
                    <div class="flex min-h-64 flex-col items-center justify-center rounded-lg border border-dashed border-slate-700 bg-slate-950/70 px-6 text-center">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-slate-400" aria-hidden="true">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="4" y="5" width="16" height="15" rx="2"/><path stroke-linecap="round" d="M8 3v4M16 3v4M4 10h16M9 15l2 2 4-4"/></svg>
                        </div>
                        <p class="mt-4 text-sm font-medium text-slate-500">No confirmed upcoming appointments</p>
                        <p class="mt-1 max-w-sm text-xs leading-5 text-slate-600">New confirmed client bookings will appear in this schedule.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</x-staff-layout>
