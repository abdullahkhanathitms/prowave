(() => {
    'use strict';

    const root = document.documentElement;
    root.classList.add('js-enabled');

    const THEME_KEY = 'prowave-theme';

    const applyTheme = (theme) => {
        const normalized = theme === 'dark' ? 'dark' : 'light';
        root.setAttribute('data-theme', normalized);
        localStorage.setItem(THEME_KEY, normalized);

        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', normalized === 'dark' ? 'true' : 'false');
            btn.setAttribute(
                'aria-label',
                normalized === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
            );
        });
    };

    const currentTheme = root.getAttribute('data-theme') || localStorage.getItem(THEME_KEY) || 'light';
    applyTheme(currentTheme);

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(next);
        });
    });

    // Sticky navbar elevation
    const header = document.querySelector('[data-site-header]');
    if (header) {
        const onScroll = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // Mobile drawer navigation
    const drawer = document.querySelector('[data-mobile-drawer]');
    const mobileToggle = document.querySelector('[data-mobile-toggle]');
    if (drawer && mobileToggle) {
        const setDrawer = (open) => {
            drawer.classList.toggle('is-open', open);
            mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.style.overflow = open ? 'hidden' : '';
        };

        mobileToggle.addEventListener('click', () => {
            const isOpen = drawer.classList.contains('is-open');
            setDrawer(!isOpen);
        });

        drawer.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setDrawer(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
                setDrawer(false);
            }
        });
    }

    // Portfolio category filter (progressive enhancement with URL sync)
    const filterButtons = document.querySelectorAll('[data-filter-btn]');
    const projectItems = document.querySelectorAll('[data-project-category]');
    const emptyState = document.querySelector('[data-portfolio-empty]');

    if (filterButtons.length && projectItems.length) {
        const applyFilter = (slug, updateHistory = true) => {
            let visibleCount = 0;

            filterButtons.forEach((btn) => {
                const isMatch = btn.getAttribute('data-filter-btn') === slug;
                btn.classList.toggle('is-active', isMatch);
                btn.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
            });

            projectItems.forEach((item) => {
                const itemCat = item.getAttribute('data-project-category');
                const show = slug === 'all' || itemCat === slug;
                item.classList.toggle('is-hidden-by-filter', !show);
                if (show) {
                    item.classList.toggle('project-row--reversed', visibleCount % 2 === 1);
                    visibleCount += 1;
                }
            });

            if (emptyState) {
                emptyState.hidden = visibleCount > 0;
            }

            if (updateHistory && window.history && window.history.replaceState) {
                const url = new URL(window.location.href);
                if (slug === 'all') {
                    url.searchParams.delete('category');
                } else {
                    url.searchParams.set('category', slug);
                }
                window.history.replaceState({}, '', url.toString());
            }
        };

        filterButtons.forEach((btn) => {
            btn.addEventListener('click', (event) => {
                event.preventDefault();
                applyFilter(btn.getAttribute('data-filter-btn') || 'all');
            });
        });
    }

    // Clients page interactive project association panel
    const clientTriggers = document.querySelectorAll('[data-client-trigger]');
    const clientPanels = document.querySelectorAll('[data-client-panel]');

    if (clientTriggers.length && clientPanels.length) {
        const selectClient = (slug) => {
            clientTriggers.forEach((btn) => {
                const active = btn.getAttribute('data-client-trigger') === slug;
                btn.classList.toggle('is-selected', active);
                btn.setAttribute('aria-expanded', active ? 'true' : 'false');
            });

            clientPanels.forEach((panel) => {
                const match = panel.getAttribute('data-client-panel') === slug;
                panel.hidden = !match;
            });
        };

        clientTriggers.forEach((btn) => {
            btn.addEventListener('click', () => {
                selectClient(btn.getAttribute('data-client-trigger'));
            });
        });
    }

    // FAQ Accordion
    const faqItems = document.querySelectorAll('[data-faq-item]');
    if (faqItems.length) {
        faqItems.forEach((item) => {
            const trigger = item.querySelector('[data-faq-trigger]');
            const panel = item.querySelector('[data-faq-panel]');
            if (!trigger || !panel) {
                return;
            }

            trigger.addEventListener('click', () => {
                const willOpen = !item.classList.contains('is-open');

                faqItems.forEach((other) => {
                    if (other !== item && other.classList.contains('is-open')) {
                        other.classList.remove('is-open');
                        const otherBtn = other.querySelector('[data-faq-trigger]');
                        if (otherBtn) {
                            otherBtn.setAttribute('aria-expanded', 'false');
                        }
                    }
                });

                item.classList.toggle('is-open', willOpen);
                trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });
        });
    }

    // Restrained scroll reveal
    const revealEls = document.querySelectorAll('.reveal');
    if (revealEls.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -32px 0px' }
        );

        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }
})();
