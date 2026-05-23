@extends('layouts.auth')

@section('title', 'Login - NexusNews')

@section('content')
<div class="glass-card" style="padding: 40px; background: rgba(25, 26, 35, 0.75);">
    <h2 style="margin-bottom: 30px; text-align: center; font-size: 1.5rem;">Sign In to Continue</h2>
    
    @if($errors->any())
        <div style="background: rgba(244, 63, 94, 0.2); border: 1px solid #f43f5e; color: #f43f5e; padding: 15px; border-radius: 8px; margin-bottom: 25px; font-size: 0.9rem;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="admin@portal.test">
        </div>
        
        <div class="form-group" style="margin-bottom: 30px;">
            <label class="form-label" style="display: flex; justify-content: space-between;">
                Password
                <a href="{{ route('password.request') }}" style="font-size: 0.8rem; color: var(--primary-light);">Forgot?</a>
            </label>
            <input type="password" name="password" class="form-control" required placeholder="password">
        </div>
        
        <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
            <input type="checkbox" name="remember" id="remember" style="accent-color: var(--primary);">
            <label for="remember" style="color: var(--text-muted); font-size: 0.9rem; cursor: pointer;">Remember me</label>
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 1.1rem; margin-top: 10px;">
            Sign In
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 22px; color: var(--text-muted); font-size: 0.85rem;">
        <span>Belum punya akun? </span>
        <a href="{{ route('register') }}" style="color: var(--primary-light);">Register</a>
    </div>

    <div style="text-align: center; margin-top: 18px; color: var(--text-muted); font-size: 0.85rem;">
        <a href="{{ route('home') }}" style="color: var(--text-muted); display: inline-flex; align-items: center; gap: 5px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Back to Home
        </a>
    </div>
</div>
@endsection
