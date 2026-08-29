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
    <h1 style="font-family: var(--font-serif); font-size: 52px; font-weight: 600; color: #ffffff; margin-bottom: 16px;">
      Explore Verified Properties
    </h1>
    <p style="color: rgba(255,255,255,0.7); max-width: 650px; margin: 0 auto; font-size: 16px; line-height: 1.6;">
      Every estate in the Rent-Bro collection is vetted for legal compliance, architectural excellence, and pristine living conditions.
    </p>
  </div>

  <!-- Luxury Filter Bar -->
  <div style="padding: 0 30px;">
    <form action="{{ route('properties') }}" method="GET" class="luxury-filter-bar">
      <!-- Search Keyword -->
      <div class="filter-input-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px; color: var(--gold); flex-shrink: 0;">
          <circle cx="11" cy="11" r="8" stroke-width="2"/>
          <line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2"/>
        </svg>
        <input type="text" name="search" placeholder="Estate name, address..." value="{{ request('search') }}">
      </div>

      <!-- Location / City -->
      <div class="filter-input-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px; color: var(--gold); flex-shrink: 0;">
          <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke-width="2"/>
          <circle cx="12" cy="10" r="3" stroke-width="2"/>
        </svg>
        <input type="text" name="location" placeholder="City or District" value="{{ request('location') }}">
      </div>

      <!-- Category Select -->
      <div class="filter-input-wrap">
        <select name="category">
          <option value="">All Categories</option>
          <option value="Luxury Villas" {{ request('category') == 'Luxury Villas' ? 'selected' : '' }}>Luxury Villas</option>
          <option value="Modern Apartments" {{ request('category') == 'Modern Apartments' ? 'selected' : '' }}>Modern Apartments</option>
          <option value="Office Spaces" {{ request('category') == 'Office Spaces' ? 'selected' : '' }}>Office Spaces</option>
          <option value="Studio Apartments" {{ request('category') == 'Studio Apartments' ? 'selected' : '' }}>Studio Apartments</option>
          <option value="Commercial Plots" {{ request('category') == 'Commercial Plots' ? 'selected' : '' }}>Commercial Plots</option>
        </select>
      </div>

      <!-- Type Select -->
      <div class="filter-input-wrap">
        <select name="type">
          <option value="">Any Type</option>
          <option value="Rent" {{ request('type') == 'Rent' ? 'selected' : '' }}>For Rent</option>
          <option value="Buy" {{ request('type') == 'Buy' ? 'selected' : '' }}>For Sale / Buy</option>
          <option value="Lease" {{ request('type') == 'Lease' ? 'selected' : '' }}>Long Lease</option>
        </select>
      </div>

      <!-- Budget -->
      <div class="filter-input-wrap">
        <input type="number" name="budget" placeholder="Max PKR" value="{{ request('budget') }}">
      </div>

      <!-- Search Submit Button -->
      <button type="submit" class="btn-filter-search">
        <span>Search</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 16px; height: 16px;">
          <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
      </button>
    </form>
  </div>

  <!-- Properties Grid -->
  <div class="properties-grid-wrap">
    @forelse($properties as $property)
      @php
        $minRent = $property->units->min('rent_amount');
        $priceFormatted = $minRent ? 'PKR ' . number_format($minRent) . '/mo' : 'PKR 18,000,000';
        $bedrooms = $property->units->pluck('bedrooms')->filter()->unique()->implode(', ') ?: '3-5';
        $baths = $property->units->pluck('bathrooms')->filter()->unique()->implode(', ') ?: '3-4';
        $sqft = $property->units->min('sqft') ?: '3,800+';
      @endphp

      <div class="property-luxury-card">
        <div class="property-card-img-wrap">
          <img src="{{ $property->image ?: asset('images/property_cliffside.png') }}" alt="{{ $property->name }}" loading="lazy">
          <span class="property-card-badge">{{ $property->category ?: 'Luxury Residence' }}</span>
          <span class="property-card-type-badge">{{ $property->type ?: 'Available' }}</span>
        </div>

        <div class="property-card-body">
          <div class="property-card-price">{{ $priceFormatted }}</div>
          <h3 class="property-card-title">{{ $property->name }}</h3>
          
          <div class="property-card-location">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 14px; height: 14px; color: var(--gold);">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke-width="2"/>
              <circle cx="12" cy="10" r="3" stroke-width="2"/>
            </svg>
            <span>{{ $property->address }}, {{ $property->city }}</span>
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
              {{ $sqft }} sq ft
            </span>
          </div>

          <a href="{{ route('properties.show', $property->id) }}" class="btn-card-action">
            <span>View Estate Details</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 15px; height: 15px;">
              <path d="M7 17L17 7M17 7H7M17 7V17" stroke-width="2" stroke-linecap="round"/>
            </svg>
          </a>
        </div>
      </div>
    @empty
      <div style="grid-column: 1 / -1; text-align: center; padding: 80px 20px; background: rgba(255,255,255,0.03); border: 1px dashed rgba(255,255,255,0.15); border-radius: 24px;">
        <h3 style="font-family: var(--font-serif); font-size: 28px; color: #ffffff; margin-bottom: 10px;">No Properties Match Your Search</h3>
        <p style="color: rgba(255,255,255,0.6); margin-bottom: 25px;">Try adjusting your keyword, city filter, or price parameters.</p>
        <a href="{{ route('properties') }}" class="btn-pill-gold">
          <span>Reset Filters</span>
        </a>
      </div>
    @endforelse
  </div>

  <!-- Pagination Links -->
  <div style="max-width: 1300px; margin: 0 auto 80px auto; padding: 0 30px; display: flex; justify-content: center;">
    {{ $properties->links() }}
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
