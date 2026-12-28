<x-super-admin-layout title="Platform overview">
    <div class="space-y-6">
        <div id="analytics" class="grid grid-cols-1 sm:grid-cols-3 gap-4 salon-enter">
            <div class="salon-card rounded-2xl p-5 sm:p-6 salon-enter-delay-1">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662]">Registered salons</p>
                    <span class="rounded-xl bg-[#ffc0af]/30 p-2 text-[#d9785c]" aria-hidden="true">✦</span>
                </div>
                <p class="salon-serif mt-4 text-3xl tracking-tight text-[#1f2421]">{{ $registeredSalons }}</p>
                <p class="mt-1 text-xs text-[#5f6662]">Approved on the platform</p>
            </div>

            <div class="salon-card rounded-2xl p-5 sm:p-6 salon-enter-delay-2">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662]">Pending approvals</p>
                    <span class="rounded-xl bg-[#ffc0af]/30 p-2 text-[#d9785c]" aria-hidden="true">◷</span>
                </div>
                <p class="salon-serif mt-4 text-3xl tracking-tight text-[#1f2421]">{{ $pendingCount }}</p>
                <p class="mt-1 text-xs text-[#5f6662]">Waiting for review</p>
            </div>

            <div class="salon-card rounded-2xl p-5 sm:p-6 salon-enter-delay-3">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662]">Active clients</p>
                    <span class="rounded-xl bg-[#0d211a]/5 p-2 text-[#0d211a]" aria-hidden="true">⌖</span>
                </div>
                <p class="salon-serif mt-4 text-3xl tracking-tight text-[#1f2421]">{{ $activeClients }}</p>
                <p class="mt-1 text-xs text-[#5f6662]">Registered clients</p>
            </div>
        </div>

        @if (session('success'))
            <div class="p-4 rounded-xl border border-[#e88d72]/30 bg-[#ffc0af]/10 text-sm text-[#704653] salon-enter">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl border border-[#e88d72]/30 bg-[#faf7f2] text-sm text-[#704653] salon-enter">
                {{ $errors->first() }}
            </div>
        @endif

        <section id="approvals" class="p-0 salon-enter">
            <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#e88d72]">Application review</p>
                    <h2 id="approvals-heading" class="salon-serif mt-1 text-2xl tracking-tight text-[#1f2421]">Salon approvals</h2>
                    <p class="mt-1 text-sm text-[#5f6662]">Review owner details and documents before activating an account.</p>
                </div>
                <span class="text-xs font-semibold text-[#5f6662]">{{ $pendingCount }} waiting</span>
            </div>

            <div class="space-y-4">
                @forelse ($pendingOwners as $owner)
                    <article class="salon-card rounded-2xl p-5 sm:p-6 salon-enter">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <h4 class="font-semibold text-[#1f2421]">{{ $owner->salon_name }}</h4>
                                <p class="mt-1 text-sm text-[#5f6662]">{{ $owner->name }} · {{ $owner->email }}</p>
                                <p class="text-sm text-[#5f6662] mt-1">Owner phone: {{ $owner->phone ?? '—' }}</p>
                                <p class="text-sm text-[#5f6662]">Salon phone: {{ $owner->salon_phone ?? '—' }}</p>
                                <p class="text-sm text-[#5f6662] mt-2">{{ $owner->salon_address ?? '—' }}</p>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-wider text-gray-500 mb-2">Submitted documents</p>
                                <div class="flex flex-wrap gap-2">
                                    <a target="_blank" href="{{ route('super-admin.salons.document', [$owner, 'valid-id']) }}" class="px-3 py-2 rounded-lg border border-[#eae2da] bg-[#faf7f2] text-sm text-[#0d211a] transition-colors hover:bg-[#e88d72] hover:text-[#1b1311]">View valid ID</a>
                                    <a target="_blank" href="{{ route('super-admin.salons.document', [$owner, 'business-permit']) }}" class="px-3 py-2 rounded-lg border border-[#eae2da] bg-[#faf7f2] text-sm text-[#0d211a] transition-colors hover:bg-[#e88d72] hover:text-[#1b1311]">View business permit</a>
                                </div>
                                <div class="flex flex-wrap gap-2 mt-5">
                                    <form method="POST" action="{{ route('super-admin.salons.approve', $owner) }}">
                                        @csrf
                                        <button class="salon-cta rounded-xl px-4 py-2 text-xs font-bold">Accept application</button>
                                    </form>
                                    <form method="POST" action="{{ route('super-admin.salons.reject', $owner) }}" class="flex gap-2">
                                        <input name="rejection_reason" required placeholder="Reason for rejection" class="min-w-0 w-48 px-3 py-2 rounded-xl border border-[#eae2da] bg-[#faf7f2] text-sm text-[#1f2421] focus:outline-none focus:border-[#e88d72]">
                                        <button class="rounded-xl px-4 py-2 border border-[#e88d72]/30 bg-[#ffc0af]/10 text-xs font-semibold text-[#704653] transition-colors hover:bg-[#e88d72] hover:text-[#1b1311]">Reject</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="rounded-xl border border-dashed border-[#eae2da] bg-[#faf7f2] p-8 text-center text-sm text-[#5f6662]">No salon owner applications are waiting for review.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-super-admin-layout>
