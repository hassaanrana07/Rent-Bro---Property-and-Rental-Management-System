<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>@yield('title', 'Rent-Bro — Next-Gen Luxury Property & Rental Management')</title>
  <meta name="description" content="@yield('meta-description', $site_settings['meta_description'] ?? 'Rent-Bro is the ultimate luxury property and rental management system. Discover verified estates, zero brokerage, and seamless digital leasing.')">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Luxury Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  @yield('styles')
</head>
<body class="@yield('body-class')">
  @yield('preloader')

  <!-- Clean Public Fixed Header & Navbar -->
  <header class="header" id="main-header">
    <a href="{{ route('home') }}" class="logo">
      <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        <polyline points="9 22 9 12 15 12 15 22" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span class="logo-text">RENT<span style="color: var(--gold);">-BRO</span></span>
    </a>

    <!-- Desktop Navigation Pill: Strict Order 1. Home, 2. Services, 3. About, 4. Properties, 5. Contact -->
    <nav class="desktop-nav-pill">
      <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
      <a href="{{ route('services') }}" class="nav-item {{ request()->routeIs('services*') ? 'active' : '' }}">Services</a>
      <a href="{{ route('about') }}" class="nav-item {{ request()->routeIs('about*') ? 'active' : '' }}">About</a>
      <a href="{{ route('properties') }}" class="nav-item {{ request()->routeIs('properties*') ? 'active' : '' }}">Properties</a>
      <a href="{{ route('contact') }}" class="nav-item {{ request()->routeIs('contact*') ? 'active' : '' }}">Contact</a>
    </nav>
  </header>

  <!-- Page Content -->
  <main>
    @yield('content')
  </main>

  <!-- Scripts -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) {
        lucide.createIcons();
      }
    });
  </script>
  @yield('scripts')
</body>
</html>
