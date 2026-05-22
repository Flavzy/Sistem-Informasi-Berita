@extends('layouts.admin')

@section('title', 'Iklan - NexusCMS')
@section('header_title', 'Manajemen Iklan')
@section('header_subtitle', 'Kelola slot iklan dan banner promosi.')

@section('header_actions')
    <a href="{{ route('admin.advertisements.create') }}" class="btn btn-primary"><i data-lucide="plus" style="width: 18px; margin-right: 8px;"></i> Tambah Iklan</a>
@endsection

@section('content')
<div class="glass-card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 30%;">Banner</th>
                    <th>Posisi</th>
                    <th>Periode Tayang</th>
                    <th>Status</th>
                    <th>Statistik</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($advertisements as $ad)
                <tr>
                    <td>
                        <div style="font-weight: 500; margin-bottom: 8px;">{{ $ad->title }}</div>
                        @if($ad->image)
                            <img src="{{ str_starts_with($ad->image, 'http') ? $ad->image : asset($ad->image) }}" alt="Banner" style="height: 40px; border-radius: 4px; border: var(--border-glass);">
                        @else
                            <span style="font-size: 0.8rem; color: var(--text-muted); padding: 4px 8px; background: rgba(255,255,255,0.05); border-radius: 4px;">Kode HTML/JS</span>
                        @endif
                    </td>
                    <td><span class="badge badge-primary">{{ ucfirst($ad->position) }}</span></td>
                    <td>
                        <div style="font-size: 0.85rem;">
                            @if($ad->start_date)
                                {{ $ad->start_date->format('d M Y') }} - 
                                {{ $ad->end_date ? $ad->end_date->format('d M Y') : 'Selamanya' }}
                            @else
                                Selamanya
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($ad->is_active)
                            <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">Aktif</span>
                        @else
                            <span class="badge" style="background: rgba(244, 63, 94, 0.1); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.2);">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">
                            <div>Views: {{ $ad->views }}</div>
                            <div>Clicks: {{ $ad->clicks }}</div>
                        </div>
                    </td>
                    <td style="text-align: right;">
                        <a href="{{ route('admin.advertisements.edit', $ad->id) }}" class="btn btn-glass" style="padding: 6px 10px; font-size: 0.8rem; margin-right: 3px;" title="Edit">
                            <i data-lucide="edit" style="width: 14px; height: 14px;"></i>
                        </a>
                        <form action="{{ route('admin.advertisements.destroy', $ad->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus iklan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; padding: 6px 10px; font-size: 0.8rem;" title="Hapus">
                                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($advertisements->count() == 0)
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">Belum ada data iklan.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
