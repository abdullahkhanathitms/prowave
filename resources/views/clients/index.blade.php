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
                        Click a client card to view associated project details and case studies. Logo assets are editable directly via the clients table and <code>public/assets/images/clients/</code>.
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
                        @if ($client->logo)
                            <img src="{{ asset($client->logo) }}" alt="{{ $client->name }} logo" class="client-logo-img" loading="lazy">
                        @else
                            <div class="client-logo-img" style="display: flex; align-items: center; justify-content: center; background: var(--bg-subtle); border: 1px dashed var(--border-strong); color: var(--text-muted); font-weight: 700; font-size: 1.15rem; letter-spacing: 0.04em;">
                                {{ collect(explode(' ', trim($client->name)))->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('') }}
                            </div>
                        @endif
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; padding-inline: 0.25rem;">
                            <span style="font-size: 0.82rem; font-weight: 700; color: var(--text-primary);">{{ $client->name }}</span>
                            <span class="badge {{ $client->is_confirmed ? 'badge--lime' : 'badge--neutral' }}">
                                {{ $client->projects->count() > 0 ? $client->projects->count() . ' Project' . ($client->projects->count() > 1 ? 's' : '') : 'Draft Entry' }}
                            </span>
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
                    <div style="display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1.35rem;">
                        <div>
                            <div class="project-meta-row" style="margin-bottom: 0.5rem;">
                                @if ($client->industry)
                                    <span class="badge">{{ $client->industry }}</span>
                                @endif
                                @if (!$client->is_confirmed)
                                    <span class="badge badge--neutral">Editable Client Entry</span>
                                @endif
                            </div>
                            <h3 style="font-size: 1.45rem; margin-bottom: 0.35rem;">{{ $client->name }}</h3>
                            @if ($client->description)
                                <p style="max-width: 65ch;">{{ $client->description }}</p>
                            @endif
                        </div>

                        @if ($client->website_url)
                            <a href="{{ $client->website_url }}" target="_blank" rel="noopener noreferrer" class="btn btn--outline btn--sm">
                                Visit Website
                                <x-icon name="external-link" size="15" />
                            </a>
                        @endif
                    </div>

                    @if ($client->projects->isNotEmpty())
                        <h4 style="font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); margin-bottom: 1rem;">
                            Associated Software Projects
                        </h4>
                        <div class="project-showcase-list">
                            @foreach ($client->projects as $project)
                                <x-project-card
                                    :project="$project"
                                    :reversed="$loop->even"
                                    :image="$client->logo ?: $project->cover_image"
                                    ctaLabel="View Project Case Study"
                                />
                            @endforeach
                        </div>
                    @else
                        @if ($client->logo)
                            <div class="project-row" style="align-items: center;">
                                <div class="project-row-media">
                                    <x-device-mockup
                                        :image="$client->logo"
                                        :alt="$client->name . ' preview'"
                                        :label="$client->name"
                                    />
                                </div>
                                <div class="project-row-body">
                                    <h4 style="font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); margin-bottom: 0.5rem;">
                                        Client Preview
                                    </h4>
                                    <p>No published software case study is linked to this client entry yet. Showing the uploaded client preview image.</p>
                                </div>
                            </div>
                        @else
                            <div style="padding: 1.25rem; border-radius: var(--radius-md); background-color: var(--bg-subtle); border: 1px solid var(--border-subtle);">
                                <p>No published software case study is linked to this client entry yet.</p>
                            </div>
                        @endif
                    @endif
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
