@extends('layouts.app')

@section('title', 'Privacy Policy — Rent-Bro Luxury Estates & Tenancy')
@section('meta-description', 'Review the Rent-Bro Privacy Policy. Learn how we safeguard your personal data, identity documents, and digital tenancy records with bank-grade security.')
@section('body-class', 'privacy-page')

@section('content')
  <div class="support-page-wrapper">
    
    <!-- Hero Header -->
    <div style="text-align: center; margin-bottom: 50px;">
      <div class="subtitle-badge" style="justify-content: center; margin-bottom: 12px;">
        <span class="gold-accent-line"></span>
        <span class="badge-text">DATA GOVERNANCE &amp; CONFIDENTIALITY</span>
      </div>
      <h1 style="font-family: var(--font-serif); font-size: clamp(38px, 5vw, 56px); font-weight: 600; color: #ffffff; margin-bottom: 16px;">
        Privacy Policy
      </h1>
      <p style="color: rgba(255,255,255,0.7); max-width: 680px; margin: 0 auto; font-size: 15px; line-height: 1.7;">
        Last Updated: August 2026. Your privacy and financial confidentiality are foundational to the Rent-Bro client charter.
      </p>
    </div>

    <!-- Article Content Card -->
    <div class="support-article-card">
      
      <h2>1. Introduction</h2>
      <p>
        Rent-Bro ("we", "our", or "the Platform") operates a luxury property and rental management ecosystem providing digital leasing, certified title verification, and asset advisory. This Privacy Policy details how we collect, store, process, and protect personal data gathered from tenants, property owners, corporate representatives, and platform visitors.
      </p>

      <h2>2. Information We Collect</h2>
      <p>
        To facilitate legally binding tenancy agreements and ensure platform security, we collect personal and statutory information including:
      </p>
      <ul>
        <li><strong>Identity Information:</strong> Full legal name, government-issued national identity or passport number, and proof of address.</li>
        <li><strong>Contact Information:</strong> Verified email address, phone numbers, and emergency contact details.</li>
        <li><strong>Financial &amp; Tenancy Data:</strong> Bank account verification details, rent transaction receipts, and income or corporate sponsorship documentation required for tenancy screening.</li>
        <li><strong>Property Documentation:</strong> Land registry titles, municipal utility accounts, and property ownership deeds provided by listing landlords.</li>
        <li><strong>Technical Information:</strong> IP address, device fingerprints, browser types, and interaction telemetry collected during platform navigation.</li>
      </ul>

      <h2>3. How Information Is Used</h2>
      <p>
        Personal data collected by Rent-Bro is utilized solely for legitimate real estate operations:
      </p>
      <ul>
        <li>Generating and executing legally compliant digital tenancy covenants.</li>
        <li>Conducting mandatory fraud prevention and municipal title verification audits.</li>
        <li>Facilitating automated escrow disbursements, rent billing, and security deposit returns.</li>
        <li>Coordinating 24/7 concierge dispatch and licensed contractor maintenance services.</li>
        <li>Delivering confidential portfolio releases and property updates to subscribed clients.</li>
      </ul>

      <h2>4. Cookies &amp; Tracking Technologies</h2>
      <p>
        Rent-Bro uses essential session cookies to maintain platform security, preserve search preferences, and measure web performance. We do not sell tracking profiles to third-party ad networks or data brokers. You may modify your browser settings to restrict cookies, though some features may require active session state to function.
      </p>

      <h2>5. Data Security Protocols</h2>
      <p>
        We employ multi-layer security protocols to safeguard your confidential data:
      </p>
      <ul>
        <li><strong>Transport Layer Security (TLS 1.3):</strong> End-to-end encryption across all website interactions.</li>
        <li><strong>AES-256 Cloud Encryption:</strong> Lease contracts, identity records, and property titles are stored encrypted at rest in isolated, SOC-2 compliant data vaults.</li>
        <li><strong>Access Segmentation:</strong> Internal staff access is strictly restricted through role-based authentication and biometric audit logging.</li>
      </ul>

      <h2>6. Third-Party Services</h2>
      <p>
        We partner with selected, audited service providers including licensed payment gateways (for escrow rent processing), SMS notification gateways, and certified background screening agencies. Third parties are contractually prohibited from using your data for any secondary purpose.
      </p>

      <h2>7. User Rights &amp; Data Control</h2>
      <p>
        In accordance with prevailing data privacy laws, you possess the right to:
      </p>
      <ul>
        <li>Request an export of all personal data held about you in our systems.</li>
        <li>Request correction of obsolete or inaccurate personal information.</li>
        <li>Request deletion of non-statutory records once lease obligations and legal retention periods have concluded.</li>
        <li>Unsubscribe at any time from confidential dispatches or property notifications.</li>
      </ul>

      <h2>8. Policy Updates</h2>
      <p>
        We may update this Privacy Policy periodically to reflect evolving legal standards, technology updates, or marketplace requirements. Material revisions will be highlighted on this page with an updated timestamp.
      </p>

      <h2>9. Contact Information</h2>
      <p>
        For inquiries regarding this Privacy Policy or to exercise your statutory data rights, contact our Data Protection Officer:
      </p>
      <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 24px; margin-top: 20px;">
        <div style="color: var(--gold); font-weight: 700; margin-bottom: 6px;">Rent-Bro Legal &amp; Compliance Office</div>
        <div style="color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.6;">
          Email: <a href="mailto:privacy@rentbro.com" style="color: var(--gold); text-decoration: none;">privacy@rentbro.com</a><br />
          Address: Financial District, Blue Area, Islamabad, Pakistan<br />
          Direct Line: +92 300 123-4567
        </div>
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
