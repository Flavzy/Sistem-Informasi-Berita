@extends('layouts.admin')

@section('title', 'Edit Penulis - NexusCMS')
@section('header_title', 'Edit Penulis')
@section('header_subtitle', 'Perbarui profil penulis.')

@section('header_actions')
    <a href="{{ route('admin.authors.index') }}" class="btn btn-glass">Kembali</a>
@endsection

@section('content')
<div class="glass-card" style="padding: 30px; max-width: 800px;">
    <form action="{{ route('admin.authors.update', $author->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Tautkan ke Akun Pengguna (Opsional)</label>
            <select name="user_id" class="form-control">
                <option value="">-- Tidak ditautkan --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id', $author->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $author->name) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $author->email) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Jabatan (Position)</label>
            <input type="text" name="position" class="form-control" value="{{ old('position', $author->position) }}">
        </div>

        <div class="form-group">
            <label class="form-label">Bio Singkat</label>
            <textarea name="bio" class="form-control" rows="4">{{ old('bio', $author->bio) }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Avatar Saat Ini</label>
            @if($author->avatar)
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset($author->avatar) }}" alt="Avatar" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                </div>
            @else
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 10px;">Belum ada avatar khusus (menggunakan inisial).</p>
            @endif
            
            <label class="form-label">Ganti Avatar</label>
            <input type="file" name="avatar" class="form-control" accept="image/*" style="padding: 9px 16px;">
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-top: 20px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $author->is_active) ? 'checked' : '' }} style="accent-color: var(--primary);">
            <label for="is_active" style="cursor: pointer;">Penulis Aktif</label>
        </div>

        <div style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary">Perbarui Penulis</button>
        </div>
    </form>
</div>
@endsection
