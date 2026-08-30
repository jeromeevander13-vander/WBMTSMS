<!DOCTYPE html>
<html lang="en" class="bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Salonify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-12 sm:px-8">
        <div class="pointer-events-none absolute left-1/2 top-1/2 h-[32rem] w-[32rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-orange-500/10 blur-3xl"></div>
        <div class="relative w-full max-w-md">
            <div class="mb-8 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-2xl font-bold tracking-tight text-white">
                    
                    Salonify
                </a>
                <h1 class="mt-8 text-3xl font-bold tracking-tight text-white">Welcome back</h1>
                <p class="mt-2 text-sm text-slate-400">Please enter your details to sign in.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-400/20 bg-red-500/10 p-4 text-sm text-red-300" role="alert">{{ $errors->first() }}</div>
            @endif

            <section class="rounded-2xl border border-slate-800/60 bg-slate-900/50 p-6 shadow-2xl shadow-black/30 backdrop-blur-sm sm:p-8">
                <form method="POST" action="{{ route('login.store') }}" class="space-y-6" x-data="{ role: '{{ old('role', 'client') }}' }">
                    @csrf
                    <input type="hidden" name="role" :value="role">

                    <fieldset>
                        <legend class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Account type</legend>
                        <div class="grid grid-cols-2 gap-1 rounded-xl border border-slate-800 bg-slate-950/70 p-1 sm:grid-cols-4">
                            <button type="button" @click="role = 'client'" :class="role === 'client' ? 'bg-orange-500 text-slate-950 shadow-lg shadow-orange-500/10' : 'text-slate-400 hover:bg-slate-800 hover:text-white'" class="rounded-lg px-2 py-2.5 text-xs font-semibold transition-colors">Client</button>
                            <button type="button" @click="role = 'staff'" :class="role === 'staff' ? 'bg-orange-500 text-slate-950 shadow-lg shadow-orange-500/10' : 'text-slate-400 hover:bg-slate-800 hover:text-white'" class="rounded-lg px-2 py-2.5 text-xs font-semibold transition-colors">Staff</button>
                            <button type="button" @click="role = 'salon_owner'" :class="role === 'salon_owner' ? 'bg-orange-500 text-slate-950 shadow-lg shadow-orange-500/10' : 'text-slate-400 hover:bg-slate-800 hover:text-white'" class="rounded-lg px-2 py-2.5 text-xs font-semibold transition-colors">Owner</button>
                            <button type="button" @click="role = 'super_admin'" :class="role === 'super_admin' ? 'bg-orange-500 text-slate-950 shadow-lg shadow-orange-500/10' : 'text-slate-400 hover:bg-slate-800 hover:text-white'" class="rounded-lg px-2 py-2.5 text-xs font-semibold transition-colors">Admin</button>
                        </div>
                    </fieldset>

                    <div>
                        <label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Email address</label>
                        <input id="email" name="email" value="{{ old('email') }}" required type="email" autocomplete="email" autofocus placeholder="you@example.com" class="w-full rounded-xl border border-slate-800 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50 placeholder:text-slate-600">
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Password</label>
                            <a href="#" class="text-xs font-medium text-orange-300 transition-colors hover:text-orange-200">Forgot password?</a>
                        </div>
                        <input id="password" name="password" required type="password" autocomplete="current-password" placeholder="Enter your password" class="w-full rounded-xl border border-slate-800 bg-slate-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500/50 placeholder:text-slate-600">
                    </div>

                    <button type="submit" class="group flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-amber-400 px-4 py-3.5 text-sm font-bold text-slate-950 shadow-lg shadow-orange-500/20 transition duration-200 hover:-translate-y-0.5 hover:from-orange-400 hover:to-amber-300 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2 focus:ring-offset-slate-900">
                        Sign in <span class="transition-transform group-hover:translate-x-0.5" aria-hidden="true">→</span>
                    </button>
                </form>

                <div class="mt-7 border-t border-slate-800 pt-6 text-center text-sm text-slate-500">
                    Need an account?
                    <a href="{{ route('signup', ['role' => 'client']) }}" class="font-medium text-orange-300 transition-colors hover:text-orange-200">Sign up as a client</a>
                    <span class="mx-1">or</span>
                    <a href="{{ route('signup', ['role' => 'salon_owner']) }}" class="font-medium text-orange-300 transition-colors hover:text-orange-200">salon owner</a>.
                </div>
            </section>
            <p class="mt-6 text-center text-xs text-slate-600">Secure access to your salon experience.</p>
        </div>
    </main>
</body>
</html>
