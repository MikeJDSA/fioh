/* Our Work page — interactive finance charts: allocation bar, region bars,
   output counters. Enqueued only on the our-work page template. */
(function () {
  var prefersReduced =
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function animateCounter(el, duration) {
    var target = parseInt(el.dataset.target, 10) || 0;
    if (prefersReduced) { el.textContent = target.toLocaleString(); return; }
    duration = duration || 1700;
    var start = performance.now();
    function tick(now) {
      var p    = Math.min((now - start) / duration, 1);
      var ease = 1 - (1 - p) * (1 - p);
      el.textContent = Math.round(target * ease).toLocaleString();
      if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }

  /* ── Allocation bar ─────────────────────────────────────────────────────── */
  var allocBar    = document.getElementById('alloc-bar');
  var allocSegs   = allocBar ? allocBar.querySelectorAll('.alloc-segment') : [];
  var financeBlock = document.querySelector('.finance-block');

  function fillAllocBar() {
    allocSegs.forEach(function (seg) {
      seg.style.width = seg.dataset.target + '%';
      var pct = seg.querySelector('.counter-pct');
      if (pct) animateCounter(pct, 1500);
    });
    if (!prefersReduced) {
      setTimeout(function () { allocBar.classList.add('has-shimmer'); }, 1700);
    }
  }

  if (allocBar) {
    if (prefersReduced) {
      fillAllocBar();
    } else {
      var ioAlloc = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) { fillAllocBar(); ioAlloc.unobserve(entry.target); }
        });
      }, { threshold: 0.4 });
      ioAlloc.observe(allocBar);
    }
  }

  /* ── Region bars ────────────────────────────────────────────────────────── */
  var regionRows = document.querySelectorAll('.region-bar');

  function fillRegionRow(row, immediate) {
    var fill = row.querySelector('.region-bar-fill');
    if (fill) fill.style.width = fill.dataset.target + '%';
    var pct = row.querySelector('.counter-pct');
    var amt = row.querySelector('.counter-amt');
    if (pct) animateCounter(pct, immediate ? 0 : 1400);
    if (amt) animateCounter(amt, immediate ? 0 : 1400);
  }

  if (regionRows.length) {
    if (prefersReduced) {
      regionRows.forEach(function (row) { fillRegionRow(row, true); });
    } else {
      var ioRegions = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            regionRows.forEach(function (row, i) {
              setTimeout(function () { fillRegionRow(row); }, i * 130);
            });
            ioRegions.unobserve(entry.target);
          }
        });
      }, { threshold: 0.25 });
      ioRegions.observe(regionRows[0]);
    }
  }

  /* Cross-highlight: hover "Partner programmes" → brighten region bars */
  var ppSeg = allocBar ? allocBar.querySelector('.alloc-segment.alloc-1') : null;
  if (ppSeg && financeBlock) {
    ppSeg.addEventListener('mouseenter', function () { financeBlock.classList.add('is-hi-pp'); });
    ppSeg.addEventListener('mouseleave', function () { financeBlock.classList.remove('is-hi-pp'); });
    ppSeg.addEventListener('focus',      function () { financeBlock.classList.add('is-hi-pp'); });
    ppSeg.addEventListener('blur',       function () { financeBlock.classList.remove('is-hi-pp'); });
  }

  /* Region row hover → marker on allocation bar */
  var marker = allocBar ? allocBar.querySelector('.alloc-marker') : null;
  function showMarker(row) {
    if (!allocBar || !marker) return;
    var pos = row.getAttribute('data-marker-pos');
    if (!pos) return;
    marker.style.left = pos + '%';
    allocBar.classList.add('has-marker');
  }
  function hideMarker() { if (allocBar) allocBar.classList.remove('has-marker'); }
  regionRows.forEach(function (row) {
    row.addEventListener('mouseenter', function () { showMarker(row); });
    row.addEventListener('mouseleave', hideMarker);
    row.addEventListener('focus',      function () { showMarker(row); });
    row.addEventListener('blur',       hideMarker);
  });

  /* ── Output counters ────────────────────────────────────────────────────── */
  var counters = document.querySelectorAll('.counter');
  var ioCount  = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) { animateCounter(entry.target); ioCount.unobserve(entry.target); }
    });
  }, { threshold: 0.4 });
  counters.forEach(function (el) { ioCount.observe(el); });
})();
