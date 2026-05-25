<?php get_header(); ?>

<main id="main-content">

  <!-- Hero -->
  <section class="home-hero">
    <div class="home-hero-text">
      <div>
        <div class="section-label hero-anim hero-anim-1 home-hero-eyebrow">Est. 1995 · UK Registered Charity No. 1047953</div>
        <h1 class="hero-anim hero-anim-2">
          Empowering Communities.<br>Changing Lives Globally.
        </h1>
        <p class="hero-anim hero-anim-3 home-hero-lede">
          For over 30 years, FIOH has worked at the grassroots level to empower the world's most marginalised people — fostering sustainable development, gender equality, and ecological awareness across two continents.
        </p>
        <div class="hero-anim hero-anim-4 home-hero-ctas">
          <a href="#donate" class="donate-btn home-hero-donate">Support Our Work</a>
          <a href="#about" class="underline-link">Learn about our mission</a>
        </div>
      </div>
    </div>
    <div class="home-hero-image">
      <img
        src="https://fiohnetwork.org/wp-content/uploads/2026/03/Photo4.jpeg"
        alt="Students in computer lab, Sierra Leone"
        onerror="this.src='https://fiohnetwork.org/wp-content/uploads/2026/03/Photo4-300x225.jpeg'"
      />
      <div class="home-hero-image-wash"></div>
      <div class="home-hero-quote">
        <p>"Our philosophy is we aim for every pound to reach those who need it most."</p>
      </div>
    </div>
  </section>

  <!-- What We Do + Featured Campaign -->
  <!-- Campaign data is injected by functions.php via window.FIOH_CAMPAIGN;
       campaign.js (enqueued by functions.php) hydrates the markup below. -->
  <section id="about" class="section section-bg-white">
    <div class="container">
      <div class="intro-split">
        <div>
          <div class="section-label fade-up page-hero-eyebrow">Focus Areas</div>
          <h2 class="intro-heading">What We Do</h2>
        </div>
        <div>
          <p class="intro-body">Working across health, agriculture, education, and the environment, FIOH and its partners deliver real, lasting change from the ground up — countering misinformation, supporting livelihoods, and building resilient communities.</p>
          <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="underline-link">Explore our programmes</a>
        </div>
      </div>

      <article id="featured-campaign" class="featured-campaign fade-up"
        role="region" aria-labelledby="campaign-headline">

        <div class="fc-image-wrap">
          <img class="fc-image" alt="" src=""
            onerror="this.src='https://fiohnetwork.org/wp-content/uploads/2015/12/kenya-Grounds-at-center-640.jpeg'"/>
          <div class="fc-badge"></div>
        </div>

        <div class="fc-body">
          <div class="fc-meta-label">Current Campaign</div>
          <h3 id="campaign-headline" class="fc-headline"></h3>
          <p class="fc-story"></p>
          <div class="fc-partner">In partnership with <b></b></div>
          <a class="fc-cta" href="#donate">Donate to this cause →</a>
        </div>

        <div class="fc-progress">
          <div class="fc-progress-circle">
            <svg viewBox="0 0 220 220" aria-hidden="true">
              <defs>
                <linearGradient id="fc-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%"   stop-color="#5aad8a"/>
                  <stop offset="60%"  stop-color="#7dc4a4"/>
                  <stop offset="100%" stop-color="#c4d4a8"/>
                </linearGradient>
              </defs>
              <circle cx="110" cy="110" r="96"
                fill="none" stroke="#ece8df" stroke-width="14"/>
              <circle class="fc-progress-stroke" cx="110" cy="110" r="96"
                fill="none" stroke="url(#fc-grad)" stroke-width="14"
                stroke-linecap="round"
                transform="rotate(-90 110 110)"
                stroke-dasharray="603.19" stroke-dashoffset="603.19"
                role="progressbar"
                aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"
                aria-valuetext="0% funded"/>
            </svg>
            <div class="fc-progress-text">
              <div class="fc-percent">0%</div>
              <div class="fc-percent-label">funded</div>
            </div>
          </div>
          <div class="fc-amounts">
            <span class="fc-raised">£0</span>
            <span class="fc-of">of</span>
            <span class="fc-target">£0</span>
          </div>
          <div class="fc-stats">
            <div><b class="fc-days">0</b>days left</div>
            <div><b class="fc-supporters">0</b>supporters</div>
          </div>
        </div>
      </article>

      <!-- Focus cards -->
      <div class="focus-grid">
        <div class="focus-card">
          <div class="focus-icon">
            <svg width="18" height="18" fill="none" stroke="#7dc4a4" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          <h3>Public Health</h3>
          <p>Combating misinformation on Monkeypox, HIV/AIDS, Ebola, and Covid through community education and awareness campaigns.</p>
        </div>
        <div class="focus-card">
          <div class="focus-icon">
            <svg width="18" height="18" fill="none" stroke="#7dc4a4" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 1 10 10 10 10 0 0 1-10 10A10 10 0 0 1 2 12 10 10 0 0 1 12 2m0 2a8 8 0 0 0-8 8 8 8 0 0 0 8 8 8 8 0 0 0 8-8 8 8 0 0 0-8-8m1 3v5l4 2-1 2-5-3V7h2z"/></svg>
          </div>
          <h3>Education and Training</h3>
          <p>Building schools, supporting street children, and delivering vocational training to unlock long-term opportunity for young people.</p>
        </div>
        <div class="focus-card">
          <div class="focus-icon">
            <svg width="18" height="18" fill="none" stroke="#7dc4a4" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/></svg>
          </div>
          <h3>Sustainable Futures</h3>
          <p>Promoting organic farming, seed distribution to displaced communities, and Sahel afforestation to combat food insecurity.</p>
        </div>
        <div class="focus-card">
          <div class="focus-icon">
            <svg width="18" height="18" fill="none" stroke="#7dc4a4" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          </div>
          <h3>Water &amp; Sanitation</h3>
          <p>Clean water access via boreholes for internally displaced populations in Cameroon and across sub-Saharan Africa.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Partners -->
  <section class="section section-bg-alt">
    <div class="container">
      <div class="row-end home-partners-head">
        <div>
          <div class="section-label fade-up page-hero-eyebrow">Network Partners</div>
          <h2 class="intro-heading">Our Partners on the Ground</h2>
        </div>
        <a href="<?php echo esc_url( home_url( '/partners/' ) ); ?>" class="underline-link">All partners</a>
      </div>
      <div class="home-partners">

        <div class="fade-up delay-1 home-partner-card">
          <div class="home-partner-img home-partner-img--sl">
            <img src="https://staging.fiohnetwork.org/wp-content/uploads/2020/07/Farming-group-3.jpg"
              alt="Youth Leading The World Sierra Leone"
              onerror="this.src='https://placehold.co/600x400/b4dece/7dc4a4?text='" />
            <div class="home-partner-badge home-partner-badge--sl">Sierra Leone</div>
          </div>
          <div class="home-partner-body">
            <h3>Youth Leading The World</h3>
            <p>Addresses critical public health challenges including Monkeypox awareness and community education, led by young people in Sierra Leone.</p>
            <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="underline-link underline-link--small">Latest news →</a>
          </div>
        </div>

        <div class="fade-up delay-2 home-partner-card">
          <div class="home-partner-img home-partner-img--cameroon">
            <img src="https://staging.fiohnetwork.org/wp-content/uploads/2026/05/seed-distribution-scaled.jpg"
              alt="Integrated Agricultural Association Cameroon"
              onerror="this.src='https://placehold.co/600x400/b0cce0/6899b8?text='" />
            <div class="home-partner-badge home-partner-badge--cameroon">Cameroon</div>
          </div>
          <div class="home-partner-body">
            <h3>Integrated Agricultural Association</h3>
            <p>Promotes organic and sustainable agriculture — seed distribution to displaced communities, clean water borehole projects, and Sahel afforestation.</p>
            <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="underline-link underline-link--small">Latest news →</a>
          </div>
        </div>

        <div class="fade-up delay-3 home-partner-card">
          <div class="home-partner-img home-partner-img--india">
            <img src="https://staging.fiohnetwork.org/wp-content/uploads/2026/05/Kids-football.png.webp"
              alt="HEARTS Foundation India"
              onerror="this.src='https://placehold.co/600x400/f0c8b8/d4947c?text='" />
            <div class="home-partner-badge home-partner-badge--india">India</div>
          </div>
          <div class="home-partner-body">
            <h3>HEARTS Foundation</h3>
            <p>Founded in 2000 in Andhra Pradesh to protect street children. Delivers education, healthcare, and vocational training while supporting climate disaster relief.</p>
            <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="underline-link underline-link--small">Latest news →</a>
          </div>
        </div>

        <div class="fade-up delay-4 home-partner-card">
          <div class="home-partner-img home-partner-img--cameroon">
            <img src="https://staging.fiohnetwork.org/wp-content/uploads/2019/10/IMG-20190925-WA0032.jpg"
              alt="CAMGEW Cameroon"
              onerror="this.src='https://placehold.co/600x400/b0cce0/6899b8?text=CAMGEW'" />
            <div class="home-partner-badge home-partner-badge--cameroon">Cameroon</div>
          </div>
          <div class="home-partner-body">
            <h3>CAMGEW — Cameroon Gender &amp; Environment Watch</h3>
            <p>A partner of 20 years supporting grassroots programmes, sustainability and livelihoods across rural Cameroon. Tree nurseries, women's empowerment, and gender equality are fundamental to their ethos.</p>
            <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="underline-link underline-link--small">Latest news →</a>
          </div>
        </div>

        <div class="fade-up delay-5 home-partner-card">
          <div class="home-partner-img home-partner-img--cameroon">
            <img src="https://staging.fiohnetwork.org/wp-content/uploads/2026/03/Distribution-of-mattresses.webp"
              alt="SHUMAS Cameroon"
              onerror="this.src='https://placehold.co/600x400/b0cce0/6899b8?text=SHUMAS'" />
            <div class="home-partner-badge home-partner-badge--cameroon">Cameroon</div>
          </div>
          <div class="home-partner-body">
            <h3>SHUMAS — Strategic Humanitarian Services</h3>
            <p>One of the most respected NGOs in Cameroon — reforestation, clean water supplies, women's cooperatives, disabled access, and economic opportunities. Currently helping IDPs displaced by civil war.</p>
            <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="underline-link underline-link--small">Latest news →</a>
          </div>
        </div>

        <div class="fade-up delay-6 home-partner-card">
          <div class="home-partner-img home-partner-img--pakistan">
            <img src="https://staging.fiohnetwork.org/wp-content/uploads/2026/05/chat.jpg"
              alt="PVDP community project, Pakistan"
              onerror="this.src='https://placehold.co/600x400/c4a890/8a6850?text='" />
            <div class="home-partner-badge home-partner-badge--pakistan">Pakistan</div>
          </div>
          <div class="home-partner-body">
            <h3>PVDP — Pakistan Village Development Program</h3>
            <p>Partnered with local organisation PVDP to assist communities adapting to a changing climate — bringing water to a rapidly growing arid region and supporting agriculture, livelihoods, and a sustainable future.</p>
            <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="underline-link underline-link--small">Latest news →</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Where We Work — D3 map rendered by assets/js/map.js (enqueued by functions.php) -->
  <section class="section section-bg-white">
    <div class="container">
      <div class="row-end home-map-head">
        <div>
          <div class="section-label fade-up page-hero-eyebrow">Global Reach</div>
          <h2 class="intro-heading">Where We Work</h2>
        </div>
        <p class="home-map-note">Active programmes in Sierra Leone, Cameroon, India, Malawi &amp; Pakistan — five countries across two continents.</p>
      </div>
      <div class="map-wrap">
        <svg id="fioh-worldmap"></svg>
        <div id="map-fallback" class="map-fallback">Map loading…</div>
      </div>
      <div class="map-legend">
        <div class="map-legend-item">
          <div class="map-legend-dot map-legend-dot--sl"></div>
          <span class="map-legend-label">West &amp; Central Africa (Sierra Leone, Cameroon)</span>
        </div>
        <div class="map-legend-item">
          <div class="map-legend-dot map-legend-dot--kenya"></div>
          <span class="map-legend-label">East Africa (Kenya, Malawi)</span>
        </div>
        <div class="map-legend-item">
          <div class="map-legend-dot map-legend-dot--india"></div>
          <span class="map-legend-label">South Asia (India, Pakistan)</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Impact Quote -->
  <section class="section section-bg-mint">
    <div class="container--narrow impact-quote-wrap">
      <div class="section-label fade-up impact-quote-eyebrow">Our Approach</div>
      <blockquote class="impact-quote">
        "We operate with volunteers and limited overheads — to ensure the maximum amount of each donation reaches those who need it most."
      </blockquote>
      <p class="impact-quote-attribution">FIOH Education and Development Fund</p>
    </div>
  </section>

  <!-- Our Story -->
  <section class="section section-bg-white">
    <div class="container">
      <div class="section-label fade-up founder-section-eyebrow">Our Story</div>
      <div class="grid-2col">
        <div class="fade-up founder-card">
          <div class="founder-logo">
            <img src="https://staging.fiohnetwork.org/wp-content/uploads/2026/03/Futue-In-Our-Hands-High-Def.png"
              alt="Future In Our Hands logo"
              onerror="this.parentElement.style.display='none'"/>
          </div>
          <div class="founder-tagline">
            <div class="founder-eyebrow">UK Registered Charity</div>
            <div class="founder-since">Since 1995</div>
          </div>
        </div>
        <div class="fade-up delay-2 founder-body">
          <h2>Over Three Decades of Grassroots Impact</h2>
          <p>FIOH was founded in 1995 with a simple but powerful belief: that the most effective change comes from the bottom up. By partnering with local organisations rather than imposing external solutions, we've helped channel well in excess of half a million pounds to generations of disadvantaged communities.</p>
          <p>Our approach emphasises gender equality, ecological sustainability, and the dignity of every individual. Working across five countries and two continents — Sierra Leone, Cameroon, Malawi, India, and Pakistan — our network continues to grow through trust built over decades.</p>
          <p class="last">The FIOH Education and Development Fund is approved by the Charity Commission and supports seven partner organisations — each rooted in their communities and committed to lasting change.</p>
          <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="underline-link">Read our full history</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Donate CTA -->
  <section id="donate" class="donate-section">
    <div class="container donate-section-grid">
      <div>
        <div class="donate-eyebrow">Support Us</div>
        <h3>Help us reach those who need it most</h3>
        <p>UK taxpayers can Gift Aid their donation at no extra cost. Send a cheque made payable to <strong>Future in Our Hands E &amp; D Fund</strong> or donate by completing our donation form.</p>
        <p class="small">FIOH Fund, 11 Orchard Grove, Swindon SN2 7QR, United Kingdom</p>
      </div>
      <div>
        <div class="donate-card">
          <div class="donate-card-label">Donate Online</div>
          <a href="https://www.paypal.com/gb/fundraiser/charity/4967848" target="_blank" rel="noopener" class="donate-paypal-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="#009cde"><path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05.9l-1.12 7.106zm14.146-14.42a3.35 3.35 0 0 0-.607-.541c-.013.076-.026.175-.041.254-.59 3.025-2.613 6.148-8.033 6.148H9.37l-1.087 6.9h3.164l.62-3.944c.07-.443.463-.77.912-.77h1.847c3.697 0 6.21-1.478 7.006-5.737.24-1.282.095-2.338-.61-3.31z"/></svg>
            Donate via PayPal Giving Fund
          </a>
          <p class="donate-paypal-fineprint">PayPal covers all transaction fees — 100% of your donation reaches FIOH.</p>
        </div>
        <div class="donate-secondary-links">
          <a href="https://staging.fiohnetwork.org/wp-content/uploads/2026/05/donation-form.pdf" target="_blank">Download donation form →</a>
          <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="muted">Contact us</a>
        </div>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
