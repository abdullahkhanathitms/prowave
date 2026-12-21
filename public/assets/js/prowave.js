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

    // Live Project Preview Modal
    const liveModal = document.getElementById('livePreviewModal');
    const liveFrame = document.getElementById('livePreviewFrame');
    const liveTitle = document.getElementById('livePreviewTitle');
    const liveExternal = document.getElementById('livePreviewExternal');

    if (liveModal && liveFrame) {
        const closeLiveModal = () => {
            liveModal.hidden = true;
            liveModal.setAttribute('aria-hidden', 'true');
            liveFrame.src = 'about:blank';
            document.body.style.overflow = '';
        };

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-live-preview]');
            if (trigger) {
                const url = trigger.getAttribute('data-live-preview');
                const title = trigger.getAttribute('data-live-title') || 'Live Project Preview';
                if (url) {
                    liveTitle.textContent = title;
                    liveExternal.href = url;
                    liveFrame.src = url;
                    liveModal.hidden = false;
                    liveModal.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                }
                return;
            }

            if (event.target.closest('[data-live-close]')) {
                closeLiveModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !liveModal.hidden) {
                closeLiveModal();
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
                const wasHidden = item.classList.contains('is-hidden-by-filter');
                item.classList.toggle('is-hidden-by-filter', !show);
                if (show) {
                    item.classList.toggle('project-row--reversed', visibleCount % 2 === 1);
                    visibleCount += 1;
                    if (wasHidden && typeof window.gsap !== 'undefined') {
                        window.gsap.fromTo(
                            item,
                            { y: 28, opacity: 0, scale: 0.97 },
                            { y: 0, opacity: 1, scale: 1, duration: 0.45, ease: 'power2.out', clearProps: 'transform,opacity' }
                        );
                    }
                }
            });

            if (typeof window.ScrollTrigger !== 'undefined') {
                window.ScrollTrigger.refresh();
            }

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

                if (match) {
                    const panelCards = panel.querySelectorAll('.project-row, .project-card');
                    panelCards.forEach((card) => {
                        card.classList.add('is-visible');
                        if (typeof window.gsap !== 'undefined') {
                            window.gsap.killTweensOf(card);
                            window.gsap.fromTo(
                                card,
                                { y: 18, opacity: 0 },
                                { y: 0, opacity: 1, duration: 0.4, ease: 'power2.out', clearProps: 'transform,opacity' }
                            );
                        } else {
                            card.style.opacity = '';
                            card.style.transform = '';
                        }
                    });
                }
            });

            if (typeof window.ScrollTrigger !== 'undefined') {
                window.ScrollTrigger.refresh();
            }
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

    // Initialize AOS (Animate On Scroll)
    if (typeof window.AOS !== 'undefined') {
        window.AOS.init({
            duration: 1100,
            easing: 'ease-out-quart',
            once: true,
            offset: 60,
        });
    }

    // GSAP Animations: Cursor Blur Box, Card Hover & ScrollTrigger Reveals
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hasGsap = typeof window.gsap !== 'undefined' && !prefersReducedMotion;
    const revealEls = document.querySelectorAll('.reveal');

    if (hasGsap) {
        root.classList.add('gsap-ready');
        const gsap = window.gsap;
        if (typeof window.ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(window.ScrollTrigger);
            window.ScrollTrigger.config({ ignoreMobileResize: true });
        }

        // 0. Continuous Hero Orbital Rings & Entrance Timeline
        const orbit1 = document.querySelector('.hero-orbit--1');
        const orbit2 = document.querySelector('.hero-orbit--2');
        const orbit3 = document.querySelector('.hero-orbit--3');

        if (orbit1) {
            gsap.set(orbit1, { xPercent: -50, yPercent: -50 });
            gsap.to(orbit1, { rotation: 360, duration: 24, repeat: -1, ease: 'none' });
        }
        if (orbit2) {
            gsap.set(orbit2, { xPercent: -50, yPercent: -50 });
            gsap.to(orbit2, { rotation: -360, duration: 36, repeat: -1, ease: 'none' });
        }
        if (orbit3) {
            gsap.set(orbit3, { xPercent: -50, yPercent: -50 });
            gsap.to(orbit3, { rotation: 360, duration: 50, repeat: -1, ease: 'none' });
        }

        const heroElements = document.querySelectorAll('.hero-pill, .hero-title, .hero-subtitle, .hero-cta-row');
        if (heroElements.length) {
            gsap.from(heroElements, {
                y: 36,
                opacity: 0,
                duration: 1.15,
                stagger: 0.14,
                ease: 'expo.out',
                clearProps: 'transform,opacity',
            });
        }

        const heroPanels = document.querySelectorAll('.hero-panel');
        if (heroPanels.length) {
            gsap.from(heroPanels, {
                y: 55,
                opacity: 0,
                duration: 1.25,
                stagger: 0.16,
                delay: 0.25,
                ease: 'expo.out',
                clearProps: 'transform,opacity',
            });
        }

        // 1. Darker, visible cursor-following blur box (desktop / fine pointer)
        if (window.matchMedia('(pointer: fine)').matches) {
            const blurBox = document.createElement('div');
            blurBox.className = 'cursor-blur-box';
            blurBox.setAttribute('aria-hidden', 'true');
            document.body.appendChild(blurBox);

            gsap.set(blurBox, { xPercent: -50, yPercent: -50, opacity: 0 });
            const moveX = gsap.quickTo(blurBox, 'x', { duration: 0.5, ease: 'power3.out' });
            const moveY = gsap.quickTo(blurBox, 'y', { duration: 0.5, ease: 'power3.out' });

            let cursorVisible = false;
            window.addEventListener('pointermove', (e) => {
                if (!cursorVisible) {
                    cursorVisible = true;
                    gsap.to(blurBox, { opacity: 1, duration: 0.35 });
                }
                moveX(e.clientX);
                moveY(e.clientY);
            }, { passive: true });

            document.addEventListener('mouseleave', () => {
                cursorVisible = false;
                gsap.to(blurBox, { opacity: 0, duration: 0.3 });
            });
        }

        // 2. Smooth card hover animations
        const cardSelector = '.service-card, .project-card, .project-row, .testimonial-card, .client-card, .client-logo-card, .why-card, .feature-card, .stat-card, .value-card, .process-step, .pillar-item, .faq-item, .team-card';
        const cardContainersSelector = '.services-grid, .services-grid-2, .projects-grid, .project-showcase-list, .testimonials-grid, .clients-grid, .clients-logo-grid, .feature-quad, .why-grid, .industries-grid, .process-timeline, .pillar-list, .faq-list, .team-grid';
        const cards = document.querySelectorAll(cardSelector);

        cards.forEach((card) => {
            card.addEventListener('mouseenter', () => {
                gsap.to(card, {
                    y: -6,
                    scale: 1.015,
                    duration: 0.35,
                    ease: 'power2.out',
                    force3D: true,
                    overwrite: 'auto',
                });
            });

            card.addEventListener('mouseleave', () => {
                gsap.to(card, {
                    y: 0,
                    scale: 1,
                    duration: 0.45,
                    ease: 'power3.out',
                    force3D: true,
                    overwrite: 'auto',
                });
            });
        });

        // 3. Silky ScrollTrigger card & section reveals
        if (typeof window.ScrollTrigger !== 'undefined') {
            document.querySelectorAll('[data-slide-right]').forEach((el) => {
                gsap.from(el, {
                    x: 80,
                    opacity: 0,
                    duration: 0.9,
                    ease: 'power3.out',
                    force3D: true,
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 90%',
                        once: true,
                    },
                });
            });

            revealEls.forEach((el) => {
                el.classList.add('is-visible');
                if (el.matches(cardContainersSelector) || el.hasAttribute('data-slide-right')) {
                    return;
                }

                gsap.from(el, {
                    y: 24,
                    opacity: 0,
                    duration: 0.8,
                    ease: 'power3.out',
                    force3D: true,
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 92%',
                        once: true,
                    },
                });
            });

            const animatableCards = Array.from(cards).filter(
                (card) => !card.classList.contains('is-hidden-by-filter')
                    && !card.closest('.services-marquee-track')
                    && !card.closest('[data-client-panel][hidden]')
            );

            if (animatableCards.length) {
                gsap.set(animatableCards, { y: 28, scale: 0.98, opacity: 0, force3D: true });

                window.ScrollTrigger.batch(animatableCards, {
                    start: 'top 92%',
                    once: true,
                    onEnter: (batch) => {
                        gsap.to(batch, {
                            y: 0,
                            scale: 1,
                            opacity: 1,
                            duration: 0.85,
                            stagger: 0.08,
                            ease: 'power3.out',
                            force3D: true,
                            clearProps: 'transform,opacity',
                        });
                    },
                });
            }
        } else {
            revealEls.forEach((el) => el.classList.add('is-visible'));
        }
    } else if ('IntersectionObserver' in window) {
        const cardFallbackSelector = '.service-card, .project-card, .project-row, .testimonial-card, .client-card, .client-logo-card, .why-card, .feature-card, .stat-card, .value-card, .process-step, .pillar-item, .faq-item, .team-card';
        const fallbackTargets = new Set([...revealEls, ...document.querySelectorAll(cardFallbackSelector)]);

        fallbackTargets.forEach((el) => el.classList.add('reveal'));

        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
        );

        fallbackTargets.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }
})();
