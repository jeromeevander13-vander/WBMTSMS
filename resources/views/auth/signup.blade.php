<x-auth-layout
    title="Sign Up - Salonify"
    :eyebrow="$role === 'salon_owner' ? 'For Salon Owners' : 'Client Membership'"
    :aside-title="$role === 'salon_owner' ? 'Build a salon your clients love.' : 'Book your next self-care ritual.'"
    :aside-copy="$role === 'salon_owner' ? 'Apply in minutes to unlock online booking, queue management, POS, and client records.' : 'Discover trusted local salons, book appointments in seconds, and skip the wait.'"
    :max-width="$role === 'salon_owner' ? 'max-w-2xl' : 'max-w-xl'"
>
    <div class="mb-7">
        <p class="text-[11px] font-semibold uppercase tracking-[.22em] text-[#e88d72]">
            {{ $role === 'salon_owner' ? 'Salon registration' : 'Client registration' }}
        </p>
        <h1 class="salon-serif mt-2 text-3xl tracking-tight text-[#1f2421] sm:text-4xl">
            Create your free account
        </h1>
        <p class="mt-2 text-sm text-[#5f6662]">Start booking better days or build a salon your clients love.</p>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800" role="status">
            {{ session('success') }}
        </div>
    @endif

    <section class="rounded-2xl border border-[#eae2da] bg-white p-6 shadow-[0_20px_50px_-20px_rgba(13,33,26,0.12)] sm:p-8">
        <!-- Role Switcher -->
        <div class="mb-7 grid grid-cols-2 gap-1 rounded-xl border border-[#eae2da] bg-[#faf7f2] p-1">
            <a
                href="{{ route('signup', ['role' => 'salon_owner']) }}"
                class="rounded-lg px-3 py-2.5 text-center text-xs font-semibold transition-colors sm:text-sm {{ $role === 'salon_owner' ? 'bg-[#0d211a] text-white shadow-sm' : 'text-[#5f6662] hover:text-[#1f2421]' }}"
            >
                Salon Owner
            </a>
            <a
                href="{{ route('signup', ['role' => 'client']) }}"
                class="rounded-lg px-3 py-2.5 text-center text-xs font-semibold transition-colors sm:text-sm {{ $role === 'client' ? 'bg-[#0d211a] text-white shadow-sm' : 'text-[#5f6662] hover:text-[#1f2421]' }}"
            >
                Client
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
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
                <!-- 3-Step Indicator -->
                <div class="mb-8 grid grid-cols-3 gap-2.5" id="step-indicator">
                    <div data-indicator="1" class="rounded-xl border border-[#e88d72] bg-[#ffc0af]/20 p-3 text-center transition-colors">
                        <span class="block text-[10px] font-semibold uppercase tracking-[.16em] text-[#d9785c]">Step 1</span>
                        <span class="mt-1 block text-xs font-semibold text-[#1f2421] sm:text-sm">Owner details</span>
                    </div>
                    <div data-indicator="2" class="rounded-xl border border-[#eae2da] bg-[#faf7f2] p-3 text-center transition-colors">
                        <span class="block text-[10px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Step 2</span>
                        <span class="mt-1 block text-xs font-semibold text-[#5f6662] sm:text-sm">Salon details</span>
                    </div>
                    <div data-indicator="3" class="rounded-xl border border-[#eae2da] bg-[#faf7f2] p-3 text-center transition-colors">
                        <span class="block text-[10px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Step 3</span>
                        <span class="mt-1 block text-xs font-semibold text-[#5f6662] sm:text-sm">Safety check</span>
                    </div>
                </div>

                <!-- Step 1: Owner Details -->
                <fieldset data-step="1" class="space-y-5">
                    <div>
                        <h2 class="salon-serif text-2xl text-[#1f2421]">Tell us about you</h2>
                        <p class="mt-1 text-sm text-[#5f6662]">Your contact details help us review your application.</p>
                    </div>
                    <div>
                        <label for="name" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Full name *</label>
                        <input id="name" name="name" value="{{ old('name') }}" required type="text" placeholder="Your name" class="salon-input">
                    </div>
                    <div>
                        <label for="email" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Email address *</label>
                        <input id="email" name="email" value="{{ old('email') }}" required type="email" placeholder="you@example.com" autocomplete="email" class="salon-input">
                    </div>
                    <div>
                        <label for="phone" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Personal phone number *</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" required type="tel" placeholder="09XX XXX XXXX" class="salon-input">
                    </div>
                    <button type="button" data-next class="salon-cta flex w-full items-center justify-center gap-2 rounded-full py-3.5 text-sm font-bold">
                        <span>Continue to salon details</span>
                        <span aria-hidden="true">→</span>
                    </button>
                </fieldset>

                <!-- Step 2: Salon Details -->
                <fieldset data-step="2" class="hidden space-y-5">
                    <div>
                        <h2 class="salon-serif text-2xl text-[#1f2421]">Tell us about your salon</h2>
                        <p class="mt-1 text-sm text-[#5f6662]">Use the details your future clients will recognize.</p>
                    </div>
                    <div>
                        <label for="salon_name" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Salon name *</label>
                        <input id="salon_name" name="salon_name" value="{{ old('salon_name') }}" required type="text" placeholder="e.g. Mantilla Salon & Spa" class="salon-input">
                    </div>
                    <div>
                        <label for="salon_address" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Salon address *</label>
                        <textarea id="salon_address" name="salon_address" required rows="3" placeholder="Building, street, barangay, city" class="salon-input">{{ old('salon_address') }}</textarea>
                    </div>
                    <div>
                        <label for="salon_phone" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Salon phone number *</label>
                        <input id="salon_phone" name="salon_phone" value="{{ old('salon_phone') }}" required type="tel" placeholder="Salon contact number" class="salon-input">
                    </div>
                    <div class="flex gap-3 pt-1">
                        <button type="button" data-prev class="w-1/3 rounded-full border border-[#eae2da] bg-[#faf7f2] py-3.5 text-sm font-semibold text-[#1f2421] transition hover:border-[#d9785c]/50 hover:bg-white">
                            Back
                        </button>
                        <button type="button" data-next class="salon-cta flex flex-1 items-center justify-center gap-2 rounded-full py-3.5 text-sm font-bold">
                            <span>Continue to safety check</span>
                            <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </fieldset>

                <!-- Step 3: Verification & Password -->
                <fieldset data-step="3" class="hidden space-y-5">
                    <div>
                        <h2 class="salon-serif text-2xl text-[#1f2421]">Complete your application</h2>
                        <p class="mt-1 text-sm text-[#5f6662]">Upload clear documents. A super admin will review your salon before activation.</p>
                    </div>
                    <div>
                        <label for="valid_id" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Valid ID *</label>
                        <input id="valid_id" name="valid_id" required type="file" accept="image/*" class="block w-full rounded-xl border border-[#eae2da] bg-[#faf7f2] text-sm text-[#5f6662] file:mr-4 file:cursor-pointer file:border-0 file:bg-[#0d211a] file:px-4 file:py-3 file:text-xs file:font-semibold file:uppercase file:tracking-wider file:text-white hover:file:bg-[#163329]">
                    </div>
                    <div>
                        <label for="business_permit" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Business permit *</label>
                        <input id="business_permit" name="business_permit" required type="file" accept="image/*" class="block w-full rounded-xl border border-[#eae2da] bg-[#faf7f2] text-sm text-[#5f6662] file:mr-4 file:cursor-pointer file:border-0 file:bg-[#0d211a] file:px-4 file:py-3 file:text-xs file:font-semibold file:uppercase file:tracking-wider file:text-white hover:file:bg-[#163329]">
                    </div>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="password" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Password *</label>
                            <input id="password" name="password" required type="password" minlength="8" autocomplete="new-password" x-model="password" class="salon-input">
                        </div>
                        <div>
                            <label for="password_confirmation" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Confirm password *</label>
                            <input id="password_confirmation" name="password_confirmation" required type="password" minlength="8" autocomplete="new-password" class="salon-input">
                        </div>
                    </div>
                    <div>
                        <div class="flex gap-1.5">
                            <span class="h-1.5 flex-1 rounded-full transition-colors duration-300" :class="password.length >= 8 ? 'bg-[#e88d72]' : 'bg-[#eae2da]'"></span>
                            <span class="h-1.5 flex-1 rounded-full transition-colors duration-300" :class="password.length >= 10 ? 'bg-[#e88d72]' : 'bg-[#eae2da]'"></span>
                            <span class="h-1.5 flex-1 rounded-full transition-colors duration-300" :class="password.length >= 12 ? 'bg-[#0d211a]' : 'bg-[#eae2da]'"></span>
                        </div>
                        <p class="mt-2 text-xs text-[#5f6662]">Must be at least 8 characters.</p>
                    </div>
                    <div class="flex gap-3 pt-1">
                        <button type="button" data-prev class="w-1/3 rounded-full border border-[#eae2da] bg-[#faf7f2] py-3.5 text-sm font-semibold text-[#1f2421] transition hover:border-[#d9785c]/50 hover:bg-white">
                            Back
                        </button>
                        <button type="submit" class="salon-cta flex-1 rounded-full py-3.5 text-sm font-bold">
                            Submit for review
                        </button>
                    </div>
                </fieldset>
            @else
                <!-- Client Signup -->
                <div>
                    <label for="name" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Full name *</label>
                    <input id="name" name="name" value="{{ old('name') }}" required type="text" placeholder="Your name" class="salon-input">
                </div>
                <div>
                    <label for="email" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Email address *</label>
                    <input id="email" name="email" value="{{ old('email') }}" required type="email" placeholder="you@example.com" autocomplete="email" class="salon-input">
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label for="password" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Password *</label>
                        <input id="password" name="password" required type="password" minlength="8" autocomplete="new-password" x-model="password" class="salon-input">
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Confirm password *</label>
                        <input id="password_confirmation" name="password_confirmation" required type="password" minlength="8" autocomplete="new-password" class="salon-input">
                    </div>
                </div>
                <div>
                    <div class="flex gap-1.5">
                        <span class="h-1.5 flex-1 rounded-full transition-colors duration-300" :class="password.length >= 8 ? 'bg-[#e88d72]' : 'bg-[#eae2da]'"></span>
                        <span class="h-1.5 flex-1 rounded-full transition-colors duration-300" :class="password.length >= 10 ? 'bg-[#e88d72]' : 'bg-[#eae2da]'"></span>
                        <span class="h-1.5 flex-1 rounded-full transition-colors duration-300" :class="password.length >= 12 ? 'bg-[#0d211a]' : 'bg-[#eae2da]'"></span>
                    </div>
                    <p class="mt-2 text-xs text-[#5f6662]">Must be at least 8 characters.</p>
                </div>
                <button type="submit" class="salon-cta group flex w-full items-center justify-center gap-2 rounded-full py-3.5 text-sm font-bold">
                    <span>Create account</span>
                    <span class="transition-transform group-hover:translate-x-0.5" aria-hidden="true">→</span>
                </button>
            @endif
        </form>

        <footer class="mt-8 flex flex-col items-center justify-between gap-3 border-t border-[#eae2da] pt-6 text-sm sm:flex-row">
            <span class="text-[#5f6662]">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-[#0d211a] underline decoration-[#e88d72] decoration-2 underline-offset-4 transition-colors hover:text-[#d9785c]">Sign in</a>
            </span>
            <a href="{{ route('home') }}" class="font-medium text-[#5f6662] transition-colors hover:text-[#1f2421]">Back to Salonify</a>
        </footer>
    </section>

    @if ($role === 'salon_owner')
    <script>
        const form = document.getElementById('signup-form');
        let currentStep = 1;
        const showStep = (step) => {
            currentStep = step;
            form.querySelectorAll('[data-step]').forEach((panel) => panel.classList.toggle('hidden', Number(panel.dataset.step) !== step));
            form.querySelectorAll('[data-indicator]').forEach((indicator) => {
                const active = Number(indicator.dataset.indicator) === step;
                indicator.classList.toggle('border-[#e88d72]', active);
                indicator.classList.toggle('bg-[#ffc0af]/20', active);
                indicator.classList.toggle('border-[#eae2da]', !active);
                indicator.classList.toggle('bg-[#faf7f2]', !active);
                const [label, title] = indicator.querySelectorAll('span');
                label.className = active
                    ? 'block text-[10px] font-semibold uppercase tracking-[.16em] text-[#d9785c]'
                    : 'block text-[10px] font-semibold uppercase tracking-[.16em] text-[#5f6662]';
                title.className = active
                    ? 'mt-1 block text-xs font-semibold text-[#1f2421] sm:text-sm'
                    : 'mt-1 block text-xs font-semibold text-[#5f6662] sm:text-sm';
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
</x-auth-layout>
