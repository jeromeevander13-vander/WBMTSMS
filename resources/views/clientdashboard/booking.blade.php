<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $salon->salon_name }} - Salonify</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-950 text-gray-50 antialiased">
    <main class="max-w-6xl mx-auto px-5 sm:px-8 py-8">
        <nav class="flex items-center justify-between gap-4 mb-8">
            <a href="{{ route('client.dashboard') }}" class="text-sm text-gray-400 hover:text-white">&larr; Back to salons</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-sm font-semibold rounded-lg">Sign Out</button>
            </form>
        </nav>

        <section class="relative overflow-hidden rounded-2xl border border-pink-500/20 bg-gradient-to-br from-pink-950 via-gray-900 to-gray-900 p-7 sm:p-10">
            <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full border-[32px] border-pink-500/10"></div>
            <p class="text-xs uppercase tracking-[0.25em] text-pink-300">Salon booking studio</p>
            <h1 class="mt-3 max-w-2xl text-3xl sm:text-5xl font-bold text-white">{{ $branch?->branch_name ?? $salon->salon_name }}</h1>
            @if ($branch)
                <p class="mt-2 text-sm font-medium text-indigo-300">{{ $salon->salon_name }}</p>
            @endif
            <p class="mt-4 max-w-xl text-gray-300">Personalized beauty services, thoughtful details, and a time reserved just for you.</p>
            <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-gray-300">
                <span>{{ $salon->salon_address ?: 'Location available on request' }}</span>
                <span>{{ $salon->salon_phone ?: 'Contact salon for details' }}</span>
            </div>
        </section>

        <div class="mt-8 grid grid-cols-1 lg:grid-cols-[1.4fr_0.8fr] gap-6">
            <section>
                <div class="mb-5">
                    <p class="text-xs uppercase tracking-wider text-pink-400">The menu</p>
                    <h2 class="mt-1 text-2xl font-bold text-white">Choose a service</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse ($services as $service)
                        <article class="group p-5 rounded-xl bg-gray-900 border border-white/10 hover:border-pink-500/40 transition-colors">
                            @if ($service->image_path)
                                <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" class="w-full aspect-[16/9] object-cover rounded-lg mb-4 border border-white/10">
                            @endif
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="font-semibold text-white">{{ $service->name }}</h3>
                                    <p class="mt-2 text-sm text-gray-400">{{ $service->description ?: $service->category }}</p>
                                </div>
                                <span class="text-pink-300 font-semibold">₱{{ number_format((float) $service->price, 2) }}</span>
                            </div>
                            <button type="button" onclick="document.getElementById('booking-form').scrollIntoView({ behavior: 'smooth' }); document.getElementById('service').value = '{{ $service->id }}';" class="mt-5 text-sm text-pink-300 hover:text-pink-200">Select service &rarr;</button>
                        </article>
                    @empty
                        <div class="sm:col-span-2 p-8 text-center rounded-xl bg-gray-900 border border-dashed border-white/10">
                            <h3 class="text-lg font-semibold text-white">No services listed yet</h3>
                            <p class="text-sm text-gray-400 mt-2">This salon is preparing its service menu. Please check back soon.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <section id="booking-form" class="h-fit p-6 rounded-xl bg-gray-900 border border-white/10 lg:sticky lg:top-6">
                <p class="text-xs uppercase tracking-wider text-emerald-400">Reserve your visit</p>
                <h2 class="mt-1 text-xl font-bold text-white">Request an appointment</h2>
                @if (session('success'))
                    <p class="mt-5 p-3 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-sm text-emerald-300">{{ session('success') }}</p>
                @endif
                <form method="POST" action="{{ route('client.booking.store', $salon) }}" class="mt-5 space-y-4">
                    @csrf
                    @if ($branch)
                        <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                    @endif
                    <div>
                        <label for="service" class="block text-xs font-semibold text-gray-300 mb-1.5">Service</label>
                        <select id="service" name="service_id" required class="w-full px-3 py-3 bg-gray-950 border border-white/10 rounded-lg text-sm text-white">
                            <option value="">Choose a service</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}">{{ $service->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="stylist" class="block text-xs font-semibold text-gray-300 mb-1.5">Preferred stylist</label>
                        <select id="stylist" name="staff_id" class="w-full px-3 py-3 bg-gray-950 border border-white/10 rounded-lg text-sm text-white focus:outline-none focus:border-pink-500">
                            <option value="">Any available stylist</option>
                            @foreach ($stylists as $stylist)
                                <option value="{{ $stylist->id }}">{{ $stylist->name }} {{ $stylist->position ? '('.$stylist->position.')' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="booking-date" class="block text-xs font-semibold text-gray-300 mb-1.5">Preferred date</label>
                        <input id="booking-date" name="appointment_date" type="date" min="{{ today()->toDateString() }}" required class="w-full px-3 py-3 bg-gray-950 border border-white/10 rounded-lg text-sm text-white cursor-pointer [color-scheme:dark] focus:outline-none focus:border-pink-500">
                    </div>
                    <div>
                        <label for="booking-time" class="block text-xs font-semibold text-gray-300 mb-1.5">Preferred time</label>
                        <select id="booking-time" name="appointment_time" required class="w-full px-3 py-3 bg-gray-950 border border-white/10 rounded-lg text-sm text-white">
                            <option value="">Choose a time</option>
                            <option value="10:00">10:00 AM</option>
                            <option value="13:00">1:00 PM</option>
                            <option value="15:00">3:00 PM</option>
                            <option value="17:00">5:00 PM</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full py-3 bg-pink-600 hover:bg-pink-500 text-white font-semibold rounded-lg">Request booking</button>
                    @error('service_id') <p class="text-xs text-red-400">{{ $message }}</p> @enderror
                    @error('staff_id') <p class="text-xs text-red-400">{{ $message }}</p> @enderror
                    @error('appointment_date') <p class="text-xs text-red-400">{{ $message }}</p> @enderror
                    @error('appointment_time') <p class="text-xs text-red-400">{{ $message }}</p> @enderror
                </form>
            </section>
        </div>
    </main>
</body>
</html>