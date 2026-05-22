<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_articles' => Article::count(),
            'total_views' => Article::sum('views'),
            'pending_comments' => Comment::where('status', 'pending')->count(),
            'total_categories' => Category::count(),
        ];

        $recentArticles = Article::with(['author', 'category'])->latest()->take(5)->get();
        $recentComments = Comment::with('article')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentArticles', 'recentComments'));
    }
}
