@php
    $editing = isset($category);
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Nama Kategori
        </label>
        <input id="name" name="name" type="text" maxlength="100" required
            value="{{ old('name', $category->name ?? '') }}"
            class="min-h-12 w-full rounded-lg border border-[#E8E1D3] px-4 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
        @error('name')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="slug" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Slug
        </label>
        <input id="slug" name="slug" type="text" maxlength="120" required
            value="{{ old('slug', $category->slug ?? '') }}"
            placeholder="contoh: bangunan-bersejarah"
            class="min-h-12 w-full rounded-lg border border-[#E8E1D3] px-4 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
        <p class="mt-1 text-xs text-[#59645D]">
            Gunakan huruf kecil, angka, tanda hubung, atau garis bawah.
        </p>
        @error('slug')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Deskripsi
        </label>
        <textarea id="description" name="description" rows="4"
            class="w-full rounded-lg border border-[#E8E1D3] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sort_order" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Urutan Tampilan
        </label>
        <input id="sort_order" name="sort_order" type="number" min="-32768" max="32767" required
            value="{{ old('sort_order', $category->sort_order ?? 0) }}"
            class="min-h-12 w-full rounded-lg border border-[#E8E1D3] px-4 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
        @error('sort_order')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="is_active" class="mb-2 block text-sm font-semibold text-[#263D35]">
            Status Kategori
        </label>
        <select id="is_active" name="is_active" required
            class="min-h-12 w-full rounded-lg border border-[#E8E1D3] bg-white px-4 text-sm focus:border-[#45634F] focus:outline-none focus:ring-2 focus:ring-[#45634F]/20">
            <option value="1" @selected(old('is_active', isset($category) ? (int) $category->is_active : 1) == 1)>
                Aktif
            </option>
            <option value="0" @selected(old('is_active', isset($category) ? (int) $category->is_active : 1) == 0)>
                Nonaktif
            </option>
        </select>
        @error('is_active')
            <p class="mt-1 text-sm text-[#A64B35]">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-8 flex flex-col-reverse gap-3 border-t border-[#E8E1D3] pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.categories.index') }}"
        class="inline-flex min-h-12 items-center justify-center rounded-lg border border-[#E8E1D3] px-5 text-sm font-semibold text-[#59645D] hover:bg-[#F6F1E7]">
        Batal
    </a>
    <button type="submit"
        class="inline-flex min-h-12 items-center justify-center rounded-lg bg-[#263D35] px-5 text-sm font-semibold text-white hover:bg-[#45634F]">
        {{ $editing ? 'Simpan Perubahan' : 'Simpan Kategori' }}
    </button>
</div>
