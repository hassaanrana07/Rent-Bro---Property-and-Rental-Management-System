@extends('layouts.app')

@section('title', 'Contact Advisory — Rent-Bro Luxury Estates')
@section('meta-description', 'Connect with Rent-Bro luxury property advisors. Schedule private consultations, list properties, or request confidential tenancy support.')
@section('body-class', 'contact-page')

@section('content')
  <!-- Contact Hero Visual Banner -->
  <div style="position: relative; border-radius: 28px; overflow: hidden; margin: 120px auto 40px auto; max-width: 1200px; height: 260px; border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 25px 60px rgba(0,0,0,0.6);">
    <img src="{{ asset('images/property_cliffside.png') }}" alt="RentBro Private Concierge" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.4) saturate(1.2);">
    <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(3,5,8,0.3) 0%, rgba(3,5,8,0.95) 100%);"></div>
    <div style="position: absolute; bottom: 35px; left: 40px; right: 40px; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 20px;">
      <div>
        <div class="subtitle-badge" style="margin-bottom: 8px;">
          <span class="gold-accent-line"></span>
          <span class="badge-text">{{ $cms['contact_hero']->subtitle ?? '24/7 PRIVATE CLIENT CONCIERGE' }}</span>
        </div>
        <h1 style="font-family: var(--font-serif); font-size: clamp(32px, 4vw, 46px); font-weight: 600; color: #ffffff; margin: 0;">
          {{ $cms['contact_hero']->title ?? 'Bespoke Advisory & Inquiries' }}
        </h1>
      </div>
      <div style="display: flex; gap: 15px; align-items: center;">
        <span style="font-size: 13px; color: var(--gold); font-weight: 600; letter-spacing: 0.05em;">Average Response: &lt; 2 Hours</span>
      </div>
    </div>
  </div>

  <div style="padding-bottom: 90px; max-width: 1200px; margin: 0 auto; padding-left: 30px; padding-right: 30px;">
    
    <!-- Alert Messages -->
    @if(session('success'))
      <div style="background: rgba(34, 197, 94, 0.15); border: 1px solid #22c55e; color: #86efac; padding: 18px 24px; border-radius: 16px; margin-bottom: 40px; display: flex; align-items: center; gap: 12px;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 22px; height: 22px; flex-shrink: 0;">
          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke-width="2" stroke-linecap="round"/>
          <polyline points="22 4 12 14.01 9 11.01" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <span style="font-weight: 500;">{{ session('success') }}</span>
      </div>
    @endif

    <!-- Two-Column Grid: Contact Info & Form -->
    <div style="display: grid; grid-template-columns: 1fr 1.3fr; gap: 50px; align-items: start;">
      
      <!-- Left Column: Contact Cards -->
      <div style="display: flex; flex-direction: column; gap: 24px;">
        <div class="pillar-card" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.12); border-radius: 20px; padding: 32px;">
          <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 12px;">HEADQUARTERS</div>
          <h3 style="font-family: var(--font-serif); font-size: 24px; color: #ffffff; margin-bottom: 10px;">Executive Offices</h3>
          <p style="color: rgba(255,255,255,0.7); font-size: 14px; line-height: 1.7; margin-bottom: 16px;">
            RentBro Towers, 14th Avenue<br>
            Financial District, Blue Area<br>
            Islamabad, Pakistan
          </p>
          <div style="font-size: 13px; color: var(--gold);">Monday &ndash; Saturday: 9:00 AM &ndash; 7:00 PM</div>
        </div>

        <div class="pillar-card" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.12); border-radius: 20px; padding: 32px;">
          <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 12px;">DIRECT INQUIRIES</div>
          <h3 style="font-family: var(--font-serif); font-size: 24px; color: #ffffff; margin-bottom: 14px;">Contact Channels</h3>
          <div style="display: flex; flex-direction: column; gap: 14px; font-size: 14px;">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site_settings['contact_phone'] ?? '+923008895893') }}" style="color: rgba(255,255,255,0.85); text-decoration: none; display: flex; align-items: center; gap: 12px;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px; color: var(--gold); flex-shrink: 0;">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke-width="1.8"/>
              </svg>
              <span>{{ $site_settings['contact_phone'] ?? '+92 (51) 889-LUXE' }}</span>
            </a>
            <a href="mailto:{{ $site_settings['contact_email'] ?? 'contact@rentbro.com' }}" style="color: rgba(255,255,255,0.85); text-decoration: none; display: flex; align-items: center; gap: 12px;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px; color: var(--gold); flex-shrink: 0;">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke-width="1.8"/>
                <polyline points="22,6 12,13 2,6" stroke-width="1.8"/>
              </svg>
              <span>{{ $site_settings['contact_email'] ?? 'contact@rentbro.com' }}</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Right Column: Glassmorphic Message Form -->
      <div style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.02) 100%), rgba(10, 16, 28, 0.6); border: 1px solid rgba(255, 255, 255, 0.2); backdrop-filter: blur(20px); border-radius: 28px; padding: 40px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        <h3 style="font-family: var(--font-serif); font-size: 28px; color: #ffffff; margin-bottom: 24px;">Send a Confidential Message</h3>

        <form action="{{ route('contact.submit') }}" method="POST" style="display: flex; flex-direction: column; gap: 18px;">
          @csrf

          <div>
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: rgba(255,255,255,0.8); margin-bottom: 8px;">Full Name *</label>
            <input type="text" name="name" required placeholder="e.g. Alexander Vance" class="form-input-luxury">
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: rgba(255,255,255,0.8); margin-bottom: 8px;">Email Address *</label>
              <input type="email" name="email" required placeholder="alexander@domain.com" class="form-input-luxury">
            </div>

            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: rgba(255,255,255,0.8); margin-bottom: 8px;">Phone Number (Optional)</label>
              <input type="tel" name="phone" placeholder="+92 300 1234567" class="form-input-luxury">
            </div>
          </div>

          <div>
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: rgba(255,255,255,0.8); margin-bottom: 8px;">Subject / Topic</label>
            <input type="text" name="subject" placeholder="e.g. Portfolio Advisory / Tenancy Application" class="form-input-luxury">
          </div>

          <div>
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: rgba(255,255,255,0.8); margin-bottom: 8px;">Message Details *</label>
            <textarea name="message" rows="5" required placeholder="Please outline your property criteria or question..." class="form-textarea-luxury"></textarea>
          </div>

          <button type="submit" class="btn-pill-gold" style="width: 100%; justify-content: center; padding: 15px; margin-top: 6px; cursor: pointer; border: none;">
            <span>Transmit Message</span>
          </button>
        </form>
      </div>

    </div>

  </div>

  <!-- Footer -->
  <footer style="background: #030508; border-top: 1px solid rgba(255,255,255,0.1); padding: 50px 40px; text-align: center;">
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
        <a href="{{ route('about') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">About</a>
        <a href="{{ route('properties') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Properties</a>
        <a href="{{ route('contact') }}" style="color: var(--gold); text-decoration: none; font-weight: 600;">Contact</a>
      </div>

      <div style="font-size: 13px; color: rgba(255,255,255,0.5);">
        &copy; {{ date('Y') }} RENT-BRO. All rights reserved.
      </div>
    </div>
  </footer>
@endsection
