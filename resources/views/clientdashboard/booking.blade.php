<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $salon->salon_name }} - Salonify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        :root {
            --salon-peach: #ffc0af;
            --salon-coral: #e88d72;
            --salon-forest: #0d211a;
            --salon-ivory: #faf7f2;
            --salon-ink: #1f2421;
            --salon-muted: #5f6662;
            --salon-line: #eae2da;
        }
        .salon-booking {
            min-height: 100vh;
            background: var(--salon-ivory);
            color: var(--salon-ink);
            font-family: 'DM Sans', sans-serif;
        }
        .salon-booking .salon-serif { font-family: 'DM Serif Display', Georgia, serif; font-weight: 400; }
        .salon-cta {
            background: var(--salon-coral);
            color: #1b1311;
            transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
        }
        .salon-cta:hover {
            background: var(--salon-peach);
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -8px rgba(232, 141, 114, .45);
        }
        .salon-card {
            border: 1px solid var(--salon-line);
            background: #ffffff;
            transition: transform .28s cubic-bezier(.16, 1, .3, 1), box-shadow .28s cubic-bezier(.16, 1, .3, 1), border-color .2s ease;
        }
        .salon-card:hover {
            transform: translateY(-3px);
            border-color: rgba(232, 141, 114, .6);
            box-shadow: 0 20px 40px -16px rgba(13, 33, 26, .12);
        }
        .salon-input {
            width: 100%;
            border-radius: 0.75rem;
            border: 1px solid var(--salon-line);
            background: var(--salon-ivory);
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            color: var(--salon-ink);
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
        }
        .salon-input:focus {
            border-color: var(--salon-coral);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(232, 141, 114, .22);
        }
        @keyframes salonFadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .salon-enter { animation: salonFadeUp .55s cubic-bezier(.16, 1, .3, 1) both; }
        .salon-enter-delay-1 { animation-delay: .08s; }
        @media (prefers-reduced-motion: reduce) {
            .salon-cta, .salon-card, .salon-input { transition: none; }
            .salon-enter, .salon-enter-delay-1 { animation: none; }
        }
    </style>
</head>
<body class="salon-booking antialiased selection:bg-[#ffc0af] selection:text-[#0d211a]">
    <nav class="border-b border-white/10 bg-[#0d211a] text-[#faf7f2]">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
            <a href="{{ route('client.dashboard') }}" class="text-xs font-semibold uppercase tracking-[.14em] text-[#ffc0af] transition hover:text-white">&larr; Back to salons</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-full border border-white/20 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/10">Sign Out</button>
            </form>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-5 py-8 sm:px-8">
        <section class="relative overflow-hidden rounded-3xl bg-[#0d211a] p-7 text-[#faf7f2] sm:p-10 salon-enter">
            <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-[#e88d72]/15 blur-3xl"></div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-[#e88d72]">Salon booking studio</p>
            <h1 class="salon-serif mt-3 max-w-2xl text-3xl text-white sm:text-5xl">{{ $branch?->branch_name ?? $salon->salon_name }}</h1>
            @if ($branch)
                <p class="mt-2 text-sm font-medium text-[#ffc0af]">{{ $salon->salon_name }}</p>
            @endif
            <p class="mt-4 max-w-xl text-[#faf7f2]/75">Personalized beauty services, thoughtful details, and a time reserved just for you.</p>
            <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-[#faf7f2]/80">
                <span>{{ $salon->salon_address ?: 'Location available on request' }}</span>
                <span>{{ $salon->salon_phone ?: 'Contact salon for details' }}</span>
            </div>
        </section>

        <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-[1.4fr_0.8fr] salon-enter salon-enter-delay-1" x-data="{ selectedService: '{{ old('service_id') }}', loading: false }">
            <section>
                <div class="mb-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#e88d72]">The menu</p>
                    <h2 class="salon-serif mt-1 text-2xl text-[#1f2421]">Choose a service</h2>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @forelse ($services as $service)
                        <article
                            class="salon-card group rounded-2xl p-5"
                            :class="selectedService == '{{ $service->id }}' ? 'border-[#e88d72] ring-2 ring-[#e88d72]/30 bg-[#ffc0af]/10' : ''"
                        >
                            @if ($service->image_path)
                                <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" class="mb-4 aspect-[16/9] w-full rounded-xl border border-[#eae2da] object-cover">
                            @endif
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="font-semibold text-[#1f2421]">{{ $service->name }}</h3>
                                    <p class="mt-1.5 text-sm text-[#5f6662]">{{ $service->description ?: $service->category }}</p>
                                </div>
                                <span class="shrink-0 font-bold text-[#0d211a]">₱{{ number_format((float) $service->price, 2) }}</span>
                            </div>
                            <button
                                type="button"
                                @click="selectedService = '{{ $service->id }}'; document.getElementById('booking-form').scrollIntoView({ behavior: 'smooth' });"
                                class="mt-5 text-xs font-semibold text-[#0d211a] underline decoration-[#e88d72] decoration-2 underline-offset-4 transition hover:text-[#d9785c]"
                                x-text="selectedService == '{{ $service->id }}' ? 'Selected ✓' : 'Select service →'"
                            >Select service &rarr;</button>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-[#eae2da] bg-white p-8 text-center sm:col-span-2">
                            <h3 class="salon-serif text-xl text-[#1f2421]">No services listed yet</h3>
                            <p class="mt-2 text-sm text-[#5f6662]">This salon is preparing its service menu. Please check back soon.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <section id="booking-form" class="salon-card h-fit rounded-2xl p-6 lg:sticky lg:top-6">
                <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#e88d72]">Reserve your visit</p>
                <h2 class="salon-serif mt-1 text-2xl text-[#1f2421]">Request an appointment</h2>
                @if (session('success'))
                    <p class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</p>
                @endif
                <form method="POST" action="{{ route('client.booking.store', $salon) }}" class="mt-5 space-y-4" @submit="loading = true">
                    @csrf
                    @if ($branch)
                        <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                    @endif
                    <div>
                        <label for="service" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[.14em] text-[#5f6662]">Service</label>
                        <select id="service" name="service_id" required x-model="selectedService" class="salon-input">
                            <option value="">Choose a service</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}">{{ $service->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="stylist" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[.14em] text-[#5f6662]">Preferred stylist</label>
                        <select id="stylist" name="staff_id" class="salon-input">
                            <option value="">Any available stylist</option>
                            @foreach ($stylists as $stylist)
                                <option value="{{ $stylist->id }}">{{ $stylist->name }} {{ $stylist->position ? '('.$stylist->position.')' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="booking-date" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[.14em] text-[#5f6662]">Preferred date</label>
                        <input id="booking-date" name="appointment_date" type="date" min="{{ today()->toDateString() }}" required class="salon-input cursor-pointer">
                    </div>
                    <div>
                        <label for="booking-time" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[.14em] text-[#5f6662]">Preferred time</label>
                        <select id="booking-time" name="appointment_time" required class="salon-input">
                            <option value="">Choose a time</option>
                            <option value="10:00">10:00 AM</option>
                            <option value="13:00">1:00 PM</option>
                            <option value="15:00">3:00 PM</option>
                            <option value="17:00">5:00 PM</option>
                        </select>
                    </div>
                    <button type="submit" :disabled="loading" class="salon-cta flex w-full items-center justify-center gap-2 rounded-full py-3.5 text-sm font-bold disabled:opacity-70">
                        <svg x-cloak x-show="loading" class="h-4 w-4 animate-spin text-[#1b1311]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path></svg>
                        <span x-text="loading ? 'Requesting booking...' : 'Request booking'">Request booking</span>
                    </button>
                    @error('service_id') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    @error('staff_id') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    @error('appointment_date') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    @error('appointment_time') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                </form>
            </section>
        </div>
    </main>
</body>
</html>
