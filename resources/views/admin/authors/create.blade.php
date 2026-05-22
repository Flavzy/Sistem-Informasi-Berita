@extends('layouts.admin')

@section('title', 'Tambah Penulis - NexusCMS')
@section('header_title', 'Tambah Penulis')
@section('header_subtitle', 'Masukkan profil penulis baru.')

@section('header_actions')
    <a href="{{ route('admin.authors.index') }}" class="btn btn-glass">Kembali</a>
@endsection

@section('content')
<div class="glass-card" style="padding: 30px; max-width: 800px;">
    <form action="{{ route('admin.authors.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Tautkan ke Akun Pengguna (Opsional)</label>
            <select name="user_id" class="form-control">
                <option value="">-- Tidak ditautkan --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Jabatan (Position)</label>
            <input type="text" name="position" class="form-control" value="{{ old('position', 'Reporter') }}" placeholder="Contoh: Editor in Chief">
        </div>

        <div class="form-group">
            <label class="form-label">Bio Singkat</label>
            <textarea name="bio" class="form-control" rows="4">{{ old('bio') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Avatar (Foto Profil)</label>
            <input type="file" name="avatar" class="form-control" accept="image/*" style="padding: 9px 16px;">
            <small style="color: var(--text-muted); display: block; margin-top: 5px;">Format: JPG, PNG, GIF. Maksimal 2MB.</small>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-top: 20px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" checked style="accent-color: var(--primary);">
            <label for="is_active" style="cursor: pointer;">Penulis Aktif</label>
        </div>

        <div style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary">Simpan Penulis</button>
        </div>
    </form>
</div>
@endsection
