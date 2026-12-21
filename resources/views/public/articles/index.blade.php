@extends('public.layouts.app')

@section('title', 'Artikel Sejarah')

@section('meta_description', 'Jelajahi dokumentasi artikel sejarah dan budaya Kecamatan Taman, Kabupaten Sidoarjo.')

@section('content')

    {{-- Header Katalog --}}
    <section class="bg-[var(--archive-cream)]">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 pt-16 pb-12 md:pt-20 md:pb-16 lg:pt-24 lg:pb-20">

            <p class="text-[11px] md:text-xs font-semibold uppercase tracking-[0.22em] text-[var(--archive-green)] mb-8">
                Jagong Budaya / Dokumentasi Tulisan
            </p>

            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.6fr)_minmax(260px,0.7fr)] gap-8 lg:gap-16 items-end">

                <div class="min-w-0">
                    <h1 class="font-display text-[2.75rem] leading-[1.08] tracking-tight text-[var(--ink-black)] sm:text-5xl md:text-6xl lg:text-7xl">
                        Catatan sejarah,
                        <span class="block">cerita dari Taman.</span>
                    </h1>
                </div>

                <div class="min-w-0 lg:pb-2 lg:border-l lg:border-[#D8D0C1] lg:pl-8">
                    <p class="max-w-md text-sm md:text-base leading-7 md:leading-8 text-[#4F574F]">
                        Menelusuri peristiwa, tempat, tokoh, dan perjalanan
                        kehidupan masyarakat Kecamatan Taman melalui
                        dokumentasi tulisan.
                    </p>
                </div>

            </div>

            <div class="mt-12 lg:mt-16 border-t border-[#D8D0C1] pt-5 flex flex-wrap items-center justify-between gap-3">
                <span class="text-[11px] md:text-xs font-semibold uppercase tracking-[0.16em] text-[#4F574F]">
                    Kumpulan Artikel Sejarah
                </span>

                <span class="text-xs font-medium text-[#4F574F] tabular-nums">
                    {{ $articles->total() }} artikel terdokumentasi
                </span>
            </div>

        </div>
    </section>

    {{-- Daftar Artikel --}}
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-12 md:py-16 lg:py-20">

            {{-- Pencarian --}}
            <div class="mb-14 lg:mb-20">
                <form action="{{ route('articles.index') }}" method="GET">
                    <div class="max-w-2xl">

                        <label for="article-search"
                            class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-[var(--archive-green)] mb-4">
                            Cari Dokumentasi
                        </label>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <input
                                id="article-search"
                                type="search"
                                name="q"
                                value="{{ $search }}"
                                placeholder="Cari judul, peristiwa, atau kategori..."
                                class="w-full min-w-0 bg-[var(--archive-cream)] border border-[#D8D0C1] px-5 py-4 text-sm text-[var(--ink-black)] placeholder:text-[#686C65] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--archive-green)] focus-visible:ring-offset-2"
                            >

                            <button
                                type="submit"
                                class="shrink-0 px-7 py-4 bg-[var(--heritage-forest)] text-white text-xs font-semibold uppercase tracking-[0.13em] hover:bg-[var(--archive-green)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--archive-green)] transition-colors duration-200">
                                Cari Artikel
                            </button>
                        </div>

                        @if ($search !== '')
                            <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-[#4F574F]">
                                <span>
                                    Hasil pencarian untuk:
                                    <strong class="font-semibold text-[var(--ink-black)]">{{ $search }}</strong>
                                </span>

                                <a href="{{ route('articles.index') }}"
                                    class="font-semibold text-[var(--archive-green)] underline underline-offset-4 hover:text-[var(--terracotta)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--archive-green)]">
                                    Hapus pencarian
                                </a>
                            </div>
                        @endif

                    </div>
                </form>
            </div>

            @if ($articles->isNotEmpty())

                {{-- Judul Daftar --}}
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 border-b border-[var(--border)] pb-5 mb-9 lg:mb-10">

                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.19em] text-[var(--archive-green)] mb-3">
                            {{ $search !== '' ? 'Dokumentasi yang ditemukan' : 'Jelajahi Dokumentasi' }}
                        </p>

                        <h2 class="font-display text-3xl md:text-4xl text-[var(--ink-black)]">
                            {{ $search !== '' ? 'Hasil Pencarian' : 'Artikel Sejarah' }}
                        </h2>
                    </div>

                    <p class="text-xs font-medium text-[#4F574F] tabular-nums">
                        Menampilkan {{ $articles->firstItem() }}–{{ $articles->lastItem() }}
                        dari {{ $articles->total() }} artikel
                    </p>

                </div>

                {{-- Grid Artikel --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 lg:gap-x-10 gap-y-12 lg:gap-y-16">

                    @foreach ($articles as $article)
                        <article class="group flex min-w-0 flex-col">

                            {{-- Gambar Artikel --}}
                            @if ($article->coverMedia)
                                <a href="{{ route('articles.show', $article->slug) }}"
                                    class="block mb-5 overflow-hidden bg-[#EAE5DA] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--archive-green)]"
                                    aria-label="Baca artikel {{ $article->title }}">

                                    <div class="aspect-[4/3] overflow-hidden">
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk($article->coverMedia->disk)->url($article->coverMedia->path) }}"
                                            alt="{{ $article->coverMedia->alt_text ?: $article->title }}"
                                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.04]"
                                            loading="lazy"
                                        >
                                    </div>
                                </a>
                            @else
                                <a href="{{ route('articles.show', $article->slug) }}"
                                    class="flex aspect-[4/3] mb-5 items-center justify-center bg-[var(--archive-cream)] border border-[var(--border)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--archive-green)]"
                                    aria-label="Baca artikel {{ $article->title }}">
                                    <span class="font-display text-5xl text-[var(--archive-green)]">
                                        JB
                                    </span>
                                </a>
                            @endif

                            {{-- Metadata --}}
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-[11px] mb-3">

                                @if ($article->category)
                                    <span class="font-semibold uppercase tracking-[0.1em] text-[var(--archive-green)]">
                                        {{ $article->category->name }}
                                    </span>
                                @endif

                                @if ($article->category && $article->published_at)
                                    <span aria-hidden="true" class="text-[#A39D91]">/</span>
                                @endif

                                @if ($article->published_at)
                                    <time datetime="{{ $article->published_at->toDateString() }}"
                                        class="font-medium text-[#555B55]">
                                        {{ $article->published_at->translatedFormat('d F Y') }}
                                    </time>
                                @endif

                            </div>

                            {{-- Judul --}}
                            <h3 class="font-display text-2xl leading-snug text-[var(--ink-black)]">
                                <a href="{{ route('articles.show', $article->slug) }}"
                                    class="decoration-1 underline-offset-4 hover:text-[var(--archive-green)] hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--archive-green)] transition-colors duration-200">
                                    {{ $article->title }}
                                </a>
                            </h3>

                            {{-- Ringkasan --}}
                            @if ($article->excerpt)
                                <p class="mt-3 text-sm leading-7 text-[#4F574F]">
                                    {{ $article->excerpt }}
                                </p>
                            @endif

                            {{-- Lokasi --}}
                            @if ($article->location)
                                <p class="mt-4 text-xs font-medium text-[#555B55]">
                                    {{ $article->location }}
                                </p>
                            @endif

                            {{-- Tautan Artikel --}}
                            <div class="mt-auto pt-6">
                                <div class="border-t border-[var(--border)] pt-4">
                                    <a href="{{ route('articles.show', $article->slug) }}"
                                        class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.13em] text-[var(--archive-green)] hover:text-[var(--terracotta)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--archive-green)] transition-colors duration-200">
                                        Baca Artikel
                                        <span aria-hidden="true" class="transition-transform duration-200 group-hover:translate-x-1">→</span>
                                    </a>
                                </div>
                            </div>

                        </article>
                    @endforeach

                </div>

                {{-- Pagination --}}
                @if ($articles->hasPages())
                    <div class="mt-16 lg:mt-20 pt-8 border-t border-[var(--border)]">
                        {{ $articles->links() }}
                    </div>
                @endif

            @else

                {{-- Kondisi Kosong --}}
                <div class="py-20 lg:py-28 border-t border-[var(--border)]">

                    <p class="text-[11px] font-semibold uppercase tracking-[0.19em] text-[var(--archive-green)] mb-6">
                        {{ $search !== '' ? 'Hasil Pencarian' : 'Dokumentasi Tulisan' }}
                    </p>

                    <h2 class="font-display text-3xl md:text-4xl text-[var(--ink-black)]">
                        {{ $search !== '' ? 'Artikel Tidak Ditemukan' : 'Belum Ada Artikel' }}
                    </h2>

                    <p class="mt-5 text-sm leading-7 text-[#4F574F] max-w-md">
                        @if ($search !== '')
                            Tidak ada artikel yang cocok dengan kata kunci "{{ $search }}".
                            Coba gunakan kata kunci lainnya.
                        @else
                            Artikel sejarah dan budaya akan ditampilkan
                            setelah dipublikasikan melalui pengelolaan admin.
                        @endif
                    </p>

                    @if ($search !== '')
                        <a href="{{ route('articles.index') }}"
                            class="inline-block mt-7 text-xs font-semibold uppercase tracking-[0.13em] text-[var(--archive-green)] hover:text-[var(--terracotta)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--archive-green)]">
                            Lihat Semua Artikel →
                        </a>
                    @endif

                </div>

            @endif

        </div>
    </section>

@endsection
