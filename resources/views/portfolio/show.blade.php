@extends('layouts.app')

@section('title', $project['title'].' | Portofolio '.$owner['name'])
@section('meta_description', $project['subtitle'])

@section('content')
    <section class="py-12 sm:py-16 lg:py-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
        <nav aria-label="Breadcrumb" class="mb-8 text-xs sm:text-sm text-zinc-300 flex flex-wrap items-center gap-2">
            <a href="{{ route('portfolio.home') }}" class="py-1.5 hover:text-white transition">Beranda</a>
            <span class="text-zinc-400" aria-hidden="true">/</span>
            <a href="{{ route('portfolio.home') }}#proyek" class="py-1.5 hover:text-white transition">Proyek</a>
            <span class="text-zinc-400" aria-hidden="true">/</span>
            <span class="text-amber-400 font-medium">{{ $project['title'] }}</span>
        </nav>

        <div class="lokakala-card rounded-2xl p-6 sm:p-10 mb-8">
            <div class="flex flex-wrap items-center gap-3 text-xs mb-4">
                <span class="font-mono text-[#64d2ff] font-semibold">{{ $project['category_label'] }}</span>
                <span class="text-zinc-400" aria-hidden="true">|</span>
                <span class="font-mono text-[#30d158] font-medium">{{ $project['status'] }}</span>
            </div>

            <h1 class="section-display-title font-bold text-white mb-4">
                {{ $project['title'] }}
            </h1>

            <p class="text-base sm:text-lg text-zinc-300 leading-relaxed max-w-3xl mb-6">
                {{ $project['summary'] }}
            </p>

            <div class="flex flex-wrap gap-2 mb-6">
                @foreach ($project['stack'] as $tag)
                    <span class="px-3 py-1 rounded-lg bg-black/60 border border-[#6e6e77]/50 text-xs font-mono text-zinc-200">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>

            @if (!empty($project['links']))
                <div class="flex flex-wrap gap-3 pt-4 border-t border-white/10">
                    @foreach ($project['links'] as $link)
                        <a
                            href="{{ $link['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-full btn-apple-primary text-sm"
                        >
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
            <div class="lg:col-span-7 lokakala-card rounded-2xl p-6 sm:p-8 space-y-5">
                <h2 class="text-xl font-bold text-white">Implementasi &amp; Fitur Utama</h2>
                <ul class="space-y-3.5 text-sm sm:text-base text-zinc-200">
                    @foreach ($project['highlights'] as $item)
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#30d158] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <aside class="lg:col-span-5 space-y-6">
                <div class="lokakala-card rounded-2xl p-6 sm:p-8">
                    <h2 class="text-lg font-bold text-white mb-4">Spesifikasi Komponen</h2>
                    <dl class="divide-y divide-white/10 text-sm">
                        <div class="py-3 flex flex-col gap-1">
                            <dt class="text-xs text-zinc-400">Peran Pengembang</dt>
                            <dd class="text-white font-medium">{{ $project['role'] }}</dd>
                        </div>
                        @foreach ($project['components'] as $component)
                            <div class="py-3 flex flex-col gap-1">
                                <dt class="text-xs text-zinc-400">{{ $component['label'] }}</dt>
                                <dd class="font-mono text-xs sm:text-sm text-[#64d2ff] break-all">{{ $component['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="lokakala-card rounded-2xl p-6">
                    <h2 class="text-base font-bold text-white mb-2">Tertarik Membahas Modul Ini?</h2>
                    <p class="text-xs sm:text-sm text-zinc-300 leading-relaxed mb-4">
                        Ajukan pertanyaan teknis atau ajak kolaborasi melalui formulir kontak di halaman utama.
                    </p>
                    <a
                        href="{{ route('portfolio.home') }}#kontak"
                        class="inline-flex items-center justify-center w-full min-h-[44px] px-4 py-2.5 rounded-full btn-apple-secondary text-sm"
                    >
                        Hubungi Pengelola
                    </a>
                </div>
            </aside>
        </div>

        <nav aria-label="Navigasi antarproyek" class="mt-10 pt-8 border-t border-white/10 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
            @if ($previousProject)
                <a
                    href="{{ route('portfolio.project', $previousProject['slug']) }}"
                    class="lokakala-card lokakala-card-interactive rounded-xl px-5 py-3.5 text-left min-h-[44px]"
                >
                    <span class="block text-xs text-zinc-400">Proyek Sebelumnya</span>
                    <span class="block text-sm font-semibold text-white mt-0.5">{{ $previousProject['title'] }}</span>
                </a>
            @else
                <span></span>
            @endif

            @if ($nextProject)
                <a
                    href="{{ route('portfolio.project', $nextProject['slug']) }}"
                    class="lokakala-card lokakala-card-interactive rounded-xl px-5 py-3.5 text-left sm:text-right min-h-[44px]"
                >
                    <span class="block text-xs text-zinc-400">Proyek Berikutnya</span>
                    <span class="block text-sm font-semibold text-white mt-0.5">{{ $nextProject['title'] }}</span>
                </a>
            @endif
        </nav>
    </section>
@endsection
