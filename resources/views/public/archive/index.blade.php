@extends('public.layouts.app')

@section('title', 'Arsip Sejarah')

@section('meta_description', 'Jelajahi koleksi arsip foto, dokumen, peta, surat, dan dokumentasi sejarah Kecamatan Taman, Kabupaten Sidoarjo.')

@section('content')

    {{-- Hero Arsip --}}
    <section class="bg-[var(--archive-cream)]">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 pt-20 pb-16 lg:pt-28 lg:pb-24">

            <p class="text-[11px] uppercase tracking-[0.28em] text-[var(--archive-green)] mb-7">
                Jagong Budaya / Koleksi Dokumentasi
            </p>

            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)] gap-8 lg:gap-16 items-end">

                <div class="min-w-0">
                    <h1 class="font-display text-5xl md:text-6xl lg:text-7xl leading-[1.08] tracking-tight text-[var(--ink-black)]">
                        Menyimpan jejak,<br>
                        merawat ingatan.
                    </h1>
                </div>

                <div class="min-w-0 lg:pb-2">
                    <p class="text-sm leading-8 text-[var(--muted)]">
                        Kumpulan arsip dan dokumentasi sejarah yang merekam
                        perjalanan, peristiwa, serta kehidupan masyarakat
                        Kecamatan Taman, Kabupaten Sidoarjo.
                    </p>
                </div>

            </div>

            <div class="mt-14 border-t border-[#D8D0C1] pt-5 flex flex-wrap justify-between gap-3">
                <span class="text-xs uppercase tracking-[0.16em] text-[var(--muted)]">
                    Koleksi Arsip Sejarah
                </span>

                <span class="text-xs text-[var(--muted)]">
                    {{ $archives->total() }} arsip terdokumentasi
                </span>
            </div>

        </div>
    </section>

    {{-- Daftar Arsip --}}
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-16 lg:py-24">

            @if ($archives->isNotEmpty())

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-14">

                    @foreach ($archives as $archive)
                        @php
                            $archiveCover = $archive->media->first();

                            $archiveTypes = [
                                'photo' => 'Foto',
                                'document' => 'Dokumen',
                                'map' => 'Peta',
                                'newspaper' => 'Koran',
                                'letter' => 'Surat',
                                'other' => 'Lainnya',
                            ];

                            $archiveTypeLabel = $archiveTypes[$archive->archive_type]
                                ?? ucfirst($archive->archive_type);
                        @endphp

                        <article class="group min-w-0">

                            <a href="{{ route('archives.show', $archive->slug) }}"
                                class="block">

                                @if ($archiveCover)
                                    <div class="aspect-[4/3] overflow-hidden bg-[#EAE5DA] mb-5">
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk($archiveCover->disk)->url($archiveCover->path) }}"
                                            alt="{{ $archiveCover->alt_text ?: $archive->title }}"
                                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                            loading="lazy"
                                        >
                                    </div>
                                @else
                                    <div class="aspect-[4/3] bg-[var(--archive-cream)] border border-[var(--border)] flex items-center justify-center mb-5">
                                        <span class="font-display text-5xl text-[var(--archive-green)]">
                                            {{ strtoupper(substr($archiveTypeLabel, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif

                                <div class="flex flex-wrap items-center gap-3 text-[11px] text-[var(--muted)] mb-3">
                                    <span class="uppercase tracking-[0.15em] text-[var(--archive-green)]">
                                        {{ $archiveTypeLabel }}
                                    </span>

                                    @if ($archive->archive_date)
                                        <span>/</span>
                                        <span>{{ $archive->archive_date->format('Y') }}</span>
                                    @endif
                                </div>

                                <h2 class="font-display text-2xl leading-snug text-[var(--ink-black)] group-hover:text-[var(--archive-green)] transition-colors">
                                    {{ $archive->title }}
                                </h2>

                            </a>

                            @if ($archive->description)
                                <p class="mt-3 text-sm leading-7 text-[var(--muted)]">
                                    {{ \Illuminate\Support\Str::limit($archive->description, 150) }}
                                </p>
                            @endif

                            @if ($archive->source)
                                <p class="mt-4 text-xs text-[var(--muted)]">
                                    Sumber: {{ $archive->source }}
                                </p>
                            @endif

                            <div class="mt-5">
                                <a href="{{ route('archives.show', $archive->slug) }}"
                                    class="text-xs uppercase tracking-[0.15em] text-[var(--archive-green)] hover:text-[var(--terracotta)] transition-colors">
                                    Lihat detail →
                                </a>
                            </div>

                        </article>
                    @endforeach

                </div>

                @if ($archives->hasPages())
                    <div class="mt-20 pt-8 border-t border-[var(--border)]">
                        {{ $archives->links() }}
                    </div>
                @endif

            @else

                <div class="py-20 lg:py-32 text-center">
                    <p class="text-[11px] uppercase tracking-[0.24em] text-[var(--archive-green)] mb-6">
                        Koleksi Dokumentasi
                    </p>

                    <h2 class="font-display text-3xl md:text-4xl">
                        Belum ada arsip
                    </h2>

                    <p class="mt-5 text-sm leading-7 text-[var(--muted)] max-w-md mx-auto">
                        Arsip sejarah dan dokumentasi akan ditampilkan
                        setelah dipublikasikan melalui pengelolaan admin.
                    </p>

                </div>

            @endif

        </div>
    </section>

@endsection
