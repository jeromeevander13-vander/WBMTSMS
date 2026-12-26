<x-layout landing salonHome>
    <style>
        .how-page { min-height: 100vh; overflow-x: hidden; background: #f7f1e9; color: #263b30; }
        .how-page > .relative { padding-top: 0; }
        .grid-lines { display: none; }
        .step-card {
            border: 1px solid #e8dfd3;
            background: #fffdf9;
            box-shadow: 0 18px 45px rgba(47, 55, 43, .07);
            transition: transform .32s cubic-bezier(.16, 1, .3, 1), box-shadow .32s cubic-bezier(.16, 1, .3, 1), border-color .25s ease, opacity .5s cubic-bezier(.16, 1, .3, 1);
        }
        .step-card:hover {
            transform: translateY(-4px);
            border-color: rgba(232, 141, 114, .65);
            box-shadow: 0 24px 48px -12px rgba(47, 55, 43, .14);
        }

        @keyframes salonFadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .salon-enter { animation: salonFadeUp .7s cubic-bezier(.16, 1, .3, 1) both; }
        .salon-enter-delay-1 { animation-delay: .1s; }
        .salon-enter-delay-2 { animation-delay: .2s; }

        @media (prefers-reduced-motion: reduce) {
            .step-card { transition: none; }
            .salon-enter, .salon-enter-delay-1, .salon-enter-delay-2 { animation: none; }
        }
        .how-page h1, .how-page h2 { color: #263b30 !important; }
        .how-page p, .how-page .text-zinc-300, .how-page .text-zinc-400 { color: #686e66 !important; }
        .how-page [class~="text-lime-200"], .how-page [class~="text-cyan-200"],
        .how-page [class~="text-cyan-300"], .how-page [class~="text-orange-200"] { color: #a45b49 !important; }
        .how-page [class~="border-lime-300/20"] { border-color: #e8c7bb !important; }
        .how-page [class~="bg-lime-300/[.06]"] { background: #f5e5dc !important; }
        .how-page .bg-lime-300 { background: #f5a18e !important; color: #281b18 !important; }
        .how-page [class~="hover:bg-lime-200"]:hover { background: #ffc0af !important; }
        .how-page [class~="border-white/10"] { border-color: #e8dfd3 !important; }
        .how-page [class~="bg-white/5"] { background: #f8f2e9 !important; }
        .how-page .text-zinc-200 { color: #36493e !important; }
        .how-page .rounded-2xl.border { border-color: #e8c7bb; background: #f5e5dc; }
    </style>

    <main class="how-page relative">
        <div class="grid-lines pointer-events-none absolute inset-0"></div>

        <div class="relative mx-auto max-w-7xl px-5 py-6 sm:px-8 lg:px-10">
            <x-salon-nav active="how" />

            <section class="pt-24 sm:pt-32">
                <p class="salon-enter text-[10px] font-medium uppercase tracking-[.30em] text-cyan-300">How it works</p>
                <h1 class="salon-enter salon-enter-delay-1 mt-4 max-w-3xl text-4xl font-semibold tracking-[-.04em] text-white sm:text-6xl">From finding a salon to finishing the appointment.</h1>
                <p class="salon-enter salon-enter-delay-2 mt-5 max-w-2xl text-base leading-7 text-zinc-400">Salonify keeps each step in one clear place, whether you are booking a service or running the salon behind it.</p>
            </section>

            <section class="mt-12 grid gap-4 lg:grid-cols-2">
                <div>
                    <p
                        x-data="{ shown: false }"
                        x-intersect:enter="shown = true"
                        x-intersect:leave="shown = false"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                        class="mb-4 text-[10px] font-medium uppercase tracking-[.28em] text-lime-200 transition-all duration-500 ease-out"
                    >For clients</p>
                    <div class="space-y-4">
                        <article
                            x-data="{ shown: false }"
                            x-intersect:enter="shown = true"
                            x-intersect:leave="shown = false"
                            :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.98]'"
                            class="step-card rounded-2xl p-6"
                        ><span class="text-2xl text-lime-200">01</span><h2 class="mt-5 text-xl font-medium text-white">Find a salon</h2><p class="mt-2 text-sm leading-6 text-zinc-400">Open SalonPlace and search by salon name or address to find an approved salon near you.</p></article>
                        <article
                            x-data="{ shown: false }"
                            x-intersect:enter="shown = true"
                            x-intersect:leave="shown = false"
                            :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.98]'"
                            class="step-card rounded-2xl p-6 delay-75"
                        ><span class="text-2xl text-cyan-200">02</span><h2 class="mt-5 text-xl font-medium text-white">Choose a service</h2><p class="mt-2 text-sm leading-6 text-zinc-400">View the salon profile, explore available services, and select what you want to book.</p></article>
                        <article
                            x-data="{ shown: false }"
                            x-intersect:enter="shown = true"
                            x-intersect:leave="shown = false"
                            :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.98]'"
                            class="step-card rounded-2xl p-6 delay-150"
                        ><span class="text-2xl text-orange-200">03</span><h2 class="mt-5 text-xl font-medium text-white">Request your appointment</h2><p class="mt-2 text-sm leading-6 text-zinc-400">Sign in or create an account, choose a date and time, then follow your booking status.</p></article>
                    </div>
                </div>

                <div>
                    <p
                        x-data="{ shown: false }"
                        x-intersect:enter="shown = true"
                        x-intersect:leave="shown = false"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                        class="mb-4 text-[10px] font-medium uppercase tracking-[.28em] text-lime-200 transition-all duration-500 ease-out"
                    >For salon owners</p>
                    <div class="space-y-4">
                        <article
                            x-data="{ shown: false }"
                            x-intersect:enter="shown = true"
                            x-intersect:leave="shown = false"
                            :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.98]'"
                            class="step-card rounded-2xl p-6"
                        ><span class="text-2xl text-lime-200">01</span><h2 class="mt-5 text-xl font-medium text-white">Register your salon</h2><p class="mt-2 text-sm leading-6 text-zinc-400">Create an owner account and submit your salon details for approval.</p></article>
                        <article
                            x-data="{ shown: false }"
                            x-intersect:enter="shown = true"
                            x-intersect:leave="shown = false"
                            :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.98]'"
                            class="step-card rounded-2xl p-6 delay-75"
                        ><span class="text-2xl text-cyan-200">02</span><h2 class="mt-5 text-xl font-medium text-white">Set up your services</h2><p class="mt-2 text-sm leading-6 text-zinc-400">Add services, prices, durations, staff, and the information clients need before booking.</p></article>
                        <article
                            x-data="{ shown: false }"
                            x-intersect:enter="shown = true"
                            x-intersect:leave="shown = false"
                            :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.98]'"
                            class="step-card rounded-2xl p-6 delay-150"
                        ><span class="text-2xl text-orange-200">03</span><h2 class="mt-5 text-xl font-medium text-white">Manage the day</h2><p class="mt-2 text-sm leading-6 text-zinc-400">Review appointments, manage your team, track sales, and keep the front desk moving.</p></article>
                    </div>
                </div>
            </section>

            <section
                x-data="{ shown: false }"
                x-intersect:enter="shown = true"
                x-intersect:leave="shown = false"
                :class="shown ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-6 scale-[0.98]'"
                class="mt-12 mb-16 rounded-2xl border border-lime-300/20 bg-lime-300/[.06] p-6 transition-all duration-500 ease-out sm:p-8"
            >
                <h2 class="text-2xl font-semibold text-white">Ready to get started?</h2>
                <p class="mt-2 max-w-xl text-sm leading-6 text-zinc-400">Create an account or browse SalonPlace to take the next step.</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('signup') }}" class="rounded-lg bg-lime-300 px-4 py-3 text-sm font-bold text-zinc-950 transition hover:-translate-y-0.5 hover:bg-lime-200">Create an account</a>
                    <a href="{{ route('salonplace') }}" class="rounded-lg border border-white/10 bg-white/5 px-4 py-3 text-sm text-zinc-200 transition hover:-translate-y-0.5 hover:bg-white/10">Browse SalonPlace</a>
                </div>
            </section>
        </div>
    </main>

</x-layout>