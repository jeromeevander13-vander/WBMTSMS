<x-admin-layout>
    <div class="space-y-6">
        <div class="p-6 rounded-2xl bg-gray-900 border border-white/10 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <p class="text-xs uppercase tracking-wider text-emerald-400">Owner controlled access</p>
                <h2 class="text-2xl font-bold text-white mt-1">Staff Accounts</h2>
                <p class="text-sm text-gray-400 mt-2">Create login credentials for the team. Staff members cannot register themselves.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-sm text-emerald-300">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-sm text-red-300">{{ $errors->first() }}</div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <section class="p-6 rounded-2xl bg-gray-900 border border-white/10">
                <h3 class="text-lg font-bold text-white">Create staff login</h3>
                <form method="POST" action="{{ route('admin.staff.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Full name</label>
                        <input id="name" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 bg-gray-950 border border-white/10 rounded-xl text-sm text-white" autocomplete="name">
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Email address</label>
                        <input id="email" name="email" value="{{ old('email') }}" required type="email" class="w-full px-4 py-3 bg-gray-950 border border-white/10 rounded-xl text-sm text-white" autocomplete="email">
                    </div>
                    <div>
                        <label for="position" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Position</label>
                        <input id="position" name="position" value="{{ old('position') }}" required placeholder="e.g. Hair stylist" class="w-full px-4 py-3 bg-gray-950 border border-white/10 rounded-xl text-sm text-white">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Temporary password</label>
                            <input id="password" name="password" required type="password" minlength="8" class="w-full px-4 py-3 bg-gray-950 border border-white/10 rounded-xl text-sm text-white" autocomplete="new-password">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Confirm password</label>
                            <input id="password_confirmation" name="password_confirmation" required type="password" minlength="8" class="w-full px-4 py-3 bg-gray-950 border border-white/10 rounded-xl text-sm text-white" autocomplete="new-password">
                        </div>
                    </div>
                    <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold rounded-xl">Create Staff Account</button>
                </form>
            </section>

            <section class="p-6 rounded-2xl bg-gray-900 border border-white/10">
                <div class="flex items-center justify-between gap-4">
                    <h3 class="text-lg font-bold text-white">Your staff</h3>
                    <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-300">{{ $staffMembers->count() }} accounts</span>
                </div>
                <div class="mt-5 space-y-3">
                    @forelse ($staffMembers as $staff)
                        <div class="p-4 rounded-xl bg-gray-950 border border-white/10">
                            <p class="font-semibold text-white">{{ $staff->name }}</p>
                            <p class="text-sm text-gray-400 mt-1">{{ $staff->email }}</p>
                            <p class="text-xs text-emerald-300 mt-2">{{ $staff->position }} · Staff access</p>
                        </div>
                    @empty
                        <div class="p-8 text-center rounded-xl bg-gray-950 border border-dashed border-white/10">
                            <p class="text-sm text-gray-400">No staff accounts yet.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-admin-layout>
