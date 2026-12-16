<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') — ProWave Technologies</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('assets/images/prowave-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('prowave-theme');
                if (saved === 'dark' || saved === 'light') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>
    @php
        $newInquiryCount = \App\Models\ContactInquiry::query()->where('status', 'new')->count();
        $userName = auth()->user()->name ?? 'Admin';
        $initials = collect(explode(' ', $userName))->filter()->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
    @endphp
    <div class="adm-backdrop" id="admBackdrop" onclick="toggleAdminSidebar(false)"></div>

    <div class="adm-shell">
        <aside class="adm-sidebar" id="admSidebar">
            <a href="{{ route('admin.dashboard') }}" class="adm-brand">
                <img src="{{ asset('assets/images/prowave-logo.jpg') }}" alt="ProWave Logo">
                <span>
                    <span class="adm-brand-title">ProWave</span>
                    <span class="adm-brand-sub">Admin Console</span>
                </span>
            </a>

            <nav class="adm-nav">
                <div class="adm-nav-label">Overview</div>
                <a href="{{ route('admin.dashboard') }}" class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="adm-nav-link-inner"><x-icon name="layout" size="17" /> Dashboard</span>
                </a>
                <a href="{{ route('admin.inquiries.index') }}" class="adm-nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                    <span class="adm-nav-link-inner"><x-icon name="mail" size="17" /> Contact Inquiries</span>
                    @if ($newInquiryCount > 0)
                        <span class="adm-badge-pill">{{ $newInquiryCount }}</span>
                    @endif
                </a>

                <div class="adm-nav-label">Content Management</div>
                <a href="{{ route('admin.services.index') }}" class="adm-nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <span class="adm-nav-link-inner"><x-icon name="code-2" size="17" /> Services</span>
                </a>
                <a href="{{ route('admin.projects.index') }}" class="adm-nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    <span class="adm-nav-link-inner"><x-icon name="briefcase" size="17" /> Portfolio Projects</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="adm-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <span class="adm-nav-link-inner"><x-icon name="layers" size="17" /> Project Categories</span>
                </a>
                <a href="{{ route('admin.clients.index') }}" class="adm-nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                    <span class="adm-nav-link-inner"><x-icon name="building-2" size="17" /> Clients</span>
                </a>
                <a href="{{ route('admin.team.index') }}" class="adm-nav-link {{ request()->routeIs('admin.team.*') ? 'active' : '' }}">
                    <span class="adm-nav-link-inner"><x-icon name="users" size="17" /> Team Members</span>
                </a>

                <div class="adm-nav-label">Homepage &amp; Settings</div>
                <a href="{{ route('admin.testimonials.index') }}" class="adm-nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                    <span class="adm-nav-link-inner"><x-icon name="quote" size="17" /> Testimonials</span>
                </a>
                <a href="{{ route('admin.faqs.index') }}" class="adm-nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                    <span class="adm-nav-link-inner"><x-icon name="alert-circle" size="17" /> FAQs</span>
                </a>
                <a href="{{ route('admin.settings.edit') }}" class="adm-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <span class="adm-nav-link-inner"><x-icon name="wrench" size="17" /> Site Settings</span>
                </a>
            </nav>

            <div class="adm-sidebar-footer">
                <a href="{{ route('home') }}" target="_blank" class="adm-nav-link" style="padding: 0.55rem 0.7rem;">
                    <span class="adm-nav-link-inner"><x-icon name="external-link" size="16" /> View Live Website</span>
                </a>
            </div>
        </aside>

        <div class="adm-main">
            <header class="adm-topbar">
                <div class="adm-topbar-left">
                    <button type="button" class="adm-mobile-btn" onclick="toggleAdminSidebar()" aria-label="Toggle Menu">
                        <x-icon name="menu" size="18" />
                    </button>
                    <h1 class="adm-topbar-title">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="adm-topbar-actions">
                    <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm" id="admThemeToggle" aria-label="Toggle Theme">
                        <x-icon name="moon" size="15" />
                    </button>
                    <div class="adm-user-pill">
                        <span class="adm-avatar">{{ $initials ?: 'PA' }}</span>
                        <span>{{ $userName }}</span>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="adm-btn adm-btn-secondary adm-btn-sm">Logout</button>
                    </form>
                </div>
            </header>

            <main class="adm-content">
                @if (session('success'))
                    <div class="adm-alert adm-alert-success">
                        <x-icon name="check-circle" size="18" />
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="adm-alert adm-alert-danger">
                        <x-icon name="alert-circle" size="18" />
                        <div>
                            <strong>Please fix the following errors:</strong>
                            <ul style="margin: 0.35rem 0 0 1.2rem; padding: 0;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleAdminSidebar(force) {
            var sidebar = document.getElementById('admSidebar');
            var backdrop = document.getElementById('admBackdrop');
            var open = typeof force === 'boolean' ? force : !sidebar.classList.contains('open');
            sidebar.classList.toggle('open', open);
            backdrop.classList.toggle('open', open);
        }

        document.getElementById('admThemeToggle')?.addEventListener('click', function () {
            var html = document.documentElement;
            var next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            try { localStorage.setItem('prowave-theme', next); } catch (e) {}
        });
    </script>
    @stack('scripts')
</body>
</html>
