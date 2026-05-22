@extends('layouts.admin')

@section('title', 'Artikel - NexusCMS')
@section('header_title', 'Manajemen Artikel')
@section('header_subtitle', 'Kelola semua artikel berita yang ada.')

@section('header_actions')
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary"><i data-lucide="plus" style="width: 18px; margin-right: 8px;"></i> Tulis Artikel</a>
@endsection

@section('content')
<div class="glass-card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 35%;">Judul Artikel</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $article)
                <tr>
                    <td>
                        <div style="font-weight: 500; margin-bottom: 5px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $article->title }}
                        </div>
                        <div style="font-size: 0.8rem; color: var(--text-muted); display: flex; gap: 10px;">
                            <span>{{ $article->created_at->format('d M Y') }}</span>
                            @if($article->is_featured)<span style="color: var(--primary-light);">★ Featured</span>@endif
                            @if($article->is_breaking)<span style="color: #f43f5e;">⚡ Breaking</span>@endif
                        </div>
                    </td>
                    <td><span class="badge" style="background: rgba(255,255,255,0.05); border: var(--border-glass);">{{ $article->category->name ?? '-' }}</span></td>
                    <td>{{ $article->author->name ?? '-' }}</td>
                    <td>
                        @if($article->status == 'published')
                            <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">Published</span>
                        @elseif($article->status == 'draft')
                            <span class="badge" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.2);">Draft</span>
                        @else
                            <span class="badge" style="background: rgba(100, 116, 139, 0.1); color: #94a3b8; border: 1px solid rgba(100, 116, 139, 0.2);">Archived</span>
                        @endif
                    </td>
                    <td>{{ $article->views }}</td>
                    <td style="text-align: right;">
                        <a href="{{ route('article.show', $article->slug) }}" target="_blank" class="btn btn-glass" style="padding: 6px 10px; font-size: 0.8rem; margin-right: 3px;" title="Lihat">
                            <i data-lucide="external-link" style="width: 14px; height: 14px;"></i>
                        </a>
                        <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-glass" style="padding: 6px 10px; font-size: 0.8rem; margin-right: 3px;" title="Edit">
                            <i data-lucide="edit" style="width: 14px; height: 14px;"></i>
                        </a>
                        <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; padding: 6px 10px; font-size: 0.8rem;" title="Hapus">
                                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($articles->count() == 0)
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">Belum ada artikel.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    
    <div style="padding: 20px; border-top: var(--border-glass);">
        {{ $articles->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
