@extends('layouts.app')

@section('title', $service->title . ' — ProWave Technologies')
@section('meta_description', $service->short_description)

@section('content')
    <section class="page-hero">
        <div class="container page-hero-grid">
            <div>
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>/</span>
                    <a href="{{ route('services.index') }}">Services</a>
                    <span>/</span>
                    <span>{{ $service->title }}</span>
                </nav>

                <span class="section-eyebrow">{{ $service->category }}</span>
                <h1 class="page-hero-title">{{ $service->title }}</h1>
                <p class="page-hero-lead" style="margin-bottom: 1.75rem;">
                    {{ $service->full_description }}
                </p>

                <div style="display: flex; flex-wrap: wrap; gap: 0.8rem;">
                    <a href="{{ route('contact.index') }}?service={{ urlencode($service->title) }}" class="btn btn--primary">
                        Request This Service
                        <x-icon name="arrow-right" size="17" />
                    </a>
                    <a href="{{ route('portfolio.index') }}" class="btn btn--glass">
                        Explore Our Work
                    </a>
                </div>
            </div>

            <div>
                <x-device-mockup
                    :image="$service->image ?: 'assets/images/projects/erp-overview.svg'"
                    :alt="$service->title . ' Software Visual Preview'"
                    :label="$service->title"
                    variant="laptop"
                />
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container detail-grid">
            <div>
                @if (!empty($service->business_challenges))
                    <div class="detail-card reveal">
                        <h2>Business Challenges We Solve</h2>
                        <ul class="check-list">
                            @foreach ($service->business_challenges as $challenge)
                                <li>
                                    <span class="check-list-icon" style="color: var(--sky-400);">
                                        <x-icon name="alert-circle" size="18" />
                                    </span>
                                    <span>{{ $challenge }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($service->our_solution)
                    <div class="detail-card reveal">
                        <h2>Our Solution Approach</h2>
                        <p>{{ $service->our_solution }}</p>
                    </div>
                @endif

                @if (!empty($service->key_features))
                    <div class="detail-card reveal">
                        <h2>Key Features &amp; Deliverables</h2>
                        <ul class="check-list">
                            @foreach ($service->key_features as $feature)
                                <li>
                                    <span class="check-list-icon">
                                        <x-icon name="check-circle" size="18" />
                                    </span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <aside>
                @if (!empty($service->benefits))
                    <div class="detail-card reveal">
                        <h2>Key Business Benefits</h2>
                        <ul class="check-list">
                            @foreach ($service->benefits as $benefit)
                                <li>
                                    <span class="check-list-icon">
                                        <x-icon name="check-circle" size="18" />
                                    </span>
                                    <span>{{ $benefit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($siblingServices->isNotEmpty())
                    <div class="detail-card reveal">
                        <h2>More in {{ $service->category }}</h2>
                        <div style="display: grid; gap: 0.7rem;">
                            @foreach ($siblingServices as $sibling)
                                <a href="{{ route('services.show', $sibling->slug) }}" class="capability-pill-card">
                                    <span class="capability-left">
                                        <span class="capability-icon"><x-icon :name="$sibling->icon" size="17" /></span>
                                        <span class="capability-name">{{ $sibling->title }}</span>
                                    </span>
                                    <x-icon name="arrow-right" size="15" />
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="detail-card detail-card--dark reveal">
                    <h2>Start With a Free Consultation</h2>
                    <p style="margin-bottom: 1.35rem;">
                        Share your requirements for {{ strtolower($service->title) }} and receive a clear implementation plan.
                    </p>
                    <a href="{{ route('contact.index') }}?service={{ urlencode($service->title) }}" class="btn btn--accent" style="width: 100%;">
                        Discuss Your Project
                        <x-icon name="arrow-right" size="16" />
                    </a>
                </div>
            </aside>
        </div>
    </section>

    @if ($relatedProjects->isNotEmpty())
        <div class="section-horizon-line" aria-hidden="true"></div>

        <section class="section section-subtle">
            <div class="container">
                <div class="section-header reveal">
                    <div>
                        <span class="section-eyebrow">Related Portfolio</span>
                        <h2 class="section-heading section-heading--wide">Software Projects Built by ProWave.</h2>
                    </div>
                    <a href="{{ route('portfolio.index') }}" class="btn btn--outline">
                        All Projects
                        <x-icon name="arrow-right" size="16" />
                    </a>
                </div>

                <div class="project-showcase-list reveal">
                    @foreach ($relatedProjects as $project)
                        <x-project-card
                            :project="$project"
                            :reversed="$loop->even"
                            :indexLabel="str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner />
@endsection
