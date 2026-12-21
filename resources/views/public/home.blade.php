@extends('public.layouts.app')

@section('title', 'Beranda')

@section('meta_description', 'Jelajahi dokumentasi sejarah, tokoh, peristiwa, dan arsip budaya Kecamatan Taman, Kabupaten Sidoarjo.')

@php
    $heroArticle = $articles->first(fn ($article) => $article->coverMedia !== null);
    $heroArchive = $archives->first(fn ($archive) => $archive->media->isNotEmpty());

    $heroMedia = $heroArticle?->coverMedia ?? $heroArchive?->media->first();

    $heroImageUrl = $heroMedia
        ? \Illuminate\Support\Facades\Storage::disk($heroMedia->disk)->url($heroMedia->path)
        : null;

    $heroImageAlt = $heroMedia?->alt_text
        ?: ($heroArticle?->title ?? $heroArchive?->title ?? 'Dokumentasi Jagong Budaya');
@endphp

@section('content')

    {{-- Hero --}}
    <section class="bg-[var(--archive-cream)]">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-20 lg:py-28">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-center">

                <div class="lg:col-span-7">
                    <p class="text-xs tracking-[0.25em] uppercase text-[var(--archive-green)] mb-8">
                        Sejarah dan Budaya Lokal
                    </p>

                    <h1 class="font-display text-5xl md:text-6xl lg:text-7xl leading-[1.08] tracking-tight text-[var(--ink-black)]">
                        Menelusuri jejak sejarah, merawat ingatan.
                    </h1>

                    <p class="mt-8 max-w-xl text-base leading-8 text-[var(--muted)]">
                        Jagong Budaya merupakan ruang dokumentasi sejarah dan budaya
                        Kecamatan Taman, Kabupaten Sidoarjo. Mengumpulkan cerita,
                        peristiwa, dan peninggalan lokal agar tetap dapat dikenali
                        dan dipelajari.
                    </p>

                    <div class="mt-10 flex items-center gap-4">
                        <a href="#artikel"
                            class="inline-flex items-center gap-3 bg-[var(--heritage-forest)] text-white px-6 py-3 text-sm hover:bg-[var(--archive-green)] transition-colors">
                            Jelajahi dokumentasi
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    @if ($heroImageUrl)
                        <figure>
                            <div class="aspect-[4/5] overflow-hidden bg-[#E8E1D3]">
                                <img
                                    src="{{ $heroImageUrl }}"
                                    alt="{{ $heroImageAlt }}"
                                    class="w-full h-full object-cover"
                                >
                            </div>

                            <figcaption class="flex justify-between gap-4 mt-3 text-xs text-[var(--muted)]">
                                <span>Dokumentasi Jagong Budaya</span>
                                <span>01 / Dokumentasi</span>
                            </figcaption>
                        </figure>
                    @else
                        <div class="aspect-[4/5] border border-[var(--border)] bg-[#EFE9DC] flex flex-col justify-between p-8">
                            <span class="text-xs tracking-[0.2em] uppercase text-[var(--archive-green)]">
                                Ruang Dokumentasi
                            </span>

                            <div>
                                <span class="block font-display text-6xl text-[var(--archive-green)]">
                                    JB
                                </span>
                                <p class="mt-4 text-sm leading-7 text-[var(--muted)]">
                                    Dokumentasi visual akan ditampilkan di sini
                                    setelah tersedia gambar cover yang dipublikasikan.
                                </p>
                            </div>

                            <span class="text-xs text-[var(--muted)]">
                                Kecamatan Taman · Sidoarjo
                            </span>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>

    {{-- Kategori --}}
    <section class="bg-white border-b border-[var(--border)]">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-10">
            <div class="flex flex-col md:flex-row md:items-center gap-6 md:gap-12">
                <div class="md:w-1/4">
                    <p class="text-xs tracking-[0.2em] uppercase text-[var(--archive-green)]">
                        Jelajahi berdasarkan
                    </p>
                    <h2 class="font-display text-2xl mt-2">
                        Kategori
                    </h2>
                </div>

                <div class="flex-1 flex flex-wrap gap-3">
                    @forelse ($categories as $category)
                        <a href="#artikel"
                            class="border border-[var(--border)] px-5 py-3 text-sm text-[var(--ink-black)] hover:bg-[var(--heritage-forest)] hover:text-white hover:border-[var(--heritage-forest)] transition-colors">
                            {{ $category->name }}
                        </a>
                    @empty
                        <p class="text-sm text-[var(--muted)]">
                            Belum ada kategori dokumentasi.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Artikel --}}
    <section id="artikel" class="bg-white py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-12">
                <div>
                    <p class="text-xs tracking-[0.2em] uppercase text-[var(--archive-green)] mb-3">
                        Dokumentasi Tulisan
                    </p>
                    <h2 class="font-display text-4xl md:text-5xl">
                        Artikel Sejarah
                    </h2>
                </div>

                <p class="max-w-sm text-sm leading-7 text-[var(--muted)]">
                    Catatan mengenai sejarah, peristiwa, tempat, dan kehidupan
                    masyarakat di Kecamatan Taman.
                </p>
            </div>

            @if ($articles->isNotEmpty())
                <div class="grid md:grid-cols-2 gap-x-10 gap-y-12">
                    @foreach ($articles as $article)
                        <article class="group">
                            @if ($article->coverMedia)
                                <div class="aspect-[16/9] overflow-hidden bg-[#E8E1D3] mb-5">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk($article->coverMedia->disk)->url($article->coverMedia->path) }}"
                                        alt="{{ $article->coverMedia->alt_text ?: $article->title }}"
                                        class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500"
                                    >
                                </div>
                            @endif

                            <div class="flex items-center gap-3 text-xs text-[var(--muted)] mb-3">
                                @if ($article->category)
                                    <span class="uppercase tracking-wider text-[var(--archive-green)]">
                                        {{ $article->category->name }}
                                    </span>
                                @endif

                                @if ($article->published_at)
                                    <span>·</span>
                                    <time datetime="{{ $article->published_at->toDateString() }}">
                                        {{ $article->published_at->format('d.m.Y') }}
                                    </time>
                                @endif
                            </div>

                            <h3 class="font-display text-2xl md:text-3xl leading-snug text-[var(--ink-black)]">
                                {{ $article->title }}
                            </h3>

                            @if ($article->excerpt)
                                <p class="mt-3 text-sm leading-7 text-[var(--muted)]">
                                    {{ $article->excerpt }}
                                </p>
                            @endif

                            @if ($article->location)
                                <p class="mt-4 text-xs text-[var(--muted)]">
                                    {{ $article->location }}
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="border-t border-[var(--border)] py-10">
                    <p class="text-[var(--muted)]">
                        Belum ada artikel yang dipublikasikan.
                    </p>
                </div>
            @endif

        </div>
    </section>

    {{-- Arsip --}}
    <section id="arsip" class="bg-[var(--archive-cream)] py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="max-w-2xl mb-12">
                <p class="text-xs tracking-[0.2em] uppercase text-[var(--archive-green)] mb-3">
                    Koleksi Dokumentasi
                </p>

                <h2 class="font-display text-4xl md:text-5xl">
                    Arsip Sejarah
                </h2>

                <p class="mt-5 text-sm leading-7 text-[var(--muted)]">
                    Kumpulan dokumentasi visual dan dokumen yang merekam
                    jejak sejarah serta perkembangan wilayah Kecamatan Taman.
                </p>
            </div>

            @if ($archives->isNotEmpty())
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-10">
                    @foreach ($archives as $archive)
                        @php
                            $archiveCover = $archive->media->first();
                        @endphp

                        <article class="group">

                            <a href="{{ route('archives.show', $archive->slug) }}"
                                class="block">

                                @if ($archiveCover)
                                    <div class="aspect-[4/5] overflow-hidden bg-[#E8E1D3] mb-4">
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk($archiveCover->disk)->url($archiveCover->path) }}"
                                            alt="{{ $archiveCover->alt_text ?: $archive->title }}"
                                            class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500"
                                            loading="lazy"
                                        >
                                    </div>
                                @else
                                    <div class="aspect-[4/5] bg-[#EAE3D6] border border-[var(--border)] flex items-center justify-center mb-4">
                                        <span class="font-display text-3xl text-[var(--archive-green)]">
                                            {{ strtoupper(substr($archive->archive_type, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif

                                <p class="text-xs uppercase tracking-wider text-[var(--archive-green)] mb-2">
                                    {{ $archive->archive_type }}
                                </p>

                                <h3 class="font-display text-xl leading-snug group-hover:text-[var(--archive-green)] transition-colors">
                                    {{ $archive->title }}
                                </h3>

                                @if ($archive->archive_date)
                                    <p class="mt-2 text-xs text-[var(--muted)]">
                                        {{ $archive->archive_date->format('Y') }}
                                    </p>
                                @endif

                            </a>

                            @if ($archive->description)
                                <p class="mt-3 text-sm leading-6 text-[var(--muted)]">
                                    {{ \Illuminate\Support\Str::limit($archive->description, 110) }}
                                </p>
                            @endif

                        </article>
                    @endforeach
                </div>

                <div class="mt-12">
                    <a href="{{ route('archives.index') }}"
                        class="inline-flex items-center gap-3 text-xs uppercase tracking-[0.15em] text-[var(--archive-green)] hover:text-[var(--terracotta)] transition-colors">
                        Lihat seluruh koleksi arsip
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            @else
                <div class="border-t border-[var(--border)] py-10">
                    <p class="text-[var(--muted)]">
                        Belum ada arsip yang dipublikasikan.
                    </p>
                </div>
            @endif

        </div>
    </section>

@endsection