@props([
    'service',
    'ctaLabel' => 'Learn More',
])

<article class="service-card">
    <div>
        <div class="service-card-head">
            <span class="service-icon-box">
                <x-icon :name="$service->icon" size="22" />
            </span>
            @if ($service->is_primary)
                <span class="service-badge">Core Engineering</span>
            @endif
        </div>
        <h3 class="service-title">{{ $service->title }}</h3>
        <p class="service-desc">{{ $service->short_description }}</p>
    </div>

    <a href="{{ route('services.show', $service->slug) }}" class="link-arrow">
        {{ $ctaLabel }}
        <x-icon name="arrow-right" size="16" />
    </a>
</article>
