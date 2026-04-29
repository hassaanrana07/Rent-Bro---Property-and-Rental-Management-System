@extends('components.guest-layout')

@section('title', 'Admin - Forgot Password')

@section('content')
    <div
        style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #f5f5f5; padding: 20px;">
        <div
            style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px;">
            <div style="text-align: center; margin-bottom: 30px;">
                <i data-lucide="shield-check"
                    style="width: 48px; height: 48px; color: var(--primary); margin-bottom: 15px;"></i>
                <h1 style="font-size: 24px; font-weight: 800; color: var(--dark);">Admin Password Reset</h1>
                <p style="color: var(--gray);">Enter your email to receive a 5-digit PIN</p>
            </div>

            @if (session('status'))
                <div
                    style="background: #E8F5E9; border-left: 4px solid #2E7D32; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <p style="color: #2E7D32; margin: 0; font-size: 14px;">{{ session('status') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.password.send-pin') }}">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label for="email" style="display: block; margin-bottom: 8px; font-weight: 600;">Email Address</label>
                    <div style="position: relative;">
                        <i data-lucide="mail"
                            style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--gray); width: 18px;"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            style="width: 100%; padding: 12px 12px 12px 45px; border: 1px solid #ddd; border-radius: 10px; font-size: 15px; transition: all 0.3s;"
                            placeholder="admin@example.com">
                    </div>
                    @error('email')
                        <span style="color: #e63946; font-size: 13px; display: block; margin-top: 5px;">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    Send Reset PIN
                </button>
            </form>

            <div style="margin-top: 30px; text-align: center; font-size: 14px;">
                <a href="{{ route('admin.login') }}"
                    style="color: var(--gray); text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 5px;">
                    <i data-lucide="arrow-left" style="width: 14px;"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
@endsection
