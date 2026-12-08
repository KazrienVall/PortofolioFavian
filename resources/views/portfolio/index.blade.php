@extends('layouts.app')

@section('title', 'Muhammad Favian Gunawan | Portofolio LokaKala Network')

@section('content')
    {{-- HERO: Asymmetric split with lobby shader background and live server card --}}
    <section id="hero" class="relative overflow-hidden border-b border-white/10">
        <div class="absolute inset-0 pointer-events-none z-0">
            <img
                src="{{ asset(ltrim($owner['hero_bg_path'], '/')) }}"
                alt="Latar lobby server Minecraft LokaKala Network"
                width="2560"
                height="1440"
                fetchpriority="high"
                class="w-full h-full object-cover object-center brightness-[0.72] contrast-[1.05]"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-[#050507]/85 via-[#050507]/75 to-[#050507]"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#050507]/90 via-[#050507]/65 to-[#050507]/85"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-28">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 text-left">
                    <p class="text-sm sm:text-base font-medium text-amber-400 mb-3">
                        {{ $owner['handle'] }}, {{ $owner['role'] }}
                    </p>

                    <h1 class="font-minecraft hero-display-title minecraft-title-shadow tracking-wider mb-5">
                        <span class="text-white">{{ $owner['brand_prefix'] }}</span><span class="text-amber-400">{{ $owner['brand_accent'] }}</span>
                        <span class="text-white">{{ $owner['brand_suffix'] }}</span>
                    </h1>

                    <p class="text-base sm:text-lg text-zinc-200 leading-relaxed max-w-2xl mb-8">
                        Portofolio teknis pengelola dan pemilik server <strong class="text-white font-semibold">{{ $owner['server_ip'] }}</strong>. Mencakup pengembangan server Minecraft multi-mode (Java dan Bedrock), Web Store dengan pembayaran QRIS dinamis, plugin Java internal, hingga otomasi infrastruktur produksi.
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <button
                            type="button"
                            data-copy-value="{{ $owner['server_ip'] }}"
                            data-copied-label="IP Tersalin!"
                            class="btn-barebones"
                        >
                            <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                            <span data-copy-label>Salin IP: {{ $owner['server_ip'] }}</span>
                        </button>

                        <a
                            href="#kontak"
                            class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 rounded-full btn-apple-primary text-sm sm:text-base"
                        >
                            Kirim Pesan Kolaborasi
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div
                        id="server-status-widget"
                        data-status-endpoint="{{ route('portfolio.server-status') }}"
                        class="lokakala-card rounded-2xl p-5 sm:p-6 shadow-2xl"
                    >
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-xl overflow-hidden border border-white/15 bg-black shrink-0">
                                <img
                                    src="{{ asset(ltrim($owner['logo_path'], '/')) }}"
                                    alt="Ikon server LokaKala Network"
                                    width="512"
                                    height="512"
                                    class="w-full h-full object-cover"
                                >
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h2 class="font-minecraft text-lg sm:text-xl text-white tracking-wide">
                                        <span class="text-white">Loka</span><span class="text-amber-400">Kala</span> <span class="text-white">Server</span>
                                    </h2>
                                    <span id="status-players-count" class="font-pixel text-sm sm:text-base text-zinc-200 font-bold">
                                        Memuat...
                                    </span>
                                </div>

                                <div class="mt-2 flex flex-wrap items-center gap-2 text-xs font-medium text-zinc-300">
                                    <span id="status-indicator-dot" class="inline-block w-2.5 h-2.5 rounded-full bg-amber-400 shrink-0" aria-hidden="true"></span>
                                    <span id="status-indicator-text">Memeriksa koneksi server...</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                            <div class="rounded-xl bg-black/60 border border-[#6e6e77]/50 p-3 min-w-0">
                                <span class="block text-zinc-400 font-medium mb-1">Alamat Java ({{ $owner['java_port'] }})</span>
                                <span class="font-mono text-[#64d2ff] font-semibold break-all">{{ $owner['server_ip'] }}</span>
                            </div>
                            <div class="rounded-xl bg-black/60 border border-[#6e6e77]/50 p-3 min-w-0">
                                <span class="block text-zinc-400 font-medium mb-1">Bedrock Port</span>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-amber-400 font-bold">{{ $owner['bedrock_port'] }}</span>
                                    <button
                                        type="button"
                                        data-copy-value="{{ $owner['bedrock_port'] }}"
                                        data-copied-label="Tersalin"
                                        class="px-2.5 py-1 rounded-lg bg-white/[0.08] hover:bg-white/[0.16] border border-[#6e6e77] text-xs font-medium text-white transition min-h-[32px]"
                                    >
                                        <span data-copy-label>Salin Port</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-white/10">
                            <div id="status-state-loading" class="text-xs text-zinc-300 py-1">
                                Menghubungi endpoint status {{ $owner['server_ip'] }}...
                            </div>

                            <div id="status-state-online" class="hidden space-y-2.5">
                                <p class="text-xs font-medium text-zinc-300">Pemain aktif saat ini:</p>
                                <div id="status-players-roster" class="flex flex-wrap gap-2"></div>
                            </div>

                            <div id="status-state-error" class="hidden space-y-3">
                                <p id="status-error-detail" class="text-xs text-zinc-300 leading-relaxed">
                                    Status live tidak tersedia saat ini.
                                </p>
                                <button
                                    id="status-retry-btn"
                                    type="button"
                                    class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl btn-apple-secondary text-xs sm:text-sm"
                                >
                                    Muat Ulang Status
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 2: TENTANG & KEPEMILIKAN SERVER (Asymmetric 5/7 split + stack matrix) --}}
    <section id="tentang" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <aside class="lg:col-span-5 lokakala-card rounded-2xl p-6 sm:p-8 pop-reveal">
                <div class="flex items-center gap-4 pb-6 border-b border-white/10">
                    <div class="w-16 h-16 rounded-2xl overflow-hidden border-2 border-amber-400/70 bg-black shrink-0">
                        <img
                            src="{{ asset(ltrim($owner['avatar_path'], '/')) }}"
                            alt="Avatar pengelola LokaKala Network"
                            width="64"
                            height="64"
                            class="w-full h-full object-cover pixelated"
                        >
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-xl sm:text-2xl font-bold text-white leading-tight">
                            {{ $owner['handle'] }}
                        </h2>
                        <p class="text-sm text-amber-400 font-medium mt-0.5">
                            Pemilik Server LokaKala Network
                        </p>
                    </div>
                </div>

                <dl class="mt-6 space-y-4 text-sm">
                    <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                        <dt class="text-zinc-400">Entitas / Proyek</dt>
                        <dd class="text-white font-semibold">{{ $owner['brand'] }}</dd>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                        <dt class="text-zinc-400">Domain Server</dt>
                        <dd class="font-mono text-[#64d2ff] break-all">{{ $owner['server_ip'] }}</dd>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                        <dt class="text-zinc-400">Platform Game</dt>
                        <dd class="text-zinc-200">{{ $owner['supported_versions'] }}</dd>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                        <dt class="text-zinc-400">Email Resmi</dt>
                        <dd>
                            <a href="mailto:{{ $owner['email'] }}" class="font-mono text-zinc-200 hover:text-[#64d2ff] underline underline-offset-4 break-all">
                                {{ $owner['email'] }}
                            </a>
                        </dd>
                    </div>
                </dl>

                <div class="mt-6 pt-6 border-t border-white/10 flex flex-wrap gap-3">
                    <a
                        href="{{ $owner['store_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-full btn-apple-primary text-xs sm:text-sm"
                    >
                        Kunjungi Web Store
                    </a>
                    <a
                        href="{{ $owner['saweria_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-full btn-apple-secondary text-xs sm:text-sm"
                    >
                        Halaman Saweria
                    </a>
                </div>
            </aside>

            <div class="lg:col-span-7 space-y-8 pop-reveal">
                <div>
                    <p class="text-sm font-semibold text-[#64d2ff] mb-2">Profil &amp; Kepemilikan</p>
                    <h2 class="section-display-title font-bold tracking-tight text-white mb-4">
                        Membangun dan Mengoperasikan LokaKala Network dari Hulu ke Hilir.
                    </h2>
                    <p class="text-base text-zinc-300 leading-relaxed mb-6">
                        {{ $owner['bio_summary'] }}
                    </p>

                    <ul class="space-y-3 text-sm sm:text-base text-zinc-200">
                        @foreach ($owner['ownership_points'] as $point)
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-[#30d158] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="pt-4 border-t border-white/10">
                    <h3 class="text-lg font-semibold text-white mb-4">Teknologi yang Diterapkan di Ekosistem LokaKala</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach ($stackGroups as $group)
                            <div class="rounded-xl bg-[#121214] border border-white/12 p-4">
                                <h4 class="text-xs font-semibold text-amber-400 mb-3">{{ $group['group'] }}</h4>
                                <ul class="space-y-1.5 text-xs sm:text-sm text-zinc-300 font-mono">
                                    @foreach ($group['items'] as $tech)
                                        <li>{{ $tech }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 3: PROYEK & EKOSISTEM LOKAKALA (Filterable flagship + asymmetric 2-col grid) --}}
    <section id="proyek" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-white/10">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10 pop-reveal">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold text-amber-400 mb-2">Portofolio Karya</p>
                <h2 class="section-display-title font-bold tracking-tight text-white mb-3">
                    Proyek Nyata dalam Ekosistem LokaKala Network.
                </h2>
                <p class="text-base text-zinc-300 leading-relaxed">
                    Setiap modul dibangun untuk kebutuhan operasional server publik, mulai dari pengalaman pemain di dalam game hingga integrasi transaksi QRIS di web.
                </p>
            </div>

            <div id="project-filter-bar" class="flex flex-wrap gap-2.5" role="group" aria-label="Filter kategori proyek">
                @foreach ($categories as $slug => $label)
                    @php $isActive = $activeCategory === $slug; @endphp
                    <a
                        href="{{ route('portfolio.home', ['kategori' => $slug]) }}#proyek"
                        data-filter-category="{{ $slug }}"
                        aria-pressed="{{ $isActive ? 'true' : 'false' }}"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-full text-xs sm:text-sm font-semibold border transition {{ $isActive ? 'bg-[#f5f5f7] text-black border-transparent' : 'bg-white/[0.06] text-zinc-200 border-[#6e6e77] hover:bg-white/[0.12]' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div id="project-filter-live" class="sr-only" aria-live="polite"></div>

        <div id="projects-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
            @foreach ($projects as $project)
                @if (!empty($project['featured']))
                    <article
                        data-project-category="{{ $project['category'] }}"
                        class="md:col-span-2 lokakala-card lokakala-card-interactive rounded-2xl p-6 sm:p-8 lg:p-10 pop-reveal"
                    >
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                            <div class="lg:col-span-7 space-y-4">
                                <div class="flex flex-wrap items-center gap-3 text-xs">
                                    <span class="px-3 py-1 rounded-lg bg-amber-400/15 border border-amber-400/40 text-amber-300 font-semibold">
                                        Proyek Utama
                                    </span>
                                    <span class="font-mono text-zinc-300">{{ $project['category_label'] }}</span>
                                    <span class="font-mono text-[#30d158]">{{ $project['status'] }}</span>
                                </div>

                                <h3 class="text-2xl sm:text-3xl font-bold text-white">
                                    {{ $project['title'] }}
                                </h3>

                                <p class="text-sm sm:text-base text-zinc-300 leading-relaxed">
                                    {{ $project['summary'] }}
                                </p>

                                <div class="flex flex-wrap gap-2 pt-2">
                                    @foreach ($project['stack'] as $tag)
                                        <span class="px-2.5 py-1 rounded-lg bg-black/60 border border-[#6e6e77]/50 text-xs font-mono text-zinc-200">
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                </div>

                                <div class="pt-4 flex flex-wrap items-center gap-3">
                                    <a
                                        href="{{ route('portfolio.project', $project['slug']) }}"
                                        class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-full btn-apple-primary text-sm"
                                    >
                                        Buka Detail Proyek
                                    </a>
                                    <a
                                        href="{{ $owner['store_url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-full btn-apple-secondary text-sm"
                                    >
                                        Lihat Web Store Live
                                    </a>
                                </div>
                            </div>

                            <div class="lg:col-span-5 rounded-xl bg-black/55 border border-white/12 p-5 space-y-3">
                                <p class="text-xs font-semibold text-[#64d2ff]">Spesifikasi Inti Server</p>
                                <dl class="divide-y divide-white/10 text-xs sm:text-sm">
                                    @foreach ($project['components'] as $spec)
                                        <div class="py-2.5 flex flex-col sm:flex-row sm:justify-between gap-1">
                                            <dt class="text-zinc-400">{{ $spec['label'] }}</dt>
                                            <dd class="font-mono text-zinc-100 font-medium break-all">{{ $spec['value'] }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        </div>
                    </article>
                @else
                    <article
                        data-project-category="{{ $project['category'] }}"
                        class="lokakala-card lokakala-card-interactive rounded-2xl p-6 sm:p-8 flex flex-col justify-between pop-reveal"
                    >
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs mb-4">
                                <span class="font-mono text-[#64d2ff] font-medium">{{ $project['category_label'] }}</span>
                                <span class="font-mono text-zinc-300">{{ $project['status'] }}</span>
                            </div>

                            <h3 class="text-xl sm:text-2xl font-bold text-white mb-2.5">
                                {{ $project['title'] }}
                            </h3>

                            <p class="text-sm text-zinc-300 leading-relaxed mb-5">
                                {{ $project['subtitle'] }}
                            </p>

                            <ul class="space-y-2 text-xs sm:text-sm text-zinc-300 mb-6">
                                @foreach (array_slice($project['highlights'], 0, 2) as $highlight)
                                    <li class="flex items-start gap-2.5">
                                        <span class="text-amber-400 font-bold shrink-0" aria-hidden="true">*</span>
                                        <span>{{ $highlight }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="pt-5 border-t border-white/10 space-y-4">
                            <div class="flex flex-wrap gap-2">
                                @foreach (array_slice($project['stack'], 0, 4) as $tag)
                                    <span class="px-2.5 py-1 rounded-lg bg-black/60 border border-[#6e6e77]/50 text-xs font-mono text-zinc-300">
                                        {{ $tag }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <span class="text-xs text-zinc-400">{{ $project['role'] }}</span>
                                <a
                                    href="{{ route('portfolio.project', $project['slug']) }}"
                                    class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-full btn-apple-secondary text-xs sm:text-sm"
                                >
                                    Lihat Detail Proyek
                                </a>
                            </div>
                        </div>
                    </article>
                @endif
            @endforeach
        </div>

        <div id="projects-empty-state" class="{{ count($projects) > 0 ? 'hidden' : '' }} lokakala-card rounded-2xl p-8 text-center mt-6">
            <h3 class="text-lg font-semibold text-white mb-2">Tidak ada proyek pada kategori ini</h3>
            <p class="text-sm text-zinc-300 mb-5">
                Tampilkan kembali seluruh karya LokaKala Network untuk melihat semua proyek yang tersedia.
            </p>
            <button
                id="projects-reset-filter"
                type="button"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-full btn-apple-primary text-sm"
            >
                Tampilkan Semua Proyek
            </button>
        </div>
    </section>

    {{-- SECTION 4: ARSITEKTUR SISTEM INTERAKTIF (Accessible ARIA Tabs) --}}
    <section id="arsitektur" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-white/10">
        <div class="max-w-3xl mb-10 pop-reveal">
            <p class="text-sm font-semibold text-[#64d2ff] mb-2">Arsitektur Teknis</p>
            <h2 class="section-display-title font-bold tracking-tight text-white mb-3">
                Alur Sistem yang Menopang Operasional Server.
            </h2>
            <p class="text-base text-zinc-300 leading-relaxed">
                Pilih salah satu alur di bawah untuk meninjau bagaimana komponen Minecraft, gateway pembayaran, dan pipeline aset saling terhubung.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 pop-reveal">
            <div
                id="architecture-tablist"
                role="tablist"
                aria-label="Alur arsitektur LokaKala Network"
                class="lg:col-span-4 flex flex-col gap-3"
            >
                @foreach ($architectures as $index => $arch)
                    @php $first = $index === 0; @endphp
                    <button
                        id="arch-tab-{{ $arch['id'] }}"
                        type="button"
                        role="tab"
                        aria-selected="{{ $first ? 'true' : 'false' }}"
                        aria-controls="arch-panel-{{ $arch['id'] }}"
                        tabindex="{{ $first ? '0' : '-1' }}"
                        data-arch-target="{{ $arch['id'] }}"
                        class="w-full text-left min-h-[56px] px-5 py-4 rounded-2xl border transition {{ $first ? 'bg-[#1c1c22] border-amber-400 text-white' : 'bg-[#121214] border-[#6e6e77]/70 text-zinc-300 hover:text-white hover:border-white/35' }}"
                    >
                        <span class="block text-xs font-mono text-amber-400 mb-1">Alur 0{{ $index + 1 }}</span>
                        <span class="block text-sm sm:text-base font-semibold">{{ $arch['label'] }}</span>
                    </button>
                @endforeach
            </div>

            <div class="lg:col-span-8">
                @foreach ($architectures as $index => $arch)
                    <div
                        id="arch-panel-{{ $arch['id'] }}"
                        role="tabpanel"
                        aria-labelledby="arch-tab-{{ $arch['id'] }}"
                        data-arch-panel="{{ $arch['id'] }}"
                        class="{{ $index === 0 ? '' : 'hidden' }} lokakala-card rounded-2xl p-6 sm:p-8 space-y-6"
                    >
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-white mb-2">
                                {{ $arch['title'] }}
                            </h3>
                            <p class="text-sm sm:text-base text-zinc-300 leading-relaxed">
                                {{ $arch['description'] }}
                            </p>
                        </div>

                        <ol class="space-y-4">
                            @foreach ($arch['steps'] as $stepIndex => $step)
                                <li class="rounded-xl bg-black/55 border border-white/10 p-4 sm:p-5">
                                    <div class="flex items-center gap-3 mb-1.5">
                                        <span class="font-mono text-xs font-bold text-[#64d2ff]">
                                            0{{ $stepIndex + 1 }}
                                        </span>
                                        <h4 class="text-sm sm:text-base font-semibold text-white">
                                            {{ $step['title'] }}
                                        </h4>
                                    </div>
                                    <p class="text-xs sm:text-sm text-zinc-300 leading-relaxed">
                                        {{ $step['detail'] }}
                                    </p>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 5: KONTAK & KOLABORASI (Direct verified channels + validated Laravel form) --}}
    <section id="kontak" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-white/10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-5 space-y-6 pop-reveal">
                <div>
                    <p class="text-sm font-semibold text-[#30d158] mb-2">Kontak &amp; Kolaborasi</p>
                    <h2 class="section-display-title font-bold tracking-tight text-white mb-3">
                        Hubungi Pengelola LokaKala Network.
                    </h2>
                    <p class="text-base text-zinc-300 leading-relaxed">
                        Terbuka untuk diskusi pengembangan server Minecraft, kolaborasi proyek web Laravel atau Node.js, maupun kerja sama teknis komunitas.
                    </p>
                </div>

                <div class="lokakala-card rounded-2xl p-6 space-y-4 text-sm">
                    <div>
                        <span class="block text-xs text-zinc-400 mb-1">Email Langsung</span>
                        <a href="mailto:{{ $owner['email'] }}" class="font-mono text-[#64d2ff] hover:underline break-all">
                            {{ $owner['email'] }}
                        </a>
                    </div>
                    <div>
                        <span class="block text-xs text-zinc-400 mb-1">Server Minecraft Publik</span>
                        <span class="font-mono text-white">{{ $owner['server_ip'] }} (Java {{ $owner['java_port'] }} / Bedrock {{ $owner['bedrock_port'] }})</span>
                    </div>
                    <div class="pt-2 flex flex-wrap gap-3">
                        <a
                            href="{{ $owner['discord_url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-full bg-[#5865F2] hover:bg-[#4752c4] text-white text-xs sm:text-sm font-semibold transition"
                        >
                            Masuk Discord Resmi
                        </a>
                        <a
                            href="{{ $owner['saweria_url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-full btn-apple-secondary text-xs sm:text-sm"
                        >
                            Dukung via Saweria
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 lokakala-card rounded-2xl p-6 sm:p-8 pop-reveal">
                <h3 class="text-xl font-bold text-white mb-1">Kirim Pesan Melalui Formulir</h3>
                <p class="text-sm text-zinc-300 mb-6">
                    Pesan divalidasi oleh Laravel dan disimpan beserta kode referensi tindak lanjut.
                </p>

                @if (session('inquiry_success'))
                    <div class="mb-6 rounded-xl bg-[#276e17]/25 border border-[#30d158]/60 p-4 text-sm text-zinc-100" role="status">
                        <p class="font-semibold text-[#30d158] mb-1">Pesan Terkirim</p>
                        <p>{{ session('inquiry_success.message') }}</p>
                        <p class="mt-2 font-mono text-xs text-amber-300">
                            Kode Referensi: {{ session('inquiry_success.reference_code') }}
                        </p>
                    </div>
                @endif

                <div
                    id="contact-feedback-success"
                    tabindex="-1"
                    role="status"
                    class="hidden mb-6 rounded-xl bg-[#276e17]/25 border border-[#30d158]/60 p-4 text-sm text-zinc-100"
                >
                    <p class="font-semibold text-[#30d158] mb-1">Pesan Berhasil Tersimpan</p>
                    <p id="contact-feedback-success-text"></p>
                    <p class="mt-2 font-mono text-xs text-amber-300">
                        Kode Referensi: <span id="contact-feedback-ref">-</span>
                    </p>
                </div>

                <div
                    id="contact-feedback-error"
                    role="alert"
                    class="hidden mb-6 rounded-xl bg-rose-950/50 border border-rose-400/70 p-4 text-sm text-rose-200 flex items-start gap-2.5"
                >
                    <svg class="w-5 h-5 text-rose-300 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                    <span id="contact-feedback-error-text">Terjadi kesalahan validasi.</span>
                </div>

                <form id="contact-form" action="{{ route('portfolio.contact.store') }}" method="POST" class="space-y-5" novalidate>
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact-name" class="block text-xs sm:text-sm font-medium text-zinc-200 mb-2">
                                Nama Lengkap atau Panggilan <span class="text-rose-300">*</span>
                            </label>
                            <input
                                id="contact-name"
                                name="name"
                                type="text"
                                required
                                value="{{ old('name') }}"
                                placeholder="Nama Anda"
                                class="w-full min-h-[44px] rounded-xl bg-black/70 border border-[#6e6e77] focus:border-[#64d2ff] px-3.5 py-2.5 text-sm text-white placeholder-zinc-400"
                            >
                            <p data-field-error="name" class="{{ $errors->has('name') ? '' : 'hidden' }} mt-1.5 text-xs text-rose-300" role="alert">
                                {{ $errors->first('name') }}
                            </p>
                        </div>

                        <div>
                            <label for="contact-email" class="block text-xs sm:text-sm font-medium text-zinc-200 mb-2">
                                Alamat Email <span class="text-rose-300">*</span>
                            </label>
                            <input
                                id="contact-email"
                                name="email"
                                type="email"
                                required
                                value="{{ old('email') }}"
                                placeholder="email@domain.com"
                                class="w-full min-h-[44px] rounded-xl bg-black/70 border border-[#6e6e77] focus:border-[#64d2ff] px-3.5 py-2.5 text-sm text-white placeholder-zinc-400"
                            >
                            <p data-field-error="email" class="{{ $errors->has('email') ? '' : 'hidden' }} mt-1.5 text-xs text-rose-300" role="alert">
                                {{ $errors->first('email') }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact-ign" class="block text-xs sm:text-sm font-medium text-zinc-200 mb-2">
                                Username Minecraft (Opsional)
                            </label>
                            <input
                                id="contact-ign"
                                name="minecraft_ign"
                                type="text"
                                value="{{ old('minecraft_ign') }}"
                                placeholder="Username Java atau .Bedrock"
                                class="w-full min-h-[44px] rounded-xl bg-black/70 border border-[#6e6e77] focus:border-[#64d2ff] px-3.5 py-2.5 text-sm font-mono text-white placeholder-zinc-400"
                            >
                            <p data-field-error="minecraft_ign" class="{{ $errors->has('minecraft_ign') ? '' : 'hidden' }} mt-1.5 text-xs text-rose-300" role="alert">
                                {{ $errors->first('minecraft_ign') }}
                            </p>
                        </div>

                        <div>
                            <label for="contact-subject" class="block text-xs sm:text-sm font-medium text-zinc-200 mb-2">
                                Subjek Pesan <span class="text-rose-300">*</span>
                            </label>
                            <input
                                id="contact-subject"
                                name="subject"
                                type="text"
                                required
                                value="{{ old('subject') }}"
                                placeholder="Topik diskusi atau kerja sama"
                                class="w-full min-h-[44px] rounded-xl bg-black/70 border border-[#6e6e77] focus:border-[#64d2ff] px-3.5 py-2.5 text-sm text-white placeholder-zinc-400"
                            >
                            <p data-field-error="subject" class="{{ $errors->has('subject') ? '' : 'hidden' }} mt-1.5 text-xs text-rose-300" role="alert">
                                {{ $errors->first('subject') }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label for="contact-message" class="block text-xs sm:text-sm font-medium text-zinc-200 mb-2">
                            Isi Pesan <span class="text-rose-300">*</span>
                        </label>
                        <textarea
                            id="contact-message"
                            name="message"
                            rows="4"
                            required
                            placeholder="Tuliskan detail kebutuhan atau pesan Anda di sini..."
                            class="w-full rounded-xl bg-black/70 border border-[#6e6e77] focus:border-[#64d2ff] px-3.5 py-2.5 text-sm text-white placeholder-zinc-400"
                        >{{ old('message') }}</textarea>
                        <p data-field-error="message" class="{{ $errors->has('message') ? '' : 'hidden' }} mt-1.5 text-xs text-rose-300" role="alert">
                            {{ $errors->first('message') }}
                        </p>
                    </div>

                    <div class="pt-1 flex flex-wrap items-center justify-between gap-4">
                        <p class="text-xs text-zinc-400">
                            Kolom bertanda bintang wajib diisi.
                        </p>
                        <button
                            id="contact-submit-btn"
                            type="submit"
                            class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 rounded-full btn-apple-primary text-sm"
                        >
                            <span id="contact-submit-label">Kirim Pesan ke LokaKala</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
