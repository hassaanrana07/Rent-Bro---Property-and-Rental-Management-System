@extends('components.guest-layout')

@section('title', 'Verify PIN - RentBro')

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
                <h2 style="font-size: 24px;">Verify Security PIN</h2>
                <p style="color: var(--gray);">Enter the 5-digit verification PIN sent to your email</p>
            </div>

            @if (session('status'))
                <div
                    style="background: #E8F5E9; border-left: 4px solid #2E7D32; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <p style="color: #2E7D32; margin: 0; font-size: 14px;">{{ session('status') }}</p>
                </div>
            @endif

            <form action="{{ route('password.verify-pin.submit') }}" method="POST" style="display: grid; gap: 20px;">
                @csrf
                <input type="hidden" name="email" value="{{ request()->email ?? session('email') }}">

                @if ($errors->any())
                    <div style="background: #FDECEB; border-left: 4px solid #E63946; padding: 15px; border-radius: 8px;">
                        <p style="color: #721C24; margin: 0; font-size: 14px;">{{ $errors->first() }}</p>
                    </div>
                @endif

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">5-Digit PIN Code</label>
                    <input type="text" name="pin" required autofocus maxlength="5" placeholder="•••••"
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 18px; letter-spacing: 4px; text-align: center;">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Verify & Continue</button>
            </form>

            <div style="text-align: center; margin-top: 30px;">
                <p style="font-size: 14px; color: var(--gray);">Didn't receive the PIN? <a href="{{ route('password.request') }}"
                        style="color: var(--primary); font-weight: 600;">Request a new PIN</a></p>
            </div>
        </div>
    </section>
@endsection
