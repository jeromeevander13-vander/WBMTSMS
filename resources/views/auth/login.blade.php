<x-auth-layout
    :title="$adminLogin ? 'Administrator Sign In - Salonify' : 'Sign In - Salonify'"
    :eyebrow="$adminLogin ? 'Platform Administration' : 'Salonify Member Portal'"
    :aside-title="$adminLogin ? 'Oversee every salon with clarity.' : 'Welcome back to your calmer salon day.'"
    aside-copy="Sign in to manage appointments, check your queue, or book your next treatment."
    max-width="max-w-md"
>
    <div class="mb-7">
        <p class="text-[11px] font-semibold uppercase tracking-[.22em] text-[#e88d72]">
            {{ $adminLogin ? 'Admin access' : 'Account sign in' }}
        </p>
        <h1 class="salon-serif mt-2 text-3xl tracking-tight text-[#1f2421] sm:text-4xl">
            {{ $adminLogin ? 'Administrator sign in' : 'Welcome back' }}
        </h1>
        <p class="mt-2 text-sm text-[#5f6662]">Please enter your details to continue.</p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-700" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="rounded-2xl border border-[#eae2da] bg-white p-6 shadow-[0_20px_50px_-20px_rgba(13,33,26,0.12)] sm:p-8">
        <form
            method="POST"
            action="{{ $adminLogin ? route('platform.login.store') : route('login.store') }}"
            class="space-y-5"
            x-data="{ role: '{{ old('role', 'client') }}' }"
        >
            @csrf
            @unless ($adminLogin)
                <input type="hidden" name="role" :value="role">

                <fieldset>
                    <legend class="mb-2 text-[11px] font-semibold uppercase tracking-[.16em] text-[#5f6662]">Account type</legend>
                    <div class="grid grid-cols-2 gap-1 rounded-xl border border-[#eae2da] bg-[#faf7f2] p-1">
                        <button
                            type="button"
                            @click="role = 'client'"
                            :class="role === 'client' ? 'bg-[#0d211a] text-white shadow-sm' : 'text-[#5f6662] hover:text-[#1f2421]'"
                            class="rounded-lg px-3 py-2.5 text-xs font-semibold transition-colors"
                        >
                            Client
                        </button>
                        <button
                            type="button"
                            @click="role = 'salon_personnel'"
                            :class="(role === 'salon_personnel' || role === 'salon_owner' || role === 'staff') ? 'bg-[#0d211a] text-white shadow-sm' : 'text-[#5f6662] hover:text-[#1f2421]'"
                            class="rounded-lg px-3 py-2.5 text-xs font-semibold transition-colors"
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
                <input
                    id="password"
                    name="password"
                    required
                    type="password"
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="salon-input"
                >
            </div>

            <button
                type="submit"
                class="salon-cta group flex w-full items-center justify-center gap-2 rounded-full px-5 py-3.5 text-sm font-bold"
            >
                <span>Sign in</span>
                <span class="transition-transform group-hover:translate-x-0.5" aria-hidden="true">→</span>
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

    <p class="mt-6 text-center text-xs text-[#5f6662]/80">
        Secure access to your Salonify experience.
    </p>
</x-auth-layout>
