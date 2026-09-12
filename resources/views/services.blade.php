@extends('layouts.app')

@section('title', 'Our Services — Rent-Bro Property & Rental Management')
@section('meta-description', 'Explore Rent-Bro comprehensive property services: automated digital leasing, certified title verification, tenant screening, and 24/7 concierge.')
@section('body-class', 'services-page')

@section('content')
  <!-- Services Hero -->
  <div style="padding-top: 150px; padding-bottom: 50px; max-width: 1200px; margin: 0 auto; padding-left: 30px; padding-right: 30px; text-align: center;">
    <div class="subtitle-badge" style="justify-content: center; margin-bottom: 12px;">
      <span class="gold-accent-line"></span>
      <span class="badge-text">COMPREHENSIVE MANAGEMENT SUITE</span>
    </div>
    <h1 style="font-family: var(--font-serif); font-size: clamp(40px, 5.5vw, 62px); font-weight: 600; color: #ffffff; margin-bottom: 18px; line-height: 1.15;">
      {{ $cms['services_hero']->title ?? 'End-to-End Luxury Property Services' }}
    </h1>
    <p style="color: rgba(255,255,255,0.75); max-width: 720px; margin: 0 auto; font-size: 16px; line-height: 1.7;">
      {{ $cms['services_hero']->subtitle ?? 'From automated digital tenancy covenants to institutional asset stewardship, discover how Rent-Bro maximizes net rental yields, enforces title security, and eliminates landlord friction.' }}
    </p>
  </div>

  <!-- Horizontal Continuous Services Carousel Section -->
  <div class="services-slider-wrapper">
    <div class="services-carousel-track" id="services-carousel-track">
      @php
        $serviceBlocks = isset($cms['slider_cards']) ? $cms['slider_cards']->blocks : collect();
      @endphp
      @if($serviceBlocks && $serviceBlocks->count() > 0)
        @foreach($serviceBlocks as $card)
          <div class="service-carousel-card">
            <div class="service-card-icon-wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 28px; height: 28px;">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
              </svg>
            </div>
            <div class="service-card-badge">{{ $card->subtitle ?: 'PREMIER SERVICE' }}</div>
            <h3 class="service-card-title">{{ $card->title }}</h3>
            <p class="service-card-desc">
              {{ $card->content }}
            </p>
          </div>
        @endforeach
      @else
        <!-- Card 1 -->
        <div class="service-carousel-card">
          <div class="service-card-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 28px; height: 28px;">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
          </div>
          <div class="service-card-badge">LEGAL DUE DILIGENCE</div>
          <h3 class="service-card-title">Title &amp; Deed Verification</h3>
          <p class="service-card-desc">
            Every residential estate and commercial asset undergoes thorough municipal registry audits, encumbrance checks, and title forensics to guarantee 100% dispute-free occupancy.
          </p>
        </div>

        <!-- Card 2 -->
        <div class="service-carousel-card">
          <div class="service-card-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 28px; height: 28px;">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
              <polyline points="14 2 14 8 20 8"/>
              <line x1="16" y1="13" x2="8" y2="13"/>
              <line x1="16" y1="17" x2="8" y2="17"/>
              <polyline points="10 9 9 9 8 9"/>
            </svg>
          </div>
          <div class="service-card-badge">DIGITAL LEASING</div>
          <h3 class="service-card-title">Instant Digital Leases</h3>
          <p class="service-card-desc">
            Legally binding electronic tenancy covenants executed seamlessly with cryptographic authentication. Automated stamping, customized clauses, and instant cloud archiving.
          </p>
        </div>

        <!-- Card 3 -->
        <div class="service-carousel-card">
          <div class="service-card-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 28px; height: 28px;">
              <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
              <circle cx="8.5" cy="7" r="4"/>
              <polyline points="17 11 19 13 23 9"/>
            </svg>
          </div>
          <div class="service-card-badge">OCCUPANT AUDITING</div>
          <h3 class="service-card-title">Rigorous Tenant Screening</h3>
          <p class="service-card-desc">
            Proprietary multi-tier vetting assessing creditworthiness, source of income, corporate background, and historical tenancy references to place exemplary residents.
          </p>
        </div>

        <!-- Card 4 -->
        <div class="service-carousel-card">
          <div class="service-card-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 28px; height: 28px;">
              <circle cx="12" cy="12" r="3"/>
              <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
            </svg>
          </div>
          <div class="service-card-badge">CONCIERGE &amp; FACILITY</div>
          <h3 class="service-card-title">24/7 Rapid Maintenance</h3>
          <p class="service-card-desc">
            Automated resident ticketing connected directly to certified electrical, plumbing, and HVAC master tradesmen. Real-time photographic approvals and transparent invoicing.
          </p>
        </div>

        <!-- Card 5 -->
        <div class="service-carousel-card">
          <div class="service-card-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 28px; height: 28px;">
              <line x1="12" y1="1" x2="12" y2="23"/>
              <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
          </div>
          <div class="service-card-badge">FINANCIAL ESCROW</div>
          <h3 class="service-card-title">Automated Rent Collection</h3>
          <p class="service-card-desc">
            Direct debit, wire transfer, and localized payment gateway integration. Automated monthly ledger balancing, prompt security deposit safeguarding, and instant owner payouts.
          </p>
        </div>

        <!-- Card 6 -->
        <div class="service-carousel-card">
          <div class="service-card-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 28px; height: 28px;">
              <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
            </svg>
          </div>
          <div class="service-card-badge">PORTFOLIO INTELLIGENCE</div>
          <h3 class="service-card-title">Yield &amp; Price Optimization</h3>
          <p class="service-card-desc">
            Hyper-local pricing algorithms that calibrate rent according to season, sub-market inventory, and tenant demand curves, minimizing vacancy intervals and driving annual ROI.
          </p>
        </div>

        <!-- Card 7 -->
        <div class="service-carousel-card">
          <div class="service-card-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 28px; height: 28px;">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
              <line x1="3" y1="9" x2="21" y2="9"/>
              <line x1="9" y1="21" x2="9" y2="9"/>
            </svg>
          </div>
          <div class="service-card-badge">ARCHITECTURAL PRESENTATION</div>
          <h3 class="service-card-title">Luxury Staging &amp; Media</h3>
          <p class="service-card-desc">
            High-end architectural photography, 4K video walk-throughs, and spatial staging guidance that positions your luxury listing ahead of ordinary market comps.
          </p>
        </div>

        <!-- Card 8 -->
        <div class="service-carousel-card">
          <div class="service-card-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 28px; height: 28px;">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
              <path d="M14 2v6h6"/>
              <path d="M16 13H8"/>
              <path d="M16 17H8"/>
              <path d="M10 9H8"/>
            </svg>
          </div>
          <div class="service-card-badge">STATUTORY COMPLIANCE</div>
          <h3 class="service-card-title">Tax &amp; Municipal Advisory</h3>
          <p class="service-card-desc">
            Annual property tax reconciliations, municipal utility certifications, withholding statements, and structured documentation prepared for private family offices and audit readiness.
          </p>
        </div>
      @endif

    </div>

    <!-- Carousel Controls: Left & Right Navigation Buttons with Loop -->
    <div class="services-nav-controls">
      <button class="btn-carousel-arrow" id="carousel-prev" aria-label="Previous Services">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 20px; height: 20px;">
          <path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </button>

      <span style="font-size: 12px; letter-spacing: 0.15em; color: var(--gold); font-weight: 700; text-transform: uppercase;">
        SWIPE / SCROLL CONTINUOUSLY
      </span>

      <button class="btn-carousel-arrow" id="carousel-next" aria-label="Next Services">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 20px; height: 20px;">
          <path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </button>
    </div>
  </div>

  <!-- Operational Workflow Section -->
  <div style="background: linear-gradient(180deg, rgba(255,255,255,0.03) 0%, rgba(255,255,255,0.01) 100%); border-top: 1px solid rgba(255,255,255,0.1); border-bottom: 1px solid rgba(255,255,255,0.1); padding: 90px 40px;">
    <div style="max-width: 1200px; margin: 0 auto;">
      <div style="text-align: center; margin-bottom: 60px;">
        <div class="subtitle-badge" style="justify-content: center; margin-bottom: 10px;">
          <span class="gold-accent-line"></span>
          <span class="badge-text">SEAMLESS ONBOARDING ARCHITECTURE</span>
        </div>
        <h2 style="font-family: var(--font-serif); font-size: clamp(34px, 4vw, 48px); color: #ffffff;">
          How Rent-Bro Operates
        </h2>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 30px;">
        
        <div class="pillar-card" style="padding: 36px 28px;">
          <div style="font-size: 32px; font-weight: 800; color: var(--gold); margin-bottom: 16px; font-family: var(--font-serif);">01</div>
          <h3 style="font-size: 20px; color: #ffffff; margin-bottom: 10px;">Portfolio Ingestion</h3>
          <p style="font-size: 14px; color: rgba(255,255,255,0.7); line-height: 1.6;">
            We inspect the property, perform municipal deed audits, and digitize unit configurations into our database.
          </p>
        </div>

        <div class="pillar-card" style="padding: 36px 28px;">
          <div style="font-size: 32px; font-weight: 800; color: var(--gold); margin-bottom: 16px; font-family: var(--font-serif);">02</div>
          <h3 style="font-size: 20px; color: #ffffff; margin-bottom: 10px;">Architectural Media</h3>
          <p style="font-size: 14px; color: rgba(255,255,255,0.7); line-height: 1.6;">
            Professional spatial capture, floorplan digitization, and listing syndication across our private network.
          </p>
        </div>

        <div class="pillar-card" style="padding: 36px 28px;">
          <div style="font-size: 32px; font-weight: 800; color: var(--gold); margin-bottom: 16px; font-family: var(--font-serif);">03</div>
          <h3 style="font-size: 20px; color: #ffffff; margin-bottom: 10px;">Vetted Placement</h3>
          <p style="font-size: 14px; color: rgba(255,255,255,0.7); line-height: 1.6;">
            Tenant profiling, biometric lease execution, and automated security deposit clearance with zero brokerage fees.
          </p>
        </div>

        <div class="pillar-card" style="padding: 36px 28px;">
          <div style="font-size: 32px; font-weight: 800; color: var(--gold); margin-bottom: 16px; font-family: var(--font-serif);">04</div>
          <h3 style="font-size: 20px; color: #ffffff; margin-bottom: 10px;">Passive Yield Inflow</h3>
          <p style="font-size: 14px; color: rgba(255,255,255,0.7); line-height: 1.6;">
            Monthly automated rental dispatches, maintenance coordination, and transparent real-time ledger accounting.
          </p>
        </div>

      </div>
    </div>
  </div>

  <!-- Advisory CTA Card -->
  <div style="max-width: 1200px; margin: 90px auto; padding: 0 30px;">
    <div style="background: linear-gradient(135deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0.02) 100%), rgba(10, 16, 28, 0.7); border: 1px solid rgba(244, 196, 48, 0.3); border-radius: 30px; padding: 60px 48px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 30px; box-shadow: 0 20px 60px rgba(0,0,0,0.6);">
      <div style="max-width: 650px;">
        <div class="subtitle-badge" style="margin-bottom: 8px;">PRIVATE CLIENT ADVISORY</div>
        <h2 style="font-family: var(--font-serif); font-size: 36px; color: #ffffff; margin-bottom: 12px;">
          Request a Bespoke Portfolio Proposal
        </h2>
        <p style="color: rgba(255,255,255,0.75); font-size: 15px; line-height: 1.7;">
          Whether you own an individual prime penthouse or an institutional residential building, our advisory team creates customized yield optimization structures tailored to your assets.
        </p>
      </div>

      <div>
        <a href="{{ route('contact') }}" class="btn-pill-gold" style="padding: 14px 34px; font-size: 14px; text-decoration: none;">
          <span>Connect with Advisory</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </div>
    </div>
  </div>

  <!-- Standard Luxury Footer (Clean Functional Navigation) -->
  <footer style="background: #030508; border-top: 1px solid rgba(255,255,255,0.1); padding: 50px 40px;">
    <div style="max-width: 1240px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
      <div class="logo">
        <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" stroke-width="1.8" stroke-linecap="round"/>
          <polyline points="9 22 9 12 15 12 15 22" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        <span class="logo-text">RENT<span style="color: var(--gold);">-BRO</span></span>
      </div>

      <div style="display: flex; gap: 24px; font-size: 13px;">
        <a href="{{ route('home') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Home</a>
        <a href="{{ route('services') }}" style="color: var(--gold); text-decoration: none; font-weight: 600;">Services</a>
        <a href="{{ route('about') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">About</a>
        <a href="{{ route('properties') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Properties</a>
        <a href="{{ route('contact') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Contact</a>
      </div>

      <div style="font-size: 13px; color: rgba(255,255,255,0.5);">
        &copy; {{ date('Y') }} RENT-BRO. All rights reserved.
      </div>
    </div>
  </footer>
@endsection

@section('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const track = document.getElementById('services-carousel-track');
      const btnPrev = document.getElementById('carousel-prev');
      const btnNext = document.getElementById('carousel-next');

      if (!track || !btnPrev || !btnNext) return;

      const cardWidth = 390; // card flex 360px + 28px gap

      btnNext.addEventListener('click', () => {
        const maxScroll = track.scrollWidth - track.clientWidth;
        if (track.scrollLeft >= maxScroll - 10) {
          // Loop back smoothly to beginning
          track.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
          track.scrollBy({ left: cardWidth, behavior: 'smooth' });
        }
      });

      btnPrev.addEventListener('click', () => {
        if (track.scrollLeft <= 10) {
          // Loop to end
          track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
        } else {
          track.scrollBy({ left: -cardWidth, behavior: 'smooth' });
        }
      });

      // Optional auto-loop timer on idle
      let autoLoop = setInterval(() => {
        const maxScroll = track.scrollWidth - track.clientWidth;
        if (track.scrollLeft >= maxScroll - 10) {
          track.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
          track.scrollBy({ left: cardWidth, behavior: 'smooth' });
        }
      }, 5000);

      track.addEventListener('mouseenter', () => clearInterval(autoLoop));
      track.addEventListener('touchstart', () => clearInterval(autoLoop));
    });
  </script>
@endsection
