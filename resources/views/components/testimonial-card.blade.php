@props(['name', 'role', 'content', 'image' => null])

<div class="testimonial-card"
    style="padding: 40px; border-radius: 30px; background: #1A1A1A; border: 1px solid rgba(255,255,255,0.05); height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
    <div>
        <div class="rating" style="margin-bottom: 20px; display: flex; gap: 4px; color: #FFB800;">
            <i data-lucide="star" style="width: 18px; fill: currentColor;"></i>
            <i data-lucide="star" style="width: 18px; fill: currentColor;"></i>
            <i data-lucide="star" style="width: 18px; fill: currentColor;"></i>
            <i data-lucide="star" style="width: 18px; fill: currentColor;"></i>
            <i data-lucide="star" style="width: 18px; fill: currentColor;"></i>
        </div>
        <p style="margin-bottom: 30px; font-style: italic; line-height: 1.8; color: #ccc; font-size: 16px;">
            "{{ $content }}"</p>
    </div>
    <div style="display: flex; align-items: center; gap: 15px;">
        @if($image)
            <img src="{{ $image }}" alt="{{ $name }}"
                style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary);">
        @else
            <div
                style="width: 50px; height: 50px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 800;">
                {{ substr($name, 0, 1) }}
            </div>
        @endif
        <div>
            <h4 style="margin-bottom: 2px; color: white; font-size: 17px;">{{ $name }}</h4>
            <p style="font-size: 13px; color: #888;">{{ $role }}</p>
        </div>
    </div>
</div>
