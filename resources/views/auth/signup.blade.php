<x-auth-layout
    title="Sign Up - Salonify"
    :eyebrow="$role === 'salon_owner' ? 'For Salon Owners' : 'Client Membership'"
    :aside-title="$role === 'salon_owner' ? 'Build a salon your clients love.' : 'Book your next self-care ritual.'"
    :aside-copy="$role === 'salon_owner' ? 'Apply in minutes to unlock online booking, queue management, POS, and client records.' : 'Discover trusted local salons, book appointments in seconds, and skip the wait.'"
    :max-width="$role === 'salon_owner' ? 'max-w-2xl' : 'max-w-xl'"
>
    <div class="mb-7 salon-enter">
        <p class="text-[11px] font-semibold uppercase tracking-[.22em] text-[#e88d72]">
            {{ $role === 'salon_owner' ? 'Salon registration' : 'Client registration' }}
        </p>
        <h1 class="salon-serif mt-2 text-3xl tracking-tight text-[#1f2421] sm:text-4xl">
            Create your free account
        </h1>
        <p class="mt-2 text-sm text-[#5f6662]">Start booking better days or build a salon your clients love.</p>
    </div>

    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800 salon-enter" role="status">
            <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-[10px] text-white">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <section class="rounded-2xl border border-[#eae2da] bg-white p-6 shadow-[0_20px_50px_-20px_rgba(13,33,26,0.12)] sm:p-8 salon-enter salon-enter-delay-1">
        <!-- Role Switcher -->
        <div class="mb-7 grid grid-cols-2 gap-1 rounded-xl border border-[#eae2da] bg-[#faf7f2] p-1">
            <a
                href="{{ route('signup', ['role' => 'salon_owner']) }}"
                class="rounded-lg px-3 py-2.5 text-center text-xs font-semibold transition-all duration-200 sm:text-sm {{ $role === 'salon_owner' ? 'bg-[#0d211a] text-white shadow-sm' : 'text-[#5f6662] hover:text-[#1f2421]' }}"
            >
                Salon Owner
            </a>
            <a
                href="{{ route('signup', ['role' => 'client']) }}"
                class="rounded-lg px-3 py-2.5 text-center text-xs font-semibold transition-all duration-200 sm:text-sm {{ $role === 'client' ? 'bg-[#0d211a] text-white shadow-sm' : 'text-[#5f6662] hover:text-[#1f2421]' }}"
            >
                Client
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 salon-enter" role="alert">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('signup.store') }}"
            enctype="multipart/form-data"
            class="space-y-6"
            id="signup-form"
            x-data="{
                step: 1,
                password: '',
                showPassword: false,
                loading: false,
                validIdName: '',
                permitName: '',
                nextStep() {
                    const panel = this.$refs['step' + this.step];
                    const fields = [...panel.querySelectorAll('input, textarea')];
                    if (fields.every((field) => field.checkValidity())) {
                        this.step += 1;
                    } else {
                        const firstInvalid = panel.querySelector(':invalid');
                        if (firstInvalid) firstInvalid.reportValidity();
                    }
                },
                prevStep() {
                    if (this.step > 1) this.step -= 1;
                }
            }"
            @submit="loading = true"
        >
            @csrf
            <input type="hidden" name="role" value="{{ $role }}">

            @if ($role === 'salon_owner')
                <!-- Progress Bar + 3-Step Indicator -->
                <div class="mb-8 space-y-3">
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-[#eae2da]">
                        <div
                            class="h-full rounded-full bg-[#e88d72] transition-all duration-500 ease-[cubic-bezier(.16,1,.3,1)]"
                            :style="`width: ${(step / 3) * 100}%`"
                        ></div>
                    </div>

                    <div class="grid grid-cols-3 gap-2.5">
                        <div
                            class="rounded-xl border p-3 text-center transition-all duration-300"
                            :class="step === 1 ? 'border-[#e88d72] bg-[#ffc0af]/20' : (step > 1 ? 'border-[#0d211a]/25 bg-[#0d211a]/5' : 'border-[#eae2da] bg-[#faf7f2]')"
                        >
                            <span
                                class="block text-[10px] font-semibold uppercase tracking-[.16em]"
                                :class="step === 1 ? 'text-[#d9785c]' : (step > 1 ? 'text-[#0d211a]' : 'text-[#5f6662]')"
                                x-text="step > 1 ? '✓ Step 1' : 'Step 1'"
                            >Step 1</span>
                            <span class="mt-1 block text-xs font-semibold text-[#1f2421] sm:text-sm">Owner details</span>
                        </div>

                        <div
                            class="rounded-xl border p-3 text-center transition-all duration-300"
                            :class="step === 2 ? 'border-[#e88d72] bg-[#ffc0af]/20' : (step > 2 ? 'border-[#0d211a]/25 bg-[#0d211a]/5' : 'border-[#eae2da] bg-[#faf7f2]')"
                        >
                            <span
                                class="block text-[10px] font-semibold uppercase tracking-[.16em]"
                                :class="step === 2 ? 'text-[#d9785c]' : (step > 2 ? 'text-[#0d211a]' : 'text-[#5f6662]')"
                                x-text="step > 2 ? '✓ Step 2' : 'Step 2'"
                            >Step 2</span>
                            <span class="mt-1 block text-xs font-semibold sm:text-sm" :class="step >= 2 ? 'text-[#1f2421]' : 'text-[#5f6662]'">Salon details</span>
                        </div>

                        <div
                            class="rounded-xl border p-3 text-center transition-all duration-300"
                            :class="step === 3 ? 'border-[#e88d72] bg-[#ffc0af]/20' : 'border-[#eae2da] bg-[#faf7f2]'"
                        >
                            <span
                                class="block text-[10px] font-semibold uppercase tracking-[.16em]"
                                :class="step === 3 ? 'text-[#d9785c]' : 'text-[#5f6662]'"
                            >Step 3</span>
                            <span class="mt-1 block text-xs font-semibold sm:text-sm" :class="step === 3 ? 'text-[#1f2421]' : 'text-[#5f6662]'">Safety check</span>
                        </div>
                    </div>
                </div>

                <!-- Step 1: Owner Details -->
                <fieldset
                    x-ref="step1"
                    x-show="step === 1"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="space-y-5"
                >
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
                    <button type="button" @click="nextStep()" class="salon-cta group flex w-full items-center justify-center gap-2 rounded-full py-3.5 text-sm font-bold">
                        <span>Continue to salon details</span>
                        <span class="transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">→</span>
                    </button>
                </fieldset>

                <!-- Step 2: Salon Details -->
                <fieldset
                    x-cloak
                    x-ref="step2"
                    x-show="step === 2"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="space-y-5"
                >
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
                        <button type="button" @click="prevStep()" class="w-1/3 rounded-full border border-[#eae2da] bg-[#faf7f2] py-3.5 text-sm font-semibold text-[#1f2421] transition hover:border-[#d9785c]/50 hover:bg-white">
                            Back
                        </button>
                        <button type="button" @click="nextStep()" class="salon-cta group flex flex-1 items-center justify-center gap-2 rounded-full py-3.5 text-sm font-bold">
                            <span>Continue to safety check</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">→</span>
                        </button>
                    </div>
                </fieldset>

                <!-- Step 3: Verification & Password -->
                <fieldset
                    x-cloak
                    x-ref="step3"
                    x-show="step === 3"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="space-y-5"
                >
                    <div>
                        <h2 class="salon-serif text-2xl text-[#1f2421]">Complete your application</h2>
                        <p class="mt-1 text-sm text-[#5f6662]">Upload clear documents. A super admin will review your salon before activation.</p>
                    </div>

                    <!-- Valid ID Dropzone -->
                    <div>
                        <label for="valid_id" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Valid ID *</label>
                        <div
                            class="relative flex items-center justify-between gap-3 rounded-xl border border-dashed px-4 py-3.5 transition-colors duration-200"
                            :class="validIdName ? 'border-[#0d211a]/40 bg-[#0d211a]/5' : 'border-[#eae2da] bg-[#faf7f2] hover:border-[#e88d72]'"
                        >
                            <div class="flex items-center gap-3 overflow-hidden">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-xs font-bold transition-colors"
                                    :class="validIdName ? 'bg-[#0d211a] text-white' : 'bg-white text-[#5f6662] border border-[#eae2da]'"
                                    x-text="validIdName ? '✓' : 'ID'"
                                >ID</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-[#1f2421]" x-text="validIdName || 'Upload government-issued ID'">Upload government-issued ID</p>
                                    <p class="text-xs text-[#5f6662]" x-text="validIdName ? 'Click to replace file' : 'PNG or JPG image'">PNG or JPG image</p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-[#1f2421] shadow-xs ring-1 ring-[#eae2da]">Browse</span>
                            <input
                                id="valid_id"
                                name="valid_id"
                                required
                                type="file"
                                accept="image/*"
                                @change="validIdName = $event.target.files[0]?.name || ''"
                                class="absolute inset-0 h-full w-full cursor-pointer opacity-0"
                            >
                        </div>
                    </div>

                    <!-- Business Permit Dropzone -->
                    <div>
                        <label for="business_permit" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Business permit *</label>
                        <div
                            class="relative flex items-center justify-between gap-3 rounded-xl border border-dashed px-4 py-3.5 transition-colors duration-200"
                            :class="permitName ? 'border-[#0d211a]/40 bg-[#0d211a]/5' : 'border-[#eae2da] bg-[#faf7f2] hover:border-[#e88d72]'"
                        >
                            <div class="flex items-center gap-3 overflow-hidden">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-xs font-bold transition-colors"
                                    :class="permitName ? 'bg-[#0d211a] text-white' : 'bg-white text-[#5f6662] border border-[#eae2da]'"
                                    x-text="permitName ? '✓' : 'DOC'"
                                >DOC</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-[#1f2421]" x-text="permitName || 'Upload business permit'">Upload business permit</p>
                                    <p class="text-xs text-[#5f6662]" x-text="permitName ? 'Click to replace file' : 'PNG or JPG image'">PNG or JPG image</p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-[#1f2421] shadow-xs ring-1 ring-[#eae2da]">Browse</span>
                            <input
                                id="business_permit"
                                name="business_permit"
                                required
                                type="file"
                                accept="image/*"
                                @change="permitName = $event.target.files[0]?.name || ''"
                                class="absolute inset-0 h-full w-full cursor-pointer opacity-0"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="password" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Password *</label>
                            <div class="relative">
                                <input id="password" name="password" required :type="showPassword ? 'text' : 'password'" minlength="8" autocomplete="new-password" x-model="password" class="salon-input pr-11">
                                <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Hide password' : 'Show password'" class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#5f6662] transition-colors hover:text-[#1f2421] focus:outline-none">
                                    <svg x-show="!showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <svg x-cloak x-show="showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.94 10.94 0 0112 19c-6.5 0-10-7-10-7a18.45 18.45 0 015.06-5.94"></path><path d="M9.9 4.24A10.94 10.94 0 0112 5c6.5 0 10 7 10 7a18.5 18.5 0 01-2.16 3.19"></path><path d="M1 1l22 22"></path></svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="password_confirmation" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Confirm password *</label>
                            <input id="password_confirmation" name="password_confirmation" required :type="showPassword ? 'text' : 'password'" minlength="8" autocomplete="new-password" class="salon-input">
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
                        <button type="button" @click="prevStep()" class="w-1/3 rounded-full border border-[#eae2da] bg-[#faf7f2] py-3.5 text-sm font-semibold text-[#1f2421] transition hover:border-[#d9785c]/50 hover:bg-white">
                            Back
                        </button>
                        <button type="submit" :disabled="loading" class="salon-cta flex flex-1 items-center justify-center gap-2 rounded-full py-3.5 text-sm font-bold">
                            <svg x-cloak x-show="loading" class="h-4 w-4 animate-spin text-[#1b1311]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path></svg>
                            <span x-text="loading ? 'Submitting application...' : 'Submit for review'">Submit for review</span>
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
                        <div class="relative">
                            <input id="password" name="password" required :type="showPassword ? 'text' : 'password'" minlength="8" autocomplete="new-password" x-model="password" class="salon-input pr-11">
                            <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Hide password' : 'Show password'" class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#5f6662] transition-colors hover:text-[#1f2421] focus:outline-none">
                                <svg x-show="!showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                <svg x-cloak x-show="showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.94 10.94 0 0112 19c-6.5 0-10-7-10-7a18.45 18.45 0 015.06-5.94"></path><path d="M9.9 4.24A10.94 10.94 0 0112 5c6.5 0 10 7 10 7a18.5 18.5 0 01-2.16 3.19"></path><path d="M1 1l22 22"></path></svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Confirm password *</label>
                        <input id="password_confirmation" name="password_confirmation" required :type="showPassword ? 'text' : 'password'" minlength="8" autocomplete="new-password" class="salon-input">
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
                <button type="submit" :disabled="loading" class="salon-cta group flex w-full items-center justify-center gap-2 rounded-full py-3.5 text-sm font-bold">
                    <svg x-cloak x-show="loading" class="h-4 w-4 animate-spin text-[#1b1311]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path></svg>
                    <span x-text="loading ? 'Creating account...' : 'Create account'">Create account</span>
                    <span x-show="!loading" class="transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">→</span>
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
</x-auth-layout>
