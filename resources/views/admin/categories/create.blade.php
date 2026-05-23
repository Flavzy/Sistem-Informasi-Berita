@extends('layouts.admin')

@section('title', 'Tambah Kategori - NexusCMS')
@section('header_title', 'Tambah Kategori')
@section('header_subtitle', 'Buat kategori baru untuk artikel berita.')

@section('header_actions')
    <a href="{{ route('admin.categories.index') }}" class="btn btn-glass">Kembali</a>
@endsection

@section('content')
<div class="glass-card" style="padding: 30px; max-width: 800px;">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            @error('name') <span style="color: #f43f5e; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            @error('description') <span style="color: #f43f5e; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Icon (Emoji)</label>
                <input type="text" name="icon" class="form-control" value="{{ old('icon', '📰') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Warna (Hex)</label>
                <input type="text" name="color" class="form-control" value="{{ old('color', '#6366f1') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Urutan</label>
                <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}">
            </div>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-top: 10px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" checked style="accent-color: var(--primary);">
            <label for="is_active" style="cursor: pointer;">Aktifkan kategori ini</label>
        </div>

        <div style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary">Simpan Kategori</button>
        </div>
    </form>
</div>
@endsection
