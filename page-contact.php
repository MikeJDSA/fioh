<?php get_header(); ?>

<main id="main-content">

  <!-- Page Hero -->
  <section class="section--hero-tall section-bg-alt">
    <div class="container">
      <div class="section-label page-hero-eyebrow">Get In Touch</div>
      <h1 class="page-hero-h1--narrow">We'd love to hear from you</h1>
      <p class="page-hero-lede--narrow">
        Whether you want to volunteer, partner with us, make a donation enquiry, or simply learn more — our team is happy to help.
      </p>
    </div>
  </section>

  <!-- Contact Content -->
  <section class="section section-bg-white">
    <div class="container contact-grid">

      <!-- Form — rendered by Fluent Forms plugin -->
      <div>
        <div class="section-label form-heading">Send a Message</div>
        <?php echo do_shortcode( '[fluentform id="3"]' ); ?>
      </div>

      <!-- Details -->
      <div class="contact-details">
        <div class="contact-details-section">
          <div class="section-label contact-details-eyebrow">Contact Details</div>

          <div class="contact-row">
            <div class="detail-icon">
              <svg width="16" height="16" fill="none" stroke="#7dc4a4" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2C8 2 4 5.5 4 10c0 6 8 12 8 12s8-6 8-12c0-4.5-4-8-8-8z"/><circle cx="12" cy="10" r="2.5"/></svg>
            </div>
            <div>
              <div class="contact-row-label">Postal Address</div>
              <p class="contact-row-body">FIOH Education &amp; Development Fund<br>11 Orchard Grove<br>Swindon SN2 7QR<br>United Kingdom</p>
            </div>
          </div>

          <div class="contact-row">
            <div class="detail-icon">
              <svg width="16" height="16" fill="none" stroke="#7dc4a4" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/></svg>
            </div>
            <div>
              <div class="contact-row-label">Email</div>
              <a href="mailto:info@fiohnetwork.org" class="contact-row-link">info@fiohnetwork.org</a>
            </div>
          </div>

          <div class="contact-row contact-row--last">
            <div class="detail-icon">
              <svg width="16" height="16" fill="none" stroke="#7dc4a4" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
            <div>
              <div class="contact-row-label">Website</div>
              <a href="https://fiohnetwork.org" class="contact-row-link">fiohnetwork.org</a>
            </div>
          </div>
        </div>

        <div class="partner-contact-block">
          <div class="section-label partner-contact-eyebrow">Partner Contacts</div>
          <div class="partner-contact-row">
            <div class="partner-contact-name">Youth Leading The World (Sierra Leone)</div>
            <a href="mailto:itszalpham@gmail.com" class="partner-contact-link">itszalpham@gmail.com</a>
          </div>
          <div class="partner-contact-row">
            <div class="partner-contact-name">Integrated Agricultural Association (Cameroon)</div>
            <a href="mailto:info@iaa-africa.org" class="partner-contact-link">info@iaa-africa.org</a>
          </div>
          <div class="partner-contact-row">
            <div class="partner-contact-name">HEARTS Foundation (India)</div>
            <a href="mailto:heartsap@yahoo.in" class="partner-contact-link">heartsap@yahoo.in</a>
          </div>
          <div class="partner-contact-row">
            <div class="partner-contact-name">CAMGEW (Cameroon)</div>
            <a href="mailto:camgew@yahoo.com" class="partner-contact-link">camgew@yahoo.com</a>
          </div>
          <div class="partner-contact-row">
            <div class="partner-contact-name">PVDP (Pakistan)</div>
            <a href="mailto:dspvdp97@gmail.com" class="partner-contact-link">dspvdp97@gmail.com</a>
          </div>
          <div class="partner-contact-row">
            <div class="partner-contact-name">SHUMAS (Cameroon)</div>
            <a href="mailto:info@shumas.org" class="partner-contact-link">info@shumas.org</a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Gift Aid Banner -->
  <section class="giftaid-banner">
    <div class="giftaid-inner">
      <div>
        <div class="section-label giftaid-eyebrow">UK Donors</div>
        <h3>Boost your donation by 25% with Gift Aid</h3>
        <p>If you're a UK taxpayer, we can claim Gift Aid on your donation at no extra cost to you — meaning your gift goes further automatically.</p>
      </div>
      <a href="<?php echo esc_url( home_url( '/#donate' ) ); ?>" class="giftaid-btn">Donate Now</a>
    </div>
  </section>

</main>

<?php get_footer(); ?>
