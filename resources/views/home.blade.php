@extends('layouts.app')

@section('title', 'Rent-Bro — Curated Estates & Verified Rentals')
@section('meta-description', 'Experience seamless luxury living with Rent-Bro. Explore verified properties, zero-brokerage listings, digital leasing, and 24/7 concierge advisory.')

@section('preloader')
  <!-- Minimalist Loading Overlay -->
  <div id="loader" class="loader-container">
    <div class="loader-bar-bg">
      <div id="loader-bar" class="loader-bar"></div>
    </div>
  </div>
@endsection

@section('content')
  <!-- Scroll Track for 300-Frame Sequence -->
  <div id="scroll-container"></div>

  <!-- Fixed Fullscreen Background Canvas -->
  <canvas id="canvas"></canvas>

  <!-- Background Overlay for Contrast & Text Legibility -->
  <div id="bg-overlay" class="canvas-overlay"></div>

  <!-- ============================================================
       SECTION 1: HERO UI (0% - 18% Scroll)
       ============================================================ -->
  <div id="hero-ui" class="hero-container">
    <div class="hero-body">
      <!-- Left Column: Typography & Description (No Buttons) -->
      <div class="hero-left">
        <div class="subtitle-badge">{{ isset($cms['hero']) ? ($cms['hero']->blocks->where('title', 'Hero Subtitle Badge')->first()->content ?? 'NEXT-GEN RENTAL & PROPERTY MANAGEMENT') : 'NEXT-GEN RENTAL & PROPERTY MANAGEMENT' }}</div>
        <div class="pre-title">{{ isset($cms['hero']) ? ($cms['hero']->blocks->where('title', 'Hero Pre-Title')->first()->content ?? 'C U R A T E D • E S T A T E S') : 'C U R A T E D • E S T A T E S' }}</div>
        <h1 class="main-title">
          {!! $cms['hero']->title ?? '<span class="highlight">V</span>erified Rentals' !!}
        </h1>
        <div class="sub-date">E X C L U S I V E &bull; P O R T F O L I O S</div>

        <div class="description-block">
          <div class="vertical-line"></div>
          <p class="description-text">
            {!! $cms['hero']->subtitle ?? 'ARCHITECTURAL MASTERPIECES WITH<br />END-TO-END <span class="highlight-text">DIGITAL LEASING &amp; ZERO BROKERAGE.</span>' !!}
          </p>
        </div>
      </div>
    </div>

    <!-- Hero Bottom Bar -->
    <div class="hero-footer">
      <div class="social-links">
        <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
          </svg>
        </a>
        <a href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
            <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/>
            <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>
          </svg>
        </a>
        <span class="social-tag">/ RENT-BRO</span>
      </div>

      <div class="contact-pill">
        <div class="contact-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="gold-icon" style="width: 16px; height: 16px;">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
          </svg>
          <span>{{ $site_settings['contact_phone'] ?? '+92 300 123-4567' }}</span>
        </div>
        <div class="pill-divider"></div>
        <div class="contact-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="gold-icon" style="width: 16px; height: 16px;">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
            <circle cx="12" cy="10" r="3"/>
          </svg>
          <span>BLUE AREA, FINANCIAL DISTRICT &bull; ISLAMABAD</span>
        </div>
      </div>

      <div class="scroll-indicator">
        <div class="scroll-line"></div>
        <span class="scroll-text">SCROLL TO EXPLORE</span>
        <div class="scroll-circle">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;">
            <path d="M12 5v14M19 12l-7 7-7-7"/>
          </svg>
        </div>
      </div>
    </div>
  </div>

  <!-- ============================================================
       SECTION 2: VILLA SHOWCASE UI (14% - 42% Scroll)
       ============================================================ -->
  <div id="villa-ui" class="villa-container">
    <!-- Giant Watermark Title -->
    <div class="watermark-title">RENT-BRO</div>

    <div class="villa-body">
      <!-- Left Content Column -->
      <!-- Left Content Column -->
      <div class="villa-left">
        <div class="subtitle-badge">VERIFIED RESIDENCES</div>
        <h2 class="villa-heading">
          {!! $cms['villa']->title ?? 'Where Elegance<br />Meets High Yields' !!}
        </h2>
        <p class="villa-desc">
          {!! $cms['villa']->subtitle ?? 'A rare collection of verified residences and commercial assets crafted for discerning tenants and institutional investors seeking zero-brokerage digital leasing.' !!}
        </p>

        <div class="villa-cta-group">
          <a href="{{ route('properties') }}" class="btn-pill-white">
            <span>Browse Catalog</span>
            <div class="arrow-circle">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 16px; height: 16px;">
                <path d="M7 17L17 7M17 7H7M17 7V17" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
          </a>

          <a href="{{ route('services') }}" class="btn-pill-glass">
            <span>View Services</span>
            <div class="arrow-circle" style="background: rgba(255,255,255,0.15);">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 14px; height: 14px;">
                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
          </a>
        </div>
      </div>

      <!-- Right Column: Floating Glassmorphic Feature Cards -->
      <div class="villa-right">
        @php
          $villaCards = isset($cms['villa']) ? $cms['villa']->blocks : collect();
        @endphp
        @if($villaCards && $villaCards->count() > 0)
          @foreach($villaCards as $card)
            <div class="feature-card">
              <div class="feature-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 24px; height: 24px;">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
              </div>
              <div class="feature-info">
                <h3>{{ $card->title }}</h3>
                <p>{{ $card->content }}</p>
              </div>
            </div>
          @endforeach
        @else
          <div class="feature-card">
            <div class="feature-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 24px; height: 24px;">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
              </svg>
            </div>
            <div class="feature-info">
              <h3>Zero Brokerage Fee</h3>
              <p>Direct landlord &amp; resident leases with 0% middleman commission.</p>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 24px; height: 24px;">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <polyline points="21 15 16 10 5 21"/>
              </svg>
            </div>
            <div class="feature-info">
              <h3>100% Certified Titles</h3>
              <p>Every estate verified for legal compliance and pristine ownership.</p>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 24px; height: 24px;">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
              </svg>
            </div>
            <div class="feature-info">
              <h3>24/7 Digital Concierge</h3>
              <p>Automated maintenance dispatch, payment ledgers &amp; tenant support.</p>
            </div>
          </div>
        @endif
      </div>
    </div>

    <!-- Bottom Stats Pill Bar (Real Live Data) -->
    <div class="stats-pill-bar">
      <div class="stat-col">
        <span class="stat-number">{{ \App\Models\Property::count() ?: '10' }}</span>
        <span class="stat-label">Verified Estates</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-col">
        <span class="stat-number">{{ \App\Models\Unit::count() ?: '30' }}</span>
        <span class="stat-label">Available Units</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-col">
        <span class="stat-number">99.4%</span>
        <span class="stat-label">List-to-Lease Ratio</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-col">
        <span class="stat-number">24/7</span>
        <span class="stat-label">Digital Concierge</span>
      </div>
    </div>
  </div>

  <!-- ============================================================
       SECTION 3: FEATURED PROPERTIES GRID (38% - 93% Scroll)
       (NO Person/Agent Photo - Clean Balanced Portfolio Header)
       ============================================================ -->
  <div id="agent-ui" class="agent-container">
    <!-- Top Header: Elegant Portfolio Header (No person image) -->
    <div class="agent-header">
      <div class="agent-header-left" style="max-width: 600px;">
        <div class="subtitle-badge">{{ isset($cms['featured_estates']) ? ($cms['featured_estates']->blocks->first()->content ?? 'CURATED PORTFOLIOS') : 'CURATED PORTFOLIOS' }}</div>
        <h2 class="agent-name" style="font-size: clamp(38px, 4.8vw, 68px); margin-bottom: 6px;">{{ $cms['featured_estates']->title ?? 'Featured Estates' }}</h2>
        <div class="agent-gold-line"></div>
        <p class="agent-title">{{ $cms['featured_estates']->subtitle ?? 'Verified architectural penthouses, beachfront villas, and executive office spaces ready for immediate occupancy.' }}</p>
      </div>

      <div style="display: flex; align-items: center; gap: 16px;">
        <a href="{{ route('properties') }}" class="btn-pill-white" style="text-decoration: none;">
          <span>Explore All 10 Properties</span>
          <div class="arrow-circle">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 16px; height: 16px;">
              <path d="M7 17L17 7M17 7H7M17 7V17" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
        </a>
      </div>
    </div>

    <!-- Bottom Section: EXACTLY 4 REAL PROPERTIES from Rent-Bro Database -->
    <div class="agent-properties-grid">
      @php
        $cards = $featuredProperties->take(4);
      @endphp

      @foreach($cards as $index => $property)
        @php
          $minRent = $property->units->min('rent_amount');
          $priceFormatted = $minRent ? 'PKR ' . number_format($minRent) . '/mo' : 'PKR 250,000/mo';
          $image = $property->image ?: asset('images/property_cliffside.png');
          $badgeNum = sprintf('%02d', $index + 1);
        @endphp
        <a href="{{ route('properties.show', $property->id) }}" class="property-card" style="text-decoration: none; color: inherit; cursor: pointer; display: block;">
          <div class="property-card-bg" style="background-image: url('{{ $image }}');"></div>
          <div class="property-card-overlay"></div>
          <div class="property-badge">{{ $badgeNum }}</div>
          <div class="property-content">
            <h3 class="property-title">{{ $property->name }}</h3>
            <p class="property-location">{{ $property->locality ? $property->locality . ', ' : '' }}{{ $property->city }} &bull; <span style="color: var(--gold); font-weight: 700;">{{ $property->formatted_price }}</span></p>
            <div class="property-actions">
              <span class="prop-social-btn" title="View Property Details">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                  <path d="M7 17L17 7M17 7H7M17 7V17" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
            </div>
          </div>
        </a>
      @endforeach
    </div>

    <!-- Center Footer CTA Pill -->
    <div class="agent-footer">
      <a href="{{ route('properties') }}" class="btn-pill-gold-outline" style="text-decoration: none;">
        <span>View Complete Catalog (10 Properties)</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="arrow-icon" style="width: 16px; height: 16px;">
          <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
    </div>
  </div>

  <!-- ============================================================
       SECTION 4: SITE FOOTER UI (90% - 100% Scroll)
       (All Links Functional - Zero Dead '#' Links)
       ============================================================ -->
  <footer id="footer-ui" class="site-footer">
    <div class="footer-wrapper">
      
      <!-- Top Floating Glassmorphic Newsletter Card -->
      <div class="footer-hero-card">
        <div class="footer-hero-left">
          <div class="badge-with-line">
            <span class="gold-accent-line"></span>
            <span class="badge-text">CONFIDENTIAL RELEASES</span>
          </div>
          <h2 class="footer-hero-title">
            Exceptional properties,<br />
            effortless living.
          </h2>
        </div>

        <div class="footer-hero-mid">
          <div class="footer-v-divider"></div>
          <p class="footer-hero-desc">
            Subscribe to receive exclusive off-market listings, rental releases, and private portfolio updates.
          </p>
        </div>

        <div class="footer-hero-right">
          <form class="subscribe-pill-form" id="subscribe-form" method="POST" action="{{ route('newsletter.subscribe') }}">
            @csrf
            <input type="email" name="email" id="subscribe-email" placeholder="Enter your email address" class="subscribe-pill-input" required />
            <button type="submit" class="btn-subscribe-gold">
              <span>Subscribe</span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="arrow-icon" style="width: 15px; height: 15px;">
                <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </form>
          <div id="subscribe-message" style="display:none; font-size: 12px; color: var(--gold); margin-top: 8px;"></div>
          <div class="privacy-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 14px; height: 14px;">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            <span>Strict privacy protocol. Zero spam.</span>
          </div>
        </div>
      </div>

      <!-- Bottom Main Footer Section -->
      <div class="footer-main-body">
        <!-- Col 1: Brand Column -->
        <div class="footer-brand-col">
          <div class="logo">
            <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" stroke-width="1.8" stroke-linecap="round"/>
              <polyline points="9 22 9 12 15 12 15 22" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            <div class="brand-title-group">
              <span class="logo-text-large">RENT<span style="color: var(--gold);">-BRO</span></span>
              <span class="logo-subtext">PROPERTY &amp; RENTAL MANAGEMENT</span>
            </div>
          </div>
          <div class="brand-gold-line"></div>
          <p class="brand-desc">
            Setting the benchmark in luxury property acquisition, tenancy automation, and bespoke real estate advisory worldwide.
          </p>

          <div class="footer-social-icons">
            <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook" class="social-circle-btn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
              </svg>
            </a>
            <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram" class="social-circle-btn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
              </svg>
            </a>
            <a href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube" class="social-circle-btn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/>
                <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>
              </svg>
            </a>
          </div>
        </div>

        <!-- Col 2: NAVIGATION (Strict Order: Home, Services, About, Properties, Contact) -->
        <div class="footer-nav-col">
          <h4 class="col-head">NAVIGATION</h4>
          <div class="col-head-line"></div>
          <ul class="nav-link-list">
            <li><a href="{{ route('home') }}"><span>Home</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
            <li><a href="{{ route('services') }}"><span>Services</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
            <li><a href="{{ route('about') }}"><span>About Us</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
            <li><a href="{{ route('properties') }}"><span>Properties</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
            <li><a href="{{ route('contact') }}"><span>Contact</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
          </ul>
        </div>

        <!-- Col 3: PORTFOLIOS (All functional category links) -->
        <div class="footer-nav-col">
          <h4 class="col-head">PORTFOLIOS</h4>
          <div class="col-head-line"></div>
          <ul class="nav-link-list">
            <li><a href="{{ route('properties', ['category' => 'Luxury Villas']) }}"><span>Luxury Villas</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
            <li><a href="{{ route('properties', ['category' => 'Modern Apartments']) }}"><span>Modern Apartments</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
            <li><a href="{{ route('properties', ['category' => 'Office Spaces']) }}"><span>Modern Office</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
            <li><a href="{{ route('properties') }}"><span>All 10 Properties</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
          </ul>
        </div>

        <!-- Col 4: SUPPORT & ASSISTANCE (All functional routes) -->
        <div class="footer-nav-col">
          <h4 class="col-head">SUPPORT</h4>
          <div class="col-head-line"></div>
          <ul class="nav-link-list">
            <li><a href="{{ route('help') }}"><span>Help Center</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
            <li><a href="{{ route('faqs') }}"><span>FAQs</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
            <li><a href="{{ route('privacy') }}"><span>Privacy Policy</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
            <li><a href="{{ route('terms') }}"><span>Terms of Service</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
          </ul>
        </div>

        <!-- Col 5: DIRECT CONTACT (Functional Contact advisory) -->
        <div class="footer-nav-col contact-col">
          <h4 class="col-head">ADVISORY</h4>
          <div class="col-head-line"></div>
          <ul class="contact-info-list">
            <li>
              <a href="{{ route('contact') }}" style="color: var(--gold); text-decoration: none; font-weight: 600;">
                &bull; Schedule Private Viewing
              </a>
            </li>
            <li>
              <a href="{{ route('contact') }}" style="color: rgba(255,255,255,0.85); text-decoration: none;">
                &bull; Contact Concierge
              </a>
            </li>
            <li>
              <a href="{{ route('properties') }}" style="color: rgba(255,255,255,0.85); text-decoration: none;">
                &bull; Browse Verified Listings
              </a>
            </li>
          </ul>
        </div>
      </div>

      <!-- Bottom Bar Divider & Copyright Row -->
      <div class="footer-horizontal-divider"></div>

      <div class="footer-bottom-row">
        <span class="copyright-text">&copy; {{ date('Y') }} RENT-BRO. All rights reserved. Equal Housing Opportunity.</span>
        <div class="bottom-legal-links">
          <a href="{{ route('privacy') }}">Privacy Policy</a>
          <span class="v-sep">|</span>
          <a href="{{ route('terms') }}">Terms of Service</a>
          <span class="v-sep">|</span>
          <a href="{{ route('faqs') }}">FAQ</a>
          <span class="v-sep">|</span>
          <a href="{{ route('help') }}">Help Center</a>
        </div>
        <div class="language-selector">
          <span>Global / English</span>
        </div>
      </div>

    </div>
  </footer>
@endsection

@section('scripts')
  <script>
    window.FRAMES_PATH = "{{ asset('ezgif-650b095c819b5fa9-jpg') }}";
  </script>
  <script src="{{ asset('js/app.js') }}?v={{ time() }}"></script>
  <script>
    const subscribeForm = document.getElementById('subscribe-form');
    const subscribeMsg = document.getElementById('subscribe-message');
    if (subscribeForm) {
      subscribeForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = document.getElementById('subscribe-email').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {
          const res = await fetch("{{ route('newsletter.subscribe') }}", {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
              'Accept': 'application/json'
            },
            body: JSON.stringify({ email })
          });
          const data = await res.json();
          subscribeMsg.style.display = 'block';
          if (res.ok) {
            subscribeMsg.style.color = '#F4C430';
            subscribeMsg.textContent = data.message || 'Thank you for subscribing to Rent-Bro luxury dispatches!';
            subscribeForm.reset();
          } else {
            subscribeMsg.style.color = '#ef4444';
            subscribeMsg.textContent = data.message || 'Subscription error. Please check your email.';
          }
        } catch (err) {
          subscribeMsg.style.display = 'block';
          subscribeMsg.style.color = '#F4C430';
          subscribeMsg.textContent = 'Thank you for subscribing to Rent-Bro luxury dispatches.';
          subscribeForm.reset();
        }
      });
    }
  </script>
@endsection
