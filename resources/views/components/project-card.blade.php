@props([
    'project',
    'reversed' => false,
    'headingTag' => 'h3',
    'ctaLabel' => 'View Case Study',
    'hidden' => false,
    'image' => null,
])

<article class="project-row {{ $reversed ? 'project-row--reversed' : '' }} {{ $hidden ? 'is-hidden-by-filter' : '' }}"
         data-project-category="{{ $project->category?->slug }}">
    <div class="project-row-media">
        <x-device-mockup
            :image="$image ?: ($project->cover_image ?: $project->client?->logo)"
            :alt="$project->title . ' — ' . ($project->subtitle ?? $project->category?->name)"
            :label="$project->subtitle ?? $project->title"
        />
    </div>

    <div class="project-row-body">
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
                <span class="badge badge--live">● Live</span>
            @endif
        </div>

        <{{ $headingTag }} class="project-title">{{ $project->title }}</{{ $headingTag }}>
        @if ($project->subtitle)
            <p class="project-subtitle">{{ $project->subtitle }}</p>
        @endif

        <p class="project-desc">{{ $project->short_description }}</p>

        @if (!empty($project->features))
            <div class="chip-list">
                @foreach (array_slice($project->features, 0, 5) as $feature)
                    <span class="chip">{{ $feature }}</span>
                @endforeach
            </div>
        @endif

        <div class="project-card-footer" style="display: flex; align-items: center; gap: 0.9rem; flex-wrap: wrap;">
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
