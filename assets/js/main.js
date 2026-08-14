/**
 * Saiful Islam Portfolio - Main Client-Side JavaScript
 * Interactive Animations: Desktop Cursor Badge, Pipeline Flow, Stat Counters, View Transitions & Scroll Reveals
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Smooth Page Load Transition
    document.body.classList.add('page-loaded');

    // 2. Desktop Custom Cursor Badge for Screenshots (Desktop Only)
    if (window.innerWidth >= 992 && matchMedia('(hover: hover)').matches) {
        let cursorBadge = document.getElementById('cursorBadge');
        if (!cursorBadge) {
            cursorBadge = document.createElement('div');
            cursorBadge.id = 'cursorBadge';
            cursorBadge.innerHTML = 'View Case Study →';
            document.body.appendChild(cursorBadge);
        }

        const projectVisuals = document.querySelectorAll('.product-visual-wrapper, .product-thumbnail-box');

        projectVisuals.forEach(visual => {
            visual.addEventListener('mouseenter', () => {
                cursorBadge.classList.add('active');
            });

            visual.addEventListener('mousemove', (e) => {
                cursorBadge.style.left = `${e.clientX}px`;
                cursorBadge.style.top = `${e.clientY}px`;
            });

            visual.addEventListener('mouseleave', () => {
                cursorBadge.classList.remove('active');
            });
        });
    }

    // 3. Smooth Relaxed Page Exit Transition on Link Clicks
    const internalLinks = document.querySelectorAll('a[href]:not([target="_blank"]):not([href^="#"]):not([href^="javascript:"]):not([href^="mailto:"])');
    
    internalLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            if (!href || href === '#' || href.startsWith('#')) return;

            if (document.startViewTransition) {
                e.preventDefault();
                document.startViewTransition(() => {
                    window.location.href = href;
                });
            } else {
                e.preventDefault();
                document.body.classList.add('page-exit');
                setTimeout(() => {
                    window.location.href = href;
                }, 380);
            }
        });
    });

    // 4. Smooth Scrolling for Internal Anchor Links (#)
    const anchorLinks = document.querySelectorAll('a[href^="#"]:not([href="#"])');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    anchorLinks.forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            const targetId = anchor.getAttribute('href');
            const targetEl = document.querySelector(targetId);
            if (targetEl) {
                e.preventDefault();
                const headerOffset = 85;
                const elementPosition = targetEl.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: prefersReducedMotion ? 'auto' : 'smooth'
                });
            }
        });
    });

    // 5. Sticky Navbar Glassmorphism Scroll Effect
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        const handleNavbarScroll = () => {
            if (window.scrollY > 15) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        };
        window.addEventListener('scroll', handleNavbarScroll);
        handleNavbarScroll();
    }

    // 6. Mobile Menu Toggle
    const navToggle = document.getElementById('mobileNavToggle');
    const navLinks = document.getElementById('navLinks');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            navLinks.classList.toggle('active');
            const isExpanded = navLinks.classList.contains('active');
            navToggle.setAttribute('aria-expanded', isExpanded);
        });

        const links = navLinks.querySelectorAll('a');
        links.forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });

        document.addEventListener('click', (e) => {
            if (!navbar.contains(e.target) && navLinks.classList.contains('active')) {
                navLinks.classList.remove('active');
            }
        });
    }

    // 7. Intersection Observer for Scroll Reveal Animations
    const revealElements = document.querySelectorAll(`
        .product-showcase-item,
        .service-grid-cell,
        .project-case-card,
        .strength-item,
        .timeline-node,
        .digital-prod-card,
        .intro-capability-card,
        .product-card-compact,
        .reveal-fade-up,
        .reveal-fade-in,
        .reveal-scale
    `);

    revealElements.forEach((el, index) => {
        if (!el.classList.contains('reveal-fade-up') && 
            !el.classList.contains('reveal-fade-in') && 
            !el.classList.contains('reveal-scale')) {
            el.classList.add('reveal-fade-up');
        }
        const delayClass = `delay-${(index % 4) + 1}`;
        el.classList.add(delayClass);
    });

    const observerOptions = {
        root: null,
        rootMargin: '0px 0px -60px 0px',
        threshold: 0.12
    };

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('reveal-active');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    revealElements.forEach(el => revealObserver.observe(el));

    // 8. Technical Architecture Sequential Flow Observer
    const pipelineBox = document.querySelector('.architecture-visual-box');
    if (pipelineBox) {
        const pipelineObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const nodes = pipelineBox.querySelectorAll('.pipeline-node');
                    nodes.forEach((node, i) => {
                        setTimeout(() => {
                            node.classList.add('pipeline-active');
                        }, i * 180);
                    });
                    observer.unobserve(pipelineBox);
                }
            });
        }, { threshold: 0.25 });
        pipelineObserver.observe(pipelineBox);
    }

    // 9. Category Filtering (Products & Projects)
    const filterPills = document.querySelectorAll('[data-filter]');
    const filterItems = document.querySelectorAll('[data-category]');

    if (filterPills.length > 0 && filterItems.length > 0) {
        filterPills.forEach(pill => {
            pill.addEventListener('click', (e) => {
                e.preventDefault();
                
                filterPills.forEach(p => p.classList.remove('btn-primary'));
                filterPills.forEach(p => p.classList.add('btn-secondary'));
                pill.classList.remove('btn-secondary');
                pill.classList.add('btn-primary');

                const targetFilter = pill.getAttribute('data-filter');

                filterItems.forEach(item => {
                    const itemCategory = item.getAttribute('data-category');
                    if (targetFilter === 'all' || itemCategory === targetFilter || (itemCategory && itemCategory.includes(targetFilter))) {
                        item.style.display = '';
                        setTimeout(() => item.classList.add('reveal-active'), 50);
                    } else {
                        item.style.display = 'none';
                        item.classList.remove('reveal-active');
                    }
                });
            });
        });
    }

    // 10. Code Snippet Copy Feature
    const copyBtns = document.querySelectorAll('.copy-code-btn');
    copyBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-target');
            const codeEl = document.getElementById(targetId);
            if (codeEl) {
                navigator.clipboard.writeText(codeEl.innerText).then(() => {
                    const originalText = btn.innerHTML;
                    btn.innerHTML = 'Copied!';
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                    }, 2000);
                });
            }
        });
    });

    // 11. Testimonial Marquee Pause/Play Toggle Button
    const toggleScrollBtn = document.getElementById('toggleScrollBtn');
    if (toggleScrollBtn) {
        let isPaused = false;
        toggleScrollBtn.addEventListener('click', () => {
            isPaused = !isPaused;
            const tracks = document.querySelectorAll('.testimonial-marquee-track');
            tracks.forEach(track => {
                if (isPaused) {
                    track.classList.add('paused');
                } else {
                    track.classList.remove('paused');
                }
            });
            toggleScrollBtn.innerHTML = isPaused ? '▶ Play Scroll' : '⏸ Pause Scroll';
        });
    }

    // 12. Scroll To Top Animated Button Behavior
    const scrollToTopBtn = document.getElementById('scrollToTopBtn');
    if (scrollToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 250) {
                scrollToTopBtn.classList.add('visible');
            } else {
                scrollToTopBtn.classList.remove('visible');
            }
        });

        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
});
