@extends('layouts.app')

@section('title', 'ProWave Technologies — Custom Software, ERP & Digital Solutions')
@section('meta_description', 'ProWave Technologies is a software development company building custom business management systems, ERP platforms, web applications, and digital solutions.')

@section('content')
    {{-- 1. Hero / Main Banner --}}
    <section class="hero-banner" aria-label="ProWave Technologies Overview">
        <div class="hero-backdrop" aria-hidden="true">
            <div class="hero-fluted-curtain"></div>
            <div class="hero-beam hero-beam--left"></div>
            <div class="hero-beam hero-beam--right"></div>
            <div class="hero-beam hero-beam--horizon"></div>
            <div class="hero-vignette"></div>
        </div>

        <div class="container hero-split-grid">
            <div class="hero-split-copy">
                <span class="hero-pill">
                    <span class="hero-pill-dot" aria-hidden="true"></span>
                    <span>ProWave Technologies &middot; Your Vision. Our Technology.</span>
                </span>

                <h1 class="hero-title">
                    Technology That Moves Your Business <span class="hero-title-accent">Forward.</span>
                </h1>

                <p class="hero-subtitle">
                    We build intelligent software solutions, custom ERP platforms, web applications, and digital experiences that empower businesses to operate smarter, scale cleanly, and stay ahead.
                </p>

                <div class="hero-cta-row">
                    <a href="{{ route('contact.index') }}" class="btn btn--primary btn--lg">
                        Let's Discuss Your Project
                        <x-icon name="arrow-right" size="18" />
                    </a>
                    <a href="{{ route('portfolio.index') }}" class="btn btn--glass btn--lg">
                        Explore Our Work
                    </a>
                </div>
            </div>

            <div class="hero-services-panel" aria-label="Featured Services">
                <div class="hero-services-head">
                    <div class="hero-services-title-wrap">
                        <span class="hero-services-accent" aria-hidden="true"></span>
                        <h2 class="hero-services-heading">Featured Services</h2>
                    </div>
                    <a href="{{ route('services.index') }}" class="hero-services-all">
                        Explore all
                        <x-icon name="arrow-right" size="14" />
                    </a>
                </div>

                <div class="hero-services-grid">
                    @foreach ($primaryServices->take(6) as $service)
                        <a href="{{ route('services.show', $service->slug) }}" class="hero-service-card">
                            <div class="hero-service-top">
                                <span class="hero-service-icon">
                                    <x-icon :name="$service->icon ?: 'code'" size="18" />
                                </span>
                                <span class="hero-service-arrow" aria-hidden="true">
                                    <x-icon name="arrow-right" size="14" />
                                </span>
                            </div>
                            <h3 class="hero-service-title">{{ $service->title }}</h3>
                            <p class="hero-service-desc">{{ \Illuminate\Support\Str::limit($service->short_description, 68) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Seamlessly Merged Angled Capability Ticker --}}
    @php
        $tickerItems = [
            'Custom Software Engineering',
            'ERP & Business Systems',
            'Web Applications',
            'Mobile App Development',
            'Business Automation',
            'Scalable Architecture',
            'Reliable Support',
        ];
    @endphp
    <div class="brand-ticker-wrap" aria-label="ProWave Core Engineering Capabilities">
        <div class="brand-ticker-band">
            <div class="brand-ticker-track">
                @for ($pass = 0; $pass < 2; $pass++)
                    @foreach ($tickerItems as $item)
                        <span class="brand-ticker-item" @if ($pass === 1) aria-hidden="true" @endif>
                            <span>{{ $item }}</span>
                            <span class="brand-ticker-star" aria-hidden="true">&#10022;</span>
                        </span>
                    @endforeach
                @endfor
            </div>
        </div>
    </div>

    {{-- Trusted By Leading Businesses — Dual-Row Opposing Logo Marquee (No Boxes, Natural Size) --}}
    @php
        $marqueeClients = $clients
            ->filter(fn ($c) => !empty($c->logo) && file_exists(public_path($c->logo)))
            ->values();
        $rowOneClients = $marqueeClients->slice(0, 8);
        $rowTwoClients = $marqueeClients->slice(8, 8);
    @endphp
    @if ($marqueeClients->isNotEmpty())
        <section class="trusted-marquee-section" aria-label="Trusted By Leading Businesses">
            <div class="container">
                <div class="trusted-marquee-header reveal">
                    <h2 class="trusted-marquee-title">
                        Trusted By <span>Leading Businesses</span>
                    </h2>
                </div>
            </div>

            <div class="trusted-marquee-stack">
                {{-- Top Row: scrolls Right --}}
                <div class="trusted-marquee-viewport">
                    <div class="trusted-marquee-track trusted-marquee-track--right">
                        @for ($pass = 0; $pass < 2; $pass++)
                            @foreach ($rowOneClients as $client)
                                <a href="{{ $client->website_url ?: route('clients.index') . '#client-' . $client->slug }}"
                                   @if ($client->website_url) target="_blank" rel="noopener noreferrer" @endif
                                   @if ($pass === 1) aria-hidden="true" tabindex="-1" @endif
                                   class="trusted-marquee-item"
                                   title="{{ $client->name }}">
                                    <img src="{{ asset($client->logo) }}"
                                         alt="{{ $client->name }} logo"
                                         class="trusted-marquee-img"
                                         loading="lazy">
                                </a>
                            @endforeach
                        @endfor
                    </div>
                </div>

                {{-- Bottom Row: scrolls Left (only when > 8 logos exist) --}}
                @if ($rowTwoClients->isNotEmpty())
                    <div class="trusted-marquee-viewport">
                        <div class="trusted-marquee-track trusted-marquee-track--left">
                            @for ($pass = 0; $pass < 2; $pass++)
                                @foreach ($rowTwoClients as $client)
                                    <a href="{{ $client->website_url ?: route('clients.index') . '#client-' . $client->slug }}"
                                       @if ($client->website_url) target="_blank" rel="noopener noreferrer" @endif
                                       @if ($pass === 1) aria-hidden="true" tabindex="-1" @endif
                                       class="trusted-marquee-item"
                                       title="{{ $client->name }}">
                                        <img src="{{ asset($client->logo) }}"
                                             alt="{{ $client->name }} logo"
                                             class="trusted-marquee-img"
                                             loading="lazy">
                                    </a>
                                @endforeach
                            @endfor
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- 2. About / Company Introduction --}}
    <section class="section">
        <div class="container split-grid">
            <div class="reveal">
                <span class="section-eyebrow">Who We Are</span>
                <h2 class="section-heading" style="max-width: 21ch;">Turning Business Challenges Into Smart Solutions.</h2>
                <p class="section-lead" style="margin-bottom: 1.15rem;">
                    ProWave Technologies is a software development company specializing in custom software engineering, enterprise management systems, and practical business automation.
                </p>
                <p style="margin-bottom: 0.5rem;">
                    We partner closely with growing enterprises, distributors, retailers, healthcare clinics, and manufacturers to replace manual spreadsheets and disconnected tools with dependable software built around how their teams actually work.
                </p>

                <div class="pillar-list">
                    <div class="pillar-item">
                        <span class="pillar-icon"><x-icon name="cpu" size="18" /></span>
                        <div>
                            <div class="pillar-title">Engineering First</div>
                            <div class="pillar-desc">Clean relational databases and maintainable architecture.</div>
                        </div>
                    </div>
                    <div class="pillar-item">
                        <span class="pillar-icon"><x-icon name="workflow" size="18" /></span>
                        <div>
                            <div class="pillar-title">Process Automation</div>
                            <div class="pillar-desc">Software shaped around real business workflows.</div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('about') }}" class="btn btn--primary">
                    Discover ProWave
                    <x-icon name="arrow-right" size="17" />
                </a>
            </div>

            <div data-slide-right>
                <x-device-mockup
                    image="assets/images/projects/erp-overview.svg"
                    alt="ProWave Enterprise Business Management Software Preview"
                    label="ProWave ERP · Live Operations Workspace"
                    variant="laptop"
                />
            </div>
        </div>
    </section>

    <div class="section-horizon-line" aria-hidden="true"></div>

    {{-- 3. Core Services Overview (4 Main Services in Strict 2x2 Grid) --}}
    <section class="section section-subtle">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-eyebrow">What We Build</span>
                    <h2 class="section-heading section-heading--wide">Technology Solutions Built Around Your Business.</h2>
                    <p class="section-lead">
                        Software engineering sits at the core of everything we deliver—building dependable business systems, web applications, mobile tools, and digital experiences.
                    </p>
                </div>
                <a href="{{ route('services.index') }}" class="btn btn--outline">
                    Explore All Services
                    <x-icon name="arrow-right" size="16" />
                </a>
            </div>

            <div class="services-grid-2 reveal">
                @foreach ($primaryServices->take(4) as $service)
                    <x-service-card :service="$service" variant="featured" />
                @endforeach
            </div>
        </div>
    </section>

    <div class="section-horizon-line" aria-hidden="true"></div>

    {{-- 4. Featured Software Projects (Highest Priority Asymmetrical Showcases) --}}
    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-eyebrow">Featured Work</span>
                    <h2 class="section-heading section-heading--wide">Software That Solves Real Business Challenges.</h2>
                    <p class="section-lead">
                        Explore the digital solutions we've developed to simplify operations, improve productivity, and support business growth.
                    </p>
                </div>
                <a href="{{ route('portfolio.index') }}" class="btn btn--outline">
                    View Full Portfolio
                    <x-icon name="arrow-right" size="16" />
                </a>
            </div>

            <div class="project-showcase-list reveal">
                @foreach ($featuredProjects as $project)
                    <x-project-card
                        :project="$project"
                        :spotlight="$loop->first"
                        :reversed="$loop->even"
                        :indexLabel="str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)"
                        ctaLabel="View Case Study"
                    />
                @endforeach
            </div>
        </div>
    </section>

    <div class="section-horizon-line" aria-hidden="true"></div>

    {{-- 5. Why Choose ProWave --}}
    <section class="section section--deep">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">Why Choose ProWave</span>
                <h2 class="section-heading section-heading--wide">More Than Development. We Build Solutions That Work.</h2>
                <p class="section-lead">
                    Great software is measured by how reliably it simplifies daily work for your staff and gives leadership clear operational visibility.
                </p>
            </div>

            <div class="feature-quad reveal">
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="target" size="22" /></span>
                    <h3>Business-Focused Solutions</h3>
                    <p>Every module is designed around practical operational workflows, financial accuracy, and staff usability rather than unnecessary complexity.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="code-2" size="22" /></span>
                    <h3>User-Friendly &amp; Custom-Built</h3>
                    <p>We craft intuitive, tailored software matching your industry rules, reporting formats, and approval flows instead of forcing rigid templates.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="layers" size="22" /></span>
                    <h3>Scalable Architecture</h3>
                    <p>Structured relational databases and clean engineering designed to handle growing branches, SKU catalogs, and user roles smoothly.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="headphones" size="22" /></span>
                    <h3>Collaboration &amp; Ongoing Support</h3>
                    <p>We collaborate closely from discovery through deployment and remain available for maintenance, updates, and long-term guidance.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 6. Trusted Clients & Partners (Redesigned Liquid Glass Partner Cards — Shifted Lower) --}}
    @if ($clients->isNotEmpty())
        <div class="section-horizon-line" aria-hidden="true"></div>

        <section class="section trusted-clients-section" aria-label="Trusted Clients and Partners">
            <div class="container">
                <div class="section-header section-header--center reveal">
                    <span class="section-eyebrow">Trusted Clients &amp; Partners</span>
                    <h2 class="section-heading section-heading--wide">Businesses Growing With ProWave Systems.</h2>
                    <p class="section-lead">
                        Partnering with ambitious commercial enterprises, retail brands, distributors, and clinics.
                    </p>
                </div>

                <div class="trusted-glass-grid reveal">
                    @foreach ($clients as $client)
                        @php
                            $clientLogoPath = $client->logo ?: $client->image;
                            $isCustomLogo = $clientLogoPath && !\Illuminate\Support\Str::startsWith($clientLogoPath, 'assets/images/clients/');
                            $clientInitials = collect(explode(' ', trim((string) $client->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                ->implode('') ?: 'PW';
                        @endphp
                        <a href="{{ $client->website_url ?: route('clients.index') . '#client-' . $client->slug }}"
                           @if ($client->website_url) target="_blank" rel="noopener noreferrer" @endif
                           class="trusted-glass-card"
                           title="{{ $client->name }}"
                           aria-label="{{ $client->name }}">
                            <div class="trusted-glass-top">
                                @if ($isCustomLogo)
                                    <span class="trusted-glass-logo-box">
                                        <img src="{{ asset($clientLogoPath) }}"
                                             alt="{{ $client->name }} logo"
                                             class="trusted-glass-logo-img"
                                             loading="lazy">
                                    </span>
                                @else
                                    <span class="trusted-glass-monogram" aria-hidden="true">
                                        <span>{{ $clientInitials }}</span>
                                    </span>
                                @endif

                                <span class="trusted-glass-arrow" aria-hidden="true">
                                    <x-icon name="arrow-right" size="15" />
                                </span>
                            </div>

                            <div class="trusted-glass-meta">
                                <h3 class="trusted-glass-name">{{ $client->name }}</h3>
                                @if ($client->industry)
                                    <p class="trusted-glass-industry">{{ $client->industry }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 7. Meet Our Team (Minimal Cards: Titles & Tags Only) --}}
    @if ($teamMembers->isNotEmpty())
        <div class="section-horizon-line" aria-hidden="true"></div>

        <section class="section section-subtle team-showcase-section">
            <div class="container">
                <div class="section-header section-header--center reveal">
                    <span class="section-eyebrow">Meet Our Team</span>
                    <h2 class="section-heading section-heading--wide">The People Building Your Software.</h2>
                    <p class="section-lead">
                        Dedicated engineers, designers, and architects focused on reliable, scalable business technology.
                    </p>
                </div>

                <div class="team-grid reveal">
                    @foreach ($teamMembers as $member)
                        <x-team-card :member="$member" />
                    @endforeach
                </div>

                <div class="team-section-footer reveal">
                    <a href="{{ route('team.index') }}" class="btn btn--outline">
                        Meet Full Team
                        <x-icon name="arrow-right" size="16" />
                    </a>
                </div>
            </div>
        </section>
    @endif

    <div class="section-horizon-line" aria-hidden="true"></div>

    {{-- 8. Testimonials Carousel With Dots --}}
    <section class="section">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">Client Feedback</span>
                <h2 class="section-heading section-heading--wide">What Our Clients Say</h2>
                <p class="section-lead">
                    Building lasting partnerships through reliable technology and meaningful solutions.
                </p>
            </div>

            <div class="testimonials-carousel reveal" data-testimonial-carousel>
                <div class="testimonials-viewport">
                    <div class="testimonials-track" data-carousel-track>
                        @foreach ($testimonials as $testimonial)
                            <article class="testimonial-card testimonial-slide" data-carousel-slide>
                                <div>
                                    <div class="testimonial-head">
                                        <span class="testimonial-quote-icon">
                                            <x-icon name="quote" size="18" />
                                        </span>
                                        @if (!empty($testimonial['tag']))
                                            <span class="badge badge--neutral">{{ $testimonial['tag'] }}</span>
                                        @endif
                                    </div>
                                    <p class="testimonial-quote">{{ $testimonial['quote'] }}</p>
                                </div>

                                <div class="testimonial-footer">
                                    <span class="testimonial-author">{{ $testimonial['author'] }}</span>
                                    @if (!empty($testimonial['organization']))
                                        <span class="testimonial-org">{{ $testimonial['organization'] }}</span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="carousel-controls">
                    <button type="button" class="carousel-nav-btn" data-carousel-prev aria-label="Previous testimonial">
                        <x-icon name="arrow-right" size="16" />
                    </button>
                    <div class="carousel-dots" data-carousel-dots role="tablist" aria-label="Testimonials slides"></div>
                    <button type="button" class="carousel-nav-btn" data-carousel-next aria-label="Next testimonial">
                        <x-icon name="arrow-right" size="16" />
                    </button>
                </div>
            </div>
        </div>
    </section>

    <div class="section-horizon-line" aria-hidden="true"></div>

    {{-- 9. Frequently Asked Questions (Single Column & Expanded Readability) --}}
    <section class="section section-subtle">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">Common Questions</span>
                <h2 class="section-heading section-heading--wide">Frequently Asked Questions</h2>
                <p class="section-lead">
                    Find answers to common questions about our software development and digital solutions.
                </p>
            </div>

            <div class="faq-list faq-list--single reveal" data-faq-accordion>
                @foreach ($faqs as $faq)
                    <div class="faq-item {{ $loop->first ? 'is-open' : '' }}" data-faq-item>
                        <button type="button"
                                class="faq-trigger"
                                data-faq-trigger
                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                aria-controls="faq-answer-{{ $loop->iteration }}">
                            <span>{{ $faq['question'] }}</span>
                            <span class="faq-chevron" aria-hidden="true">
                                <x-icon name="chevron-down" size="20" />
                            </span>
                        </button>
                        <div id="faq-answer-{{ $loop->iteration }}" class="faq-panel" data-faq-panel>
                            <div class="faq-panel-inner">
                                <p class="faq-answer">{{ $faq['answer'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 10. Final CTA Section --}}
    <x-cta-banner />
@endsection
