@extends('layouts.frontend')

@section('title', $article->title . ' - NexusNews')
@section('meta_description', $article->excerpt)

@section('content')

<div class="container" style="margin-top: 40px;">
    <div style="display: flex; gap: 40px;">
        
        <!-- Main Article -->
        <article style="flex: 3; background: var(--bg-card); padding: 40px; border-radius: 16px; border: var(--border-glass);">
            
            <div style="margin-bottom: 30px;">
                <a href="{{ $article->category ? route('category.show', $article->category->slug) : '#' }}"><span class="badge badge-primary" style="margin-bottom: 15px; display: inline-block;">{{ $article->category->name ?? 'Tanpa Kategori' }}</span></a>
                <h1 style="font-size: 2.8rem; margin-bottom: 20px; line-height: 1.3;">{{ $article->title }}</h1>
                
                <div style="display: flex; align-items: center; justify-content: space-between; border-top: var(--border-glass); border-bottom: var(--border-glass); padding: 15px 0;">
                    <a href="{{ route('author.show', $article->author->slug) }}" class="author-info" style="margin: 0; color: inherit; text-decoration: none; display: flex; align-items: center; gap: 15px;">
                        <div class="author-avatar" style="width: 45px; height: 45px; background-image: url('{{ $article->author->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($article->author->name).'&background=random' }}'); background-size: cover; border-radius: 50%;"></div>
                        <div>
                            <span style="font-weight: 600; font-size: 1rem; display: block; transition: color 0.3s;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color=''">{{ $article->author->name }}</span>
                            <span style="color: var(--text-muted); font-size: 0.85rem;">{{ $article->author->position ?? 'Reporter' }}</span>
                        </div>
                    </a>
                    <div style="display: flex; gap: 20px; color: var(--text-muted); font-size: 0.9rem;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            {{ $article->published_at->format('d M Y, H:i') }}
                        </span>
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            {{ $article->views }} views
                        </span>
                    </div>
                </div>
            </div>

            <div style="width: 100%; height: 450px; border-radius: 12px; overflow: hidden; margin-bottom: 40px; border: var(--border-glass);">
                <img src="{{ $article->thumbnail ?? 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $article->title }}" style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <!-- Article Content -->
            <div class="article-body" style="font-size: 1.1rem; line-height: 1.8; color: #e2e8f0; margin-bottom: 40px;">
                {!! $article->content !!}
            </div>

            <!-- Tags -->
            @if($article->tags->count() > 0)
            <div style="display: flex; gap: 10px; margin-bottom: 40px; flex-wrap: wrap;">
                <span style="font-weight: 600; margin-right: 10px; color: var(--text-muted);">Tags:</span>
                @foreach($article->tags as $tag)
                    <span class="badge" style="background: rgba(255,255,255,0.05); border: var(--border-glass);">#{{ $tag->name }}</span>
                @endforeach
            </div>
            @endif

            <!-- Comments Section -->
            <div style="border-top: var(--border-glass); padding-top: 40px;">
                <h3 style="font-size: 1.5rem; margin-bottom: 30px;">Komentar ({{ $article->comments->count() }})</h3>
                
                @if(session('success'))
                    <div style="background: rgba(16, 185, 129, 0.2); border: 1px solid #10b981; color: #10b981; padding: 15px; border-radius: 8px; margin-bottom: 30px;">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Comment Form -->
                <div class="glass-card" style="padding: 24px; margin-bottom: 40px; background: rgba(0,0,0,0.2);">
                    <h4 style="margin-bottom: 20px;">Tinggalkan Komentar</h4>
                    <form action="{{ route('article.comment', $article->id) }}" method="POST">
                        @csrf
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label class="form-label">Nama</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Komentar</label>
                            <textarea name="content" class="form-control" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Komentar</button>
                    </form>
                </div>

                <!-- Comment List -->
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    @foreach($article->comments as $comment)
                    <div style="display: flex; gap: 20px; padding: 20px; background: rgba(255,255,255,0.02); border-radius: 12px; border: var(--border-glass);">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--grad-primary); flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                            {{ substr($comment->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 5px;">
                                <span style="font-weight: 600;">{{ $comment->name }}</span>
                                <span style="font-size: 0.8rem; color: var(--text-muted);">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p style="color: #cbd5e1;">{{ $comment->content }}</p>
                        </div>
                    </div>
                    @endforeach
                    @if($article->comments->count() == 0)
                        <p style="color: var(--text-muted); text-align: center; padding: 20px;">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                    @endif
                </div>
            </div>

        </article>

        <!-- Sidebar -->
        <aside style="flex: 1;">
            
            <!-- Sidebar Ad -->
            @if(isset($ads['sidebar']) && $ads['sidebar']->count() > 0)
            <div class="ad-sidebar ad-banner" style="margin-top: 0; margin-bottom: 30px;">
                <img src="{{ $ads['sidebar']->first()->image }}" alt="Advertisement" style="width:100%; height:100%; object-fit:cover;">
            </div>
            @endif
            
            <div class="glass-card" style="padding: 24px; position: sticky; top: 100px;">
                <h3 style="margin-bottom: 20px; font-size: 1.2rem; border-bottom: var(--border-glass); padding-bottom: 10px;">Berita Terkait</h3>
                
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    @foreach($relatedArticles as $related)
                    <a href="{{ route('article.show', $related->slug) }}" style="display: flex; gap: 15px; group">
                        <img src="{{ $related->thumbnail ?? 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=150&auto=format&fit=crop' }}" alt="" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                        <div>
                            <h4 style="font-size: 1rem; line-height: 1.4; margin-bottom: 5px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color 0.3s;" onmouseover="this.style.color='var(--primary-light)'" onmouseout="this.style.color=''">{{ $related->title }}</h4>
                            <span style="font-size: 0.8rem; color: var(--text-muted);">{{ $related->published_at->format('d M Y') }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            
        </aside>

    </div>
</div>

@endsection
