@extends('layouts.app')

@section('title', 'About Us — Rent-Bro Luxury Estates & Tenancy')
@section('meta-description', 'Discover the Rent-Bro legacy: pioneering zero-brokerage luxury rentals, verified architectural acquisitions, and digital tenancy automation.')
@section('body-class', 'about-page')

@section('content')
  <!-- About Hero Section -->
  <section class="about-hero" style="padding-top: 150px; padding-bottom: 70px;">
    <div class="about-hero-content" style="max-width: 900px; margin: 0 auto; text-align: center; padding: 0 30px;">
      <div class="subtitle-badge" style="justify-content: center; margin-bottom: 12px;">
        <span class="gold-accent-line"></span>
        <span class="badge-text">OUR ORIGIN &amp; ARCHITECTURAL VISION</span>
      </div>
      <h1 class="about-hero-title" style="font-size: clamp(40px, 5.5vw, 64px); font-weight: 600; color: #ffffff; margin-bottom: 20px; line-height: 1.15;">
        Redefining Modern Real Estate &amp; Digital Tenancy
      </h1>
      <p class="about-hero-desc" style="font-size: 16px; color: rgba(255,255,255,0.75); line-height: 1.8; max-width: 750px; margin: 0 auto;">
        Rent-Bro was conceived to eliminate friction, opaque fees, and paper bureaucracy from the luxury property ecosystem. By uniting legal title verification with cryptographic digital leasing, we deliver effortless tenancy for owners and residents alike.
      </p>
    </div>
  </section>

  <!-- Detailed Company Heritage & Origin Story -->
  <section style="max-width: 1240px; margin: 0 auto 90px auto; padding: 0 30px;">
    <div style="display: grid; grid-template-columns: 1.1fr 1fr; gap: 50px; align-items: center; background: linear-gradient(135deg, rgba(255,255,255,0.06) 0%, rgba(255,255,255,0.02) 100%), rgba(10,16,28,0.6); border: 1px solid rgba(255,255,255,0.16); border-radius: 30px; padding: 50px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
      <div>
        <div class="subtitle-badge" style="margin-bottom: 10px;">
          <span class="gold-accent-line"></span>
          <span class="badge-text">THE RENT-BRO NARRATIVE</span>
        </div>
        <h2 style="font-family: var(--font-serif); font-size: clamp(30px, 3.5vw, 42px); color: #ffffff; margin-bottom: 20px; line-height: 1.25;">
          Bridging Architectural Grandeur with Frictionless Technology
        </h2>
        <p style="color: rgba(255,255,255,0.8); font-size: 15px; line-height: 1.8; margin-bottom: 18px;">
          For decades, high-net-worth individuals, corporate expats, and property investors have navigated a fragmented marketplace riddled with exorbitant brokerage fees, unverified property documents, and sluggish manual lease cycles.
        </p>
        <p style="color: rgba(255,255,255,0.8); font-size: 15px; line-height: 1.8; margin-bottom: 18px;">
          Rent-Bro was established as a premier digital property and rental management ecosystem. What began as a curated private registry of prime properties in major financial hubs has developed into an integrated platform overseeing verified estates, digital lease issuance, automated escrow collections, and 24/7 concierge operations.
        </p>
        <p style="color: rgba(255,255,255,0.8); font-size: 15px; line-height: 1.8;">
          Today, Rent-Bro connects discerning tenants directly with verified institutional and private owners—delivering complete legal transparency, guaranteed zero brokerage, and institutional-grade portfolio peace of mind.
        </p>
      </div>

      <div style="position: relative; border-radius: 24px; overflow: hidden; border: 1px solid rgba(255,255,255,0.2); box-shadow: 0 20px 50px rgba(0,0,0,0.6); height: 100%; min-height: 380px;">
        <img src="{{ asset('images/property_cliffside.png') }}" alt="Rent-Bro Architectural Estate" style="width: 100%; height: 100%; object-fit: cover; display: block;" />
        <div style="position: absolute; inset: 0; background: linear-gradient(180deg, transparent 40%, rgba(4,7,14,0.85) 100%);"></div>
        <div style="position: absolute; bottom: 30px; left: 30px; right: 30px;">
          <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.3em; color: var(--gold); margin-bottom: 6px;">PORTFOLIO STANDARD</div>
          <div style="font-family: var(--font-serif); font-size: 24px; color: #ffffff;">100% Certified Legal Titles &bull; Zero Brokerage</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Operating Principles / Why Choose Rent-Bro -->
  <section style="background: linear-gradient(180deg, rgba(255,255,255,0.03) 0%, rgba(255,255,255,0.01) 100%); border-top: 1px solid rgba(255,255,255,0.1); border-bottom: 1px solid rgba(255,255,255,0.1); padding: 90px 30px;">
    <div style="max-width: 1240px; margin: 0 auto;">
      <div style="text-align: center; margin-bottom: 60px;">
        <div class="subtitle-badge" style="justify-content: center; margin-bottom: 10px;">
          <span class="gold-accent-line"></span>
          <span class="badge-text">FUNDAMENTAL PILLARS</span>
        </div>
        <h2 style="font-family: var(--font-serif); font-size: clamp(34px, 4vw, 48px); color: #ffffff;">
          Why Discerning Clients Choose Rent-Bro
        </h2>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
        
        <div class="pillar-card" style="padding: 38px 30px;">
          <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 12px;">DIRECT &amp; TRANSPARENT</div>
          <h3 style="font-family: var(--font-serif); font-size: 24px; color: #ffffff; margin-bottom: 12px;">Zero Brokerage</h3>
          <p style="color: rgba(255,255,255,0.75); font-size: 14.5px; line-height: 1.7;">
            We eliminate commission brokers. Tenants contract directly with verified estate managers, saving hundreds of thousands in unnecessary transaction fees.
          </p>
        </div>

        <div class="pillar-card" style="padding: 38px 30px;">
          <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 12px;">INSTITUTIONAL RIGOR</div>
          <h3 style="font-family: var(--font-serif); font-size: 24px; color: #ffffff; margin-bottom: 12px;">Title Certification</h3>
          <p style="color: rgba(255,255,255,0.75); font-size: 14.5px; line-height: 1.7;">
            Every single property listed on Rent-Bro is audited against municipal land records and property tax registers to ensure 100% dispute-free occupancy.
          </p>
        </div>

        <div class="pillar-card" style="padding: 38px 30px;">
          <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 12px;">FRICTIONLESS LEASING</div>
          <h3 style="font-family: var(--font-serif); font-size: 24px; color: #ffffff; margin-bottom: 12px;">Instant Digital Agreements</h3>
          <p style="color: rgba(255,255,255,0.75); font-size: 14.5px; line-height: 1.7;">
            Digital leases signed biometrically, automated rent escrow dispatch, and instant security deposits managed with bank-grade encryption protocols.
          </p>
        </div>

        <div class="pillar-card" style="padding: 38px 30px;">
          <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 12px;">24/7 CONCIERGE CARE</div>
          <h3 style="font-family: var(--font-serif); font-size: 24px; color: #ffffff; margin-bottom: 12px;">Automated Maintenance</h3>
          <p style="color: rgba(255,255,255,0.75); font-size: 14.5px; line-height: 1.7;">
            Rapid emergency response with pre-screened master tradesmen. Instant quotation approval, photographic milestone verification, and transparent debit ledgers.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- Executive Team & Leadership Section (Professional Roles - No fabricated photos) -->
  <section style="max-width: 1240px; margin: 90px auto; padding: 0 30px;">
    <div style="text-align: center; margin-bottom: 60px;">
      <div class="subtitle-badge" style="justify-content: center; margin-bottom: 10px;">
        <span class="gold-accent-line"></span>
        <span class="badge-text">ORGANIZATIONAL GOVERNANCE</span>
      </div>
      <h2 style="font-family: var(--font-serif); font-size: clamp(34px, 4vw, 48px); color: #ffffff; margin-bottom: 14px;">
        Executive Leadership Team
      </h2>
      <p style="color: rgba(255,255,255,0.7); max-width: 650px; margin: 0 auto; font-size: 15px; line-height: 1.7;">
        Rent-Bro is guided by senior real estate specialists, fintech engineers, and asset management veterans dedicated to setting international standards in tenancy.
      </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 30px;">
      
      <!-- Leader 1: CEO -->
      <div class="pillar-card" style="padding: 36px 28px; text-align: center; display: flex; flex-direction: column; align-items: center;">
        <div style="width: 72px; height: 72px; border-radius: 50%; background: rgba(244,196,48,0.12); border: 2px solid var(--gold); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: var(--gold);">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 32px; height: 32px;">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
          </svg>
        </div>
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 8px;">EXECUTIVE STRATEGY</div>
        <h3 style="font-family: var(--font-serif); font-size: 22px; color: #ffffff; margin-bottom: 6px;">Chief Executive Officer</h3>
        <p style="color: rgba(255,255,255,0.65); font-size: 13px; margin-bottom: 16px;">Founding Partner &bull; Corporate Vision</p>
        <p style="color: rgba(255,255,255,0.75); font-size: 13.5px; line-height: 1.6;">
          Leads firm-wide strategic expansion, institutional landlord syndication, and sovereign wealth portfolio advisory.
        </p>
      </div>

      <!-- Leader 2: President / Operations -->
      <div class="pillar-card" style="padding: 36px 28px; text-align: center; display: flex; flex-direction: column; align-items: center;">
        <div style="width: 72px; height: 72px; border-radius: 50%; background: rgba(244,196,48,0.12); border: 2px solid var(--gold); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: var(--gold);">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 32px; height: 32px;">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          </svg>
        </div>
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 8px;">ASSET GOVERNANCE</div>
        <h3 style="font-family: var(--font-serif); font-size: 22px; color: #ffffff; margin-bottom: 6px;">President &amp; COO</h3>
        <p style="color: rgba(255,255,255,0.65); font-size: 13px; margin-bottom: 16px;">Real Estate Operations &bull; Legal Oversight</p>
        <p style="color: rgba(255,255,255,0.75); font-size: 13.5px; line-height: 1.6;">
          Directs municipal legal compliance, title audit protocols, dispute resolutions, and regional property operations.
        </p>
      </div>

      <!-- Leader 3: CTO -->
      <div class="pillar-card" style="padding: 36px 28px; text-align: center; display: flex; flex-direction: column; align-items: center;">
        <div style="width: 72px; height: 72px; border-radius: 50%; background: rgba(244,196,48,0.12); border: 2px solid var(--gold); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: var(--gold);">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 32px; height: 32px;">
            <polyline points="16 18 22 12 16 6"/>
            <polyline points="8 6 2 12 8 18"/>
          </svg>
        </div>
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 8px;">TECHNOLOGY &amp; FINTECH</div>
        <h3 style="font-family: var(--font-serif); font-size: 22px; color: #ffffff; margin-bottom: 6px;">Chief Technology Officer</h3>
        <p style="color: rgba(255,255,255,0.65); font-size: 13px; margin-bottom: 16px;">Smart Contracts &bull; Digital Infrastructure</p>
        <p style="color: rgba(255,255,255,0.75); font-size: 13.5px; line-height: 1.6;">
          Oversees algorithmic pricing models, automated escrow security, biometric signing systems, and API architectures.
        </p>
      </div>

      <!-- Leader 4: Head of Marketing & Private Client Advisory -->
      <div class="pillar-card" style="padding: 36px 28px; text-align: center; display: flex; flex-direction: column; align-items: center;">
        <div style="width: 72px; height: 72px; border-radius: 50%; background: rgba(244,196,48,0.12); border: 2px solid var(--gold); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: var(--gold);">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 32px; height: 32px;">
            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
          </svg>
        </div>
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 8px;">PRIVATE CLIENT ADVISORY</div>
        <h3 style="font-family: var(--font-serif); font-size: 22px; color: #ffffff; margin-bottom: 6px;">Director of Acquisitions</h3>
        <p style="color: rgba(255,255,255,0.65); font-size: 13px; margin-bottom: 16px;">Luxury Portfolio Relations &bull; VIP Services</p>
        <p style="color: rgba(255,255,255,0.75); font-size: 13.5px; line-height: 1.6;">
          Coordinates off-market acquisitions, diplomatic missions, executive relocations, and bespoke resident concierges.
        </p>
      </div>

    </div>
  </section>

  <!-- Bottom CTA -->
  <div style="max-width: 1240px; margin: 0 auto 90px auto; padding: 0 30px;">
    <div style="background: linear-gradient(135deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0.02) 100%), rgba(10, 16, 28, 0.7); border: 1px solid rgba(244, 196, 48, 0.3); border-radius: 30px; padding: 60px 48px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 30px; box-shadow: 0 20px 60px rgba(0,0,0,0.6);">
      <div style="max-width: 650px;">
        <div class="subtitle-badge" style="margin-bottom: 8px;">GET IN TOUCH</div>
        <h2 style="font-family: var(--font-serif); font-size: 36px; color: #ffffff; margin-bottom: 12px;">
          Partner with Rent-Bro
        </h2>
        <p style="color: rgba(255,255,255,0.75); font-size: 15px; line-height: 1.7;">
          Ready to experience frictionless property acquisition or enlist your verified luxury estate in our portfolio?
        </p>
      </div>

      <div style="display: flex; gap: 16px; flex-wrap: wrap;">
        <a href="{{ route('properties') }}" class="btn-pill-white" style="text-decoration: none;">
          <span>Explore Properties</span>
        </a>
        <a href="{{ route('contact') }}" class="btn-pill-gold" style="text-decoration: none;">
          <span>Contact Leadership</span>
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
        <a href="{{ route('services') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Services</a>
        <a href="{{ route('about') }}" style="color: var(--gold); text-decoration: none; font-weight: 600;">About</a>
        <a href="{{ route('properties') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Properties</a>
        <a href="{{ route('contact') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Contact</a>
      </div>

      <div style="font-size: 13px; color: rgba(255,255,255,0.5);">
        &copy; {{ date('Y') }} RENT-BRO. All rights reserved.
      </div>
    </div>
  </footer>
@endsection
