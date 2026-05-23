@extends('layouts.admin')

@section('title', 'Tambah Iklan - NexusCMS')
@section('header_title', 'Tambah Iklan')
@section('header_subtitle', 'Masukkan slot iklan baru.')

@section('header_actions')
    <a href="{{ route('admin.advertisements.index') }}" class="btn btn-glass">Kembali</a>
@endsection

@section('content')
<div class="glass-card" style="padding: 30px; max-width: 800px;">
    <form action="{{ route('admin.advertisements.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Nama / Judul Iklan</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="Contoh: Banner Promo Lebaran">
            @error('title') <span style="color: #f43f5e; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Posisi Iklan</label>
            <select name="position" class="form-control" required>
                <option value="">-- Pilih Posisi --</option>
                <option value="header" {{ old('position') == 'header' ? 'selected' : '' }}>Header (Leaderboard)</option>
                <option value="sidebar" {{ old('position') == 'sidebar' ? 'selected' : '' }}>Sidebar (Kotak)</option>
                <option value="in_article" {{ old('position') == 'in_article' ? 'selected' : '' }}>Di Dalam Artikel</option>
                <option value="footer" {{ old('position') == 'footer' ? 'selected' : '' }}>Footer</option>
            </select>
        </div>

        <div style="padding: 20px; background: rgba(0,0,0,0.2); border-radius: 8px; margin-bottom: 20px; border: var(--border-glass);">
            <h4 style="margin-bottom: 15px; font-size: 0.95rem; color: var(--primary-light);">Tipe Iklan (Pilih Salah Satu)</h4>
            
            <div class="form-group">
                <label class="form-label">Opsi 1: Upload Banner (Gambar)</label>
                <input type="file" name="image" class="form-control" accept="image/*" style="padding: 9px 16px;">
            </div>
            
            <div style="text-align: center; margin: 10px 0; color: var(--text-muted); font-size: 0.85rem;">ATAU</div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Opsi 2: Kode HTML/JS (Adsense dsb)</label>
                <textarea name="code" class="form-control" rows="4" placeholder="Masukkan kode script iklan disini...">{{ old('code') }}</textarea>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">URL Tujuan (Jika menggunakan Banner Gambar)</label>
            <input type="url" name="url" class="form-control" value="{{ old('url') }}" placeholder="https://...">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Tanggal Mulai Tayang (Opsional)</label>
                <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Selesai Tayang (Opsional)</label>
                <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
            </div>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-top: 10px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" checked style="accent-color: var(--primary);">
            <label for="is_active" style="cursor: pointer;">Aktifkan iklan ini</label>
        </div>

        <div style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary">Simpan Iklan</button>
        </div>
    </form>
</div>
@endsection
