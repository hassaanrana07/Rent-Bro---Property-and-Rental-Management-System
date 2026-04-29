@extends('layouts.app')

@section('title', 'Privacy Policy - Rent Pro')

@section('content')
    <section class="hero reveal" style="padding: 120px 0 60px;">
        <div class="container">
            <div class="hero-content">
                <h1>Privacy <span class="accent-text">Policy</span></h1>
                <p>Your privacy is our priority. Learn how we handle your data.</p>
            </div>
        </div>
    </section>

    <section class="reveal">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; line-height: 1.8; color: var(--text-main);">
                <div style="margin-bottom: 40px;">
                    <h2 style="margin-bottom: 20px;">1. Information We Collect</h2>
                    <p>We collect information that you provide directly to us when you create an account, list a property,
                        or contact our support team. This may include your name, email address, phone number, and property
                        details.</p>
                </div>

                <div style="margin-bottom: 40px;">
                    <h2 style="margin-bottom: 20px;">2. How We Use Your Information</h2>
                    <p>We use the information we collect to provide, maintain, and improve our services, including to
                        facilitate property rentals, process payments, and communicate with you about your account.</p>
                </div>

                <div style="margin-bottom: 40px;">
                    <h2 style="margin-bottom: 20px;">3. Data Security</h2>
                    <p>We implement a variety of security measures to maintain the safety of your personal information. Your
                        data is protected using industry-standard encryption and security protocols.</p>
                </div>

                <div
                    style="margin-bottom: 40px; padding: 40px; background: #fbfbfb; border-radius: 20px; border: 1px solid #eee;">
                    <h3 style="margin-bottom: 15px;">Questions about privacy?</h3>
                    <p style="color: var(--gray); margin-bottom: 20px;">Contact our privacy officer if you have any concerns
                        about how your data is handled.</p>
                    <a href="mailto:privacy@Rent Pro.com"
                        style="color: var(--primary); font-weight: 700;">privacy@Rent Pro.com</a>
                </div>
            </div>
        </div>
    </section>
@endsection
