<x-layout landing salonHome>
    <style>
        .salon-place-page { min-height: 100vh; background: #f7f1e9; color: #263b30; }
        .salon-place-shell { padding-top: 7rem; }
        .salon-place-card { border: 1px solid #e8dfd3; background: #fffdf9; box-shadow: 0 16px 40px rgba(47, 55, 43, .06); transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
        .salon-place-card:hover { transform: translateY(-3px); border-color: #e8c7bb; box-shadow: 0 22px 48px rgba(47, 55, 43, .1); }
        .salon-place-copy { color: #686e66; }
        .salon-place-accent { color: #a45b49; }
        .salon-search-input { border: 1px solid #e4dace; background: #fffdf9; color: #263b30; }
        .salon-search-input:focus { border-color: #c9826f; outline: 2px solid rgba(201,130,111,.18); }
        .salon-pagination-link { display: inline-flex; min-width: 2rem; height: 2rem; align-items: center; justify-content: center; border-radius: .5rem; padding: 0 .65rem; color: #686e66; font-size: .75rem; transition: background .18s ease, color .18s ease; }
        .salon-pagination-link:hover { background: #f1e6dc; color: #263b30; }
        .salon-pagination-active { border: 1px solid #e8c7bb; background: #f5e5dc; color: #8e4e3e; font-weight: 600; }
        @media (prefers-reduced-motion: reduce) { .salon-place-card, .salon-pagination-link { transition: none; } }
    </style>

    <main class="salon-place-page">
        <x-salon-nav active="salons" />

        <section id="salons" class="salon-place-shell mx-auto max-w-7xl scroll-mt-24 px-5 pb-16 sm:px-8 sm:pb-20 lg:px-10">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="salon-place-accent text-[10px] font-semibold uppercase tracking-[.24em]">Find your next favorite</p>
                    <h1 class="salon-serif mt-2 text-4xl sm:text-5xl">Salons to explore</h1>
                    <p class="salon-place-copy mt-3 max-w-xl text-sm leading-6 sm:text-base">Browse approved salons, see what they offer, and choose where you’d like to book.</p>
                </div>
                <span class="salon-place-copy text-xs font-medium uppercase tracking-[.12em]">
                    {{ $salons->total() }} {{ Str::plural('salon', $salons->total()) }} available
                </span>
            </div>

            <div class="mt-7 rounded-2xl border border-[#e8dfd3] bg-[#fffdf9] p-3 sm:p-4">
                <label for="salon-search" class="sr-only">Search salons</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#8b8d84]" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <circle cx="8.5" cy="8.5" r="5.5" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M13.5 13.5L17 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <input id="salon-search" type="search" placeholder="Search salon name or address"
                           class="salon-search-input w-full rounded-xl py-3 pl-10 pr-4 text-sm placeholder:text-[#96968f]">
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($salons as $salon)
                    <a href="{{ route('client.booking', $salon) }}"
                       data-salon-card
                       data-search="{{ strtolower($salon->salon_name . ' ' . ($salon->salon_address ?: '')) }}"
                       class="salon-place-card group flex min-w-0 flex-col rounded-2xl p-5 sm:p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <span class="salon-place-accent text-[10px] font-semibold uppercase tracking-[.15em]">Approved salon</span>
                                <h2 class="mt-2 text-lg font-semibold text-[#263b30] transition-colors group-hover:text-[#a45b49]">{{ $salon->salon_name }}</h2>
                            </div>
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#f8e9e3] text-lg text-[#8e4e3e]" aria-hidden="true">↗</span>
                        </div>
                        <div class="my-4 h-px bg-[#eee6dc]"></div>
                        <p class="salon-place-copy mt-auto text-sm leading-6">{{ $salon->salon_address ?: 'Open the salon profile to see services and details.' }}</p>
                        <span class="salon-place-accent mt-4 border-t border-[#eee6dc] pt-4 text-sm font-medium">View salon and services <span aria-hidden="true">→</span></span>
                    </a>
                @empty
                    <div class="salon-place-card rounded-2xl p-8 text-center md:col-span-2 lg:col-span-3">
                        <h2 class="text-lg font-semibold text-[#263b30]">New salons are on their way</h2>
                        <p class="salon-place-copy mt-2 text-sm leading-6">There are no approved salons to show just yet. Check back soon or register your salon to join the directory.</p>
                        <a href="{{ route('signup', ['role' => 'salon_owner']) }}" class="salon-place-accent mt-4 inline-block text-sm font-semibold underline underline-offset-4">Register a salon →</a>
                    </div>
                @endforelse
            </div>

            @if ($branches->isNotEmpty())
                <div class="mt-14 flex items-end justify-between gap-4">
                    <div>
                        <p class="salon-place-accent text-[10px] font-semibold uppercase tracking-[.24em]">More places to visit</p>
                        <h2 class="salon-serif mt-2 text-3xl sm:text-4xl">Salon branches</h2>
                        <p class="salon-place-copy mt-3 max-w-xl text-sm leading-6">Explore approved locations from salons already open for bookings.</p>
                    </div>
                    <span class="salon-place-copy hidden text-xs sm:inline">{{ $branches->count() }} {{ Str::plural('branch', $branches->count()) }}</span>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($branches as $branch)
                        <a href="{{ route('client.booking', [$branch->owner, 'branch_id' => $branch->id]) }}"
                           data-salon-card
                           data-search="{{ strtolower($branch->branch_name . ' ' . $branch->branch_address . ' ' . $branch->owner->salon_name) }}"
                           class="salon-place-card group flex min-w-0 flex-col rounded-2xl p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="salon-place-accent text-[10px] font-semibold uppercase tracking-[.14em]">{{ $branch->owner->salon_name }}</p>
                                    <h3 class="mt-2 text-base font-semibold text-[#263b30] transition-colors group-hover:text-[#a45b49]">{{ $branch->branch_name }}</h3>
                                </div>
                                <span class="shrink-0 rounded-full bg-[#e7eee6] px-2.5 py-1 text-[10px] font-semibold text-[#42604a]">Open</span>
                            </div>
                            <div class="my-4 h-px bg-[#eee6dc]"></div>
                            <p class="salon-place-copy mt-auto break-words text-sm leading-6">{{ $branch->branch_address }}</p>
                        </a>
                    @endforeach
                </div>
            @endif

            <div id="salon-empty-state" class="salon-place-copy mt-6 hidden rounded-2xl border border-dashed border-[#d9cfc2] bg-[#fffdf9] p-6 text-center text-sm">
                No salons match your search.
            </div>

            @if ($salons->hasPages())
                <nav class="mt-12 flex flex-col items-center gap-4" aria-label="Salon list pagination">
                    <p class="salon-place-copy text-center text-xs">
                        Showing {{ $salons->firstItem() }}–{{ $salons->lastItem() }} of {{ $salons->total() }} salons
                    </p>
                    <div class="inline-flex flex-wrap items-center justify-center gap-1 rounded-xl border border-[#e8dfd3] bg-[#fffdf9] p-1.5">
                        @if ($salons->onFirstPage())
                            <span class="salon-pagination-link cursor-not-allowed opacity-40" aria-disabled="true">← Prev</span>
                        @else
                            <a href="{{ $salons->previousPageUrl() }}" class="salon-pagination-link" aria-label="Previous page">← Prev</a>
                        @endif

                        @foreach ($salons->getUrlRange(1, $salons->lastPage()) as $page => $url)
                            @if ($page == $salons->currentPage())
                                <span class="salon-pagination-link salon-pagination-active" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="salon-pagination-link" aria-label="Page {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($salons->hasMorePages())
                            <a href="{{ $salons->nextPageUrl() }}" class="salon-pagination-link" aria-label="Next page">Next →</a>
                        @else
                            <span class="salon-pagination-link cursor-not-allowed opacity-40" aria-disabled="true">Next →</span>
                        @endif
                    </div>
                </nav>
            @endif
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const search = document.getElementById('salon-search');
            const cards = Array.from(document.querySelectorAll('[data-salon-card]'));
            const emptyState = document.getElementById('salon-empty-state');

            if (!search || !emptyState) return;

            search.addEventListener('input', () => {
                const query = search.value.trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach((card) => {
                    const matches = (card.dataset.search || '').includes(query);
                    card.classList.toggle('hidden', !matches);
                    visibleCount += matches ? 1 : 0;
                });

                emptyState.classList.toggle('hidden', visibleCount > 0);
            });
        });
    </script>
</x-layout>
