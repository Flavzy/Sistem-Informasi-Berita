@extends('layouts.frontend')

@section('title', 'Kategori: ' . $category->name . ' - NexusNews')

@section('content')

<section class="container" style="margin-top: 40px;">
    
    <div style="margin-bottom: 30px; text-align: center; padding: 40px 20px; background: rgba(255,255,255,0.02); border-radius: 12px; border: var(--border-glass);">
        <h1 style="font-size: 2.5rem; margin-bottom: 10px;">
            <span style="font-size: 2rem; margin-right: 10px;">{{ $category->icon }}</span> 
            Kategori: <span class="text-gradient">{{ $category->name }}</span>
        </h1>
        @if($category->description)
            <p style="color: var(--text-muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto;">{{ $category->description }}</p>
        @endif
    </div>

    <div style="display: flex; gap: 40px;">
        
        <!-- Main Content -->
        <div style="flex: 3;">
            
            @if($articles->count() > 0)
                <div class="article-grid" style="margin-top: 0;">
                    @foreach($articles as $article)
                    <div class="glass-card article-card">
                        <a href="{{ route('article.show', $article->slug) }}" class="img-wrapper">
                            <span class="badge badge-primary" style="position: absolute; top: 15px; left: 15px; z-index: 10; background: rgba(15,16,21,0.7); backdrop-filter: blur(5px);">{{ $category->name }}</span>
                            <img src="{{ $article->thumbnail ?? 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=400&auto=format&fit=crop' }}" alt="{{ $article->title }}">
                        </a>
                        <div class="content">
                            <div class="article-meta">
                                <span>{{ $article->published_at->format('d M Y') }}</span>
                                <span style="display: flex; align-items: center; gap: 5px;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    {{ $article->views }}
                                </span>
                            </div>
                            <h3 class="article-title">
                                <a href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a>
                            </h3>
                            <p class="article-excerpt">{{ $article->excerpt }}</p>
                            
                            <div class="author-info">
                                <a href="{{ route('author.show', $article->author->slug) }}" style="display: flex; align-items: center; gap: 10px; color: inherit; text-decoration: none;">
                                    <div class="author-avatar" style="background-image: url('{{ $article->author->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($article->author->name).'&background=random' }}'); background-size: cover;"></div>
                                    <span style="font-weight: 500; font-size: 0.9rem;">{{ $article->author->name }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div style="margin-top: 40px; display: flex; justify-content: center;">
                    {{ $articles->links() }}
                </div>
            @else
                <div class="glass-card" style="padding: 40px; text-align: center;">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="1" style="margin-bottom: 20px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                    <h3 style="margin-bottom: 10px;">Belum Ada Berita</h3>
                    <p style="color: var(--text-muted);">Belum ada berita yang dipublikasikan dalam kategori ini.</p>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <aside style="flex: 1;">
            <!-- Sidebar Ad -->
            @if(isset($ads['sidebar']) && $ads['sidebar']->count() > 0)
            <div class="ad-sidebar ad-banner" style="margin-top: 0; margin-bottom: 30px;">
                <img src="{{ $ads['sidebar']->first()->image }}" alt="Advertisement" style="width:100%; height:100%; object-fit:cover;">
            </div>
            @endif
            
            <div class="glass-card" style="padding: 24px;">
                <h3 style="margin-bottom: 20px; font-size: 1.2rem; border-bottom: var(--border-glass); padding-bottom: 10px;">Kategori Lainnya</h3>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 15px;">
                    @foreach(\App\Models\Category::where('is_active', true)->where('id', '!=', $category->id)->take(5)->get() as $cat)
                    <li>
                        <a href="{{ route('category.show', $cat->slug) }}" style="display: flex; justify-content: space-between; align-items: center; padding: 10px 15px; border-radius: 8px; background: rgba(255,255,255,0.02); border: 1px solid transparent; transition: all 0.3s;">
                            <span style="display: flex; align-items: center; gap: 10px;">
                                <span>{{ $cat->icon }}</span> {{ $cat->name }}
                            </span>
                            <span class="badge badge-primary">{{ $cat->articles()->count() }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </aside>

    </div>
</section>

@endsection
