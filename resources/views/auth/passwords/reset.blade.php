@extends('components.guest-layout')

@section('title', 'Reset Password')

@section('content')
    <section style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 100px 20px;">
        <div
            style="background: white; padding: 50px; border-radius: var(--radius-lg); box-shadow: var(--shadow); max-width: 450px; width: 100%;">
            <div style="text-align: center; margin-bottom: 40px;">
                <a href="{{ route('home') }}" class="logo" style="justify-content: center; margin-bottom: 15px;">
                    <img src="/images/logo-icon.png" alt="Rent Pro" width="40"
                        onerror="this.src='https://placehold.co/40x40/FFB800/white?text=RB'">
                    Rent Pro
                </a>
                <h2 style="font-size: 24px;">Reset Password</h2>
                <p style="color: var(--gray);">Enter your new password</p>
            </div>

            <form action="{{ route('password.update') }}" method="POST" style="display: grid; gap: 20px;">
                @csrf
                <input type="hidden" name="pin" value="{{ $pin }}">

                @if ($errors->any())
                    <div style="background: #FDECEB; border-left: 4px solid #E63946; padding: 15px; border-radius: 8px;">
                        <p style="color: #721C24; margin: 0; font-size: 14px;">{{ $errors->first() }}</p>
                    </div>
                @endif

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email Address</label>
                    <input type="email" name="email" value="{{ $email ?? old('email') }}" required
                        placeholder="your@email.com"
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">New Password</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Confirm Password</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Reset Password</button>
            </form>

            <div style="text-align: center; margin-top: 30px;">
                <p style="font-size: 14px; color: var(--gray);">Remember your password? <a href="{{ route('login') }}"
                        style="color: var(--primary); font-weight: 600;">Login here</a></p>
            </div>
        </div>
    </section>
@endsection
