@extends('layouts.app')

@section('title', 'Portfolio — Software & Business Systems | ProWave Technologies')
@section('meta_description', 'Discover real software systems engineered by ProWave Technologies including distribution management, garment ERP, bakery ERP, clinic management, and HRMS platforms.')

@section('content')
    <section class="page-hero">
        <div class="container page-hero-grid">
            <div>
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>/</span>
                    <span>Portfolio</span>
                </nav>
                <span class="section-eyebrow">Case Studies &amp; Software Showcase</span>
                <h1 class="page-hero-title">Real Solutions. Real Business Impact.</h1>
                <p class="page-hero-lead">
                    Discover how we transform business requirements into powerful software and digital solutions across distribution, retail, healthcare, food production, and enterprise HR.
                </p>
            </div>

            <div>
                <x-device-mockup
                    image="assets/images/projects/hilal-foods-dashboard.svg"
                    alt="ProWave Portfolio Dashboard Showcase"
                    label="ProWave Case Studies · Dynamic Software Showcase"
                    variant="laptop"
                />
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            {{-- Functional Filter Tabs (server-aware + instant JS filtering) --}}
            <div class="filter-bar" role="group" aria-label="Filter projects by category">
                <a href="{{ route('portfolio.index') }}"
                   class="filter-tab {{ $activeCategory === 'all' ? 'is-active' : '' }}"
                   data-filter-btn="all"
                   aria-pressed="{{ $activeCategory === 'all' ? 'true' : 'false' }}">
                    All Projects
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('portfolio.index', ['category' => $category->slug]) }}"
                       class="filter-tab {{ $activeCategory === $category->slug ? 'is-active' : '' }}"
                       data-filter-btn="{{ $category->slug }}"
                       aria-pressed="{{ $activeCategory === $category->slug ? 'true' : 'false' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            @php
                $visibleIndex = 0;
            @endphp
            <div class="project-showcase-list project-showcase-list--grid">
                @foreach ($projects as $project)
                    @php
                        $hiddenByInitialFilter = $activeCategory !== 'all' && $project->category?->slug !== $activeCategory;
                        $isSpotlight = false;
                        if (!$hiddenByInitialFilter) {
                            $visibleIndex++;
                            $isSpotlight = $visibleIndex === 1;
                        }
                    @endphp
                    <x-project-card
                        :project="$project"
                        :spotlight="$isSpotlight"
                        :reversed="false"
                        :hidden="$hiddenByInitialFilter"
                        :indexLabel="str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)"
                        headingTag="h2"
                        ctaLabel="View Case Study"
                    />
                @endforeach
            </div>

            <div class="detail-card" data-portfolio-empty {{ $visibleIndex > 0 ? 'hidden' : '' }} style="text-align: center; margin-top: 2rem;">
                <h3>No Projects Found in This Category</h3>
                <p style="margin-top: 0.5rem;">Try selecting another category filter or view all projects.</p>
            </div>
        </div>
    </section>

    <x-cta-banner
        heading="Planning a Custom Business System Like These?"
        description="Tell us about your operations and let ProWave Technologies build a reliable software platform tailored to your workflow."
        buttonText="Start Your Project"
    />
@endsection
