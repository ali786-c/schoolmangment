<script>
    (function () {
        'use strict';

        /* ---------------------------------------------
           Sticky header shadow
        --------------------------------------------- */
        var header = document.getElementById('siteHeader');
        if (header) {
            var onScroll = function () {
                header.classList.toggle('is-stuck', window.scrollY > 12);
            };
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });
        }

        /* ---------------------------------------------
           Mobile drawer
        --------------------------------------------- */
        var drawer = document.getElementById('navDrawer');
        var overlay = document.getElementById('navOverlay');
        var openBtn = document.getElementById('navToggle');
        var closeBtn = document.getElementById('navClose');

        function setDrawer(open) {
            if (!drawer || !overlay) return;
            drawer.classList.toggle('is-open', open);
            overlay.classList.toggle('is-open', open);
            drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
            if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.style.overflow = open ? 'hidden' : '';
        }

        if (openBtn) openBtn.addEventListener('click', function () { setDrawer(true); });
        if (closeBtn) closeBtn.addEventListener('click', function () { setDrawer(false); });
        if (overlay) overlay.addEventListener('click', function () { setDrawer(false); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setDrawer(false);
        });

        /* ---------------------------------------------
           Hero slider — banners rotate, dots control it
        --------------------------------------------- */
        document.querySelectorAll('[data-hero-slider]').forEach(function (slider) {
            var slides = slider.querySelectorAll('[data-hero-slide]');
            var dots = slider.querySelectorAll('[data-hero-dot]');
            if (slides.length < 2) return;

            var index = 0;
            var timer = null;

            function show(next) {
                index = (next + slides.length) % slides.length;
                slides.forEach(function (slide, i) {
                    slide.style.opacity = i === index ? '1' : '0';
                    slide.style.visibility = i === index ? 'visible' : 'hidden';
                });
                dots.forEach(function (dot, i) {
                    dot.classList.toggle('is-active', i === index);
                });
            }

            function start() {
                stop();
                timer = setInterval(function () { show(index + 1); }, 6500);
            }

            function stop() {
                if (timer) clearInterval(timer);
                timer = null;
            }

            dots.forEach(function (dot, i) {
                dot.addEventListener('click', function () {
                    show(i);
                    start();
                });
            });

            slider.addEventListener('mouseenter', stop);
            slider.addEventListener('mouseleave', start);

            show(0);
            start();
        });

        /* ---------------------------------------------
           FAQ accordion
        --------------------------------------------- */
        document.querySelectorAll('[data-faq]').forEach(function (item) {
            var button = item.querySelector('.faq__q');
            var panel = item.querySelector('.faq__a');
            if (!button || !panel) return;

            button.addEventListener('click', function () {
                var isOpen = item.classList.contains('is-open');

                document.querySelectorAll('[data-faq]').forEach(function (other) {
                    other.classList.remove('is-open');
                    var otherPanel = other.querySelector('.faq__a');
                    if (otherPanel) otherPanel.style.maxHeight = null;
                });

                if (!isOpen) {
                    item.classList.add('is-open');
                    panel.style.maxHeight = panel.scrollHeight + 'px';
                }
            });
        });

        /* ---------------------------------------------
           Streams tabs — Private / Madrisa / NGO (also in
           public/assets/theme/site.js; inlined here too so the
           tabs work even if that file is not loaded)
        --------------------------------------------- */
        document.querySelectorAll('[data-stream-tab]').forEach(function (tab) {
            tab.addEventListener('click', function () {
                var id = tab.getAttribute('data-stream-tab');
                document.querySelectorAll('[data-stream-tab]').forEach(function (t) {
                    var on = t.getAttribute('data-stream-tab') === id;
                    t.classList.toggle('is-active', on);
                    t.setAttribute('aria-selected', on ? 'true' : 'false');
                });
                document.querySelectorAll('[data-stream-panel]').forEach(function (p) {
                    p.classList.toggle('is-active', p.getAttribute('data-stream-panel') === id);
                });
                try {
                    var url = new URL(window.location.href);
                    url.searchParams.set('stream', id);
                    window.history.replaceState({}, '', url);
                } catch (e) { /* older browsers: ignore */ }
            });
        });

        /* ---------------------------------------------
           Reveal on scroll
        --------------------------------------------- */
        var revealables = document.querySelectorAll('[data-reveal]');
        if (revealables.length) {
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px' });

                revealables.forEach(function (el) { observer.observe(el); });
            } else {
                revealables.forEach(function (el) { el.classList.add('is-visible'); });
            }
        }

        /* ---------------------------------------------
           Stat counters
        --------------------------------------------- */
        document.querySelectorAll('[data-count]').forEach(function (el) {
            var target = parseInt(el.getAttribute('data-count'), 10) || 0;
            var done = false;

            function run() {
                if (done) return;
                done = true;
                var start = null;
                var duration = 1400;

                function step(ts) {
                    if (!start) start = ts;
                    var progress = Math.min((ts - start) / duration, 1);
                    el.textContent = Math.floor(progress * target).toLocaleString();
                    if (progress < 1) requestAnimationFrame(step);
                    else el.textContent = target.toLocaleString() + '+';
                }

                requestAnimationFrame(step);
            }

            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            run();
                            io.unobserve(el);
                        }
                    });
                }, { threshold: 0.4 });
                io.observe(el);
            } else {
                run();
            }
        });
    })();
</script>
