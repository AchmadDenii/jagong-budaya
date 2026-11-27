@php
    $editing = isset($archive);

    $existingMedia = $editing ? $archive->media : collect();

    $currentCover = $editing
        ? $existingMedia->first(fn ($media) => $media->pivot->role === 'cover')
        : null;

    $attachedMediaIds = $existingMedia->pluck('id')->all();

    $libraryMedia = $availableMedia->whereNotIn('id', $attachedMediaIds);

    $selectedLibraryIds = old('selected_media_ids', []);

    $selectedCoverId = old('cover_media_id', $currentCover?->id);
@endphp

@csrf

<div class="space-y-6">
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div>
            <label for="title" class="mb-2 block text-sm font-medium text-[#263D35]">Judul Arsip</label>
            <input id="title" type="text" name="title" maxlength="255"
                value="{{ old('title', $archive->title ?? '') }}" required
                class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="slug" class="mb-2 block text-sm font-medium text-[#263D35]">Slug (Opsional)</label>
            <input id="slug" type="text" name="slug" maxlength="255"
                value="{{ old('slug', $archive->slug ?? '') }}"
                class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">
            @error('slug')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="archive_type" class="mb-2 block text-sm font-medium text-[#263D35]">Jenis Arsip</label>
            <select id="archive_type" name="archive_type" required
                class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">
                @foreach ([
                    'photo' => 'Foto',
                    'document' => 'Dokumen',
                    'map' => 'Peta',
                    'newspaper' => 'Surat Kabar',
                    'letter' => 'Surat',
                    'other' => 'Lainnya'
                ] as $value => $label)
                    <option value="{{ $value }}" @selected(old('archive_type', $archive->archive_type ?? 'photo') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('archive_type')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="creator" class="mb-2 block text-sm font-medium text-[#263D35]">Pembuat / Penerbit</label>
            <input id="creator" type="text" name="creator" maxlength="255"
                value="{{ old('creator', $archive->creator ?? '') }}"
                class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">
            @error('creator')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="source" class="mb-2 block text-sm font-medium text-[#263D35]">Sumber Arsip</label>
            <input id="source" type="text" name="source" maxlength="255"
                value="{{ old('source', $archive->source ?? '') }}"
                class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">
            @error('source')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="archive_date" class="mb-2 block text-sm font-medium text-[#263D35]">Tanggal Arsip</label>
            <input id="archive_date" type="date" name="archive_date"
                value="{{ old('archive_date', isset($archive) && $archive->archive_date ? $archive->archive_date->format('Y-m-d') : '') }}"
                class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">
            @error('archive_date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="date_precision" class="mb-2 block text-sm font-medium text-[#263D35]">Ketepatan Tanggal</label>
            <select id="date_precision" name="date_precision" required
                class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">
                @foreach ([
                    'exact' => 'Tanggal pasti',
                    'year' => 'Hanya tahun',
                    'estimated' => 'Perkiraan',
                    'unknown' => 'Tidak diketahui'
                ] as $value => $label)
                    <option value="{{ $value }}" @selected(old('date_precision', $archive->date_precision ?? 'unknown') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('date_precision')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="date_note" class="mb-2 block text-sm font-medium text-[#263D35]">Catatan Tanggal</label>
            <input id="date_note" type="text" name="date_note" maxlength="255"
                value="{{ old('date_note', $archive->date_note ?? '') }}"
                placeholder="Contoh: Sekitar tahun 1945"
                class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">
            @error('date_note')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="mb-2 block text-sm font-medium text-[#263D35]">Deskripsi</label>
        <textarea id="description" name="description" rows="4"
            class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">{{ old('description', $archive->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="rights_statement" class="mb-2 block text-sm font-medium text-[#263D35]">Keterangan Hak Cipta / Izin</label>
        <textarea id="rights_statement" name="rights_statement" rows="2"
            class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">{{ old('rights_statement', $archive->rights_statement ?? '') }}</textarea>
        @error('rights_statement')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-4 rounded-xl border border-[#D8D2C5] bg-white p-5">
        <div>
            <h3 class="font-semibold text-[#263D35]">Pilih dari Media Library</h3>
            <p class="mt-1 text-sm text-[#59645D]">
                Gunakan kembali gambar atau PDF yang sudah diunggah. File tidak akan diduplikasi.
            </p>
        </div>

        <div
            class="gap-4"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));">

            @forelse ($libraryMedia as $media)
                @php
                    $isImage = str_starts_with($media->mime_type, 'image/');
                    $isSelected = in_array((string) $media->id, array_map('strval', $selectedLibraryIds), true);
                @endphp

                <div class="min-w-0 rounded-xl border border-[#E8E1D3] bg-[#FAF9F6] p-3">
                    <div class="overflow-hidden rounded-lg border border-[#E8E1D3] bg-[#F0EDE5]"
                        style="height: 150px;">

                        @if ($isImage)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk($media->disk)->url($media->path) }}"
                                alt="{{ $media->alt_text ?? $media->original_name }}"
                                style="display: block; width: 100%; height: 100%; object-fit: contain;">
                        @else
                            <div class="flex h-full items-center justify-center">
                                <span class="text-sm font-semibold text-[#59645D]">PDF</span>
                            </div>
                        @endif
                    </div>

                    <p class="mt-3 break-all text-sm font-semibold text-[#263D35]">
                        {{ $media->original_name }}
                    </p>

                    <label class="mt-3 flex cursor-pointer items-center gap-2 rounded-lg border border-[#45634F]/30 bg-white p-3 text-sm text-[#263D35]">
                        <input
                            type="checkbox"
                            name="selected_media_ids[]"
                            value="{{ $media->id }}"
                            @checked($isSelected)
                            class="h-5 w-5 shrink-0 accent-[#45634F]">
                        <span>Tambahkan ke arsip</span>
                    </label>

                    @if ($isImage)
                        <label class="mt-2 flex cursor-pointer items-center gap-2 rounded-lg border border-[#45634F]/30 bg-white p-3 text-sm text-[#263D35]">
                            <input
                                type="radio"
                                name="cover_media_id"
                                value="{{ $media->id }}"
                                @checked((string) $selectedCoverId === (string) $media->id)
                                class="h-5 w-5 shrink-0 accent-[#45634F]">
                            <span>Jadikan cover</span>
                        </label>
                    @endif
                </div>
            @empty
                <p class="rounded-lg bg-[#F6F1E7] p-4 text-sm text-[#59645D]">
                    Belum ada media lain yang tersedia untuk digunakan.
                </p>
            @endforelse
        </div>

        @error('selected_media_ids')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
        @error('selected_media_ids.*')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
        @error('cover_media_id')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    @if ($editing)
        <div class="space-y-4 rounded-xl border border-[#D8D2C5] bg-white p-5">
            <div>
                <h3 class="font-semibold text-[#263D35]">File Arsip Saat Ini</h3>
                <p class="mt-1 text-sm text-[#59645D]">
                    Pilih cover, ubah caption, atau tandai file yang ingin dihapus.
                </p>
            </div>

            <div
                class="gap-4"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 480px), 1fr));">

                @forelse ($existingMedia as $media)
                    @php
                        $isImage = str_starts_with($media->mime_type, 'image/');
                        $isCover = $media->pivot->role === 'cover';
                        $isRemoved = in_array($media->id, old('remove_media', []));
                    @endphp

                    <div class="min-w-0 rounded-xl border border-[#E8E1D3] bg-[#FAF9F6] p-4">
                        <div class="flex flex-col gap-4 sm:flex-row">
                            <div
                                class="shrink-0 overflow-hidden rounded-lg border border-[#E8E1D3] bg-[#F0EDE5]"
                                style="width: 180px; height: 150px; flex: 0 0 180px;">

                                @if ($isImage)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk($media->disk)->url($media->path) }}"
                                        alt="{{ $media->alt_text ?? $archive->title }}"
                                        style="display: block; width: 100%; height: 100%; object-fit: contain;">
                                @else
                                    <div class="flex h-full w-full items-center justify-center">
                                        <span class="text-sm font-semibold text-[#59645D]">PDF</span>
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="break-all text-sm font-semibold text-[#263D35]">
                                        {{ $media->original_name }}
                                    </p>

                                    @if ($isCover)
                                        <span class="rounded-full bg-[#45634F] px-3 py-1 text-xs font-semibold text-white">
                                            Cover saat ini
                                        </span>
                                    @endif
                                </div>

                                <a href="{{ \Illuminate\Support\Facades\Storage::disk($media->disk)->url($media->path) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="mt-2 inline-block text-xs font-medium text-[#45634F] hover:underline">
                                    Lihat file
                                </a>

                                <div class="mt-4">
                                    <label for="caption_{{ $media->id }}"
                                        class="mb-1 block text-xs font-medium text-[#59645D]">
                                        Caption
                                    </label>
                                    <input
                                        id="caption_{{ $media->id }}"
                                        type="text"
                                        name="existing_captions[{{ $media->id }}]"
                                        value="{{ old('existing_captions.' . $media->id, $media->pivot->caption) }}"
                                        class="w-full rounded-lg border border-[#D8D2C5] bg-white px-3 py-2 text-sm focus:border-[#45634F] focus:outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-3 border-t border-[#E8E1D3] pt-4 sm:grid-cols-2">
                            @if ($isImage)
                                <label class="flex min-h-12 cursor-pointer items-center gap-3 rounded-lg border border-[#45634F]/30 bg-white px-3 py-3 text-sm font-medium text-[#263D35] hover:bg-[#45634F]/5">
                                    <input
                                        type="radio"
                                        name="cover_media_id"
                                        value="{{ $media->id }}"
                                        @checked((string) $selectedCoverId === (string) $media->id)
                                        class="h-5 w-5 shrink-0 accent-[#45634F]">
                                    <span>Jadikan cover</span>
                                </label>
                            @endif

                            <label class="flex min-h-12 cursor-pointer items-center gap-3 rounded-lg border border-[#A64B35]/30 bg-white px-3 py-3 text-sm font-medium text-[#A64B35] hover:bg-[#A64B35]/5">
                                <input
                                    type="checkbox"
                                    name="remove_media[]"
                                    value="{{ $media->id }}"
                                    @checked($isRemoved)
                                    class="h-5 w-5 shrink-0 accent-[#A64B35]">
                                <span>Hapus file ini</span>
                            </label>
                        </div>
                    </div>
                @empty
                    <p class="rounded-lg bg-[#F6F1E7] p-4 text-sm text-[#59645D]">
                        Belum ada file pada arsip ini.
                    </p>
                @endforelse
            </div>

            @error('remove_media')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <div class="space-y-4 rounded-xl border border-[#D8D2C5] bg-white p-5">
        <div>
            <h3 class="font-semibold text-[#263D35]">Unggah File Baru</h3>
            <p class="mt-1 text-sm text-[#59645D]">
                File asli disimpan tanpa konversi atau kompresi ulang. Maksimal 5 MB per file.
            </p>
        </div>

        <div>
            <label for="file_type" class="mb-2 block text-sm font-medium text-[#263D35]">Format File</label>
            <select id="file_type" name="file_type"
                class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">
                <option value="image" @selected(old('file_type', 'image') === 'image')>
                    Gambar (JPG, JPEG, PNG, WEBP)
                </option>
                <option value="document" @selected(old('file_type') === 'document')>
                    Dokumen (PDF)
                </option>
            </select>
            @error('file_type')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="files" class="mb-2 block text-sm font-medium text-[#263D35]">Pilih File</label>
            <input id="files" type="file" name="files[]" multiple
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm">
            @error('files')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            @error('files.*')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div id="file-preview" class="space-y-3"></div>

        <input type="hidden" name="cover_file_index" id="cover_file_index"
            value="{{ old('cover_file_index', '') }}">

        @error('cover_file_index')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="article_ids" class="mb-2 block text-sm font-medium text-[#263D35]">Artikel Terkait</label>
        <select id="article_ids" name="article_ids[]" multiple
            class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">
            @foreach ($articles as $article)
                <option value="{{ $article->id }}"
                    @selected(in_array($article->id, old('article_ids', $editing ? $archive->articles->pluck('id')->all() : [])))>
                    {{ $article->title }}
                </option>
            @endforeach
        </select>
        <p class="mt-1 text-xs text-[#59645D]">Gunakan Ctrl atau Cmd untuk memilih lebih dari satu artikel.</p>
        @error('article_ids')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
        @error('article_ids.*')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="mb-2 block text-sm font-medium text-[#263D35]">Status Publikasi</label>
        <select id="status" name="status" required
            class="w-full rounded-lg border border-[#D8D2C5] px-4 py-3 text-sm focus:border-[#45634F] focus:outline-none">
            <option value="draft" @selected(old('status', $archive->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $archive->status ?? 'draft') === 'published')>Published</option>
        </select>
        @error('status')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap gap-3 border-t border-[#E8E1D3] pt-5">
        <button type="submit"
            class="rounded-lg bg-[#263D35] px-5 py-3 text-sm font-medium text-white hover:bg-[#45634F]">
            {{ $submitLabel ?? 'Simpan Arsip' }}
        </button>

        <a href="{{ route('admin.archives.index') }}"
            class="rounded-lg border border-[#D8D2C5] px-5 py-3 text-sm font-medium text-[#263D35] hover:bg-[#F6F1E7]">
            Batal
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('file_type');
    const fileInput = document.getElementById('files');
    const preview = document.getElementById('file-preview');
    const coverInput = document.getElementById('cover_file_index');

    function clearLibraryCover() {
        document.querySelectorAll('input[name="cover_media_id"]').forEach(function (radio) {
            radio.checked = false;
        });
    }

    document.querySelectorAll('input[name="cover_media_id"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            coverInput.value = '';
        });
    });

    document.querySelectorAll('input[name="selected_media_ids[]"]').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            if (!this.checked) {
                const coverRadio = document.querySelector(
                    'input[name="cover_media_id"][value="' + this.value + '"]'
                );

                if (coverRadio && coverRadio.checked) {
                    coverRadio.checked = false;
                }
            }
        });
    });

    typeSelect.addEventListener('change', function () {
        fileInput.accept = this.value === 'image'
            ? '.jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp'
            : '.pdf,application/pdf';

        fileInput.value = '';
        preview.innerHTML = '';
        coverInput.value = '';
    });

    fileInput.addEventListener('change', function () {
        preview.innerHTML = '';
        coverInput.value = '';

        const hasLibraryCover = document.querySelector(
            'input[name="cover_media_id"]:checked'
        );

        Array.from(fileInput.files).forEach((file, index) => {
            const item = document.createElement('div');
            item.className = 'rounded-lg border border-[#D8D2C5] p-3';

            const name = document.createElement('p');
            name.className = 'break-all text-sm font-medium text-[#263D35]';
            name.textContent = file.name;

            const size = document.createElement('p');
            size.className = 'mt-1 text-xs text-[#59645D]';
            size.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';

            item.appendChild(name);
            item.appendChild(size);

            if (typeSelect.value === 'image') {
                const label = document.createElement('label');
                label.className = 'mt-2 flex items-center gap-2 text-sm text-[#263D35]';

                const radio = document.createElement('input');
                radio.type = 'radio';
                radio.name = 'new_cover_selector';
                radio.value = index;

                radio.addEventListener('change', function () {
                    clearLibraryCover();
                    coverInput.value = this.value;
                });

                const text = document.createElement('span');
                text.textContent = 'Jadikan cover';

                label.appendChild(radio);
                label.appendChild(text);
                item.appendChild(label);

                if (index === 0 && !hasLibraryCover) {
                    radio.checked = true;
                    coverInput.value = '0';
                }
            }

            preview.appendChild(item);
        });
    });
});
</script>
