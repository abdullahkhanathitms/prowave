@extends('layouts.app')

@section('title', 'About Us — ProWave Technologies')
@section('meta_description', 'Learn about ProWave Technologies, a software development company focused on custom business software, ERP platforms, and practical business automation.')

@section('content')
    {{-- 1. About Hero --}}
    <section class="page-hero">
        <div class="container page-hero-grid">
            <div>
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>/</span>
                    <span>About Us</span>
                </nav>
                <span class="section-eyebrow">About ProWave Technologies</span>
                <h1 class="page-hero-title">Building Technology That Creates Real Impact.</h1>
                <p class="page-hero-lead">
                    ProWave Technologies is a software engineering and IT solutions company dedicated to building reliable business management systems, custom enterprise applications, and digital platforms for modern organizations.
                </p>
            </div>

            <div>
                <x-device-mockup
                    image="assets/images/projects/wijdan-erp-dashboard.svg"
                    alt="ProWave Technologies Software Architecture Preview"
                    label="ProWave Engineering · Business Automation"
                    variant="laptop"
                />
            </div>
        </div>
    </section>

    {{-- 2. Company Introduction --}}
    <section class="section">
        <div class="container split-grid">
            <div class="reveal">
                <span class="section-eyebrow">Who We Are</span>
                <h2 class="section-heading">Practical Software Engineering for Real-World Operations.</h2>
                <p style="margin-bottom: 1rem;">
                    Many businesses outgrow spreadsheets and disconnected off-the-shelf tools long before they realize how much time manual reconciliation costs every week. ProWave Technologies exists to bridge that gap with structured, dependable software built around each client's actual workflow.
                </p>
                <p>
                    From FMCG distribution networks and multi-warehouse apparel stores to bakery production units and medical clinics, our focus remains consistent: design clean relational systems that simplify daily operations, protect financial accuracy, and scale smoothly with business growth.
                </p>
            </div>

            <div class="reveal">
                <div class="detail-card" style="margin-bottom: 0;">
                    <h3 style="font-size: 1.22rem; margin-bottom: 1rem;">What Defines Our Engineering Work</h3>
                    <ul class="check-list">
                        <li>
                            <span class="check-list-icon"><x-icon name="check-circle" size="18" /></span>
                            <span><strong>Domain-aligned architecture:</strong> Systems modeled directly around your inventory, billing, HR, and ledger rules.</span>
                        </li>
                        <li>
                            <span class="check-list-icon"><x-icon name="check-circle" size="18" /></span>
                            <span><strong>Structured data integrity:</strong> Relational MySQL databases built for accurate audit trails and fast reporting.</span>
                        </li>
                        <li>
                            <span class="check-list-icon"><x-icon name="check-circle" size="18" /></span>
                            <span><strong>Usability for daily operators:</strong> Clean interfaces designed so store teams, bookers, and managers work efficiently.</span>
                        </li>
                        <li>
                            <span class="check-list-icon"><x-icon name="check-circle" size="18" /></span>
                            <span><strong>Dedicated continuity:</strong> Ongoing maintenance, technical support, and feature growth after deployment.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <div class="section-horizon-line" aria-hidden="true"></div>

    {{-- 3. Mission & Vision --}}
    <section class="section section-subtle">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">Purpose &amp; Direction</span>
                <h2 class="section-heading section-heading--wide">Our Mission &amp; Vision.</h2>
            </div>

            <div class="grid-2 reveal">
                <article class="service-card service-card--featured">
                    <div class="service-card-upper">
                        <div class="service-card-title-wrap">
                            <span class="service-badge">Purpose</span>
                            <h2 class="service-title">
                                <span class="service-title-lead">Our</span> <span class="service-title-rest">Mission</span>
                            </h2>
                        </div>
                        <span class="service-icon-box" aria-hidden="true">
                            <x-icon name="target" size="22" />
                        </span>
                    </div>
                    <div class="service-card-horizon" aria-hidden="true"></div>
                    <div class="service-card-lower">
                        <p class="service-desc" style="margin-bottom: 0;">
                            To empower businesses with reliable, custom-engineered software and automation systems that eliminate operational friction, strengthen financial visibility, and support sustainable day-to-day execution.
                        </p>
                    </div>
                </article>

                <article class="service-card service-card--featured">
                    <div class="service-card-upper">
                        <div class="service-card-title-wrap">
                            <span class="service-badge">Long-Term Focus</span>
                            <h2 class="service-title">
                                <span class="service-title-lead">Our</span> <span class="service-title-rest">Vision</span>
                            </h2>
                        </div>
                        <span class="service-icon-box" aria-hidden="true">
                            <x-icon name="eye" size="22" />
                        </span>
                    </div>
                    <div class="service-card-horizon" aria-hidden="true"></div>
                    <div class="service-card-lower">
                        <p class="service-desc" style="margin-bottom: 0;">
                            To be a trusted long-term technology partner for growing enterprises—recognized for engineering clarity, dependable business software, and solutions that turn complex operations into structured digital workflows.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <x-wave-divider variant="horizon" />

    {{-- 4. Our Core Values --}}
    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-eyebrow">Our Core Values</span>
                    <h2 class="section-heading section-heading--wide">Principles Guiding Every Project We Deliver.</h2>
                </div>
            </div>

            @php
                $values = [
                    ['icon' => 'sparkles', 'title' => 'Innovation', 'desc' => 'Applying modern software engineering practices to solve practical business bottlenecks cleanly.'],
                    ['icon' => 'shield-check', 'title' => 'Quality', 'desc' => 'Disciplined database design, thorough testing, and clean interfaces built for daily dependability.'],
                    ['icon' => 'eye', 'title' => 'Transparency', 'desc' => 'Clear project milestones, honest scope communication, and straightforward collaboration.'],
                    ['icon' => 'users', 'title' => 'Client Success', 'desc' => 'Measuring our work by how smoothly your team operates once the software goes live.'],
                    ['icon' => 'layers', 'title' => 'Continuous Improvement', 'desc' => 'Refining performance, security, and usability as your business evolves over time.'],
                ];
            @endphp

            <div class="industries-grid reveal">
                @foreach ($values as $value)
                    <article class="feature-card">
                        <span class="feature-card-icon"><x-icon :name="$value['icon']" size="20" /></span>
                        <h3>{{ $value['title'] }}</h3>
                        <p>{{ $value['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-wave-divider variant="horizon" />

    {{-- 5. Why ProWave --}}
    <section class="section section--deep">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-eyebrow">Why ProWave</span>
                    <h2 class="section-heading section-heading--wide">Engineered for Reliability, Backed by Partnership.</h2>
                </div>
            </div>

            <div class="feature-quad reveal">
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="code-2" size="20" /></span>
                    <h3>Custom Solutions</h3>
                    <p>Software tailored directly to your workflows instead of forcing teams into rigid generic modules.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="briefcase" size="20" /></span>
                    <h3>Practical Business Understanding</h3>
                    <p>Experience translating distribution, inventory, clinic, and retail accounting rules into clean code.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="layers" size="20" /></span>
                    <h3>Professional Development</h3>
                    <p>Structured MVC architecture, secure validation, and maintainable relational databases.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-card-icon"><x-icon name="headphones" size="20" /></span>
                    <h3>Ongoing Support</h3>
                    <p>Dependable post-deployment maintenance, training, and system enhancements when needed.</p>
                </article>
            </div>
        </div>
    </section>

    <div class="section-horizon-line" aria-hidden="true"></div>

    {{-- 6. Our Development Process --}}
    <section class="section section-subtle">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">Development Process</span>
                <h2 class="section-heading section-heading--wide">Structured Delivery From Discovery to Deployment.</h2>
            </div>

            @php
                $aboutSteps = [
                    ['num' => '01', 'title' => 'Requirements', 'desc' => 'Document business rules, user roles, edge cases, and reporting needs.'],
                    ['num' => '02', 'title' => 'Planning', 'desc' => 'Define architecture, database schema, module milestones, and delivery plan.'],
                    ['num' => '03', 'title' => 'Design', 'desc' => 'Structure intuitive dashboard layouts and clear operator workflows.'],
                    ['num' => '04', 'title' => 'Development', 'desc' => 'Implement application modules with clean, modular, secure code.'],
                    ['num' => '05', 'title' => 'Testing', 'desc' => 'Validate calculations, permissions, responsiveness, and data accuracy.'],
                    ['num' => '06', 'title' => 'Deployment', 'desc' => 'Release smoothly into production with training and ongoing technical care.'],
                ];
            @endphp

            <div class="process-timeline process-timeline--six reveal">
                @foreach ($aboutSteps as $step)
                    <div class="process-step">
                        <div class="process-node">{{ $step['num'] }}</div>
                        <div class="process-step-card">
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-wave-divider variant="horizon" />

    {{-- 7. Meet Our Team --}}
    @if ($teamMembers->isNotEmpty())
        <section class="section team-showcase-section">
            <div class="container">
                <div class="section-header section-header--center reveal">
                    <span class="section-eyebrow">Meet Our Team</span>
                    <h2 class="section-heading section-heading--wide">Engineers &amp; Designers Behind ProWave.</h2>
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

    {{-- 8. CTA Section --}}
    <x-cta-banner
        heading="Ready to Modernize Your Business Operations?"
        description="Share your requirements with our engineering team and explore a practical software roadmap built around your organization."
        buttonText="Let's Discuss Your Project"
    />
@endsection
