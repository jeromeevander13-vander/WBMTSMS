<x-super-admin-layout title="Platform analytics">
    <div class="space-y-6">
        <section class="p-6 rounded-xl bg-gray-900 border border-white/10">
            <p class="text-xs uppercase tracking-wider text-cyan-400">Platform health</p>
            <h3 class="text-xl font-bold text-white mt-1">Platform analytics</h3>
            <p class="text-sm text-gray-400 mt-1">Current account totals across the Salonify platform.</p>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <section class="p-6 rounded-xl bg-gray-900 border border-white/10">
                <h3 class="text-lg font-bold text-white">Salon accounts</h3>
                <div class="mt-5 space-y-4">
                    @foreach ($salonCounts as $label => $count)
                        <div class="flex items-center justify-between border-b border-white/10 pb-3 last:border-0 last:pb-0">
                            <span class="text-sm text-gray-400">{{ $label }}</span>
                            <span class="text-2xl font-bold text-cyan-300">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
            <section class="p-6 rounded-xl bg-gray-900 border border-white/10">
                <h3 class="text-lg font-bold text-white">User accounts</h3>
                <div class="mt-5 space-y-4">
                    @foreach ($clientCounts as $label => $count)
                        <div class="flex items-center justify-between border-b border-white/10 pb-3 last:border-0 last:pb-0">
                            <span class="text-sm text-gray-400">Clients {{ strtolower($label) }}</span>
                            <span class="text-2xl font-bold text-emerald-300">{{ $count }}</span>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-sm text-gray-400">Staff accounts</span>
                        <span class="text-2xl font-bold text-amber-300">{{ $staffCount }}</span>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-super-admin-layout>