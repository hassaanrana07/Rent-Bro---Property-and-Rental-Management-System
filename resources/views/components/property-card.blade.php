@props(['id', 'image', 'title', 'price', 'location', 'beds', 'baths', 'sqft', 'type' => 'Rent'])

<div class="property-card" style="background: white; border-radius: 24px; overflow: hidden; box-shadow: var(--shadow); border: 1px solid #f0f0f0; transition: var(--transition);" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
    <div style="position: relative; overflow: hidden; height: 220px; background: #eee;">
        <img src="{{ $image }}" alt="{{ $title }}" class="property-img"
            style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;"
            onerror="this.src='https://placehold.co/800x600/e0e0e0/666666?text={{ urlencode($title) }}'">
        <div style="position: absolute; top: 15px; left: 15px;">
            <span
                style="font-size: 11px; font-weight: 800; background: {{ $type == 'Buy' ? '#22C55E' : ($type == 'Lease' ? '#F59E0B' : 'var(--primary)') }}; color: white; padding: 6px 14px; border-radius: 50px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">For {{ $type }}</span>
        </div>
    </div>
    <div class="property-info" style="padding: 20px;">
        <h3 class="property-title" style="margin-bottom: 6px; font-size: 19px; font-weight: 700;"><a
                href="{{ route('properties.show', $id) }}" style="text-decoration: none; color: var(--dark);">{{ $title }}</a></h3>
        <p class="property-location"
            style="color: var(--gray); font-size: 13px; margin-bottom: 18px; display: flex; align-items: center; gap: 5px;">
            <i data-lucide="map-pin" style="width: 13px; color: var(--primary);"></i> {{ $location }}
        </p>

        <div
            style="display: flex; justify-content: space-between; padding: 12px 0; border-top: 1px solid #f5f5f5; border-bottom: 1px solid #f5f5f5; color: var(--gray); font-size: 13px; margin-bottom: 18px;">
            <div style="display: flex; align-items: center; gap: 5px;">
                <i data-lucide="bed-double" style="width: 15px; color: #555;"></i> <span>{{ $beds }} Bed</span>
            </div>
            <div style="display: flex; align-items: center; gap: 5px;">
                <i data-lucide="bath" style="width: 15px; color: #555;"></i> <span>{{ $baths }} Bath</span>
            </div>
            <div style="display: flex; align-items: center; gap: 5px;">
                <i data-lucide="maximize" style="width: 15px; color: #555;"></i> <span>{{ $sqft }} sqft</span>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span class="property-price"
                    style="font-size: 20px; font-weight: 800; color: var(--primary);">PKR {{ $price }}</span>
                @if($type == 'Rent')
                <span style="font-size: 12px; color: var(--gray); font-weight: 500;">/mo</span>
                @endif
            </div>
            <a href="{{ route('properties.show', $id) }}"
                style="width: 36px; height: 36px; border-radius: 50%; background: #f0f0f0; display: flex; align-items: center; justify-content: center; color: var(--dark); transition: var(--transition);"
                onmouseover="this.style.background='var(--primary)'; this.style.color='white'"
                onmouseout="this.style.background='#f0f0f0'; this.style.color='var(--dark)'">
                <i data-lucide="arrow-right" style="width: 16px;"></i>
            </a>
        </div>
    </div>
</div>
