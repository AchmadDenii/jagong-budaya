@extends('public.layouts.app')

@section('title', $archive->title)

@section('meta_description', $archive->description ?: $archive->title)

@section('content')

    @php
        $archiveTypes = [
            'photo' => 'Foto',
            'document' => 'Dokumen',
            'map' => 'Peta',
            'newspaper' => 'Koran',
            'letter' => 'Surat',
            'other' => 'Lainnya',
        ];

        $datePrecisions = [
            'exact' => 'Tanggal pasti',
            'year' => 'Tahun',
            'estimated' => 'Perkiraan',
            'unknown' => 'Tidak diketahui',
        ];

        $archiveTypeLabel = $archiveTypes[$archive->archive_type]
            ?? ucfirst($archive->archive_type);

        $datePrecisionLabel = $datePrecisions[$archive->date_precision]
            ?? ucfirst($archive->date_precision);

        $archiveDateLabel = match ($archive->date_precision) {
            'exact' => $archive->archive_date?->format('d.m.Y'),
            'year' => $archive->archive_date?->format('Y'),
            'estimated' => $archive->archive_date
                ? 'Perkiraan ' . $archive->archive_date->format('d.m.Y')
                : 'Perkiraan',
            'unknown' => 'Tidak diketahui',
            default => $archive->archive_date?->format('d.m.Y'),
        };

        $coverMedia = $archive->media->first(
            fn ($media) => $media->pivot->role === 'cover'
        );

        $fileMedia = $archive->media->filter(
            fn ($media) => $media->pivot->role === 'file'
        );
    @endphp

    <article>

        {{-- Header Arsip --}}
        <section class="bg-[var(--archive-cream)]">
            <div class="max-w-5xl mx-auto px-6 lg:px-10 pt-16 pb-16 lg:pt-24 lg:pb-20">

                <a href="{{ route('archives.index') }}"
                    class="inline-flex items-center gap-3 text-xs uppercase tracking-[0.15em] text-[var(--archive-green)] hover:text-[var(--terracotta)] transition-colors">
                    <span aria-hidden="true">←</span>
                    Kembali ke Arsip
                </a>

                <div class="mt-14 max-w-4xl">

                    <div class="flex flex-wrap items-center gap-3 text-xs text-[var(--muted)] mb-7">
                        <span class="uppercase tracking-[0.15em] text-[var(--archive-green)]">
                            {{ $archiveTypeLabel }}
                        </span>

                        @if ($archiveDateLabel)
                            <span>/</span>
                            <span>{{ $archiveDateLabel }}</span>
                        @endif
                    </div>

                    <h1 class="font-display text-4xl md:text-5xl lg:text-6xl leading-[1.12] text-[var(--ink-black)]">
                        {{ $archive->title }}
                    </h1>

                </div>
            </div>
        </section>

        {{-- Sampul Arsip --}}
        @if ($coverMedia)
            <section class="bg-white">
                <div class="max-w-6xl mx-auto px-6 lg:px-10 pt-12">
                    <figure>
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk($coverMedia->disk)->url($coverMedia->path) }}"
                            alt="{{ $coverMedia->alt_text ?: $archive->title }}"
                            class="w-full max-h-[680px] object-contain bg-[#EAE5DA]"
                        >

                        @if ($coverMedia->pivot->caption)
                            <figcaption class="mt-4 text-xs text-[var(--muted)]">
                                {{ $coverMedia->pivot->caption }}
                            </figcaption>
                        @endif
                    </figure>
                </div>
            </section>
        @endif

        {{-- Informasi Arsip --}}
        <section class="bg-white">
            <div class="max-w-5xl mx-auto px-6 lg:px-10 py-16 lg:py-20">

                <div class="grid md:grid-cols-3 gap-10">

                    <div class="md:col-span-2">
                        <p class="text-xs uppercase tracking-[0.2em] text-[var(--archive-green)] mb-5">
                            Informasi Dokumentasi
                        </p>

                        <h2 class="font-display text-3xl">
                            Tentang Arsip
                        </h2>

                        @if ($archive->description)
                            <p class="mt-6 text-base leading-8 text-[var(--muted)] whitespace-pre-line">
                                {{ $archive->description }}
                            </p>
                        @else
                            <p class="mt-6 text-sm leading-7 text-[var(--muted)]">
                                Tidak ada deskripsi tambahan untuk arsip ini.
                            </p>
                        @endif
                    </div>

                    <aside class="border-t md:border-t-0 md:border-l border-[var(--border)] pt-7 md:pt-0 md:pl-8">

                        <p class="text-xs uppercase tracking-[0.2em] text-[var(--archive-green)] mb-6">
                            Metadata Arsip
                        </p>

                        <dl class="space-y-6 text-sm">

                            <div>
                                <dt class="text-xs text-[var(--muted)] mb-1">
                                    Jenis Arsip
                                </dt>
                                <dd class="text-[var(--ink-black)]">
                                    {{ $archiveTypeLabel }}
                                </dd>
                            </div>

                            @if ($archiveDateLabel)
                                <div>
                                    <dt class="text-xs text-[var(--muted)] mb-1">
                                        Tanggal Arsip
                                    </dt>
                                    <dd class="text-[var(--ink-black)]">
                                        {{ $archiveDateLabel }}
                                    </dd>
                                </div>
                            @endif

                            <div>
                                <dt class="text-xs text-[var(--muted)] mb-1">
                                    Ketepatan Tanggal
                                </dt>
                                <dd class="text-[var(--ink-black)]">
                                    {{ $datePrecisionLabel }}
                                </dd>
                            </div>

                            @if ($archive->date_note)
                                <div>
                                    <dt class="text-xs text-[var(--muted)] mb-1">
                                        Catatan Tanggal
                                    </dt>
                                    <dd class="text-[var(--ink-black)]">
                                        {{ $archive->date_note }}
                                    </dd>
                                </div>
                            @endif

                            @if ($archive->creator)
                                <div>
                                    <dt class="text-xs text-[var(--muted)] mb-1">
                                        Pencipta
                                    </dt>
                                    <dd class="text-[var(--ink-black)]">
                                        {{ $archive->creator }}
                                    </dd>
                                </div>
                            @endif

                            @if ($archive->source)
                                <div>
                                    <dt class="text-xs text-[var(--muted)] mb-1">
                                        Sumber
                                    </dt>
                                    <dd class="text-[var(--ink-black)]">
                                        {{ $archive->source }}
                                    </dd>
                                </div>
                            @endif

                            @if ($archive->rights_statement)
                                <div>
                                    <dt class="text-xs text-[var(--muted)] mb-1">
                                        Keterangan Hak Penggunaan
                                    </dt>
                                    <dd class="text-[var(--ink-black)] leading-6">
                                        {{ $archive->rights_statement }}
                                    </dd>
                                </div>
                            @endif

                        </dl>
                    </aside>

                </div>

            </div>
        </section>

        {{-- File Dokumentasi --}}
        @if ($fileMedia->isNotEmpty())
            <section class="bg-[var(--archive-cream)]">
                <div class="max-w-7xl mx-auto px-6 lg:px-10 py-16 lg:py-20">

                    <div class="mb-10">
                        <p class="text-xs uppercase tracking-[0.2em] text-[var(--archive-green)] mb-3">
                            Koleksi Pendukung
                        </p>

                        <h2 class="font-display text-3xl md:text-4xl">
                            Dokumentasi Arsip
                        </h2>
                    </div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

                        @foreach ($fileMedia as $media)
                            <article class="min-w-0">

                                @if (str_starts_with($media->mime_type, 'image/'))
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk($media->disk)->url($media->path) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="block aspect-[4/3] overflow-hidden bg-[#EAE5DA]">

                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk($media->disk)->url($media->path) }}"
                                            alt="{{ $media->alt_text ?: $archive->title }}"
                                            class="w-full h-full object-cover hover:scale-[1.03] transition-transform duration-500"
                                            loading="lazy"
                                        >
                                    </a>

                                @elseif ($media->mime_type === 'application/pdf')
                                    <div class="aspect-[4/3] bg-white border border-[var(--border)] flex flex-col items-center justify-center p-6">
                                        <span class="font-display text-5xl text-[var(--terracotta)]">
                                            PDF
                                        </span>

                                        <p class="mt-4 text-sm text-center text-[var(--muted)]">
                                            Dokumen PDF
                                        </p>

                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk($media->disk)->url($media->path) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="mt-5 text-xs uppercase tracking-[0.15em] text-[var(--archive-green)] hover:text-[var(--terracotta)]">
                                            Buka dokumen →
                                        </a>
                                    </div>

                                @else
                                    <div class="aspect-[4/3] bg-white border border-[var(--border)] flex flex-col items-center justify-center p-6">
                                        <p class="text-sm text-[var(--muted)]">
                                            File dokumentasi
                                        </p>

                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk($media->disk)->url($media->path) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="mt-5 text-xs uppercase tracking-[0.15em] text-[var(--archive-green)]">
                                            Buka file →
                                        </a>
                                    </div>
                                @endif

                                @if ($media->pivot->caption)
                                    <p class="mt-4 text-sm leading-6 text-[var(--muted)]">
                                        {{ $media->pivot->caption }}
                                    </p>
                                @endif

                            </article>
                        @endforeach

                    </div>

                </div>
            </section>
        @endif

        {{-- Artikel Terkait --}}
        @if ($archive->articles->isNotEmpty())
            <section class="bg-white">
                <div class="max-w-7xl mx-auto px-6 lg:px-10 py-16 lg:py-20">

                    <div class="mb-10">
                        <p class="text-xs uppercase tracking-[0.2em] text-[var(--archive-green)] mb-3">
                            Dokumentasi Tulisan
                        </p>

                        <h2 class="font-display text-3xl md:text-4xl">
                            Artikel Terkait
                        </h2>
                    </div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

                        @foreach ($archive->articles as $article)
                            <article class="border-t border-[var(--border)] pt-5">

                                @if ($article->category)
                                    <p class="text-xs uppercase tracking-[0.15em] text-[var(--archive-green)] mb-3">
                                        {{ $article->category->name }}
                                    </p>
                                @endif

                                <a href="{{ route('articles.show', $article->slug) }}"
                                    class="font-display text-2xl leading-snug hover:text-[var(--archive-green)] transition-colors">
                                    {{ $article->title }}
                                </a>

                                @if ($article->excerpt)
                                    <p class="mt-3 text-sm leading-7 text-[var(--muted)]">
                                        {{ $article->excerpt }}
                                    </p>
                                @endif

                                <a href="{{ route('articles.show', $article->slug) }}"
                                    class="inline-block mt-5 text-xs uppercase tracking-[0.15em] text-[var(--archive-green)] hover:text-[var(--terracotta)]">
                                    Baca artikel →
                                </a>

                            </article>
                        @endforeach

                    </div>

                </div>
            </section>
        @endif

        {{-- Penutup --}}
        <section class="bg-[var(--archive-cream)]">
            <div class="max-w-5xl mx-auto px-6 lg:px-10 py-12">
                <a href="{{ route('archives.index') }}"
                    class="inline-flex items-center gap-3 text-xs uppercase tracking-[0.15em] text-[var(--archive-green)] hover:text-[var(--terracotta)]">
                    <span aria-hidden="true">←</span>
                    Kembali ke Koleksi Arsip
                </a>
            </div>
        </section>

    </article>

@endsection
