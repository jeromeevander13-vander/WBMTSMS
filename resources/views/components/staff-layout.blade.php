@props(['title' => 'Staff workspace'])

<!DOCTYPE html>
<html lang="en" class="bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Salonify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="min-h-screen flex">
        <aside class="fixed inset-y-0 left-0 z-30 hidden w-72 flex-col border-r border-slate-800 bg-slate-900 p-6 md:flex">
            <div class="mb-8 border-b border-slate-800 pb-7">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-300">Staff workspace</p>
                <h1 class="mt-6 text-xl font-semibold text-white break-words">{{ auth()->user()?->salon_name ?? 'Salonify' }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ auth()->user()?->name ?? 'Team member' }}</p>
            </div>
            <nav aria-label="Staff navigation" class="space-y-1 text-sm">
                <a href="{{ route('staff.dashboard') }}" class="block border-l-2 px-3 py-3 transition-colors {{ request()->routeIs('staff.dashboard') ? 'border-emerald-400 bg-emerald-500/10 font-semibold text-emerald-200' : 'border-transparent text-slate-400 hover:border-slate-600 hover:bg-slate-800 hover:text-white' }}">Dashboard</a>
                <a href="{{ route('tenant.queue') }}" class="block border-l-2 px-3 py-3 transition-colors {{ request()->routeIs('admin.queue', 'tenant.queue') ? 'border-amber-400 bg-amber-400/10 font-semibold text-amber-200' : 'border-transparent text-slate-400 hover:border-slate-600 hover:bg-slate-800 hover:text-white' }}">Queue</a>
                <a href="{{ route('tenant.online-bookings') }}" class="block border-l-2 px-3 py-3 transition-colors {{ request()->routeIs('tenant.online-bookings') ? 'border-cyan-400 bg-cyan-400/10 font-semibold text-cyan-200' : 'border-transparent text-slate-400 hover:border-slate-600 hover:bg-slate-800 hover:text-white' }}">Online bookings</a>
                <a href="{{ route('tenant.crm') }}" class="block border-l-2 px-3 py-3 transition-colors {{ request()->routeIs('admin.crm', 'tenant.crm') ? 'border-orange-400 bg-orange-400/10 font-semibold text-orange-200' : 'border-transparent text-slate-400 hover:border-slate-600 hover:bg-slate-800 hover:text-white' }}">CRM</a>
                <a href="{{ route('tenant.pos') }}" class="block border-l-2 px-3 py-3 transition-colors {{ request()->routeIs('admin.pos', 'tenant.pos') ? 'border-sky-400 bg-sky-400/10 font-semibold text-sky-200' : 'border-transparent text-slate-400 hover:border-slate-600 hover:bg-slate-800 hover:text-white' }}">POS</a>
                <a href="{{ route('tenant.reports') }}" class="block border-l-2 px-3 py-3 transition-colors {{ request()->routeIs('admin.reports', 'tenant.reports') ? 'border-indigo-400 bg-indigo-400/10 font-semibold text-indigo-200' : 'border-transparent text-slate-400 hover:border-slate-600 hover:bg-slate-800 hover:text-white' }}">Reports</a>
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
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-300">Staff workspace / {{ $title }}</p>
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white sm:text-3xl">Welcome, {{ auth()->user()?->name ?? 'Team member' }}</h2>
                    <p class="mt-1 text-sm text-slate-400">{{ auth()->user()?->salon_name ?? 'Salon operations workspace.' }}</p>
                </div>
                </div>
                <nav aria-label="Mobile staff navigation" class="mt-5 flex gap-2 overflow-x-auto border-t border-slate-800 pt-4 md:hidden">
                    <a href="{{ route('staff.dashboard') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium {{ request()->routeIs('staff.dashboard') ? 'bg-emerald-500/10 font-semibold text-emerald-200' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Dashboard</a>
                    <a href="{{ route('tenant.queue') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium text-slate-400 hover:bg-slate-800 hover:text-white">Queue</a>
                    <a href="{{ route('tenant.online-bookings') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium text-slate-400 hover:bg-slate-800 hover:text-white">Bookings</a>
                    <a href="{{ route('tenant.crm') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium text-slate-400 hover:bg-slate-800 hover:text-white">CRM</a>
                    <a href="{{ route('tenant.pos') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium text-slate-400 hover:bg-slate-800 hover:text-white">POS</a>
                    <a href="{{ route('tenant.reports') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium text-slate-400 hover:bg-slate-800 hover:text-white">Reports</a>
                </nav>
            </header>
            <div class="p-5 sm:p-8 lg:p-10">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>