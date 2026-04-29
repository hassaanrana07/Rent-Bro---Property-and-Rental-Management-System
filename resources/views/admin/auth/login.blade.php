@extends('components.guest-layout')

@section('title', 'Admin Login - Rent Pro')

@section('content')
<div style="background: #0F0F0F; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; margin: 0;">
    <div style="width: 100%; max-width: 450px; background: #1A1A1A; border-radius: 30px; padding: 50px; box-shadow: 0 25px 50px rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.05);">
        
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 40px;">
            <div style="display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 20px;">
                <div style="width: 50px; height: 50px; background: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 26px; color: white; box-shadow: 0 10px 20px rgba(var(--primary-rgb), 0.3);">R</div>
                <span style="font-size: 32px; font-weight: 900; color: white; letter-spacing: -1px;">Rent Pro</span>
            </div>
            <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(var(--primary-rgb), 0.1); padding: 6px 16px; border-radius: 50px; border: 1px solid rgba(var(--primary-rgb), 0.2); margin-bottom: 15px;">
                <i data-lucide="shield-check" style="width: 16px; color: var(--primary);"></i>
                <span style="font-size: 13px; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: 1px;">Admin Portal</span>
            </div>
            <p style="color: #666; font-size: 15px;">Secure access for platform administrators</p>
        </div>

        @if(session('success'))
            <div style="background: rgba(47, 158, 68, 0.1); color: #40C057; padding: 15px; border-radius: 12px; margin-bottom: 25px; font-size: 14px; border: 1px solid rgba(47, 158, 68, 0.2);">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}" style="display: grid; gap: 20px;">
            @csrf

            <div>
                <label for="email" style="display: block; margin-bottom: 8px; font-weight: 700; font-size: 13px; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">Admin Email</label>
                <div style="position: relative;">
                    <i data-lucide="mail" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); width: 18px; color: #444;"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@rentpro.com"
                        style="width: 100%; padding: 14px 18px 14px 45px; border: 1px solid #333; border-radius: 12px; background: #222; color: white; outline: none; transition: all 0.3s;"
                        onfocus="this.style.borderColor='var(--primary)'; this.style.background='#282828'; this.style.boxShadow='0 0 0 4px rgba(var(--primary-rgb), 0.1)'"
                        onblur="this.style.borderColor='#333'; this.style.background='#222'; this.style.boxShadow='none'">
                </div>
                @error('email')
                    <span style="color: #FF6B6B; font-size: 13px; display: block; margin-top: 5px; font-weight: 600;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <label for="password" style="font-weight: 700; font-size: 13px; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">Password</label>
                    <a href="{{ route('admin.password.request') }}" style="font-size: 12px; color: var(--primary); font-weight: 700; text-decoration: none;">Forgot?</a>
                </div>
                <div style="position: relative;">
                    <i data-lucide="lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); width: 18px; color: #444;"></i>
                    <input id="password" type="password" name="password" required placeholder="••••••••"
                        style="width: 100%; padding: 14px 18px 14px 45px; border: 1px solid #333; border-radius: 12px; background: #222; color: white; outline: none; transition: all 0.3s;"
                        onfocus="this.style.borderColor='var(--primary)'; this.style.background='#282828'; this.style.boxShadow='0 0 0 4px rgba(var(--primary-rgb), 0.1)'"
                        onblur="this.style.borderColor='#333'; this.style.background='#222'; this.style.boxShadow='none'">
                </div>
                @error('password')
                    <span style="color: #FF6B6B; font-size: 13px; display: block; margin-top: 5px; font-weight: 600;">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; align-items: center; gap: 10px; margin-top: 5px;">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="width: 16px; height: 16px; cursor: pointer; accent-color: var(--primary);">
                <label for="remember" style="font-size: 13px; color: #666; cursor: pointer;">Remember this device</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; border-radius: 12px; font-weight: 800; font-size: 16px; margin-top: 10px; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 10px 20px rgba(var(--primary-rgb), 0.2);">
                Access Dashboard <i data-lucide="arrow-right" style="width: 18px;"></i>
            </button>
        </form>

        <div style="margin-top: 40px; text-align: center; border-top: 1px solid #333; padding-top: 25px;">
            <a href="{{ route('home') }}"
                style="color: #666; text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; transition: color 0.3s;"
                onmouseover="this.style.color='white'" onmouseout="this.style.color='#666'">
                <i data-lucide="globe" style="width: 16px;"></i> Return to Public Site
            </a>
        </div>
    </div>
</div>
@endsection
