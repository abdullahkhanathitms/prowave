@props(['member'])

@if (!$member->show_details && $member->image_url)
    <article class="team-card team-card--poster" data-team-card data-department="{{ strtolower((string) $member->department) }}">
        <button type="button"
                class="team-poster-trigger"
                data-team-lightbox="{{ $member->image_url }}"
                data-team-title="{{ $member->display_name }}"
                aria-label="View {{ $member->display_name }}">
            <div class="team-poster-media">
                <img src="{{ $member->image_url }}"
                     alt="{{ $member->display_name }}"
                     class="team-poster-img"
                     loading="lazy"
                     decoding="async">
                <span class="team-poster-zoom" aria-hidden="true">
                    <x-icon name="eye" size="15" />
                    <span>View</span>
                </span>
            </div>
        </button>
    </article>
@else
    <article class="team-card" data-team-card data-department="{{ strtolower((string) $member->department) }}">
        <div class="team-card-media">
            @if ($member->image_url)
                <img src="{{ $member->image_url }}"
                     alt="{{ $member->display_name }}@if($member->role) — {{ $member->role }}@endif"
                     class="team-card-img"
                     loading="lazy"
                     decoding="async">
            @else
                <div class="team-card-avatar" aria-hidden="true">
                    <span>{{ $member->initials }}</span>
                </div>
            @endif

            @if ($member->department)
                <span class="team-dept-badge">{{ $member->department }}</span>
            @endif
        </div>

        <div class="team-card-body">
            <div class="team-card-head">
                @if ($member->role)
                    <span class="team-role-pill">{{ $member->role }}</span>
                @endif
                @if ($member->name)
                    <h3 class="team-name">{{ $member->name }}</h3>
                @endif
            </div>

            @if ($member->bio)
                <p class="team-bio">{{ $member->bio }}</p>
            @endif

            @if (!empty($member->skills))
                <div class="team-skills" aria-label="Skills">
                    @foreach (array_slice($member->skills, 0, 4) as $skill)
                        <span class="team-skill-tag">{{ $skill }}</span>
                    @endforeach
                </div>
            @endif

            @if ($member->linkedin_url || $member->github_url || $member->portfolio_url || $member->email)
                <div class="team-socials">
                    @if ($member->linkedin_url)
                        <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="team-social-btn" aria-label="{{ $member->display_name }} on LinkedIn" title="LinkedIn">
                            <x-icon name="linkedin" size="16" />
                        </a>
                    @endif
                    @if ($member->github_url)
                        <a href="{{ $member->github_url }}" target="_blank" rel="noopener noreferrer" class="team-social-btn" aria-label="{{ $member->display_name }} on GitHub" title="GitHub">
                            <x-icon name="github" size="16" />
                        </a>
                    @endif
                    @if ($member->portfolio_url)
                        <a href="{{ $member->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="team-social-btn" aria-label="{{ $member->display_name }} Website" title="Website">
                            <x-icon name="external-link" size="16" />
                        </a>
                    @endif
                    @if ($member->email)
                        <a href="mailto:{{ $member->email }}" class="team-social-btn" aria-label="Email {{ $member->display_name }}" title="Email">
                            <x-icon name="mail" size="16" />
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </article>
@endif
