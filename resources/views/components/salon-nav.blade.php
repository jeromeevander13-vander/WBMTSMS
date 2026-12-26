@props(['active' => 'home'])

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

    .salon-site-header {
        position: fixed;
        z-index: 9999;
        inset: 0 0 auto;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
        background: rgba(13, 33, 26, .45);
        color: #faf7f2;
        font-family: 'DM Sans', sans-serif;
        backdrop-filter: blur(8px);
        transition: background .28s ease, border-color .28s ease, box-shadow .28s ease;
    }

    .salon-site-header.is-scrolled {
        border-bottom-color: rgba(255, 255, 255, .14);
        background: rgba(13, 33, 26, .92);
        box-shadow: 0 12px 32px -12px rgba(0, 0, 0, .45);
        backdrop-filter: blur(16px);
    }

    .salon-site-link {
        position: relative;
        color: rgba(250, 247, 242, .8);
        transition: color .18s ease;
    }
    .salon-site-link::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: -6px;
        height: 1.5px;
        background: #e88d72;
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .22s ease;
    }
    .salon-site-link:hover,
    .salon-site-link[aria-current="page"] { color: #ffc0af; }
    .salon-site-link:hover::after,
    .salon-site-link[aria-current="page"]::after { transform: scaleX(1); }

    .salon-site-cta {
        background: #e88d72;
        color: #1b1311;
        transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
    }
    .salon-site-cta:hover {
        background: #ffc0af;
        transform: translateY(-1px);
        box-shadow: 0 10px 22px -8px rgba(232, 141, 114, .5);
    }
    .salon-site-header a:focus-visible,
    .salon-site-header button:focus-visible { outline: 3px solid #e88d72; outline-offset: 3px; }

    @media (prefers-reduced-motion: reduce) {
        .salon-site-header, .salon-site-link, .salon-site-link::after, .salon-site-cta { transition: none; }
    }
</style>

<header
    x-data="{ scrolled: false }"
    x-init="scrolled = window.scrollY > 24"
    @scroll.window="scrolled = window.scrollY > 24"
    :class="{ 'is-scrolled': scrolled }"
    class="salon-site-header"
>
    <div
        class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 transition-all duration-300 sm:px-8 lg:px-10"
        :class="scrolled ? 'min-h-[64px]' : 'min-h-[76px]'"
    >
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

    <nav id="salon-site-mobile-menu" class="hidden border-t border-white/15 bg-[#0d211a]/95 px-5 py-3 backdrop-blur-md lg:hidden" aria-label="Mobile navigation">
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
