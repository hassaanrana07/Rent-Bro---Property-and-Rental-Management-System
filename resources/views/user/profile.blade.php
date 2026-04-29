@extends('layouts.app')

@section('title', 'My Dashboard - PRMS')

@section('content')
<div style="background: #fbfbfb; min-height: 100vh; padding: 120px 0 80px;">
    <div class="container">
        
        @if(session('success'))
            <div style="background: #EBFBEE; color: #2F9E44; padding: 18px; border-radius: 15px; margin-bottom: 30px; font-size: 14px; border: 1px solid #D3F9D8; display: flex; align-items: center; gap: 10px;">
                <i data-lucide="check-circle" style="width: 20px;"></i> {{ session('success') }}
            </div>
        @endif

        <div style="display: grid; grid-template-columns: 300px 1fr; gap: 40px;">
            <!-- Sidebar -->
            <div>
                <div style="background: white; border-radius: 24px; padding: 30px; box-shadow: var(--shadow); border: 1px solid #f0f0f0; margin-bottom: 30px;">
                    <div style="text-align: center; margin-bottom: 25px;">
                        <div style="width: 100px; height: 100px; border-radius: 30px; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: 800; box-shadow: 0 10px 20px rgba(var(--primary-rgb), 0.2);">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <h2 style="font-size: 22px; font-weight: 800; color: var(--dark); margin-bottom: 5px;">{{ $user->name }}</h2>
                        <p style="color: var(--gray); font-size: 14px; margin-bottom: 15px;">{{ $user->email }}</p>
                        <span style="background: #e3f2fd; color: var(--primary); padding: 5px 15px; border-radius: 50px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">{{ $user->role->name ?? 'Member' }}</span>
                    </div>

                    <div style="display: grid; gap: 10px;">
                        <a href="#my-properties" style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; border-radius: 12px; text-decoration: none; color: var(--dark); font-weight: 600; background: #f9f9f9; transition: var(--transition);" onmouseover="this.style.background='var(--primary)'; this.style.color='white'" onmouseout="this.style.background='#f9f9f9'; this.style.color='var(--dark)'">
                            <i data-lucide="home" style="width: 18px;"></i> My Properties
                        </a>
                        <a href="#interested" style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; border-radius: 12px; text-decoration: none; color: var(--dark); font-weight: 600; background: #f9f9f9; transition: var(--transition);" onmouseover="this.style.background='var(--primary)'; this.style.color='white'" onmouseout="this.style.background='#f9f9f9'; this.style.color='var(--dark)'">
                            <i data-lucide="heart" style="width: 18px;"></i> Interested
                        </a>
                        <a href="#purchased" style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; border-radius: 12px; text-decoration: none; color: var(--dark); font-weight: 600; background: #f9f9f9; transition: var(--transition);" onmouseover="this.style.background='var(--primary)'; this.style.color='white'" onmouseout="this.style.background='#f9f9f9'; this.style.color='var(--dark)'">
                            <i data-lucide="shopping-bag" style="width: 18px;"></i> Purchased
                        </a>
                        <a href="{{ route('profile.edit') }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; border-radius: 12px; text-decoration: none; color: var(--dark); font-weight: 600; background: #f9f9f9; transition: var(--transition);" onmouseover="this.style.background='var(--primary)'; this.style.color='white'" onmouseout="this.style.background='#f9f9f9'; this.style.color='var(--dark)'">
                            <i data-lucide="user-cog" style="width: 18px;"></i> Edit Profile
                        </a>
                        <form action="{{ route('logout') }}" method="POST" style="margin-top: 10px;">
                            @csrf
                            <button type="submit" style="width: 100%; display: flex; align-items: center; gap: 12px; padding: 12px 20px; border-radius: 12px; border: none; background: #FFF5F5; color: #E03131; font-weight: 700; cursor: pointer; transition: var(--transition);" onmouseover="this.style.background='#E03131'; this.style.color='white'" onmouseout="this.style.background='#FFF5F5'; this.style.color='#E03131'">
                                <i data-lucide="log-out" style="width: 18px;"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div>
                <!-- My Properties (Rented/Leased) -->
                <div id="my-properties" style="margin-bottom: 50px;">
                    <h3 style="font-size: 24px; font-weight: 800; margin-bottom: 25px; display: flex; align-items: center; gap: 12px;">
                        <i data-lucide="home" style="color: var(--primary);"></i> My Properties (Rented/Leased)
                    </h3>
                    @if($myProperties->count() > 0)
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 25px;">
                            @foreach($myProperties as $property)
                                <div style="background: white; border-radius: 20px; padding: 20px; box-shadow: var(--shadow); border: 1px solid #f0f0f0; display: flex; gap: 20px; align-items: center;">
                                    <div style="width: 100px; height: 100px; border-radius: 15px; overflow: hidden; flex-shrink: 0;">
                                        <img src="{{ $property->image }}" alt="{{ $property->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div style="flex: 1;">
                                        <h4 style="font-weight: 800; margin-bottom: 5px;">{{ $property->name }}</h4>
                                        <p style="font-size: 13px; color: var(--gray); margin-bottom: 10px;">{{ $property->city }}, {{ $property->state }}</p>
                                        <a href="{{ route('properties.show', $property->id) }}" style="color: var(--primary); font-weight: 700; font-size: 13px; text-decoration: none;">View Details →</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="background: white; border-radius: 20px; padding: 40px; text-align: center; border: 2px dashed #eee;">
                            <p style="color: var(--gray); font-weight: 500;">You haven't rented any properties yet.</p>
                            <a href="{{ route('properties') }}" style="color: var(--primary); font-weight: 700; text-decoration: none; margin-top: 10px; display: inline-block;">Browse Properties</a>
                        </div>
                    @endif
                </div>

                <!-- Interested Properties -->
                <div id="interested" style="margin-bottom: 50px;">
                    <h3 style="font-size: 24px; font-weight: 800; margin-bottom: 25px; display: flex; align-items: center; gap: 12px;">
                        <i data-lucide="heart" style="color: #ff5a5a;"></i> Interested Properties (Inquiries)
                    </h3>
                    @if($interestedProperties->count() > 0)
                        <div style="display: grid; gap: 20px;">
                            @foreach($interestedProperties as $inquiry)
                                @if($inquiry->property)
                                <div style="background: white; border-radius: 20px; padding: 25px; box-shadow: var(--shadow); border: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center;">
                                    <div style="display: flex; gap: 20px; align-items: center;">
                                        <div style="width: 80px; height: 80px; border-radius: 12px; overflow: hidden; flex-shrink: 0;">
                                            <img src="{{ $inquiry->property->image }}" alt="{{ $inquiry->property->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div>
                                            <h4 style="font-weight: 800; margin-bottom: 5px;">{{ $inquiry->property->name }}</h4>
                                            <p style="font-size: 13px; color: var(--gray);">Inquiry sent on {{ $inquiry->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <span style="background: #FFF9DB; color: #F08C00; padding: 5px 12px; border-radius: 50px; font-size: 11px; font-weight: 800; text-transform: uppercase;">{{ $inquiry->status }}</span>
                                        <div style="margin-top: 10px;">
                                            <a href="{{ route('properties.show', $inquiry->property->id) }}" style="color: var(--primary); font-weight: 700; font-size: 13px; text-decoration: none;">View Property →</a>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div style="background: white; border-radius: 20px; padding: 40px; text-align: center; border: 2px dashed #eee;">
                            <p style="color: var(--gray); font-weight: 500;">You haven't sent any inquiries yet.</p>
                        </div>
                    @endif
                </div>

                <!-- Purchased Properties -->
                <div id="purchased" style="margin-bottom: 50px;">
                    <h3 style="font-size: 24px; font-weight: 800; margin-bottom: 25px; display: flex; align-items: center; gap: 12px;">
                        <i data-lucide="shopping-bag" style="color: #2ecc71;"></i> Purchased Properties
                    </h3>
                    @if($purchasedProperties->count() > 0)
                        <div style="display: grid; gap: 20px;">
                            @foreach($purchasedProperties as $purchase)
                                <div style="background: white; border-radius: 20px; padding: 25px; box-shadow: var(--shadow); border: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center;">
                                    <div style="display: flex; gap: 20px; align-items: center;">
                                        <div style="width: 80px; height: 80px; border-radius: 12px; overflow: hidden; flex-shrink: 0;">
                                            <img src="{{ $purchase->property->image }}" alt="{{ $purchase->property->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div>
                                            <h4 style="font-weight: 800; margin-bottom: 5px;">{{ $purchase->property->name }}</h4>
                                            <p style="font-size: 13px; color: var(--gray);">Purchased for PKR {{ number_format($purchase->amount) }}</p>
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <span style="background: #EBFBEE; color: #2F9E44; padding: 5px 12px; border-radius: 50px; font-size: 11px; font-weight: 800; text-transform: uppercase;">{{ $purchase->payment_status }}</span>
                                        <div style="margin-top: 10px;">
                                            <a href="{{ route('profile.summary', ['id' => $purchase->id]) }}" target="_blank" style="background: var(--primary); color: white; padding: 8px 15px; border-radius: 10px; font-weight: 700; font-size: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                                                <i data-lucide="download" style="width: 14px;"></i> Download Summary
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="background: white; border-radius: 20px; padding: 40px; text-align: center; border: 2px dashed #eee;">
                            <p style="color: var(--gray); font-weight: 500;">You haven't purchased any properties yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
