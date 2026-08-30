<x-super-admin-layout title="Platform overview">
            <div class="space-y-6">
                <div id="analytics" class="grid grid-cols-1 sm:grid-cols-3 gap-4 scroll-mt-6">
                    <div class="p-5 rounded-xl bg-gray-900 border border-white/10"><p class="text-xs uppercase tracking-wider text-gray-500">Registered salons</p><p class="text-3xl font-bold text-cyan-300 mt-2">{{ $registeredSalons }}</p></div>
                    <div class="p-5 rounded-xl bg-gray-900 border border-white/10"><p class="text-xs uppercase tracking-wider text-gray-500">Pending approvals</p><p class="text-3xl font-bold text-amber-300 mt-2">{{ $pendingCount }}</p></div>
                    <div class="p-5 rounded-xl bg-gray-900 border border-white/10"><p class="text-xs uppercase tracking-wider text-gray-500">Active clients</p><p class="text-3xl font-bold text-emerald-300 mt-2">{{ $activeClients }}</p></div>
                </div>
                @if (session('success'))<div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-sm text-emerald-300">{{ session('success') }}</div>@endif
                @if ($errors->any())<div class="p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-sm text-red-300">{{ $errors->first() }}</div>@endif
                <section id="approvals" class="p-6 rounded-xl bg-gray-900 border border-white/10 scroll-mt-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2"><div><h3 class="text-lg font-bold">Salon approvals</h3><p class="text-sm text-gray-400 mt-1">Review owner details and documents before activating an account.</p></div><span class="text-xs uppercase tracking-wider text-amber-300">{{ $pendingCount }} waiting</span></div>
                    <div class="mt-6 space-y-4">
                        @forelse ($pendingOwners as $owner)
                            <article class="p-4 rounded-xl bg-gray-950 border border-white/10">
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                    <div><h4 class="font-semibold text-white">{{ $owner->salon_name }}</h4><p class="text-sm text-gray-300 mt-1">{{ $owner->name }} · {{ $owner->email }}</p><p class="text-sm text-gray-400 mt-1">Owner: {{ $owner->phone }}</p><p class="text-sm text-gray-400">Salon: {{ $owner->salon_phone }}</p><p class="text-sm text-gray-400 mt-2">{{ $owner->salon_address }}</p></div>
                                    <div><p class="text-xs uppercase tracking-wider text-gray-500 mb-2">Submitted documents</p><div class="flex flex-wrap gap-2"><a target="_blank" href="{{ route('super-admin.salons.document', [$owner, 'valid-id']) }}" class="px-3 py-2 rounded-lg bg-cyan-500/10 text-cyan-300 text-sm">View valid ID</a><a target="_blank" href="{{ route('super-admin.salons.document', [$owner, 'business-permit']) }}" class="px-3 py-2 rounded-lg bg-cyan-500/10 text-cyan-300 text-sm">View business permit</a></div><div class="flex flex-wrap gap-2 mt-5"><form method="POST" action="{{ route('super-admin.salons.approve', $owner) }}">@csrf<button class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-sm font-semibold">Accept application</button></form><form method="POST" action="{{ route('super-admin.salons.reject', $owner) }}" class="flex gap-2"><input name="rejection_reason" required placeholder="Reason for rejection" class="min-w-0 w-48 px-3 py-2 bg-gray-900 border border-white/10 rounded-lg text-sm text-white"><button class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-sm font-semibold">Reject</button></form></div></div>
                                </div>
                            </article>
                        @empty
                            <p class="py-8 text-center text-sm text-gray-500">No salon owner applications are waiting for review.</p>
                        @endforelse
                    </div>
                </section>
            </div>
</x-super-admin-layout>
