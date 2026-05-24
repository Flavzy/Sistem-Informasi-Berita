<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Advertisement;

class HomeController extends Controller
{
    public function index()
    {
        $featuredArticles = Article::with(['author', 'category'])
            ->published()
            ->latest('published_at')
            ->take(5)
            ->get();

        $featuredIds = $featuredArticles->pluck('id')->toArray();

        $latestArticles = Article::with(['author', 'category'])
            ->published()
            ->when(!empty($featuredIds), function ($query) use ($featuredIds) {
                return $query->whereNotIn('id', $featuredIds);
            })
            ->latest('published_at')
            ->take(6)
            ->get();

        $categories = Category::where('is_active', true)->get();
        
        $ads = Advertisement::active()->get()->groupBy('position');

        return view('frontend.home', compact('featuredArticles', 'latestArticles', 'categories', 'ads'));
    }
}
