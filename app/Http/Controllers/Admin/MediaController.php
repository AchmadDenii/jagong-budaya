<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Media::with('uploader');

        if ($request->filled('q')) {
            $search = $request->input('q');

            $query->where('original_name', 'like', "%{$search}%");
        }

        if ($request->input('type') === 'image') {
            $query->where('mime_type', 'like', 'image/%');
        } elseif ($request->input('type') === 'document') {
            $query->where('mime_type', 'application/pdf');
        }

        $media = $query->latest()->paginate(24)->withQueryString();

        return view('admin.media.index', compact('media'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:5120',
            ],
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use ($request, $validated, &$storedPaths) {
                foreach ($validated['files'] as $file) {
                    $path = $file->store('media/library', 'public');

                    if (!$path) {
                        throw new \RuntimeException('Gagal menyimpan file media.');
                    }

                    $storedPaths[] = $path;

                    Media::create([
                        'uploaded_by' => $request->user()->id,
                        'disk' => 'public',
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size_bytes' => $file->getSize(),
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.media.index')
            ->with('status', 'Media berhasil diunggah.');
    }

    public function show(Media $medium): View
    {
        $medium->load([
            'uploader',
            'articles.category',
            'archives',
        ]);

        $coverArticles = Article::with('category')
            ->where('cover_media_id', $medium->id)
            ->get();

        return view('admin.media.show', [
            'media' => $medium,
            'coverArticles' => $coverArticles,
        ]);
    }

    public function update(Request $request, Media $medium): RedirectResponse
    {
        $validated = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:2000'],
        ]);

        $medium->update([
            'alt_text' => $validated['alt_text'] ?? null,
        ]);

        return redirect()
            ->route('admin.media.show', $medium)
            ->with('status', 'Informasi media berhasil diperbarui.');
    }

    public function destroy(Media $medium): RedirectResponse
    {
        $isUsedAsArticleCover = Article::where('cover_media_id', $medium->id)
            ->exists();

        $isUsedInArticleGallery = DB::table('articles_media')
            ->where('media_id', $medium->id)
            ->exists();

        $isUsedInArchive = DB::table('archives_media')
            ->where('media_id', $medium->id)
            ->exists();

        if ($isUsedAsArticleCover || $isUsedInArticleGallery || $isUsedInArchive) {
            return redirect()
                ->route('admin.media.show', $medium)
                ->withErrors([
                    'media' => 'Media tidak dapat dihapus karena masih digunakan oleh artikel atau arsip.',
                ]);
        }

        Storage::disk($medium->disk)->delete($medium->path);
        $medium->delete();

        return redirect()
            ->route('admin.media.index')
            ->with('status', 'Media berhasil dihapus.');
    }
}
