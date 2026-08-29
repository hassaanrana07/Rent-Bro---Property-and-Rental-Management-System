@extends('layouts.app')

@section('title', 'Terms & Conditions — Rent-Bro Luxury Estates & Tenancy')
@section('meta-description', 'Review the Terms & Conditions governing the use of Rent-Bro luxury property and digital rental management services.')
@section('body-class', 'terms-page')

@section('content')
  <div class="support-page-wrapper">
    
    <!-- Hero Header -->
    <div style="text-align: center; margin-bottom: 50px;">
      <div class="subtitle-badge" style="justify-content: center; margin-bottom: 12px;">
        <span class="gold-accent-line"></span>
        <span class="badge-text">LEGAL TERMS OF SERVICE</span>
      </div>
      <h1 style="font-family: var(--font-serif); font-size: clamp(38px, 5vw, 56px); font-weight: 600; color: #ffffff; margin-bottom: 16px;">
        Terms &amp; Conditions
      </h1>
      <p style="color: rgba(255,255,255,0.7); max-width: 680px; margin: 0 auto; font-size: 15px; line-height: 1.7;">
        Last Updated: August 2026. Please read these terms carefully before utilizing the Rent-Bro platform.
      </p>
    </div>

    <!-- Article Content Card -->
    <div class="support-article-card">
      
      <h2>1. Introduction &amp; Acceptance</h2>
      <p>
        These Terms &amp; Conditions ("Terms") constitute a legally binding agreement between you ("User", "Client", or "Resident") and Rent-Bro ("we", "our", or "Platform"). By accessing the website, browsing verified properties, submitting private inquiries, or executing digital tenancy covenants, you agree unconditionally to be bound by these Terms.
      </p>

      <h2>2. Website Usage &amp; Eligibility</h2>
      <p>
        You must be at least 18 years of age and possess the legal capacity to enter into binding agreements under applicable property and contract laws. The platform is provided for personal luxury residence leasing, commercial office acquisition, and real estate portfolio inquiry. Unauthorized automated data scraping, crawling, or malicious system testing is strictly prohibited.
      </p>

      <h2>3. Property Information &amp; Certified Listings</h2>
      <p>
        While Rent-Bro enforces rigorous title verification and physical estate inspection standards, all property images, architectural specifications, square footages, floor plans, and rental rates are subject to real-time lease status and contract confirmation. Listings represent verified private offerings, but do not constitute an irrevocable unilateral offer until a formal lease covenant is executed.
      </p>

      <h2>4. User Responsibilities &amp; Due Care</h2>
      <p>
        When engaging with the Platform, you agree to:
      </p>
      <ul>
        <li>Provide genuine, verifiable identity information and proof of funds when requested for tenancy approval.</li>
        <li>Treat private viewing personnel, property owners, and concierge staff with professionalism and respect.</li>
        <li>Refrain from attempting to circumvent our direct zero-brokerage model through off-platform misrepresentation.</li>
      </ul>

      <h2>5. Tenancy Execution &amp; Escrow Payments</h2>
      <p>
        All digital agreements executed on Rent-Bro are governed by municipal tenancy legislation. Security deposits, reservation retainers, and advance rents must be remitted through authorized escrow channels. Funds remain secured until contract verification milestones are satisfied.
      </p>

      <h2>6. Intellectual Property Rights</h2>
      <p>
        All visual elements, architectural photographs, branding, trademarks, 3D animations, software code, and interface designs on Rent-Bro are the exclusive intellectual property of Rent-Bro and its licensors. No content may be reproduced, redistributed, or repurposed without express written authorization.
      </p>

      <h2>7. Limitation of Liability</h2>
      <p>
        Rent-Bro provides an advanced property matching and digital leasing system. While we ensure legal title diligence, Rent-Bro shall not be held liable for indirect, incidental, or consequential damages resulting from force majeure events, municipal zoning revisions, or tenant-landlord contractual disputes arising beyond the platform's verifiable scope.
      </p>

      <h2>8. Amendments &amp; Modifications</h2>
      <p>
        We reserve the right to revise or modify these Terms at our sole discretion. Any changes will become effective immediately upon posting to the Platform. Continued use of Rent-Bro following such revisions constitutes your ongoing acceptance of the updated Terms.
      </p>

      <h2>9. Governing Law &amp; Dispute Resolution</h2>
      <p>
        These Terms shall be interpreted and governed by the laws of Pakistan. Any dispute arising in connection with the Platform shall first be submitted to confidential amicable mediation before proceeding to competent courts of jurisdiction.
      </p>

      <h2>10. Legal Contact Information</h2>
      <p>
        If you have questions regarding these Terms &amp; Conditions, please direct correspondence to our legal department:
      </p>
      <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 24px; margin-top: 20px;">
        <div style="color: var(--gold); font-weight: 700; margin-bottom: 6px;">Rent-Bro Legal &amp; Counsel Division</div>
        <div style="color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.6;">
          Email: <a href="mailto:legal@rentbro.com" style="color: var(--gold); text-decoration: none;">legal@rentbro.com</a><br />
          Office: Blue Area, Financial District, Islamabad, Pakistan<br />
          Helpline: +92 300 123-4567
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
