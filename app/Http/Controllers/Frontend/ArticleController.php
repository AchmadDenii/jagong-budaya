<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $articlesQuery = Article::query()
            ->with(['category', 'coverMedia'])
            ->where('status', 'published')
            ->whereNotNull('published_at');

        if ($search !== '') {
            $articlesQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $articles = $articlesQuery
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.articles.index', compact('articles', 'search'));
    }

    public function show(string $slug): View
    {
        $article = Article::query()
            ->with([
                'category',
                'coverMedia',
                'archives' => function ($query) {
                    $query
                        ->where('status', 'published')
                        ->whereNotNull('published_at')
                        ->with([
                            'media' => function ($mediaQuery) {
                                $mediaQuery
                                    ->wherePivot('role', 'cover')
                                    ->orderByPivot('sort_order');
                            },
                        ]);
                },
            ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->firstOrFail();

        return view('public.articles.show', compact('article'));
    }
}
