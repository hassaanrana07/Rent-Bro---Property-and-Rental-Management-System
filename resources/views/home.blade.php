@extends('layouts.app')

@section('title', 'Rent Pro - Smart Property Rental Management')

@section('content')
    <!-- Hero Section -->
    @php $hero = $cms['hero'] ?? null; @endphp
    <section class="hero reveal">
        <div class="container">
            <div class="hero-content">
                <h1>{!! $hero->title ?? 'Find Your <span class="accent-text">Perfect Move</span> In Minutes' !!}</h1>
                <p>{{ $hero->subtitle ?? 'The smartest way to rent verified properties with zero brokerage and seamless digital documentation.' }}</p>
                <div class="hero-actions" style="display: flex; gap: 20px; justify-content: center;">
                    <a href="{{ route('properties') }}" class="btn btn-primary">Start Searching</a>
                    <a href="{{ route('about') }}" class="btn btn-outline" style="border-color: white; color: white;">How it Works</a>
                </div>
            </div>

            @if($hero && $hero->blocks->first())
            <div class="hero-image-container reveal" style="transition-delay: 200ms;">
                <img src="{{ $hero->blocks->first()->image }}" alt="{{ $hero->blocks->first()->title }}" class="hero-image">
            </div>
            @endif
        </div>
    </section>



    <!-- Features Section from CMS -->
    @php $features = $cms['features'] ?? null; @endphp
    @if($features)
    <section class="reveal">
        <div class="container">
            <div class="section-header" style="text-align: center; margin-bottom: 60px;">
                <h2 class="section-title">{!! $features->title !!}</h2>
                <p style="color: var(--gray);">{{ $features->subtitle }}</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                @foreach($features->blocks as $block)
                <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow); border: 1px solid #f0f0f0; transition: var(--transition);" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="color: var(--primary); margin-bottom: 20px;"><i data-lucide="{{ $block->subtitle ?? 'check-circle' }}" style="width: 48px; height: 48px;"></i></div>
                    <h3>{{ $block->title }}</h3>
                    <p style="color: var(--gray); line-height: 1.6;">{{ $block->content }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Categories Section -->
    @php $categories = $cms['categories'] ?? null; @endphp
    @if($categories)
    <section>
        <div class="container">
            <div class="section-header reveal">
                <h2 class="section-title">{!! $categories->title !!}</h2>
                <p style="color: var(--gray);">{{ $categories->subtitle }}</p>
            </div>

            <div class="reveal"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; transition-delay: 100ms;">
                @foreach($categories->blocks as $block)
                <x-category-card
                    :image="$block->image"
                    :name="$block->title" 
                    :count="$categoryCounts[$block->title] ?? 0" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- New Listings -->
    <section style="background: #fbfbfb;">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px;"
                class="reveal">
                <div>
                    <h2 class="section-title">Fresh <span class="accent-text">Listings</span></h2>
                    <p style="color: var(--gray);">Hand-picked properties just for you</p>
                </div>
                <a href="{{ route('properties') }}"
                    style="font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 8px;">
                    View All <i data-lucide="arrow-right" style="width: 18px;"></i>
                </a>
            </div>

            <div class="reveal"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px; transition-delay: 100ms;">
                
                @forelse($featuredProperties as $idx => $property)
                    @php
                        $minRent = $property->units->min('rent_amount') ?? 0;
                        $beds = $property->units->pluck('bedrooms')->unique()->sort()->implode(count($property->units->unique('bedrooms')) > 1 ? '-' : '');
                        $baths = $property->units->pluck('bathrooms')->unique()->sort()->implode(count($property->units->unique('bathrooms')) > 1 ? '-' : '');
                        $sqft = $property->units->min('sqft') ?? 0;
                    @endphp
                    <x-property-card
                        :image="$property->image"
                        :title="$property->name" 
                        :location="$property->city . ', ' . $property->state" 
                        :price="number_format($minRent)" 
                        :beds="$beds ?: 'N/A'" 
                        :baths="$baths ?: 'N/A'"
                        :sqft="$sqft"
                        :id="$property->id" />
                @empty
                    <p style="color: #888;">No properties listed yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Services Section -->
    @php $services = $cms['home_services'] ?? null; @endphp
    @if($services)
    <section>
        <div class="container">
            <div class="section-header reveal" style="text-align: center;">
                <h2 class="section-title">{!! $services->title !!}</h2>
                <p style="color: var(--gray);">{{ $services->subtitle }}</p>
            </div>

            <div class="reveal" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; margin-top: 60px; transition-delay: 100ms;">
                @foreach($services->blocks as $block)
                <div style="text-align: center; background: white; padding: 50px 40px; border-radius: 30px; box-shadow: var(--shadow); border: 1px solid #f0f0f0;">
                    <div style="width: 220px; height: 220px; border-radius: 50%; overflow: hidden; margin: 0 auto 30px; box-shadow: var(--shadow); border: 4px solid #f0f0f0; background: #eee;">
                        <img src="{{ $block->image }}" alt="{{ $block->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h3 style="margin-bottom: 15px;">{{ $block->title }}</h3>
                    <p style="color: var(--gray); line-height: 1.6;">{{ $block->content }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Testimonials Section -->
    @php $testimonials = $cms['testimonials'] ?? null; @endphp
    @if($testimonials)
    <section style="background: #0F0F0F; color: white;">
        <div class="container">
            <div class="section-header reveal" style="text-align: center;">
                <h2 class="section-title" style="color: white;">{!! $testimonials->title !!}</h2>
                <p style="color: #888;">{{ $testimonials->subtitle }}</p>
            </div>

            <div class="reveal"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; transition-delay: 100ms;">
                @foreach($testimonials->blocks as $block)
                <x-testimonial-card :name="$block->title" :role="$block->subtitle"
                    :image="$block->image"
                    :content="$block->content" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Payments Section -->
    @php $payments = $cms['payments'] ?? null; @endphp
    @if($payments)
    <section class="payment-methods reveal"
        style="background: linear-gradient(to right, #0F0F0F, #1A1A1A); padding: 100px 0;">
        <div class="container">
            <h2 class="section-title" style="text-align: center; margin-bottom: 20px; color: white;">{!! $payments->title !!}</h2>
            <p style="text-align: center; color: #888; font-weight: 600; margin-bottom: 50px;">{{ $payments->subtitle }}</p>
            <div class="payment-logos"
                style="background: #1A1A1A; padding: 40px; border-radius: 30px; box-shadow: 0 15px 40px rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.05); display: flex; flex-wrap: wrap; justify-content: center; gap: 40px; align-items: center;">
                @foreach($payments->blocks as $block)
                <img src="{{ $block->image }}"
                    alt="{{ $block->title }}" style="height: 30px; filter: brightness(0) invert(1);">
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
