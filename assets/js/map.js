/* D3 world map — homepage only. Loaded after d3.v7 and topojson-client. */
(function () {
  var svgEl = document.getElementById('fioh-worldmap');
  if (!svgEl) return;

  var DEG = Math.PI / 180;
  var W = svgEl.parentElement.offsetWidth || 1100;
  /* Fit the whole world to the container width, but never larger than the
     original desktop scale — so the desktop map is unchanged. */
  var scale = Math.min(490 / Math.PI, W / (2 * Math.PI));
  var topLat = 90;    // keep the top exactly as it is now
  var botLat = -56;   // crop Antarctica + empty Southern Ocean
  var translateY = topLat * DEG * scale;
  var H = (topLat - botLat) * DEG * scale;
  var svg = d3.select('#fioh-worldmap').attr('viewBox', '0 0 ' + W + ' ' + H);
  var proj = d3.geoEquirectangular()
    .scale(scale)
    .translate([W / 2, translateY]);
  var pathGen = d3.geoPath().projection(proj);

  var pins = [
    { name: 'Sierra Leone', lon: -11.8, lat: 8.5,   dot: '#5aad8a', ring: '#7dc4a4', delay: 0    },
    { name: 'Cameroon',     lon: 12.0,  lat: 5.0,   dot: '#5aad8a', ring: '#7dc4a4', delay: 700  },
    { name: 'India',        lon: 79.0,  lat: 15.0,  dot: '#d4806a', ring: '#e8a088', delay: 1400 },
    { name: 'Kenya',        lon: 37.9,  lat: 0.02,  dot: '#7a9a50', ring: '#c4d4a8', delay: 2100 },
    { name: 'Malawi',       lon: 34.3,  lat: -13.2, dot: '#7a9a50', ring: '#c4d4a8', delay: 2800 },
    { name: 'Pakistan',     lon: 69.3,  lat: 30.4,  dot: '#d4806a', ring: '#e8a088', delay: 3500 }
  ];

  d3.json('https://cdn.jsdelivr.net/npm/world-atlas@2/countries-110m.json').then(function (world) {
    /* Land */
    svg.append('g').selectAll('path')
      .data(topojson.feature(world, world.objects.countries).features)
      .join('path')
      .attr('d', pathGen)
      .attr('fill', '#c4b098')
      .attr('stroke', '#a89070')
      .attr('stroke-width', 0.35)
      .attr('stroke-linejoin', 'round');

    /* Internal borders */
    svg.append('path')
      .datum(topojson.mesh(world, world.objects.countries, function (a, b) { return a !== b; }))
      .attr('d', pathGen)
      .attr('fill', 'none')
      .attr('stroke', '#c0a882')
      .attr('stroke-width', 0.25);

    /* Pins */
    pins.forEach(function (p) {
      var xy = proj([p.lon, p.lat]);
      if (!xy) return;
      var x = xy[0], y = xy[1];
      var label = p.name.toUpperCase();
      var lw = label.length * 5.8 + 14;

      var g = svg.append('g').attr('transform', 'translate(' + x + ',' + y + ')');

      /* Pulse ring — filled */
      var ring = g.append('circle').attr('r', 5).attr('fill', p.ring).attr('opacity', 0);
      (function pulse() {
        ring.attr('r', 5).attr('opacity', 0.85)
          .transition().delay(p.delay).duration(2200)
          .ease(d3.easeQuadOut)
          .attr('r', 26).attr('opacity', 0)
          .on('end', pulse);
      })();

      /* Pulse ring — stroked outline */
      var ringStroke = g.append('circle').attr('r', 5)
        .attr('fill', 'none').attr('stroke', p.dot).attr('stroke-width', 1.5).attr('opacity', 0);
      (function pulseStroke() {
        ringStroke.attr('r', 5).attr('opacity', 0.7)
          .transition().delay(p.delay + 600).duration(2200)
          .ease(d3.easeQuadOut)
          .attr('r', 30).attr('stroke-width', 0.4).attr('opacity', 0)
          .on('end', pulseStroke);
      })();

      /* Stem */
      g.append('line').attr('x1', 0).attr('y1', 6).attr('x2', 0).attr('y2', 18)
        .attr('stroke', p.dot).attr('stroke-width', 1.2).attr('opacity', 0.7);

      /* Dot */
      g.append('circle').attr('r', 5)
        .attr('fill', p.dot).attr('stroke', 'white').attr('stroke-width', 2);

      /* Label — skipped on narrow screens where labels would overlap;
         the map legend below names every country. */
      if (W >= 640) {
        g.append('rect')
          .attr('x', -lw / 2).attr('y', 19)
          .attr('width', lw).attr('height', 15)
          .attr('fill', 'white').attr('rx', 1)
          .attr('stroke', p.dot === '#5aad8a' ? '#b8ddd0' : '#f0d4c8')
          .attr('stroke-width', 0.8)
          .attr('filter', 'drop-shadow(0 1px 3px rgba(0,0,0,0.12))');

        g.append('text')
          .attr('x', 0).attr('y', 30)
          .attr('text-anchor', 'middle')
          .attr('font-family', '-apple-system, Helvetica, sans-serif')
          .attr('font-size', '8.5')
          .attr('font-weight', '700')
          .attr('letter-spacing', '0.06em')
          .attr('fill', '#252525')
          .text(label);
      }
    });

  }).catch(function () {
    var fb = document.getElementById('map-fallback');
    if (fb) fb.style.display = 'flex';
  });
})();
