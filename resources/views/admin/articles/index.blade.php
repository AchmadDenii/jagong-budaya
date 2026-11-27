@extends('layouts.admin')

@section('title', 'Manajemen Artikel')
@section('page-heading', 'Manajemen Artikel')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm text-[#59645D]">
                Kelola dokumentasi bangunan, peristiwa, tokoh, dan sejarah lokal.
            </p>
            <p class="mt-2 text-sm font-semibold text-[#263D35]">
                {{ $articles->total() }} artikel
            </p>
        </div>

        <a href="{{ route('admin.articles.create') }}"
            class="inline-flex min-h-12 items-center justify-center rounded-lg bg-[#263D35] px-5 text-sm font-semibold text-white transition hover:bg-[#45634F]">
            + Tambah Artikel
        </a>
    </div>

    <div class="mb-6 rounded-xl border border-[#E8E1D3] bg-white p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.articles.index') }}"
            class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="sm:col-span-2">
                <label for="search" class="mb-1.5 block text-xs font-semibold text-[#59645D]">
                    Cari Artikel
                </label>
                <input id="search" name="search" type="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul atau slug..."
                    class="min-h-11 w-full rounded-lg border border-[#E8E1D3] px-3 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
            </div>

            <div>
                <label for="category" class="mb-1.5 block text-xs font-semibold text-[#59645D]">
                    Kategori
                </label>
                <select id="category" name="category"
                    class="min-h-11 w-full rounded-lg border border-[#E8E1D3] bg-white px-3 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="mb-1.5 block text-xs font-semibold text-[#59645D]">
                    Status
                </label>
                <select id="status" name="status"
                    class="min-h-11 w-full rounded-lg border border-[#E8E1D3] bg-white px-3 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
                    <option value="">Semua status</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                    <option value="published" @selected(request('status') === 'published')>Published</option>
                </select>
            </div>

            <div class="flex flex-col gap-2 sm:col-span-2 xl:col-span-4 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.articles.index') }}"
                    class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#E8E1D3] px-4 text-sm font-medium text-[#59645D] hover:bg-[#F6F1E7]">
                    Reset
                </a>
                <button type="submit"
                    class="inline-flex min-h-10 items-center justify-center rounded-lg bg-[#45634F] px-5 text-sm font-semibold text-white hover:bg-[#263D35]">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <div class="space-y-3 xl:hidden">
        @forelse ($articles as $article)
            <div class="rounded-xl border border-[#E8E1D3] bg-white p-4">
                <div class="flex gap-3">
                    @if ($article->coverMedia)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk($article->coverMedia->disk)->url($article->coverMedia->path) }}"
                            alt="Cover {{ $article->title }}"
                            class="h-20 w-20 shrink-0 rounded-lg object-cover"
                        >
                    @else
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-lg bg-[#F6F1E7] text-xs text-[#59645D]">
                            Tanpa cover
                        </div>
                    @endif

                    <div class="min-w-0 flex-1">
                        <h3 class="line-clamp-2 font-semibold text-[#263D35]">
                            {{ $article->title }}
                        </h3>
                        <p class="mt-1 truncate text-xs text-[#59645D]">
                            {{ $article->category->name }}
                        </p>
                        <p class="mt-1 text-xs text-[#59645D]">
                            {{ $article->author->name }}
                        </p>

                        <span class="mt-2 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold
                            {{ $article->status === 'published' ? 'bg-[#45634F]/10 text-[#45634F]' : 'bg-[#C58B3C]/15 text-[#8A5B18]' }}">
                            {{ $article->status === 'published' ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-[#E8E1D3] pt-3">
                    <p class="text-xs text-[#59645D]">
                        {{ $article->published_at ? $article->published_at->format('d M Y') : 'Belum diterbitkan' }}
                    </p>

                    <div class="flex items-center gap-3 text-sm font-semibold">
                        <a href="{{ route('admin.articles.edit', $article) }}"
                            class="text-[#45634F] hover:text-[#263D35]">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}"
                            onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[#A64B35] hover:text-red-800">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-xl border border-dashed border-[#E8E1D3] bg-white px-5 py-12 text-center">
                <p class="font-semibold text-[#263D35]">Belum ada artikel</p>
                <p class="mt-1 text-sm text-[#59645D]">
                    Tambahkan artikel pertama untuk mulai mendokumentasikan sejarah.
                </p>
            </div>
        @endforelse
    </div>

    <div class="hidden overflow-hidden rounded-xl border border-[#E8E1D3] bg-white xl:block">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F6F1E7] text-xs uppercase tracking-wide text-[#59645D]">
                    <tr>
                        <th class="px-5 py-4">Artikel</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Penulis</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Tanggal Publikasi</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8E1D3]">
                    @forelse ($articles as $article)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="max-w-xs font-semibold text-[#263D35]">
                                    {{ $article->title }}
                                </p>
                                <p class="mt-1 text-xs text-[#59645D]">
                                    {{ $article->slug }}
                                </p>
                            </td>
                            <td class="px-5 py-4 text-[#59645D]">
                                {{ $article->category->name }}
                            </td>
                            <td class="px-5 py-4 text-[#59645D]">
                                {{ $article->author->name }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold
                                    {{ $article->status === 'published' ? 'bg-[#45634F]/10 text-[#45634F]' : 'bg-[#C58B3C]/15 text-[#8A5B18]' }}">
                                    {{ $article->status === 'published' ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-[#59645D]">
                                {{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-3 font-semibold">
                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                        class="text-[#45634F] hover:text-[#263D35]">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[#A64B35] hover:text-red-800">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-[#59645D]">
                                Belum ada artikel.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($articles->hasPages())
        <div class="mt-6">
            {{ $articles->links() }}
        </div>
    @endif
@endsection