<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use App\Models\Comment;

class ArticleController extends Controller
{
    public function show($slug)
    {
        $article = Article::with(['author', 'category', 'tags', 'comments' => function($query) {
            $query->where('status', 'approved')->whereNull('parent_id')->with('replies');
        }])->where('slug', $slug)->published()->firstOrFail();

        // Increment views
        $article->increment('views');

        $relatedArticles = Article::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->published()
            ->take(3)
            ->get();

        $ads = Advertisement::active()->get()->groupBy('position');

        return view('frontend.article', compact('article', 'relatedArticles', 'ads'));
    }

    public function comment(Request $request, Article $article)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'content' => 'required|string',
        ]);

        $article->comments()->create([
            'name' => $request->name,
            'email' => $request->email,
            'content' => $request->content,
            'ip_address' => $request->ip(),
            'status' => 'pending', // Auto pending for moderation
            'parent_id' => $request->parent_id,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim dan menunggu moderasi.');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $articles = Article::with(['author', 'category'])
            ->published()
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%");
            })
            ->latest('published_at')
            ->paginate(9);

        // Append search query to pagination links
        $articles->appends(['q' => $query]);
            
        $ads = Advertisement::active()->get()->groupBy('position');

        return view('frontend.search', compact('articles', 'query', 'ads'));
    }
}
