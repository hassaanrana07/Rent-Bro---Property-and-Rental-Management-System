@extends('layouts.app')

@section('title', 'Security - Rent Pro Platform Integrity')

@section('content')
    <section class="hero reveal" style="padding: 120px 0 60px;">
        <div class="container">
            <div class="hero-content">
                <h1>Platform <span class="accent-text">Security</span></h1>
                <p>How we protect your data, properties, and payments every day.</p>
            </div>
        </div>
    </section>

    <section class="reveal">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
                <div style="order: 2;">
                    <h2 class="section-title">Bank-Grade <span class="accent-text">Security</span></h2>
                    <p style="color: var(--gray); margin-bottom: 24px; font-size: 18px;">We use industry-standard encryption
                        protocols (SSL/TLS) to secure all data transmissions between your browser and our servers.</p>
                    <div style="display: grid; gap: 20px;">
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <span style="color: var(--primary);"><i data-lucide="lock" style="width: 28px;"></i></span>
                            <div>
                                <h4 style="margin-bottom: 5px;">Data Encryption</h4>
                                <p style="color: var(--gray);">Pessonal and payment data is encrypted at rest using AES-256
                                    standards.</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <span style="color: var(--primary);"><i data-lucide="eye-off" style="width: 28px;"></i></span>
                            <div>
                                <h4 style="margin-bottom: 5px;">Identity Protection</h4>
                                <p style="color: var(--gray);">Secure login with 2-Factor Authentication (2FA) support
                                    coming soon.</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <span style="color: var(--primary);"><i data-lucide="shield-alert"
                                    style="width: 28px;"></i></span>
                            <div>
                                <h4 style="margin-bottom: 5px;">Fraud Prevention</h4>
                                <p style="color: var(--gray);">Real-time monitoring systems to detect and block suspicious
                                    listing activities.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="order: 1;">
                    <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?w=800&auto=format&fit=crop&q=60"
                        alt="Cyber Security"
                        style="border-radius: var(--radius-lg); width: 100%; height: 500px; object-fit: cover;">
                </div>
            </div>
        </div>
    </section>

    <section style="background: #fbfbfb; padding: 100px 0;">
        <div class="container" style="text-align: center;">
            <h2 class="section-title">Found a bug? <span class="accent-text">Report it</span></h2>
            <p style="color: var(--gray); margin-bottom: 40px; max-width: 700px; margin-left: auto; margin-right: auto;">If
                you believe you've found a security vulnerability on our platform, please report it to us immediately
                through our Bug Bounty program.</p>
            <a href="mailto:security@Rent Pro.com" class="btn btn-primary">Report Vulnerability</a>
        </div>
    </section>
@endsection
