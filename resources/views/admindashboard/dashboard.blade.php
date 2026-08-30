<!DOCTYPE html>
<html lang="en" class="bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ auth()->user()->salon_name }} - Owner Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="min-h-screen flex">
        <aside class="hidden md:flex fixed inset-y-0 left-0 z-30 w-72 shrink-0 flex-col bg-slate-900 border-r border-slate-800 p-6">
            <div class="mb-8 border-b border-slate-800 pb-7">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-300">Salonify</p>
                <p class="mt-2 text-xs text-slate-500">Owner workspace</p>
                <h1 class="mt-6 text-xl font-semibold text-white break-words">{{ auth()->user()->salon_name }}</h1>
            </div>

            <nav aria-label="Owner navigation" class="space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" aria-current="page" class="group flex items-center gap-3 border-l-2 border-indigo-400 bg-indigo-400/10 px-3 py-3 text-sm font-semibold text-indigo-200 transition-colors">Dashboard</a>
                <a href="{{ route('admin.services') }}" class="block border-l-2 border-transparent px-3 py-3 text-slate-400 transition-colors hover:border-slate-600 hover:bg-slate-800 hover:text-white">Services</a>
                <a href="{{ route('admin.staff') }}" class="block border-l-2 border-transparent px-3 py-3 text-slate-400 transition-colors hover:border-slate-600 hover:bg-slate-800 hover:text-white">Staff</a>

                <a href="{{ route('admin.reports') }}" class="block border-l-2 border-transparent px-3 py-3 text-slate-400 transition-colors hover:border-slate-600 hover:bg-slate-800 hover:text-white">Reports</a>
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
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-300">Owner dashboard</p>
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ auth()->user()->salon_name }}</h2>
                    <p class="mt-1 text-sm text-slate-400">Welcome, {{ auth()->user()->name }}. Here is today at a glance.</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-lg bg-red-500/10 text-sm font-semibold text-red-400 transition-colors hover:bg-red-500/20 hover:text-red-300">Sign out</button>
                </form>
                </div>
                <nav aria-label="Mobile owner navigation" class="mt-5 flex gap-2 overflow-x-auto border-t border-slate-800 pt-4 md:hidden">
                    <a href="{{ route('admin.dashboard') }}" class="whitespace-nowrap rounded-lg bg-indigo-400/10 px-3 py-2 text-xs font-semibold text-indigo-200">Dashboard</a>
                    <a href="{{ route('admin.services') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs text-slate-400 hover:bg-slate-800 hover:text-white">Services</a>
                    <a href="{{ route('admin.staff') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs text-slate-400 hover:bg-slate-800 hover:text-white">Staff</a>
                    <a href="{{ route('admin.reports') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs text-slate-400 hover:bg-slate-800 hover:text-white">Reports</a>
                </nav>
            </header>

            <div class="space-y-8 p-5 sm:p-8 lg:p-10">
                <section aria-labelledby="overview-heading">
                <div class="mb-4 flex items-end justify-between gap-4">
                    <div><h2 id="overview-heading" class="text-base font-semibold text-white">Today’s overview</h2><p class="mt-1 text-sm text-slate-500">A live snapshot of your salon operations.</p></div>
                    <span class="hidden text-xs font-medium text-slate-500 sm:block">{{ now()->format('D, M j, Y') }}</span>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Today's revenue</p>
                        <p class="mt-5 text-3xl font-semibold tracking-tight text-emerald-300">₱{{ number_format((float) $todayRevenue, 2) }}</p>
                        <p class="mt-2 text-xs text-slate-500">{{ $todayRevenue > 0 ? 'Recorded cash sales today' : 'No sales recorded' }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Appointments</p>
                        <p class="mt-5 text-3xl font-semibold tracking-tight text-amber-300">{{ $todayAppointments }}</p>
                        <p class="mt-2 text-xs text-slate-500">{{ $todayAppointments > 0 ? 'Bookings scheduled today' : 'No bookings scheduled' }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-800 bg-slate-900 p-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Staff members</p>
                        <p class="mt-5 text-3xl font-semibold tracking-tight text-indigo-300">{{ $staffCount }}</p>
                        <p class="mt-2 text-xs text-slate-500">{{ $staffCount > 0 ? 'Active team members' : 'No staff added' }}</p>
                    </div>
                </div>
                </section>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <section class="rounded-xl border border-slate-800 bg-slate-900 p-6 sm:p-8">
                        <h3 class="text-lg font-semibold text-white">Today’s schedule</h3>
                        <p class="mt-1 text-sm text-slate-500">Keep an eye on the next client visit.</p>
                        <div class="mt-8 flex min-h-56 flex-col items-center justify-center rounded-lg border border-dashed border-slate-700 bg-slate-950/70 p-8 text-center">
                            <p class="text-sm font-medium text-slate-300">No appointments yet.</p>
                            <p class="mt-1 max-w-xs text-xs leading-5 text-slate-500">New client bookings will appear here as your day takes shape.</p>
                            <a href="{{ route('admin.queue') }}" class="mt-5 inline-flex items-center rounded-lg bg-amber-500 px-4 py-2.5 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/10 transition hover:bg-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 focus:ring-offset-slate-950">Open queue <span class="ml-2">&rarr;</span></a>
                        </div>
                    </section>

                    <section class="rounded-xl border border-slate-800 bg-slate-900 p-6 sm:p-8">
                        <h3 class="text-lg font-semibold text-white">Get started</h3>
                        <p class="mt-1 text-sm text-slate-500">Common actions for running your salon.</p>
                        <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <a href="{{ route('admin.services') }}" class="group rounded-lg border border-slate-800 bg-slate-800/70 p-4 transition hover:border-pink-400/30 hover:bg-slate-700"><span class="block text-sm font-semibold text-white">Add services</span><span class="mt-1 block text-xs text-slate-500 group-hover:text-slate-400">Build your service menu</span></a>
                            <a href="{{ route('admin.staff') }}" class="group rounded-lg border border-slate-800 bg-slate-800/70 p-4 transition hover:border-emerald-400/30 hover:bg-slate-700"><span class="block text-sm font-semibold text-white">Add staff</span><span class="mt-1 block text-xs text-slate-500 group-hover:text-slate-400">Grow your salon team</span></a>
                            <a href="{{ route('admin.crm') }}" class="group rounded-lg border border-slate-800 bg-slate-800/70 p-4 transition hover:border-orange-400/30 hover:bg-slate-700"><span class="block text-sm font-semibold text-white">Register clients</span><span class="mt-1 block text-xs text-slate-500 group-hover:text-slate-400">Manage relationships</span></a>
                            <a href="{{ route('admin.pos') }}" class="group rounded-lg border border-slate-800 bg-slate-800/70 p-4 transition hover:border-sky-400/30 hover:bg-slate-700"><span class="block text-sm font-semibold text-white">Open cash POS</span><span class="mt-1 block text-xs text-slate-500 group-hover:text-slate-400">Record an in-person sale</span></a>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
