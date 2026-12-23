@props([
    'heading' => "Have a Business Challenge? Let's Build the Solution.",
    'description' => 'Tell us about your idea, and our team will help turn it into a practical digital solution.',
    'buttonText' => 'Start Your Project',
    'buttonHref' => null,
])

<section class="cta-section">
    <div class="container">
        <div class="cta-banner reveal">
            <div>
                <span class="section-eyebrow">Let's Work Together</span>
                <h2>{{ $heading }}</h2>
                <p>{{ $description }}</p>
            </div>
            <div>
                <a href="{{ $buttonHref ?? route('contact.index') }}" class="btn btn--accent btn--lg">
                    {{ $buttonText }}
                    <x-icon name="arrow-right" size="18" />
                </a>
            </div>
        </div>
    </div>
</section>
