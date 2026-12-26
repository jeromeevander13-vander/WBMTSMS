<x-tenant-layout title="Branches">
    <div class="space-y-8">

                {{-- Flash / error messages --}}
                @if (session('success'))
                    <div class="flex items-start gap-3 rounded-xl border border-emerald-500/20 bg-emerald-500/[.07] px-5 py-4">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <p class="text-sm font-medium text-emerald-300">{{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="flex items-start gap-3 rounded-xl border border-red-500/20 bg-red-500/[.07] px-5 py-4">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <p class="text-sm font-medium text-red-300">{{ $errors->first() }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-8 lg:grid-cols-[1fr_380px]">

                    {{-- ── Branch List ──────────────────────────────────────── --}}
                    <section>
                        <div class="mb-4 flex items-end justify-between gap-4">
                            <div>
                                <h2 class="text-base font-semibold text-white">Your branches</h2>
                                <p class="mt-1 text-sm text-slate-500">All submitted locations and their current approval status.</p>
                            </div>
                            <span class="text-xs font-medium text-slate-500">{{ $branches->count() }} total</span>
                        </div>

                        @if ($branches->isEmpty())
                            <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-700 bg-slate-900/60 py-16 text-center">
                                <svg class="h-10 w-10 text-slate-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <p class="text-sm font-medium text-slate-300">No branches yet</p>
                                <p class="mt-1 max-w-xs text-xs leading-5 text-slate-500">Submit your first branch using the form. It will be reviewed by the super-admin before going live.</p>
                            </div>
                        @else
                            <div class="space-y-3">
                                @foreach ($branches as $branch)
                                    @php
                                        $statusStyles = match($branch->status) {
                                            'approved' => 'border-emerald-500/25 bg-emerald-500/[.06] text-emerald-300',
                                            'rejected' => 'border-red-500/25 bg-red-500/[.06] text-red-300',
                                            default    => 'border-amber-500/25 bg-amber-500/[.06] text-amber-300',
                                        };
                                        $barColor = match($branch->status) {
                                            'approved' => 'bg-emerald-500/60',
                                            'rejected' => 'bg-red-500/60',
                                            default    => 'bg-amber-500/60',
                                        };
                                    @endphp

                                    <article class="relative rounded-xl border border-slate-800 bg-slate-900 px-6 py-5">
                                        {{-- Status bar --}}
                                        <div class="absolute left-0 top-4 bottom-4 w-0.5 rounded-r-full {{ $barColor }}"></div>

                                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                            <div class="space-y-1.5">
                                                <h3 class="text-[15px] font-semibold text-white">{{ $branch->branch_name }}</h3>
                                                <div class="flex items-center gap-1.5 text-[13px] text-slate-400">
                                                    <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    </svg>
                                                    {{ $branch->branch_address }}
                                                </div>
                                                @if ($branch->branch_phone)
                                                    <div class="flex items-center gap-1.5 text-[13px] text-slate-400">
                                                        <svg class="h-3.5 w-3.5 shrink-0 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                                        </svg>
                                                        {{ $branch->branch_phone }}
                                                    </div>
                                                @endif

                                                @if ($branch->status === 'rejected' && $branch->rejection_reason)
                                                    <div class="mt-2 rounded-lg border border-red-500/20 bg-red-500/[.06] px-3 py-2">
                                                        <p class="text-[11px] font-semibold uppercase tracking-[.14em] text-red-400 mb-0.5">Rejection reason</p>
                                                        <p class="text-[13px] text-red-300">{{ $branch->rejection_reason }}</p>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="flex items-start gap-3 sm:flex-col sm:items-end">
                                                <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-wide {{ $statusStyles }}">
                                                    @if ($branch->status === 'pending')
                                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                                    @endif
                                                    {{ ucfirst($branch->status) }}
                                                </span>
                                                <span class="text-[11px] text-slate-600">{{ $branch->created_at->format('M j, Y') }}</span>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    {{-- ── Add Branch Form ──────────────────────────────────── --}}
                    <aside>
                        <div class="mb-4">
                            <h2 class="text-base font-semibold text-white">Add a new branch</h2>
                            <p class="mt-1 text-sm text-slate-500">Submit a branch location for superadmin review.</p>
                        </div>

                        <form method="POST" action="{{ route('admin.branches.store') }}" enctype="multipart/form-data"
                              class="rounded-xl border border-slate-800 bg-slate-900 p-6 space-y-5">
                            @csrf

                            <div>
                                <label for="branch_name" class="mb-1.5 block text-sm font-medium text-slate-300">Branch name <span class="text-red-400">*</span></label>
                                <input id="branch_name" name="branch_name" type="text"
                                       value="{{ old('branch_name') }}" required
                                       placeholder="e.g. SM Megamall Branch"
                                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 outline-none focus:border-indigo-400 transition-colors">
                            </div>

                            <div>
                                <label for="branch_address" class="mb-1.5 block text-sm font-medium text-slate-300">Branch address <span class="text-red-400">*</span></label>
                                <textarea id="branch_address" name="branch_address" rows="3" required
                                          placeholder="Full address of the branch"
                                          class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 outline-none focus:border-indigo-400 transition-colors resize-none">{{ old('branch_address') }}</textarea>
                            </div>

                            <div>
                                <label for="branch_phone" class="mb-1.5 block text-sm font-medium text-slate-300">Branch phone <span class="text-slate-500 text-xs font-normal">(optional)</span></label>
                                <input id="branch_phone" name="branch_phone" type="tel"
                                       value="{{ old('branch_phone') }}"
                                       placeholder="+63 900 000 0000"
                                       class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white placeholder-slate-600 outline-none focus:border-indigo-400 transition-colors">
                            </div>

                            <div class="border-t border-slate-800 pt-5 space-y-4">
                                <div>
                                    <p class="text-sm font-semibold text-white">Safety check</p>
                                    <p class="mt-1 text-xs leading-5 text-slate-500">Upload clear images. A superadmin must review these documents before the branch can be approved.</p>
                                </div>
                                <div>
                                    <label for="valid_id" class="mb-1.5 block text-sm font-medium text-slate-300">Valid ID <span class="text-red-400">*</span></label>
                                    <input id="valid_id" name="valid_id" type="file" accept="image/jpeg,image/png,image/webp" required
                                           class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2.5 text-sm text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                                </div>
                                <div>
                                    <label for="business_permit" class="mb-1.5 block text-sm font-medium text-slate-300">Business permit <span class="text-red-400">*</span></label>
                                    <input id="business_permit" name="business_permit" type="file" accept="image/jpeg,image/png,image/webp" required
                                           class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2.5 text-sm text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                                </div>
                            </div>

                            <div class="border-t border-slate-800 pt-5">
                                <button type="submit"
                                        class="w-full rounded-lg bg-indigo-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/10 transition hover:bg-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-slate-900">
                                    Submit for approval
                                </button>
                                <p class="mt-3 text-center text-xs text-slate-500">Your branch will be reviewed by the superadmin before it goes live.</p>
                            </div>
                        </form>
                    </aside>

                </div>
    </div>
</x-tenant-layout>
