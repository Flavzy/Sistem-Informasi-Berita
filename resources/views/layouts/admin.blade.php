<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - Portal Berita CMS')</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Icons (Lucide) -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="nav-brand text-gradient">NEXUS<span style="color: white; font-weight: 300;">CMS</span></a>
                <div style="margin-top: 15px; display: flex; align-items: center; gap: 10px;">
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--grad-primary); display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem;">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div style="font-size: 0.9rem; font-weight: 600;">{{ auth()->user()->name }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Administrator</div>
                    </div>
                </div>
            </div>
            
            <ul class="sidebar-menu">
                <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard" style="width: 18px;"></i> Dashboard</a></li>
                <li><a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}"><i data-lucide="file-text" style="width: 18px;"></i> Artikel</a></li>
                <li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i data-lucide="layers" style="width: 18px;"></i> Kategori</a></li>
                <li><a href="{{ route('admin.authors.index') }}" class="{{ request()->routeIs('admin.authors.*') ? 'active' : '' }}"><i data-lucide="users" style="width: 18px;"></i> Penulis</a></li>
                <li><a href="{{ route('admin.comments.index') }}" class="{{ request()->routeIs('admin.comments.*') ? 'active' : '' }}"><i data-lucide="message-square" style="width: 18px;"></i> Komentar</a></li>
                <li><a href="{{ route('admin.advertisements.index') }}" class="{{ request()->routeIs('admin.advertisements.*') ? 'active' : '' }}"><i data-lucide="monitor-play" style="width: 18px;"></i> Iklan</a></li>
                
                <li style="margin-top: 40px;">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="background: none; border: none; width: 100%; text-align: left; padding: 0; cursor: pointer;">
                            <a style="color: #f43f5e;"><i data-lucide="log-out" style="width: 18px;"></i> Logout</a>
                        </button>
                    </form>
                </li>
                <li><a href="{{ route('home') }}" target="_blank" style="margin-top: 10px;"><i data-lucide="external-link" style="width: 18px;"></i> Buka Website</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <h1 style="font-size: 1.8rem;">@yield('header_title', 'Dashboard')</h1>
                    <p style="color: var(--text-muted);">@yield('header_subtitle', 'Selamat datang di panel administrasi.')</p>
                </div>
                <div>
                    @yield('header_actions')
                </div>
            </header>
            
            @if(session('success'))
                <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981; padding: 15px 20px; border-radius: 8px; margin-bottom: 30px; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="check-circle" style="width: 20px;"></i>
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
            
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
