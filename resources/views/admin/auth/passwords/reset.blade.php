@extends('components.guest-layout')

@section('title', 'Admin - Reset Password')

@section('content')
    <div
        style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #f5f5f5; padding: 20px;">
        <div
            style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px;">
            <div style="text-align: center; margin-bottom: 30px;">
                <i data-lucide="shield-check"
                    style="width: 48px; height: 48px; color: var(--primary); margin-bottom: 15px;"></i>
                <h1 style="font-size: 24px; font-weight: 800; color: var(--dark);">Reset Admin Password</h1>
                <p style="color: var(--gray);">Enter your new password</p>
            </div>

            <form method="POST" action="{{ route('admin.password.update') }}">
                @csrf
                <input type="hidden" name="pin" value="{{ $pin }}">

                <div style="margin-bottom: 20px;">
                    <label for="email" style="display: block; margin-bottom: 8px; font-weight: 600;">Email Address</label>
                    <div style="position: relative;">
                        <i data-lucide="mail"
                            style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--gray); width: 18px;"></i>
                        <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required autofocus
                            style="width: 100%; padding: 12px 12px 12px 45px; border: 1px solid #ddd; border-radius: 10px; font-size: 15px; transition: all 0.3s;"
                            placeholder="admin@example.com">
                    </div>
                    @error('email')
                        <span style="color: #e63946; font-size: 13px; display: block; margin-top: 5px;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="password" style="display: block; margin-bottom: 8px; font-weight: 600;">New Password</label>
                    <div style="position: relative;">
                        <i data-lucide="lock"
                            style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--gray); width: 18px;"></i>
                        <input id="password" type="password" name="password" required
                            style="width: 100%; padding: 12px 12px 12px 45px; border: 1px solid #ddd; border-radius: 10px; font-size: 15px; transition: all 0.3s;"
                            placeholder="••••••••">
                    </div>
                    @error('password')
                        <span style="color: #e63946; font-size: 13px; display: block; margin-top: 5px;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 25px;">
                    <label for="password_confirmation" style="display: block; margin-bottom: 8px; font-weight: 600;">Confirm
                        Password</label>
                    <div style="position: relative;">
                        <i data-lucide="lock"
                            style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--gray); width: 18px;"></i>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            style="width: 100%; padding: 12px 12px 12px 45px; border: 1px solid #ddd; border-radius: 10px; font-size: 15px; transition: all 0.3s;"
                            placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    Reset Password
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
