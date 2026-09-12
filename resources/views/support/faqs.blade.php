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
      {!! $cms['faqs_general']->title ?? 'Frequently Asked Questions' !!}
    </h1>
    <p style="color: rgba(255,255,255,0.75); max-width: 700px; margin: 0 auto; font-size: 16px; line-height: 1.7;">
      {{ $cms['faqs_general']->subtitle ?? 'Everything you need to know about navigating Rent-Bro: certified title verification, digital leasing, zero brokerage, and scheduling confidential property viewings.' }}
    </p>
  </div>

  <!-- High-Contrast Luxury FAQ Accordion Container -->
  <div class="faq-luxury-wrap">
    @php
      $faqItems = ($cms['faqs_general'] ?? null)?->blocks;
      if (!$faqItems || $faqItems->isEmpty()) {
        $faqItems = collect([
          (object)[
            'title' => 'How does Rent-Bro verify property authenticity and legal ownership?',
            'content' => 'Every single residential and commercial listing undergoes exhaustive in-person physical inspections and legal title forensics. Our legal team cross-checks records directly against municipal development authorities and provincial land revenue registries. We verify that all municipal taxes, mortgage liens, and utility encumbrances are fully settled before any listing is published.'
          ],
          (object)[
            'title' => 'Is there truly zero brokerage fee charged to tenants and buyers?',
            'content' => 'Yes, Rent-Bro strictly enforces a 0% middleman brokerage model on our public marketplace. Traditional real estate agents routinely charge one to two months’ rent or substantial commission percentages. At Rent-Bro, tenants and buyers deal directly with verified landlords and certified portfolio managers, saving significant capital on every lease.'
          ],
          (object)[
            'title' => 'How do I schedule a confidential private viewing of an estate?',
            'content' => 'You can request a viewing directly from any property page by using the confidential inquiry form, or through our Contact Advisory page. Our private client team will reach out to confirm your preferred date and time, providing dedicated VIP walkthroughs or immersive virtual tours for overseas clients.'
          ],
          (object)[
            'title' => 'What does the digital leasing process look like?',
            'content' => 'Once terms are agreed upon, our system generates an authorized, legally binding tenancy agreement tailored to local property laws. Both tenant and owner review and execute the contract electronically via cryptographic digital signature. The finalized document is stamped, cloud-archived, and instantly downloadable with zero paper delays.'
          ],
          (object)[
            'title' => 'How are security deposits and monthly rental payments processed?',
            'content' => 'Rent-Bro utilizes banking-grade encrypted escrow rails. Monthly rents and security deposits are remitted through automated IBAN transfers, Raast instant payments, or verified credit cards. Funds are logged in real time with automated tax-compliant receipts generated instantly for both parties.'
          ],
          (object)[
            'title' => 'Can I sublease or list my property on Rent-Bro as an owner?',
            'content' => 'Yes. Property owners, corporate developers, and overseas investors can submit their estates for onboarding. Once submitted, an executive portfolio surveyor is dispatched within 24 hours to conduct visual documentation, title verification, and valuation before public marketplace publication.'
          ],
          (object)[
            'title' => 'What happens if maintenance or urgent repairs are required during tenancy?',
            'content' => 'Tenants enjoy 24/7 access to our Digital Concierge ticketing system. Simply log the issue from your resident dashboard with photos or video. We dispatch pre-vetted master electricians, plumbers, and HVAC technicians within guaranteed SLA windows with zero out-of-pocket hassle.'
          ],
          (object)[
            'title' => 'How does Rent-Bro handle privacy, security, and confidential data?',
            'content' => 'We adhere to ISO 27001 data protection protocols and TLS 1.3 cryptographic encryption. Tenant personal data, financial information, and transaction ledgers are strictly siloed and never monetized or shared with third-party advertising brokers.'
          ]
        ]);
      }
    @endphp

    @foreach($faqItems as $index => $item)
      <div class="faq-accordion-card {{ $index === 0 ? 'active' : '' }}">
        <button class="faq-question-trigger" type="button">
          <span>{{ $item->title }}</span>
          <div class="faq-toggle-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 16px; height: 16px;">
              <path d="M6 9l6 6 6-6"/>
            </svg>
          </div>
        </button>
        <div class="faq-answer-collapse">
          <p>{!! nl2br(e($item->content)) !!}</p>
        </div>
      </div>
    @endforeach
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
