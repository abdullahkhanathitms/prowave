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
            <img src="{{ asset($image) }}" alt="{{ $alt }}" loading="lazy">
        </div>
    </div>
    @if ($variant === 'laptop')
        <div class="laptop-base" aria-hidden="true"></div>
    @endif
</div>
