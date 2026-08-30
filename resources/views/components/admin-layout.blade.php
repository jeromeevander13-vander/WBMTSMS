<!DOCTYPE html>
<html lang="en" class="scroll-smooth bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ auth()->user()?->salon_name ?? 'Salon Owner Workspace' }} - Salonify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="min-h-screen flex">
        <aside class="fixed inset-y-0 left-0 z-30 hidden w-72 flex-col border-r border-slate-800 bg-slate-900 p-6 md:flex">
            <div class="mb-8 border-b border-slate-800 pb-7">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-300">Salonify</p>
                <p class="mt-2 text-xs text-slate-500">Owner workspace</p>
                <h1 class="mt-6 text-xl font-semibold text-white break-words">{{ auth()->user()?->salon_name ?? 'Owner Workspace' }}</h1>
            </div>
            <nav aria-label="Owner navigation" class="space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block border-l-2 px-3 py-3 transition-colors {{ request()->routeIs('admin.dashboard') ? 'border-indigo-400 bg-indigo-400/10 font-semibold text-indigo-200' : 'border-transparent text-slate-400 hover:border-slate-600 hover:bg-slate-800 hover:text-white' }}">Dashboard</a>
                <a href="{{ route('admin.services') }}" class="block border-l-2 px-3 py-3 transition-colors {{ request()->routeIs('admin.services') ? 'border-pink-400 bg-pink-400/10 font-semibold text-pink-200' : 'border-transparent text-slate-400 hover:border-slate-600 hover:bg-slate-800 hover:text-white' }}">Services</a>
                <a href="{{ route('admin.staff') }}" class="block border-l-2 px-3 py-3 transition-colors {{ request()->routeIs('admin.staff') ? 'border-emerald-400 bg-emerald-400/10 font-semibold text-emerald-200' : 'border-transparent text-slate-400 hover:border-slate-600 hover:bg-slate-800 hover:text-white' }}">Staff</a>
                <a href="{{ route('admin.reports') }}" class="block border-l-2 px-3 py-3 transition-colors {{ request()->routeIs('admin.reports') ? 'border-indigo-400 bg-indigo-400/10 font-semibold text-indigo-200' : 'border-transparent text-slate-400 hover:border-slate-600 hover:bg-slate-800 hover:text-white' }}">Reports</a>
            </nav>
            <div class="mt-auto border-t border-slate-800 pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-3 py-3 text-left text-sm font-medium text-red-400/90 transition-colors hover:bg-red-500/10 hover:text-red-300">Sign out</button>
                </form>
            </div>
        </aside>

        <main class="ml-0 flex-1 min-w-0 md:ml-72">
            <header class="border-b border-slate-800 bg-slate-950 px-5 py-6 sm:px-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-300">Owner workspace</p>
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ auth()->user()?->salon_name ?? 'Salon Owner Dashboard' }}</h2>
                    <p class="mt-1 text-sm text-slate-400">{{ auth()->user()?->name ? 'Welcome, ' . auth()->user()->name . '.' : 'Salon operations workspace.' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-lg bg-red-500/10 text-sm font-semibold text-red-400 transition-colors hover:bg-red-500/20 hover:text-red-300">Sign out</button>
                </form>
                </div>
                <nav aria-label="Mobile owner navigation" class="mt-5 flex gap-2 overflow-x-auto border-t border-slate-800 pt-4 md:hidden">
                    <a href="{{ route('admin.dashboard') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-400/10 font-semibold text-indigo-200' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Dashboard</a>
                    <a href="{{ route('admin.services') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('admin.services') ? 'bg-pink-400/10 font-semibold text-pink-200' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Services</a>
                    <a href="{{ route('admin.staff') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('admin.staff') ? 'bg-emerald-400/10 font-semibold text-emerald-200' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Staff</a>
                    <a href="{{ route('admin.reports') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('admin.reports') ? 'bg-indigo-400/10 font-semibold text-indigo-200' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Reports</a>
                </nav>
            </header>
            <div class="p-5 sm:p-8 lg:p-10">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
