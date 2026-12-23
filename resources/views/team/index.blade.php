@extends('layouts.app')

@section('title', 'Meet Our Team — ProWave Technologies')
@section('meta_description', 'Meet the software engineers, designers, and technology specialists behind ProWave Technologies.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>Meet Our Team</span>
            </nav>
            <span class="section-eyebrow">Meet Our Team</span>
            <h1 class="page-hero-title">The Engineers &amp; Builders Behind Every Solution.</h1>
            <p class="page-hero-lead">
                Our team combines full-stack software engineering, ERP architecture, mobile development, and UI/UX design to deliver reliable systems for growing businesses.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if ($departments->isNotEmpty())
                <div class="team-filter-bar reveal" role="navigation" aria-label="Filter team by department">
                    <button type="button"
                            class="team-filter-pill {{ $activeDepartment === '' ? 'is-active' : '' }}"
                            data-team-filter="all">
                        All Team ({{ $allMembersCount }})
                    </button>
                    @foreach ($departments as $department)
                        <button type="button"
                                class="team-filter-pill {{ strcasecmp($activeDepartment, $department) === 0 ? 'is-active' : '' }}"
                                data-team-filter="{{ strtolower($department) }}">
                            {{ $department }}
                        </button>
                    @endforeach
                </div>
            @endif

            @if ($members->isEmpty())
                <div class="detail-card" style="text-align: center; padding: 3rem 1.5rem;">
                    <h2 style="font-size: 1.35rem; margin-bottom: 0.5rem;">Our Team Profiles Are Coming Soon</h2>
                    <p style="color: var(--text-muted); max-width: 46ch; margin: 0 auto 1.25rem;">
                        We are updating our team directory. Reach out to discuss your software project with our engineering team.
                    </p>
                    <a href="{{ route('contact.index') }}" class="btn btn--primary">Contact Us</a>
                </div>
            @else
                <div class="team-grid reveal" data-team-grid>
                    @foreach ($members as $member)
                        <x-team-card :member="$member" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="section-horizon-line" aria-hidden="true"></div>

    <x-cta-banner />

    @if ($departments->isNotEmpty())
        <script>
            (function () {
                var buttons = document.querySelectorAll('[data-team-filter]');
                var cards = document.querySelectorAll('[data-team-card]');
                if (!buttons.length || !cards.length) return;

                buttons.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var target = btn.getAttribute('data-team-filter');
                        buttons.forEach(function (b) { b.classList.remove('is-active'); });
                        btn.classList.add('is-active');

                        cards.forEach(function (card) {
                            var dept = card.getAttribute('data-department') || '';
                            var show = target === 'all' || dept === target;
                            var wasHidden = card.style.display === 'none';
                            card.style.display = show ? '' : 'none';
                            if (show && wasHidden && typeof window.gsap !== 'undefined') {
                                window.gsap.fromTo(
                                    card,
                                    { y: 20, opacity: 0, scale: 0.96 },
                                    { y: 0, opacity: 1, scale: 1, duration: 0.4, ease: 'power2.out', clearProps: 'transform,opacity' }
                                );
                            }
                        });
                    });
                });
            })();
        </script>
    @endif
@endsection
