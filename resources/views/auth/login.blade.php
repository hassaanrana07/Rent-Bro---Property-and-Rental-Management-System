@extends('components.guest-layout')

@section('title', 'Login - Rent Pro')

@section('content')
<div style="background: #0F0F0F; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; margin: 0;">
    <div style="width: 100%; max-width: 900px; display: grid; grid-template-columns: 1fr 1fr; background: #1A1A1A; border-radius: 30px; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.05);">
        
        <!-- Branding Side -->
        <div style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=80'); background-size: cover; background-position: center; padding: 60px; display: flex; flex-direction: column; justify-content: center; color: white;">
            <div style="margin-bottom: 30px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                    <div style="width: 45px; height: 45px; background: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 24px; color: white; box-shadow: 0 10px 20px rgba(var(--primary-rgb), 0.3);">R</div>
                    <span style="font-size: 32px; font-weight: 900; letter-spacing: -1px;">Rent Pro</span>
                </div>
                <h1 style="font-size: 28px; font-weight: 800; line-height: 1.3; margin-bottom: 20px;">Welcome to Pakistan's Leading Property Platform</h1>
                <p style="font-size: 15px; line-height: 1.6; color: rgba(255,255,255,0.7);">
                    Rent Pro is a modern property management platform that helps users find, rent, and buy properties <span style="color: var(--primary); font-weight: 700;">بسهولة</span> and securely. We connect users with the best real estate opportunities with a simple and reliable system.
                </p>
            </div>
            
            <div style="display: grid; gap: 15px;">
                <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    <i data-lucide="check-circle" style="width: 16px; color: var(--primary);"></i> Verified Listings
                </div>
                <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    <i data-lucide="check-circle" style="width: 16px; color: var(--primary);"></i> Secure Transactions
                </div>
                <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    <i data-lucide="check-circle" style="width: 16px; color: var(--primary);"></i> Expert Support
                </div>
            </div>
        </div>

        <!-- Login Form Side -->
        <div style="padding: 60px; display: flex; flex-direction: column; justify-content: center; background: #1A1A1A;">
            <div style="margin-bottom: 35px;">
                <h2 style="font-size: 24px; font-weight: 800; color: white; margin-bottom: 8px;">Sign In</h2>
                <p style="color: #666; font-size: 14px;">Enter your credentials to access your dashboard.</p>
            </div>

            @if(session('success'))
                <div style="background: rgba(47, 158, 68, 0.1); color: #40C057; padding: 15px; border-radius: 12px; margin-bottom: 25px; font-size: 14px; border: 1px solid rgba(47, 158, 68, 0.2);">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" style="display: grid; gap: 20px;">
                @csrf

                @if ($errors->any())
                    <div style="background: rgba(224, 49, 49, 0.1); border-radius: 12px; padding: 15px; border: 1px solid rgba(224, 49, 49, 0.2);">
                        <p style="color: #FF6B6B; margin: 0; font-size: 14px; font-weight: 600;">{{ $errors->first() }}</p>
                    </div>
                @endif

                <div style="position: relative;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 700; font-size: 13px; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">Email or Phone Number</label>
                    <div style="position: relative;">
                        <i data-lucide="user" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); width: 18px; color: #444;"></i>
                        <input type="text" name="login" value="{{ old('login') }}" required placeholder="e.g. user@rentpro.pk"
                            style="width: 100%; padding: 14px 18px 14px 45px; border: 1px solid #333; border-radius: 12px; background: #222; color: white; outline: none; transition: all 0.3s;"
                            onfocus="this.style.borderColor='var(--primary)'; this.style.background='#282828'; this.style.boxShadow='0 0 0 4px rgba(var(--primary-rgb), 0.1)'"
                            onblur="this.style.borderColor='#333'; this.style.background='#222'; this.style.boxShadow='none'">
                    </div>
                </div>

                <div style="position: relative;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label style="font-weight: 700; font-size: 13px; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">Password</label>
                        <a href="{{ route('password.request') }}" style="font-size: 12px; color: var(--primary); font-weight: 700; text-decoration: none;">Forgot?</a>
                    </div>
                    <div style="position: relative;">
                        <i data-lucide="lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); width: 18px; color: #444;"></i>
                        <input type="password" name="password" required placeholder="••••••••"
                            style="width: 100%; padding: 14px 18px 14px 45px; border: 1px solid #333; border-radius: 12px; background: #222; color: white; outline: none; transition: all 0.3s;"
                            onfocus="this.style.borderColor='var(--primary)'; this.style.background='#282828'; this.style.boxShadow='0 0 0 4px rgba(var(--primary-rgb), 0.1)'"
                            onblur="this.style.borderColor='#333'; this.style.background='#222'; this.style.boxShadow='none'">
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 10px; margin-top: 5px;">
                    <input type="checkbox" name="remember" id="remember" style="width: 16px; height: 16px; cursor: pointer; accent-color: var(--primary);">
                    <label for="remember" style="font-size: 13px; color: #666; cursor: pointer;">Keep me signed in</label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; border-radius: 12px; font-weight: 800; font-size: 16px; margin-top: 10px; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 10px 20px rgba(var(--primary-rgb), 0.2);">
                    Sign In <i data-lucide="arrow-right" style="width: 18px;"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    @media (max-width: 850px) {
        div[style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
        div[style*="background: linear-gradient"] {
            display: none !important;
        }
        div[style*="max-width: 900px"] {
            max-width: 450px !important;
        }
    }
</style>
@endsection
