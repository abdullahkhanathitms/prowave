@props([
    'service',
    'ctaLabel' => 'Learn More',
    'variant' => 'standard',
])

@php
    $variantClass = match ($variant) {
        'featured' => 'service-card--featured',
        'wide' => 'service-card--wide',
        default => '',
    };
@endphp

<article class="service-card {{ $variantClass }}">
    <div class="service-card-upper">
        <div class="service-card-title-wrap">
            @if ($service->is_primary)
                <span class="service-badge">Core Engineering</span>
            @endif
            <h3 class="service-title">{{ $service->title }}</h3>
        </div>

        <span class="service-icon-box" aria-hidden="true">
            <x-icon :name="$service->icon" size="22" />
        </span>
    </div>

    <div class="service-card-horizon" aria-hidden="true"></div>

    <div class="service-card-lower">
        <p class="service-desc">{{ $service->short_description }}</p>

        <a href="{{ route('services.show', $service->slug) }}" class="link-arrow">
            {{ $ctaLabel }}
            <x-icon name="arrow-right" size="16" />
        </a>
    </div>
</article>
