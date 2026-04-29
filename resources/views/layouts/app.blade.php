<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $site_settings['site_name'] ?? 'Rent Pro' }} - @yield('title', 'Find Your Ideal Place')</title>

    <!-- Meta Tags for SEO -->
    <meta name="description"
        content="{{ $site_settings['meta_description'] ?? 'Rent Pro is the best platform to find, buy, or sell properties. Browse thousands of listings today.' }}">

    <!-- Static Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="antialiased">
    <!-- Navigation -->
    <nav class="navbar {{ request()->routeIs('properties*', 'profile*') ? 'navbar-solid' : '' }}" id="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="logo">
                <i data-lucide="home" style="width: 32px; height: 32px; color: var(--primary);"></i>
                <span>Rent<span class="accent-text"> Pro</span></span>
            </a>

            <ul class="nav-links">
                <li><a href="{{ route('home') }}"
                        class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('about') }}"
                        class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
                <li><a href="{{ route('properties') }}"
                        class="nav-link {{ request()->routeIs('properties') ? 'active' : '' }}">Properties</a></li>
                <li><a href="{{ route('services') }}"
                        class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}">Services</a></li>
                <li><a href="{{ route('contact') }}"
                        class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
            </ul>

            <div class="nav-actions">
                @auth('web')
                    <span class="nav-link hide-mobile" style="color: var(--primary); font-weight: 700;">{{ Auth::guard('web')->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="padding: 10px 25px;">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 10px 25px; margin-right: 10px;">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline" style="padding: 10px 25px; border-color: var(--primary); color: var(--primary);">Sign Up</a>
                @endauth
                <button class="mobile-menu-toggle" id="mobile-menu-toggle" style="margin-left: 15px;">
                    <i data-lucide="menu"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu" id="mobile-menu">
        <div class="mobile-menu-header">
            <a href="{{ route('home') }}" class="logo">
                <i data-lucide="home" style="width: 32px; height: 32px; color: var(--primary);"></i>
                <span>Rent<span class="accent-text"> Pro</span></span>
            </a>
            <button class="mobile-menu-close" id="mobile-menu-close">
                <i data-lucide="x"></i>
            </button>
        </div>
        <ul style="list-style: none; padding: 20px;">
            <li><a href="{{ route('home') }}" class="nav-link"
                    style="display: block; padding: 15px 0; font-size: 18px; border-bottom: 1px solid #222;">Home</a>
            </li>
            <li><a href="{{ route('about') }}" class="nav-link"
                    style="display: block; padding: 15px 0; font-size: 18px; border-bottom: 1px solid #222;">About</a>
            </li>
            <li><a href="{{ route('properties') }}" class="nav-link"
                    style="display: block; padding: 15px 0; font-size: 18px; border-bottom: 1px solid #222;">Properties</a>
            </li>
            <li><a href="{{ route('contact') }}" class="nav-link"
                    style="display: block; padding: 15px 0; font-size: 18px; border-bottom: 1px solid #222;">Contact</a>
            </li>

            @auth('web')
                <li style="margin-top: 30px; text-align: center;">
                    <span style="color: var(--primary); font-size: 20px; font-weight: 800;">{{ Auth::guard('web')->user()->name }}</span>
                </li>
                <li style="margin-top: 15px;">
                    <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Logout</button>
                    </form>
                </li>
            @else
                <li style="margin-top: 30px;"><a href="{{ route('login') }}" class="btn btn-primary"
                        style="width: 100%;">Login</a></li>
                <li style="margin-top: 15px;"><a href="{{ route('register') }}" class="btn btn-outline"
                        style="width: 100%; border-color: var(--primary); color: var(--primary);">Sign Up</a></li>
            @endauth
        </ul>
    </div>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer
        style="background: #0F0F0F; padding: 100px 0 40px; border-top: 1px solid rgba(255,255,255,0.05); color: white;">
        <div class="container">
            <div class="footer-grid"
                style="display: grid; grid-template-columns: 1.5fr 1fr 1fr 1.5fr; gap: 60px; margin-bottom: 80px;">
                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="logo"
                        style="margin-bottom: 25px; display: flex; align-items: center; gap: 10px; font-size: 28px; color: white;">
                        <i data-lucide="home" style="width: 36px; height: 36px; color: var(--primary);"></i>
                        <span>Rent<span class="accent-text"> Pro</span></span>
                    </a>
                    <p style="color: #888; line-height: 1.8; margin-bottom: 30px; font-size: 16px;">
                        {{ $site_settings['footer_description'] ?? 'The smartest way to rent verified properties with zero brokerage and seamless digital documentation.' }}
                    </p>
                    <div style="display: flex; gap: 15px;">
                        <a href="#"
                            style="width: 45px; height: 45px; border-radius: 50%; background: #1A1A1A; display: flex; align-items: center; justify-content: center; color: white; transition: var(--transition);"
                            onmouseover="this.style.background='var(--primary)'"
                            onmouseout="this.style.background='#1A1A1A'"><i data-lucide="twitter"
                                style="width: 20px;"></i></a>
                        <a href="#"
                            style="width: 45px; height: 45px; border-radius: 50%; background: #1A1A1A; display: flex; align-items: center; justify-content: center; color: white; transition: var(--transition);"
                            onmouseover="this.style.background='var(--primary)'"
                            onmouseout="this.style.background='#1A1A1A'"><i data-lucide="instagram"
                                style="width: 20px;"></i></a>
                        <a href="#"
                            style="width: 45px; height: 45px; border-radius: 50%; background: #1A1A1A; display: flex; align-items: center; justify-content: center; color: white; transition: var(--transition);"
                            onmouseover="this.style.background='var(--primary)'"
                            onmouseout="this.style.background='#1A1A1A'"><i data-lucide="facebook"
                                style="width: 20px;"></i></a>
                        <a href="#"
                            style="width: 45px; height: 45px; border-radius: 50%; background: #1A1A1A; display: flex; align-items: center; justify-content: center; color: white; transition: var(--transition);"
                            onmouseover="this.style.background='var(--primary)'"
                            onmouseout="this.style.background='#1A1A1A'"><i data-lucide="linkedin"
                                style="width: 20px;"></i></a>
                    </div>
                </div>

                <div class="footer-links">
                    <h4 style="color: white; font-size: 20px; margin-bottom: 30px;">Quick Links</h4>
                    <ul style="display: grid; gap: 15px;">
                        <li><a href="{{ route('home') }}" style="color: #888; transition: var(--transition);"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='#888'">Home</a></li>
                        <li><a href="{{ route('about') }}" style="color: #888; transition: var(--transition);"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='#888'">About Us</a></li>
                        <li><a href="{{ route('properties') }}" style="color: #888; transition: var(--transition);"
                                onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='#888'">All
                                Properties</a></li>
                        <li><a href="{{ route('services') }}" style="color: #888; transition: var(--transition);"
                                onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='#888'">Our
                                Services</a></li>
                        <li><a href="{{ route('contact') }}" style="color: #888; transition: var(--transition);"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='#888'">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4 style="color: white; font-size: 20px; margin-bottom: 30px;">Support</h4>
                    <ul style="display: grid; gap: 15px;">
                        <li><a href="{{ route('help') }}" style="color: #888; transition: var(--transition);"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='#888'">Help Center</a></li>
                        <li><a href="{{ route('privacy') }}" style="color: #888; transition: var(--transition);"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='#888'">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}" style="color: #888; transition: var(--transition);"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='#888'">Terms of Service</a></li>
                        <li><a href="{{ route('faqs') }}" style="color: #888; transition: var(--transition);"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='#888'">FAQs</a></li>
                        <li><a href="{{ route('security') }}" style="color: #888; transition: var(--transition);"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='#888'">Security</a></li>
                    </ul>
                </div>

                <div class="footer-newsletter">
                    <h4 style="color: white; font-size: 20px; margin-bottom: 30px;">Stay in the loop</h4>
                    <p style="color: #888; margin-bottom: 25px;">Subscribe to receive the latest property alerts and
                        market updates.</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" style="position: relative;">
                        @csrf
                        <input type="email" name="email" placeholder="Your Email Address" required
                            style="width: 100%; padding: 18px 25px; border-radius: 50px; background: #1A1A1A; border: 1px solid #333; color: white; outline: none;">
                        <button type="submit"
                            style="position: absolute; right: 5px; top: 5px; width: 48px; height: 48px; border-radius: 50%; background: var(--primary); border: none; color: white; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: var(--transition);"
                            onmouseover="this.style.transform='scale(1.05)'"
                            onmouseout="this.style.transform='scale(1)'">
                            <i data-lucide="arrow-right" style="width: 20px;"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div
                style="padding-top: 40px; border-top: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                <p style="color: #666; font-size: 14px;">&copy; {{ date('Y') }} Rent Pro Technologies. All Rights
                    Reserved.</p>
                <div style="display: flex; gap: 30px;">
                    <a href="{{ route('privacy') }}"
                        style="color: #666; font-size: 14px; transition: var(--transition);"
                        onmouseover="this.style.color='white'" onmouseout="this.style.color='#666'">Privacy</a>
                    <a href="{{ route('terms') }}" style="color: #666; font-size: 14px; transition: var(--transition);"
                        onmouseover="this.style.color='white'" onmouseout="this.style.color='#666'">Terms</a>
                    <a href="{{ route('help') }}" style="color: #666; font-size: 14px; transition: var(--transition);"
                        onmouseover="this.style.color='white'" onmouseout="this.style.color='#666'">Support</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Static Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        lucide.createIcons();
    </script>
</body>

</html>
