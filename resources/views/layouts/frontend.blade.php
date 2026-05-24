<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Berita CMS')</title>
    <meta name="description" content="@yield('meta_description', 'Portal Berita Terkini dan Terpercaya')">
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <!-- AlpineJS for interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>
    
    <!-- Navbar -->
    <nav class="navbar" x-data="{ mobileMenuOpen: false }">
        <div class="container">
            <a href="{{ route('home') }}" class="nav-brand text-gradient">NEXUS<span style="color: white; font-weight: 300;">NEWS</span></a>
            
            <ul class="nav-links" :class="{'open': mobileMenuOpen}">
                <li><a href="{{ route('home') }}" class="active">Home</a></li>
                @foreach(\App\Models\Category::where('is_active', true)->take(5)->get() as $cat)
                    <li><a href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a></li>
                @endforeach
            </ul>

            <div style="display: flex; gap: 15px; align-items: center;">
                <form action="{{ route('article.search') }}" method="GET" style="display: flex;">
                    <input type="text" name="q" placeholder="Cari berita..." class="form-control" style="padding: 8px 15px; border-radius: 20px 0 0 20px; border-right: none; font-size: 0.9rem;" value="{{ request('q') }}">
                    <button type="submit" class="btn btn-primary" style="border-radius: 0 20px 20px 0; padding: 8px 15px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </button>
                </form>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-glass">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Header Ad Slot -->
    @if(isset($ads['header']) && $ads['header']->count() > 0)
        <div class="container">
            <div class="ad-leaderboard ad-banner">
                <img src="{{ $ads['header']->first()->image }}" alt="Advertisement" style="width:100%; height:100%; object-fit:cover; border-radius:8px;">
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer style="margin-top: 80px; padding: 60px 0 20px; background: rgba(15, 16, 21, 0.95); border-top: var(--border-glass);">
        <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; margin-bottom: 40px;">
            <div>
                <a href="{{ route('home') }}" class="nav-brand text-gradient" style="margin-bottom: 20px; display: inline-block;">NEXUS<span style="color: white; font-weight: 300;">NEWS</span></a>
                <p style="color: var(--text-muted); font-size: 0.95rem;">Membawa berita masa depan dengan kecepatan dan akurasi tinggi.</p>
            </div>
            <div>
                <h4 style="margin-bottom: 20px;">Kategori</h4>
                <ul style="list-style: none; color: var(--text-muted); display: flex; flex-direction: column; gap: 10px;">
                    @foreach(\App\Models\Category::where('is_active', true)->take(4)->get() as $cat)
                        <li><a href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4 style="margin-bottom: 20px;">Hubungi Kami</h4>
                <p style="color: var(--text-muted); font-size: 0.95rem;">redaksi@nexusnews.com</p>
                <p style="color: var(--text-muted); font-size: 0.95rem;">+62 811 2233 4455</p>
            </div>
        </div>
        <div class="container" style="border-top: var(--border-glass); padding-top: 20px; text-align: center; color: var(--text-muted); font-size: 0.85rem;">
            &copy; {{ date('Y') }} NexusNews. All rights reserved. Built with Laravel.
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
