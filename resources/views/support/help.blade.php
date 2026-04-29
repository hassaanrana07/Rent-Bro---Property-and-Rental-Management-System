@extends('layouts.app')

@section('title', 'Help Center - Rent Pro Support')

@section('content')
    <section class="hero reveal" style="padding: 120px 0 60px;">
        <div class="container">
            <div class="hero-content">
                <h1>Help <span class="accent-text">Center</span></h1>
                <p>We're here to help you with anything you need. Find answers to your questions.</p>
            </div>
        </div>
    </section>

    <section class="reveal">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div
                    style="background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow); border: 1px solid #f0f0f0; text-align: center;">
                    <div style="color: var(--primary); margin-bottom: 20px;"><i data-lucide="help-circle"
                            style="width: 48px; height: 48px;"></i></div>
                    <h3>General FAQs</h3>
                    <p style="color: var(--gray); margin-bottom: 20px;">Common questions about renting and listing.</p>
                    <a href="{{ route('faqs') }}" class="btn btn-outline" style="width: 100%;">View FAQs</a>
                </div>
                <div
                    style="background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow); border: 1px solid #f0f0f0; text-align: center;">
                    <div style="color: var(--primary); margin-bottom: 20px;"><i data-lucide="shield-check"
                            style="width: 48px; height: 48px;"></i></div>
                    <h3>Trust & Safety</h3>
                    <p style="color: var(--gray); margin-bottom: 20px;">Learn about our verification process.</p>
                    <a href="{{ route('security') }}" class="btn btn-outline" style="width: 100%;">Security Info</a>
                </div>
                <div
                    style="background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow); border: 1px solid #f0f0f0; text-align: center;">
                    <div style="color: var(--primary); margin-bottom: 20px;"><i data-lucide="mail"
                            style="width: 48px; height: 48px;"></i></div>
                    <h3>Contact Support</h3>
                    <p style="color: var(--gray); margin-bottom: 20px;">Can't find what you need? Reach out.</p>
                    <a href="{{ route('contact') }}" class="btn btn-outline" style="width: 100%;">Get in Touch</a>
                </div>
            </div>

            <div style="margin-top: 80px; background: #0F0F0F; padding: 60px; border-radius: 30px; color: white;">
                <h2 style="color: white; margin-bottom: 30px; text-align: center;">Search for dedicated topics</h2>
                <div style="max-width: 600px; margin: 0 auto; position: relative;">
                    <input type="text" placeholder="Search for answers..."
                        style="width: 100%; padding: 20px 25px; border-radius: 50px; background: #1A1A1A; border: 1px solid #333; color: white; outline: none; font-size: 18px;">
                    <button class="btn btn-primary"
                        style="position: absolute; right: 8px; top: 8px; padding: 12px 25px; border-radius: 50px;">Search</button>
                </div>
            </div>
        </div>
    </section>
@endsection
