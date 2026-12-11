@props([
    'bg' => 'transparent',
    'color' => 'rgba(14, 165, 233, 0.14)',
    'flip' => false,
])

<div
    {{ $attributes->merge([
        'class' => 'wave-divider'.($flip ? ' wave-divider--flip' : ''),
        'style' => "background-color: {$bg}; color: {$color};",
        'aria-hidden' => 'true',
    ]) }}
>
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
        <path d="M0 72C240 120 480 24 720 48C960 72 1200 96 1440 56V120H0V72Z" fill="currentColor" />
    </svg>
</div>
