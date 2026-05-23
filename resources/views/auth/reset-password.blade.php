@extends('layouts.auth')

@section('title', 'Reset Password - NexusNews')

@section('content')
<div class="glass-card" style="padding: 40px; background: rgba(25, 26, 35, 0.75);">
    <h2 style="margin-bottom: 30px; text-align: center; font-size: 1.5rem;">Choose a New Password</h2>

    @if($errors->any())
        <div style="background: rgba(244, 63, 94, 0.2); border: 1px solid #f43f5e; color: #f43f5e; padding: 15px; border-radius: 8px; margin-bottom: 25px; font-size: 0.9rem;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if (session('status'))
        <div style="background: rgba(34, 197, 94, 0.15); border: 1px solid rgba(34, 197, 94, 0.4); color: #22c55e; padding: 15px; border-radius: 8px; margin-bottom: 25px; font-size: 0.9rem;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group" style="margin-bottom: 18px;">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $email ?? '') }}" required placeholder="admin@portal.test" autofocus>
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-control" required placeholder="password">
        </div>

        <div class="form-group" style="margin-bottom: 28px;">
            <label class="form-label">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-control" required placeholder="password">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 1.1rem;">
            Update Password
        </button>
    </form>

    <div style="text-align: center; margin-top: 22px; color: var(--text-muted); font-size: 0.85rem;">
        <a href="{{ route('login') }}" style="color: var(--primary-light);">Back to Login</a>
    </div>
</div>
@endsection

