/**
 * KambingKu UI Motion Pack
 * Button press/ripple, card press, skeleton shimmer, masking text,
 * image parallax, dan page transition.
 */
(function () {
    'use strict';

    var root = document.documentElement;
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var isPublic = function () {
        return document.body && document.body.getAttribute('data-motion') === 'public';
    };

    function isExcluded(el) {
        return (
            !el ||
            !el.closest ||
            el.hasAttribute('data-no-motion') ||
            Boolean(el.closest('[data-no-motion]'))
        );
    }

    /* ----------------------------------------------------------------------
       1. BUTTON: auto tag + ripple
       ---------------------------------------------------------------------- */
    function tagButtons() {
        var nodes = document.querySelectorAll(
            'button, a[class*="rounded"][class*="bg-"], a[class*="rounded"][class*="border"][class*="px-"], .btn-press'
        );
        Array.prototype.forEach.call(nodes, function (el) {
            if (isExcluded(el) || el.closest('aside, nav')) {
                return;
            }
            if (el.tagName === 'BUTTON' && el.closest('form[data-no-motion]')) {
                return;
            }
            el.classList.add('btn-motion');
        });
    }

    var solidChecked = typeof WeakSet === 'function' ? new WeakSet() : null;

    function hasSolidBackground(el) {
        var bg = window.getComputedStyle(el).backgroundColor;
        return Boolean(bg) && bg !== 'transparent' && bg !== 'rgba(0, 0, 0, 0)';
    }

    function initButtonMotion() {
        tagButtons();

        // Tandai tombol berlatar solid saat pertama kali di-hover (hemat komputasi)
        document.addEventListener(
            'mouseover',
            function (e) {
                var btn = e.target && e.target.closest ? e.target.closest('.btn-motion') : null;
                if (!btn || (solidChecked && solidChecked.has(btn))) {
                    return;
                }
                if (solidChecked) {
                    solidChecked.add(btn);
                }
                if (hasSolidBackground(btn)) {
                    btn.classList.add('btn-solid');
                }
            },
            { passive: true }
        );

        if (reduceMotion) {
            return;
        }

        // Ripple halus saat tombol dipencet
        document.addEventListener(
            'pointerdown',
            function (e) {
                if (e.button !== 0) {
                    return;
                }
                var btn = e.target && e.target.closest ? e.target.closest('.btn-motion') : null;
                if (!btn || btn.disabled || btn.hasAttribute('data-no-ripple')) {
                    return;
                }
                if (!hasSolidBackground(btn) || btn.querySelector('.absolute, [class*="absolute"]')) {
                    return;
                }

                if (!btn.classList.contains('btn-ripple-host')) {
                    btn.classList.add('btn-ripple-host');
                    if (window.getComputedStyle(btn).position === 'static') {
                        btn.classList.add('is-static');
                    }
                }

                var rect = btn.getBoundingClientRect();
                var size = Math.max(rect.width, rect.height) * 2;
                var ripple = document.createElement('span');
                ripple.className = 'motion-ripple';
                ripple.style.width = size + 'px';
                ripple.style.height = size + 'px';
                ripple.style.left = e.clientX - rect.left - size / 2 + 'px';
                ripple.style.top = e.clientY - rect.top - size / 2 + 'px';
                btn.appendChild(ripple);

                ripple.addEventListener('animationend', function () {
                    if (ripple.parentNode) {
                        ripple.parentNode.removeChild(ripple);
                    }
                });
            },
            { passive: true }
        );
    }

    /* ----------------------------------------------------------------------
       2. CARD: auto tag
       ---------------------------------------------------------------------- */
    function initCardMotion() {
        var main = document.querySelector('main');
        if (!main) {
            return;
        }

        var cards = main.querySelectorAll(
            '.grid > div[class*="rounded-"], .card-motion-auto, [data-card-motion]'
        );
        Array.prototype.forEach.call(cards, function (card) {
            if (isExcluded(card) || card.closest('.fixed, [id$="Modal"], table, aside, header, footer')) {
                return;
            }
            // Jangan beri efek tekan pada kartu berisi form / input / tabel
            if (card.querySelector('form, input, textarea, select, table, canvas, .overflow-x-auto')) {
                return;
            }
            card.classList.add('card-motion');
        });
    }

    /* ----------------------------------------------------------------------
       3. SKELETON SHIMMER
       ---------------------------------------------------------------------- */
    function initSkeletons() {
        var removeAfterLoad = function (host, img) {
            var done = function () {
                host.classList.remove('skeleton-shimmer');
                if (img) {
                    img.classList.add('skeleton-img-fade');
                }
            };
            return done;
        };

        var imgs = document.querySelectorAll('main img');
        Array.prototype.forEach.call(imgs, function (img) {
            if (img.complete && img.naturalWidth > 0) {
                return;
            }
            var host = img.parentElement;
            if (!host || isExcluded(host) || host.hasAttribute('data-no-skeleton')) {
                return;
            }
            host.classList.add('skeleton-shimmer');
            var done = removeAfterLoad(host, img);
            img.addEventListener('load', done, { once: true });
            img.addEventListener('error', done, { once: true });
            window.setTimeout(done, 8000);
        });

        // Kontainer data manual: <div data-skeleton> ... </div>
        var containers = document.querySelectorAll('[data-skeleton]');
        if (containers.length) {
            Array.prototype.forEach.call(containers, function (el) {
                el.classList.add('skeleton-shimmer');
            });
            var clear = function () {
                window.setTimeout(function () {
                    Array.prototype.forEach.call(containers, function (el) {
                        el.classList.remove('skeleton-shimmer');
                    });
                }, 250);
            };
            if (document.readyState === 'complete') {
                clear();
            } else {
                window.addEventListener('load', clear, { once: true });
                window.setTimeout(clear, 8000);
            }
        }
    }

    /* ----------------------------------------------------------------------
       4. MASKING TEXT
       ---------------------------------------------------------------------- */
    function wrapMaskText(el) {
        if (el.querySelector(':scope > .mask-text-inner')) {
            return;
        }
        var inner = document.createElement('span');
        inner.className = 'mask-text-inner';
        while (el.firstChild) {
            inner.appendChild(el.firstChild);
        }
        el.appendChild(inner);
        el.classList.add('mask-text');
    }

    function maskIn(el, delay) {
        if (delay) {
            el.style.setProperty('--mask-delay', delay + 'ms');
        }
        el.classList.add('is-masked-in');
        window.setTimeout(function () {
            el.classList.add('mask-complete');
        }, 1300 + (delay || 0));
    }

    function initMaskText() {
        var main = document.querySelector('main');
        if (!main) {
            return;
        }

        var headings = [];
        var seen = typeof Set === 'function' ? new Set() : null;
        var pushUnique = function (el) {
            if (seen) {
                if (seen.has(el)) {
                    return;
                }
                seen.add(el);
            }
            headings.push(el);
        };

        Array.prototype.forEach.call(main.querySelectorAll('[data-mask-text]'), pushUnique);

        if (isPublic()) {
            Array.prototype.forEach.call(main.querySelectorAll('h1, section h2'), function (el) {
                if (isExcluded(el) || el.closest('.fixed, [id$="Modal"], table, aside, header, footer, form')) {
                    return;
                }
                pushUnique(el);
            });
        }

        if (!headings.length) {
            return;
        }

        if (reduceMotion || !('IntersectionObserver' in window)) {
            return;
        }

        headings.forEach(wrapMaskText);
        root.classList.add('js-mask-ready');

        var observer = new IntersectionObserver(
            function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        maskIn(entry.target, 0);
                        obs.unobserve(entry.target);
                    }
                });
            },
            { root: null, rootMargin: '0px 0px -8% 0px', threshold: 0.15 }
        );

        headings.forEach(function (el, index) {
            var isHero = el.tagName === 'H1' || el.hasAttribute('data-mask-onload');
            if (isHero) {
                // Hero: jalankan saat halaman dimuat
                window.setTimeout(function () {
                    maskIn(el, 0);
                }, 160 + index * 90);
            } else {
                observer.observe(el);
            }
        });
    }

    /* ----------------------------------------------------------------------
       5. IMAGE PARALLAX (requestAnimationFrame + translate3d)
       ---------------------------------------------------------------------- */
    function initParallax() {
        var items = Array.prototype.slice.call(document.querySelectorAll('[data-parallax], .parallax-img'));
        if (!items.length || reduceMotion) {
            return;
        }

        var ticking = false;
        var baseScale = 1.22;

        function update() {
            ticking = false;
            var vh = window.innerHeight || document.documentElement.clientHeight;
            var isMobile = window.innerWidth < 768;

            items.forEach(function (img) {
                var host = img.parentElement || img;
                var rect = host.getBoundingClientRect();
                if (rect.bottom < -120 || rect.top > vh + 120) {
                    return;
                }

                var speed = parseFloat(img.getAttribute('data-parallax')) || 0.18;
                if (isMobile) {
                    speed *= 0.45;
                }

                var center = rect.top + rect.height / 2;
                var offset = (vh / 2 - center) * speed;
                var limit = (rect.height * (baseScale - 1)) / 2;
                offset = Math.max(-limit, Math.min(limit, offset));

                img.style.transform = 'translate3d(0,' + offset.toFixed(2) + 'px,0) scale(' + baseScale + ')';
            });
        }

        function requestTick() {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }

        window.addEventListener('scroll', requestTick, { passive: true });
        window.addEventListener('resize', requestTick, { passive: true });
        update();
    }

    /* ----------------------------------------------------------------------
       6. PAGE TRANSITION (fade-out saat navigasi internal)
       ---------------------------------------------------------------------- */
    function isInternalNavigationLink(a, e) {
        if (!a || !a.href) {
            return false;
        }
        if (a.hasAttribute('download') || a.hasAttribute('data-no-transition') || a.hasAttribute('onclick')) {
            return false;
        }
        if (a.target && a.target !== '_self') {
            return false;
        }
        var raw = a.getAttribute('href') || '';
        if (!raw || raw.charAt(0) === '#' || /^(javascript:|mailto:|tel:|sms:|whatsapp:)/i.test(raw)) {
            return false;
        }
        var url;
        try {
            url = new URL(a.href, window.location.href);
        } catch (err) {
            return false;
        }
        if (url.origin !== window.location.origin) {
            return false;
        }
        // Abaikan anchor di halaman yang sama
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
            return false;
        }
        if (url.href === window.location.href) {
            return false;
        }
        return true;
    }

    function initPageTransition() {
        window.addEventListener('pageshow', function () {
            root.classList.remove('page-leaving');
        });

        if (reduceMotion) {
            return;
        }

        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                return;
            }
            var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            if (!isInternalNavigationLink(a, e)) {
                return;
            }

            e.preventDefault();
            var href = a.href;
            root.classList.add('page-leaving');
            window.setTimeout(function () {
                window.location.href = href;
            }, 170);

            // Pengaman: jika navigasi dibatalkan, tampilkan kembali konten
            window.setTimeout(function () {
                root.classList.remove('page-leaving');
            }, 4000);
        });
    }

    function boot() {
        initButtonMotion();
        initCardMotion();
        initSkeletons();
        initMaskText();
        initParallax();
        initPageTransition();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
