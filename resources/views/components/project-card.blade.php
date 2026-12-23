@props([
    'project',
    'reversed' => false,
    'spotlight' => false,
    'indexLabel' => null,
    'headingTag' => 'h3',
    'ctaLabel' => 'View Case Study',
    'hidden' => false,
    'image' => null,
])

@php
    $mediaImage = $image !== null ? $image : $project->cover_image;
    $techStack = !empty($project->technology_stack) ? $project->technology_stack : [];
    $features = !empty($project->features) ? $project->features : [];
@endphp

<article class="project-row {{ $spotlight ? 'project-row--spotlight' : '' }} {{ $reversed ? 'project-row--reversed' : '' }} {{ $hidden ? 'is-hidden-by-filter' : '' }}"
         data-project-category="{{ $project->category?->slug }}">
    <div class="project-row-media">
        <x-device-mockup
            :image="$mediaImage"
            :alt="$project->title . ' — ' . ($project->subtitle ?? $project->category?->name)"
            :label="$project->subtitle ?? $project->title"
            :variant="$spotlight ? 'laptop' : 'browser'"
        />
    </div>

    <div class="project-row-body">
        @if ($indexLabel)
            <span class="project-index-tag">Case Study {{ $indexLabel }}</span>
        @endif

        <div class="project-meta-row">
            @if ($project->category)
                <span class="badge">{{ $project->category->name }}</span>
            @endif
            @if ($project->is_draft_entry)
                <span class="badge badge--neutral">Editable Draft Entry</span>
            @elseif ($project->client)
                <span class="badge badge--lime">{{ $project->client->name }}</span>
            @endif
            @if ($project->project_url)
                <span class="badge badge--live">Live</span>
            @endif
        </div>

        <{{ $headingTag }} class="project-title">{{ $project->title }}</{{ $headingTag }}>
        @if ($project->subtitle)
            <p class="project-subtitle">{{ $project->subtitle }}</p>
        @endif

        <p class="project-desc">{{ $project->short_description }}</p>

        @if (!empty($techStack))
            <div class="tech-stack-row" aria-label="Technology stack">
                @foreach (array_slice($techStack, 0, 5) as $tech)
                    <span class="tech-chip">{{ $tech }}</span>
                @endforeach
            </div>
        @endif

        @if (!empty($features))
            <div class="chip-list">
                @foreach (array_slice($features, 0, 4) as $feature)
                    <span class="chip">{{ $feature }}</span>
                @endforeach
            </div>
        @endif

        <div class="project-card-footer">
            <a href="{{ route('portfolio.show', $project->slug) }}" class="link-arrow">
                {{ $ctaLabel }}
                <x-icon name="arrow-right" size="16" />
            </a>
            @if ($project->project_url)
                <button type="button"
                        class="btn btn--primary btn--sm"
                        data-live-preview="{{ $project->project_url }}"
                        data-live-title="{{ $project->title }}">
                    <x-icon name="eye" size="15" />
                    Live Preview
                </button>
                <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" class="link-arrow" style="font-size: 0.85rem;">
                    Visit Site
                    <x-icon name="external-link" size="14" />
                </a>
            @endif
        </div>
    </div>
</article>
