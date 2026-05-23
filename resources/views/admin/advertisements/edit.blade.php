@extends('layouts.admin')

@section('title', 'Edit Iklan - NexusCMS')
@section('header_title', 'Edit Iklan')
@section('header_subtitle', 'Perbarui detail iklan.')

@section('header_actions')
    <a href="{{ route('admin.advertisements.index') }}" class="btn btn-glass">Kembali</a>
@endsection

@section('content')
<div class="glass-card" style="padding: 30px; max-width: 800px;">
    <form action="{{ route('admin.advertisements.update', $advertisement->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Nama / Judul Iklan</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $advertisement->title) }}" required>
            @error('title') <span style="color: #f43f5e; font-size: 0.8rem;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Posisi Iklan</label>
            <select name="position" class="form-control" required>
                <option value="header" {{ old('position', $advertisement->position) == 'header' ? 'selected' : '' }}>Header (Leaderboard)</option>
                <option value="sidebar" {{ old('position', $advertisement->position) == 'sidebar' ? 'selected' : '' }}>Sidebar (Kotak)</option>
                <option value="in_article" {{ old('position', $advertisement->position) == 'in_article' ? 'selected' : '' }}>Di Dalam Artikel</option>
                <option value="footer" {{ old('position', $advertisement->position) == 'footer' ? 'selected' : '' }}>Footer</option>
            </select>
        </div>

        <div style="padding: 20px; background: rgba(0,0,0,0.2); border-radius: 8px; margin-bottom: 20px; border: var(--border-glass);">
            <h4 style="margin-bottom: 15px; font-size: 0.95rem; color: var(--primary-light);">Tipe Iklan</h4>
            
            <div class="form-group">
                <label class="form-label">Banner Saat Ini</label>
                @if($advertisement->image)
                    <div style="margin-bottom: 10px;">
                        <img src="{{ str_starts_with($advertisement->image, 'http') ? $advertisement->image : asset($advertisement->image) }}" alt="Banner" style="max-height: 150px; border-radius: 8px;">
                    </div>
                @else
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 10px;">Tidak ada banner gambar.</p>
                @endif
                <label class="form-label">Ganti Banner (Gambar)</label>
                <input type="file" name="image" class="form-control" accept="image/*" style="padding: 9px 16px;">
            </div>
            
            <div style="text-align: center; margin: 10px 0; color: var(--text-muted); font-size: 0.85rem;">ATAU</div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Kode HTML/JS (Adsense dsb)</label>
                <textarea name="code" class="form-control" rows="4">{{ old('code', $advertisement->code) }}</textarea>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">URL Tujuan (Jika menggunakan Banner Gambar)</label>
            <input type="url" name="url" class="form-control" value="{{ old('url', $advertisement->url) }}">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Tanggal Mulai Tayang (Opsional)</label>
                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $advertisement->start_date ? $advertisement->start_date->format('Y-m-d') : '') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Selesai Tayang (Opsional)</label>
                <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $advertisement->end_date ? $advertisement->end_date->format('Y-m-d') : '') }}">
            </div>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-top: 10px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $advertisement->is_active) ? 'checked' : '' }} style="accent-color: var(--primary);">
            <label for="is_active" style="cursor: pointer;">Aktifkan iklan ini</label>
        </div>

        <div style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary">Perbarui Iklan</button>
        </div>
    </form>
</div>
@endsection
