@extends('layouts.frontend')

@section('title', 'Penulis: ' . $author->name . ' - NexusNews')

@section('content')

<section class="container" style="margin-top: 40px;">
    
    <div class="glass-card" style="margin-bottom: 40px; padding: 40px; display: flex; gap: 30px; align-items: center;">
        <div style="width: 120px; height: 120px; border-radius: 50%; background-image: url('{{ $author->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($author->name).'&background=random' }}'); background-size: cover; background-position: center; flex-shrink: 0; border: 4px solid rgba(255,255,255,0.1);"></div>
        <div>
            <h1 style="font-size: 2rem; margin-bottom: 5px;">{{ $author->name }}</h1>
            <p style="color: var(--primary); font-weight: 500; margin-bottom: 15px;">{{ $author->position ?? 'Penulis' }}</p>
            @if($author->bio)
                <p style="color: var(--text-muted); line-height: 1.6; max-width: 800px;">{{ $author->bio }}</p>
            @endif
        </div>
    </div>

    <div style="display: flex; gap: 40px;">
        
        <!-- Main Content -->
        <div style="flex: 3;">
            <div style="margin-bottom: 30px; border-bottom: var(--border-glass); padding-bottom: 15px;">
                <h2 style="font-size: 1.5rem;">Artikel oleh <span class="text-gradient">{{ $author->name }}</span></h2>
            </div>
            
            @if($articles->count() > 0)
                <div class="article-grid" style="margin-top: 0;">
                    @foreach($articles as $article)
                    <div class="glass-card article-card">
                        <a href="{{ route('article.show', $article->slug) }}" class="img-wrapper">
                            <span class="badge badge-primary" style="position: absolute; top: 15px; left: 15px; z-index: 10; background: rgba(15,16,21,0.7); backdrop-filter: blur(5px);">{{ $article->category->name ?? 'Tanpa Kategori' }}</span>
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
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div style="margin-top: 40px; display: flex; justify-content: center;">
                    {{ $articles->links() }}
                </div>
            @else
                <div class="glass-card" style="padding: 40px; text-align: center;">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="1" style="margin-bottom: 20px;"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                    <h3 style="margin-bottom: 10px;">Belum Ada Berita</h3>
                    <p style="color: var(--text-muted);">Penulis ini belum mempublikasikan berita apapun.</p>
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
        </aside>

    </div>
</section>

@endsection
