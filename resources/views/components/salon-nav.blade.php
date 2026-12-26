@props(['active' => 'home'])

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

    .salon-site-header {
        position: fixed;
        z-index: 100;
        inset: 0 0 auto;
        border-bottom: 1px solid rgba(255,255,255,.12);
        background: rgba(9,26,20,.96);
        color: #fff8f3;
        font-family: 'DM Sans', sans-serif;
        backdrop-filter: blur(14px);
    }

    .salon-site-link { color: rgba(255,248,243,.76); transition: color .18s ease; }
    .salon-site-link:hover,
    .salon-site-link[aria-current="page"] { color: #ffb7a5; }
    .salon-site-cta { background: #f5a18e; color: #281b18; transition: background .18s ease, transform .18s ease; }
    .salon-site-cta:hover { background: #ffc0af; transform: translateY(-1px); }
    .salon-site-header a:focus-visible,
    .salon-site-header button:focus-visible { outline: 3px solid #ffb7a5; outline-offset: 3px; }

    @media (prefers-reduced-motion: reduce) {
        .salon-site-link, .salon-site-cta { transition: none; }
    }
</style>

<header class="salon-site-header">
    <div class="mx-auto flex min-h-[72px] max-w-7xl items-center justify-between gap-5 px-5 sm:px-8 lg:px-10">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 text-white" aria-label="Salonify home">
            <x-salon-mark />
            <span class="text-base font-semibold tracking-[.12em]">SALONIFY</span>
        </a>

        <button type="button" id="salon-site-menu-button" class="rounded-lg border border-white/30 p-2 text-white lg:hidden" aria-controls="salon-site-mobile-menu" aria-expanded="false" aria-label="Toggle navigation menu">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16"></path>
            </svg>
        </button>

        <nav class="hidden items-center gap-6 text-[10px] font-medium uppercase tracking-[.1em] lg:flex" aria-label="Main navigation">
            <a href="{{ route('home') }}" class="salon-site-link" @if ($active === 'home') aria-current="page" @endif>Home</a>
            <a href="{{ route('salonplace') }}" class="salon-site-link" @if ($active === 'salons') aria-current="page" @endif>Browse salons</a>
            <a href="{{ route('features') }}" class="salon-site-link" @if ($active === 'features') aria-current="page" @endif>For salons</a>
            <a href="{{ route('how-it-works') }}" class="salon-site-link" @if ($active === 'how') aria-current="page" @endif>How it works</a>
            <a href="{{ route('login') }}" class="salon-site-link">Sign in</a>
            <a href="{{ route('salonplace') }}" class="salon-site-cta rounded-full px-5 py-2.5 font-bold tracking-[.12em]">Book now</a>
        </nav>
    </div>

    <nav id="salon-site-mobile-menu" class="hidden border-t border-white/15 bg-[#091a14] px-5 py-3 lg:hidden" aria-label="Mobile navigation">
        <div class="mx-auto flex max-w-7xl flex-col gap-1">
            <a href="{{ route('home') }}" class="salon-site-link rounded-lg px-3 py-2.5 text-sm" @if ($active === 'home') aria-current="page" @endif>Home</a>
            <a href="{{ route('salonplace') }}" class="salon-site-link rounded-lg px-3 py-2.5 text-sm" @if ($active === 'salons') aria-current="page" @endif>Browse salons</a>
            <a href="{{ route('features') }}" class="salon-site-link rounded-lg px-3 py-2.5 text-sm" @if ($active === 'features') aria-current="page" @endif>For salons</a>
            <a href="{{ route('how-it-works') }}" class="salon-site-link rounded-lg px-3 py-2.5 text-sm" @if ($active === 'how') aria-current="page" @endif>How it works</a>
            <a href="{{ route('login') }}" class="salon-site-link rounded-lg px-3 py-2.5 text-sm">Sign in</a>
            <a href="{{ route('salonplace') }}" class="salon-site-cta mt-1 rounded-full px-4 py-2.5 text-center text-sm font-semibold">Book now</a>
        </div>
    </nav>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const button = document.getElementById('salon-site-menu-button');
        const menu = document.getElementById('salon-site-mobile-menu');

        if (!button || !menu) return;

        button.addEventListener('click', () => {
            const expanded = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', String(!expanded));
            menu.classList.toggle('hidden', expanded);
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menu.classList.add('hidden');
                button.setAttribute('aria-expanded', 'false');
            });
        });
    });
</script>
