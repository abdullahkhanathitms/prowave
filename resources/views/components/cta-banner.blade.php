@props([
    'heading' => "Have a Business Challenge? Let's Build the Solution.",
    'description' => 'Tell us about your idea, and our team will help turn it into a practical digital solution.',
    'buttonText' => 'Start Your Project',
    'buttonHref' => null,
])

<section class="cta-section">
    <div class="container">
        <div class="cta-banner reveal">
            <div class="cta-banner-copy">
                <span class="section-eyebrow">Let's Work Together</span>
                <h2>{{ $heading }}</h2>
                <p>{{ $description }}</p>
            </div>
            <div class="cta-banner-actions">
                <a href="{{ $buttonHref ?? route('contact.index') }}" class="btn btn--primary btn--lg">
                    <span>{{ $buttonText }}</span>
                    <x-icon name="arrow-right" size="17" />
                </a>
                <a href="{{ route('portfolio.index') }}" class="btn btn--outline btn--lg">
                    <span>Explore Our Work</span>
                </a>
            </div>
        </div>
    </div>
</section>
