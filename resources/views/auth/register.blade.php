@extends('layouts.auth')

@section('title', 'Register - NexusNews')

@section('content')
<div class="glass-card" style="padding: 40px; background: rgba(25, 26, 35, 0.75);">
    <h2 style="margin-bottom: 30px; text-align: center; font-size: 1.5rem;">Create Your Account</h2>

    @if($errors->any())
        <div style="background: rgba(244, 63, 94, 0.2); border: 1px solid #f43f5e; color: #f43f5e; padding: 15px; border-radius: 8px; margin-bottom: 25px; font-size: 0.9rem;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group" style="margin-bottom: 18px;">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="John Doe">
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="admin@portal.test">
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="password">
        </div>

        <div class="form-group" style="margin-bottom: 28px;">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required placeholder="password">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 1.1rem;">
            Register
        </button>
    </form>

    <div style="text-align: center; margin-top: 22px; color: var(--text-muted); font-size: 0.85rem;">
        <span>Sudah punya akun? </span>
        <a href="{{ route('login') }}" style="color: var(--primary-light);">Login</a>
    </div>

    <div style="text-align: center; margin-top: 16px; color: var(--text-muted); font-size: 0.85rem;">
        <a href="{{ route('home') }}" style="color: var(--text-muted);">Back to Home</a>
    </div>
</div>
@endsection

