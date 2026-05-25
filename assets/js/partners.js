/* Partners page — expanding panel accordion. Enqueued only on partners template. */
(function () {
  var panels = document.querySelectorAll('#panels .panel');

  /* Staggered entrance animation on load */
  panels.forEach(function (p, i) {
    setTimeout(function () { p.classList.add('in'); }, 120 + i * 130);
  });

  /* Click to expand. While a panel is collapsed, intercept link clicks
     so the first click only opens the panel; links work on the second
     click once the panel is active. */
  panels.forEach(function (p) {
    p.addEventListener('click', function (e) {
      if (!p.classList.contains('active')) {
        if (e.target.closest('a')) { e.preventDefault(); }
        panels.forEach(function (o) { o.classList.remove('active'); });
        p.classList.add('active');
      }
    });
  });
})();
