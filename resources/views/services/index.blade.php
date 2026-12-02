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

    {{-- Category Quick Navigation --}}
    <section class="section" style="padding-bottom: 0;">
        <div class="container">
            <div class="filter-bar" aria-label="Service categories">
                @foreach ($categoryOrder as $categoryName => $categoryDesc)
                    <a href="#{{ \Illuminate\Support\Str::slug($categoryName) }}" class="filter-tab {{ $loop->first ? 'is-active' : '' }}">
                        {{ $categoryName }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Categorized Service Sections --}}
    @foreach ($categoryOrder as $categoryName => $categoryDesc)
        @php
            $items = $servicesByCategory->get($categoryName, collect());
        @endphp

        @if ($items->isNotEmpty())
            <section id="{{ \Illuminate\Support\Str::slug($categoryName) }}" class="section {{ $loop->even ? 'section-subtle' : '' }}">
                <div class="container">
                    <div class="section-header reveal">
                        <div>
                            <span class="section-eyebrow">Category {{ chr(64 + $loop->iteration) }}</span>
                            <h2 class="section-heading section-heading--wide">{{ $categoryName }}</h2>
                            <p class="section-lead">{{ $categoryDesc }}</p>
                        </div>
                    </div>

                    <div class="services-grid-2 reveal">
                        @foreach ($items as $service)
                            <x-service-card :service="$service" ctaLabel="Explore Service" />
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @endforeach

    <x-cta-banner
        heading="Need a Tailored Combination of Software & Digital Services?"
        description="Tell us about your operational requirements and we will recommend a practical scope built around your business."
        buttonText="Discuss Your Project"
    />
@endsection
