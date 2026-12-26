<x-tenant-layout title="Staff Profiles">
    <div class="space-y-8" x-data="{ addModal: false }">
        <!-- Header -->
        <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">Team Management</span>
                    <span class="text-slate-600">&bull;</span>
                    <span class="text-xs text-slate-400">{{ $staffMembers->count() }} {{ Str::plural('Staff Profile', $staffMembers->count()) }}</span>
                </div>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-white sm:text-3xl">Salon Staff Profiles</h2>
                <p class="mt-1 text-sm text-slate-400">Manage your salon staff profiles, contact information, positions, and photos.</p>
            </div>
            <button type="button" @click="addModal = true" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-xs font-bold text-slate-950 transition hover:bg-emerald-400 shadow-lg shadow-emerald-500/10">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add Staff Profile</span>
            </button>
        </section>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-300 flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <span class="text-emerald-400 font-bold">&check;</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300">
                <p class="font-semibold mb-1">Please correct the following:</p>
                <ul class="list-disc space-y-1 pl-5 text-xs text-red-200">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Staff Profiles Grid -->
        <section aria-labelledby="staff-profiles-heading">
            <h3 id="staff-profiles-heading" class="sr-only">Staff Profiles</h3>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($staffMembers as $member)
                    <article class="relative flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 transition hover:border-slate-700 hover:shadow-xl">
                        <div>
                            <!-- Profile Header -->
                            <div class="flex items-start gap-4">
                                @if ($member->photo_path)
                                    <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->name }}" class="h-16 w-16 rounded-2xl object-cover border-2 border-emerald-500/30 shrink-0">
                                @else
                                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500/20 to-teal-500/10 text-xl font-bold text-emerald-300 border border-emerald-500/20">
                                        {{ strtoupper(substr($member->name, 0, 2)) }}
                                    </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-bold text-white text-base truncate">{{ $member->name }}</h4>
                                        <span class="inline-flex items-center rounded-full bg-emerald-500/10 px-2 py-0.5 text-[10px] font-semibold text-emerald-300 border border-emerald-500/20">
                                            Active
                                        </span>
                                    </div>
                                    <p class="text-xs font-semibold text-emerald-400 mt-0.5 truncate">{{ $member->position ?: 'Stylist' }}</p>
                                </div>
                            </div>

                            <!-- Details list -->
                            <div class="mt-5 space-y-2.5 text-xs text-slate-300 border-t border-slate-800/80 pt-4">
                                <div class="flex items-center gap-2.5 text-slate-300">
                                    <svg class="h-4 w-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span class="truncate">{{ $member->phone ?: 'No contact number' }}</span>
                                </div>

                                <div class="flex items-center gap-2.5 text-slate-300">
                                    <svg class="h-4 w-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span class="truncate">{{ $member->email }}</span>
                                </div>

                                <div class="flex items-start gap-2.5 text-slate-300">
                                    <svg class="h-4 w-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span class="truncate">{{ $member->address ?: 'No address specified' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="mt-5 pt-3 border-t border-slate-800 flex items-center justify-between">
                            <span class="text-[11px] text-slate-500">Available for assignment</span>
                            <form method="POST" action="{{ route('tenant.staff.destroy', $member) }}" onsubmit="return confirm('Remove {{ $member->name }} from staff profiles?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-400 hover:text-red-300 transition">
                                    Remove
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-800 bg-slate-900/40 p-12 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-800 text-slate-400 mb-3">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h4 class="text-base font-semibold text-white">No staff profiles registered</h4>
                        <p class="mt-1 text-xs text-slate-400 max-w-sm mx-auto">Add your salon stylists and team members so clients and admins can assign them to bookings and walk-ins.</p>
                        <button type="button" @click="addModal = true" class="mt-4 rounded-xl bg-emerald-500 px-4 py-2 text-xs font-bold text-slate-950 hover:bg-emerald-400 transition">
                            + Add First Staff Profile
                        </button>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Add Staff Profile Modal -->
        <div x-show="addModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" x-cloak>
            <div @click.away="addModal = false" class="w-full max-w-lg rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                    <div>
                        <h3 class="text-lg font-bold text-white">Add Staff Profile</h3>
                        <p class="text-xs text-slate-400">Input staff member details and photo for assignments</p>
                    </div>
                    <button type="button" @click="addModal = false" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
                </div>

                <form method="POST" action="{{ route('tenant.staff.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    <!-- 1. Full Name -->
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Full Name *</label>
                        <input id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Maria Santos" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- 2. Position -->
                        <div>
                            <label for="position" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Position / Role *</label>
                            <input id="position" name="position" value="{{ old('position') }}" required placeholder="e.g. Senior Stylist, Barber" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none">
                        </div>

                        <!-- 3. Contact Number -->
                        <div>
                            <label for="phone" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Contact Number</label>
                            <input id="phone" name="phone" value="{{ old('phone') }}" placeholder="09123456789" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none">
                        </div>
                    </div>

                    <!-- 4. Address -->
                    <div>
                        <label for="address" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Address</label>
                        <input id="address" name="address" value="{{ old('address') }}" placeholder="Street, Barangay, City" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none">
                    </div>

                    <!-- 5. Gmail / Email -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Gmail / Email Address *</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="staff@gmail.com" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none">
                    </div>

                    <!-- 6. Photo -->
                    <div>
                        <label for="photo" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Staff Photo</label>
                        <input id="photo" name="photo" type="file" accept="image/*" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2 text-xs text-slate-300 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-500 file:text-slate-950 hover:file:bg-emerald-400 focus:outline-none">
                        <p class="text-[11px] text-slate-500 mt-1">Upload a JPG, PNG, or WEBP photo (max 2MB).</p>
                    </div>

                    <div class="pt-3 border-t border-slate-800 flex justify-end gap-3">
                        <button type="button" @click="addModal = false" class="rounded-xl border border-slate-700 px-4 py-2.5 text-xs font-semibold text-slate-300 hover:bg-slate-800 transition">
                            Cancel
                        </button>
                        <button type="submit" class="rounded-xl bg-emerald-500 px-5 py-2.5 text-xs font-bold text-slate-950 hover:bg-emerald-400 transition shadow-lg shadow-emerald-500/10">
                            Save Staff Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-tenant-layout>
