<x-super-admin-layout title="Salon approvals">

    {{-- ══════════════════════════════════════════════════
         APPLICATION REVIEW  –  Master container card
    ══════════════════════════════════════════════════ --}}
    <div class="space-y-6">

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-xl border border-emerald-500/20
                        bg-emerald-500/[.07] px-5 py-4">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                <p class="text-sm font-medium text-emerald-300">{{ session('success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="flex items-start gap-3 rounded-xl border border-red-500/20
                        bg-red-500/[.07] px-5 py-4">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-400" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <p class="text-sm font-medium text-red-300">{{ $errors->first() }}</p>
            </div>
        @endif

        {{-- ── Master review card ──────────────────────────────────── --}}
        <section class="rounded-2xl border border-slate-800 bg-slate-900 shadow-sm overflow-hidden">

            {{-- Card header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4
                        px-6 py-5 border-b border-slate-800">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[.22em] text-cyan-400/80">
                        Application review
                    </p>
                    <h3 class="mt-1.5 text-xl font-semibold tracking-tight text-white">
                        Salon approvals
                    </h3>
                    <p class="mt-1 text-[13px] text-slate-500 leading-relaxed">
                        Review owner details and documents before activating an account.
                    </p>
                </div>

                {{-- Pending count badge --}}
                <span class="self-start sm:self-center shrink-0 inline-flex items-center gap-2
                             rounded-full border px-3.5 py-1.5
                             {{ ($pendingCount + $pendingBranchCount) > 0
                                 ? 'border-amber-500/30 bg-amber-500/[.08] text-amber-300'
                                 : 'border-slate-700 bg-slate-800 text-slate-500' }}">
                    @if (($pendingCount + $pendingBranchCount) > 0)
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                    @endif
                    <span class="text-[11px] font-semibold uppercase tracking-widest">
                        {{ $pendingCount + $pendingBranchCount }} waiting
                    </span>
                </span>
            </div>

            {{-- Card body --}}
            <div class="px-6 py-6">
                @forelse ($pendingOwners as $owner)

                    {{-- ── Application card ────────────────────────────── --}}
                    <article class="group relative rounded-xl border border-slate-800
                                    bg-slate-950 transition-colors hover:border-slate-700
                                    {{ !$loop->last ? 'mb-4' : '' }}">

                        {{-- Pending indicator bar --}}
                        <div class="absolute left-0 top-4 bottom-4 w-0.5 rounded-r-full bg-amber-500/60"></div>

                        <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto] gap-6 px-6 py-5">

                            {{-- Left: Salon & owner info --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                                {{-- Salon details --}}
                                <div>
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="inline-flex h-7 w-7 items-center justify-center
                                                     rounded-lg bg-slate-800 border border-slate-700">
                                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </span>
                                        <h4 class="text-[15px] font-semibold tracking-tight text-white">
                                            {{ $owner->salon_name }}
                                        </h4>
                                    </div>

                                    <dl class="space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <dt class="sr-only">Address</dt>
                                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <dd class="text-[13px] text-slate-400 leading-snug">
                                                {{ $owner->salon_address ?? '—' }}
                                            </dd>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <dt class="sr-only">Salon phone</dt>
                                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            <dd class="text-[13px] text-slate-400">
                                                {{ $owner->salon_phone ?? '—' }}
                                            </dd>
                                        </div>
                                    </dl>
                                </div>

                                {{-- Owner details --}}
                                <div>
                                    <p class="mb-3 text-[10px] font-semibold uppercase tracking-[.18em] text-slate-500">
                                        Owner details
                                    </p>
                                    <dl class="space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            <dd class="text-[13px] text-slate-300 font-medium">{{ $owner->name }}</dd>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            <dd class="text-[13px] text-slate-400">{{ $owner->email }}</dd>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            <dd class="text-[13px] text-slate-400">{{ $owner->phone ?? '—' }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>

                            {{-- Right: Documents + actions --}}
                            <div class="flex flex-col gap-5 lg:items-end lg:justify-between lg:min-w-[260px]">

                                {{-- Document links --}}
                                <div>
                                    <p class="mb-2.5 text-[10px] font-semibold uppercase tracking-[.18em] text-slate-500
                                               lg:text-right">
                                        Submitted documents
                                    </p>
                                    <div class="flex flex-wrap gap-2 lg:justify-end">
                                        <a target="_blank"
                                           href="{{ route('super-admin.salons.document', [$owner, 'valid-id']) }}"
                                           class="inline-flex items-center gap-1.5 rounded-lg border border-cyan-500/20
                                                  bg-cyan-500/[.06] px-3 py-1.5 text-[12px] font-medium
                                                  text-cyan-300 hover:bg-cyan-500/10 transition-colors">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                            </svg>
                                            Valid ID
                                        </a>
                                        <a target="_blank"
                                           href="{{ route('super-admin.salons.document', [$owner, 'business-permit']) }}"
                                           class="inline-flex items-center gap-1.5 rounded-lg border border-cyan-500/20
                                                  bg-cyan-500/[.06] px-3 py-1.5 text-[12px] font-medium
                                                  text-cyan-300 hover:bg-cyan-500/10 transition-colors">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            Business permit
                                        </a>
                                    </div>
                                </div>

                                {{-- Divider --}}
                                <div class="h-px w-full bg-slate-800 lg:hidden"></div>

                                {{-- Action controls --}}
                                <div class="flex flex-wrap items-center gap-2 lg:justify-end">
                                    {{-- Approve --}}
                                    <form method="POST" action="{{ route('super-admin.salons.approve', $owner) }}">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg
                                                       bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700
                                                       px-4 py-2 text-[13px] font-semibold text-white
                                                       shadow-sm transition-colors">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Accept
                                        </button>
                                    </form>

                                    {{-- Reject --}}
                                    <form method="POST" action="{{ route('super-admin.salons.reject', $owner) }}"
                                          class="flex items-center gap-2">
                                        @csrf
                                        <input type="text"
                                               name="rejection_reason"
                                               required
                                               placeholder="Rejection reason…"
                                               class="w-44 min-w-0 rounded-lg border border-slate-700
                                                      bg-slate-800 px-3 py-2 text-[13px] text-slate-200
                                                      placeholder-slate-500 outline-none
                                                      focus:border-red-500/60 focus:ring-1 focus:ring-red-500/30
                                                      transition-colors">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg
                                                       border border-red-500/30 bg-red-500/[.08]
                                                       hover:bg-red-500/20 active:bg-red-500/30
                                                       px-4 py-2 text-[13px] font-semibold text-red-400
                                                       transition-colors">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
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
                        {{-- Icon container --}}
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl
                                    border border-slate-800 bg-slate-800/60 mb-5">
                            <svg class="h-7 w-7 text-slate-500" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                        </div>
                        <h4 class="text-[15px] font-semibold tracking-tight text-slate-300 mb-1.5">
                            No pending applications
                        </h4>
                        <p class="text-[13px] text-slate-500 max-w-xs leading-relaxed">
                            No salon owner applications are waiting for review. New submissions will appear here automatically.
                        </p>
                    </div>

                @endforelse
            </div>
        </section>
    </div>


    {{-- --------------------------------------------------
         BRANCH APPROVALS
    -------------------------------------------------- --}}
    <div class="space-y-6 mt-6">
        <section class="rounded-2xl border border-slate-800 bg-slate-900 shadow-sm overflow-hidden">

            {{-- Card header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4
                        px-6 py-5 border-b border-slate-800">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[.22em] text-violet-400/80">
                        Branch review
                    </p>
                    <h3 class="mt-1.5 text-xl font-semibold tracking-tight text-white">
                        Branch approvals
                    </h3>
                    <p class="mt-1 text-[13px] text-slate-500 leading-relaxed">
                        Review new branch locations submitted by salon owners.
                    </p>
                </div>

                <span class="self-start sm:self-center shrink-0 inline-flex items-center gap-2
                             rounded-full border px-3.5 py-1.5
                             {{ $pendingBranchCount > 0
                                 ? 'border-violet-500/30 bg-violet-500/[.08] text-violet-300'
                                 : 'border-slate-700 bg-slate-800 text-slate-500' }}">
                    @if ($pendingBranchCount > 0)
                        <span class="h-1.5 w-1.5 rounded-full bg-violet-400 animate-pulse"></span>
                    @endif
                    <span class="text-[11px] font-semibold uppercase tracking-widest">
                        {{ $pendingBranchCount }} waiting
                    </span>
                </span>
            </div>

            {{-- Card body --}}
            <div class="px-6 py-6">
                @forelse ($pendingBranches as $branch)

                    <article class="group relative rounded-xl border border-slate-800
                                    bg-slate-950 transition-colors hover:border-slate-700
                                    {{ !$loop->last ? 'mb-4' : '' }}">

                        <div class="absolute left-0 top-4 bottom-4 w-0.5 rounded-r-full bg-violet-500/60"></div>

                        <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto] gap-6 px-6 py-5">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                                {{-- Branch details --}}
                                <div>
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-slate-800 border border-slate-700">
                                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </span>
                                        <h4 class="text-[15px] font-semibold tracking-tight text-white">{{ $branch->branch_name }}</h4>
                                    </div>
                                    <dl class="space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <dt class="sr-only">Address</dt>
                                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <dd class="text-[13px] text-slate-400 leading-snug">{{ $branch->branch_address }}</dd>
                                        </div>
                                        @if ($branch->branch_phone)
                                            <div class="flex items-center gap-2">
                                                <dt class="sr-only">Phone</dt>
                                                <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                                </svg>
                                                <dd class="text-[13px] text-slate-400">{{ $branch->branch_phone }}</dd>
                                            </div>
                                        @endif
                                    </dl>
                                </div>

                                {{-- Owner details --}}
                                <div>
                                    <p class="mb-3 text-[10px] font-semibold uppercase tracking-[.18em] text-slate-500">Owner / salon</p>
                                    <dl class="space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            <dd class="text-[13px] text-slate-300 font-medium">{{ $branch->owner->name }}</dd>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            <dd class="text-[13px] text-slate-400">{{ $branch->owner->salon_name }}</dd>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            <dd class="text-[13px] text-slate-400">{{ $branch->owner->email }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex flex-col gap-5 lg:items-end lg:justify-center lg:min-w-[260px]">
                                <div class="h-px w-full bg-slate-800 lg:hidden"></div>
                                <div class="flex flex-wrap gap-2 lg:justify-end">
                                    @if ($branch->valid_id_path)
                                        <a target="_blank" href="{{ route('super-admin.branches.document', [$branch, 'valid-id']) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-cyan-500/20 bg-cyan-500/[.06] px-3 py-1.5 text-[12px] font-medium text-cyan-300 hover:bg-cyan-500/10 transition-colors">Valid ID</a>
                                    @endif
                                    @if ($branch->business_permit_path)
                                        <a target="_blank" href="{{ route('super-admin.branches.document', [$branch, 'business-permit']) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-cyan-500/20 bg-cyan-500/[.06] px-3 py-1.5 text-[12px] font-medium text-cyan-300 hover:bg-cyan-500/10 transition-colors">Business permit</a>
                                    @endif
                                </div>
                                <div class="flex flex-wrap items-center gap-2 lg:justify-end">
                                    <form method="POST" action="{{ route('super-admin.branches.approve', $branch) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 px-4 py-2 text-[13px] font-semibold text-white shadow-sm transition-colors">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Accept
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('super-admin.branches.reject', $branch) }}" class="flex items-center gap-2">
                                        @csrf
                                        <input type="text" name="rejection_reason" required placeholder="Rejection reason..."
                                               class="w-44 min-w-0 rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-[13px] text-slate-200 placeholder-slate-500 outline-none focus:border-red-500/60 focus:ring-1 focus:ring-red-500/30 transition-colors">
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-500/30 bg-red-500/[.08] hover:bg-red-500/20 active:bg-red-500/30 px-4 py-2 text-[13px] font-semibold text-red-400 transition-colors">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>

                @empty
                    <div class="flex flex-col items-center justify-center py-20 text-center">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl border border-slate-800 bg-slate-800/60 mb-5">
                            <svg class="h-7 w-7 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <h4 class="text-[15px] font-semibold tracking-tight text-slate-300 mb-1.5">No pending branch requests</h4>
                        <p class="text-[13px] text-slate-500 max-w-xs leading-relaxed">
                            No branch submissions are waiting for review. New requests from owners will appear here automatically.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</x-super-admin-layout>
