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
        $featuredArticle = Article::with(['author', 'category'])
            ->published()
            ->where('is_featured', true)
            ->latest('published_at')
            ->first();

        $latestArticles = Article::with(['author', 'category'])
            ->published()
            ->when($featuredArticle, function ($query) use ($featuredArticle) {
                return $query->where('id', '!=', $featuredArticle->id);
            })
            ->latest('published_at')
            ->take(6)
            ->get();

        $categories = Category::where('is_active', true)->get();
        
        $ads = Advertisement::active()->get()->groupBy('position');

        return view('frontend.home', compact('featuredArticle', 'latestArticles', 'categories', 'ads'));
    }
}
