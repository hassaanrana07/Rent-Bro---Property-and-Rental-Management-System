@extends('layouts.app')

@section('title', $property->name . ' — Rent-Bro Luxury Estates')
@section('meta-description', 'View full architectural details, rental breakdown, and luxury amenities for ' . $property->name . ' in ' . $property->city . '.')
@section('body-class', 'property-details-page')

@section('content')
  <div style="padding-top: 130px; padding-bottom: 90px; max-width: 1300px; margin: 0 auto; padding-left: 30px; padding-right: 30px;">

    <!-- Breadcrumb Row -->
    <div style="margin-bottom: 25px; display: flex; align-items: center; gap: 8px; font-size: 13px; color: rgba(255,255,255,0.6);">
      <a href="{{ route('home') }}" style="color: rgba(255,255,255,0.6); text-decoration: none;">Home</a>
      <span>/</span>
      <a href="{{ route('properties') }}" style="color: rgba(255,255,255,0.6); text-decoration: none;">Properties</a>
      <span>/</span>
      <span style="color: var(--gold); font-weight: 600;">{{ $property->name }}</span>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
      <div style="background: rgba(34, 197, 94, 0.15); border: 1px solid #22c55e; color: #86efac; padding: 16px 20px; border-radius: 16px; margin-bottom: 30px; display: flex; align-items: center; gap: 12px;">
        <i data-lucide="check-circle" style="width: 20px; height: 20px;"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if($errors->any())
      <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid #ef4444; color: #fca5a5; padding: 16px 20px; border-radius: 16px; margin-bottom: 30px;">
        <ul style="margin: 0; padding-left: 20px;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <!-- Showcase Gallery Grid -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 18px; height: 500px; border-radius: 28px; overflow: hidden; margin-bottom: 50px; border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 25px 60px rgba(0,0,0,0.6);">
      <div style="position: relative; overflow: hidden; height: 100%;">
        <img src="{{ $property->image ?: asset('images/property_cliffside.png') }}" alt="{{ $property->name }}" style="width: 100%; height: 100%; object-fit: cover;">
        <div style="position: absolute; top: 20px; left: 20px; display: flex; gap: 10px;">
          <span class="property-card-badge">{{ $property->category ?: 'Luxury Residence' }}</span>
          <span class="property-card-type-badge">{{ $property->type ?: 'Available' }}</span>
        </div>
      </div>
      <div style="display: grid; grid-template-rows: 1fr 1fr; gap: 18px;">
        <div style="overflow: hidden; border-radius: 0 24px 0 0;">
          <img src="{{ asset('images/property_oceanview.png') }}" alt="Interior Showcase" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <div style="overflow: hidden; border-radius: 0 0 24px 0;">
          <img src="{{ asset('images/property_hillside.png') }}" alt="Terrace Perspective" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
      </div>
    </div>

    <!-- Main Two-Column Layout -->
    <div style="display: grid; grid-template-columns: 2fr 1.1fr; gap: 50px; align-items: start;">
      
      <!-- Left Column: Property Overview & Units -->
      <div>
        <!-- Title & Price Block -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 35px; flex-wrap: wrap; gap: 20px;">
          <div>
            <div class="subtitle-badge" style="margin-bottom: 8px;">
              <span class="gold-accent-line"></span>
              <span class="badge-text">{{ strtoupper($property->category ?? 'ESTATE') }}</span>
            </div>
            <h1 style="font-family: var(--font-serif); font-size: 44px; font-weight: 600; color: #ffffff; margin-bottom: 10px;">
              {{ $property->name }}
            </h1>
            <div style="display: flex; align-items: center; gap: 8px; color: rgba(255,255,255,0.7); font-size: 15px;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 16px; height: 16px; color: var(--gold);">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke-width="2"/>
                <circle cx="12" cy="10" r="3" stroke-width="2"/>
              </svg>
              <span>{{ $property->address }}, {{ $property->city }}, {{ $property->state }} ({{ $property->zip }})</span>
            </div>
          </div>

          <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.18); backdrop-filter: blur(15px); padding: 22px 28px; border-radius: 20px; text-align: right;">
            <div style="font-size: 11px; letter-spacing: 0.2em; color: rgba(255,255,255,0.6); margin-bottom: 4px;">STARTING FROM</div>
            <div style="font-family: var(--font-serif); font-size: 32px; font-weight: 700; color: var(--gold);">
              PKR {{ number_format($property->units->min('rent_amount') ?? 0) }}
            </div>
            <div style="font-size: 12px; color: rgba(255,255,255,0.5);">
              {{ $property->type == 'Rent' ? 'per calendar month' : 'gross purchase' }}
            </div>
          </div>
        </div>

        <!-- Metric Pill Highlights -->
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 45px;">
          <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); padding: 20px; border-radius: 18px; text-align: center;">
            <div style="font-size: 11px; letter-spacing: 0.15em; color: var(--gold); margin-bottom: 6px;">BEDROOMS</div>
            <div style="font-size: 20px; font-weight: 700; color: #ffffff;">{{ $property->units->min('bedrooms') }}-{{ $property->units->max('bedrooms') }}</div>
          </div>
          <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); padding: 20px; border-radius: 18px; text-align: center;">
            <div style="font-size: 11px; letter-spacing: 0.15em; color: var(--gold); margin-bottom: 6px;">FLOORS</div>
            <div style="font-size: 20px; font-weight: 700; color: #ffffff;">{{ $property->floors ?? 2 }}</div>
          </div>
          <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); padding: 20px; border-radius: 18px; text-align: center;">
            <div style="font-size: 11px; letter-spacing: 0.15em; color: var(--gold); margin-bottom: 6px;">LIVING AREA</div>
            <div style="font-size: 20px; font-weight: 700; color: #ffffff;">{{ number_format($property->units->min('sqft') ?? 3500) }} sq ft</div>
          </div>
          <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); padding: 20px; border-radius: 18px; text-align: center;">
            <div style="font-size: 11px; letter-spacing: 0.15em; color: var(--gold); margin-bottom: 6px;">BROKERAGE</div>
            <div style="font-size: 20px; font-weight: 700; color: #22c55e;">0% Direct</div>
          </div>
        </div>

        <!-- Description -->
        <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); border-radius: 24px; padding: 35px; margin-bottom: 45px;">
          <h3 style="font-family: var(--font-serif); font-size: 26px; color: #ffffff; margin-bottom: 16px;">Architectural Overview</h3>
          <p style="color: rgba(255,255,255,0.8); font-size: 15px; line-height: 1.8; margin-bottom: 20px;">
            {{ $property->description ?? 'A showcase of modern luxury architecture with seamless indoor-outdoor perspectives, ultra-high ceilings, premium fixtures, and top-tier security infrastructure.' }}
          </p>
        </div>

        <!-- Available Units Table -->
        @if($property->units->count() > 0)
          <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); border-radius: 24px; padding: 35px; margin-bottom: 45px;">
            <h3 style="font-family: var(--font-serif); font-size: 26px; color: #ffffff; margin-bottom: 20px;">Available Configurations &amp; Units</h3>
            <div style="overflow-x: auto;">
              <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                  <tr style="border-bottom: 1px solid rgba(255,255,255,0.15); color: var(--gold);">
                    <th style="padding: 12px 14px;">Unit</th>
                    <th style="padding: 12px 14px;">Bedrooms</th>
                    <th style="padding: 12px 14px;">Bathrooms</th>
                    <th style="padding: 12px 14px;">Area (Sq Ft)</th>
                    <th style="padding: 12px 14px;">Rent Amount</th>
                    <th style="padding: 12px 14px;">Status</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($property->units as $unit)
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.85);">
                      <td style="padding: 14px; font-weight: 600;">{{ $unit->unit_number }}</td>
                      <td style="padding: 14px;">{{ $unit->bedrooms }} Bed</td>
                      <td style="padding: 14px;">{{ $unit->bathrooms }} Bath</td>
                      <td style="padding: 14px;">{{ number_format($unit->sqft) }}</td>
                      <td style="padding: 14px; color: var(--gold); font-weight: 700;">PKR {{ number_format($unit->rent_amount) }}</td>
                      <td style="padding: 14px;">
                        <span style="background: rgba(34, 197, 94, 0.2); color: #86efac; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                          {{ ucfirst($unit->status) }}
                        </span>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        @endif

      </div>

      <!-- Right Column: Inquiry Form & Purchase Action -->
      <div>
        <!-- Instant Acquisition Pill -->
        <div style="background: linear-gradient(135deg, rgba(244, 196, 48, 0.15) 0%, rgba(255, 255, 255, 0.04) 100%), rgba(10, 16, 28, 0.6); border: 1px solid rgba(244, 196, 48, 0.4); border-radius: 24px; padding: 32px; margin-bottom: 30px; backdrop-filter: blur(15px);">
          <div style="font-size: 11px; letter-spacing: 0.2em; color: var(--gold); font-weight: 700; margin-bottom: 8px;">DIGITAL ACQUISITION</div>
          <h3 style="font-family: var(--font-serif); font-size: 26px; color: #ffffff; margin-bottom: 12px;">Instant Lease or Acquisition</h3>
          <p style="color: rgba(255,255,255,0.7); font-size: 13.5px; line-height: 1.6; margin-bottom: 22px;">
            Complete your certified digital reservation in minutes with automated legal documentation.
          </p>

          <a href="#inquiry-box" class="btn-pill-gold" style="width: 100%; justify-content: center; padding: 14px; text-decoration: none;">
            <span>Request Private Acquisition</span>
          </a>
        </div>

        <!-- Inquiry Form -->
        <div id="inquiry-box" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.15); border-radius: 24px; padding: 32px; backdrop-filter: blur(18px);">
          <div class="subtitle-badge" style="margin-bottom: 8px;">
            <span class="gold-accent-line"></span>
            <span class="badge-text">SCHEDULE PRIVATE VIEWING</span>
          </div>
          <h3 style="font-family: var(--font-serif); font-size: 26px; color: #ffffff; margin-bottom: 18px;">Send Inquiry</h3>

          <form action="{{ route('properties.inquiry', $property->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf
            <div>
              <label style="display: block; font-size: 12px; color: rgba(255,255,255,0.7); margin-bottom: 6px;">Your Name</label>
              <input type="text" name="name" value="{{ old('name', Auth::guard('web')->user()->name ?? '') }}" required style="width: 100%; padding: 12px 16px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.15); border-radius: 12px; color: #ffffff; font-family: var(--font-sans); outline: none;">
            </div>

            <div>
              <label style="display: block; font-size: 12px; color: rgba(255,255,255,0.7); margin-bottom: 6px;">Email Address</label>
              <input type="email" name="email" value="{{ old('email', Auth::guard('web')->user()->email ?? '') }}" required style="width: 100%; padding: 12px 16px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.15); border-radius: 12px; color: #ffffff; font-family: var(--font-sans); outline: none;">
            </div>

            <div>
              <label style="display: block; font-size: 12px; color: rgba(255,255,255,0.7); margin-bottom: 6px;">Contact Phone</label>
              <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+92 300 0000000" style="width: 100%; padding: 12px 16px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.15); border-radius: 12px; color: #ffffff; font-family: var(--font-sans); outline: none;">
            </div>

            <div>
              <label style="display: block; font-size: 12px; color: rgba(255,255,255,0.7); margin-bottom: 6px;">Message / Preferred Date</label>
              <textarea name="message" rows="4" required style="width: 100%; padding: 12px 16px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.15); border-radius: 12px; color: #ffffff; font-family: var(--font-sans); outline: none;">I am interested in scheduling a confidential viewing for {{ $property->name }}.</textarea>
            </div>

            <button type="submit" class="btn-pill-white" style="width: 100%; justify-content: center; margin-top: 10px; cursor: pointer;">
              <span>Submit Confidential Inquiry</span>
            </button>
          </form>
        </div>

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
        <a href="{{ route('properties') }}" style="color: var(--gold); text-decoration: none; font-weight: 600;">Properties</a>
        <a href="{{ route('contact') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Contact</a>
      </div>

      <div style="font-size: 13px; color: rgba(255,255,255,0.5);">
        &copy; {{ date('Y') }} RENT-BRO. All rights reserved.
      </div>
    </div>
  </footer>
@endsection
