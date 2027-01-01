@extends('layouts.app')

@section('title', 'ProWave Technologies — Custom Software, ERP & Digital Solutions')
@section('meta_description', 'ProWave Technologies is a software development company building custom business management systems, ERP platforms, web applications, and digital solutions.')

@section('content')
    {{-- 1. Hero Banner (Moneypex-inspired SaaS Split + Preserved Light-Adapted Architectural Pattern + 2x2 Cards) --}}
    <section class="hero-banner" aria-label="ProWave Technologies Overview">
        <div class="hero-backdrop" aria-hidden="true">
            <div class="hero-fluted-curtain"></div>
            <div class="hero-beam hero-beam--left"></div>
            <div class="hero-beam hero-beam--right"></div>
        </div>

        <div class="container hero-split-grid">
            <div class="hero-split-copy">
                <span class="hero-pill">
                    <span class="hero-pill-dot" aria-hidden="true"></span>
                    <span>Your Vision. Our Technology.</span>
                </span>

                <h1 class="hero-title">
                    Technology That Moves Your Business <span class="hero-title-accent">Forward.</span>
                </h1>

                <p class="hero-subtitle">
                    We build intelligent software solutions, custom ERP platforms, web applications, and digital experiences that empower businesses to operate smarter, scale cleanly, and stay ahead.
                </p>

                <div class="hero-cta-row">
                    <a href="{{ route('contact.index') }}" class="btn btn--primary btn--lg">
                        <span>Let's Discuss Your Project</span>
                        <x-icon name="arrow-right" size="18" />
                    </a>
                    <a href="{{ route('portfolio.index') }}" class="btn btn--outline btn--lg">
                        <span>Explore Our Work</span>
                    </a>
                </div>

                <div class="hero-trust-strip" aria-label="ProWave Engineering Standards">
                    <div class="hero-trust-item">
                        <x-icon name="check" size="15" />
                        <span>100% Custom Built</span>
                    </div>
                    <div class="hero-trust-item">
                        <x-icon name="check" size="15" />
                        <span>Enterprise ERP &amp; POS</span>
                    </div>
                    <div class="hero-trust-item">
                        <x-icon name="check" size="15" />
                        <span>Dedicated Support</span>
                    </div>
                </div>
            </div>

            {{-- Right Column: ProWave Solutions 2x2 Grid Panel --}}
            <div class="hero-services-panel" aria-label="Core Solutions">
                <div class="hero-services-head">
                    <div class="hero-services-title-wrap">
                        <span class="hero-services-accent" aria-hidden="true"></span>
                        <h2 class="hero-services-heading">ProWave Solutions</h2>
                    </div>
                    <a href="{{ route('services.index') }}" class="hero-services-all">
                        <span>Explore all</span>
                        <x-icon name="arrow-right" size="14" />
                    </a>
                </div>

                <div class="hero-services-grid">
                    @foreach ($primaryServices->take(4) as $service)
                        <a href="{{ route('services.show', $service->slug) }}" class="hero-service-card">
                            <div class="hero-service-top">
                                <span class="hero-service-icon">
                                    <x-icon :name="$service->icon ?: 'code-2'" size="19" />
                                </span>
                                <span class="hero-service-arrow" aria-hidden="true">
                                    <x-icon name="arrow-right" size="14" />
                                </span>
                            </div>
                            <h3 class="hero-service-title">{{ $service->title }}</h3>
                            <p class="hero-service-desc">{{ \Illuminate\Support\Str::limit($service->short_description, 74) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Refined Integrated Capability Ribbon --}}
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
                            <span class="brand-ticker-star" aria-hidden="true">
                                <x-icon name="sparkles" size="13" />
                            </span>
                        </span>
                    @endforeach
                @endfor
            </div>
        </div>
    </div>

    {{-- 3. Trusted By Leading Businesses Logo Bar --}}
    @php
        $marqueeClients = $clients
            ->filter(fn ($c) => !empty($c->logo) && file_exists(public_path($c->logo)))
            ->values();
    @endphp
    @if ($marqueeClients->isNotEmpty())
        <section class="trusted-marquee-section" aria-label="Trusted By Leading Businesses">
            <div class="container">
                <div class="trusted-marquee-header reveal">
                    <h2 class="trusted-marquee-title">
                        Trusted By <span>Leading Businesses</span>
                    </h2>
                </div>

                <div class="trusted-marquee-viewport">
                    <div class="trusted-logos-row">
                        @foreach ($marqueeClients as $client)
                            <a href="{{ $client->website_url ?: route('clients.index') . '#client-' . $client->slug }}"
                               @if ($client->website_url) target="_blank" rel="noopener noreferrer" @endif
                               class="trusted-marquee-item"
                               title="{{ $client->name }}">
                                <img src="{{ asset($client->logo) }}"
                                     alt="{{ $client->name }} logo"
                                     class="trusted-marquee-img"
                                     loading="lazy">
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 4. Company Introduction / Who We Are --}}
    <section class="section section-subtle">
        <div class="container split-grid">
            <div class="reveal">
                <span class="section-eyebrow">Who We Are</span>
                <h2 class="section-heading" style="max-width: 21ch;">Turning Business Challenges Into Smart Solutions.</h2>
                <p class="section-lead" style="margin-bottom: 1.15rem;">
                    ProWave Technologies is a software development company specializing in custom software engineering, enterprise management systems, and practical business automation.
                </p>
                <p style="margin-bottom: 0.6rem;">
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
                    <span>Discover ProWave</span>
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

    {{-- 5. What We Build / Full Service Capabilities --}}
    @php
        $capabilitiesOverview = [
            [
                'icon' => 'layers',
                'title' => 'Enterprise ERP, POS & Business Systems',
                'desc' => 'Integrated inventory, billing, customer ledgers, procurement, and financial reporting tailored around daily operations.',
                'href' => route('services.index') . '#software-development',
                'tag' => 'Core Systems',
            ],
            [
                'icon' => 'globe',
                'title' => 'Web Applications & Mobile Platforms',
                'desc' => 'High-speed web portals, corporate websites, e-commerce stores, API integrations, and field order-booker mobile apps.',
                'href' => route('services.index') . '#web-application-development',
                'tag' => 'Web & Mobile',
            ],
            [
                'icon' => 'figma',
                'title' => 'UI/UX Design & Brand Identity',
                'desc' => 'Clean dashboard interfaces, structured user journeys, graphic design systems, and cohesive visual identity.',
                'href' => route('services.index') . '#design-branding',
                'tag' => 'Product Design',
            ],
            [
                'icon' => 'server',
                'title' => 'Digital Growth & Technical Care',
                'desc' => 'Search visibility, managed hosting environments, database performance care, and dependable ongoing technical support.',
                'href' => route('services.index') . '#technical-support',
                'tag' => 'Growth & Support',
            ],
        ];
    @endphp
    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-eyebrow">What We Build</span>
                    <h2 class="section-heading section-heading--wide">Complete Digital &amp; Software Solutions Built Around Your Business.</h2>
                    <p class="section-lead">
                        Structured software capabilities designed to eliminate manual bottlenecks and give leadership clear operational control.
                    </p>
                </div>
                <a href="{{ route('services.index') }}" class="btn btn--outline">
                    <span>View All Services</span>
                    <x-icon name="arrow-right" size="16" />
                </a>
            </div>

            <div class="services-grid-2 reveal">
                @foreach ($capabilitiesOverview as $cap)
                    <article class="service-card service-card--featured">
                        <div class="service-card-upper">
                            <span class="service-icon-box" aria-hidden="true">
                                <x-icon :name="$cap['icon']" size="21" />
                            </span>
                            <span class="service-cat-tag">{{ $cap['tag'] }}</span>
                        </div>
                        <div class="service-card-lower">
                            <div>
                                <h3 class="service-title">{{ $cap['title'] }}</h3>
                                <p class="service-desc">{{ $cap['desc'] }}</p>
                            </div>
                            <a href="{{ $cap['href'] }}" class="link-arrow">
                                <span>Explore Capabilities</span>
                                <x-icon name="arrow-right" size="15" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Featured Projects / Portfolio Showcase (Alternating Layout + High-Priority Previews) --}}
    <section class="section section-subtle">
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
                    <span>View Full Portfolio</span>
                    <x-icon name="arrow-right" size="16" />
                </a>
            </div>

            <div class="project-showcase-list reveal">
                @foreach ($featuredProjects as $project)
                    <x-project-card
                        :project="$project"
                        :spotlight="false"
                        :reversed="$loop->even"
                        :indexLabel="str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)"
                        ctaLabel="View Case Study"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Why Choose ProWave (Moneypex-inspired Alternating Feature Split) --}}
    @php
        $whyRows = [
            [
                'title' => 'Business-Focused Solutions',
                'desc' => 'Every module is engineered around practical operational workflows, financial accuracy, and daily usability rather than unnecessary complexity.',
            ],
            [
                'title' => 'User-Friendly & Custom-Built',
                'desc' => 'Intuitive software tailored directly to your industry rules, reporting formats, and approval flows instead of forcing rigid templates.',
            ],
            [
                'title' => 'Scalable Architecture',
                'desc' => 'Structured relational databases and clean engineering built to handle growing branches, SKU catalogs, and user roles smoothly.',
            ],
            [
                'title' => 'Collaboration & Ongoing Support',
                'desc' => 'We work closely with your team from discovery through deployment and remain available for updates, maintenance, and technical care.',
            ],
        ];
    @endphp
    <section class="section">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">Why Choose ProWave</span>
                <h2 class="section-heading section-heading--wide">More Than Development. We Build Solutions That Work.</h2>
                <p class="section-lead">
                    Great software is measured by how reliably it simplifies daily work for your staff and gives leadership clear operational visibility.
                </p>
            </div>

            <div class="split-grid why-split-layout">
                <div class="why-list-col reveal">
                    <div class="why-checklist">
                        @foreach ($whyRows as $row)
                            <div class="why-check-row">
                                <span class="why-check-badge" aria-hidden="true">
                                    <x-icon name="check" size="15" />
                                </span>
                                <div>
                                    <h3>{{ $row['title'] }}</h3>
                                    <p>{{ $row['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="margin-top: 1.65rem;">
                        <a href="{{ route('contact.index') }}" class="btn btn--primary">
                            <span>Discuss Your Requirements</span>
                            <x-icon name="arrow-right" size="16" />
                        </a>
                    </div>
                </div>

                <div data-slide-right>
                    <x-device-mockup
                        image="assets/images/projects/wijdan-erp-dashboard.svg"
                        alt="ProWave Custom ERP Architecture Dashboard Preview"
                        label="ProWave Architecture · Unified Operations"
                        variant="laptop"
                    />
                </div>
            </div>
        </div>
    </section>

    {{-- 8. Technology & Engineering Expertise Strip --}}
    @php
        $techCapabilities = [
            ['icon' => 'code-2', 'name' => 'Laravel & PHP Systems', 'detail' => 'Structured MVC engineering & secure server logic'],
            ['icon' => 'database', 'name' => 'MySQL & Relational Data', 'detail' => 'Consistent ledgers, stock accuracy & fast queries'],
            ['icon' => 'smartphone', 'name' => 'Flutter & Responsive UI', 'detail' => 'Field order-booker apps & cross-device portals'],
            ['icon' => 'plug', 'name' => 'REST APIs & Integrations', 'detail' => 'Connecting branches, web storefronts & external tools'],
        ];
    @endphp
    <section class="section section-subtle">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">Technology &amp; Expertise</span>
                <h2 class="section-heading section-heading--wide">Built on Proven Engineering Foundations.</h2>
            </div>

            <div class="feature-quad reveal">
                @foreach ($techCapabilities as $tech)
                    <article class="feature-card">
                        <span class="feature-card-icon"><x-icon :name="$tech['icon']" size="21" /></span>
                        <h3>{{ $tech['name'] }}</h3>
                        <p>{{ $tech['detail'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. Meet Our Team --}}
    @if ($teamMembers->isNotEmpty())
        <section class="section team-showcase-section">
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
                        <span>Meet Full Team</span>
                        <x-icon name="arrow-right" size="16" />
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- 10. Client Testimonials Carousel --}}
    <section class="section section-subtle">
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
                            @php
                                $authorInitials = collect(explode(' ', trim((string) ($testimonial['author'] ?? 'PW'))))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                    ->implode('') ?: 'PW';
                                $testimonialAvatar = $testimonial['avatar'] ?? $testimonial['image'] ?? null;
                                $hasAvatarFile = !empty($testimonialAvatar) && file_exists(public_path($testimonialAvatar));
                            @endphp
                            <article class="testimonial-framed testimonial-slide" data-carousel-slide>
                                <div class="testimonial-framed-avatar-wrap">
                                    @if ($hasAvatarFile)
                                        <img src="{{ asset($testimonialAvatar) }}"
                                             alt="{{ $testimonial['author'] }}"
                                             class="testimonial-framed-avatar-img"
                                             loading="lazy">
                                    @else
                                        <div class="testimonial-framed-avatar-fallback" aria-hidden="true">
                                            <span>{{ $authorInitials }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="testimonial-framed-stars" aria-label="5 out of 5 stars">
                                    @for ($star = 0; $star < 5; $star++)
                                        <x-icon name="star" size="15" />
                                    @endfor
                                </div>

                                <div class="testimonial-framed-body">
                                    <h3 class="testimonial-framed-name">{{ $testimonial['author'] }}</h3>
                                    @if (!empty($testimonial['organization']))
                                        <p class="testimonial-framed-role">{{ $testimonial['organization'] }}</p>
                                    @endif
                                    <blockquote class="testimonial-framed-quote">
                                        &ldquo;{{ $testimonial['quote'] }}&rdquo;
                                    </blockquote>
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

    {{-- 11. Frequently Asked Questions (2-Column Editorial Split) --}}
    <section class="section">
        <div class="container faq-split-layout">
            <div class="faq-split-intro reveal">
                <span class="section-eyebrow">Common Questions</span>
                <h2 class="section-heading" style="max-width: 16ch;">Frequently Asked Questions</h2>
                <p class="section-lead" style="margin-bottom: 1.5rem;">
                    Find answers to common questions about our software development, custom ERP systems, and support process.
                </p>

                <div class="faq-support-note">
                    <div class="faq-support-text">
                        <strong>Still have a specific question?</strong>
                        <span>Talk directly with our engineering team about your requirements.</span>
                    </div>
                    <a href="{{ route('contact.index') }}" class="btn btn--primary btn--sm">
                        <span>Ask a Question</span>
                        <x-icon name="arrow-right" size="15" />
                    </a>
                </div>
            </div>

            <div class="faq-editorial-list reveal" data-faq-accordion>
                @foreach ($faqs as $faq)
                    <div class="faq-item faq-editorial-item {{ $loop->first ? 'is-open' : '' }}" data-faq-item>
                        <button type="button"
                                class="faq-trigger faq-editorial-trigger"
                                data-faq-trigger
                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                aria-controls="faq-answer-{{ $loop->iteration }}">
                            <span class="faq-editorial-num">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="faq-editorial-q">{{ $faq['question'] }}</span>
                            <span class="faq-editorial-plus" aria-hidden="true"></span>
                        </button>
                        <div id="faq-answer-{{ $loop->iteration }}" class="faq-panel" data-faq-panel>
                            <div class="faq-panel-inner faq-editorial-panel-inner">
                                <p class="faq-answer">{{ $faq['answer'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 12. Call-to-Action Section --}}
    <x-cta-banner />
@endsection