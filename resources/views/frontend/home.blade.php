@extends('layouts.frontend')

@section('title', 'Berita Terkini - NexusNews')

@section('content')

<section class="container" style="margin-top: 40px;">
    <div style="display: flex; gap: 40px;">
        
        <!-- Main Content -->
        <div style="flex: 3; min-width: 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: var(--border-glass); padding-bottom: 15px;">
                <h2 style="font-size: 1.8rem;"><span class="text-gradient">Berita</span> Terbaru</h2>
            </div>

            <!-- Slider Berita Terbaru -->
            @if($featuredArticles->count() > 0)
            <div class="swiper featuredSwiper" style="margin-bottom: 40px; border-radius: 16px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
                <div class="swiper-wrapper">
                    @foreach($featuredArticles as $article)
                    <div class="swiper-slide">
                        <div class="glass-card" style="display: flex; gap: 40px; padding: 30px; align-items: center; position: relative; overflow: hidden; margin: 0; border: none;">
                            <!-- decorative bg -->
                            <div style="position: absolute; right: -100px; top: -100px; width: 300px; height: 300px; background: var(--primary); filter: blur(100px); opacity: 0.2; border-radius: 50%;"></div>
                            
                            <div style="flex: 1;">
                                <a href="{{ $article->category ? route('category.show', $article->category->slug) : '#' }}"><span class="badge badge-breaking" style="margin-bottom: 20px;">{{ $article->category->name ?? 'Tanpa Kategori' }}</span></a>
                                <h1 class="hero-title" style="font-size: 2.2rem; margin-bottom: 20px; line-height: 1.2;">
                                    <a href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a>
                                </h1>
                                <p class="hero-subtitle" style="font-size: 1rem; margin-bottom: 25px; line-height: 1.6;">{{ \Illuminate\Support\Str::limit($article->excerpt, 100) }}</p>
                                
                                <div class="author-info">
                                    <div class="author-avatar" style="background-image: url('{{ $article->author->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($article->author->name).'&background=random' }}'); background-size: cover; width: 40px; height: 40px;"></div>
                                    <div>
                                        <a href="{{ route('author.show', $article->author->slug) }}" style="color: inherit; text-decoration: none;">
                                            <span style="font-weight: 600; font-size: 0.95rem; display: block;">{{ $article->author->name }}</span>
                                        </a>
                                        <span style="color: var(--text-muted); font-size: 0.85rem;">{{ $article->published_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                            <div style="flex: 1; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                                <img src="{{ $article->thumbnail ?? 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $article->title }}" style="width: 100%; height: 300px; object-fit: cover; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <!-- Add Pagination -->
                <div class="swiper-pagination"></div>
                <!-- Add Navigation -->
                <div class="swiper-button-next" style="color: white; background: rgba(0,0,0,0.2); backdrop-filter: blur(5px); padding: 20px; border-radius: 50%; transform: scale(0.6);"></div>
                <div class="swiper-button-prev" style="color: white; background: rgba(0,0,0,0.2); backdrop-filter: blur(5px); padding: 20px; border-radius: 50%; transform: scale(0.6);"></div>
            </div>
            @endif
            
            <div class="article-grid" style="margin-top: 0;">
                @foreach($latestArticles as $article)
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
                <h3 style="margin-bottom: 20px; font-size: 1.2rem; border-bottom: var(--border-glass); padding-bottom: 10px;">Kategori Populer</h3>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 15px;">
                    @foreach($categories as $cat)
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
            
            <div class="glass-card" style="padding: 24px; margin-top: 30px; background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(59, 130, 246, 0.1)); border-color: rgba(139, 92, 246, 0.3);">
                <h3 style="margin-bottom: 15px; font-size: 1.2rem;">Berlangganan Newsletter</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px;">Dapatkan berita teknologi terbaru langsung ke inbox Anda setiap minggu.</p>
                <form>
                    <input type="email" class="form-control" placeholder="Email Address" style="margin-bottom: 15px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Subscribe</button>
                </form>
            </div>
            
        </aside>

    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var swiper = new Swiper(".featuredSwiper", {
            spaceBetween: 0,
            effect: "fade",
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
        });
    });
</script>
@endpush
