@extends('layouts.app')

@section('title', 'Frequently Asked Questions (FAQ) — Rent-Bro Luxury Estates')
@section('meta-description', 'Find clear answers to common questions about Rent-Bro: property verification, zero brokerage, private viewings, digital leases, and concierge maintenance.')
@section('body-class', 'faq-page')

@section('content')
  <!-- FAQ Hero Header -->
  <div style="padding-top: 150px; padding-bottom: 50px; max-width: 1100px; margin: 0 auto; padding-left: 30px; padding-right: 30px; text-align: center;">
    <div class="subtitle-badge" style="justify-content: center; margin-bottom: 12px;">
      <span class="gold-accent-line"></span>
      <span class="badge-text">KNOWLEDGE BASE &bull; ASSISTANCE</span>
    </div>
    <h1 style="font-family: var(--font-serif); font-size: clamp(40px, 5vw, 60px); font-weight: 600; color: #ffffff; margin-bottom: 16px; line-height: 1.15;">
      Frequently Asked Questions
    </h1>
    <p style="color: rgba(255,255,255,0.75); max-width: 700px; margin: 0 auto; font-size: 16px; line-height: 1.7;">
      Everything you need to know about navigating Rent-Bro: certified title verification, digital leasing, zero brokerage, and scheduling confidential property viewings.
    </p>
  </div>

  <!-- High-Contrast Luxury FAQ Accordion Container -->
  <div class="faq-luxury-wrap">
    
    <!-- Question 1 -->
    <div class="faq-accordion-card active">
      <button class="faq-question-trigger" type="button">
        <span>How does Rent-Bro verify property authenticity and legal ownership?</span>
        <div class="faq-toggle-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 16px; height: 16px;">
            <path d="M6 9l6 6 6-6"/>
          </svg>
        </div>
      </button>
      <div class="faq-answer-collapse">
        <p>
          Every single residential and commercial listing undergoes exhaustive in-person physical inspections and legal title forensics. Our legal team cross-checks records directly against municipal development authorities and provincial land revenue registries. We verify that all municipal taxes, mortgage liens, and utility encumbrances are fully settled before any listing is published.
        </p>
      </div>
    </div>

    <!-- Question 2 -->
    <div class="faq-accordion-card">
      <button class="faq-question-trigger" type="button">
        <span>Is there truly zero brokerage fee charged to tenants and buyers?</span>
        <div class="faq-toggle-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 16px; height: 16px;">
            <path d="M6 9l6 6 6-6"/>
          </svg>
        </div>
      </button>
      <div class="faq-answer-collapse">
        <p>
          Yes, Rent-Bro strictly enforces a 0% middleman brokerage model on our public marketplace. Traditional real estate agents routinely charge one to two months’ rent or substantial commission percentages. At Rent-Bro, tenants and buyers deal directly with verified landlords and certified portfolio managers, saving significant capital on every lease.
        </p>
      </div>
    </div>

    <!-- Question 3 -->
    <div class="faq-accordion-card">
      <button class="faq-question-trigger" type="button">
        <span>How do I schedule a confidential private viewing of an estate?</span>
        <div class="faq-toggle-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 16px; height: 16px;">
            <path d="M6 9l6 6 6-6"/>
          </svg>
        </div>
      </button>
      <div class="faq-answer-collapse">
        <p>
          You can request a viewing directly from any property page by using the confidential inquiry form, or through our <a href="{{ route('contact') }}" style="color: var(--gold); text-decoration: underline;">Contact Advisory</a> page. Our private client team will reach out to confirm your preferred date and time, providing dedicated VIP walkthroughs or immersive virtual tours for overseas clients.
        </p>
      </div>
    </div>

    <!-- Question 4 -->
    <div class="faq-accordion-card">
      <button class="faq-question-trigger" type="button">
        <span>What does the digital leasing process look like?</span>
        <div class="faq-toggle-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 16px; height: 16px;">
            <path d="M6 9l6 6 6-6"/>
          </svg>
        </div>
      </button>
      <div class="faq-answer-collapse">
        <p>
          Once terms are agreed upon, our system generates an authorized, legally binding tenancy agreement tailored to local property laws. Both tenant and owner review and execute the contract electronically via cryptographic digital signature. The finalized document is stamped, cloud-archived, and instantly downloadable with zero paper delays.
        </p>
      </div>
    </div>

    <!-- Question 5 -->
    <div class="faq-accordion-card">
      <button class="faq-question-trigger" type="button">
        <span>How are security deposits and monthly rental payments processed?</span>
        <div class="faq-toggle-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 16px; height: 16px;">
            <path d="M6 9l6 6 6-6"/>
          </svg>
        </div>
      </button>
      <div class="faq-answer-collapse">
        <p>
          All transactions are routed through audited, bank-grade escrow gateways supporting direct debit, wire transfers, and localized payment protocols. Security deposits remain safeguarded in segregated escrow accounts throughout the tenancy period and are refunded according to contract covenants at lease completion.
        </p>
      </div>
    </div>

    <!-- Question 6 -->
    <div class="faq-accordion-card">
      <button class="faq-question-trigger" type="button">
        <span>How does 24/7 emergency concierge and facility maintenance work?</span>
        <div class="faq-toggle-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 16px; height: 16px;">
            <path d="M6 9l6 6 6-6"/>
          </svg>
        </div>
      </button>
      <div class="faq-answer-collapse">
        <p>
          Tenants can submit maintenance requests around the clock with photo or video attachments. Our system automatically dispatches pre-vetted, certified master tradesmen (electricians, plumbers, HVAC technicians). Owners receive transparent cost estimates and digital sign-off protocols prior to non-emergency repair work.
        </p>
      </div>
    </div>

    <!-- Question 7 -->
    <div class="faq-accordion-card">
      <button class="faq-question-trigger" type="button">
        <span>Can international clients or expatriates lease or purchase properties remotely?</span>
        <div class="faq-toggle-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 16px; height: 16px;">
            <path d="M6 9l6 6 6-6"/>
          </svg>
        </div>
      </button>
      <div class="faq-answer-collapse">
        <p>
          Yes. A substantial portion of our portfolio serves foreign diplomats, expatriate executives, and international investors. We coordinate remote 4K live video walk-throughs, manage legal power-of-attorney execution if requested, and handle cross-border payments with statutory foreign exchange compliance.
        </p>
      </div>
    </div>

    <!-- Question 8 -->
    <div class="faq-accordion-card">
      <button class="faq-question-trigger" type="button">
        <span>How can property owners and developers list properties on Rent-Bro?</span>
        <div class="faq-toggle-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 16px; height: 16px;">
            <path d="M6 9l6 6 6-6"/>
          </svg>
        </div>
      </button>
      <div class="faq-answer-collapse">
        <p>
          Property owners and developers can initiate onboarding by contacting our acquisitions desk through the <a href="{{ route('contact') }}" style="color: var(--gold); text-decoration: underline;">Contact Page</a>. Following digital document submission and a physical estate audit, approved properties are professionally staged, photographed, and syndicated to our high-net-worth tenant network.
        </p>
      </div>
    </div>

  </div>

  <!-- Still Have Questions Callout Card -->
  <div style="max-width: 920px; margin: 0 auto 90px auto; padding: 0 30px;">
    <div style="background: linear-gradient(135deg, rgba(255,255,255,0.06) 0%, rgba(255,255,255,0.02) 100%), rgba(10,16,28,0.7); border: 1px solid rgba(244,196,48,0.3); border-radius: 28px; padding: 48px; text-align: center; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
      <h3 style="font-family: var(--font-serif); font-size: 28px; color: #ffffff; margin-bottom: 12px;">Still have questions?</h3>
      <p style="color: rgba(255,255,255,0.75); font-size: 15px; line-height: 1.7; max-width: 600px; margin: 0 auto 24px auto;">
        Our private client concierge is available around the clock to answer your specific tenancy or portfolio inquiries.
      </p>
      <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
        <a href="{{ route('contact') }}" class="btn-pill-gold" style="text-decoration: none;">
          <span>Contact Concierge Desk</span>
        </a>
        <a href="{{ route('help') }}" class="btn-pill-white" style="text-decoration: none;">
          <span>Visit Help Center</span>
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
      const triggers = document.querySelectorAll('.faq-question-trigger');
      triggers.forEach(trigger => {
        trigger.addEventListener('click', () => {
          const card = trigger.closest('.faq-accordion-card');
          const isActive = card.classList.contains('active');

          // Close all open cards
          document.querySelectorAll('.faq-accordion-card').forEach(c => c.classList.remove('active'));

          // If was not active, open it
          if (!isActive) {
            card.classList.add('active');
          }
        });
      });
    });
  </script>
@endsection
