<!DOCTYPE html>
<html lang="en" class="bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Salonify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-12 sm:px-8">
        <div class="pointer-events-none absolute left-1/2 top-1/2 h-[36rem] w-[36rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-pink-500/10 blur-3xl"></div>
        <div class="relative w-full {{ $role === 'salon_owner' ? 'max-w-3xl' : 'max-w-xl' }}">
            <header class="mb-8 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-2xl font-bold tracking-tight text-white">
                    
                    Salonify
                </a>
                <h1 class="mt-8 text-3xl font-bold tracking-tight text-white">Create your free account</h1>
                <p class="mt-2 text-sm text-slate-400">Start booking better days or build a salon your clients love.</p>
            </header>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-400/20 bg-emerald-500/10 p-4 text-sm text-emerald-300" role="status">{{ session('success') }}</div>
            @endif

            <section class="rounded-2xl border border-slate-800 bg-slate-900/80 p-6 shadow-2xl shadow-black/30 backdrop-blur-sm sm:p-8">
                <div class="mb-7 grid grid-cols-2 gap-1 rounded-xl border border-slate-800 bg-slate-950/70 p-1">
                    <a href="{{ route('signup', ['role' => 'salon_owner']) }}" class="rounded-lg px-3 py-3 text-center text-sm font-semibold transition duration-200 {{ $role === 'salon_owner' ? 'bg-pink-600 text-white shadow-lg shadow-pink-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">Salon Owner</a>
                    <a href="{{ route('signup', ['role' => 'client']) }}" class="rounded-lg px-3 py-3 text-center text-sm font-semibold transition duration-200 {{ $role === 'client' ? 'bg-pink-600 text-white shadow-lg shadow-pink-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">Client</a>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-400/20 bg-red-500/10 p-4 text-sm text-red-300" role="alert">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('signup.store') }}" enctype="multipart/form-data" class="space-y-6" id="signup-form" x-data="{ password: '' }">
                    @csrf
                    <input type="hidden" name="role" value="{{ $role }}">

                    @if ($role === 'salon_owner')
                        <div class="mb-8 grid grid-cols-3 gap-2" id="step-indicator">
                            <div data-indicator="1" class="rounded-lg border border-pink-400/40 bg-pink-400/10 p-3 text-center"><span class="block text-[11px] font-semibold uppercase tracking-wider text-pink-300">Step 1</span><span class="mt-1 block text-xs font-semibold text-white sm:text-sm">Owner details</span></div>
                            <div data-indicator="2" class="rounded-lg border border-slate-800 p-3 text-center"><span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600">Step 2</span><span class="mt-1 block text-xs font-semibold text-slate-500 sm:text-sm">Salon details</span></div>
                            <div data-indicator="3" class="rounded-lg border border-slate-800 p-3 text-center"><span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600">Step 3</span><span class="mt-1 block text-xs font-semibold text-slate-500 sm:text-sm">Safety check</span></div>
                        </div>

                        <fieldset data-step="1" class="space-y-5">
                            <div><h2 class="text-xl font-semibold text-white">Tell us about you</h2><p class="mt-1 text-sm text-slate-400">Your contact details help us review your application.</p></div>
                            <div><label for="name" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Full name *</label><input id="name" name="name" value="{{ old('name') }}" required type="text" placeholder="Your name" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50 placeholder:text-slate-600"></div>
                            <div><label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Email address *</label><input id="email" name="email" value="{{ old('email') }}" required type="email" placeholder="you@example.com" autocomplete="email" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50 placeholder:text-slate-600"></div>
                            <div><label for="phone" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Personal phone number *</label><input id="phone" name="phone" value="{{ old('phone') }}" required type="tel" placeholder="09XX XXX XXXX" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50 placeholder:text-slate-600"></div>
                            <button type="button" data-next class="w-full rounded-xl bg-orange-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-500/15 transition hover:-translate-y-0.5 hover:bg-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">Continue to salon details <span class="ml-1">→</span></button>
                        </fieldset>

                        <fieldset data-step="2" class="hidden space-y-5">
                            <div><h2 class="text-xl font-semibold text-white">Tell us about your salon</h2><p class="mt-1 text-sm text-slate-400">Use the details your future clients will recognize.</p></div>
                            <div><label for="salon_name" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Salon name *</label><input id="salon_name" name="salon_name" value="{{ old('salon_name') }}" required type="text" placeholder="e.g. Mantilla Salon & Spa" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50 placeholder:text-slate-600"></div>
                            <div><label for="salon_address" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Salon address *</label><textarea id="salon_address" name="salon_address" required rows="3" placeholder="Building, street, barangay, city" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50 placeholder:text-slate-600">{{ old('salon_address') }}</textarea></div>
                            <div><label for="salon_phone" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Salon phone number *</label><input id="salon_phone" name="salon_phone" value="{{ old('salon_phone') }}" required type="tel" placeholder="Salon contact number" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50 placeholder:text-slate-600"></div>
                            <div class="flex gap-3"><button type="button" data-prev class="w-1/3 rounded-xl border border-slate-700 py-3.5 text-sm font-semibold text-slate-300 transition hover:bg-slate-800">Back</button><button type="button" data-next class="flex-1 rounded-xl bg-orange-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-500/15 transition hover:-translate-y-0.5 hover:bg-orange-500">Continue to safety check <span class="ml-1">→</span></button></div>
                        </fieldset>

                        <fieldset data-step="3" class="hidden space-y-5">
                            <div><h2 class="text-xl font-semibold text-white">Complete your application</h2><p class="mt-1 text-sm text-slate-400">Upload clear documents. A super admin will review your salon before activation.</p></div>
                            <div><label for="valid_id" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Valid ID *</label><input id="valid_id" name="valid_id" required type="file" accept="image/*" class="block w-full rounded-xl border border-slate-700 bg-slate-950/50 text-sm text-slate-400 file:mr-4 file:border-0 file:bg-orange-600 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-white"></div>
                            <div><label for="business_permit" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Business permit *</label><input id="business_permit" name="business_permit" required type="file" accept="image/*" class="block w-full rounded-xl border border-slate-700 bg-slate-950/50 text-sm text-slate-400 file:mr-4 file:border-0 file:bg-orange-600 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-white"></div>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2"><div><label for="password" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Password *</label><input id="password" name="password" required type="password" minlength="8" autocomplete="new-password" x-model="password" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50"></div><div><label for="password_confirmation" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Confirm password *</label><input id="password_confirmation" name="password_confirmation" required type="password" minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50"></div></div>
                            <div><div class="flex gap-1"><span class="h-1.5 flex-1 rounded-full" :class="password.length >= 8 ? 'bg-orange-500' : 'bg-slate-700'"></span><span class="h-1.5 flex-1 rounded-full" :class="password.length >= 10 ? 'bg-orange-500' : 'bg-slate-700'"></span><span class="h-1.5 flex-1 rounded-full" :class="password.length >= 12 ? 'bg-emerald-400' : 'bg-slate-700'"></span></div><p class="mt-2 text-xs text-slate-500">Must be at least 8 characters.</p></div>
                            <div class="flex gap-3"><button type="button" data-prev class="w-1/3 rounded-xl border border-slate-700 py-3.5 text-sm font-semibold text-slate-300 transition hover:bg-slate-800">Back</button><button type="submit" class="flex-1 rounded-xl bg-orange-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-500/20 transition hover:-translate-y-0.5 hover:bg-orange-500">Submit for review</button></div>
                        </fieldset>
                    @else
                        <div><label for="name" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Full name *</label><input id="name" name="name" value="{{ old('name') }}" required type="text" placeholder="Your name" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50 placeholder:text-slate-600"></div>
                        <div><label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Email address *</label><input id="email" name="email" value="{{ old('email') }}" required type="email" placeholder="you@example.com" autocomplete="email" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50 placeholder:text-slate-600"></div>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2"><div><label for="password" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Password *</label><input id="password" name="password" required type="password" minlength="8" autocomplete="new-password" x-model="password" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50"></div><div><label for="password_confirmation" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Confirm password *</label><input id="password_confirmation" name="password_confirmation" required type="password" minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-700 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50"></div></div>
                        <div><div class="flex gap-1"><span class="h-1.5 flex-1 rounded-full" :class="password.length >= 8 ? 'bg-orange-500' : 'bg-slate-700'"></span><span class="h-1.5 flex-1 rounded-full" :class="password.length >= 10 ? 'bg-orange-500' : 'bg-slate-700'"></span><span class="h-1.5 flex-1 rounded-full" :class="password.length >= 12 ? 'bg-emerald-400' : 'bg-slate-700'"></span></div><p class="mt-2 text-xs text-slate-500">Must be at least 8 characters.</p></div>
                        <button type="submit" class="group flex w-full items-center justify-center gap-2 rounded-xl bg-orange-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-500/20 transition duration-200 hover:-translate-y-0.5 hover:bg-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">Create account <span class="transition-transform group-hover:translate-x-0.5">→</span></button>
                    @endif
                </form>

                <footer class="mt-8 flex flex-col items-center justify-between gap-3 border-t border-slate-800 pt-6 text-sm sm:flex-row"><span class="text-slate-500">Already have an account? <a href="{{ route('login') }}" class="font-medium text-orange-300 hover:text-orange-200">Sign in</a></span><a href="{{ route('home') }}" class="font-medium text-slate-400 hover:text-white">Back to Salonify</a></footer>
            </section>
        </div>
    </main>

    @if ($role === 'salon_owner')
    <script>
        const form = document.getElementById('signup-form');
        let currentStep = 1;
        const showStep = (step) => {
            currentStep = step;
            form.querySelectorAll('[data-step]').forEach((panel) => panel.classList.toggle('hidden', Number(panel.dataset.step) !== step));
            form.querySelectorAll('[data-indicator]').forEach((indicator) => {
                const active = Number(indicator.dataset.indicator) === step;
                indicator.classList.toggle('border-pink-400/40', active);
                indicator.classList.toggle('bg-pink-400/10', active);
                indicator.classList.toggle('border-slate-800', !active);
                indicator.querySelector('span').className = active ? 'block text-[11px] font-semibold uppercase tracking-wider text-pink-300' : 'block text-[11px] font-semibold uppercase tracking-wider text-slate-600';
            });
        };
        form.querySelectorAll('[data-next]').forEach((button) => button.addEventListener('click', () => {
            const panel = form.querySelector(`[data-step="${currentStep}"]`);
            if ([...panel.querySelectorAll('input, textarea')].every((input) => input.checkValidity())) showStep(currentStep + 1);
            else panel.querySelector(':invalid').reportValidity();
        }));
        form.querySelectorAll('[data-prev]').forEach((button) => button.addEventListener('click', () => showStep(currentStep - 1)));
    </script>
    @endif
</body>
</html>
