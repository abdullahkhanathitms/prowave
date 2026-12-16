<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="{{ route('home') }}" class="brand-lockup" style="margin-bottom: 1.15rem;">
                    <span class="brand-logo-frame">
                        <img src="{{ asset('assets/images/prowave-logo.jpg') }}" alt="ProWave Technologies Logo" class="brand-logo-img" width="46" height="46">
                    </span>
                    <span class="brand-text">
                        <span class="brand-name" style="color: #ffffff;">ProWave</span>
                        <span class="brand-sub" style="color: #94a3b8;">Technologies</span>
                    </span>
                </a>
                <p style="color: #94a3b8; font-size: 0.92rem; max-width: 34ch; margin-bottom: 0.75rem;">
                    A software engineering company building custom business management systems, ERP platforms, web applications, and digital solutions.
                </p>
                <p style="color: #38bdf8; font-size: 0.85rem; font-weight: 600;">
                    {{ config('prowave.tagline') }}
                </p>

                @php
                    $waDigits = preg_replace('/\D+/', '', (string) config('prowave.contact.phone'));
                    if (str_starts_with($waDigits, '0')) {
                        $waDigits = '92' . substr($waDigits, 1);
                    }
                @endphp
                <div class="social-row">
                    <a href="https://web.whatsapp.com/send?phone={{ $waDigits }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="ProWave Technologies on WhatsApp">
                        <x-icon name="whatsapp" size="18" />
                    </a>
                    <a href="{{ config('prowave.social.instagram') }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="ProWave Technologies on Instagram">
                        <x-icon name="instagram" size="18" />
                    </a>
                    <a href="{{ config('prowave.social.facebook') }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="ProWave Technologies on Facebook">
                        <x-icon name="facebook" size="18" />
                    </a>
                    <a href="{{ config('prowave.social.linkedin') }}" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="ProWave Technologies on LinkedIn">
                        <x-icon name="linkedin" size="18" />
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
                <h3 class="footer-heading">Core Services</h3>
                <ul class="footer-links">
                    @foreach (\App\Models\Service::query()->published()->ordered()->take(6)->get() as $footerService)
                        <li><a href="{{ route('services.show', $footerService->slug) }}">{{ $footerService->title }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="footer-heading">Contact</h3>
                <ul class="footer-links">
                    <li>
                        <a href="mailto:{{ config('prowave.contact.email') }}" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                            <x-icon name="mail" size="16" />
                            <span>{{ config('prowave.contact.email') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="tel:{{ preg_replace('/[^+\d]/', '', config('prowave.contact.phone')) }}" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                            <x-icon name="phone" size="16" />
                            <span>{{ config('prowave.contact.phone') }}</span>
                        </a>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.5rem; color: #94a3b8; font-size: 0.9rem;">
                        <span style="margin-top: 2px;"><x-icon name="map-pin" size="16" /></span>
                        <span>{{ config('prowave.contact.address') }}</span>
                    </li>
                    <li style="padding-top: 0.4rem;">
                        <a href="{{ route('contact.index') }}" class="link-arrow" style="color: #38bdf8;">
                            Start Your Project
                            <x-icon name="arrow-right" size="15" />
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} ProWave Technologies. All rights reserved.</span>
            <span>{{ config('prowave.secondary_tagline') }}</span>
        </div>
    </div>
</footer>
