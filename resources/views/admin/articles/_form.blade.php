@php
    $editing = isset($article);
    $selectedCoverMedia = old('cover_media_id', $article->cover_media_id ?? '');
@endphp

<div class="space-y-6">
    <div>
        <label for="title" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Judul Artikel
        </label>
        <input id="title" name="title" type="text" maxlength="255" required
            value="{{ old('title', $article->title ?? '') }}"
            class="min-h-12 w-full rounded-lg border border-[#E8E1D3] px-4 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
        @error('title')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="slug" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Slug
        </label>
        <input id="slug" name="slug" type="text" maxlength="255"
            value="{{ old('slug', $article->slug ?? '') }}"
            placeholder="Kosongkan untuk membuat slug otomatis"
            class="min-h-12 w-full rounded-lg border border-[#E8E1D3] px-4 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
        <p class="mt-1 text-xs text-[#59645D]">
            Slug akan dibuat otomatis dari judul jika dikosongkan.
        </p>
        @error('slug')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category_id" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Kategori
        </label>
        <select id="category_id" name="category_id" required
            class="min-h-12 w-full rounded-lg border border-[#E8E1D3] bg-white px-4 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected((string) old('category_id', $article->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                    {{ !$category->is_active ? '(Nonaktif)' : '' }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="excerpt" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Ringkasan Artikel
        </label>
        <textarea id="excerpt" name="excerpt" rows="3"
            class="w-full rounded-lg border border-[#E8E1D3] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
        @error('excerpt')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="content" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Isi Artikel
        </label>
        <textarea id="content" name="content" rows="14" required
            class="w-full rounded-lg border border-[#E8E1D3] px-4 py-3 text-sm leading-relaxed focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">{{ old('content', $article->content ?? '') }}</textarea>
        @error('content')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="historical_date_label" class="mb-2 block text-sm font-semibold text-[#263D35]">
                Tanggal / Periode Historis
            </label>
            <input id="historical_date_label" name="historical_date_label" type="text" maxlength="150"
                value="{{ old('historical_date_label', $article->historical_date_label ?? '') }}"
                placeholder="Contoh: 10 November 1945"
                class="min-h-12 w-full rounded-lg border border-[#E8E1D3] px-4 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
            @error('historical_date_label')
                <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="location" class="mb-2 block text-sm font-semibold text-[#263D35]">
                Lokasi
            </label>
            <input id="location" name="location" type="text" maxlength="255"
                value="{{ old('location', $article->location ?? '') }}"
                placeholder="Contoh: Kecamatan Taman, Sidoarjo"
                class="min-h-12 w-full rounded-lg border border-[#E8E1D3] px-4 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
            @error('location')
                <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="cover_media_id" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Pilih Cover dari Media Management
        </label>

        <select id="cover_media_id" name="cover_media_id"
            class="min-h-12 w-full rounded-lg border border-[#E8E1D3] bg-white px-4 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
            <option value="">Tidak memilih media yang sudah ada</option>
            @foreach ($availableMedia as $media)
                <option value="{{ $media->id }}"
                    @selected((string) $selectedCoverMedia === (string) $media->id)>
                    {{ $media->original_name }}
                </option>
            @endforeach
        </select>

        <p class="mt-1 text-xs text-[#59645D]">
            Hanya gambar dari Media Management yang ditampilkan. PDF tidak dapat digunakan sebagai cover.
        </p>

        @error('cover_media_id')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="cover" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Atau Upload Gambar Cover Baru
        </label>

        @if ($editing && $article->coverMedia)
            <div class="mb-3">
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk($article->coverMedia->disk)->url($article->coverMedia->path) }}"
                    alt="Cover artikel saat ini"
                    class="h-44 w-full rounded-lg border border-[#E8E1D3] object-cover sm:w-72"
                >
                <p class="mt-1 text-xs text-[#59645D]">
                    Cover saat ini. Pilih media yang sudah ada atau unggah gambar baru jika ingin menggantinya.
                </p>
            </div>
        @endif

        <input id="cover" name="cover" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            class="block min-h-12 w-full rounded-lg border border-[#E8E1D3] bg-white text-sm text-[#59645D] file:mr-4 file:min-h-12 file:border-0 file:bg-[#263D35] file:px-4 file:font-semibold file:text-white">

        <p class="mt-1 text-xs text-[#59645D]">
            Format JPG, PNG, atau WEBP. Maksimal 5 MB. Gunakan salah satu: pilih media yang sudah ada atau upload gambar baru.
        </p>

        @error('cover')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Status Artikel
        </label>
        <select id="status" name="status" required
            class="min-h-12 w-full rounded-lg border border-[#E8E1D3] bg-white px-4 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
            <option value="draft" @selected(old('status', $article->status ?? 'draft') === 'draft')>
                Draft
            </option>
            <option value="published" @selected(old('status', $article->status ?? 'draft') === 'published')>
                Published
            </option>
        </select>
        @error('status')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-8 flex flex-col-reverse gap-3 border-t border-[#E8E1D3] pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.articles.index') }}"
        class="inline-flex min-h-12 items-center justify-center rounded-lg border border-[#E8E1D3] px-5 text-sm font-semibold text-[#59645D] hover:bg-[#F6F1E7]">
        Batal
    </a>
    <button type="submit"
        class="inline-flex min-h-12 items-center justify-center rounded-lg bg-[#263D35] px-5 text-sm font-semibold text-white hover:bg-[#45634F]">
        {{ $editing ? 'Simpan Perubahan' : 'Simpan Artikel' }}
    </button>
</div>
