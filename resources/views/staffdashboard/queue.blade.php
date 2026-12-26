<x-tenant-layout title="Appointment Queue">
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 rounded-2xl bg-slate-900 border border-slate-800 p-6">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-cyan-400">Online Bookings</span>
                    <span class="text-slate-600">&bull;</span>
                    <span class="text-xs text-slate-400">{{ now()->format('l, F j') }}</span>
                </div>
                <h2 class="text-2xl font-bold text-white mt-1">Appointment Queue &amp; Staff Assignment</h2>
                <p class="text-sm text-slate-400 mt-1">View online-booked appointments, confirm requests, and assign staff to each client (DFD 7.0 &amp; 8.0).</p>
            </div>
            <a href="{{ route('tenant.online-bookings') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white font-bold rounded-xl text-xs transition shadow-lg shadow-cyan-500/10">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Manage All Bookings</span>
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-300 flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <span class="text-emerald-400 font-bold">&check;</span>
            </div>
        @endif

        @php
            $pendingCount  = isset($bookings) ? $bookings->where('status', 'pending')->count()   : 0;
            $confirmedCount= isset($bookings) ? $bookings->where('status', 'confirmed')->count()  : 0;
            $totalStaff    = isset($staffMembers) ? $staffMembers->count() : 0;
        @endphp

        {{-- Quick Status Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-5 rounded-xl bg-slate-900 border border-slate-800">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pending Review</span>
                    <span class="h-2 w-2 rounded-full bg-amber-400 animate-pulse"></span>
                </div>
                <p class="mt-3 text-3xl font-bold text-amber-400">{{ $pendingCount }}</p>
                <p class="mt-1 text-xs text-slate-500">Bookings awaiting your confirmation</p>
            </div>

            <div class="p-5 rounded-xl bg-slate-900 border border-slate-800">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Confirmed</span>
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                </div>
                <p class="mt-3 text-3xl font-bold text-emerald-400">{{ $confirmedCount }}</p>
                <p class="mt-1 text-xs text-slate-500">Approved appointments scheduled</p>
            </div>

            <div class="p-5 rounded-xl bg-slate-900 border border-slate-800">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Staff Available</span>
                    <span class="h-2 w-2 rounded-full bg-indigo-400"></span>
                </div>
                <p class="mt-3 text-3xl font-bold text-indigo-400">{{ $totalStaff }}</p>
                <p class="mt-1 text-xs text-slate-500">Stylists ready for assignment</p>
            </div>
        </div>

        {{-- Appointment Queue Board --}}
        <div class="rounded-2xl bg-slate-900 border border-slate-800 p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <div>
                    <h3 class="text-lg font-bold text-white">Online Booked Appointments</h3>
                    <p class="text-xs text-slate-400">Confirm bookings and assign the preferred stylist to each client.</p>
                </div>
                <span class="text-xs font-semibold text-cyan-400 bg-cyan-500/10 px-2.5 py-1 rounded-full border border-cyan-500/20">
                    {{ isset($bookings) ? $bookings->count() : 0 }} Total
                </span>
            </div>

            <div class="space-y-3">
                @if (isset($bookings) && $bookings->count() > 0)
                    @foreach ($bookings as $booking)
                        <article class="p-4 rounded-xl bg-slate-950 border border-slate-800/80 hover:border-slate-700 transition flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            {{-- Left: Client & Booking details --}}
                            <div class="flex items-start gap-4">
                                <span class="px-3 py-2 rounded-xl bg-slate-900 text-cyan-300 font-mono font-bold text-xs shrink-0 border border-slate-800">
                                    #{{ $booking->id }}
                                </span>
                                <div>
                                    <div class="flex items-center gap-2.5 flex-wrap">
                                        <h4 class="text-base font-bold text-white">{{ $booking->client?->name ?? 'Online Client' }}</h4>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold
                                            {{ $booking->status === 'confirmed'
                                                ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20'
                                                : ($booking->status === 'pending'
                                                    ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20'
                                                    : 'bg-red-500/10 text-red-400 border border-red-500/20') }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </div>

                                    <p class="mt-1 text-xs font-medium text-cyan-300">
                                        {{ $booking->service_name }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $booking->appointment_date->format('M d, Y') }} at {{ date('g:i A', strtotime($booking->appointment_time)) }}
                                        @if ($booking->client?->email)
                                            <span class="text-slate-600 mx-1">&bull;</span>
                                            <span>{{ $booking->client->email }}</span>
                                        @endif
                                    </p>

                                    <p class="mt-0.5 text-[11px] text-slate-500">
                                        Assigned Stylist: <span class="text-slate-300">{{ $booking->staff?->name ?? 'Not yet assigned' }}</span>
                                    </p>
                                </div>
                            </div>

                            {{-- Right: Staff Assignment + Confirm/Reject --}}
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-slate-800">

                                {{-- Assign Staff Dropdown (DFD 8.0) --}}
                                <form method="POST" action="{{ route('tenant.online-bookings.assign', $booking) }}" class="flex items-center gap-2">
                                    @csrf
                                    <label class="text-xs text-slate-400 whitespace-nowrap">Assign Stylist:</label>
                                    <select name="staff_id" onchange="this.form.submit()" class="rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs font-medium text-white outline-none focus:border-cyan-400 transition cursor-pointer">
                                        <option value="" @selected(!$booking->staff_id)>Any Stylist</option>
                                        @if (isset($staffMembers))
                                            @foreach ($staffMembers as $staff)
                                                <option value="{{ $staff->id }}" @selected($booking->staff_id == $staff->id)>
                                                    {{ $staff->name }} ({{ $staff->position ?: 'Stylist' }})
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </form>

                                {{-- Confirm / Reject Actions (DFD 7.0) --}}
                                @if ($booking->status === 'pending')
                                    <div class="flex items-center gap-2">
                                        <form method="POST" action="{{ route('tenant.online-bookings.status', $booking) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs transition shadow">
                                                Confirm
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('tenant.online-bookings.status', $booking) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="px-3 py-2 rounded-xl bg-red-700/60 hover:bg-red-600 text-white font-semibold text-xs transition shadow">
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                @else
                    <div class="p-10 text-center border border-dashed border-slate-800 rounded-2xl bg-slate-950/40">
                        <svg class="h-8 w-8 text-slate-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <h4 class="font-semibold text-white">No appointments in queue</h4>
                        <p class="text-xs text-slate-500 mt-1">Online booked appointments will appear here once clients submit requests.</p>
                        <a href="{{ route('tenant.online-bookings') }}" class="mt-4 inline-block px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-xs rounded-xl transition">
                            View All Bookings
                        </a>
                    </div>
                @endif
            </div>
        </div>

    </div>
</x-tenant-layout>
