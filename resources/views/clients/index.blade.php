@extends('layouts.app')

@section('title', 'Our Clients — ProWave Technologies')
@section('meta_description', 'Organizations across distribution, retail, food and bakery, and healthcare partnering with ProWave Technologies for custom business software.')

@section('content')
    <section class="page-hero">
        <div class="container page-hero-grid">
            <div>
                <nav class="breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>/</span>
                    <span>Our Clients</span>
                </nav>
                <span class="section-eyebrow">Client Directory</span>
                <h1 class="page-hero-title">Trusted Partnerships. Meaningful Results.</h1>
                <p class="page-hero-lead">
                    We work closely with commercial enterprises, retailers, distributors, and clinics to build dependable software tailored to their daily operations. Select any client below to inspect associated software systems.
                </p>
            </div>

            <div>
                <x-device-mockup
                    image="assets/images/projects/clinic-management-dashboard.svg"
                    alt="ProWave Client Software Systems Overview"
                    label="ProWave Client Deployments"
                    variant="laptop"
                />
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <span class="section-eyebrow">Client Portfolio</span>
                    <h2 class="section-heading section-heading--wide">Client Organizations &amp; Associated Systems.</h2>
                    <p class="section-lead">
                        Click a client card to view details and associated software projects managed through ProWave Technologies.
                    </p>
                </div>
            </div>

            <div class="clients-logo-grid reveal">
                @foreach ($clients as $client)
                    <button type="button"
                            id="client-{{ $client->slug }}"
                            class="client-logo-card {{ $loop->first ? 'is-selected' : '' }}"
                            data-client-trigger="{{ $client->slug }}"
                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                            aria-controls="client-panel-{{ $client->slug }}">
                        @php
                            $clientCardImage = $client->image ?: $client->logo;
                        @endphp
                        @if ($clientCardImage)
                            <img src="{{ asset($clientCardImage) }}" alt="{{ $client->name }} picture" class="client-logo-img" loading="lazy">
                        @else
                            <div class="client-logo-img" style="display: flex; align-items: center; justify-content: center; background: var(--bg-subtle); color: var(--navy-900); font-weight: 800; font-size: 1.25rem; letter-spacing: 0.04em;">
                                {{ collect(explode(' ', trim($client->name)))->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('') }}
                            </div>
                        @endif
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; padding-inline: 0.25rem;">
                            <span style="font-size: 0.9rem; font-weight: 700; color: var(--text-primary);">{{ $client->name }}</span>
                            @if ($client->industry)
                                <span class="badge {{ $client->is_confirmed ? 'badge--lime' : 'badge--neutral' }}" style="flex-shrink: 0;">
                                    {{ \Illuminate\Support\Str::limit($client->industry, 18) }}
                                </span>
                            @elseif ($client->is_confirmed)
                                <span class="badge badge--lime" style="flex-shrink: 0;">Client</span>
                            @endif
                        </div>
                    </button>
                @endforeach
            </div>

            {{-- Interactive Client Associated Projects Panel --}}
            @foreach ($clients as $client)
                <div id="client-panel-{{ $client->slug }}"
                     class="client-detail-drawer"
                     data-client-panel="{{ $client->slug }}"
                     @if (!$loop->first) hidden @endif>
                    <div class="project-row project-row--spotlight">
                        <div class="project-row-media">
                            <x-device-mockup
                                :image="$client->image ?: ($client->logo ?? '')"
                                :alt="$client->name . ' preview'"
                                :label="$client->name"
                            />
                        </div>

                        <div class="project-row-body">
                            <div class="project-meta-row" style="margin-bottom: 0.7rem;">
                                @if ($client->industry)
                                    <span class="badge">{{ $client->industry }}</span>
                                @endif
                                @if ($client->is_confirmed)
                                    <span class="badge badge--lime">Client</span>
                                @endif
                            </div>

                            <h3 class="project-title">{{ $client->name }}</h3>

                            @if ($client->description)
                                <p class="project-desc">{{ $client->description }}</p>
                            @endif

                            @if ($client->projects->isNotEmpty())
                                <div class="chip-list">
                                    @foreach ($client->projects as $associatedProject)
                                        <a href="{{ route('portfolio.show', $associatedProject->slug) }}" class="tech-chip">
                                            {{ $associatedProject->title }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            @if ($client->website_url || $client->projects->isNotEmpty())
                                <div class="project-card-footer">
                                    @if ($client->projects->isNotEmpty())
                                        <a href="{{ route('portfolio.show', $client->projects->first()->slug) }}" class="link-arrow">
                                            View Case Study
                                            <x-icon name="arrow-right" size="16" />
                                        </a>
                                    @endif
                                    @if ($client->website_url)
                                        <a href="{{ $client->website_url }}" target="_blank" rel="noopener noreferrer" class="btn btn--outline btn--sm">
                                            Visit Website
                                            <x-icon name="external-link" size="15" />
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <x-cta-banner
        heading="Looking for a Dedicated Software Engineering Partner?"
        description="Reach out to discuss custom business software, ERP platforms, or web applications tailored to your company."
        buttonText="Let's Talk"
    />
@endsection
