@extends('layouts.admin')

@section('title', 'Komentar - NexusCMS')
@section('header_title', 'Moderasi Komentar')
@section('header_subtitle', 'Kelola komentar dari pembaca artikel.')

@section('content')
<div class="glass-card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 25%;">Pengirim</th>
                    <th style="width: 35%;">Komentar</th>
                    <th>Artikel</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($comments as $comment)
                <tr style="background: {{ $comment->status == 'pending' ? 'rgba(245, 158, 11, 0.05)' : 'transparent' }};">
                    <td>
                        <div style="font-weight: 500;">{{ $comment->name }}</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $comment->email }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 5px;">{{ $comment->created_at->format('d M Y, H:i') }}</div>
                    </td>
                    <td>
                        <div style="font-size: 0.95rem; line-height: 1.4; color: #e2e8f0; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $comment->content }}
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('article.show', $comment->article->slug) }}" target="_blank" style="font-size: 0.85rem; color: var(--primary-light); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $comment->article->title }}
                        </a>
                    </td>
                    <td>
                        @if($comment->status == 'approved')
                            <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">Approved</span>
                        @elseif($comment->status == 'rejected')
                            <span class="badge" style="background: rgba(244, 63, 94, 0.1); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.2);">Rejected</span>
                        @else
                            <span class="badge" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.2);">Pending</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <div style="display: flex; justify-content: flex-end; gap: 5px;">
                            @if($comment->status != 'approved')
                            <form action="{{ route('admin.comments.update_status', $comment->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn" style="background: rgba(16, 185, 129, 0.2); color: #10b981; padding: 6px 10px; font-size: 0.8rem;" title="Approve">
                                    <i data-lucide="check" style="width: 14px; height: 14px;"></i>
                                </button>
                            </form>
                            @endif

                            @if($comment->status != 'rejected')
                            <form action="{{ route('admin.comments.update_status', $comment->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="btn" style="background: rgba(245, 158, 11, 0.2); color: #f59e0b; padding: 6px 10px; font-size: 0.8rem;" title="Reject">
                                    <i data-lucide="x" style="width: 14px; height: 14px;"></i>
                                </button>
                            </form>
                            @endif

                            <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus komentar ini secara permanen?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; padding: 6px 10px; font-size: 0.8rem;" title="Hapus Permanen">
                                    <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                @if($comments->count() == 0)
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px; color: var(--text-muted);">Belum ada komentar.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    
    <div style="padding: 20px; border-top: var(--border-glass);">
        {{ $comments->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
