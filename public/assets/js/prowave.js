(() => {
    'use strict';

    const root = document.documentElement;
    root.classList.add('js-enabled');

    const THEME_KEY = 'prowave-theme';

    const applyTheme = (theme, instant = false) => {
        const normalized = theme === 'dark' ? 'dark' : 'light';
        if (instant) {
            root.classList.add('is-theme-switching');
        }
        root.setAttribute('data-theme', normalized);
        try {
            localStorage.setItem(THEME_KEY, normalized);
        } catch (e) {}

        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', normalized === 'dark' ? 'true' : 'false');
            btn.setAttribute(
                'aria-label',
                normalized === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
            );
        });

        if (instant) {
            void root.offsetHeight;
            window.requestAnimationFrame(() => {
                window.requestAnimationFrame(() => {
                    root.classList.remove('is-theme-switching');
                });
            });
        }
    };

    let savedTheme = null;
    try {
        savedTheme = localStorage.getItem(THEME_KEY);
    } catch (e) {}
    applyTheme(savedTheme || root.getAttribute('data-theme') || 'light');

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(next, true);
        });
    });

    // Fast Branded Preloader Dismissal
    const preloader = document.getElementById('pwPreloader');
    const prefersReducedMotionEarly = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (preloader) {
        const dismissPreloader = () => {
            if (preloader.classList.contains('is-hidden')) {
                return;
            }
            preloader.classList.add('is-hidden');
            window.setTimeout(() => {
                preloader.style.display = 'none';
            }, 340);
        };

        if (prefersReducedMotionEarly) {
            dismissPreloader();
        } else {
            const start = window.performance ? window.performance.now() : Date.now();
            const scheduleDismiss = () => {
                const elapsed = (window.performance ? window.performance.now() : Date.now()) - start;
                const delay = Math.max(0, 320 - elapsed);
                window.setTimeout(dismissPreloader, delay);
            };

            if (document.readyState === 'complete') {
                scheduleDismiss();
            } else {
                window.addEventListener('load', scheduleDismiss, { once: true });
                window.setTimeout(dismissPreloader, 900);
            }
        }
    }

    // Navbar Services Dropdown (Progressive Enhancement)
    document.querySelectorAll('[data-nav-dropdown]').forEach((dropdown) => {
        const toggle = dropdown.querySelector('[data-nav-dropdown-toggle]');
        if (!toggle) {
            return;
        }

        const setOpen = (isOpen) => {
            dropdown.classList.toggle('is-open', isOpen);
            if (isOpen) {
                dropdown.classList.remove('is-dismissed');
            }
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        };

        dropdown.addEventListener('mouseleave', () => {
            dropdown.classList.remove('is-dismissed');
        });

        toggle.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            const willOpen = !dropdown.classList.contains('is-open');
            document.querySelectorAll('[data-nav-dropdown].is-open').forEach((other) => {
                if (other !== dropdown) {
                    other.classList.remove('is-open');
                    const otherToggle = other.querySelector('[data-nav-dropdown-toggle]');
                    if (otherToggle) {
                        otherToggle.setAttribute('aria-expanded', 'false');
                    }
                }
            });
            setOpen(willOpen);
        });

        document.addEventListener('click', (event) => {
            if (!dropdown.contains(event.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                const activeInside = dropdown.contains(document.activeElement);
                if (dropdown.classList.contains('is-open') || dropdown.matches(':hover') || activeInside) {
                    dropdown.classList.add('is-dismissed');
                    setOpen(false);
                    if (document.activeElement && dropdown.contains(document.activeElement)) {
                        document.activeElement.blur();
                    }
                }
            }
        });
    });

    // Sticky frosted-glass header elevation
    const header = document.querySelector('[data-site-header]');
    if (header) {
        const onScroll = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 16);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // Mobile frosted drawer navigation
    const drawer = document.querySelector('[data-mobile-drawer]');
    const mobileToggle = document.querySelector('[data-mobile-toggle]');
    if (drawer && mobileToggle) {
        const setDrawer = (open) => {
            drawer.classList.toggle('is-open', open);
            mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.style.overflow = open ? 'hidden' : '';
        };

        mobileToggle.addEventListener('click', () => {
            setDrawer(!drawer.classList.contains('is-open'));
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

    // Portfolio category filter (progressive enhancement with URL sync & spotlight assignment)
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
                    item.classList.toggle('project-row--spotlight', visibleCount === 0);
                    item.classList.toggle('project-row--reversed', visibleCount % 2 === 1);
                    visibleCount += 1;

                    if (wasHidden && typeof window.gsap !== 'undefined') {
                        window.gsap.fromTo(
                            item,
                            { y: 24, opacity: 0 },
                            { y: 0, opacity: 1, duration: 0.45, ease: 'power2.out', clearProps: 'transform,opacity' }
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

    // Services page category filter
    const serviceFilterButtons = document.querySelectorAll('[data-service-filter]');
    const serviceCategoryBlocks = document.querySelectorAll('[data-service-category-block]');
    if (serviceFilterButtons.length && serviceCategoryBlocks.length) {
        serviceFilterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-service-filter') || 'all';

                serviceFilterButtons.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                serviceCategoryBlocks.forEach((block) => {
                    const cat = block.getAttribute('data-service-category-block');
                    const show = target === 'all' || cat === target;
                    block.hidden = !show;
                    if (show && typeof window.gsap !== 'undefined') {
                        window.gsap.fromTo(
                            block,
                            { y: 20, opacity: 0 },
                            { y: 0, opacity: 1, duration: 0.42, ease: 'power2.out', clearProps: 'transform,opacity' }
                        );
                    }
                });

                if (typeof window.ScrollTrigger !== 'undefined') {
                    window.ScrollTrigger.refresh();
                }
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
                    const rows = panel.querySelectorAll('.project-row');
                    rows.forEach((row) => {
                        row.classList.add('is-visible');
                        if (typeof window.gsap !== 'undefined') {
                            window.gsap.killTweensOf(row);
                            window.gsap.fromTo(
                                row,
                                { y: 18, opacity: 0 },
                                { y: 0, opacity: 1, duration: 0.42, ease: 'power2.out', clearProps: 'transform,opacity' }
                            );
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

    // Testimonials Carousel With Dots
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.querySelectorAll('[data-testimonial-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('[data-carousel-track]');
        const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
        const dotsWrap = carousel.querySelector('[data-carousel-dots]');
        const prevBtn = carousel.querySelector('[data-carousel-prev]');
        const nextBtn = carousel.querySelector('[data-carousel-next]');

        if (!track || !slides.length || !dotsWrap) {
            return;
        }

        let currentPage = 0;
        let autoTimer = null;

        const getPerView = () => (window.innerWidth > 1024 ? 3 : (window.innerWidth > 680 ? 2 : 1));
        const getTotalPages = () => Math.max(1, Math.ceil(slides.length / getPerView()));

        const renderDots = () => {
            const totalPages = getTotalPages();
            dotsWrap.innerHTML = '';
            for (let i = 0; i < totalPages; i++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'carousel-dot' + (i === currentPage ? ' is-active' : '');
                dot.setAttribute('role', 'tab');
                dot.setAttribute('aria-selected', i === currentPage ? 'true' : 'false');
                dot.setAttribute('aria-label', `Show testimonials group ${i + 1}`);
                dot.addEventListener('click', () => goToPage(i));
                dotsWrap.appendChild(dot);
            }
        };

        const updatePosition = () => {
            const totalPages = getTotalPages();
            if (currentPage >= totalPages) {
                currentPage = totalPages - 1;
            }
            const perView = getPerView();
            const slideIndex = Math.min(currentPage * perView, Math.max(0, slides.length - perView));
            const targetSlide = slides[slideIndex];
            const offset = targetSlide ? targetSlide.offsetLeft : 0;
            track.style.transform = `translate3d(-${offset}px, 0, 0)`;

            dotsWrap.querySelectorAll('.carousel-dot').forEach((dot, idx) => {
                const active = idx === currentPage;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-selected', active ? 'true' : 'false');
            });
        };

        const goToPage = (pageIndex) => {
            const totalPages = getTotalPages();
            currentPage = (pageIndex + totalPages) % totalPages;
            updatePosition();
        };

        if (prevBtn) {
            prevBtn.addEventListener('click', () => goToPage(currentPage - 1));
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', () => goToPage(currentPage + 1));
        }

        const startAuto = () => {
            if (prefersReducedMotion || getTotalPages() <= 1) {
                return;
            }
            stopAuto();
            autoTimer = window.setInterval(() => goToPage(currentPage + 1), 6000);
        };

        const stopAuto = () => {
            if (autoTimer) {
                window.clearInterval(autoTimer);
                autoTimer = null;
            }
        };

        carousel.addEventListener('mouseenter', stopAuto);
        carousel.addEventListener('mouseleave', startAuto);
        carousel.addEventListener('focusin', stopAuto);
        carousel.addEventListener('focusout', startAuto);

        let resizeTimer = null;
        window.addEventListener('resize', () => {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(() => {
                renderDots();
                updatePosition();
            }, 120);
        });

        renderDots();
        updatePosition();
        startAuto();
    });

    // Animations & Reveal Physics (Respects prefers-reduced-motion)
    const hasGsap = typeof window.gsap !== 'undefined' && !prefersReducedMotion;
    const revealEls = document.querySelectorAll('.reveal');

    if (hasGsap) {
        root.classList.add('gsap-ready');
        const gsap = window.gsap;
        if (typeof window.ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(window.ScrollTrigger);
            window.ScrollTrigger.config({ ignoreMobileResize: true });
        }

        const heroElements = document.querySelectorAll('.hero-pill, .hero-title, .hero-subtitle, .hero-cta-row');
        if (heroElements.length) {
            gsap.from(heroElements, {
                y: 20,
                opacity: 0,
                duration: 0.65,
                delay: 0.18,
                stagger: 0.08,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            });
        }

        const cardSelector = '.service-card, .project-row, .testimonial-card, .trusted-glass-card, .client-logo-card, .feature-card, .process-step, .pillar-item, .why-check-row, .faq-item, .team-card';
        const cardContainersSelector = '.services-bento-grid, .services-grid-2, .services-grid-3, .project-showcase-list, .testimonials-grid, .testimonials-carousel, .trusted-glass-grid, .clients-logo-grid, .feature-quad, .industries-grid, .process-timeline, .pillar-list, .why-checklist, .faq-list, .faq-editorial-list, .team-grid';

        if (typeof window.ScrollTrigger !== 'undefined') {
            document.querySelectorAll('[data-slide-right]').forEach((el) => {
                gsap.from(el, {
                    x: 64,
                    opacity: 0,
                    duration: 0.85,
                    ease: 'power3.out',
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
                    y: 22,
                    opacity: 0,
                    duration: 0.75,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 92%',
                        once: true,
                    },
                });
            });

            const animatableCards = Array.from(document.querySelectorAll(cardSelector)).filter(
                (card) => !card.classList.contains('is-hidden-by-filter')
                    && !card.classList.contains('testimonial-slide')
                    && !card.closest('[hidden]')
            );

            if (animatableCards.length) {
                gsap.set(animatableCards, { y: 24, opacity: 0 });
                window.ScrollTrigger.batch(animatableCards, {
                    start: 'top 92%',
                    once: true,
                    onEnter: (batch) => {
                        gsap.to(batch, {
                            y: 0,
                            opacity: 1,
                            duration: 0.78,
                            stagger: 0.08,
                            ease: 'power3.out',
                            clearProps: 'transform,opacity',
                        });
                    },
                });
            }
        } else {
            revealEls.forEach((el) => el.classList.add('is-visible'));
        }
    } else if ('IntersectionObserver' in window && !prefersReducedMotion) {
        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.06, rootMargin: '0px 0px -24px 0px' }
        );

        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }
})();
