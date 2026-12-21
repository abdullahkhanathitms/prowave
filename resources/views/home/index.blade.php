@extends('layouts.app')

@section('title', 'ProWave Technologies — Custom Software, ERP & Digital Solutions')
@section('meta_description', 'ProWave Technologies is a software development company building custom business management systems, ERP platforms, web applications, and digital solutions.')

@section('content')
    {{-- Hero Banner (Catalis-inspired framed composition) --}}
    <section class="hero-shell" aria-label="ProWave Technologies Overview">
        <div class="hero-canvas">
            <div class="hero-orbits" aria-hidden="true">
                <span class="hero-orbit hero-orbit--1"></span>
                <span class="hero-orbit hero-orbit--2"></span>
                <span class="hero-orbit hero-orbit--3"></span>
            </div>

            <div class="hero-content">
                <span class="hero-pill">
                    <span class="hero-pill-dot" aria-hidden="true"></span>
                    <span>Your Vision. Our Technology.</span>
                </span>

                <h1 class="hero-title">
                    Technology That Moves Your Business <span class="hero-title-accent">Forward.</span>
                </h1>

                <p class="hero-subtitle">
                    We build powerful software, intelligent business management systems and digital experiences that help businesses operate smarter, grow faster and stay ahead.
                </p>

                <div class="hero-cta-row">
                    <a href="{{ route('portfolio.index') }}" class="btn btn--white btn--lg">
                        Explore Our Work
                        <x-icon name="arrow-right" size="18" />
                    </a>
                    <a href="{{ route('contact.index') }}" class="btn btn--ghost-light btn--lg">
                        Let's Talk
                    </a>
                </div>
            </div>

            {{-- Animated Customer Reviews Marquee --}}
            @php
                $heroReviews = [
                    [
                        'name' => 'Tariq Mahmood',
                        'initials' => 'TM',
                        'role' => 'Managing Director · Al-Madina Traders',
                        'rating' => '5.0',
                        'module' => 'Enterprise ERP',
                        'accent' => 'cyan',
                        'review' => 'ProWave replaced our manual ledgers with a unified ERP. Daily stock, invoicing, and P&L visibility are now effortless across all branches.',
                    ],
                    [
                        'name' => 'Dr. Ayesha Siddiqui',
                        'initials' => 'AS',
                        'role' => 'Medical Director · CarePlus Clinic',
                        'rating' => '5.0',
                        'module' => 'Clinic & Stock',
                        'accent' => 'lime',
                        'review' => 'Patient queues, prescriptions, and pharmacy batch expiry tracking run smoothly in one place. Our front-desk turnaround time dropped in half.',
                    ],
                    [
                        'name' => 'Bilal Qureshi',
                        'initials' => 'BQ',
                        'role' => 'Operations Head · Metro FMCG Distribution',
                        'rating' => '5.0',
                        'module' => 'Order Booker',
                        'accent' => 'cyan',
                        'review' => 'Our field order bookers sync routes and shop recoveries in real time. Zero missed invoices and complete control over credit limits.',
                    ],
                    [
                        'name' => 'Usman Farooq',
                        'initials' => 'UF',
                        'role' => 'Founder · BakeHouse & Mart',
                        'rating' => '4.9',
                        'module' => 'POS & Inventory',
                        'accent' => 'amber',
                        'review' => 'Fast billing at the counter even during peak hours, with automatic raw-material deduction and clear daily profit reports.',
                    ],
                    [
                        'name' => 'Sanaullah Khan',
                        'initials' => 'SK',
                        'role' => 'Finance Lead · Horizon Logistics',
                        'rating' => '5.0',
                        'module' => 'HR & Payroll',
                        'accent' => 'lime',
                        'review' => 'Attendance, shift allowances, and monthly payroll used to take days. Now everything reconciles accurately in just a few clicks.',
                    ],
                    [
                        'name' => 'Hina Raza',
                        'initials' => 'HR',
                        'role' => 'CEO · Vertex Retail Group',
                        'rating' => '5.0',
                        'module' => 'Custom Web App',
                        'accent' => 'cyan',
                        'review' => 'Their engineering team understood our exact workflow from day one. Reliable post-launch support and rock-solid system performance.',
                    ],
                ];
            @endphp

            <div class="hero-reviews-band" aria-label="Customer Reviews">
                <div class="hero-reviews-marquee">
                    <div class="hero-reviews-track">
                        @for ($loopPass = 0; $loopPass < 2; $loopPass++)
                            @foreach ($heroReviews as $review)
                                <article class="hero-review-card hero-review-card--{{ $review['accent'] }}" @if ($loopPass === 1) aria-hidden="true" @endif>
                                    <div class="hero-review-card-top">
                                        <div class="hero-review-author-wrap">
                                            <span class="hero-review-avatar">{{ $review['initials'] }}</span>
                                            <div class="hero-review-author-info">
                                                <div class="hero-review-name">
                                                    <span>{{ $review['name'] }}</span>
                                                    <span class="hero-review-verified" title="Verified Client">
                                                        <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                    </span>
                                                </div>
                                                <div class="hero-review-role">{{ $review['role'] }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <p class="hero-review-text">“{{ $review['review'] }}”</p>

                                    <div class="hero-review-footer">
                                        <span class="hero-review-module">{{ $review['module'] }}</span>
                                        <span class="hero-review-quote-mark" aria-hidden="true">”</span>
                                    </div>
                                </article>
                            @endforeach
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-wave-divider color="rgba(255, 255, 255, 0.14)" />

    {{-- Trusted Clients & Partners Logo Showcase (managed from Admin → Clients) --}}
    @if ($clients->isNotEmpty())
        <section class="trusted-clients-section" aria-label="Trusted Clients and Partners">
            <div class="container">
                <div class="trusted-clients-header reveal">
                    <span class="trusted-clients-eyebrow">Trusted Clients &amp; Partners</span>
                </div>

                <div class="trusted-clients-grid reveal">
                    @foreach ($clients as $client)
                        <a href="{{ $client->website_url ?: route('clients.index') . '#client-' . $client->slug }}"
                           @if ($client->website_url) target="_blank" rel="noopener noreferrer" @endif
                           class="trusted-client-tile"
                           title="{{ $client->name }}"
                           aria-label="{{ $client->name }}">
                            <img src="{{ asset($client->logo) }}"
                                 alt="{{ $client->name }} logo"
                                 class="trusted-client-logo"
                                 loading="lazy">
                        </a>
                    @endforeach
                </div>

                <div class="trusted-clients-footer reveal">
                    <a href="{{ route('clients.index') }}" class="link-arrow">
                        View All Clients
                        <x-icon name="arrow-right" size="15" />
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Trust / Company Introduction --}}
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

    <x-wave-divider color="rgba(14, 165, 233, 0.14)" />

    {{-- Services Overview (Consistent 2x2 Grid — 4 Core Cards) --}}
    <section class="section section-subtle">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-eyebrow">What We Build</span>
                    <h2 class="section-heading section-heading--wide">Technology Solutions Built Around Your Business.</h2>
                    <p class="section-lead">
                        Software engineering sits at the core of everything we deliver—building dependable business systems, web applications, and mobile tools.
                    </p>
                </div>
                <a href="{{ route('services.index') }}" class="btn btn--outline">
                    Explore All Services
                    <x-icon name="arrow-right" size="16" />
                </a>
            </div>

            <div class="services-marquee" aria-label="Our Services">
                <div class="services-marquee-track">
                    @foreach ($primaryServices as $service)
                        <x-service-card :service="$service" />
                    @endforeach
                    @foreach ($primaryServices as $service)
                        <x-service-card :service="$service" />
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-wave-divider color="rgba(99, 102, 241, 0.12)" />

    {{-- Featured Software Projects (Alternating Image & Content Rows) --}}
    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-eyebrow">Featured Work</span>
                    <h2 class="section-heading section-heading--wide">Software That Solves Real Business Challenges.</h2>
                    <p class="section-lead">
                        Explore the digital solutions we've developed to simplify operations, improve productivity and support business growth.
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
                        :reversed="$loop->even"
                        ctaLabel="View Case Study"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why Choose ProWave --}}
    <section class="section section-subtle">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">Why Choose ProWave</span>
                <h2 class="section-heading section-heading--wide">More Than Development. We Build Solutions That Work.</h2>
                <p class="section-lead">
                    Great software is measured by how reliably it simplifies daily work for your staff and gives leadership clear visibility.
                </p>
            </div>

            <div class="feature-quad reveal">
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="target" size="22" /></span>
                    <h3>Business-Focused Development</h3>
                    <p>Every feature is designed around practical operational workflows, financial accuracy, and staff usability—not unnecessary complexity.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="code-2" size="22" /></span>
                    <h3>Custom-Built Solutions</h3>
                    <p>We engineer tailored systems that match your industry rules, reporting formats, and approval structures instead of forcing rigid templates.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="headphones" size="22" /></span>
                    <h3>Reliable Technical Support</h3>
                    <p>From onboarding and data structure to ongoing updates and issue resolution, our engineering team stays available after launch.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="shield-check" size="22" /></span>
                    <h3>Long-Term Client Partnerships</h3>
                    <p>We work as a dependable technology partner, continuously enhancing your software as your branches, teams, and product lines expand.</p>
                </article>
            </div>

            {{-- Relocated Multi-Panel Software Interface Showcase --}}
            <div class="platform-showcase-frame reveal" aria-hidden="true">
                <div class="hero-showcase">
                    {{-- Left Tilted Panel: Distribution Order Booking --}}
                    <div class="hero-panel hero-panel--left">
                        <div class="hero-panel-bar">
                            <span class="hero-panel-dots"><span></span><span></span><span></span></span>
                            <span class="hero-panel-tag">Order Booker</span>
                        </div>
                        <div class="hero-panel-body">
                            <div class="hero-ui-title">Route &amp; Recovery</div>
                            <div class="hero-ui-sub">Distributor &amp; shop balances</div>
                            <div class="hero-ui-rows">
                                <div class="hero-ui-row">
                                    <span>Zone North-A</span>
                                    <span class="status-pill status-pill--lime">Synced</span>
                                </div>
                                <div class="hero-ui-row">
                                    <span>Shop Ledgers</span>
                                    <span class="status-pill">Active</span>
                                </div>
                                <div class="hero-ui-row">
                                    <span>Recovery Queue</span>
                                    <span class="status-pill status-pill--lime">Updated</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Center Primary Panel: Enterprise ERP Control --}}
                    <div class="hero-panel hero-panel--center">
                        <div class="hero-panel-bar">
                            <span class="hero-panel-dots"><span></span><span></span><span></span></span>
                            <span class="hero-panel-tag">ProWave Business Management Suite</span>
                        </div>
                        <div class="hero-panel-body">
                            <div class="hero-ui-title">Enterprise Operations Overview</div>
                            <div class="hero-ui-sub">Inventory, invoicing, payroll &amp; financial ledgers unified in one system</div>

                            <div class="hero-ui-grid">
                                <div class="hero-ui-tile">
                                    <div class="hero-ui-tile-label">ERP Core</div>
                                    <div class="hero-ui-tile-val">Accounts &amp; P&amp;L</div>
                                </div>
                                <div class="hero-ui-tile">
                                    <div class="hero-ui-tile-label">Stock Control</div>
                                    <div class="hero-ui-tile-val">Multi-Warehouse</div>
                                </div>
                                <div class="hero-ui-tile">
                                    <div class="hero-ui-tile-label">Workforce</div>
                                    <div class="hero-ui-tile-val">HR &amp; Payroll</div>
                                </div>
                            </div>

                            <div class="hero-bars">
                                <span class="hero-bar hero-bar--navy" style="height: 46%;"></span>
                                <span class="hero-bar" style="height: 64%;"></span>
                                <span class="hero-bar hero-bar--navy" style="height: 55%;"></span>
                                <span class="hero-bar" style="height: 78%;"></span>
                                <span class="hero-bar hero-bar--navy" style="height: 70%;"></span>
                                <span class="hero-bar hero-bar--lime" style="height: 92%;"></span>
                                <span class="hero-bar" style="height: 84%;"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Right Tilted Panel: Clinic & Inventory Control --}}
                    <div class="hero-panel hero-panel--right">
                        <div class="hero-panel-bar">
                            <span class="hero-panel-dots"><span></span><span></span><span></span></span>
                            <span class="hero-panel-tag">Clinic &amp; Stock</span>
                        </div>
                        <div class="hero-panel-body">
                            <div class="hero-ui-title">Workflow Queue</div>
                            <div class="hero-ui-sub">Patient visits &amp; pharmacy stock</div>
                            <div class="hero-ui-rows">
                                <div class="hero-ui-row">
                                    <span>Patient Records</span>
                                    <span class="status-pill">Indexed</span>
                                </div>
                                <div class="hero-ui-row">
                                    <span>Batch &amp; Expiry</span>
                                    <span class="status-pill status-pill--lime">Verified</span>
                                </div>
                                <div class="hero-ui-row">
                                    <span>Purchase Reports</span>
                                    <span class="status-pill">Ready</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Meet Our Team --}}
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
                        Meet Full Team
                        <x-icon name="arrow-right" size="16" />
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Testimonials (Editable Placeholders) --}}
    <section class="section">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">Client Feedback</span>
                <h2 class="section-heading section-heading--wide">What Our Clients Say</h2>
                <p class="section-lead">
                    Building lasting partnerships through reliable technology and meaningful solutions.
                </p>
            </div>

            <div class="testimonials-grid reveal">
                @foreach ($testimonials as $testimonial)
                    <article class="testimonial-card">
                        <div>
                            <div class="testimonial-head" style="margin-bottom: 1.15rem;">
                                <span class="testimonial-quote-icon">
                                    <x-icon name="quote" size="18" />
                                </span>
                                <span class="badge badge--neutral">{{ $testimonial['tag'] }}</span>
                            </div>
                            <p class="testimonial-quote">{{ $testimonial['quote'] }}</p>
                        </div>

                        <div class="testimonial-footer">
                            <span class="testimonial-author">{{ $testimonial['author'] }}</span>
                            <span class="testimonial-org">{{ $testimonial['organization'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Frequently Asked Questions --}}
    <section class="section section-subtle">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">Common Questions</span>
                <h2 class="section-heading section-heading--wide">Frequently Asked Questions</h2>
                <p class="section-lead">
                    Find answers to common questions about our software development and digital solutions.
                </p>
            </div>

            <div class="faq-list reveal" data-faq-accordion>
                @foreach ($faqs as $faq)
                    <div class="faq-item {{ $loop->first ? 'is-open' : '' }}" data-faq-item>
                        <button type="button"
                                class="faq-trigger"
                                data-faq-trigger
                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                aria-controls="faq-answer-{{ $loop->iteration }}">
                            <span>{{ $faq['question'] }}</span>
                            <span class="faq-chevron" aria-hidden="true">
                                <x-icon name="chevron-down" size="18" />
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

    <x-wave-divider color="rgba(99, 102, 241, 0.12)" />

    {{-- Let's Work Together CTA Section --}}
    <x-cta-banner />
@endsection
