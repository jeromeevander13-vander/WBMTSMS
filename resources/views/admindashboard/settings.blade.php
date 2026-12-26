<x-tenant-layout title="Workspace Settings">
    <div class="max-w-3xl space-y-8">
        <section>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-400">Workspace administration</p>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white">Workspace Settings</h2>
            <p class="mt-1 text-sm text-slate-400">Keep your salon profile and contact details up to date.</p>
        </section>

        @if (session('success'))
            <div class="rounded-lg border border-emerald-400/20 bg-emerald-500/10 p-4 text-sm text-emerald-300">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-400/20 bg-red-500/10 p-4 text-sm text-red-300">
                <p class="font-semibold">Please correct the following:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tenant.settings.update') }}" class="space-y-6 rounded-xl border border-slate-800 bg-slate-900 p-6 sm:p-8">
            @csrf
            @method('PUT')
            <div>
                <label for="salon_name" class="mb-2 block text-sm font-medium text-slate-300">Salon name</label>
                <input id="salon_name" name="salon_name" value="{{ old('salon_name', auth()->user()->salon_name) }}" required class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white outline-none focus:border-amber-400">
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="salon_phone" class="mb-2 block text-sm font-medium text-slate-300">Salon phone</label>
                    <input id="salon_phone" name="salon_phone" value="{{ old('salon_phone', auth()->user()->salon_phone) }}" required type="tel" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white outline-none focus:border-amber-400">
                </div>
                <div>
                    <label for="phone" class="mb-2 block text-sm font-medium text-slate-300">Owner phone</label>
                    <input id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" type="tel" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white outline-none focus:border-amber-400">
                </div>
            </div>
            <div>
                <label for="salon_address" class="mb-2 block text-sm font-medium text-slate-300">Salon address</label>
                <textarea id="salon_address" name="salon_address" required rows="4" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white outline-none focus:border-amber-400">{{ old('salon_address', auth()->user()->salon_address) }}</textarea>
            </div>
            <div class="flex justify-end border-t border-slate-800 pt-6">
                <button type="submit" class="rounded-lg bg-amber-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-amber-300">Save workspace settings</button>
            </div>
        </form>
    </div>
</x-tenant-layout>
