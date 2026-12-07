/**
 * KambingKu Smooth Scroll (Lenis + Anchor) & One-Time Scroll Zoom-Reveal
 */
(function () {
    'use strict';

    var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var lenisInstance = null;
    var STICKY_HEADER_OFFSET = -80;

    /**
     * 1. Smooth Scroll Initialization (Lenis with native fallback)
     */
    function initSmoothScroll() {
        if (prefersReducedMotion || typeof window.Lenis !== 'function') {
            return;
        }

        try {
            lenisInstance = new window.Lenis({
                duration: 1.08,
                easing: function (t) {
                    return Math.min(1, 1.001 - Math.pow(2, -10 * t));
                },
                smoothWheel: true,
                wheelMultiplier: 0.95,
                touchMultiplier: 1.5,
                prevent: function (node) {
                    if (!node || typeof node.closest !== 'function') {
                        return false;
                    }
                    return Boolean(
                        node.closest(
                            '[data-lenis-prevent], [id$="Modal"], #sidebar, #notificationDropdownMenu, .overflow-y-auto, .overflow-x-auto'
                        )
                    );
                }
            });

            var isModalPaused = false;
            function raf(time) {
                var bodyLocked = document.body && document.body.style.overflow === 'hidden';
                if (bodyLocked && !isModalPaused) {
                    lenisInstance.stop();
                    isModalPaused = true;
                } else if (!bodyLocked && isModalPaused) {
                    lenisInstance.start();
                    isModalPaused = false;
                }

                lenisInstance.raf(time);
                window.requestAnimationFrame(raf);
            }

            window.requestAnimationFrame(raf);
            window.kambingkuLenis = lenisInstance;
        } catch (err) {
            lenisInstance = null;
        }
    }

    /**
     * Scroll smoothly to a target element with sticky-header offset
     */
    function scrollToElement(target, updateHash) {
        if (!target) {
            return;
        }

        if (updateHash) {
            try {
                window.history.pushState(null, '', updateHash);
            } catch (e) {}
        }

        if (prefersReducedMotion) {
            target.scrollIntoView();
            return;
        }

        if (lenisInstance) {
            lenisInstance.scrollTo(target, {
                offset: STICKY_HEADER_OFFSET,
                duration: 1.1
            });
            return;
        }

        var rect = target.getBoundingClientRect();
        var targetTop = rect.top + window.pageYOffset + STICKY_HEADER_OFFSET;
        window.scrollTo({
            top: Math.max(0, targetTop),
            behavior: 'smooth'
        });
    }

    /**
     * 2. Smooth Anchor Navigation (#section)
     */
    function initAnchorSmoothScroll() {
        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                return;
            }

            var link = e.target && e.target.closest ? e.target.closest('a[href*="#"]') : null;
            if (!link) {
                return;
            }

            var rawHref = link.getAttribute('href');
            if (!rawHref || rawHref === '#' || rawHref.startsWith('javascript:')) {
                return;
            }

            var url;
            try {
                url = new URL(link.href, window.location.origin);
            } catch (err) {
                return;
            }

            if (url.origin !== window.location.origin || url.pathname !== window.location.pathname || !url.hash) {
                return;
            }

            var targetId = decodeURIComponent(url.hash.slice(1));
            var targetEl = document.getElementById(targetId);
            if (!targetEl) {
                return;
            }

            e.preventDefault();
            scrollToElement(targetEl, url.hash);
        });

        // Smooth scroll when arriving on a page with an active #hash
        if (window.location.hash && window.location.hash.length > 1) {
            var initialId = decodeURIComponent(window.location.hash.slice(1));
            var initialTarget = document.getElementById(initialId);
            if (initialTarget) {
                window.setTimeout(function () {
                    scrollToElement(initialTarget, null);
                }, 120);
            }
        }
    }

    /**
     * Check whether an element should never receive scroll-reveal transforms
     */
    function isExcludedFromReveal(el) {
        if (!el || !el.closest) {
            return true;
        }
        if (el.hasAttribute('data-no-zoom')) {
            return true;
        }
        if (
            el.closest(
                '[data-no-zoom], [id$="Modal"], .fixed, header, nav, aside, footer, #notificationDropdownMenu, table'
            )
        ) {
            return true;
        }
        return false;
    }

    /**
     * Automatically tag key cards, hero containers, section headers & images
     * inside <main> while preserving any explicit .zoom-reveal / [data-zoom] elements
     */
    function autoTagMainElements() {
        var main = document.querySelector('main');
        if (!main) {
            return;
        }

        // Hover zoom for rounded image containers inside main
        var imgContainers = main.querySelectorAll(
            'section div[class*="rounded-"][class*="overflow-hidden"] > img'
        );
        imgContainers.forEach(function (img) {
            var parent = img.parentElement;
            if (!parent || parent.classList.contains('absolute') || isExcludedFromReveal(parent)) {
                return;
            }
            parent.classList.add('zoom-hover-img-wrap');
            img.classList.add('zoom-hover-img');
        });

        // Candidate elements for scroll zoom-reveal
        var selectors = [
            'section:first-child > .max-w-7xl > div',
            'section > div > .text-center.max-w-3xl',
            'section .grid > div[class*="rounded-"]',
            'section .max-w-5xl > div[class*="rounded-"]',
            'section .max-w-4xl',
            'section .max-w-3xl > div[class*="rounded-"]',
            ':scope > div[class*="rounded-2xl"]',
            ':scope > div[class*="rounded-3xl"]',
            ':scope > .grid > div[class*="rounded-"]',
            ':scope > .max-w-3xl > div[class*="rounded-"]',
            ':scope > .max-w-4xl > div[class*="rounded-"]'
        ];

        var candidates = main.querySelectorAll(selectors.join(', '));
        candidates.forEach(function (el) {
            if (isExcludedFromReveal(el)) {
                return;
            }
            // Hindari parent & child sama-sama dianimasikan bertumpuk
            if (el.querySelector('.zoom-reveal, [data-zoom]') || el.closest('.zoom-reveal, [data-zoom]')) {
                return;
            }
            el.classList.add('zoom-reveal');

            // Tambahkan hover-zoom halus pada card di dalam grid halaman publik
            if (
                el.parentElement &&
                el.parentElement.classList.contains('grid') &&
                el.closest('section') &&
                !el.classList.contains('zoom-hover-card')
            ) {
                el.classList.add('zoom-hover-card');
            }
        });
    }

    /**
     * Mark an element as revealed once and clean up transform after transition
     */
    function revealElement(el) {
        if (!el || el.classList.contains('is-visible')) {
            return;
        }

        var customDelay = el.getAttribute('data-zoom-delay');
        if (customDelay) {
            el.style.setProperty('--zoom-delay', /^\d+$/.test(customDelay) ? customDelay + 'ms' : customDelay);
        }

        el.classList.add('is-visible');

        var finalized = false;
        function finalize() {
            if (finalized) {
                return;
            }
            finalized = true;
            el.classList.add('zoom-complete');
        }

        el.addEventListener(
            'transitionend',
            function (evt) {
                if (evt.target === el && (evt.propertyName === 'transform' || evt.propertyName === 'opacity')) {
                    finalize();
                }
            },
            { once: true }
        );

        window.setTimeout(finalize, 1200);
    }

    /**
     * 3. IntersectionObserver Scroll Zoom-Reveal (runs once per element)
     */
    function initScrollZoomReveal() {
        autoTagMainElements();

        var targets = Array.prototype.slice.call(document.querySelectorAll('.zoom-reveal, [data-zoom]'));
        if (!targets.length) {
            return;
        }

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            targets.forEach(function (el) {
                el.classList.add('is-visible', 'zoom-complete');
            });
            return;
        }

        // Beri stagger ringan untuk elemen bersaudara dalam 1 grid
        var parentCounters = new Map();
        targets.forEach(function (el) {
            var hasExplicitDelay =
                el.hasAttribute('data-zoom-delay') ||
                el.classList.contains('zoom-delay-1') ||
                el.classList.contains('zoom-delay-2') ||
                el.classList.contains('zoom-delay-3') ||
                el.classList.contains('zoom-delay-4');

            if (!hasExplicitDelay && el.parentElement && el.parentElement.classList.contains('grid')) {
                var count = parentCounters.get(el.parentElement) || 0;
                el.style.setProperty('--zoom-delay', (count % 5) * 65 + 'ms');
                parentCounters.set(el.parentElement, count + 1);
            }
        });

        document.documentElement.classList.add('js-scroll-ready');

        var observer = new IntersectionObserver(
            function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        revealElement(entry.target);
                        obs.unobserve(entry.target);
                    }
                });
            },
            {
                root: null,
                rootMargin: '0px 0px -36px 0px',
                threshold: 0.1
            }
        );

        targets.forEach(function (el) {
            observer.observe(el);
        });
    }

    function boot() {
        initSmoothScroll();
        initAnchorSmoothScroll();
        initScrollZoomReveal();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
