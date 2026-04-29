@extends('layouts.app')

@section('title', 'Browse Properties - Rent Your Dream Home')

@section('content')
    <!-- Hero (Small) -->
    @php $hero = $cms['properties_hero'] ?? null; @endphp
    @if($hero && $hero->is_visible)
    <div style="padding-top: 120px; padding-bottom: 40px; background: white;">
        <div class="container">
            <h1 class="section-title">{!! $hero->title !!}</h1>
            <p style="color: var(--gray); font-size: 18px;">{{ $hero->subtitle }}</p>
        </div>
    </div>
    @endif

    <section style="background: #fbfbfb; padding-bottom: 80px; min-height: 800px;">
        <div class="container">
            <!-- Filter Bar -->
            <form action="{{ route('properties') }}" method="GET" class="reveal" 
                  style="background: white; padding: 20px; border-radius: 20px; box-shadow: var(--shadow); margin-bottom: 50px; display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr auto; gap: 15px; align-items: center; border: 1px solid #eee;">
                
                <div style="display: flex; align-items: center; background: #f9f9f9; border-radius: 12px; padding: 0 15px; border: 1px solid #eee;">
                    <i data-lucide="search" style="width: 20px; color: #888;"></i>
                    <input type="text" name="search" placeholder="Property Name..." value="{{ request('search') }}"
                        style="width: 100%; padding: 14px; background: transparent; border: none; outline: none; font-weight: 500;">
                </div>

                <div style="display: flex; align-items: center; background: #f9f9f9; border-radius: 12px; padding: 0 15px; border: 1px solid #eee;">
                    <i data-lucide="map-pin" style="width: 20px; color: #888;"></i>
                    <input type="text" name="location" placeholder="City" value="{{ request('location') }}"
                        style="width: 100%; padding: 14px; background: transparent; border: none; outline: none; font-weight: 500;">
                </div>

                <div style="position: relative;">
                    <select name="category" style="width: 100%; padding: 14px 15px; background: #f9f9f9; border: 1px solid #eee; border-radius: 12px; appearance: none; font-weight: 500; outline: none; cursor: pointer;">
                        <option value="">Category</option>
                        <option value="Luxury Villas" {{ request('category') == 'Luxury Villas' ? 'selected' : '' }}>Luxury Villas</option>
                        <option value="Modern Apartments" {{ request('category') == 'Modern Apartments' ? 'selected' : '' }}>Modern Apartments</option>
                        <option value="Budget PG" {{ request('category') == 'Budget PG' ? 'selected' : '' }}>Budget PG</option>
                        <option value="Office Spaces" {{ request('category') == 'Office Spaces' ? 'selected' : '' }}>Office Spaces</option>
                        <option value="Studio Apartments" {{ request('category') == 'Studio Apartments' ? 'selected' : '' }}>Studio Apartments</option>
                        <option value="Commercial Plots" {{ request('category') == 'Commercial Plots' ? 'selected' : '' }}>Commercial Plots</option>
                    </select>
                    <i data-lucide="chevron-down" style="width: 16px; position: absolute; right: 15px; top: 16px; pointer-events: none; color: #888;"></i>
                </div>

                <div style="position: relative;">
                    <select name="type" style="width: 100%; padding: 14px 15px; background: #f9f9f9; border: 1px solid #eee; border-radius: 12px; appearance: none; font-weight: 500; outline: none; cursor: pointer;">
                        <option value="">Type</option>
                        <option value="Rent" {{ request('type') == 'Rent' ? 'selected' : '' }}>Rent</option>
                        <option value="Buy" {{ request('type') == 'Buy' ? 'selected' : '' }}>Buy</option>
                        <option value="Lease" {{ request('type') == 'Lease' ? 'selected' : '' }}>Lease</option>
                    </select>
                    <i data-lucide="chevron-down" style="width: 16px; position: absolute; right: 15px; top: 16px; pointer-events: none; color: #888;"></i>
                </div>

                <div style="position: relative;">
                    <select name="budget" style="width: 100%; padding: 14px 15px; background: #f9f9f9; border: 1px solid #eee; border-radius: 12px; appearance: none; font-weight: 500; outline: none; cursor: pointer;">
                        <option value="">Max PKR</option>
                        <option value="50000" {{ request('budget') == '50000' ? 'selected' : '' }}>50,000</option>
                        <option value="100000" {{ request('budget') == '100000' ? 'selected' : '' }}>100,000</option>
                        <option value="500000" {{ request('budget') == '500000' ? 'selected' : '' }}>500,000</option>
                        <option value="1000000" {{ request('budget') == '1000000' ? 'selected' : '' }}>1,000,000</option>
                        <option value="5000000" {{ request('budget') == '5000000' ? 'selected' : '' }}>5,000,000</option>
                    </select>
                    <i data-lucide="chevron-down" style="width: 16px; position: absolute; right: 15px; top: 16px; pointer-events: none; color: #888;"></i>
                </div>

                <button type="submit" class="btn btn-primary" style="height: 50px; padding: 0 25px; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="sliders-horizontal" style="width: 18px;"></i> Search
                </button>
            </form>

            @if($properties->count() > 0)
            <div class="reveal" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px; transition-delay: 100ms;">
                @foreach($properties as $property)
                    @php
                        $minRent = $property->units->min('rent_amount') ?? 0;
                        $beds = $property->units->pluck('bedrooms')->unique()->sort()->implode(count($property->units->unique('bedrooms')) > 1 ? '-' : '');
                        $baths = $property->units->pluck('bathrooms')->unique()->sort()->implode(count($property->units->unique('bathrooms')) > 1 ? '-' : '');
                        $sqft = $property->units->min('sqft') ?? 0;
                    @endphp
                    <x-property-card
                        :id="$property->id"
                        :image="$property->image"
                        :title="$property->name" 
                        :location="$property->city . ', ' . $property->state" 
                        :price="number_format($minRent)" 
                        :beds="$beds ?: 'N/A'" 
                        :baths="$baths ?: 'N/A'"
                        :sqft="$sqft"
                        :type="$property->type" />
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="margin-top: 60px; display: flex; justify-content: center;">
                {{ $properties->withQueryString()->links('pagination::bootstrap-4') }}
            </div>
            @else
            <div class="reveal" style="text-align: center; padding: 100px 0;">
                <h3 style="color: var(--gray);">No properties found matching your criteria.</h3>
                <a href="{{ route('properties') }}" class="btn btn-outline" style="margin-top: 20px;">Clear Filters</a>
            </div>
            @endif
        </div>
    </section>
@endsection
