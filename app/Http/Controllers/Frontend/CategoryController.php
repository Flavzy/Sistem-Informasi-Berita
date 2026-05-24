<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Advertisement;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        $articles = $category->articles()
            ->with('author')
            ->published()
            ->latest('published_at')
            ->paginate(9);
            
        $ads = Advertisement::active()->get()->groupBy('position');

        return view('frontend.category', compact('category', 'articles', 'ads'));
    }
}
