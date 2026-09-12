@extends('layouts.app')

@section('title', 'Curated Estates & Listings — Rent-Bro')
@section('meta-description', 'Browse luxury villas, penthouses, modern apartments, and commercial offices with Rent-Bro. Direct tenancy, verified titles, and zero brokerage.')
@section('body-class', 'properties-page')

@section('content')
  <!-- Properties Header -->
  <div class="properties-page-header">
    <div class="subtitle-badge" style="justify-content: center; margin-bottom: 12px;">
      <span class="gold-accent-line"></span>
      <span class="badge-text">EXCLUSIVE CATALOG</span>
    </div>
    <h1 style="font-family: var(--font-serif); font-size: clamp(36px, 4.5vw, 52px); font-weight: 600; color: #ffffff; margin-bottom: 16px;">
      Explore Verified Pakistani Properties
    </h1>
    <p style="color: rgba(255,255,255,0.7); max-width: 650px; margin: 0 auto; font-size: 16px; line-height: 1.6;">
      Every estate in the Rent-Bro collection is vetted for legal compliance, architectural excellence, and pristine living conditions across Pakistan's prime metropolitan centers.
    </p>
  </div>

  <!-- Luxury Multi-Criteria Filter Bar -->
  <div style="padding: 0 30px;">
    <form action="{{ route('properties') }}" method="GET" class="luxury-filter-bar">
      <!-- 1. Search Keyword / Name -->
      <div class="filter-input-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 17px; height: 17px; color: var(--gold); flex-shrink: 0;">
          <circle cx="11" cy="11" r="8" stroke-width="2"/>
          <line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2"/>
        </svg>
        <input type="text" name="search" placeholder="Search property name, area..." value="{{ request('search') }}">
      </div>

      <!-- 2. Property Type Dropdown -->
      <div class="filter-input-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 17px; height: 17px; color: var(--gold); flex-shrink: 0;">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" stroke-width="2"/>
        </svg>
        <select name="property_type">
          <option value="">All Property Types</option>
          <option value="Residential" {{ request('property_type') == 'Residential' ? 'selected' : '' }}>Residential</option>
          <option value="Commercial" {{ request('property_type') == 'Commercial' ? 'selected' : '' }}>Commercial</option>
          <option value="House" {{ request('property_type') == 'House' ? 'selected' : '' }}>House / Villa</option>
          <option value="Apartment" {{ request('property_type') == 'Apartment' ? 'selected' : '' }}>Flat / Apartment</option>
          <option value="Penthouse" {{ request('property_type') == 'Penthouse' ? 'selected' : '' }}>Penthouse</option>
          <option value="Office Spaces" {{ request('property_type') == 'Office Spaces' ? 'selected' : '' }}>Commercial Office</option>
        </select>
      </div>

      <!-- 3. Transaction Type Dropdown (Rent, Lease, Sale) -->
      <div class="filter-input-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 17px; height: 17px; color: var(--gold); flex-shrink: 0;">
          <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" stroke-width="2"/>
        </svg>
        <select name="transaction_type">
          <option value="">All Transactions</option>
          <option value="Rent" {{ request('transaction_type') == 'Rent' || request('type') == 'Rent' ? 'selected' : '' }}>For Rent</option>
          <option value="Lease" {{ request('transaction_type') == 'Lease' || request('type') == 'Lease' ? 'selected' : '' }}>For Lease</option>
          <option value="Sale" {{ request('transaction_type') == 'Sale' || request('type') == 'Buy' || request('type') == 'Sale' ? 'selected' : '' }}>For Sale</option>
        </select>
      </div>

      <!-- 4. Location Dropdown -->
      <div class="filter-input-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 17px; height: 17px; color: var(--gold); flex-shrink: 0;">
          <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke-width="2"/>
          <circle cx="12" cy="10" r="3" stroke-width="2"/>
        </svg>
        <select name="location">
          <option value="">All Locations</option>
          @foreach(($locations ?? []) as $loc)
            <option value="{{ $loc }}" {{ request('location') == $loc || request('city') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
          @endforeach
        </select>
      </div>

      <!-- 5. Status Dropdown (Available, Sold, Occupied) -->
      <div class="filter-input-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 17px; height: 17px; color: var(--gold); flex-shrink: 0;">
          <circle cx="12" cy="12" r="10" stroke-width="2"/>
          <polyline points="12 6 12 12 14 14" stroke-width="2"/>
        </svg>
        <select name="status">
          <option value="">All Statuses</option>
          <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
          <option value="sold" {{ request('status') == 'sold' ? 'selected' : '' }}>Sold</option>
          <option value="occupied" {{ request('status') == 'occupied' ? 'selected' : '' }}>Occupied / Rented</option>
        </select>
      </div>

      <!-- Actions Group: Apply Filters + Reset -->
      <div class="filter-actions-group">
        <button type="submit" class="btn-filter-search">
          <span>Apply Filters</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 15px; height: 15px;">
            <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2.2" stroke-linecap="round"/>
          </svg>
        </button>

        @if(request()->hasAny(['search', 'property_type', 'transaction_type', 'type', 'location', 'city', 'locality', 'status']))
          <a href="{{ route('properties') }}" class="btn-filter-clear" title="Reset all search filters">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 14px; height: 14px;">
              <path d="M18 6L6 18M6 6l12 12" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
            <span>Reset</span>
          </a>
        @endif
      </div>
    </form>
  </div>

  <!-- Active Filter Chips -->
  @if(request()->hasAny(['search', 'property_type', 'transaction_type', 'type', 'location', 'city', 'locality', 'status']))
    <div class="active-filter-chips">
      <span style="color: rgba(255,255,255,0.6); font-size: 12px; margin-right: 4px;">Active Filters:</span>
      @if(request('search'))
        <span class="chip-tag">Keyword: "{{ request('search') }}"</span>
      @endif
      @if(request('property_type'))
        <span class="chip-tag">Type: {{ request('property_type') }}</span>
      @endif
      @if(request('transaction_type') || request('type'))
        <span class="chip-tag">Transaction: {{ request('transaction_type', request('type')) }}</span>
      @endif
      @if(request('location') || request('city'))
        <span class="chip-tag">Location: {{ request('location', request('city')) }}</span>
      @endif
      @if(request('status'))
        <span class="chip-tag">Status: {{ ucfirst(request('status')) }}</span>
      @endif
      <a href="{{ route('properties') }}" style="color: #ef4444; font-size: 12px; text-decoration: none; font-weight: 600; margin-left: 8px;">
        Reset All &times;
      </a>
    </div>
  @endif

  <!-- Properties Grid -->
  <div class="properties-grid-wrap">
    @forelse($properties as $property)
      @php
        $bedrooms = $property->bedrooms ?: ($property->units->pluck('bedrooms')->filter()->unique()->implode(', ') ?: '3-5');
        $baths = $property->bathrooms ?: ($property->units->pluck('bathrooms')->filter()->unique()->implode(', ') ?: '3-4');
        $locationText = ($property->locality ? $property->locality . ', ' : '') . $property->city;
      @endphp

      <a href="{{ route('properties.show', $property->id) }}" class="property-luxury-card" style="text-decoration: none; color: inherit; display: flex; cursor: pointer;">
        <div class="property-card-img-wrap">
          <img src="{{ $property->image ?: asset('images/property_cliffside.png') }}" alt="{{ $property->name }}" loading="lazy">
          @if(strtolower($property->status) === 'sold')
            <span class="property-card-badge" style="background: #ef4444; color: #ffffff; font-weight: 800; border: 1px solid #dc2626; letter-spacing: 0.8px; box-shadow: 0 4px 12px rgba(239,68,68,0.4);">SOLD</span>
          @else
            <span class="property-card-badge">{{ $property->category ?: 'Luxury Residence' }}</span>
          @endif
          <span class="property-card-type-badge">{{ $property->type == 'Buy' ? 'For Sale' : ($property->type == 'Rent' ? 'For Rent' : 'Lease') }}</span>
        </div>

        <div class="property-card-body">
          <div class="property-card-price">{{ $property->formatted_price }}</div>
          <h3 class="property-card-title">{{ $property->name }}</h3>
          
          <div class="property-card-location">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 14px; height: 14px; color: var(--gold); flex-shrink: 0;">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke-width="2"/>
              <circle cx="12" cy="10" r="3" stroke-width="2"/>
            </svg>
            <span>
              {{ $locationText }}
              @if($property->landmark)
                <span style="opacity: 0.75; font-size: 11.5px;">• Near {{ $property->landmark }}</span>
              @endif
            </span>
          </div>

          <div class="property-card-features">
            <span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 14px; height: 14px; color: var(--gold);">
                <path d="M3 7v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7" stroke-width="2"/>
                <path d="M21 10H3" stroke-width="2"/>
              </svg>
              {{ $bedrooms }} Beds
            </span>
            <span>&bull;</span>
            <span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 14px; height: 14px; color: var(--gold);">
                <path d="M9 6h6M9 10h6M5 14h14a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2z" stroke-width="2"/>
              </svg>
              {{ $baths }} Baths
            </span>
            <span>&bull;</span>
            <span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 14px; height: 14px; color: var(--gold);">
                <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="2"/>
              </svg>
              {{ $property->formatted_area }}
            </span>
          </div>

          @if(strtolower($property->status) === 'sold')
            <div class="btn-card-action" style="color: #ef4444; border: 1px solid rgba(239,68,68,0.3); background: rgba(239,68,68,0.06);">
              <span>Archived / Sold</span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 15px; height: 15px;">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </div>
          @else
            <div class="btn-card-action">
              <span>View Estate Details</span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 15px; height: 15px;">
                <path d="M7 17L17 7M17 7H7M17 7V17" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </div>
          @endif
        </div>
      </a>
    @empty
      <div style="grid-column: 1 / -1; text-align: center; padding: 80px 20px; background: rgba(255,255,255,0.03); border: 1px dashed rgba(255,255,255,0.15); border-radius: 24px;">
        <h3 style="font-family: var(--font-serif); font-size: 28px; color: #ffffff; margin-bottom: 10px;">No Properties Match Your Criteria</h3>
        <p style="color: rgba(255,255,255,0.6); margin-bottom: 25px;">Try broadening your search keyword, city filter, or budget range.</p>
        <a href="{{ route('properties') }}" class="btn-pill-gold" style="text-decoration: none; display: inline-flex;">
          <span>Clear All Filters</span>
        </a>
      </div>
    @endforelse
  </div>

  <!-- Pagination Links (Custom Numbered Pagination) -->
  <div style="max-width: 1300px; margin: 0 auto 80px auto; padding: 0 30px; display: flex; justify-content: center;">
    {{ $properties->links('vendor.pagination.custom') }}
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
