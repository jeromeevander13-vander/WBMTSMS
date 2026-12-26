<x-tenant-layout title="Online Bookings">
    <div class="space-y-6">
        <section class="p-6 rounded-2xl bg-gray-900 border border-white/10 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <p class="text-xs uppercase tracking-wider text-cyan-400">Client requests</p>
                <h2 class="text-2xl font-bold text-white mt-1">Online Bookings</h2>
                <p class="text-sm text-gray-400 mt-1">Review and manage appointment requests from clients.</p>
            </div>
            <span class="px-3 py-1.5 rounded-xl bg-cyan-500/10 text-cyan-300 border border-cyan-500/20 text-xs font-semibold">{{ $bookings->where('status', 'pending')->count() }} Pending</span>
        </section>

        <section class="p-6 rounded-2xl bg-gray-900 border border-white/5">
            <div class="space-y-3">
                @forelse ($bookings as $booking)
                    <article class="p-4 rounded-xl bg-gray-950 border border-white/5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="font-semibold text-white">{{ $booking->client->name }}</h3>
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $booking->status === 'pending' ? 'bg-amber-500/10 text-amber-300 border border-amber-500/20' : ($booking->status === 'confirmed' ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/20' : 'bg-red-500/10 text-red-300 border border-red-500/20') }}">{{ ucfirst($booking->status) }}</span>
                            </div>
                            <p class="text-sm text-cyan-300 mt-2">{{ $booking->service_name }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $booking->appointment_date->format('M d, Y') }} at {{ date('g:i A', strtotime($booking->appointment_time)) }} · {{ $booking->client->email }}</p>
                            <div class="mt-2 flex items-center gap-2">
                                <form method="POST" action="{{ route('tenant.online-bookings.assign', $booking) }}" class="flex items-center gap-2">
                                    @csrf
                                    <label class="text-xs text-slate-400">Assigned Stylist:</label>
                                    <select name="staff_id" onchange="this.form.submit()" class="rounded-lg border border-slate-700 bg-slate-900 px-2.5 py-1 text-xs text-white outline-none focus:border-cyan-400">
                                        <option value="">Any Available Stylist</option>
                                        @if (isset($staffMembers))
                                            @foreach ($staffMembers as $staff)
                                                <option value="{{ $staff->id }}" @selected($booking->staff_id == $staff->id)>
                                                    {{ $staff->name }} ({{ $staff->position ?: 'Stylist' }})
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </form>
                            </div>
                        </div>
                        @if ($booking->status === 'pending')
                            <div class="flex gap-2 shrink-0">
                                <form method="POST" action="{{ route('tenant.online-bookings.status', $booking) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="confirmed">
                                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold rounded-lg">Confirm</button>
                                </form>
                                <form method="POST" action="{{ route('tenant.online-bookings.status', $booking) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="px-4 py-2 bg-red-600/80 hover:bg-red-500 text-white text-xs font-semibold rounded-lg">Reject</button>
                                </form>
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="p-10 text-center border border-dashed border-white/10 rounded-xl">
                        <h3 class="font-semibold text-white">No online bookings yet</h3>
                        <p class="text-sm text-gray-500 mt-2">New client requests will appear here automatically.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</x-tenant-layout>
