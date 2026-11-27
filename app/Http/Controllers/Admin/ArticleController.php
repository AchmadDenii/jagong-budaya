<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Article::with(['category', 'author', 'coverMedia'])
            ->withCount('media');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if (in_array($request->status, ['draft', 'published'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $articles = $query
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.articles.index', compact('articles', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $availableMedia = $this->availableCoverMedia();

        return view('admin.articles.create', compact('categories', 'availableMedia'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(
                    fn ($query) => $query->where('is_active', true)
                ),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:articles,slug'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'historical_date_label' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'cover_media_id' => [
                'nullable',
                'integer',
                Rule::exists('media', 'id')->where(
                    fn ($query) => $query->where('mime_type', 'like', 'image/%')
                ),
            ],
            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $cover = $request->file('cover');
        $selectedMediaId = $validated['cover_media_id'] ?? null;

        unset($validated['cover'], $validated['cover_media_id']);

        $coverPath = $cover?->store('articles/covers', 'public');

        if ($cover && !$coverPath) {
            throw new \RuntimeException('Gagal menyimpan gambar cover artikel.');
        }

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $cover,
                $coverPath,
                $selectedMediaId
            ) {
                $validated['created_by'] = $request->user()->id;
                $validated['slug'] = $this->resolveSlug(
                    $validated['slug'] ?? null,
                    $validated['title']
                );
                $validated['published_at'] = $validated['status'] === 'published'
                    ? now()
                    : null;

                if ($selectedMediaId) {
                    $validated['cover_media_id'] = $selectedMediaId;
                }

                if ($cover && $coverPath) {
                    $media = Media::create([
                        'uploaded_by' => $request->user()->id,
                        'disk' => 'public',
                        'path' => $coverPath,
                        'original_name' => $cover->getClientOriginalName(),
                        'mime_type' => $cover->getMimeType(),
                        'size_bytes' => $cover->getSize(),
                    ]);

                    $validated['cover_media_id'] = $media->id;
                }

                Article::create($validated);
            });
        } catch (\Throwable $exception) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        $categories = Category::where('is_active', true)
            ->orWhere('id', $article->category_id)
            ->orderBy('name')
            ->get();

        $article->load('coverMedia');

        $availableMedia = $this->availableCoverMedia();

        return view('admin.articles.edit', compact(
            'article',
            'categories',
            'availableMedia'
        ));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(
                    fn ($query) => $query
                        ->where('is_active', true)
                        ->orWhere('id', $article->category_id)
                ),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('articles', 'slug')->ignore($article->id),
            ],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'historical_date_label' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'cover_media_id' => [
                'nullable',
                'integer',
                Rule::exists('media', 'id')->where(
                    fn ($query) => $query->where('mime_type', 'like', 'image/%')
                ),
            ],
            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $cover = $request->file('cover');
        $selectedMediaId = $validated['cover_media_id'] ?? null;

        unset($validated['cover'], $validated['cover_media_id']);

        $oldCoverId = $article->cover_media_id;
        $coverPath = $cover?->store('articles/covers', 'public');

        if ($cover && !$coverPath) {
            throw new \RuntimeException('Gagal menyimpan gambar cover artikel.');
        }

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $article,
                $cover,
                $coverPath,
                $selectedMediaId
            ) {
                $validated['slug'] = $this->resolveSlug(
                    $validated['slug'] ?? null,
                    $validated['title'],
                    $article->id
                );

                $validated['published_at'] = $validated['status'] === 'published'
                    ? ($article->published_at ?? now())
                    : null;

                if ($selectedMediaId) {
                    $validated['cover_media_id'] = $selectedMediaId;
                }

                if ($cover && $coverPath) {
                    $media = Media::create([
                        'uploaded_by' => $request->user()->id,
                        'disk' => 'public',
                        'path' => $coverPath,
                        'original_name' => $cover->getClientOriginalName(),
                        'mime_type' => $cover->getMimeType(),
                        'size_bytes' => $cover->getSize(),
                    ]);

                    $validated['cover_media_id'] = $media->id;
                }

                $article->update($validated);
            });
        } catch (\Throwable $exception) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }

            throw $exception;
        }

        if ($article->fresh()->cover_media_id !== $oldCoverId && $oldCoverId) {
            $this->deleteMediaIfUnused($oldCoverId);
        }

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $mediaIds = $article->media()->pluck('media.id')->all();

        if ($article->cover_media_id) {
            $mediaIds[] = $article->cover_media_id;
        }

        $article->delete();

        foreach (array_unique($mediaIds) as $mediaId) {
            $this->deleteMediaIfUnused($mediaId);
        }

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil dihapus.');
    }

    private function availableCoverMedia()
    {
        return Media::where('mime_type', 'like', 'image/%')
            ->latest()
            ->get();
    }

    private function resolveSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $slug = filled($slug) ? Str::slug($slug) : Str::slug($title);
        $slug = substr($slug, 0, 240);
        $slug = $slug !== '' ? $slug : 'artikel';

        $originalSlug = $slug;
        $counter = 2;

        while (
            Article::where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug.'-'.$counter;
            ++$counter;
        }

        return $slug;
    }

    private function deleteMediaIfUnused(int $mediaId): void
    {
        $isUsedAsCover = DB::table('articles')
            ->where('cover_media_id', $mediaId)
            ->exists();

        $isUsedInArticleGallery = DB::table('articles_media')
            ->where('media_id', $mediaId)
            ->exists();

        $isUsedInArchive = DB::table('archives_media')
            ->where('media_id', $mediaId)
            ->exists();

        if ($isUsedAsCover || $isUsedInArticleGallery || $isUsedInArchive) {
            return;
        }

        $media = Media::find($mediaId);

        if (!$media) {
            return;
        }

        Storage::disk($media->disk)->delete($media->path);
        $media->delete();
    }
}
