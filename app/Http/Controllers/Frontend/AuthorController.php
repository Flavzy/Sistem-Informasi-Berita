<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Advertisement;

class AuthorController extends Controller
{
    public function show($slug)
    {
        $author = Author::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        $articles = $author->articles()
            ->with('category')
            ->published()
            ->latest('published_at')
            ->paginate(9);
            
        $ads = Advertisement::active()->get()->groupBy('position');

        return view('frontend.author', compact('author', 'articles', 'ads'));
    }
}
