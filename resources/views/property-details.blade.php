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

    <!-- Sold Notice Banner -->
    @if(strtolower($property->status) === 'sold')
      <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.4); color: #fca5a5; padding: 20px 26px; border-radius: 20px; margin-bottom: 30px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 14px;">
          <div style="width: 44px; height: 44px; border-radius: 12px; background: #ef4444; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 22px; height: 22px;">
              <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div>
            <div style="font-weight: 800; color: #ffffff; font-size: 16px;">This Property Has Been Sold</div>
            <div style="font-size: 13.5px; color: rgba(255,255,255,0.75); margin-top: 2px;">
              This estate is officially transacted and no longer available for purchase or tenancy. Contact our consultants to discover comparable opportunities in {{ $property->city }}.
            </div>
          </div>
        </div>
        <a href="{{ route('properties', ['location' => $property->city]) }}" class="btn-pill-gold" style="text-decoration: none; padding: 10px 20px; font-size: 13px;">
          <span>Browse Available in {{ $property->city }}</span>
        </a>
      </div>
    @endif

    <!-- Alert Messages -->
    @if(session('success'))
      <div style="background: rgba(34, 197, 94, 0.15); border: 1px solid #22c55e; color: #86efac; padding: 18px 24px; border-radius: 16px; margin-bottom: 30px; display: flex; align-items: center; gap: 14px; box-shadow: 0 10px 30px rgba(34, 197, 94, 0.2);">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 24px; height: 24px; color: #4ade80; flex-shrink: 0;">
          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke-width="2" stroke-linecap="round"/>
          <polyline points="22 4 12 14.01 9 11.01" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <div>
          <div style="font-weight: 700; color: #ffffff; font-size: 15px;">Inquiry Dispatched Successfully!</div>
          <div style="font-size: 13.5px; color: rgba(255,255,255,0.85); margin-top: 2px;">{{ session('success') }}</div>
        </div>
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
    @php
      $gallery = $property->gallery_list;
      $primaryImage = $gallery[0] ?? ($property->image ?: asset('images/property_cliffside.png'));
      $secondaryImages = array_slice($gallery, 1);
      if (empty($secondaryImages)) {
        $secondaryImages = [asset('images/property_oceanview.png'), asset('images/property_hillside.png')];
      }
    @endphp
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 18px; height: 500px; border-radius: 28px; overflow: hidden; margin-bottom: 50px; border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 25px 60px rgba(0,0,0,0.6);">
      <div style="position: relative; overflow: hidden; height: 100%;">
        <img src="{{ $primaryImage }}" alt="{{ $property->name }}" style="width: 100%; height: 100%; object-fit: cover;">
        <div style="position: absolute; top: 20px; left: 20px; display: flex; gap: 10px;">
          @if(strtolower($property->status) === 'sold')
            <span class="property-card-badge" style="background: #ef4444; color: #fff; font-weight: 800; border: 1px solid #dc2626; box-shadow: 0 4px 12px rgba(239,68,68,0.5);">SOLD</span>
          @else
            <span class="property-card-badge">{{ $property->category ?: 'Luxury Residence' }}</span>
          @endif
          <span class="property-card-type-badge">{{ $property->type == 'Buy' ? 'For Sale' : ($property->type == 'Rent' ? 'For Rent' : 'Commercial Lease') }}</span>
        </div>
      </div>
      <div style="display: grid; grid-template-rows: repeat({{ min(count($secondaryImages), 2) }}, 1fr); gap: 18px;">
        @foreach(array_slice($secondaryImages, 0, 2) as $secImg)
          <div style="overflow: hidden;">
            <img src="{{ $secImg }}" alt="{{ $property->name }} Showcase" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
        @endforeach
      </div>
    </div>

    <!-- Main Two-Column Layout (Full Width & Balanced) -->
    <div style="display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 40px; align-items: start; margin-bottom: 60px;">
      
      <!-- Left Column: Architecture, Units, Amenities & Neighborhood -->
      <div style="display: flex; flex-direction: column; gap: 30px;">
        
        <!-- Architectural Overview -->
        <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); border-radius: 24px; padding: 35px; backdrop-filter: blur(15px);">
          <div class="subtitle-badge" style="margin-bottom: 8px;">
            <span class="gold-accent-line"></span>
            <span class="badge-text">DESIGN PHILOSOPHY</span>
          </div>
          <h3 style="font-family: var(--font-serif); font-size: 26px; color: #ffffff; margin-bottom: 16px;">Architectural Overview</h3>
          <p style="color: rgba(255,255,255,0.82); font-size: 15px; line-height: 1.85; margin: 0;">
            {{ $property->description ?? 'A showcase of modern luxury architecture with seamless indoor-outdoor perspectives, ultra-high ceilings, premium fixtures, and top-tier security infrastructure. Crafted for discerning tenants and buyers seeking privacy, elegance, and pristine living environments.' }}
          </p>
        </div>

        <!-- Available Configurations & Units Table -->
        @if($property->units && $property->units->count() > 0)
          <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); border-radius: 24px; padding: 32px; backdrop-filter: blur(15px);">
            <div class="subtitle-badge" style="margin-bottom: 8px;">
              <span class="gold-accent-line"></span>
              <span class="badge-text">PORTFOLIO UNITS</span>
            </div>
            <h3 style="font-family: var(--font-serif); font-size: 24px; color: #ffffff; margin-bottom: 20px;">Available Configurations &amp; Units</h3>
            <div style="overflow-x: auto;">
              <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13.5px;">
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

        <!-- Luxury Amenities & Facilities -->
        <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); border-radius: 24px; padding: 32px; backdrop-filter: blur(15px);">
          <div class="subtitle-badge" style="margin-bottom: 8px;">
            <span class="gold-accent-line"></span>
            <span class="badge-text">EXCLUSIVE AMENITIES</span>
          </div>
          <h3 style="font-family: var(--font-serif); font-size: 24px; color: #ffffff; margin-bottom: 20px;">Prime Estate Facilities</h3>

          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px;">
            <div style="display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px; color: var(--gold); flex-shrink: 0;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke-width="2"/></svg>
              <span style="font-size: 13.5px; color: rgba(255,255,255,0.9); font-weight: 500;">24/7 Gated Security</span>
            </div>
            <div style="display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px; color: var(--gold); flex-shrink: 0;"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" stroke-width="2"/></svg>
              <span style="font-size: 13.5px; color: rgba(255,255,255,0.9); font-weight: 500;">Uninterrupted Power Backup</span>
            </div>
            <div style="display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px; color: var(--gold); flex-shrink: 0;"><rect x="2" y="3" width="20" height="14" rx="2" stroke-width="2"/><line x1="8" y1="21" x2="16" y2="21" stroke-width="2"/><line x1="12" y1="17" x2="12" y2="21" stroke-width="2"/></svg>
              <span style="font-size: 13.5px; color: rgba(255,255,255,0.9); font-weight: 500;">HD CCTV Surveillance</span>
            </div>
            <div style="display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px; color: var(--gold); flex-shrink: 0;"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.5 2.8C2.1 11 2 11.5 2 12v4c0 .6.4 1 1 1h2" stroke-width="2"/><circle cx="7" cy="17" r="2" stroke-width="2"/><circle cx="17" cy="17" r="2" stroke-width="2"/></svg>
              <span style="font-size: 13.5px; color: rgba(255,255,255,0.9); font-weight: 500;">Dedicated Covered Parking</span>
            </div>
            <div style="display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px; color: var(--gold); flex-shrink: 0;"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" stroke-width="2"/></svg>
              <span style="font-size: 13.5px; color: rgba(255,255,255,0.9); font-weight: 500;">Verified Clear Title Registry</span>
            </div>
            <div style="display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px; color: var(--gold); flex-shrink: 0;"><path d="M22 12h-4l-3 9L9 3l-3 9H2" stroke-width="2"/></svg>
              <span style="font-size: 13.5px; color: rgba(255,255,255,0.9); font-weight: 500;">High-Speed Connectivity</span>
            </div>
          </div>
        </div>

        <!-- Location & Landmark Dossier -->
        <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); border-radius: 24px; padding: 32px; backdrop-filter: blur(15px);">
          <div class="subtitle-badge" style="margin-bottom: 8px;">
            <span class="gold-accent-line"></span>
            <span class="badge-text">METROPOLITAN CONTEXT</span>
          </div>
          <h3 style="font-family: var(--font-serif); font-size: 24px; color: #ffffff; margin-bottom: 14px;">Location &amp; Vicinity</h3>
          <p style="color: rgba(255,255,255,0.78); font-size: 14.5px; line-height: 1.7; margin-bottom: 16px;">
            Situated in <strong>{{ $property->locality ? $property->locality . ', ' : '' }}{{ $property->city }}</strong>, this address provides immediate connectivity to premier dining, business hubs, diplomatic enclaves, and expressway networks.
          </p>
          <div style="display: flex; align-items: center; gap: 10px; color: var(--gold); font-size: 14px; font-weight: 600;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px; flex-shrink: 0;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke-width="2"/><circle cx="12" cy="10" r="3" stroke-width="2"/></svg>
            <span>{{ $property->address }}</span>
            @if($property->landmark)
              <span style="color: rgba(255,255,255,0.6); font-weight: normal;">(Near {{ $property->landmark }})</span>
            @endif
          </div>
        </div>

      </div>

      <!-- Right Column: Title, Specs, Room Matrix, Manager & Inquiry Form -->
      <div style="display: flex; flex-direction: column; gap: 28px;">
        
        <!-- Title, Valuation & Status Card -->
        <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.16); border-radius: 24px; padding: 32px; backdrop-filter: blur(20px); box-shadow: 0 15px 40px rgba(0,0,0,0.4);">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
            <div class="subtitle-badge" style="margin: 0;">
              <span class="gold-accent-line"></span>
              <span class="badge-text">{{ strtoupper($property->category ?? 'ESTATE') }}</span>
            </div>
            <span style="font-size: 11.5px; font-weight: 700; letter-spacing: 0.1em; padding: 4px 12px; border-radius: 20px; background: {{ strtolower($property->status) === 'sold' ? 'rgba(239, 68, 68, 0.2)' : 'rgba(34, 197, 94, 0.2)' }}; color: {{ strtolower($property->status) === 'sold' ? '#fca5a5' : '#86efac' }}; border: 1px solid {{ strtolower($property->status) === 'sold' ? 'rgba(239, 68, 68, 0.4)' : 'rgba(34, 197, 94, 0.4)' }}; text-transform: uppercase;">
              {{ $property->status }}
            </span>
          </div>

          <h1 style="font-family: var(--font-serif); font-size: clamp(28px, 2.8vw, 36px); font-weight: 600; color: #ffffff; margin-bottom: 10px; line-height: 1.2;">
            {{ $property->name }}
          </h1>

          <div style="display: flex; align-items: center; gap: 6px; color: rgba(255,255,255,0.7); font-size: 13.5px; margin-bottom: 22px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 15px; height: 15px; color: var(--gold); flex-shrink: 0;">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke-width="2"/>
              <circle cx="12" cy="10" r="3" stroke-width="2"/>
            </svg>
            <span>{{ $property->locality ? $property->locality . ', ' : '' }}{{ $property->city }}</span>
          </div>

          <!-- Valuation Box -->
          <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 18px; padding: 20px 24px; margin-bottom: 22px;">
            <div style="font-size: 11px; letter-spacing: 0.2em; color: rgba(255,255,255,0.6); margin-bottom: 4px;">
              {{ $property->type == 'Buy' ? 'FULL TITLE VALUE' : ($property->type == 'Lease' ? 'ANNUAL LEASE' : 'MONTHLY RENTAL') }}
            </div>
            <div style="font-family: var(--font-serif); font-size: 32px; font-weight: 700; color: var(--gold);">
              {{ $property->formatted_price }}
            </div>
            <div style="font-size: 12.5px; color: #22c55e; font-weight: 600; margin-top: 4px;">
              ✓ 0% Middleman Brokerage Fee &bull; Direct Acquisition
            </div>
          </div>

          <!-- Key Metrics Grid -->
          <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 12px; text-align: center;">
              <div style="font-size: 10.5px; color: var(--gold); font-weight: 700;">BEDS</div>
              <div style="font-size: 15px; font-weight: 700; color: #ffffff; margin-top: 2px;">{{ $property->bedrooms ?: 4 }}</div>
            </div>
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 12px; text-align: center;">
              <div style="font-size: 10.5px; color: var(--gold); font-weight: 700;">BATHS</div>
              <div style="font-size: 15px; font-weight: 700; color: #ffffff; margin-top: 2px;">{{ $property->bathrooms ?: 4 }}</div>
            </div>
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 12px; text-align: center;">
              <div style="font-size: 10.5px; color: var(--gold); font-weight: 700;">SCALE</div>
              <div style="font-size: 13.5px; font-weight: 700; color: #ffffff; margin-top: 2px;">{{ $property->formatted_area }}</div>
            </div>
          </div>
        </div>

        <!-- Room Matrix Card -->
        <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); border-radius: 24px; padding: 28px; backdrop-filter: blur(15px);">
          <div class="subtitle-badge" style="margin-bottom: 8px;">
            <span class="gold-accent-line"></span>
            <span class="badge-text">PROPERTY SPECIFICATIONS</span>
          </div>
          <h3 style="font-family: var(--font-serif); font-size: 22px; color: #ffffff; margin-bottom: 18px;">Structure &amp; Room Matrix</h3>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); padding: 12px 14px; border-radius: 12px;">
              <span style="font-size: 10.5px; color: var(--gold); font-weight: 700; display: block;">KITCHENS</span>
              <span style="font-size: 13px; color: #ffffff; font-weight: 600;">{{ $property->kitchens ?: 2 }} Fitted Kitchens</span>
            </div>
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); padding: 12px 14px; border-radius: 12px;">
              <span style="font-size: 10.5px; color: var(--gold); font-weight: 700; display: block;">DRAWING ROOM</span>
              <span style="font-size: 13px; color: #ffffff; font-weight: 600;">{{ $property->drawing_room ? 'Formal Drawing' : 'Open Lounge' }}</span>
            </div>
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); padding: 12px 14px; border-radius: 12px;">
              <span style="font-size: 10.5px; color: var(--gold); font-weight: 700; display: block;">DINING AREA</span>
              <span style="font-size: 13px; color: #ffffff; font-weight: 600;">{{ $property->dining_room ? 'Formal Dining' : 'Integrated' }}</span>
            </div>
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); padding: 12px 14px; border-radius: 12px;">
              <span style="font-size: 10.5px; color: var(--gold); font-weight: 700; display: block;">GARAGE</span>
              <span style="font-size: 13px; color: #ffffff; font-weight: 600;">{{ $property->garage ? 'Dedicated Garage' : 'Street Space' }}</span>
            </div>
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); padding: 12px 14px; border-radius: 12px;">
              <span style="font-size: 10.5px; color: var(--gold); font-weight: 700; display: block;">LAWN / GARDEN</span>
              <span style="font-size: 13px; color: #ffffff; font-weight: 600;">{{ $property->lawn ? 'Landscaped Lawn' : 'Courtyard' }}</span>
            </div>
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); padding: 12px 14px; border-radius: 12px;">
              <span style="font-size: 10.5px; color: var(--gold); font-weight: 700; display: block;">BALCONY / TERRACE</span>
              <span style="font-size: 13px; color: #ffffff; font-weight: 600;">{{ $property->balcony ? 'Private Terrace' : 'None' }}</span>
            </div>
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); padding: 12px 14px; border-radius: 12px; grid-column: span 2;">
              <span style="font-size: 10.5px; color: var(--gold); font-weight: 700; display: block;">STOREY &amp; SERVANT QUARTER</span>
              <span style="font-size: 13px; color: #ffffff; font-weight: 600;">{{ $property->storey_description }} &bull; {{ $property->servant_quarter ? 'With Servant Quarter' : 'Standard Layout' }}</span>
            </div>
          </div>
        </div>

        <!-- Assigned Property Manager Card -->
        <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); border-radius: 24px; padding: 24px; backdrop-filter: blur(15px); display: flex; align-items: center; gap: 16px;">
          <div style="width: 52px; height: 52px; border-radius: 14px; background: rgba(244,196,48,0.15); border: 1px solid rgba(244,196,48,0.35); color: var(--gold); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; flex-shrink: 0;">
            {{ strtoupper(substr($property->manager->name ?? 'Rent-Bro Team', 0, 1)) }}
          </div>
          <div style="flex: 1; min-width: 0;">
            <div style="display: flex; align-items: center; gap: 6px;">
              <h4 style="margin: 0; color: #ffffff; font-size: 15px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $property->manager->name ?? 'Rent-Bro Executive Team' }}</h4>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 15px; height: 15px; color: #38bdf8; flex-shrink: 0;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke-width="2"/><path d="m9 12 2 2 4-4" stroke-width="2"/></svg>
            </div>
            <div style="font-size: 12px; color: var(--gold); margin-top: 2px;">Certified Portfolio Manager</div>
            <div style="font-size: 12px; color: rgba(255,255,255,0.65); margin-top: 2px;">{{ $property->manager->email ?? 'concierge@rentbro.com' }}</div>
          </div>
        </div>

        <!-- Acquisition Pill or Sold Notice -->
        @if(strtolower($property->status) === 'sold')
          <div style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(239, 68, 68, 0.35); border-radius: 24px; padding: 28px; text-align: center;">
            <div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(239, 68, 68, 0.15); color: #ef4444; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px auto;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 22px; height: 22px;">
                <circle cx="12" cy="12" r="10" stroke-width="2"/>
                <line x1="15" y1="9" x2="9" y2="15" stroke-width="2"/>
                <line x1="9" y1="9" x2="15" y2="15" stroke-width="2"/>
              </svg>
            </div>
            <h3 style="font-family: var(--font-serif); font-size: 20px; color: #ffffff; margin-bottom: 6px;">Listing Closed &amp; Transacted</h3>
            <p style="color: rgba(255,255,255,0.65); font-size: 13px; line-height: 1.6; margin-bottom: 18px;">
              This estate is marked as Sold in the verified registry. Direct purchase and reservations are closed.
            </p>
            <a href="{{ route('properties') }}" class="btn-pill-gold" style="width: 100%; justify-content: center; text-decoration: none; padding: 12px;">
              <span>Browse Available Listings</span>
            </a>
          </div>
        @else
          <!-- Instant Acquisition Pill -->
          <div style="background: linear-gradient(135deg, rgba(244, 196, 48, 0.15) 0%, rgba(255, 255, 255, 0.04) 100%), rgba(10, 16, 28, 0.6); border: 1px solid rgba(244, 196, 48, 0.4); border-radius: 24px; padding: 28px; backdrop-filter: blur(15px);">
            <div style="font-size: 11px; letter-spacing: 0.2em; color: var(--gold); font-weight: 700; margin-bottom: 6px;">DIGITAL ACQUISITION</div>
            <h3 style="font-family: var(--font-serif); font-size: 24px; color: #ffffff; margin-bottom: 10px;">Instant Lease or Acquisition</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 13px; line-height: 1.6; margin-bottom: 20px;">
              Complete your certified digital reservation in minutes with automated legal documentation.
            </p>

            <a href="#inquiry-box" class="btn-pill-gold" style="width: 100%; justify-content: center; padding: 13px; text-decoration: none;">
              <span>Request Private Acquisition</span>
            </a>
          </div>
        @endif

        <!-- Inquiry Form -->
        <div id="inquiry-box" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.15); border-radius: 24px; padding: 32px; backdrop-filter: blur(18px);">
          <div class="subtitle-badge" style="margin-bottom: 8px;">
            <span class="gold-accent-line"></span>
            <span class="badge-text">{{ strtolower($property->status) === 'sold' ? 'FIND SIMILAR ESTATES' : 'SCHEDULE PRIVATE VIEWING' }}</span>
          </div>
          <h3 style="font-family: var(--font-serif); font-size: 24px; color: #ffffff; margin-bottom: 18px;">
            {{ strtolower($property->status) === 'sold' ? 'Inquire for Similar Estates' : 'Send Inquiry' }}
          </h3>

          <form action="{{ route('properties.inquiry', $property->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf
            <div>
              <label style="display: block; font-size: 12px; color: rgba(255,255,255,0.75); font-weight: 600; margin-bottom: 6px;">Your Name *</label>
              <input type="text" name="name" value="{{ old('name', Auth::guard('web')->user()->name ?? '') }}" required placeholder="e.g. Eleanor Vance" class="form-input-luxury">
            </div>

            <div>
              <label style="display: block; font-size: 12px; color: rgba(255,255,255,0.75); font-weight: 600; margin-bottom: 6px;">Email Address *</label>
              <input type="email" name="email" value="{{ old('email', Auth::guard('web')->user()->email ?? '') }}" required placeholder="eleanor@domain.com" class="form-input-luxury">
            </div>

            <div>
              <label style="display: block; font-size: 12px; color: rgba(255,255,255,0.75); font-weight: 600; margin-bottom: 6px;">Contact Phone</label>
              <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+92 300 0000000" class="form-input-luxury">
            </div>

            <div>
              <label style="display: block; font-size: 12px; color: rgba(255,255,255,0.75); font-weight: 600; margin-bottom: 6px;">Message / Preferred Date *</label>
              <textarea name="message" rows="4" required class="form-textarea-luxury">{{ old('message', strtolower($property->status) === 'sold' ? 'I noticed '.$property->name.' is sold. Please contact me regarding comparable luxury properties in '.$property->city.'.' : 'I am interested in scheduling a confidential viewing for '.$property->name.'.') }}</textarea>
            </div>

            <button type="submit" class="btn-pill-white" style="width: 100%; justify-content: center; margin-top: 10px; cursor: pointer;">
              <span>Submit Confidential Inquiry</span>
            </button>
          </form>
        </div>

      </div>

    </div>

    <!-- Related Curated Estates Section -->
    @if(isset($relatedProperties) && $relatedProperties->count() > 0)
      <div style="margin-top: 80px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 60px;">
        <div class="subtitle-badge" style="margin-bottom: 8px;">
          <span class="gold-accent-line"></span>
          <span class="badge-text">COMPARE SIMILAR ESTATES</span>
        </div>
        <h2 style="font-family: var(--font-serif); font-size: 32px; color: #ffffff; margin-bottom: 30px;">
          Related Estates in {{ $property->city }}
        </h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
          @foreach($relatedProperties as $rel)
            <div class="property-luxury-card">
              <div class="property-card-img-wrap" style="height: 200px;">
                <img src="{{ $rel->image ?: asset('images/property_cliffside.png') }}" alt="{{ $rel->name }}">
                <span class="property-card-badge">{{ $rel->category }}</span>
                <span class="property-card-type-badge">{{ $rel->type == 'Buy' ? 'For Sale' : ($rel->type == 'Rent' ? 'For Rent' : 'Lease') }}</span>
              </div>
              <div class="property-card-body">
                <div class="property-card-price" style="font-size: 20px;">{{ $rel->formatted_price }}</div>
                <h4 style="font-family: var(--font-serif); font-size: 18px; color: #ffffff; margin-bottom: 8px;">{{ $rel->name }}</h4>
                <div style="font-size: 13px; color: rgba(255,255,255,0.65); margin-bottom: 15px;">
                  {{ $rel->locality ? $rel->locality . ', ' : '' }}{{ $rel->city }}
                </div>
                <a href="{{ route('properties.show', $rel->id) }}" class="btn-card-action">
                  <span>View Estate Details</span>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 14px; height: 14px;">
                    <path d="M7 17L17 7M17 7H7M17 7V17" stroke-width="2" stroke-linecap="round"/>
                  </svg>
                </a>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endif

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
