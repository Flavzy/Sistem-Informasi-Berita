@extends('layouts.admin')

@section('title', 'Kategori - NexusCMS')
@section('header_title', 'Kategori Artikel')
@section('header_subtitle', 'Manajemen daftar kategori berita.')

@section('header_actions')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i data-lucide="plus" style="width: 18px; margin-right: 8px;"></i> Tambah Kategori</a>
@endsection

@section('content')
<div class="glass-card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Icon</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Jumlah Artikel</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td><span style="font-size: 1.5rem;">{{ $category->icon }}</span></td>
                    <td style="font-weight: 500;">
                        <span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background-color: {{ $category->color }}; margin-right: 8px; vertical-align: middle;"></span>
                        {{ $category->name }}
                    </td>
                    <td style="color: var(--text-muted);">{{ $category->slug }}</td>
                    <td>
                        @if($category->is_active)
                            <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">Aktif</span>
                        @else
                            <span class="badge" style="background: rgba(244, 63, 94, 0.1); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.2);">Nonaktif</span>
                        @endif
                    </td>
                    <td>{{ $category->articles_count }}</td>
                    <td style="text-align: right;">
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-glass" style="padding: 6px 12px; font-size: 0.8rem; margin-right: 5px;">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; padding: 6px 12px; font-size: 0.8rem;">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($categories->count() == 0)
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">Belum ada kategori.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
