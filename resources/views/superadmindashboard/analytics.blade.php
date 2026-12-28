<x-super-admin-layout title="Platform analytics">
    <div class="space-y-6">
        <section class="salon-card rounded-2xl p-6 salon-enter salon-enter-delay-1">
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-[#e88d72]">Platform health</p>
            <h3 class="salon-serif mt-1 text-xl tracking-tight text-[#1f2421]">Platform analytics</h3>
            <p class="mt-1 text-sm text-[#5f6662]">Current account totals across the Salonify platform.</p>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <section class="salon-card rounded-2xl p-6 salon-enter salon-enter-delay-2">
                <h3 class="salon-serif text-lg tracking-tight text-[#1f2421]">Salon accounts</h3>
                <div class="mt-5 space-y-4">
                    @foreach ($salonCounts as $label => $count)
                        <div class="flex items-center justify-between border-b border-[#eae2da] pb-3 last:border-0 last:pb-0">
                            <span class="text-sm text-[#5f6662]">{{ $label }}</span>
                            <span class="text-2xl font-bold text-[#0d211a]">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="salon-card rounded-2xl p-6 salon-enter salon-enter-delay-3">
                <h3 class="salon-serif text-lg tracking-tight text-[#1f2421]">User accounts</h3>
                <div class="mt-5 space-y-4">
                    @foreach ($clientCounts as $label => $count)
                        <div class="flex items-center justify-between border-b border-[#eae2da] pb-3 last:border-0 last:pb-0">
                            <span class="text-sm text-[#5f6662]">Clients {{ strtolower($label) }}</span>
                            <span class="text-2xl font-bold text-[#e88d72]">{{ $count }}</span>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-sm text-[#5f6662]">Staff accounts</span>
                        <span class="text-2xl font-bold text-[#d9785c]">{{ $staffCount }}</span>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-super-admin-layout>
