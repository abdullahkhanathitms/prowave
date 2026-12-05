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

            {{-- Grounded Multi-Panel Software Interface Showcase --}}
            <div class="hero-showcase" aria-hidden="true">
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
    </section>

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
        </div>
    </section>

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

    {{-- Let's Work Together CTA Section --}}
    <x-cta-banner />
@endsection
