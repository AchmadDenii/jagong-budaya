<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'articles' => Article::count(),
            'published_articles' => Article::where('status', 'published')->count(),
            'draft_articles' => Article::where('status', 'draft')->count(),
            'archives' => Archive::count(),
            'categories' => Category::where('is_active', true)->count(),
            'media' => Media::count(),
        ];

        $recentArticles = Article::with('category')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentArticles'));
    }
}
