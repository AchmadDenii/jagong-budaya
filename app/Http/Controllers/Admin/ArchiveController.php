<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\Article;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArchiveController extends Controller
{
    public function index(Request $request)
    {
        $archives = Archive::with(['creatorUser', 'media'])
            ->withCount('articles')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->q;

                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('archive_type', $request->type);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.archives.index', compact('archives'));
    }

    public function create()
    {
        $articles = Article::orderBy('title')->get();
        $availableMedia = $this->availableMedia();

        return view('admin.archives.create', compact(
            'articles',
            'availableMedia'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'archive_type' => [
                'required',
                Rule::in(['photo', 'document', 'map', 'newspaper', 'letter', 'other']),
            ],
            'description' => ['nullable', 'string'],
            'creator' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'max:255'],
            'archive_date' => ['nullable', 'date'],
            'date_precision' => [
                'required',
                Rule::in(['exact', 'year', 'estimated', 'unknown']),
            ],
            'date_note' => ['nullable', 'string', 'max:255'],
            'rights_statement' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'file_type' => ['nullable', Rule::in(['image', 'document'])],
            'files' => ['nullable', 'array'],
            'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'selected_media_ids' => ['nullable', 'array'],
            'selected_media_ids.*' => ['integer', 'distinct', 'exists:media,id'],
            'cover_file_index' => ['nullable', 'integer', 'min:0'],
            'cover_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string'],
            'article_ids' => ['nullable', 'array'],
            'article_ids.*' => ['integer', 'exists:articles,id'],
        ]);

        $files = $request->file('files', []);
        $selectedMediaIds = array_map(
            'intval',
            $validated['selected_media_ids'] ?? []
        );
        $coverIndex = $validated['cover_file_index'] ?? null;
        $coverMediaId = $validated['cover_media_id'] ?? null;
        $fileType = $validated['file_type'] ?? null;

        if (count($files) === 0 && count($selectedMediaIds) === 0) {
            return back()
                ->withErrors(['files' => 'Pilih media dari library atau unggah file baru.'])
                ->withInput();
        }

        if (count($files) > 0 && !$fileType) {
            return back()
                ->withErrors(['file_type' => 'Pilih format file yang akan diunggah.'])
                ->withInput();
        }

        if ($coverIndex !== null && $coverMediaId !== null) {
            return back()
                ->withErrors(['cover_file_index' => 'Pilih satu sumber cover saja.'])
                ->withInput();
        }

        $selectedMedia = Media::whereIn('id', $selectedMediaIds)->get();

        foreach ($selectedMedia as $media) {
            if (!$this->isSupportedMedia($media)) {
                return back()
                    ->withErrors(['selected_media_ids' => 'Media yang dipilih harus berupa gambar atau PDF.'])
                    ->withInput();
            }
        }

        if ($coverMediaId !== null) {
            $selectedCover = $selectedMedia->firstWhere('id', $coverMediaId);

            if (!$selectedCover || !$this->isImage($selectedCover->mime_type)) {
                return back()
                    ->withErrors(['cover_media_id' => 'Cover harus berupa gambar yang dipilih dari library.'])
                    ->withInput();
            }
        }

        foreach ($files as $file) {
            $mimeType = $file->getMimeType();

            if ($fileType === 'image' && !$this->isImage($mimeType)) {
                return back()
                    ->withErrors(['files' => 'Format Gambar hanya menerima JPG, JPEG, PNG, dan WEBP.'])
                    ->withInput();
            }

            if ($fileType === 'document' && $mimeType !== 'application/pdf') {
                return back()
                    ->withErrors(['files' => 'Format Dokumen hanya menerima PDF.'])
                    ->withInput();
            }
        }

        if ($fileType === 'document' && $coverIndex !== null) {
            return back()
                ->withErrors(['cover_file_index' => 'Dokumen PDF tidak dapat dijadikan cover gambar.'])
                ->withInput();
        }

        if ($coverIndex !== null) {
            if (
                !isset($files[$coverIndex])
                || !$this->isImage($files[$coverIndex]->getMimeType())
            ) {
                return back()
                    ->withErrors(['cover_file_index' => 'Pilih file gambar yang valid sebagai cover.'])
                    ->withInput();
            }
        }

        $hasImage = $selectedMedia->contains(
            fn ($media) => $this->isImage($media->mime_type)
        ) || ($fileType === 'image' && count($files) > 0);

        if ($hasImage && $coverIndex === null && $coverMediaId === null) {
            return back()
                ->withErrors(['cover_media_id' => 'Pilih salah satu gambar sebagai cover.'])
                ->withInput();
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $validated,
                $files,
                $selectedMediaIds,
                $coverIndex,
                $coverMediaId,
                $request,
                &$storedPaths
            ) {
                $archive = Archive::create([
                    'created_by' => $request->user()->id,
                    'title' => $validated['title'],
                    'slug' => $this->resolveSlug($validated['slug'] ?: $validated['title']),
                    'archive_type' => $validated['archive_type'],
                    'description' => $validated['description'] ?? null,
                    'creator' => $validated['creator'] ?? null,
                    'source' => $validated['source'] ?? null,
                    'archive_date' => $validated['archive_date'] ?? null,
                    'date_precision' => $validated['date_precision'],
                    'date_note' => $validated['date_note'] ?? null,
                    'rights_statement' => $validated['rights_statement'] ?? null,
                    'status' => $validated['status'],
                    'published_at' => $validated['status'] === 'published' ? now() : null,
                ]);

                foreach ($selectedMediaIds as $mediaId) {
                    $archive->media()->attach($mediaId, [
                        'role' => (int) $mediaId === (int) $coverMediaId ? 'cover' : 'file',
                        'sort_order' => $archive->media()->count(),
                        'caption' => null,
                    ]);
                }

                foreach ($files as $index => $file) {
                    $path = $file->store('archives/files', 'public');

                    if (!$path) {
                        throw new \RuntimeException('Gagal menyimpan file arsip.');
                    }

                    $storedPaths[] = $path;

                    $media = Media::create([
                        'uploaded_by' => $request->user()->id,
                        'disk' => 'public',
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size_bytes' => $file->getSize(),
                    ]);

                    $archive->media()->attach($media->id, [
                        'role' => (string) $index === (string) $coverIndex
                            ? 'cover'
                            : 'file',
                        'sort_order' => $archive->media()->count(),
                        'caption' => $validated['captions'][$index] ?? null,
                    ]);
                }

                $archive->articles()->sync($validated['article_ids'] ?? []);
            });
        } catch (\Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.archives.index')
            ->with('success', 'Arsip berhasil ditambahkan.');
    }

    public function edit(Archive $archive)
    {
        $archive->load(['media', 'articles']);

        $articles = Article::orderBy('title')->get();
        $availableMedia = $this->availableMedia();

        return view('admin.archives.edit', compact(
            'archive',
            'articles',
            'availableMedia'
        ));
    }

    public function update(Request $request, Archive $archive)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'archive_type' => [
                'required',
                Rule::in(['photo', 'document', 'map', 'newspaper', 'letter', 'other']),
            ],
            'description' => ['nullable', 'string'],
            'creator' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'max:255'],
            'archive_date' => ['nullable', 'date'],
            'date_precision' => [
                'required',
                Rule::in(['exact', 'year', 'estimated', 'unknown']),
            ],
            'date_note' => ['nullable', 'string', 'max:255'],
            'rights_statement' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'file_type' => ['nullable', Rule::in(['image', 'document'])],
            'files' => ['nullable', 'array'],
            'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'selected_media_ids' => ['nullable', 'array'],
            'selected_media_ids.*' => ['integer', 'distinct', 'exists:media,id'],
            'cover_file_index' => ['nullable', 'integer', 'min:0'],
            'cover_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string'],
            'existing_captions' => ['nullable', 'array'],
            'existing_captions.*' => ['nullable', 'string'],
            'remove_media' => ['nullable', 'array'],
            'remove_media.*' => ['integer'],
            'article_ids' => ['nullable', 'array'],
            'article_ids.*' => ['integer', 'exists:articles,id'],
        ]);

        $files = $request->file('files', []);
        $fileType = $validated['file_type'] ?? null;
        $coverIndex = $validated['cover_file_index'] ?? null;
        $coverMediaId = $validated['cover_media_id'] ?? null;

        $selectedMediaIds = array_map(
            'intval',
            $validated['selected_media_ids'] ?? []
        );

        $removeIds = array_map(
            'intval',
            $validated['remove_media'] ?? []
        );

        if (count($files) > 0 && !$fileType) {
            return back()
                ->withErrors(['file_type' => 'Pilih format file yang akan diunggah.'])
                ->withInput();
        }

        if ($coverIndex !== null && $coverMediaId !== null) {
            return back()
                ->withErrors(['cover_file_index' => 'Pilih satu sumber cover saja.'])
                ->withInput();
        }

        $selectedMedia = Media::whereIn('id', $selectedMediaIds)->get();

        foreach ($selectedMedia as $media) {
            if (!$this->isSupportedMedia($media)) {
                return back()
                    ->withErrors(['selected_media_ids' => 'Media yang dipilih harus berupa gambar atau PDF.'])
                    ->withInput();
            }
        }

        foreach ($removeIds as $mediaId) {
            $media = $archive->media()->whereKey($mediaId)->first();

            if (!$media) {
                return back()
                    ->withErrors(['remove_media' => 'Terdapat file yang tidak termasuk dalam arsip ini.'])
                    ->withInput();
            }
        }

        foreach ($files as $file) {
            $mimeType = $file->getMimeType();

            if ($fileType === 'image' && !$this->isImage($mimeType)) {
                return back()
                    ->withErrors(['files' => 'Format Gambar hanya menerima JPG, JPEG, PNG, dan WEBP.'])
                    ->withInput();
            }

            if ($fileType === 'document' && $mimeType !== 'application/pdf') {
                return back()
                    ->withErrors(['files' => 'Format Dokumen hanya menerima PDF.'])
                    ->withInput();
            }
        }

        if ($fileType === 'document' && $coverIndex !== null) {
            return back()
                ->withErrors(['cover_file_index' => 'Dokumen PDF tidak dapat dijadikan cover gambar.'])
                ->withInput();
        }

        if ($coverIndex !== null) {
            if (
                !isset($files[$coverIndex])
                || !$this->isImage($files[$coverIndex]->getMimeType())
            ) {
                return back()
                    ->withErrors(['cover_file_index' => 'File cover harus berupa gambar yang diunggah.'])
                    ->withInput();
            }
        }

        if ($coverMediaId !== null) {
            $selectedCover = Media::find($coverMediaId);

            $isAlreadyAttached = $archive->media()
                ->whereKey($coverMediaId)
                ->exists();

            $isSelectedForAttachment = in_array(
                (int) $coverMediaId,
                $selectedMediaIds,
                true
            );

            if (
                !$selectedCover
                || !$this->isImage($selectedCover->mime_type)
                || (!$isAlreadyAttached && !$isSelectedForAttachment)
                || in_array((int) $coverMediaId, $removeIds, true)
            ) {
                return back()
                    ->withErrors(['cover_media_id' => 'File cover tidak valid atau tidak dipilih untuk arsip ini.'])
                    ->withInput();
            }
        }

        $currentCover = $archive->media()
            ->wherePivot('role', 'cover')
            ->first();

        $coverWillBeReplaced = $coverIndex !== null || $coverMediaId !== null;

        if (
            $currentCover
            && in_array($currentCover->id, $removeIds, true)
            && !$coverWillBeReplaced
        ) {
            return back()
                ->withErrors(['cover_media_id' => 'Pilih cover pengganti sebelum menghapus cover saat ini.'])
                ->withInput();
        }

        $selectedImageExists = $selectedMedia->contains(
            fn ($media) => $this->isImage($media->mime_type)
        );

        $newImageExists = $fileType === 'image' && count($files) > 0;

        if (
            !$currentCover
            && ($selectedImageExists || $newImageExists)
            && !$coverWillBeReplaced
        ) {
            return back()
                ->withErrors(['cover_media_id' => 'Pilih salah satu gambar sebagai cover.'])
                ->withInput();
        }

        if (
            $currentCover
            && in_array($currentCover->id, $removeIds, true)
            && !$coverWillBeReplaced
        ) {
            return back()
                ->withErrors(['cover_media_id' => 'Pilih cover pengganti sebelum menghapus cover saat ini.'])
                ->withInput();
        }

        $storedPaths = [];
        $mediaToDelete = [];

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $archive,
                $files,
                $selectedMediaIds,
                $coverIndex,
                $coverMediaId,
                $removeIds,
                &$storedPaths,
                &$mediaToDelete
            ) {
                $archive->update([
                    'title' => $validated['title'],
                    'slug' => $this->resolveSlug(
                        $validated['slug'] ?: $validated['title'],
                        $archive->id
                    ),
                    'archive_type' => $validated['archive_type'],
                    'description' => $validated['description'] ?? null,
                    'creator' => $validated['creator'] ?? null,
                    'source' => $validated['source'] ?? null,
                    'archive_date' => $validated['archive_date'] ?? null,
                    'date_precision' => $validated['date_precision'],
                    'date_note' => $validated['date_note'] ?? null,
                    'rights_statement' => $validated['rights_statement'] ?? null,
                    'status' => $validated['status'],
                    'published_at' => $validated['status'] === 'published'
                        ? ($archive->published_at ?? now())
                        : null,
                ]);

                foreach ($validated['existing_captions'] ?? [] as $mediaId => $caption) {
                    $existingMedia = $archive->media()->whereKey($mediaId)->first();

                    if ($existingMedia && !in_array((int) $mediaId, $removeIds, true)) {
                        $archive->media()->updateExistingPivot($mediaId, [
                            'caption' => $caption,
                        ]);
                    }
                }

                foreach ($removeIds as $mediaId) {
                    $media = $archive->media()->whereKey($mediaId)->first();

                    if ($media) {
                        $archive->media()->detach($mediaId);
                        $mediaToDelete[] = $media;
                    }
                }

                foreach ($selectedMediaIds as $mediaId) {
                    if (!$archive->media()->whereKey($mediaId)->exists()) {
                        $archive->media()->attach($mediaId, [
                            'role' => 'file',
                            'sort_order' => $archive->media()->count(),
                            'caption' => null,
                        ]);
                    }
                }

                foreach ($files as $index => $file) {
                    $path = $file->store('archives/files', 'public');

                    if (!$path) {
                        throw new \RuntimeException('Gagal menyimpan file arsip.');
                    }

                    $storedPaths[] = $path;

                    $media = Media::create([
                        'uploaded_by' => $request->user()->id,
                        'disk' => 'public',
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size_bytes' => $file->getSize(),
                    ]);

                    $archive->media()->attach($media->id, [
                        'role' => 'file',
                        'sort_order' => $archive->media()->count(),
                        'caption' => $validated['captions'][$index] ?? null,
                    ]);

                    if ((string) $index === (string) $coverIndex) {
                        $coverMediaId = $media->id;
                    }
                }

                if ($coverMediaId !== null) {
                    $archive->media()
                        ->newPivotStatement()
                        ->where('archive_id', $archive->id)
                        ->update(['role' => 'file']);

                    $archive->media()->updateExistingPivot($coverMediaId, [
                        'role' => 'cover',
                    ]);
                }

                $archive->articles()->sync($validated['article_ids'] ?? []);
            });
        } catch (\Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        foreach ($mediaToDelete as $media) {
            $this->deleteMediaIfUnused($media);
        }

        return redirect()
            ->route('admin.archives.index')
            ->with('success', 'Arsip berhasil diperbarui.');
    }

    public function destroy(Archive $archive)
    {
        $mediaItems = $archive->media()->get();

        DB::transaction(function () use ($archive) {
            $archive->delete();
        });

        foreach ($mediaItems as $media) {
            $this->deleteMediaIfUnused($media);
        }

        return redirect()
            ->route('admin.archives.index')
            ->with('success', 'Arsip berhasil dihapus.');
    }

    private function availableMedia()
    {
        return Media::where(function ($query) {
            $query->where('mime_type', 'like', 'image/%')
                ->orWhere('mime_type', 'application/pdf');
        })
            ->latest()
            ->get();
    }

    private function isSupportedMedia(Media $media): bool
    {
        return $this->isImage($media->mime_type)
            || $media->mime_type === 'application/pdf';
    }

    private function resolveSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value);
        $baseSlug = $baseSlug !== '' ? Str::limit($baseSlug, 240, '') : 'arsip';
        $slug = $baseSlug;
        $counter = 1;

        while (
            Archive::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            ++$counter;
        }

        return $slug;
    }

    private function isImage(?string $mimeType): bool
    {
        return in_array($mimeType, [
            'image/jpeg',
            'image/png',
            'image/webp',
        ], true);
    }

    private function deleteMediaIfUnused(Media $media): void
    {
        $isUsedAsArticleCover = Article::where('cover_media_id', $media->id)->exists();

        $isUsedByArticle = DB::table('articles_media')
            ->where('media_id', $media->id)
            ->exists();

        $isUsedByArchive = DB::table('archives_media')
            ->where('media_id', $media->id)
            ->exists();

        if (!$isUsedAsArticleCover && !$isUsedByArticle && !$isUsedByArchive) {
            Storage::disk($media->disk)->delete($media->path);
            $media->delete();
        }
    }
}
