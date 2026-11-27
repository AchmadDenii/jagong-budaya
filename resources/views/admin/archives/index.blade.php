
@extends('layouts.admin')

@section('title', 'Manajemen Arsip')
@section('page-heading', 'Manajemen Arsip')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm text-[#59645D]">
                Kelola arsip foto, dokumen, peta, surat, dan dokumentasi sejarah lokal.
            </p>
            <p class="mt-2 text-sm font-semibold text-[#263D35]">
                {{ $archives->total() }} arsip
            </p>
        </div>

        <a href="{{ route('admin.archives.create') }}"
            class="inline-flex min-h-12 items-center justify-center rounded-lg bg-[#263D35] px-5 text-sm font-semibold text-white transition hover:bg-[#45634F]">
            + Tambah Arsip
        </a>
    </div>

    <div class="mb-6 rounded-xl border border-[#E8E1D3] bg-white p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.archives.index') }}"
            class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="sm:col-span-2">
                <label for="q" class="mb-1.5 block text-xs font-semibold text-[#59645D]">
                    Cari Arsip
                </label>
                <input id="q" name="q" type="search"
                    value="{{ request('q') }}"
                    placeholder="Cari judul atau slug..."
                    class="min-h-11 w-full rounded-lg border border-[#E8E1D3] px-3 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
            </div>

            <div>
                <label for="type" class="mb-1.5 block text-xs font-semibold text-[#59645D]">
                    Jenis Arsip
                </label>
                <select id="type" name="type"
                    class="min-h-11 w-full rounded-lg border border-[#E8E1D3] bg-white px-3 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
                    <option value="">Semua jenis</option>
                    <option value="photo" @selected(request('type') === 'photo')>Foto</option>
                    <option value="document" @selected(request('type') === 'document')>Dokumen</option>
                    <option value="map" @selected(request('type') === 'map')>Peta</option>
                    <option value="newspaper" @selected(request('type') === 'newspaper')>Surat Kabar</option>
                    <option value="letter" @selected(request('type') === 'letter')>Surat</option>
                    <option value="other" @selected(request('type') === 'other')>Lainnya</option>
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
                <a href="{{ route('admin.archives.index') }}"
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
        @forelse ($archives as $archive)
            @php
                $cover = $archive->media->first(fn ($media) => $media->pivot->role === 'cover');

                $typeLabels = [
                    'photo' => 'Foto',
                    'document' => 'Dokumen',
                    'map' => 'Peta',
                    'newspaper' => 'Surat Kabar',
                    'letter' => 'Surat',
                    'other' => 'Lainnya',
                ];
            @endphp

            <div class="rounded-xl border border-[#E8E1D3] bg-white p-4">
                <div class="flex gap-3">
                    @if ($cover)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk($cover->disk)->url($cover->path) }}"
                            alt="Cover {{ $archive->title }}"
                            class="h-20 w-20 shrink-0 rounded-lg object-cover"
                        >
                    @else
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-lg bg-[#F6F1E7] text-xs text-[#59645D]">
                            Tanpa cover
                        </div>
                    @endif

                    <div class="min-w-0 flex-1">
                        <h3 class="line-clamp-2 font-semibold text-[#263D35]">
                            {{ $archive->title }}
                        </h3>

                        <p class="mt-1 text-xs text-[#59645D]">
                            {{ $typeLabels[$archive->archive_type] ?? 'Lainnya' }}
                        </p>

                        <p class="mt-1 text-xs text-[#59645D]">
                            {{ $archive->creatorUser->name }}
                        </p>

                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold
                                {{ $archive->status === 'published' ? 'bg-[#45634F]/10 text-[#45634F]' : 'bg-[#C58B3C]/15 text-[#8A5B18]' }}">
                                {{ $archive->status === 'published' ? 'Published' : 'Draft' }}
                            </span>

                            <span class="text-xs text-[#59645D]">
                                {{ $archive->media->count() }} file
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-[#E8E1D3] pt-3">
                    <p class="text-xs text-[#59645D]">
                        {{ $archive->archive_date ? $archive->archive_date->format('d M Y') : 'Tanggal tidak diketahui' }}
                    </p>

                    <div class="flex items-center gap-3 text-sm font-semibold">
                        <a href="{{ route('admin.archives.edit', $archive) }}"
                            class="text-[#45634F] hover:text-[#263D35]">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('admin.archives.destroy', $archive) }}"
                            onsubmit="return confirm('Yakin ingin menghapus arsip ini?')">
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
                <p class="font-semibold text-[#263D35]">Belum ada arsip</p>
                <p class="mt-1 text-sm text-[#59645D]">
                    Tambahkan arsip pertama untuk mulai mengelola dokumentasi sejarah.
                </p>
            </div>
        @endforelse
    </div>

    <div class="hidden overflow-hidden rounded-xl border border-[#E8E1D3] bg-white xl:block">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F6F1E7] text-xs uppercase tracking-wide text-[#59645D]">
                    <tr>
                        <th class="px-5 py-4">Arsip</th>
                        <th class="px-5 py-4">Jenis</th>
                        <th class="px-5 py-4">Pengunggah</th>
                        <th class="px-5 py-4">File</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Tanggal Arsip</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8E1D3]">
                    @forelse ($archives as $archive)
                        @php
                            $typeLabels = [
                                'photo' => 'Foto',
                                'document' => 'Dokumen',
                                'map' => 'Peta',
                                'newspaper' => 'Surat Kabar',
                                'letter' => 'Surat',
                                'other' => 'Lainnya',
                            ];
                        @endphp

                        <tr>
                            <td class="px-5 py-4">
                                <p class="max-w-xs font-semibold text-[#263D35]">
                                    {{ $archive->title }}
                                </p>
                                <p class="mt-1 text-xs text-[#59645D]">
                                    {{ $archive->slug }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-[#59645D]">
                                {{ $typeLabels[$archive->archive_type] ?? 'Lainnya' }}
                            </td>

                            <td class="px-5 py-4 text-[#59645D]">
                                {{ $archive->creatorUser->name }}
                            </td>

                            <td class="px-5 py-4 text-[#59645D]">
                                {{ $archive->media->count() }} file
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold
                                    {{ $archive->status === 'published' ? 'bg-[#45634F]/10 text-[#45634F]' : 'bg-[#C58B3C]/15 text-[#8A5B18]' }}">
                                    {{ $archive->status === 'published' ? 'Published' : 'Draft' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-[#59645D]">
                                {{ $archive->archive_date ? $archive->archive_date->format('d M Y') : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-3 font-semibold">
                                    <a href="{{ route('admin.archives.edit', $archive) }}"
                                        class="text-[#45634F] hover:text-[#263D35]">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.archives.destroy', $archive) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus arsip ini?')">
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
                            <td colspan="7" class="px-5 py-12 text-center text-[#59645D]">
                                Belum ada arsip.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($archives->hasPages())
        <div class="mt-6">
            {{ $archives->links() }}
        </div>
    @endif
@endsection
