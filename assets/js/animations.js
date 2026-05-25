/* ======================================================================
   Scroll-triggered reveal — consolidated IntersectionObserver.
   Targets .fade-up / .slide-l / .slide-r elements across every page.
   Adds `is-visible` when ~10% in view, then unobserves.

   Page-specific observers (campaign progress circle, allocation bar fills,
   region-bar cascades, stat counters, news card stagger) stay co-located
   with their respective HTML for clarity — they aren't generic reveals.

   Linked from every page via <script src="assets/js/animations.js" defer>.
   In WordPress this is enqueued from functions.php.
   ====================================================================== */
(function () {
  function init() {
    var els = document.querySelectorAll('.fade-up, .slide-l, .slide-r');
    if (!els.length) return;

    // Honour the user's motion preference — if reduced, just reveal everything
    // immediately and skip the observer entirely.
    var prefersReduced = window.matchMedia &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) {
      els.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }

    if (!('IntersectionObserver' in window)) {
      // Old browser — reveal everything.
      els.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }

    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });

    els.forEach(function (el) { io.observe(el); });

    // Safety net: anything still hidden after 4 seconds gets revealed.
    // Covers reduced-JS environments and rendering tools that don't drive IO.
    setTimeout(function () {
      els.forEach(function (el) {
        if (!el.classList.contains('is-visible')) el.classList.add('is-visible');
      });
    }, 4000);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
