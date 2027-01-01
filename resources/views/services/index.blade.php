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
                    variant="laptop"
                />
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if ($servicesByCategory->isNotEmpty())
                <div class="filter-bar" role="group" aria-label="Filter services by discipline">
                    <button type="button"
                            class="filter-tab is-active"
                            data-service-filter="all"
                            aria-pressed="true">
                        All Capabilities
                    </button>
                    @foreach ($categoryOrder as $categoryName => $categoryDesc)
                        @if ($servicesByCategory->has($categoryName))
                            <button type="button"
                                    class="filter-tab"
                                    data-service-filter="{{ \Illuminate\Support\Str::slug($categoryName) }}"
                                    aria-pressed="false">
                                {{ $categoryName }}
                            </button>
                        @endif
                    @endforeach
                </div>

                @foreach ($categoryOrder as $categoryName => $categoryDesc)
                    @if ($servicesByCategory->has($categoryName))
                        @php
                            $items = $servicesByCategory->get($categoryName);
                            $catSlug = \Illuminate\Support\Str::slug($categoryName);
                        @endphp
                        <div id="{{ $catSlug }}" class="services-category-block reveal" data-service-category-block="{{ $catSlug }}">
                            <div class="services-category-head">
                                <div>
                                    <span class="section-eyebrow">{{ $categoryName }}</span>
                                    <h2>{{ $categoryName }}</h2>
                                    <p class="section-lead" style="max-width: 62ch;">{{ $categoryDesc }}</p>
                                </div>
                                <a href="{{ route('contact.index') }}" class="btn btn--outline btn--sm">
                                    Discuss {{ $categoryName }}
                                    <x-icon name="arrow-right" size="15" />
                                </a>
                            </div>

                            <div class="services-grid-2">
                                @foreach ($items as $service)
                                    <x-service-card
                                        :service="$service"
                                        ctaLabel="Explore Service"
                                        variant="featured"
                                    />
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            @else
                <div class="detail-card" style="text-align: center;">
                    <h3>No Services Published Yet</h3>
                    <p style="margin-top: 0.5rem;">Services added and published from the admin panel will appear here.</p>
                </div>
            @endif
        </div>
    </section>

    <x-cta-banner
        heading="Need a Tailored Combination of Software & Digital Services?"
        description="Tell us about your operational requirements and we will recommend a practical scope built around your business."
        buttonText="Discuss Your Project"
    />
@endsection
