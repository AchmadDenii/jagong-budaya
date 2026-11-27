
@extends('layouts.admin')

@section('title', 'Detail Media')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-semibold text-[#26352D]">Detail Media</h1>
            <p class="mt-1 text-sm text-[#59645D]">
                Informasi dan penggunaan file media.
            </p>
        </div>

        <a
            href="{{ route('admin.media.index') }}"
            class="inline-flex w-fit items-center rounded-lg border border-[#E8E1D3] px-4 py-2 text-sm font-medium text-[#59645D] hover:bg-[#FCFAF6]"
        >
            Kembali ke Galeri
        </a>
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

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="overflow-hidden rounded-xl border border-[#E8E1D3] bg-white">
            <div class="flex min-h-80 items-center justify-center bg-[#F5F2EB] p-4">
                @if (str_starts_with($media->mime_type, 'image/'))
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk($media->disk)->url($media->path) }}"
                        alt="{{ $media->alt_text ?: $media->original_name }}"
                        class="max-h-[500px] max-w-full rounded-lg object-contain"
                    >
                @else
                    <div class="text-center">
                        <div class="text-6xl font-bold text-[#A34B3F]">PDF</div>

                        <p class="mt-3 text-sm text-[#59645D]">
                            {{ $media->original_name }}
                        </p>
                    </div>
                @endif
            </div>

            <div class="border-t border-[#E8E1D3] p-4">
                <a
                    href="{{ \Illuminate\Support\Facades\Storage::disk($media->disk)->url($media->path) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex rounded-lg bg-[#365442] px-4 py-2 text-sm font-medium text-white hover:bg-[#263D30]"
                >
                    Buka File Asli
                </a>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-xl border border-[#E8E1D3] bg-white p-5">
                <h2 class="mb-4 font-semibold text-[#26352D]">Informasi File</h2>

                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-[#8A7560]">Nama File</dt>
                        <dd class="break-words font-medium text-[#26352D]">
                            {{ $media->original_name }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[#8A7560]">Tipe File</dt>
                        <dd class="font-medium text-[#26352D]">
                            {{ $media->mime_type }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[#8A7560]">Ukuran</dt>
                        <dd class="font-medium text-[#26352D]">
                            {{ number_format($media->size_bytes / 1024, 1, ',', '.') }} KB
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[#8A7560]">Tanggal Upload</dt>
                        <dd class="font-medium text-[#26352D]">
                            {{ $media->created_at->format('d M Y, H:i') }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-[#8A7560]">Diunggah Oleh</dt>
                        <dd class="font-medium text-[#26352D]">
                            {{ $media->uploader?->name ?? '-' }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-xl border border-[#E8E1D3] bg-white p-5">
                <h2 class="mb-4 font-semibold text-[#26352D]">Alt Text</h2>

                <form action="{{ route('admin.media.update', $media) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <textarea
                        name="alt_text"
                        rows="4"
                        maxlength="2000"
                        placeholder="Deskripsi singkat gambar..."
                        class="w-full rounded-lg border border-[#E8E1D3] px-3 py-2 text-sm text-[#26352D] focus:border-[#365442] focus:outline-none"
                    >{{ old('alt_text', $media->alt_text) }}</textarea>

                    <button
                        type="submit"
                        class="mt-3 rounded-lg bg-[#365442] px-4 py-2 text-sm font-medium text-white hover:bg-[#263D30]"
                    >
                        Simpan Alt Text
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-[#E8E1D3] bg-white p-5">
        <h2 class="mb-4 font-semibold text-[#26352D]">Penggunaan Media</h2>

        <div class="space-y-5">
            <div>
                <h3 class="mb-2 text-sm font-semibold text-[#365442]">
                    Cover Artikel
                </h3>

                @forelse ($coverArticles as $article)
                    <div class="border-b border-[#F0EBE2] py-2 last:border-0">
                        <p class="text-sm font-medium text-[#26352D]">
                            {{ $article->title }}
                        </p>
                        <p class="text-xs text-[#59645D]">
                            {{ $article->category?->name ?? 'Tanpa kategori' }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-[#8A7560]">Tidak digunakan sebagai cover artikel.</p>
                @endforelse
            </div>

            <div>
                <h3 class="mb-2 text-sm font-semibold text-[#365442]">
                    Galeri Artikel
                </h3>

                @forelse ($media->articles as $article)
                    <div class="border-b border-[#F0EBE2] py-2 last:border-0">
                        <p class="text-sm font-medium text-[#26352D]">
                            {{ $article->title }}
                        </p>
                        <p class="text-xs text-[#59645D]">
                            {{ $article->category?->name ?? 'Tanpa kategori' }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-[#8A7560]">Tidak digunakan dalam galeri artikel.</p>
                @endforelse
            </div>

            <div>
                <h3 class="mb-2 text-sm font-semibold text-[#365442]">
                    Arsip
                </h3>

                @forelse ($media->archives as $archive)
                    <div class="border-b border-[#F0EBE2] py-2 last:border-0">
                        <p class="text-sm font-medium text-[#26352D]">
                            {{ $archive->title }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-[#8A7560]">Tidak digunakan dalam arsip.</p>
                @endforelse
            </div>
        </div>
    </div>

    @php
        $isUsed = $coverArticles->isNotEmpty()
            || $media->articles->isNotEmpty()
            || $media->archives->isNotEmpty();
    @endphp

    <div class="rounded-xl border border-red-200 bg-white p-5">
        <h2 class="font-semibold text-red-700">Hapus Media</h2>

        @if ($isUsed)
            <p class="mt-2 text-sm text-[#59645D]">
                Media ini masih digunakan oleh artikel atau arsip sehingga tidak dapat dihapus.
                Lepaskan seluruh relasinya terlebih dahulu.
            </p>

            <button
                type="button"
                disabled
                class="mt-4 cursor-not-allowed rounded-lg bg-gray-200 px-4 py-2 text-sm font-medium text-gray-500"
            >
                Media Sedang Digunakan
            </button>
        @else
            <p class="mt-2 text-sm text-[#59645D]">
                Media ini tidak sedang digunakan oleh artikel maupun arsip.
                Penghapusan akan menghapus file dari penyimpanan secara permanen.
            </p>

            <form
                action="{{ route('admin.media.destroy', $media) }}"
                method="POST"
                class="mt-4"
                onsubmit="return confirm('Yakin ingin menghapus media ini secara permanen?')"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="rounded-lg bg-red-700 px-4 py-2 text-sm font-medium text-white hover:bg-red-800"
                >
                    Hapus Media
                </button>
            </form>
        @endif
    </div>
</div>
@endsection