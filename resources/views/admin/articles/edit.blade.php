@extends('layouts.admin')

@section('title', 'Edit Artikel - NexusCMS')
@section('header_title', 'Edit Artikel')
@section('header_subtitle', 'Perbarui konten artikel berita.')

@section('header_actions')
    <a href="{{ route('admin.articles.index') }}" class="btn btn-glass">Kembali</a>
@endsection

@section('content')
<form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        
        <!-- Left Column: Main Content -->
        <div>
            <div class="glass-card" style="padding: 30px; margin-bottom: 30px;">
                <div class="form-group">
                    <label class="form-label">Judul Artikel</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}" required style="font-size: 1.2rem; font-weight: 500;">
                    @error('title') <span style="color: #f43f5e; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Ringkasan (Excerpt)</label>
                    <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt', $article->excerpt) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Isi Konten (HTML didukung)</label>
                    <textarea name="content" class="form-control" rows="15" required style="font-family: monospace;">{{ old('content', $article->content) }}</textarea>
                    @error('content') <span style="color: #f43f5e; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Right Column: Settings -->
        <div>
            <div class="glass-card" style="padding: 30px; margin-bottom: 30px;">
                <h3 style="font-size: 1.1rem; margin-bottom: 20px; border-bottom: var(--border-glass); padding-bottom: 10px;">Pengaturan Publikasi</h3>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="draft" {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>Published</option>
                        <option value="archived" {{ old('status', $article->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $article->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Penulis</label>
                    <select name="author_id" class="form-control" required>
                        <option value="">-- Pilih Penulis --</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ old('author_id', $article->author_id) == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="display: flex; flex-direction: column; gap: 10px; margin-top: 20px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1" style="accent-color: var(--primary);" {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}>
                        Berita Pilihan (Featured)
                    </label>
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_breaking" value="1" style="accent-color: #f43f5e;" {{ old('is_breaking', $article->is_breaking) ? 'checked' : '' }}>
                        Berita Utama (Breaking News)
                    </label>
                </div>
            </div>

            <div class="glass-card" style="padding: 30px;">
                <h3 style="font-size: 1.1rem; margin-bottom: 20px; border-bottom: var(--border-glass); padding-bottom: 10px;">Media</h3>
                
                <div class="form-group">
                    <label class="form-label">Thumbnail Saat Ini</label>
                    @if($article->thumbnail)
                        <div style="margin-bottom: 15px; border-radius: 8px; overflow: hidden; border: var(--border-glass);">
                            <img src="{{ str_starts_with($article->thumbnail, 'http') ? $article->thumbnail : asset($article->thumbnail) }}" alt="Thumbnail" style="width: 100%; height: auto; max-height: 200px; object-fit: cover;">
                        </div>
                    @endif
                    <label class="form-label">Ganti Thumbnail</label>
                    <input type="file" name="thumbnail" class="form-control" accept="image/*" style="padding: 9px 16px;">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; padding: 14px;">Perbarui Artikel</button>
            </div>
        </div>

    </div>
</form>
@endsection
