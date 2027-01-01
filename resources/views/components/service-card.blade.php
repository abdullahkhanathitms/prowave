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
        <span class="service-icon-box" aria-hidden="true">
            <x-icon :name="$service->icon ?: 'code-2'" size="21" />
        </span>

        @if ($service->is_primary)
            <span class="service-badge">Core Engineering</span>
        @elseif ($service->category)
            <span class="service-cat-tag">{{ $service->category }}</span>
        @endif
    </div>

    <div class="service-card-lower">
        <div>
            <h3 class="service-title">{{ $service->title }}</h3>
            <p class="service-desc">{{ $service->short_description }}</p>
        </div>

        <a href="{{ route('services.show', $service->slug) }}" class="link-arrow">
            <span>{{ $ctaLabel }}</span>
            <x-icon name="arrow-right" size="15" />
        </a>
    </div>
</article>
