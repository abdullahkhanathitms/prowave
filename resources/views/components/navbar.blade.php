@php
    $navItems = [
        ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'About Us', 'route' => 'about', 'active' => request()->routeIs('about')],
        ['label' => 'Services', 'route' => 'services.index', 'active' => request()->routeIs('services.*')],
        ['label' => 'Portfolio', 'route' => 'portfolio.index', 'active' => request()->routeIs('portfolio.*')],
        ['label' => 'Our Team', 'route' => 'team.index', 'active' => request()->routeIs('team.*')],
        ['label' => 'Our Clients', 'route' => 'clients.index', 'active' => request()->routeIs('clients.*')],
        ['label' => 'Contact', 'route' => 'contact.index', 'active' => request()->routeIs('contact.*')],
    ];
@endphp

<header class="site-header" data-site-header>
    <div class="container navbar">
        <a href="{{ route('home') }}" class="brand-lockup" aria-label="ProWave Technologies Home">
            <span class="brand-logo-frame">
                <img src="{{ asset('assets/images/prowave-logo.jpg') }}" alt="ProWave Technologies Logo" class="brand-logo-img" width="46" height="46">
            </span>
            <span class="brand-text">
                <span class="brand-name">ProWave</span>
                <span class="brand-sub">Technologies</span>
            </span>
        </a>

        <nav class="nav-menu" aria-label="Primary Navigation">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="nav-link {{ $item['active'] ? 'is-active' : '' }}"
                   @if ($item['active']) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="nav-actions">
            <button type="button" class="theme-toggle" data-theme-toggle aria-label="Switch to dark mode" aria-pressed="false" title="Toggle color theme">
                <span class="theme-icon-moon"><x-icon name="moon" size="18" /></span>
                <span class="theme-icon-sun"><x-icon name="sun" size="18" /></span>
            </button>

            <a href="{{ route('contact.index') }}" class="btn btn--primary btn--sm nav-cta-desktop">
                Let's Discuss Your Project
            </a>

            <button type="button" class="nav-mobile-toggle" data-mobile-toggle aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-nav-drawer">
                <x-icon name="menu" size="20" />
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
            Let's Discuss Your Project
            <x-icon name="arrow-right" size="18" />
        </a>
    </div>
</div>
