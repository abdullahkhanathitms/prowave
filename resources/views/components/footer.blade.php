@php
    $waDigits = preg_replace('/\D+/', '', (string) config('prowave.contact.phone'));
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '92' . substr($waDigits, 1);
    }
@endphp

<footer class="site-footer">
    <div class="container">
        <div class="footer-top-grid">
            <div class="footer-nav-columns">
                <div>
                    <a href="{{ route('home') }}" class="brand-lockup" style="margin-bottom: 1.15rem;">
                        <span class="brand-logo-frame">
                            <img src="{{ asset('assets/images/prowave-logo.jpg') }}" alt="ProWave Technologies Logo" class="brand-logo-img" width="42" height="42">
                        </span>
                        <span class="brand-text">
                            <span class="brand-name">ProWave</span>
                            <span class="brand-sub">Technologies</span>
                        </span>
                    </a>
                    <p class="footer-summary">
                        Engineering custom business software, ERP platforms, web applications, and digital experiences built to scale.
                    </p>
                    <p class="footer-tagline">{{ config('prowave.tagline') }}</p>

                    <div class="social-row">
                        <a href="https://web.whatsapp.com/send?phone={{ $waDigits }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="ProWave Technologies on WhatsApp">
                            <x-icon name="whatsapp" size="17" />
                        </a>
                        <a href="{{ config('prowave.social.instagram') }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="ProWave Technologies on Instagram">
                            <x-icon name="instagram" size="17" />
                        </a>
                        <a href="{{ config('prowave.social.facebook') }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="ProWave Technologies on Facebook">
                            <x-icon name="facebook" size="17" />
                        </a>
                        <a href="{{ config('prowave.social.linkedin') }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="ProWave Technologies on LinkedIn">
                            <x-icon name="linkedin" size="17" />
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="footer-heading">Navigation</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('services.index') }}">Services</a></li>
                        <li><a href="{{ route('portfolio.index') }}">Portfolio</a></li>
                        <li><a href="{{ route('team.index') }}">Meet Our Team</a></li>
                        <li><a href="{{ route('clients.index') }}">Our Clients</a></li>
                        <li><a href="{{ route('contact.index') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-heading">Solutions</h3>
                    <ul class="footer-links">
                        @foreach (\App\Models\Service::query()->published()->ordered()->take(6)->get() as $footerService)
                            <li><a href="{{ route('services.show', $footerService->slug) }}">{{ $footerService->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="footer-right-col">
                <h3 class="footer-heading">Contact Details</h3>

                <ul class="footer-contact-list">
                    <li>
                        <a href="mailto:{{ config('prowave.contact.email') }}">
                            <x-icon name="mail" size="15" />
                            <span>E-mail: {{ config('prowave.contact.email') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="tel:{{ preg_replace('/[^+\d]/', '', config('prowave.contact.phone')) }}">
                            <x-icon name="phone" size="15" />
                            <span>{{ config('prowave.contact.phone') }}</span>
                        </a>
                    </li>
                    <li class="footer-address">
                        <x-icon name="map-pin" size="15" />
                        <span>{{ config('prowave.contact.address') }}</span>
                    </li>
                </ul>

                <a href="{{ route('contact.index') }}" class="link-arrow">
                    <span>Start Your Project</span>
                    <x-icon name="arrow-right" size="15" />
                </a>
            </div>
        </div>
    </div>

    <div class="footer-wordmark-stage" aria-hidden="true">
        <span class="footer-wordmark-giant">PROWAVE</span>
    </div>

    <div class="footer-bottom">
        <span>&copy; {{ date('Y') }} ProWave Technologies. All rights reserved.</span>
        <span>{{ config('prowave.secondary_tagline') }}</span>
    </div>
</footer>
