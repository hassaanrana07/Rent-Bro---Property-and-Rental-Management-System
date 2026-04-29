@extends('layouts.app')

@section('title', 'Our Services - End-to-End Property Management')

@section('content')
    <!-- Hero -->
    @php $hero = $cms['services_hero'] ?? null; @endphp
    @if($hero && $hero->is_visible)
        <section class="hero reveal" style="padding: 120px 0 60px;">
            <div class="container">
                <div class="hero-content">
                    <h1>{!! $hero->title !!}</h1>
                    <p>{{ $hero->subtitle }}</p>
                </div>
            </div>
        </section>
    @endif

    <!-- Services Grid -->
    @php $list = $cms['services_list'] ?? null; @endphp
    @if($list && $list->is_visible)
        <section class="reveal" style="padding-bottom: 60px;">
            <div class="container">
                <div style="text-align: center; max-width: 800px; margin: 0 auto 80px;">
                    <h2 class="section-title">{!! $list->title !!}</h2>
                    <p style="color: var(--gray); font-size: 18px;">{{ $list->subtitle }}</p>
                </div>

                <!-- Services in Horizontal Grid -->
                <div class="service-grid">
                    @foreach($list->blocks as $block)
                        @if($block->is_visible)
                            <div class="reveal"
                                style="background: white; padding: 60px 40px; border-radius: 30px; box-shadow: var(--shadow); text-align: center; border: 1px solid #f0f0f0; transition-delay: 100ms;">
                                <div style="color: var(--primary); margin-bottom: 30px; display: inline-block;">
                                    <i data-lucide="{{ $block->subtitle }}" style="width: 56px; height: 56px;"></i>
                                </div>
                                <h3 style="margin-bottom: 15px;">{{ $block->title }}</h3>
                                <p style="color: var(--gray); line-height: 1.7;">{{ $block->content }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Why Choose Section (Static) -->
    <section style="background: #0F0F0F; padding: 120px 0; color: white;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;">
                <div class="reveal" style="order: 2;">
                    <h2 style="color: white; font-size: 42px; margin-bottom: 30px;">Why choose <span
                            class="accent-text">Rentex Services?</span></h2>
                    <ul style="display: grid; gap: 24px;">
                        <li style="display: flex; align-items: center; gap: 15px;">
                            <span style="color: var(--primary); font-size: 24px;"><i data-lucide="check"
                                    style="width: 24px;"></i></span>
                            <div style="font-size: 18px; color: #eee;">Zero Brokerage Fee on all verified listings</div>
                        </li>
                        <li style="display: flex; align-items: center; gap: 15px;">
                            <span style="color: var(--primary); font-size: 24px;"><i data-lucide="check"
                                    style="width: 24px;"></i></span>
                            <div style="font-size: 18px; color: #eee;">Lowest Management Fee in the industry</div>
                        </li>
                        <li style="display: flex; align-items: center; gap: 15px;">
                            <span style="color: var(--primary); font-size: 24px;"><i data-lucide="check"
                                    style="width: 24px;"></i></span>
                            <div style="font-size: 18px; color: #eee;">Guaranteed Rent Punctuality for owners</div>
                        </li>
                        <li style="display: flex; align-items: center; gap: 15px;">
                            <span style="color: var(--primary); font-size: 24px;"><i data-lucide="check"
                                    style="width: 24px;"></i></span>
                            <div style="font-size: 18px; color: #eee;">Dedicated Account Manager for every property</div>
                        </li>
                    </ul>
                </div>
                <div class="reveal" style="transition-delay: 200ms; order: 1;">
                    <img src="https://images.unsplash.com/photo-1616593918824-4fef16054381?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0"
                        alt="Team Support"
                        style="border-radius: var(--radius-lg); width: 100%; height: 500px; object-fit: cover; filter: brightness(0.8) contrast(1.1);">
                </div>
            </div>
        </div>
    </section>
@endsection
