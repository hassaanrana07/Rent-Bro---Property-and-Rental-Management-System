@extends('layouts.app')

@section('title', 'Contact Us - Get in Touch with Rent Pro')

@section('content')
    <!-- Hero -->
    @php $hero = $cms['contact_hero'] ?? null; @endphp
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

    <section class="reveal">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 80px;">
                <div>
                    <h2 class="section-title">Send us a <span class="accent-text">Message</span></h2>
                    <p style="color: var(--gray); margin-bottom: 40px; font-size: 18px;">Our support team typically responds
                        within 2-4 business hours.</p>

                    <form action="{{ route('contact.submit') }}" method="POST" style="display: grid; gap: 24px;">
                        @csrf
                        <div>
                            <label style="display: block; margin-bottom: 10px; font-weight: 700; color: var(--dark);">Full
                                Name</label>
                            <input type="text" name="name" placeholder="e.g. Usama" required
                                style="width: 100%; padding: 16px; border: 2px solid #f0f0f0; border-radius: 12px; outline: none; transition: var(--transition);"
                                onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#f0f0f0'">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 10px; font-weight: 700; color: var(--dark);">Email
                                Address</label>
                            <input type="email" name="email" placeholder="rahul@example.com" required
                                style="width: 100%; padding: 16px; border: 2px solid #f0f0f0; border-radius: 12px; outline: none; transition: var(--transition);"
                                onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#f0f0f0'">
                        </div>
                        <div>
                            <label
                                style="display: block; margin-bottom: 10px; font-weight: 700; color: var(--dark);">Subject</label>
                            <input type="text" name="subject" placeholder="What is this about?"
                                style="width: 100%; padding: 16px; border: 2px solid #f0f0f0; border-radius: 12px; outline: none; transition: var(--transition);"
                                onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='#f0f0f0'">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 10px; font-weight: 700; color: var(--dark);">Your
                                Message</label>
                            <textarea name="message" rows="6" placeholder="Tell us how we can help you..." required
                                style="width: 100%; padding: 16px; border: 2px solid #f0f0f0; border-radius: 12px; outline: none; transition: var(--transition); resize: none;"
                                onfocus="this.style.borderColor='var(--primary)'"
                                onblur="this.style.borderColor='#f0f0f0'"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"
                            style="width: 250px; padding: 18px; display: flex; align-items: center; gap: 10px; justify-content: center;">
                            Send Message <i data-lucide="send" style="width: 20px;"></i>
                        </button>
                    </form>
                </div>

                <div class="reveal" style="transition-delay: 200ms;">
                    <!-- HQ Info -->
                    @php $info = $cms['contact_info'] ?? null; @endphp
                    @if($info && $info->is_visible)
                        <div
                            style="background: #1A1A1A; padding: 50px; border-radius: 30px; box-shadow: var(--shadow); border: 1px solid #333; color: white;">
                            <h3 style="margin-bottom: 30px; font-size: 24px; color: white;">{!! $info->title !!}</h3>

                            @foreach($info->blocks as $block)
                                @if($block->is_visible)
                                    <div style="margin-bottom: 30px; display: flex; gap: 20px; align-items: flex-start;">
                                        <span
                                            style="color: var(--primary); background: rgba(230, 57, 70, 0.1); padding: 12px; border-radius: 15px;">
                                            <i data-lucide="{{ $block->subtitle }}" style="width: 24px; height: 24px;"></i>
                                        </span>
                                        <div>
                                            <h4 style="margin-bottom: 5px; color: white;">{{ $block->title }}</h4>
                                            @if($block->link)
                                                <a href="{{ $block->link }}"
                                                    style="color: #eee; font-weight: 600; text-decoration: none;">{{ $block->content }}</a>
                                            @else
                                                <p style="color: #888; line-height: 1.6;">{{ $block->content }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach

                            <!-- Map Section Loop or Static -->
                            <div
                                style="border-radius: 20px; overflow: hidden; height: 300px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); border: 1px solid #333;">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3888.7512411516086!2d77.62569567586504!3d12.92372271501625!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae148d49495029%3A0xc6386348f95c0245!2sHSR%20Layout%2C%20Bengaluru%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1705322920215!5m2!1sen!2sin"
                                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section style="background: #0F0F0F; padding: 100px 0;">
        <div class="container">
            <div
                style="display: flex; justify-content: space-between; align-items: center; background: #1A1A1A; padding: 50px; border-radius: 30px; box-shadow: var(--shadow); border: 1px solid #333;">
                <div>
                    <h2 style="font-size: 32px; margin-bottom: 10px; color: white;">Are you a property <span
                            class="accent-text">owner?</span></h2>
                    <p style="color: #888; font-size: 18px;">Get specialized support for corporate listings and bulk
                        management.</p>
                </div>
                <a href="#" class="btn btn-primary" style="display: flex; align-items: center; gap: 10px;">
                    Partner with Us <i data-lucide="arrow-right" style="width: 20px;"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
