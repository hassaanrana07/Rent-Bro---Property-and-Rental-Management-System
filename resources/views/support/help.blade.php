@extends('layouts.app')

@section('title', 'Help Center & Client Support — Rent-Bro')
@section('meta-description', 'Rent-Bro Help Center: 24/7 client support, property inquiries, private viewing assistance, and digital tenancy guides.')
@section('body-class', 'help-page')

@section('content')
  <div class="support-page-wrapper">
    
    <!-- Hero Header -->
    <div style="text-align: center; margin-bottom: 60px;">
      <div class="subtitle-badge" style="justify-content: center; margin-bottom: 12px;">
        <span class="gold-accent-line"></span>
        <span class="badge-text">24/7 CLIENT CONCIERGE &amp; ADVISORY</span>
      </div>
      <h1 style="font-family: var(--font-serif); font-size: clamp(38px, 5vw, 56px); font-weight: 600; color: #ffffff; margin-bottom: 16px;">
        How Can We Assist You?
      </h1>
      <p style="color: rgba(255,255,255,0.75); max-width: 680px; margin: 0 auto; font-size: 16px; line-height: 1.7;">
        Explore quick guidance on scheduling private viewings, understanding digital lease agreements, or contacting our concierge desk directly.
      </p>
    </div>

    <!-- Help Topic Cards Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 28px; margin-bottom: 60px;">
      
      <!-- Card 1 -->
      <div class="pillar-card" style="padding: 38px 30px;">
        <div style="width: 54px; height: 54px; border-radius: 16px; background: rgba(244,196,48,0.12); border: 1px solid rgba(244,196,48,0.3); color: var(--gold); display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 26px; height: 26px;">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
          </svg>
        </div>
        <h3 style="font-family: var(--font-serif); font-size: 22px; color: #ffffff; margin-bottom: 10px;">Property Inquiries</h3>
        <p style="color: rgba(255,255,255,0.75); font-size: 14px; line-height: 1.7; margin-bottom: 20px;">
          Have questions about specific penthouse layouts, floor plans, lease duration, or commercial zoning permissions?
        </p>
        <a href="{{ route('properties') }}" class="btn-card-action" style="text-decoration: none;">
          <span>Explore Properties</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>

      <!-- Card 2 -->
      <div class="pillar-card" style="padding: 38px 30px;">
        <div style="width: 54px; height: 54px; border-radius: 16px; background: rgba(244,196,48,0.12); border: 1px solid rgba(244,196,48,0.3); color: var(--gold); display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 26px; height: 26px;">
            <circle cx="12" cy="12" r="10"/>
            <polyline points="12 6 12 12 16 14"/>
          </svg>
        </div>
        <h3 style="font-family: var(--font-serif); font-size: 22px; color: #ffffff; margin-bottom: 10px;">Private Viewings</h3>
        <p style="color: rgba(255,255,255,0.75); font-size: 14px; line-height: 1.7; margin-bottom: 20px;">
          Coordinate discrete on-site visits with our portfolio advisors, or arrange live 4K virtual tours for overseas acquisition.
        </p>
        <a href="{{ route('contact') }}" class="btn-card-action" style="text-decoration: none;">
          <span>Schedule Viewing</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>

      <!-- Card 3 -->
      <div class="pillar-card" style="padding: 38px 30px;">
        <div style="width: 54px; height: 54px; border-radius: 16px; background: rgba(244,196,48,0.12); border: 1px solid rgba(244,196,48,0.3); color: var(--gold); display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 26px; height: 26px;">
            <circle cx="12" cy="12" r="10"/>
            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
            <line x1="12" y1="17" x2="12.01" y2="17"/>
          </svg>
        </div>
        <h3 style="font-family: var(--font-serif); font-size: 22px; color: #ffffff; margin-bottom: 10px;">Common Questions</h3>
        <p style="color: rgba(255,255,255,0.75); font-size: 14px; line-height: 1.7; margin-bottom: 20px;">
          Review our comprehensive FAQ covering zero-brokerage models, title verification protocols, and digital payment security.
        </p>
        <a href="{{ route('faqs') }}" class="btn-card-action" style="text-decoration: none;">
          <span>Browse All FAQs</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 14px; height: 14px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>

    </div>

    <!-- Direct Concierge Advisory Box -->
    <div class="support-article-card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 30px;">
      <div style="max-width: 600px;">
        <div class="subtitle-badge" style="margin-bottom: 8px;">DIRECT ASSISTANCE</div>
        <h2 style="font-family: var(--font-serif); font-size: 32px; color: #ffffff; margin-bottom: 12px;">Need Immediate Advisory?</h2>
        <p style="color: rgba(255,255,255,0.8); font-size: 15px; line-height: 1.7; margin-bottom: 0;">
          Our concierge desk is operational 24 hours a day, 7 days a week. We respond to verified property requests within 1 hour.
        </p>
      </div>

      <div style="display: flex; flex-direction: column; gap: 12px;">
        <a href="tel:+923001234567" class="btn-pill-gold" style="text-decoration: none; padding: 12px 28px;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
          </svg>
          <span>Call: +92 300 123-4567</span>
        </a>

        <a href="{{ route('contact') }}" class="btn-pill-white" style="text-decoration: none; padding: 12px 28px;">
          <span>Submit Support Ticket</span>
        </a>
      </div>
    </div>

  </div>

  <!-- Standard Luxury Footer -->
  <footer style="background: #030508; border-top: 1px solid rgba(255,255,255,0.1); padding: 50px 40px; margin-top: 60px;">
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
        <a href="{{ route('contact') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Contact</a>
      </div>

      <div style="font-size: 13px; color: rgba(255,255,255,0.5);">
        &copy; {{ date('Y') }} RENT-BRO. All rights reserved.
      </div>
    </div>
  </footer>
@endsection
