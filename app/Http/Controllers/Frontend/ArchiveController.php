<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use Illuminate\View\View;

class ArchiveController extends Controller
{
    public function index(): View
    {
        $archives = Archive::query()
            ->with(['media' => function ($query) {
                $query->wherePivot('role', 'cover')
                    ->orderByPivot('sort_order');
            }])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->paginate(12);

        return view('public.archive.index', compact('archives'));
    }

    public function show(string $slug): View
    {
        $archive = Archive::query()
            ->with([
                'media' => function ($query) {
                    $query->orderByPivot('sort_order');
                },
                'articles' => function ($query) {
                    $query->with('category')
                        ->where('status', 'published')
                        ->whereNotNull('published_at')
                        ->orderByDesc('published_at');
                },
            ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->firstOrFail();

        return view('public.archive.show', compact('archive'));
    }
}
