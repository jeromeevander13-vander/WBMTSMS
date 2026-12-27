@props([
    'title' => 'Salonify',
    'eyebrow' => 'Salonify Workspace',
    'asideTitle' => 'A calmer way to run your salon day.',
    'asideCopy' => 'Bookings, services, staff schedules, and client care — brought together in one refined workspace.',
    'maxWidth' => 'max-w-md',
])

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --salon-peach: #ffc0af;
            --salon-coral: #e88d72;
            --salon-coral-hover: #d9785c;
            --salon-forest: #0d211a;
            --salon-forest-soft: #163329;
            --salon-ivory: #faf7f2;
            --salon-surface: #ffffff;
            --salon-plum: #704653;
            --salon-ink: #1f2421;
            --salon-muted: #5f6662;
            --salon-line: #eae2da;
        }

        [x-cloak] { display: none !important; }

        .salon-auth {
            min-height: 100vh;
            background: var(--salon-ivory);
            color: var(--salon-ink);
            font-family: 'DM Sans', sans-serif;
        }

        .salon-auth h1,
        .salon-auth .salon-serif {
            font-family: 'DM Serif Display', Georgia, serif;
            font-weight: 400;
        }

        .salon-cta {
            background: var(--salon-coral);
            color: #1b1311;
            transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
        }
        .salon-cta:hover:not(:disabled) {
            background: var(--salon-peach);
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -8px rgba(232, 141, 114, .45);
        }
        .salon-cta:disabled {
            opacity: .7;
            cursor: not-allowed;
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
        .salon-input::placeholder {
            color: #9ca39e;
        }
        .salon-input:focus {
            border-color: var(--salon-coral);
            background: var(--salon-surface);
            box-shadow: 0 0 0 3px rgba(232, 141, 114, .22);
        }

        .salon-auth a:focus-visible,
        .salon-auth button:focus-visible {
            outline: 3px solid var(--salon-coral);
            outline-offset: 3px;
        }

        @keyframes salonFadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .salon-enter { animation: salonFadeUp .65s cubic-bezier(.16, 1, .3, 1) both; }
        .salon-enter-delay-1 { animation-delay: .08s; }
        .salon-enter-delay-2 { animation-delay: .16s; }
        .salon-enter-delay-3 { animation-delay: .24s; }

        @media (prefers-reduced-motion: reduce) {
            .salon-cta, .salon-input { transition: none; }
            .salon-enter, .salon-enter-delay-1, .salon-enter-delay-2, .salon-enter-delay-3 { animation: none; }
        }
    </style>
</head>
<body class="salon-auth antialiased selection:bg-[#ffc0af] selection:text-[#0d211a]">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <!-- Editorial Brand Panel -->
        <aside class="relative hidden overflow-hidden bg-[#0d211a] text-[#faf7f2] lg:flex lg:w-[42%] lg:flex-col lg:justify-between lg:p-12 xl:p-16">
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#e88d72]/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-[#ffc0af]/10 blur-3xl"></div>

            <div class="relative z-10 salon-enter">
                <a href="{{ route('home') }}" class="inline-flex items-center text-white" aria-label="Salonify home">
                    <x-salon-mark class="h-11 w-auto" />
                </a>
            </div>

            <div class="relative z-10 my-auto py-12 salon-enter salon-enter-delay-1">
                <p class="text-[11px] font-semibold uppercase tracking-[.24em] text-[#e88d72]">{{ $eyebrow }}</p>
                <h2 class="salon-serif mt-4 text-4xl leading-[1.12] tracking-tight text-white xl:text-[2.75rem]">
                    {{ $asideTitle }}
                </h2>
                <p class="mt-5 max-w-md text-base leading-7 text-[#faf7f2]/75">
                    {{ $asideCopy }}
                </p>

                <div class="mt-10 grid gap-4 border-t border-white/10 pt-8 text-sm text-[#faf7f2]/80">
                    <div class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#e88d72]/20 text-xs text-[#ffc0af]">✓</span>
                        <span>Instant online booking for clients</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#e88d72]/20 text-xs text-[#ffc0af]">✓</span>
                        <span>Queue, POS, and staff tools for salons</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#e88d72]/20 text-xs text-[#ffc0af]">✓</span>
                        <span>100% free multi-tenant platform</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex items-center justify-between border-t border-white/10 pt-6 text-xs text-[#faf7f2]/55 salon-enter salon-enter-delay-2">
                <span>© {{ date('Y') }} Salonify</span>
                <a href="{{ route('home') }}" class="text-[#ffc0af] transition hover:text-white">← Back to home</a>
            </div>
        </aside>

        <!-- Form Canvas -->
        <main class="relative flex flex-1 flex-col justify-center overflow-x-hidden px-5 py-10 sm:px-8 lg:px-14">
            <div class="mx-auto w-full {{ $maxWidth }}">
                <!-- Mobile Brand Header -->
                <div class="mb-8 flex items-center justify-between lg:hidden salon-enter">
                    <a href="{{ route('home') }}" class="inline-flex items-center rounded-xl bg-[#0d211a] px-3.5 py-2 text-white shadow-sm" aria-label="Salonify home">
                        <x-salon-mark class="h-8 w-auto" />
                    </a>
                    <a href="{{ route('home') }}" class="text-xs font-semibold uppercase tracking-[.14em] text-[#5f6662] transition hover:text-[#1f2421]">
                        ← Home
                    </a>
                </div>

                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
