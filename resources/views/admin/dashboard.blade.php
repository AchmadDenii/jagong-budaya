@extends('layouts.admin')

@section('title', 'Dashboard Administrator')
@section('page-heading', 'Dashboard Administrator')

@section('content')
    <section class="mb-8">
        <p class="text-sm text-[#59645D]">
            Selamat datang kembali, {{ auth()->user()->name }}.
        </p>

        <h2 class="mt-2 font-display text-2xl font-semibold text-[#263D35] sm:text-3xl">
            Ringkasan Pengelolaan Konten
        </h2>

        <p class="mt-2 max-w-2xl text-sm text-[#59645D]">
            Pantau artikel, arsip, kategori, dan koleksi media sejarah yang dikelola melalui Jagong Budaya.
        </p>
    </section>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <article class="rounded-xl border border-[#E8E1D3] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[#59645D]">Total Artikel</p>
                    <p class="mt-3 text-3xl font-semibold tabular-nums text-[#263D35]">
                        {{ number_format($stats['articles'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-lg bg-[#45634F]/10 p-3 text-[#45634F]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 3h14v18H5z"/>
                        <path d="M8 7h8M8 11h8M8 15h5"/>
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-[#59645D]">Seluruh artikel yang tersimpan</p>
        </article>

        <article class="rounded-xl border border-[#E8E1D3] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[#59645D]">Artikel Terbit</p>
                    <p class="mt-3 text-3xl font-semibold tabular-nums text-[#45634F]">
                        {{ number_format($stats['published_articles'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-lg bg-[#45634F]/10 p-3 text-[#45634F]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m5 12 4 4L19 6"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-[#59645D]">Artikel berstatus published</p>
        </article>

        <article class="rounded-xl border border-[#E8E1D3] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[#59645D]">Artikel Draft</p>
                    <p class="mt-3 text-3xl font-semibold tabular-nums text-[#A64B35]">
                        {{ number_format($stats['draft_articles'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-lg bg-[#A64B35]/10 p-3 text-[#A64B35]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <path d="M14 2v6h6M8 13h8M8 17h6"/>
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-[#59645D]">Artikel yang belum diterbitkan</p>
        </article>

        <article class="rounded-xl border border-[#E8E1D3] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[#59645D]">Arsip Sejarah</p>
                    <p class="mt-3 text-3xl font-semibold tabular-nums text-[#263D35]">
                        {{ number_format($stats['archives'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-lg bg-[#C58B3C]/15 p-3 text-[#C58B3C]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M3 9h18M8 15h8"/>
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-[#59645D]">Seluruh koleksi arsip</p>
        </article>

        <article class="rounded-xl border border-[#E8E1D3] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[#59645D]">Kategori Aktif</p>
                    <p class="mt-3 text-3xl font-semibold tabular-nums text-[#263D35]">
                        {{ number_format($stats['categories'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-lg bg-[#45634F]/10 p-3 text-[#45634F]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 4h7v7H4zM15 4h5v5h-5zM15 13h5v7h-5zM4 15h7v5H4z"/>
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-[#59645D]">Kategori yang diaktifkan</p>
        </article>

        <article class="rounded-xl border border-[#E8E1D3] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[#59645D]">Total Media</p>
                    <p class="mt-3 text-3xl font-semibold tabular-nums text-[#263D35]">
                        {{ number_format($stats['media'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-lg bg-[#C58B3C]/15 p-3 text-[#C58B3C]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="m21 15-5-5L5 21"/>
                    </svg>
                </div>
            </div>
            <p class="mt-4 text-xs text-[#59645D]">File media yang tersimpan</p>
        </article>
    </section>

    <section class="mt-8 overflow-hidden rounded-xl border border-[#E8E1D3] bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E8E1D3] px-5 py-5 sm:px-6">
            <div>
                <h3 class="font-display text-xl font-semibold text-[#263D35]">
                    Artikel Terbaru
                </h3>
                <p class="mt-1 text-sm text-[#59645D]">
                    Lima artikel terakhir yang ditambahkan.
                </p>
            </div>

            <span class="rounded-full bg-[#F6F1E7] px-3 py-1 text-xs font-medium text-[#59645D]">
                {{ $recentArticles->count() }} artikel
            </span>
        </div>

        @if ($recentArticles->isEmpty())
            <div class="px-5 py-14 text-center sm:px-6">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#F6F1E7] text-[#45634F]">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M5 3h14v18H5z"/>
                        <path d="M8 7h8M8 11h8M8 15h5"/>
                    </svg>
                </div>

                <h4 class="mt-4 font-semibold text-[#263D35]">
                    Belum ada artikel
                </h4>

                <p class="mt-1 text-sm text-[#59645D]">
                    Artikel yang ditambahkan nantinya akan muncul di bagian ini.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-[#F6F1E7] text-xs uppercase tracking-wider text-[#59645D]">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Judul Artikel</th>
                            <th class="px-6 py-4 font-semibold">Kategori</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Tanggal Dibuat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8E1D3]">
                        @foreach ($recentArticles as $article)
                            <tr class="transition hover:bg-[#F6F1E7]/60">
                                <td class="px-6 py-4">
                                    <p class="max-w-xs truncate font-medium text-[#263D35]">
                                        {{ $article->title }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-[#59645D]">
                                    {{ $article->category->name ?? 'Tanpa kategori' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($article->status === 'published')
                                        <span class="inline-flex rounded-full bg-[#45634F]/10 px-3 py-1 text-xs font-medium text-[#45634F]">
                                            Terbit
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-[#C58B3C]/15 px-3 py-1 text-xs font-medium text-[#8A5B16]">
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-[#59645D]">
                                    {{ $article->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
