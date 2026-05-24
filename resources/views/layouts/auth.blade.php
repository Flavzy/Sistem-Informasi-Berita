<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login - Portal Berita CMS')</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-image: 
                radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.2) 0%, transparent 60%),
                url('https://images.unsplash.com/photo-1550439062-609e1531270e?q=80&w=2000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }
        
        .auth-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 16, 21, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            z-index: 0;
        }

        
        .auth-container {
            width: 100%;
            max-width: 450px;
            z-index: 1;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="auth-overlay"></div>
    
    <div class="auth-container">
        <div style="text-align: center; margin-bottom: 30px;">
            <a href="{{ route('home') }}" class="nav-brand text-gradient" style="font-size: 2.5rem;">NEXUS<span style="color: white; font-weight: 300;">NEWS</span></a>
            <p style="color: var(--text-muted); margin-top: 10px;">CMS Administration Panel</p>
        </div>
        
        @yield('content')
    </div>
</body>
</html>
