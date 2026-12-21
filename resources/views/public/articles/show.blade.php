@extends('public.layouts.app')

@section('title', $article->title)

@section('meta_description', $article->excerpt ?: $article->title)

@section('content')

    <article>
        {{-- Header Artikel --}}
        <header class="bg-[var(--archive-cream)]">
            <div class="max-w-7xl mx-auto px-6 lg:px-10 pt-10 pb-12 md:pt-16 md:pb-16 lg:pt-20 lg:pb-20">

                <a href="{{ route('articles.index') }}"
                    class="inline-flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.15em] text-[var(--archive-green)] hover:text-[var(--terracotta)] transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--archive-green)]">
                    <span aria-hidden="true">←</span>
                    Kembali ke Artikel
                </a>

                <div class="mt-10 md:mt-14 max-w-4xl">

                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-[var(--muted)] mb-6">
                        @if ($article->category)
                            <span class="font-semibold uppercase tracking-[0.16em] text-[var(--archive-green)]">
                                {{ $article->category->name }}
                            </span>
                        @endif

                        @if ($article->category)
                            <span aria-hidden="true" class="text-[#A69E90]">/</span>
                        @endif

                        <time class="font-medium"
                            datetime="{{ $article->published_at->toDateString() }}">
                            {{ $article->published_at->translatedFormat('d F Y') }}
                        </time>
                    </div>

                    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl leading-[1.08] tracking-tight text-[var(--ink-black)]">
                        {{ $article->title }}
                    </h1>

                    @if ($article->excerpt)
                        <p class="mt-6 md:mt-8 max-w-3xl text-base md:text-lg leading-8 text-[#555A54]">
                            {{ $article->excerpt }}
                        </p>
                    @endif

                    @if ($article->location || $article->historical_date_label)
                        <div class="mt-8 md:mt-10 pt-6 border-t border-[#D8D0C1] flex flex-col sm:flex-row sm:flex-wrap gap-x-12 gap-y-5">

                            @if ($article->location)
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.17em] text-[var(--archive-green)] mb-1">
                                        Lokasi
                                    </p>
                                    <p class="text-sm font-medium leading-6 text-[var(--ink-black)]">
                                        {{ $article->location }}
                                    </p>
                                </div>
                            @endif

                            @if ($article->historical_date_label)
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.17em] text-[var(--archive-green)] mb-1">
                                        Periode Sejarah
                                    </p>
                                    <p class="text-sm font-medium leading-6 text-[var(--ink-black)]">
                                        {{ $article->historical_date_label }}
                                    </p>
                                </div>
                            @endif

                        </div>
                    @endif

                </div>
            </div>
        </header>

        {{-- Foto Utama --}}
        @if ($article->coverMedia)
            <section class="bg-white">
                <div class="max-w-7xl mx-auto px-6 lg:px-10 pt-8 md:pt-12">

                    <figure class="max-w-5xl mx-auto">
                        <div class="flex items-center justify-center overflow-hidden bg-[#EAE5DA]">
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk($article->coverMedia->disk)->url($article->coverMedia->path) }}"
                                alt="{{ $article->coverMedia->alt_text ?: $article->title }}"
                                class="block w-full max-h-[680px] object-contain"
                            >
                        </div>

                        <figcaption class="mt-4 flex flex-wrap items-start gap-x-3 gap-y-1 text-xs leading-6 text-[#686C65]">
                            <span class="shrink-0 font-semibold uppercase tracking-[0.13em] text-[var(--archive-green)]">
                                Dokumentasi
                            </span>
                            <span>
                                Foto sampul artikel: {{ $article->title }}
                            </span>
                        </figcaption>
                    </figure>

                </div>
            </section>
        @endif

        {{-- Isi Artikel --}}
        <section class="bg-white">
            <div class="max-w-7xl mx-auto px-6 lg:px-10 pt-12 md:pt-16 pb-16 lg:pb-24">

                <div class="max-w-3xl mx-auto">
                    <div class="text-base md:text-[17px] leading-[1.9] text-[#343832] whitespace-pre-line break-words">
                        {{ $article->content }}
                    </div>

                    {{-- Penutup Artikel --}}
                    <footer class="mt-14 md:mt-20 pt-8 border-t border-[var(--border)]">

                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[var(--archive-green)]">
                            Ruang Dokumentasi
                        </p>

                        <h2 class="mt-3 font-display text-2xl md:text-3xl text-[var(--ink-black)]">
                            Jagong Budaya
                        </h2>

                        <p class="mt-3 max-w-xl text-sm leading-7 text-[#555A54]">
                            Dokumentasi sejarah dan budaya lokal Kecamatan Taman,
                            Kabupaten Sidoarjo.
                        </p>

                        <a href="{{ route('articles.index') }}"
                            class="inline-flex items-center gap-3 mt-7 text-xs font-semibold uppercase tracking-[0.15em] text-[var(--archive-green)] hover:text-[var(--terracotta)] transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--archive-green)]">
                            <span aria-hidden="true">←</span>
                            Kembali ke Koleksi Artikel
                        </a>

                    </footer>
                </div>

            </div>
        </section>

        {{-- Arsip Terkait --}}
        @if ($article->archives->isNotEmpty())
            <section class="bg-[var(--archive-cream)]">
                <div class="max-w-7xl mx-auto px-6 lg:px-10 py-14 md:py-16 lg:py-20">

                    <div class="max-w-2xl mb-9 md:mb-12">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[var(--archive-green)] mb-3">
                            Koleksi Dokumentasi
                        </p>

                        <h2 class="font-display text-3xl md:text-4xl text-[var(--ink-black)]">
                            Arsip Terkait
                        </h2>

                        <p class="mt-3 text-sm leading-7 text-[#555A54]">
                            Koleksi arsip yang memiliki keterkaitan dengan tulisan ini.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-10 lg:gap-y-12">

                        @foreach ($article->archives as $archive)
                            <article class="group min-w-0">

                                @php
                                    $archiveCover = $archive->media->first();
                                @endphp

                                <a href="{{ route('archives.show', $archive->slug) }}"
                                    class="block focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--archive-green)]"
                                    aria-label="Lihat arsip {{ $archive->title }}">

                                    @if ($archiveCover)
                                        <div class="aspect-[4/3] overflow-hidden bg-[#EAE5DA] mb-5">
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::disk($archiveCover->disk)->url($archiveCover->path) }}"
                                                alt="{{ $archiveCover->alt_text ?: $archive->title }}"
                                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                                loading="lazy"
                                            >
                                        </div>
                                    @endif

                                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[var(--archive-green)] mb-3">
                                        {{ ucfirst($archive->archive_type) }}
                                    </p>

                                    <h3 class="font-display text-xl md:text-2xl leading-snug text-[var(--ink-black)] group-hover:text-[var(--archive-green)] transition-colors">
                                        {{ $archive->title }}
                                    </h3>

                                </a>

                                @if ($archive->pivot->note)
                                    <p class="mt-3 text-sm leading-7 text-[#555A54]">
                                        {{ $archive->pivot->note }}
                                    </p>
                                @endif

                                <a href="{{ route('archives.show', $archive->slug) }}"
                                    class="inline-flex items-center gap-2 mt-5 text-xs font-semibold uppercase tracking-[0.14em] text-[var(--archive-green)] hover:text-[var(--terracotta)] transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--archive-green)]">
                                    Lihat Detail
                                    <span aria-hidden="true">→</span>
                                </a>

                            </article>
                        @endforeach

                    </div>

                </div>
            </section>
        @endif

    </article>

@endsection