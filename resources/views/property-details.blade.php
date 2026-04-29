@extends('layouts.app')

@section('title', $property->name . ' - Property Details')

@section('content')
    <div style="padding-top: 100px; background: #fbfbfb; min-height: 100vh;">
        <!-- Breadcrumbs -->
        <div class="container" style="margin-bottom: 20px;">
            <p style="color: var(--gray); font-size: 14px;">
                <a href="{{ route('home') }}" style="color: inherit;">Home</a> / 
                <a href="{{ route('properties') }}" style="color: inherit;">Properties</a> / 
                <span style="color: var(--primary); font-weight: 600;">{{ $property->name }}</span>
            </p>
        </div>

        <!-- Gallery -->
        <div class="container" style="margin-bottom: 40px;">
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px; height: 550px; border-radius: 24px; overflow: hidden; box-shadow: var(--shadow);">
                <div style="position: relative; overflow: hidden;">
                    <img src="{{ $property->image }}" alt="{{ $property->name }}"
                        style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;"
                        onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"
                        onerror="this.src='https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&q=80&w=1200'">
                    <div style="position: absolute; top: 20px; left: 20px;">
                        <span style="background: var(--primary); color: white; padding: 8px 20px; border-radius: 50px; font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">For {{ $property->type }}</span>
                    </div>
                </div>
                <div style="display: grid; grid-template-rows: 1fr 1fr; gap: 15px;">
                    <div style="overflow: hidden;">
                        <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&q=80&w=800"
                            alt="Interior" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;"
                            onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    </div>
                    <div style="overflow: hidden; position: relative;">
                        <img src="https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&q=80&w=800"
                            alt="Kitchen" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;"
                            onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                        <div style="position: absolute; bottom: 20px; right: 20px;">
                            <button class="btn btn-primary" style="padding: 10px 20px; border-radius: 50px; font-size: 13px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                                <i data-lucide="image" style="width: 16px; margin-right: 8px;"></i> View All 20 Photos
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 50px;">
                <!-- Left Column: Details -->
                <div>
                    <div style="margin-bottom: 40px;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                            <div>
                                <span style="color: var(--primary); font-weight: 700; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; display: block;">{{ $property->category }}</span>
                                <h1 style="font-size: 42px; font-weight: 800; margin-bottom: 15px; color: var(--dark); line-height: 1.1;">
                                    {{ $property->name }}</h1>
                                <p style="color: var(--gray); font-size: 18px; display: flex; align-items: center; gap: 8px;">
                                    <i data-lucide="map-pin" style="width: 20px; color: var(--primary);"></i>
                                    {{ $property->address }}, {{ $property->city }}, {{ $property->state }}
                                </p>
                            </div>
                            <div style="text-align: right; background: white; padding: 20px; border-radius: 20px; box-shadow: var(--shadow); border: 1px solid #eee;">
                                <p style="font-size: 13px; color: var(--gray); font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Starting from</p>
                                <h2 style="font-size: 32px; font-weight: 800; color: var(--primary); margin-bottom: 0;">
                                    PKR {{ number_format($property->units->min('rent_amount') ?? 0) }}</h2>
                                @if($property->type == 'Rent')
                                <span style="font-size: 16px; color: var(--gray); font-weight: 500;">per month</span>
                                @endif
                            </div>
                        </div>

                        <!-- Key Features -->
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; padding: 30px; background: white; border-radius: 24px; box-shadow: var(--shadow); border: 1px solid #f0f0f0; margin-bottom: 50px;">
                            <div style="text-align: center; border-right: 1px solid #eee;">
                                <div style="width: 50px; height: 50px; border-radius: 15px; background: #f0f7ff; display: flex; align-items: center; justify-content: center; color: var(--primary); margin: 0 auto 12px;">
                                    <i data-lucide="bed-double"></i>
                                </div>
                                <p style="font-size: 12px; color: var(--gray); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">Bedrooms</p>
                                <p style="font-weight: 800; font-size: 18px;">{{ $property->units->min('bedrooms') }}-{{ $property->units->max('bedrooms') }}</p>
                            </div>
                            <div style="text-align: center; border-right: 1px solid #eee;">
                                <div style="width: 50px; height: 50px; border-radius: 15px; background: #fff0f0; display: flex; align-items: center; justify-content: center; color: #ff5a5a; margin: 0 auto 12px;">
                                    <i data-lucide="layers"></i>
                                </div>
                                <p style="font-size: 12px; color: var(--gray); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">Floors</p>
                                <p style="font-weight: 800; font-size: 18px;">{{ $property->floors }}</p>
                            </div>
                            <div style="text-align: center; border-right: 1px solid #eee;">
                                <div style="width: 50px; height: 50px; border-radius: 15px; background: #f0fff4; display: flex; align-items: center; justify-content: center; color: #2ecc71; margin: 0 auto 12px;">
                                    <i data-lucide="maximize"></i>
                                </div>
                                <p style="font-size: 12px; color: var(--gray); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">Area (Sq Ft)</p>
                                <p style="font-weight: 800; font-size: 18px;">{{ number_format($property->units->min('sqft')) }} - {{ number_format($property->units->max('sqft')) }}</p>
                            </div>
                            <div style="text-align: center;">
                                <div style="width: 50px; height: 50px; border-radius: 15px; background: #fff8f0; display: flex; align-items: center; justify-content: center; color: #f39c12; margin: 0 auto 12px;">
                                    <i data-lucide="home"></i>
                                </div>
                                <p style="font-size: 12px; color: var(--gray); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">Area (Marla)</p>
                                <p style="font-weight: 800; font-size: 18px;">{{ number_format($property->units->min('marla'), 1) }} - {{ number_format($property->units->max('marla'), 1) }}</p>
                            </div>
                        </div>

                        <h3 style="font-size: 26px; font-weight: 800; margin-bottom: 25px; border-left: 5px solid var(--primary); padding-left: 15px;">Property Description</h3>
                        <div style="color: #555; line-height: 1.8; font-size: 17px; margin-bottom: 50px; background: white; padding: 30px; border-radius: 20px; border: 1px solid #eee;">
                            {{ $property->description }}
                        </div>

                        <h3 style="font-size: 26px; font-weight: 800; margin-bottom: 25px; border-left: 5px solid var(--primary); padding-left: 15px;">Available Units</h3>
                        <div style="display: grid; gap: 20px; margin-bottom: 60px;">
                            @foreach($property->units as $unit)
                                <div class="reveal"
                                    style="background: white; border: 1px solid #eee; border-radius: 20px; padding: 25px; display: flex; justify-content: space-between; align-items: center; transition: var(--transition);"
                                    onmouseover="this.style.borderColor='var(--primary)'; this.style.boxShadow='var(--shadow)'" 
                                    onmouseout="this.style.borderColor='#eee'; this.style.boxShadow='none'">
                                    <div>
                                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                            <h4 style="font-weight: 800; font-size: 18px; margin: 0;">Unit {{ $unit->unit_number }}</h4>
                                            <span style="font-size: 11px; font-weight: 700; background: #f0f0f0; padding: 4px 10px; border-radius: 50px; text-transform: uppercase;">{{ $unit->type }}</span>
                                        </div>
                                        <div style="color: var(--gray); font-size: 14px; display: flex; gap: 15px;">
                                            <span style="display: flex; align-items: center; gap: 5px;"><i data-lucide="bed-double" style="width: 14px;"></i> {{ $unit->bedrooms }} Bed</span>
                                            <span style="display: flex; align-items: center; gap: 5px;"><i data-lucide="bath" style="width: 14px;"></i> {{ $unit->bathrooms }} Bath</span>
                                            <span style="display: flex; align-items: center; gap: 5px;"><i data-lucide="maximize" style="width: 14px;"></i> {{ $unit->sqft }} sqft ({{ number_format($unit->marla, 1) }} Marla)</span>
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <p style="font-size: 22px; font-weight: 800; color: var(--primary); margin-bottom: 5px;">
                                            PKR {{ number_format($unit->rent_amount) }}</p>
                                        <span
                                            style="font-size: 11px; font-weight: 800; padding: 5px 12px; border-radius: 50px; 
                                              background: {{ $unit->status == 'vacant' ? '#EBFBEE' : ($unit->status == 'occupied' ? '#FFF5F5' : '#FFF9DB') }}; 
                                              color: {{ $unit->status == 'vacant' ? '#2F9E44' : ($unit->status == 'occupied' ? '#E03131' : '#F08C00') }}; text-transform: uppercase; letter-spacing: 0.5px;">
                                            {{ $unit->status }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Image Gallery (15-20 images) -->
                        <h3 style="font-size: 26px; font-weight: 800; margin-bottom: 25px; border-left: 5px solid var(--primary); padding-left: 15px;">Property Gallery</h3>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; margin-bottom: 60px;">
                            @for($i = 1; $i <= 12; $i++)
                            <div style="height: 150px; border-radius: 15px; overflow: hidden; cursor: pointer; transition: var(--transition);" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                <img src="https://images.unsplash.com/photo-{{ 1512917774080 + $i }}-9991f1c4c750?auto=format&fit=crop&q=80&w=400" alt="Gallery {{ $i }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            @endfor
                            <div style="height: 150px; border-radius: 15px; background: #eee; display: flex; align-items: center; justify-content: center; color: var(--gray); font-weight: 700;">
                                +8 More
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Contact/Booking -->
                <div>
                    <div
                        style="background: white; border-radius: 30px; padding: 35px; box-shadow: 0 20px 50px rgba(0,0,0,0.08); border: 1px solid #f0f0f0; position: sticky; top: 120px;">
                        
                        @if($property->type == 'Buy')
                        <div style="margin-bottom: 30px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
                            <h3 style="font-size: 24px; font-weight: 800; margin-bottom: 20px; color: var(--dark);">Own This Property</h3>
                            <form action="{{ route('properties.purchase', $property->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 18px; font-weight: 800; border-radius: 15px; font-size: 16px; background: #2ecc71; border-color: #2ecc71; box-shadow: 0 10px 20px rgba(46, 204, 113, 0.2);">
                                    <i data-lucide="shopping-cart" style="width: 18px; margin-right: 8px; vertical-align: middle;"></i> Buy Now (PKR {{ number_format($property->units->min('rent_amount') ?? 0) }})
                                </button>
                            </form>
                        </div>
                        @endif

                        <h3 style="font-size: 24px; font-weight: 800; margin-bottom: 25px; color: var(--dark);">Interested in this property?</h3>

                        @if(session('success'))
                            <div style="background: #EBFBEE; color: #2F9E44; padding: 18px; border-radius: 15px; margin-bottom: 25px; font-size: 14px; border: 1px solid #D3F9D8; display: flex; align-items: center; gap: 10px;">
                                <i data-lucide="check-circle" style="width: 20px;"></i> {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('properties.inquiry', $property->id) }}" method="POST">
                            @csrf
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; font-size: 13px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; color: var(--gray); letter-spacing: 0.5px;">Full Name</label>
                                <input type="text" name="name" placeholder="Enter your name" required value="{{ old('name', auth()->user() ? auth()->user()->name : '') }}"
                                    style="width: 100%; padding: 14px 18px; border-radius: 15px; border: 1px solid #eee; outline: none; background: #f9f9f9; font-weight: 500; transition: var(--transition);"
                                    onfocus="this.style.borderColor='var(--primary)'; this.style.background='white'">
                            </div>
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; font-size: 13px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; color: var(--gray); letter-spacing: 0.5px;">Email Address</label>
                                <input type="email" name="email" placeholder="Enter your email" required value="{{ old('email', auth()->user() ? auth()->user()->email : '') }}"
                                    style="width: 100%; padding: 14px 18px; border-radius: 15px; border: 1px solid #eee; outline: none; background: #f9f9f9; font-weight: 500; transition: var(--transition);"
                                    onfocus="this.style.borderColor='var(--primary)'; this.style.background='white'">
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; font-size: 13px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; color: var(--gray); letter-spacing: 0.5px;">Message</label>
                                <textarea name="message" rows="4" placeholder="How can we help you?" required
                                    style="width: 100%; padding: 14px 18px; border-radius: 15px; border: 1px solid #eee; outline: none; background: #f9f9f9; font-weight: 500; transition: var(--transition); resize: none;"
                                    onfocus="this.style.borderColor='var(--primary)'; this.style.background='white'">I am interested in this property ({{ $property->name }}). Please contact me with more details.</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary"
                                style="width: 100%; padding: 18px; font-weight: 800; border-radius: 15px; font-size: 16px; box-shadow: 0 10px 20px rgba(var(--primary-rgb), 0.2);">
                                <i data-lucide="send" style="width: 18px; margin-right: 8px; vertical-align: middle;"></i> Send Inquiry
                            </button>
                        </form>

                        <div style="margin-top: 35px; padding-top: 35px; border-top: 1px solid #eee;">
                            <p style="font-size: 12px; color: var(--gray); margin-bottom: 15px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Listing Manager</p>
                            <div style="display: flex; align-items: center; gap: 15px; background: #f9f9f9; padding: 15px; border-radius: 20px; border: 1px solid #eee;">
                                <div
                                    style="width: 55px; height: 55px; border-radius: 18px; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 22px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                                    {{ substr(optional($property->manager)->name ?? 'A', 0, 1) }}
                                </div>
                                <div>
                                    <p style="font-weight: 800; color: var(--dark); font-size: 16px; margin-bottom: 2px;">
                                        {{ optional($property->manager)->name ?? 'Property Manager' }}</p>
                                    <p style="font-size: 13px; color: var(--gray); font-weight: 500;">Authorized Agent</p>
                                </div>
                                <div style="margin-left: auto;">
                                    <a href="tel:+923001234567" style="width: 40px; height: 40px; border-radius: 12px; background: white; border: 1px solid #eee; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                                        <i data-lucide="phone" style="width: 18px;"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
