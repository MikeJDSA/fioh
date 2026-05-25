<?php get_header(); ?>
<?php
// Partner panel accordion is in assets/js/partners.js, enqueued by functions.php.
?>

<main id="main-content">

  <!-- Page Hero -->
  <section class="section--hero-pad section-bg-alt">
    <div class="container--xwide">
      <div class="section-label page-hero-eyebrow">Our Network</div>
      <h1 class="page-hero-h1">Seven grassroots organisations.<br>One mission.</h1>
      <p class="page-hero-lede page-hero-lede--mid">
        Each FIOH partner is community-led, locally rooted, and selected for their long track record of delivering meaningful change. Click a panel to explore their work.
      </p>
    </div>
  </section>

  <!-- Interactive Panels -->
  <section class="section--panels section-bg-cream">
    <div class="panels" id="panels">

      <div class="panel active" data-region="#5aad8a"
        style="background-image: url('<?php echo esc_url( content_url( 'uploads/2026/05/Photo2-scaled.jpg' ) ); ?>');">
        <div class="panel-badge">Sierra Leone</div>
        <div class="panel-collapsed-title">YLTW</div>
        <div class="panel-content">
          <div class="region"><span class="dot panel-dot--sl"></span>West Africa</div>
          <h2>Youth Leading The World</h2>
          <p>YLTW addresses critical public-health challenges such as Ebola, Covid and Monkeypox awareness through youth empowerment, alongside community education projects and agricultural initiatives in areas prone to drought and wildfire.</p>
          <div class="meta">
            <span><b>Focus:</b> Health, Education, Environment</span>
            <span><b>Region:</b> Yonibana</span>
            <span><b>History:</b> Family-run, 30 years</span>
          </div>
          <a class="visit" href="mailto:itszalpham@gmail.com">itszalpham@gmail.com</a>
        </div>
      </div>

      <div class="panel" data-region="#5aad8a"
        style="background-image: url('<?php echo esc_url( content_url( 'uploads/2026/05/seed-distribution-scaled.jpg' ) ); ?>');">
        <div class="panel-badge">Cameroon</div>
        <div class="panel-collapsed-title">IAA</div>
        <div class="panel-content">
          <div class="region"><span class="dot panel-dot--sl"></span>Central Africa</div>
          <h2>Integrated Agricultural Association</h2>
          <p>IAA promotes organic farming, builds boreholes for clean water, and runs school garden programmes that feed children while teaching sustainable agriculture. Their reforestation work has restored hectares of degraded land.</p>
          <div class="meta">
            <span><b>Focus:</b> Agriculture, Water, Climate</span>
            <span><b>Region:</b> Bamenda</span>
            <span><b>History:</b> 10-year partnership</span>
          </div>
          <a class="visit" href="mailto:info@iaa-africa.org">info@iaa-africa.org</a>
        </div>
      </div>

      <div class="panel" data-region="#d4806a"
        style="background-image: url('<?php echo esc_url( content_url( 'uploads/2026/05/Kids-football.png.webp' ) ); ?>');">
        <div class="panel-badge">India</div>
        <div class="panel-collapsed-title">HEARTS</div>
        <div class="panel-content">
          <div class="region"><span class="dot panel-dot--india"></span>South Asia</div>
          <h2>HEARTS Foundation</h2>
          <p>Founded in 2000 in Andhra Pradesh to protect street children. HEARTS delivers education, healthcare, and vocational training, and operates climate-disaster relief — including cyclone response and rehabilitation programmes.</p>
          <div class="meta">
            <span><b>Focus:</b> Orphans, Education, Disaster Relief</span>
            <span><b>Region:</b> Andhra Pradesh</span>
            <span><b>History:</b> 25 years</span>
          </div>
          <a class="visit" href="mailto:heartsap@yahoo.in">heartsap@yahoo.in</a>
        </div>
      </div>

      <div class="panel" data-region="#5aad8a"
        style="background-image: url('https://placehold.co/1600x900/5aad8a/ffffff?text=CAMGEW');">
        <div class="panel-badge">Cameroon</div>
        <div class="panel-collapsed-title">CAMGEW</div>
        <div class="panel-content">
          <div class="region"><span class="dot panel-dot--sl"></span>Central Africa</div>
          <h2>CAMGEW — Cameroon Gender &amp; Environment Watch</h2>
          <p>A partner of 20 years supporting grassroots programmes, sustainability and livelihoods across rural Cameroon. Tree nurseries, women's empowerment and gender equality are fundamental to their ethos, helping hundreds of families build resilient incomes.</p>
          <div class="meta">
            <span><b>Focus:</b> Gender Equality, Education, Environmental</span>
            <span><b>Region:</b> Bamenda</span>
            <span><b>History:</b> 18 years</span>
          </div>
          <a class="visit" href="mailto:camgew@yahoo.com">camgew@yahoo.com</a>
        </div>
      </div>

      <div class="panel" data-region="#7a9a50"
        style="background-image: url('<?php echo esc_url( content_url( 'uploads/2026/05/PHOTO-2026-02-28-18-42-15-1.jpg' ) ); ?>');">
        <div class="panel-badge">Malawi</div>
        <div class="panel-collapsed-title">Lasallian</div>
        <div class="panel-content">
          <div class="region"><span class="dot panel-dot--kenya"></span>East Africa</div>
          <h2>Lasallian Outreach Projects</h2>
          <p>Building nursery schools and early-years education infrastructure in rural Malawi. Their work creates safe learning environments where children can begin formal education and access nutrition through school garden programmes.</p>
          <div class="meta">
            <span><b>Focus:</b> Early Years Education</span>
            <span><b>Region:</b> Rural Malawi</span>
            <span><b>History:</b> Promising new partnership</span>
          </div>
          <a class="visit" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">Read latest stories →</a>
        </div>
      </div>

      <div class="panel" data-region="#d4806a"
        style="background-image: url('<?php echo esc_url( content_url( 'uploads/2026/05/twnt.jpg' ) ); ?>');">
        <div class="panel-badge">Pakistan</div>
        <div class="panel-collapsed-title">PVDP</div>
        <div class="panel-content">
          <div class="region"><span class="dot panel-dot--india"></span>South Asia</div>
          <h2>PVDP — Pakistan Village Development Program</h2>
          <p>We partner with PVDP to help communities adapt to a changing climate, bringing water to a rapidly growing arid region and enabling agriculture, livelihoods, and a sustainable future across Sindh and Punjab.</p>
          <div class="meta">
            <span><b>Focus:</b> Disaster Relief &amp; Recovery</span>
            <span><b>Region:</b> Sindh, Punjab</span>
            <span><b>History:</b> 20+ years partnership</span>
          </div>
          <a class="visit" href="mailto:dspvdp97@gmail.com">dspvdp97@gmail.com</a>
        </div>
      </div>

      <div class="panel" data-region="#5aad8a"
        style="background-image: url('<?php echo esc_url( content_url( 'uploads/2022/07/Distribution-of-mattresses.jpg' ) ); ?>'); background-position: left center;">
        <div class="panel-badge">Cameroon</div>
        <div class="panel-collapsed-title">SHUMAS</div>
        <div class="panel-content">
          <div class="region"><span class="dot panel-dot--sl"></span>Central Africa</div>
          <h2>SHUMAS — Strategic Humanitarian Services</h2>
          <p>One of the largest, most respected and influential NGOs in Cameroon — an inspiration for CAMGEW and a force for good across the nation. SHUMAS delivers reforestation, clean water supplies, women's cooperatives, disabled access and economic opportunities, and is currently helping IDPs displaced by civil war.</p>
          <div class="meta">
            <span><b>Focus:</b> Total community support, grassroots</span>
            <span><b>Region:</b> Bamenda</span>
            <span><b>History:</b> 30-year partnership</span>
          </div>
          <a class="visit" href="mailto:info@shumas.org">info@shumas.org</a>
        </div>
      </div>

    </div>
  </section>

  <!-- Network approach -->
  <section class="section--cta-mid section-bg-white">
    <div class="container--mid grid-12-1">
      <div>
        <div class="section-label page-hero-eyebrow">Network Approach</div>
        <h2 class="network-approach-heading">Trusted over decades. Ground up approach. Women and children at the core.</h2>
        <p class="network-approach-p">Every partner in our network was selected through years of relationship-building. We don't impose programmes — we listen, support, and channel resources where local leadership is already doing the work.</p>
        <p class="network-approach-p">This grassroots model means every pound you donate reaches the communities it's meant to serve, with minimal overhead and maximum impact.</p>
      </div>
      <div class="network-card">
        <div class="network-stat-wrap">
          <span class="network-stat-estimated">estimated</span>
          <div class="network-stat">96%</div>
        </div>
        <div class="network-stat-label">of donations reach the field</div>
        <div class="network-rule"></div>
        <p class="network-text">FIOH operates with volunteer trustees and minimal administrative cost. Read our latest accounts on the Charity Commission register.</p>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
