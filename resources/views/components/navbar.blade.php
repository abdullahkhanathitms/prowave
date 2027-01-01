@php
    $navItems = [
        ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'About Us', 'route' => 'about', 'active' => request()->routeIs('about')],
        ['label' => 'Services', 'route' => 'services.index', 'active' => request()->routeIs('services.*'), 'dropdown' => 'services'],
        ['label' => 'Portfolio', 'route' => 'portfolio.index', 'active' => request()->routeIs('portfolio.*')],
        ['label' => 'Our Team', 'route' => 'team.index', 'active' => request()->routeIs('team.*')],
        ['label' => 'Our Clients', 'route' => 'clients.index', 'active' => request()->routeIs('clients.*')],
        ['label' => 'Contact', 'route' => 'contact.index', 'active' => request()->routeIs('contact.*')],
    ];

    $dropdownServices = \App\Models\Service::query()
        ->published()
        ->orderByDesc('is_primary')
        ->ordered()
        ->take(6)
        ->get();
@endphp

<header class="site-header" data-site-header>
    <div class="container navbar">
        <a href="{{ route('home') }}" class="brand-lockup" aria-label="ProWave Technologies Home">
            <span class="brand-logo-frame">
                <img src="{{ asset('assets/images/prowave-logo.jpg') }}" alt="ProWave Technologies Logo" class="brand-logo-img" width="44" height="44">
            </span>
            <span class="brand-text">
                <span class="brand-name">ProWave</span>
                <span class="brand-sub">Technologies</span>
            </span>
        </a>

        <nav class="nav-menu" aria-label="Primary Navigation">
            @foreach ($navItems as $item)
                @if (!empty($item['dropdown']) && $dropdownServices->isNotEmpty())
                    <div class="nav-dropdown" data-nav-dropdown>
                        <div class="nav-dropdown-trigger-group">
                            <a href="{{ route($item['route']) }}"
                               class="nav-link {{ $item['active'] ? 'is-active' : '' }}"
                               @if ($item['active']) aria-current="page" @endif>
                                <span>{{ $item['label'] }}</span>
                            </a>
                            <button type="button"
                                    class="nav-dropdown-caret"
                                    data-nav-dropdown-toggle
                                    aria-expanded="false"
                                    aria-label="Expand Services menu">
                                <x-icon name="chevron-down" size="14" />
                            </button>
                        </div>

                        <div class="nav-dropdown-menu" role="menu" aria-label="ProWave Services">
                            <div class="nav-dropdown-grid">
                                @foreach ($dropdownServices as $dropService)
                                    <a href="{{ route('services.show', $dropService->slug) }}" class="nav-dropdown-item" role="menuitem">
                                        <span class="nav-dropdown-icon">
                                            <x-icon :name="$dropService->icon ?: 'code-2'" size="16" />
                                        </span>
                                        <span class="nav-dropdown-meta">
                                            <span class="nav-dropdown-title">{{ $dropService->title }}</span>
                                            <span class="nav-dropdown-desc">{{ \Illuminate\Support\Str::limit($dropService->short_description, 54) }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                            <div class="nav-dropdown-foot">
                                <a href="{{ route('services.index') }}" class="nav-dropdown-all">
                                    <span>Explore All Services</span>
                                    <x-icon name="arrow-right" size="14" />
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route($item['route']) }}"
                       class="nav-link {{ $item['active'] ? 'is-active' : '' }}"
                       @if ($item['active']) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="nav-actions">
            <button type="button" class="theme-toggle" data-theme-toggle aria-label="Switch to dark mode" aria-pressed="false" title="Toggle color theme">
                <span class="theme-icon-moon"><x-icon name="moon" size="18" /></span>
                <span class="theme-icon-sun"><x-icon name="sun" size="18" /></span>
            </button>

            <a href="{{ route('contact.index') }}" class="btn btn--primary btn--sm nav-cta-desktop">
                <span>Let's Discuss Your Project</span>
                <x-icon name="arrow-right" size="15" />
            </a>

            <button type="button" class="nav-mobile-toggle" data-mobile-toggle aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-nav-drawer">
                <x-icon name="menu" size="20" class="mobile-icon-open" />
                <x-icon name="x" size="20" class="mobile-icon-close" />
            </button>
        </div>
    </div>
</header>

<div id="mobile-nav-drawer" class="mobile-drawer" data-mobile-drawer aria-label="Mobile Navigation">
    @foreach ($navItems as $item)
        <a href="{{ route($item['route']) }}"
           class="mobile-nav-link {{ $item['active'] ? 'is-active' : '' }}"
           @if ($item['active']) aria-current="page" @endif>
            <span>{{ $item['label'] }}</span>
            <x-icon name="arrow-right" size="18" />
        </a>
    @endforeach

    <div class="mobile-drawer-footer">
        <a href="{{ route('contact.index') }}" class="btn btn--primary btn--lg" style="width: 100%;">
            <span>Let's Discuss Your Project</span>
            <x-icon name="arrow-right" size="18" />
        </a>
    </div>
</div>
