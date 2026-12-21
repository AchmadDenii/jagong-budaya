<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\Article;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $articles = Article::query()
            ->with(['category', 'coverMedia'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        $archives = Archive::query()
            ->with(['media' => function ($query) {
                $query->wherePivot('role', 'cover')
                    ->orderByPivot('sort_order');
            }])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        return view('public.home', compact(
            'categories',
            'articles',
            'archives'
        ));
    }
}
