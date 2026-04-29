@extends('layouts.app')

@section('title', 'About Us - Our Story & Mission')

@section('content')
<!-- Hero Section -->
@php $hero = $cms['about_hero'] ?? null; @endphp
@if($hero && $hero->is_visible)
<section class="hero reveal">
    <div class="container">
        <div class="hero-content">
            <h1>{!! $hero->title !!}</h1>
            <p>{{ $hero->subtitle }}</p>
        </div>
    </div>
</section>
@endif

<!-- Mission Section -->
@php 
    $mission = $cms['mission'] ?? null;
    $stats = $cms['about_stats'] ?? null;
    $descBlock = $mission ? $mission->blocks->first() : null;
@endphp

@if($mission && $mission->is_visible)
<section class="reveal" style="transition-delay: 200ms;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 80px; align-items: center;">
            <div>
                <h2 class="section-title">{!! $mission->title !!}</h2>
                <p style="margin-bottom: 24px; font-size: 18px; color: var(--gray);">{{ $mission->subtitle }}</p>
                <p style="margin-bottom: 24px; line-height: 1.8; color: var(--text-main);">
                    {{ $descBlock->content ?? '' }}
                </p>
                
                @if($stats && $stats->is_visible)
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 40px;">
                    @foreach($stats->blocks as $block)
                    @if($block->is_visible)
                    <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: var(--shadow); border: 1px solid #f0f0f0; display: flex; align-items: center; gap: 20px;">
                        <div style="color: var(--primary);"><i data-lucide="{{ $block->link ?? $block->subtitle }}" style="width: 32px; height: 32px;"></i></div>
                        <div>
                            <h3 style="font-size: 28px; margin-bottom: 2px;">{{ $block->title }}</h3>
                            <p style="font-weight: 700; color: var(--dark); font-size: 14px;">{{ $block->subtitle }}</p>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
                @endif
            </div>
            @if($descBlock && $descBlock->image)
            <div style="position: relative;">
                <img src="{{ $descBlock->image }}" alt="Mission Image" style="border-radius: var(--radius-lg); box-shadow: var(--shadow); position: relative; z-index: 2; width: 100%; height: 500px; object-fit: cover;">
                <div style="position: absolute; top: 20px; left: 20px; width: 100%; height: 100%; background: var(--primary); border-radius: var(--radius-lg); z-index: 1; opacity: 0.1;"></div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif

<!-- Core Values Section -->
@php $values = $cms['core_values'] ?? null; @endphp
@if($values && $values->is_visible)
<section style="background: #0F0F0F; padding: 120px 0; color: white;">
    <div class="container">
        <div class="section-header reveal" style="text-align: center; margin-bottom: 80px;">
            <h2 class="section-title" style="color: white;">{!! $values->title !!}</h2>
            <p style="color: #888; font-weight: 600;">{{ $values->subtitle }}</p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">
            @foreach($values->blocks as $block)
            @if($block->is_visible)
            <div class="reveal" style="background: #1A1A1A; padding: 40px; border-radius: 30px; box-shadow: var(--shadow); text-align: center; transition-delay: 100ms; border: 1px solid #333;">
                <div style="color: var(--primary); margin-bottom: 24px; display: inline-block;">
                    <i data-lucide="{{ $block->subtitle }}" style="width: 48px; height: 48px;"></i>
                </div>
                <h3 style="margin-bottom: 16px; color: white;">{{ $block->title }}</h3>
                <p style="color: #888;">{{ $block->content }}</p>
            </div>
            @endif
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
@php 
    $cta = $cms['cta'] ?? null;
    $ctaBlock = $cta ? $cta->blocks->first() : null;
@endphp
@if($cta && $cta->is_visible)
<section class="reveal">
    <div class="container">
        <div style="background: var(--primary); border-radius: 40px; padding: 80px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; color: white; box-shadow: 0 20px 50px rgba(230, 57, 70, 0.3); gap: 30px;">
            <div style="max-width: 600px;">
                <h2 style="color: white; font-size: 36px; margin-bottom: 24px;">{!! $cta->title !!}</h2>
                <p style="color: #eee; font-size: 18px;">{{ $cta->subtitle }}</p>
            </div>
            @if($ctaBlock)
            <div>
                <a href="{{ $ctaBlock->link }}" class="btn btn-dark" style="padding: 18px 48px; font-size: 18px; border-radius: 40px; display: flex; align-items: center; gap: 10px;">
                    {{ $ctaBlock->title }} <i data-lucide="search" style="width: 20px;"></i>
                </a>
            </div>
            @endif
        </div>
    </div>
</section>
@endif
@endsection
