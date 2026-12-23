@extends('layouts.app')

@section('title', $project->title . ' — ' . ($project->subtitle ?? 'Case Study') . ' | ProWave Technologies')
@section('meta_description', $project->short_description)

@section('content')
    {{-- 1. Project Hero --}}
    <section class="page-hero">
        <div class="container page-hero-grid">
            <div>
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>/</span>
                    <a href="{{ route('portfolio.index') }}">Portfolio</a>
                    <span>/</span>
                    <span>{{ $project->title }}</span>
                </nav>

                <div class="project-meta-row" style="margin-bottom: 1rem;">
                    @if ($project->category)
                        <span class="badge">{{ $project->category->name }}</span>
                    @endif
                    @if ($project->is_draft_entry)
                        <span class="badge badge--neutral">Editable Draft Entry</span>
                    @elseif ($project->client)
                        <span class="badge badge--lime">Client: {{ $project->client->name }}</span>
                    @endif
                </div>

                <h1 class="page-hero-title">{{ $project->title }}</h1>
                @if ($project->subtitle)
                    <p style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; color: var(--sky-300); margin-bottom: 0.85rem;">
                        {{ $project->subtitle }}
                    </p>
                @endif
                <p class="page-hero-lead" style="margin-bottom: 1.65rem;">
                    {{ $project->short_description }}
                </p>

                <div style="display: flex; flex-wrap: wrap; gap: 0.8rem;">
                    <a href="{{ route('contact.index') }}" class="btn btn--primary">
                        Build a Similar Solution
                        <x-icon name="arrow-right" size="17" />
                    </a>
                    @if ($project->project_url)
                        <button type="button"
                                class="btn btn--glass"
                                data-live-preview="{{ $project->project_url }}"
                                data-live-title="{{ $project->title }}">
                            <x-icon name="eye" size="16" />
                            Live Preview
                        </button>
                        <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" class="btn btn--glass">
                            Visit Live Project
                            <x-icon name="external-link" size="16" />
                        </a>
                    @endif
                </div>
            </div>

            <div>
                <x-device-mockup
                    :image="$project->cover_image"
                    :alt="$project->title . ' Software Interface'"
                    :label="$project->subtitle ?? $project->title"
                    variant="laptop"
                />
            </div>
        </div>
    </section>

    {{-- 2-5. Overview, Challenge, Solution & Key Features --}}
    <section class="section">
        <div class="container detail-grid">
            <div>
                <div class="detail-card reveal">
                    <h2>Client &amp; Project Overview</h2>
                    <p>{{ $project->full_description }}</p>
                </div>

                @if ($project->business_challenge)
                    <div class="detail-card reveal">
                        <h2>Business Challenge</h2>
                        <p>{{ $project->business_challenge }}</p>
                    </div>
                @endif

                @if ($project->our_solution)
                    <div class="detail-card reveal">
                        <h2>Our Solution</h2>
                        <p>{{ $project->our_solution }}</p>
                    </div>
                @endif
            </div>

            <aside>
                @if ($project->client)
                    <div class="detail-card reveal">
                        <h2>Client Profile</h2>
                        @php
                            $clientPicture = $project->client->image ?: $project->client->logo;
                        @endphp
                        @if ($clientPicture)
                            <img src="{{ asset($clientPicture) }}" alt="{{ $project->client->name }} picture" class="client-logo-img" style="margin-bottom: 1rem;">
                        @endif
                        <p style="font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">{{ $project->client->name }}</p>
                        @if ($project->client->industry)
                            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.6rem;">Industry: {{ $project->client->industry }}</p>
                        @endif
                        @if ($project->client->description)
                            <p style="font-size: 0.9rem;">{{ $project->client->description }}</p>
                        @endif
                    </div>
                @endif

                @if (!empty($project->features))
                    <div class="detail-card reveal">
                        <h2>Key Software Features</h2>
                        <ul class="check-list">
                            @foreach ($project->features as $feature)
                                <li>
                                    <span class="check-list-icon"><x-icon name="check-circle" size="18" /></span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Technology Stack (shown only when confirmed in DB) --}}
                @if (!empty($project->technology_stack))
                    <div class="detail-card reveal">
                        <h2>Technology Stack</h2>
                        <div class="tech-stack-row" style="margin-bottom: 0;">
                            @foreach ($project->technology_stack as $tech)
                                <span class="tech-chip">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </section>

    <div class="section-horizon-line" aria-hidden="true"></div>

    {{-- 6. Software Screenshots Gallery --}}
    @php
        $gallery = !empty($project->gallery_images) ? $project->gallery_images : [$project->cover_image];
    @endphp
    <section class="section section-subtle">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-eyebrow">Interface Preview</span>
                    <h2 class="section-heading section-heading--wide">Software Screenshots Gallery.</h2>
                    <p class="section-lead">
                        Structured screens designed for daily operational clarity across desktop and tablet displays.
                    </p>
                </div>
            </div>

            <div class="gallery-grid reveal">
                @foreach ($gallery as $index => $imagePath)
                    <x-device-mockup
                        :image="$imagePath"
                        :alt="$project->title . ' Screen ' . ($index + 1)"
                        :label="$project->title . ' — Screen 0' . ($index + 1)"
                        :variant="$loop->first ? 'laptop' : 'browser'"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. Related Projects --}}
    @if ($relatedProjects->isNotEmpty())
        <x-wave-divider variant="horizon" />

        <section class="section">
            <div class="container">
                <div class="section-header reveal">
                    <div>
                        <span class="section-eyebrow">More Case Studies</span>
                        <h2 class="section-heading section-heading--wide">Related Software Projects.</h2>
                    </div>
                    <a href="{{ route('portfolio.index') }}" class="btn btn--outline">
                        Back to Portfolio
                        <x-icon name="arrow-right" size="16" />
                    </a>
                </div>

                <div class="project-showcase-list reveal">
                    @foreach ($relatedProjects as $related)
                        <x-project-card
                            :project="$related"
                            :reversed="$loop->even"
                            :indexLabel="str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)"
                            ctaLabel="View Details"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 9. Contact CTA --}}
    <x-cta-banner
        heading="Want to Build a Custom System Like {{ $project->title }}?"
        description="Discuss your business workflows with ProWave Technologies and explore how we can design a system around your needs."
        buttonText="Discuss Your Project"
    />
@endsection
