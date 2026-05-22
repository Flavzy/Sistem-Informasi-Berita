@extends('layouts.admin')

@section('title', 'Dashboard - NexusCMS')
@section('header_title', 'Dashboard Overview')

@section('header_actions')
    <a href="#" class="btn btn-primary"><i data-lucide="plus" style="width: 18px; margin-right: 8px;"></i> Tulis Artikel</a>
@endsection

@section('content')

<div class="stat-grid">
    <div class="glass-card stat-card">
        <div class="stat-icon" style="color: var(--primary-light); background: rgba(139, 92, 246, 0.1);">
            <i data-lucide="file-text"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $stats['total_articles'] }}</h3>
            <p>Total Artikel</p>
        </div>
    </div>
    
    <div class="glass-card stat-card">
        <div class="stat-icon" style="color: #60a5fa; background: rgba(59, 130, 246, 0.1);">
            <i data-lucide="eye"></i>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($stats['total_views']) }}</h3>
            <p>Total Views</p>
        </div>
    </div>
    
    <div class="glass-card stat-card">
        <div class="stat-icon" style="color: #f43f5e; background: rgba(244, 63, 94, 0.1);">
            <i data-lucide="message-square"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $stats['pending_comments'] }}</h3>
            <p>Komentar Pending</p>
        </div>
    </div>
    
    <div class="glass-card stat-card">
        <div class="stat-icon" style="color: #10b981; background: rgba(16, 185, 129, 0.1);">
            <i data-lucide="layers"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $stats['total_categories'] }}</h3>
            <p>Kategori Aktif</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
    
    <!-- Recent Articles -->
    <div class="glass-card" style="padding: 0; overflow: hidden;">
        <div style="padding: 24px; border-bottom: var(--border-glass); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 1.2rem;">Artikel Terbaru</h3>
            <a href="#" style="color: var(--primary-light); font-size: 0.9rem;">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentArticles as $article)
                    <tr>
                        <td style="max-width: 250px;">
                            <div style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $article->title }}
                            </div>
                        </td>
                        <td><span class="badge" style="background: rgba(255,255,255,0.05); border: var(--border-glass);">{{ $article->category->name }}</span></td>
                        <td>
                            @if($article->status == 'published')
                                <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">Published</span>
                            @else
                                <span class="badge" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.2);">Draft</span>
                            @endif
                        </td>
                        <td>{{ $article->views }}</td>
                        <td style="color: var(--text-muted); font-size: 0.9rem;">{{ $article->created_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Recent Comments -->
    <div class="glass-card" style="padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 1.2rem;">Komentar Terbaru</h3>
            <a href="#" style="color: var(--primary-light); font-size: 0.9rem;">Kelola</a>
        </div>
        
        <div style="display: flex; flex-direction: column; gap: 20px;">
            @foreach($recentComments as $comment)
            <div style="border-bottom: var(--border-glass); padding-bottom: 15px; last-child { border-bottom: none; }">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span style="font-weight: 500;">{{ $comment->name }}</span>
                    <span style="font-size: 0.8rem; color: var(--text-muted);">{{ $comment->created_at->diffForHumans() }}</span>
                </div>
                <p style="font-size: 0.9rem; color: var(--text-muted); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 10px;">
                    {{ $comment->content }}
                </p>
                <div style="font-size: 0.8rem; color: var(--primary-light);">
                    Pada: {{ Str::limit($comment->article->title, 40) }}
                </div>
            </div>
            @endforeach
            @if($recentComments->count() == 0)
                <p style="color: var(--text-muted); text-align: center;">Belum ada komentar.</p>
            @endif
        </div>
    </div>

</div>

@endsection
