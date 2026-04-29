@extends('layouts.app')

@section('title', 'Frequently Asked Questions - Rent Pro')

@section('content')
    <section class="hero reveal" style="padding: 120px 0 60px;">
        <div class="container">
            <div class="hero-content">
                <h1>General <span class="accent-text">FAQs</span></h1>
                <p>Everything you need to know about Rent Pro's property rental platform.</p>
            </div>
        </div>
    </section>

    <section class="reveal">
        <div class="container">
            <div style="max-width: 900px; margin: 0 auto;">
                <div style="display: grid; gap: 24px;">
                    <div
                        style="background: white; border-radius: 20px; border: 1px solid #eee; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.02);">
                        <div style="padding: 30px; background: #fbfbfb; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
                            onclick="this.nextElementSibling.classList.toggle('active')">
                            <h4 style="margin-bottom: 0;">How does the property verification work?</h4>
                            <i data-lucide="chevron-down" style="color: var(--primary);"></i>
                        </div>
                        <div style="padding: 0 30px; max-height: 0; overflow: hidden; transition: all 0.4s ease-in-out;"
                            class="faq-content">
                            <p style="padding: 30px 0; color: var(--gray); margin-bottom: 0;">Our dedicated team physically
                                visits every property to verify its existence, condition, and ownership documents. This
                                ensures you only see genuine, high-quality listings.</p>
                        </div>
                    </div>

                    <div
                        style="background: white; border-radius: 20px; border: 1px solid #eee; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.02);">
                        <div style="padding: 30px; background: #fbfbfb; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
                            onclick="this.nextElementSibling.classList.toggle('active')">
                            <h4 style="margin-bottom: 0;">Is there a brokerage fee?</h4>
                            <i data-lucide="chevron-down" style="color: var(--primary);"></i>
                        </div>
                        <div style="padding: 0 30px; max-height: 0; overflow: hidden; transition: all 0.4s ease-in-out;"
                            class="faq-content">
                            <p style="padding: 30px 0; color: var(--gray); margin-bottom: 0;">No, Rent Pro charges zero
                                brokerage. We connect tenants directly with verified owners, saving you thousands on
                                commission fees.</p>
                        </div>
                    </div>

                    <div
                        style="background: white; border-radius: 20px; border: 1px solid #eee; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.02);">
                        <div style="padding: 30px; background: #fbfbfb; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
                            onclick="this.nextElementSibling.classList.toggle('active')">
                            <h4 style="margin-bottom: 0;">How are payments secured?</h4>
                            <i data-lucide="chevron-down" style="color: var(--primary);"></i>
                        </div>
                        <div style="padding: 0 30px; max-height: 0; overflow: hidden; transition: all 0.4s ease-in-out;"
                            class="faq-content">
                            <p style="padding: 30px 0; color: var(--gray); margin-bottom: 0;">All payments are processed
                                through our secure, RBI-compliant payment gateway partners. We support UPI, credit/debit
                                cards, and net banking with end-to-end encryption.</p>
                        </div>
                    </div>

                    <div
                        style="background: white; border-radius: 20px; border: 1px solid #eee; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.02);">
                        <div style="padding: 30px; background: #fbfbfb; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
                            onclick="this.nextElementSibling.classList.toggle('active')">
                            <h4 style="margin-bottom: 0;">Can I manage my own maintenance?</h4>
                            <i data-lucide="chevron-down" style="color: var(--primary);"></i>
                        </div>
                        <div style="padding: 0 30px; max-height: 0; overflow: hidden; transition: all 0.4s ease-in-out;"
                            class="faq-content">
                            <p style="padding: 30px 0; color: var(--gray); margin-bottom: 0;">Yes, but our professional
                                maintenance team is always available to handle repairs at pre-negotiated, affordable rates.
                                You can raise a ticket via the dashboard.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .faq-content.active {
            max-height: 300px !important;
        }
    </style>
@endsection
