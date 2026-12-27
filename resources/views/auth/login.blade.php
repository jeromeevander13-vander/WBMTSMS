<x-auth-layout
    :title="$adminLogin ? 'Administrator Sign In - Salonify' : 'Sign In - Salonify'"
    :eyebrow="$adminLogin ? 'Platform Administration' : 'Salonify Member Portal'"
    :aside-title="$adminLogin ? 'Oversee every salon with clarity.' : 'Welcome back to your calmer salon day.'"
    aside-copy="Sign in to manage appointments, check your queue, or book your next treatment."
    max-width="max-w-md"
>
    <div class="mb-7 salon-enter">
        <p class="text-[11px] font-semibold uppercase tracking-[.22em] text-[#e88d72]">
            {{ $adminLogin ? 'Admin access' : 'Account sign in' }}
        </p>
        <h1 class="salon-serif mt-2 text-3xl tracking-tight text-[#1f2421] sm:text-4xl">
            {{ $adminLogin ? 'Administrator sign in' : 'Welcome back' }}
        </h1>
        <p class="mt-2 text-sm text-[#5f6662]">Please enter your details to continue.</p>
    </div>

    @if ($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-700 salon-enter" role="alert">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
            </svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <section class="rounded-2xl border border-[#eae2da] bg-white p-6 shadow-[0_20px_50px_-20px_rgba(13,33,26,0.12)] sm:p-8 salon-enter salon-enter-delay-1">
        <form
            method="POST"
            action="{{ $adminLogin ? route('platform.login.store') : route('login.store') }}"
            class="space-y-5"
            x-data="{
                role: '{{ old('role', 'client') }}',
                showPassword: false,
                loading: false,
                isSalonRole() {
                    return this.role === 'salon_personnel' || this.role === 'salon_owner' || this.role === 'staff';
                }
            }"
            @submit="loading = true"
        >
            @csrf
            @unless ($adminLogin)
                <input type="hidden" name="role" :value="role">

                <fieldset>
                    <legend class="mb-2 text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Account type</legend>
                    <div class="relative grid grid-cols-2 rounded-xl border border-[#eae2da] bg-[#faf7f2] p-1">
                        <!-- Sliding active pill -->
                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-y-1 left-1 w-[calc(50%-0.25rem)] rounded-lg bg-[#0d211a] shadow-sm transition-transform duration-300 ease-[cubic-bezier(.16,1,.3,1)]"
                            :class="isSalonRole() ? 'translate-x-full' : 'translate-x-0'"
                        ></span>

                        <button
                            type="button"
                            @click="role = 'client'"
                            :aria-pressed="!isSalonRole()"
                            :class="!isSalonRole() ? 'text-white' : 'text-[#5f6662] hover:text-[#1f2421]'"
                            class="relative z-10 rounded-lg px-3 py-2.5 text-xs font-semibold transition-colors duration-200"
                        >
                            Client
                        </button>
                        <button
                            type="button"
                            @click="role = 'salon_personnel'"
                            :aria-pressed="isSalonRole()"
                            :class="isSalonRole() ? 'text-white' : 'text-[#5f6662] hover:text-[#1f2421]'"
                            class="relative z-10 rounded-lg px-3 py-2.5 text-xs font-semibold transition-colors duration-200"
                        >
                            Salon Workspace
                        </button>
                    </div>
                </fieldset>
            @endunless

            <div>
                <label for="email" class="mb-2 block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">
                    Email address
                </label>
                <input
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    type="email"
                    autocomplete="email"
                    autofocus
                    placeholder="you@example.com"
                    class="salon-input"
                >
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between gap-3">
                    <label for="password" class="block text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">
                        Password
                    </label>
                    <a href="#" class="text-xs font-medium text-[#704653] transition-colors hover:text-[#d9785c]">
                        Forgot password?
                    </a>
                </div>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        required
                        :type="showPassword ? 'text' : 'password'"
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="salon-input pr-11"
                    >
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        :aria-label="showPassword ? 'Hide password' : 'Show password'"
                        class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#5f6662] transition-colors hover:text-[#1f2421] focus:outline-none"
                    >
                        <svg x-show="!showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg x-cloak x-show="showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17.94 17.94A10.94 10.94 0 0112 19c-6.5 0-10-7-10-7a18.45 18.45 0 015.06-5.94"></path>
                            <path d="M9.9 4.24A10.94 10.94 0 0112 5c6.5 0 10 7 10 7a18.5 18.5 0 01-2.16 3.19"></path>
                            <path d="M1 1l22 22"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <button
                type="submit"
                :disabled="loading"
                class="salon-cta group flex w-full items-center justify-center gap-2 rounded-full px-5 py-3.5 text-sm font-bold"
            >
                <svg x-cloak x-show="loading" class="h-4 w-4 animate-spin text-[#1b1311]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
                <span x-text="loading ? 'Signing in...' : 'Sign in'">Sign in</span>
                <span x-show="!loading" class="transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">→</span>
            </button>
        </form>

        @unless ($adminLogin)
            <div class="mt-7 border-t border-[#eae2da] pt-6 text-center text-sm text-[#5f6662]">
                Need an account?
                <a href="{{ route('signup', ['role' => 'client']) }}" class="font-semibold text-[#0d211a] underline decoration-[#e88d72] decoration-2 underline-offset-4 transition-colors hover:text-[#d9785c]">
                    Sign up as a client
                </a>
                <span class="mx-1">or</span>
                <a href="{{ route('signup', ['role' => 'salon_owner']) }}" class="font-semibold text-[#0d211a] underline decoration-[#e88d72] decoration-2 underline-offset-4 transition-colors hover:text-[#d9785c]">
                    salon owner
                </a>.
            </div>
        @endunless
    </section>

    <p class="mt-6 text-center text-xs text-[#5f6662]/80 salon-enter salon-enter-delay-2">
        Secure access to your Salonify experience.
    </p>
</x-auth-layout>
