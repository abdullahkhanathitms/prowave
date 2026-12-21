@props([
    'image',
    'alt',
    'label' => 'ProWave Software Suite',
    'variant' => 'browser',
])

<div class="{{ $variant === 'laptop' ? 'laptop-mockup' : '' }}">
    <div class="mockup-frame">
        <div class="mockup-topbar">
            <span class="mockup-dots" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </span>
            <span class="mockup-url">{{ $label }}</span>
        </div>
        <div class="mockup-screen">
            @if (!empty($image))
                <img src="{{ asset($image) }}" alt="{{ $alt }}" loading="lazy">
            @else
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 0.9rem; font-weight: 600;">
                    {{ $label }}
                </div>
            @endif
        </div>
    </div>
    @if ($variant === 'laptop')
        <div class="laptop-base" aria-hidden="true"></div>
    @endif
</div>
