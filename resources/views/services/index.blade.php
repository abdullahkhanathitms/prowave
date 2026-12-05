@extends('layouts.app')

@section('title', 'Services — ProWave Technologies')
@section('meta_description', 'Explore ProWave Technologies services across custom software development, ERP, CRM, POS, HRMS, web and mobile apps, UI/UX design, digital marketing, and technical support.')

@section('content')
    <section class="page-hero">
        <div class="container page-hero-grid">
            <div>
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>/</span>
                    <span>Services</span>
                </nav>
                <span class="section-eyebrow">Our Capabilities</span>
                <h1 class="page-hero-title">Complete Digital &amp; Software Solutions for Modern Businesses.</h1>
                <p class="page-hero-lead">
                    From custom ERP platforms and operational software to web applications, interface design, and ongoing technical care—explore structured solutions engineered around your company's goals.
                </p>
            </div>

            <div>
                <x-device-mockup
                    image="assets/images/projects/memon-nimco-erp.svg"
                    alt="ProWave Business Software Solutions Preview"
                    label="ProWave Solutions · Software & Digital Systems"
                />
            </div>
        </div>
    </section>

    @php
        $allServices = $servicesByCategory->flatten(1)->values();
        $marqueeHalf = $allServices;
        if ($allServices->isNotEmpty()) {
            while ($marqueeHalf->count() < 6) {
                $marqueeHalf = $marqueeHalf->concat($allServices);
            }
        }
    @endphp

    {{-- Horizontal Marquee of All Services --}}
    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-eyebrow">What We Offer</span>
                    <h2 class="section-heading section-heading--wide">Explore Our Software &amp; Digital Services.</h2>
                    <p class="section-lead">
                        Hover over any service card to pause the marquee and explore its capabilities.
                    </p>
                </div>
            </div>
        </div>

        @if ($allServices->isNotEmpty())
            <div class="services-marquee" aria-label="Services showcase marquee">
                <div class="services-marquee-track">
                    @foreach ($marqueeHalf as $service)
                        <x-service-card :service="$service" ctaLabel="Explore Service" />
                    @endforeach
                    @foreach ($marqueeHalf as $service)
                        <x-service-card :service="$service" ctaLabel="Explore Service" />
                    @endforeach
                </div>
            </div>
        @else
            <div class="container">
                <div class="detail-card" style="text-align: center;">
                    <h3>No Services Published Yet</h3>
                    <p style="margin-top: 0.5rem;">Services added and published from the admin panel will appear here.</p>
                </div>
            </div>
        @endif
    </section>

    <x-cta-banner
        heading="Need a Tailored Combination of Software & Digital Services?"
        description="Tell us about your operational requirements and we will recommend a practical scope built around your business."
        buttonText="Discuss Your Project"
    />
@endsection
