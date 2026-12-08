<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Muhammad Favian Gunawan | Portofolio LokaKala Network')</title>
    <meta name="description" content="@yield('meta_description', 'Portofolio resmi Muhammad Favian Gunawan, pemilik dan pengelola LokaKala Network (lokakalanetwork.my.id): server multi-mode Java dan Bedrock, Web Store QRIS, plugin Java kustom, dan otomasi infrastruktur.')">

    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/lokakala-logo.svg') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/images/lokakala-logo-512.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#050507] text-[#f5f5f7] selection:bg-[#0071e3] selection:text-white">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2.5 focus:rounded-xl focus:bg-[#f5f5f7] focus:text-black focus:font-semibold focus:text-sm"
    >
        Langsung ke konten utama
    </a>

    @php
        $isHome = request()->routeIs('portfolio.home');
        $navPrefix = $isHome ? '' : route('portfolio.home');
    @endphp

    <header class="sticky top-0 z-40 lokakala-header-glass">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] sm:h-20 flex items-center justify-between gap-4">
            <a
                href="{{ route('portfolio.home') }}"
                class="flex items-center gap-3 text-white hover:opacity-90 transition shrink-0 min-h-[44px]"
            >
                <span class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl overflow-hidden border border-white/20 bg-black shrink-0 block">
                    <img
                        src="{{ asset(ltrim($owner['logo_path'], '/')) }}"
                        alt="Logo LokaKala Network"
                        width="512"
                        height="512"
                        class="w-full h-full object-cover"
                    >
                </span>
                <span class="flex flex-col">
                    <span class="text-base sm:text-lg font-bold tracking-tight leading-tight">
                        <span class="text-white">{{ $owner['brand_prefix'] }}</span><span class="text-amber-400">{{ $owner['brand_accent'] }}</span>
                        <span class="text-zinc-200 font-medium">{{ $owner['brand_suffix'] }}</span>
                    </span>
                    <span class="text-xs text-zinc-400 font-medium">Portofolio {{ $owner['name'] }}</span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6 lg:gap-8 text-sm font-medium text-zinc-300">
                <a href="{{ $navPrefix }}#tentang" class="py-2 hover:text-white transition">Tentang</a>
                <a href="{{ $navPrefix }}#proyek" class="py-2 hover:text-white transition">Proyek</a>
                <a href="{{ $navPrefix }}#arsitektur" class="py-2 hover:text-white transition">Arsitektur</a>
                <a href="{{ $navPrefix }}#kontak" class="py-2 hover:text-white transition">Kontak</a>
            </nav>

            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <a
                    href="{{ $owner['store_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hidden sm:inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-full btn-apple-secondary text-xs sm:text-sm"
                >
                    Web Store
                </a>

                <a
                    href="{{ $owner['discord_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hidden sm:inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-full bg-[#5865F2] hover:bg-[#4752c4] text-white text-xs sm:text-sm font-semibold transition"
                >
                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.929 1.793 8.18 1.793 12.061 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.894.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.028z"/>
                    </svg>
                    <span>Discord</span>
                </a>

                <button
                    id="mobile-menu-toggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="mobile-nav-menu"
                    class="md:hidden inline-flex items-center gap-2 min-h-[44px] min-w-[44px] px-3.5 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] text-zinc-100 border border-[#6e6e77] text-sm font-medium transition"
                >
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>

        <div
            id="mobile-nav-backdrop"
            class="hidden fixed inset-0 top-[72px] bg-black/70 z-30 md:hidden"
            aria-hidden="true"
        ></div>

        <nav
            id="mobile-nav-menu"
            aria-label="Navigasi seluler"
            class="hidden absolute top-full left-0 right-0 z-40 bg-[#0c0c10] border-b border-white/15 px-4 py-5 space-y-2 md:hidden shadow-2xl"
        >
            <a href="{{ $navPrefix }}#tentang" class="flex items-center min-h-[44px] px-4 rounded-xl text-zinc-100 hover:bg-white/[0.08] text-sm font-medium">
                Tentang &amp; Kepemilikan Server
            </a>
            <a href="{{ $navPrefix }}#proyek" class="flex items-center min-h-[44px] px-4 rounded-xl text-zinc-100 hover:bg-white/[0.08] text-sm font-medium">
                Karya &amp; Proyek
            </a>
            <a href="{{ $navPrefix }}#arsitektur" class="flex items-center min-h-[44px] px-4 rounded-xl text-zinc-100 hover:bg-white/[0.08] text-sm font-medium">
                Arsitektur Teknis
            </a>
            <a href="{{ $navPrefix }}#kontak" class="flex items-center min-h-[44px] px-4 rounded-xl text-zinc-100 hover:bg-white/[0.08] text-sm font-medium">
                Kontak &amp; Kolaborasi
            </a>

            <div class="pt-3 mt-3 border-t border-white/10 grid grid-cols-1 gap-2.5">
                <a
                    href="{{ $owner['store_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center justify-center min-h-[44px] px-4 rounded-xl btn-apple-secondary text-sm"
                >
                    Buka Web Store LokaKala
                </a>
                <a
                    href="{{ $owner['discord_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center justify-center min-h-[44px] px-4 rounded-xl bg-[#5865F2] hover:bg-[#4752c4] text-white text-sm font-semibold transition"
                >
                    Gabung Discord Resmi
                </a>
            </div>
        </nav>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-white/12 bg-black py-10 sm:py-12 px-4 sm:px-6 lg:px-8 text-sm text-zinc-400">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div>
                <p class="text-base font-semibold text-white">
                    {{ $owner['name'] }} <span class="font-normal text-zinc-400 text-sm">&copy; {{ date('Y') }}</span>
                </p>
                <p class="text-xs sm:text-sm text-zinc-400 mt-1">
                    Pemilik &amp; pengelola server {{ $owner['server_ip'] }}. Dibangun menggunakan framework Laravel.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm">
                <a href="{{ $navPrefix }}#proyek" class="py-1.5 text-zinc-300 hover:text-white transition">Proyek</a>
                <a href="{{ $navPrefix }}#arsitektur" class="py-1.5 text-zinc-300 hover:text-white transition">Arsitektur</a>
                <a href="{{ $owner['store_url'] }}" target="_blank" rel="noopener noreferrer" class="py-1.5 text-zinc-300 hover:text-white transition">Web Store</a>
                <a href="{{ $owner['saweria_url'] }}" target="_blank" rel="noopener noreferrer" class="py-1.5 text-zinc-300 hover:text-white transition">Saweria</a>
                <a href="{{ $owner['discord_url'] }}" target="_blank" rel="noopener noreferrer" class="py-1.5 text-zinc-300 hover:text-white transition">Discord</a>
                <span class="font-mono text-[#64d2ff] font-medium">Purpur 1.21</span>
            </div>
        </div>
    </footer>

    <div id="copy-status-live" class="sr-only" aria-live="polite" aria-atomic="true"></div>
</body>
</html>
