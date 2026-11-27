@extends('layouts.admin')

@section('title', 'Manajemen Kategori')
@section('page-heading', 'Manajemen Kategori')

@section('content')
<div class="space-y-5 sm:space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#A64B35]">
                Pengelolaan Konten
            </p>

            <h2 class="mt-1 font-display text-2xl font-semibold text-[#263D35] sm:text-3xl">
                Kategori Sejarah
            </h2>

            <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#59645D]">
                Kelola kategori dokumentasi sejarah Jagong Budaya.
            </p>
        </div>

        <a
            href="{{ route('admin.categories.create') }}"
            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-[#263D35] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#45634F] sm:w-auto"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Kategori
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-[#A64B35]/30 bg-[#A64B35]/10 p-4 text-sm text-[#A64B35]" role="alert">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="flex items-center justify-between rounded-lg border border-[#E8E1D3] bg-white px-4 py-3">
        <div>
            <p class="text-xs text-[#59645D]">Total kategori</p>
            <p class="mt-0.5 text-lg font-semibold tabular-nums text-[#263D35]">
                {{ $categories->total() }}
            </p>
        </div>

        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#F6F1E7] text-[#45634F]">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="4" y="5" width="16" height="14" rx="2"/>
                <path d="M8 9h8M8 13h5"/>
            </svg>
        </div>
    </div>

    {{-- Tampilan mobile dan tablet --}}
    <div class="space-y-3 xl:hidden">
        @forelse ($categories as $category)
            <article class="overflow-hidden rounded-xl border border-[#E8E1D3] bg-white shadow-sm">

                <div class="p-4 sm:p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="break-words font-display text-lg font-semibold leading-snug text-[#263D35]">
                                {{ $category->name }}
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed text-[#59645D]">
                                {{ $category->description ?: 'Tidak ada deskripsi kategori.' }}
                            </p>
                        </div>

                        @if ($category->is_active)
                            <span class="shrink-0 rounded-full bg-[#45634F]/10 px-3 py-1 text-[11px] font-semibold text-[#45634F]">
                                Aktif
                            </span>
                        @else
                            <span class="shrink-0 rounded-full bg-[#59645D]/10 px-3 py-1 text-[11px] font-semibold text-[#59645D]">
                                Nonaktif
                            </span>
                        @endif
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-[#F6F1E7]/70 p-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#59645D]">
                                Slug
                            </p>
                            <p class="mt-1 break-all text-sm text-[#263D35]">
                                {{ $category->slug }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#59645D]">
                                Urutan
                            </p>
                            <p class="mt-1 text-sm font-semibold tabular-nums text-[#263D35]">
                                {{ $category->sort_order }}
                            </p>
                        </div>

                        <div class="col-span-2 border-t border-[#E8E1D3] pt-3">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#59645D]">
                                Artikel terkait
                            </p>
                            <p class="mt-1 text-sm font-semibold tabular-nums text-[#263D35]">
                                {{ $category->articles_count }} artikel
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-[#E8E1D3] bg-[#F6F1E7]/40 p-3">
                    <a
                        href="{{ route('admin.categories.edit', $category) }}"
                        class="inline-flex min-h-9 items-center justify-center rounded-lg border border-[#45634F]/30 bg-white px-4 text-sm font-semibold text-[#45634F] transition hover:bg-[#45634F] hover:text-white"
                    >
                        Edit
                    </a>

                    <form
                        method="POST"
                        action="{{ route('admin.categories.destroy', $category) }}"
                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="inline-flex min-h-9 items-center justify-center rounded-lg border border-[#A64B35]/30 bg-white px-4 text-sm font-semibold text-[#A64B35] transition hover:bg-[#A64B35] hover:text-white"
                        >
                            Hapus
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-[#D8CEBB] bg-white px-5 py-12 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#F6F1E7] text-[#45634F]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="4" y="5" width="16" height="14" rx="2"/>
                        <path d="M8 9h8M8 13h5"/>
                    </svg>
                </div>

                <p class="mt-4 font-display text-lg font-semibold text-[#263D35]">
                    Belum ada kategori
                </p>

                <p class="mt-1 text-sm text-[#59645D]">
                    Tambahkan kategori pertama untuk dokumentasi sejarah.
                </p>
            </div>
        @endforelse
    </div>

    {{-- Tampilan desktop --}}
    <div class="hidden overflow-hidden rounded-xl border border-[#E8E1D3] bg-white shadow-sm xl:block">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F6F1E7] text-[#263D35]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Kategori</th>
                        <th class="px-5 py-4 font-semibold">Slug</th>
                        <th class="px-5 py-4 text-center font-semibold">Urutan</th>
                        <th class="px-5 py-4 text-center font-semibold">Artikel</th>
                        <th class="px-5 py-4 text-center font-semibold">Status</th>
                        <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E8E1D3]">
                    @forelse ($categories as $category)
                        <tr class="transition hover:bg-[#F6F1E7]/50">
                            <td class="max-w-sm px-5 py-4">
                                <p class="font-semibold text-[#202521]">
                                    {{ $category->name }}
                                </p>
                                <p class="mt-1 text-xs leading-relaxed text-[#59645D]">
                                    {{ $category->description ?: 'Tidak ada deskripsi' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-[#59645D]">
                                {{ $category->slug }}
                            </td>

                            <td class="px-5 py-4 text-center tabular-nums">
                                {{ $category->sort_order }}
                            </td>

                            <td class="px-5 py-4 text-center tabular-nums">
                                {{ $category->articles_count }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if ($category->is_active)
                                    <span class="rounded-full bg-[#45634F]/10 px-3 py-1 text-xs font-semibold text-[#45634F]">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-[#59645D]/10 px-3 py-1 text-xs font-semibold text-[#59645D]">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-3">
                                    <a
                                        href="{{ route('admin.categories.edit', $category) }}"
                                        class="font-medium text-[#45634F] hover:underline"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="font-medium text-[#A64B35] hover:underline"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-semibold text-[#263D35]">
                                    Belum ada kategori
                                </p>
                                <p class="mt-1 text-sm text-[#59645D]">
                                    Tambahkan kategori pertama untuk dokumentasi sejarah.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($categories->hasPages())
        <div class="rounded-lg border border-[#E8E1D3] bg-white px-4 py-3 sm:px-5">
            {{ $categories->links() }}
        </div>
    @endif

</div>
@endsection