@extends('layouts.admin')

@section('title', 'Penulis - NexusCMS')
@section('header_title', 'Manajemen Penulis')
@section('header_subtitle', 'Daftar penulis atau reporter yang tergabung.')

@section('header_actions')
    <a href="{{ route('admin.authors.create') }}" class="btn btn-primary"><i data-lucide="plus" style="width: 18px; margin-right: 8px;"></i> Tambah Penulis</a>
@endsection

@section('content')
<div class="glass-card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Penulis</th>
                    <th>Email</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th>Artikel</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($authors as $author)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--primary); background-image: url('{{ $author->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($author->name) }}'); background-size: cover; background-position: center;"></div>
                            <span style="font-weight: 500;">{{ $author->name }}</span>
                        </div>
                    </td>
                    <td style="color: var(--text-muted);">{{ $author->email }}</td>
                    <td>{{ $author->position }}</td>
                    <td>
                        @if($author->is_active)
                            <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">Aktif</span>
                        @else
                            <span class="badge" style="background: rgba(244, 63, 94, 0.1); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.2);">Nonaktif</span>
                        @endif
                    </td>
                    <td>{{ $author->articles_count }}</td>
                    <td style="text-align: right;">
                        <a href="{{ route('admin.authors.edit', $author->id) }}" class="btn btn-glass" style="padding: 6px 12px; font-size: 0.8rem; margin-right: 5px;">Edit</a>
                        <form action="{{ route('admin.authors.destroy', $author->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Menghapus penulis akan menghapus semua artikelnya. Yakin?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; padding: 6px 12px; font-size: 0.8rem;">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($authors->count() == 0)
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">Belum ada data penulis.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
