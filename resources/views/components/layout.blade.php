@props(['landing' => false, 'salonHome' => false])

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salonify - Free Multi-Tenant Salon Management & Booking</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-950 text-gray-50 antialiased selection:bg-purple-500 selection:text-white">
    @if (!$landing)
    <nav class="fixed w-full z-50 transition-all duration-300 bg-gray-950/80 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-2">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-purple-600 to-pink-500 flex items-center justify-center shadow-lg shadow-purple-500/20">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </div>
                    <span class="font-bold text-2xl tracking-tight text-white">Salonify</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-medium">100% Free</span>
                </a>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#client-portal" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Book a Salon</a>
                    <a href="#salon-owner" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">For Salon Owners</a>
                    <a href="#features" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Core Features</a>
                    <div class="h-6 w-px bg-gray-800"></div>
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Sign In</a>
                    <a href="{{ route('signup', ['role' => 'client']) }}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Create Client Account</a>
                    <a href="{{ route('signup', ['role' => 'salon_owner']) }}" class="text-sm font-medium bg-gradient-to-r from-purple-500 to-pink-500 text-white px-5 py-2.5 rounded-full hover:opacity-90 transition-all hover:scale-105 transform shadow-lg shadow-purple-500/25">
                        Register Your Salon
                    </a>
                </div>
            </div>
        </div>
    </nav>
    @endif

    <main>
        {{ $slot }}
    </main>

    <footer class="border-t py-10 {{ $salonHome ? 'border-[#23473a] bg-[#0d211a] text-[#e2e8e2]' : 'border-white/10 bg-[#0a0a0a] text-zinc-400' }}">
        <div class="mx-auto grid max-w-7xl gap-8 px-5 sm:px-8 lg:grid-cols-[1.5fr_1fr_1fr] lg:px-10">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-sm font-semibold tracking-[.16em] {{ $salonHome ? 'text-[#ffc0af]' : 'text-white' }}">
                    <x-salon-mark class="h-8 w-8" />
                    <span>SALONIFY</span>
                </a>
                <p class="mt-3 max-w-xs text-sm leading-6 {{ $salonHome ? 'text-[#c5d0c8]' : 'text-zinc-500' }}">A calmer way to manage salons, bookings, services, and client relationships.</p>
            </div>

            <div>
                <h2 class="text-[10px] font-semibold uppercase tracking-[.24em] {{ $salonHome ? 'text-[#e88d72]' : 'text-lime-200' }}">Explore</h2>
                <div class="mt-3 flex flex-col gap-2 text-sm">
                    <a href="{{ route('features') }}" class="transition hover:text-white">Features</a>
                    <a href="{{ route('how-it-works') }}" class="transition hover:text-white">How it works</a>
                    <a href="{{ route('salonplace') }}" class="transition hover:text-white">SalonPlace</a>
                </div>
            </div>

            <div>
                <h2 class="text-[10px] font-semibold uppercase tracking-[.24em] {{ $salonHome ? 'text-[#e88d72]' : 'text-lime-200' }}">Account</h2>
                <div class="mt-3 flex flex-col gap-2 text-sm">
                    <a href="{{ route('login') }}" class="transition hover:text-white">Sign in</a>
                    <a href="{{ route('signup') }}" class="transition hover:text-white">Register</a>
                </div>
            </div>
        </div>
        <div class="mx-auto mt-8 max-w-7xl border-t px-5 pt-5 text-xs sm:px-8 lg:px-10 {{ $salonHome ? 'border-[#23473a] text-[#c5d0c8]' : 'border-white/10 text-zinc-600' }}">
            © {{ date('Y') }} Salonify. Built for independent salons.
        </div>
    </footer>
</body>
</html>
