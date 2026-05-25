<?php
// Determine footer variant based on current template.
// warm  → homepage + contact   (cream/taupe, social icons)
// news  → news + single posts  (dark chocolate)
// cool  → everything else      (light grey, default)
$is_warm = is_front_page() || is_page( 'contact' );
$is_dark = is_page( 'news' );

if ( $is_warm ) {
    $foot_class  = 'sans site-footer site-footer--warm';
    $inner_class = 'site-footer-inner';
    $grid_class  = 'footer-grid footer-grid--warm';
} elseif ( $is_dark ) {
    $foot_class  = 'site-footer site-footer--news';
    $inner_class = 'site-footer-inner site-footer-inner--news';
    $grid_class  = 'footer-grid footer-grid--news';
} else {
    $foot_class  = 'site-footer site-footer--cool';
    $inner_class = 'site-footer-inner site-footer-inner--wide';
    $grid_class  = 'footer-grid';
}
?>
<footer class="<?php echo $foot_class; ?>">
  <div class="<?php echo $inner_class; ?>">
    <div class="<?php echo $grid_class; ?>">

      <!-- Brand -->
      <div>
        <div class="footer-brand<?php echo $is_dark ? ' footer-brand--news' : ''; ?>">
          <div class="footer-brand-logo">
            <img src="https://staging.fiohnetwork.org/wp-content/uploads/2026/03/Futue-In-Our-Hands-High-Def.png"
              alt="FIOH"
              onerror="this.parentElement.style.display='none'"/>
          </div>
          <div class="footer-brand-text<?php echo $is_dark ? ' footer-brand-text--news' : ''; ?>">
            FIOH<br><span class="brand-text--accent">International Network</span>
          </div>
        </div>
        <?php if ( $is_warm ) : ?>
          <p class="footer-tagline footer-tagline--warm">A network of individuals, groups and organisations involved with social justice and sustainable development. Operating since 1995.</p>
          <div class="footer-socials">
            <a href="#" class="footer-social-link">
              <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="#" class="footer-social-link">
              <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.741l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
          </div>
        <?php elseif ( $is_dark ) : ?>
          <p class="footer-tagline footer-tagline--news">Connecting UK donors with grassroots education and development partners across five countries since 2005.</p>
          <p class="footer-address">FIOH Fund, 11 Orchard Grove, Swindon SN2 7QR, UK<br>Registered Charity</p>
        <?php else : ?>
          <p class="footer-tagline">A network of grassroots partners working across five countries to channel UK donations directly to local change-makers.</p>
        <?php endif; ?>
      </div>

      <!-- Who We Are -->
      <div>
        <div class="footer-title">Who We Are</div>
        <?php if ( $is_warm ) : ?>
          <a href="#" class="footer-link">Our History</a>
          <a href="#" class="footer-link">Our Mission</a>
          <a href="#" class="footer-link">FIOH Fund</a>
          <a href="#" class="footer-link">Finances</a>
          <a href="#" class="footer-link">Policies</a>
        <?php else : ?>
          <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="footer-link">Our Story</a>
          <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="footer-link">Our People</a>
          <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="footer-link">FIOH Fund</a>
        <?php endif; ?>
      </div>

      <!-- What We Do -->
      <div>
        <div class="footer-title">What We Do</div>
        <?php if ( $is_warm ) : ?>
          <a href="#" class="footer-link">Network Partners</a>
          <a href="#" class="footer-link">Programmes</a>
          <a href="#" class="footer-link">Where We Work</a>
          <div class="footer-title footer-title--spaced">Get Involved</div>
          <a href="<?php echo esc_url( home_url( '/#donate' ) ); ?>" class="footer-link">Donate</a>
          <a href="#" class="footer-link">Volunteer</a>
          <a href="#" class="footer-link">Gift Aid</a>
        <?php else : ?>
          <a href="<?php echo esc_url( home_url( '/our-work/' ) ); ?>" class="footer-link">Our Work</a>
          <a href="<?php echo esc_url( home_url( '/partners/' ) ); ?>" class="footer-link">Partners</a>
          <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"     class="footer-link">News</a>
        <?php endif; ?>
      </div>

      <!-- Get Involved / News+Contact -->
      <div>
        <?php if ( $is_warm ) : ?>
          <div class="footer-title">News</div>
          <a href="#" class="footer-link">Latest News</a>
          <a href="#" class="footer-link">Newsletters</a>
          <a href="#" class="footer-link">Press Releases</a>
          <a href="#" class="footer-link">Image Gallery</a>
          <div class="footer-title footer-title--spaced">Contact</div>
          <a href="mailto:info@fiohnetwork.org" class="footer-link">Email Us</a>
          <span class="footer-locality">Swindon SN2 7QR, UK</span>
        <?php else : ?>
          <div class="footer-title">Get Involved</div>
          <a href="<?php echo esc_url( home_url( '/#donate' ) ); ?>"  class="footer-link">Donate</a>
          <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="footer-link">Contact</a>
          <?php if ( $is_dark ) : ?>
            <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="footer-link">News</a>
          <?php else : ?>
            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="footer-link">Gift Aid</a>
          <?php endif; ?>
        <?php endif; ?>
      </div>

    </div>

    <div class="footer-foot<?php echo is_single() ? ' footer-foot--wrap' : ''; ?>">
      <div class="footer-copy">© 2026 Future In Our Hands International Network. UK Registered Charity.</div>
      <div class="footer-legal-links">
        <a href="#" class="footer-legal-link">Privacy Policy</a>
        <a href="#" class="footer-legal-link">Terms</a>
        <?php if ( $is_warm ) : ?>
          <a href="#" class="footer-legal-link">Cookie Policy</a>
        <?php endif; ?>
      </div>
    </div>

  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
