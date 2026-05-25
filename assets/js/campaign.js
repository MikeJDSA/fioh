/* Featured campaign — reads window.FIOH_CAMPAIGN (injected by functions.php) and
   hydrates the static markup in front-page.php, then animates the progress ring.
   Stage B3: replace window.FIOH_CAMPAIGN with wp_localize_script from ACF fields. */
(function () {
  var data = window.FIOH_CAMPAIGN;
  var card = document.getElementById('featured-campaign');
  if (!data || !card || !data.target) return;

  var fmt = function (n) {
    var c = data.currency || '£';
    return c + Math.round(n).toLocaleString();
  };

  /* Hydrate text + image */
  var img = card.querySelector('.fc-image');
  img.src = data.image || '';
  img.alt = data.headline || '';
  card.querySelector('.fc-badge').textContent      = data.badge || '';
  card.querySelector('.fc-headline').textContent   = data.headline || '';
  card.querySelector('.fc-story').textContent      = data.story || '';
  card.querySelector('.fc-partner b').textContent  = data.partner || '';
  card.querySelector('.fc-target').textContent     = fmt(data.target);
  card.querySelector('.fc-days').textContent       = data.daysLeft || 0;
  card.querySelector('.fc-supporters').textContent = data.supporters || 0;
  if (data.donateHref) card.querySelector('.fc-cta').setAttribute('href', data.donateHref);

  /* Progress ring geometry */
  var radius        = 96;
  var circumference = 2 * Math.PI * radius;
  var stroke        = card.querySelector('.fc-progress-stroke');
  var raisedEl      = card.querySelector('.fc-raised');
  var pctEl         = card.querySelector('.fc-percent');
  var pctTarget     = Math.min((data.raised / data.target) * 100, 100);

  stroke.setAttribute('stroke-dasharray', circumference);

  function setProgress(pct, raised) {
    stroke.setAttribute('stroke-dashoffset', circumference * (1 - pct / 100));
    stroke.setAttribute('aria-valuenow', Math.round(pct));
    stroke.setAttribute('aria-valuetext', Math.round(pct) + '% funded — ' + fmt(raised) + ' raised of ' + fmt(data.target));
    pctEl.textContent    = Math.round(pct) + '%';
    raisedEl.textContent = fmt(raised);
  }

  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (prefersReduced) {
    setProgress(pctTarget, data.raised);
    return;
  }

  setProgress(0, 0);

  function animate() {
    var duration = 1700, start = performance.now();
    function tick(now) {
      var p    = Math.min((now - start) / duration, 1);
      var ease = 1 - (1 - p) * (1 - p);
      setProgress(pctTarget * ease, data.raised * ease);
      if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        animate();
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.3 });
  io.observe(card);
})();
