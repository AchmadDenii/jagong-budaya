
@extends('layouts.admin')

@section('title', 'Media Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-semibold text-[#26352D]">Media Management</h1>
            <p class="mt-1 text-sm text-[#59645D]">
                Kelola gambar dan dokumen PDF yang digunakan dalam artikel dan arsip.
            </p>
        </div>
    </div>

    @if (session('status'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-[#E8E1D3] bg-white p-5">
        <h2 class="mb-4 font-semibold text-[#26352D]">Upload Media</h2>

        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-3">
                <input
                    type="file"
                    name="files[]"
                    multiple
                    accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf"
                    required
                    class="block w-full rounded-lg border border-[#E8E1D3] bg-[#FCFAF6] px-3 py-2 text-sm text-[#26352D] file:mr-4 file:rounded-md file:border-0 file:bg-[#E9EFE8] file:px-4 file:py-2 file:text-sm file:font-medium file:text-[#365442]"
                >

                <p class="text-xs text-[#59645D]">
                    Format: JPG, JPEG, PNG, WEBP, dan PDF. Maksimal 5 MB per file.
                </p>

                <button
                    type="submit"
                    style="background-color: #A64B35; color: #FFFFFF;"
                    class="rounded-lg px-5 py-2.5 text-sm font-semibold shadow-sm transition hover:opacity-90"
                >
                    Upload Media
                </button>
            </div>
        </form>
    </div>

    <div class="rounded-xl border border-[#E8E1D3] bg-white p-5">
        <form action="{{ route('admin.media.index') }}" method="GET"
            class="grid grid-cols-1 gap-3 sm:grid-cols-3">

            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari nama file..."
                class="rounded-lg border border-[#E8E1D3] px-3 py-2 text-sm text-[#26352D] focus:border-[#365442] focus:outline-none"
            >

            <select
                name="type"
                class="rounded-lg border border-[#E8E1D3] px-3 py-2 text-sm text-[#26352D] focus:border-[#365442] focus:outline-none"
            >
                <option value="">Semua Media</option>
                <option value="image" @selected(request('type') === 'image')>Gambar</option>
                <option value="document" @selected(request('type') === 'document')>PDF</option>
            </select>

            <div class="flex gap-2">
                <button
                    type="submit"
                    class="rounded-lg bg-[#365442] px-4 py-2 text-sm font-medium text-white hover:bg-[#263D30]"
                >
                    Filter
                </button>

                <a
                    href="{{ route('admin.media.index') }}"
                    class="rounded-lg border border-[#E8E1D3] px-4 py-2 text-sm font-medium text-[#59645D] hover:bg-[#FCFAF6]"
                >
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div>
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-[#26352D]">Daftar Media</h2>
            <span class="text-sm text-[#59645D]">
                {{ $media->total() }} media
            </span>
        </div>

        @if ($media->isEmpty())
            <div class="rounded-xl border border-dashed border-[#D8D0C1] bg-white px-5 py-12 text-center">
                <p class="font-medium text-[#26352D]">Belum ada media</p>
                <p class="mt-1 text-sm text-[#59645D]">
                    Upload gambar atau PDF untuk mulai mengelola media.
                </p>
            </div>
        @else
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
                @foreach ($media as $item)
                    <a
                        href="{{ route('admin.media.show', $item) }}"
                        class="group overflow-hidden rounded-xl border border-[#E8E1D3] bg-white transition hover:-translate-y-1 hover:shadow-md"
                    >
                        <div class="flex h-36 items-center justify-center overflow-hidden bg-[#F5F2EB]">
                            @if (str_starts_with($item->mime_type, 'image/'))
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk($item->disk)->url($item->path) }}"
                                    alt="{{ $item->alt_text ?: $item->original_name }}"
                                    class="h-full w-full object-cover transition group-hover:scale-105"
                                >
                            @else
                                <div class="text-center">
                                    <div class="text-4xl text-[#A34B3F]">PDF</div>
                                    <p class="mt-2 text-xs text-[#59645D]">Dokumen PDF</p>
                                </div>
                            @endif
                        </div>

                        <div class="space-y-1 p-3">
                            <p class="truncate text-sm font-medium text-[#26352D]" title="{{ $item->original_name }}">
                                {{ $item->original_name }}
                            </p>

                            <p class="text-xs text-[#59645D]">
                                {{ number_format($item->size_bytes / 1024, 1, ',', '.') }} KB
                            </p>

                            <p class="text-xs text-[#8A7560]">
                                {{ $item->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $media->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
