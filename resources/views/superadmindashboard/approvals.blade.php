<x-super-admin-layout title="Salon approvals">

    {{-- Flash messages --}}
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

    {{-- ── Master review card ──────────────────────────────────── --}}
    <section class="salon-card rounded-2xl p-0 salon-enter salon-enter-delay-1 overflow-hidden">
        {{-- Card header --}}
        <div class="px-6 py-5 border-b border-[#eae2da]">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-[#e88d72]">Application review</p>
                <h3 class="mt-1.5 salon-serif text-xl tracking-tight text-[#1f2421]">Salon approvals</h3>
                <p class="mt-1 text-sm text-[#5f6662] leading-relaxed">Review owner details and documents before activating an account.</p>
            </div>

            {{-- Pending count badge --}}
            <span class="inline-flex items-center gap-2 rounded-full border border-[#e88d72]/30 bg-[#ffc0af]/10 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-widest text-[#704653]">
                @if (($pendingCount + $pendingBranchCount) > 0)
                    <span class="h-1.5 w-1.5 rounded-full bg-[#e88d72] animate-pulse"></span>
                @endif
                <span>{{ $pendingCount + $pendingBranchCount }} waiting</span>
            </span>
        </div>

        {{-- Card body --}}
        <div class="px-6 py-6">
            @forelse ($pendingOwners as $owner)
                {{-- ── Application card ────────────────────────────── --}}
                <article class="group relative rounded-xl border border-[#eae2da] bg-[#faf7f2] transition-colors hover:border-[#e88d72]/60 {{ !$loop->last ? 'mb-4' : '' }} salon-enter">

                    {{-- Pending indicator bar --}}
                    <div class="absolute left-0 top-4 bottom-4 w-0.5 rounded-r-full bg-[#e88d72]/60"></div>

                    <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto] gap-6 px-6 py-5">

                        {{-- Left: Salon & owner info --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                            {{-- Salon details --}}
                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-[#eae2da] bg-[#faf7f2] text-[#0d211a]">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    </span>
                                    <h4 class="font-semibold tracking-tight text-[#1f2421]">{{ $owner->salon_name }}</h4>
                                </div>

                                <dl class="space-y-1.5">
                                    <div class="flex items-center gap-2">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <dd class="text-sm text-[#5f6662] leading-snug">{{ $owner->salon_address ?? '—' }}</dd>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        <dd class="text-sm text-[#5f6662]">{{ $owner->salon_phone ?? '—' }}</dd>
                                    </div>
                                </dl>
                            </div>

                            {{-- Owner details --}}
                            <div>
                                <p class="mb-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662]">Owner details</p>
                                <dl class="space-y-1.5">
                                    <div class="flex items-center gap-2">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <dd class="text-sm text-[#5f6662] font-medium">{{ $owner->name }}</dd>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        <dd class="text-sm text-[#5f6662]">{{ $owner->email }}</dd>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        <dd class="text-sm text-[#5f6662]">{{ $owner->phone ?? '—' }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

                        {{-- Right: Documents + actions --}}
                        <div class="flex flex-col gap-5 lg:items-end lg:justify-between lg:min-w-[260px]">

                            {{-- Document links --}}
                            <div>
                                <p class="mb-2.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662] lg:text-right">Submitted documents</p>
                                <div class="flex flex-wrap gap-2 lg:justify-end">
                                    <a target="_blank" href="{{ route('super-admin.salons.document', [$owner, 'valid-id']) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#e88d72]/20 bg-[#ffc0af]/10 px-3 py-1.5 text-[12px] font-medium text-[#704653] hover:bg-[#e88d72]/10 transition-colors">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                                        Valid ID
                                    </a>
                                    <a target="_blank" href="{{ route('super-admin.salons.document', [$owner, 'business-permit']) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#e88d72]/20 bg-[#ffc0af]/10 px-3 py-1.5 text-[12px] font-medium text-[#704653] hover:bg-[#e88d72]/10 transition-colors">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        Business permit
                                    </a>
                                </div>
                            </div>

                            {{-- Divider --}}
                            <div class="h-px w-full bg-[#eae2da] lg:hidden"></div>

                            {{-- Action controls --}}
                            <div class="flex flex-wrap items-center gap-2 lg:justify-end">
                                {{-- Approve --}}
                                <form method="POST" action="{{ route('super-admin.salons.approve', $owner) }}">
                                    @csrf
                                    <button type="submit" class="salon-cta rounded-xl px-4 py-2 text-xs font-bold">Accept</button>
                                </form>

                                {{-- Reject --}}
                                <form method="POST" action="{{ route('super-admin.salons.reject', $owner) }}" class="flex items-center gap-2">
                                    @csrf
                                    <input type="text" name="rejection_reason" required placeholder="Rejection reason…" class="w-44 min-w-0 rounded-xl border border-[#eae2da] bg-[#faf7f2] px-3 py-2 text-sm text-[#1f2421] placeholder-[#9ca39e] focus:outline-none focus:border-[#e88d72]">
                                    <button type="submit" class="rounded-xl px-4 py-2 border border-[#e88d72]/30 bg-[#ffc0af]/10 text-xs font-semibold text-[#704653] transition-colors hover:bg-[#e88d72] hover:text-[#1b1311]">
                                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>

            @empty

                {{-- ── Premium empty state ────────────────────────────── --}}
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl border border-[#eae2da] bg-[#faf7f2] mb-5">
                        <svg class="h-7 w-7 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                    </div>
                    <h4 class="salon-serif text-xl text-[#1f2421] mb-1.5">No pending applications</h4>
                    <p class="text-sm text-[#5f6662] max-w-xs leading-relaxed">No salon owner applications are waiting for review. New submissions will appear here automatically.</p>
                </div>

            @endforelse
        </div>
    </section>

    {{-- ── Branch Approvals Section ── --}}
    <div class="mt-8 space-y-6">
        <section class="salon-card rounded-2xl p-0 salon-enter salon-enter-delay-2 overflow-hidden">
            {{-- Card header --}}
            <div class="px-6 py-5 border-b border-[#eae2da]">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-[#e88d72]">Branch review</p>
                    <h3 class="mt-1.5 salon-serif text-xl tracking-tight text-[#1f2421]">Branch approvals</h3>
                    <p class="mt-1 text-sm text-[#5f6662] leading-relaxed">Review new branch locations submitted by salon owners.</p>
                </div>

                <span class="inline-flex items-center gap-2 rounded-full border border-[#e88d72]/30 bg-[#ffc0af]/10 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-widest text-[#704653]">
                    @if ($pendingBranchCount > 0)
                        <span class="h-1.5 w-1.5 rounded-full bg-[#e88d72] animate-pulse"></span>
                    @endif
                    <span>{{ $pendingBranchCount }} waiting</span>
                </span>
            </div>

            {{-- Card body --}}
            <div class="px-6 py-6">
                @forelse ($pendingBranches as $branch)
                    <article class="group relative rounded-xl border border-[#eae2da] bg-[#faf7f2] transition-colors hover:border-[#e88d72]/60 {{ !$loop->last ? 'mb-4' : '' }} salon-enter">

                        <div class="absolute left-0 top-4 bottom-4 w-0.5 rounded-r-full bg-[#e88d72]/60"></div>

                        <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto] gap-6 px-6 py-5">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                                {{-- Branch details --}}
                                <div>
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-[#eae2da] bg-[#faf7f2] text-[#0d211a]">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        </span>
                                        <h4 class="font-semibold tracking-tight text-[#1f2421]">{{ $branch->branch_name }}</h4>
                                    </div>
                                    <dl class="space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <dd class="text-sm text-[#5f6662] leading-snug">{{ $branch->branch_address }}</dd>
                                        </div>
                                        @if ($branch->branch_phone)
                                            <div class="flex items-center gap-2">
                                                <svg class="h-3.5 w-3.5 shrink-0 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                                <dd class="text-sm text-[#5f6662]">{{ $branch->branch_phone }}</dd>
                                            </div>
                                        @endif
                                    </dl>
                                </div>

                                {{-- Owner details --}}
                                <div>
                                    <p class="mb-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5f6662]">Owner / salon</p>
                                    <dl class="space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            <dd class="text-sm text-[#5f6662] font-medium">{{ $branch->owner->name }}</dd>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            <dd class="text-sm text-[#5f6662]">{{ $branch->owner->salon_name }}</dd>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                            <dd class="text-sm text-[#5f6662]">{{ $branch->owner->email }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex flex-col gap-5 lg:items-end lg:justify-center lg:min-w-[260px]">
                                <div class="h-px w-full bg-[#eae2da] lg:hidden"></div>
                                <div class="flex flex-wrap gap-2 lg:justify-end">
                                    @if ($branch->valid_id_path)
                                        <a target="_blank" href="{{ route('super-admin.branches.document', [$branch, 'valid-id']) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#e88d72]/20 bg-[#ffc0af]/10 px-3 py-1.5 text-[12px] font-medium text-[#704653] hover:bg-[#e88d72]/10 transition-colors">Valid ID</a>
                                    @endif
                                    @if ($branch->business_permit_path)
                                        <a target="_blank" href="{{ route('super-admin.branches.document', [$branch, 'business-permit']) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#e88d72]/20 bg-[#ffc0af]/10 px-3 py-1.5 text-[12px] font-medium text-[#704653] hover:bg-[#e88d72]/10 transition-colors">Business permit</a>
                                    @endif
                                </div>
                                <div class="flex flex-wrap items-center gap-2 lg:justify-end">
                                    <form method="POST" action="{{ route('super-admin.branches.approve', $branch) }}">
                                        @csrf
                                        <button type="submit" class="salon-cta rounded-xl px-4 py-2 text-xs font-bold">Accept</button>
                                    </form>
                                    <form method="POST" action="{{ route('super-admin.branches.reject', $branch) }}" class="flex items-center gap-2">
                                        @csrf
                                        <input type="text" name="rejection_reason" required placeholder="Rejection reason…" class="w-44 min-w-0 rounded-xl border border-[#eae2da] bg-[#faf7f2] px-3 py-2 text-sm text-[#1f2421] placeholder-[#9ca39e] focus:outline-none focus:border-[#e88d72]">
                                        <button type="submit" class="rounded-xl px-4 py-2 border border-[#e88d72]/30 bg-[#ffc0af]/10 text-xs font-semibold text-[#704653] transition-colors hover:bg-[#e88d72] hover:text-[#1b1311]">
                                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>

                @empty
                    <div class="flex flex-col items-center justify-center py-20 text-center">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl border border-[#eae2da] bg-[#faf7f2] mb-5">
                            <svg class="h-7 w-7 text-[#5f6662]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <h4 class="salon-serif text-xl text-[#1f2421] mb-1.5">No pending branch requests</h4>
                        <p class="text-sm text-[#5f6662] max-w-xs leading-relaxed">No branch submissions are waiting for review. New requests from owners will appear here automatically.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

</x-super-admin-layout>
