
/* ============================================================
   v18 STREAMS TABS — Private School / Madrisa / NGO School.
   Clicking a tab activates its panel (and updates ?stream= in
   the URL without reload). No-JS fallback: the markup renders
   the first panel active by default.
   ============================================================ */
(function () {
    var tabs = document.querySelectorAll('[data-stream-tab]');
    var panels = document.querySelectorAll('[data-stream-panel]');
    if (!tabs.length || !panels.length) return;

    function activate(id) {
        tabs.forEach(function (tab) {
            var on = tab.getAttribute('data-stream-tab') === id;
            tab.classList.toggle('is-active', on);
            tab.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panels.forEach(function (panel) {
            panel.classList.toggle('is-active', panel.getAttribute('data-stream-panel') === id);
        });
        try {
            var url = new URL(window.location.href);
            url.searchParams.set('stream', id);
            window.history.replaceState({}, '', url);
        } catch (e) { /* older browsers: ignore */ }
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            activate(tab.getAttribute('data-stream-tab'));
        });
    });
})();
