@props(['image', 'name', 'count'])

<a href="{{ route('properties', ['category' => $name]) }}" class="category-card" style="text-align: center; cursor: pointer; display: block; text-decoration: none; color: inherit; group">
    <div class="category-img-wrap"
        style="height: 300px; border-radius: 30px; overflow: hidden; margin-bottom: 20px; box-shadow: var(--shadow); border: 1px solid rgba(0,0,0,0.05); background: #eee;">
        <img src="{{ $image }}" alt="{{ $name }}"
            style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;"
            onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'"
            onerror="this.src='https://placehold.co/600x800/e0e0e0/666666?text={{ urlencode($name) }}'">
    </div>
    <h4 class="category-name" style="font-size: 20px; margin-bottom: 5px; transition: var(--transition);">{{ $name }}
    </h4>
    <p class="category-stats" style="color: var(--primary); font-weight: 700; font-size: 14px;">{{ $count }} Listings <i
            data-lucide="chevron-right" style="width: 14px; vertical-align: middle;"></i></p>
</a>
