@extends('layouts.app')

@section('title', 'Property Purchase Summary - PRMS')

@section('content')
<div style="background: #fbfbfb; min-height: 100vh; padding: 120px 0 80px;">
    <div class="container" style="max-width: 800px;">
        <div id="summary-content" style="background: white; border-radius: 24px; padding: 60px; box-shadow: var(--shadow); border: 1px solid #f0f0f0;">
            <!-- Header -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px; padding-bottom: 30px; border-bottom: 2px solid #f9f9f9;">
                <div>
                    <h1 style="font-size: 32px; font-weight: 800; color: var(--dark); margin-bottom: 5px;">Purchase Summary</h1>
                    <p style="color: var(--gray); font-size: 14px;">Transaction ID: #{{ strtoupper(uniqid('TRX')) }}</p>
                </div>
                <div style="text-align: right;">
                    <img src="/images/logo.png" alt="PRMS" width="120" onerror="this.src='https://placehold.co/120x40/FFB800/white?text=PRMS'">
                    <p style="font-size: 12px; color: var(--gray); margin-top: 10px;">{{ date('F d, Y') }}</p>
                </div>
            </div>

            <!-- Customer Details -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 50px;">
                <div>
                    <h4 style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--gray); margin-bottom: 15px; font-weight: 700;">Customer Information</h4>
                    <p style="font-weight: 800; font-size: 18px; margin-bottom: 5px;">{{ $user->name }}</p>
                    <p style="color: #555; font-size: 15px;">{{ $user->email }}</p>
                    <p style="color: #555; font-size: 15px;">{{ $user->phone }}</p>
                </div>
                <div style="text-align: right;">
                    <h4 style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--gray); margin-bottom: 15px; font-weight: 700;">Payment Details</h4>
                    <p style="font-weight: 800; font-size: 18px; color: #2ecc71; margin-bottom: 5px;">Paid via Secure Checkout</p>
                    <p style="color: #555; font-size: 15px;">Status: Completed</p>
                </div>
            </div>

            <!-- Property Details -->
            <div style="margin-bottom: 50px;">
                <h4 style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--gray); margin-bottom: 15px; font-weight: 700;">Property Details</h4>
                @forelse($properties as $property)
                <div style="background: #f9f9f9; padding: 25px; border-radius: 20px; border: 1px solid #eee; display: flex; gap: 20px; align-items: center; margin-bottom: 15px;">
                    <div style="width: 80px; height: 80px; border-radius: 12px; overflow: hidden; flex-shrink: 0;">
                        <img src="{{ $property->image }}" alt="{{ $property->name }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://placehold.co/200x200/e0e0e0/666666?text=Property'">
                    </div>
                    <div style="flex: 1;">
                        <h4 style="font-weight: 800; font-size: 18px; margin-bottom: 5px;">{{ $property->name }}</h4>
                        <p style="color: #666; font-size: 14px;">{{ $property->address }}, {{ $property->city }}</p>
                    </div>
                    <div style="text-align: right;">
                        <p style="font-weight: 800; font-size: 20px; color: var(--primary);">PKR {{ number_format($property->units->min('rent_amount') ?? 0) }}</p>
                    </div>
                </div>
                @empty
                <p style="color: var(--gray); text-align: center; padding: 20px;">No properties found.</p>
                @endforelse
            </div>

            <!-- Total -->
            <div style="background: var(--dark); color: white; padding: 30px; border-radius: 20px; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 20px; font-weight: 700; margin: 0;">Total Amount</h3>
                <h2 style="font-size: 32px; font-weight: 800; margin: 0;">PKR {{ number_format($properties->sum(fn($p) => $p->units->min('rent_amount') ?? 0)) }}</h2>
            </div>

            <div style="margin-top: 50px; text-align: center; color: var(--gray); font-size: 13px;">
                <p>This is a computer-generated summary. No signature required.</p>
                <p style="margin-top: 10px;">&copy; {{ date('Y') }} PRMS - All Rights Reserved.</p>
            </div>
        </div>

        <div style="margin-top: 30px; text-align: center;">
            <button onclick="window.print()" class="btn btn-primary" style="padding: 15px 40px; border-radius: 50px; font-weight: 700; font-size: 16px; box-shadow: 0 10px 20px rgba(var(--primary-rgb), 0.2);">
                <i data-lucide="printer" style="width: 18px; margin-right: 8px; vertical-align: middle;"></i> Print Summary / Save as PDF
            </button>
        </div>
    </div>
</div>

<style>
@media print {
    .btn, header, footer { display: none !important; }
    body { background: white !important; padding: 0 !important; }
    #summary-content { box-shadow: none !important; border: none !important; padding: 0 !important; }
    .container { max-width: 100% !important; margin: 0 !important; }
}
</style>
@endsection
