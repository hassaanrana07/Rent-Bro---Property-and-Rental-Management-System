@extends('components.guest-layout')

@section('title', 'Sign Up - Rent Pro')

@section('content')
<div style="background: #0F0F0F; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; margin: 0;">
    <div style="width: 100%; max-width: 900px; display: grid; grid-template-columns: 1fr 1fr; background: #1A1A1A; border-radius: 30px; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.05);">
        
        <!-- Branding Side -->
        <div style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1582408921715-18e7806367c1?auto=format&fit=crop&w=800&q=80'); background-size: cover; background-position: center; padding: 60px; display: flex; flex-direction: column; justify-content: center; color: white;">
            <div style="margin-bottom: 30px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                    <div style="width: 45px; height: 45px; background: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 24px; color: white; box-shadow: 0 10px 20px rgba(var(--primary-rgb), 0.3);">R</div>
                    <span style="font-size: 32px; font-weight: 900; letter-spacing: -1px;">Rent Pro</span>
                </div>
                <h1 style="font-size: 28px; font-weight: 800; line-height: 1.3; margin-bottom: 20px;">Join Pakistan's Most Trusted Property Network</h1>
                <p style="font-size: 15px; line-height: 1.6; color: rgba(255,255,255,0.7);">
                    Create an account today and start managing your properties or finding your dream home with ease and security.
                </p>
            </div>
            
            <div style="display: grid; gap: 15px;">
                <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    <i data-lucide="check-circle" style="width: 16px; color: var(--primary);"></i> Free Property Listings
                </div>
                <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    <i data-lucide="check-circle" style="width: 16px; color: var(--primary);"></i> Direct Contact with Owners
                </div>
                <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    <i data-lucide="check-circle" style="width: 16px; color: var(--primary);"></i> Verified User Badges
                </div>
            </div>
        </div>

        <!-- Signup Form Side -->
        <div style="padding: 60px; display: flex; flex-direction: column; justify-content: center; background: #1A1A1A;">
            @if(session('signup_success'))
                <div style="text-align: center; padding: 40px 0;">
                    <div style="width: 80px; height: 80px; background: rgba(47, 158, 68, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                        <i data-lucide="check" style="width: 40px; height: 40px; color: #40C057;"></i>
                    </div>
                    <h2 style="font-size: 24px; font-weight: 800; color: white; margin-bottom: 10px;">Success!</h2>
                    <p style="color: #40C057; font-weight: 600; font-size: 16px;">{{ session('signup_success') }}</p>
                    <p style="color: #666; font-size: 14px; margin-top: 20px;">Redirecting you to login page...</p>
                </div>
                <script>
                    setTimeout(function() {
                        window.location.href = "{{ route('login') }}";
                    }, 1000);
                </script>
            @else
                <div style="margin-bottom: 35px;">
                    <h2 style="font-size: 24px; font-weight: 800; color: white; margin-bottom: 8px;">Create Account</h2>
                    <p style="color: #666; font-size: 14px;">Fill in your details to get started.</p>
                </div>

                <form action="{{ route('register') }}" method="POST" style="display: grid; gap: 15px;">
                    @csrf

                    @if ($errors->any())
                        <div style="background: rgba(224, 49, 49, 0.1); border-radius: 12px; padding: 15px; border: 1px solid rgba(224, 49, 49, 0.2);">
                            <p style="color: #FF6B6B; margin: 0; font-size: 14px; font-weight: 600;">{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 12px; color: #888; text-transform: uppercase;">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. John Doe"
                            style="width: 100%; padding: 12px 15px; border: 1px solid #333; border-radius: 12px; background: #222; color: white; outline: none; transition: all 0.3s;"
                            onfocus="this.style.borderColor='var(--primary)'; this.style.background='#282828';"
                            onblur="this.style.borderColor='#333'; this.style.background='#222';">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 12px; color: #888; text-transform: uppercase;">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="john@example.com"
                            style="width: 100%; padding: 12px 15px; border: 1px solid #333; border-radius: 12px; background: #222; color: white; outline: none; transition: all 0.3s;"
                            onfocus="this.style.borderColor='var(--primary)'; this.style.background='#282828';"
                            onblur="this.style.borderColor='#333'; this.style.background='#222';">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 12px; color: #888; text-transform: uppercase;">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="+92 300 1234567"
                            style="width: 100%; padding: 12px 15px; border: 1px solid #333; border-radius: 12px; background: #222; color: white; outline: none; transition: all 0.3s;"
                            onfocus="this.style.borderColor='var(--primary)'; this.style.background='#282828';"
                            onblur="this.style.borderColor='#333'; this.style.background='#222';">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 12px; color: #888; text-transform: uppercase;">Password</label>
                        <input type="password" name="password" required placeholder="••••••••"
                            style="width: 100%; padding: 12px 15px; border: 1px solid #333; border-radius: 12px; background: #222; color: white; outline: none; transition: all 0.3s;"
                            onfocus="this.style.borderColor='var(--primary)'; this.style.background='#282828';"
                            onblur="this.style.borderColor='#333'; this.style.background='#222';">
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; border-radius: 12px; font-weight: 800; font-size: 16px; margin-top: 10px; box-shadow: 0 10px 20px rgba(var(--primary-rgb), 0.2);">
                        Create Account
                    </button>
                </form>

                <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #333;">
                    <p style="font-size: 14px; color: #666;">Already have an account? <a href="{{ route('login') }}"
                            style="color: var(--primary); font-weight: 800; text-decoration: none;">Sign In</a></p>
                </div>
            @endif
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
